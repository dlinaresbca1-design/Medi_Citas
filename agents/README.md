# Sistema de agentes

Cinco agentes con roles y permisos separados. **Ninguno aprueba su propio trabajo** y la integración la decide el estudiante.

| Agente | Responsabilidad | Escribe en | Decide |
|---|---|---|---|
| [Desarrollador](desarrollador/README.md) | Implementa una historia | `src/`, `tests/unit`, `tests/integration`, en su rama | No |
| [Pruebas](pruebas/README.md) | Ejecuta y agrega pruebas | `tests/` | Aprueba o rechaza |
| [Seguridad](seguridad/README.md) | Revisa el cambio contra STRIDE y ASVS | Nada | Aprueba o rechaza |
| [Calidad](calidad/README.md) | Compara métricas con los umbrales | Nada | Aprueba o rechaza |
| [Documentación](documentacion/README.md) | Trazabilidad, ADR y README | `docs/` | No |

El [orquestador](orquestador/README.md) reparte los encargos. No revisa ni aprueba.

## Cómo pasa una historia por el ciclo

```mermaid
flowchart TB
    H["Historia de usuario<br/>con sus escenarios BDD"] --> P0{{"Control humano 1<br/>El estudiante elige la historia<br/>y fija los criterios"}}
    P0 --> D["Desarrollador<br/>rama agente/hu-xxx"]
    D --> AL{"alcance.py<br/>¿escribió solo donde puede?"}
    AL -->|No| D
    AL -->|Sí| T{"Pruebas"}
    T -->|RECHAZADO| D
    T -->|APROBADO| S{"Seguridad"}
    S -->|RECHAZADO| D
    S -->|APROBADO| Q{"Calidad<br/>puerta_calidad.py"}
    Q -->|RECHAZADO| D
    Q -->|APROBADO| DOC["Documentación"]
    DOC --> PR["Pull request y pipeline"]
    PR --> P2{{"Control humano 2<br/>El estudiante lee el cambio<br/>y los veredictos"}}
    P2 -->|Rechaza o corrige| D
    P2 -->|Aprueba| M["Merge a main"]
```

Si una historia da tres vueltas sin aprobarse, el ciclo se detiene y decide el estudiante.

## Puntos de control humano

| Punto | Qué decide el estudiante |
|---|---|
| Antes de empezar | Qué historia se desarrolla y con qué criterios de aceptación |
| Durante | Desempata si dos agentes no coinciden y decide las preguntas que dejan abiertas |
| Riesgos | Solo él puede aceptar un riesgo de seguridad; se registra en `docs/seguridad/hallazgos.md` |
| Antes del merge | Lee el diff y los veredictos, y aprueba o rechaza el pull request |

## Cómo se hacen cumplir los límites

1. **Herramientas.** Cada agente declara las suyas en `.claude/agents/<nombre>.md`. Los de solo lectura no tienen `Edit` ni `Write`.
2. **Hook.** Antes de cada escritura, `herramientas/alcance.py` la bloquea si está fuera de la carpeta del agente.
3. **Revisión por commits.** El pipeline repite el control. Cada commit de un agente termina con `Agente: <nombre>`.
4. **Rama protegida.** `main` solo cambia por pull request con el pipeline en verde.

## Plataforma

**Claude Code con subagentes.** Cada uno trabaja en un contexto propio, así que el revisor no hereda las suposiciones del desarrollador, y ya dispone de archivos, git y terminal. Alternativas y motivos: [ADR-007](../docs/arquitectura/adr/ADR-007-plataforma-agentes.md).

## Uso

```bash
python3 agents/herramientas/sincronizar.py          # después de editar un prompt.md
python3 agents/herramientas/alcance.py --base main  # revisa los commits de los agentes
SEMGREP_RULES=ruta agents/herramientas/metricas.sh  # genera las métricas
python3 agents/herramientas/puerta_calidad.py       # compara con los umbrales
```

Dentro de Claude Code, en la raíz del repositorio: «Usa el agente desarrollador para implementar HU-0xx en la rama agente/hu-0xx», y después cada revisor sobre el commit resultante. Los resultados de las historias ya procesadas están en [`evidencia/agentes/`](../evidencia/README.md).
