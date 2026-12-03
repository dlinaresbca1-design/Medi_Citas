HU-003 - Gestionar catálogos y disponibilidad

| Campo | Valor |
|---|---|
| ID | HU-003 |
| Título | Gestionar catálogos y disponibilidad |
| Módulo | Catálogos y disponibilidad |
| Actor principal | Administrador |
| Prioridad | Alta |
| Estimación | 8 |
| Dependencias | - |
| Estado | Pendiente |

### 5. TÍTULO
Debe ser corto, funcional y no técnico.

Correcto:
- Gestionar catálogos y disponibilidad

### 6. ESTIMACIÓN
Usa Story Points: `1, 2, 3, 5, 8, 13`

Estimación: 8 - Representa complejidad alta para gestionar múltiples catálogos (centros, especialidades, médicos) y horarios de atención, incluyendo validaciones de restricciones de negocio. Incluye desarrollo de CRUD para centros médicos, especialidades y médicos, generación de franjas horarias, y validación de solapes y reglas de asignación.

### 8. DEPENDENCIES
- HU-001 Iniciar sesión (para acceder al sistema con rol de Administrador)
- HU-002 Registrar Socio (concepto de gestión de catálogos)

### 9. PRECONDICIONES
- Usuario administrador autenticado en el sistema.
- Disponibilidad de datos de centros médicos, especialidades y médicos para cargar en los catálogos.
- Configuración de duración de franjas horarias (por defecto 30 minutos).

### 10. REGLAS DE NEGOCIO
### RN-04 — Cada médico pertenece a un único centro médico
Un médico solo puede estar asignado a un centro médico; no se permite la asignación a múltiples centros.

### RN-05 — Solo el Administrador gestiona usuarios, médicos, especialidades, horarios y centros
Los roles de Personal administrativo, Médico, Contabilidad y Paciente no tienen permisos para gestionar catálogos y horarios.

### RN-09 — No se pueden reservar citas en fechas u horas pasadas ni fuera del horario de atención del médico
Las franjas horarias disponibles deben estar dentro del horario de atención configurado y en fechas futuras.

### 11. DESCRIPCIÓN FUNCIONAL
1. **Qué hace:** Permite al Administrador gestionar catálogos de centros médicos, especialidades y médicos, así como configurar y consultar horarios de atención y disponibilidad de franjas.
2. **Qué datos introduce/consulta:** 
   - Para centros: nombre, dirección, teléfono.
   - Para especialidades: nombre, descripción.
   - Para médicos: datos personales, especialidad, centro médico asignado, usuario asociado.
   - Para horarios: médico, días de la semana, hora de inicio y fin, duración de franja.
   - Disponibilidad: centro, especialidad, médico y fecha para listar franjas libres.
3. **Validaciones:** 
   - Campos obligatorios completados.
   - Un médico no puede asignarse a más de un centro.
   - No se permiten solapes de horarios para el mismo médico.
   - Las franjas disponibles son solo las futuras dentro del horario configurado.
4. **Resultado exitoso:** Catálogos actualizados y disponibles; franjas horarias generadas y listadas correctamente.
5. **Resultado ante error:** Validaciones fallidas impiden el guardado; se muestran mensajes de error específicos (ej. "Médico ya asignado a otro centro", "Horario se solapa con otro existente").
6. **Información que se actualiza:** Registros de centros, especialidades, médicos y franjas horarias en la base de datos; estado de disponibilidad de citas.

### 12. CRITERIOS DE ACEPTACIÓ
### CA-01 — Gestionar centros médicos
**Dado** el Administrador con sesión activa, **cuando** registra un nuevo centro médico con datos completos, **entonces** el centro se guarda y aparece como opción para el paciente al reservar citas.

### CA-02 — Gestionar especialidades
**Dado** el Administrador con sesión activa, **cuando** desactiva una especialidad, **entonces** no se ofrece para nuevas reservas y las citas previas se conservan.

### CA-03 — Gestionar médicos
**Dado** el Administrador con sesión activa, **cuando** intenta asignar un médico a un segundo centro, **entonces** el sistema lo impide y muestra mensaje de error.

### CA-04 — Consultar disponibilidad
**Dado** un paciente o personal administrativo autenticado, **cuando** consulta disponibilidad para una especialidad y fecha, **entonces** se listan solo las franjas libres futuras dentro del horario del médico.

### 13. CASO ÉXITO
**Entrada:** Administrador con sesión activa que desea gestionar catálogos.

**Validación:** Sistema verifica credenciales y permisos de Administrador.

**Procesamiento:** 
- Se registra/edita el centro médico, especialidad o médico.
- Se generan las franjas horarias según la configuración de duración.
- Se validan restricciones (médico único centro, sin solapes).

**Resultado:** Catálogos actualizados en el sistema; franjas horarias disponibles para reserva de citas.

### 14. CASOS DE ERROR
### CA-02: Intento de asignar médico a segundo centro
- **Condición:** Administrador intenta asignar un médico que ya está registrado en otro centro.
- **Acción:** Sistema valida la restricción BR-004.
- **Resultado:** Operación rechazada; mensaje "El médico ya pertenece a otro centro médico".
- **Datos que NO deben modificarse:** El registro existente del médico en su centro original se conserva intacto; no se modifica ni elimina.

### CA-03: Intento de registrar horario con solape
- **Condición:** Administrador intenta registrar un horario que se solapa con uno ya existente para el mismo médico.
- **Acción:** Sistema valida la restricción de solapes.
- **Resultado:** Operación rechazada; mensaje "El horario se solapa con otro existente para este médico".
- **Datos que NO deben modificarse:** Los horarios ya registrados no se ven afectados; la nueva tentativa no se guarda.

### 15. INTEGRIDAD / NO MODIFICACIÓN
Si la gestión de catálogos falla:
- No se modifican registros existentes de centros, especialidades o médicos.
- No se eliminan datos; los catálogos solo se desactivan (estado).
- Las citas previas que dependen de los catálogos se conservan con su información original.

### 16. GHERKIN / BDD
```gherkin
Feature: Gestionar catálogos y disponibilidad en MediCita

  Scenario: Administrador gestiona centros médicos
    Given el Administrador ha iniciado sesión
    When el Administrador registra un nuevo centro médico
    Then el centro aparece en el catálogo y está disponible para selección

  Scenario: Impedimento al asignar médico a segundo centro
    Given un médico ya asignado a un centro
    When el Administrador intenta asignar al mismo médico a otro centro
    Then el sistema deniega la asignación y muestra mensaje de error

  Scenario: Consulta de disponibilidad de franjas
    Given un paciente autenticado y una especialidad/fecha seleccionada
    When el paciente consulta la disponibilidad
    Then se listan solo las franjas libres futuras dentro del horario configurado
```