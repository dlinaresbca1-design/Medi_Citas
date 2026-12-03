# HU-015 — Consultar mis citas

> **Como** paciente,
> **quiero** ver mis citas con su fecha, hora, centro, médico, especialidad y estado,
> **para** saber cuándo y dónde debo asistir, y decidir si necesito cancelar o reprogramar alguna, sin tener que llamar al centro médico.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-015 |
| Título | Consultar mis citas |
| Módulo | Citas |
| Actor principal | Paciente **[P]** |
| Prioridad | Alta **[P]** (FR-015) |
| Estimación | 2 Story Points — *Justificación:* consulta de solo lectura filtrada por el paciente autenticado, con 6 datos por cita; la complejidad se limita a la restricción de visibilidad y al criterio de qué citas se listan. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-015 · F-10 → O-04 → P-03 · BR-010, BR-011 · NFR-002 · A-05 (consultas sobre el último año).

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Paciente autenticado | [P] |
| Necesidad | Consultar sus citas | [P] |
| Valor | Resolver la dificultad del paciente para conocer su situación y gestionar sus citas (P-03); mantener organizadas las agendas (O-04) | [P] |
| Módulo | Citas (F-10) | [P] |
| Datos mostrados | Fecha, hora, centro, médico, especialidad y estado | [P] |
| Solo ve sus propias citas | Sí | [P] (aceptación, BR-010) |
| Estados posibles de la cita | Confirmada, Atendida, Cancelada, No asistió, Reprogramada | [PR] (SRS sección 3) |
| La lista incluye citas de todos los estados | FR-015 no restringe por estado | [I] |
| No se muestra información clínica | Solo la ve el médico que atendió la cita | [P] (BR-011) |
| Solo se consultan citas del último año; las anteriores están archivadas | Tras 1 año los registros salen de las consultas normales | [P] / [I] (BR-008, A-05) |
| Desde la lista se puede cancelar o reprogramar una cita Confirmada | HU-013 y HU-014 parten de esta consulta | [I] |
| Si "mis citas" muestra solo próximas o también pasadas (diferencia con el historial, HU-020) | No definido | [PEND] |
| Orden de la lista (por fecha, más reciente primero, etc.) | No definido | [PEND] |
| Si se muestra el vínculo entre una cita Reprogramada y la nueva | No definido (FR-014 las vincula) | [PEND] |
| Si se indica visualmente cuándo ya no se puede cancelar o reprogramar (menos de 2 horas) | No definido | [PEND] |

---

## 3. Precondiciones

- El paciente tiene sesión iniciada (HU-001) con rol Paciente y cuenta activa (HU-004).
- Para ver resultados: el paciente tiene al menos una cita registrada (HU-011 o HU-012).

---

## 4. Reglas de negocio

### RN-01 — Solo citas propias (BR-010)
El acceso a datos depende del rol: el paciente ve únicamente sus propias citas.

### RN-02 — Sin información clínica (BR-011)
La información clínica solo la ve el médico que atendió la cita. El paciente consulta fecha, hora, centro, médico, especialidad y estado, pero no diagnóstico, receta, indicaciones ni exámenes.

### RN-03 — Solo el último año (BR-008, A-05)
Las citas con más de 1 año salen de las consultas normales y pasan a archivo; no se muestran aquí.

### RN-04 — Estados de la cita
Cada cita muestra su estado: Confirmada, Atendida, Cancelada, No asistió o Reprogramada.

---

## 5. Descripción funcional

1. **Qué hace:** muestra al paciente autenticado la lista de sus citas.
2. **Datos que introduce:** ninguno obligatorio. Se pueden ofrecer filtros (por estado o fecha) **[I]**, aún no definidos.
3. **Datos que consulta:** las citas del paciente autenticado, con fecha, hora, centro, médico, especialidad y estado.
4. **Validaciones:**
   - Se requiere sesión iniciada con rol Paciente.
   - Solo se recuperan citas asociadas al paciente autenticado.
   - Se excluye la información clínica y las citas archivadas (más de 1 año).
5. **Resultado exitoso:** se muestra la lista de citas con sus datos y estado. Desde una cita Confirmada puede iniciarse la cancelación (HU-013) o la reprogramación (HU-014).
6. **Resultado cuando no hay citas:** se informa que el paciente no tiene citas registradas **[I]**.
7. **Información que se actualiza:** ninguna. Es una consulta de solo lectura.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El paciente debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al paciente y a sus propias citas. |
| HU-004 Autorregistro y actualización de datos del paciente | El paciente necesita una cuenta para consultar. |
| HU-011 Reservar cita y HU-012 Reservar cita asistida | Generan las citas que se consultan. |
| HU-013 Cancelar cita y HU-014 Reprogramar cita (dependientes) | Parten de esta lista para localizar la cita. |
| HU-020 Consultar historial de citas (relacionada) | Debe delimitarse qué muestra cada una para no duplicar funcionalidad. |
| HU-025 Archivar registros vencidos (relacionada) | Define cuándo las citas salen de esta consulta. |

---

## 7. Criterios de aceptación

### CA-01 — Consulta exitosa
**Dado que** un paciente autenticado tiene citas registradas
**Cuando** abre "Mis citas"
**Entonces** ve la lista de sus citas con fecha, hora, centro, médico, especialidad y estado.

### CA-02 — Solo ve sus citas
**Dado que** existen citas de varios pacientes
**Cuando** un paciente consulta sus citas
**Entonces** ve únicamente las suyas y ninguna de otros pacientes.

### CA-03 — Todos los estados visibles
**Dado que** un paciente tiene citas Confirmadas, Atendidas, Canceladas, No asistió y Reprogramadas
**Cuando** consulta sus citas
**Entonces** cada una aparece con su estado correspondiente.

### CA-04 — Sin información clínica
**Dado que** una cita fue Atendida y tiene información clínica registrada
**Cuando** el paciente la consulta
**Entonces** ve fecha, hora, centro, médico, especialidad y estado, pero no el diagnóstico, receta, indicaciones ni exámenes (BR-011).

### CA-05 — Sin citas
**Dado que** un paciente no tiene citas registradas
**Cuando** abre "Mis citas"
**Entonces** el sistema informa que no tiene citas.

### CA-06 — Citas archivadas no se muestran
**Dado que** una cita tiene más de 1 año
**Cuando** el paciente consulta sus citas
**Entonces** esa cita no aparece en la lista.

### CA-07 — Acceso a cancelar o reprogramar
**Dado que** el paciente ve una cita Confirmada en su lista
**Cuando** la selecciona
**Entonces** puede iniciar su cancelación o reprogramación (HU-013, HU-014).

### CA-08 — Citas nuevas y cambios visibles
**Dado que** el paciente reserva, cancela o reprograma una cita
**Cuando** vuelve a consultar sus citas
**Entonces** la lista refleja el cambio de estado o la nueva cita.

### CA-09 — Acceso restringido
**Dado que** un usuario con rol Personal administrativo, Médico, Administrador o Contabilidad está autenticado
**Cuando** intenta abrir "Mis citas"
**Entonces** el sistema deniega el acceso (HU-002).

### CA-10 — Sin sesión
**Dado que** una persona no ha iniciado sesión
**Cuando** intenta abrir "Mis citas"
**Entonces** es dirigida al inicio de sesión.

### CA-11 — Tiempo de respuesta
**Dado que** hay uso normal del sistema
**Cuando** el paciente consulta sus citas
**Entonces** el sistema responde en un máximo de 3 segundos (NFR-002).

---

## 8. Caso exitoso

**Escenario:** una paciente revisa sus citas.

| Paso | Detalle |
|---|---|
| Entrada | María Rojas inicia sesión y abre "Mis citas". |
| Validación | El sistema verifica que tiene sesión de Paciente y recupera solo las citas asociadas a su cuenta, de los últimos 12 meses. |
| Procesamiento | Prepara la lista con fecha, hora, centro, médico, especialidad y estado, sin información clínica. |
| Resultado | María ve, por ejemplo: lunes 08/12/2026 09:30, Centro Sur, Dr. López, Pediatría, Confirmada; y una cita anterior Atendida. Solo ve las suyas; desde la Confirmada puede cancelar o reprogramar. |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Paciente sin citas | Abrir "Mis citas" | Mensaje de que no tiene citas | Ningún dato |
| E-02 | Sin sesión | Abrir "Mis citas" | Redirección al inicio de sesión | Ningún dato |
| E-03 | Rol sin permiso | Abrir "Mis citas" | Acceso denegado | Ningún dato |
| E-04 | Intento de ver citas de otro paciente | Abrir la dirección de citas ajenas | Acceso denegado | Citas del otro paciente |
| E-05 | Cita con información clínica | Consultar el detalle | Se muestra solo la parte no clínica | Información clínica |

---

## 10. Integridad / No modificación

Esta HU es de solo lectura; ninguna consulta, exitosa o fallida:

- Crea, modifica, cancela ni elimina citas.
- Expone información clínica ni datos de otros pacientes.
- Cambia el estado de ninguna cita.

---

## 11. Gherkin / BDD

```gherkin
Feature: Consultar mis citas

  Scenario: Paciente consulta sus citas
    Given un paciente autenticado con citas registradas
    When abre "Mis citas"
    Then ve la lista de sus citas con fecha, hora, centro, médico, especialidad y estado

  Scenario: El paciente solo ve sus propias citas
    Given existen citas de varios pacientes
    When un paciente consulta sus citas
    Then ve únicamente las suyas

  Scenario: Se muestran todos los estados
    Given un paciente tiene citas Confirmadas, Atendidas, Canceladas, No asistió y Reprogramadas
    When consulta sus citas
    Then cada cita aparece con su estado

  Scenario: No se muestra información clínica
    Given una cita fue Atendida y tiene información clínica
    When el paciente la consulta
    Then no ve diagnóstico, receta, indicaciones ni exámenes

  Scenario: Paciente sin citas
    Given un paciente no tiene citas registradas
    When abre "Mis citas"
    Then el sistema informa que no tiene citas

  Scenario: Las citas archivadas no se muestran
    Given una cita tiene más de 1 año
    When el paciente consulta sus citas
    Then esa cita no aparece en la lista

  Scenario: Acceso a cancelar o reprogramar
    Given el paciente ve una cita Confirmada en su lista
    When la selecciona
    Then puede iniciar su cancelación o reprogramación

  Scenario: La lista refleja los cambios
    Given el paciente reserva, cancela o reprograma una cita
    When vuelve a consultar sus citas
    Then la lista refleja el cambio

  Scenario: Rol sin permiso
    Given un usuario con rol Personal administrativo, Médico, Administrador o Contabilidad
    When intenta abrir "Mis citas"
    Then el sistema deniega el acceso

  Scenario: Consulta sin sesión
    Given una persona que no inició sesión
    When intenta abrir "Mis citas"
    Then es dirigida al inicio de sesión
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Si "Mis citas" muestra solo las próximas o también las pasadas, y cómo se distingue del historial (HU-020) | Pendiente de definición |
| Orden de la lista y posibles filtros (por estado o fecha) | Pendiente de definición |
| Si se muestra el vínculo entre una cita Reprogramada y la nueva cita | Pendiente de definición |
| Si se indica en la lista cuándo ya no es posible cancelar o reprogramar (menos de 2 horas) | Pendiente de definición |
| Cómo se presenta el resultado (lista, calendario, tarjetas) | Pendiente de definición (etapa de diseño, SRS 5.1) |
