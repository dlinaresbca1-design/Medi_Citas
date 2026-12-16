# ADR-007: Claude Code con subagentes

- **Estado:** Aceptada
- **Documentada:** 15/12/2026

## Contexto

El proyecto exige agentes con roles separados, permisos distintos y prompts versionados, y que ninguno apruebe su propio trabajo.

## Decisión

**Subagentes de Claude Code**. Cada agente se define en `agents/<nombre>/` y se carga desde `.claude/agents/`. Los permisos no dependen solo del prompt: hay una lista de herramientas por agente, un control que bloquea escrituras fuera de su carpeta (`alcance.py`) y el mismo control en el pipeline.

## Alternativas consideradas

| Alternativa | Por qué no |
|---|---|
| LangGraph o CrewAI | Dan más control del flujo, pero hay que programar el acceso a archivos, git y terminal, que aquí ya existe. |
| n8n | Cómodo para integrar servicios, no para editar y probar código. |
| GitHub Actions con un LLM | Necesita una clave de API guardada en el repositorio y cobra por ejecución. |

## Consecuencias

**A favor**

- Cada agente trabaja en su propio contexto: el revisor no ve el razonamiento del desarrollador.
- Los prompts se revisan como código.

**En contra**

- Depende de un proveedor.
- Las respuestas no son deterministas: por eso la puerta de calidad decide con cifras (`puerta_calidad.py`).
