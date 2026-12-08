# HU-021 — Reporte de citas

> **Como** Administrador o usuario de Contabilidad,
> **quiero** generar un reporte de citas filtrado por rango de fechas, centro, médico, especialidad y estado,
> **para** conocer la actividad de los centros médicos con cantidades y listados confiables, sin acceder a información clínica.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-021 |
| Título | Reporte de citas |
| Módulo | Reportes |
| Actor principal | Administrador y Contabilidad **[P]** |
| Prioridad | Media **[P]** (FR-021) |
| Estimación | 5 Story Points — *Justificación:* consulta agregada con cinco filtros combinables, conteos por categoría que deben coincidir con las citas registradas, listado sin datos clínicos y restricción de acceso por rol; la mayor dificultad es definir y mantener coherentes las categorías de conteo. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-021 · F-13 → O-05 → P-05 · BR-012, BR-013, BR-011 · NFR-002 · A-05.

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actores | Administrador, Contabilidad | [P] |
| Necesidad | Consultar reportes de citas | [P] |
| Valor | Contar con información organizada para el seguimiento de la atención (P-05, O-05) | [P] |
| Módulo | Reportes (F-13) | [P] |
| Filtros de entrada | Rango de fechas, centro, médico, especialidad y estado | [P] |
| Salidas | Cantidad y listado de citas programadas, atendidas, canceladas, no asistidas y pendientes | [P] |
| El reporte no incluye datos clínicos | Sí | [P] (BR-013) |
| Solo el Administrador y Contabilidad consultan y exportan reportes | Sí | [P] (BR-012) |
| Las cantidades coinciden con las citas registradas | Sí | [P] (aceptación) |
| Los reportes cubren datos del último año | Las citas de más de 1 año están archivadas | [I] (A-05, FR-025) |
| Estados reales de la cita | Confirmada, Atendida, Cancelada, No asistió, Reprogramada | [PR] |
| Correspondencia entre las categorías del reporte y los estados: Atendidas = Atendida; Canceladas = Cancelada; No asistidas = No asistió | Equivalencia directa | [I] |
| Qué cuentan exactamente "programadas" y "pendientes" (no son estados del sistema) | No definido | [PEND] |
| Cómo se cuenta el estado Reprogramada, que no figura entre las categorías | No definido | [PEND] |
| Cómo se trata una cita Confirmada cuya hora ya pasó sin marcarse | No definido (mismo vacío que HU-019 y HU-020) | [PEND] |
| Si el listado incluye el nombre del paciente (Contabilidad) | BR-013 solo prohíbe información clínica | [PEND] |
| Si el reporte se genera con la fecha de la cita o de su registro | No definido | [PEND] |
| Si se permite exportar desde esta pantalla | La exportación se define en FR-023 | [I] (HU-023) |

---

## 3. Precondiciones

- El usuario tiene sesión iniciada (HU-001) con rol Administrador o Contabilidad (HU-002, BR-012).
- Existen citas registradas en el período consultado (HU-011, HU-012) para obtener resultados.

---

## 4. Reglas de negocio

### RN-01 — Acceso restringido (BR-012)
Solo el Administrador y Contabilidad consultan reportes. Los demás roles no tienen acceso.

### RN-02 — Sin información clínica (BR-013, BR-011)
Los reportes y listados incluyen solo cifras y listados sin información clínica, tanto para Contabilidad como para el Administrador.

### RN-03 — Cantidades coherentes
Las cantidades del reporte coinciden con las citas registradas que cumplen los filtros (FR-021).

### RN-04 — Solo datos del último año (A-05, BR-008)
Los reportes cubren las citas del último año; las citas archivadas no se incluyen.

### RN-05 — Solo lectura
El reporte no modifica citas ni ningún otro dato.

---

## 5. Descripción funcional

1. **Qué hace:** genera un reporte con la cantidad y el listado de citas que cumplen los filtros, agrupadas por estado: programadas, atendidas, canceladas, no asistidas y pendientes.
2. **Datos que introduce:** rango de fechas, y opcionalmente centro, médico, especialidad y estado.
3. **Datos que consulta:** las citas registradas del último año, con sus datos no clínicos (fecha, hora, centro, médico, especialidad, estado y, según se defina, paciente).
4. **Validaciones:**
   - Sesión iniciada con rol Administrador o Contabilidad.
   - Rango de fechas completo y válido: la fecha inicial no es posterior a la final **[I]**.
   - Los filtros opcionales corresponden a elementos existentes.
5. **Resultado exitoso:** se muestran las cantidades por categoría y el listado de citas correspondiente, sin información clínica. Desde el reporte se puede exportar (HU-023).
6. **Resultado cuando no hay citas:** se muestra un reporte vacío, con cantidades en cero **[I]** (CU-06: "Sin datos: reporte vacío").
7. **Información que se actualiza:** ninguna. Es una consulta de solo lectura.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El usuario debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al Administrador y a Contabilidad, y excluye la información clínica. |
| HU-006, HU-007, HU-008 | Proveen los filtros de centro, especialidad y médico. |
| HU-011, HU-012, HU-013, HU-014, HU-018, HU-019 | Generan las citas y los estados que se cuentan. |
| HU-022 Reporte de pacientes atendidos (relacionada) | Comparte reglas de acceso, de contenido y de período. |
| HU-023 Exportar reportes (dependiente) | Exporta el reporte que se genera aquí. |
| HU-025 Archivar registros vencidos (relacionada) | Define cuándo las citas salen de los reportes. |

---

## 7. Criterios de aceptación

### CA-01 — Reporte por rango de fechas
**Dado que** existen citas registradas en un rango de fechas
**Cuando** el usuario genera el reporte para ese rango
**Entonces** las cantidades coinciden con las citas registradas en ese rango.

### CA-02 — Cantidades por estado
**Dado que** el rango contiene citas Atendidas, Canceladas y No asistió
**Cuando** se genera el reporte
**Entonces** la cantidad de cada categoría coincide con la cantidad de citas en ese estado.

### CA-03 — Listado de citas
**Dado que** se generó un reporte con resultados
**Cuando** el usuario revisa el listado
**Entonces** muestra las citas que componen las cantidades, con sus datos no clínicos.

### CA-04 — Filtro por centro
**Dado que** existen citas de varios centros
**Cuando** el usuario filtra por un centro
**Entonces** el reporte incluye solo las citas de ese centro.

### CA-05 — Filtro por médico
**Dado que** existen citas de varios médicos
**Cuando** el usuario filtra por un médico
**Entonces** el reporte incluye solo las citas de ese médico.

### CA-06 — Filtro por especialidad
**Dado que** existen citas de varias especialidades
**Cuando** el usuario filtra por una especialidad
**Entonces** el reporte incluye solo las citas de esa especialidad.

### CA-07 — Filtro por estado
**Dado que** existen citas en distintos estados
**Cuando** el usuario filtra por un estado
**Entonces** el reporte incluye solo las citas en ese estado.

### CA-08 — Filtros combinados
**Dado que** el usuario aplica varios filtros a la vez
**Cuando** se genera el reporte
**Entonces** las cantidades y el listado cumplen todos los filtros.

### CA-09 — Sin información clínica
**Dado que** hay citas Atendidas con información clínica registrada
**Cuando** el Administrador o Contabilidad genera el reporte
**Entonces** no aparece diagnóstico, receta, indicaciones, exámenes ni indicador de próxima visita (BR-013).

### CA-10 — Rango sin citas
**Dado que** no hay citas en el rango elegido
**Cuando** se genera el reporte
**Entonces** el sistema muestra un reporte vacío con cantidades en cero.

### CA-11 — Rango inválido
**Dado que** la fecha inicial es posterior a la final
**Cuando** el usuario intenta generar el reporte
**Entonces** el sistema indica que el rango no es válido y no genera el reporte.

### CA-12 — Citas archivadas no incluidas
**Dado que** hay citas con más de 1 año
**Cuando** se genera un reporte que abarca esas fechas
**Entonces** esas citas no se incluyen.

### CA-13 — Rol no autorizado
**Dado que** un usuario con rol Paciente, Personal administrativo o Médico está autenticado
**Cuando** intenta abrir los reportes
**Entonces** el sistema deniega el acceso (BR-012).

### CA-14 — Tiempo de respuesta
**Dado que** hay uso normal del sistema
**Cuando** se genera un reporte
**Entonces** el sistema responde en un máximo de 3 segundos (NFR-002).

---

## 8. Caso exitoso

**Escenario:** Contabilidad revisa la actividad de un mes.

| Paso | Detalle |
|---|---|
| Entrada | Un usuario de Contabilidad abre "Reporte de citas", indica el rango del 01/11/2026 al 30/11/2026 y filtra por el centro "Centro Sur". |
| Validación | El sistema verifica el rol, que el rango sea válido y que el centro exista. |
| Procesamiento | Recupera las citas del Centro Sur en ese rango y cuenta cuántas hay por categoría, sin incluir información clínica. |
| Resultado | Ve las cantidades por categoría (por ejemplo, atendidas, canceladas y no asistidas) y el listado de citas que las componen. Puede exportar el reporte (HU-023). |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Rango de fechas incompleto | Generar | Mensaje de campos faltantes | Ningún dato |
| E-02 | Fecha inicial posterior a la final | Generar | Mensaje de rango no válido | Ningún dato |
| E-03 | Sin citas en el rango | Generar | Reporte vacío con cantidades en cero | Ningún dato |
| E-04 | Rol sin permiso | Abrir reportes | Acceso denegado | Ningún dato |
| E-05 | Sin sesión | Abrir reportes | Redirección al inicio de sesión | Ningún dato |
| E-06 | Intento de ver información clínica desde el listado | Consultar detalle | No se muestra información clínica | Información clínica |

---

## 10. Integridad / No modificación

Esta HU es de solo lectura; ningún reporte, exitoso o fallido:

- Crea, modifica, cancela ni elimina citas ni cualquier otro dato.
- Expone información clínica.
- Incluye citas archivadas (más de 1 año).

Las cantidades deben ser consistentes con el listado: la suma de las categorías y el número de filas del listado deben coincidir para los mismos filtros.

---

## 11. Gherkin / BDD

```gherkin
Feature: Reporte de citas

  Scenario: Reporte por rango de fechas
    Given existen citas registradas en un rango de fechas
    When el usuario genera el reporte para ese rango
    Then las cantidades coinciden con las citas registradas en ese rango

  Scenario: Cantidades por estado
    Given el rango contiene citas Atendidas, Canceladas y No asistió
    When se genera el reporte
    Then la cantidad de cada categoría coincide con las citas en ese estado

  Scenario: El listado muestra las citas del reporte
    Given se generó un reporte con resultados
    When el usuario revisa el listado
    Then muestra las citas que componen las cantidades

  Scenario: Filtro por centro
    Given existen citas de varios centros
    When el usuario filtra por un centro
    Then el reporte incluye solo las citas de ese centro

  Scenario: Filtro por médico
    Given existen citas de varios médicos
    When el usuario filtra por un médico
    Then el reporte incluye solo las citas de ese médico

  Scenario: Filtro por especialidad
    Given existen citas de varias especialidades
    When el usuario filtra por una especialidad
    Then el reporte incluye solo las citas de esa especialidad

  Scenario: Filtro por estado
    Given existen citas en distintos estados
    When el usuario filtra por un estado
    Then el reporte incluye solo las citas en ese estado

  Scenario: Filtros combinados
    Given el usuario aplica varios filtros a la vez
    When se genera el reporte
    Then las cantidades y el listado cumplen todos los filtros

  Scenario: El reporte no incluye información clínica
    Given hay citas Atendidas con información clínica registrada
    When el Administrador o Contabilidad genera el reporte
    Then no aparece información clínica

  Scenario: Rango sin citas
    Given no hay citas en el rango elegido
    When se genera el reporte
    Then el sistema muestra un reporte vacío con cantidades en cero

  Scenario: Rango inválido
    Given la fecha inicial es posterior a la final
    When el usuario intenta generar el reporte
    Then el sistema indica que el rango no es válido

  Scenario: Roles sin acceso
    Given un usuario con rol Paciente, Personal administrativo o Médico
    When intenta abrir los reportes
    Then el sistema deniega el acceso
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Qué cuentan exactamente las categorías "programadas" y "pendientes", que no son estados del sistema (por ejemplo, ¿programadas = Confirmadas futuras? ¿pendientes = Confirmadas vencidas sin marcar?) | Pendiente de definición |
| Cómo se cuenta el estado Reprogramada, que no figura en las categorías del reporte | Pendiente de definición |
| Cómo se trata una cita Confirmada cuya hora ya pasó sin marcarse como Atendida o No asistió | Pendiente de definición (mismo vacío que HU-019 y HU-020) |
| Si el listado incluye el nombre del paciente en el reporte de Contabilidad (BR-013 solo prohíbe información clínica) | Pendiente de definición |
| Si el rango de fechas se aplica a la fecha de la cita o a la de registro | Pendiente de definición (se asume la fecha de la cita) |
| Longitud máxima del rango y si es obligatorio indicarlo | Pendiente de definición |
| Si se muestran totales generales además de por categoría, o desglose por centro, médico o especialidad | Pendiente de definición |
| Cómo se presenta el reporte (tabla, gráficos) | Pendiente de definición (etapa de diseño, SRS 5.1) |
