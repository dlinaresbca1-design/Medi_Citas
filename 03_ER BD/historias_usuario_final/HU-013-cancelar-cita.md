# HU-013 — Cancelar cita

> **Como** paciente (o Personal administrativo en nombre de un paciente),
> **quiero** cancelar una cita Confirmada cuando todavía hay tiempo suficiente,
> **para** no ocupar un horario que no voy a usar y que otro paciente pueda aprovecharlo, evitando huecos en la agenda del médico.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-013 |
| Título | Cancelar cita |
| Módulo | Citas |
| Actor principal | Paciente; Personal administrativo en su nombre **[P]** / **[PR]** (FR-013) |
| Prioridad | Alta **[P]** (FR-013) |
| Estimación | 3 Story Points — *Justificación:* cambio de estado con una regla de tiempo (2 horas), liberación de la franja y control de quién puede cancelar; sin cálculos complejos ni integraciones. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-013 · F-09 → O-04 → P-03 · BR-003, BR-008 · A-02 (zona horaria America/La_Paz) · CU-03.

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Paciente; Personal administrativo en su nombre | [P] / [PR] |
| Necesidad | Cancelar una cita Confirmada | [P] |
| Valor | Resolver la dificultad del paciente para cancelar (P-03) y liberar la franja para otros (O-04) | [P] |
| Módulo | Citas (F-09) | [P] |
| Entrada | Una cita en estado Confirmada | [P] |
| Proceso | La cita pasa a Cancelada y la franja queda libre | [P] |
| Regla de tiempo | Solo hasta 2 horas antes de la hora programada | [P] (BR-003) |
| La cita cancelada se conserva y no se elimina | Los registros no se eliminan (BR-008); estado Cancelada del ciclo de vida | [P] / [PR] |
| Una cita Cancelada no cuenta como activa para BR-001 | FR-011 y FR-014 hablan de citas activas (Confirmada) | [I] |
| Solo se pueden cancelar citas Confirmadas | Solo ellas pueden pasar a Cancelada en el diagrama de estados | [PR] (SRS apéndice D) |
| El paciente solo cancela sus propias citas | BR-010 y HU-002 | [P] / [I] |
| La regla de 2 horas también aplica al Personal administrativo | BR-003 es general; FR-013 no la exceptúa | [I] |
| Si el límite es inclusivo (justo 2 horas antes) | "Hasta 2 horas antes" se interpreta como permitido | [I] / [PEND] |
| Cómo localiza la cita el personal | Mediante la búsqueda de citas (HU-016) | [I] |
| Si se registra el motivo de la cancelación y quién la realizó | No definido | [PEND] |
| Si se pide confirmación antes de cancelar | No definido | [PEND] |
| Notificación de la cancelación | Fuera de alcance en la v1 | [P] |

---

## 3. Precondiciones

- El usuario tiene sesión iniciada (HU-001) y su rol le permite cancelar citas (HU-002): Paciente (sus propias citas) o Personal administrativo (en nombre del paciente).
- La cita existe y está en estado Confirmada.
- Faltan más de 2 horas para la hora programada de la cita (BR-003).

---

## 4. Reglas de negocio

### RN-01 — Cancelación hasta 2 horas antes (BR-003)
Una cita solo puede cancelarse hasta 2 horas antes de su hora programada. Pasado ese límite, el sistema rechaza la cancelación.

### RN-02 — Solo citas Confirmadas
Solo una cita en estado Confirmada puede pasar a Cancelada. Las citas Atendida, No asistió, Cancelada y Reprogramada no se pueden cancelar **[I]**.

### RN-03 — Liberación de la franja
Al cancelar, la franja queda libre y puede ofrecerse nuevamente en la consulta de disponibilidad (FR-013, HU-010).

### RN-04 — Conservación del registro (BR-008)
La cita cancelada no se elimina; permanece con estado Cancelada en el historial.

### RN-05 — Cancelación no cuenta para el límite diario
Una cita Cancelada deja de ser activa y no impide reservar otra cita el mismo día (BR-001) **[I]**.

### RN-06 — Solo citas propias o gestionadas
El paciente solo cancela sus propias citas; el Personal administrativo lo hace en nombre del paciente (BR-010, FR-013).

---

## 5. Descripción funcional

1. **Qué hace:** permite cancelar una cita Confirmada, cambiando su estado a Cancelada y liberando la franja.
2. **Datos que introduce:** la cita a cancelar (seleccionada de la lista de citas del paciente, HU-015, o encontrada por el personal, HU-016). Motivo de cancelación: no definido.
3. **Validaciones:**
   - La cita pertenece al paciente (si quien cancela es un paciente) **[I]**.
   - La cita está en estado Confirmada.
   - Faltan más de 2 horas para la hora programada (BR-003).
4. **Resultado exitoso:** la cita pasa a Cancelada, la franja queda libre y se informa la cancelación en pantalla.
5. **Resultado ante error:** se informa el motivo (por ejemplo, faltan menos de 2 horas, o la cita no está Confirmada) y no se modifica la cita ni la franja.
6. **Información que se actualiza:** el estado de la cita y la disponibilidad de la franja. No se modifican otras citas ni datos del paciente.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El usuario debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al Paciente (sus citas) y al Personal administrativo. |
| HU-011 Reservar cita y HU-012 Reservar cita asistida | Generan las citas Confirmadas que se pueden cancelar. |
| HU-015 Consultar mis citas | Permite al paciente localizar su cita. |
| HU-016 Buscar y consultar citas | Permite al personal localizar la cita del paciente. |
| HU-010 Consultar disponibilidad (relacionada) | Muestra de nuevo la franja liberada. |
| HU-014 Reprogramar cita (relacionada) | Comparte la regla de 2 horas (BR-003). |
| HU-020, HU-021 (relacionadas) | Mantienen y reportan las citas canceladas. |

---

## 7. Criterios de aceptación

### CA-01 — Cancelación exitosa
**Dado que** una cita Confirmada está a más de 2 horas de su hora programada
**Cuando** el paciente (o el personal en su nombre) la cancela
**Entonces** la cita pasa a estado Cancelada y su franja queda libre.

### CA-02 — Cancelación rechazada por tiempo
**Dado que** una cita Confirmada está a menos de 2 horas de su hora programada
**Cuando** se intenta cancelarla
**Entonces** el sistema rechaza la cancelación y la cita sigue Confirmada.

### CA-03 — Límite de 2 horas
**Dado que** una cita Confirmada está exactamente a 2 horas de su hora programada
**Cuando** se intenta cancelarla
**Entonces** el sistema la cancela, porque la cancelación se permite hasta 2 horas antes.

### CA-04 — Cita ya pasada
**Dado que** la hora programada de una cita ya pasó
**Cuando** se intenta cancelarla
**Entonces** el sistema rechaza la cancelación.

### CA-05 — Solo citas Confirmadas
**Dado que** una cita está en estado Atendida, No asistió, Cancelada o Reprogramada
**Cuando** se intenta cancelarla
**Entonces** el sistema no lo permite y el estado no cambia.

### CA-06 — La franja liberada vuelve a estar disponible
**Dado que** una cita fue cancelada
**Cuando** se consulta la disponibilidad del médico para esa fecha
**Entonces** la franja aparece como libre.

### CA-07 — La cita cancelada se conserva
**Dado que** una cita fue cancelada
**Cuando** el paciente consulta sus citas o su historial
**Entonces** la cita aparece con estado Cancelada y no se elimina.

### CA-08 — Una cita cancelada permite reservar otra el mismo día
**Dado que** un paciente canceló su cita del día D
**Cuando** reserva otra cita para el día D
**Entonces** el sistema la acepta.

### CA-09 — Solo citas propias
**Dado que** un paciente está autenticado
**Cuando** intenta cancelar la cita de otro paciente
**Entonces** el sistema deniega el acceso y la cita no cambia.

### CA-10 — Cancelación por el Personal administrativo
**Dado que** un paciente solicita cancelar su cita a más de 2 horas
**Cuando** el Personal administrativo la cancela en su nombre
**Entonces** la cita pasa a Cancelada y la franja queda libre.

### CA-11 — Rol no autorizado
**Dado que** un usuario con rol Médico, Administrador o Contabilidad está autenticado
**Cuando** intenta cancelar una cita
**Entonces** el sistema deniega el acceso (HU-002).

---

## 8. Caso exitoso

**Escenario:** una paciente cancela su cita con anticipación.

| Paso | Detalle |
|---|---|
| Entrada | María Rojas abre "Mis citas", selecciona su cita Confirmada del lunes 08/12/2026 a las 09:30 (hoy es viernes) y elige "Cancelar". |
| Validación | El sistema verifica que la cita es suya, que está Confirmada y que faltan más de 2 horas (BR-003). |
| Procesamiento | Cambia el estado de la cita a Cancelada y libera la franja de las 09:30. |
| Resultado | Se muestra la cancelación; la cita permanece en su lista con estado Cancelada, y la franja aparece libre para otros pacientes. |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Faltan menos de 2 horas para la cita | Cancelar | Cancelación rechazada | Estado de la cita (sigue Confirmada) y franja bloqueada |
| E-02 | La hora de la cita ya pasó | Cancelar | Cancelación rechazada | Estado de la cita |
| E-03 | La cita no está Confirmada | Cancelar | Operación no permitida | Estado de la cita |
| E-04 | Paciente intenta cancelar cita ajena | Cancelar | Acceso denegado | Cita del otro paciente |
| E-05 | Rol sin permiso | Abrir la función | Acceso denegado | Ninguna cita |
| E-06 | Otro usuario cambió el estado de la cita en paralelo (por ejemplo, ya fue Reprogramada) | Cancelar | Operación rechazada; se informa el estado actual | Estado actual de la cita |

---

## 10. Integridad / No modificación

Si la cancelación falla por cualquier motivo:

- La cita permanece en estado Confirmada.
- La franja permanece bloqueada.
- No se modifican otras citas ni datos del paciente.

Cuando la cancelación se realiza:

- El cambio de estado y la liberación de la franja ocurren juntos: no puede quedar una cita Cancelada con la franja bloqueada, ni una franja libre con la cita aún Confirmada.
- No se elimina el registro de la cita ni se modifica su información histórica (paciente, médico, fecha, hora).

---

## 11. Gherkin / BDD

```gherkin
Feature: Cancelar cita

  Scenario: Cancelación exitosa con más de 2 horas de anticipación
    Given una cita Confirmada a más de 2 horas de su hora programada
    When el paciente la cancela
    Then la cita pasa a estado Cancelada
    And su franja queda libre

  Scenario: Cancelación rechazada con menos de 2 horas
    Given una cita Confirmada a menos de 2 horas de su hora programada
    When se intenta cancelarla
    Then el sistema rechaza la cancelación
    And la cita sigue Confirmada

  Scenario: Cancelación justo en el límite de 2 horas
    Given una cita Confirmada exactamente a 2 horas de su hora programada
    When se intenta cancelarla
    Then el sistema la cancela

  Scenario: Cita ya pasada
    Given la hora programada de una cita ya pasó
    When se intenta cancelarla
    Then el sistema rechaza la cancelación

  Scenario: Solo se cancelan citas Confirmadas
    Given una cita en estado Atendida, No asistió, Cancelada o Reprogramada
    When se intenta cancelarla
    Then el sistema no lo permite
    And el estado no cambia

  Scenario: La franja liberada vuelve a estar disponible
    Given una cita fue cancelada
    When se consulta la disponibilidad del médico para esa fecha
    Then la franja aparece como libre

  Scenario: La cita cancelada se conserva
    Given una cita fue cancelada
    When el paciente consulta sus citas
    Then la cita aparece con estado Cancelada

  Scenario: Reservar otra cita el mismo día tras cancelar
    Given un paciente canceló su cita del día D
    When reserva otra cita para el día D
    Then el sistema la acepta

  Scenario: Paciente no puede cancelar citas ajenas
    Given un paciente autenticado
    When intenta cancelar la cita de otro paciente
    Then el sistema deniega el acceso

  Scenario: Personal administrativo cancela en nombre del paciente
    Given un paciente solicita cancelar su cita a más de 2 horas
    When el Personal administrativo la cancela en su nombre
    Then la cita pasa a Cancelada
    And la franja queda libre
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Si el límite de 2 horas es inclusivo (exactamente 2 horas antes se permite) | Pendiente de confirmación (se asume que sí) |
| Si la regla de 2 horas también aplica al Personal administrativo o este puede cancelar fuera de plazo | Pendiente de confirmación (se asume que sí aplica) |
| Si se registra el motivo de la cancelación y el usuario que la realizó | Pendiente de definición |
| Si se solicita confirmación antes de cancelar | Pendiente de definición |
| Si el Administrador u otro rol puede cancelar citas (el SRS solo menciona Paciente y Personal administrativo) | Pendiente de definición |
| Notificación de la cancelación al paciente o al médico | Fuera de alcance en la v1 (SRS 1.2) |
