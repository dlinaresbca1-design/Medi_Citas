# Matriz de trazabilidad BDD — MediCita

Generada el 02/12/2026 a partir de las etiquetas de los archivos `.feature` (script `validar_bdd.py`). La cobertura es **documental**: indica que existe al menos un escenario diseñado, no que se haya ejecutado. Ningún escenario está automatizado ni ejecutado (estado NO EJECUTADO).

Fuentes: SRS/PRD MediCita v1.3, HU-001 a HU-028 (`docs/historias-usuario.md`; RF-26 a RF-28 y HU-026 a HU-028 agregados el 09/12/2026) (`02_Historias_Usuario/historias_usuario_final`), modelo ER y `database/schema.sql` (`ER BD`). La relación HU ↔ RF es 1:1 con el mismo número (HU-011 ↔ RF-11), según el título y el contenido de cada HU.

## 1. Requisitos funcionales e historias de usuario

| RF | HU | Título | Prioridad SRS | CA en la HU | CA con escenario | Estado | Escenarios | CA pendientes de validación | Observaciones |
|---|---|---|---|---|---|---|---|---|---|
| RF-01 | HU-001 | Iniciar y cerrar sesión | Must | 10 | 10 | CUBIERTO | BDD-ACC-001-01, BDD-ACC-001-02, BDD-ACC-001-03, BDD-ACC-001-04, BDD-ACC-001-05, BDD-ACC-001-06, BDD-ACC-001-07, BDD-ACC-001-08, BDD-ACC-001-09, BDD-ACC-001-10 | CA-001-05 |  |
| RF-02 | HU-002 | Restringir acceso por rol | Must | 12 | 12 | CUBIERTO | BDD-ACC-002-01, BDD-ACC-002-02, BDD-ACC-002-03, BDD-ACC-002-04, BDD-ACC-002-05, BDD-ACC-002-06, BDD-ACC-002-07, BDD-ACC-002-08 | — |  |
| RF-03 | HU-003 | Gestionar usuarios | Must | 10 | 10 | CUBIERTO | BDD-ACC-001-10, BDD-ACC-002-01, BDD-ACC-003-01, BDD-ACC-003-02, BDD-ACC-003-03, BDD-ACC-003-04, BDD-ACC-003-05, BDD-ACC-003-06, BDD-ACC-003-07, BDD-TRV-008-01 | CA-003-02 |  |
| RF-04 | HU-004 | Autorregistro y actualización de datos del paciente | Must | 11 | 11 | CUBIERTO | BDD-ACC-001-10, BDD-PAC-004-01, BDD-PAC-004-02, BDD-PAC-004-03, BDD-PAC-004-04, BDD-PAC-004-05, BDD-PAC-004-06, BDD-PAC-004-07, BDD-PAC-004-08 | CA-004-02, CA-004-06, CA-004-08 |  |
| RF-05 | HU-005 | Registrar y editar pacientes | Must | 11 | 11 | CUBIERTO | BDD-ACC-002-01, BDD-PAC-005-01, BDD-PAC-005-02, BDD-PAC-005-03, BDD-PAC-005-04, BDD-PAC-005-05, BDD-PAC-005-06, BDD-PAC-005-07, BDD-PAC-005-08, BDD-TRV-008-01 | CA-005-02, CA-005-10 |  |
| RF-06 | HU-006 | Gestionar centros médicos | Must | 8 | 8 | CUBIERTO | BDD-ACC-002-01, BDD-CAT-006-01, BDD-CAT-006-02, BDD-CAT-006-03, BDD-CAT-006-04, BDD-CAT-006-05, BDD-CAT-006-06, BDD-TRV-008-01 | CA-006-02 |  |
| RF-07 | HU-007 | Gestionar especialidades | Must | 8 | 8 | CUBIERTO | BDD-ACC-002-01, BDD-CAT-006-02, BDD-CAT-006-03, BDD-CAT-006-04, BDD-CAT-006-05, BDD-CAT-006-06, BDD-CAT-007-01, BDD-TRV-008-01 | CA-007-02 |  |
| RF-08 | HU-008 | Gestionar médicos | Must | 9 | 9 | CUBIERTO | BDD-ACC-002-01, BDD-CAT-008-01, BDD-CAT-008-02, BDD-CAT-008-03, BDD-CAT-008-04, BDD-CAT-008-05, BDD-CAT-008-06, BDD-CAT-008-07, BDD-TRV-008-01 | — |  |
| RF-09 | HU-009 | Gestionar horarios de atención | Must | 10 | 10 | CUBIERTO | BDD-ACC-002-01, BDD-CAT-009-01, BDD-CAT-009-02, BDD-CAT-009-03, BDD-CAT-009-04, BDD-CAT-009-05, BDD-CAT-009-06, BDD-CAT-009-07 | — |  |
| RF-10 | HU-010 | Consultar disponibilidad | Must | 10 | 10 | CUBIERTO | BDD-ACC-002-01, BDD-CAT-010-01, BDD-CAT-010-02, BDD-CAT-010-03, BDD-CAT-010-04, BDD-CAT-010-05, BDD-CAT-010-06, BDD-CAT-010-07, BDD-TRV-002-01 | CA-010-10 |  |
| RF-11 | HU-011 | Reservar cita | Must | 13 | 13 | CUBIERTO | BDD-CIT-011-01, BDD-CIT-011-02, BDD-CIT-011-03, BDD-CIT-011-04, BDD-CIT-011-05, BDD-CIT-011-06, BDD-CIT-011-07, BDD-CIT-011-08, BDD-CIT-011-09, BDD-CIT-011-10, BDD-CIT-011-13 | — |  |
| RF-12 | HU-012 | Reservar cita asistida | Must | 11 | 11 | CUBIERTO | BDD-ACC-002-01, BDD-CIT-011-03, BDD-CIT-011-05, BDD-CIT-011-06, BDD-CIT-011-07, BDD-CIT-011-08, BDD-CIT-011-10, BDD-CIT-012-01, BDD-CIT-012-02, BDD-PAC-005-08 | — |  |
| RF-13 | HU-013 | Cancelar cita | Must | 11 | 11 | CUBIERTO | BDD-ACC-002-01, BDD-CIT-011-05, BDD-CIT-013-01, BDD-CIT-013-02, BDD-CIT-013-03, BDD-CIT-013-04, BDD-CIT-013-05 | — |  |
| RF-14 | HU-014 | Reprogramar cita | Must | 14 | 14 | CUBIERTO | BDD-ACC-002-01, BDD-CIT-014-01, BDD-CIT-014-02, BDD-CIT-014-03, BDD-CIT-014-04, BDD-CIT-014-05, BDD-CIT-014-06, BDD-CIT-014-07, BDD-CIT-014-08, BDD-CIT-014-09 | — |  |
| RF-15 | HU-015 | Consultar mis citas | Must | 11 | 11 | CUBIERTO | BDD-ACC-002-01, BDD-ACC-002-04, BDD-ACC-002-07, BDD-ATH-025-03, BDD-CIT-015-01, BDD-CIT-015-02, BDD-CIT-015-03, BDD-TRV-002-01 | CA-015-11 |  |
| RF-16 | HU-016 | Buscar y consultar citas | Should | 13 | 12 | PARCIAL | BDD-ACC-002-01, BDD-ACC-002-05, BDD-ATH-025-03, BDD-CIT-015-03, BDD-CIT-016-01, BDD-CIT-016-02, BDD-CIT-016-03, BDD-TRV-002-01 | CA-016-13 | CA-016-06 BLOQUEADO: su resultado dice «según se defina» (H-04) |
| RF-17 | HU-017 | Consultar agenda del médico | Must | 14 | 14 | CUBIERTO | BDD-ACC-002-01, BDD-ACC-002-05, BDD-ATH-017-01, BDD-ATH-017-02, BDD-ATH-017-03, BDD-ATH-017-04, BDD-ATH-017-05, BDD-ATH-025-03, BDD-TRV-002-01, BDD-MEJ-017-01, BDD-MEJ-017-02 | CA-017-12 |  CA-13 y CA-14: agenda del día (v1.3) |
| RF-18 | HU-018 | Registrar atención médica | Must | 12 | 12 | CUBIERTO | BDD-ACC-002-01, BDD-ACC-002-05, BDD-ATH-017-03, BDD-ATH-018-01, BDD-ATH-018-02, BDD-ATH-018-03, BDD-ATH-018-04, BDD-ATH-018-05 | CA-018-05 |  |
| RF-19 | HU-019 | Marcar inasistencia | Should | 10 | 10 | CUBIERTO | BDD-ACC-002-01, BDD-ACC-002-04, BDD-ATH-017-03, BDD-ATH-018-03, BDD-ATH-019-01, BDD-ATH-019-02, BDD-ATH-019-03, BDD-CIT-011-05 | CA-019-07 |  |
| RF-20 | HU-020 | Consultar historial de citas | Should | 13 | 13 | CUBIERTO | BDD-ACC-002-01, BDD-ATH-020-01, BDD-ATH-020-02, BDD-ATH-020-03, BDD-ATH-020-04, BDD-ATH-020-05, BDD-ATH-025-03, BDD-TRV-002-01 | CA-020-06, CA-020-07, CA-020-13 |  |
| RF-21 | HU-021 | Reporte de citas | Should | 14 | 14 | CUBIERTO | BDD-ACC-002-01, BDD-ATH-025-03, BDD-REP-021-01, BDD-REP-021-02, BDD-REP-021-03, BDD-REP-021-04, BDD-REP-021-05, BDD-TRV-002-01 | CA-021-14 |  |
| RF-22 | HU-022 | Reporte de pacientes atendidos | Should | 13 | 13 | CUBIERTO | BDD-ACC-002-01, BDD-ATH-025-03, BDD-REP-021-05, BDD-REP-022-01, BDD-REP-022-02, BDD-REP-022-03, BDD-REP-022-04, BDD-REP-022-05, BDD-TRV-002-01 | CA-022-02, CA-022-03, CA-022-04, CA-022-13 |  |
| RF-23 | HU-023 | Exportar reportes | Should | 12 | 12 | CUBIERTO | BDD-ACC-002-01, BDD-REP-021-05, BDD-REP-023-01, BDD-REP-023-02, BDD-REP-023-03, BDD-REP-023-04, BDD-REP-023-05, BDD-TRV-002-01 | CA-023-12 |  |
| RF-24 | HU-024 | Restablecer contraseña por correo | Should | 14 | 14 | CUBIERTO | BDD-ACC-001-10, BDD-ACC-024-01, BDD-ACC-024-02, BDD-ACC-024-03, BDD-ACC-024-04, BDD-ACC-024-05, BDD-ACC-024-06, BDD-ACC-024-07, BDD-ACC-024-08, BDD-ACC-024-09 | CA-024-04, CA-024-05, CA-024-10, CA-024-13 |  |
| RF-25 | HU-025 | Archivar registros vencidos | Should | 12 | 12 | CUBIERTO | BDD-ATH-025-01, BDD-ATH-025-02, BDD-ATH-025-03, BDD-ATH-025-04, BDD-ATH-025-05, BDD-ATH-025-06, BDD-ATH-025-07 | — |  |
| RF-26 | HU-026 | Recordatorio de cita | Could | 4 | 4 | CUBIERTO | BDD-MEJ-026-01, BDD-MEJ-026-02, BDD-MEJ-026-03 | — | Mejora v1.3 |
| RF-27 | HU-027 | Lista de espera | Could | 6 | 6 | CUBIERTO | BDD-MEJ-027-01, BDD-MEJ-027-02, BDD-MEJ-027-03, BDD-MEJ-027-04, BDD-MEJ-027-05, BDD-MEJ-027-06 | — | Mejora v1.3 |
| RF-28 | HU-028 | Indicador de inasistencias | Could | 3 | 3 | CUBIERTO | BDD-MEJ-028-01, BDD-MEJ-028-02, BDD-MEJ-028-03 | — | Mejora v1.3 |
| RF-29 | HU-029 | Feriados de Bolivia | Must | 8 | 8 | CUBIERTO | BDD-FER-029-01, BDD-FER-029-02, BDD-FER-029-03, BDD-FER-029-04, BDD-FER-029-05, BDD-FER-029-06, BDD-FER-029-07, BDD-FER-029-08 | — | v1.5 |

**Cobertura documental de requisitos funcionales:** 25 / 25 = 100 % (RF con al menos un escenario válido / RF aplicables).  
**Cobertura documental de criterios de aceptación:** 282 / 283 = 99.6 %. De los cubiertos, 28 dependen de un supuesto o de un dato pendiente y figuran como PENDIENTE DE VALIDACIÓN.

## 2. Reglas de negocio

| BR | Regla | Escenarios | Estado | Observaciones |
|---|---|---|---|---|
| BR-001 | Una cita Confirmada por paciente y día | BDD-CIT-011-03, BDD-CIT-011-04, BDD-CIT-011-05, BDD-CIT-014-02, BDD-CIT-014-06 | CUBIERTO |  |
| BR-002 | Una cita activa por médico, fecha y hora | BDD-CAT-010-02, BDD-CIT-011-06 | CUBIERTO |  |
| BR-003 | Cancelar o reprogramar hasta 2 h antes | BDD-CIT-013-02, BDD-CIT-014-04 | CUBIERTO | Límite inclusivo de 2 h tomado de HU-013/HU-014 CA-03 (supuesto [I], H-03). |
| BR-004 | Un médico, un único centro | BDD-CAT-008-01, BDD-CAT-008-03 | CUBIERTO |  |
| BR-005 | Gestión reservada al Administrador | BDD-ACC-002-01, BDD-ACC-003-01 | CUBIERTO |  |
| BR-006 | Personal administrativo sin información clínica | BDD-ACC-002-01, BDD-ACC-002-05, BDD-CIT-012-01, BDD-PAC-005-08 | CUBIERTO |  |
| BR-007 | Solo el médico asignado registra atención y estado | BDD-ACC-002-01, BDD-ACC-002-05, BDD-ATH-018-02, BDD-ATH-019-02 | CUBIERTO |  |
| BR-008 | Conservación 1 + 10 años; desactivar, no eliminar | BDD-ACC-001-04, BDD-ACC-003-06, BDD-CAT-006-05, BDD-CAT-008-06, BDD-CIT-013-05, BDD-TRV-008-01, BDD-TRV-008-02 | CUBIERTO | La conservación de 10 años no es verificable en un escenario de corta duración; se verifica que nada se elimine. |
| BR-009 | Sin reservas en el pasado ni fuera de horario | BDD-CAT-009-07, BDD-CAT-010-03, BDD-CAT-010-04, BDD-CIT-011-08 | CUBIERTO |  |
| BR-010 | Acceso según rol | BDD-ACC-001-01, BDD-ACC-001-06, BDD-ACC-002-01, BDD-ACC-002-02, BDD-ACC-002-03, BDD-ACC-002-07, BDD-ACC-003-05, BDD-ATH-020-02, BDD-CIT-013-04, BDD-CIT-014-09, BDD-PAC-004-08 | CUBIERTO |  |
| BR-011 | Información clínica solo para el médico que atendió | BDD-ACC-002-05, BDD-ACC-002-06, BDD-ACC-002-07, BDD-ATH-020-04, BDD-ATH-020-05 | CUBIERTO |  |
| BR-012 | Reportes solo Administrador y Contabilidad | BDD-ACC-002-01 | CUBIERTO |  |
| BR-013 | Reportes sin información clínica | BDD-ACC-002-08, BDD-REP-021-05 | CUBIERTO |  |

## 3. Requisitos no funcionales

| RNF | Requisito | Escenarios | Estado | Observaciones |
|---|---|---|---|---|
| RNF-01 | Reserva en máximo 5 minutos | BDD-CIT-011-02 | CUBIERTO | Prueba cronometrada con usuarios (SRS 7.1). |
| RNF-02 | Respuesta en máximo 3 s | BDD-TRV-002-01 | PENDIENTE DE VALIDACIÓN | Valor [PR] por confirmar; requiere prueba de carga, no Cucumber funcional. |
| RNF-03 | Contraseñas con hash | BDD-ACC-001-10 | CUBIERTO | Inspección de la base de datos. |
| RNF-04 | HTTPS | — | NO APLICA | Se verifica por inspección del despliegue (SRS 7.1); no describe un comportamiento de negocio. |
| RNF-05 | Captcha del paciente | BDD-ACC-001-02, BDD-ACC-001-07 | CUBIERTO |  |
| RNF-06 | Enlace de un solo uso, 60 min | BDD-ACC-024-07 | PENDIENTE DE VALIDACIÓN | Plazo de 60 min es [PR] por confirmar. |
| RNF-07 | Quién y cuándo modifica información clínica | BDD-ATH-018-01, BDD-ATH-018-05 | CUBIERTO |  |
| RNF-08 | Sin duplicados bajo concurrencia | BDD-CIT-011-07, BDD-CIT-014-07 | CUBIERTO | Prueba de concurrencia; la BD lo garantiza con EXCLUDE e índice único parcial. |
| RNF-09 | Respaldo diario | — | NO APLICA | Inspección de infraestructura. |
| RNF-10 | Interfaz en español (Bolivia) | — | NO APLICA | Inspección; los escenarios ya usan los textos en español. |
| RNF-11 | Chrome y Edge, dos últimas versiones | — | NO APLICA | Se cubre ejecutando la suite en ambos navegadores, no con escenarios propios. |
| RNF-12 | Interfaz adaptable | — | NO APLICA | Demostración en tres tamaños (SRS 7.1). |
| RNF-13 | Disponibilidad 99 % | — | NO APLICA | Análisis de monitoreo. |
| RNF-14 | Captcha accesible con bloqueo tras 5 fallos | BDD-ACC-001-08, BDD-PAC-004-04, BDD-PAC-004-05 | PARCIAL | El bloqueo está cubierto; la compatibilidad con lectores de pantalla y la duración del bloqueo no (H-07). |

## 4. Criterios de aceptación (detalle)

| CA | HU | Criterio | Escenarios | Estado |
|---|---|---|---|---|
| CA-001-01 | HU-001 | Inicio de sesión exitoso de usuario interno | BDD-ACC-001-01 | CUBIERTO |
| CA-001-02 | HU-001 | Inicio de sesión exitoso de paciente | BDD-ACC-001-02 | CUBIERTO |
| CA-001-03 | HU-001 | Credenciales incorrectas | BDD-ACC-001-03 | CUBIERTO |
| CA-001-04 | HU-001 | Captcha no resuelto o incorrecto (paciente) | BDD-ACC-001-07 | CUBIERTO |
| CA-001-05 | HU-001 | Bloqueo tras 5 intentos fallidos | BDD-ACC-001-08 | PENDIENTE DE VALIDACIÓN |
| CA-001-06 | HU-001 | Usuario desactivado | BDD-ACC-001-04 | CUBIERTO |
| CA-001-07 | HU-001 | Campos obligatorios vacíos | BDD-ACC-001-05 | CUBIERTO |
| CA-001-08 | HU-001 | Acceso acorde al rol | BDD-ACC-001-06 | CUBIERTO |
| CA-001-09 | HU-001 | Cierre de sesión | BDD-ACC-001-09 | CUBIERTO |
| CA-001-10 | HU-001 | Contraseña protegida | BDD-ACC-001-10 | CUBIERTO |
| CA-002-01 | HU-002 | Paciente sin acceso a gestión de médicos | BDD-ACC-002-01 | CUBIERTO |
| CA-002-02 | HU-002 | Menú según rol | BDD-ACC-002-02 | CUBIERTO |
| CA-002-03 | HU-002 | Acceso directo por dirección | BDD-ACC-002-03 | CUBIERTO |
| CA-002-04 | HU-002 | Gestión reservada al Administrador | BDD-ACC-002-01 | CUBIERTO |
| CA-002-05 | HU-002 | Personal administrativo sin información clínica | BDD-ACC-002-05 | CUBIERTO |
| CA-002-06 | HU-002 | Administrador sin información clínica | BDD-ACC-002-06 | CUBIERTO |
| CA-002-07 | HU-002 | Paciente sin información clínica | BDD-ACC-002-07 | CUBIERTO |
| CA-002-08 | HU-002 | Médico solo accede a la información clínica de sus citas | BDD-ACC-002-05 | CUBIERTO |
| CA-002-09 | HU-002 | Paciente solo ve sus propios datos | BDD-ACC-002-07 | CUBIERTO |
| CA-002-10 | HU-002 | Reportes solo para Administrador y Contabilidad | BDD-ACC-002-01 | CUBIERTO |
| CA-002-11 | HU-002 | Contabilidad sin datos clínicos | BDD-ACC-002-08 | CUBIERTO |
| CA-002-12 | HU-002 | Sin sesión | BDD-ACC-002-04 | CUBIERTO |
| CA-003-01 | HU-003 | Crear usuario correctamente | BDD-ACC-003-01 | CUBIERTO |
| CA-003-02 | HU-003 | Campos obligatorios | BDD-ACC-003-02 | PENDIENTE DE VALIDACIÓN |
| CA-003-03 | HU-003 | Nombre de usuario repetido | BDD-ACC-003-03 | CUBIERTO |
| CA-003-04 | HU-003 | Editar usuario | BDD-ACC-003-04 | CUBIERTO |
| CA-003-05 | HU-003 | Asignar o cambiar rol | BDD-ACC-003-05 | CUBIERTO |
| CA-003-06 | HU-003 | Desactivar usuario | BDD-ACC-003-06 | CUBIERTO |
| CA-003-07 | HU-003 | Reactivar usuario | BDD-ACC-003-07 | CUBIERTO |
| CA-003-08 | HU-003 | No existe eliminación | BDD-TRV-008-01 | CUBIERTO |
| CA-003-09 | HU-003 | Contraseña protegida | BDD-ACC-001-10 | CUBIERTO |
| CA-003-10 | HU-003 | Acceso restringido al Administrador | BDD-ACC-002-01 | CUBIERTO |
| CA-004-01 | HU-004 | Registro exitoso | BDD-PAC-004-01 | CUBIERTO |
| CA-004-02 | HU-004 | Campos obligatorios incompletos | BDD-PAC-004-02 | PENDIENTE DE VALIDACIÓN |
| CA-004-03 | HU-004 | Documento de identidad ya existente | BDD-PAC-004-03 | CUBIERTO |
| CA-004-04 | HU-004 | Nombre de usuario repetido | BDD-PAC-004-03 | CUBIERTO |
| CA-004-05 | HU-004 | Captcha incorrecto en el registro | BDD-PAC-004-04 | CUBIERTO |
| CA-004-06 | HU-004 | Bloqueo tras 5 intentos fallidos | BDD-PAC-004-05 | PENDIENTE DE VALIDACIÓN |
| CA-004-07 | HU-004 | Contraseña protegida | BDD-ACC-001-10 | CUBIERTO |
| CA-004-08 | HU-004 | Actualización exitosa de datos propios | BDD-PAC-004-06 | PENDIENTE DE VALIDACIÓN |
| CA-004-09 | HU-004 | Actualización con datos inválidos | BDD-PAC-004-07 | CUBIERTO |
| CA-004-10 | HU-004 | Edición solo de datos propios | BDD-PAC-004-08 | CUBIERTO |
| CA-004-11 | HU-004 | Cuenta limitada al rol Paciente | BDD-PAC-004-01 | CUBIERTO |
| CA-005-01 | HU-005 | Registro exitoso de un paciente | BDD-PAC-005-01 | CUBIERTO |
| CA-005-02 | HU-005 | Campos obligatorios incompletos | BDD-PAC-005-02 | PENDIENTE DE VALIDACIÓN |
| CA-005-03 | HU-005 | Documento de identidad ya existente | BDD-PAC-005-03 | CUBIERTO |
| CA-005-04 | HU-005 | Buscar paciente por nombre | BDD-PAC-005-04 | CUBIERTO |
| CA-005-05 | HU-005 | Buscar paciente por documento | BDD-PAC-005-04 | CUBIERTO |
| CA-005-06 | HU-005 | Búsqueda sin resultados | BDD-PAC-005-05 | CUBIERTO |
| CA-005-07 | HU-005 | Edición exitosa | BDD-PAC-005-06 | CUBIERTO |
| CA-005-08 | HU-005 | Edición con datos inválidos | BDD-PAC-005-07 | CUBIERTO |
| CA-005-09 | HU-005 | Sin acceso a información clínica | BDD-PAC-005-08 | CUBIERTO |
| CA-005-10 | HU-005 | No existe eliminación de pacientes | BDD-TRV-008-01 | PENDIENTE DE VALIDACIÓN |
| CA-005-11 | HU-005 | Acceso restringido al Personal administrativo | BDD-ACC-002-01 | CUBIERTO |
| CA-006-01 | HU-006 | Registrar un centro | BDD-CAT-006-01 | CUBIERTO |
| CA-006-02 | HU-006 | Campos obligatorios | BDD-CAT-006-02 | PENDIENTE DE VALIDACIÓN |
| CA-006-03 | HU-006 | Nombre repetido | BDD-CAT-006-03 | CUBIERTO |
| CA-006-04 | HU-006 | Editar un centro | BDD-CAT-006-04 | CUBIERTO |
| CA-006-05 | HU-006 | Desactivar un centro | BDD-CAT-006-05 | CUBIERTO |
| CA-006-06 | HU-006 | Reactivar un centro | BDD-CAT-006-06 | CUBIERTO |
| CA-006-07 | HU-006 | No existe eliminación | BDD-TRV-008-01 | CUBIERTO |
| CA-006-08 | HU-006 | Acceso restringido al Administrador | BDD-ACC-002-01 | CUBIERTO |
| CA-007-01 | HU-007 | Registrar una especialidad | BDD-CAT-007-01 | CUBIERTO |
| CA-007-02 | HU-007 | Nombre obligatorio | BDD-CAT-006-02 | PENDIENTE DE VALIDACIÓN |
| CA-007-03 | HU-007 | Nombre repetido | BDD-CAT-006-03 | CUBIERTO |
| CA-007-04 | HU-007 | Editar una especialidad | BDD-CAT-006-04 | CUBIERTO |
| CA-007-05 | HU-007 | Desactivar una especialidad | BDD-CAT-006-05 | CUBIERTO |
| CA-007-06 | HU-007 | Reactivar una especialidad | BDD-CAT-006-06 | CUBIERTO |
| CA-007-07 | HU-007 | No existe eliminación | BDD-TRV-008-01 | CUBIERTO |
| CA-007-08 | HU-007 | Acceso restringido al Administrador | BDD-ACC-002-01 | CUBIERTO |
| CA-008-01 | HU-008 | Registrar un médico | BDD-CAT-008-01 | CUBIERTO |
| CA-008-02 | HU-008 | Campos obligatorios | BDD-CAT-008-02 | CUBIERTO |
| CA-008-03 | HU-008 | Un único centro por médico | BDD-CAT-008-03 | CUBIERTO |
| CA-008-04 | HU-008 | Usuario asociado ya vinculado | BDD-CAT-008-04 | CUBIERTO |
| CA-008-05 | HU-008 | Editar un médico | BDD-CAT-008-05 | CUBIERTO |
| CA-008-06 | HU-008 | Desactivar un médico | BDD-CAT-008-06 | CUBIERTO |
| CA-008-07 | HU-008 | Reactivar un médico | BDD-CAT-008-07 | CUBIERTO |
| CA-008-08 | HU-008 | No existe eliminación | BDD-TRV-008-01 | CUBIERTO |
| CA-008-09 | HU-008 | Acceso restringido al Administrador | BDD-ACC-002-01 | CUBIERTO |
| CA-009-01 | HU-009 | Registrar un horario con duración por defecto | BDD-CAT-009-01 | CUBIERTO |
| CA-009-02 | HU-009 | Registrar un horario con duración personalizada | BDD-CAT-009-01 | CUBIERTO |
| CA-009-03 | HU-009 | Horario solapado | BDD-CAT-009-04 | CUBIERTO |
| CA-009-04 | HU-009 | Horarios consecutivos permitidos | BDD-CAT-009-04 | CUBIERTO |
| CA-009-05 | HU-009 | Hora de fin inválida | BDD-CAT-009-03 | CUBIERTO |
| CA-009-06 | HU-009 | Campos obligatorios | BDD-CAT-009-02 | CUBIERTO |
| CA-009-07 | HU-009 | Editar un horario | BDD-CAT-009-05 | CUBIERTO |
| CA-009-08 | HU-009 | Editar generando solapamiento | BDD-CAT-009-06 | CUBIERTO |
| CA-009-09 | HU-009 | Solo franjas dentro del horario son reservables | BDD-CAT-009-07 | CUBIERTO |
| CA-009-10 | HU-009 | Acceso restringido al Administrador | BDD-ACC-002-01 | CUBIERTO |
| CA-010-01 | HU-010 | Consulta exitosa | BDD-CAT-010-01 | CUBIERTO |
| CA-010-02 | HU-010 | Franja reservada no aparece libre | BDD-CAT-010-02 | CUBIERTO |
| CA-010-03 | HU-010 | Franja liberada por cancelación | BDD-CAT-010-02 | CUBIERTO |
| CA-010-04 | HU-010 | Sin franjas pasadas | BDD-CAT-010-03 | CUBIERTO |
| CA-010-05 | HU-010 | Fecha pasada | BDD-CAT-010-04 | CUBIERTO |
| CA-010-06 | HU-010 | Sin horario ese día | BDD-CAT-010-05 | CUBIERTO |
| CA-010-07 | HU-010 | Médico o centro inactivos | BDD-CAT-010-06 | CUBIERTO |
| CA-010-08 | HU-010 | Filtros coherentes | BDD-CAT-010-07 | CUBIERTO |
| CA-010-09 | HU-010 | Acceso por rol | BDD-ACC-002-01 | CUBIERTO |
| CA-010-10 | HU-010 | Tiempo de respuesta | BDD-TRV-002-01 | PENDIENTE DE VALIDACIÓN |
| CA-011-01 | HU-011 | Reserva exitosa | BDD-CIT-011-01 | CUBIERTO |
| CA-011-02 | HU-011 | Tiempo de reserva | BDD-CIT-011-02 | CUBIERTO |
| CA-011-03 | HU-011 | Una cita por día | BDD-CIT-011-03 | CUBIERTO |
| CA-011-04 | HU-011 | Citas en días distintos | BDD-CIT-011-04 | CUBIERTO |
| CA-011-05 | HU-011 | Cita cancelada no cuenta | BDD-CIT-011-05 | CUBIERTO |
| CA-011-06 | HU-011 | Franja tomada por otro paciente | BDD-CIT-011-07 | CUBIERTO |
| CA-011-07 | HU-011 | Franja ya ocupada al confirmar | BDD-CIT-011-06 | CUBIERTO |
| CA-011-08 | HU-011 | Franja pasada o fuera de horario | BDD-CIT-011-08 | CUBIERTO |
| CA-011-09 | HU-011 | Campos obligatorios | BDD-CIT-011-10 | CUBIERTO |
| CA-011-10 | HU-011 | Médico, centro o especialidad desactivados | BDD-CIT-011-09 | CUBIERTO |
| CA-011-11 | HU-011 | Sin duplicados bajo concurrencia | BDD-CIT-011-07 | CUBIERTO |
| CA-011-12 | HU-011 | Solo para el propio paciente | BDD-CIT-011-01 | CUBIERTO |
| CA-012-01 | HU-012 | Reserva asistida exitosa | BDD-CIT-012-01 | CUBIERTO |
| CA-012-02 | HU-012 | Paciente con cita el mismo día | BDD-CIT-011-03 | CUBIERTO |
| CA-012-03 | HU-012 | Cita cancelada no cuenta | BDD-CIT-011-05 | CUBIERTO |
| CA-012-04 | HU-012 | Franja ya ocupada | BDD-CIT-011-06 | CUBIERTO |
| CA-012-05 | HU-012 | Franja pasada o fuera de horario | BDD-CIT-011-08 | CUBIERTO |
| CA-012-06 | HU-012 | Paciente no seleccionado | BDD-CIT-011-10 | CUBIERTO |
| CA-012-07 | HU-012 | Paciente no registrado | BDD-CIT-012-02 | CUBIERTO |
| CA-012-08 | HU-012 | Campos obligatorios | BDD-CIT-011-10 | CUBIERTO |
| CA-012-09 | HU-012 | Sin duplicados bajo concurrencia | BDD-CIT-011-07 | CUBIERTO |
| CA-012-10 | HU-012 | Sin acceso a información clínica | BDD-PAC-005-08 | CUBIERTO |
| CA-012-11 | HU-012 | Rol no autorizado | BDD-ACC-002-01 | CUBIERTO |
| CA-013-01 | HU-013 | Cancelación exitosa | BDD-CIT-013-01 | CUBIERTO |
| CA-013-02 | HU-013 | Cancelación rechazada por tiempo | BDD-CIT-013-02 | CUBIERTO |
| CA-013-03 | HU-013 | Límite de 2 horas | BDD-CIT-013-02 | CUBIERTO |
| CA-013-04 | HU-013 | Cita ya pasada | BDD-CIT-013-02 | CUBIERTO |
| CA-013-05 | HU-013 | Solo citas Confirmadas | BDD-CIT-013-03 | CUBIERTO |
| CA-013-06 | HU-013 | La franja liberada vuelve a estar disponible | BDD-CIT-013-05 | CUBIERTO |
| CA-013-07 | HU-013 | La cita cancelada se conserva | BDD-CIT-013-05 | CUBIERTO |
| CA-013-08 | HU-013 | Una cita cancelada permite reservar otra el mismo día | BDD-CIT-011-05 | CUBIERTO |
| CA-013-09 | HU-013 | Solo citas propias | BDD-CIT-013-04 | CUBIERTO |
| CA-013-10 | HU-013 | Cancelación por el Personal administrativo | BDD-CIT-013-01 | CUBIERTO |
| CA-013-11 | HU-013 | Rol no autorizado | BDD-ACC-002-01 | CUBIERTO |
| CA-014-01 | HU-014 | Reprogramación exitosa | BDD-CIT-014-01 | CUBIERTO |
| CA-014-02 | HU-014 | Reprogramación rechazada por tiempo | BDD-CIT-014-04 | CUBIERTO |
| CA-014-03 | HU-014 | Límite de 2 horas | BDD-CIT-014-04 | CUBIERTO |
| CA-014-04 | HU-014 | Nueva franja ocupada | BDD-CIT-014-05 | CUBIERTO |
| CA-014-05 | HU-014 | Nueva franja pasada o fuera de horario | BDD-CIT-014-05 | CUBIERTO |
| CA-014-06 | HU-014 | Reprogramar el mismo día | BDD-CIT-014-02 | CUBIERTO |
| CA-014-07 | HU-014 | Conflicto con otra cita del paciente | BDD-CIT-014-06 | CUBIERTO |
| CA-014-08 | HU-014 | La franja original queda libre | BDD-CIT-014-01 | CUBIERTO |
| CA-014-09 | HU-014 | Solo citas Confirmadas | BDD-CIT-014-08 | CUBIERTO |
| CA-014-10 | HU-014 | Misma franja | BDD-CIT-014-05 | CUBIERTO |
| CA-014-11 | HU-014 | Operación atómica | BDD-CIT-014-03 | CUBIERTO |
| CA-014-12 | HU-014 | Concurrencia | BDD-CIT-014-07 | CUBIERTO |
| CA-014-13 | HU-014 | Solo citas propias | BDD-CIT-014-09 | CUBIERTO |
| CA-014-14 | HU-014 | Rol no autorizado | BDD-ACC-002-01 | CUBIERTO |
| CA-015-01 | HU-015 | Consulta exitosa | BDD-CIT-015-01 | CUBIERTO |
| CA-015-02 | HU-015 | Solo ve sus citas | BDD-CIT-015-01 | CUBIERTO |
| CA-015-03 | HU-015 | Todos los estados visibles | BDD-CIT-015-01 | CUBIERTO |
| CA-015-04 | HU-015 | Sin información clínica | BDD-ACC-002-07 | CUBIERTO |
| CA-015-05 | HU-015 | Sin citas | BDD-CIT-015-02 | CUBIERTO |
| CA-015-06 | HU-015 | Citas archivadas no se muestran | BDD-ATH-025-03 | CUBIERTO |
| CA-015-07 | HU-015 | Acceso a cancelar o reprogramar | BDD-CIT-015-03 | CUBIERTO |
| CA-015-08 | HU-015 | Citas nuevas y cambios visibles | BDD-CIT-015-03 | CUBIERTO |
| CA-015-09 | HU-015 | Acceso restringido | BDD-ACC-002-01 | CUBIERTO |
| CA-015-10 | HU-015 | Sin sesión | BDD-ACC-002-04 | CUBIERTO |
| CA-015-11 | HU-015 | Tiempo de respuesta | BDD-TRV-002-01 | PENDIENTE DE VALIDACIÓN |
| CA-016-01 | HU-016 | Filtro por fecha y centro | BDD-CIT-016-01 | CUBIERTO |
| CA-016-02 | HU-016 | Filtro por paciente | BDD-CIT-016-01 | CUBIERTO |
| CA-016-03 | HU-016 | Filtro por médico | BDD-CIT-016-01 | CUBIERTO |
| CA-016-04 | HU-016 | Filtro por estado | BDD-CIT-016-01 | CUBIERTO |
| CA-016-05 | HU-016 | Filtros combinados | BDD-CIT-016-01 | CUBIERTO |
| CA-016-06 | HU-016 | Sin filtros | — | SIN COBERTURA (BLOQUEADO, H-04) |
| CA-016-07 | HU-016 | Sin coincidencias | BDD-CIT-016-02 | CUBIERTO |
| CA-016-08 | HU-016 | Datos mostrados | BDD-CIT-016-03 | CUBIERTO |
| CA-016-09 | HU-016 | Sin información clínica | BDD-ACC-002-05 | CUBIERTO |
| CA-016-10 | HU-016 | Citas archivadas no se muestran | BDD-ATH-025-03 | CUBIERTO |
| CA-016-11 | HU-016 | Acceso a cancelar o reprogramar | BDD-CIT-015-03 | CUBIERTO |
| CA-016-12 | HU-016 | Rol no autorizado | BDD-ACC-002-01 | CUBIERTO |
| CA-016-13 | HU-016 | Tiempo de respuesta | BDD-TRV-002-01 | PENDIENTE DE VALIDACIÓN |
| CA-017-01 | HU-017 | Consulta de la agenda de un día | BDD-ATH-017-01 | CUBIERTO |
| CA-017-02 | HU-017 | Solo ve sus propias citas | BDD-ATH-017-01 | CUBIERTO |
| CA-017-03 | HU-017 | Todos los estados visibles | BDD-ATH-017-01 | CUBIERTO |
| CA-017-04 | HU-017 | Orden por hora | BDD-ATH-017-01 | CUBIERTO |
| CA-017-05 | HU-017 | Día sin citas | BDD-ATH-017-02 | CUBIERTO |
| CA-017-06 | HU-017 | Cambios reflejados | BDD-ATH-017-03 | CUBIERTO |
| CA-017-07 | HU-017 | Acceso a registrar atención o inasistencia | BDD-ATH-017-04 | CUBIERTO |
| CA-017-08 | HU-017 | Sin información clínica de otros médicos | BDD-ACC-002-05 | CUBIERTO |
| CA-017-09 | HU-017 | Citas archivadas no se muestran | BDD-ATH-025-03 | CUBIERTO |
| CA-017-10 | HU-017 | Rol no autorizado | BDD-ACC-002-01 | CUBIERTO |
| CA-017-11 | HU-017 | Usuario Médico sin médico asociado | BDD-ATH-017-05 | CUBIERTO |
| CA-017-12 | HU-017 | Tiempo de respuesta | BDD-TRV-002-01 | PENDIENTE DE VALIDACIÓN |
| CA-018-01 | HU-018 | Registro exitoso de la atención | BDD-ATH-018-01 | CUBIERTO |
| CA-018-02 | HU-018 | Datos clínicos registrados | BDD-ATH-018-01 | CUBIERTO |
| CA-018-03 | HU-018 | Cita de otro médico | BDD-ATH-018-02 | CUBIERTO |
| CA-018-04 | HU-018 | Cita no Confirmada | BDD-ATH-018-03 | CUBIERTO |
| CA-018-05 | HU-018 | Campos obligatorios | BDD-ATH-018-04 | PENDIENTE DE VALIDACIÓN |
| CA-018-06 | HU-018 | Corrección conserva el registro previo | BDD-ATH-018-05 | CUBIERTO |
| CA-018-07 | HU-018 | Corrección mantiene el estado | BDD-ATH-018-05 | CUBIERTO |
| CA-018-08 | HU-018 | Registro de quién modifica y cuándo | BDD-ATH-018-01, BDD-ATH-018-05 | CUBIERTO |
| CA-018-09 | HU-018 | Información clínica no visible para otros roles | BDD-ACC-002-05 | CUBIERTO |
| CA-018-10 | HU-018 | Información clínica visible para el médico que atendió | BDD-ATH-018-01 | CUBIERTO |
| CA-018-11 | HU-018 | Cambio de estado visible en la agenda | BDD-ATH-017-03 | CUBIERTO |
| CA-018-12 | HU-018 | Rol no autorizado | BDD-ACC-002-01 | CUBIERTO |
| CA-019-01 | HU-019 | Marcar inasistencia | BDD-ATH-019-01 | CUBIERTO |
| CA-019-02 | HU-019 | Reflejo en la agenda | BDD-ATH-017-03 | CUBIERTO |
| CA-019-03 | HU-019 | Cita de otro médico | BDD-ATH-019-02 | CUBIERTO |
| CA-019-04 | HU-019 | Solo citas Confirmadas | BDD-ATH-019-03 | CUBIERTO |
| CA-019-05 | HU-019 | No se crea información clínica | BDD-ATH-019-01 | CUBIERTO |
| CA-019-06 | HU-019 | La cita se conserva | BDD-ATH-019-01 | CUBIERTO |
| CA-019-07 | HU-019 | Reservar otra cita ese día | BDD-CIT-011-05 | PENDIENTE DE VALIDACIÓN |
| CA-019-08 | HU-019 | Excluyente con registrar la atención | BDD-ATH-018-03 | CUBIERTO |
| CA-019-09 | HU-019 | Rol no autorizado | BDD-ACC-002-01 | CUBIERTO |
| CA-019-10 | HU-019 | Sin sesión | BDD-ACC-002-04 | CUBIERTO |
| CA-020-01 | HU-020 | El paciente consulta su historial | BDD-ATH-020-01 | CUBIERTO |
| CA-020-02 | HU-020 | El paciente solo ve el suyo | BDD-ATH-020-01 | CUBIERTO |
| CA-020-03 | HU-020 | El paciente no ve información clínica | BDD-ATH-020-01 | CUBIERTO |
| CA-020-04 | HU-020 | Solo el último año | BDD-ATH-025-03 | CUBIERTO |
| CA-020-05 | HU-020 | Todos los estados pasados | BDD-ATH-020-01 | CUBIERTO |
| CA-020-06 | HU-020 | El médico consulta el historial de sus pacientes | BDD-ATH-020-04 | PENDIENTE DE VALIDACIÓN |
| CA-020-07 | HU-020 | El médico ve la información clínica solo de las citas que atendió | BDD-ATH-020-04 | PENDIENTE DE VALIDACIÓN |
| CA-020-08 | HU-020 | El Administrador consulta todo el historial sin información clínica | BDD-ATH-020-05 | CUBIERTO |
| CA-020-09 | HU-020 | Citas futuras no aparecen | BDD-ATH-020-01 | CUBIERTO |
| CA-020-10 | HU-020 | Historial vacío | BDD-ATH-020-03 | CUBIERTO |
| CA-020-11 | HU-020 | Roles sin acceso | BDD-ACC-002-01 | CUBIERTO |
| CA-020-12 | HU-020 | Paciente no accede a historial ajeno | BDD-ATH-020-02 | CUBIERTO |
| CA-020-13 | HU-020 | Tiempo de respuesta | BDD-TRV-002-01 | PENDIENTE DE VALIDACIÓN |
| CA-021-01 | HU-021 | Reporte por rango de fechas | BDD-REP-021-01 | CUBIERTO |
| CA-021-02 | HU-021 | Cantidades por estado | BDD-REP-021-01 | CUBIERTO |
| CA-021-03 | HU-021 | Listado de citas | BDD-REP-021-01 | CUBIERTO |
| CA-021-04 | HU-021 | Filtro por centro | BDD-REP-021-02 | CUBIERTO |
| CA-021-05 | HU-021 | Filtro por médico | BDD-REP-021-02 | CUBIERTO |
| CA-021-06 | HU-021 | Filtro por especialidad | BDD-REP-021-02 | CUBIERTO |
| CA-021-07 | HU-021 | Filtro por estado | BDD-REP-021-02 | CUBIERTO |
| CA-021-08 | HU-021 | Filtros combinados | BDD-REP-021-02 | CUBIERTO |
| CA-021-09 | HU-021 | Sin información clínica | BDD-REP-021-05 | CUBIERTO |
| CA-021-10 | HU-021 | Rango sin citas | BDD-REP-021-03 | CUBIERTO |
| CA-021-11 | HU-021 | Rango inválido | BDD-REP-021-04 | CUBIERTO |
| CA-021-12 | HU-021 | Citas archivadas no incluidas | BDD-ATH-025-03 | CUBIERTO |
| CA-021-13 | HU-021 | Rol no autorizado | BDD-ACC-002-01 | CUBIERTO |
| CA-021-14 | HU-021 | Tiempo de respuesta | BDD-TRV-002-01 | PENDIENTE DE VALIDACIÓN |
| CA-022-01 | HU-022 | Pacientes distintos en un día | BDD-REP-022-01, BDD-REP-022-02 | CUBIERTO |
| CA-022-02 | HU-022 | Reporte por semana | BDD-REP-022-03 | PENDIENTE DE VALIDACIÓN |
| CA-022-03 | HU-022 | Reporte por mes | BDD-REP-022-03 | PENDIENTE DE VALIDACIÓN |
| CA-022-04 | HU-022 | Un paciente con varias atenciones en el período | BDD-REP-022-03 | PENDIENTE DE VALIDACIÓN |
| CA-022-05 | HU-022 | Desglose por centro y total | BDD-REP-022-01 | CUBIERTO |
| CA-022-06 | HU-022 | Solo citas Atendidas | BDD-REP-022-01 | CUBIERTO |
| CA-022-07 | HU-022 | Criterio de fecha | BDD-REP-022-01 | CUBIERTO |
| CA-022-08 | HU-022 | Período sin atenciones | BDD-REP-022-04 | CUBIERTO |
| CA-022-09 | HU-022 | Sin información clínica | BDD-REP-021-05 | CUBIERTO |
| CA-022-10 | HU-022 | Período inválido | BDD-REP-022-05 | CUBIERTO |
| CA-022-11 | HU-022 | Citas archivadas no incluidas | BDD-ATH-025-03 | CUBIERTO |
| CA-022-12 | HU-022 | Rol no autorizado | BDD-ACC-002-01 | CUBIERTO |
| CA-022-13 | HU-022 | Tiempo de respuesta | BDD-TRV-002-01 | PENDIENTE DE VALIDACIÓN |
| CA-023-01 | HU-023 | Exportar a PDF | BDD-REP-023-01 | CUBIERTO |
| CA-023-02 | HU-023 | Exportar a Excel | BDD-REP-023-01 | CUBIERTO |
| CA-023-03 | HU-023 | Mismas cantidades y listado | BDD-REP-023-01 | CUBIERTO |
| CA-023-04 | HU-023 | Exportar el reporte de pacientes atendidos | BDD-REP-023-02 | CUBIERTO |
| CA-023-05 | HU-023 | Se respetan los filtros aplicados | BDD-REP-023-01 | CUBIERTO |
| CA-023-06 | HU-023 | Sin información clínica | BDD-REP-021-05 | CUBIERTO |
| CA-023-07 | HU-023 | Reporte vacío | BDD-REP-023-03 | CUBIERTO |
| CA-023-08 | HU-023 | Sin reporte generado | BDD-REP-023-04 | CUBIERTO |
| CA-023-09 | HU-023 | Formato de fecha y hora | BDD-REP-023-05 | CUBIERTO |
| CA-023-10 | HU-023 | Rol no autorizado | BDD-ACC-002-01 | CUBIERTO |
| CA-023-11 | HU-023 | La exportación no modifica datos | BDD-REP-023-01 | CUBIERTO |
| CA-023-12 | HU-023 | Tiempo de respuesta | BDD-TRV-002-01 | PENDIENTE DE VALIDACIÓN |
| CA-024-01 | HU-024 | Solicitud exitosa | BDD-ACC-024-01 | CUBIERTO |
| CA-024-02 | HU-024 | Definir una nueva contraseña | BDD-ACC-024-05 | CUBIERTO |
| CA-024-03 | HU-024 | Enlace de un solo uso | BDD-ACC-024-06 | CUBIERTO |
| CA-024-04 | HU-024 | Enlace vencido | BDD-ACC-024-07 | PENDIENTE DE VALIDACIÓN |
| CA-024-05 | HU-024 | Vencimiento en 60 minutos | BDD-ACC-024-07 | PENDIENTE DE VALIDACIÓN |
| CA-024-06 | HU-024 | Correo no registrado | BDD-ACC-024-02 | CUBIERTO |
| CA-024-07 | HU-024 | Usuario desactivado | BDD-ACC-024-02 | CUBIERTO |
| CA-024-08 | HU-024 | Contraseña protegida | BDD-ACC-001-10 | CUBIERTO |
| CA-024-09 | HU-024 | Contraseña anterior deja de servir | BDD-ACC-024-05 | CUBIERTO |
| CA-024-10 | HU-024 | Contraseña inválida o sin coincidencia | BDD-ACC-024-09 | PENDIENTE DE VALIDACIÓN |
| CA-024-11 | HU-024 | Aplica a todos los roles | BDD-ACC-024-03 | CUBIERTO |
| CA-024-12 | HU-024 | No cambia rol ni permisos | BDD-ACC-024-05 | CUBIERTO |
| CA-024-13 | HU-024 | Nueva solicitud invalida el enlace anterior | BDD-ACC-024-08 | PENDIENTE DE VALIDACIÓN |
| CA-024-14 | HU-024 | Falla del servicio de correo | BDD-ACC-024-04 | CUBIERTO |
| CA-025-01 | HU-025 | Archivado de una cita vencida | BDD-ATH-025-01 | CUBIERTO |
| CA-025-02 | HU-025 | Se archiva la información clínica junto con la cita | BDD-ATH-025-01 | CUBIERTO |
| CA-025-03 | HU-025 | Citas dentro del último año no se archivan | BDD-ATH-025-01 | CUBIERTO |
| CA-025-04 | HU-025 | Cualquier estado vencido se archiva | BDD-ATH-025-01 | CUBIERTO |
| CA-025-05 | HU-025 | Fuera de todas las consultas | BDD-ATH-025-03 | CUBIERTO |
| CA-025-06 | HU-025 | No se elimina antes de 10 años | BDD-ATH-025-02 | CUBIERTO |
| CA-025-07 | HU-025 | Los datos archivados se conservan íntegros | BDD-ATH-025-02 | CUBIERTO |
| CA-025-08 | HU-025 | Sin duplicados | BDD-ATH-025-04 | CUBIERTO |
| CA-025-09 | HU-025 | Sin cambios cuando no hay registros vencidos | BDD-ATH-025-05 | CUBIERTO |
| CA-025-10 | HU-025 | Fallo a mitad del proceso | BDD-ATH-025-06 | CUBIERTO |
| CA-025-11 | HU-025 | Pacientes, usuarios y catálogos no se archivan | BDD-ATH-025-02 | CUBIERTO |
| CA-025-12 | HU-025 | Sin acceso de usuarios al archivo en la v1 | BDD-ATH-025-07 | CUBIERTO |
