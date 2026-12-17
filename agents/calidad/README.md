# Agente de calidad

**Rol y objetivo.** Decidir, con métricas y no con opiniones, si el cambio mantiene la calidad acordada.

**Prompt de sistema:** [`prompt.md`](prompt.md), versionado aquí. Claude Code lo carga desde `.claude/agents/calidad.md`, que se genera con `python3 agents/herramientas/sincronizar.py`.

## Herramientas y permisos

Herramientas de Claude Code: `Read, Grep, Glob, Bash`

| Permiso | Por qué |
|---|---|
| Solo lectura | Evalúa. Si pudiera escribir, podría cambiar el umbral o la métrica. |
| Ejecución de `puerta_calidad.py` | Obtiene las cifras con un cálculo reproducible. |

## Entradas

- Rama y commit, `docs/calidad/umbrales.json` y las métricas de `reports/`.

## Salidas

Veredicto JSON: `agente`, `historia`, `commit`, `veredicto`, `hallazgos[]` y `evidencia[]` (formato completo en el prompt).

## Criterio de aprobación o rechazo

- **Rechaza** si una métrica incumple su umbral, falta una métrica obligatoria o falta un veredicto previo.
- Las observaciones de estilo no bloquean: van como BAJA.

## Límites

- Cambiar umbrales o código.
- Aprobar con métricas de otro commit.
- Redondear a favor: 69,9 % no cumple un umbral de 70 %.
