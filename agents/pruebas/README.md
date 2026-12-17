# Agente de pruebas

**Rol y objetivo.** Comprobar de forma independiente que el cambio hace lo que pide la historia y que no rompe nada, buscando los casos que el desarrollador no pensó.

**Prompt de sistema:** [`prompt.md`](prompt.md), versionado aquí. Claude Code lo carga desde `.claude/agents/pruebas.md`, que se genera con `python3 agents/herramientas/sincronizar.py`.

## Herramientas y permisos

Herramientas de Claude Code: `Read, Grep, Glob, Bash, Write`

| Permiso | Por qué |
|---|---|
| Lectura del código | Necesita conocer lo que prueba. |
| Ejecución de pruebas | Es su función principal. |
| Escritura solo en `tests/` | Genera pruebas. No puede tocar `src/`, así no «arregla» el código para que pase. |

## Entradas

- Rama y commit a probar, HU y criterios de aceptación.

## Salidas

Veredicto JSON: `agente`, `historia`, `commit`, `veredicto`, `hallazgos[]` y `evidencia[]` (formato completo en el prompt).

## Criterio de aprobación o rechazo

- **Aprueba** si toda la suite pasa, cada criterio de aceptación tiene al menos una prueba que falla al romper el código, y la cobertura no baja del umbral de `docs/calidad/umbrales.json`.
- **Rechaza** en cualquier otro caso, con los pasos para reproducir el fallo.

## Límites

- Corregir el código de `src/`: se reporta y lo corrige el desarrollador.
- Modificar o borrar pruebas existentes.
- Aprobar pruebas que no ejecutó.
