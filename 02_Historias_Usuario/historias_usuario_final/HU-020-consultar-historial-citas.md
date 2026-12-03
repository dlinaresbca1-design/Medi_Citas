# HU-020 — Consultar historial de citas

> **Como** paciente, médico o Administrador,
> **quiero** consultar el historial de citas pasadas con su estado,
> **para** dar seguimiento a la atención recibida o brindada, sabiendo qué ocurrió con cada cita, dentro de lo que mi rol puede ver.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-020 |
| Título | Consultar historial de citas |
| Módulo | Atención médica e historial |
| Actor principal | Paciente (el propio), Médico (sus pacientes), Administrador (todos) **[P]** |
| Prioridad | Media **[P]** (FR-020) |
| Estimación | 3 Story Points — *Justificación:* consulta de solo lectura con tres alcances de visibilidad distintos por rol, restricción de información clínica al médico que atendió y límite de un año; sin cálculos ni integraciones. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-020 · F-12 → O-05 → P-05 · BR-008, BR-010, BR-011 · NFR-002 · A-05.

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actores | Paciente (propio), Médico (sus pacientes), Administrador (todos) | [P] |
| Necesidad | Consultar el historial de citas | [P] |
| Valor | Contar con información organizada para el seguimiento de la atención (P-05, O-05) | [P] |
| Módulo | Atención médica e historial (F-12) | [P] |
| Datos mostrados | Citas pasadas con estado | [P] |
| Datos que ve el paciente | Fecha, centro, médico, especialidad y estado (sin información clínica) | [P] |
| La información clínica solo la ve el médico que atendió la cita | Sí; no la ven el paciente, otros médicos ni otros roles, incluido el Administrador | [P] (BR-011) |
| Solo se muestran las citas del último año; las anteriores están archivadas | Sí | [P] (aceptación, BR-008, A-05) |
| Roles sin acceso | Personal administrativo y Contabilidad (no figuran como actores de FR-020) | [I] (matriz de HU-002) |
| Estados posibles de la cita | Confirmada, Atendida, Cancelada, No asistió, Reprogramada | [PR] |
| El historial incluye citas pasadas de todos los estados finales | FR-020 no restringe por estado | [I] |
| Diferencia con "Mis citas" (HU-015): el historial se centra en citas pasadas | FR-020 indica "citas pasadas" | [I] |
| El médico ve la información clínica de las citas que él atendió; de las demás de ese paciente solo los datos no clínicos | Aplicación de BR-011 | [I] |
| Qué significa "sus pacientes" para el médico (los que tienen o tuvieron citas con él, o solo los que atendió) | No definido | [PEND] |
| Qué se considera "cita pasada" cuando una cita Confirmada ya venció sin marcarse como Atendida o No asistió | No definido | [PEND] |
| Filtros, orden y paginación | No definidos | [PEND] |
| Si el Administrador ve los datos de contacto del paciente en el historial | No definido | [PEND] |

---

## 3. Precondiciones

- El usuario tiene sesión iniciada (HU-001) con rol Paciente, Médico o Administrador (HU-002).
- Existen citas pasadas dentro del último año (HU-011, HU-012, HU-018, HU-019) para obtener resultados.
- Si el usuario es médico: está asociado a un médico registrado (HU-008).

---

## 4. Reglas de negocio

### RN-01 — Alcance por rol (BR-010)
El paciente ve solo su propio historial. El médico ve el historial de sus pacientes. El Administrador ve el de todos.

### RN-02 — Información clínica restringida (BR-011)
La información clínica de una cita solo la ve el médico que la atendió. El paciente, otros médicos y el Administrador no la ven.

### RN-03 — Datos visibles para el paciente
El paciente consulta fecha, centro, médico, especialidad y estado de sus citas pasadas (FR-020).

### RN-04 — Solo el último año (BR-008, A-05)
Las citas con más de 1 año salen del historial consultable y pasan a archivo; no se muestran aquí.

### RN-05 — Solo citas pasadas
El historial muestra citas cuya fecha y hora ya pasaron **[I]**.

### RN-06 — Roles sin acceso
El Personal administrativo y Contabilidad no consultan el historial por esta función (HU-002).

---

## 5. Descripción funcional

1. **Qué hace:** muestra el historial de citas pasadas con su estado, según el alcance del rol.
2. **Datos que introduce:** ninguno obligatorio. Para el médico y el Administrador, el paciente a consultar; filtros opcionales aún no definidos.
3. **Datos que consulta:** citas pasadas del último año, con fecha, centro, médico, especialidad y estado.
4. **Validaciones:**
   - Sesión iniciada con rol Paciente, Médico o Administrador.
   - El paciente solo recupera citas de su propia cuenta.
   - El médico solo recupera pacientes dentro de su alcance **[PEND]**.
   - Se excluyen las citas archivadas (más de 1 año).
5. **Resultado exitoso:** se muestra el listado de citas pasadas con su estado. Para el médico que atendió una cita, se puede ver además la información clínica que él registró (HU-018).
6. **Resultado cuando no hay citas:** se informa que no hay citas en el historial **[I]**.
7. **Información que se actualiza:** ninguna. Es una consulta de solo lectura.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El usuario debe estar autenticado. |
| HU-002 Restringir acceso por rol | Define el alcance de cada rol y excluye a Personal administrativo y Contabilidad. |
| HU-008 Gestionar médicos (indirecta) | Vincula al usuario médico con su registro. |
| HU-011 Reservar cita y HU-012 Reservar cita asistida | Generan las citas del historial. |
| HU-013, HU-014, HU-018, HU-019 | Generan los estados finales (Cancelada, Reprogramada, Atendida, No asistió). |
| HU-015 Consultar mis citas (relacionada) | Debe delimitarse qué muestra cada una para no duplicar funcionalidad. |
| HU-025 Archivar registros vencidos (relacionada) | Define cuándo las citas salen del historial consultable. |

---

## 7. Criterios de aceptación

### CA-01 — El paciente consulta su historial
**Dado que** un paciente autenticado tiene citas pasadas en el último año
**Cuando** consulta su historial
**Entonces** ve sus citas pasadas con fecha, centro, médico, especialidad y estado.

### CA-02 — El paciente solo ve el suyo
**Dado que** existen citas pasadas de varios pacientes
**Cuando** un paciente consulta su historial
**Entonces** ve únicamente las suyas.

### CA-03 — El paciente no ve información clínica
**Dado que** una cita pasada fue Atendida y tiene información clínica
**Cuando** el paciente la consulta en su historial
**Entonces** ve fecha, centro, médico, especialidad y estado, pero no diagnóstico, receta, indicaciones ni exámenes (BR-011).

### CA-04 — Solo el último año
**Dado que** un historial tiene citas con más de 1 año
**Cuando** se consulta
**Entonces** solo se muestran las citas del último año.

### CA-05 — Todos los estados pasados
**Dado que** el historial tiene citas Atendidas, Canceladas, No asistió y Reprogramadas
**Cuando** se consulta
**Entonces** cada una aparece con su estado.

### CA-06 — El médico consulta el historial de sus pacientes
**Dado que** un médico autenticado tiene pacientes dentro de su alcance
**Cuando** consulta el historial de uno de ellos
**Entonces** ve las citas pasadas de ese paciente con su estado.

### CA-07 — El médico ve la información clínica solo de las citas que atendió
**Dado que** un paciente tuvo citas atendidas por el médico A y por el médico B
**Cuando** el médico A consulta el historial de ese paciente
**Entonces** ve la información clínica de las citas que él atendió y no la de las atendidas por el médico B (BR-011).

### CA-08 — El Administrador consulta todo el historial sin información clínica
**Dado que** el Administrador está autenticado
**Cuando** consulta el historial de cualquier paciente
**Entonces** ve las citas pasadas con su estado y no ve información clínica (BR-011).

### CA-09 — Citas futuras no aparecen
**Dado que** el paciente tiene citas futuras Confirmadas
**Cuando** consulta su historial
**Entonces** esas citas no aparecen en el historial.

### CA-10 — Historial vacío
**Dado que** no existen citas pasadas dentro del alcance
**Cuando** se consulta el historial
**Entonces** el sistema informa que no hay citas en el historial.

### CA-11 — Roles sin acceso
**Dado que** un usuario con rol Personal administrativo o Contabilidad está autenticado
**Cuando** intenta abrir el historial de citas
**Entonces** el sistema deniega el acceso (HU-002).

### CA-12 — Paciente no accede a historial ajeno
**Dado que** un paciente está autenticado
**Cuando** intenta ver el historial de otro paciente
**Entonces** el sistema deniega el acceso.

### CA-13 — Tiempo de respuesta
**Dado que** hay uso normal del sistema
**Cuando** se consulta el historial
**Entonces** el sistema responde en un máximo de 3 segundos (NFR-002).

---

## 8. Caso exitoso

**Escenario:** el Dr. López revisa el historial de una paciente antes de atenderla.

| Paso | Detalle |
|---|---|
| Entrada | El Dr. López abre "Historial", selecciona a la paciente María Rojas. |
| Validación | El sistema verifica el rol Médico, que María está dentro de su alcance y que solo se consulten citas pasadas del último año. |
| Procesamiento | Recupera las citas pasadas de María con estado. Para las atendidas por el Dr. López, adjunta la información clínica que él registró. |
| Resultado | Ve, por ejemplo: 05/03/2026, Centro Sur, Pediatría, Atendida (con su información clínica); 10/07/2026, Centro Norte, Dermatología, Atendida por otro médico (sin información clínica); y 15/09/2026, Cancelada. |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Sin citas pasadas en el alcance | Consultar | Mensaje de historial vacío | Ningún dato |
| E-02 | Paciente intenta ver el historial de otro | Abrir historial ajeno | Acceso denegado | Datos del otro paciente |
| E-03 | Médico consulta un paciente fuera de su alcance | Consultar | Acceso denegado | Datos del paciente |
| E-04 | Intento de ver información clínica sin ser el médico que atendió | Abrir el detalle | Se muestra solo la parte no clínica o se deniega | Información clínica |
| E-05 | Rol sin permiso | Abrir la función | Acceso denegado | Ningún dato |
| E-06 | Sin sesión | Abrir la función | Redirección al inicio de sesión | Ningún dato |

---

## 10. Integridad / No modificación

Esta HU es de solo lectura; ninguna consulta, exitosa o fallida:

- Crea, modifica, cancela ni elimina citas ni información clínica.
- Expone información clínica a quien no atendió la cita.
- Muestra citas archivadas (más de 1 año).
- Cambia el estado de ninguna cita.

---

## 11. Gherkin / BDD

```gherkin
Feature: Consultar historial de citas

  Scenario: El paciente consulta su historial
    Given un paciente autenticado con citas pasadas en el último año
    When consulta su historial
    Then ve sus citas pasadas con fecha, centro, médico, especialidad y estado

  Scenario: El paciente solo ve su propio historial
    Given existen citas pasadas de varios pacientes
    When un paciente consulta su historial
    Then ve únicamente las suyas

  Scenario: El paciente no ve información clínica
    Given una cita pasada fue Atendida y tiene información clínica
    When el paciente la consulta en su historial
    Then no ve diagnóstico, receta, indicaciones ni exámenes

  Scenario: Solo se muestra el último año
    Given un historial tiene citas con más de 1 año
    When se consulta
    Then solo se muestran las citas del último año

  Scenario: Se muestran todos los estados pasados
    Given el historial tiene citas Atendidas, Canceladas, No asistió y Reprogramadas
    When se consulta
    Then cada cita aparece con su estado

  Scenario: El médico consulta el historial de sus pacientes
    Given un médico autenticado con pacientes dentro de su alcance
    When consulta el historial de uno de ellos
    Then ve las citas pasadas de ese paciente con su estado

  Scenario: El médico solo ve la información clínica de las citas que atendió
    Given un paciente tuvo citas atendidas por el médico A y por el médico B
    When el médico A consulta el historial de ese paciente
    Then ve la información clínica de las citas que él atendió
    And no ve la de las atendidas por el médico B

  Scenario: El Administrador consulta el historial sin información clínica
    Given el Administrador autenticado
    When consulta el historial de cualquier paciente
    Then ve las citas pasadas con su estado
    And no ve información clínica

  Scenario: Las citas futuras no aparecen
    Given el paciente tiene citas futuras Confirmadas
    When consulta su historial
    Then esas citas no aparecen

  Scenario: Historial vacío
    Given no existen citas pasadas dentro del alcance
    When se consulta el historial
    Then el sistema informa que no hay citas en el historial

  Scenario: Roles sin acceso
    Given un usuario con rol Personal administrativo o Contabilidad
    When intenta abrir el historial de citas
    Then el sistema deniega el acceso
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Qué significa "sus pacientes" para el médico: pacientes con citas con él, solo los que atendió, o los de su centro o especialidad | Pendiente de definición |
| Qué ocurre con una cita Confirmada cuya hora ya pasó y no fue marcada como Atendida ni No asistió (¿aparece como pasada y en qué estado?) | Pendiente de definición |
| Cómo localiza el médico o el Administrador al paciente cuyo historial consulta (nombre, documento) | Pendiente de definición |
| Filtros, orden y paginación del historial | Pendiente de definición |
| Si el Administrador ve datos de contacto del paciente en el historial | Pendiente de definición |
| Si el historial muestra el vínculo entre una cita Reprogramada y la nueva | Pendiente de definición |
| Diferencia exacta entre "Mis citas" (HU-015) y el historial del paciente | Pendiente de definición |
| Cómo se presenta el historial (lista, línea de tiempo) | Pendiente de definición (etapa de diseño, SRS 5.1) |
