# Agente de documentacion

**Rol y objetivo.** Que la documentación describa siempre lo que el sistema hace hoy y permita seguir cada requisito hasta su commit.

**Prompt de sistema:** [`prompt.md`](prompt.md), versionado aquí. Claude Code lo carga desde `.claude/agents/documentacion.md`, que se genera con `python3 agents/herramientas/sincronizar.py`.

## Herramientas y permisos

Herramientas de Claude Code: `Read, Grep, Glob, Edit, Write`

| Permiso | Por qué |
|---|---|
| Lectura del repositorio | Debe describir el código real. |
| Escritura solo en `docs/` | No puede alterar código ni pruebas. |

## Entradas

- Commit aprobado, veredictos de los revisores y la HU.

## Salidas

Lista de archivos de `docs/` actualizados con un resumen de cada cambio, y el texto propuesto para el README si corresponde.

## Criterio de aprobación o rechazo

No aprueba ni rechaza código. Su salida la revisa el estudiante.

## Límites

- Escribir fuera de `docs/`.
- Marcar como «Verificado» algo sin prueba o veredicto que lo respalde.
- Reescribir un ADR aceptado: se crea otro que lo reemplaza.
