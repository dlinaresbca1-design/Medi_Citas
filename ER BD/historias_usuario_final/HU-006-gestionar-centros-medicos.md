# HU-006 — Gestionar centros médicos

> **Como** Administrador de MediCita,
> **quiero** registrar, editar, activar y desactivar los centros médicos,
> **para** que los pacientes puedan elegir en qué centro desean atenderse y que médicos, horarios y citas queden asociados al centro correcto.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-006 |
| Título | Gestionar centros médicos |
| Módulo | Catálogos y disponibilidad |
| Actor principal | Administrador **[P]** |
| Prioridad | Alta **[P]** (FR-006) |
| Estimación | 2 Story Points — *Justificación:* catálogo simple con 3 campos, edición y activación/desactivación, sin cálculos ni integraciones. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-006 · F-04 → O-01 → P-01 · BR-004, BR-005, BR-008 · A-03 (dos centros en una única instalación y base de datos) · CU-05.

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Administrador | [P] |
| Necesidad | Crear, editar, activar y desactivar centros médicos | [P] |
| Valor | El paciente elige el centro; datos centralizados (O-01) | [P] |
| Módulo | Catálogos y disponibilidad (F-04) | [P] |
| Datos | Nombre, dirección y teléfono del centro | [PR] |
| Cantidad de centros | El sistema gestiona dos centros médicos | [P] |
| Los centros se desactivan, no se eliminan | Sí | [P] (BR-008) |
| Un centro desactivado no se ofrece para nuevas reservas | Análogo a lo definido para especialidades (FR-007) | [I] |
| Las citas previas de un centro desactivado se conservan | Análogo a FR-007 y BR-008 | [I] |
| Nombre de centro único | No definido | [PEND] |
| Si el sistema limita a dos centros o permite más | No definido | [PEND] |
| Qué ocurre con médicos, horarios y citas Confirmadas futuras al desactivar un centro | No definido | [PEND] |
| Obligatoriedad de cada campo (dirección, teléfono) | No definida | [PEND] |

---

## 3. Precondiciones

- El Administrador tiene sesión iniciada (HU-001) y su rol le permite gestionar centros (HU-002, BR-005).
- Para editar, activar o desactivar: el centro ya existe.

---

## 4. Reglas de negocio

### RN-01 — Gestión reservada al Administrador (BR-005)
Solo el Administrador gestiona centros médicos.

### RN-02 — Desactivar, no eliminar (BR-008)
Los centros se desactivan, no se eliminan.

### RN-03 — El paciente elige el centro
Los centros activos aparecen como opción para el paciente al buscar disponibilidad y reservar (FR-006 aceptación; alcance 1.2, punto 3).

### RN-04 — Un médico pertenece a un único centro (BR-004)
Cada médico se asigna a un solo centro (se aplica en HU-008). El centro es la referencia de esa asignación.

### RN-05 — Centro desactivado no se ofrece para nuevas reservas
Un centro desactivado no aparece como opción para nuevas reservas, y las citas anteriores se conservan **[I]**.

---

## 5. Descripción funcional

1. **Qué hace:** permite al Administrador crear centros médicos, editar sus datos y activarlos o desactivarlos. No existe la opción de eliminar.
2. **Datos que introduce:** nombre, dirección y teléfono del centro.
3. **Datos que consulta:** el listado de centros con su estado (activo/inactivo) **[I]**.
4. **Validaciones:**
   - Campos obligatorios completos.
   - Nombre no repetido **[I]**.
5. **Resultado exitoso:** el centro queda guardado; si está activo, aparece como opción para el paciente.
6. **Resultado ante error:** se informa el motivo y no se guarda ningún cambio.
7. **Información que se actualiza:** datos y estado del centro. Al desactivar, no se modifican médicos, horarios ni citas existentes; solo deja de ofrecerse para nuevas reservas.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El Administrador debe autenticarse. |
| HU-002 Restringir acceso por rol | Garantiza que solo el Administrador gestione centros. |
| HU-008 Gestionar médicos (dependiente) | Cada médico se asigna a un centro existente. |
| HU-009 Gestionar horarios de atención (dependiente) | Los horarios se ofrecen en un centro. |
| HU-010 Consultar disponibilidad y HU-011 Reservar cita (dependientes) | El paciente elige el centro entre los activos. |

---

## 7. Criterios de aceptación

### CA-01 — Registrar un centro
**Dado que** el Administrador está autenticado
**Cuando** completa nombre, dirección y teléfono y guarda
**Entonces** el centro queda registrado y activo, y aparece como opción para el paciente.

### CA-02 — Campos obligatorios
**Dado que** el Administrador está registrando un centro
**Cuando** deja vacío un campo obligatorio y guarda
**Entonces** el sistema indica los campos faltantes y no registra el centro.

### CA-03 — Nombre repetido
**Dado que** ya existe un centro con el nombre "Centro Sur"
**Cuando** el Administrador intenta registrar otro con el mismo nombre
**Entonces** el sistema rechaza el registro.

### CA-04 — Editar un centro
**Dado que** existe un centro
**Cuando** el Administrador modifica su dirección o teléfono y guarda
**Entonces** los cambios se guardan y se reflejan en el listado.

### CA-05 — Desactivar un centro
**Dado que** existe un centro activo
**Cuando** el Administrador lo desactiva
**Entonces** deja de aparecer como opción para nuevas reservas y sus citas anteriores se conservan.

### CA-06 — Reactivar un centro
**Dado que** existe un centro desactivado
**Cuando** el Administrador lo activa
**Entonces** vuelve a aparecer como opción para el paciente.

### CA-07 — No existe eliminación
**Dado que** el Administrador consulta el detalle de un centro
**Cuando** revisa las acciones disponibles
**Entonces** no existe la opción de eliminarlo; solo editar y activar o desactivar.

### CA-08 — Acceso restringido al Administrador
**Dado que** un usuario con rol distinto de Administrador está autenticado
**Cuando** intenta abrir la gestión de centros
**Entonces** el sistema deniega el acceso (BR-005).

---

## 8. Caso exitoso

**Escenario:** el Administrador registra un centro médico.

| Paso | Detalle |
|---|---|
| Entrada | El Administrador abre "Gestionar centros", elige "Nuevo centro" e ingresa nombre "Centro Norte", dirección y teléfono. |
| Validación | El sistema verifica campos obligatorios y que el nombre no exista. |
| Procesamiento | Guarda el centro con estado activo. |
| Resultado | "Centro Norte" aparece en el listado y como opción para el paciente al buscar disponibilidad. |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Campos obligatorios vacíos | Guardar | Mensaje de campos faltantes | No se crea ni modifica el centro |
| E-02 | Nombre de centro ya existente | Guardar | Registro rechazado | Centro existente |
| E-03 | Edición con campos obligatorios vacíos | Guardar | Cambio rechazado | Datos previos del centro |
| E-04 | Usuario sin rol de Administrador | Abrir la gestión | Acceso denegado | Ningún centro |
| E-05 | Intento de eliminar un centro | — | No es posible; solo se desactiva | Centro y sus registros asociados |

---

## 10. Integridad / No modificación

Si una operación falla:

- No se crea el centro ni se guarda ninguna modificación parcial.
- No se alteran médicos, horarios ni citas asociados al centro.

Al desactivar un centro:

- No se elimina ni se modifica ningún médico, horario ni cita existente.
- Las citas anteriores se conservan íntegras.

---

## 11. Gherkin / BDD

```gherkin
Feature: Gestionar centros médicos

  Scenario: Administrador registra un centro médico
    Given el Administrador está autenticado
    When completa nombre, dirección y teléfono y guarda
    Then el centro queda registrado y activo
    And aparece como opción para el paciente

  Scenario: Registro con campos obligatorios vacíos
    Given el Administrador está registrando un centro
    When deja vacío un campo obligatorio y guarda
    Then el sistema indica los campos faltantes
    And no registra el centro

  Scenario: Registro con nombre repetido
    Given ya existe un centro con el nombre "Centro Sur"
    When el Administrador intenta registrar otro centro con el nombre "Centro Sur"
    Then el sistema rechaza el registro

  Scenario: Editar un centro
    Given existe un centro
    When el Administrador modifica su dirección y guarda
    Then los cambios se guardan

  Scenario: Desactivar un centro conserva sus citas
    Given existe un centro activo
    When el Administrador lo desactiva
    Then deja de ofrecerse para nuevas reservas
    And sus citas anteriores se conservan

  Scenario: Reactivar un centro
    Given existe un centro desactivado
    When el Administrador lo activa
    Then vuelve a aparecer como opción para el paciente

  Scenario: No es posible eliminar centros
    Given el Administrador consulta el detalle de un centro
    When revisa las acciones disponibles
    Then no existe la opción de eliminar

  Scenario: Solo el Administrador gestiona centros
    Given un usuario autenticado con rol distinto de Administrador
    When intenta abrir la gestión de centros
    Then el sistema deniega el acceso
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Obligatoriedad de cada campo (dirección, teléfono) y formatos | Pendiente de definición |
| Unicidad del nombre del centro | Pendiente de definición |
| Si el sistema limita a dos centros o permite registrar más | Pendiente de definición |
| Qué ocurre con los médicos, horarios y citas Confirmadas futuras al desactivar un centro | Pendiente de definición |
| Si los dos centros tienen datos iniciales cargados al instalar o los registra el Administrador | Pendiente de definición |
