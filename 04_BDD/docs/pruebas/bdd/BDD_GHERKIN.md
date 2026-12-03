# Especificación BDD (Gherkin) — MediCita

Índice y síntesis de la especificación. Los escenarios completos están en los archivos `.feature`; este documento no los repite.

## 1. Alcance

Cubre los 25 requisitos funcionales de la versión 1 de MediCita (FR-001 a FR-025), sus 25 historias de usuario (HU-001 a HU-025) con sus 283 criterios de aceptación, las 13 reglas de negocio (BR-001 a BR-013) y los requisitos no funcionales que describen un comportamiento verificable (NFR-001, 002, 003, 005, 006, 007, 008 y 014).

Queda fuera lo que el SRS excluye de la v1: notificaciones y recordatorios, integraciones externas salvo el correo, consulta del archivo, aplicaciones móviles, entrega de la historia clínica y facturación. También quedan fuera los NFR que se verifican por inspección, demostración o monitoreo (ver matriz, sección 3).

## 2. Fuentes

| Fuente | Ruta | Estado |
|---|---|---|
| SRS/PRD MediCita v1.0 | `02_Historias_Usuario/SRS_PRD MediCita v1.0 — VALIDADO.md` | VALIDADO (idéntico a las copias de `01_PRD` y `ER BD`) |
| Historias de usuario HU-001 a HU-025 | `02_Historias_Usuario/historias_usuario_final/` | Versión final (idénticas a la copia de `ER BD/historias_usuario_final`) |
| Lista de módulos | `02_Historias_Usuario/lista_historia_usuario_final.md` | Usada para agrupar los `.feature` |
| Modelo entidad-relación | `ER BD/modelo_entidad_relacion.svg` | Referencia de nombres y estados |
| Script de base de datos | `ER BD/database.sql` | Referencia de restricciones (BR-001, BR-002, FR-009, BR-008) |

## 3. Actores y módulos

Actores: Administrador, Personal administrativo, Médico, Contabilidad, Paciente, visitante sin cuenta y el sistema (proceso de archivado).

| Módulo (lista de HU) | Carpeta | Archivos `.feature` | HU |
|---|---|---|---|
| Accesos y usuarios | `features/accesos_usuarios/` | `autenticacion`, `control_acceso_roles`, `gestion_usuarios`, `restablecer_contrasena` | 001, 002, 003, 024 |
| Pacientes | `features/pacientes/` | `autorregistro_paciente`, `registro_asistido_pacientes` | 004, 005 |
| Catálogos y disponibilidad | `features/catalogos_disponibilidad/` | `centros_especialidades`, `medicos`, `horarios_atencion`, `consultar_disponibilidad` | 006 a 010 |
| Citas | `features/citas/` | `reservar_cita`, `cancelar_cita`, `reprogramar_cita`, `consultar_citas` | 011 a 016 |
| Atención médica e historial | `features/atencion_historial/` | `agenda_atencion_medica`, `historial_citas`, `archivar_registros` | 017 a 020, 025 |
| Reportes | `features/reportes/` | `reportes` | 021 a 023 |
| Transversal | `features/transversal/` | `conservacion_registros`, `rendimiento` | BR-008, NFR-002 |

## 4. Reglas de negocio y dónde se verifican

| Regla | Comportamiento | Escenarios principales |
|---|---|---|
| BR-001 | Una cita Confirmada por paciente y día | BDD-CIT-011-03/04/05, BDD-CIT-014-02/06 |
| BR-002 | Una cita activa por médico y franja, también en concurrencia | BDD-CAT-010-02, BDD-CIT-011-06/07, BDD-CIT-014-07 |
| BR-003 | Cancelar o reprogramar hasta 2 h antes | BDD-CIT-013-02, BDD-CIT-014-04 |
| BR-004 | Un médico, un único centro | BDD-CAT-008-01/03 |
| BR-005 | Gestión reservada al Administrador | BDD-ACC-002-01 |
| BR-006 | Personal administrativo sin información clínica | BDD-ACC-002-05, BDD-PAC-005-08 |
| BR-007 | Solo el médico asignado registra atención y estado | BDD-ATH-018-02, BDD-ATH-019-02 |
| BR-008 | Desactivar, no eliminar; las citas se conservan | BDD-TRV-008-01/02, BDD-CIT-013-05, BDD-ATH-025-02 |
| BR-009 | Sin reservas en el pasado ni fuera de horario | BDD-CAT-009-07, BDD-CAT-010-03/04, BDD-CIT-011-08 |
| BR-010 | Acceso según rol | BDD-ACC-002-01..04 |
| BR-011 | Información clínica solo para el médico que atendió | BDD-ACC-002-05/06/07, BDD-ATH-020-04/05 |
| BR-012 | Reportes solo para Administrador y Contabilidad | BDD-ACC-002-01 (Ejemplos de reportes) |
| BR-013 | Reportes y exportaciones sin información clínica | BDD-REP-021-05, BDD-ACC-002-08 |

Estados de la cita usados en los escenarios (SRS sección 3, `citas.estado` en `database.sql`): Confirmada, Atendida, Cancelada, No asistió y Reprogramada.

## 5. Convenciones

- **Idioma:** cada archivo empieza con `# language: es` y usa solo palabras clave en español: `Característica`, `Antecedentes`, `Regla`, `Escenario`, `Esquema del escenario`, `Ejemplos`, `Dado`, `Cuando`, `Entonces`, `Y`, `Pero`.
- **Identificadores:** `BDD-<MÓDULO>-<HU>-<nn>`, con módulos ACC (accesos y usuarios), PAC (pacientes), CAT (catálogos y disponibilidad), CIT (citas), ATH (atención e historial), REP (reportes) y TRV (transversal). El caso de prueba conserva el número: `CP-<MÓDULO>-<HU>-<nn>`.
- **Etiquetas de trazabilidad:** `@HU-011`, `@FR-011` (en la Característica), `@CA-011-03` (criterio de aceptación: HU y número del CA), `@BR-001`, `@NFR-008`. Cuando un esquema reúne criterios de varias HU, las etiquetas van en cada bloque `Ejemplos`.
- **Etiquetas de tipo:** `@positivo`, `@negativo`, `@limite`, `@permisos`, `@cambio-estado`, `@integridad`, `@concurrencia`, `@idempotencia`, `@error-servicio-externo`, `@no-funcional`, `@rendimiento`, `@inspeccion-bd`, `@tecnico`.
- **Prioridad:** `@prioridad-alta` o `@prioridad-media`, tomada de la prioridad del FR en el SRS (los escenarios de seguridad de datos clínicos son siempre altos).
- **Estado:** `@pendiente-validacion` marca escenarios cuyo resultado depende de un supuesto [I]/[PR] o de un dato pendiente (ver HALLAZGOS).
- **Tiempo:** los escenarios que dependen de la hora fijan el reloj (`Dado que la fecha y hora actual del sistema es "…" en la zona "America/La_Paz"`). Fechas en formato dd/mm/aaaa y horas de 24 h (SRS 6.3).
- **Consolidación:** los criterios repetidos en muchas HU (rol no autorizado, sin sesión, información clínica, contraseña con hash, tiempo de respuesta, citas archivadas, no eliminar) se escriben una sola vez como `Esquema del escenario`, con un bloque `Ejemplos` etiquetado por HU. Cada archivo indica en su cabecera dónde quedaron sus criterios consolidados.

## 6. Resumen de escenarios

| Módulo | Archivos | Escenarios | De ellos, esquemas | Filas de Ejemplos |
|---|---|---|---|---|
| Accesos y usuarios | 4 | 34 | 11 | 75 |
| Pacientes | 2 | 16 | 6 | 16 |
| Catálogos y disponibilidad | 4 | 28 | 12 | 29 |
| Citas | 4 | 32 | 15 | 48 |
| Atención médica e historial | 3 | 25 | 4 | 19 |
| Reportes | 1 | 15 | 5 | 16 |
| Transversal | 2 | 3 | 2 | 13 |
| **Total** | **20** | **153** | **55** | **216** |

Un esquema se ejecuta una vez por fila de Ejemplos: al automatizarse, los 153 escenarios equivalen a 98 escenarios simples + 216 ejecuciones de esquemas = 314 ejecuciones.

Los escenarios están **diseñados y generados**; su estructura fue revisada con un validador propio (ver README). No están automatizados ni ejecutados.

## 7. Supuestos

Los escenarios no agregan supuestos nuevos: usan los marcados [I] o [PR] en las HU y los S-01 a S-11 de `database.sql`. Los que afectan el resultado esperado están etiquetados `@pendiente-validacion` y explicados en `HALLAZGOS_BDD.md` (H-03, H-05, H-07, H-08, H-09, H-11 a H-16, H-20).

## 8. Limitaciones

- La validación de sintaxis se hizo con un validador estructural propio, no con el parser oficial de Cucumber (no instalado y sin red para instalarlo).
- No hay definiciones de pasos: el backend es Laravel 13 con PHPUnit y el frontend Quasar sin pruebas; ninguno tiene Cucumber ni Behat configurado.
- NFR-002 y NFR-001 están escritos en Gherkin para trazabilidad, pero se verifican con prueba de carga y prueba cronometrada con usuarios.
- CA-016-06 no tiene escenario (bloqueado, H-04).
