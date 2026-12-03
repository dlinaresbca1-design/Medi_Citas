# HU-012 — Reservar cita asistida

> **Como** miembro del Personal administrativo,
> **quiero** reservar una cita a nombre de un paciente registrado, eligiendo una franja libre,
> **para** atender rápidamente a quienes llaman o acuden al centro y no pueden o no desean reservar por sí mismos, reduciendo mi tiempo de agendamiento y evitando conflictos de horario.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-012 |
| Título | Reservar cita asistida |
| Módulo | Citas |
| Actor principal | Personal administrativo **[P]** |
| Prioridad | Alta **[P]** (FR-012) |
| Estimación | 5 Story Points — *Justificación:* reutiliza las validaciones y el manejo de concurrencia de HU-011 y añade la selección del paciente y el control del rol; menor que HU-011 porque la lógica central ya existe. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-012 · F-08 → O-02, O-03 → P-02, P-04 · BR-001, BR-002, BR-006, BR-009 · CON-09 · NFR-002, NFR-008 · CU-02.

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Personal administrativo | [P] |
| Necesidad | Reservar citas a nombre de pacientes | [P] |
| Valor | Reducir la sobrecarga y el tiempo de agendamiento del personal (P-04); evitar conflictos de horario (P-02, O-02) | [P] |
| Módulo | Citas (F-08) | [P] |
| Precondición | Paciente registrado | [P] |
| Datos y proceso | Igual que FR-011, seleccionando al paciente: centro, especialidad, médico, fecha, franja y motivo | [P] |
| Estado inicial de la cita | Confirmada, a nombre del paciente | [P] (aceptación) |
| Una cita activa por paciente por día | Sí | [P] (BR-001, CU-02 flujo alterno) |
| Una sola cita activa por médico, fecha y hora | Sí | [P] (BR-002) |
| Solo dentro del horario y a futuro | Sí | [I] (BR-009) |
| El personal no accede a información clínica | Sí | [P] / [PR] (BR-006) |
| Flujo habitual: busca o registra al paciente, elige la franja y confirma | Sí | [P] (CU-02) |
| El paciente puede o no tener cuenta de usuario | FR-005 prevé pacientes "sin cuenta" | [P] |
| El objetivo de 5 minutos (NFR-001) se define para el paciente con cuenta | No se extiende explícitamente a la reserva asistida | [PEND] |
| Si se registra qué usuario del personal creó la cita | No definido (NFR-007 se refiere solo a información clínica) | [PEND] |
| Cómo se confirma la identidad del paciente o su consentimiento | No definido | [PEND] |
| Obligatoriedad del motivo de consulta | No definida | [PEND] |
| Cómo se informa la cita al paciente que no tiene cuenta (notificaciones fuera de alcance) | No definido; la confirmación se muestra en pantalla | [PEND] |

---

## 3. Precondiciones

- El Personal administrativo tiene sesión iniciada (HU-001) y su rol le permite reservar de forma asistida (HU-002, BR-006).
- El paciente está registrado (HU-004 o HU-005); si no lo está, primero debe registrarse (HU-005).
- Existen franjas libres de un médico, centro y especialidad activos (HU-009, HU-010).

---

## 4. Reglas de negocio

### RN-01 — Una cita activa por paciente por día (BR-001, CON-09)
El paciente seleccionado no puede tener más de una cita activa (Confirmada) por día, en cualquier especialidad y centro.

### RN-02 — Sin citas duplicadas por médico (BR-002)
No puede existir más de una cita activa para el mismo médico, fecha y hora.

### RN-03 — Solo en el horario del médico y a futuro (BR-009)
No se pueden reservar citas en fechas u horas pasadas ni fuera del horario de atención del médico.

### RN-04 — Alcance del Personal administrativo (BR-006)
El Personal administrativo asiste en la reserva y gestión de citas; no accede a información clínica.

### RN-05 — Cita a nombre del paciente
La cita queda registrada a nombre del paciente seleccionado, no del usuario del personal que la crea (FR-012).

### RN-06 — Unicidad garantizada por la base de datos (NFR-008)
Ante reservas simultáneas, incluidas las hechas por pacientes y personal a la vez, no se generan citas duplicadas.

---

## 5. Descripción funcional

1. **Qué hace:** permite al Personal administrativo seleccionar a un paciente registrado y reservarle una cita en una franja libre.
2. **Datos que introduce:** paciente (se busca por nombre o documento, HU-005), centro, especialidad, médico, fecha, franja y motivo de la consulta.
3. **Validaciones al confirmar:** las mismas que HU-011:
   - El paciente seleccionado no tiene otra cita Confirmada ese día (BR-001).
   - La franja sigue libre (BR-002).
   - La franja es futura y está dentro del horario del médico (BR-009).
   - Centro, especialidad y médico siguen activos **[I]**.
   - Hay un paciente seleccionado y los campos obligatorios están completos **[I]**.
4. **Resultado exitoso:** se registra la cita en estado Confirmada a nombre del paciente, la franja queda bloqueada y se muestra la confirmación en pantalla con paciente, centro, médico, especialidad, fecha y hora, para informarla al paciente.
5. **Resultado ante error:** se informa el motivo (el paciente ya tiene cita ese día, franja ya tomada, etc.) y, si corresponde, se invita a elegir otra franja.
6. **Información que se actualiza:** se crea la cita y se bloquea la franja. Nada más.
7. **Límite del rol:** durante todo el proceso el personal solo ve datos personales del paciente, nunca información clínica.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El personal debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al Personal administrativo y le impide ver información clínica. |
| HU-005 Registrar y editar pacientes | Provee la búsqueda del paciente y su registro si aún no existe. |
| HU-010 Consultar disponibilidad | Provee la franja libre que se elige. |
| HU-011 Reservar cita (relacionada) | Comparte las reglas y validaciones; conviene implementar la lógica común una sola vez. |
| HU-006, HU-007, HU-008, HU-009 (indirectas) | Proveen centro, especialidad, médico y horarios. |
| HU-013, HU-014, HU-016 (dependientes) | Cancelar, reprogramar y buscar citas parten de una cita reservada. |

---

## 7. Criterios de aceptación

### CA-01 — Reserva asistida exitosa
**Dado que** un paciente está registrado y no tiene cita Confirmada ese día
**Cuando** el Personal administrativo lo selecciona, elige una franja libre, indica el motivo y confirma
**Entonces** la cita queda Confirmada a nombre del paciente y se muestra la confirmación con paciente, centro, médico, especialidad, fecha y hora.

### CA-02 — Paciente con cita el mismo día
**Dado que** el paciente ya tiene una cita Confirmada el día D en cualquier especialidad o centro
**Cuando** el personal intenta reservarle otra cita para el día D
**Entonces** el sistema rechaza la reserva y no registra la cita.

### CA-03 — Cita cancelada no cuenta
**Dado que** el paciente canceló su cita del día D
**Cuando** el personal le reserva otra para el día D
**Entonces** el sistema la acepta.

### CA-04 — Franja ya ocupada
**Dado que** la franja elegida fue reservada por otra persona mientras el personal completaba el proceso
**Cuando** confirma
**Entonces** el sistema rechaza la reserva sin registrar ninguna cita y ofrece elegir otra franja.

### CA-05 — Franja pasada o fuera de horario
**Dado que** la franja elegida ya pasó o está fuera del horario de atención del médico
**Cuando** el personal intenta confirmar
**Entonces** el sistema rechaza la reserva (BR-009).

### CA-06 — Paciente no seleccionado
**Dado que** el personal está completando una reserva asistida
**Cuando** confirma sin haber seleccionado un paciente
**Entonces** el sistema indica que debe seleccionar un paciente y no registra la cita.

### CA-07 — Paciente no registrado
**Dado que** la persona que llama no está registrada como paciente
**Cuando** el personal busca por nombre o documento y no la encuentra
**Entonces** el sistema permite registrarla primero (HU-005) y luego continuar con la reserva.

### CA-08 — Campos obligatorios
**Dado que** el personal está completando la reserva
**Cuando** confirma sin elegir una franja o sin completar un campo obligatorio
**Entonces** el sistema indica lo que falta y no registra la cita.

### CA-09 — Sin duplicados bajo concurrencia
**Dado que** el personal y un paciente (o dos usuarios de personal) reservan la misma franja al mismo tiempo
**Cuando** ambos confirman
**Entonces** solo uno obtiene la cita Confirmada y el otro recibe el aviso de franja no disponible (BR-002, NFR-008).

### CA-10 — Sin acceso a información clínica
**Dado que** el personal reserva una cita para un paciente
**Cuando** consulta sus datos durante el proceso
**Entonces** ve únicamente datos personales y de contacto, sin información clínica (BR-006).

### CA-11 — Rol no autorizado
**Dado que** un usuario con rol Paciente, Médico, Administrador o Contabilidad está autenticado
**Cuando** intenta usar la reserva asistida
**Entonces** el sistema deniega el acceso (HU-002).

---

## 8. Caso exitoso

**Escenario:** una paciente llama por teléfono para pedir una cita.

| Paso | Detalle |
|---|---|
| Entrada | El personal busca por documento "7654321" y selecciona a María Rojas (HU-005). Elige "Centro Sur", "Pediatría", "Dr. López", el lunes 08/12/2026 a las 09:30 (franja libre en HU-010) y registra el motivo "Control del niño sano". |
| Validación | El sistema verifica que María no tiene otra cita Confirmada el lunes, que la franja sigue libre, que es futura y que está dentro del horario del médico. |
| Procesamiento | Registra la cita en estado Confirmada a nombre de María y bloquea la franja de las 09:30. |
| Resultado | Se muestra la confirmación con paciente, centro, médico, especialidad, fecha y hora; el personal se la comunica a María por teléfono. La franja deja de aparecer libre para otros. |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | El paciente ya tiene cita Confirmada ese día | Confirmar | Reserva rechazada | Cita existente y disponibilidad de la franja |
| E-02 | Franja ya reservada | Confirmar | Reserva rechazada; se invita a elegir otra | Cita del otro paciente; no se registra cita nueva |
| E-03 | Franja pasada o fuera de horario | Confirmar | Reserva rechazada | No se registra cita |
| E-04 | Paciente no seleccionado o no registrado | Confirmar | Mensaje solicitando seleccionar o registrar al paciente | No se registra cita |
| E-05 | Campos obligatorios vacíos | Confirmar | Mensaje de lo que falta | No se registra cita |
| E-06 | Médico, centro o especialidad desactivados | Confirmar | Reserva rechazada | No se registra cita |
| E-07 | Rol sin permiso | Abrir la función | Acceso denegado | Ninguna cita |

---

## 10. Integridad / No modificación

Si la reserva falla por cualquier motivo:

- No se registra la cita.
- No se bloquea la franja.
- No se modifican las citas existentes del paciente ni de otros pacientes.
- No se modifican los datos del paciente ni se muestra información clínica.

Si el personal y otro usuario compiten por la misma franja, solo una operación se confirma; la otra no deja ningún registro ni bloqueo.

Si el personal abandona el proceso antes de confirmar, no se guarda nada.

---

## 11. Gherkin / BDD

```gherkin
Feature: Reservar cita asistida

  Scenario: Reserva asistida exitosa
    Given un paciente registrado sin cita Confirmada ese día
    When el Personal administrativo lo selecciona, elige una franja libre, indica el motivo y confirma
    Then la cita queda Confirmada a nombre del paciente
    And se muestra la confirmación con paciente, centro, médico, especialidad, fecha y hora

  Scenario: Rechazo por otra cita el mismo día
    Given un paciente tiene una cita Confirmada el día D
    When el personal intenta reservarle otra cita para el día D
    Then el sistema rechaza la reserva
    And no registra la cita

  Scenario: Una cita cancelada no impide reservar
    Given un paciente canceló su cita del día D
    When el personal le reserva otra para el día D
    Then el sistema la acepta

  Scenario: La franja fue tomada antes de confirmar
    Given la franja elegida fue reservada por otra persona
    When el personal confirma
    Then el sistema rechaza la reserva
    And ofrece elegir otra franja

  Scenario: Franja pasada o fuera de horario
    Given la franja elegida ya pasó o está fuera del horario de atención
    When el personal intenta confirmar
    Then el sistema rechaza la reserva

  Scenario: Reserva sin paciente seleccionado
    Given el personal está completando una reserva asistida
    When confirma sin haber seleccionado un paciente
    Then el sistema indica que debe seleccionar un paciente
    And no registra la cita

  Scenario: Paciente no registrado
    Given la persona no está registrada como paciente
    When el personal la busca y no la encuentra
    Then el sistema permite registrarla primero
    And luego continuar con la reserva

  Scenario: Sin duplicados bajo concurrencia
    Given el personal y un paciente reservan la misma franja al mismo tiempo
    When ambos confirman
    Then solo uno obtiene la cita Confirmada
    And el otro recibe el aviso de franja no disponible

  Scenario: El personal no ve información clínica
    Given el personal reserva una cita para un paciente
    When consulta sus datos durante el proceso
    Then ve solo datos personales y de contacto

  Scenario: Rol no autorizado
    Given un usuario con rol Paciente, Médico, Administrador o Contabilidad
    When intenta usar la reserva asistida
    Then el sistema deniega el acceso
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Si el objetivo de 5 minutos (NFR-001) también aplica a la reserva asistida | Pendiente de definición |
| Si se registra qué usuario del personal creó o modificó la cita (trazabilidad) | Pendiente de definición |
| Cómo se verifica la identidad del paciente o su consentimiento al reservar en su nombre | Pendiente de definición |
| Obligatoriedad, longitud y formato del motivo de la consulta | Pendiente de definición |
| Cómo se informa la cita a un paciente sin cuenta (las notificaciones están fuera de alcance en la v1) | Pendiente de definición |
| Anticipación mínima y máxima para reservar | Pendiente de definición (igual que HU-010 y HU-011) |
| Si el personal puede reservar para un paciente desactivado | Pendiente de definición |
