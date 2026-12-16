# Matriz de trazabilidad — MediCita

Relaciona cada requisito del [PRD](PRD.md) con su [historia de usuario](historias-usuario.md), los escenarios BDD que lo verifican (en [`features/`](../features)) y las tablas del [modelo de datos](modelo-er/diccionario-datos.md) que intervienen.

- **Requisito:** identificador RF-xx / RNF-xx, nombre y prioridad MoSCoW.
- **Escenarios BDD:** archivo `.feature` e identificadores `@BDD-…`. Se puede ejecutar uno con `npx cucumber-js --tags "@BDD-CIT-011-01"`.
- **Entidades involucradas:** tablas de `database/schema.sql` que el requisito lee o modifica.

La cobertura por criterio de aceptación (CA) y los CA sin escenario están en [`docs/bdd/MATRIZ_TRAZABILIDAD_BDD.md`](bdd/MATRIZ_TRAZABILIDAD_BDD.md).

## 1. Requisitos funcionales

| Requisito | Historia de usuario | Escenarios BDD | Entidades involucradas |
|---|---|---|---|
| **RF-01** Iniciar y cerrar sesión (Must) | HU-001 | `autenticacion.feature`: BDD-ACC-001-01, BDD-ACC-001-02, BDD-ACC-001-03, BDD-ACC-001-04, BDD-ACC-001-05, BDD-ACC-001-06, BDD-ACC-001-07, BDD-ACC-001-08, BDD-ACC-001-09, BDD-ACC-001-10 | users, roles |
| **RF-02** Restringir acceso por rol (Must) | HU-002 | `control_acceso_roles.feature`: BDD-ACC-002-01, BDD-ACC-002-02, BDD-ACC-002-03, BDD-ACC-002-04, BDD-ACC-002-05, BDD-ACC-002-06, BDD-ACC-002-07, BDD-ACC-002-08 | users, roles |
| **RF-03** Gestionar usuarios (Must) | HU-003 | `autenticacion.feature`: BDD-ACC-001-10<br>`control_acceso_roles.feature`: BDD-ACC-002-01<br>`gestion_usuarios.feature`: BDD-ACC-003-01, BDD-ACC-003-02, BDD-ACC-003-03, BDD-ACC-003-04, BDD-ACC-003-05, BDD-ACC-003-06, BDD-ACC-003-07<br>`conservacion_registros.feature`: BDD-TRV-008-01 | users, roles |
| **RF-04** Autorregistro y actualización de datos del paciente (Must) | HU-004 | `autenticacion.feature`: BDD-ACC-001-10<br>`autorregistro_paciente.feature`: BDD-PAC-004-01, BDD-PAC-004-02, BDD-PAC-004-03, BDD-PAC-004-04, BDD-PAC-004-05, BDD-PAC-004-06, BDD-PAC-004-07, BDD-PAC-004-08 | pacientes, users, roles |
| **RF-05** Registrar y editar pacientes (Must) | HU-005 | `control_acceso_roles.feature`: BDD-ACC-002-01<br>`registro_asistido_pacientes.feature`: BDD-PAC-005-01, BDD-PAC-005-02, BDD-PAC-005-03, BDD-PAC-005-04, BDD-PAC-005-05, BDD-PAC-005-06, BDD-PAC-005-07, BDD-PAC-005-08<br>`conservacion_registros.feature`: BDD-TRV-008-01 | pacientes, users |
| **RF-06** Gestionar centros médicos (Must) | HU-006 | `control_acceso_roles.feature`: BDD-ACC-002-01<br>`centros_especialidades.feature`: BDD-CAT-006-01, BDD-CAT-006-02, BDD-CAT-006-03, BDD-CAT-006-04, BDD-CAT-006-05, BDD-CAT-006-06<br>`conservacion_registros.feature`: BDD-TRV-008-01 | centros_medicos |
| **RF-07** Gestionar especialidades (Must) | HU-007 | `control_acceso_roles.feature`: BDD-ACC-002-01<br>`centros_especialidades.feature`: BDD-CAT-006-02, BDD-CAT-006-03, BDD-CAT-006-04, BDD-CAT-006-05, BDD-CAT-006-06, BDD-CAT-007-01<br>`conservacion_registros.feature`: BDD-TRV-008-01 | especialidades |
| **RF-08** Gestionar médicos (Must) | HU-008 | `control_acceso_roles.feature`: BDD-ACC-002-01<br>`medicos.feature`: BDD-CAT-008-01, BDD-CAT-008-02, BDD-CAT-008-03, BDD-CAT-008-04, BDD-CAT-008-05, BDD-CAT-008-06, BDD-CAT-008-07<br>`conservacion_registros.feature`: BDD-TRV-008-01 | medicos, users, especialidades, centros_medicos |
| **RF-09** Gestionar horarios de atención (Must) | HU-009 | `control_acceso_roles.feature`: BDD-ACC-002-01<br>`horarios_atencion.feature`: BDD-CAT-009-01, BDD-CAT-009-02, BDD-CAT-009-03, BDD-CAT-009-04, BDD-CAT-009-05, BDD-CAT-009-06, BDD-CAT-009-07 | horarios_atencion, medicos, citas |
| **RF-10** Consultar disponibilidad (Must) | HU-010 | `control_acceso_roles.feature`: BDD-ACC-002-01<br>`consultar_disponibilidad.feature`: BDD-CAT-010-01, BDD-CAT-010-02, BDD-CAT-010-03, BDD-CAT-010-04, BDD-CAT-010-05, BDD-CAT-010-06, BDD-CAT-010-07<br>`rendimiento.feature`: BDD-TRV-002-01 | horarios_atencion, medicos, especialidades, centros_medicos, citas |
| **RF-11** Reservar cita (Must) | HU-011 | `reservar_cita.feature`: BDD-CIT-011-01, BDD-CIT-011-02, BDD-CIT-011-03, BDD-CIT-011-04, BDD-CIT-011-05, BDD-CIT-011-06, BDD-CIT-011-07, BDD-CIT-011-08, BDD-CIT-011-09, BDD-CIT-011-10, BDD-CIT-011-13 | citas, pacientes, medicos, horarios_atencion, especialidades, centros_medicos, users |
| **RF-12** Reservar cita asistida (Must) | HU-012 | `control_acceso_roles.feature`: BDD-ACC-002-01<br>`reservar_cita.feature`: BDD-CIT-011-03, BDD-CIT-011-05, BDD-CIT-011-06, BDD-CIT-011-07, BDD-CIT-011-08, BDD-CIT-011-10, BDD-CIT-012-01, BDD-CIT-012-02<br>`registro_asistido_pacientes.feature`: BDD-PAC-005-08 | citas, pacientes, medicos, horarios_atencion, especialidades, centros_medicos, users |
| **RF-13** Cancelar cita (Must) | HU-013 | `control_acceso_roles.feature`: BDD-ACC-002-01<br>`reservar_cita.feature`: BDD-CIT-011-05<br>`cancelar_cita.feature`: BDD-CIT-013-01, BDD-CIT-013-02, BDD-CIT-013-03, BDD-CIT-013-04, BDD-CIT-013-05 | citas, pacientes, users |
| **RF-14** Reprogramar cita (Must) | HU-014 | `control_acceso_roles.feature`: BDD-ACC-002-01<br>`reprogramar_cita.feature`: BDD-CIT-014-01, BDD-CIT-014-02, BDD-CIT-014-03, BDD-CIT-014-04, BDD-CIT-014-05, BDD-CIT-014-06, BDD-CIT-014-07, BDD-CIT-014-08, BDD-CIT-014-09 | citas (cita_original_id), horarios_atencion, pacientes |
| **RF-15** Consultar mis citas (Must) | HU-015 | `control_acceso_roles.feature`: BDD-ACC-002-01, BDD-ACC-002-04, BDD-ACC-002-07<br>`archivar_registros.feature`: BDD-ATH-025-03<br>`consultar_citas.feature`: BDD-CIT-015-01, BDD-CIT-015-02, BDD-CIT-015-03<br>`rendimiento.feature`: BDD-TRV-002-01 | citas, pacientes, medicos, especialidades, centros_medicos |
| **RF-16** Buscar y consultar citas (Should) | HU-016 | `control_acceso_roles.feature`: BDD-ACC-002-01, BDD-ACC-002-05<br>`archivar_registros.feature`: BDD-ATH-025-03<br>`consultar_citas.feature`: BDD-CIT-015-03, BDD-CIT-016-01, BDD-CIT-016-02, BDD-CIT-016-03<br>`rendimiento.feature`: BDD-TRV-002-01 | citas, pacientes, medicos, especialidades, centros_medicos |
| **RF-17** Consultar agenda del médico (Must) | HU-017 | `control_acceso_roles.feature`: BDD-ACC-002-01, BDD-ACC-002-05<br>`agenda_atencion_medica.feature`: BDD-ATH-017-01, BDD-ATH-017-02, BDD-ATH-017-03, BDD-ATH-017-04, BDD-ATH-017-05<br>`archivar_registros.feature`: BDD-ATH-025-03<br>`rendimiento.feature`: BDD-TRV-002-01<br>`mejoras.feature`: BDD-MEJ-017-01, BDD-MEJ-017-02 (agenda del día, v1.3) | citas, medicos, pacientes, horarios_atencion |
| **RF-18** Registrar atención médica (Must) | HU-018 | `control_acceso_roles.feature`: BDD-ACC-002-01, BDD-ACC-002-05<br>`agenda_atencion_medica.feature`: BDD-ATH-017-03, BDD-ATH-018-01, BDD-ATH-018-02, BDD-ATH-018-03, BDD-ATH-018-04, BDD-ATH-018-05 | atenciones, atencion_versiones, citas, medicos |
| **RF-19** Marcar inasistencia (Should) | HU-019 | `control_acceso_roles.feature`: BDD-ACC-002-01, BDD-ACC-002-04<br>`agenda_atencion_medica.feature`: BDD-ATH-017-03, BDD-ATH-018-03, BDD-ATH-019-01, BDD-ATH-019-02, BDD-ATH-019-03<br>`reservar_cita.feature`: BDD-CIT-011-05 | citas, medicos |
| **RF-20** Consultar historial de citas (Should) | HU-020 | `control_acceso_roles.feature`: BDD-ACC-002-01<br>`historial_citas.feature`: BDD-ATH-020-01, BDD-ATH-020-02, BDD-ATH-020-03, BDD-ATH-020-04, BDD-ATH-020-05<br>`archivar_registros.feature`: BDD-ATH-025-03<br>`rendimiento.feature`: BDD-TRV-002-01 | citas, atenciones, pacientes, medicos |
| **RF-21** Reporte de citas (Should) | HU-021 | `control_acceso_roles.feature`: BDD-ACC-002-01<br>`archivar_registros.feature`: BDD-ATH-025-03<br>`reportes.feature`: BDD-REP-021-01, BDD-REP-021-02, BDD-REP-021-03, BDD-REP-021-04, BDD-REP-021-05<br>`rendimiento.feature`: BDD-TRV-002-01 | citas, medicos, especialidades, centros_medicos |
| **RF-22** Reporte de pacientes atendidos (Should) | HU-022 | `control_acceso_roles.feature`: BDD-ACC-002-01<br>`archivar_registros.feature`: BDD-ATH-025-03<br>`reportes.feature`: BDD-REP-021-05, BDD-REP-022-01, BDD-REP-022-02, BDD-REP-022-03, BDD-REP-022-04, BDD-REP-022-05<br>`rendimiento.feature`: BDD-TRV-002-01 | citas, pacientes, centros_medicos |
| **RF-23** Exportar reportes (Should) | HU-023 | `control_acceso_roles.feature`: BDD-ACC-002-01<br>`reportes.feature`: BDD-REP-021-05, BDD-REP-023-01, BDD-REP-023-02, BDD-REP-023-03, BDD-REP-023-04, BDD-REP-023-05<br>`rendimiento.feature`: BDD-TRV-002-01 | citas, pacientes, medicos, especialidades, centros_medicos (datos de RF-21 y RF-22) |
| **RF-24** Restablecer contraseña por correo (Should) | HU-024 | `autenticacion.feature`: BDD-ACC-001-10<br>`restablecer_contrasena.feature`: BDD-ACC-024-01, BDD-ACC-024-02, BDD-ACC-024-03, BDD-ACC-024-04, BDD-ACC-024-05, BDD-ACC-024-06, BDD-ACC-024-07, BDD-ACC-024-08, BDD-ACC-024-09 | users, password_reset_tokens |
| **RF-25** Archivar registros vencidos (Should) | HU-025 | `archivar_registros.feature`: BDD-ATH-025-01, BDD-ATH-025-02, BDD-ATH-025-03, BDD-ATH-025-04, BDD-ATH-025-05, BDD-ATH-025-06, BDD-ATH-025-07 | citas (archivado_en), atenciones |
| **RF-26** Recordatorio de cita (Could, v1.3) | HU-026 | `mejoras.feature`: BDD-MEJ-026-01, BDD-MEJ-026-02, BDD-MEJ-026-03 | citas (recordatorio_enviado_en), pacientes, users, medicos, especialidades, centros_medicos |
| **RF-27** Lista de espera (Could, v1.3) | HU-027 | `mejoras.feature`: BDD-MEJ-027-01, BDD-MEJ-027-02, BDD-MEJ-027-03, BDD-MEJ-027-04, BDD-MEJ-027-05, BDD-MEJ-027-06 | lista_espera, pacientes, medicos, horarios_atencion, citas, users |
| **RF-28** Indicador de inasistencias (Could, v1.3) | HU-028 | `mejoras.feature`: BDD-MEJ-028-01, BDD-MEJ-028-02, BDD-MEJ-028-03 | citas, medicos, especialidades, centros_medicos |
| **RF-29** Feriados de Bolivia (Must, v1.5) | HU-029 | `feriados.feature`: BDD-FER-029-01, BDD-FER-029-02, BDD-FER-029-03, BDD-FER-029-04, BDD-FER-029-05, BDD-FER-029-06, BDD-FER-029-07, BDD-FER-029-08 | feriados, citas, horarios_atencion, lista_espera, users |

## 2. Requisitos no funcionales

| Requisito | Historia de usuario | Escenarios BDD | Entidades involucradas |
|---|---|---|---|
| **RNF-01** Un paciente con cuenta debe poder completar una reserva (RF-11) en un máximo de 5 minutos, desde que inicia el proceso hasta ver la confirmación (Must) | HU-011 | `reservar_cita.feature`: BDD-CIT-011-02 | citas |
| **RNF-02** En uso normal, las consultas y operaciones del sistema deben responder en un máximo de 3 segundos (Should) | Transversal | `rendimiento.feature`: BDD-TRV-002-01 | Todas (índices de la sección 5 del diccionario) |
| **RNF-03** Las contraseñas se almacenan cifradas con hash; nunca en texto plano (Must) | HU-001, HU-003 | `autenticacion.feature`: BDD-ACC-001-10 | users (password) |
| **RNF-04** Toda comunicación entre navegador y servidor usa HTTPS (Must) | Transversal | Sin escenario (se verifica por inspección o demostración) | — (configuración del servidor) |
| **RNF-05** El inicio de sesión del paciente exige resolver un captcha (Must) | HU-001 | `autenticacion.feature`: BDD-ACC-001-02, BDD-ACC-001-07 | — (sesión; sin tabla de negocio) |
| **RNF-06** El enlace de restablecimiento de contraseña es de un solo uso y vence en un plazo definido (propuesta: 60 minutos) (Must) | HU-024 | `restablecer_contrasena.feature`: BDD-ACC-024-07 | password_reset_tokens |
| **RNF-07** Se registra qué usuario crea o modifica información clínica y cuándo (Should) | HU-018 | `agenda_atencion_medica.feature`: BDD-ATH-018-01, BDD-ATH-018-05 | atenciones, atencion_versiones (user_id, created_at) |
| **RNF-08** Bajo reservas simultáneas, el sistema no debe generar citas duplicadas; la unicidad la garantiza también la base de datos (Must) | HU-011, HU-012, HU-014 | `reservar_cita.feature`: BDD-CIT-011-07<br>`reprogramar_cita.feature`: BDD-CIT-014-07 | citas (citas_medico_sin_solape_excl, citas_paciente_fecha_confirmada_unique) |
| **RNF-09** Se realizan copias de respaldo de la base de datos, dado que los datos se conservan 10 años. Frecuencia: diaria (Must) | Transversal | Sin escenario (se verifica por inspección o demostración) | Todas (respaldo) |
| **RNF-10** Toda la interfaz está en español (Bolivia) (Must) | Transversal | Sin escenario (se verifica por inspección o demostración) | — (interfaz) |
| **RNF-11** El sistema funciona en las dos últimas versiones estables de Chrome y Edge (Must) | Transversal | Sin escenario (se verifica por inspección o demostración) | — (interfaz) |
| **RNF-12** La interfaz se adapta a pantallas de computadora, tablet y teléfono (Should) | Transversal | Sin escenario (se verifica por inspección o demostración) | — (interfaz) |
| **RNF-13** Disponibilidad 24/7 con objetivo de 99 % mensual (Should) | Transversal | Sin escenario (se verifica por inspección o demostración) | — (infraestructura) |
| **RNF-14** Captcha aritmético accesible, con bloqueo tras 5 fallos (Must) | HU-001, HU-004 | `autenticacion.feature`: BDD-ACC-001-08<br>`autorregistro_paciente.feature`: BDD-PAC-004-04, BDD-PAC-004-05 | — (sesión y RateLimiter) |

## 3. Resumen de cobertura

| Elemento | Cobertura |
|---|---|
| Requisitos funcionales con historia y escenarios | 29 de 29 (RF-26 a RF-28: mejoras v1.3; RF-29: feriados, v1.5) |
| Requisitos no funcionales con escenario | 8 de 14 (el resto se verifica por inspección, demostración o monitoreo, según la sección 4 del PRD) |
| Criterios de aceptación con escenario | 306 de 307 (CA-016-06 bloqueado por el hallazgo H-04) |
| Tablas del modelo usadas por al menos un requisito | 13 de 13 |

## 4. Trazabilidad completa

Generada con `python3 agents/herramientas/trazabilidad.py` a partir del código, las pruebas, git y los veredictos guardados en `evidencia/`.

- **Verificado:** los escenarios pasan y los agentes de seguridad y calidad aprobaron el cambio.
- **Pruebas en verde:** los escenarios pasan. La función se desarrolló antes de existir el ciclo de agentes, así que no tiene revisión individual; la cubren los controles generales (SAST, ASVS y la puerta de calidad sobre todo el código).
- **Commits:** los que citan la historia o, si ninguno la cita, el que agregó sus pruebas.

| Requisito | Historia | Escenarios BDD | Pruebas | Commit | Revisión de seguridad | Revisión de calidad | Estado |
|---|---|---|---|---|---|---|---|
| **RF-01** Iniciar y cerrar sesión (Must) | HU-001 | 10 escenarios, 15 de 15 casos en verde | `flujos.spec.js`, `AutenticacionTest`, `CabecerasSeguridadTest`, `ConfiguracionSeguraTest`, `EntradaInvalidaTest`, `EvasionLimiteContrasenasTest`, `FuerzaBrutaTest`, `LimitePeticionesTest`, `LimpiarCacheVencidaTest` | `dcbadc2`, `95153dc`, `d67d3e3` | [Aprobado](../evidencia/agentes/HU-001/6-seguridad-segunda.json) | [Aprobado](../evidencia/agentes/HU-001/8-calidad.json) | Verificado |
| **RF-02** Restringir acceso por rol (Must) | HU-002 | 8 escenarios, 56 de 56 casos en verde | `flujos.spec.js`, `ControlAccesoRolesTest`, `AgendaAtencionTest`, `HistorialTest`, `DisponibilidadTest`, `CancelarCitaTest`, `ConsultarCitasTest`, `ReprogramarCitaTest`, `ReservarCitaTest`, `RegistroAsistidoPacientesTest`, `ReportesTest` | `7b4ccf4` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-03** Gestionar usuarios (Must) | HU-003 | 8 escenarios, 13 de 13 casos en verde | `AdministradorInicialAccesoTest`, `AdministradorInicialTest`, `EntradaInvalidaTest`, `GestionUsuariosTest` | `4fd404d`, `807af45`, `4a55e99` | [Aprobado](../evidencia/agentes/HU-003/6-seguridad-segunda.json) | [Aprobado](../evidencia/agentes/HU-003/8-calidad.json) | Verificado |
| **RF-04** Autorregistro y actualización de datos del paciente (Must) | HU-004 | 8 escenarios, 14 de 14 casos en verde | `EntradaInvalidaTest`, `LimitePeticionesTest`, `AutorregistroPacienteTest` | `2f45a35`, `60250ce` | [Aprobado](../evidencia/agentes/HU-004/2-seguridad.json) | [Aprobado](../evidencia/agentes/HU-004/5-calidad.json) | Verificado |
| **RF-05** Registrar y editar pacientes (Must) | HU-005 | 9 escenarios, 13 de 13 casos en verde | `flujos.spec.js`, `EntradaInvalidaTest`, `RegistroAsistidoPacientesTest` | `dcbadc2` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-06** Gestionar centros médicos (Must) | HU-006 | 7 escenarios, 12 de 12 casos en verde | `CentrosEspecialidadesTest` | `7b4ccf4` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-07** Gestionar especialidades (Must) | HU-007 | 2 escenarios, 2 de 2 casos en verde | `CentrosEspecialidadesTest` | `7b4ccf4` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-08** Gestionar médicos (Must) | HU-008 | 8 escenarios, 10 de 10 casos en verde | `MedicosTest`, `RegistroAsistidoPacientesTest` | `7b4ccf4` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-09** Gestionar horarios de atención (Must) | HU-009 | 7 escenarios, 14 de 14 casos en verde | `DisponibilidadTest`, `HorariosTest` | `7b4ccf4` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-10** Consultar disponibilidad (Must) | HU-010 | 8 escenarios, 11 de 11 casos en verde | `DisponibilidadTest` | `7b4ccf4` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-11** Reservar cita (Must) | HU-011 | 11 escenarios, 23 de 23 casos en verde | `flujos.spec.js`, `ReservarCitaTest` | `27de69c` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-12** Reservar cita asistida (Must) | HU-012 | 2 escenarios, 2 de 2 casos en verde | `ReservarCitaTest` | `7b4ccf4` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-13** Cancelar cita (Must) | HU-013 | 5 escenarios, 12 de 12 casos en verde | `flujos.spec.js`, `CancelarCitaTest` | `7b4ccf4` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-14** Reprogramar cita (Must) | HU-014 | 9 escenarios, 17 de 17 casos en verde | `ReprogramarCitaTest` | `7b4ccf4` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-15** Consultar mis citas (Must) | HU-015 | 4 escenarios, 5 de 5 casos en verde | `ConsultarCitasTest` | `7b4ccf4` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-16** Buscar y consultar citas (Should) | HU-016 | 4 escenarios, 8 de 8 casos en verde | `ConsultarCitasTest` | `7b4ccf4` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-17** Consultar agenda del médico (Must) | HU-017 | 8 escenarios, 11 de 11 casos en verde | `AgendaAtencionTest`, `AgendaDelDiaTest` | `7b4ccf4` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-18** Registrar atención médica (Must) | HU-018 | 5 escenarios, 8 de 8 casos en verde | `AgendaAtencionTest` | `7b4ccf4` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-19** Marcar inasistencia (Should) | HU-019 | 3 escenarios, 6 de 6 casos en verde | `AgendaAtencionTest` | `7b4ccf4` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-20** Consultar historial de citas (Should) | HU-020 | 6 escenarios, 6 de 6 casos en verde | `HistorialTest` | `7b4ccf4` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-21** Reporte de citas (Should) | HU-021 | 6 escenarios, 14 de 14 casos en verde | `flujos.spec.js`, `ReportesTest` | `7b4ccf4` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-22** Reporte de pacientes atendidos (Should) | HU-022 | 6 escenarios, 8 de 8 casos en verde | `ReportesTest` | `7b4ccf4` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-23** Exportar reportes (Should) | HU-023 | 6 escenarios, 7 de 7 casos en verde | `ReportesTest` | `7b4ccf4` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-24** Restablecer contraseña por correo (Should) | HU-024 | 9 escenarios, 15 de 15 casos en verde | `EntradaInvalidaTest`, `RestablecerContrasenaTest` | `dcbadc2` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-25** Archivar registros vencidos (Should) | HU-025 | 7 escenarios, 13 de 13 casos en verde | `ArchivadoTest` | `7b4ccf4` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-26** Recordatorio de cita (Could, v1.3) | HU-026 | 3 escenarios, 3 de 3 casos en verde | `RecordatorioCitaTest` | `a3ba118` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-27** Lista de espera (Could, v1.3) | HU-027 | 6 escenarios, 8 de 8 casos en verde | `ListaEsperaTest` | `a3ba118` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-28** Indicador de inasistencias (Could, v1.3) | HU-028 | 3 escenarios, 5 de 5 casos en verde | `InasistenciasTest` | `a3ba118` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
| **RF-29** Feriados de Bolivia (Must, v1.5) | HU-029 | 8 escenarios, 14 de 14 casos en verde | `FeriadosTest` | `1ba95bf` | Anterior al ciclo | Anterior al ciclo | Pruebas en verde |
