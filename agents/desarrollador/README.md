# Agente de desarrollador

**Rol y objetivo.** Convertir una historia de usuario en código que cumpla sus criterios de aceptación y deje en verde sus escenarios BDD, con el cambio más pequeño posible.

**Prompt de sistema:** [`prompt.md`](prompt.md), versionado aquí. Claude Code lo carga desde `.claude/agents/desarrollador.md`, que se genera con `python3 agents/herramientas/sincronizar.py`.

## Herramientas y permisos

Herramientas de Claude Code: `Read, Grep, Glob, Edit, Write, Bash`

| Permiso | Por qué |
|---|---|
| Lectura del repositorio | Necesita entender el código y la especificación. |
| Escritura en `src/` y `tests/`, solo en su rama `agente/<hu>` | Es quien implementa. La rama propia limita el daño de un error. |
| Ejecución (PHP, Node, git local) | Debe comprobar su trabajo. Sin push ni merge. |

## Entradas

- Identificador de la HU, criterios de aceptación (`docs/historias-usuario.md`) y escenarios (`features/`).
- Si es una corrección: el veredicto JSON del agente que rechazó.

## Salidas

Rama y commit, archivos cambiados con una línea de motivo cada uno, comandos ejecutados con su resultado, y dudas o riesgos que deban mirar los revisores.

## Criterio de aprobación o rechazo

Entrega solo si las pruebas afectadas pasan. No decide si el cambio se integra: eso es de los revisores y del estudiante.

## Límites

- Escribir en `main`, hacer push o merge.
- Modificar los `.feature`, los umbrales de calidad, el pipeline o los prompts de `agents/`.
- Borrar, saltar o debilitar una prueba para que pase.
- Agregar dependencias sin señalarlo en la entrega.
