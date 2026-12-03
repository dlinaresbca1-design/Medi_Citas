HU-006 - Generar reporte de citas

| Campo | Valor |
|---|---|
| ID | HU-006 |
| Título | Generar reporte de citas |
| Módulo | Reportes |
| Actor principal | Administrador |
| Prioridad | Media |
| Estimación | 5 |
| Dependencias | - |
| Estado | Pendiente |

### 5. TÍTULO
Debe ser corto, funcional y no técnico.

Correcto:
- Generar reporte de citas

### 6. ESTIMACIÓN
Usa Story Points: `1, 2, 3, 5, 8, 13`

Estimación: 5 - Representa complejidad media para implementar la generación de reportes con filtrado por fechas, centros, médicos, especialidades y estados, incluyendo las opciones de exportación. Incluye desarrollo de lógica de filtrado, consulta de base de datos con los filtros seleccionados, generación de datos para exportación y-formatación de resultados. Considerando que los reportes ya tienen criterios de aceptación definidos en el SRS_PRD, la implementación tiene mediana complejidad.

### 8. DEPENDENCIES
- HU-001 Iniciar sesión (el administrador debe estar autenticado para generar reportes)
- HU-002 Registrar Socio / HU-003 Gestionar catálogos y disponibilidad (los datos de citas, pacientes, médicos y centros deben estar registrados en el sistema para poder generar los reportes)

### 9. PRECONDICIONES
- Administrador autenticado en el sistema.
- Existente datos de citas en la base de datos (mínimo un ciclo de reservas).
- Rangos de fechas válidos definidos para el reporte.
- El usuario tiene permisos de consulta y exportación de reportes (BR-012).

### 10. REGLAS DE NEGOCIO
### RN-012 — Los reportes solo los consultan y exportan el Administrador y Contabilidad.
El acceso a las funciones de generación, consulta y exportación de reportes está restringido a los roles de Administrador y Contabilidad. Los demás roles (Paciente, Médico, Personal administrativo) no pueden acceder a esta funcionalidad.

### RN-013 — Los reportes y listados para Contabilidad incluyen solo cifras y listados sin información clínica.
Los reportes generados para el área de Contabilidad deben excluir cualquier dato de naturaleza clínica (diagnósticos, recetas, indicaciones, exámenes solicitados). Solo se incluyen información de tipo administrativo y estadístico (fechas, identidades ofuscadas, conteos, estados de cita).

### 11. DESCRIPCIÓN FUNCIONAL
1. **Qué hace:** Permite al Administrador y al personal de Contabilidad generar reportes de citas con diversos filtros y exportarlos a formatos compatibles.
2. **Qué datos introduce/consulta:** Rango de fechas, centro médico, médico, especialidad y estado de la cita (programada, atendida, cancelada, no asistida, reprogramada).
3. **Validaciones:** 
   - Rol del usuario es Administrador o Contabilidad (RN-012).
   - Los rangos de fechas son válidos (fecha inicio antes que fecha fin).
   - Si se selecciona un centro, médico o especialidad, estos deben existir en el sistema.
   - Al menos un parámetro de filtro debe ser especificado (o el sistema muestra todos los datos según configuración).
4. **Resultado exitoso:** Se muestra el reporte con las cantidades y listados solicitados, y está disponible la opción de exportación.
5. **Resultado ante error:** 
   - Si el usuario no tiene el rol adecuado: denegación de acceso con mensaje "No tiene permisos para generar reportes".
   - Si los rangos de fechas son inválidos: mensaje de error "El rango de fechas es inválido, verifique las fechas de inicio y fin".
   - Si no hay datos con los filtros aplicados: reporte vacío con mensaje "No hay datos disponibles con los filtros seleccionados".
6. **Información que se actualiza:** No se actualizan datos operativos; el reporte es una consulta visualización y exportación de la información existente en la base de datos.

### 12. CRITERIOS DE ACEPTACIÓ
### CA-01 — Generar reporte con filtros
**Dado** un Administrador autenticado, **cuando** selecciona rango de fechas, centro, médico, especialidad y estado, **entonces** se genera el reporte con las citas que cumplen todos los criterios seleccionados.

### CA-02 — Sin permisos para generar reportes
**Dado** un usuario autenticado que no sea Administrador ni Contabilidad, **cuando** intenta generar un reporte, **entonces** se deniega el acceso y se muestra mensaje de error.

### CA-03 — Reporte vacío sin datos
**Dado** un Administrador autenticado con los filtros aplicados, **cuando** no existen citas que cumplan los criterios, **entonces** se muestra un reporte vacío con el mensaje "No hay datos disponibles con los filtros seleccionados".

### 13. CASO ÉXITO
**Entrada:** Administrador autenticado que selecciona filtros para generar un reporte.

**Validación:** Sistema verifica el rol del usuario (Administrador o Contabilidad) y la validez de los parámetros de filtro.

**Procesamiento:** Se consulta la base de datos con los filtros seleccionados (rango de fechas, centro, médico, especialidad, estado). Se calculan las cantidades y se genera el listado de citas. Se formatea la información para display en pantalla y para exportación.

**Resultado:** El reporte se muestra en pantalla con la cantidad total de citas y el listado detallado. El usuario tiene la opción de exportar el reporte. Las cantidades mostradas coinciden con el conteo real de citas en la base de datos que cumplen los filtros.

### 14. CASOS DE ERROR
### CA-02: Sin permisos de administrador/contabilidad
- **Condición:** Usuario con rol distinto a Administrador o Contabilidad intenta acceder a la generación de reportes.
- **Acción:** Sistema valida el rol del usuario antes de procesar la solicitud.
- **Resultado:** Acceso denegado; mensaje "No tiene permisos para generar reportes". No se muestra ni genera ningún reporte.
- **Datos que NO deben modificarse:** Ningún dato de la base de se modifica, consulta ni elimina; el intento fallido no afecta los registros existentes.

### CA-03: Rango de fechas inválido
- **Condición:** El usuario selecciona una fecha de inicio posterior a la fecha de fin.
- **Acción:** Sistema valida el rango de fechas antes de consultar la base de datos.
- **Resultado:** Se muestra mensaje de error "El rango de fechas es inválido, verifique las fechas de inicio y fin". No se consulta la base de datos ni se genera ningún reporte.
- **Datos que NO deben modificarse:** Los datos de citas en la base de datos no se ven afectados; el rango de fechas inválido no causa búsquedas erróneas.

### 15. INTEGRIDAD / NO MODIFICACIÓN
Si la generación de reportes falla:
- No se modifican datos de la base de datos (citas, pacientes, médicos, etc.).
- No se registran cambios operativos por el solo hecho de intentar generar un reporte.
- La información consultada se muestra en modo de solo lectura/visualización.
- Si el error ocurre a mitad de proceso, no se dejan parciales: o se genera el reporte completo o no se genera ninguno.

### 16. GHERKIN / BDD
```gherkin
Feature: Generar reporte de citas en MediCita

  Scenario: Generar reporte con filtros seleccionados
    Given un Administrador autenticado ha iniciado sesión
    When el Administrador selecciona rango de fechas, centro médico y estado de cita
    And confirma la generación del reporte
    Then se muestra el reporte con la cantidad de citas filtradas
    And se lista el detalle de citas que cumplen los criterios
    And se ofrece la opción de exportar a PDF o Excel

  Scenario: Usuario sin permisos intenta generar reporte
    Given un usuario con rol de Paciente (o Médico, Personal adm.) está autenticado
    When el usuario intenta acceder a la generación de reportes
    Then el sistema deniega el acceso
    And muestra mensaje "No tiene permisos para generar reportes"
    And no se muestra ningún reporte en pantalla

  Scenario: Reporte sin datos con filtros aplicados
    Given un Administrador autenticado tiene filtros muy específicos (ej. fecha única en pasado)
    When el Administrador genera el reporte con esos filtros
    Then se muestra un reporte vacío
    And se muestra el mensaje "No hay datos disponibles con los filtros seleccionados"
    And no se genera error del sistema
```