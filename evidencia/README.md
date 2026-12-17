# Evidencia de ejecución

## Agentes

Tres historias completas, ejecutadas el 15 y 16/12/2026 con subagentes de Claude (modelo Claude Opus 5.5). Cada agente recibió como instrucciones su `agents/<nombre>/prompt.md`.

| Historia | Desarrollador | Control de alcance | Pruebas | Seguridad | Calidad |
|---|---|---|---|---|---|
| [HU-003](agentes/HU-003/) Administrador inicial sin contraseña en el código | 2 entregas | **Rechazado**, luego pasa | **Rechazado**, luego aprobado | Aprobado dos veces | Aprobado |
| [HU-004](agentes/HU-004/) Bloqueo del captcha y límites por ruta | 1 entrega | Pasa | Aprobado | Aprobado | Puerta **rechazada** por sí sola; aprobada junto con HU-001 |
| [HU-001](agentes/HU-001/) Límite de contraseñas, registro sin fuga de datos y cabeceras | 2 entregas | Pasa | **Rechazado**, luego aprobado | **Rechazado**, luego aprobado | Aprobado |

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
| [`pipeline/02-puerta-aprobada.md`](pipeline/02-puerta-aprobada.md) | La misma puerta en verde después del ciclo (local) |
| [`pipeline/carga.json`](pipeline/carga.json), [`pipeline/accesibilidad.json`](pipeline/accesibilidad.json) | Resultados de carga y accesibilidad |

**Ejecuciones en GitHub Actions**

- **En rojo:** [ejecución 49922330593](https://github.com/dlinaresbca1-design/Medi_Citas/actions/runs/49922330593), 16/12/2026. La puerta de calidad bloqueó por `pruebas_fallidas` = 1 y `sca_altas` = 81, y no se construyó la imagen.
- **En verde:** [ejecución 49969655639](https://github.com/dlinaresbca1-design/Medi_Citas/actions/runs/49969655639), 16/12/2026. Pasaron los cuatro trabajos: pruebas, seguridad, puerta de calidad (11 de 11 métricas) e imagen Docker con ZAP. Tras limpiar el historial volvió a pasar: [ejecución 49974404386](https://github.com/dlinaresbca1-design/Medi_Citas/actions/runs/49974404386), 17/12/2026.

## Seguridad

Reportes de `npm audit`, Semgrep y Wapiti, antes y después: [`seguridad/`](seguridad/). Se explican en [`docs/seguridad/hallazgos.md`](../docs/seguridad/hallazgos.md).
