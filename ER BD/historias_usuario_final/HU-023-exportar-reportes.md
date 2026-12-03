# HU-023 — Exportar reportes

> **Como** Administrador o usuario de Contabilidad,
> **quiero** exportar el reporte que estoy viendo a PDF o Excel,
> **para** guardarlo, compartirlo y trabajarlo fuera del sistema con exactamente los mismos datos que muestra la pantalla.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-023 |
| Título | Exportar reportes |
| Módulo | Reportes |
| Actor principal | Administrador y Contabilidad **[P]** |
| Prioridad | Media **[P]** (FR-023) |
| Estimación | 3 Story Points — *Justificación:* generación de dos formatos de archivo (PDF y Excel) a partir de un reporte ya calculado, con fidelidad respecto a la pantalla; sin cálculos nuevos ni integraciones. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-023 · F-13 → O-05 → P-05 · BR-012, BR-013 · NFR-002 · SRS 6.3 (formato de fecha y hora).

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actores | Administrador, Contabilidad | [P] |
| Necesidad | Exportar el reporte mostrado | [P] |
| Valor | Contar con información organizada para el seguimiento de la atención, fuera del sistema (P-05, O-05) | [P] |
| Módulo | Reportes (F-13) | [P] |
| Formatos | PDF y Excel | [P] |
| Qué se exporta | El reporte mostrado en pantalla | [P] |
| El archivo contiene los mismos datos que la pantalla | Sí | [P] (aceptación) |
| Solo el Administrador y Contabilidad consultan y exportan reportes | Sí | [P] (BR-012) |
| La exportación no incluye información clínica | Los reportes que se exportan no la contienen | [P] (BR-013) / [I] |
| Se exportan los reportes de HU-021 (citas) y de HU-022 (pacientes atendidos) | Son los reportes definidos en F-13 | [I] |
| Se debe haber generado un reporte antes de exportar | "El reporte mostrado" lo presupone | [I] |
| Formato de fecha dd/mm/aaaa, hora de 24 horas y zona America/La_Paz | Sí | [PR] (SRS 6.3) / [I] |
| Verificación mediante demostración | Sí | [P] (FR-023, método D) |
| Elementos del archivo además de los datos (título, filtros aplicados, fecha y hora de generación, usuario) | No definidos | [PEND] |
| Nombre del archivo | No definido | [PEND] |
| Si se puede exportar en ambos formatos a la vez o uno por vez | No definido (se asume uno por exportación) | [PEND] |
| Si se registra quién exportó y cuándo | No definido | [PEND] |
| Límite de filas o tamaño del archivo | No definido | [PEND] |
| Diseño del PDF (orientación, tamaño, encabezados) y estructura del Excel (hojas) | No definido | [PEND] |

---

## 3. Precondiciones

- El usuario tiene sesión iniciada (HU-001) con rol Administrador o Contabilidad (HU-002, BR-012).
- Se ha generado un reporte y está mostrado en pantalla (HU-021 o HU-022).

---

## 4. Reglas de negocio

### RN-01 — Acceso restringido (BR-012)
Solo el Administrador y Contabilidad exportan reportes. Los demás roles no tienen acceso.

### RN-02 — Mismos datos que la pantalla
El archivo exportado contiene los mismos datos que el reporte mostrado: mismas cantidades, mismo listado y mismos filtros aplicados (FR-023).

### RN-03 — Formatos permitidos
La exportación se ofrece en PDF y en Excel (FR-023).

### RN-04 — Sin información clínica (BR-013, BR-011)
El archivo no contiene información clínica, igual que el reporte del que proviene.

### RN-05 — Exportar no modifica datos
La exportación no modifica citas, reportes ni ningún otro dato.

---

## 5. Descripción funcional

1. **Qué hace:** permite exportar a PDF o Excel el reporte que el usuario tiene en pantalla.
2. **Datos que introduce:** el formato de salida (PDF o Excel).
3. **Datos que consulta:** el reporte mostrado (cantidades, listado y filtros aplicados).
4. **Validaciones:**
   - Sesión iniciada con rol Administrador o Contabilidad.
   - Existe un reporte generado y mostrado.
   - El formato elegido es PDF o Excel.
5. **Resultado exitoso:** se genera un archivo en el formato elegido, con los mismos datos que la pantalla, y el usuario puede descargarlo.
6. **Resultado ante error:** se informa el motivo y no se descarga ningún archivo.
7. **Información que se actualiza:** ninguna en citas ni reportes. Se genera un archivo para descargar.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El usuario debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al Administrador y a Contabilidad. |
| HU-021 Reporte de citas | Provee un reporte exportable. |
| HU-022 Reporte de pacientes atendidos | Provee un reporte exportable. |

---

## 7. Criterios de aceptación

### CA-01 — Exportar a PDF
**Dado que** hay un reporte generado y mostrado
**Cuando** el usuario lo exporta a PDF
**Entonces** se descarga un archivo PDF con los mismos datos que muestra la pantalla.

### CA-02 — Exportar a Excel
**Dado que** hay un reporte generado y mostrado
**Cuando** el usuario lo exporta a Excel
**Entonces** se descarga un archivo Excel con los mismos datos que muestra la pantalla.

### CA-03 — Mismas cantidades y listado
**Dado que** se exporta un reporte de citas
**Cuando** se compara el archivo con la pantalla
**Entonces** las cantidades por categoría y las filas del listado coinciden.

### CA-04 — Exportar el reporte de pacientes atendidos
**Dado que** se muestra el reporte de pacientes atendidos
**Cuando** el usuario lo exporta
**Entonces** el archivo contiene las mismas cantidades por centro y el total que la pantalla.

### CA-05 — Se respetan los filtros aplicados
**Dado que** el reporte se generó con filtros (rango, centro, médico, especialidad, estado)
**Cuando** se exporta
**Entonces** el archivo refleja exactamente el resultado filtrado y no incluye datos fuera del filtro.

### CA-06 — Sin información clínica
**Dado que** se exporta un reporte
**Cuando** se revisa el archivo
**Entonces** no contiene diagnóstico, receta, indicaciones, exámenes ni indicador de próxima visita (BR-013).

### CA-07 — Reporte vacío
**Dado que** el reporte mostrado no tiene citas
**Cuando** el usuario lo exporta
**Entonces** el archivo se genera con las cantidades en cero y sin filas en el listado.

### CA-08 — Sin reporte generado
**Dado que** el usuario no ha generado ningún reporte
**Cuando** intenta exportar
**Entonces** el sistema indica que primero debe generar un reporte y no descarga ningún archivo.

### CA-09 — Formato de fecha y hora
**Dado que** el reporte contiene fechas y horas
**Cuando** se exporta
**Entonces** las fechas aparecen como dd/mm/aaaa y las horas en formato de 24 horas, en la zona America/La_Paz.

### CA-10 — Rol no autorizado
**Dado que** un usuario con rol Paciente, Personal administrativo o Médico está autenticado
**Cuando** intenta exportar un reporte
**Entonces** el sistema deniega el acceso (BR-012).

### CA-11 — La exportación no modifica datos
**Dado que** el usuario exporta un reporte
**Cuando** finaliza la exportación
**Entonces** las citas y el reporte en pantalla permanecen sin cambios.

### CA-12 — Tiempo de respuesta
**Dado que** hay uso normal del sistema
**Cuando** el usuario exporta un reporte
**Entonces** el archivo se genera y queda disponible en un máximo de 3 segundos (NFR-002).

---

## 8. Caso exitoso

**Escenario:** Contabilidad exporta el reporte mensual.

| Paso | Detalle |
|---|---|
| Entrada | Un usuario de Contabilidad genera el reporte de citas de noviembre de 2026 para el Centro Sur (HU-021) y elige "Exportar a Excel". |
| Validación | El sistema verifica el rol, que el reporte esté generado y que el formato sea válido. |
| Procesamiento | Genera un archivo Excel con las cantidades por categoría y el listado mostrados en pantalla, con fechas en dd/mm/aaaa. |
| Resultado | Se descarga el archivo; al compararlo con la pantalla, los datos coinciden. El usuario puede repetir la exportación en PDF. |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | No hay reporte generado | Exportar | Mensaje de que primero debe generar un reporte | Ningún dato |
| E-02 | Formato no seleccionado o no soportado | Exportar | Mensaje de formato no válido | Ningún dato |
| E-03 | Falla técnica al generar el archivo | Exportar | Mensaje de error; no se descarga archivo | Reporte en pantalla y citas |
| E-04 | Rol sin permiso | Abrir la función | Acceso denegado | Ningún dato |
| E-05 | Sin sesión | Exportar | Redirección al inicio de sesión | Ningún dato |
| E-06 | Sesión expirada tras mostrar el reporte | Exportar | Redirección al inicio de sesión; no se entrega archivo | Ningún dato |

---

## 10. Integridad / No modificación

Esta HU no modifica datos del sistema; ninguna exportación, exitosa o fallida:

- Crea, modifica ni elimina citas, pacientes ni reportes.
- Entrega un archivo con datos distintos a los de la pantalla.
- Incluye información clínica.

Si la generación del archivo falla, no se entrega ningún archivo parcial o corrupto.

---

## 11. Gherkin / BDD

```gherkin
Feature: Exportar reportes

  Scenario: Exportar un reporte a PDF
    Given hay un reporte generado y mostrado
    When el usuario lo exporta a PDF
    Then se descarga un archivo PDF con los mismos datos que muestra la pantalla

  Scenario: Exportar un reporte a Excel
    Given hay un reporte generado y mostrado
    When el usuario lo exporta a Excel
    Then se descarga un archivo Excel con los mismos datos que muestra la pantalla

  Scenario: Las cantidades y el listado coinciden con la pantalla
    Given se exporta un reporte de citas
    When se compara el archivo con la pantalla
    Then las cantidades por categoría y las filas del listado coinciden

  Scenario: Exportar el reporte de pacientes atendidos
    Given se muestra el reporte de pacientes atendidos
    When el usuario lo exporta
    Then el archivo contiene las mismas cantidades por centro y el total

  Scenario: Se respetan los filtros aplicados
    Given el reporte se generó con filtros
    When se exporta
    Then el archivo refleja exactamente el resultado filtrado

  Scenario: El archivo no contiene información clínica
    Given se exporta un reporte
    When se revisa el archivo
    Then no contiene información clínica

  Scenario: Exportar un reporte vacío
    Given el reporte mostrado no tiene citas
    When el usuario lo exporta
    Then el archivo se genera con cantidades en cero y sin filas

  Scenario: Exportar sin reporte generado
    Given el usuario no ha generado ningún reporte
    When intenta exportar
    Then el sistema indica que primero debe generar un reporte
    And no descarga ningún archivo

  Scenario: Formato de fechas y horas
    Given el reporte contiene fechas y horas
    When se exporta
    Then las fechas aparecen como dd/mm/aaaa
    And las horas en formato de 24 horas

  Scenario: Roles sin acceso
    Given un usuario con rol Paciente, Personal administrativo o Médico
    When intenta exportar un reporte
    Then el sistema deniega el acceso
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Qué incluye el archivo además de los datos: título, filtros aplicados, fecha y hora de generación, usuario que exportó | Pendiente de definición |
| Nombre del archivo exportado | Pendiente de definición |
| Si se puede exportar en ambos formatos a la vez o uno por exportación (se asume uno por vez) | Pendiente de confirmación |
| Si se registra quién exportó un reporte y cuándo | Pendiente de definición |
| Límite de filas o de tamaño del archivo para reportes grandes | Pendiente de definición |
| Diseño del PDF (orientación, encabezado, paginación) y estructura del Excel (hojas, cabeceras) | Pendiente de definición (etapa de diseño, SRS 5.1) |
| Si el Excel debe conservar los números como valores calculables o solo como texto | Pendiente de definición |
| Control sobre el archivo una vez descargado: queda fuera del sistema (el SRS no lo regula) | Pendiente de definición; relevante por el riesgo R-01 y la validación legal (SRS 6.1) |
