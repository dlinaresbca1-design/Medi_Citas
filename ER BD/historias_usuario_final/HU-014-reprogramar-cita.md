# HU-014 — Reprogramar cita

> **Como** paciente (o Personal administrativo en nombre de un paciente),
> **quiero** cambiar una cita Confirmada a otra franja libre en una sola operación,
> **para** ajustar mi atención a mi disponibilidad sin perder el derecho a ser atendido ni tener que cancelar y volver a reservar.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-014 |
| Título | Reprogramar cita |
| Módulo | Citas |
| Actor principal | Paciente; Personal administrativo en su nombre **[P]** / **[PR]** (FR-014) |
| Prioridad | Alta **[P]** (FR-014) |
| Estimación | 5 Story Points — *Justificación:* operación atómica que combina la regla de 2 horas sobre la cita original, las validaciones de una reserva sobre la nueva, la vinculación entre ambas citas y el manejo de concurrencia. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-014 · F-09 → O-04 → P-03 · BR-001, BR-002, BR-003, BR-009 · NFR-008 · A-02 · CU-03.

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Paciente; Personal administrativo en su nombre | [P] / [PR] |
| Necesidad | Cambiar una cita a una nueva franja libre | [P] |
| Valor | Resolver la dificultad del paciente para reprogramar (P-03) y mantener organizadas las agendas (O-04) | [P] |
| Módulo | Citas (F-09) | [P] |
| Regla de tiempo | Solo hasta 2 horas antes de la hora programada de la cita | [P] (BR-003) |
| Proceso | Elegir nueva franja libre; la original pasa a Reprogramada y se crea una nueva Confirmada vinculada | [PR] |
| Atomicidad | La operación es atómica: la cita original no cuenta para BR-001 al validar la nueva | [PR] |
| Validaciones de la nueva cita | BR-001, BR-002 y BR-009 | [P] / [I] |
| La franja original queda libre | La cita Reprogramada deja de ser activa | [I] |
| Solo se reprograman citas Confirmadas | Único estado desde el que se llega a Reprogramada | [PR] (SRS apéndice D) |
| El paciente solo reprograma sus propias citas | BR-010 y HU-002 | [P] / [I] |
| La regla de 2 horas aplica también al Personal administrativo | BR-003 es general | [I] |
| La nueva cita puede ser el mismo día que la original | Al excluirse la original de BR-001, no hay conflicto | [I] |
| La nueva franja debe ser distinta de la original | No tiene sentido reprogramar a la misma | [I] |
| La nueva cita puede reprogramarse otra vez | Es Confirmada, por lo que cumple las condiciones | [I] |
| Si se puede cambiar de médico, especialidad o centro al reprogramar | FR-014 solo habla de "una nueva franja libre" | [PEND] |
| Si el motivo de la consulta se conserva o se puede editar | No definido | [PEND] |
| Límite de reprogramaciones por cita | No definido | [PEND] |
| Cómo tratan los reportes el estado Reprogramada | FR-021 no lo lista entre los estados del reporte | [PEND] |

---

## 3. Precondiciones

- El usuario tiene sesión iniciada (HU-001) y su rol le permite reprogramar citas (HU-002): Paciente (sus propias citas) o Personal administrativo (en nombre del paciente).
- La cita existe y está en estado Confirmada.
- Faltan más de 2 horas para la hora programada de la cita original (BR-003).
- Existe al menos una franja libre a la que reprogramar (HU-010).

---

## 4. Reglas de negocio

### RN-01 — Reprogramación hasta 2 horas antes (BR-003)
Una cita solo puede reprogramarse hasta 2 horas antes de su hora programada (la de la cita original).

### RN-02 — Nueva franja libre y válida (BR-002, BR-009)
La nueva franja debe estar libre (sin otra cita activa para ese médico, fecha y hora), ser futura y estar dentro del horario del médico.

### RN-03 — Una cita activa por día, excluyendo la original (BR-001)
El paciente no puede tener más de una cita activa por día. Al validar la nueva cita, la cita original no se cuenta, por lo que puede reprogramarse incluso al mismo día.

### RN-04 — Estados resultantes
La cita original pasa a Reprogramada y se crea una nueva en estado Confirmada, vinculada a la original (FR-014).

### RN-05 — Operación atómica
La reprogramación se ejecuta completa o no se ejecuta: no puede quedar la original en Reprogramada sin la nueva cita Confirmada, ni ambas activas a la vez.

### RN-06 — Conservación del registro (BR-008)
La cita original no se elimina; permanece con estado Reprogramada y vinculada a la nueva.

### RN-07 — Solo citas propias o gestionadas
El paciente solo reprograma sus propias citas; el Personal administrativo lo hace en nombre del paciente (BR-010, FR-014).

---

## 5. Descripción funcional

1. **Qué hace:** permite cambiar una cita Confirmada a otra franja libre. La cita original queda como Reprogramada y se crea una nueva cita Confirmada vinculada a ella.
2. **Datos que introduce:** la cita a reprogramar (HU-015 o HU-016) y la nueva franja libre elegida en la consulta de disponibilidad (HU-010).
3. **Validaciones:**
   - La cita pertenece al paciente, si quien reprograma es un paciente **[I]**.
   - La cita está en estado Confirmada.
   - Faltan más de 2 horas para la hora de la cita original (BR-003).
   - La nueva franja es distinta de la original **[I]**.
   - La nueva franja está libre, es futura y está dentro del horario del médico (BR-002, BR-009).
   - El paciente no tiene otra cita Confirmada en la nueva fecha, sin contar la original (BR-001).
4. **Resultado exitoso:** la cita original pasa a Reprogramada y su franja queda libre; se crea la nueva cita Confirmada vinculada a la original, con su franja bloqueada, y se muestra la confirmación con centro, médico, especialidad, fecha y hora de la nueva cita.
5. **Resultado ante error:** se informa el motivo y no se modifica nada: la cita original sigue Confirmada y no se crea ninguna cita nueva.
6. **Información que se actualiza:** estado de la cita original, creación de la nueva cita, vínculo entre ambas y disponibilidad de las dos franjas.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El usuario debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al Paciente (sus citas) y al Personal administrativo. |
| HU-011 Reservar cita y HU-012 Reservar cita asistida | Generan las citas Confirmadas y definen las validaciones que se reutilizan para la nueva cita. |
| HU-010 Consultar disponibilidad | Provee las franjas libres entre las que se elige. |
| HU-015 Consultar mis citas y HU-016 Buscar y consultar citas | Permiten localizar la cita a reprogramar. |
| HU-013 Cancelar cita (relacionada) | Comparte la regla de 2 horas (BR-003) y la liberación de franjas. |
| HU-020 Consultar historial de citas y HU-021 Reporte de citas (relacionadas) | Deben mostrar el estado Reprogramada y el vínculo entre citas. |

---

## 7. Criterios de aceptación

### CA-01 — Reprogramación exitosa
**Dado que** una cita Confirmada está a más de 2 horas de su hora programada y existe una franja libre
**Cuando** el paciente (o el personal en su nombre) la reprograma a esa franja
**Entonces** la cita original pasa a Reprogramada y se crea una nueva cita Confirmada vinculada a ella.

### CA-02 — Reprogramación rechazada por tiempo
**Dado que** una cita Confirmada está a menos de 2 horas de su hora programada
**Cuando** se intenta reprogramarla
**Entonces** el sistema rechaza la operación y la cita sigue Confirmada.

### CA-03 — Límite de 2 horas
**Dado que** una cita Confirmada está exactamente a 2 horas de su hora programada
**Cuando** se intenta reprogramarla
**Entonces** el sistema la reprograma, porque se permite hasta 2 horas antes.

### CA-04 — Nueva franja ocupada
**Dado que** la nueva franja elegida ya tiene una cita activa
**Cuando** se intenta reprogramar a ella
**Entonces** el sistema rechaza la operación, la cita original sigue Confirmada y no se crea ninguna cita nueva.

### CA-05 — Nueva franja pasada o fuera de horario
**Dado que** la nueva franja ya pasó o está fuera del horario de atención del médico
**Cuando** se intenta reprogramar a ella
**Entonces** el sistema rechaza la operación (BR-009).

### CA-06 — Reprogramar el mismo día
**Dado que** el paciente tiene una única cita Confirmada el día D
**Cuando** la reprograma a otra franja libre del mismo día D
**Entonces** el sistema lo acepta, porque la cita original no cuenta para BR-001.

### CA-07 — Conflicto con otra cita del paciente
**Dado que** el paciente tiene una cita Confirmada el día D1 y otra el día D2
**Cuando** intenta reprogramar la del día D1 a una franja del día D2
**Entonces** el sistema rechaza la operación (BR-001) y ambas citas siguen Confirmadas.

### CA-08 — La franja original queda libre
**Dado que** una cita fue reprogramada
**Cuando** se consulta la disponibilidad de su franja original
**Entonces** la franja aparece como libre.

### CA-09 — Solo citas Confirmadas
**Dado que** una cita está en estado Atendida, No asistió, Cancelada o Reprogramada
**Cuando** se intenta reprogramarla
**Entonces** el sistema no lo permite y el estado no cambia.

### CA-10 — Misma franja
**Dado que** el usuario selecciona como nueva franja la misma de la cita original
**Cuando** intenta reprogramar
**Entonces** el sistema no realiza cambios e indica que debe elegir una franja distinta.

### CA-11 — Operación atómica
**Dado que** ocurre un fallo al crear la nueva cita
**Cuando** se procesa la reprogramación
**Entonces** la cita original permanece Confirmada y no queda ninguna cita parcial.

### CA-12 — Concurrencia
**Dado que** otro usuario reserva la franja elegida mientras se reprograma
**Cuando** se confirman ambas operaciones
**Entonces** solo una obtiene la franja; si pierde la reprogramación, la cita original sigue Confirmada (NFR-008).

### CA-13 — Solo citas propias
**Dado que** un paciente está autenticado
**Cuando** intenta reprogramar la cita de otro paciente
**Entonces** el sistema deniega el acceso.

### CA-14 — Rol no autorizado
**Dado que** un usuario con rol Médico, Administrador o Contabilidad está autenticado
**Cuando** intenta reprogramar una cita
**Entonces** el sistema deniega el acceso (HU-002).

---

## 8. Caso exitoso

**Escenario:** una paciente cambia su cita a otro horario.

| Paso | Detalle |
|---|---|
| Entrada | María Rojas, autenticada, selecciona su cita Confirmada del lunes 08/12/2026 a las 09:30 y elige "Reprogramar". Consulta la disponibilidad y escoge el martes 09/12/2026 a las 10:00 con el mismo médico. |
| Validación | El sistema verifica que faltan más de 2 horas para la cita original, que la cita es suya y está Confirmada, que la nueva franja está libre, es futura y dentro del horario, y que María no tiene otra cita Confirmada el martes. |
| Procesamiento | En una sola operación: la cita original pasa a Reprogramada y libera su franja; se crea la nueva cita Confirmada vinculada a la original, con su franja bloqueada. |
| Resultado | Se muestra la confirmación de la nueva cita (centro, médico, especialidad, fecha y hora). La cita original aparece como Reprogramada y la franja del lunes 09:30 queda libre. |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Faltan menos de 2 horas para la cita original | Reprogramar | Operación rechazada | Cita original (sigue Confirmada) y su franja |
| E-02 | Nueva franja ya ocupada | Confirmar | Operación rechazada; se invita a elegir otra | Cita original; no se crea cita nueva |
| E-03 | Nueva franja pasada o fuera de horario | Confirmar | Operación rechazada | Cita original; no se crea cita nueva |
| E-04 | El paciente ya tiene otra cita Confirmada el día de la nueva franja | Confirmar | Operación rechazada (BR-001) | Ambas citas |
| E-05 | La cita no está Confirmada | Reprogramar | Operación no permitida | Estado de la cita |
| E-06 | Nueva franja igual a la original | Confirmar | Mensaje solicitando una franja distinta | Cita original |
| E-07 | Paciente intenta reprogramar cita ajena | Reprogramar | Acceso denegado | Cita del otro paciente |
| E-08 | Rol sin permiso | Abrir la función | Acceso denegado | Ninguna cita |
| E-09 | Fallo en la creación de la nueva cita | Confirmar | Operación completa revertida | Cita original y su franja |

---

## 10. Integridad / No modificación

Si la reprogramación falla por cualquier motivo:

- La cita original permanece Confirmada con su franja bloqueada.
- No se crea ninguna cita nueva ni se bloquea ninguna franja nueva.
- No se modifican otras citas del paciente ni de otros pacientes.

Si la reprogramación se realiza:

- Los cambios ocurren juntos: nunca quedan la original Reprogramada sin la nueva Confirmada, ni ambas activas simultáneamente.
- Ninguna cita se elimina; la original conserva sus datos históricos y queda vinculada a la nueva.

---

## 11. Gherkin / BDD

```gherkin
Feature: Reprogramar cita

  Scenario: Reprogramación exitosa
    Given una cita Confirmada a más de 2 horas de su hora programada
    And existe una franja libre
    When el paciente la reprograma a esa franja
    Then la cita original pasa a Reprogramada
    And se crea una nueva cita Confirmada vinculada a la original

  Scenario: Reprogramación rechazada con menos de 2 horas
    Given una cita Confirmada a menos de 2 horas de su hora programada
    When se intenta reprogramarla
    Then el sistema rechaza la operación
    And la cita sigue Confirmada

  Scenario: Reprogramación justo en el límite de 2 horas
    Given una cita Confirmada exactamente a 2 horas de su hora programada
    When se intenta reprogramarla
    Then el sistema la reprograma

  Scenario: Nueva franja ocupada
    Given la nueva franja elegida ya tiene una cita activa
    When se intenta reprogramar a ella
    Then el sistema rechaza la operación
    And la cita original sigue Confirmada
    And no se crea ninguna cita nueva

  Scenario: Nueva franja pasada o fuera de horario
    Given la nueva franja ya pasó o está fuera del horario del médico
    When se intenta reprogramar a ella
    Then el sistema rechaza la operación

  Scenario: Reprogramar al mismo día
    Given el paciente tiene una única cita Confirmada el día D
    When la reprograma a otra franja libre del mismo día D
    Then el sistema lo acepta

  Scenario: Conflicto con otra cita del paciente
    Given el paciente tiene citas Confirmadas el día D1 y el día D2
    When intenta reprogramar la del día D1 a una franja del día D2
    Then el sistema rechaza la operación
    And ambas citas siguen Confirmadas

  Scenario: La franja original queda libre
    Given una cita fue reprogramada
    When se consulta la disponibilidad de su franja original
    Then la franja aparece como libre

  Scenario: Solo se reprograman citas Confirmadas
    Given una cita en estado Atendida, No asistió, Cancelada o Reprogramada
    When se intenta reprogramarla
    Then el sistema no lo permite

  Scenario: Misma franja que la original
    Given el usuario selecciona la misma franja de la cita original
    When intenta reprogramar
    Then el sistema no realiza cambios
    And solicita elegir una franja distinta

  Scenario: Operación atómica ante un fallo
    Given ocurre un fallo al crear la nueva cita
    When se procesa la reprogramación
    Then la cita original permanece Confirmada
    And no queda ninguna cita parcial

  Scenario: Reprogramación por el Personal administrativo
    Given un paciente solicita reprogramar su cita a más de 2 horas
    When el Personal administrativo la reprograma en su nombre a una franja libre
    Then la cita original pasa a Reprogramada
    And se crea una nueva cita Confirmada
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Si al reprogramar se puede cambiar de médico, especialidad o centro, o solo de franja con el mismo médico | Pendiente de definición |
| Si el motivo de la consulta se conserva o puede editarse | Pendiente de definición |
| Si existe un límite de reprogramaciones por cita | Pendiente de definición |
| Si el límite de 2 horas es inclusivo (se asume que sí) | Pendiente de confirmación (igual que HU-013) |
| Si la regla de 2 horas aplica también al Personal administrativo (se asume que sí) | Pendiente de confirmación (igual que HU-013) |
| Cómo cuentan las citas Reprogramadas en los reportes (FR-021 no las lista entre los estados) | Pendiente de definición |
| Anticipación mínima y máxima de la nueva franja | Pendiente de definición (igual que HU-010 y HU-011) |
| Notificación al paciente o al médico de la reprogramación | Fuera de alcance en la v1 (SRS 1.2) |
