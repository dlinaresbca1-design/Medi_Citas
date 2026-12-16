# Historial de cambios BDD — MediCita

## v1.0 — 02/12/2026 — Generación inicial

**Tipo:** generación completa. No existían artefactos BDD previos: `04_BDD` solo contenía `04 agente_BDD.md` y no había archivos `.feature` en el proyecto.

### Fuentes usadas

| Fuente | Versión o estado comprobado |
|---|---|
| `02_Historias_Usuario/SRS_PRD MediCita v1.0 — VALIDADO.md` | v1.0, ESTADO: VALIDADO (según el propio documento) |
| `02_Historias_Usuario/historias_usuario_final/HU-001 … HU-025` | 25 archivos, idénticos a `ER BD/historias_usuario_final` |
| `ER BD/database.sql` | Mismo contenido que el script generado por el agente ER/BD |
| `ER BD/modelo_entidad_relacion.svg` | Diagrama del mismo modelo |

No se modificó ninguna fuente.

### Artefactos creados

- `README.md`, `BDD_GHERKIN.md`, `MATRIZ_TRAZABILIDAD_BDD.md`, `CASOS_PRUEBA_BDD.md`, `HALLAZGOS_BDD.md` y `HISTORIAL_CAMBIOS_BDD.md`.
- `herramientas/validar_bdd.py`.
- 20 archivos `.feature` en 7 carpetas de módulo.

### Escenarios

- **Añadidos:** 153 (BDD-ACC-*, BDD-PAC-*, BDD-CAT-*, BDD-CIT-*, BDD-ATH-*, BDD-REP-* y BDD-TRV-*).
- **Modificados:** ninguno.
- **Obsoletos:** ninguno.

### Decisiones de esta versión

- **Consolidación:** los criterios repetidos en varias HU (roles no autorizados, sin sesión, información clínica, contraseña con hash, tiempo de respuesta, citas archivadas y no eliminación) se consolidaron en esquemas únicos. Cada archivo indica en su cabecera dónde quedaron sus criterios consolidados.
- **Idioma:** se usa Gherkin en español. La sección "Gherkin / BDD" de las HU, escrita con palabras clave en inglés, se tomó como referencia y no como fuente para copiar (H-10).

### Validaciones realizadas

| Validación | Herramienta | Resultado |
|---|---|---|
| Estructura Gherkin (idioma, palabras clave, esquemas, tablas) | `validar_bdd.py` (propio) | 0 errores en 20 archivos |
| Unicidad de identificadores `@BDD-` | `validar_bdd.py` | 153 IDs únicos |
| Etiquetas `@CA-` existentes en las HU | `validar_bdd.py` | 0 etiquetas inexistentes |
| Referencias a IDs en los `.md` | script de comprobación | 0 referencias a escenarios inexistentes |
| Capacidad del validador para detectar errores | archivo de prueba con errores inyectados | Detectó los 6 errores inyectados |
| Sintaxis con el parser oficial de Cucumber | — | NO REALIZADA (no instalado, sin red) |
| Ejecución de escenarios | — | NO EJECUTADO |

### Pendientes relevantes

- Responder las preguntas de `HALLAZGOS_BDD.md`; prioridad a H-01, H-02, H-06 y H-11 (ALTO).
- Desbloquear CA-016-06 (H-04).
- Elegir Behat o Cucumber JS y escribir las definiciones de pasos.
- Ejecutar `--dry-run` con el parser oficial.

## 09/12/2026 — Reorganización y ejecución con Cucumber

- Los `.feature` se movieron de `04_BDD/docs/pruebas/bdd/features/<módulo>/` a `features/` en la raíz, y esta documentación a `docs/bdd/`.
- Identificadores FR-0xx → RF-xx y NFR-0xx → RNF-xx; etiquetas `@prioridad-alta` → `@must` y `@prioridad-media` → `@should` (MoSCoW).
- Se agregaron `package.json` (con `@cucumber/cucumber` 13.3.0) y `cucumber.js`.
- Ejecución: 314 escenarios y 1861 pasos analizados por el parser oficial, 0 errores de sintaxis, todos los pasos *undefined*.
- `validar_bdd.py` lee las HU desde `docs/historias-usuario.md`: 0 errores.

## 09/12/2026 — Mejoras v1.3

- Nuevo `features/mejoras.feature`: 14 escenarios (2 esquemas, 6 filas) para RF-26 (recordatorio), RF-27 (lista de espera), RF-28 (indicador de inasistencias) y la agenda del día de RF-17 (CA-017-13 y CA-017-14).
- Totales: 21 archivos, 167 escenarios, 297/298 CA cubiertos; Cucumber analiza 332 escenarios sin errores de sintaxis.

## 11/12/2026 — Motivo de la consulta opcional

- El paciente ya no indica el motivo al reservar (HU-011 RN-07 y CA-13).
- `reservar_cita.feature`: los escenarios del paciente ya no escriben un motivo; se quita la fila «indicar el motivo» de BDD-CIT-011-10 y se agrega BDD-CIT-011-13.
- Totales: 168 escenarios, 298/299 CA cubiertos; Cucumber: 332 escenarios, 0 errores de sintaxis.

## 11/12/2026 — Feriados de Bolivia (v1.5)

- Nuevo `features/feriados.feature`: 8 escenarios (3 esquemas, 9 filas) para RF-29 y BR-014 (HU-029, CA-01 a CA-08).
- Totales: 22 archivos, 176 escenarios, 306/307 CA cubiertos; Cucumber: 346 escenarios, 0 errores de sintaxis.

## 15/12/2026 — El paciente ya no reprograma (v1.6)

- Solo el Personal administrativo reprograma citas; el paciente únicamente cancela (RF-14; HU-014 RN-07 y CA-13; HU-015 CA-07).
- `reprogramar_cita.feature`: los escenarios los ejecuta el Personal administrativo; BDD-CIT-014-01 pasa a escenario simple y BDD-CIT-014-09 a esquema con dos filas (cita propia y cita de otro).
- `consultar_citas.feature`: en BDD-CIT-015-03, la paciente solo puede cancelar. `feriados.feature`: en BDD-FER-029-06 reprograma el Personal administrativo.
- Totales sin cambios: 22 archivos, 176 escenarios, 306/307 CA cubiertos; Cucumber: 346 escenarios, 2038 pasos, 0 errores de sintaxis.
