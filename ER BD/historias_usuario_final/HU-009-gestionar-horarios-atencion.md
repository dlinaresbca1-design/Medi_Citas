# HU-009 — Gestionar horarios de atención

> **Como** Administrador de MediCita,
> **quiero** definir los horarios de atención de cada médico y la duración de sus franjas,
> **para** que el sistema ofrezca a los pacientes solo horarios reales y reservables, y se eviten conflictos y citas duplicadas en la agenda del médico.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-009 |
| Título | Gestionar horarios de atención |
| Módulo | Catálogos y disponibilidad |
| Actor principal | Administrador **[P]** |
| Prioridad | Alta **[P]** (FR-009) |
| Estimación | 5 Story Points — *Justificación:* generación de franjas a partir de días, hora de inicio, hora de fin y duración configurable; validación de solapamiento por médico; y posible impacto sobre citas existentes al modificar un horario. Complejidad media. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-009 · F-07 → O-02, O-04 → P-02, P-03 · BR-005, BR-009 · A-02 (zona horaria America/La_Paz) · CU-05 (flujo alterno: horario solapado se rechaza).

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Administrador | [P] |
| Necesidad | Definir horarios de atención de los médicos | [P] |
| Valor | Evitar conflictos de horario (P-02, O-02) y dar visibilidad de la disponibilidad al paciente (P-03, O-04) | [P] |
| Módulo | Catálogos y disponibilidad (F-07) | [P] |
| Datos | Médico, días, hora de inicio, hora de fin y duración de cada franja | [P] |
| Duración de la franja | Por defecto 30 minutos, configurable por el Administrador | [P] confirmado |
| Franja (slot) | Intervalo reservable dentro de un horario de atención | [PR] (SRS 1.5) |
| Horario de atención | Días y horas en que un médico atiende en un centro | [P] (SRS 1.5) |
| Generación de franjas | El sistema genera las franjas reservables | [P] |
| No se pueden solapar horarios del mismo médico | Sí | [P] |
| El centro del horario es el centro del médico | Por BR-004 (un médico, un solo centro) | [I] |
| Hora de fin posterior a la de inicio | Condición lógica de validez | [I] |
| Zona horaria America/La_Paz, hora de 24 horas, fecha dd/mm/aaaa | Sí | [I] (A-02) / [PR] (SRS 6.3) |
| Operaciones: registrar, editar y desactivar horarios | FR-009 solo detalla el registro; se completa por analogía con los demás catálogos | [I] |
| Si "días" son días de la semana recurrentes o fechas específicas | No definido | [PEND] |
| Vigencia del horario (fecha de inicio y fin) | No definida | [PEND] |
| Si la duración de franja se define por horario o es general | No definido ("configurable por el Administrador") | [PEND] |
| Qué ocurre con las citas Confirmadas si se modifica o desactiva un horario | No definido | [PEND] |
| Feriados, vacaciones o ausencias del médico | No mencionados en el SRS | [PEND] |

---

## 3. Precondiciones

- El Administrador tiene sesión iniciada (HU-001) y su rol le permite gestionar horarios (HU-002, BR-005).
- Existe el médico al que se asignará el horario, activo y con centro asignado (HU-008).
- Para editar o desactivar: el horario ya existe.

---

## 4. Reglas de negocio

### RN-01 — Gestión reservada al Administrador (BR-005)
Solo el Administrador gestiona horarios de atención.

### RN-02 — Sin solape de horarios del mismo médico
No se puede registrar un horario que se solape con otro del mismo médico (FR-009).

### RN-03 — Franjas reservables
El horario genera franjas reservables de la duración indicada; por defecto 30 minutos, configurable por el Administrador (FR-009).

### RN-04 — Reservas solo dentro del horario (BR-009)
No se pueden reservar citas fuera del horario de atención del médico. Las franjas generadas por este horario son las únicas reservables.

### RN-05 — Horario ligado al centro del médico
El horario pertenece al médico y se atiende en el centro al que este está asignado (BR-004) **[I]**.

### RN-06 — Validez de las horas
La hora de fin debe ser posterior a la hora de inicio, y la duración de la franja debe ser mayor que cero y caber en el horario **[I]**.

---

## 5. Descripción funcional

1. **Qué hace:** permite al Administrador definir, editar y desactivar los horarios de atención de un médico. A partir de cada horario, el sistema genera las franjas reservables.
2. **Datos que introduce:** médico, días de atención, hora de inicio, hora de fin y duración de cada franja (30 minutos por defecto).
3. **Datos que consulta:** el listado de horarios por médico con sus días, horas, duración y estado **[I]**.
4. **Validaciones:**
   - Campos obligatorios completos.
   - Hora de fin posterior a la de inicio.
   - Duración de franja válida y que quepa en el horario.
   - El horario no se solapa con otro del mismo médico (mismo día y rango de horas que se cruce). Horarios consecutivos (el fin de uno coincide con el inicio de otro) no se consideran solapados **[I]**.
5. **Resultado exitoso:** el horario queda guardado y se generan sus franjas reservables, que se ofrecerán en la consulta de disponibilidad (HU-010).
6. **Resultado ante error:** se informa el motivo (por ejemplo, solapamiento) y no se guarda ningún cambio ni se generan franjas.
7. **Información que se actualiza:** el horario del médico y sus franjas. No se modifican citas existentes por una operación fallida.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El Administrador debe autenticarse. |
| HU-002 Restringir acceso por rol | Garantiza que solo el Administrador gestione horarios. |
| HU-008 Gestionar médicos | El horario se define para un médico registrado, cuyo centro determina dónde se atiende. |
| HU-006 Gestionar centros médicos (indirecta) | El centro del médico debe existir y estar activo. |
| HU-010 Consultar disponibilidad (dependiente) | Muestra las franjas libres que se generan aquí. |
| HU-011, HU-012 y HU-014 (dependientes) | Reservar y reprogramar citas requieren franjas generadas. |
| HU-017 Consultar agenda del médico (relacionada) | La agenda se organiza sobre los horarios definidos. |

---

## 7. Criterios de aceptación

### CA-01 — Registrar un horario con duración por defecto
**Dado que** el Administrador está autenticado y existe un médico activo
**Cuando** define días, hora de inicio y hora de fin sin cambiar la duración y guarda
**Entonces** el horario queda registrado y se generan franjas de 30 minutos dentro del rango.

### CA-02 — Registrar un horario con duración personalizada
**Dado que** el Administrador está registrando un horario
**Cuando** configura una duración de franja distinta de 30 minutos y guarda
**Entonces** se generan franjas con esa duración.

### CA-03 — Horario solapado
**Dado que** un médico ya tiene un horario definido para el lunes de 08:00 a 12:00
**Cuando** el Administrador registra otro horario del mismo médico el lunes de 11:00 a 14:00
**Entonces** el sistema rechaza el registro y no genera franjas.

### CA-04 — Horarios consecutivos permitidos
**Dado que** un médico tiene un horario el lunes de 08:00 a 12:00
**Cuando** el Administrador registra otro el mismo día de 12:00 a 16:00
**Entonces** el sistema lo acepta, porque no hay solapamiento.

### CA-05 — Hora de fin inválida
**Dado que** el Administrador está registrando un horario
**Cuando** la hora de fin es igual o anterior a la de inicio
**Entonces** el sistema rechaza el registro e indica el error.

### CA-06 — Campos obligatorios
**Dado que** el Administrador está registrando un horario
**Cuando** deja vacío médico, días, hora de inicio, hora de fin o duración, y guarda
**Entonces** el sistema indica los campos faltantes y no registra el horario.

### CA-07 — Editar un horario
**Dado que** existe un horario sin citas asociadas
**Cuando** el Administrador modifica sus horas y guarda, sin generar solapamiento
**Entonces** los cambios se guardan y las franjas se regeneran según el nuevo horario.

### CA-08 — Editar generando solapamiento
**Dado que** un médico tiene dos horarios en el mismo día
**Cuando** el Administrador modifica uno de modo que se cruce con el otro
**Entonces** el sistema rechaza el cambio y conserva el horario anterior.

### CA-09 — Solo franjas dentro del horario son reservables
**Dado que** un médico atiende el lunes de 08:00 a 12:00
**Cuando** se consulta su disponibilidad del lunes
**Entonces** solo existen franjas dentro de ese rango y ninguna a las 13:00 (BR-009).

### CA-10 — Acceso restringido al Administrador
**Dado que** un usuario con rol distinto de Administrador está autenticado
**Cuando** intenta abrir la gestión de horarios
**Entonces** el sistema deniega el acceso (BR-005).

---

## 8. Caso exitoso

**Escenario:** el Administrador define el horario de un pediatra.

| Paso | Detalle |
|---|---|
| Entrada | El Administrador abre "Gestionar horarios", selecciona al médico "Dr. López" (Centro Sur), indica lunes, miércoles y viernes, de 08:00 a 12:00, con duración de franja de 30 minutos (por defecto). |
| Validación | El sistema verifica campos obligatorios, que 08:00 < 12:00, que 30 minutos cabe en el rango y que no existe solapamiento con otros horarios del Dr. López. |
| Procesamiento | Guarda el horario y genera 8 franjas por día (08:00, 08:30, … 11:30). |
| Resultado | El horario aparece en el listado del médico y las 8 franjas de cada día quedan disponibles para reservar. |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Horario solapado con otro del mismo médico | Guardar | Registro rechazado | Horarios existentes y sus franjas |
| E-02 | Hora de fin igual o anterior a la de inicio | Guardar | Mensaje de error | No se crea ni modifica el horario |
| E-03 | Duración inválida (cero, negativa o mayor que el rango) | Guardar | Mensaje de error | No se crea ni modifica el horario |
| E-04 | Campos obligatorios vacíos | Guardar | Mensaje de campos faltantes | No se crea ni modifica el horario |
| E-05 | Médico inactivo o inexistente | Guardar | Registro rechazado | No se crea el horario |
| E-06 | Edición que provoca solapamiento | Guardar | Cambio rechazado | Horario original y sus franjas |
| E-07 | Usuario sin rol de Administrador | Abrir la gestión | Acceso denegado | Ningún horario |

---

## 10. Integridad / No modificación

Si una operación falla:

- No se crea ni se modifica el horario ni se generan o eliminan franjas parcialmente.
- No quedan horarios solapados para el mismo médico en ningún momento.
- No se alteran citas existentes ni franjas ya reservadas.

Las franjas con cita Confirmada no deben perderse ni quedar libres por una modificación fallida. *El tratamiento de las citas al modificar un horario con éxito está pendiente de definición.*

---

## 11. Gherkin / BDD

```gherkin
Feature: Gestionar horarios de atención

  Scenario: Registrar un horario con duración por defecto
    Given el Administrador está autenticado
    And existe un médico activo
    When define días, hora de inicio y hora de fin sin cambiar la duración y guarda
    Then el horario queda registrado
    And se generan franjas de 30 minutos dentro del rango

  Scenario: Registrar un horario con duración personalizada
    Given el Administrador está registrando un horario
    When configura una duración de franja de 20 minutos y guarda
    Then se generan franjas de 20 minutos

  Scenario: Rechazar un horario solapado
    Given un médico tiene un horario el lunes de 08:00 a 12:00
    When el Administrador registra otro horario del mismo médico el lunes de 11:00 a 14:00
    Then el sistema rechaza el registro
    And no genera franjas

  Scenario: Aceptar horarios consecutivos
    Given un médico tiene un horario el lunes de 08:00 a 12:00
    When el Administrador registra otro el lunes de 12:00 a 16:00
    Then el sistema lo acepta

  Scenario: Hora de fin inválida
    Given el Administrador está registrando un horario
    When la hora de fin es igual o anterior a la hora de inicio
    Then el sistema rechaza el registro

  Scenario: Campos obligatorios vacíos
    Given el Administrador está registrando un horario
    When deja vacío un campo obligatorio y guarda
    Then el sistema indica los campos faltantes
    And no registra el horario

  Scenario: Editar un horario sin solapamiento
    Given existe un horario sin citas asociadas
    When el Administrador modifica sus horas sin generar solapamiento y guarda
    Then los cambios se guardan
    And las franjas se regeneran

  Scenario: Editar un horario generando solapamiento
    Given un médico tiene dos horarios el mismo día
    When el Administrador modifica uno de modo que se cruce con el otro
    Then el sistema rechaza el cambio
    And conserva el horario anterior

  Scenario: Solo hay franjas dentro del horario
    Given un médico atiende el lunes de 08:00 a 12:00
    When se consulta su disponibilidad del lunes
    Then no existe ninguna franja fuera de ese rango

  Scenario: Solo el Administrador gestiona horarios
    Given un usuario autenticado con rol distinto de Administrador
    When intenta abrir la gestión de horarios
    Then el sistema deniega el acceso
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Si los "días" son días de la semana recurrentes, fechas específicas o ambos | Pendiente de definición |
| Vigencia del horario (fecha de inicio y de fin) | Pendiente de definición |
| Si la duración de franja se define por horario, por médico o es un valor general | Pendiente de definición |
| Qué ocurre con las citas Confirmadas al modificar o desactivar un horario con citas asociadas | Pendiente de definición |
| Si los horarios pueden desactivarse o solo editarse (BR-008 menciona usuarios y catálogos) | Pendiente de definición |
| Feriados, vacaciones y ausencias del médico | Pendiente de definición |
| Duración mínima y máxima permitida para una franja; si se admiten horarios que cruzan la medianoche | Pendiente de definición |
