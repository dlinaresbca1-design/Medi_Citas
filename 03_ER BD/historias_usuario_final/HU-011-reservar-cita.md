# HU-011 — Reservar cita

> **Como** paciente,
> **quiero** reservar por mi cuenta una cita con un médico en una franja libre,
> **para** obtener mi atención en pocos minutos, sin llamar ni acudir al centro, y con la seguridad de que el horario queda asegurado para mí.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-011 |
| Título | Reservar cita |
| Módulo | Citas |
| Actor principal | Paciente **[P]** |
| Prioridad | Alta **[P]** (FR-011) |
| Estimación | 8 Story Points — *Justificación:* núcleo del sistema; combina tres validaciones de negocio (una cita por día, sin duplicados, dentro del horario), manejo de concurrencia con garantía en base de datos, operación sin registros parciales y un objetivo de tiempo de 5 minutos. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-011 · F-08 → O-02, O-03 → P-02, P-03, P-04 · BR-001, BR-002, BR-009 · CON-09 · NFR-001, NFR-002, NFR-008 · A-04 · CU-01.

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Paciente autenticado | [P] |
| Necesidad | Reservar una cita | [P] |
| Valor | Obtener cita en máximo 5 minutos (O-03), sin conflictos ni duplicados (O-02); reducir la carga del personal (P-04) | [P] |
| Módulo | Citas (F-08) | [P] |
| Datos de entrada | Centro, especialidad, médico, fecha, franja y motivo de la consulta | [P] |
| Estado inicial de la cita | Confirmada (la franja queda bloqueada) | [P] |
| Salida | Confirmación en pantalla con centro, médico, especialidad, fecha y hora | [P] |
| Tiempo máximo | 5 minutos desde que el paciente autenticado inicia la reserva hasta ver la confirmación | [P] / [PR] (A-04) |
| Una cita activa por día por paciente, en cualquier especialidad y centro | Sí | [P] (BR-001, CON-09) |
| Una sola cita activa por médico, fecha y hora | Sí; la unicidad la garantiza también la base de datos | [P] (BR-002, NFR-008) |
| No se reserva en fechas u horas pasadas ni fuera del horario | Sí | [I] (BR-009) |
| Si dos pacientes reservan la misma franja, solo uno la obtiene | Sí | [P] |
| Si la franja fue tomada por otro, se pide elegir otra | Sí | [P] (CU-01) |
| Una cita Cancelada o Reprogramada no cuenta como activa para BR-001 | FR-013 y FR-014 | [P] / [I] |
| Obligatoriedad y longitud del motivo de la consulta | No definidas | [PEND] |
| Notificación de la confirmación por correo o mensaje | Fuera de alcance en v1; solo confirmación en pantalla | [P] |
| Anticipación mínima y máxima para reservar | No definida | [PEND] |
| Comportamiento si la sesión expira durante el proceso | No definido | [PEND] |
| Si el paciente puede ver o imprimir un comprobante | No definido | [PEND] |

---

## 3. Precondiciones

- El paciente tiene sesión iniciada (HU-001) con rol Paciente y cuenta activa (HU-004).
- Existen franjas libres (HU-009, HU-010) de un médico, centro y especialidad activos.

---

## 4. Reglas de negocio

### RN-01 — Una cita activa por paciente por día (BR-001, CON-09)
Un paciente no puede tener más de una cita activa (Confirmada) por día, en cualquier especialidad y centro.

### RN-02 — Sin citas duplicadas por médico (BR-002)
No puede existir más de una cita activa para el mismo médico, fecha y hora.

### RN-03 — Solo en el horario del médico y a futuro (BR-009)
No se pueden reservar citas en fechas u horas pasadas ni fuera del horario de atención del médico.

### RN-04 — Estado inicial Confirmada
La cita reservada se registra en estado Confirmada y bloquea la franja (FR-011).

### RN-05 — Unicidad garantizada por la base de datos (NFR-008)
Ante reservas simultáneas no se generan citas duplicadas; la unicidad la garantiza también la base de datos.

### RN-06 — Cita a nombre del propio paciente
El paciente solo reserva citas para su propia cuenta (BR-010).

---

## 5. Descripción funcional

1. **Qué hace:** permite al paciente elegir una franja libre y confirmar la reserva de una cita.
2. **Datos que introduce:** centro, especialidad, médico, fecha, franja (elegida en la consulta de disponibilidad, HU-010) y motivo de la consulta.
3. **Validaciones al confirmar:**
   - El paciente no tiene otra cita Confirmada ese mismo día (BR-001).
   - La franja sigue libre, sin otra cita activa para ese médico, fecha y hora (BR-002).
   - La franja es futura y está dentro del horario del médico (BR-009).
   - Centro, especialidad y médico siguen activos **[I]**.
   - Motivo de la consulta completo **[I]** (obligatoriedad pendiente).
4. **Resultado exitoso:** se registra la cita en estado Confirmada, la franja queda bloqueada y se muestra en pantalla la confirmación con centro, médico, especialidad, fecha y hora.
5. **Resultado ante error:** se informa el motivo del rechazo (ya tiene cita ese día, franja ya tomada, etc.); si la franja fue tomada, se invita a elegir otra.
6. **Información que se actualiza:** se crea la cita y se bloquea la franja. Nada más.
7. **Tiempo:** el proceso completo, desde que el paciente autenticado inicia la reserva hasta ver la confirmación, debe poder completarse en máximo 5 minutos (NFR-001).

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El paciente debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al paciente y a sus propias citas. |
| HU-004 Autorregistro y actualización de datos del paciente | El paciente necesita una cuenta. |
| HU-010 Consultar disponibilidad | Provee la franja libre que se elige. |
| HU-006, HU-007, HU-008, HU-009 (indirectas) | Proveen centro, especialidad, médico y horarios. |
| HU-012 Reservar cita asistida (relacionada) | Misma lógica y reglas, ejecutada por el Personal administrativo. |
| HU-013, HU-014, HU-015, HU-017 (dependientes) | Cancelar, reprogramar y consultar citas parten de una cita reservada. |

---

## 7. Criterios de aceptación

### CA-01 — Reserva exitosa
**Dado que** un paciente autenticado no tiene cita Confirmada ese día
**Cuando** elige una franja libre, indica el motivo y confirma
**Entonces** la cita queda registrada en estado Confirmada y se muestra la confirmación con centro, médico, especialidad, fecha y hora.

### CA-02 — Tiempo de reserva
**Dado que** un paciente autenticado inicia la reserva
**Cuando** completa el proceso de selección y confirmación
**Entonces** puede ver la confirmación en pantalla en un máximo de 5 minutos desde que inició (NFR-001).

### CA-03 — Una cita por día
**Dado que** un paciente ya tiene una cita Confirmada el día D en cualquier especialidad o centro
**Cuando** intenta reservar otra para el mismo día D
**Entonces** el sistema rechaza la reserva y no registra la cita.

### CA-04 — Citas en días distintos
**Dado que** un paciente tiene una cita Confirmada el día D
**Cuando** reserva otra para un día distinto
**Entonces** el sistema la acepta.

### CA-05 — Cita cancelada no cuenta
**Dado que** un paciente canceló su cita del día D
**Cuando** reserva otra cita para el día D
**Entonces** el sistema la acepta, porque la cancelada ya no es activa.

### CA-06 — Franja tomada por otro paciente
**Dado que** dos pacientes intentan reservar la misma franja al mismo tiempo
**Cuando** ambos confirman
**Entonces** solo uno obtiene la cita Confirmada y al otro se le informa que la franja ya no está disponible y se le invita a elegir otra.

### CA-07 — Franja ya ocupada al confirmar
**Dado que** la franja elegida fue reservada por otra persona mientras el paciente completaba el proceso
**Cuando** confirma
**Entonces** el sistema rechaza la reserva sin registrar ninguna cita y ofrece elegir otra franja.

### CA-08 — Franja pasada o fuera de horario
**Dado que** la franja elegida ya pasó o no pertenece al horario de atención del médico
**Cuando** el paciente intenta confirmar
**Entonces** el sistema rechaza la reserva (BR-009).

### CA-09 — Campos obligatorios
**Dado que** el paciente está completando la reserva
**Cuando** confirma sin haber elegido una franja o sin completar un campo obligatorio
**Entonces** el sistema indica lo que falta y no registra la cita.

### CA-10 — Médico, centro o especialidad desactivados
**Dado que** el médico, el centro o la especialidad elegidos fueron desactivados antes de confirmar
**Cuando** el paciente confirma
**Entonces** el sistema rechaza la reserva y no registra la cita.

### CA-11 — Sin duplicados bajo concurrencia
**Dado que** múltiples pacientes reservan simultáneamente la misma franja
**Cuando** se procesan todas las solicitudes
**Entonces** existe una única cita activa para ese médico, fecha y hora (NFR-008).

### CA-12 — Solo para el propio paciente
**Dado que** un paciente está autenticado
**Cuando** reserva una cita
**Entonces** la cita queda a su nombre y no puede reservarse a nombre de otro paciente.

---

## 8. Caso exitoso

**Escenario:** una paciente reserva una consulta de pediatría.

| Paso | Detalle |
|---|---|
| Entrada | María Rojas, autenticada, elige "Centro Sur", "Pediatría", "Dr. López", el lunes 08/12/2026 a las 09:30 (franja libre en HU-010) e indica el motivo "Control del niño sano". |
| Validación | El sistema verifica que María no tiene otra cita Confirmada el lunes, que la franja sigue libre, que es futura y está dentro del horario de atención. |
| Procesamiento | Registra la cita en estado Confirmada y bloquea la franja de las 09:30. |
| Resultado | Se muestra en pantalla la confirmación con centro, médico, especialidad, fecha y hora, en pocos minutos desde que María inició la reserva. La franja deja de aparecer libre para otros pacientes. |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | El paciente ya tiene cita Confirmada ese día | Confirmar | Reserva rechazada | Cita existente, disponibilidad de la franja |
| E-02 | Franja ya reservada (por otro paciente o simultáneamente) | Confirmar | Reserva rechazada; se invita a elegir otra franja | Cita del otro paciente; no se registra cita nueva |
| E-03 | Franja pasada o fuera de horario | Confirmar | Reserva rechazada | No se registra cita |
| E-04 | Falta franja o campo obligatorio | Confirmar | Mensaje de lo que falta | No se registra cita |
| E-05 | Médico, centro o especialidad desactivados | Confirmar | Reserva rechazada | No se registra cita |
| E-06 | Sesión expirada o cerrada | Confirmar | Redirección al inicio de sesión | No se registra cita |
| E-07 | Usuario sin rol de Paciente | Abrir la función | Acceso denegado | Ninguna cita |

---

## 10. Integridad / No modificación

Si la reserva falla por cualquier motivo:

- No se registra la cita.
- No se bloquea la franja.
- No se modifica ninguna cita existente del paciente ni de otros pacientes.
- No queda una cita sin franja bloqueada, ni una franja bloqueada sin cita.

Si dos pacientes compiten por la misma franja, solo una operación se confirma; la otra no deja ningún registro ni bloqueo.

Si el paciente abandona el proceso antes de confirmar, no se guarda nada.

---

## 11. Gherkin / BDD

```gherkin
Feature: Reservar cita

  Scenario: Reserva exitosa
    Given un paciente autenticado sin cita Confirmada ese día
    When elige una franja libre, indica el motivo y confirma
    Then la cita queda registrada en estado Confirmada
    And se muestra la confirmación con centro, médico, especialidad, fecha y hora

  Scenario: Reserva completada en el tiempo máximo
    Given un paciente autenticado inicia la reserva
    When completa la selección y confirma
    Then ve la confirmación en un máximo de 5 minutos desde que inició

  Scenario: Rechazo por otra cita el mismo día
    Given un paciente tiene una cita Confirmada el día D
    When intenta reservar otra cita para el día D en cualquier especialidad o centro
    Then el sistema rechaza la reserva
    And no registra la cita

  Scenario: Cita en otro día permitida
    Given un paciente tiene una cita Confirmada el día D
    When reserva una cita para un día distinto
    Then el sistema la acepta

  Scenario: Una cita cancelada no impide reservar
    Given un paciente canceló su cita del día D
    When reserva otra cita para el día D
    Then el sistema la acepta

  Scenario: Dos pacientes reservan la misma franja
    Given dos pacientes intentan reservar la misma franja al mismo tiempo
    When ambos confirman
    Then solo uno obtiene la cita Confirmada
    And al otro se le informa que la franja ya no está disponible

  Scenario: La franja fue tomada antes de confirmar
    Given la franja elegida fue reservada por otra persona
    When el paciente confirma
    Then el sistema rechaza la reserva
    And ofrece elegir otra franja

  Scenario: Franja pasada o fuera de horario
    Given la franja elegida ya pasó o está fuera del horario de atención
    When el paciente intenta confirmar
    Then el sistema rechaza la reserva

  Scenario: Falta un dato obligatorio
    Given el paciente está completando la reserva
    When confirma sin haber elegido una franja
    Then el sistema indica lo que falta
    And no registra la cita

  Scenario: Médico desactivado antes de confirmar
    Given el médico elegido fue desactivado
    When el paciente confirma
    Then el sistema rechaza la reserva

  Scenario: Sin duplicados bajo concurrencia
    Given múltiples pacientes reservan simultáneamente la misma franja
    When se procesan todas las solicitudes
    Then existe una única cita activa para ese médico, fecha y hora
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Obligatoriedad, longitud y formato del motivo de la consulta | Pendiente de definición |
| Anticipación mínima y máxima para reservar (franjas muy próximas o muy lejanas) | Pendiente de definición |
| Comportamiento si la sesión expira durante el proceso de reserva | Pendiente de definición |
| Si se ofrece un comprobante o detalle imprimible de la cita | Pendiente de definición |
| Si se avisa al paciente sobre BR-001 antes de elegir la franja (en lugar de solo al confirmar) | Pendiente de definición |
| Cuánto tiempo se retiene una franja mientras el paciente completa el proceso, o si se bloquea solo al confirmar | Pendiente de definición |
| Notificaciones o recordatorios de la cita | Fuera de alcance en la v1 (SRS 1.2) |
