# HU-017 — Consultar agenda del médico

> **Como** médico,
> **quiero** ver mi agenda de un día con las citas que me corresponden, el paciente, la hora, el motivo y el estado,
> **para** prepararme para la atención y saber a quién atenderé y cuándo, sin depender del personal administrativo ni de registros manuales.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-017 |
| Título | Consultar agenda del médico |
| Módulo | Atención médica e historial |
| Actor principal | Médico **[P]** |
| Prioridad | Alta **[P]** (FR-017) |
| Estimación | 2 Story Points — *Justificación:* consulta de solo lectura filtrada por el médico autenticado y por fecha, con 4 datos por cita; la complejidad se limita a vincular al usuario con su médico y a la restricción de visibilidad. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-017 · F-10 → O-04 → P-02, P-03 · BR-007, BR-010 · NFR-002 · CU-04 (paso inicial) · A-05.

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Médico autenticado | [P] |
| Necesidad | Consultar su agenda | [P] |
| Valor | Mantener organizadas y consultables las agendas de los médicos (O-04); evitar conflictos de horario (P-02) | [P] |
| Módulo | Atención médica e historial (F-10) | [P] |
| Datos mostrados | Citas del médico por fecha, con paciente, hora, motivo y estado | [P] |
| Solo ve sus propias citas del día | Sí | [P] (aceptación, BR-010) |
| El médico solo consulta su agenda; no la modifica | Sí | [P] (PD-05, confirmado) |
| El médico se identifica por el usuario asociado a su registro | FR-008: usuario asociado | [I] |
| Estados posibles de la cita | Confirmada, Atendida, Cancelada, No asistió, Reprogramada | [PR] |
| La agenda incluye citas de todos los estados | FR-017 no restringe por estado | [I] |
| El motivo de la consulta lo ve el médico | Figura explícitamente en las salidas | [P] |
| La agenda no muestra información clínica de otros médicos | Solo la ve el médico que atendió la cita | [P] (BR-011) |
| Desde una cita Confirmada propia el médico registra la atención o marca inasistencia | HU-018 y HU-019 parten de esta agenda | [I] |
| Solo se consultan citas del último año | Tras 1 año pasan a archivo | [P] / [I] (BR-008, A-05) |
| Si la agenda muestra, para una cita ya Atendida, la información clínica que el propio médico registró | No definido | [PEND] |
| Si se puede consultar un rango (semana) o solo un día | FR-017 indica "por fecha" | [PEND] |
| Fecha mostrada por defecto al abrir la agenda | No definida (se asume hoy) | [PEND] |
| Si la agenda muestra también las franjas libres o solo las citas | No definido (FR-017 indica solo citas) | [PEND] |
| Orden de las citas | No definido (se asume por hora) | [PEND] |

---

## 3. Precondiciones

- El médico tiene sesión iniciada (HU-001) con rol Médico y cuenta activa (HU-003).
- El usuario está asociado a un médico registrado (HU-008).
- Para ver resultados: el médico tiene citas registradas en la fecha consultada (HU-011, HU-012).

---

## 4. Reglas de negocio

### RN-01 — Solo citas propias (BR-007, BR-010)
El médico ve únicamente las citas que le corresponden. No ve la agenda de otros médicos.

### RN-02 — Solo consulta
El médico consulta su agenda; no crea, cancela ni reprograma citas ni modifica horarios (BR-005, BR-007).

### RN-03 — Datos de cada cita
Cada cita muestra paciente, hora, motivo y estado (FR-017).

### RN-04 — Información clínica restringida (BR-011)
La agenda no expone información clínica de citas atendidas por otros médicos.

### RN-05 — Solo el último año (BR-008, A-05)
Las citas con más de 1 año salen de las consultas normales y no se muestran.

---

## 5. Descripción funcional

1. **Qué hace:** muestra al médico autenticado las citas que tiene en la fecha elegida.
2. **Datos que introduce:** la fecha a consultar.
3. **Datos que consulta:** las citas asociadas al médico en esa fecha, con paciente, hora, motivo y estado.
4. **Validaciones:**
   - Se requiere sesión iniciada con rol Médico.
   - El usuario está asociado a un médico.
   - La fecha tiene formato válido (dd/mm/aaaa) **[I]**.
   - Solo se recuperan citas de ese médico dentro del último año.
5. **Resultado exitoso:** se listan las citas del día ordenadas por hora **[I]**. Desde una cita Confirmada propia, el médico puede registrar la atención (HU-018) o marcar inasistencia (HU-019).
6. **Resultado cuando no hay citas:** se informa que no tiene citas en esa fecha **[I]**.
7. **Información que se actualiza:** ninguna. Es una consulta de solo lectura.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El médico debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al rol Médico y a sus propias citas. |
| HU-003 Gestionar usuarios y HU-008 Gestionar médicos | Vinculan al usuario con su registro de médico. |
| HU-009 Gestionar horarios de atención (relacionada) | Define las franjas donde caen las citas. |
| HU-011 Reservar cita y HU-012 Reservar cita asistida | Generan las citas que aparecen en la agenda. |
| HU-018 Registrar atención médica y HU-019 Marcar inasistencia (dependientes) | Parten de esta agenda para seleccionar la cita. |
| HU-013 Cancelar cita y HU-014 Reprogramar cita (relacionadas) | Sus cambios de estado se reflejan en la agenda. |
| HU-025 Archivar registros vencidos (relacionada) | Define cuándo las citas salen de esta consulta. |

---

## 7. Criterios de aceptación

### CA-01 — Consulta de la agenda de un día
**Dado que** un médico autenticado tiene citas en una fecha
**Cuando** abre su agenda de ese día
**Entonces** ve solo sus citas de ese día, con paciente, hora, motivo y estado.

### CA-02 — Solo ve sus propias citas
**Dado que** existen citas de varios médicos en la misma fecha
**Cuando** un médico abre su agenda
**Entonces** no ve citas de otros médicos.

### CA-03 — Todos los estados visibles
**Dado que** el médico tiene citas Confirmadas, Atendidas, Canceladas, No asistió y Reprogramadas en un día
**Cuando** abre su agenda de ese día
**Entonces** cada cita aparece con su estado correspondiente.

### CA-04 — Orden por hora
**Dado que** el médico tiene varias citas en un día
**Cuando** abre su agenda
**Entonces** las citas se muestran ordenadas por hora.

### CA-05 — Día sin citas
**Dado que** el médico no tiene citas en la fecha elegida
**Cuando** abre su agenda de ese día
**Entonces** el sistema informa que no tiene citas.

### CA-06 — Cambios reflejados
**Dado que** una cita del médico fue reservada, cancelada o reprogramada
**Cuando** el médico vuelve a abrir su agenda
**Entonces** la agenda refleja el cambio.

### CA-07 — Acceso a registrar atención o inasistencia
**Dado que** el médico ve una cita propia en estado Confirmada
**Cuando** la selecciona
**Entonces** puede iniciar el registro de la atención o marcar la inasistencia (HU-018, HU-019).

### CA-08 — Sin información clínica de otros médicos
**Dado que** una cita fue atendida por otro médico
**Cuando** el médico consulta su propia agenda
**Entonces** no ve información clínica de esa cita (BR-011).

### CA-09 — Citas archivadas no se muestran
**Dado que** una cita tiene más de 1 año
**Cuando** el médico consulta su agenda de esa fecha
**Entonces** la cita no aparece.

### CA-10 — Rol no autorizado
**Dado que** un usuario con rol Paciente, Personal administrativo, Administrador o Contabilidad está autenticado
**Cuando** intenta abrir la agenda del médico
**Entonces** el sistema deniega el acceso (HU-002).

### CA-11 — Usuario Médico sin médico asociado
**Dado que** un usuario con rol Médico no está asociado a un médico registrado
**Cuando** intenta abrir su agenda
**Entonces** el sistema informa que no hay una agenda asociada y no muestra citas de nadie.

### CA-12 — Tiempo de respuesta
**Dado que** hay uso normal del sistema
**Cuando** el médico consulta su agenda
**Entonces** el sistema responde en un máximo de 3 segundos (NFR-002).

---

## 8. Caso exitoso

**Escenario:** el Dr. López revisa su agenda al empezar el día.

| Paso | Detalle |
|---|---|
| Entrada | El Dr. López inicia sesión, abre "Mi agenda" y elige el lunes 08/12/2026. |
| Validación | El sistema verifica que tiene rol Médico, que su usuario está asociado a su registro y que la fecha es válida. |
| Procesamiento | Recupera solo las citas del Dr. López de ese día y las ordena por hora. |
| Resultado | Ve, por ejemplo: 09:30, María Rojas, "Control del niño sano", Confirmada; y 10:00, otro paciente, Confirmada. No aparece ninguna cita de otro médico. Desde la de las 09:30 puede registrar la atención. |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Sin citas en la fecha | Abrir agenda | Mensaje de sin citas | Ningún dato |
| E-02 | Fecha con formato inválido | Consultar | Mensaje de fecha no válida | Ningún dato |
| E-03 | Usuario Médico sin médico asociado | Abrir agenda | Mensaje de que no hay agenda asociada | Ningún dato |
| E-04 | Rol sin permiso | Abrir agenda | Acceso denegado | Ningún dato |
| E-05 | Intento de ver la agenda de otro médico | Abrir la dirección de otra agenda | Acceso denegado | Citas del otro médico |
| E-06 | Sin sesión | Abrir agenda | Redirección al inicio de sesión | Ningún dato |

---

## 10. Integridad / No modificación

Esta HU es de solo lectura; ninguna consulta, exitosa o fallida:

- Crea, modifica, cancela, reprograma ni elimina citas.
- Modifica horarios ni franjas.
- Expone citas de otros médicos ni información clínica ajena.

---

## 11. Gherkin / BDD

```gherkin
Feature: Consultar agenda del médico

  Scenario: Médico consulta la agenda de un día
    Given un médico autenticado con citas en una fecha
    When abre su agenda de ese día
    Then ve solo sus citas de ese día
    And cada cita muestra paciente, hora, motivo y estado

  Scenario: El médico no ve citas de otros médicos
    Given existen citas de varios médicos en la misma fecha
    When un médico abre su agenda
    Then no ve citas de otros médicos

  Scenario: Se muestran todos los estados
    Given el médico tiene citas en distintos estados en un día
    When abre su agenda de ese día
    Then cada cita aparece con su estado

  Scenario: Las citas se ordenan por hora
    Given el médico tiene varias citas en un día
    When abre su agenda
    Then las citas se muestran ordenadas por hora

  Scenario: Día sin citas
    Given el médico no tiene citas en la fecha elegida
    When abre su agenda de ese día
    Then el sistema informa que no tiene citas

  Scenario: La agenda refleja los cambios
    Given una cita del médico fue reservada, cancelada o reprogramada
    When el médico vuelve a abrir su agenda
    Then la agenda refleja el cambio

  Scenario: Acceso a registrar atención o inasistencia
    Given el médico ve una cita propia en estado Confirmada
    When la selecciona
    Then puede iniciar el registro de la atención o marcar la inasistencia

  Scenario: Sin información clínica de otros médicos
    Given una cita fue atendida por otro médico
    When el médico consulta su propia agenda
    Then no ve información clínica de esa cita

  Scenario: Rol no autorizado
    Given un usuario con rol Paciente, Personal administrativo, Administrador o Contabilidad
    When intenta abrir la agenda del médico
    Then el sistema deniega el acceso

  Scenario: Usuario Médico sin médico asociado
    Given un usuario con rol Médico sin médico asociado
    When intenta abrir su agenda
    Then el sistema informa que no hay una agenda asociada
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Si, en una cita ya Atendida, la agenda muestra la información clínica que el propio médico registró | Pendiente de definición |
| Si se puede consultar un rango de fechas (por ejemplo, la semana) o solo un día | Pendiente de definición |
| Fecha que se muestra por defecto al abrir la agenda (se asume la de hoy) | Pendiente de confirmación |
| Si la agenda muestra también las franjas libres además de las citas | Pendiente de definición |
| Orden de las citas (se asume por hora) | Pendiente de confirmación |
| Qué agenda ve un médico cuyo usuario fue desactivado o cuyo registro de médico está inactivo | Pendiente de definición |
| Cómo se presenta la agenda (lista, calendario) | Pendiente de definición (etapa de diseño, SRS 5.1) |
