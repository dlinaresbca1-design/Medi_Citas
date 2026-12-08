# HU-005 — Registrar y editar pacientes

> **Como** miembro del Personal administrativo,
> **quiero** registrar pacientes, buscarlos por nombre o documento y editar sus datos,
> **para** poder reservarles citas cuando acuden o llaman al centro médico, sin que el paciente deba crear antes una cuenta por su cuenta.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-005 |
| Título | Registrar y editar pacientes |
| Módulo | Pacientes |
| Actor principal | Personal administrativo **[P]** |
| Prioridad | Alta **[P]** (FR-005) |
| Estimación | 3 Story Points — *Justificación:* registro, edición y búsqueda de pacientes con validaciones de obligatoriedad y unicidad del documento; reutiliza los campos y reglas de HU-004 y no incluye captcha ni bloqueo. Complejidad baja-media. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-005 · F-03 → O-01, O-03 → P-01, P-04 · BR-006, BR-008, BR-010 · CU-02 (flujo "Busca o registra al paciente").

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Personal administrativo | [P] |
| Necesidad | Registrar y editar pacientes; buscarlos por nombre o documento | [P] |
| Valor | Atender presencial o telefónicamente a pacientes sin cuenta y agilizar la reserva (P-04, O-03); centralizar datos (O-01) | [P] |
| Módulo | Pacientes (F-03) | [P] |
| Datos | Mismos que HU-004, "a nombre del paciente": nombres, apellidos, documento de identidad, correo, teléfono (y usuario y contraseña según se defina) | [P] "igual que FR-004" |
| Documento único | Heredado de FR-004: documento ya existente se rechaza | [P] / [I] |
| Resultado esperado | El paciente queda disponible para reservar citas | [P] |
| Búsqueda | Por nombre o documento | [P] |
| Límite del rol | No accede a información clínica | [P] (BR-006) |
| Los registros no se eliminan | BR-008 citada en FR-005 | [P] |
| Si se crea cuenta de usuario (usuario y contraseña) para el paciente registrado por el personal | FR-005 dice "igual que FR-004" pero la aceptación habla de un "paciente sin cuenta" | [PEND] |
| Si se exige captcha al personal | NFR-014 lo aplica al registro y al inicio de sesión del paciente; no se menciona para el personal | [I] no se exige / [PEND] |
| Si el personal puede desactivar pacientes | FR-005 solo menciona registrar y editar | [PEND] |
| Si el personal puede editar el documento de identidad | No definido | [PEND] |
| Tipo de coincidencia de la búsqueda (parcial o exacta) | No definido | [PEND] |
| Convivencia con el autorregistro (HU-004) cuando el documento ya existe | No definida | [PEND] |

---

## 3. Precondiciones

- El Personal administrativo tiene sesión iniciada (HU-001) y su rol le permite registrar pacientes (HU-002, BR-006).
- Para editar: el paciente ya está registrado.

---

## 4. Reglas de negocio

### RN-01 — Registro de pacientes por el Personal administrativo (BR-006)
El Personal administrativo registra pacientes y asiste en la reserva y gestión de citas; no accede a información clínica.

### RN-02 — Documento de identidad único
No puede registrarse un paciente cuyo documento de identidad ya exista (regla de FR-004, aplicable por "igual que FR-004").

### RN-03 — Sin eliminación (BR-008)
Los registros no se eliminan; el Personal administrativo registra y edita, no elimina pacientes **[I]**.

### RN-04 — Solo datos personales visibles
En la búsqueda y la edición solo se muestran datos personales y de contacto; nunca información clínica (BR-006, BR-011).

### RN-05 — Paciente disponible para reservar
Un paciente registrado queda disponible para que se le reserve una cita (FR-005, aceptación; HU-012).

---

## 5. Descripción funcional

1. **Qué hace:** permite al Personal administrativo registrar un paciente nuevo, buscar pacientes por nombre o documento y editar los datos de un paciente registrado.
2. **Datos que introduce:** nombres, apellidos, documento de identidad, correo y teléfono del paciente (más usuario y contraseña si se define crear cuenta, ver pendientes). Para buscar: nombre o documento.
3. **Datos que consulta:** el listado de pacientes coincidentes con sus datos personales y de contacto.
4. **Validaciones:**
   - Campos obligatorios completos.
   - Documento de identidad no registrado previamente.
   - Correo con formato válido **[I]**.
5. **Resultado exitoso:** el paciente queda registrado (o con sus datos actualizados) y disponible para reservarle citas.
6. **Resultado ante error:** se informa el motivo del rechazo (campos faltantes, documento ya existente, etc.) y no se crea ni modifica nada.
7. **Información que se actualiza:** el registro del paciente. No se modifican citas, información clínica ni otros usuarios.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El personal debe autenticarse. |
| HU-002 Restringir acceso por rol | Garantiza que solo el Personal administrativo acceda y que no vea información clínica. |
| HU-004 Autorregistro y actualización de datos del paciente (relacionada) | Comparten campos y reglas (documento único); deben resolverse juntas las pendientes sobre la cuenta del paciente. |
| HU-012 Reservar cita asistida (dependiente de esta HU) | Necesita pacientes registrados para reservarles citas. |

---

## 7. Criterios de aceptación

### CA-01 — Registro exitoso de un paciente
**Dado que** un paciente no está registrado
**Cuando** el Personal administrativo completa los datos obligatorios con un documento no registrado y guarda
**Entonces** el paciente queda registrado y disponible para reservarle citas.

### CA-02 — Campos obligatorios incompletos
**Dado que** el Personal administrativo está registrando un paciente
**Cuando** deja vacío algún campo obligatorio y guarda
**Entonces** el sistema indica los campos faltantes y no registra al paciente.

### CA-03 — Documento de identidad ya existente
**Dado que** ya existe un paciente con el documento "1234567"
**Cuando** el personal intenta registrar otro con ese documento
**Entonces** el sistema rechaza el registro y no crea un paciente duplicado.

### CA-04 — Buscar paciente por nombre
**Dado que** existen pacientes registrados
**Cuando** el personal busca por nombre
**Entonces** el sistema lista los pacientes coincidentes con sus datos personales.

### CA-05 — Buscar paciente por documento
**Dado que** existe un paciente con el documento "7654321"
**Cuando** el personal busca por ese documento
**Entonces** el sistema muestra al paciente correspondiente.

### CA-06 — Búsqueda sin resultados
**Dado que** no existe ningún paciente que coincida
**Cuando** el personal realiza la búsqueda
**Entonces** el sistema informa que no hay resultados y permite registrar un paciente nuevo.

### CA-07 — Edición exitosa
**Dado que** existe un paciente registrado
**Cuando** el personal modifica sus datos editables y guarda
**Entonces** los cambios se guardan y se muestran actualizados.

### CA-08 — Edición con datos inválidos
**Dado que** el personal está editando un paciente
**Cuando** deja vacío un campo obligatorio o ingresa un correo con formato inválido y guarda
**Entonces** el sistema rechaza el cambio y conserva los datos anteriores.

### CA-09 — Sin acceso a información clínica
**Dado que** el personal consulta o edita un paciente
**Cuando** revisa la información mostrada
**Entonces** solo ve datos personales y de contacto, sin información clínica (BR-006).

### CA-10 — No existe eliminación de pacientes
**Dado que** el personal consulta el detalle de un paciente
**Cuando** revisa las acciones disponibles
**Entonces** no hay opción de eliminarlo.

### CA-11 — Acceso restringido al Personal administrativo
**Dado que** un usuario con rol Médico, Contabilidad o Paciente está autenticado
**Cuando** intenta registrar o buscar pacientes por esta función
**Entonces** el sistema deniega el acceso.

---

## 8. Caso exitoso

**Escenario:** una persona llama al centro y no tiene cuenta.

| Paso | Detalle |
|---|---|
| Entrada | El personal busca por documento "5551234" y no encuentra resultados; elige "Registrar paciente" e ingresa nombres, apellidos, documento, correo y teléfono. |
| Validación | El sistema verifica campos obligatorios, formato del correo y que el documento no exista. |
| Procesamiento | Guarda al paciente. |
| Resultado | El paciente queda registrado y disponible; el personal puede continuar con la reserva asistida (HU-012). Si luego el paciente corrige su teléfono, el personal lo edita y guarda. |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Campos obligatorios vacíos | Guardar registro | Mensaje de campos faltantes | No se crea el paciente |
| E-02 | Documento ya registrado | Guardar registro | Registro rechazado | Paciente existente |
| E-03 | Correo con formato inválido | Guardar registro o edición | Mensaje de formato inválido | No se crea el paciente; en edición se conservan los datos anteriores |
| E-04 | Edición con campos obligatorios vacíos | Guardar | Cambio rechazado | Datos previos del paciente |
| E-05 | Búsqueda sin coincidencias | Buscar | Mensaje de sin resultados | Ningún dato |
| E-06 | Usuario sin rol de Personal administrativo | Abrir la función | Acceso denegado | Ningún paciente |

---

## 10. Integridad / No modificación

Si el registro falla:

- No se crea el paciente ni queda un registro parcial.
- No se modifican pacientes existentes, citas ni información clínica.

Si la edición falla:

- Se conservan íntegramente los datos anteriores del paciente.
- No se modifican citas ni el historial del paciente.

Ninguna operación de esta HU elimina pacientes ni modifica información clínica.

---

## 11. Gherkin / BDD

```gherkin
Feature: Registrar y editar pacientes

  Scenario: Personal administrativo registra un paciente nuevo
    Given un paciente que no está registrado
    When el Personal administrativo completa los datos obligatorios con un documento no registrado y guarda
    Then el paciente queda registrado
    And está disponible para reservarle citas

  Scenario: Registro con campos obligatorios incompletos
    Given el Personal administrativo está registrando un paciente
    When deja vacío un campo obligatorio y guarda
    Then el sistema indica los campos faltantes
    And no registra al paciente

  Scenario: Registro con documento ya existente
    Given ya existe un paciente con el documento "1234567"
    When el personal intenta registrar otro paciente con el documento "1234567"
    Then el sistema rechaza el registro

  Scenario: Búsqueda de paciente por nombre
    Given existen pacientes registrados
    When el personal busca por nombre
    Then el sistema lista los pacientes coincidentes

  Scenario: Búsqueda de paciente por documento
    Given existe un paciente con el documento "7654321"
    When el personal busca por ese documento
    Then el sistema muestra al paciente correspondiente

  Scenario: Búsqueda sin resultados
    Given no existe ningún paciente que coincida
    When el personal realiza la búsqueda
    Then el sistema informa que no hay resultados
    And permite registrar un paciente nuevo

  Scenario: Edición exitosa de un paciente
    Given existe un paciente registrado
    When el personal modifica sus datos editables y guarda
    Then los cambios se guardan

  Scenario: Edición con datos inválidos
    Given el personal edita un paciente
    When ingresa un correo con formato inválido y guarda
    Then el sistema rechaza el cambio
    And conserva los datos anteriores

  Scenario: El personal no accede a información clínica
    Given el personal consulta un paciente
    When revisa la información mostrada
    Then solo ve datos personales y de contacto

  Scenario: Rol no autorizado
    Given un usuario con rol Médico, Contabilidad o Paciente
    When intenta registrar o buscar pacientes por esta función
    Then el sistema deniega el acceso
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Si al registrar un paciente se crea también su cuenta de usuario (usuario y contraseña) o queda sin cuenta | Pendiente de definición |
| Cómo obtiene cuenta propia un paciente registrado por el personal (relación con HU-004: documento ya existente) | Pendiente de definición; resolver junto con HU-004 |
| Lista exacta de campos obligatorios y editables | Pendiente de definición |
| Si el personal puede editar el documento de identidad | Pendiente de definición |
| Si el personal puede desactivar pacientes | Pendiente de definición |
| Si la búsqueda por nombre es parcial o exacta, y si distingue mayúsculas o acentos | Pendiente de definición |
| Si se exige captcha al personal al registrar pacientes (se asume que no) | Pendiente de confirmación |
| Reglas de formato del documento, teléfono y correo | Pendiente de definición |
