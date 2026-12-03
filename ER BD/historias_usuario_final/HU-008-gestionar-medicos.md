# HU-008 — Gestionar médicos

> **Como** Administrador de MediCita,
> **quiero** registrar y mantener a los médicos con su especialidad, su centro médico y su usuario de acceso,
> **para** que los pacientes puedan elegir médico al reservar y que cada médico atienda en un único centro y acceda a su propia agenda.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-008 |
| Título | Gestionar médicos |
| Módulo | Catálogos y disponibilidad |
| Actor principal | Administrador **[P]** |
| Prioridad | Alta **[P]** (FR-008) |
| Estimación | 3 Story Points — *Justificación:* registro y edición con datos personales, vínculo con tres entidades (especialidad, centro, usuario), regla de un único centro por médico y activación/desactivación. Complejidad media-baja. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-008 · F-06 → O-01, O-04 → P-01, P-03 · BR-004, BR-005, BR-008 · CU-05.

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Administrador | [P] |
| Necesidad | Gestionar médicos y asignar a cada uno a un único centro | [P] |
| Valor | Que el paciente elija médico y que la agenda de cada médico esté organizada (O-01, O-04) | [P] |
| Módulo | Catálogos y disponibilidad (F-06) | [P] |
| Datos | Datos personales y de contacto, especialidad, centro médico y usuario asociado | [P] |
| Cada médico pertenece a un único centro | Sí; impedir asignarlo a un segundo centro | [P] (BR-004) |
| Los médicos se desactivan, no se eliminan | Catálogos y usuarios se desactivan (BR-008); FR-008 cita BR-008 | [P] |
| Operaciones: crear, editar, activar y desactivar | FR-008 solo detalla la asignación al centro; se completa por analogía con FR-006 y FR-007 | [I] |
| Un médico tiene una sola especialidad | FR-008 dice "especialidad" en singular | [I] |
| El usuario asociado tiene rol Médico y se vincula a un solo médico | Coherente con FR-003, FR-017 y FR-018 | [I] |
| Un médico inactivo no se ofrece para nuevas reservas | Análogo a FR-007 | [I] |
| Lista exacta de datos personales y de contacto | No definida | [PEND] |
| Si el usuario asociado se crea en esta HU o se selecciona uno ya creado en HU-003 | No definido | [PEND] |
| Si se puede cambiar el centro de un médico ya registrado | No definido (BR-004 solo impide asignar un segundo centro) | [PEND] |
| Cambio de especialidad de un médico con citas existentes | No definido | [PEND] |
| Desactivar un médico con citas Confirmadas futuras | No definido | [PEND] |

---

## 3. Precondiciones

- El Administrador tiene sesión iniciada (HU-001) y su rol le permite gestionar médicos (HU-002, BR-005).
- Existen al menos un centro médico activo (HU-006) y una especialidad activa (HU-007) para asignar.
- El usuario con rol Médico existe o puede crearse (HU-003). *El orden está pendiente de definición.*
- Para editar, activar o desactivar: el médico ya está registrado.

---

## 4. Reglas de negocio

### RN-01 — Gestión reservada al Administrador (BR-005)
Solo el Administrador gestiona médicos.

### RN-02 — Un único centro por médico (BR-004)
Cada médico pertenece a un único centro médico. El sistema impide asignarlo a un segundo centro.

### RN-03 — Desactivar, no eliminar (BR-008)
Los médicos se desactivan, no se eliminan **[I]**, y sus registros (citas, atenciones) se conservan.

### RN-04 — Médico vinculado a especialidad, centro y usuario
Todo médico tiene una especialidad, un centro y un usuario asociado (FR-008).

### RN-05 — Médico inactivo no recibe nuevas reservas
Un médico desactivado no se ofrece para nuevas reservas **[I]**.

### RN-06 — Un usuario por médico
Un usuario asociado no puede vincularse a más de un médico **[I]**.

---

## 5. Descripción funcional

1. **Qué hace:** permite al Administrador registrar médicos, editar sus datos, asignarles especialidad, centro y usuario, y activarlos o desactivarlos. No existe la opción de eliminar.
2. **Datos que introduce:** datos personales y de contacto, especialidad, centro médico y usuario asociado.
3. **Datos que consulta:** el listado de médicos con su especialidad, centro y estado (activo/inactivo) **[I]**.
4. **Validaciones:**
   - Campos obligatorios completos.
   - Especialidad y centro seleccionados entre los existentes y activos.
   - El médico queda asignado a un único centro.
   - El usuario asociado existe, tiene rol Médico y no está vinculado a otro médico **[I]**.
5. **Resultado exitoso:** el médico queda guardado, asignado a su centro y especialidad, y disponible para que se le definan horarios (HU-009).
6. **Resultado ante error:** se informa el motivo y no se guarda ningún cambio.
7. **Información que se actualiza:** datos, vínculos y estado del médico. Al desactivar, no se modifican citas ni historial.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El Administrador debe autenticarse. |
| HU-002 Restringir acceso por rol | Garantiza que solo el Administrador gestione médicos. |
| HU-003 Gestionar usuarios | Provee el usuario con rol Médico que se asocia al médico. |
| HU-006 Gestionar centros médicos | El médico se asigna a un centro existente. |
| HU-007 Gestionar especialidades | El médico se registra con una especialidad existente. |
| HU-009 Gestionar horarios de atención (dependiente) | Los horarios se definen para médicos registrados. |
| HU-010, HU-011, HU-012, HU-017 (dependientes) | Disponibilidad, reserva y agenda necesitan médicos registrados. |

---

## 7. Criterios de aceptación

### CA-01 — Registrar un médico
**Dado que** el Administrador está autenticado y existen un centro y una especialidad activos
**Cuando** completa los datos del médico, selecciona especialidad, centro y usuario asociado, y guarda
**Entonces** el médico queda registrado, activo y asignado a ese único centro.

### CA-02 — Campos obligatorios
**Dado que** el Administrador está registrando un médico
**Cuando** deja vacío un campo obligatorio y guarda
**Entonces** el sistema indica los campos faltantes y no registra al médico.

### CA-03 — Un único centro por médico
**Dado que** un médico está registrado en un centro
**Cuando** se intenta asignarlo además a un segundo centro
**Entonces** el sistema lo impide y el médico conserva su centro original.

### CA-04 — Usuario asociado ya vinculado
**Dado que** un usuario ya está asociado a un médico
**Cuando** el Administrador intenta asociarlo a otro médico
**Entonces** el sistema rechaza la operación.

### CA-05 — Editar un médico
**Dado que** existe un médico registrado
**Cuando** el Administrador modifica sus datos de contacto y guarda
**Entonces** los cambios se guardan y se reflejan en el listado.

### CA-06 — Desactivar un médico
**Dado que** existe un médico activo con citas registradas
**Cuando** el Administrador lo desactiva
**Entonces** no se ofrece para nuevas reservas y sus citas e historial se conservan.

### CA-07 — Reactivar un médico
**Dado que** existe un médico desactivado
**Cuando** el Administrador lo activa
**Entonces** vuelve a ofrecerse para nuevas reservas.

### CA-08 — No existe eliminación
**Dado que** el Administrador consulta el detalle de un médico
**Cuando** revisa las acciones disponibles
**Entonces** no existe la opción de eliminarlo; solo editar y activar o desactivar.

### CA-09 — Acceso restringido al Administrador
**Dado que** un usuario con rol distinto de Administrador está autenticado
**Cuando** intenta abrir la gestión de médicos
**Entonces** el sistema deniega el acceso (BR-005).

---

## 8. Caso exitoso

**Escenario:** el Administrador registra a un médico nuevo.

| Paso | Detalle |
|---|---|
| Entrada | El Administrador abre "Gestionar médicos", elige "Nuevo médico" e ingresa nombres, apellidos y contacto; selecciona la especialidad "Pediatría", el centro "Centro Sur" y el usuario asociado "drlopez". |
| Validación | El sistema verifica campos obligatorios, que especialidad y centro estén activos y que el usuario tenga rol Médico y esté libre. |
| Procesamiento | Guarda al médico, asignado a un único centro y a su usuario. |
| Resultado | El médico aparece en el listado como activo. El Administrador puede definir sus horarios (HU-009) y los pacientes podrán elegirlo al reservar. |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Campos obligatorios vacíos | Guardar | Mensaje de campos faltantes | No se crea ni modifica el médico |
| E-02 | Asignación a un segundo centro | Guardar | Operación impedida | Centro original del médico |
| E-03 | Usuario asociado ya vinculado a otro médico, o sin rol Médico | Guardar | Operación rechazada | Médico y usuario existentes |
| E-04 | Centro o especialidad inactivos o inexistentes | Guardar | Selección rechazada | No se crea ni modifica el médico |
| E-05 | Usuario sin rol de Administrador | Abrir la gestión | Acceso denegado | Ningún médico |
| E-06 | Intento de eliminar un médico | — | No es posible; solo se desactiva | Médico y sus registros asociados |

---

## 10. Integridad / No modificación

Si una operación falla:

- No se crea el médico ni se guarda ninguna modificación parcial.
- No queda un médico asignado a dos centros, ni sin especialidad, centro o usuario asociado.
- No se alteran horarios, citas ni historial.

Al desactivar un médico:

- No se elimina ni modifica ninguna cita, atención ni historial.
- No se elimina su usuario asociado ni sus horarios.

---

## 11. Gherkin / BDD

```gherkin
Feature: Gestionar médicos

  Scenario: Administrador registra un médico
    Given el Administrador está autenticado
    And existen un centro y una especialidad activos
    When completa los datos del médico, selecciona especialidad, centro y usuario asociado, y guarda
    Then el médico queda registrado y activo
    And queda asignado a un único centro

  Scenario: Registro con campos obligatorios vacíos
    Given el Administrador está registrando un médico
    When deja vacío un campo obligatorio y guarda
    Then el sistema indica los campos faltantes
    And no registra al médico

  Scenario: Un médico no puede asignarse a un segundo centro
    Given un médico está registrado en un centro
    When se intenta asignarlo además a un segundo centro
    Then el sistema lo impide
    And el médico conserva su centro original

  Scenario: Usuario asociado ya vinculado a otro médico
    Given un usuario ya está asociado a un médico
    When el Administrador intenta asociarlo a otro médico
    Then el sistema rechaza la operación

  Scenario: Editar un médico
    Given existe un médico registrado
    When el Administrador modifica sus datos de contacto y guarda
    Then los cambios se guardan

  Scenario: Desactivar un médico conserva sus citas
    Given existe un médico activo con citas registradas
    When el Administrador lo desactiva
    Then no se ofrece para nuevas reservas
    And sus citas e historial se conservan

  Scenario: Reactivar un médico
    Given existe un médico desactivado
    When el Administrador lo activa
    Then vuelve a ofrecerse para nuevas reservas

  Scenario: No es posible eliminar médicos
    Given el Administrador consulta el detalle de un médico
    When revisa las acciones disponibles
    Then no existe la opción de eliminar

  Scenario: Solo el Administrador gestiona médicos
    Given un usuario autenticado con rol distinto de Administrador
    When intenta abrir la gestión de médicos
    Then el sistema deniega el acceso
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Lista exacta de datos personales y de contacto del médico y cuáles son obligatorios | Pendiente de definición |
| Si el usuario asociado se crea desde esta HU o debe existir antes (HU-003) | Pendiente de definición |
| Si se puede cambiar el centro de un médico ya registrado y qué ocurre con sus horarios y citas | Pendiente de definición |
| Si se puede cambiar la especialidad de un médico con citas existentes | Pendiente de definición |
| Qué ocurre con las citas Confirmadas futuras al desactivar un médico | Pendiente de definición |
| Si un médico puede tener más de una especialidad (se asume una sola) | Pendiente de confirmación |
| Cantidad esperada de médicos por centro | Pendiente de definición (riesgo R-06 del SRS) |
