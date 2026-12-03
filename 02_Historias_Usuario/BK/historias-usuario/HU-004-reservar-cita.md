HU-004 - Reservar cita

| Campo | Valor |
|---|---|
| ID | HU-004 |
| Título | Reservar cita |
| Módulo | Citas |
| Actor principal | Paciente |
| Prioridad | Alta |
| Estimación | 5 |
| Dependencias | - |
| Estado | Pendiente |

### 5. TÍTULO
Debe ser corto, funcional y no técnico.

Correcto:
- Reservar cita

### 6. ESTIMACIÓN
Usa Story Points: `1, 2, 3, 5, 8, 13`

Estimación: 5 - Representa complejidad media para implementar la reserva de citas con validación de reglas de negocio, selección de franjas horarias y confirmación. Incluye desarrollo de formulario de reserva, validación de disponibilidad, verificación de BR-001 y BR-002, y procesamiento de la confirmación en máximo 5 minutos según NFR-001.

### 8. DEPENDENCIES
- HU-001 Iniciar sesión (el paciente debe estar autenticado para reservar)
- HU-003 Gestionar catálogos y disponibilidad (catálogos de centros, especialidades y médicos deben estar cargados)

### 9. PRECONDICIONES
- Paciente autenticado en el sistema.
- Catálogos cargados: centros médicos, especialidades y médicos disponibles.
- Fecha y hora actuales conocidas por el sistema.
- El paciente no tiene otra cita activa ese día (BR-001).

### 10. REGLAS DE NEGOCIO
### RN-01 — Un paciente no puede tener más de una cita activa (Confirmada) por día, en cualquier especialidad y centro.
El sistema debe impedir el registro de una nueva cita si el paciente ya tiene una cita Confirmada para ese día.

### RN-02 — No puede existir más de una cita activa para el mismo médico, fecha y hora.
El sistema debe impedir reservas que generen solape de horarios para el mismo médico.

### RN-03 — Una cita solo puede cancelarse o reprogramarse hasta 2 horas antes de su hora programada.
Aunque esta regla está enfocada en cancelación, también afecta el flujo de reserva al validar estados previos.

### RN-09 — No se pueden reservar citas en fechas u horas pasadas ni fuera del horario de atención del médico.
Las franjas disponibles deben estar dentro del horario configurado y en fechas futuras.

### 11. DESCRIPCIÓN FUNCIONAL
1. **Qué hace:** Permite a un paciente autenticado reservar una cita médica en un centro, con un médico y franja horaria disponible.
2. **Qué datos introduce/consulta:** Centro médico, especialidad, médico, fecha, franja horaria y motivo de la consulta.
3. **Validaciones:** 
   - Paciente autenticado (precondición).
   - El paciente no tiene cita activa ese día (RN-01).
   - El médico tiene disponibilidad en la franja solicitada (RN-02).
   - La fecha y hora son futuras y dentro del horario de atención (RN-09).
   - Campos obligatorios completados.
4. **Resultado exitoso:** Cita registrada en estado Confirmada en máximo 5 minutos desde el inicio del proceso, con bloqueo de la franja horaria.
5. **Resultado ante error:** 
   - Si el paciente ya tiene cita ese día: rechazo con mensaje "Ya tiene una cita activa para hoy".
   - Si el médico no tiene disponibilidad: rechazo con mensaje "No hay franjas disponibles para esa fecha/hora".
   - Si la fecha/hora es inválida: rechazo con mensaje "Fecha u hora fuera del horario de atención o en el pasado".
6. **Información que se actualiza:** Registro de la cita en la base de datos con estado Confirmada, bloqueo de la franja horaria seleccionada, y actualización del conteo de citas del paciente para ese día.

### 12. CRITERIOS DE ACEPTACIÓ
### CA-01 — Reserva exitosa
**Dado** un paciente autenticado sin cita ese día, **cuando** elige una franja libre y confirma, **entonces** la cita queda Confirmada en máximo 5 minutos y la franja se bloquea.

### CA-02 — Paciente con cita ese día
**Dado** un paciente autenticado con una cita Confirmada para ese día, **cuando** intenta reservar otra, **entonces** se rechaza el registro y se muestra mensaje de error.

### CA-03 — Sin disponibilidad médica
**Dado** un paciente autenticado, **cuando** selecciona una fecha u hora donde el médico no tiene disponibilidad, **entonces** se rechaza la reserva y se sugiere una franja alternativa.

### 13. CASO ÉXITO
**Entrada:** Paciente autenticado que selecciona centro, especialidad, médico, fecha y franja libre.

**Validación:** Sistema verifica autenticación, reglas BR-001, BR-002 y BR-009.

**Procesamiento:** Se registra la cita en estado Confirmada, se bloquea la franja horaria y se genera confirmación en pantalla.

**Resultado:** Paciente ve confirmación con centro, médico, especialidad, fecha y hora; la franja queda bloqueada y no disponible para otros pacientes.

### 14. CASOS DE ERROR
### CA-02: Paciente con cita activa ese día
- **Condición:** Paciente autenticado que ya tiene una cita Confirmada para el día que intenta reservar.
- **Acción:** Sistema valida la regla RN-01 al procesar la reserva.
- **Resultado:** Reserva rechazada; mensaje "Ya tiene una cita activa para hoy, no puede reservar otra".
- **Datos que NO deben modificarse:** La cita existente del paciente no se modifica ni elimina; no se registra la nueva cita.

### CA-03: Franja no disponible
- **Condición:** Paciente selecciona una franja que ya está ocupada o el médico no_atiende en ese horario.
- **Acción:** Sistema valida la disponibilidad y restricciones RN-02 y RN-09.
- **Resultado:** Reserva rechazada; mensaje "No hay franjas disponibles para la fecha y hora seleccionadas".
- **Datos que NO deben modificarse:** Los datos de la cita solicitada no se guardan; el estado de citas existentes y franjas no se altera.

### 15. INTEGRIDAD / NO MODIFICACIÓN
Si el proceso de reserva falla:
- No se registra la nueva cita en la base de datos.
- No se bloquea la franja horaria solicitada (se mantiene disponible para otros intentos).
- No se modifican las citas existentes del paciente.
- La consistencia de datos se mantiene sin estados parciales.

### 16. GHERKIN / BDD
```gherkin
Feature: Reservar cita en MediCita

  Scenario: Reserva exitosa de cita
    Given un paciente autenticado sin cita para ese día
    When el paciente selecciona centro, especialidad, médico, fecha y franja libre
    And el paciente indica el motivo de la consulta
    And confirma la reserva
    Then la cita queda Confirmada en máximo 5 minutos
    And la franja horaria queda bloqueada
    And el paciente ve la confirmación en pantalla

  Scenario: Intento de reserva con cita activa el mismo día
    Given un paciente autenticado con una cita Confirmada para hoy
    When el paciente intenta reservar otra cita para hoy
    Then el sistema rechaza la reserva
    And muestra mensaje "Ya tiene una cita activa para hoy"
    And la cita existente se conserva intacta

  Scenario: Reserva con franja no disponible
    Given un paciente autenticado y una fecha/hora sin disponibilidad
    When el paciente selecciona una franja ocupada o fuera del horario
    Then el sistema rechaza la reserva
    And muestra mensaje de disponibilidad insuficiente
    And no se registra la cita ni se bloquean datos
```