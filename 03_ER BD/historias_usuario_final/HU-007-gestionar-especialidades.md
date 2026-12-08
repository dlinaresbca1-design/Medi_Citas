# HU-007 — Gestionar especialidades

> **Como** Administrador de MediCita,
> **quiero** registrar, editar, activar y desactivar las especialidades médicas,
> **para** que los pacientes encuentren la atención que necesitan y que médicos, citas y reportes se organicen por especialidad.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-007 |
| Título | Gestionar especialidades |
| Módulo | Catálogos y disponibilidad |
| Actor principal | Administrador **[P]** |
| Prioridad | Alta **[P]** (FR-007) |
| Estimación | 2 Story Points — *Justificación:* catálogo simple con 2 campos, edición y activación/desactivación, sin cálculos ni integraciones. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-007 · F-05 → O-01 → P-01 · BR-005, BR-008 · CU-05.

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Administrador | [P] |
| Necesidad | Crear, editar, activar y desactivar especialidades | [P] |
| Valor | Centralizar el catálogo (O-01); permitir reservar y reportar por especialidad | [P] |
| Módulo | Catálogos y disponibilidad (F-05) | [P] |
| Datos | Nombre y descripción | [P] |
| Las especialidades se desactivan, no se eliminan | Sí | [P] (BR-008) |
| Una especialidad desactivada no se ofrece para nuevas reservas y las citas previas se conservan | Sí | [P] (FR-007, aceptación) |
| Nombre de especialidad único | No definido; se infiere por consistencia del catálogo | [I] / [PEND] |
| Obligatoriedad de la descripción | No definida | [PEND] |
| Efecto sobre médicos y horarios asociados al desactivar | No definido | [PEND] |
| Efecto sobre citas Confirmadas futuras al desactivar | No definido (solo se indica que no se ofrece para nuevas reservas) | [PEND] |
| Catálogo inicial de especialidades | No definido | [PEND] |

---

## 3. Precondiciones

- El Administrador tiene sesión iniciada (HU-001) y su rol le permite gestionar especialidades (HU-002, BR-005).
- Para editar, activar o desactivar: la especialidad ya existe.

---

## 4. Reglas de negocio

### RN-01 — Gestión reservada al Administrador (BR-005)
Solo el Administrador gestiona especialidades.

### RN-02 — Desactivar, no eliminar (BR-008)
Las especialidades se desactivan, no se eliminan.

### RN-03 — Especialidad desactivada
Una especialidad desactivada no se ofrece para nuevas reservas, y las citas previas se conservan (FR-007).

### RN-04 — Nombre único
No pueden existir dos especialidades con el mismo nombre **[I]**.

---

## 5. Descripción funcional

1. **Qué hace:** permite al Administrador crear especialidades, editar su nombre y descripción, y activarlas o desactivarlas. No existe la opción de eliminar.
2. **Datos que introduce:** nombre y descripción de la especialidad.
3. **Datos que consulta:** el listado de especialidades con su estado (activa/inactiva) **[I]**.
4. **Validaciones:**
   - Nombre obligatorio.
   - Nombre no repetido **[I]**.
5. **Resultado exitoso:** la especialidad queda guardada; si está activa, se ofrece al buscar disponibilidad y reservar, y puede asignarse a médicos.
6. **Resultado ante error:** se informa el motivo y no se guarda ningún cambio.
7. **Información que se actualiza:** nombre, descripción y estado de la especialidad. Al desactivar, no se modifican las citas existentes; solo deja de ofrecerse para nuevas reservas.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El Administrador debe autenticarse. |
| HU-002 Restringir acceso por rol | Garantiza que solo el Administrador gestione especialidades. |
| HU-008 Gestionar médicos (dependiente) | Cada médico se registra con una especialidad existente. |
| HU-010 Consultar disponibilidad y HU-011 Reservar cita (dependientes) | El paciente filtra y elige entre especialidades activas. |
| HU-021 Reporte de citas (dependiente) | Filtra y agrupa las citas por especialidad. |

---

## 7. Criterios de aceptación

### CA-01 — Registrar una especialidad
**Dado que** el Administrador está autenticado
**Cuando** ingresa el nombre y la descripción de una especialidad y guarda
**Entonces** la especialidad queda registrada y activa, disponible para asignarse a médicos y ofrecerse en las reservas.

### CA-02 — Nombre obligatorio
**Dado que** el Administrador está registrando una especialidad
**Cuando** deja el nombre vacío y guarda
**Entonces** el sistema indica que el nombre es obligatorio y no registra la especialidad.

### CA-03 — Nombre repetido
**Dado que** ya existe la especialidad "Pediatría"
**Cuando** el Administrador intenta registrar otra con el mismo nombre
**Entonces** el sistema rechaza el registro.

### CA-04 — Editar una especialidad
**Dado que** existe una especialidad
**Cuando** el Administrador modifica su descripción y guarda
**Entonces** los cambios se guardan y se reflejan en el listado.

### CA-05 — Desactivar una especialidad
**Dado que** existe una especialidad activa con citas registradas
**Cuando** el Administrador la desactiva
**Entonces** no se ofrece para nuevas reservas y las citas previas se conservan.

### CA-06 — Reactivar una especialidad
**Dado que** existe una especialidad desactivada
**Cuando** el Administrador la activa
**Entonces** vuelve a ofrecerse para nuevas reservas.

### CA-07 — No existe eliminación
**Dado que** el Administrador consulta el detalle de una especialidad
**Cuando** revisa las acciones disponibles
**Entonces** no existe la opción de eliminarla; solo editar y activar o desactivar.

### CA-08 — Acceso restringido al Administrador
**Dado que** un usuario con rol distinto de Administrador está autenticado
**Cuando** intenta abrir la gestión de especialidades
**Entonces** el sistema deniega el acceso (BR-005).

---

## 8. Caso exitoso

**Escenario:** el Administrador desactiva una especialidad.

| Paso | Detalle |
|---|---|
| Entrada | El Administrador abre "Gestionar especialidades", selecciona "Dermatología" y elige "Desactivar". |
| Validación | El sistema verifica que la especialidad exista y esté activa, y que quien opera sea Administrador. |
| Procesamiento | Cambia el estado de la especialidad a inactiva. |
| Resultado | "Dermatología" ya no aparece para nuevas reservas, y las citas anteriores se conservan en el historial. |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Nombre vacío | Guardar | Mensaje de campo obligatorio | No se crea ni modifica la especialidad |
| E-02 | Nombre ya existente | Guardar | Registro rechazado | Especialidad existente |
| E-03 | Edición con nombre vacío | Guardar | Cambio rechazado | Datos previos de la especialidad |
| E-04 | Usuario sin rol de Administrador | Abrir la gestión | Acceso denegado | Ninguna especialidad |
| E-05 | Intento de eliminar una especialidad | — | No es posible; solo se desactiva | Especialidad y sus citas asociadas |

---

## 10. Integridad / No modificación

Si una operación falla:

- No se crea la especialidad ni se guarda ninguna modificación parcial.
- No se alteran médicos, horarios ni citas asociados.

Al desactivar una especialidad:

- No se elimina ni se modifica ninguna cita previa.
- No se elimina la especialidad ni sus relaciones con médicos.

---

## 11. Gherkin / BDD

```gherkin
Feature: Gestionar especialidades

  Scenario: Administrador registra una especialidad
    Given el Administrador está autenticado
    When ingresa el nombre y la descripción de la especialidad y guarda
    Then la especialidad queda registrada y activa

  Scenario: Registro sin nombre
    Given el Administrador está registrando una especialidad
    When deja el nombre vacío y guarda
    Then el sistema indica que el nombre es obligatorio
    And no registra la especialidad

  Scenario: Registro con nombre repetido
    Given ya existe la especialidad "Pediatría"
    When el Administrador intenta registrar otra con el nombre "Pediatría"
    Then el sistema rechaza el registro

  Scenario: Editar una especialidad
    Given existe una especialidad
    When el Administrador modifica su descripción y guarda
    Then los cambios se guardan

  Scenario: Desactivar una especialidad conserva las citas previas
    Given existe una especialidad activa con citas registradas
    When el Administrador la desactiva
    Then no se ofrece para nuevas reservas
    And las citas previas se conservan

  Scenario: Reactivar una especialidad
    Given existe una especialidad desactivada
    When el Administrador la activa
    Then vuelve a ofrecerse para nuevas reservas

  Scenario: No es posible eliminar especialidades
    Given el Administrador consulta el detalle de una especialidad
    When revisa las acciones disponibles
    Then no existe la opción de eliminar

  Scenario: Solo el Administrador gestiona especialidades
    Given un usuario autenticado con rol distinto de Administrador
    When intenta abrir la gestión de especialidades
    Then el sistema deniega el acceso
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Obligatoriedad de la descripción y longitud máxima de los campos | Pendiente de definición |
| Unicidad del nombre de la especialidad | Pendiente de confirmación (se asume único) |
| Qué ocurre con los médicos y horarios asociados al desactivar una especialidad | Pendiente de definición |
| Qué ocurre con las citas Confirmadas futuras de una especialidad desactivada | Pendiente de definición |
| Catálogo inicial de especialidades (cuáles existen al instalar) | Pendiente de definición |
