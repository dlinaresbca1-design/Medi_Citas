HU-05 - Registrar atención médica

| Campo | Valor |
|---|---|
| ID | HU-005 |
| Título | Registrar atención médica |
| Módulo | Atención médica e historial |
| Actor principal | Médico |
| Prioridad | Alta |
| Estimación | 8 |
| Dependencias | - |
| Estado | Pendiente |

### 5. TÍTULO
Debe ser corto, funcional y no técnico.

Correcto:
- Registrar atención médica

### 6. ESTIMACIÓN
Usa Story Points: `1, 2, 3, 5, 8, 13`

Estimación: 8 - Representa complejidad alta para implementar el registro de información clínica por parte del médico, incluyendo validación de permisos, almacenamiento de datos clínicos, cambio de estado de cita y conservación de historial. Incluye desarrollo de formulario de registro, integración con estado de cita, validación de que solo el médico asignado pueda registrar, y almacenamiento de diagnóstico, receta, indicaciones y exámenes solicitados.

### 8. DEPENDENCIES
- HU-001 Iniciar sesión (el médico debe estar autenticado para registrar atención)
- HU-004 Reservar cita (la cita debe estar en estado Confirmada y ser del médico asignado)

### 9. PRECONDICIONES
- Médico autenticado en el sistema.
- Cita Confirmada propia (el médico solo puede registrar atención para sus propias citas).
- La cita no debe tener información clínica registrada previamente (o considerar el caso de corrección).
- Sistema con fecha y hora actual conocida.

### 10. REGLAS DE NEGOCIO
### RN-07 — Solo el médico asignado a una cita registra su información clínica y su estado de atención.
Solo el médico específico asignado a una cita puede registrar su información clínica y cambiar el estado de la misma.

### RN-08 — Citas e información clínica se conservan 1 año consultables y luego 10 años archivados desde la fecha de la cita. Usuarios y catálogos se desactivan, no se eliminan.
La información clínica tiene un período de consultas de 1 año, luego pasa a archivo por 10 años. No se eliminan registros.

### RN-011 — La información clínica solo puede ser vista por el médico que atendió la cita; no la ven el paciente, otros médicos ni otros roles, incluido el Administrador.
El acceso a la información clínica está restringido al médico que realizó el registro.

### 11. DESCRIPCIÓN FUNCIONAL
1. **Qué hace:** Permite al médico registrado en el sistema guardar la información clínica de una cita Confirmada propia y cambiar el estado a Atendida.
2. **Qué datos introduce/consulta:** Diagnóstico, receta, indicaciones, exámenes solicitados e indicador de próxima visita para resultados (sí/no).
3. **Validaciones:** 
   - Médico autenticado (precondición).
   - La cita debe ser propia y estar en estado Confirmado.
   - La cita no debe tener información clínica registrada previamente (o considerar corrección con registro previo conservado).
   - Campos obligatorios completados (diagnóstico como mínimo).
4. **Resultado exitoso:** Información clínica guardada, estado de cita cambia a Atendida, registro creado con timestamp y usuario.
5. **Resultado ante error:** 
   - Si el médico no es el asignado: denegación de acceso con mensaje "No está autorizado para esta cita".
   - Si la cita no está en estado Confirmado: error "La cita no está en estado para registrar atención".
   - Si faltan datos obligatorios: mensaje de validación de campos requeridos.
6. **Información que se actualiza:** Registro de información clínica en la base de datos, cambio de estado de cita de Confirmada a Atendida, y conservación del registro previo en caso de correcciones.

### 12. CRITERIOS DE ACEPTACIÓ
### CA-01 — Registro exitoso de atención médica
**Dado** un médico autenticado y una cita Confirmada propia, **cuando** el médico completa los datos clínicos y guarda, **entonces** la información se registra y la cita pasa a estado Atendida.

### CA-02 — Intento de registro por médico no asignado
**Dado** un médico autenticado y una cita de otro médico, **cuando** intenta registrar información clínica, **entonces** se deniega el acceso y no se permite el registro.

### CA-03 — Cita sin estado Confirmado
**Dado** un médico autenticado y una cita no Confirmada (Cancelada, Reprogramada, etc.), **cuando** intenta registrar atención, **entonces** se muestra error "Solo se puede registrar atención para citas Confirmadas".

### 13. CASO ÉXITO
**Entrada:** Médico autenticado con una cita Confirmada propia.

**Validación:** Sistema verifica credenciales del médico y que la cita es propia y Confirmada.

**Procesamiento:** Se guarda la información clínica (diagnóstico, receta, indicaciones, exámenes, indicador de próxima visita) y se cambia el estado de la cita a Atendida. Se conserva el registro previo si existía.

**Resultado:** Cita en estado Atendida con información clínica asociada; médico puede consultar su agenda y el historial refleja la atención realizada.

### 14. CASOS DE ERROR
### CA-02: Intento de registro por médico no asignado
- **Condición:** Médico autenticado que intenta registrar atención para una cita de otro médico.
- **Acción:** Sistema valida la regla RN-011 al procesar el registro.
- **Resultado:** Registro denegado; mensaje "No está autorizado para registrar atención de esta cita".
- **Datos que NO deben modificarse:** La información clínica de la cita ajena no se modifica ni se accede; el estado de la cita permanece sin cambios.

### CA-03: Cita no Confirmada
- **Condición:** Médico autenticado con una cita en estado Cancelada, Reprogramada o No asistió.
- **Acción:** Sistema valida el estado de la cita antes de permitir el registro.
- **Resultado:** Registro rechazado; mensaje "Solo se puede registrar atención para citas Confirmadas".
- **Datos que NO deben modificarse:** El estado de la cita no se altera; no se registra información clínica para citas no Confirmadas.

### 15. INTEGRIDAD / NO MODIFICACIÓN
Si el proceso de registro de atención falla:
- No se modifica el estado de la cita.
- No se guarda información clínica incompleta o inválida.
- Si ya existía información clínica, se conserva el registro previo (no se sobrescribe sin autorización).
- La consistencia entre estado de cita y información clínica se mantiene.

### 16. GHERKIN / BDD
```gherkin
Feature: Registrar atención médica en MediCita

  Scenario: Registro exitoso de atención por médico asignado
    Given un médico autenticado tiene una cita Confirmada propia
    When el médico ingresa diagnóstico, receta, indicaciones y exámenes solicitados
    And indica el indicador de próxima visita (sí/no)
    And guarda la información clínica
    Then la cita cambia a estado Atendida
    And la información clínica se guarda en la base de datos
    And se asocia el registro al médico y la cita

  Scenario: Intento de registro por médico no autorizado
    Given un médico autenticado tiene una cita de otro médico
    When el médico intenta ingresar información clínica y guardar
    Then el sistema deniega el acceso
    And muestra mensaje "No está autorizado para esta cita"
    And la cita permanece en estado Confirmado sin información clínica nueva

  Scenario: Intento de registro para cita no Confirmada
    Given un médico autenticado tiene una cita Cancelada
    When el médico intenta ingresar información clínica y guardar
    Then el sistema deniega el registro
    And muestra mensaje "Solo se puede registrar atención para citas Confirmadas"
    Y la información clínica no se guarda
```