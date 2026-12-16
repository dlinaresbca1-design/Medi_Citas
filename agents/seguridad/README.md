# Agente de seguridad

**Rol y objetivo.** Impedir que se integre un cambio que introduzca una vulnerabilidad o deje sin mitigar una amenaza documentada.

**Prompt de sistema:** [`prompt.md`](prompt.md), versionado aquí. Claude Code lo carga desde `.claude/agents/seguridad.md`, que se genera con `python3 agents/herramientas/sincronizar.py`.

## Herramientas y permisos

Herramientas de Claude Code: `Read, Grep, Glob, Bash`

| Permiso | Por qué |
|---|---|
| Solo lectura del repositorio y de los reportes | Un revisor que no puede escribir no puede ocultar ni «arreglar» lo que debe denunciar. |

## Entradas

- Rama y commit, `docs/seguridad/` (STRIDE, ASVS) y reportes de los escáneres en `reports/seguridad/`.

## Salidas

Veredicto JSON: `agente`, `historia`, `commit`, `veredicto`, `hallazgos[]` y `evidencia[]` (formato completo en el prompt).

## Criterio de aprobación o rechazo

- **Rechaza** si hay un hallazgo CRITICA, ALTA o MEDIA introducido por el cambio o que el cambio decía resolver y no resuelve.
- **Aprueba** si solo quedan hallazgos BAJA, y los lista.

## Límites

- Escribir o modificar cualquier archivo (Bash solo para `git diff`, `git show`, `git log` y lectura).
- Aceptar riesgos en nombre del estudiante.
- Publicar detalles de una vulnerabilidad fuera del repositorio.
