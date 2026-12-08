# HU-016 — Buscar y consultar citas

> **Como** miembro del Personal administrativo o Administrador,
> **quiero** buscar citas por paciente, médico, centro, fecha y estado,
> **para** ubicar rápidamente una cita, atender solicitudes de pacientes (por ejemplo, cancelar o reprogramar) y tener una visión organizada de la actividad de los centros, sin revisar registros manuales.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-016 |
| Título | Buscar y consultar citas |
| Módulo | Citas |
| Actor principal | Personal administrativo y Administrador **[P]** |
| Prioridad | Media **[P]** (FR-016) |
| Estimación | 3 Story Points — *Justificación:* consulta de solo lectura con 5 filtros combinables, control de visibilidad (sin información clínica) y restricción de citas archivadas; sin cálculos ni integraciones. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-016 · F-10 → O-04 → P-04 · BR-006, BR-010, BR-011 · NFR-002 · A-05.

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Personal administrativo, Administrador | [P] |
| Necesidad | Buscar y consultar citas | [P] |
| Valor | Reducir la sobrecarga y el tiempo del personal al gestionar citas (P-04); mantener organizadas las agendas (O-04) | [P] |
| Módulo | Citas (F-10) | [P] |
| Filtros | Paciente, médico, centro, fecha y estado | [P] |
| Resultado | Se listan solo las citas que cumplen el filtro | [P] (aceptación) |
| El personal no accede a información clínica | Sí | [P] (BR-006) |
| La información clínica solo la ve el médico que atendió la cita; tampoco el Administrador | Sí | [P] (BR-011) |
| Estados filtrables | Confirmada, Atendida, Cancelada, No asistió, Reprogramada | [PR] |
| Solo se consultan citas del último año; las anteriores están archivadas | Sí | [P] / [I] (BR-008, A-05) |
| Los filtros son opcionales y se pueden combinar | FR-016 no lo detalla | [I] |
| Desde un resultado el personal puede iniciar la cancelación o reprogramación en nombre del paciente | HU-013 y HU-014 parten de esta búsqueda | [I] |
| Los datos de cada cita incluyen al paciente, además de fecha, hora, centro, médico, especialidad y estado | Necesario para ubicar la cita | [I] |
| Si el Administrador puede cancelar o reprogramar desde la búsqueda | El SRS solo asigna esas acciones a Paciente y Personal administrativo | [PEND] |
| Si el motivo de la consulta se muestra al personal y al Administrador | No es "información clínica" según el SRS, pero no se define su visibilidad | [PEND] |
| Cómo se busca al paciente (nombre, documento) | HU-005 usa nombre o documento; aquí no se detalla | [PEND] |
| Orden y paginación de resultados | No definidos | [PEND] |
| Si se permite exportar el listado | No definido (FR-023 exporta reportes) | [PEND] |

---

## 3. Precondiciones

- El usuario tiene sesión iniciada (HU-001) con rol Personal administrativo o Administrador (HU-002).
- Existen citas registradas (HU-011, HU-012) para obtener resultados.

---

## 4. Reglas de negocio

### RN-01 — Acceso por rol (BR-010)
Solo el Personal administrativo y el Administrador usan esta búsqueda. Los demás roles no tienen acceso (HU-002).

### RN-02 — Sin información clínica (BR-006, BR-011)
Los resultados nunca incluyen diagnóstico, receta, indicaciones, exámenes ni indicador de próxima visita, ni siquiera para el Administrador.

### RN-03 — Solo el último año (BR-008, A-05)
Las citas con más de 1 año salen de las consultas normales y no se muestran.

### RN-04 — Solo citas que cumplen el filtro
El listado contiene únicamente las citas que cumplen todos los filtros aplicados (FR-016).

### RN-05 — Búsqueda de solo lectura
La búsqueda no modifica citas; cualquier cambio se realiza en la función correspondiente (HU-013, HU-014).

---

## 5. Descripción funcional

1. **Qué hace:** permite buscar citas combinando filtros y consultar el detalle no clínico de cada una.
2. **Datos que introduce:** uno o varios filtros opcionales: paciente, médico, centro, fecha y estado.
3. **Datos que consulta:** citas registradas, con paciente, fecha, hora, centro, médico, especialidad y estado.
4. **Validaciones:**
   - Se requiere sesión iniciada con rol Personal administrativo o Administrador.
   - La fecha tiene formato válido (dd/mm/aaaa) **[I]**.
   - Se excluyen la información clínica y las citas archivadas.
5. **Resultado exitoso:** se listan las citas que cumplen los filtros. Desde una cita Confirmada, el Personal administrativo puede iniciar su cancelación o reprogramación en nombre del paciente (HU-013, HU-014).
6. **Resultado cuando no hay coincidencias:** se informa que no se encontraron citas con esos filtros **[I]**.
7. **Información que se actualiza:** ninguna. Es una consulta de solo lectura.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El usuario debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al Personal administrativo y al Administrador, y excluye la información clínica. |
| HU-011 Reservar cita y HU-012 Reservar cita asistida | Generan las citas que se consultan. |
| HU-005 Registrar y editar pacientes (relacionada) | Provee la búsqueda de pacientes que alimenta el filtro por paciente. |
| HU-006, HU-007, HU-008 (indirectas) | Proveen los datos de centro, especialidad y médico. |
| HU-013 Cancelar cita y HU-014 Reprogramar cita (dependientes) | Parten de esta búsqueda para localizar la cita. |
| HU-025 Archivar registros vencidos (relacionada) | Define cuándo las citas salen de esta consulta. |

---

## 7. Criterios de aceptación

### CA-01 — Filtro por fecha y centro
**Dado que** existen citas de distintas fechas y centros
**Cuando** el usuario filtra por una fecha y un centro
**Entonces** se listan solo las citas que cumplen ambos filtros.

### CA-02 — Filtro por paciente
**Dado que** un paciente tiene varias citas
**Cuando** el usuario filtra por ese paciente
**Entonces** se listan únicamente las citas de ese paciente.

### CA-03 — Filtro por médico
**Dado que** existen citas de varios médicos
**Cuando** el usuario filtra por un médico
**Entonces** se listan únicamente las citas de ese médico.

### CA-04 — Filtro por estado
**Dado que** existen citas en distintos estados
**Cuando** el usuario filtra por el estado "Cancelada"
**Entonces** se listan solo las citas Canceladas.

### CA-05 — Filtros combinados
**Dado que** el usuario aplica varios filtros a la vez
**Cuando** consulta
**Entonces** se listan solo las citas que cumplen todos los filtros.

### CA-06 — Sin filtros
**Dado que** el usuario no aplica ningún filtro
**Cuando** consulta
**Entonces** el sistema lista las citas del último año o solicita al menos un filtro, según se defina.

### CA-07 — Sin coincidencias
**Dado que** ninguna cita cumple los filtros
**Cuando** el usuario consulta
**Entonces** el sistema informa que no se encontraron citas.

### CA-08 — Datos mostrados
**Dado que** hay resultados
**Cuando** el usuario revisa el listado
**Entonces** cada cita muestra paciente, fecha, hora, centro, médico, especialidad y estado.

### CA-09 — Sin información clínica
**Dado que** una cita Atendida tiene información clínica registrada
**Cuando** el Personal administrativo o el Administrador la consulta
**Entonces** no ve diagnóstico, receta, indicaciones ni exámenes (BR-006, BR-011).

### CA-10 — Citas archivadas no se muestran
**Dado que** una cita tiene más de 1 año
**Cuando** se consulta con cualquier filtro
**Entonces** no aparece en los resultados.

### CA-11 — Acceso a cancelar o reprogramar
**Dado que** el Personal administrativo ve una cita Confirmada en los resultados
**Cuando** la selecciona
**Entonces** puede iniciar su cancelación o reprogramación en nombre del paciente.

### CA-12 — Rol no autorizado
**Dado que** un usuario con rol Paciente, Médico o Contabilidad está autenticado
**Cuando** intenta abrir la búsqueda de citas
**Entonces** el sistema deniega el acceso (HU-002).

### CA-13 — Tiempo de respuesta
**Dado que** hay uso normal del sistema
**Cuando** el usuario realiza una búsqueda
**Entonces** el sistema responde en un máximo de 3 segundos (NFR-002).

---

## 8. Caso exitoso

**Escenario:** una paciente llama para cancelar su cita y el personal la ubica.

| Paso | Detalle |
|---|---|
| Entrada | El Personal administrativo abre "Buscar citas", filtra por paciente "María Rojas" y estado "Confirmada". |
| Validación | El sistema verifica la sesión y el rol, y que la búsqueda excluya información clínica y citas con más de 1 año. |
| Procesamiento | Recupera las citas de María Rojas en estado Confirmada. |
| Resultado | Se muestra su cita del lunes 08/12/2026 09:30, Centro Sur, Dr. López, Pediatría, Confirmada. El personal la selecciona para cancelarla en su nombre (HU-013). |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Ninguna cita cumple los filtros | Buscar | Mensaje de sin resultados | Ningún dato |
| E-02 | Fecha con formato inválido | Buscar | Mensaje de fecha no válida | Ningún dato |
| E-03 | Rol sin permiso | Abrir la búsqueda | Acceso denegado | Ningún dato |
| E-04 | Sin sesión | Abrir la búsqueda | Redirección al inicio de sesión | Ningún dato |
| E-05 | Intento de ver información clínica desde el detalle | Consultar detalle | Se muestra solo la parte no clínica | Información clínica |

---

## 10. Integridad / No modificación

Esta HU es de solo lectura; ninguna búsqueda, exitosa o fallida:

- Crea, modifica, cancela, reprograma ni elimina citas.
- Expone información clínica.
- Muestra citas archivadas (más de 1 año).

---

## 11. Gherkin / BDD

```gherkin
Feature: Buscar y consultar citas

  Scenario: Filtrar por fecha y centro
    Given existen citas de distintas fechas y centros
    When el usuario filtra por una fecha y un centro
    Then se listan solo las citas que cumplen ambos filtros

  Scenario: Filtrar por paciente
    Given un paciente tiene varias citas
    When el usuario filtra por ese paciente
    Then se listan únicamente las citas de ese paciente

  Scenario: Filtrar por médico
    Given existen citas de varios médicos
    When el usuario filtra por un médico
    Then se listan únicamente las citas de ese médico

  Scenario: Filtrar por estado
    Given existen citas en distintos estados
    When el usuario filtra por el estado "Cancelada"
    Then se listan solo las citas Canceladas

  Scenario: Filtros combinados
    Given el usuario aplica varios filtros a la vez
    When consulta
    Then se listan solo las citas que cumplen todos los filtros

  Scenario: Búsqueda sin coincidencias
    Given ninguna cita cumple los filtros
    When el usuario consulta
    Then el sistema informa que no se encontraron citas

  Scenario: No se muestra información clínica
    Given una cita Atendida tiene información clínica registrada
    When el Personal administrativo o el Administrador la consulta
    Then no ve diagnóstico, receta, indicaciones ni exámenes

  Scenario: Las citas archivadas no se muestran
    Given una cita tiene más de 1 año
    When se consulta con cualquier filtro
    Then no aparece en los resultados

  Scenario: Acceso a cancelar o reprogramar desde los resultados
    Given el Personal administrativo ve una cita Confirmada en los resultados
    When la selecciona
    Then puede iniciar su cancelación o reprogramación en nombre del paciente

  Scenario: Rol no autorizado
    Given un usuario con rol Paciente, Médico o Contabilidad
    When intenta abrir la búsqueda de citas
    Then el sistema deniega el acceso
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Si el Administrador, además de consultar, puede cancelar o reprogramar desde los resultados (el SRS solo asigna esas acciones a Paciente y Personal administrativo) | Pendiente de definición |
| Si el motivo de la consulta se muestra al Personal administrativo y al Administrador (no es información clínica según el SRS, pero su visibilidad no está definida) | Pendiente de definición |
| Comportamiento sin filtros: listar todo el último año o exigir al menos un filtro | Pendiente de definición |
| Cómo se selecciona el paciente en el filtro (nombre, documento) y si la coincidencia es parcial | Pendiente de definición |
| Orden y paginación de los resultados | Pendiente de definición |
| Si se permite exportar el listado (FR-023 solo exporta reportes) | Pendiente de definición |
| Cómo se presenta el resultado (lista, calendario) | Pendiente de definición (etapa de diseño, SRS 5.1) |
