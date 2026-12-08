# HU-018 — Registrar atención médica

> **Como** médico,
> **quiero** registrar la información clínica de la atención de una cita propia y que la cita pase a Atendida,
> **para** dejar constancia de la consulta (diagnóstico, receta, indicaciones y exámenes) de forma ordenada y protegida, y mantener actualizado el estado de mi agenda.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-018 |
| Título | Registrar atención médica |
| Módulo | Atención médica e historial |
| Actor principal | Médico **[P]** |
| Prioridad | Alta **[P]** (FR-018) |
| Estimación | 5 Story Points — *Justificación:* formulario con 5 datos clínicos, cambio de estado de la cita, control estricto de acceso al médico asignado, conservación de versiones previas en las correcciones y registro de quién modifica y cuándo (NFR-007). **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-018 · F-11 → O-05 → P-05 · BR-007, BR-008, BR-011 · NFR-007 · CU-04 · Estados de la cita (SRS apéndice D).

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Médico | [P] |
| Necesidad | Registrar la información clínica de la atención | [P] |
| Valor | Contar con información organizada para el seguimiento (P-05, O-05) | [P] |
| Módulo | Atención médica e historial (F-11) | [P] |
| Precondición | Cita propia en estado Confirmada | [P] |
| Datos de entrada | Diagnóstico, receta, indicaciones, exámenes solicitados e indicador de próxima visita para resultados (sí/no) | [P] |
| Proceso | Guarda la información y cambia el estado de la cita a Atendida | [P] |
| Correcciones | Conservan el registro previo | [PR] |
| Solo el médico asignado a la cita registra su información clínica | Sí | [P] (BR-007) |
| La información clínica solo la ve el médico que atendió la cita | Ni el paciente, ni otros médicos, ni otros roles, incluido el Administrador | [P] (BR-011) |
| Se registra qué usuario crea o modifica información clínica y cuándo | Sí | [PR] (NFR-007) |
| Citas e información clínica se conservan 1 año consultables y luego 10 años archivados | Sí | [P] (BR-008) |
| Una cita Atendida no cambia a otro estado | El diagrama de estados no define transiciones desde Atendida | [PR] (apéndice D) |
| El indicador de próxima visita es solo un sí/no; no genera una cita ni un recordatorio | Sí | [P] (PD-14) / [I] |
| La entrega de la historia clínica al paciente se hace fuera del sistema | Sí | [P] (SRS 1.2) |
| Qué campos son obligatorios | No definido | [PEND] |
| Longitud máxima y formato de cada campo | No definidos | [PEND] |
| Si se puede registrar la atención antes de la hora de la cita o en un día posterior | No definido | [PEND] |
| Cómo se corrige un registro y qué se muestra de las versiones anteriores | FR-018 solo indica que se conserva el registro previo | [PEND] |
| Hasta cuándo se puede corregir una atención | No definido | [PEND] |
| Si el médico puede consultar la información clínica que registró (para revisarla o corregirla) | Implícito por BR-011; no se define la pantalla | [I] / [PEND] |
| Qué ocurre con la cita si el guardado de la información falla a medias | No definido; se resuelve en la sección de integridad | [I] |

---

## 3. Precondiciones

- El médico tiene sesión iniciada (HU-001) con rol Médico y cuenta activa (HU-003).
- La cita existe, está asignada a ese médico y está en estado Confirmada (HU-011, HU-012, HU-017).

---

## 4. Reglas de negocio

### RN-01 — Solo el médico asignado registra la atención (BR-007)
Solo el médico asignado a una cita registra su información clínica y su estado de atención. Ningún otro médico ni otro rol puede hacerlo.

### RN-02 — Información clínica restringida (BR-011)
La información clínica solo puede ser vista por el médico que atendió la cita. No la ven el paciente, otros médicos ni otros roles, incluido el Administrador.

### RN-03 — Cambio de estado a Atendida
Al guardar la atención, la cita pasa de Confirmada a Atendida (FR-018). Solo una cita Confirmada puede pasar a Atendida.

### RN-04 — Correcciones conservan el registro previo
Una corrección no sobrescribe sin dejar rastro: se conserva el registro anterior (FR-018, [PR]).

### RN-05 — Trazabilidad de cambios (NFR-007)
Se registra qué usuario crea o modifica la información clínica y cuándo.

### RN-06 — Conservación (BR-008)
La información clínica se conserva 1 año consultable y luego 10 años archivada desde la fecha de la cita; no se elimina antes.

---

## 5. Descripción funcional

1. **Qué hace:** permite al médico registrar la información clínica de una cita propia Confirmada. Al guardar, la cita pasa a Atendida y la información queda asociada a ella.
2. **Datos que introduce:** diagnóstico, receta, indicaciones, exámenes solicitados e indicador de próxima visita para resultados (sí/no).
3. **Datos que consulta:** los datos de la cita (paciente, fecha, hora, motivo) para contexto, tomados de su agenda (HU-017).
4. **Validaciones:**
   - Sesión iniciada con rol Médico.
   - La cita pertenece al médico autenticado (BR-007).
   - La cita está en estado Confirmada.
   - Los campos obligatorios están completos **[PEND]** (se define cuáles).
5. **Resultado exitoso:** la información clínica queda guardada y asociada a la cita, la cita pasa a Atendida y se registra quién la guardó y cuándo (NFR-007).
6. **Corrección:** el médico puede corregir un registro ya guardado de una cita propia Atendida; el registro anterior se conserva y se registra quién corrigió y cuándo **[PR]**.
7. **Resultado ante error:** se informa el motivo y no se guarda nada ni cambia el estado.
8. **Información que se actualiza:** información clínica de la cita y su estado. No se modifican datos del paciente, horarios ni otras citas.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El médico debe estar autenticado. |
| HU-002 Restringir acceso por rol | Garantiza que solo el médico asignado acceda y que ningún otro rol vea la información clínica. |
| HU-003 Gestionar usuarios y HU-008 Gestionar médicos | Vinculan al usuario con su registro de médico. |
| HU-011 Reservar cita y HU-012 Reservar cita asistida | Generan las citas Confirmadas. |
| HU-017 Consultar agenda del médico | Desde ella el médico selecciona la cita a atender. |
| HU-019 Marcar inasistencia (relacionada) | Alternativa excluyente para la misma cita Confirmada. |
| HU-020 Consultar historial de citas (relacionada) | Muestra el estado Atendida; la información clínica solo la ve el médico que atendió. |
| HU-025 Archivar registros vencidos (relacionada) | Aplica los plazos de conservación a lo registrado aquí. |

---

## 7. Criterios de aceptación

### CA-01 — Registro exitoso de la atención
**Dado que** una cita propia está en estado Confirmada
**Cuando** el médico completa la información clínica y guarda
**Entonces** la cita pasa a Atendida con la información clínica asociada.

### CA-02 — Datos clínicos registrados
**Dado que** el médico guarda la atención
**Cuando** se consulta el registro
**Entonces** contiene diagnóstico, receta, indicaciones, exámenes solicitados e indicador de próxima visita (sí/no).

### CA-03 — Cita de otro médico
**Dado que** una cita está asignada a otro médico
**Cuando** un médico intenta registrar su atención
**Entonces** el sistema deniega la operación y la cita no cambia (BR-007).

### CA-04 — Cita no Confirmada
**Dado que** una cita está en estado Cancelada, No asistió, Reprogramada o Atendida
**Cuando** el médico intenta registrar una atención nueva
**Entonces** el sistema no lo permite y el estado no cambia.

### CA-05 — Campos obligatorios
**Dado que** el médico está registrando la atención
**Cuando** deja vacío un campo obligatorio y guarda
**Entonces** el sistema indica los campos faltantes y no guarda ni cambia el estado.

### CA-06 — Corrección conserva el registro previo
**Dado que** una cita Atendida tiene información clínica guardada
**Cuando** el médico que la atendió corrige un dato y guarda
**Entonces** se guarda la versión corregida y se conserva el registro anterior.

### CA-07 — Corrección mantiene el estado
**Dado que** el médico corrige la información clínica de una cita Atendida
**Cuando** guarda la corrección
**Entonces** la cita sigue en estado Atendida.

### CA-08 — Registro de quién modifica y cuándo
**Dado que** se crea o corrige la información clínica
**Cuando** se guarda
**Entonces** el sistema registra qué usuario la creó o modificó y cuándo (NFR-007).

### CA-09 — Información clínica no visible para otros roles
**Dado que** una cita fue atendida
**Cuando** el paciente, otro médico, el Personal administrativo, el Administrador o Contabilidad intenta ver su información clínica
**Entonces** el sistema deniega el acceso (BR-011).

### CA-10 — Información clínica visible para el médico que atendió
**Dado que** el médico registró la atención de una cita
**Cuando** abre esa cita
**Entonces** puede ver la información clínica que registró.

### CA-11 — Cambio de estado visible en la agenda
**Dado que** el médico guardó la atención
**Cuando** vuelve a abrir su agenda
**Entonces** la cita aparece como Atendida.

### CA-12 — Rol no autorizado
**Dado que** un usuario con rol distinto de Médico está autenticado
**Cuando** intenta registrar una atención
**Entonces** el sistema deniega el acceso (HU-002).

---

## 8. Caso exitoso

**Escenario:** el Dr. López atiende a una paciente y registra la consulta.

| Paso | Detalle |
|---|---|
| Entrada | El Dr. López abre su agenda del lunes 08/12/2026, selecciona la cita de María Rojas de las 09:30 (Confirmada) e ingresa diagnóstico, receta, indicaciones, exámenes solicitados e indica que requiere próxima visita para resultados: sí. |
| Validación | El sistema verifica que la cita es suya, que está Confirmada y que los campos obligatorios están completos. |
| Procesamiento | Guarda la información clínica asociada a la cita, cambia el estado a Atendida y registra el usuario y la hora del registro. |
| Resultado | La cita aparece como Atendida en su agenda. Solo el Dr. López puede ver la información clínica; María ve la cita como Atendida, sin diagnóstico ni receta. |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Cita asignada a otro médico | Guardar | Operación denegada | Cita e información clínica del otro médico |
| E-02 | Cita no Confirmada (Cancelada, No asistió, Reprogramada) | Guardar | Operación no permitida | Estado de la cita |
| E-03 | Cita ya Atendida (registro nuevo en lugar de corrección) | Guardar | Se ofrece la corrección, no un segundo registro | Registro original |
| E-04 | Campos obligatorios vacíos | Guardar | Mensaje de campos faltantes | Estado de la cita; no se guarda nada |
| E-05 | Falla técnica al guardar | Guardar | Operación revertida; se informa el error | Estado de la cita (sigue Confirmada) e información clínica previa |
| E-06 | Rol sin permiso | Abrir la función | Acceso denegado | Ningún dato clínico |
| E-07 | Sin sesión | Guardar | Redirección al inicio de sesión | Ningún dato |

---

## 10. Integridad / No modificación

Si el guardado falla por cualquier motivo:

- La cita permanece Confirmada.
- No se guarda información clínica parcial.
- No se modifican otras citas ni datos del paciente.

Cuando el guardado se realiza:

- La información clínica y el cambio de estado a Atendida ocurren juntos: no puede quedar una cita Atendida sin información clínica, ni información clínica sin que la cita pase a Atendida.
- Las correcciones nunca eliminan el registro anterior.
- Nunca se elimina información clínica antes de cumplirse el plazo de conservación (BR-008).

---

## 11. Gherkin / BDD

```gherkin
Feature: Registrar atención médica

  Scenario: Registro exitoso de la atención
    Given una cita propia en estado Confirmada
    When el médico completa la información clínica y guarda
    Then la cita pasa a Atendida
    And la información clínica queda asociada a la cita

  Scenario: Se guardan todos los datos clínicos
    Given el médico guarda la atención
    When se consulta el registro
    Then contiene diagnóstico, receta, indicaciones, exámenes solicitados e indicador de próxima visita

  Scenario: No se puede registrar la atención de otro médico
    Given una cita está asignada a otro médico
    When un médico intenta registrar su atención
    Then el sistema deniega la operación
    And la cita no cambia

  Scenario: Solo se registra sobre citas Confirmadas
    Given una cita en estado Cancelada, No asistió, Reprogramada o Atendida
    When el médico intenta registrar una atención nueva
    Then el sistema no lo permite

  Scenario: Campos obligatorios vacíos
    Given el médico está registrando la atención
    When deja vacío un campo obligatorio y guarda
    Then el sistema indica los campos faltantes
    And no cambia el estado de la cita

  Scenario: La corrección conserva el registro previo
    Given una cita Atendida tiene información clínica guardada
    When el médico que la atendió corrige un dato y guarda
    Then se guarda la versión corregida
    And se conserva el registro anterior
    And la cita sigue Atendida

  Scenario: Se registra quién modifica y cuándo
    Given se crea o corrige información clínica
    When se guarda
    Then el sistema registra el usuario y la fecha y hora

  Scenario: Otros roles no ven la información clínica
    Given una cita fue atendida
    When el paciente, otro médico, el personal, el Administrador o Contabilidad intenta verla
    Then el sistema deniega el acceso

  Scenario: Falla técnica al guardar
    Given ocurre un fallo al guardar la atención
    When se procesa la operación
    Then la cita permanece Confirmada
    And no se guarda información parcial

  Scenario: Rol no autorizado
    Given un usuario con rol distinto de Médico
    When intenta registrar una atención
    Then el sistema deniega el acceso
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Qué campos clínicos son obligatorios (por ejemplo, ¿puede guardarse sin receta o sin exámenes?) | Pendiente de definición |
| Longitud máxima y formato de cada campo | Pendiente de definición |
| Si se puede registrar la atención antes de la hora de la cita o en días posteriores, y hasta cuándo | Pendiente de definición |
| Cómo se corrige un registro y cómo se consultan las versiones anteriores (quién las ve y con qué pantalla) | Pendiente de definición |
| Hasta cuándo se permite corregir una atención ya guardada | Pendiente de definición |
| Si el médico puede ver la información clínica de citas anteriores del mismo paciente atendidas por él para dar continuidad | Pendiente de definición (BR-011 solo permite ver la de la cita que atendió) |
| Qué significa operativamente el indicador de "próxima visita" y quién lo usa; el SRS no define recordatorios ni citas automáticas | Pendiente de definición |
| Si se permite guardar un borrador sin pasar la cita a Atendida | Pendiente de definición |
