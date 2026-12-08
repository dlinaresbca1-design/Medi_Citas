# HU-019 — Marcar inasistencia

> **Como** médico,
> **quiero** marcar como "No asistió" una cita propia Confirmada cuando el paciente no se presenta,
> **para** que el estado de mi agenda sea correcto y quede constancia de la inasistencia en el historial y en los reportes.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-019 |
| Título | Marcar inasistencia |
| Módulo | Atención médica e historial |
| Actor principal | Médico **[P]** |
| Prioridad | Media **[P]** (FR-019) |
| Estimación | 2 Story Points — *Justificación:* un único cambio de estado con control de que la cita sea propia y esté Confirmada; sin formularios ni cálculos. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-019 · F-11 → O-05 → P-05 · BR-007 · CU-04 (flujo alterno: paciente ausente) · Estados de la cita (SRS apéndice D).

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Médico | [P] |
| Necesidad | Marcar la inasistencia de un paciente | [P] |
| Valor | Mantener el estado de las citas correcto para el seguimiento (P-05, O-05) | [P] |
| Módulo | Atención médica e historial (F-11) | [P] |
| Proceso | Cambia una cita propia Confirmada a No asistió | [P] |
| Resultado | El estado se actualiza y la cita queda en el historial | [P] (aceptación) |
| Solo el médico asignado a la cita registra su estado de atención | Sí | [P] (BR-007) |
| Solo una cita Confirmada puede pasar a No asistió | Diagrama de estados | [PR] (apéndice D) |
| No hay transición definida desde No asistió hacia otro estado | Diagrama de estados | [PR] (apéndice D) |
| Es alternativa excluyente de registrar la atención (HU-018) | Ambas parten de una cita Confirmada | [I] |
| Una cita No asistió ya no cuenta como activa para BR-001 | BR-001 habla de citas activas (Confirmada) | [I] |
| La cita No asistió no se elimina y se conserva 1 año consultable y 10 años archivada | Sí | [P] (BR-008) |
| No se pide información clínica para marcar la inasistencia | FR-019 no define entradas | [I] |
| Si se puede marcar antes de la hora de la cita o solo a partir de ella | No definido | [PEND] |
| Hasta cuándo se puede marcar (plazo) | No definido | [PEND] |
| Si se puede revertir (por ejemplo, el paciente llegó tarde o hubo un error) | No definido; el diagrama no prevé transiciones desde No asistió | [PEND] |
| Si se registra qué usuario la marcó y cuándo | NFR-007 aplica solo a información clínica | [PEND] |
| Consecuencias para el paciente (por ejemplo, restricciones al reservar) | No definidas; no se asume ninguna | [PEND] |
| Si el personal administrativo puede marcar inasistencias | FR-019 solo asigna esta acción al Médico | [PEND] |

---

## 3. Precondiciones

- El médico tiene sesión iniciada (HU-001) con rol Médico y cuenta activa (HU-003).
- La cita existe, está asignada a ese médico y está en estado Confirmada (HU-011, HU-012, HU-017).

---

## 4. Reglas de negocio

### RN-01 — Solo el médico asignado (BR-007)
Solo el médico asignado a una cita registra su estado de atención. Ningún otro médico ni otro rol puede marcar la inasistencia.

### RN-02 — Solo citas Confirmadas
Solo una cita en estado Confirmada puede pasar a No asistió. Las citas Atendida, Cancelada, Reprogramada o ya marcadas como No asistió no se modifican.

### RN-03 — Conservación del registro (BR-008)
La cita No asistió no se elimina; permanece en el historial con ese estado.

### RN-04 — Cita ya no activa
Una cita No asistió deja de ser activa y no cuenta para el límite de una cita por día (BR-001) **[I]**.

### RN-05 — Excluyente con la atención
Una cita Confirmada puede pasar a Atendida (HU-018) o a No asistió, pero no a ambos.

---

## 5. Descripción funcional

1. **Qué hace:** permite al médico cambiar el estado de una cita propia Confirmada a No asistió.
2. **Datos que introduce:** la cita seleccionada desde su agenda (HU-017). No se solicita información clínica **[I]**.
3. **Validaciones:**
   - Sesión iniciada con rol Médico.
   - La cita pertenece al médico autenticado (BR-007).
   - La cita está en estado Confirmada.
4. **Resultado exitoso:** la cita pasa a No asistió y se conserva en el historial; la agenda del médico refleja el nuevo estado.
5. **Resultado ante error:** se informa el motivo y no se modifica la cita.
6. **Información que se actualiza:** únicamente el estado de la cita. No se modifican datos del paciente, horarios ni otras citas, y no se crea información clínica.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El médico debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al médico asignado. |
| HU-003 Gestionar usuarios y HU-008 Gestionar médicos | Vinculan al usuario con su registro de médico. |
| HU-011 Reservar cita y HU-012 Reservar cita asistida | Generan las citas Confirmadas. |
| HU-017 Consultar agenda del médico | Desde ella el médico selecciona la cita. |
| HU-018 Registrar atención médica (relacionada) | Alternativa excluyente para la misma cita. |
| HU-020 Consultar historial de citas y HU-021 Reporte de citas (relacionadas) | Muestran y cuentan las citas con estado No asistió. |
| HU-025 Archivar registros vencidos (relacionada) | Aplica los plazos de conservación a la cita. |

---

## 7. Criterios de aceptación

### CA-01 — Marcar inasistencia
**Dado que** una cita propia está en estado Confirmada
**Cuando** el médico la marca como No asistió
**Entonces** el estado se actualiza a No asistió y la cita queda en el historial.

### CA-02 — Reflejo en la agenda
**Dado que** el médico marcó una inasistencia
**Cuando** vuelve a abrir su agenda
**Entonces** la cita aparece con estado No asistió.

### CA-03 — Cita de otro médico
**Dado que** una cita está asignada a otro médico
**Cuando** un médico intenta marcarla como No asistió
**Entonces** el sistema deniega la operación y la cita no cambia (BR-007).

### CA-04 — Solo citas Confirmadas
**Dado que** una cita está en estado Atendida, Cancelada, Reprogramada o No asistió
**Cuando** el médico intenta marcarla como No asistió
**Entonces** el sistema no lo permite y el estado no cambia.

### CA-05 — No se crea información clínica
**Dado que** el médico marca una inasistencia
**Cuando** se guarda el cambio
**Entonces** no se crea ni se solicita información clínica para la cita.

### CA-06 — La cita se conserva
**Dado que** una cita fue marcada como No asistió
**Cuando** se consulta el historial
**Entonces** la cita aparece con estado No asistió y no se elimina.

### CA-07 — Reservar otra cita ese día
**Dado que** una cita del día D fue marcada como No asistió
**Cuando** el mismo paciente reserva otra cita para el día D
**Entonces** el sistema la acepta, porque la cita No asistió ya no es activa.

### CA-08 — Excluyente con registrar la atención
**Dado que** una cita fue marcada como No asistió
**Cuando** el médico intenta registrar su atención como si fuera una cita Confirmada
**Entonces** el sistema no lo permite.

### CA-09 — Rol no autorizado
**Dado que** un usuario con rol distinto de Médico está autenticado
**Cuando** intenta marcar una inasistencia
**Entonces** el sistema deniega el acceso (HU-002).

### CA-10 — Sin sesión
**Dado que** una persona no ha iniciado sesión
**Cuando** intenta marcar una inasistencia
**Entonces** es dirigida al inicio de sesión.

---

## 8. Caso exitoso

**Escenario:** una paciente no se presenta a su cita.

| Paso | Detalle |
|---|---|
| Entrada | El Dr. López abre su agenda del lunes 08/12/2026, selecciona la cita de las 10:00 (Confirmada) y elige "Marcar inasistencia". |
| Validación | El sistema verifica que la cita es suya y que está Confirmada. |
| Procesamiento | Cambia el estado de la cita a No asistió. |
| Resultado | La agenda muestra la cita de las 10:00 como No asistió, y queda registrada en el historial del paciente. |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Cita asignada a otro médico | Marcar | Operación denegada | Cita del otro médico |
| E-02 | Cita no Confirmada (Atendida, Cancelada, Reprogramada, No asistió) | Marcar | Operación no permitida | Estado de la cita |
| E-03 | Otro usuario cambió el estado de la cita en paralelo | Marcar | Operación rechazada; se informa el estado actual | Estado actual de la cita |
| E-04 | Falla técnica al guardar | Marcar | Operación revertida; se informa el error | Estado de la cita (sigue Confirmada) |
| E-05 | Rol sin permiso | Abrir la función | Acceso denegado | Ninguna cita |
| E-06 | Sin sesión | Marcar | Redirección al inicio de sesión | Ninguna cita |

---

## 10. Integridad / No modificación

Si la operación falla por cualquier motivo:

- La cita permanece Confirmada.
- No se modifican otras citas, datos del paciente ni información clínica.

Cuando la operación se realiza:

- Solo cambia el estado de esa cita; no se elimina ningún registro.
- No se crea información clínica ni se modifica la de otras citas.

---

## 11. Gherkin / BDD

```gherkin
Feature: Marcar inasistencia

  Scenario: Marcar una cita propia como No asistió
    Given una cita propia en estado Confirmada
    When el médico la marca como No asistió
    Then el estado se actualiza a No asistió
    And la cita queda en el historial

  Scenario: La agenda refleja la inasistencia
    Given el médico marcó una inasistencia
    When vuelve a abrir su agenda
    Then la cita aparece con estado No asistió

  Scenario: No se puede marcar la cita de otro médico
    Given una cita está asignada a otro médico
    When un médico intenta marcarla como No asistió
    Then el sistema deniega la operación
    And la cita no cambia

  Scenario: Solo se marcan citas Confirmadas
    Given una cita en estado Atendida, Cancelada, Reprogramada o No asistió
    When el médico intenta marcarla como No asistió
    Then el sistema no lo permite

  Scenario: No se solicita información clínica
    Given el médico marca una inasistencia
    When se guarda el cambio
    Then no se crea información clínica para la cita

  Scenario: La cita se conserva en el historial
    Given una cita fue marcada como No asistió
    When se consulta el historial
    Then la cita aparece con estado No asistió

  Scenario: Reservar otra cita el mismo día tras una inasistencia
    Given una cita del día D fue marcada como No asistió
    When el mismo paciente reserva otra cita para el día D
    Then el sistema la acepta

  Scenario: Falla técnica al guardar
    Given ocurre un fallo al guardar el cambio
    When se procesa la operación
    Then la cita permanece Confirmada

  Scenario: Rol no autorizado
    Given un usuario con rol distinto de Médico
    When intenta marcar una inasistencia
    Then el sistema deniega el acceso
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Si se puede marcar la inasistencia antes de la hora de la cita o solo a partir de ella, y hasta cuándo | Pendiente de definición |
| Si una inasistencia puede revertirse (paciente que llega tarde o error del médico); el diagrama de estados no prevé transiciones desde No asistió | Pendiente de definición |
| Si se registra qué usuario marcó la inasistencia y cuándo (NFR-007 solo cubre información clínica) | Pendiente de definición |
| Consecuencias para el paciente (restricciones, avisos); no se asume ninguna | Pendiente de definición |
| Si el Personal administrativo también puede marcar inasistencias (FR-019 solo menciona al Médico) | Pendiente de definición |
| Qué ocurre con una cita Confirmada cuya hora ya pasó y no fue marcada ni atendida | Pendiente de definición (mismo vacío que HU-020) |
| Si la franja de una cita No asistió se considera libre (la hora ya pasó, por lo que no es reservable) | Pendiente de confirmación |
