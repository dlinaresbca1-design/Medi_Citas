# Evidencia de ejecución

## Agentes

Tres historias completas, ejecutadas el 15 y 16/12/2026 con subagentes de Claude (modelo Claude Opus 5.5). Cada agente recibió como instrucciones su `agents/<nombre>/prompt.md`.

<!-- TABLA -->

**Qué es cada archivo.** Los `.json` son los veredictos que entregó cada agente, con los textos largos abreviados y sin quitar hallazgos. Los `.md` resumen la entrega del desarrollador y los controles automáticos. **No son transcripciones paso a paso:** el entorno donde se ejecutaron no las guardó. Los commits con el trailer `Agente:` permiten comprobar lo que hizo cada uno (`git log --grep "Agente:"`).

Para generar transcripciones completas en tu equipo, ejecuta el agente con Claude Code desde la terminal y guarda su salida.

### Un revisor rechazó al desarrollador

- **HU-003**, [rechazo del agente de pruebas](agentes/HU-003/4-pruebas-RECHAZO.json): al fusionar, la instalación con Docker fallaba. Se agregaron las variables que faltaban, el desarrollador [corrigió su rama](agentes/HU-003/5-desarrollador-correccion.md) y la [segunda revisión](agentes/HU-003/7-pruebas-segunda.json) aprobó.
- **HU-001**, rechazada por [seguridad](agentes/HU-001/2-seguridad-RECHAZO.json) y por [pruebas](agentes/HU-001/4-pruebas-RECHAZO.json): un byte nulo evitaba el límite de contraseñas.

### El estudiante corrigió una decisión de un agente

Ver [`decision-estudiante.md`](decision-estudiante.md).

## Pipeline

| Archivo | Qué muestra |
|---|---|
| [`pipeline/01-puerta-rechazada.md`](pipeline/01-puerta-rechazada.md) | Puerta de calidad en rojo antes del ciclo (local) |
<!-- PIPELINE -->

## Seguridad

Reportes de `npm audit`, Semgrep y Wapiti, antes y después: [`seguridad/`](seguridad/). Se explican en [`docs/seguridad/hallazgos.md`](../docs/seguridad/hallazgos.md).
