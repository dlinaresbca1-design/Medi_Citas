#!/usr/bin/env python3
"""Copia agents/<nombre>/prompt.md al cuerpo de .claude/agents/<nombre>.md.

Con --comprobar no escribe: falla si alguno está desactualizado (lo usa el pipeline).
"""
import pathlib
import sys

raiz = pathlib.Path(__file__).resolve().parents[2]
desfasados = []
for prompt in sorted(raiz.glob("agents/*/prompt.md")):
    destino = raiz / ".claude" / "agents" / f"{prompt.parent.name}.md"
    cabecera, _, _ = destino.read_text(encoding="utf-8").partition("-->\n\n")
    nuevo = f"{cabecera}-->\n\n{prompt.read_text(encoding='utf-8')}"
    if destino.read_text(encoding="utf-8") != nuevo:
        desfasados.append(destino.name)
        if "--comprobar" not in sys.argv:
            destino.write_text(nuevo, encoding="utf-8")
print(("Desactualizados: " if desfasados else "Prompts sincronizados. ") + ", ".join(desfasados))
sys.exit(1 if desfasados and "--comprobar" in sys.argv else 0)
