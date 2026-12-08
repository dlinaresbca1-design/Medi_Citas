# HU-010 — Consultar disponibilidad

> **Como** paciente o miembro del Personal administrativo,
> **quiero** consultar las franjas libres de un médico según centro, especialidad y fecha,
> **para** elegir un horario realmente disponible y reservar una cita rápidamente, sin llamadas ni consultas manuales.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-010 |
| Título | Consultar disponibilidad |
| Módulo | Catálogos y disponibilidad |
| Actor principal | Paciente y Personal administrativo **[P]** |
| Prioridad | Alta **[P]** (FR-010) |
| Estimación | 3 Story Points — *Justificación:* consulta de solo lectura con 4 filtros encadenados y cálculo de franjas libres (excluyendo ocupadas y pasadas); la complejidad está en la consistencia con reservas y cancelaciones. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-010 · F-07, F-08 → O-03 → P-03 · BR-002, BR-009 · NFR-001, NFR-002 · CU-01 y CU-02 (paso previo a reservar).

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Paciente, Personal administrativo | [P] |
| Necesidad | Conocer la disponibilidad de los médicos | [P] |
| Valor | Resolver la dificultad del paciente para conocer disponibilidad (P-03) y reservar en máximo 5 minutos (O-03) | [P] |
| Módulo | Catálogos y disponibilidad (F-07) | [P] |
| Filtros de entrada | Centro, especialidad, médico y fecha | [P] |
| Resultado | Lista solo franjas libres futuras | [P] |
| Una franja ya reservada no aparece como libre | Sí | [P] (aceptación y BR-002) |
| No se ofrecen franjas pasadas ni fuera del horario de atención | Sí | [I] (BR-009) |
| Solo se muestran centros, especialidades y médicos activos | Coherente con HU-006, HU-007 y HU-008 | [I] |
| Una franja de una cita cancelada o reprogramada vuelve a ser libre | FR-013 libera la franja al cancelar; FR-014 cambia la original a Reprogramada | [P] / [I] |
| Filtros en cascada (centro → especialidad → médico → fecha) | Facilita elegir | [I] |
| La consulta exige sesión iniciada | Coherente con FR-011 (paciente autenticado) y HU-002 | [I] |
| La consulta no modifica datos | Operación de solo lectura | [I] |
| Si el filtro de médico es opcional (ver todos los médicos de una especialidad) | No definido | [PEND] |
| Si se consulta una fecha o un rango de fechas | FR-010 indica "fecha" | [PEND] (se asume una fecha) |
| Anticipación máxima y mínima para reservar (por ejemplo, ¿se ofrece una franja que empieza en 10 minutos?) | No definida (BR-003 solo regula cancelar o reprogramar) | [PEND] |
| Si se avisa al paciente que ya tiene una cita ese día (BR-001) al consultar | No definido (BR-001 se valida al reservar) | [PEND] |

---

## 3. Precondiciones

- El usuario (Paciente o Personal administrativo) tiene sesión iniciada (HU-001) y su rol permite esta consulta (HU-002).
- Existen centros, especialidades, médicos y horarios activos (HU-006, HU-007, HU-008, HU-009).

---

## 4. Reglas de negocio

### RN-01 — Solo franjas libres (BR-002)
No puede existir más de una cita activa para el mismo médico, fecha y hora; por eso, una franja ocupada por una cita Confirmada no se muestra como libre.

### RN-02 — Solo franjas futuras (BR-009)
No se pueden reservar citas en fechas u horas pasadas ni fuera del horario de atención del médico; por eso no se muestran franjas pasadas ni fuera de horario.

### RN-03 — Franjas liberadas
Al cancelar una cita, su franja queda libre (FR-013) y vuelve a mostrarse como disponible. Una cita reprogramada libera su franja original **[I]**.

### RN-04 — Alcance de los roles
Solo el Paciente y el Personal administrativo consultan la disponibilidad (HU-002, matriz de acceso).

### RN-05 — Solo elementos activos
Se ofrecen únicamente centros, especialidades y médicos activos **[I]**.

---

## 5. Descripción funcional

1. **Qué hace:** muestra las franjas libres futuras de los médicos que cumplen los filtros indicados.
2. **Datos que introduce:** centro, especialidad, médico y fecha.
3. **Datos que consulta:** franjas generadas por los horarios (HU-009) y citas Confirmadas existentes.
4. **Validaciones:**
   - Se requiere fecha, y centro, especialidad y médico según el flujo **[I]**.
   - La fecha no puede ser pasada **[I]**.
   - Las opciones de cada filtro se limitan a elementos activos y coherentes entre sí (por ejemplo, médicos del centro y la especialidad elegidos).
5. **Resultado exitoso:** se listan las franjas libres futuras con médico, centro, fecha y hora, desde las cuales se puede iniciar la reserva (HU-011, HU-012).
6. **Resultado cuando no hay franjas:** se informa que no hay disponibilidad para esos filtros **[I]**.
7. **Información que se actualiza:** ninguna. Es una consulta de solo lectura.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El usuario debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la consulta a Paciente y Personal administrativo. |
| HU-006 Gestionar centros médicos | Provee el filtro de centro. |
| HU-007 Gestionar especialidades | Provee el filtro de especialidad. |
| HU-008 Gestionar médicos | Provee el filtro de médico. |
| HU-009 Gestionar horarios de atención | Genera las franjas que se consultan. |
| HU-011, HU-012, HU-014 (dependientes) | Parten de la selección de una franja libre. |
| HU-013 Cancelar cita (relacionada) | Libera franjas que vuelven a mostrarse. |

---

## 7. Criterios de aceptación

### CA-01 — Consulta exitosa
**Dado que** existe un médico activo con horario definido para una fecha futura
**Cuando** el usuario elige centro, especialidad, médico y esa fecha
**Entonces** el sistema lista sus franjas libres de ese día.

### CA-02 — Franja reservada no aparece libre
**Dado que** una franja tiene una cita Confirmada
**Cuando** se consulta la disponibilidad de ese médico y fecha
**Entonces** esa franja no aparece como libre.

### CA-03 — Franja liberada por cancelación
**Dado que** una cita Confirmada fue cancelada
**Cuando** se consulta la disponibilidad de ese médico y fecha
**Entonces** su franja vuelve a aparecer como libre.

### CA-04 — Sin franjas pasadas
**Dado que** es la fecha actual y algunas franjas ya pasaron
**Cuando** se consulta la disponibilidad de hoy
**Entonces** solo se muestran las franjas futuras.

### CA-05 — Fecha pasada
**Dado que** el usuario elige una fecha anterior a hoy
**Cuando** consulta la disponibilidad
**Entonces** el sistema no muestra franjas e indica que la fecha no es válida.

### CA-06 — Sin horario ese día
**Dado que** el médico no atiende en la fecha elegida
**Cuando** se consulta su disponibilidad
**Entonces** el sistema informa que no hay franjas disponibles.

### CA-07 — Médico o centro inactivos
**Dado que** un médico, una especialidad o un centro está desactivado
**Cuando** se consulta la disponibilidad
**Entonces** no se ofrece para nuevas reservas.

### CA-08 — Filtros coherentes
**Dado que** el usuario eligió un centro y una especialidad
**Cuando** elige el médico
**Entonces** solo se ofrecen médicos de ese centro y de esa especialidad.

### CA-09 — Acceso por rol
**Dado que** un usuario con rol Médico, Administrador o Contabilidad está autenticado
**Cuando** intenta consultar la disponibilidad por esta función
**Entonces** el sistema deniega el acceso (HU-002).

### CA-10 — Tiempo de respuesta
**Dado que** hay uso normal del sistema
**Cuando** se consulta la disponibilidad
**Entonces** el sistema responde en un máximo de 3 segundos (NFR-002).

---

## 8. Caso exitoso

**Escenario:** una paciente busca pediatría en el Centro Sur.

| Paso | Detalle |
|---|---|
| Entrada | La paciente elige el centro "Centro Sur", la especialidad "Pediatría", el médico "Dr. López" y la fecha de mañana (lunes). |
| Validación | El sistema verifica que los elementos estén activos, que la fecha no sea pasada y que el médico atienda ese día. |
| Procesamiento | Calcula las franjas del horario del lunes (08:00 a 12:00, cada 30 minutos) y descarta las que tienen una cita Confirmada. |
| Resultado | Se muestran las franjas libres, por ejemplo 08:00, 08:30, 09:30, 10:00…; la de las 09:00 no aparece porque ya fue reservada. La paciente elige una para reservar (HU-011). |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Fecha anterior a hoy | Consultar | Mensaje de fecha no válida | Ningún dato |
| E-02 | Sin horario del médico en la fecha | Consultar | Mensaje de sin disponibilidad | Ningún dato |
| E-03 | Todas las franjas están ocupadas o pasadas | Consultar | Mensaje de sin disponibilidad | Ningún dato |
| E-04 | Falta algún filtro obligatorio | Consultar | Mensaje solicitando completar los filtros | Ningún dato |
| E-05 | Rol sin permiso | Abrir la consulta | Acceso denegado | Ningún dato |
| E-06 | Sin sesión | Abrir la consulta | Redirección al inicio de sesión | Ningún dato |

---

## 10. Integridad / No modificación

Esta HU es de solo lectura; ninguna consulta, exitosa o fallida:

- Crea, modifica o bloquea franjas ni citas.
- Reserva una franja por el solo hecho de mostrarla.

Una franja mostrada como libre puede ser tomada por otra persona antes de confirmar; la reserva debe revalidar la disponibilidad en el momento de confirmar (HU-011, BR-002 y NFR-008).

---

## 11. Gherkin / BDD

```gherkin
Feature: Consultar disponibilidad

  Scenario: Consulta exitosa de franjas libres
    Given existe un médico activo con horario definido para una fecha futura
    When el usuario elige centro, especialidad, médico y esa fecha
    Then el sistema lista las franjas libres de ese día

  Scenario: Una franja reservada no aparece como libre
    Given una franja tiene una cita Confirmada
    When se consulta la disponibilidad de ese médico y fecha
    Then esa franja no aparece como libre

  Scenario: Una franja liberada por cancelación vuelve a mostrarse
    Given una cita Confirmada fue cancelada
    When se consulta la disponibilidad de ese médico y fecha
    Then su franja aparece como libre

  Scenario: No se muestran franjas pasadas
    Given es la fecha actual y algunas franjas ya pasaron
    When se consulta la disponibilidad de hoy
    Then solo se muestran franjas futuras

  Scenario: Fecha pasada
    Given el usuario elige una fecha anterior a hoy
    When consulta la disponibilidad
    Then el sistema no muestra franjas
    And indica que la fecha no es válida

  Scenario: El médico no atiende ese día
    Given el médico no tiene horario en la fecha elegida
    When se consulta su disponibilidad
    Then el sistema informa que no hay franjas disponibles

  Scenario: Elementos inactivos no se ofrecen
    Given un médico, una especialidad o un centro está desactivado
    When se consulta la disponibilidad
    Then no se ofrece para nuevas reservas

  Scenario: Filtros coherentes entre sí
    Given el usuario eligió un centro y una especialidad
    When elige el médico
    Then solo se ofrecen médicos de ese centro y de esa especialidad

  Scenario: Rol sin permiso
    Given un usuario autenticado con rol Médico, Administrador o Contabilidad
    When intenta consultar la disponibilidad por esta función
    Then el sistema deniega el acceso
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Si el filtro de médico es opcional (ver todos los médicos de una especialidad en un centro) | Pendiente de definición |
| Si se consulta una sola fecha o un rango de fechas | Pendiente de definición (se asume una fecha) |
| Anticipación mínima y máxima para reservar (franjas que empiezan en minutos; límite de días hacia adelante) | Pendiente de definición |
| Si se avisa al paciente que ya tiene una cita ese día (BR-001) durante la consulta | Pendiente de definición |
| Cómo se presenta el resultado (lista, calendario) | Pendiente de definición (etapa de diseño, SRS 5.1) |
| Si los centros se muestran siempre aunque solo haya uno activo | Pendiente de definición |
