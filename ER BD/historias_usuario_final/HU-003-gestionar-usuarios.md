# HU-003 — Gestionar usuarios

> **Como** Administrador de MediCita,
> **quiero** crear, editar, asignar rol y activar o desactivar usuarios,
> **para** controlar quién puede ingresar al sistema y con qué funciones, protegiendo los datos personales y clínicos sin perder los registros históricos.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-003 |
| Título | Gestionar usuarios |
| Módulo | Accesos y usuarios |
| Actor principal | Administrador **[P]** |
| Prioridad | Alta **[P]** (FR-003) |
| Estimación | 5 Story Points — *Justificación:* CRUD con 7 campos, asignación de rol, activación/desactivación sin eliminación, unicidad de usuario y protección de la contraseña con hash. Complejidad media; sin integraciones externas. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-003 · F-02 → O-06 → P-01 · BR-005, BR-008 · NFR-003 · A-01 (10 usuarios internos).

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Administrador | [P] |
| Necesidad | Crear, editar, asignar rol, activar y desactivar usuarios | [P] |
| Valor | Control de acceso por rol y protección de datos (O-06); conservación de registros | [P] |
| Módulo | Accesos y usuarios (F-02) | [P] |
| Datos | Nombres, apellidos, correo, teléfono, usuario, contraseña, rol | [P] |
| Roles asignables | Administrador, Personal administrativo, Médico, Contabilidad (usuarios internos); Paciente | [P] (SRS 1.5 y FR-002) |
| Volumen esperado | 10 usuarios internos; pacientes sin límite | [P] (A-01) |
| Los usuarios no se eliminan, se desactivan | Sí | [P] (BR-008) |
| Usuario Administrador inicial creado al instalar | Sí | [PR] (SRS 6.2) |
| Nombre de usuario único | Necesario para identificar a la persona al iniciar sesión | [I] |
| Correo obligatorio | Se usa para restablecer contraseña (FR-024: requiere correo registrado) | [I] |
| Reglas de la contraseña (longitud, complejidad) | No definidas | [PEND] |
| Unicidad del correo | No definida | [PEND] |
| Si el Administrador puede cambiar la contraseña de otro usuario | No definido | [PEND] |
| Efecto sobre una sesión ya abierta al desactivar | No definido | [PEND] |
| Desactivar a un médico con citas Confirmadas futuras | No definido | [PEND] |
| Desactivar al último Administrador activo o a uno mismo | No definido | [PEND] |
| Si el Administrador gestiona aquí las cuentas de pacientes | Los pacientes se registran en HU-004 y HU-005; no se detalla su gestión aquí | [PEND] |

---

## 3. Precondiciones

- El Administrador tiene sesión iniciada (HU-001) y su rol le permite gestionar usuarios (HU-002, BR-005).
- Para editar, asignar rol o activar/desactivar: el usuario ya existe.

---

## 4. Reglas de negocio

### RN-01 — Gestión reservada al Administrador (BR-005)
Solo el Administrador gestiona usuarios.

### RN-02 — Desactivar, no eliminar (BR-008)
Los usuarios se desactivan, no se eliminan. Al desactivar un usuario, sus registros se conservan.

### RN-03 — Usuario desactivado no ingresa (FR-001, FR-003)
Un usuario desactivado no puede iniciar sesión.

### RN-04 — Rol obligatorio
Cada usuario tiene un rol asignado, del que depende su acceso a funciones y datos (BR-010). Se asume un único rol por usuario **[I]**.

### RN-05 — Contraseña protegida (NFR-003)
La contraseña se almacena cifrada con hash; nunca en texto plano ni se muestra después de guardada.

### RN-06 — Nombre de usuario único
No pueden existir dos usuarios con el mismo nombre de usuario **[I]**.

### RN-07 — Rol Médico vinculado a un médico
Un usuario con rol Médico se asocia a un médico registrado (HU-008, FR-008: "usuario asociado") **[I]**.

---

## 5. Descripción funcional

1. **Qué hace:** permite al Administrador crear usuarios, editar sus datos, asignarles o cambiarles el rol y activarlos o desactivarlos. No existe la opción de eliminar.
2. **Datos que introduce:** nombres, apellidos, correo, teléfono, nombre de usuario, contraseña y rol (obligatorios para crear **[I]**). Al editar, modifica los datos permitidos; la contraseña se define al crear.
3. **Datos que consulta:** el listado de usuarios con su rol y estado (activo/inactivo) **[I]**.
4. **Validaciones:**
   - Campos obligatorios completos.
   - Nombre de usuario no repetido.
   - Correo con formato válido **[I]**.
   - Rol seleccionado entre los roles existentes.
5. **Resultado exitoso:** el usuario queda guardado con su rol y estado; si está activo, puede iniciar sesión con el acceso propio de su rol.
6. **Resultado ante error:** se muestra el motivo del rechazo y no se guarda ningún cambio.
7. **Información que se actualiza:** datos, rol y estado del usuario. Al desactivar, solo cambia el estado: los registros asociados (citas, atenciones, etc.) permanecen intactos.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El Administrador debe autenticarse; además, el estado activo/inactivo gestionado aquí determina quién puede ingresar. |
| HU-002 Restringir acceso por rol | Garantiza que solo el Administrador acceda a esta gestión y aplica el rol asignado. |
| Usuario Administrador inicial | Sin un Administrador creado en la instalación (SRS 6.2) no habría quién cree los demás usuarios. **[PR]** |
| HU-008 Gestionar médicos (relacionada) | El usuario con rol Médico se asocia a un médico registrado; el orden de creación queda por definir. |
| HU-024 Restablecer contraseña por correo (relacionada) | Usa el correo registrado aquí. |

---

## 7. Criterios de aceptación

### CA-01 — Crear usuario correctamente
**Dado que** el Administrador está autenticado
**Cuando** completa nombres, apellidos, correo, teléfono, usuario, contraseña y rol, y guarda
**Entonces** el usuario queda creado, activo y con el rol asignado, y puede iniciar sesión con acceso acorde a su rol.

### CA-02 — Campos obligatorios
**Dado que** el Administrador está creando un usuario
**Cuando** deja algún campo obligatorio vacío y guarda
**Entonces** el sistema indica los campos faltantes y no crea el usuario.

### CA-03 — Nombre de usuario repetido
**Dado que** ya existe un usuario con el nombre "mgarcia"
**Cuando** el Administrador intenta crear otro con ese mismo nombre de usuario
**Entonces** el sistema rechaza el registro y no crea el usuario.

### CA-04 — Editar usuario
**Dado que** existe un usuario
**Cuando** el Administrador modifica sus datos de contacto y guarda
**Entonces** los cambios se guardan y se reflejan en el listado.

### CA-05 — Asignar o cambiar rol
**Dado que** existe un usuario activo con un rol
**Cuando** el Administrador le asigna un rol distinto y guarda
**Entonces** desde su siguiente acceso, el usuario solo tiene las funciones del nuevo rol.

### CA-06 — Desactivar usuario
**Dado que** existe un usuario activo
**Cuando** el Administrador lo desactiva
**Entonces** el usuario no puede iniciar sesión y sus registros se conservan sin cambios.

### CA-07 — Reactivar usuario
**Dado que** existe un usuario desactivado
**Cuando** el Administrador lo activa
**Entonces** el usuario puede volver a iniciar sesión con su rol y conserva su historial.

### CA-08 — No existe eliminación
**Dado que** el Administrador consulta el detalle de un usuario
**Cuando** revisa las acciones disponibles
**Entonces** no hay opción para eliminarlo; solo editar y activar o desactivar.

### CA-09 — Contraseña protegida
**Dado que** el Administrador guardó un usuario con contraseña
**Cuando** se inspecciona la base de datos
**Entonces** la contraseña aparece cifrada con hash y no en texto plano.

### CA-10 — Acceso restringido al Administrador
**Dado que** un usuario con rol distinto de Administrador está autenticado
**Cuando** intenta abrir la gestión de usuarios
**Entonces** el sistema deniega el acceso (BR-005).

---

## 8. Caso exitoso

**Escenario:** el Administrador da de alta a una persona de Contabilidad.

| Paso | Detalle |
|---|---|
| Entrada | El Administrador abre "Gestionar usuarios", elige "Nuevo usuario" e ingresa nombres, apellidos, correo, teléfono, usuario "contabilidad1", contraseña y rol Contabilidad. |
| Validación | El sistema verifica que los campos obligatorios estén completos, que el usuario no exista y que el correo tenga formato válido. |
| Procesamiento | Guarda el usuario con la contraseña cifrada, rol Contabilidad y estado activo. |
| Resultado | El usuario aparece en el listado como activo y puede iniciar sesión para consultar y exportar reportes. |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Campos obligatorios vacíos | Guardar | Mensaje de campos faltantes | No se crea ni modifica el usuario |
| E-02 | Nombre de usuario ya existente | Guardar | Registro rechazado | Usuario existente y su contraseña |
| E-03 | Correo con formato inválido | Guardar | Mensaje de formato inválido | No se crea ni modifica el usuario |
| E-04 | Quien opera no es Administrador | Abrir la gestión | Acceso denegado | Ningún usuario |
| E-05 | Se intenta eliminar un usuario | — | No es posible: solo se desactiva | Usuario y sus registros |

---

## 10. Integridad / No modificación

Si una operación falla:

- No se crea el usuario ni se guarda ninguna modificación parcial (datos, rol o estado).
- No se altera la contraseña de ningún usuario.
- Los registros asociados (citas, atenciones médicas, historial) permanecen intactos.

Al desactivar un usuario, no se elimina ni se modifica ningún registro asociado; solo cambia su capacidad de iniciar sesión.

---

## 11. Gherkin / BDD

```gherkin
Feature: Gestionar usuarios

  Scenario: Administrador crea un usuario correctamente
    Given el Administrador está autenticado
    When completa nombres, apellidos, correo, teléfono, usuario, contraseña y rol, y guarda
    Then el usuario queda creado y activo con el rol asignado

  Scenario: Campos obligatorios vacíos
    Given el Administrador está creando un usuario
    When deja un campo obligatorio vacío y guarda
    Then el sistema indica los campos faltantes
    And no crea el usuario

  Scenario: Nombre de usuario repetido
    Given ya existe un usuario con el nombre "mgarcia"
    When el Administrador intenta crear otro con el nombre "mgarcia"
    Then el sistema rechaza el registro

  Scenario: Editar datos de un usuario
    Given existe un usuario
    When el Administrador modifica sus datos de contacto y guarda
    Then los cambios se guardan

  Scenario: Cambiar el rol de un usuario
    Given existe un usuario activo
    When el Administrador le asigna otro rol y guarda
    Then el usuario solo tiene las funciones del nuevo rol

  Scenario: Desactivar un usuario conserva sus registros
    Given existe un usuario activo
    When el Administrador lo desactiva
    Then el usuario no puede iniciar sesión
    And sus registros se conservan

  Scenario: Reactivar un usuario
    Given existe un usuario desactivado
    When el Administrador lo activa
    Then el usuario puede volver a iniciar sesión

  Scenario: No es posible eliminar usuarios
    Given el Administrador consulta el detalle de un usuario
    When revisa las acciones disponibles
    Then no existe la opción de eliminar

  Scenario: La contraseña se almacena cifrada
    Given el Administrador guardó un usuario con contraseña
    When se inspecciona la base de datos
    Then la contraseña está cifrada con hash

  Scenario: Solo el Administrador accede a la gestión de usuarios
    Given un usuario autenticado con rol distinto de Administrador
    When intenta abrir la gestión de usuarios
    Then el sistema deniega el acceso
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Reglas de la contraseña (longitud mínima, complejidad) | Pendiente de definición |
| Unicidad del correo electrónico entre usuarios | Pendiente de definición |
| Si el Administrador puede cambiar la contraseña de otro usuario o solo se usa HU-024 | Pendiente de definición |
| Qué ocurre con la sesión abierta de un usuario que se desactiva | Pendiente de definición |
| Desactivar a un médico con citas Confirmadas futuras | Pendiente de definición |
| Impedir desactivarse a sí mismo o al último Administrador activo | Pendiente de definición |
| Si el Administrador gestiona aquí las cuentas de pacientes o solo en HU-004 y HU-005 | Pendiente de definición |
| Orden de creación entre el usuario y el médico asociado (HU-008) | Pendiente de definición |
