#!/usr/bin/env python3
"""Puerta de calidad: compara las métricas de reports/ con docs/calidad/umbrales.json.

Termina con código 1 si una métrica incumple su umbral o si falta una
obligatoria (con --exigir-todo, cualquiera). Lo usan el pipeline y el agente de calidad, así que ambos deciden
con las mismas cifras.
"""
import csv
import json
import pathlib
import sys
import xml.etree.ElementTree as ET

RAIZ = pathlib.Path(__file__).resolve().parents[2]
REP = RAIZ / "reports"


def leer(nombre):
    ruta = REP / nombre
    return json.loads(ruta.read_text(encoding="utf-8")) if ruta.exists() else None


def metricas():
    m = {}
    if (REP / "phpunit.xml").exists():
        s = ET.parse(REP / "phpunit.xml").getroot().find("testsuite")
        m["pruebas_fallidas"] = int(s.get("failures")) + int(s.get("errors"))
    if (REP / "cobertura.xml").exists():
        t = ET.parse(REP / "cobertura.xml").getroot().find("project/metrics")
        m["cobertura_lineas"] = 100 * int(t.get("coveredstatements")) / int(t.get("statements"))
    if (bdd := leer("cucumber-report.json")) is not None:
        fallan = [
            {x["name"] for x in e["tags"]}
            for f in bdd for e in f["elements"]
            if any(p["result"]["status"] != "passed" for p in e["steps"])
        ]
        m["bdd_fallidos"] = len(fallan)
        m["bdd_must_fallidos"] = sum(1 for t in fallan if not t & {"@should", "@could"})
    if (d := leer("jscpd/jscpd-report.json")) is not None:
        m["duplicacion"] = d["statistics"]["total"]["percentage"]
    if (REP / "complejidad.csv").exists():
        with open(REP / "complejidad.csv", encoding="utf-8") as f:
            m["complejidad_maxima"] = max(int(fila[1]) for fila in csv.reader(f))
    if (d := leer("pint.json")) is not None:
        m["estilo_php_archivos"] = len(d.get("files", []))
    if (d := leer("seguridad/semgrep.json")) is not None:
        m["sast_altos"] = sum(r["extra"]["severity"] == "ERROR" for r in d["results"])
    sca = [d for n in ("npm-audit-frontend.json", "npm-audit-raiz.json") if (d := leer(f"seguridad/{n}")) is not None]
    if sca:
        m["sca_altas"] = sum(d["metadata"]["vulnerabilities"][s] for d in sca for s in ("high", "critical"))
        if (c := leer("seguridad/composer-audit.json")) is not None:
            m["sca_altas"] += sum(len(v) for v in (c.get("advisories") or {}).values())
    if (d := leer("carga.json")) is not None:
        m["p95_ms"] = d["p95_ms"]
    if (d := leer("accesibilidad.json")) is not None:
        m["accesibilidad"] = d["puntaje_minimo"]
    return m


def main():
    exigir_todo = "--exigir-todo" in sys.argv  # en el pipeline no hay métricas opcionales
    umbrales = {k: v for k, v in json.loads((RAIZ / "docs/calidad/umbrales.json").read_text(encoding="utf-8")).items() if k[0] != "_"}
    m, falla = metricas(), False
    print("| Característica | Métrica | Umbral | Resultado | Estado |\n|---|---|---|---|---|")
    if exigir_todo and not (REP / "seguridad/composer-audit.json").exists():
        m.pop("sca_altas", None)  # sin el SCA de PHP, el dato está incompleto
    for nombre, u in umbrales.items():
        estricto = u.get("estricto")
        limite = f"{'<' if estricto else '≤'} {u['max']}" if "max" in u else f"≥ {u['min']}"
        valor = m.get(nombre)
        if valor is None:
            opcional = u.get("opcional") and not exigir_todo
            estado = "Sin dato (opcional)" if opcional else "FALTA"
            falla |= not opcional
        else:
            ok = (valor < u["max"] if estricto else valor <= u["max"]) if "max" in u else valor >= u["min"]
            estado = "Cumple" if ok else "NO CUMPLE"
            falla |= not ok
        texto = "—" if valor is None else f"{valor:.2f}".rstrip("0").rstrip(".") + (f" {u['unidad']}" if "unidad" in u else "")
        print(f"| {u['caracteristica']} | {nombre} | {limite} {u.get('unidad', '')} | {texto} | {estado} |")
    print(f"\nPuerta de calidad: {'RECHAZADA' if falla else 'APROBADA'}")
    return 1 if falla else 0


if __name__ == "__main__":
    sys.exit(main())
