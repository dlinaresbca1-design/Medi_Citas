# HU-001 — Iniciar y cerrar sesión

> **Como** usuario de MediCita (Paciente, Personal administrativo, Médico, Administrador o Contabilidad),
> **quiero** iniciar y cerrar sesión con mis credenciales,
> **para** acceder de forma segura solo a las funciones y datos que corresponden a mi rol, y proteger mi información personal y clínica.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-001 |
| Título | Iniciar y cerrar sesión |
| Módulo | Accesos y usuarios |
| Actor principal | Todos los usuarios: Paciente, Personal administrativo, Médico, Administrador, Contabilidad **[P]** |
| Prioridad | Alta **[P]** (FR-001) |
| Estimación | 5 Story Points — *Justificación:* complejidad media; incluye validación de credenciales, captcha aritmético accesible con bloqueo temporal, apertura de sesión según 5 roles y mensajes de error sin revelar datos. No hay integraciones externas (captcha local). **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-001 · F-01 → O-06 → P-01 · BR-010 · NFR-003, NFR-005, NFR-014 · CU-01 (paso inicial).

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Los cinco roles del sistema | [P] |
| Necesidad | Autenticarse y finalizar su sesión | [P] |
| Valor | Acceso seguro limitado al rol; protección de datos personales y clínicos (O-06) | [P] |
| Funcionalidad | Inicio y cierre de sesión | [P] |
| Módulo | Accesos y usuarios (F-01) | [P] |
| Datos de entrada | Nombre de usuario, contraseña y, solo si es paciente, captcha | [P] |
| Estado del usuario | Solo usuarios **activos** pueden ingresar | [P] (FR-001 y FR-003) |
| Mensaje de error | No revela cuál dato falló | [P] |
| Captcha para usuarios internos | No se exige (el SRS lo indica "si es paciente") | [I] |
| Cierre de sesión (detalle) | El SRS lo nombra en el título de FR-001 pero no detalla su comportamiento | [I] |
| Tiempo de expiración por inactividad | No definido | [PEND] |
| Duración del bloqueo tras 5 intentos fallidos | No definida | [PEND] |
| Pantalla destino por rol ("su panel") | Diseño visual a definir en etapa posterior (SRS 5.1) | [PEND] |

---

## 3. Precondiciones

- El usuario tiene una cuenta **activa** en el sistema (creada por el Administrador o por autorregistro del paciente).
- Para cerrar sesión: el usuario tiene una sesión iniciada.
- El usuario accede mediante navegador compatible (Chrome o Edge) por HTTPS.

---

## 4. Reglas de negocio

### RN-01 — Acceso según rol (BR-010)
El acceso a funciones y datos depende del rol del usuario; al iniciar sesión se abre la sesión con las funciones del rol correspondiente.

### RN-02 — Solo usuarios activos
Un usuario desactivado no puede iniciar sesión, y sus registros se conservan (FR-003, BR-008).

### RN-03 — Captcha obligatorio para pacientes
El inicio de sesión del paciente exige resolver un captcha (NFR-005). El captcha es una pregunta aritmética sencilla en texto, compatible con lectores de pantalla (NFR-014).

### RN-04 — Bloqueo temporal por intentos fallidos
Tras 5 intentos fallidos seguidos en el captcha del paciente se aplica un bloqueo temporal (NFR-014). *La duración del bloqueo está pendiente de definición.*

### RN-05 — Mensaje de error genérico
Ante credenciales incorrectas el sistema rechaza el acceso sin revelar cuál dato (usuario o contraseña) falló (FR-001).

### RN-06 — Contraseñas protegidas
Las contraseñas se almacenan cifradas con hash y nunca en texto plano (NFR-003). La comunicación usa HTTPS (NFR-004).

---

## 5. Descripción funcional

1. **Qué hace:** permite a cualquier usuario autenticarse para abrir una sesión y cerrarla cuando termine.
2. **Datos que introduce:** nombre de usuario y contraseña; si es paciente, además la respuesta al captcha aritmético.
3. **Validaciones:**
   - Nombre de usuario y contraseña obligatorios.
   - Las credenciales deben coincidir con una cuenta existente.
   - La cuenta debe estar activa.
   - Si es paciente, el captcha debe resolverse correctamente.
   - Si el paciente acumula 5 intentos fallidos seguidos, se bloquea temporalmente.
4. **Resultado exitoso:** se abre la sesión y el usuario accede a su panel con las funciones propias de su rol.
5. **Resultado ante error:** se rechaza el acceso con un mensaje genérico que no indica qué dato falló; no se abre sesión.
6. **Información que se actualiza:** solo el estado de la sesión (apertura/cierre) y el contador de intentos fallidos de captcha. No se modifican datos de usuario, pacientes ni citas.
7. **Cierre de sesión:** el usuario autenticado puede cerrar su sesión; tras hacerlo no puede acceder a funciones protegidas sin autenticarse de nuevo **[I]**.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-003 Gestionar usuarios | Los usuarios internos (Administrador, Personal administrativo, Médico, Contabilidad) y su estado activo/inactivo se crean y gestionan allí. |
| HU-004 Autorregistro y actualización de datos del paciente | Crea las cuentas de paciente que luego inician sesión con captcha. |
| HU-002 Restringir acceso por rol | Aplica la restricción de funciones una vez abierta la sesión (se implementa de forma complementaria). |
| HU-024 Restablecer contraseña por correo | Relacionada, no bloqueante: ofrece la salida cuando el usuario olvida su contraseña. |
| Usuario Administrador inicial | El SRS (6.2) prevé crearlo al instalar, para poder ingresar por primera vez **[PR]**. |

---

## 7. Criterios de aceptación

### CA-01 — Inicio de sesión exitoso de usuario interno
**Dado que** existe un usuario interno activo con credenciales válidas
**Cuando** ingresa su nombre de usuario y contraseña correctos
**Entonces** se abre su sesión y accede a su panel con las funciones de su rol, sin solicitar captcha.

### CA-02 — Inicio de sesión exitoso de paciente
**Dado que** existe un paciente activo con credenciales válidas
**Cuando** ingresa usuario, contraseña y resuelve correctamente el captcha
**Entonces** se abre su sesión y accede a su panel de paciente.

### CA-03 — Credenciales incorrectas
**Dado que** un usuario ingresa un nombre de usuario o contraseña incorrectos
**Cuando** intenta iniciar sesión
**Entonces** se rechaza el acceso con un mensaje genérico que no revela cuál dato falló y no se abre sesión.

### CA-04 — Captcha no resuelto o incorrecto (paciente)
**Dado que** un paciente ingresa credenciales correctas
**Cuando** no resuelve el captcha o responde incorrectamente
**Entonces** no se procesa el inicio de sesión y se le solicita resolver el captcha nuevamente.

### CA-05 — Bloqueo tras 5 intentos fallidos
**Dado que** un paciente falló el captcha 5 veces seguidas
**Cuando** intenta un nuevo inicio de sesión
**Entonces** el sistema lo bloquea temporalmente e informa que debe esperar antes de reintentar.

### CA-06 — Usuario desactivado
**Dado que** el Administrador desactivó una cuenta
**Cuando** ese usuario intenta iniciar sesión con credenciales correctas
**Entonces** se rechaza el acceso y sus registros permanecen sin cambios.

### CA-07 — Campos obligatorios vacíos
**Dado que** el usuario deja vacío el nombre de usuario o la contraseña
**Cuando** intenta iniciar sesión
**Entonces** el sistema indica que los campos son obligatorios y no se abre sesión.

### CA-08 — Acceso acorde al rol
**Dado que** un usuario inició sesión
**Cuando** accede al sistema
**Entonces** solo ve las opciones de menú y funciones de su rol (BR-010).

### CA-09 — Cierre de sesión
**Dado que** un usuario tiene una sesión iniciada
**Cuando** selecciona cerrar sesión
**Entonces** la sesión termina y, si intenta abrir una página protegida, es dirigido a la pantalla de inicio de sesión.

### CA-10 — Contraseña protegida
**Dado que** un usuario se registra o cambia su contraseña
**Cuando** se inspecciona la base de datos
**Entonces** la contraseña aparece cifrada con hash y no en texto plano (NFR-003).

---

## 8. Caso exitoso

**Escenario:** Paciente inicia y cierra sesión.

| Paso | Detalle |
|---|---|
| Entrada | El paciente "jperez" ingresa su usuario, su contraseña y responde el captcha aritmético (ej.: "¿Cuánto es 3 + 4?" → 7). |
| Validación | El sistema verifica que el usuario existe, está activo, la contraseña coincide y el captcha es correcto. |
| Procesamiento | El sistema abre la sesión con rol Paciente. |
| Resultado | El paciente ve su panel con las opciones de paciente. Al pulsar "Cerrar sesión", la sesión termina y vuelve a la pantalla de inicio de sesión. |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Usuario o contraseña incorrectos | Intentar iniciar sesión | Acceso rechazado con mensaje genérico | Datos del usuario, citas, pacientes; no se abre sesión |
| E-02 | Captcha vacío o incorrecto (paciente) | Intentar iniciar sesión | Inicio no procesado; se solicita captcha nuevo | Datos del usuario; no se abre sesión |
| E-03 | 5 intentos fallidos seguidos de captcha | Nuevo intento | Bloqueo temporal con aviso | Datos del usuario (la cuenta no se desactiva ni elimina) |
| E-04 | Cuenta desactivada | Intentar iniciar sesión | Acceso rechazado | Cuenta y registros asociados |
| E-05 | Campos obligatorios vacíos | Intentar iniciar sesión | Mensaje de campos obligatorios | Todo permanece igual; no se abre sesión |
| E-06 | Intento de acceder a una página protegida sin sesión | Abrir la dirección directamente | Redirección al inicio de sesión **[I]** | Ningún dato se expone |

---

## 10. Integridad / No modificación

Si el inicio de sesión falla por cualquier motivo (E-01 a E-05):

- No se abre sesión ni se concede acceso parcial a ninguna función.
- No se modifican datos de usuarios, pacientes, citas ni información clínica.
- No se desactiva ni elimina la cuenta; el bloqueo por captcha es solo temporal.
- No se revela información que permita saber si el usuario existe o cuál dato falló (RN-05).

Al cerrar sesión no se modifican los datos del usuario ni los registros que gestionó durante la sesión.

---

## 11. Gherkin / BDD

```gherkin
Feature: Iniciar y cerrar sesión

  Scenario: Usuario interno inicia sesión correctamente
    Given existe un usuario interno activo con credenciales válidas
    When ingresa su nombre de usuario y contraseña correctos
    Then se abre su sesión
    And accede a su panel con las funciones de su rol
    And no se le solicita captcha

  Scenario: Paciente inicia sesión correctamente con captcha
    Given existe un paciente activo con credenciales válidas
    When ingresa usuario, contraseña y resuelve correctamente el captcha
    Then se abre su sesión con rol Paciente

  Scenario: Credenciales incorrectas sin revelar el dato fallido
    Given un usuario ingresa credenciales incorrectas
    When intenta iniciar sesión
    Then se rechaza el acceso
    And el mensaje no indica si falló el usuario o la contraseña
    And no se abre sesión

  Scenario: Paciente no resuelve el captcha
    Given un paciente ingresa credenciales correctas
    When no resuelve el captcha o responde incorrectamente
    Then no se procesa el inicio de sesión
    And se le solicita resolver el captcha nuevamente

  Scenario: Bloqueo temporal tras 5 intentos fallidos de captcha
    Given un paciente falló el captcha 5 veces seguidas
    When intenta iniciar sesión nuevamente
    Then el sistema lo bloquea temporalmente
    And muestra un aviso de espera

  Scenario: Usuario desactivado no puede ingresar
    Given el Administrador desactivó la cuenta de un usuario
    When ese usuario intenta iniciar sesión con credenciales correctas
    Then se rechaza el acceso
    And sus registros se conservan

  Scenario: Campos obligatorios vacíos
    Given el usuario deja vacío el nombre de usuario o la contraseña
    When intenta iniciar sesión
    Then el sistema indica que los campos son obligatorios
    And no se abre sesión

  Scenario: Cierre de sesión
    Given un usuario tiene una sesión iniciada
    When selecciona cerrar sesión
    Then la sesión termina
    And al abrir una página protegida es dirigido al inicio de sesión
```

---

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Duración del bloqueo temporal tras 5 intentos fallidos | Pendiente de definición |
| Tiempo de expiración de sesión por inactividad | Pendiente de definición |
| Si el bloqueo aplica por usuario, por dirección de red o por ambos | Pendiente de definición |
| Diseño de la pantalla de inicio y de los paneles por rol | Pendiente de definición (etapa de diseño, SRS 5.1) |
| Mensajes exactos mostrados al usuario | Pendiente de definición |
