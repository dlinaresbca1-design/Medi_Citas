# HU-004 — Autorregistro y actualización de datos del paciente

> **Como** paciente (o persona que desea serlo),
> **quiero** crear mi propia cuenta y mantener actualizados mis datos personales,
> **para** poder reservar y consultar mis citas por mi cuenta, sin depender de una llamada o de una visita al centro médico.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-004 |
| Título | Autorregistro y actualización de datos del paciente |
| Módulo | Pacientes |
| Actor principal | Paciente (visitante sin cuenta para el registro; paciente autenticado para la actualización) **[P]** |
| Prioridad | Alta **[P]** (FR-004) |
| Estimación | 5 Story Points — *Justificación:* dos flujos (registro y edición), 8 campos con validaciones, unicidad de documento, captcha accesible con bloqueo temporal y creación de cuenta con rol y contraseña protegida. Complejidad media. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-004 · F-03 → O-01, O-03 → P-01, P-04 · BR-010 · NFR-003, NFR-005, NFR-014 · CU-01 (requisito previo: cuenta de paciente).

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Paciente | [P] |
| Necesidad | Crear su cuenta y editar sus datos | [P] |
| Valor | Que el paciente reserve citas por sí mismo, reduciendo la carga del personal administrativo (P-04) y centralizando la información (O-01) | [P] |
| Módulo | Pacientes (F-03) | [P] |
| Datos de registro | Nombres, apellidos, documento de identidad, correo, teléfono, usuario, contraseña y captcha | [P]; el documento de identidad es [PR] |
| Rol de la cuenta creada | Paciente | [P] |
| Documento de identidad repetido | Se rechaza el registro | [P] |
| Captcha en el registro | Aplica al registro del paciente (aritmético, accesible, con bloqueo temporal tras 5 intentos fallidos seguidos) | [P] (NFR-014) |
| Campos obligatorios | "Datos obligatorios" sin lista explícita; se asumen todos los campos de registro | [I] |
| Contraseña cifrada con hash | Sí | [PR] (NFR-003) |
| Qué campos puede editar el paciente | El SRS dice "editar sus datos" sin precisar | [PEND] |
| Si el documento de identidad es editable | No definido | [PEND] |
| Reglas de la contraseña, formato del documento y del teléfono | No definidos | [PEND] |
| Unicidad de usuario y de correo | El SRS solo exige unicidad del documento; el usuario único se infiere por el inicio de sesión | [I] / [PEND] (correo) |
| Verificación del correo al registrarse | No definida | [PEND] |
| Si tras registrarse se inicia sesión automáticamente | No definido | [PEND] |
| Qué ocurre si el documento ya fue registrado por el Personal administrativo (HU-005) y el paciente aún no tiene cuenta | No definido (el rechazo por documento existente impediría crear la cuenta) | [PEND] |

---

## 3. Precondiciones

- **Registro:** la persona no tiene sesión iniciada y accede a la pantalla de registro mediante un navegador compatible (Chrome o Edge) por HTTPS.
- **Actualización:** el paciente tiene sesión iniciada (HU-001) con rol Paciente y solo puede editar sus propios datos.

---

## 4. Reglas de negocio

### RN-01 — Documento de identidad único
No puede registrarse un paciente cuyo documento de identidad ya exista (FR-004).

### RN-02 — Cuenta con rol Paciente
El registro crea una cuenta con el rol Paciente; el paciente no puede asignarse otro rol (BR-010, BR-005).

### RN-03 — Captcha obligatorio en el registro
El registro exige resolver un captcha aritmético sencillo en texto, compatible con lectores de pantalla. Tras 5 intentos fallidos seguidos, se aplica un bloqueo temporal (NFR-014). *La duración del bloqueo está pendiente de definición.*

### RN-04 — Contraseña protegida
La contraseña se almacena cifrada con hash y nunca en texto plano (NFR-003).

### RN-05 — Solo datos propios
El paciente solo puede ver y editar sus propios datos (BR-010).

### RN-06 — Nombre de usuario único
No pueden existir dos cuentas con el mismo nombre de usuario **[I]**.

---

## 5. Descripción funcional

1. **Qué hace:**
   - **Registro:** permite a un visitante crear su cuenta de paciente.
   - **Actualización:** permite al paciente autenticado modificar sus datos personales y de contacto.
2. **Datos que introduce:** nombres, apellidos, documento de identidad, correo, teléfono, usuario, contraseña y respuesta al captcha (en el registro). En la edición, los datos que se permita modificar.
3. **Validaciones:**
   - Todos los campos obligatorios completos.
   - Documento de identidad no registrado previamente.
   - Nombre de usuario no repetido **[I]**.
   - Correo con formato válido **[I]**.
   - Captcha resuelto correctamente.
   - Bloqueo temporal tras 5 fallos seguidos del captcha.
4. **Resultado exitoso:**
   - **Registro:** se crea la cuenta con rol Paciente y el paciente puede iniciar sesión (HU-001).
   - **Actualización:** los datos quedan guardados y visibles con el cambio.
5. **Resultado ante error:** se informa el motivo del rechazo (campos faltantes, documento ya existente, captcha incorrecto, etc.) y no se crea ni modifica ninguna cuenta.
6. **Información que se actualiza:** se crea el registro del paciente y su cuenta de usuario (registro) o se actualizan los datos del propio paciente (edición). No se modifican citas ni otros usuarios.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | Tras el registro, el paciente ingresa con su usuario, contraseña y captcha; la edición requiere sesión de paciente. |
| HU-002 Restringir acceso por rol | Garantiza que el paciente solo acceda a sus propios datos y que la cuenta creada tenga solo las funciones del rol Paciente. |
| HU-005 Registrar y editar pacientes (relacionada) | Comparte campos y reglas (documento único); define la convivencia entre pacientes registrados por el personal y pacientes con cuenta propia. |
| HU-011 Reservar cita (dependiente de esta HU) | Un paciente necesita cuenta para reservar por sí mismo. |

---

## 7. Criterios de aceptación

### CA-01 — Registro exitoso
**Dado que** un visitante no tiene cuenta
**Cuando** completa los datos obligatorios con un documento no registrado, un usuario disponible y resuelve el captcha, y confirma
**Entonces** se crea su cuenta con rol Paciente y puede iniciar sesión.

### CA-02 — Campos obligatorios incompletos
**Dado que** un visitante está en el formulario de registro
**Cuando** deja vacío algún campo obligatorio y confirma
**Entonces** el sistema indica los campos faltantes y no crea la cuenta.

### CA-03 — Documento de identidad ya existente
**Dado que** ya existe un paciente con el documento "1234567"
**Cuando** un visitante intenta registrarse con ese mismo documento
**Entonces** el sistema rechaza el registro y no crea la cuenta.

### CA-04 — Nombre de usuario repetido
**Dado que** ya existe una cuenta con el usuario "jperez"
**Cuando** un visitante intenta registrarse con ese usuario
**Entonces** el sistema rechaza el registro y solicita elegir otro.

### CA-05 — Captcha incorrecto en el registro
**Dado que** un visitante completó correctamente el formulario
**Cuando** responde mal el captcha
**Entonces** el sistema no procesa el registro y solicita resolver un captcha nuevo.

### CA-06 — Bloqueo tras 5 intentos fallidos
**Dado que** un visitante falló el captcha del registro 5 veces seguidas
**Cuando** intenta registrarse de nuevo
**Entonces** el sistema lo bloquea temporalmente e informa que debe esperar.

### CA-07 — Contraseña protegida
**Dado que** se creó una cuenta de paciente
**Cuando** se inspecciona la base de datos
**Entonces** la contraseña aparece cifrada con hash y no en texto plano.

### CA-08 — Actualización exitosa de datos propios
**Dado que** un paciente está autenticado
**Cuando** modifica sus datos editables y guarda
**Entonces** los cambios se guardan y se muestran actualizados.

### CA-09 — Actualización con datos inválidos
**Dado que** un paciente está editando sus datos
**Cuando** deja vacío un campo obligatorio o ingresa un correo con formato inválido y guarda
**Entonces** el sistema rechaza el cambio y conserva los datos anteriores.

### CA-10 — Edición solo de datos propios
**Dado que** un paciente está autenticado
**Cuando** intenta ver o editar los datos de otro paciente
**Entonces** el sistema deniega el acceso.

### CA-11 — Cuenta limitada al rol Paciente
**Dado que** un visitante completó su registro
**Cuando** ingresa por primera vez
**Entonces** accede solo a las funciones del rol Paciente y no puede asignarse otro rol.

---

## 8. Caso exitoso

**Escenario:** un visitante se registra y luego corrige su teléfono.

| Paso | Detalle |
|---|---|
| Entrada | María Rojas ingresa nombres, apellidos, documento "7654321", correo, teléfono, usuario "mrojas", contraseña y responde el captcha ("¿Cuánto es 5 + 2?" → 7). |
| Validación | El sistema verifica campos obligatorios, que el documento y el usuario no existan, el formato del correo y el captcha. |
| Procesamiento | Crea el paciente y su cuenta con rol Paciente, con la contraseña cifrada. |
| Resultado | María puede iniciar sesión (HU-001). Más tarde, ya autenticada, cambia su teléfono y guarda; el nuevo número queda registrado. |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Campos obligatorios vacíos | Confirmar registro | Mensaje de campos faltantes | No se crea paciente ni cuenta |
| E-02 | Documento ya registrado | Confirmar registro | Registro rechazado | Paciente existente y su cuenta |
| E-03 | Usuario ya existente | Confirmar registro | Registro rechazado | Cuenta existente |
| E-04 | Captcha incorrecto o vacío | Confirmar registro | Registro no procesado | No se crea paciente ni cuenta |
| E-05 | 5 fallos seguidos de captcha | Nuevo intento | Bloqueo temporal con aviso | No se crea paciente ni cuenta |
| E-06 | Correo con formato inválido | Registrar o guardar edición | Mensaje de formato inválido | No se crea cuenta; en edición se conservan los datos anteriores |
| E-07 | Edición con campos obligatorios vacíos | Guardar | Cambio rechazado | Datos previos del paciente |
| E-08 | Paciente intenta editar datos ajenos | Abrir o guardar datos de otro paciente | Acceso denegado | Datos del otro paciente |

---

## 10. Integridad / No modificación

Si el registro falla:

- No se crea el paciente ni la cuenta de usuario (sin registros parciales: no puede existir un paciente sin cuenta ni una cuenta sin paciente por un fallo intermedio).
- No se modifican pacientes, cuentas ni citas existentes.
- El documento y el nombre de usuario rechazados no quedan reservados.

Si la edición falla:

- Se conservan íntegramente los datos anteriores del paciente.
- No se modifican citas, rol ni estado de la cuenta.

---

## 11. Gherkin / BDD

```gherkin
Feature: Autorregistro y actualización de datos del paciente

  Scenario: Registro exitoso de un paciente
    Given un visitante sin cuenta
    When completa los datos obligatorios con un documento no registrado y un usuario disponible
    And resuelve correctamente el captcha
    Then se crea su cuenta con rol Paciente
    And puede iniciar sesión

  Scenario: Registro con campos obligatorios incompletos
    Given un visitante en el formulario de registro
    When deja vacío un campo obligatorio y confirma
    Then el sistema indica los campos faltantes
    And no crea la cuenta

  Scenario: Registro con documento ya existente
    Given ya existe un paciente con el documento "1234567"
    When un visitante intenta registrarse con el documento "1234567"
    Then el sistema rechaza el registro

  Scenario: Registro con usuario repetido
    Given ya existe una cuenta con el usuario "jperez"
    When un visitante intenta registrarse con el usuario "jperez"
    Then el sistema rechaza el registro

  Scenario: Captcha incorrecto en el registro
    Given un visitante completó correctamente el formulario
    When responde mal el captcha
    Then el sistema no procesa el registro
    And solicita resolver un captcha nuevo

  Scenario: Bloqueo temporal tras 5 fallos de captcha
    Given un visitante falló el captcha 5 veces seguidas
    When intenta registrarse nuevamente
    Then el sistema lo bloquea temporalmente

  Scenario: La contraseña se almacena cifrada
    Given se creó una cuenta de paciente
    When se inspecciona la base de datos
    Then la contraseña está cifrada con hash

  Scenario: Paciente actualiza sus datos
    Given un paciente autenticado
    When modifica sus datos editables y guarda
    Then los cambios se guardan y se muestran actualizados

  Scenario: Actualización con datos inválidos
    Given un paciente edita sus datos
    When ingresa un correo con formato inválido y guarda
    Then el sistema rechaza el cambio
    And conserva los datos anteriores

  Scenario: Paciente no puede editar datos de otro paciente
    Given un paciente autenticado
    When intenta ver o editar los datos de otro paciente
    Then el sistema deniega el acceso
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Lista exacta de campos obligatorios y de campos editables por el paciente | Pendiente de definición |
| Si el documento de identidad puede modificarse después del registro | Pendiente de definición |
| Reglas de contraseña, formato del documento de identidad y del teléfono | Pendiente de definición |
| Unicidad del correo electrónico | Pendiente de definición |
| Verificación del correo al registrarse | Pendiente de definición |
| Si el paciente inicia sesión automáticamente tras registrarse | Pendiente de definición |
| Cómo se crea la cuenta de un paciente cuyo documento ya fue registrado por el Personal administrativo (HU-005) sin cuenta propia | Pendiente de definición; conviene resolverlo junto con HU-005 |
| Cómo cambia el paciente su contraseña estando autenticado (el SRS solo define el restablecimiento por correo, HU-024) | Pendiente de definición |
| Duración del bloqueo temporal por captcha | Pendiente de definición |
