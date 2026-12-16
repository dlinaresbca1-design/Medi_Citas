#!/usr/bin/env python3
"""Genera la sección «Trazabilidad completa» de docs/trazabilidad.md.

Todo sale de los archivos del repositorio, para que la matriz no pueda decir
algo que no existe:
  - escenarios: etiquetas @HU de features/
  - resultado:  reports/cucumber-report.json
  - pruebas:    archivos de tests/ que citan la HU o uno de sus escenarios
  - revisiones: el último veredicto de evidencia/agentes/<HU>/
  - commits:    git log de los archivos de esas pruebas y los mensajes «HU-xxx»
"""
import collections
import json
import pathlib
import re
import subprocess

RAIZ = pathlib.Path(__file__).resolve().parents[2]
MARCA = "## 4. Trazabilidad completa"
NUM = re.compile(r"HU-(\d{3})")


def git(*a):
    return subprocess.run(["git", *a], cwd=RAIZ, check=True, capture_output=True, text=True).stdout


def escenarios():
    """HU -> {id de escenario: [estados]}"""
    r = collections.defaultdict(lambda: collections.defaultdict(list))
    for f in json.loads((RAIZ / "reports/cucumber-report.json").read_text(encoding="utf-8")):
        for e in f["elements"]:
            tags = {t["name"][1:] for t in e["tags"]}
            bdd = next((t for t in tags if t.startswith("BDD-")), None)
            ok = all(p["result"]["status"] == "passed" for p in e["steps"])
            propias = {t for t in tags if t.startswith("HU-")}
            # Un escenario compartido por varias HU cuenta para la de su identificador.
            for hu in propias:
                if bdd and (bdd.split("-")[2] == hu[3:] or len(propias) == 1):
                    r[hu][bdd].append(ok)
    return r


def pruebas():
    r = collections.defaultdict(set)
    for carpeta in ("unit", "integration", "e2e"):
        for f in sorted((RAIZ / "tests" / carpeta).rglob("*.*")):
            texto = f.read_text(encoding="utf-8")
            for hu in set(NUM.findall(texto)) | set(re.findall(r"BDD-[A-Z]{3}-(\d{3})-\d\d", texto)):
                r[f"HU-{hu}"].add(f)
    return r


def revision(hu, agente):
    """Último veredicto del agente, por el número con que empieza el archivo."""
    vistos = []
    for f in (RAIZ / "evidencia/agentes" / hu).glob("*.json"):
        d = json.loads(f.read_text(encoding="utf-8"))
        if d["agente"] == agente:
            vistos.append((int(f.name.split("-")[0]), d["veredicto"], f))
    if not vistos:
        return None
    _, veredicto, f = max(vistos)
    return f"[{veredicto.capitalize()}](../{f.relative_to(RAIZ).as_posix()})"


def main():
    prd = (RAIZ / "docs/trazabilidad.md").read_text(encoding="utf-8")
    base = prd.split(MARCA)[0].rstrip() + "\n\n"
    bdd, tests = escenarios(), pruebas()
    filas = []
    for rf, nombre, hu in re.findall(r"^\| \*\*(RF-\d\d)\*\* (.+?) \| (HU-\d{3})", base, re.M):
        casos = bdd[hu]
        total, ok = sum(map(len, casos.values())), sum(sum(v) for v in casos.values())
        archivos = sorted(tests[hu])
        commits = git("log", "--format=%h", "--no-merges", f"--grep={hu}:", "HEAD").split()
        if not commits and archivos:
            principal = next((f for f in archivos if f.suffix == ".php"), archivos[0])
            commits = git("log", "--format=%h", "--no-merges", "--diff-filter=A", "--follow", "HEAD", "--", str(principal)).split()[-1:]
        seg, cal = revision(hu, "seguridad"), revision(hu, "calidad")
        verde = total and ok == total
        estado = "Verificado" if verde and seg and cal else "Pruebas en verde" if verde else "Con fallos"
        nombres = ", ".join(f"`{f.stem if f.suffix == '.php' else f.name}`" for f in archivos) or "Solo BDD"
        filas.append(f"| **{rf}** {nombre} | {hu} | {len(casos)} escenarios, {ok} de {total} casos en verde | {nombres} | {', '.join(f'`{c}`' for c in commits) or '—'} | {seg or 'Anterior al ciclo'} | {cal or 'Anterior al ciclo'} | {estado} |")
    texto = f"""{MARCA}

Generada con `python3 agents/herramientas/trazabilidad.py` a partir del código, las pruebas, git y los veredictos guardados en `evidencia/`.

- **Verificado:** los escenarios pasan y los agentes de seguridad y calidad aprobaron el cambio.
- **Pruebas en verde:** los escenarios pasan. La función se desarrolló antes de existir el ciclo de agentes, así que no tiene revisión individual; la cubren los controles generales (SAST, ASVS y la puerta de calidad sobre todo el código).
- **Commits:** los que citan la historia o, si ninguno la cita, el que agregó sus pruebas.

| Requisito | Historia | Escenarios BDD | Pruebas | Commit | Revisión de seguridad | Revisión de calidad | Estado |
|---|---|---|---|---|---|---|---|
""" + "\n".join(filas) + "\n"
    (RAIZ / "docs/trazabilidad.md").write_text(base + texto, encoding="utf-8")
    print(f"{len(filas)} requisitos")


if __name__ == "__main__":
    main()
