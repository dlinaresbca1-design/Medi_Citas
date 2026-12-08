# HU-024 — Restablecer contraseña por correo

> **Como** usuario de MediCita (Paciente, Personal administrativo, Médico, Administrador o Contabilidad),
> **quiero** restablecer mi contraseña mediante un enlace enviado a mi correo registrado,
> **para** recuperar el acceso a mi cuenta si olvido mi contraseña, sin depender de otra persona y sin comprometer la seguridad de mi cuenta.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-024 |
| Título | Restablecer contraseña por correo |
| Módulo | Accesos y usuarios |
| Actor principal | Todos los usuarios; la extensión a usuarios internos es propuesta aceptada **[P]** / **[PR]** (FR-024) |
| Prioridad | Media **[P]** (FR-024) |
| Estimación | 5 Story Points — *Justificación:* integración con el servicio de correo saliente, generación de enlaces de un solo uso con vencimiento, definición de nueva contraseña con hash y varias reglas de seguridad (sin revelar si el correo existe, invalidación del enlace). **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-024 · F-01 → O-06 → P-01 · BR-010 · NFR-003, NFR-006 · SRS 5.3 y 5.4 (correo saliente) · R-05 · CU-07.

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Todos los usuarios (pacientes y usuarios internos) | [P] / [PR] |
| Necesidad | Restablecer la contraseña por correo | [P] |
| Valor | Recuperar el acceso de forma segura y proteger los datos (O-06) | [P] |
| Módulo | Accesos y usuarios (F-01) | [P] |
| Precondición | Usuario activo con correo registrado | [P] |
| Entrada | Correo | [P] |
| Proceso | Envía un enlace de un solo uso y con vencimiento; permite definir una nueva contraseña | [P] |
| Salida | Contraseña actualizada | [P] |
| Un enlace usado o vencido se rechaza | Sí | [P] (aceptación) |
| El enlace es de un solo uso y vence en un plazo definido: 60 minutos | Sí | [PR] (NFR-006) |
| La nueva contraseña se almacena cifrada con hash | Sí | [PR] (NFR-003) |
| El correo se usa solo para restablecer contraseña; las notificaciones y recordatorios de citas están fuera de alcance | Sí | [P] (SRS 1.2) |
| Servicio de correo saliente: SMTP del hosting o proveedor con plan gratuito | Sí | [P] confirmado (SRS 5.3) |
| Comunicación segura con HTTPS y SMTP cifrado | Sí | [PR] (NFR-004, SRS 5.4) |
| Riesgo de que el correo gratuito falle o tenga límites | Sí | [P] (R-05) |
| La respuesta no revela si el correo está registrado | Coherente con no revelar qué dato falló al iniciar sesión (FR-001) | [I] |
| Un usuario desactivado no puede restablecer su contraseña | FR-024 exige usuario activo | [P] / [I] |
| Un enlace nuevo invalida los enlaces anteriores del mismo usuario | Práctica de seguridad habitual | [I] / [PEND] |
| El enlace no contiene la contraseña ni datos personales | Práctica de seguridad habitual | [I] |
| Reglas de la nueva contraseña (longitud, complejidad) | No definidas (pendiente desde HU-003 y HU-004) | [PEND] |
| Si el correo es único entre usuarios | No definido (pendiente desde HU-003 y HU-004) | [PEND] |
| Si el restablecimiento exige captcha o tiene límite de solicitudes por tiempo | No definido (NFR-014 aplica al inicio de sesión y al registro del paciente) | [PEND] |
| Si se cierran las sesiones abiertas al cambiar la contraseña | No definido | [PEND] |
| Si se envía un aviso al correo tras el cambio de contraseña | No definido; notificaciones fuera de alcance | [PEND] |

---

## 3. Precondiciones

- El usuario tiene una cuenta activa con un correo registrado (HU-003, HU-004).
- El servicio de correo saliente está disponible (SRS 5.3).
- El usuario no necesita tener sesión iniciada para solicitar el restablecimiento.

---

## 4. Reglas de negocio

### RN-01 — Enlace de un solo uso y con vencimiento (NFR-006)
El enlace de restablecimiento solo puede usarse una vez y vence en un plazo definido (propuesta: 60 minutos).

### RN-02 — Usuario activo con correo registrado (FR-024)
Solo los usuarios activos con correo registrado reciben el enlace. Un usuario desactivado no puede restablecer su contraseña.

### RN-03 — Enlace usado o vencido se rechaza
Un enlace ya usado o vencido no permite definir una nueva contraseña (FR-024).

### RN-04 — Contraseña protegida (NFR-003)
La nueva contraseña se almacena cifrada con hash y nunca en texto plano. No se envía por correo.

### RN-05 — Sin revelar la existencia del correo
La respuesta a la solicitud no indica si el correo ingresado está o no registrado **[I]**.

### RN-06 — Acceso por rol sin cambios (BR-010)
Restablecer la contraseña no modifica el rol ni los permisos del usuario.

### RN-07 — Uso exclusivo del correo (SRS 1.2)
El correo se usa únicamente para el restablecimiento de contraseña; no se envían notificaciones ni recordatorios de citas.

---

## 5. Descripción funcional

1. **Qué hace:** permite a un usuario que olvidó su contraseña solicitar un enlace por correo y definir una nueva contraseña.
2. **Flujo:**
   - **Solicitud:** el usuario ingresa su correo desde la pantalla de inicio de sesión.
   - **Envío:** si el correo corresponde a un usuario activo, el sistema envía un enlace de un solo uso con vencimiento. Siempre muestra el mismo mensaje genérico, exista o no el correo.
   - **Definición:** el usuario abre el enlace, ingresa la nueva contraseña (y su confirmación **[I]**) y guarda.
3. **Datos que introduce:** el correo (solicitud); la nueva contraseña y su confirmación (definición).
4. **Validaciones:**
   - El correo tiene formato válido **[I]**.
   - Para enviar: el correo pertenece a un usuario activo.
   - Para definir: el enlace es válido, no está usado ni vencido.
   - La nueva contraseña cumple las reglas definidas y coincide con su confirmación **[PEND]**.
5. **Resultado exitoso:** la contraseña queda actualizada (cifrada), el enlace deja de ser válido y el usuario puede iniciar sesión con la nueva contraseña (HU-001).
6. **Resultado ante error:** se informa el motivo (enlace inválido, usado o vencido; contraseña no válida) y no se modifica la contraseña actual.
7. **Información que se actualiza:** la contraseña del usuario y el estado del enlace (usado). No se modifican rol, estado ni citas.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-003 Gestionar usuarios | Mantiene el correo y el estado activo/inactivo de los usuarios internos. |
| HU-004 Autorregistro y actualización de datos del paciente y HU-005 Registrar y editar pacientes | Registran el correo de los pacientes. |
| HU-001 Iniciar y cerrar sesión | Es el punto de entrada ("¿Olvidó su contraseña?") y donde se usa la nueva contraseña. |
| Servicio de correo saliente (SRS 5.3) | Envía el enlace de restablecimiento; sin él la función no puede operar. |
| Usuario Administrador inicial (SRS 6.2) | Su correo debe poder registrarse para que también pueda restablecer su contraseña. |

---

## 7. Criterios de aceptación

### CA-01 — Solicitud exitosa
**Dado que** un usuario activo tiene un correo registrado
**Cuando** solicita restablecer su contraseña con ese correo
**Entonces** recibe un enlace de restablecimiento en su correo.

### CA-02 — Definir una nueva contraseña
**Dado que** el usuario abrió un enlace válido
**Cuando** ingresa una nueva contraseña válida y guarda
**Entonces** su contraseña queda actualizada y puede iniciar sesión con ella.

### CA-03 — Enlace de un solo uso
**Dado que** un enlace ya se usó para cambiar la contraseña
**Cuando** se intenta usar de nuevo
**Entonces** el sistema lo rechaza.

### CA-04 — Enlace vencido
**Dado que** un enlace superó su plazo de validez
**Cuando** el usuario lo abre
**Entonces** el sistema lo rechaza e indica que debe solicitar uno nuevo.

### CA-05 — Vencimiento en 60 minutos
**Dado que** se envió un enlace de restablecimiento
**Cuando** pasan más de 60 minutos sin usarlo
**Entonces** el enlace deja de ser válido (NFR-006).

### CA-06 — Correo no registrado
**Dado que** se solicita el restablecimiento con un correo que no está registrado
**Cuando** se envía la solicitud
**Entonces** el sistema muestra el mismo mensaje genérico que con un correo registrado, no envía ningún enlace y no revela si el correo existe.

### CA-07 — Usuario desactivado
**Dado que** el usuario está desactivado
**Cuando** solicita restablecer su contraseña
**Entonces** el sistema no envía ningún enlace y muestra el mismo mensaje genérico.

### CA-08 — Contraseña protegida
**Dado que** el usuario definió una nueva contraseña
**Cuando** se inspecciona la base de datos
**Entonces** la contraseña aparece cifrada con hash y no en texto plano (NFR-003).

### CA-09 — Contraseña anterior deja de servir
**Dado que** el usuario restableció su contraseña
**Cuando** intenta iniciar sesión con la contraseña anterior
**Entonces** el sistema rechaza el acceso.

### CA-10 — Contraseña inválida o sin coincidencia
**Dado que** el usuario abrió un enlace válido
**Cuando** ingresa una contraseña que no cumple las reglas o que no coincide con su confirmación
**Entonces** el sistema rechaza el cambio, conserva la contraseña actual y mantiene válido el enlace hasta que venza o se use con éxito.

### CA-11 — Aplica a todos los roles
**Dado que** un usuario de cualquier rol (Paciente, Personal administrativo, Médico, Administrador o Contabilidad) está activo y tiene correo registrado
**Cuando** solicita restablecer su contraseña
**Entonces** el proceso funciona igual para todos.

### CA-12 — No cambia rol ni permisos
**Dado que** un usuario restableció su contraseña
**Cuando** inicia sesión con la nueva
**Entonces** conserva su mismo rol y los mismos permisos (BR-010).

### CA-13 — Nueva solicitud invalida el enlace anterior
**Dado que** un usuario solicitó dos enlaces seguidos
**Cuando** intenta usar el primero
**Entonces** el sistema lo rechaza y solo es válido el más reciente.

### CA-14 — Falla del servicio de correo
**Dado que** el servicio de correo no está disponible
**Cuando** el usuario solicita el restablecimiento
**Entonces** el sistema informa que no pudo procesar la solicitud y que reintente más tarde, sin cambiar la contraseña.

---

## 8. Caso exitoso

**Escenario:** una paciente olvidó su contraseña.

| Paso | Detalle |
|---|---|
| Entrada | María Rojas, en la pantalla de inicio de sesión, elige "¿Olvidó su contraseña?" e ingresa su correo registrado. |
| Validación | El sistema verifica que el correo tenga formato válido y pertenezca a un usuario activo. |
| Procesamiento | Genera un enlace de un solo uso con vencimiento de 60 minutos y lo envía por correo. Muestra el mensaje genérico de que, si el correo está registrado, recibirá un enlace. |
| Resultado | María abre el enlace dentro del plazo, define una nueva contraseña y guarda. El enlace queda inválido y puede iniciar sesión con la nueva contraseña (HU-001). |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Correo con formato inválido | Solicitar | Mensaje de formato no válido | Contraseña actual |
| E-02 | Correo no registrado | Solicitar | Mensaje genérico; no se envía correo | Ningún usuario |
| E-03 | Usuario desactivado | Solicitar | Mensaje genérico; no se envía correo | Cuenta y contraseña |
| E-04 | Enlace ya usado | Abrir el enlace | Enlace rechazado | Contraseña actual |
| E-05 | Enlace vencido | Abrir el enlace | Enlace rechazado; se invita a solicitar otro | Contraseña actual |
| E-06 | Enlace alterado o inexistente | Abrir el enlace | Enlace rechazado | Contraseña de cualquier usuario |
| E-07 | Nueva contraseña inválida o sin coincidencia con la confirmación | Guardar | Cambio rechazado | Contraseña actual |
| E-08 | Servicio de correo no disponible | Solicitar | Mensaje de error; reintentar más tarde | Contraseña actual |

---

## 10. Integridad / No modificación

Si la solicitud o el cambio fallan por cualquier motivo:

- La contraseña actual del usuario permanece sin cambios.
- No se modifica el rol, el estado, ni los datos del usuario.
- No se genera ningún efecto sobre las citas ni sobre otros usuarios.

Cuando el cambio se realiza:

- El enlace queda invalidado de inmediato y no puede reutilizarse.
- La nueva contraseña se guarda solo cifrada; nunca se envía ni se muestra.
- Ningún enlace permite cambiar la contraseña de un usuario distinto al que lo solicitó.

---

## 11. Gherkin / BDD

```gherkin
Feature: Restablecer contraseña por correo

  Scenario: Solicitud de restablecimiento exitosa
    Given un usuario activo con un correo registrado
    When solicita restablecer su contraseña con ese correo
    Then recibe un enlace de restablecimiento en su correo

  Scenario: Definir una nueva contraseña con un enlace válido
    Given el usuario abrió un enlace válido
    When ingresa una nueva contraseña válida y guarda
    Then su contraseña queda actualizada
    And puede iniciar sesión con ella

  Scenario: El enlace es de un solo uso
    Given un enlace ya se usó para cambiar la contraseña
    When se intenta usar de nuevo
    Then el sistema lo rechaza

  Scenario: El enlace vencido se rechaza
    Given un enlace superó su plazo de validez
    When el usuario lo abre
    Then el sistema lo rechaza
    And indica que debe solicitar uno nuevo

  Scenario: Correo no registrado
    Given se solicita el restablecimiento con un correo no registrado
    When se envía la solicitud
    Then el sistema muestra el mismo mensaje genérico
    And no envía ningún enlace
    And no revela si el correo existe

  Scenario: Usuario desactivado
    Given el usuario está desactivado
    When solicita restablecer su contraseña
    Then el sistema no envía ningún enlace

  Scenario: La contraseña se almacena cifrada
    Given el usuario definió una nueva contraseña
    When se inspecciona la base de datos
    Then la contraseña está cifrada con hash

  Scenario: La contraseña anterior deja de servir
    Given el usuario restableció su contraseña
    When intenta iniciar sesión con la contraseña anterior
    Then el sistema rechaza el acceso

  Scenario: Contraseña inválida o sin coincidencia
    Given el usuario abrió un enlace válido
    When ingresa una contraseña que no cumple las reglas o no coincide con su confirmación
    Then el sistema rechaza el cambio
    And conserva la contraseña actual

  Scenario: Una nueva solicitud invalida el enlace anterior
    Given un usuario solicitó dos enlaces seguidos
    When intenta usar el primero
    Then el sistema lo rechaza

  Scenario: Falla del servicio de correo
    Given el servicio de correo no está disponible
    When el usuario solicita el restablecimiento
    Then el sistema informa que no pudo procesar la solicitud
    And la contraseña no cambia
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Reglas de la nueva contraseña (longitud mínima, complejidad); pendiente desde HU-003 y HU-004 | Pendiente de definición |
| Unicidad del correo entre usuarios: si dos cuentas comparten correo, qué cuenta se restablece; pendiente desde HU-003 y HU-004 | Pendiente de definición |
| Si el restablecimiento exige captcha o tiene límite de solicitudes por tiempo para evitar abuso (NFR-014 cubre solo inicio de sesión y registro del paciente) | Pendiente de definición |
| Si al cambiar la contraseña se cierran las sesiones abiertas del usuario | Pendiente de definición |
| Si se envía un aviso al correo cuando la contraseña fue cambiada | Pendiente de definición (las notificaciones están fuera de alcance salvo este envío) |
| Confirmación del plazo de 60 minutos de NFR-006 (valor propuesto) | Pendiente de confirmación |
| Texto del correo y del mensaje genérico mostrado al usuario | Pendiente de definición |
| Qué ocurre si un usuario interno no tiene correo registrado (¿quién restablece su contraseña?, ¿el Administrador?) | Pendiente de definición |
