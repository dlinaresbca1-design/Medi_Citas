#!/usr/bin/env python3
"""Validador estructural de .feature en español + extractor de trazabilidad.
No reemplaza al parser oficial de Cucumber (@cucumber/gherkin)."""
import re, sys, json, glob, os
from collections import defaultdict, Counter

# Uso: python3 validar_bdd.py <raíz_con_features/> <docs/historias-usuario.md | carpeta_HU> [indice.json]
# Ejemplo (desde la raíz del repositorio): python3 docs/bdd/herramientas/validar_bdd.py . docs/historias-usuario.md
ROOT = sys.argv[1]          # carpeta que contiene features/
HU_DIR = sys.argv[2]        # docs/historias-usuario.md o carpeta con HU-*.md
INDEX = sys.argv[3] if len(sys.argv) > 3 else None

KW_BLOCK = ["Característica:", "Antecedentes:", "Regla:", "Esquema del escenario:", "Escenario:", "Ejemplos:"]
KW_STEP = ["Dado ", "Dada ", "Dados ", "Dadas ", "Cuando ", "Entonces ", "Y ", "Pero "]
EN = re.compile(r"^\s*(Feature|Background|Scenario|Scenario Outline|Examples|Rule|Given|When|Then|And|But)\b")

errors, warnings = [], []
scenarios = []   # dicts
feature_meta = {}

def tags_of(line):
    return re.findall(r"@[^\s@]+", line)

for path in sorted(glob.glob(os.path.join(ROOT, "features", "**", "*.feature"), recursive=True)):
    rel = os.path.relpath(path, ROOT)
    lines = open(path, encoding="utf-8").read().split("\n")
    if lines[0].strip() != "# language: es":
        errors.append(f"{rel}: la primera línea debe ser '# language: es'")
    pending_tags, feat_tags, rule, current, in_examples = [], [], None, None, None
    ex_header = None
    has_feature = False
    for i, raw in enumerate(lines, 1):
        s = raw.strip()
        if not s or s.startswith("#"):
            continue
        if EN.match(raw):
            errors.append(f"{rel}:{i}: palabra clave en inglés: {s[:40]}")
        if s.startswith("@"):
            pending_tags += tags_of(s); continue
        if s.startswith("Característica:"):
            if has_feature: errors.append(f"{rel}:{i}: más de una Característica")
            has_feature = True; feat_tags = pending_tags; pending_tags = []
            feature_meta[rel] = {"nombre": s.split(":",1)[1].strip(), "tags": feat_tags}
            continue
        if s.startswith("Regla:"):
            rule = s.split(":",1)[1].strip(); pending_tags = []; current = None; continue
        if s.startswith("Antecedentes:"):
            current = {"tipo": "Antecedentes"}; pending_tags = []; continue
        m = re.match(r"(Esquema del escenario|Escenario):\s*(.+)", s)
        if m:
            current = {"archivo": rel, "linea": i, "tipo": m.group(1), "nombre": m.group(2),
                       "tags": pending_tags, "feat_tags": feat_tags, "regla": rule,
                       "pasos": [], "ejemplos": [], "placeholders": set()}
            scenarios.append(current); pending_tags = []; ex_header = None; continue
        if s.startswith("Ejemplos:"):
            if not current or current.get("tipo") != "Esquema del escenario":
                errors.append(f"{rel}:{i}: Ejemplos fuera de un Esquema del escenario")
            else:
                current["ejemplos"].append({"tags": pending_tags, "titulo": s.split(":",1)[1].strip(), "filas": []})
            pending_tags = []; ex_header = "esperando"; continue
        if s.startswith("|"):
            cells = [c.strip() for c in s.strip("|").split("|")]
            if current and current.get("tipo") == "Esquema del escenario" and ex_header is not None and current["ejemplos"]:
                ex = current["ejemplos"][-1]
                if ex_header == "esperando":
                    ex["cols"] = cells; ex_header = "ok"
                else:
                    if len(cells) != len(ex["cols"]):
                        errors.append(f"{rel}:{i}: fila de Ejemplos con {len(cells)} celdas; se esperaban {len(ex['cols'])}")
                    ex["filas"].append(cells)
            continue
        if any(s.startswith(k) for k in KW_STEP):
            if current is None:
                errors.append(f"{rel}:{i}: paso fuera de escenario")
            elif current.get("tipo") != "Antecedentes":
                current["pasos"].append(s)
                current["placeholders"] |= set(re.findall(r"<([^<>]+)>", s))
            ex_header = None
            continue
        if pending_tags:
            pass
        # descripción libre (bajo Característica) o texto inesperado
        if current is not None and current.get("tipo") != "Antecedentes":
            errors.append(f"{rel}:{i}: línea no reconocida dentro de un escenario: {s[:50]}")
    if not has_feature:
        errors.append(f"{rel}: sin Característica")

# Reglas por escenario
ids = Counter()
for sc in scenarios:
    bdd = [t for t in sc["tags"] if t.startswith("@BDD-")]
    if len(bdd) != 1:
        errors.append(f"{sc['archivo']}:{sc['linea']}: el escenario debe tener exactamente un @BDD- (tiene {bdd})")
    sc["id"] = bdd[0][1:] if bdd else "?"
    ids[sc["id"]] += 1
    if not sc["pasos"]:
        errors.append(f"{sc['archivo']}:{sc['linea']}: escenario sin pasos")
    first = [p.split(" ",1)[0] for p in sc["pasos"]]
    if "Entonces" not in first:
        errors.append(f"{sc['archivo']}:{sc['linea']}: escenario sin 'Entonces'")
    if sc["tipo"] == "Esquema del escenario":
        if not sc["ejemplos"]:
            errors.append(f"{sc['archivo']}:{sc['linea']}: Esquema sin Ejemplos")
        for ex in sc["ejemplos"]:
            cols = set(ex.get("cols", []))
            falt = sc["placeholders"] - cols
            if falt:
                errors.append(f"{sc['archivo']}:{sc['linea']}: marcadores sin columna en Ejemplos: {sorted(falt)}")
            if not ex["filas"]:
                errors.append(f"{sc['archivo']}:{sc['linea']}: Ejemplos sin filas")
    elif sc["placeholders"]:
        errors.append(f"{sc['archivo']}:{sc['linea']}: marcadores <...> en un Escenario que no es Esquema")
for k, v in ids.items():
    if v > 1: errors.append(f"ID duplicado: {k} ({v} veces)")

# Todas las etiquetas de cada escenario (incluidas las de sus Ejemplos y la Característica)
def all_tags(sc):
    t = set(sc["tags"]) | set(sc["feat_tags"])
    for ex in sc["ejemplos"]: t |= set(ex["tags"])
    return t

# CA de las HU
ca_src = {}
if os.path.isfile(HU_DIR):
    # Un solo archivo (docs/historias-usuario.md): secciones "## HU-nnn" con "#### CA-nn — título"
    texto = open(HU_DIR, encoding="utf-8").read()
    partes = re.split(r"^## HU-(\d{3})\b", texto, flags=re.M)
    for hu, cuerpo in zip(partes[1::2], partes[2::2]):
        for m in re.finditer(r"^#### CA-(\d{2}) — (.+)$", cuerpo, re.M):
            ca_src[f"CA-{hu}-{m.group(1)}"] = m.group(2).strip()
else:
    for f in sorted(glob.glob(os.path.join(HU_DIR, "HU-*.md"))):
        hu = re.match(r"HU-(\d{3})", os.path.basename(f)).group(1)
        for m in re.finditer(r"^### CA-(\d{2}) — (.+)$", open(f, encoding="utf-8").read(), re.M):
            ca_src[f"CA-{hu}-{m.group(1)}"] = m.group(2).strip()

ca_map = defaultdict(list)
for sc in scenarios:
    for t in all_tags(sc):
        if re.fullmatch(r"@CA-\d{3}-\d{2}", t):
            ca_map[t[1:]].append(sc["id"])
unknown = sorted(set(ca_map) - set(ca_src))
for u in unknown: errors.append(f"Etiqueta {u} no existe en las HU")
missing = sorted(set(ca_src) - set(ca_map))

n_rows = sum(len(ex["filas"]) for sc in scenarios for ex in sc["ejemplos"])
summary = {
    "archivos": len(feature_meta), "escenarios": len(scenarios),
    "esquemas": sum(1 for s in scenarios if s["tipo"].startswith("Esquema")),
    "filas_ejemplos": n_rows,
    "ca_total": len(ca_src), "ca_cubiertos": len(set(ca_src) & set(ca_map)), "ca_sin_escenario": missing,
    "errores": errors, "advertencias": warnings,
}
out = {"summary": summary, "ca_src": ca_src, "ca_map": ca_map,
       "scenarios": [{**{k: v for k, v in s.items() if k not in ("placeholders",)},
                      "all_tags": sorted(all_tags(s))} for s in scenarios],
       "features": feature_meta}
if INDEX:
    json.dump(out, open(INDEX, "w", encoding="utf-8"), ensure_ascii=False, indent=1, default=list)
print(json.dumps(summary, ensure_ascii=False, indent=1))
sys.exit(1 if errors else 0)
