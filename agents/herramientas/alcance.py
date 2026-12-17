#!/usr/bin/env python3
"""Comprueba que un agente solo escribe donde tiene permiso.

Dos usos, para no depender de que el modelo obedezca su prompt:
  - Hook de Claude Code (--hook): recibe por stdin la llamada a Edit/Write y
    termina con código 2 para bloquearla.
  - Pipeline o revisión manual (--base main): revisa los archivos que cambió la
    rama. Solo mira los commits cuyo mensaje lleva "Agente: <nombre>".
"""
import argparse
import json
import os
import subprocess
import sys

PERMITIDO = {
    "desarrollador": ("src/", "tests/unit/", "tests/integration/"),
    "pruebas": ("tests/",),
    "documentacion": ("docs/",),
    "seguridad": (),
    "calidad": (),
}


def permitido(agente: str, ruta: str) -> bool:
    ruta = os.path.normpath(ruta).replace(os.sep, "/")
    if os.path.basename(ruta).startswith(".env") and not ruta.endswith(".env.example"):
        return False
    return ruta.startswith(PERMITIDO[agente]) if PERMITIDO[agente] else False


def git(*args: str) -> str:
    return subprocess.run(["git", *args], check=True, capture_output=True, text=True).stdout


def como_hook(agente: str) -> int:
    datos = json.load(sys.stdin)
    raiz = os.path.realpath(git("rev-parse", "--show-toplevel").strip())
    ruta = os.path.relpath(os.path.realpath(datos["tool_input"]["file_path"]), raiz)
    if permitido(agente, ruta):
        return 0
    print(f"BLOQUEADO: el agente «{agente}» no puede escribir en {ruta}.", file=sys.stderr)
    return 2


def como_revision(base: str) -> int:
    malos = []
    for commit in git("rev-list", "--no-merges", f"{base}..HEAD").split():
        agente = git("log", "-1", "--format=%(trailers:key=Agente,valueonly)", commit).strip()
        if not agente:
            continue
        if agente not in PERMITIDO:
            malos.append(f"{commit[:8]}: agente desconocido «{agente}»")
            continue
        for ruta in git("diff-tree", "--no-commit-id", "--name-only", "-r", commit).splitlines():
            if not permitido(agente, ruta):
                malos.append(f"{commit[:8]}: «{agente}» escribió en {ruta}")
    print("\n".join(malos) or "Todos los commits de agentes están dentro de su alcance.")
    return 1 if malos else 0


if __name__ == "__main__":
    p = argparse.ArgumentParser()
    p.add_argument("--agente", choices=sorted(PERMITIDO))
    p.add_argument("--hook", action="store_true")
    p.add_argument("--base", default="main")
    a = p.parse_args()
    sys.exit(como_hook(a.agente) if a.hook else como_revision(a.base))
