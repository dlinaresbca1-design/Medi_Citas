# HU-022 — Reporte de pacientes atendidos

> **Como** Administrador o usuario de Contabilidad,
> **quiero** ver cuántos pacientes fueron atendidos por día, semana o mes, por centro y en total,
> **para** conocer el volumen de atención de los centros médicos con cifras confiables, sin acceder a información clínica.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-022 |
| Título | Reporte de pacientes atendidos |
| Módulo | Reportes |
| Actor principal | Administrador y Contabilidad **[P]** |
| Prioridad | Media **[P]** (FR-022) |
| Estimación | 3 Story Points — *Justificación:* consulta agregada con un único filtro de período y un conteo de pacientes distintos por centro y en total; la dificultad está en el conteo sin duplicados y en la definición de semana y mes. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-022 · F-13 → O-05 → P-05 · BR-012, BR-013, BR-011 · NFR-002 · A-02, A-05.

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actores | Administrador, Contabilidad | [P] |
| Necesidad | Conocer la cantidad de pacientes atendidos en un período | [P] |
| Valor | Contar con información organizada para el seguimiento de la atención (P-05, O-05) | [P] |
| Módulo | Reportes (F-13) | [P] |
| Entradas | Período: día, semana o mes | [P] |
| Salidas | Cantidad de pacientes atendidos en el período, por centro y en total | [P] |
| Paciente atendido | Paciente con una cita en estado Atendida | [P] |
| Criterio de fecha | Fecha de atención | [P] |
| Se cuentan pacientes distintos, no citas: 12 citas Atendidas de 11 pacientes distintos dan 11 | Sí | [P] (aceptación) |
| El reporte no incluye datos clínicos | Sí | [P] (BR-013) |
| Solo el Administrador y Contabilidad consultan y exportan reportes | Sí | [P] (BR-012) |
| Los reportes cubren datos del último año | Sí | [I] (A-05) |
| "Fecha de atención" corresponde a la fecha de la cita Atendida | Interpretación más directa | [I] / [PEND] |
| Zona horaria America/La_Paz para delimitar días, semanas y meses | Sí | [I] (A-02) |
| Diferencia entre el alcance del SRS ("pacientes que solicitaron atención") y FR-022 ("pacientes atendidos") | El alcance 1.2 habla de pacientes que solicitaron atención; FR-022 cuenta citas Atendidas | [PEND] |
| Cuál es el primer día de la semana | No definido | [PEND] |
| Si un paciente atendido en dos centros del mismo período se cuenta en cada centro y una sola vez en el total | No definido | [PEND] |
| Si un paciente con atenciones en días distintos de la misma semana o mes se cuenta una sola vez en ese período | Coherente con contar pacientes distintos; no se confirma | [PEND] |
| Si el reporte lista a los pacientes o solo muestra cantidades | FR-022 solo define cantidades | [PEND] |
| Desglose adicional por médico o especialidad | No definido | [PEND] |

---

## 3. Precondiciones

- El usuario tiene sesión iniciada (HU-001) con rol Administrador o Contabilidad (HU-002, BR-012).
- Existen citas Atendidas en el período consultado (HU-018) para obtener resultados distintos de cero.

---

## 4. Reglas de negocio

### RN-01 — Acceso restringido (BR-012)
Solo el Administrador y Contabilidad consultan reportes. Los demás roles no tienen acceso.

### RN-02 — Sin información clínica (BR-013, BR-011)
El reporte incluye solo cifras sin información clínica, tanto para Contabilidad como para el Administrador.

### RN-03 — Paciente atendido
Un paciente se cuenta como atendido cuando tiene al menos una cita en estado Atendida en el período (FR-022).

### RN-04 — Pacientes distintos
Se cuentan pacientes distintos, no citas: un paciente con varias citas Atendidas en el mismo período cuenta una sola vez.

### RN-05 — Criterio de fecha
El período se determina por la fecha de atención (FR-022), en la zona horaria America/La_Paz **[I]**.

### RN-06 — Cifras por centro y en total
El reporte muestra la cantidad por centro y en total (FR-022).

### RN-07 — Solo datos del último año (A-05, BR-008)
Las citas archivadas (más de 1 año) no se incluyen.

---

## 5. Descripción funcional

1. **Qué hace:** calcula y muestra cuántos pacientes distintos fueron atendidos en el período elegido, por centro y en total.
2. **Datos que introduce:** tipo de período (día, semana o mes) y el período concreto (la fecha, semana o mes a consultar).
3. **Datos que consulta:** citas en estado Atendida cuya fecha de atención cae en el período.
4. **Validaciones:**
   - Sesión iniciada con rol Administrador o Contabilidad.
   - Tipo de período y período concreto indicados, con fecha válida.
   - El período dentro del último año **[I]**.
5. **Resultado exitoso:** se muestra la cantidad de pacientes atendidos por centro y la cantidad total. Desde el reporte se puede exportar (HU-023).
6. **Resultado cuando no hay atenciones:** se muestra el reporte con cantidades en cero **[I]**.
7. **Información que se actualiza:** ninguna. Es una consulta de solo lectura.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El usuario debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al Administrador y a Contabilidad, y excluye la información clínica. |
| HU-006 Gestionar centros médicos | Provee los centros por los que se desglosa. |
| HU-018 Registrar atención médica | Genera las citas en estado Atendida que se cuentan. |
| HU-021 Reporte de citas (relacionada) | Comparte reglas de acceso, de contenido y de período. |
| HU-023 Exportar reportes (dependiente) | Exporta el reporte que se genera aquí. |
| HU-025 Archivar registros vencidos (relacionada) | Define cuándo las citas salen de los reportes. |

---

## 7. Criterios de aceptación

### CA-01 — Pacientes distintos en un día
**Dado que** un día tiene 12 citas Atendidas de 11 pacientes distintos
**Cuando** se genera el reporte diario
**Entonces** muestra 11 pacientes.

### CA-02 — Reporte por semana
**Dado que** existen citas Atendidas durante una semana
**Cuando** se genera el reporte semanal
**Entonces** muestra los pacientes distintos atendidos en esa semana.

### CA-03 — Reporte por mes
**Dado que** existen citas Atendidas durante un mes
**Cuando** se genera el reporte mensual
**Entonces** muestra los pacientes distintos atendidos en ese mes.

### CA-04 — Un paciente con varias atenciones en el período
**Dado que** un paciente tuvo dos citas Atendidas en días distintos de la misma semana
**Cuando** se genera el reporte semanal
**Entonces** ese paciente se cuenta una sola vez.

### CA-05 — Desglose por centro y total
**Dado que** hay pacientes atendidos en distintos centros
**Cuando** se genera el reporte
**Entonces** muestra la cantidad por centro y la cantidad total.

### CA-06 — Solo citas Atendidas
**Dado que** el período tiene citas Confirmadas, Canceladas, No asistió y Reprogramadas
**Cuando** se genera el reporte
**Entonces** esas citas no se cuentan; solo las Atendidas.

### CA-07 — Criterio de fecha
**Dado que** una cita fue atendida un día D
**Cuando** se genera el reporte de ese día
**Entonces** el paciente se cuenta en el día D según su fecha de atención.

### CA-08 — Período sin atenciones
**Dado que** no hay citas Atendidas en el período
**Cuando** se genera el reporte
**Entonces** el sistema muestra cantidades en cero.

### CA-09 — Sin información clínica
**Dado que** hay citas Atendidas con información clínica
**Cuando** el Administrador o Contabilidad genera el reporte
**Entonces** no aparece ningún dato clínico (BR-013).

### CA-10 — Período inválido
**Dado que** el usuario no indica el período o ingresa una fecha inválida
**Cuando** intenta generar el reporte
**Entonces** el sistema indica el error y no genera el reporte.

### CA-11 — Citas archivadas no incluidas
**Dado que** hay citas con más de 1 año
**Cuando** se genera un reporte que abarca esas fechas
**Entonces** esas citas no se cuentan.

### CA-12 — Rol no autorizado
**Dado que** un usuario con rol Paciente, Personal administrativo o Médico está autenticado
**Cuando** intenta abrir los reportes
**Entonces** el sistema deniega el acceso (BR-012).

### CA-13 — Tiempo de respuesta
**Dado que** hay uso normal del sistema
**Cuando** se genera el reporte
**Entonces** el sistema responde en un máximo de 3 segundos (NFR-002).

---

## 8. Caso exitoso

**Escenario:** el Administrador revisa el volumen de atención de un día.

| Paso | Detalle |
|---|---|
| Entrada | El Administrador abre "Reporte de pacientes atendidos", elige período "día" y la fecha 05/12/2026. |
| Validación | El sistema verifica el rol, que el tipo de período y la fecha sean válidos y que esté dentro del último año. |
| Procesamiento | Toma las citas Atendidas de esa fecha: 12 citas de 11 pacientes distintos; las agrupa por centro, por ejemplo 7 en Centro Sur y 4 en Centro Norte. |
| Resultado | Se muestra el reporte con 7 pacientes en Centro Sur, 4 en Centro Norte y 11 en total, sin ningún dato clínico. Puede exportarse (HU-023). |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Falta el tipo de período o el período concreto | Generar | Mensaje de campos faltantes | Ningún dato |
| E-02 | Fecha inválida | Generar | Mensaje de fecha no válida | Ningún dato |
| E-03 | Sin atenciones en el período | Generar | Reporte con cantidades en cero | Ningún dato |
| E-04 | Rol sin permiso | Abrir reportes | Acceso denegado | Ningún dato |
| E-05 | Sin sesión | Abrir reportes | Redirección al inicio de sesión | Ningún dato |

---

## 10. Integridad / No modificación

Esta HU es de solo lectura; ningún reporte, exitoso o fallido:

- Crea, modifica ni elimina citas, pacientes ni cualquier otro dato.
- Expone información clínica.
- Incluye citas archivadas (más de 1 año).

La cantidad total debe ser coherente con las cantidades por centro y con las citas Atendidas registradas en el período.

---

## 11. Gherkin / BDD

```gherkin
Feature: Reporte de pacientes atendidos

  Scenario: Se cuentan pacientes distintos en un día
    Given un día tiene 12 citas Atendidas de 11 pacientes distintos
    When se genera el reporte diario
    Then muestra 11 pacientes

  Scenario: Reporte por semana
    Given existen citas Atendidas durante una semana
    When se genera el reporte semanal
    Then muestra los pacientes distintos atendidos en esa semana

  Scenario: Reporte por mes
    Given existen citas Atendidas durante un mes
    When se genera el reporte mensual
    Then muestra los pacientes distintos atendidos en ese mes

  Scenario: Un paciente con varias atenciones en el período se cuenta una vez
    Given un paciente tuvo dos citas Atendidas en días distintos de la misma semana
    When se genera el reporte semanal
    Then ese paciente se cuenta una sola vez

  Scenario: Desglose por centro y total
    Given hay pacientes atendidos en distintos centros
    When se genera el reporte
    Then muestra la cantidad por centro y la cantidad total

  Scenario: Solo se cuentan citas Atendidas
    Given el período tiene citas Confirmadas, Canceladas, No asistió y Reprogramadas
    When se genera el reporte
    Then esas citas no se cuentan

  Scenario: Período sin atenciones
    Given no hay citas Atendidas en el período
    When se genera el reporte
    Then el sistema muestra cantidades en cero

  Scenario: El reporte no incluye información clínica
    Given hay citas Atendidas con información clínica
    When el Administrador o Contabilidad genera el reporte
    Then no aparece ningún dato clínico

  Scenario: Período inválido
    Given el usuario no indica el período o ingresa una fecha inválida
    When intenta generar el reporte
    Then el sistema indica el error
    And no genera el reporte

  Scenario: Roles sin acceso
    Given un usuario con rol Paciente, Personal administrativo o Médico
    When intenta abrir los reportes
    Then el sistema deniega el acceso
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| El alcance del SRS (1.2, punto 9) habla de "pacientes que solicitaron atención", mientras FR-022 cuenta pacientes atendidos (citas Atendidas); confirmar cuál es la intención | Pendiente de confirmación (se sigue FR-022) |
| Si "fecha de atención" es la fecha de la cita o la fecha en que el médico registró la atención | Pendiente de definición (se asume la fecha de la cita) |
| Cuál es el primer día de la semana y cómo se elige el período concreto (semana ISO, lunes a domingo, etc.) | Pendiente de definición |
| Si un paciente atendido en dos centros en el mismo período se cuenta en cada centro y una sola vez en el total (la suma por centro podría superar el total) | Pendiente de definición |
| Si el reporte lista a los pacientes o solo muestra cantidades | Pendiente de definición |
| Si se desglosa también por médico o especialidad | Pendiente de definición |
| Si se permite comparar períodos o ver varios a la vez | Pendiente de definición |
| Cómo se presenta el reporte (tabla, gráficos) | Pendiente de definición (etapa de diseño, SRS 5.1) |
