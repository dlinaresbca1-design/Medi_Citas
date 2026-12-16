# Hallazgos BDD — MediCita

Fecha de análisis: 02/12/2026. Fuentes: SRS/PRD MediCita v1.0 VALIDADO, HU-001 a HU-025, modelo ER (`docs/modelo-er/diagrama-er.svg`) y `database/schema.sql`.

Cada hallazgo separa **lo que dicen las fuentes** (hecho documentado) de **la propuesta del agente** (no aprobada). Ninguna propuesta se ha convertido en requisito: los escenarios afectados llevan la etiqueta `@pendiente-validacion` o están bloqueados.

Severidad: **CRÍTICO** impide definir un comportamiento esencial · **ALTO** puede producir resultados incorrectos · **MEDIO** limita cobertura o precisión · **BAJO** mejora documental.

No se encontraron hallazgos CRÍTICOS: todos los comportamientos esenciales (reserva, unicidad, cancelación, reprogramación, atención, permisos) tienen reglas suficientes para especificarse.

## Resumen

| ID | Severidad | Tema | Escenarios afectados | Estado |
|---|---|---|---|---|
| H-01 | ALTO | Categorías "programadas" y "pendientes" del reporte de citas | BDD-REP-021-01, BDD-REP-021-02 | PENDIENTE |
| H-02 | ALTO | Cita Confirmada cuya hora pasó sin marcarse | BDD-REP-021-*, BDD-ATH-020-01 | PENDIENTE |
| H-03 | MEDIO | Límite de 2 horas inclusivo y aplicable al Personal administrativo | BDD-CIT-013-02, BDD-CIT-014-04 | PENDIENTE |
| H-04 | MEDIO | Búsqueda de citas sin filtros «según se defina» | CA-016-06 (sin escenario) | BLOQUEADO |
| H-05 | MEDIO | Unicidad del correo: pendiente en HU, decidida en `database/schema.sql` | BDD-ACC-024-*, BDD-ACC-003-02 | PENDIENTE |
| H-06 | ALTO | Paciente registrado por el personal sin cuenta no puede autorregistrarse | BDD-PAC-004-03, BDD-PAC-005-01 | PENDIENTE |
| H-07 | MEDIO | Duración del bloqueo por captcha y accesibilidad del captcha | BDD-ACC-001-08, BDD-PAC-004-05 | PENDIENTE (15 min en el código, falta confirmar) |
| H-08 | MEDIO | Listas de campos obligatorios no definidas | BDD-ACC-003-02, BDD-PAC-004-02, BDD-PAC-005-02, BDD-CAT-006-02 | PENDIENTE |
| H-09 | MEDIO | Campos clínicos obligatorios no definidos | BDD-ATH-018-04 | PENDIENTE |
| H-10 | BAJO | La sección Gherkin de las HU mezcla palabras clave en inglés con texto en español | — | INFORMATIVO |
| H-11 | ALTO | Alcance de "sus pacientes" en el historial del médico | BDD-ATH-020-04 | PENDIENTE |
| H-12 | MEDIO | Reporte de pacientes atendidos: fecha de atención, semana y doble centro | BDD-REP-022-03 | PENDIENTE |
| H-13 | MEDIO | RNF-02 (3 s) y RNF-06 (60 min) son valores propuestos | BDD-TRV-002-01, BDD-ACC-024-07 | PENDIENTE |
| H-14 | MEDIO | Paciente con cita No asistió: ¿puede reservar otra el mismo día? | BDD-CIT-011-05 (fila No asistió) | PENDIENTE |
| H-15 | MEDIO | Cambio de centro, especialidad o desactivación con citas Confirmadas futuras | BDD-CAT-006-05, BDD-CAT-008-03, BDD-CAT-008-06 | PENDIENTE |
| H-16 | MEDIO | "Días" del horario: semanales recurrentes o fechas concretas | BDD-CAT-009-* | PENDIENTE |
| H-17 | BAJO | Mecanismo técnico del archivado | BDD-ATH-025-* | INFORMATIVO |
| H-18 | BAJO | El SRS cita MySQL; `database/schema.sql` y el backend usan PostgreSQL | Todos (implementación de pasos) | RESUELTO (SRS v1.1) |
| H-19 | MEDIO | Escenarios que requieren inyectar fallos | BDD-CIT-014-03, BDD-ATH-025-06, BDD-ACC-024-04 | PENDIENTE |
| H-20 | BAJO | Desactivar pacientes por el personal no está definido | BDD-TRV-008-01 (fila Pacientes) | PENDIENTE |

## Detalle

### H-01 — ALTO — Categorías "programadas" y "pendientes" del reporte de citas

- **Hecho documentado:** RF-21 pide la cantidad de citas "programadas, atendidas, canceladas, no asistidas y pendientes". Los estados del sistema son Confirmada, Atendida, Cancelada, No asistió y Reprogramada (SRS sección 3). "Programadas" y "pendientes" no son estados, y Reprogramada no figura en el reporte (HU-021 sección 12).
- **Impacto:** no se puede verificar el total del reporte ni en qué categoría cae una cita Confirmada o Reprogramada. Un reporte puede "cuadrar" con dos implementaciones distintas.
- **Cobertura actual:** los escenarios solo verifican Atendida, Cancelada y No asistió, que tienen equivalencia directa.
- **Pregunta:** ¿"programadas" = Confirmadas futuras? ¿"pendientes" = Confirmadas cuya hora ya pasó sin marcar? ¿Cómo se cuenta Reprogramada?
- **Propuesta (no aprobada):** programadas = Confirmadas con fecha futura; pendientes = Confirmadas con hora pasada; Reprogramada como categoría propia.

### H-02 — ALTO — Cita Confirmada cuya hora pasó sin marcarse

- **Hecho:** HU-019, HU-020 y HU-021 dejan pendiente qué ocurre con una cita Confirmada vencida. El diagrama de estados no tiene transición automática.
- **Impacto:** afecta al historial (¿es "pasada"?), a los reportes (H-01) y a BR-001 (sigue contando como activa ese día). En `database/schema.sql` sigue bloqueando la franja y el día del paciente.
- **Pregunta:** ¿se mantiene Confirmada, pasa a No asistió automáticamente o hay otro estado?

### H-03 — MEDIO — Límite de 2 horas

- **Hecho:** BR-003 dice "hasta 2 horas antes". HU-013 y HU-014 interpretan el límite como inclusivo (CA-03) y aplicable también al Personal administrativo, ambos marcados [I].
- **Cobertura:** BDD-CIT-013-02 y BDD-CIT-014-04 prueban 2 h 01 min, 2 h exactas y 1 h 59 min. La fila "exactamente 2 horas" depende de la confirmación.
- **Pregunta:** ¿confirmar que a las 2 h exactas se permite y que el personal no tiene excepción?

### H-04 — MEDIO — Búsqueda sin filtros (BLOQUEADO)

- **Hecho:** HU-016 CA-06 dice: "el sistema lista las citas del último año o solicita al menos un filtro, según se defina".
- **Impacto:** el criterio admite dos resultados opuestos; un escenario sería inverificable. **No se generó escenario.**
- **Pregunta:** ¿qué hace el sistema sin filtros?

### H-05 — MEDIO — Unicidad del correo

- **Hecho:** HU-003, HU-004 y HU-024 marcan la unicidad del correo como [PEND]. El modelo ER (`database/schema.sql`, supuesto S-02) la decidió como única porque la tabla `password_reset_tokens` de Laravel identifica la cuenta por correo.
- **Impacto:** si se aprueban correos compartidos, BDD-ACC-024-* necesitaría definir qué cuenta se restablece.
- **Acción:** confirmar S-02 con el responsable funcional.

### H-06 — ALTO — Paciente sin cuenta registrado por el personal

- **Hecho:** HU-005 permite registrar pacientes "sin cuenta"; HU-004 rechaza el autorregistro si el documento ya existe. HU-004 y HU-005 lo dejan pendiente.
- **Impacto:** un paciente registrado en ventanilla nunca podría crear su propia cuenta. BDD-PAC-004-03 verifica el rechazo tal como está escrito; puede quedar incorrecto si se resuelve el caso.
- **Pregunta:** ¿cómo obtiene cuenta un paciente ya registrado por el personal?

### H-07 — MEDIO — Captcha

- **Hecho:** RNF-14 exige bloqueo temporal tras 5 fallos y compatibilidad con lectores de pantalla; la duración del bloqueo, si es por usuario o por red y cómo termina están pendientes (HU-001, HU-004).
- **Definido por el código (HU-001, no aprobado):** 15 minutos contados desde el quinto fallo (`Captcha::MINUTOS_BLOQUEO`). En el inicio de sesión se cuenta por usuario e IP; en el registro, por IP. Termina solo al cumplirse el plazo, y una respuesta correcta antes del quinto fallo reinicia la cuenta. Lo comprueban `LimitePeticionesTest` y `BloqueoCaptchaTest`.
- **Pregunta:** ¿el responsable funcional confirma los 15 minutos y el alcance del bloqueo? Hasta entonces sigue pendiente.
- **Cobertura BDD:** solo se verifica que el bloqueo ocurre al quinto fallo. La accesibilidad requiere una prueba con lector de pantalla, fuera de Cucumber funcional.

### H-08 — MEDIO — Campos obligatorios

- **Hecho:** HU-003, HU-004, HU-005, HU-006 y HU-008 piden rechazar "un campo obligatorio vacío" sin listar los campos.
- **Propuesta usada en los Ejemplos (no aprobada):** se usaron solo los campos que `database/schema.sql` define como `NOT NULL`. Teléfono, dirección y correo del paciente quedaron fuera porque la BD los admite nulos, aunque HU-006 CA-01 los pide al registrar un centro.
- **Pregunta:** lista exacta de campos obligatorios por formulario.

### H-09 — MEDIO — Campos clínicos obligatorios

- **Hecho:** HU-018 deja pendiente qué campos clínicos son obligatorios. `database/schema.sql` hace obligatorio solo `diagnostico`.
- **Cobertura:** BDD-ATH-018-04 usa "sin diagnóstico" como caso; queda pendiente de validación.

### H-10 — BAJO — Gherkin dentro de las HU

- **Hecho:** la sección 11 de cada HU usa `Feature/Scenario/Given` con texto en español. Cucumber no admite mezclar idiomas en un mismo archivo.
- **Decisión:** los `.feature` de esta carpeta usan `# language: es` con todas las palabras clave en español y son la versión para automatizar. Las HU no se modificaron (son fuentes de solo lectura). Se recomienda indicar en las HU que su sección 11 es ilustrativa.

### H-11 — ALTO — "Sus pacientes" en el historial del médico

- **Hecho:** RF-20 permite al médico consultar el historial de "sus pacientes" sin definir el alcance (HU-020 sección 12).
- **Impacto:** un médico podría ver el historial (no clínico) de pacientes que nunca atendió, o quedarse sin ver el de pacientes con citas futuras.
- **Cobertura:** BDD-ATH-020-04 usa un paciente atendido por el médico, el caso menos discutible.

### H-12 — MEDIO — Reporte de pacientes atendidos

- **Hecho:** el alcance del SRS (1.2 punto 9) habla de "pacientes que solicitaron atención" y RF-22 de "pacientes atendidos". No se definen el primer día de la semana, si "fecha de atención" es la de la cita o la del registro, ni cómo se cuenta un paciente atendido en dos centros en el mismo período.
- **Cobertura:** se sigue RF-22. La semana de prueba (01/03/2027 lunes a 07/03/2027 domingo) es una propuesta.

### H-13 — MEDIO — Valores propuestos en RNF

- **Hecho:** RNF-02 (3 s) y RNF-06 (60 min) están marcados [PR] "por confirmar" en el SRS.
- **Cobertura:** BDD-TRV-002-01 y BDD-ACC-024-07 llevan `@pendiente-validacion`. RNF-02 se mide con prueba de carga, no con Cucumber funcional.

### H-14 — MEDIO — No asistió y BR-001

- **Hecho:** BR-001 limita citas "activas (Confirmada)". HU-019 CA-07 permite reservar el mismo día tras una No asistió (marcado [I]); HU-019 deja pendiente si la franja es reutilizable.
- **Cobertura:** fila "No asistió" de BDD-CIT-011-05 con `@pendiente-validacion`. `database/schema.sql` ya lo permite (el índice único solo considera `confirmada`).

### H-15 — MEDIO — Cambios en catálogos con citas futuras

- **Hecho:** HU-006, HU-007 y HU-008 dejan pendiente qué pasa con las citas Confirmadas futuras al desactivar un centro, una especialidad o un médico, y si un médico puede cambiar de centro (BR-004 solo impide un segundo centro).
- **Cobertura:** los escenarios solo verifican que no se ofrecen para nuevas reservas y que las citas se conservan.

### H-16 — MEDIO — Días del horario

- **Hecho:** HU-009 deja pendiente si los días son semanales recurrentes o fechas concretas. `database/schema.sql` (S-04) eligió días de la semana (1 a 7).
- **Cobertura:** los escenarios usan días de la semana; si se aprueban fechas concretas, BDD-CAT-009-* deben revisarse.

### H-17 — BAJO — Archivado

- **Hecho:** HU-025 deja el mecanismo técnico para el diseño. `database/schema.sql` usa la marca `citas.archivado_en` (S-07).
- **Cobertura:** los escenarios verifican comportamiento (fuera de consultas, íntegro, idempotente), no el mecanismo, así que sirven para cualquier implementación.

### H-18 — BAJO — Motor de base de datos

- **Hecho:** el SRS (CON-04, 2.5, 5.3) propone MySQL "modificable". `database/schema.sql` y `backend/.env.example` (`DB_CONNECTION=pgsql`) usan PostgreSQL.
- **Impacto:** solo en la implementación de los pasos y la preparación de datos. Se recomienda actualizar el SRS.
- **Resolución (02/12/2026):** el SRS se actualizó a v1.1 con PostgreSQL en CON-04, 2.5, 5.3, 6.2 y el apéndice F.

### H-19 — MEDIO — Escenarios con inyección de fallos

- BDD-CIT-014-03 (fallo al crear la nueva cita), BDD-ATH-025-06 (fallo a mitad del archivado) y BDD-ACC-024-04 (correo caído) necesitan un mecanismo de prueba para simular fallos (doble de prueba del servicio de correo, transacción forzada). Llevan la etiqueta `@tecnico` o `@error-servicio-externo`.

### H-20 — BAJO — Desactivar pacientes

- **Hecho:** HU-005 no define si el personal puede desactivar pacientes. La fila "Pacientes" de BDD-TRV-008-01 solo verifica que no exista la opción de eliminar.

## Escenarios sin respaldo directo

Ninguno sin fuente. Todos los escenarios tienen al menos un CA, una BR o un RNF de origen. Dos usan además el modelo de datos:

- **BDD-TRV-008-02 (pendiente de validación):** la BD rechaza borrar un centro con médicos. No sale de ningún CA; se apoya en BR-008 y en `ON DELETE RESTRICT` de `database/schema.sql`.
- **BDD-ACC-001-10:** inspección del hash. El comportamiento sale de RNF-03 y de cuatro CA; de `database/schema.sql` solo toma el nombre de la columna `users.password`.

## Requisitos sin cobertura

- **CA-016-06:** bloqueado (H-04).
- **RNF-04, RNF-09, RNF-10, RNF-11, RNF-12 y RNF-13:** NO APLICA a escenarios BDD; se verifican por inspección, demostración o monitoreo según el SRS 7.1.
