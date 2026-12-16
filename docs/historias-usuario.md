# Historias de usuario — MediCita

Este documento reúne las 29 historias de usuario del sistema: HU-001 a HU-025 de la versión 1, HU-026 a HU-028 (mejoras de la v1.3, PRD sección 3.8) y HU-029 (feriados de Bolivia, v1.5, PRD sección 3.9), agrupadas por módulo. Se derivan del [PRD](PRD.md) y cada una indica su requisito de origen (RF-xx / RNF-xx), su prioridad MoSCoW, sus reglas de negocio, sus criterios de aceptación y su escenario Gherkin.

## Evaluación INVEST

Cada historia se evaluó con los seis criterios INVEST. ✅ = cumple · ⚠️ = cumple con una observación.

- **I — Independiente:** se evalúa sin contar el acceso común (HU-001 y HU-002), que todas usan. ⚠️ indica que la historia necesita los datos que crea otra; se puede desarrollar y probar por separado si se cargan esos datos con `database/seed.sql`.
- **N — Negociable:** cada historia describe el *qué* y el *para qué*, no la interfaz, y deja los detalles abiertos en su sección 12 («Información pendiente de definición»).
- **V — Valiosa:** el «para» de cada historia nombra el beneficio para el actor o para el centro médico.
- **E — Estimable:** todas tienen estimación en Story Points con su justificación.
- **S — Pequeña:** cabe en una iteración (≤ 5 SP). HU-011 (8 SP) es la más grande; si hiciera falta, se puede dividir en «reservar» y «garantizar unicidad bajo concurrencia».
- **T — Testeable:** cada criterio de aceptación tiene al menos un escenario Gherkin en `features/` (306 de 307; CA-016-06 está bloqueado por un hallazgo abierto).

| HU | Título | Requisito | MoSCoW | I | N | V | E | S | T |
|---|---|---|---|---|---|---|---|---|---|
| HU-001 | Iniciar y cerrar sesión | RF-01 | Must | ✅ | ✅ | ✅ | ✅ 5 SP | ✅ | ✅ 10 CA |
| HU-002 | Restringir acceso por rol | RF-02 | Must | ✅ | ✅ | ✅ | ✅ 5 SP | ✅ | ✅ 12 CA |
| HU-003 | Gestionar usuarios | RF-03 | Must | ✅ | ✅ | ✅ | ✅ 5 SP | ✅ | ✅ 10 CA |
| HU-024 | Restablecer contraseña por correo | RF-24 | Should | ✅ | ✅ | ✅ | ✅ 5 SP | ✅ | ✅ 14 CA |
| HU-004 | Autorregistro y actualización de datos del paciente | RF-04 | Must | ✅ | ✅ | ✅ | ✅ 5 SP | ✅ | ✅ 11 CA |
| HU-005 | Registrar y editar pacientes | RF-05 | Must | ✅ | ✅ | ✅ | ✅ 3 SP | ✅ | ✅ 11 CA |
| HU-006 | Gestionar centros médicos | RF-06 | Must | ✅ | ✅ | ✅ | ✅ 2 SP | ✅ | ✅ 8 CA |
| HU-007 | Gestionar especialidades | RF-07 | Must | ✅ | ✅ | ✅ | ✅ 2 SP | ✅ | ✅ 8 CA |
| HU-008 | Gestionar médicos | RF-08 | Must | ⚠️ datos de HU-006, HU-007 | ✅ | ✅ | ✅ 3 SP | ✅ | ✅ 9 CA |
| HU-009 | Gestionar horarios de atención | RF-09 | Must | ⚠️ datos de HU-008 | ✅ | ✅ | ✅ 5 SP | ✅ | ✅ 10 CA |
| HU-010 | Consultar disponibilidad | RF-10 | Must | ⚠️ datos de HU-009 | ✅ | ✅ | ✅ 3 SP | ✅ | ✅ 10 CA |
| HU-011 | Reservar cita | RF-11 | Must | ⚠️ datos de HU-010 | ✅ | ✅ | ✅ 8 SP | ⚠️ 8 SP | ✅ 13 CA |
| HU-012 | Reservar cita asistida | RF-12 | Must | ⚠️ datos de HU-005, HU-010 | ✅ | ✅ | ✅ 5 SP | ✅ | ✅ 11 CA |
| HU-013 | Cancelar cita | RF-13 | Must | ⚠️ datos de HU-011/012 | ✅ | ✅ | ✅ 3 SP | ✅ | ✅ 11 CA |
| HU-014 | Reprogramar cita | RF-14 | Must | ⚠️ datos de HU-011/012 | ✅ | ✅ | ✅ 5 SP | ✅ | ✅ 14 CA |
| HU-015 | Consultar mis citas | RF-15 | Must | ⚠️ datos de HU-011 | ✅ | ✅ | ✅ 2 SP | ✅ | ✅ 11 CA |
| HU-016 | Buscar y consultar citas | RF-16 | Should | ⚠️ datos de HU-011/012 | ✅ | ✅ | ✅ 3 SP | ✅ | ✅ 13 CA |
| HU-017 | Consultar agenda del médico | RF-17 | Must | ⚠️ datos de HU-009, HU-011 | ✅ | ✅ | ✅ 2 SP | ✅ | ✅ 12 CA |
| HU-018 | Registrar atención médica | RF-18 | Must | ⚠️ datos de HU-017 | ✅ | ✅ | ✅ 5 SP | ✅ | ✅ 12 CA |
| HU-019 | Marcar inasistencia | RF-19 | Should | ⚠️ datos de HU-017 | ✅ | ✅ | ✅ 2 SP | ✅ | ✅ 10 CA |
| HU-020 | Consultar historial de citas | RF-20 | Should | ⚠️ datos de HU-018 | ✅ | ✅ | ✅ 3 SP | ✅ | ✅ 13 CA |
| HU-025 | Archivar registros vencidos | RF-25 | Should | ⚠️ datos de HU-011, HU-018 | ✅ | ✅ | ✅ 5 SP | ✅ | ✅ 12 CA |
| HU-021 | Reporte de citas | RF-21 | Should | ⚠️ datos de HU-011 | ✅ | ✅ | ✅ 5 SP | ✅ | ✅ 14 CA |
| HU-022 | Reporte de pacientes atendidos | RF-22 | Should | ⚠️ datos de HU-018 | ✅ | ✅ | ✅ 3 SP | ✅ | ✅ 13 CA |
| HU-023 | Exportar reportes | RF-23 | Should | ⚠️ datos de HU-021, HU-022 | ✅ | ✅ | ✅ 3 SP | ✅ | ✅ 12 CA |
| HU-026 | Recordatorio de cita | RF-26 | Could | ⚠️ datos de HU-011 | ✅ | ✅ | ✅ 3 SP | ✅ | ✅ 4 CA |
| HU-027 | Lista de espera | RF-27 | Could | ⚠️ datos de HU-010, HU-013 | ✅ | ✅ | ✅ 5 SP | ✅ | ✅ 6 CA |
| HU-028 | Indicador de inasistencias | RF-28 | Could | ⚠️ datos de HU-018, HU-019 | ✅ | ✅ | ✅ 3 SP | ✅ | ✅ 3 CA |
| HU-029 | Feriados de Bolivia | RF-29 | Must | ✅ | ✅ | ✅ | ✅ 5 SP | ✅ | ✅ 8 CA |

## Índice por módulo


**Módulo Accesos y usuarios**

- [HU-001 — Iniciar y cerrar sesión](#hu-001--iniciar-y-cerrar-sesión)
- [HU-002 — Restringir acceso por rol](#hu-002--restringir-acceso-por-rol)
- [HU-003 — Gestionar usuarios](#hu-003--gestionar-usuarios)
- [HU-024 — Restablecer contraseña por correo](#hu-024--restablecer-contraseña-por-correo)

**Módulo Pacientes**

- [HU-004 — Autorregistro y actualización de datos del paciente](#hu-004--autorregistro-y-actualización-de-datos-del-paciente)
- [HU-005 — Registrar y editar pacientes](#hu-005--registrar-y-editar-pacientes)

**Módulo Catálogos y disponibilidad**

- [HU-006 — Gestionar centros médicos](#hu-006--gestionar-centros-médicos)
- [HU-007 — Gestionar especialidades](#hu-007--gestionar-especialidades)
- [HU-008 — Gestionar médicos](#hu-008--gestionar-médicos)
- [HU-009 — Gestionar horarios de atención](#hu-009--gestionar-horarios-de-atención)
- [HU-010 — Consultar disponibilidad](#hu-010--consultar-disponibilidad)

**Módulo Citas**

- [HU-011 — Reservar cita](#hu-011--reservar-cita)
- [HU-012 — Reservar cita asistida](#hu-012--reservar-cita-asistida)
- [HU-013 — Cancelar cita](#hu-013--cancelar-cita)
- [HU-014 — Reprogramar cita](#hu-014--reprogramar-cita)
- [HU-015 — Consultar mis citas](#hu-015--consultar-mis-citas)
- [HU-016 — Buscar y consultar citas](#hu-016--buscar-y-consultar-citas)

**Módulo Atención médica e historial**

- [HU-017 — Consultar agenda del médico](#hu-017--consultar-agenda-del-médico)
- [HU-018 — Registrar atención médica](#hu-018--registrar-atención-médica)
- [HU-019 — Marcar inasistencia](#hu-019--marcar-inasistencia)
- [HU-020 — Consultar historial de citas](#hu-020--consultar-historial-de-citas)
- [HU-025 — Archivar registros vencidos](#hu-025--archivar-registros-vencidos)

**Módulo Reportes**

- [HU-021 — Reporte de citas](#hu-021--reporte-de-citas)
- [HU-022 — Reporte de pacientes atendidos](#hu-022--reporte-de-pacientes-atendidos)
- [HU-023 — Exportar reportes](#hu-023--exportar-reportes)

**Módulo Mejoras v1.3**

- [HU-026 — Recordatorio de cita](#hu-026--recordatorio-de-cita)
- [HU-027 — Lista de espera](#hu-027--lista-de-espera)
- [HU-028 — Indicador de inasistencias](#hu-028--indicador-de-inasistencias)

**Módulo Feriados (v1.5)**

- [HU-029 — Feriados de Bolivia](#hu-029--feriados-de-bolivia)

---

## HU-001 — Iniciar y cerrar sesión

> **Como** usuario de MediCita (Paciente, Personal administrativo, Médico, Administrador o Contabilidad),
> **quiero** iniciar y cerrar sesión con mis credenciales,
> **para** acceder de forma segura solo a las funciones y datos que corresponden a mi rol, y proteger mi información personal y clínica.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-001 |
| Título | Iniciar y cerrar sesión |
| Módulo | Accesos y usuarios |
| Actor principal | Todos los usuarios: Paciente, Personal administrativo, Médico, Administrador, Contabilidad **[P]** |
| Prioridad (MoSCoW) | Must **[P]** (RF-01) |
| Estimación | 5 Story Points — *Justificación:* complejidad media; incluye validación de credenciales, captcha aritmético accesible con bloqueo temporal, apertura de sesión según 5 roles y mensajes de error sin revelar datos. No hay integraciones externas (captcha local). **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-01 · F-01 → O-06 → P-01 · BR-010 · RNF-03, RNF-05, RNF-14 · CU-01 (paso inicial).

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Los cinco roles del sistema | [P] |
| Necesidad | Autenticarse y finalizar su sesión | [P] |
| Valor | Acceso seguro limitado al rol; protección de datos personales y clínicos (O-06) | [P] |
| Funcionalidad | Inicio y cierre de sesión | [P] |
| Módulo | Accesos y usuarios (F-01) | [P] |
| Datos de entrada | Nombre de usuario, contraseña y, solo si es paciente, captcha | [P] |
| Estado del usuario | Solo usuarios **activos** pueden ingresar | [P] (RF-01 y RF-03) |
| Mensaje de error | No revela cuál dato falló | [P] |
| Captcha para usuarios internos | No se exige (el SRS lo indica "si es paciente") | [I] |
| Cierre de sesión (detalle) | El SRS lo nombra en el título de RF-01 pero no detalla su comportamiento | [I] |
| Tiempo de expiración por inactividad | No definido | [PEND] |
| Duración del bloqueo tras 5 intentos fallidos | No definida | [PEND] |
| Pantalla destino por rol ("su panel") | Diseño visual a definir en etapa posterior (SRS 5.1) | [PEND] |

---

### 3. Precondiciones

- El usuario tiene una cuenta **activa** en el sistema (creada por el Administrador o por autorregistro del paciente).
- Para cerrar sesión: el usuario tiene una sesión iniciada.
- El usuario accede mediante navegador compatible (Chrome o Edge) por HTTPS.

---

### 4. Reglas de negocio

#### RN-01 — Acceso según rol (BR-010)
El acceso a funciones y datos depende del rol del usuario; al iniciar sesión se abre la sesión con las funciones del rol correspondiente.

#### RN-02 — Solo usuarios activos
Un usuario desactivado no puede iniciar sesión, y sus registros se conservan (RF-03, BR-008).

#### RN-03 — Captcha obligatorio para pacientes
El inicio de sesión del paciente exige resolver un captcha (RNF-05). El captcha es una pregunta aritmética sencilla en texto, compatible con lectores de pantalla (RNF-14).

#### RN-04 — Bloqueo temporal por intentos fallidos
Tras 5 intentos fallidos seguidos en el captcha del paciente se aplica un bloqueo temporal (RNF-14). *La duración del bloqueo está pendiente de definición.*

#### RN-05 — Mensaje de error genérico
Ante credenciales incorrectas el sistema rechaza el acceso sin revelar cuál dato (usuario o contraseña) falló (RF-01).

#### RN-06 — Contraseñas protegidas
Las contraseñas se almacenan cifradas con hash y nunca en texto plano (RNF-03). La comunicación usa HTTPS (RNF-04).

---

### 5. Descripción funcional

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

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-003 Gestionar usuarios | Los usuarios internos (Administrador, Personal administrativo, Médico, Contabilidad) y su estado activo/inactivo se crean y gestionan allí. |
| HU-004 Autorregistro y actualización de datos del paciente | Crea las cuentas de paciente que luego inician sesión con captcha. |
| HU-002 Restringir acceso por rol | Aplica la restricción de funciones una vez abierta la sesión (se implementa de forma complementaria). |
| HU-024 Restablecer contraseña por correo | Relacionada, no bloqueante: ofrece la salida cuando el usuario olvida su contraseña. |
| Usuario Administrador inicial | El SRS (6.2) prevé crearlo al instalar, para poder ingresar por primera vez **[PR]**. |

---

### 7. Criterios de aceptación

#### CA-01 — Inicio de sesión exitoso de usuario interno
**Dado que** existe un usuario interno activo con credenciales válidas
**Cuando** ingresa su nombre de usuario y contraseña correctos
**Entonces** se abre su sesión y accede a su panel con las funciones de su rol, sin solicitar captcha.

#### CA-02 — Inicio de sesión exitoso de paciente
**Dado que** existe un paciente activo con credenciales válidas
**Cuando** ingresa usuario, contraseña y resuelve correctamente el captcha
**Entonces** se abre su sesión y accede a su panel de paciente.

#### CA-03 — Credenciales incorrectas
**Dado que** un usuario ingresa un nombre de usuario o contraseña incorrectos
**Cuando** intenta iniciar sesión
**Entonces** se rechaza el acceso con un mensaje genérico que no revela cuál dato falló y no se abre sesión.

#### CA-04 — Captcha no resuelto o incorrecto (paciente)
**Dado que** un paciente ingresa credenciales correctas
**Cuando** no resuelve el captcha o responde incorrectamente
**Entonces** no se procesa el inicio de sesión y se le solicita resolver el captcha nuevamente.

#### CA-05 — Bloqueo tras 5 intentos fallidos
**Dado que** un paciente falló el captcha 5 veces seguidas
**Cuando** intenta un nuevo inicio de sesión
**Entonces** el sistema lo bloquea temporalmente e informa que debe esperar antes de reintentar.

#### CA-06 — Usuario desactivado
**Dado que** el Administrador desactivó una cuenta
**Cuando** ese usuario intenta iniciar sesión con credenciales correctas
**Entonces** se rechaza el acceso y sus registros permanecen sin cambios.

#### CA-07 — Campos obligatorios vacíos
**Dado que** el usuario deja vacío el nombre de usuario o la contraseña
**Cuando** intenta iniciar sesión
**Entonces** el sistema indica que los campos son obligatorios y no se abre sesión.

#### CA-08 — Acceso acorde al rol
**Dado que** un usuario inició sesión
**Cuando** accede al sistema
**Entonces** solo ve las opciones de menú y funciones de su rol (BR-010).

#### CA-09 — Cierre de sesión
**Dado que** un usuario tiene una sesión iniciada
**Cuando** selecciona cerrar sesión
**Entonces** la sesión termina y, si intenta abrir una página protegida, es dirigido a la pantalla de inicio de sesión.

#### CA-10 — Contraseña protegida
**Dado que** un usuario se registra o cambia su contraseña
**Cuando** se inspecciona la base de datos
**Entonces** la contraseña aparece cifrada con hash y no en texto plano (RNF-03).

---

### 8. Caso exitoso

**Escenario:** Paciente inicia y cierra sesión.

| Paso | Detalle |
|---|---|
| Entrada | El paciente "jperez" ingresa su usuario, su contraseña y responde el captcha aritmético (ej.: "¿Cuánto es 3 + 4?" → 7). |
| Validación | El sistema verifica que el usuario existe, está activo, la contraseña coincide y el captcha es correcto. |
| Procesamiento | El sistema abre la sesión con rol Paciente. |
| Resultado | El paciente ve su panel con las opciones de paciente. Al pulsar "Cerrar sesión", la sesión termina y vuelve a la pantalla de inicio de sesión. |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Usuario o contraseña incorrectos | Intentar iniciar sesión | Acceso rechazado con mensaje genérico | Datos del usuario, citas, pacientes; no se abre sesión |
| E-02 | Captcha vacío o incorrecto (paciente) | Intentar iniciar sesión | Inicio no procesado; se solicita captcha nuevo | Datos del usuario; no se abre sesión |
| E-03 | 5 intentos fallidos seguidos de captcha | Nuevo intento | Bloqueo temporal con aviso | Datos del usuario (la cuenta no se desactiva ni elimina) |
| E-04 | Cuenta desactivada | Intentar iniciar sesión | Acceso rechazado | Cuenta y registros asociados |
| E-05 | Campos obligatorios vacíos | Intentar iniciar sesión | Mensaje de campos obligatorios | Todo permanece igual; no se abre sesión |
| E-06 | Intento de acceder a una página protegida sin sesión | Abrir la dirección directamente | Redirección al inicio de sesión **[I]** | Ningún dato se expone |

---

### 10. Integridad / No modificación

Si el inicio de sesión falla por cualquier motivo (E-01 a E-05):

- No se abre sesión ni se concede acceso parcial a ninguna función.
- No se modifican datos de usuarios, pacientes, citas ni información clínica.
- No se desactiva ni elimina la cuenta; el bloqueo por captcha es solo temporal.
- No se revela información que permita saber si el usuario existe o cuál dato falló (RN-05).

Al cerrar sesión no se modifican los datos del usuario ni los registros que gestionó durante la sesión.

---

### 11. Gherkin / BDD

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

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Duración del bloqueo temporal tras 5 intentos fallidos | Pendiente de definición |
| Tiempo de expiración de sesión por inactividad | Pendiente de definición |
| Si el bloqueo aplica por usuario, por dirección de red o por ambos | Pendiente de definición |
| Diseño de la pantalla de inicio y de los paneles por rol | Pendiente de definición (etapa de diseño, SRS 5.1) |
| Mensajes exactos mostrados al usuario | Pendiente de definición |

---

## HU-002 — Restringir acceso por rol

> **Como** usuario autenticado de MediCita (Paciente, Personal administrativo, Médico, Administrador o Contabilidad),
> **quiero** que el sistema me permita usar solo las funciones y ver solo los datos que corresponden a mi rol,
> **para** que la información personal y clínica esté protegida y cada persona trabaje únicamente con lo que le compete.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-002 |
| Título | Restringir acceso por rol |
| Módulo | Accesos y usuarios |
| Actor principal | Usuario autenticado de cualquier rol; el control lo aplica el sistema **[P]** (RF-02: "Actor: sistema") |
| Prioridad (MoSCoW) | Must **[P]** (RF-02) |
| Estimación | 5 Story Points — *Justificación:* es una funcionalidad transversal con 5 roles y varias reglas de visibilidad (incluida la restricción de información clínica); la complejidad está en aplicarla de forma consistente en menús, pantallas y datos, no en una pantalla propia. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-02 · F-01 → O-06 → P-01 · BR-005, BR-006, BR-010 (y BR-007, BR-011, BR-012, BR-013 como reglas de visibilidad relacionadas).

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Los cinco roles: Administrador, Personal administrativo, Médico, Paciente, Contabilidad | [P] |
| Necesidad | Que cada rol acceda solo a lo suyo | [P] |
| Valor | Proteger datos personales y clínicos (O-06) | [P] |
| Funcionalidad | Permitir o denegar funciones y datos según el rol | [P] |
| Módulo | Accesos y usuarios (F-01) | [P] |
| Datos | Rol asignado al usuario (se asigna en la gestión de usuarios) | [P] (RF-03) |
| Un usuario tiene un único rol | El SRS habla de "asigna rol" en singular | [I] |
| Resultado del control | Acceso o denegación | [P] |
| Comportamiento visible al denegar (mensaje, pantalla destino) | No definido | [PEND] |
| Registro (bitácora) de accesos denegados | No definido | [PEND] |
| Si Contabilidad ve nombres de pacientes en listados | El SRS solo exige que no haya información clínica (BR-013) | [PEND] |

---

### 3. Precondiciones

- El usuario tiene una sesión iniciada (HU-001).
- El usuario tiene un rol asignado (HU-003).

---

### 4. Reglas de negocio

#### RN-01 — Acceso según rol (BR-010)
El acceso a funciones y datos depende del rol del usuario.

#### RN-02 — Gestión reservada al Administrador (BR-005)
Solo el Administrador gestiona usuarios, médicos, especialidades, horarios y centros.

#### RN-03 — Alcance del Personal administrativo (BR-006)
El Personal administrativo solo registra pacientes y asiste en la reserva y gestión de citas; no accede a información clínica.

#### RN-04 — Información clínica restringida (BR-011)
La información clínica solo puede ser vista por el médico que atendió la cita. No la ven el paciente, otros médicos ni otros roles, incluido el Administrador.

#### RN-05 — Registro clínico solo del médico asignado (BR-007)
Solo el médico asignado a una cita registra su información clínica y su estado de atención.

#### RN-06 — Reportes restringidos (BR-012 y BR-013)
Solo el Administrador y Contabilidad consultan y exportan reportes. Los reportes y listados para Contabilidad incluyen solo cifras y listados sin información clínica.

#### RN-07 — Datos propios del paciente
El paciente ve únicamente sus propias citas y su propio historial (RF-15, RF-20).

---

### 5. Descripción funcional

1. **Qué hace:** tras iniciar sesión, el sistema muestra al usuario solo las opciones de su rol y deniega el acceso a cualquier función o dato fuera de él, incluso si intenta entrar escribiendo la dirección directamente **[I]**.
2. **Datos que consulta:** el rol del usuario autenticado. No hay datos que el usuario introduzca.
3. **Matriz de acceso por rol** (derivada de los RF y BR del SRS):

| Función | Paciente | Personal adm. | Médico | Administrador | Contabilidad |
|---|:---:|:---:|:---:|:---:|:---:|
| Gestionar usuarios, centros, especialidades, médicos y horarios (RF-03, 06 a 09) | ✗ | ✗ | ✗ | ✓ | ✗ |
| Registrar/editar pacientes (RF-05) | ✗ | ✓ | ✗ | ✗ | ✗ |
| Actualizar sus propios datos (RF-04) | ✓ | ✗ | ✗ | ✗ | ✗ |
| Consultar disponibilidad (RF-10) | ✓ | ✓ | ✗ | ✗ | ✗ |
| Reservar cita (RF-11) / asistida (RF-12) | ✓ propia | ✓ asistida | ✗ | ✗ | ✗ |
| Cancelar cita (RF-13) | ✓ propia | ✓ en nombre del paciente | ✗ | ✗ | ✗ |
| Reprogramar cita (RF-14) | ✗ | ✓ en nombre del paciente | ✗ | ✗ | ✗ |
| Consultar mis citas (RF-15) | ✓ propias | ✗ | ✗ | ✗ | ✗ |
| Buscar y consultar citas (RF-16) | ✗ | ✓ | ✗ | ✓ | ✗ |
| Consultar agenda propia (RF-17) | ✗ | ✗ | ✓ | ✗ | ✗ |
| Registrar atención / marcar inasistencia (RF-18, 19) | ✗ | ✗ | ✓ citas propias | ✗ | ✗ |
| Historial de citas (RF-20) | ✓ propio | ✗ | ✓ sus pacientes | ✓ todos | ✗ |
| Ver información clínica (BR-011) | ✗ | ✗ | ✓ solo de citas que atendió | ✗ | ✗ |
| Reportes y exportación (RF-21 a 23) | ✗ | ✗ | ✗ | ✓ | ✓ sin datos clínicos |

   *La matriz solo recoge lo que el SRS establece; si una celda no figura como permitida en un RF, se interpreta como denegada* **[I]**. *Las funciones de HU posteriores deben respetarla.*

4. **Validaciones:** en cada solicitud, el sistema verifica que haya sesión y que el rol del usuario tenga permiso sobre la función y sobre los datos solicitados.
5. **Resultado exitoso:** el usuario accede a lo permitido para su rol.
6. **Resultado ante error:** el sistema deniega el acceso y no muestra ni modifica datos. *El mensaje y la pantalla destino están pendientes de definición.*
7. **Información que se actualiza:** ninguna. Es un control de acceso, no modifica datos.

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | Sin sesión autenticada no se puede determinar el rol. |
| HU-003 Gestionar usuarios | Es donde el Administrador asigna el rol que este control utiliza. |
| HU-005 a HU-023 (consumidoras) | Cada una debe aplicar la matriz de la sección 5; esta HU define el criterio común. |

---

### 7. Criterios de aceptación

#### CA-01 — Paciente sin acceso a gestión de médicos
**Dado que** un paciente está autenticado
**Cuando** intenta abrir la gestión de médicos
**Entonces** el sistema deniega el acceso.

#### CA-02 — Menú según rol
**Dado que** un usuario inicia sesión
**Cuando** se muestra su menú
**Entonces** solo aparecen las opciones permitidas para su rol según la matriz de acceso.

#### CA-03 — Acceso directo por dirección
**Dado que** un usuario autenticado conoce la dirección de una función que no es de su rol
**Cuando** intenta abrirla directamente
**Entonces** el sistema deniega el acceso, igual que si hubiera usado el menú.

#### CA-04 — Gestión reservada al Administrador
**Dado que** un usuario de rol Personal administrativo, Médico, Paciente o Contabilidad está autenticado
**Cuando** intenta gestionar usuarios, centros, especialidades, médicos u horarios
**Entonces** el sistema deniega el acceso; solo el Administrador puede hacerlo.

#### CA-05 — Personal administrativo sin información clínica
**Dado que** un usuario de Personal administrativo está autenticado
**Cuando** intenta ver el diagnóstico, receta, indicaciones o exámenes de una cita
**Entonces** el sistema deniega el acceso y no muestra información clínica.

#### CA-06 — Administrador sin información clínica
**Dado que** el Administrador está autenticado
**Cuando** intenta ver la información clínica de una cita
**Entonces** el sistema deniega el acceso, aunque tenga acceso al resto del sistema.

#### CA-07 — Paciente sin información clínica
**Dado que** un paciente está autenticado
**Cuando** consulta su historial de citas
**Entonces** ve fecha, centro, médico, especialidad y estado, pero no la información clínica.

#### CA-08 — Médico solo accede a la información clínica de sus citas
**Dado que** un médico está autenticado
**Cuando** intenta ver o registrar información clínica de una cita atendida o asignada a otro médico
**Entonces** el sistema deniega el acceso.

#### CA-09 — Paciente solo ve sus propios datos
**Dado que** un paciente está autenticado
**Cuando** consulta sus citas
**Entonces** ve únicamente las suyas y no las de otros pacientes.

#### CA-10 — Reportes solo para Administrador y Contabilidad
**Dado que** un usuario con rol distinto de Administrador o Contabilidad está autenticado
**Cuando** intenta abrir o exportar un reporte
**Entonces** el sistema deniega el acceso.

#### CA-11 — Contabilidad sin datos clínicos
**Dado que** un usuario de Contabilidad genera un reporte
**Cuando** se muestra el resultado
**Entonces** contiene solo cifras y listados sin información clínica.

#### CA-12 — Sin sesión
**Dado que** una persona no ha iniciado sesión
**Cuando** intenta abrir cualquier función protegida
**Entonces** el sistema no la muestra y la dirige al inicio de sesión.

---

### 8. Caso exitoso

**Escenario:** el Personal administrativo trabaja dentro de su alcance.

| Paso | Detalle |
|---|---|
| Entrada | Una persona con rol Personal administrativo inicia sesión y abre la búsqueda de citas. |
| Validación | El sistema verifica la sesión y que el rol tiene permiso sobre "Buscar y consultar citas". |
| Procesamiento | Se muestra el menú de su rol (registrar pacientes, reservar de forma asistida, cancelar, reprogramar, buscar citas). |
| Resultado | Ve el listado de citas sin información clínica. Si intenta abrir la gestión de médicos, el sistema se lo deniega. |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Rol sin permiso sobre la función | Abrir la función desde el menú o por dirección | Acceso denegado | Ningún dato; la función no se ejecuta |
| E-02 | Intento de ver información clínica fuera de BR-011 | Consultar una cita | Acceso denegado a la información clínica | Información clínica y estado de la cita |
| E-03 | Médico intenta registrar atención de cita ajena | Guardar atención | Operación rechazada | Cita, estado e información clínica de la cita |
| E-04 | Paciente intenta ver citas de otro paciente | Consultar o modificar cita ajena | Acceso denegado | Citas del otro paciente |
| E-05 | Sin sesión o sesión cerrada | Abrir función protegida | Redirección al inicio de sesión | Ningún dato |

---

### 10. Integridad / No modificación

Si el acceso es denegado:

- No se ejecuta la función solicitada ni parcialmente.
- No se muestran datos fuera del alcance del rol (ni en pantalla, ni en listados, ni en exportaciones).
- No se modifican citas, estados, información clínica, usuarios ni catálogos.
- La sesión del usuario no se cierra ni se altera por intentar una acción no permitida **[I]**.

---

### 11. Gherkin / BDD

```gherkin
Feature: Restringir acceso por rol

  Scenario: Paciente no puede gestionar médicos
    Given un paciente autenticado
    When intenta abrir la gestión de médicos
    Then el sistema deniega el acceso

  Scenario: El menú muestra solo las opciones del rol
    Given un usuario inicia sesión con un rol determinado
    When se muestra su menú
    Then solo aparecen las opciones permitidas para ese rol

  Scenario: Acceso directo por dirección a una función ajena al rol
    Given un usuario autenticado
    When abre directamente la dirección de una función que no es de su rol
    Then el sistema deniega el acceso

  Scenario: Solo el Administrador gestiona catálogos y usuarios
    Given un usuario autenticado con rol distinto de Administrador
    When intenta gestionar usuarios, centros, especialidades, médicos u horarios
    Then el sistema deniega el acceso

  Scenario: Personal administrativo no accede a información clínica
    Given un usuario de Personal administrativo autenticado
    When intenta ver el diagnóstico de una cita
    Then el sistema deniega el acceso
    And no muestra información clínica

  Scenario: Administrador no accede a información clínica
    Given el Administrador autenticado
    When intenta ver la información clínica de una cita
    Then el sistema deniega el acceso

  Scenario: Médico no accede a información clínica de otro médico
    Given un médico autenticado
    When intenta ver o registrar información clínica de una cita de otro médico
    Then el sistema deniega el acceso

  Scenario: Paciente ve solo sus propias citas
    Given un paciente autenticado
    When consulta sus citas
    Then ve únicamente las suyas

  Scenario: Reportes restringidos a Administrador y Contabilidad
    Given un usuario autenticado con rol distinto de Administrador o Contabilidad
    When intenta abrir o exportar un reporte
    Then el sistema deniega el acceso

  Scenario: Contabilidad recibe reportes sin datos clínicos
    Given un usuario de Contabilidad autenticado
    When genera un reporte
    Then el resultado contiene solo cifras y listados sin información clínica

  Scenario: Acceso sin sesión
    Given una persona que no inició sesión
    When intenta abrir una función protegida
    Then es dirigida al inicio de sesión
```

---

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Mensaje y pantalla mostrados al denegar el acceso | Pendiente de definición |
| Registro (bitácora) de intentos de acceso denegados | Pendiente de definición |
| Si los listados de Contabilidad incluyen nombres de pacientes (el SRS solo exige que no haya información clínica) | Pendiente de definición |
| Si el Médico puede consultar disponibilidad u otros catálogos en modo lectura (el SRS no lo indica) | Pendiente de definición |
| Si un usuario puede tener más de un rol (se asume uno solo) | Pendiente de confirmación |

---

## HU-003 — Gestionar usuarios

> **Como** Administrador de MediCita,
> **quiero** crear, editar, asignar rol y activar o desactivar usuarios,
> **para** controlar quién puede ingresar al sistema y con qué funciones, protegiendo los datos personales y clínicos sin perder los registros históricos.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-003 |
| Título | Gestionar usuarios |
| Módulo | Accesos y usuarios |
| Actor principal | Administrador **[P]** |
| Prioridad (MoSCoW) | Must **[P]** (RF-03) |
| Estimación | 5 Story Points — *Justificación:* CRUD con 7 campos, asignación de rol, activación/desactivación sin eliminación, unicidad de usuario y protección de la contraseña con hash. Complejidad media; sin integraciones externas. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-03 · F-02 → O-06 → P-01 · BR-005, BR-008 · RNF-03 · A-01 (10 usuarios internos).

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Administrador | [P] |
| Necesidad | Crear, editar, asignar rol, activar y desactivar usuarios | [P] |
| Valor | Control de acceso por rol y protección de datos (O-06); conservación de registros | [P] |
| Módulo | Accesos y usuarios (F-02) | [P] |
| Datos | Nombres, apellidos, correo, teléfono, usuario, contraseña, rol | [P] |
| Roles asignables | Administrador, Personal administrativo, Médico, Contabilidad (usuarios internos); Paciente | [P] (SRS 1.5 y RF-02) |
| Volumen esperado | 10 usuarios internos; pacientes sin límite | [P] (A-01) |
| Los usuarios no se eliminan, se desactivan | Sí | [P] (BR-008) |
| Usuario Administrador inicial creado al instalar | Sí | [PR] (SRS 6.2) |
| Nombre de usuario único | Necesario para identificar a la persona al iniciar sesión | [I] |
| Correo obligatorio | Se usa para restablecer contraseña (RF-24: requiere correo registrado) | [I] |
| Reglas de la contraseña (longitud, complejidad) | No definidas | [PEND] |
| Unicidad del correo | No definida | [PEND] |
| Si el Administrador puede cambiar la contraseña de otro usuario | No definido | [PEND] |
| Efecto sobre una sesión ya abierta al desactivar | No definido | [PEND] |
| Desactivar a un médico con citas Confirmadas futuras | No definido | [PEND] |
| Desactivar al último Administrador activo o a uno mismo | No definido | [PEND] |
| Si el Administrador gestiona aquí las cuentas de pacientes | Los pacientes se registran en HU-004 y HU-005; no se detalla su gestión aquí | [PEND] |

---

### 3. Precondiciones

- El Administrador tiene sesión iniciada (HU-001) y su rol le permite gestionar usuarios (HU-002, BR-005).
- Para editar, asignar rol o activar/desactivar: el usuario ya existe.

---

### 4. Reglas de negocio

#### RN-01 — Gestión reservada al Administrador (BR-005)
Solo el Administrador gestiona usuarios.

#### RN-02 — Desactivar, no eliminar (BR-008)
Los usuarios se desactivan, no se eliminan. Al desactivar un usuario, sus registros se conservan.

#### RN-03 — Usuario desactivado no ingresa (RF-01, RF-03)
Un usuario desactivado no puede iniciar sesión.

#### RN-04 — Rol obligatorio
Cada usuario tiene un rol asignado, del que depende su acceso a funciones y datos (BR-010). Se asume un único rol por usuario **[I]**.

#### RN-05 — Contraseña protegida (RNF-03)
La contraseña se almacena cifrada con hash; nunca en texto plano ni se muestra después de guardada.

#### RN-06 — Nombre de usuario único
No pueden existir dos usuarios con el mismo nombre de usuario **[I]**.

#### RN-07 — Rol Médico vinculado a un médico
Un usuario con rol Médico se asocia a un médico registrado (HU-008, RF-08: "usuario asociado") **[I]**.

---

### 5. Descripción funcional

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

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El Administrador debe autenticarse; además, el estado activo/inactivo gestionado aquí determina quién puede ingresar. |
| HU-002 Restringir acceso por rol | Garantiza que solo el Administrador acceda a esta gestión y aplica el rol asignado. |
| Usuario Administrador inicial | Sin un Administrador creado en la instalación (SRS 6.2) no habría quién cree los demás usuarios. **[PR]** |
| HU-008 Gestionar médicos (relacionada) | El usuario con rol Médico se asocia a un médico registrado; el orden de creación queda por definir. |
| HU-024 Restablecer contraseña por correo (relacionada) | Usa el correo registrado aquí. |

---

### 7. Criterios de aceptación

#### CA-01 — Crear usuario correctamente
**Dado que** el Administrador está autenticado
**Cuando** completa nombres, apellidos, correo, teléfono, usuario, contraseña y rol, y guarda
**Entonces** el usuario queda creado, activo y con el rol asignado, y puede iniciar sesión con acceso acorde a su rol.

#### CA-02 — Campos obligatorios
**Dado que** el Administrador está creando un usuario
**Cuando** deja algún campo obligatorio vacío y guarda
**Entonces** el sistema indica los campos faltantes y no crea el usuario.

#### CA-03 — Nombre de usuario repetido
**Dado que** ya existe un usuario con el nombre "mgarcia"
**Cuando** el Administrador intenta crear otro con ese mismo nombre de usuario
**Entonces** el sistema rechaza el registro y no crea el usuario.

#### CA-04 — Editar usuario
**Dado que** existe un usuario
**Cuando** el Administrador modifica sus datos de contacto y guarda
**Entonces** los cambios se guardan y se reflejan en el listado.

#### CA-05 — Asignar o cambiar rol
**Dado que** existe un usuario activo con un rol
**Cuando** el Administrador le asigna un rol distinto y guarda
**Entonces** desde su siguiente acceso, el usuario solo tiene las funciones del nuevo rol.

#### CA-06 — Desactivar usuario
**Dado que** existe un usuario activo
**Cuando** el Administrador lo desactiva
**Entonces** el usuario no puede iniciar sesión y sus registros se conservan sin cambios.

#### CA-07 — Reactivar usuario
**Dado que** existe un usuario desactivado
**Cuando** el Administrador lo activa
**Entonces** el usuario puede volver a iniciar sesión con su rol y conserva su historial.

#### CA-08 — No existe eliminación
**Dado que** el Administrador consulta el detalle de un usuario
**Cuando** revisa las acciones disponibles
**Entonces** no hay opción para eliminarlo; solo editar y activar o desactivar.

#### CA-09 — Contraseña protegida
**Dado que** el Administrador guardó un usuario con contraseña
**Cuando** se inspecciona la base de datos
**Entonces** la contraseña aparece cifrada con hash y no en texto plano.

#### CA-10 — Acceso restringido al Administrador
**Dado que** un usuario con rol distinto de Administrador está autenticado
**Cuando** intenta abrir la gestión de usuarios
**Entonces** el sistema deniega el acceso (BR-005).

---

### 8. Caso exitoso

**Escenario:** el Administrador da de alta a una persona de Contabilidad.

| Paso | Detalle |
|---|---|
| Entrada | El Administrador abre "Gestionar usuarios", elige "Nuevo usuario" e ingresa nombres, apellidos, correo, teléfono, usuario "contabilidad1", contraseña y rol Contabilidad. |
| Validación | El sistema verifica que los campos obligatorios estén completos, que el usuario no exista y que el correo tenga formato válido. |
| Procesamiento | Guarda el usuario con la contraseña cifrada, rol Contabilidad y estado activo. |
| Resultado | El usuario aparece en el listado como activo y puede iniciar sesión para consultar y exportar reportes. |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Campos obligatorios vacíos | Guardar | Mensaje de campos faltantes | No se crea ni modifica el usuario |
| E-02 | Nombre de usuario ya existente | Guardar | Registro rechazado | Usuario existente y su contraseña |
| E-03 | Correo con formato inválido | Guardar | Mensaje de formato inválido | No se crea ni modifica el usuario |
| E-04 | Quien opera no es Administrador | Abrir la gestión | Acceso denegado | Ningún usuario |
| E-05 | Se intenta eliminar un usuario | — | No es posible: solo se desactiva | Usuario y sus registros |

---

### 10. Integridad / No modificación

Si una operación falla:

- No se crea el usuario ni se guarda ninguna modificación parcial (datos, rol o estado).
- No se altera la contraseña de ningún usuario.
- Los registros asociados (citas, atenciones médicas, historial) permanecen intactos.

Al desactivar un usuario, no se elimina ni se modifica ningún registro asociado; solo cambia su capacidad de iniciar sesión.

---

### 11. Gherkin / BDD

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

### 12. Información pendiente de definición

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

---

## HU-024 — Restablecer contraseña por correo

> **Como** usuario de MediCita (Paciente, Personal administrativo, Médico, Administrador o Contabilidad),
> **quiero** restablecer mi contraseña mediante un enlace enviado a mi correo registrado,
> **para** recuperar el acceso a mi cuenta si olvido mi contraseña, sin depender de otra persona y sin comprometer la seguridad de mi cuenta.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-024 |
| Título | Restablecer contraseña por correo |
| Módulo | Accesos y usuarios |
| Actor principal | Todos los usuarios; la extensión a usuarios internos es propuesta aceptada **[P]** / **[PR]** (RF-24) |
| Prioridad (MoSCoW) | Should **[P]** (RF-24) |
| Estimación | 5 Story Points — *Justificación:* integración con el servicio de correo saliente, generación de enlaces de un solo uso con vencimiento, definición de nueva contraseña con hash y varias reglas de seguridad (sin revelar si el correo existe, invalidación del enlace). **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-24 · F-01 → O-06 → P-01 · BR-010 · RNF-03, RNF-06 · SRS 5.3 y 5.4 (correo saliente) · R-05 · CU-07.

---

### 2. Análisis previo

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
| El enlace es de un solo uso y vence en un plazo definido: 60 minutos | Sí | [PR] (RNF-06) |
| La nueva contraseña se almacena cifrada con hash | Sí | [PR] (RNF-03) |
| El correo se usa solo para restablecer contraseña; las notificaciones y recordatorios de citas están fuera de alcance | Sí | [P] (SRS 1.2) |
| Servicio de correo saliente: SMTP del hosting o proveedor con plan gratuito | Sí | [P] confirmado (SRS 5.3) |
| Comunicación segura con HTTPS y SMTP cifrado | Sí | [PR] (RNF-04, SRS 5.4) |
| Riesgo de que el correo gratuito falle o tenga límites | Sí | [P] (R-05) |
| La respuesta no revela si el correo está registrado | Coherente con no revelar qué dato falló al iniciar sesión (RF-01) | [I] |
| Un usuario desactivado no puede restablecer su contraseña | RF-24 exige usuario activo | [P] / [I] |
| Un enlace nuevo invalida los enlaces anteriores del mismo usuario | Práctica de seguridad habitual | [I] / [PEND] |
| El enlace no contiene la contraseña ni datos personales | Práctica de seguridad habitual | [I] |
| Reglas de la nueva contraseña (longitud, complejidad) | No definidas (pendiente desde HU-003 y HU-004) | [PEND] |
| Si el correo es único entre usuarios | No definido (pendiente desde HU-003 y HU-004) | [PEND] |
| Si el restablecimiento exige captcha o tiene límite de solicitudes por tiempo | No definido (RNF-14 aplica al inicio de sesión y al registro del paciente) | [PEND] |
| Si se cierran las sesiones abiertas al cambiar la contraseña | No definido | [PEND] |
| Si se envía un aviso al correo tras el cambio de contraseña | No definido; notificaciones fuera de alcance | [PEND] |

---

### 3. Precondiciones

- El usuario tiene una cuenta activa con un correo registrado (HU-003, HU-004).
- El servicio de correo saliente está disponible (SRS 5.3).
- El usuario no necesita tener sesión iniciada para solicitar el restablecimiento.

---

### 4. Reglas de negocio

#### RN-01 — Enlace de un solo uso y con vencimiento (RNF-06)
El enlace de restablecimiento solo puede usarse una vez y vence en un plazo definido (propuesta: 60 minutos).

#### RN-02 — Usuario activo con correo registrado (RF-24)
Solo los usuarios activos con correo registrado reciben el enlace. Un usuario desactivado no puede restablecer su contraseña.

#### RN-03 — Enlace usado o vencido se rechaza
Un enlace ya usado o vencido no permite definir una nueva contraseña (RF-24).

#### RN-04 — Contraseña protegida (RNF-03)
La nueva contraseña se almacena cifrada con hash y nunca en texto plano. No se envía por correo.

#### RN-05 — Sin revelar la existencia del correo
La respuesta a la solicitud no indica si el correo ingresado está o no registrado **[I]**.

#### RN-06 — Acceso por rol sin cambios (BR-010)
Restablecer la contraseña no modifica el rol ni los permisos del usuario.

#### RN-07 — Uso exclusivo del correo (SRS 1.2)
El correo se usa únicamente para el restablecimiento de contraseña; no se envían notificaciones ni recordatorios de citas.

---

### 5. Descripción funcional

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

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-003 Gestionar usuarios | Mantiene el correo y el estado activo/inactivo de los usuarios internos. |
| HU-004 Autorregistro y actualización de datos del paciente y HU-005 Registrar y editar pacientes | Registran el correo de los pacientes. |
| HU-001 Iniciar y cerrar sesión | Es el punto de entrada ("¿Olvidó su contraseña?") y donde se usa la nueva contraseña. |
| Servicio de correo saliente (SRS 5.3) | Envía el enlace de restablecimiento; sin él la función no puede operar. |
| Usuario Administrador inicial (SRS 6.2) | Su correo debe poder registrarse para que también pueda restablecer su contraseña. |

---

### 7. Criterios de aceptación

#### CA-01 — Solicitud exitosa
**Dado que** un usuario activo tiene un correo registrado
**Cuando** solicita restablecer su contraseña con ese correo
**Entonces** recibe un enlace de restablecimiento en su correo.

#### CA-02 — Definir una nueva contraseña
**Dado que** el usuario abrió un enlace válido
**Cuando** ingresa una nueva contraseña válida y guarda
**Entonces** su contraseña queda actualizada y puede iniciar sesión con ella.

#### CA-03 — Enlace de un solo uso
**Dado que** un enlace ya se usó para cambiar la contraseña
**Cuando** se intenta usar de nuevo
**Entonces** el sistema lo rechaza.

#### CA-04 — Enlace vencido
**Dado que** un enlace superó su plazo de validez
**Cuando** el usuario lo abre
**Entonces** el sistema lo rechaza e indica que debe solicitar uno nuevo.

#### CA-05 — Vencimiento en 60 minutos
**Dado que** se envió un enlace de restablecimiento
**Cuando** pasan más de 60 minutos sin usarlo
**Entonces** el enlace deja de ser válido (RNF-06).

#### CA-06 — Correo no registrado
**Dado que** se solicita el restablecimiento con un correo que no está registrado
**Cuando** se envía la solicitud
**Entonces** el sistema muestra el mismo mensaje genérico que con un correo registrado, no envía ningún enlace y no revela si el correo existe.

#### CA-07 — Usuario desactivado
**Dado que** el usuario está desactivado
**Cuando** solicita restablecer su contraseña
**Entonces** el sistema no envía ningún enlace y muestra el mismo mensaje genérico.

#### CA-08 — Contraseña protegida
**Dado que** el usuario definió una nueva contraseña
**Cuando** se inspecciona la base de datos
**Entonces** la contraseña aparece cifrada con hash y no en texto plano (RNF-03).

#### CA-09 — Contraseña anterior deja de servir
**Dado que** el usuario restableció su contraseña
**Cuando** intenta iniciar sesión con la contraseña anterior
**Entonces** el sistema rechaza el acceso.

#### CA-10 — Contraseña inválida o sin coincidencia
**Dado que** el usuario abrió un enlace válido
**Cuando** ingresa una contraseña que no cumple las reglas o que no coincide con su confirmación
**Entonces** el sistema rechaza el cambio, conserva la contraseña actual y mantiene válido el enlace hasta que venza o se use con éxito.

#### CA-11 — Aplica a todos los roles
**Dado que** un usuario de cualquier rol (Paciente, Personal administrativo, Médico, Administrador o Contabilidad) está activo y tiene correo registrado
**Cuando** solicita restablecer su contraseña
**Entonces** el proceso funciona igual para todos.

#### CA-12 — No cambia rol ni permisos
**Dado que** un usuario restableció su contraseña
**Cuando** inicia sesión con la nueva
**Entonces** conserva su mismo rol y los mismos permisos (BR-010).

#### CA-13 — Nueva solicitud invalida el enlace anterior
**Dado que** un usuario solicitó dos enlaces seguidos
**Cuando** intenta usar el primero
**Entonces** el sistema lo rechaza y solo es válido el más reciente.

#### CA-14 — Falla del servicio de correo
**Dado que** el servicio de correo no está disponible
**Cuando** el usuario solicita el restablecimiento
**Entonces** el sistema informa que no pudo procesar la solicitud y que reintente más tarde, sin cambiar la contraseña.

---

### 8. Caso exitoso

**Escenario:** una paciente olvidó su contraseña.

| Paso | Detalle |
|---|---|
| Entrada | María Rojas, en la pantalla de inicio de sesión, elige "¿Olvidó su contraseña?" e ingresa su correo registrado. |
| Validación | El sistema verifica que el correo tenga formato válido y pertenezca a un usuario activo. |
| Procesamiento | Genera un enlace de un solo uso con vencimiento de 60 minutos y lo envía por correo. Muestra el mensaje genérico de que, si el correo está registrado, recibirá un enlace. |
| Resultado | María abre el enlace dentro del plazo, define una nueva contraseña y guarda. El enlace queda inválido y puede iniciar sesión con la nueva contraseña (HU-001). |

---

### 9. Casos de error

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

### 10. Integridad / No modificación

Si la solicitud o el cambio fallan por cualquier motivo:

- La contraseña actual del usuario permanece sin cambios.
- No se modifica el rol, el estado, ni los datos del usuario.
- No se genera ningún efecto sobre las citas ni sobre otros usuarios.

Cuando el cambio se realiza:

- El enlace queda invalidado de inmediato y no puede reutilizarse.
- La nueva contraseña se guarda solo cifrada; nunca se envía ni se muestra.
- Ningún enlace permite cambiar la contraseña de un usuario distinto al que lo solicitó.

---

### 11. Gherkin / BDD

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

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Reglas de la nueva contraseña (longitud mínima, complejidad); pendiente desde HU-003 y HU-004 | Pendiente de definición |
| Unicidad del correo entre usuarios: si dos cuentas comparten correo, qué cuenta se restablece; pendiente desde HU-003 y HU-004 | Pendiente de definición |
| Si el restablecimiento exige captcha o tiene límite de solicitudes por tiempo para evitar abuso (RNF-14 cubre solo inicio de sesión y registro del paciente) | Pendiente de definición |
| Si al cambiar la contraseña se cierran las sesiones abiertas del usuario | Pendiente de definición |
| Si se envía un aviso al correo cuando la contraseña fue cambiada | Pendiente de definición (las notificaciones están fuera de alcance salvo este envío) |
| Confirmación del plazo de 60 minutos de RNF-06 (valor propuesto) | Pendiente de confirmación |
| Texto del correo y del mensaje genérico mostrado al usuario | Pendiente de definición |
| Qué ocurre si un usuario interno no tiene correo registrado (¿quién restablece su contraseña?, ¿el Administrador?) | Pendiente de definición |

---

## HU-004 — Autorregistro y actualización de datos del paciente

> **Como** paciente (o persona que desea serlo),
> **quiero** crear mi propia cuenta y mantener actualizados mis datos personales,
> **para** poder reservar y consultar mis citas por mi cuenta, sin depender de una llamada o de una visita al centro médico.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-004 |
| Título | Autorregistro y actualización de datos del paciente |
| Módulo | Pacientes |
| Actor principal | Paciente (visitante sin cuenta para el registro; paciente autenticado para la actualización) **[P]** |
| Prioridad (MoSCoW) | Must **[P]** (RF-04) |
| Estimación | 5 Story Points — *Justificación:* dos flujos (registro y edición), 8 campos con validaciones, unicidad de documento, captcha accesible con bloqueo temporal y creación de cuenta con rol y contraseña protegida. Complejidad media. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-04 · F-03 → O-01, O-03 → P-01, P-04 · BR-010 · RNF-03, RNF-05, RNF-14 · CU-01 (requisito previo: cuenta de paciente).

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Paciente | [P] |
| Necesidad | Crear su cuenta y editar sus datos | [P] |
| Valor | Que el paciente reserve citas por sí mismo, reduciendo la carga del personal administrativo (P-04) y centralizando la información (O-01) | [P] |
| Módulo | Pacientes (F-03) | [P] |
| Datos de registro | Nombres, apellidos, documento de identidad, correo, teléfono, usuario, contraseña y captcha | [P]; el documento de identidad es [PR] |
| Rol de la cuenta creada | Paciente | [P] |
| Documento de identidad repetido | Se rechaza el registro | [P] |
| Captcha en el registro | Aplica al registro del paciente (aritmético, accesible, con bloqueo temporal tras 5 intentos fallidos seguidos) | [P] (RNF-14) |
| Campos obligatorios | "Datos obligatorios" sin lista explícita; se asumen todos los campos de registro | [I] |
| Contraseña cifrada con hash | Sí | [PR] (RNF-03) |
| Qué campos puede editar el paciente | El SRS dice "editar sus datos" sin precisar | [PEND] |
| Si el documento de identidad es editable | No definido | [PEND] |
| Reglas de la contraseña, formato del documento y del teléfono | No definidos | [PEND] |
| Unicidad de usuario y de correo | El SRS solo exige unicidad del documento; el usuario único se infiere por el inicio de sesión | [I] / [PEND] (correo) |
| Verificación del correo al registrarse | No definida | [PEND] |
| Si tras registrarse se inicia sesión automáticamente | No definido | [PEND] |
| Qué ocurre si el documento ya fue registrado por el Personal administrativo (HU-005) y el paciente aún no tiene cuenta | No definido (el rechazo por documento existente impediría crear la cuenta) | [PEND] |

---

### 3. Precondiciones

- **Registro:** la persona no tiene sesión iniciada y accede a la pantalla de registro mediante un navegador compatible (Chrome o Edge) por HTTPS.
- **Actualización:** el paciente tiene sesión iniciada (HU-001) con rol Paciente y solo puede editar sus propios datos.

---

### 4. Reglas de negocio

#### RN-01 — Documento de identidad único
No puede registrarse un paciente cuyo documento de identidad ya exista (RF-04).

#### RN-02 — Cuenta con rol Paciente
El registro crea una cuenta con el rol Paciente; el paciente no puede asignarse otro rol (BR-010, BR-005).

#### RN-03 — Captcha obligatorio en el registro
El registro exige resolver un captcha aritmético sencillo en texto, compatible con lectores de pantalla. Tras 5 intentos fallidos seguidos, se aplica un bloqueo temporal (RNF-14). *La duración del bloqueo está pendiente de definición.*

#### RN-04 — Contraseña protegida
La contraseña se almacena cifrada con hash y nunca en texto plano (RNF-03).

#### RN-05 — Solo datos propios
El paciente solo puede ver y editar sus propios datos (BR-010).

#### RN-06 — Nombre de usuario único
No pueden existir dos cuentas con el mismo nombre de usuario **[I]**.

---

### 5. Descripción funcional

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

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | Tras el registro, el paciente ingresa con su usuario, contraseña y captcha; la edición requiere sesión de paciente. |
| HU-002 Restringir acceso por rol | Garantiza que el paciente solo acceda a sus propios datos y que la cuenta creada tenga solo las funciones del rol Paciente. |
| HU-005 Registrar y editar pacientes (relacionada) | Comparte campos y reglas (documento único); define la convivencia entre pacientes registrados por el personal y pacientes con cuenta propia. |
| HU-011 Reservar cita (dependiente de esta HU) | Un paciente necesita cuenta para reservar por sí mismo. |

---

### 7. Criterios de aceptación

#### CA-01 — Registro exitoso
**Dado que** un visitante no tiene cuenta
**Cuando** completa los datos obligatorios con un documento no registrado, un usuario disponible y resuelve el captcha, y confirma
**Entonces** se crea su cuenta con rol Paciente y puede iniciar sesión.

#### CA-02 — Campos obligatorios incompletos
**Dado que** un visitante está en el formulario de registro
**Cuando** deja vacío algún campo obligatorio y confirma
**Entonces** el sistema indica los campos faltantes y no crea la cuenta.

#### CA-03 — Documento de identidad ya existente
**Dado que** ya existe un paciente con el documento "1234567"
**Cuando** un visitante intenta registrarse con ese mismo documento
**Entonces** el sistema rechaza el registro y no crea la cuenta.

#### CA-04 — Nombre de usuario repetido
**Dado que** ya existe una cuenta con el usuario "jperez"
**Cuando** un visitante intenta registrarse con ese usuario
**Entonces** el sistema rechaza el registro y solicita elegir otro.

#### CA-05 — Captcha incorrecto en el registro
**Dado que** un visitante completó correctamente el formulario
**Cuando** responde mal el captcha
**Entonces** el sistema no procesa el registro y solicita resolver un captcha nuevo.

#### CA-06 — Bloqueo tras 5 intentos fallidos
**Dado que** un visitante falló el captcha del registro 5 veces seguidas
**Cuando** intenta registrarse de nuevo
**Entonces** el sistema lo bloquea temporalmente e informa que debe esperar.

#### CA-07 — Contraseña protegida
**Dado que** se creó una cuenta de paciente
**Cuando** se inspecciona la base de datos
**Entonces** la contraseña aparece cifrada con hash y no en texto plano.

#### CA-08 — Actualización exitosa de datos propios
**Dado que** un paciente está autenticado
**Cuando** modifica sus datos editables y guarda
**Entonces** los cambios se guardan y se muestran actualizados.

#### CA-09 — Actualización con datos inválidos
**Dado que** un paciente está editando sus datos
**Cuando** deja vacío un campo obligatorio o ingresa un correo con formato inválido y guarda
**Entonces** el sistema rechaza el cambio y conserva los datos anteriores.

#### CA-10 — Edición solo de datos propios
**Dado que** un paciente está autenticado
**Cuando** intenta ver o editar los datos de otro paciente
**Entonces** el sistema deniega el acceso.

#### CA-11 — Cuenta limitada al rol Paciente
**Dado que** un visitante completó su registro
**Cuando** ingresa por primera vez
**Entonces** accede solo a las funciones del rol Paciente y no puede asignarse otro rol.

---

### 8. Caso exitoso

**Escenario:** un visitante se registra y luego corrige su teléfono.

| Paso | Detalle |
|---|---|
| Entrada | María Rojas ingresa nombres, apellidos, documento "7654321", correo, teléfono, usuario "mrojas", contraseña y responde el captcha ("¿Cuánto es 5 + 2?" → 7). |
| Validación | El sistema verifica campos obligatorios, que el documento y el usuario no existan, el formato del correo y el captcha. |
| Procesamiento | Crea el paciente y su cuenta con rol Paciente, con la contraseña cifrada. |
| Resultado | María puede iniciar sesión (HU-001). Más tarde, ya autenticada, cambia su teléfono y guarda; el nuevo número queda registrado. |

---

### 9. Casos de error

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

### 10. Integridad / No modificación

Si el registro falla:

- No se crea el paciente ni la cuenta de usuario (sin registros parciales: no puede existir un paciente sin cuenta ni una cuenta sin paciente por un fallo intermedio).
- No se modifican pacientes, cuentas ni citas existentes.
- El documento y el nombre de usuario rechazados no quedan reservados.

Si la edición falla:

- Se conservan íntegramente los datos anteriores del paciente.
- No se modifican citas, rol ni estado de la cuenta.

---

### 11. Gherkin / BDD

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

### 12. Información pendiente de definición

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

---

## HU-005 — Registrar y editar pacientes

> **Como** miembro del Personal administrativo,
> **quiero** registrar pacientes, buscarlos por nombre o documento y editar sus datos,
> **para** poder reservarles citas cuando acuden o llaman al centro médico, sin que el paciente deba crear antes una cuenta por su cuenta.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-005 |
| Título | Registrar y editar pacientes |
| Módulo | Pacientes |
| Actor principal | Personal administrativo **[P]** |
| Prioridad (MoSCoW) | Must **[P]** (RF-05) |
| Estimación | 3 Story Points — *Justificación:* registro, edición y búsqueda de pacientes con validaciones de obligatoriedad y unicidad del documento; reutiliza los campos y reglas de HU-004 y no incluye captcha ni bloqueo. Complejidad baja-media. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-05 · F-03 → O-01, O-03 → P-01, P-04 · BR-006, BR-008, BR-010 · CU-02 (flujo "Busca o registra al paciente").

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Personal administrativo | [P] |
| Necesidad | Registrar y editar pacientes; buscarlos por nombre o documento | [P] |
| Valor | Atender presencial o telefónicamente a pacientes sin cuenta y agilizar la reserva (P-04, O-03); centralizar datos (O-01) | [P] |
| Módulo | Pacientes (F-03) | [P] |
| Datos | Mismos que HU-004, "a nombre del paciente": nombres, apellidos, documento de identidad, correo, teléfono (y usuario y contraseña según se defina) | [P] "igual que RF-04" |
| Documento único | Heredado de RF-04: documento ya existente se rechaza | [P] / [I] |
| Resultado esperado | El paciente queda disponible para reservar citas | [P] |
| Búsqueda | Por nombre o documento | [P] |
| Límite del rol | No accede a información clínica | [P] (BR-006) |
| Los registros no se eliminan | BR-008 citada en RF-05 | [P] |
| Si se crea cuenta de usuario (usuario y contraseña) para el paciente registrado por el personal | RF-05 dice "igual que RF-04" pero la aceptación habla de un "paciente sin cuenta" | [PEND] |
| Si se exige captcha al personal | RNF-14 lo aplica al registro y al inicio de sesión del paciente; no se menciona para el personal | [I] no se exige / [PEND] |
| Si el personal puede desactivar pacientes | RF-05 solo menciona registrar y editar | [PEND] |
| Si el personal puede editar el documento de identidad | No definido | [PEND] |
| Tipo de coincidencia de la búsqueda (parcial o exacta) | No definido | [PEND] |
| Convivencia con el autorregistro (HU-004) cuando el documento ya existe | No definida | [PEND] |

---

### 3. Precondiciones

- El Personal administrativo tiene sesión iniciada (HU-001) y su rol le permite registrar pacientes (HU-002, BR-006).
- Para editar: el paciente ya está registrado.

---

### 4. Reglas de negocio

#### RN-01 — Registro de pacientes por el Personal administrativo (BR-006)
El Personal administrativo registra pacientes y asiste en la reserva y gestión de citas; no accede a información clínica.

#### RN-02 — Documento de identidad único
No puede registrarse un paciente cuyo documento de identidad ya exista (regla de RF-04, aplicable por "igual que RF-04").

#### RN-03 — Sin eliminación (BR-008)
Los registros no se eliminan; el Personal administrativo registra y edita, no elimina pacientes **[I]**.

#### RN-04 — Solo datos personales visibles
En la búsqueda y la edición solo se muestran datos personales y de contacto; nunca información clínica (BR-006, BR-011).

#### RN-05 — Paciente disponible para reservar
Un paciente registrado queda disponible para que se le reserve una cita (RF-05, aceptación; HU-012).

---

### 5. Descripción funcional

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

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El personal debe autenticarse. |
| HU-002 Restringir acceso por rol | Garantiza que solo el Personal administrativo acceda y que no vea información clínica. |
| HU-004 Autorregistro y actualización de datos del paciente (relacionada) | Comparten campos y reglas (documento único); deben resolverse juntas las pendientes sobre la cuenta del paciente. |
| HU-012 Reservar cita asistida (dependiente de esta HU) | Necesita pacientes registrados para reservarles citas. |

---

### 7. Criterios de aceptación

#### CA-01 — Registro exitoso de un paciente
**Dado que** un paciente no está registrado
**Cuando** el Personal administrativo completa los datos obligatorios con un documento no registrado y guarda
**Entonces** el paciente queda registrado y disponible para reservarle citas.

#### CA-02 — Campos obligatorios incompletos
**Dado que** el Personal administrativo está registrando un paciente
**Cuando** deja vacío algún campo obligatorio y guarda
**Entonces** el sistema indica los campos faltantes y no registra al paciente.

#### CA-03 — Documento de identidad ya existente
**Dado que** ya existe un paciente con el documento "1234567"
**Cuando** el personal intenta registrar otro con ese documento
**Entonces** el sistema rechaza el registro y no crea un paciente duplicado.

#### CA-04 — Buscar paciente por nombre
**Dado que** existen pacientes registrados
**Cuando** el personal busca por nombre
**Entonces** el sistema lista los pacientes coincidentes con sus datos personales.

#### CA-05 — Buscar paciente por documento
**Dado que** existe un paciente con el documento "7654321"
**Cuando** el personal busca por ese documento
**Entonces** el sistema muestra al paciente correspondiente.

#### CA-06 — Búsqueda sin resultados
**Dado que** no existe ningún paciente que coincida
**Cuando** el personal realiza la búsqueda
**Entonces** el sistema informa que no hay resultados y permite registrar un paciente nuevo.

#### CA-07 — Edición exitosa
**Dado que** existe un paciente registrado
**Cuando** el personal modifica sus datos editables y guarda
**Entonces** los cambios se guardan y se muestran actualizados.

#### CA-08 — Edición con datos inválidos
**Dado que** el personal está editando un paciente
**Cuando** deja vacío un campo obligatorio o ingresa un correo con formato inválido y guarda
**Entonces** el sistema rechaza el cambio y conserva los datos anteriores.

#### CA-09 — Sin acceso a información clínica
**Dado que** el personal consulta o edita un paciente
**Cuando** revisa la información mostrada
**Entonces** solo ve datos personales y de contacto, sin información clínica (BR-006).

#### CA-10 — No existe eliminación de pacientes
**Dado que** el personal consulta el detalle de un paciente
**Cuando** revisa las acciones disponibles
**Entonces** no hay opción de eliminarlo.

#### CA-11 — Acceso restringido al Personal administrativo
**Dado que** un usuario con rol Médico, Contabilidad o Paciente está autenticado
**Cuando** intenta registrar o buscar pacientes por esta función
**Entonces** el sistema deniega el acceso.

---

### 8. Caso exitoso

**Escenario:** una persona llama al centro y no tiene cuenta.

| Paso | Detalle |
|---|---|
| Entrada | El personal busca por documento "5551234" y no encuentra resultados; elige "Registrar paciente" e ingresa nombres, apellidos, documento, correo y teléfono. |
| Validación | El sistema verifica campos obligatorios, formato del correo y que el documento no exista. |
| Procesamiento | Guarda al paciente. |
| Resultado | El paciente queda registrado y disponible; el personal puede continuar con la reserva asistida (HU-012). Si luego el paciente corrige su teléfono, el personal lo edita y guarda. |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Campos obligatorios vacíos | Guardar registro | Mensaje de campos faltantes | No se crea el paciente |
| E-02 | Documento ya registrado | Guardar registro | Registro rechazado | Paciente existente |
| E-03 | Correo con formato inválido | Guardar registro o edición | Mensaje de formato inválido | No se crea el paciente; en edición se conservan los datos anteriores |
| E-04 | Edición con campos obligatorios vacíos | Guardar | Cambio rechazado | Datos previos del paciente |
| E-05 | Búsqueda sin coincidencias | Buscar | Mensaje de sin resultados | Ningún dato |
| E-06 | Usuario sin rol de Personal administrativo | Abrir la función | Acceso denegado | Ningún paciente |

---

### 10. Integridad / No modificación

Si el registro falla:

- No se crea el paciente ni queda un registro parcial.
- No se modifican pacientes existentes, citas ni información clínica.

Si la edición falla:

- Se conservan íntegramente los datos anteriores del paciente.
- No se modifican citas ni el historial del paciente.

Ninguna operación de esta HU elimina pacientes ni modifica información clínica.

---

### 11. Gherkin / BDD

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

### 12. Información pendiente de definición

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

---

## HU-006 — Gestionar centros médicos

> **Como** Administrador de MediCita,
> **quiero** registrar, editar, activar y desactivar los centros médicos,
> **para** que los pacientes puedan elegir en qué centro desean atenderse y que médicos, horarios y citas queden asociados al centro correcto.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-006 |
| Título | Gestionar centros médicos |
| Módulo | Catálogos y disponibilidad |
| Actor principal | Administrador **[P]** |
| Prioridad (MoSCoW) | Must **[P]** (RF-06) |
| Estimación | 2 Story Points — *Justificación:* catálogo simple con 3 campos, edición y activación/desactivación, sin cálculos ni integraciones. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-06 · F-04 → O-01 → P-01 · BR-004, BR-005, BR-008 · A-03 (dos centros en una única instalación y base de datos) · CU-05.

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Administrador | [P] |
| Necesidad | Crear, editar, activar y desactivar centros médicos | [P] |
| Valor | El paciente elige el centro; datos centralizados (O-01) | [P] |
| Módulo | Catálogos y disponibilidad (F-04) | [P] |
| Datos | Nombre, dirección y teléfono del centro | [PR] |
| Cantidad de centros | El sistema gestiona dos centros médicos | [P] |
| Los centros se desactivan, no se eliminan | Sí | [P] (BR-008) |
| Un centro desactivado no se ofrece para nuevas reservas | Análogo a lo definido para especialidades (RF-07) | [I] |
| Las citas previas de un centro desactivado se conservan | Análogo a RF-07 y BR-008 | [I] |
| Nombre de centro único | No definido | [PEND] |
| Si el sistema limita a dos centros o permite más | No definido | [PEND] |
| Qué ocurre con médicos, horarios y citas Confirmadas futuras al desactivar un centro | No definido | [PEND] |
| Obligatoriedad de cada campo (dirección, teléfono) | No definida | [PEND] |

---

### 3. Precondiciones

- El Administrador tiene sesión iniciada (HU-001) y su rol le permite gestionar centros (HU-002, BR-005).
- Para editar, activar o desactivar: el centro ya existe.

---

### 4. Reglas de negocio

#### RN-01 — Gestión reservada al Administrador (BR-005)
Solo el Administrador gestiona centros médicos.

#### RN-02 — Desactivar, no eliminar (BR-008)
Los centros se desactivan, no se eliminan.

#### RN-03 — El paciente elige el centro
Los centros activos aparecen como opción para el paciente al buscar disponibilidad y reservar (RF-06 aceptación; alcance 1.2, punto 3).

#### RN-04 — Un médico pertenece a un único centro (BR-004)
Cada médico se asigna a un solo centro (se aplica en HU-008). El centro es la referencia de esa asignación.

#### RN-05 — Centro desactivado no se ofrece para nuevas reservas
Un centro desactivado no aparece como opción para nuevas reservas, y las citas anteriores se conservan **[I]**.

---

### 5. Descripción funcional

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

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El Administrador debe autenticarse. |
| HU-002 Restringir acceso por rol | Garantiza que solo el Administrador gestione centros. |
| HU-008 Gestionar médicos (dependiente) | Cada médico se asigna a un centro existente. |
| HU-009 Gestionar horarios de atención (dependiente) | Los horarios se ofrecen en un centro. |
| HU-010 Consultar disponibilidad y HU-011 Reservar cita (dependientes) | El paciente elige el centro entre los activos. |

---

### 7. Criterios de aceptación

#### CA-01 — Registrar un centro
**Dado que** el Administrador está autenticado
**Cuando** completa nombre, dirección y teléfono y guarda
**Entonces** el centro queda registrado y activo, y aparece como opción para el paciente.

#### CA-02 — Campos obligatorios
**Dado que** el Administrador está registrando un centro
**Cuando** deja vacío un campo obligatorio y guarda
**Entonces** el sistema indica los campos faltantes y no registra el centro.

#### CA-03 — Nombre repetido
**Dado que** ya existe un centro con el nombre "Centro Sur"
**Cuando** el Administrador intenta registrar otro con el mismo nombre
**Entonces** el sistema rechaza el registro.

#### CA-04 — Editar un centro
**Dado que** existe un centro
**Cuando** el Administrador modifica su dirección o teléfono y guarda
**Entonces** los cambios se guardan y se reflejan en el listado.

#### CA-05 — Desactivar un centro
**Dado que** existe un centro activo
**Cuando** el Administrador lo desactiva
**Entonces** deja de aparecer como opción para nuevas reservas y sus citas anteriores se conservan.

#### CA-06 — Reactivar un centro
**Dado que** existe un centro desactivado
**Cuando** el Administrador lo activa
**Entonces** vuelve a aparecer como opción para el paciente.

#### CA-07 — No existe eliminación
**Dado que** el Administrador consulta el detalle de un centro
**Cuando** revisa las acciones disponibles
**Entonces** no existe la opción de eliminarlo; solo editar y activar o desactivar.

#### CA-08 — Acceso restringido al Administrador
**Dado que** un usuario con rol distinto de Administrador está autenticado
**Cuando** intenta abrir la gestión de centros
**Entonces** el sistema deniega el acceso (BR-005).

---

### 8. Caso exitoso

**Escenario:** el Administrador registra un centro médico.

| Paso | Detalle |
|---|---|
| Entrada | El Administrador abre "Gestionar centros", elige "Nuevo centro" e ingresa nombre "Centro Norte", dirección y teléfono. |
| Validación | El sistema verifica campos obligatorios y que el nombre no exista. |
| Procesamiento | Guarda el centro con estado activo. |
| Resultado | "Centro Norte" aparece en el listado y como opción para el paciente al buscar disponibilidad. |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Campos obligatorios vacíos | Guardar | Mensaje de campos faltantes | No se crea ni modifica el centro |
| E-02 | Nombre de centro ya existente | Guardar | Registro rechazado | Centro existente |
| E-03 | Edición con campos obligatorios vacíos | Guardar | Cambio rechazado | Datos previos del centro |
| E-04 | Usuario sin rol de Administrador | Abrir la gestión | Acceso denegado | Ningún centro |
| E-05 | Intento de eliminar un centro | — | No es posible; solo se desactiva | Centro y sus registros asociados |

---

### 10. Integridad / No modificación

Si una operación falla:

- No se crea el centro ni se guarda ninguna modificación parcial.
- No se alteran médicos, horarios ni citas asociados al centro.

Al desactivar un centro:

- No se elimina ni se modifica ningún médico, horario ni cita existente.
- Las citas anteriores se conservan íntegras.

---

### 11. Gherkin / BDD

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

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Obligatoriedad de cada campo (dirección, teléfono) y formatos | Pendiente de definición |
| Unicidad del nombre del centro | Pendiente de definición |
| Si el sistema limita a dos centros o permite registrar más | Pendiente de definición |
| Qué ocurre con los médicos, horarios y citas Confirmadas futuras al desactivar un centro | Pendiente de definición |
| Si los dos centros tienen datos iniciales cargados al instalar o los registra el Administrador | Pendiente de definición |

---

## HU-007 — Gestionar especialidades

> **Como** Administrador de MediCita,
> **quiero** registrar, editar, activar y desactivar las especialidades médicas,
> **para** que los pacientes encuentren la atención que necesitan y que médicos, citas y reportes se organicen por especialidad.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-007 |
| Título | Gestionar especialidades |
| Módulo | Catálogos y disponibilidad |
| Actor principal | Administrador **[P]** |
| Prioridad (MoSCoW) | Must **[P]** (RF-07) |
| Estimación | 2 Story Points — *Justificación:* catálogo simple con 2 campos, edición y activación/desactivación, sin cálculos ni integraciones. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-07 · F-05 → O-01 → P-01 · BR-005, BR-008 · CU-05.

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Administrador | [P] |
| Necesidad | Crear, editar, activar y desactivar especialidades | [P] |
| Valor | Centralizar el catálogo (O-01); permitir reservar y reportar por especialidad | [P] |
| Módulo | Catálogos y disponibilidad (F-05) | [P] |
| Datos | Nombre y descripción | [P] |
| Las especialidades se desactivan, no se eliminan | Sí | [P] (BR-008) |
| Una especialidad desactivada no se ofrece para nuevas reservas y las citas previas se conservan | Sí | [P] (RF-07, aceptación) |
| Nombre de especialidad único | No definido; se infiere por consistencia del catálogo | [I] / [PEND] |
| Obligatoriedad de la descripción | No definida | [PEND] |
| Efecto sobre médicos y horarios asociados al desactivar | No definido | [PEND] |
| Efecto sobre citas Confirmadas futuras al desactivar | No definido (solo se indica que no se ofrece para nuevas reservas) | [PEND] |
| Catálogo inicial de especialidades | No definido | [PEND] |

---

### 3. Precondiciones

- El Administrador tiene sesión iniciada (HU-001) y su rol le permite gestionar especialidades (HU-002, BR-005).
- Para editar, activar o desactivar: la especialidad ya existe.

---

### 4. Reglas de negocio

#### RN-01 — Gestión reservada al Administrador (BR-005)
Solo el Administrador gestiona especialidades.

#### RN-02 — Desactivar, no eliminar (BR-008)
Las especialidades se desactivan, no se eliminan.

#### RN-03 — Especialidad desactivada
Una especialidad desactivada no se ofrece para nuevas reservas, y las citas previas se conservan (RF-07).

#### RN-04 — Nombre único
No pueden existir dos especialidades con el mismo nombre **[I]**.

---

### 5. Descripción funcional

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

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El Administrador debe autenticarse. |
| HU-002 Restringir acceso por rol | Garantiza que solo el Administrador gestione especialidades. |
| HU-008 Gestionar médicos (dependiente) | Cada médico se registra con una especialidad existente. |
| HU-010 Consultar disponibilidad y HU-011 Reservar cita (dependientes) | El paciente filtra y elige entre especialidades activas. |
| HU-021 Reporte de citas (dependiente) | Filtra y agrupa las citas por especialidad. |

---

### 7. Criterios de aceptación

#### CA-01 — Registrar una especialidad
**Dado que** el Administrador está autenticado
**Cuando** ingresa el nombre y la descripción de una especialidad y guarda
**Entonces** la especialidad queda registrada y activa, disponible para asignarse a médicos y ofrecerse en las reservas.

#### CA-02 — Nombre obligatorio
**Dado que** el Administrador está registrando una especialidad
**Cuando** deja el nombre vacío y guarda
**Entonces** el sistema indica que el nombre es obligatorio y no registra la especialidad.

#### CA-03 — Nombre repetido
**Dado que** ya existe la especialidad "Pediatría"
**Cuando** el Administrador intenta registrar otra con el mismo nombre
**Entonces** el sistema rechaza el registro.

#### CA-04 — Editar una especialidad
**Dado que** existe una especialidad
**Cuando** el Administrador modifica su descripción y guarda
**Entonces** los cambios se guardan y se reflejan en el listado.

#### CA-05 — Desactivar una especialidad
**Dado que** existe una especialidad activa con citas registradas
**Cuando** el Administrador la desactiva
**Entonces** no se ofrece para nuevas reservas y las citas previas se conservan.

#### CA-06 — Reactivar una especialidad
**Dado que** existe una especialidad desactivada
**Cuando** el Administrador la activa
**Entonces** vuelve a ofrecerse para nuevas reservas.

#### CA-07 — No existe eliminación
**Dado que** el Administrador consulta el detalle de una especialidad
**Cuando** revisa las acciones disponibles
**Entonces** no existe la opción de eliminarla; solo editar y activar o desactivar.

#### CA-08 — Acceso restringido al Administrador
**Dado que** un usuario con rol distinto de Administrador está autenticado
**Cuando** intenta abrir la gestión de especialidades
**Entonces** el sistema deniega el acceso (BR-005).

---

### 8. Caso exitoso

**Escenario:** el Administrador desactiva una especialidad.

| Paso | Detalle |
|---|---|
| Entrada | El Administrador abre "Gestionar especialidades", selecciona "Dermatología" y elige "Desactivar". |
| Validación | El sistema verifica que la especialidad exista y esté activa, y que quien opera sea Administrador. |
| Procesamiento | Cambia el estado de la especialidad a inactiva. |
| Resultado | "Dermatología" ya no aparece para nuevas reservas, y las citas anteriores se conservan en el historial. |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Nombre vacío | Guardar | Mensaje de campo obligatorio | No se crea ni modifica la especialidad |
| E-02 | Nombre ya existente | Guardar | Registro rechazado | Especialidad existente |
| E-03 | Edición con nombre vacío | Guardar | Cambio rechazado | Datos previos de la especialidad |
| E-04 | Usuario sin rol de Administrador | Abrir la gestión | Acceso denegado | Ninguna especialidad |
| E-05 | Intento de eliminar una especialidad | — | No es posible; solo se desactiva | Especialidad y sus citas asociadas |

---

### 10. Integridad / No modificación

Si una operación falla:

- No se crea la especialidad ni se guarda ninguna modificación parcial.
- No se alteran médicos, horarios ni citas asociados.

Al desactivar una especialidad:

- No se elimina ni se modifica ninguna cita previa.
- No se elimina la especialidad ni sus relaciones con médicos.

---

### 11. Gherkin / BDD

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

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Obligatoriedad de la descripción y longitud máxima de los campos | Pendiente de definición |
| Unicidad del nombre de la especialidad | Pendiente de confirmación (se asume único) |
| Qué ocurre con los médicos y horarios asociados al desactivar una especialidad | Pendiente de definición |
| Qué ocurre con las citas Confirmadas futuras de una especialidad desactivada | Pendiente de definición |
| Catálogo inicial de especialidades (cuáles existen al instalar) | Pendiente de definición |

---

## HU-008 — Gestionar médicos

> **Como** Administrador de MediCita,
> **quiero** registrar y mantener a los médicos con su especialidad, su centro médico y su usuario de acceso,
> **para** que los pacientes puedan elegir médico al reservar y que cada médico atienda en un único centro y acceda a su propia agenda.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-008 |
| Título | Gestionar médicos |
| Módulo | Catálogos y disponibilidad |
| Actor principal | Administrador **[P]** |
| Prioridad (MoSCoW) | Must **[P]** (RF-08) |
| Estimación | 3 Story Points — *Justificación:* registro y edición con datos personales, vínculo con tres entidades (especialidad, centro, usuario), regla de un único centro por médico y activación/desactivación. Complejidad media-baja. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-08 · F-06 → O-01, O-04 → P-01, P-03 · BR-004, BR-005, BR-008 · CU-05.

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Administrador | [P] |
| Necesidad | Gestionar médicos y asignar a cada uno a un único centro | [P] |
| Valor | Que el paciente elija médico y que la agenda de cada médico esté organizada (O-01, O-04) | [P] |
| Módulo | Catálogos y disponibilidad (F-06) | [P] |
| Datos | Datos personales y de contacto, especialidad, centro médico y usuario asociado | [P] |
| Cada médico pertenece a un único centro | Sí; impedir asignarlo a un segundo centro | [P] (BR-004) |
| Los médicos se desactivan, no se eliminan | Catálogos y usuarios se desactivan (BR-008); RF-08 cita BR-008 | [P] |
| Operaciones: crear, editar, activar y desactivar | RF-08 solo detalla la asignación al centro; se completa por analogía con RF-06 y RF-07 | [I] |
| Un médico tiene una sola especialidad | RF-08 dice "especialidad" en singular | [I] |
| El usuario asociado tiene rol Médico y se vincula a un solo médico | Coherente con RF-03, RF-17 y RF-18 | [I] |
| Un médico inactivo no se ofrece para nuevas reservas | Análogo a RF-07 | [I] |
| Lista exacta de datos personales y de contacto | No definida | [PEND] |
| Si el usuario asociado se crea en esta HU o se selecciona uno ya creado en HU-003 | No definido | [PEND] |
| Si se puede cambiar el centro de un médico ya registrado | No definido (BR-004 solo impide asignar un segundo centro) | [PEND] |
| Cambio de especialidad de un médico con citas existentes | No definido | [PEND] |
| Desactivar un médico con citas Confirmadas futuras | No definido | [PEND] |

---

### 3. Precondiciones

- El Administrador tiene sesión iniciada (HU-001) y su rol le permite gestionar médicos (HU-002, BR-005).
- Existen al menos un centro médico activo (HU-006) y una especialidad activa (HU-007) para asignar.
- El usuario con rol Médico existe o puede crearse (HU-003). *El orden está pendiente de definición.*
- Para editar, activar o desactivar: el médico ya está registrado.

---

### 4. Reglas de negocio

#### RN-01 — Gestión reservada al Administrador (BR-005)
Solo el Administrador gestiona médicos.

#### RN-02 — Un único centro por médico (BR-004)
Cada médico pertenece a un único centro médico. El sistema impide asignarlo a un segundo centro.

#### RN-03 — Desactivar, no eliminar (BR-008)
Los médicos se desactivan, no se eliminan **[I]**, y sus registros (citas, atenciones) se conservan.

#### RN-04 — Médico vinculado a especialidad, centro y usuario
Todo médico tiene una especialidad, un centro y un usuario asociado (RF-08).

#### RN-05 — Médico inactivo no recibe nuevas reservas
Un médico desactivado no se ofrece para nuevas reservas **[I]**.

#### RN-06 — Un usuario por médico
Un usuario asociado no puede vincularse a más de un médico **[I]**.

---

### 5. Descripción funcional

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

### 6. Dependencias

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

### 7. Criterios de aceptación

#### CA-01 — Registrar un médico
**Dado que** el Administrador está autenticado y existen un centro y una especialidad activos
**Cuando** completa los datos del médico, selecciona especialidad, centro y usuario asociado, y guarda
**Entonces** el médico queda registrado, activo y asignado a ese único centro.

#### CA-02 — Campos obligatorios
**Dado que** el Administrador está registrando un médico
**Cuando** deja vacío un campo obligatorio y guarda
**Entonces** el sistema indica los campos faltantes y no registra al médico.

#### CA-03 — Un único centro por médico
**Dado que** un médico está registrado en un centro
**Cuando** se intenta asignarlo además a un segundo centro
**Entonces** el sistema lo impide y el médico conserva su centro original.

#### CA-04 — Usuario asociado ya vinculado
**Dado que** un usuario ya está asociado a un médico
**Cuando** el Administrador intenta asociarlo a otro médico
**Entonces** el sistema rechaza la operación.

#### CA-05 — Editar un médico
**Dado que** existe un médico registrado
**Cuando** el Administrador modifica sus datos de contacto y guarda
**Entonces** los cambios se guardan y se reflejan en el listado.

#### CA-06 — Desactivar un médico
**Dado que** existe un médico activo con citas registradas
**Cuando** el Administrador lo desactiva
**Entonces** no se ofrece para nuevas reservas y sus citas e historial se conservan.

#### CA-07 — Reactivar un médico
**Dado que** existe un médico desactivado
**Cuando** el Administrador lo activa
**Entonces** vuelve a ofrecerse para nuevas reservas.

#### CA-08 — No existe eliminación
**Dado que** el Administrador consulta el detalle de un médico
**Cuando** revisa las acciones disponibles
**Entonces** no existe la opción de eliminarlo; solo editar y activar o desactivar.

#### CA-09 — Acceso restringido al Administrador
**Dado que** un usuario con rol distinto de Administrador está autenticado
**Cuando** intenta abrir la gestión de médicos
**Entonces** el sistema deniega el acceso (BR-005).

---

### 8. Caso exitoso

**Escenario:** el Administrador registra a un médico nuevo.

| Paso | Detalle |
|---|---|
| Entrada | El Administrador abre "Gestionar médicos", elige "Nuevo médico" e ingresa nombres, apellidos y contacto; selecciona la especialidad "Pediatría", el centro "Centro Sur" y el usuario asociado "drlopez". |
| Validación | El sistema verifica campos obligatorios, que especialidad y centro estén activos y que el usuario tenga rol Médico y esté libre. |
| Procesamiento | Guarda al médico, asignado a un único centro y a su usuario. |
| Resultado | El médico aparece en el listado como activo. El Administrador puede definir sus horarios (HU-009) y los pacientes podrán elegirlo al reservar. |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Campos obligatorios vacíos | Guardar | Mensaje de campos faltantes | No se crea ni modifica el médico |
| E-02 | Asignación a un segundo centro | Guardar | Operación impedida | Centro original del médico |
| E-03 | Usuario asociado ya vinculado a otro médico, o sin rol Médico | Guardar | Operación rechazada | Médico y usuario existentes |
| E-04 | Centro o especialidad inactivos o inexistentes | Guardar | Selección rechazada | No se crea ni modifica el médico |
| E-05 | Usuario sin rol de Administrador | Abrir la gestión | Acceso denegado | Ningún médico |
| E-06 | Intento de eliminar un médico | — | No es posible; solo se desactiva | Médico y sus registros asociados |

---

### 10. Integridad / No modificación

Si una operación falla:

- No se crea el médico ni se guarda ninguna modificación parcial.
- No queda un médico asignado a dos centros, ni sin especialidad, centro o usuario asociado.
- No se alteran horarios, citas ni historial.

Al desactivar un médico:

- No se elimina ni modifica ninguna cita, atención ni historial.
- No se elimina su usuario asociado ni sus horarios.

---

### 11. Gherkin / BDD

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

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Lista exacta de datos personales y de contacto del médico y cuáles son obligatorios | Pendiente de definición |
| Si el usuario asociado se crea desde esta HU o debe existir antes (HU-003) | Pendiente de definición |
| Si se puede cambiar el centro de un médico ya registrado y qué ocurre con sus horarios y citas | Pendiente de definición |
| Si se puede cambiar la especialidad de un médico con citas existentes | Pendiente de definición |
| Qué ocurre con las citas Confirmadas futuras al desactivar un médico | Pendiente de definición |
| Si un médico puede tener más de una especialidad (se asume una sola) | Pendiente de confirmación |
| Cantidad esperada de médicos por centro | Pendiente de definición (riesgo R-06 del SRS) |

---

## HU-009 — Gestionar horarios de atención

> **Como** Administrador de MediCita,
> **quiero** definir los horarios de atención de cada médico y la duración de sus franjas,
> **para** que el sistema ofrezca a los pacientes solo horarios reales y reservables, y se eviten conflictos y citas duplicadas en la agenda del médico.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-009 |
| Título | Gestionar horarios de atención |
| Módulo | Catálogos y disponibilidad |
| Actor principal | Administrador **[P]** |
| Prioridad (MoSCoW) | Must **[P]** (RF-09) |
| Estimación | 5 Story Points — *Justificación:* generación de franjas a partir de días, hora de inicio, hora de fin y duración configurable; validación de solapamiento por médico; y posible impacto sobre citas existentes al modificar un horario. Complejidad media. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-09 · F-07 → O-02, O-04 → P-02, P-03 · BR-005, BR-009 · A-02 (zona horaria America/La_Paz) · CU-05 (flujo alterno: horario solapado se rechaza).

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Administrador | [P] |
| Necesidad | Definir horarios de atención de los médicos | [P] |
| Valor | Evitar conflictos de horario (P-02, O-02) y dar visibilidad de la disponibilidad al paciente (P-03, O-04) | [P] |
| Módulo | Catálogos y disponibilidad (F-07) | [P] |
| Datos | Médico, días, hora de inicio, hora de fin y duración de cada franja | [P] |
| Duración de la franja | Por defecto 30 minutos, configurable por el Administrador | [P] confirmado |
| Franja (slot) | Intervalo reservable dentro de un horario de atención | [PR] (SRS 1.5) |
| Horario de atención | Días y horas en que un médico atiende en un centro | [P] (SRS 1.5) |
| Generación de franjas | El sistema genera las franjas reservables | [P] |
| No se pueden solapar horarios del mismo médico | Sí | [P] |
| El centro del horario es el centro del médico | Por BR-004 (un médico, un solo centro) | [I] |
| Hora de fin posterior a la de inicio | Condición lógica de validez | [I] |
| Zona horaria America/La_Paz, hora de 24 horas, fecha dd/mm/aaaa | Sí | [I] (A-02) / [PR] (SRS 6.3) |
| Operaciones: registrar, editar y desactivar horarios | RF-09 solo detalla el registro; se completa por analogía con los demás catálogos | [I] |
| Si "días" son días de la semana recurrentes o fechas específicas | No definido | [PEND] |
| Vigencia del horario (fecha de inicio y fin) | No definida | [PEND] |
| Si la duración de franja se define por horario o es general | No definido ("configurable por el Administrador") | [PEND] |
| Qué ocurre con las citas Confirmadas si se modifica o desactiva un horario | No definido | [PEND] |
| Feriados, vacaciones o ausencias del médico | No mencionados en el SRS | [PEND] |

---

### 3. Precondiciones

- El Administrador tiene sesión iniciada (HU-001) y su rol le permite gestionar horarios (HU-002, BR-005).
- Existe el médico al que se asignará el horario, activo y con centro asignado (HU-008).
- Para editar o desactivar: el horario ya existe.

---

### 4. Reglas de negocio

#### RN-01 — Gestión reservada al Administrador (BR-005)
Solo el Administrador gestiona horarios de atención.

#### RN-02 — Sin solape de horarios del mismo médico
No se puede registrar un horario que se solape con otro del mismo médico (RF-09).

#### RN-03 — Franjas reservables
El horario genera franjas reservables de la duración indicada; por defecto 30 minutos, configurable por el Administrador (RF-09).

#### RN-04 — Reservas solo dentro del horario (BR-009)
No se pueden reservar citas fuera del horario de atención del médico. Las franjas generadas por este horario son las únicas reservables.

#### RN-05 — Horario ligado al centro del médico
El horario pertenece al médico y se atiende en el centro al que este está asignado (BR-004) **[I]**.

#### RN-06 — Validez de las horas
La hora de fin debe ser posterior a la hora de inicio, y la duración de la franja debe ser mayor que cero y caber en el horario **[I]**.

---

### 5. Descripción funcional

1. **Qué hace:** permite al Administrador definir, editar y desactivar los horarios de atención de un médico. A partir de cada horario, el sistema genera las franjas reservables.
2. **Datos que introduce:** médico, días de atención, hora de inicio, hora de fin y duración de cada franja (30 minutos por defecto).
3. **Datos que consulta:** el listado de horarios por médico con sus días, horas, duración y estado **[I]**.
4. **Validaciones:**
   - Campos obligatorios completos.
   - Hora de fin posterior a la de inicio.
   - Duración de franja válida y que quepa en el horario.
   - El horario no se solapa con otro del mismo médico (mismo día y rango de horas que se cruce). Horarios consecutivos (el fin de uno coincide con el inicio de otro) no se consideran solapados **[I]**.
5. **Resultado exitoso:** el horario queda guardado y se generan sus franjas reservables, que se ofrecerán en la consulta de disponibilidad (HU-010).
6. **Resultado ante error:** se informa el motivo (por ejemplo, solapamiento) y no se guarda ningún cambio ni se generan franjas.
7. **Información que se actualiza:** el horario del médico y sus franjas. No se modifican citas existentes por una operación fallida.

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El Administrador debe autenticarse. |
| HU-002 Restringir acceso por rol | Garantiza que solo el Administrador gestione horarios. |
| HU-008 Gestionar médicos | El horario se define para un médico registrado, cuyo centro determina dónde se atiende. |
| HU-006 Gestionar centros médicos (indirecta) | El centro del médico debe existir y estar activo. |
| HU-010 Consultar disponibilidad (dependiente) | Muestra las franjas libres que se generan aquí. |
| HU-011, HU-012 y HU-014 (dependientes) | Reservar y reprogramar citas requieren franjas generadas. |
| HU-017 Consultar agenda del médico (relacionada) | La agenda se organiza sobre los horarios definidos. |

---

### 7. Criterios de aceptación

#### CA-01 — Registrar un horario con duración por defecto
**Dado que** el Administrador está autenticado y existe un médico activo
**Cuando** define días, hora de inicio y hora de fin sin cambiar la duración y guarda
**Entonces** el horario queda registrado y se generan franjas de 30 minutos dentro del rango.

#### CA-02 — Registrar un horario con duración personalizada
**Dado que** el Administrador está registrando un horario
**Cuando** configura una duración de franja distinta de 30 minutos y guarda
**Entonces** se generan franjas con esa duración.

#### CA-03 — Horario solapado
**Dado que** un médico ya tiene un horario definido para el lunes de 08:00 a 12:00
**Cuando** el Administrador registra otro horario del mismo médico el lunes de 11:00 a 14:00
**Entonces** el sistema rechaza el registro y no genera franjas.

#### CA-04 — Horarios consecutivos permitidos
**Dado que** un médico tiene un horario el lunes de 08:00 a 12:00
**Cuando** el Administrador registra otro el mismo día de 12:00 a 16:00
**Entonces** el sistema lo acepta, porque no hay solapamiento.

#### CA-05 — Hora de fin inválida
**Dado que** el Administrador está registrando un horario
**Cuando** la hora de fin es igual o anterior a la de inicio
**Entonces** el sistema rechaza el registro e indica el error.

#### CA-06 — Campos obligatorios
**Dado que** el Administrador está registrando un horario
**Cuando** deja vacío médico, días, hora de inicio, hora de fin o duración, y guarda
**Entonces** el sistema indica los campos faltantes y no registra el horario.

#### CA-07 — Editar un horario
**Dado que** existe un horario sin citas asociadas
**Cuando** el Administrador modifica sus horas y guarda, sin generar solapamiento
**Entonces** los cambios se guardan y las franjas se regeneran según el nuevo horario.

#### CA-08 — Editar generando solapamiento
**Dado que** un médico tiene dos horarios en el mismo día
**Cuando** el Administrador modifica uno de modo que se cruce con el otro
**Entonces** el sistema rechaza el cambio y conserva el horario anterior.

#### CA-09 — Solo franjas dentro del horario son reservables
**Dado que** un médico atiende el lunes de 08:00 a 12:00
**Cuando** se consulta su disponibilidad del lunes
**Entonces** solo existen franjas dentro de ese rango y ninguna a las 13:00 (BR-009).

#### CA-10 — Acceso restringido al Administrador
**Dado que** un usuario con rol distinto de Administrador está autenticado
**Cuando** intenta abrir la gestión de horarios
**Entonces** el sistema deniega el acceso (BR-005).

---

### 8. Caso exitoso

**Escenario:** el Administrador define el horario de un pediatra.

| Paso | Detalle |
|---|---|
| Entrada | El Administrador abre "Gestionar horarios", selecciona al médico "Dr. López" (Centro Sur), indica lunes, miércoles y viernes, de 08:00 a 12:00, con duración de franja de 30 minutos (por defecto). |
| Validación | El sistema verifica campos obligatorios, que 08:00 < 12:00, que 30 minutos cabe en el rango y que no existe solapamiento con otros horarios del Dr. López. |
| Procesamiento | Guarda el horario y genera 8 franjas por día (08:00, 08:30, … 11:30). |
| Resultado | El horario aparece en el listado del médico y las 8 franjas de cada día quedan disponibles para reservar. |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Horario solapado con otro del mismo médico | Guardar | Registro rechazado | Horarios existentes y sus franjas |
| E-02 | Hora de fin igual o anterior a la de inicio | Guardar | Mensaje de error | No se crea ni modifica el horario |
| E-03 | Duración inválida (cero, negativa o mayor que el rango) | Guardar | Mensaje de error | No se crea ni modifica el horario |
| E-04 | Campos obligatorios vacíos | Guardar | Mensaje de campos faltantes | No se crea ni modifica el horario |
| E-05 | Médico inactivo o inexistente | Guardar | Registro rechazado | No se crea el horario |
| E-06 | Edición que provoca solapamiento | Guardar | Cambio rechazado | Horario original y sus franjas |
| E-07 | Usuario sin rol de Administrador | Abrir la gestión | Acceso denegado | Ningún horario |

---

### 10. Integridad / No modificación

Si una operación falla:

- No se crea ni se modifica el horario ni se generan o eliminan franjas parcialmente.
- No quedan horarios solapados para el mismo médico en ningún momento.
- No se alteran citas existentes ni franjas ya reservadas.

Las franjas con cita Confirmada no deben perderse ni quedar libres por una modificación fallida. *El tratamiento de las citas al modificar un horario con éxito está pendiente de definición.*

---

### 11. Gherkin / BDD

```gherkin
Feature: Gestionar horarios de atención

  Scenario: Registrar un horario con duración por defecto
    Given el Administrador está autenticado
    And existe un médico activo
    When define días, hora de inicio y hora de fin sin cambiar la duración y guarda
    Then el horario queda registrado
    And se generan franjas de 30 minutos dentro del rango

  Scenario: Registrar un horario con duración personalizada
    Given el Administrador está registrando un horario
    When configura una duración de franja de 20 minutos y guarda
    Then se generan franjas de 20 minutos

  Scenario: Rechazar un horario solapado
    Given un médico tiene un horario el lunes de 08:00 a 12:00
    When el Administrador registra otro horario del mismo médico el lunes de 11:00 a 14:00
    Then el sistema rechaza el registro
    And no genera franjas

  Scenario: Aceptar horarios consecutivos
    Given un médico tiene un horario el lunes de 08:00 a 12:00
    When el Administrador registra otro el lunes de 12:00 a 16:00
    Then el sistema lo acepta

  Scenario: Hora de fin inválida
    Given el Administrador está registrando un horario
    When la hora de fin es igual o anterior a la hora de inicio
    Then el sistema rechaza el registro

  Scenario: Campos obligatorios vacíos
    Given el Administrador está registrando un horario
    When deja vacío un campo obligatorio y guarda
    Then el sistema indica los campos faltantes
    And no registra el horario

  Scenario: Editar un horario sin solapamiento
    Given existe un horario sin citas asociadas
    When el Administrador modifica sus horas sin generar solapamiento y guarda
    Then los cambios se guardan
    And las franjas se regeneran

  Scenario: Editar un horario generando solapamiento
    Given un médico tiene dos horarios el mismo día
    When el Administrador modifica uno de modo que se cruce con el otro
    Then el sistema rechaza el cambio
    And conserva el horario anterior

  Scenario: Solo hay franjas dentro del horario
    Given un médico atiende el lunes de 08:00 a 12:00
    When se consulta su disponibilidad del lunes
    Then no existe ninguna franja fuera de ese rango

  Scenario: Solo el Administrador gestiona horarios
    Given un usuario autenticado con rol distinto de Administrador
    When intenta abrir la gestión de horarios
    Then el sistema deniega el acceso
```

---

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Si los "días" son días de la semana recurrentes, fechas específicas o ambos | Pendiente de definición |
| Vigencia del horario (fecha de inicio y de fin) | Pendiente de definición |
| Si la duración de franja se define por horario, por médico o es un valor general | Pendiente de definición |
| Qué ocurre con las citas Confirmadas al modificar o desactivar un horario con citas asociadas | Pendiente de definición |
| Si los horarios pueden desactivarse o solo editarse (BR-008 menciona usuarios y catálogos) | Pendiente de definición |
| Feriados, vacaciones y ausencias del médico | Pendiente de definición |
| Duración mínima y máxima permitida para una franja; si se admiten horarios que cruzan la medianoche | Pendiente de definición |

---

## HU-010 — Consultar disponibilidad

> **Como** paciente o miembro del Personal administrativo,
> **quiero** consultar las franjas libres de un médico según centro, especialidad y fecha,
> **para** elegir un horario realmente disponible y reservar una cita rápidamente, sin llamadas ni consultas manuales.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-010 |
| Título | Consultar disponibilidad |
| Módulo | Catálogos y disponibilidad |
| Actor principal | Paciente y Personal administrativo **[P]** |
| Prioridad (MoSCoW) | Must **[P]** (RF-10) |
| Estimación | 3 Story Points — *Justificación:* consulta de solo lectura con 4 filtros encadenados y cálculo de franjas libres (excluyendo ocupadas y pasadas); la complejidad está en la consistencia con reservas y cancelaciones. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-10 · F-07, F-08 → O-03 → P-03 · BR-002, BR-009 · RNF-01, RNF-02 · CU-01 y CU-02 (paso previo a reservar).

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Paciente, Personal administrativo | [P] |
| Necesidad | Conocer la disponibilidad de los médicos | [P] |
| Valor | Resolver la dificultad del paciente para conocer disponibilidad (P-03) y reservar en máximo 5 minutos (O-03) | [P] |
| Módulo | Catálogos y disponibilidad (F-07) | [P] |
| Filtros de entrada | Centro, especialidad, médico y fecha | [P] |
| Resultado | Lista solo franjas libres futuras | [P] |
| Una franja ya reservada no aparece como libre | Sí | [P] (aceptación y BR-002) |
| No se ofrecen franjas pasadas ni fuera del horario de atención | Sí | [I] (BR-009) |
| Solo se muestran centros, especialidades y médicos activos | Coherente con HU-006, HU-007 y HU-008 | [I] |
| Una franja de una cita cancelada o reprogramada vuelve a ser libre | RF-13 libera la franja al cancelar; RF-14 cambia la original a Reprogramada | [P] / [I] |
| Filtros en cascada (centro → especialidad → médico → fecha) | Facilita elegir | [I] |
| La consulta exige sesión iniciada | Coherente con RF-11 (paciente autenticado) y HU-002 | [I] |
| La consulta no modifica datos | Operación de solo lectura | [I] |
| Si el filtro de médico es opcional (ver todos los médicos de una especialidad) | No definido | [PEND] |
| Si se consulta una fecha o un rango de fechas | RF-10 indica "fecha" | [PEND] (se asume una fecha) |
| Anticipación máxima y mínima para reservar (por ejemplo, ¿se ofrece una franja que empieza en 10 minutos?) | No definida (BR-003 solo regula cancelar o reprogramar) | [PEND] |
| Si se avisa al paciente que ya tiene una cita ese día (BR-001) al consultar | No definido (BR-001 se valida al reservar) | [PEND] |

---

### 3. Precondiciones

- El usuario (Paciente o Personal administrativo) tiene sesión iniciada (HU-001) y su rol permite esta consulta (HU-002).
- Existen centros, especialidades, médicos y horarios activos (HU-006, HU-007, HU-008, HU-009).

---

### 4. Reglas de negocio

#### RN-01 — Solo franjas libres (BR-002)
No puede existir más de una cita activa para el mismo médico, fecha y hora; por eso, una franja ocupada por una cita Confirmada no se muestra como libre.

#### RN-02 — Solo franjas futuras (BR-009)
No se pueden reservar citas en fechas u horas pasadas ni fuera del horario de atención del médico; por eso no se muestran franjas pasadas ni fuera de horario.

#### RN-03 — Franjas liberadas
Al cancelar una cita, su franja queda libre (RF-13) y vuelve a mostrarse como disponible. Una cita reprogramada libera su franja original **[I]**.

#### RN-04 — Alcance de los roles
Solo el Paciente y el Personal administrativo consultan la disponibilidad (HU-002, matriz de acceso).

#### RN-05 — Solo elementos activos
Se ofrecen únicamente centros, especialidades y médicos activos **[I]**.

---

### 5. Descripción funcional

1. **Qué hace:** muestra las franjas libres futuras de los médicos que cumplen los filtros indicados.
2. **Datos que introduce:** centro, especialidad, médico y fecha.
3. **Datos que consulta:** franjas generadas por los horarios (HU-009) y citas Confirmadas existentes.
4. **Validaciones:**
   - Se requiere fecha, y centro, especialidad y médico según el flujo **[I]**.
   - La fecha no puede ser pasada **[I]**.
   - Las opciones de cada filtro se limitan a elementos activos y coherentes entre sí (por ejemplo, médicos del centro y la especialidad elegidos).
5. **Resultado exitoso:** se listan las franjas libres futuras con médico, centro, fecha y hora, desde las cuales se puede iniciar la reserva (HU-011, HU-012).
6. **Resultado cuando no hay franjas:** se informa que no hay disponibilidad para esos filtros **[I]**.
7. **Información que se actualiza:** ninguna. Es una consulta de solo lectura.

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El usuario debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la consulta a Paciente y Personal administrativo. |
| HU-006 Gestionar centros médicos | Provee el filtro de centro. |
| HU-007 Gestionar especialidades | Provee el filtro de especialidad. |
| HU-008 Gestionar médicos | Provee el filtro de médico. |
| HU-009 Gestionar horarios de atención | Genera las franjas que se consultan. |
| HU-011, HU-012, HU-014 (dependientes) | Parten de la selección de una franja libre. |
| HU-013 Cancelar cita (relacionada) | Libera franjas que vuelven a mostrarse. |

---

### 7. Criterios de aceptación

#### CA-01 — Consulta exitosa
**Dado que** existe un médico activo con horario definido para una fecha futura
**Cuando** el usuario elige centro, especialidad, médico y esa fecha
**Entonces** el sistema lista sus franjas libres de ese día.

#### CA-02 — Franja reservada no aparece libre
**Dado que** una franja tiene una cita Confirmada
**Cuando** se consulta la disponibilidad de ese médico y fecha
**Entonces** esa franja no aparece como libre.

#### CA-03 — Franja liberada por cancelación
**Dado que** una cita Confirmada fue cancelada
**Cuando** se consulta la disponibilidad de ese médico y fecha
**Entonces** su franja vuelve a aparecer como libre.

#### CA-04 — Sin franjas pasadas
**Dado que** es la fecha actual y algunas franjas ya pasaron
**Cuando** se consulta la disponibilidad de hoy
**Entonces** solo se muestran las franjas futuras.

#### CA-05 — Fecha pasada
**Dado que** el usuario elige una fecha anterior a hoy
**Cuando** consulta la disponibilidad
**Entonces** el sistema no muestra franjas e indica que la fecha no es válida.

#### CA-06 — Sin horario ese día
**Dado que** el médico no atiende en la fecha elegida
**Cuando** se consulta su disponibilidad
**Entonces** el sistema informa que no hay franjas disponibles.

#### CA-07 — Médico o centro inactivos
**Dado que** un médico, una especialidad o un centro está desactivado
**Cuando** se consulta la disponibilidad
**Entonces** no se ofrece para nuevas reservas.

#### CA-08 — Filtros coherentes
**Dado que** el usuario eligió un centro y una especialidad
**Cuando** elige el médico
**Entonces** solo se ofrecen médicos de ese centro y de esa especialidad.

#### CA-09 — Acceso por rol
**Dado que** un usuario con rol Médico, Administrador o Contabilidad está autenticado
**Cuando** intenta consultar la disponibilidad por esta función
**Entonces** el sistema deniega el acceso (HU-002).

#### CA-10 — Tiempo de respuesta
**Dado que** hay uso normal del sistema
**Cuando** se consulta la disponibilidad
**Entonces** el sistema responde en un máximo de 3 segundos (RNF-02).

---

### 8. Caso exitoso

**Escenario:** una paciente busca pediatría en el Centro Sur.

| Paso | Detalle |
|---|---|
| Entrada | La paciente elige el centro "Centro Sur", la especialidad "Pediatría", el médico "Dr. López" y la fecha de mañana (lunes). |
| Validación | El sistema verifica que los elementos estén activos, que la fecha no sea pasada y que el médico atienda ese día. |
| Procesamiento | Calcula las franjas del horario del lunes (08:00 a 12:00, cada 30 minutos) y descarta las que tienen una cita Confirmada. |
| Resultado | Se muestran las franjas libres, por ejemplo 08:00, 08:30, 09:30, 10:00…; la de las 09:00 no aparece porque ya fue reservada. La paciente elige una para reservar (HU-011). |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Fecha anterior a hoy | Consultar | Mensaje de fecha no válida | Ningún dato |
| E-02 | Sin horario del médico en la fecha | Consultar | Mensaje de sin disponibilidad | Ningún dato |
| E-03 | Todas las franjas están ocupadas o pasadas | Consultar | Mensaje de sin disponibilidad | Ningún dato |
| E-04 | Falta algún filtro obligatorio | Consultar | Mensaje solicitando completar los filtros | Ningún dato |
| E-05 | Rol sin permiso | Abrir la consulta | Acceso denegado | Ningún dato |
| E-06 | Sin sesión | Abrir la consulta | Redirección al inicio de sesión | Ningún dato |

---

### 10. Integridad / No modificación

Esta HU es de solo lectura; ninguna consulta, exitosa o fallida:

- Crea, modifica o bloquea franjas ni citas.
- Reserva una franja por el solo hecho de mostrarla.

Una franja mostrada como libre puede ser tomada por otra persona antes de confirmar; la reserva debe revalidar la disponibilidad en el momento de confirmar (HU-011, BR-002 y RNF-08).

---

### 11. Gherkin / BDD

```gherkin
Feature: Consultar disponibilidad

  Scenario: Consulta exitosa de franjas libres
    Given existe un médico activo con horario definido para una fecha futura
    When el usuario elige centro, especialidad, médico y esa fecha
    Then el sistema lista las franjas libres de ese día

  Scenario: Una franja reservada no aparece como libre
    Given una franja tiene una cita Confirmada
    When se consulta la disponibilidad de ese médico y fecha
    Then esa franja no aparece como libre

  Scenario: Una franja liberada por cancelación vuelve a mostrarse
    Given una cita Confirmada fue cancelada
    When se consulta la disponibilidad de ese médico y fecha
    Then su franja aparece como libre

  Scenario: No se muestran franjas pasadas
    Given es la fecha actual y algunas franjas ya pasaron
    When se consulta la disponibilidad de hoy
    Then solo se muestran franjas futuras

  Scenario: Fecha pasada
    Given el usuario elige una fecha anterior a hoy
    When consulta la disponibilidad
    Then el sistema no muestra franjas
    And indica que la fecha no es válida

  Scenario: El médico no atiende ese día
    Given el médico no tiene horario en la fecha elegida
    When se consulta su disponibilidad
    Then el sistema informa que no hay franjas disponibles

  Scenario: Elementos inactivos no se ofrecen
    Given un médico, una especialidad o un centro está desactivado
    When se consulta la disponibilidad
    Then no se ofrece para nuevas reservas

  Scenario: Filtros coherentes entre sí
    Given el usuario eligió un centro y una especialidad
    When elige el médico
    Then solo se ofrecen médicos de ese centro y de esa especialidad

  Scenario: Rol sin permiso
    Given un usuario autenticado con rol Médico, Administrador o Contabilidad
    When intenta consultar la disponibilidad por esta función
    Then el sistema deniega el acceso
```

---

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Si el filtro de médico es opcional (ver todos los médicos de una especialidad en un centro) | Pendiente de definición |
| Si se consulta una sola fecha o un rango de fechas | Pendiente de definición (se asume una fecha) |
| Anticipación mínima y máxima para reservar (franjas que empiezan en minutos; límite de días hacia adelante) | Pendiente de definición |
| Si se avisa al paciente que ya tiene una cita ese día (BR-001) durante la consulta | Pendiente de definición |
| Cómo se presenta el resultado (lista, calendario) | Pendiente de definición (etapa de diseño, SRS 5.1) |
| Si los centros se muestran siempre aunque solo haya uno activo | Pendiente de definición |

---

## HU-011 — Reservar cita

> **Como** paciente,
> **quiero** reservar por mi cuenta una cita con un médico en una franja libre,
> **para** obtener mi atención en pocos minutos, sin llamar ni acudir al centro, y con la seguridad de que el horario queda asegurado para mí.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-011 |
| Título | Reservar cita |
| Módulo | Citas |
| Actor principal | Paciente **[P]** |
| Prioridad (MoSCoW) | Must **[P]** (RF-11) |
| Estimación | 8 Story Points — *Justificación:* núcleo del sistema; combina tres validaciones de negocio (una cita por día, sin duplicados, dentro del horario), manejo de concurrencia con garantía en base de datos, operación sin registros parciales y un objetivo de tiempo de 5 minutos. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-11 · F-08 → O-02, O-03 → P-02, P-03, P-04 · BR-001, BR-002, BR-009 · CON-09 · RNF-01, RNF-02, RNF-08 · A-04 · CU-01.

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Paciente autenticado | [P] |
| Necesidad | Reservar una cita | [P] |
| Valor | Obtener cita en máximo 5 minutos (O-03), sin conflictos ni duplicados (O-02); reducir la carga del personal (P-04) | [P] |
| Módulo | Citas (F-08) | [P] |
| Datos de entrada | Centro, especialidad, médico, fecha y franja. El paciente no indica el motivo de la consulta | [P] (cambio del 11/12/2026) |
| Estado inicial de la cita | Confirmada (la franja queda bloqueada) | [P] |
| Salida | Confirmación en pantalla con centro, médico, especialidad, fecha y hora | [P] |
| Tiempo máximo | 5 minutos desde que el paciente autenticado inicia la reserva hasta ver la confirmación | [P] / [PR] (A-04) |
| Una cita activa por día por paciente, en cualquier especialidad y centro | Sí | [P] (BR-001, CON-09) |
| Una sola cita activa por médico, fecha y hora | Sí; la unicidad la garantiza también la base de datos | [P] (BR-002, RNF-08) |
| No se reserva en fechas u horas pasadas ni fuera del horario | Sí | [I] (BR-009) |
| Si dos pacientes reservan la misma franja, solo uno la obtiene | Sí | [P] |
| Si la franja fue tomada por otro, se pide elegir otra | Sí | [P] (CU-01) |
| Una cita Cancelada o Reprogramada no cuenta como activa para BR-001 | RF-13 y RF-14 | [P] / [I] |
| Motivo de la consulta | El paciente no lo indica; el campo queda vacío (el Personal administrativo puede registrarlo en la reserva asistida, HU-012) | [P] (cambio del 11/12/2026) |
| Notificación de la confirmación por correo o mensaje | Fuera de alcance en v1; solo confirmación en pantalla | [P] |
| Anticipación mínima y máxima para reservar | No definida | [PEND] |
| Comportamiento si la sesión expira durante el proceso | No definido | [PEND] |
| Si el paciente puede ver o imprimir un comprobante | No definido | [PEND] |

---

### 3. Precondiciones

- El paciente tiene sesión iniciada (HU-001) con rol Paciente y cuenta activa (HU-004).
- Existen franjas libres (HU-009, HU-010) de un médico, centro y especialidad activos.

---

### 4. Reglas de negocio

#### RN-01 — Una cita activa por paciente por día (BR-001, CON-09)
Un paciente no puede tener más de una cita activa (Confirmada) por día, en cualquier especialidad y centro.

#### RN-02 — Sin citas duplicadas por médico (BR-002)
No puede existir más de una cita activa para el mismo médico, fecha y hora.

#### RN-03 — Solo en el horario del médico y a futuro (BR-009)
No se pueden reservar citas en fechas u horas pasadas ni fuera del horario de atención del médico.

#### RN-04 — Estado inicial Confirmada
La cita reservada se registra en estado Confirmada y bloquea la franja (RF-11).

#### RN-05 — Unicidad garantizada por la base de datos (RNF-08)
Ante reservas simultáneas no se generan citas duplicadas; la unicidad la garantiza también la base de datos.

#### RN-06 — Cita a nombre del propio paciente
El paciente solo reserva citas para su propia cuenta (BR-010).

#### RN-07 — Sin motivo de la consulta
El paciente no escribe el motivo de la consulta al reservar: el formulario no lo pide y la cita se registra sin motivo. **[P]** (cambio del 11/12/2026)

---

### 5. Descripción funcional

1. **Qué hace:** permite al paciente elegir una franja libre y confirmar la reserva de una cita.
2. **Datos que introduce:** centro, especialidad, médico, fecha, franja (elegida en la consulta de disponibilidad, HU-010) ; no indica el motivo de la consulta (RN-07).
3. **Validaciones al confirmar:**
   - El paciente no tiene otra cita Confirmada ese mismo día (BR-001).
   - La franja sigue libre, sin otra cita activa para ese médico, fecha y hora (BR-002).
   - La franja es futura y está dentro del horario del médico (BR-009).
   - Centro, especialidad y médico siguen activos **[I]**.
4. **Resultado exitoso:** se registra la cita en estado Confirmada, la franja queda bloqueada y se muestra en pantalla la confirmación con centro, médico, especialidad, fecha y hora.
5. **Resultado ante error:** se informa el motivo del rechazo (ya tiene cita ese día, franja ya tomada, etc.); si la franja fue tomada, se invita a elegir otra.
6. **Información que se actualiza:** se crea la cita y se bloquea la franja. Nada más.
7. **Tiempo:** el proceso completo, desde que el paciente autenticado inicia la reserva hasta ver la confirmación, debe poder completarse en máximo 5 minutos (RNF-01).

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El paciente debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al paciente y a sus propias citas. |
| HU-004 Autorregistro y actualización de datos del paciente | El paciente necesita una cuenta. |
| HU-010 Consultar disponibilidad | Provee la franja libre que se elige. |
| HU-006, HU-007, HU-008, HU-009 (indirectas) | Proveen centro, especialidad, médico y horarios. |
| HU-012 Reservar cita asistida (relacionada) | Misma lógica y reglas, ejecutada por el Personal administrativo. |
| HU-013, HU-014, HU-015, HU-017 (dependientes) | Cancelar, reprogramar y consultar citas parten de una cita reservada. |

---

### 7. Criterios de aceptación

#### CA-01 — Reserva exitosa
**Dado que** un paciente autenticado no tiene cita Confirmada ese día
**Cuando** elige una franja libre y confirma
**Entonces** la cita queda registrada en estado Confirmada y se muestra la confirmación con centro, médico, especialidad, fecha y hora.

#### CA-02 — Tiempo de reserva
**Dado que** un paciente autenticado inicia la reserva
**Cuando** completa el proceso de selección y confirmación
**Entonces** puede ver la confirmación en pantalla en un máximo de 5 minutos desde que inició (RNF-01).

#### CA-03 — Una cita por día
**Dado que** un paciente ya tiene una cita Confirmada el día D en cualquier especialidad o centro
**Cuando** intenta reservar otra para el mismo día D
**Entonces** el sistema rechaza la reserva y no registra la cita.

#### CA-04 — Citas en días distintos
**Dado que** un paciente tiene una cita Confirmada el día D
**Cuando** reserva otra para un día distinto
**Entonces** el sistema la acepta.

#### CA-05 — Cita cancelada no cuenta
**Dado que** un paciente canceló su cita del día D
**Cuando** reserva otra cita para el día D
**Entonces** el sistema la acepta, porque la cancelada ya no es activa.

#### CA-06 — Franja tomada por otro paciente
**Dado que** dos pacientes intentan reservar la misma franja al mismo tiempo
**Cuando** ambos confirman
**Entonces** solo uno obtiene la cita Confirmada y al otro se le informa que la franja ya no está disponible y se le invita a elegir otra.

#### CA-07 — Franja ya ocupada al confirmar
**Dado que** la franja elegida fue reservada por otra persona mientras el paciente completaba el proceso
**Cuando** confirma
**Entonces** el sistema rechaza la reserva sin registrar ninguna cita y ofrece elegir otra franja.

#### CA-08 — Franja pasada o fuera de horario
**Dado que** la franja elegida ya pasó o no pertenece al horario de atención del médico
**Cuando** el paciente intenta confirmar
**Entonces** el sistema rechaza la reserva (BR-009).

#### CA-09 — Campos obligatorios
**Dado que** el paciente está completando la reserva
**Cuando** confirma sin haber elegido una franja
**Entonces** el sistema indica lo que falta y no registra la cita.

#### CA-10 — Médico, centro o especialidad desactivados
**Dado que** el médico, el centro o la especialidad elegidos fueron desactivados antes de confirmar
**Cuando** el paciente confirma
**Entonces** el sistema rechaza la reserva y no registra la cita.

#### CA-11 — Sin duplicados bajo concurrencia
**Dado que** múltiples pacientes reservan simultáneamente la misma franja
**Cuando** se procesan todas las solicitudes
**Entonces** existe una única cita activa para ese médico, fecha y hora (RNF-08).

#### CA-12 — Solo para el propio paciente
**Dado que** un paciente está autenticado
**Cuando** reserva una cita
**Entonces** la cita queda a su nombre y no puede reservarse a nombre de otro paciente.

#### CA-13 — Reserva sin motivo de la consulta
**Dado que** el paciente eligió una franja libre
**Cuando** confirma la reserva
**Entonces** el formulario no le pide el motivo de la consulta y la cita queda Confirmada sin motivo (RN-07).

---

### 8. Caso exitoso

**Escenario:** una paciente reserva una consulta de pediatría.

| Paso | Detalle |
|---|---|
| Entrada | María Rojas, autenticada, elige "Centro Sur", "Pediatría", "Dr. López", el lunes 08/12/2026 a las 09:30 (franja libre en HU-010). |
| Validación | El sistema verifica que María no tiene otra cita Confirmada el lunes, que la franja sigue libre, que es futura y está dentro del horario de atención. |
| Procesamiento | Registra la cita en estado Confirmada y bloquea la franja de las 09:30. |
| Resultado | Se muestra en pantalla la confirmación con centro, médico, especialidad, fecha y hora, en pocos minutos desde que María inició la reserva. La franja deja de aparecer libre para otros pacientes. |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | El paciente ya tiene cita Confirmada ese día | Confirmar | Reserva rechazada | Cita existente, disponibilidad de la franja |
| E-02 | Franja ya reservada (por otro paciente o simultáneamente) | Confirmar | Reserva rechazada; se invita a elegir otra franja | Cita del otro paciente; no se registra cita nueva |
| E-03 | Franja pasada o fuera de horario | Confirmar | Reserva rechazada | No se registra cita |
| E-04 | Falta franja o campo obligatorio | Confirmar | Mensaje de lo que falta | No se registra cita |
| E-05 | Médico, centro o especialidad desactivados | Confirmar | Reserva rechazada | No se registra cita |
| E-06 | Sesión expirada o cerrada | Confirmar | Redirección al inicio de sesión | No se registra cita |
| E-07 | Usuario sin rol de Paciente | Abrir la función | Acceso denegado | Ninguna cita |

---

### 10. Integridad / No modificación

Si la reserva falla por cualquier motivo:

- No se registra la cita.
- No se bloquea la franja.
- No se modifica ninguna cita existente del paciente ni de otros pacientes.
- No queda una cita sin franja bloqueada, ni una franja bloqueada sin cita.

Si dos pacientes compiten por la misma franja, solo una operación se confirma; la otra no deja ningún registro ni bloqueo.

Si el paciente abandona el proceso antes de confirmar, no se guarda nada.

---

### 11. Gherkin / BDD

```gherkin
Feature: Reservar cita

  Scenario: Reserva exitosa
    Given un paciente autenticado sin cita Confirmada ese día
    When elige una franja libre y confirma
    Then la cita queda registrada en estado Confirmada
    And se muestra la confirmación con centro, médico, especialidad, fecha y hora

  Scenario: Reserva completada en el tiempo máximo
    Given un paciente autenticado inicia la reserva
    When completa la selección y confirma
    Then ve la confirmación en un máximo de 5 minutos desde que inició

  Scenario: Rechazo por otra cita el mismo día
    Given un paciente tiene una cita Confirmada el día D
    When intenta reservar otra cita para el día D en cualquier especialidad o centro
    Then el sistema rechaza la reserva
    And no registra la cita

  Scenario: Cita en otro día permitida
    Given un paciente tiene una cita Confirmada el día D
    When reserva una cita para un día distinto
    Then el sistema la acepta

  Scenario: Una cita cancelada no impide reservar
    Given un paciente canceló su cita del día D
    When reserva otra cita para el día D
    Then el sistema la acepta

  Scenario: Dos pacientes reservan la misma franja
    Given dos pacientes intentan reservar la misma franja al mismo tiempo
    When ambos confirman
    Then solo uno obtiene la cita Confirmada
    And al otro se le informa que la franja ya no está disponible

  Scenario: La franja fue tomada antes de confirmar
    Given la franja elegida fue reservada por otra persona
    When el paciente confirma
    Then el sistema rechaza la reserva
    And ofrece elegir otra franja

  Scenario: Franja pasada o fuera de horario
    Given la franja elegida ya pasó o está fuera del horario de atención
    When el paciente intenta confirmar
    Then el sistema rechaza la reserva

  Scenario: Falta un dato obligatorio
    Given el paciente está completando la reserva
    When confirma sin haber elegido una franja
    Then el sistema indica lo que falta
    And no registra la cita

  Scenario: Médico desactivado antes de confirmar
    Given el médico elegido fue desactivado
    When el paciente confirma
    Then el sistema rechaza la reserva

  Scenario: Sin duplicados bajo concurrencia
    Given múltiples pacientes reservan simultáneamente la misma franja
    When se procesan todas las solicitudes
    Then existe una única cita activa para ese médico, fecha y hora
```

---

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Anticipación mínima y máxima para reservar (franjas muy próximas o muy lejanas) | Pendiente de definición |
| Comportamiento si la sesión expira durante el proceso de reserva | Pendiente de definición |
| Si se ofrece un comprobante o detalle imprimible de la cita | Pendiente de definición |
| Si se avisa al paciente sobre BR-001 antes de elegir la franja (en lugar de solo al confirmar) | Pendiente de definición |
| Cuánto tiempo se retiene una franja mientras el paciente completa el proceso, o si se bloquea solo al confirmar | Pendiente de definición |
| Notificaciones o recordatorios de la cita | Fuera de alcance en la v1 (SRS 1.2) |

---

## HU-012 — Reservar cita asistida

> **Como** miembro del Personal administrativo,
> **quiero** reservar una cita a nombre de un paciente registrado, eligiendo una franja libre,
> **para** atender rápidamente a quienes llaman o acuden al centro y no pueden o no desean reservar por sí mismos, reduciendo mi tiempo de agendamiento y evitando conflictos de horario.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-012 |
| Título | Reservar cita asistida |
| Módulo | Citas |
| Actor principal | Personal administrativo **[P]** |
| Prioridad (MoSCoW) | Must **[P]** (RF-12) |
| Estimación | 5 Story Points — *Justificación:* reutiliza las validaciones y el manejo de concurrencia de HU-011 y añade la selección del paciente y el control del rol; menor que HU-011 porque la lógica central ya existe. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-12 · F-08 → O-02, O-03 → P-02, P-04 · BR-001, BR-002, BR-006, BR-009 · CON-09 · RNF-02, RNF-08 · CU-02.

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Personal administrativo | [P] |
| Necesidad | Reservar citas a nombre de pacientes | [P] |
| Valor | Reducir la sobrecarga y el tiempo de agendamiento del personal (P-04); evitar conflictos de horario (P-02, O-02) | [P] |
| Módulo | Citas (F-08) | [P] |
| Precondición | Paciente registrado | [P] |
| Datos y proceso | Igual que RF-11, seleccionando al paciente: centro, especialidad, médico, fecha, franja y motivo | [P] |
| Estado inicial de la cita | Confirmada, a nombre del paciente | [P] (aceptación) |
| Una cita activa por paciente por día | Sí | [P] (BR-001, CU-02 flujo alterno) |
| Una sola cita activa por médico, fecha y hora | Sí | [P] (BR-002) |
| Solo dentro del horario y a futuro | Sí | [I] (BR-009) |
| El personal no accede a información clínica | Sí | [P] / [PR] (BR-006) |
| Flujo habitual: busca o registra al paciente, elige la franja y confirma | Sí | [P] (CU-02) |
| El paciente puede o no tener cuenta de usuario | RF-05 prevé pacientes "sin cuenta" | [P] |
| El objetivo de 5 minutos (RNF-01) se define para el paciente con cuenta | No se extiende explícitamente a la reserva asistida | [PEND] |
| Si se registra qué usuario del personal creó la cita | No definido (RNF-07 se refiere solo a información clínica) | [PEND] |
| Cómo se confirma la identidad del paciente o su consentimiento | No definido | [PEND] |
| Obligatoriedad del motivo de consulta | No definida | [PEND] |
| Cómo se informa la cita al paciente que no tiene cuenta (notificaciones fuera de alcance) | No definido; la confirmación se muestra en pantalla | [PEND] |

---

### 3. Precondiciones

- El Personal administrativo tiene sesión iniciada (HU-001) y su rol le permite reservar de forma asistida (HU-002, BR-006).
- El paciente está registrado (HU-004 o HU-005); si no lo está, primero debe registrarse (HU-005).
- Existen franjas libres de un médico, centro y especialidad activos (HU-009, HU-010).

---

### 4. Reglas de negocio

#### RN-01 — Una cita activa por paciente por día (BR-001, CON-09)
El paciente seleccionado no puede tener más de una cita activa (Confirmada) por día, en cualquier especialidad y centro.

#### RN-02 — Sin citas duplicadas por médico (BR-002)
No puede existir más de una cita activa para el mismo médico, fecha y hora.

#### RN-03 — Solo en el horario del médico y a futuro (BR-009)
No se pueden reservar citas en fechas u horas pasadas ni fuera del horario de atención del médico.

#### RN-04 — Alcance del Personal administrativo (BR-006)
El Personal administrativo asiste en la reserva y gestión de citas; no accede a información clínica.

#### RN-05 — Cita a nombre del paciente
La cita queda registrada a nombre del paciente seleccionado, no del usuario del personal que la crea (RF-12).

#### RN-06 — Unicidad garantizada por la base de datos (RNF-08)
Ante reservas simultáneas, incluidas las hechas por pacientes y personal a la vez, no se generan citas duplicadas.

---

### 5. Descripción funcional

1. **Qué hace:** permite al Personal administrativo seleccionar a un paciente registrado y reservarle una cita en una franja libre.
2. **Datos que introduce:** paciente (se busca por nombre o documento, HU-005), centro, especialidad, médico, fecha, franja y motivo de la consulta.
3. **Validaciones al confirmar:** las mismas que HU-011:
   - El paciente seleccionado no tiene otra cita Confirmada ese día (BR-001).
   - La franja sigue libre (BR-002).
   - La franja es futura y está dentro del horario del médico (BR-009).
   - Centro, especialidad y médico siguen activos **[I]**.
   - Hay un paciente seleccionado y los campos obligatorios están completos **[I]**.
4. **Resultado exitoso:** se registra la cita en estado Confirmada a nombre del paciente, la franja queda bloqueada y se muestra la confirmación en pantalla con paciente, centro, médico, especialidad, fecha y hora, para informarla al paciente.
5. **Resultado ante error:** se informa el motivo (el paciente ya tiene cita ese día, franja ya tomada, etc.) y, si corresponde, se invita a elegir otra franja.
6. **Información que se actualiza:** se crea la cita y se bloquea la franja. Nada más.
7. **Límite del rol:** durante todo el proceso el personal solo ve datos personales del paciente, nunca información clínica.

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El personal debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al Personal administrativo y le impide ver información clínica. |
| HU-005 Registrar y editar pacientes | Provee la búsqueda del paciente y su registro si aún no existe. |
| HU-010 Consultar disponibilidad | Provee la franja libre que se elige. |
| HU-011 Reservar cita (relacionada) | Comparte las reglas y validaciones; conviene implementar la lógica común una sola vez. |
| HU-006, HU-007, HU-008, HU-009 (indirectas) | Proveen centro, especialidad, médico y horarios. |
| HU-013, HU-014, HU-016 (dependientes) | Cancelar, reprogramar y buscar citas parten de una cita reservada. |

---

### 7. Criterios de aceptación

#### CA-01 — Reserva asistida exitosa
**Dado que** un paciente está registrado y no tiene cita Confirmada ese día
**Cuando** el Personal administrativo lo selecciona, elige una franja libre, indica el motivo y confirma
**Entonces** la cita queda Confirmada a nombre del paciente y se muestra la confirmación con paciente, centro, médico, especialidad, fecha y hora.

#### CA-02 — Paciente con cita el mismo día
**Dado que** el paciente ya tiene una cita Confirmada el día D en cualquier especialidad o centro
**Cuando** el personal intenta reservarle otra cita para el día D
**Entonces** el sistema rechaza la reserva y no registra la cita.

#### CA-03 — Cita cancelada no cuenta
**Dado que** el paciente canceló su cita del día D
**Cuando** el personal le reserva otra para el día D
**Entonces** el sistema la acepta.

#### CA-04 — Franja ya ocupada
**Dado que** la franja elegida fue reservada por otra persona mientras el personal completaba el proceso
**Cuando** confirma
**Entonces** el sistema rechaza la reserva sin registrar ninguna cita y ofrece elegir otra franja.

#### CA-05 — Franja pasada o fuera de horario
**Dado que** la franja elegida ya pasó o está fuera del horario de atención del médico
**Cuando** el personal intenta confirmar
**Entonces** el sistema rechaza la reserva (BR-009).

#### CA-06 — Paciente no seleccionado
**Dado que** el personal está completando una reserva asistida
**Cuando** confirma sin haber seleccionado un paciente
**Entonces** el sistema indica que debe seleccionar un paciente y no registra la cita.

#### CA-07 — Paciente no registrado
**Dado que** la persona que llama no está registrada como paciente
**Cuando** el personal busca por nombre o documento y no la encuentra
**Entonces** el sistema permite registrarla primero (HU-005) y luego continuar con la reserva.

#### CA-08 — Campos obligatorios
**Dado que** el personal está completando la reserva
**Cuando** confirma sin elegir una franja o sin completar un campo obligatorio
**Entonces** el sistema indica lo que falta y no registra la cita.

#### CA-09 — Sin duplicados bajo concurrencia
**Dado que** el personal y un paciente (o dos usuarios de personal) reservan la misma franja al mismo tiempo
**Cuando** ambos confirman
**Entonces** solo uno obtiene la cita Confirmada y el otro recibe el aviso de franja no disponible (BR-002, RNF-08).

#### CA-10 — Sin acceso a información clínica
**Dado que** el personal reserva una cita para un paciente
**Cuando** consulta sus datos durante el proceso
**Entonces** ve únicamente datos personales y de contacto, sin información clínica (BR-006).

#### CA-11 — Rol no autorizado
**Dado que** un usuario con rol Paciente, Médico, Administrador o Contabilidad está autenticado
**Cuando** intenta usar la reserva asistida
**Entonces** el sistema deniega el acceso (HU-002).

---

### 8. Caso exitoso

**Escenario:** una paciente llama por teléfono para pedir una cita.

| Paso | Detalle |
|---|---|
| Entrada | El personal busca por documento "7654321" y selecciona a María Rojas (HU-005). Elige "Centro Sur", "Pediatría", "Dr. López", el lunes 08/12/2026 a las 09:30 (franja libre en HU-010) y registra el motivo "Control del niño sano". |
| Validación | El sistema verifica que María no tiene otra cita Confirmada el lunes, que la franja sigue libre, que es futura y que está dentro del horario del médico. |
| Procesamiento | Registra la cita en estado Confirmada a nombre de María y bloquea la franja de las 09:30. |
| Resultado | Se muestra la confirmación con paciente, centro, médico, especialidad, fecha y hora; el personal se la comunica a María por teléfono. La franja deja de aparecer libre para otros. |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | El paciente ya tiene cita Confirmada ese día | Confirmar | Reserva rechazada | Cita existente y disponibilidad de la franja |
| E-02 | Franja ya reservada | Confirmar | Reserva rechazada; se invita a elegir otra | Cita del otro paciente; no se registra cita nueva |
| E-03 | Franja pasada o fuera de horario | Confirmar | Reserva rechazada | No se registra cita |
| E-04 | Paciente no seleccionado o no registrado | Confirmar | Mensaje solicitando seleccionar o registrar al paciente | No se registra cita |
| E-05 | Campos obligatorios vacíos | Confirmar | Mensaje de lo que falta | No se registra cita |
| E-06 | Médico, centro o especialidad desactivados | Confirmar | Reserva rechazada | No se registra cita |
| E-07 | Rol sin permiso | Abrir la función | Acceso denegado | Ninguna cita |

---

### 10. Integridad / No modificación

Si la reserva falla por cualquier motivo:

- No se registra la cita.
- No se bloquea la franja.
- No se modifican las citas existentes del paciente ni de otros pacientes.
- No se modifican los datos del paciente ni se muestra información clínica.

Si el personal y otro usuario compiten por la misma franja, solo una operación se confirma; la otra no deja ningún registro ni bloqueo.

Si el personal abandona el proceso antes de confirmar, no se guarda nada.

---

### 11. Gherkin / BDD

```gherkin
Feature: Reservar cita asistida

  Scenario: Reserva asistida exitosa
    Given un paciente registrado sin cita Confirmada ese día
    When el Personal administrativo lo selecciona, elige una franja libre, indica el motivo y confirma
    Then la cita queda Confirmada a nombre del paciente
    And se muestra la confirmación con paciente, centro, médico, especialidad, fecha y hora

  Scenario: Rechazo por otra cita el mismo día
    Given un paciente tiene una cita Confirmada el día D
    When el personal intenta reservarle otra cita para el día D
    Then el sistema rechaza la reserva
    And no registra la cita

  Scenario: Una cita cancelada no impide reservar
    Given un paciente canceló su cita del día D
    When el personal le reserva otra para el día D
    Then el sistema la acepta

  Scenario: La franja fue tomada antes de confirmar
    Given la franja elegida fue reservada por otra persona
    When el personal confirma
    Then el sistema rechaza la reserva
    And ofrece elegir otra franja

  Scenario: Franja pasada o fuera de horario
    Given la franja elegida ya pasó o está fuera del horario de atención
    When el personal intenta confirmar
    Then el sistema rechaza la reserva

  Scenario: Reserva sin paciente seleccionado
    Given el personal está completando una reserva asistida
    When confirma sin haber seleccionado un paciente
    Then el sistema indica que debe seleccionar un paciente
    And no registra la cita

  Scenario: Paciente no registrado
    Given la persona no está registrada como paciente
    When el personal la busca y no la encuentra
    Then el sistema permite registrarla primero
    And luego continuar con la reserva

  Scenario: Sin duplicados bajo concurrencia
    Given el personal y un paciente reservan la misma franja al mismo tiempo
    When ambos confirman
    Then solo uno obtiene la cita Confirmada
    And el otro recibe el aviso de franja no disponible

  Scenario: El personal no ve información clínica
    Given el personal reserva una cita para un paciente
    When consulta sus datos durante el proceso
    Then ve solo datos personales y de contacto

  Scenario: Rol no autorizado
    Given un usuario con rol Paciente, Médico, Administrador o Contabilidad
    When intenta usar la reserva asistida
    Then el sistema deniega el acceso
```

---

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Si el objetivo de 5 minutos (RNF-01) también aplica a la reserva asistida | Pendiente de definición |
| Si se registra qué usuario del personal creó o modificó la cita (trazabilidad) | Pendiente de definición |
| Cómo se verifica la identidad del paciente o su consentimiento al reservar en su nombre | Pendiente de definición |
| Obligatoriedad, longitud y formato del motivo de la consulta | Pendiente de definición |
| Cómo se informa la cita a un paciente sin cuenta (las notificaciones están fuera de alcance en la v1) | Pendiente de definición |
| Anticipación mínima y máxima para reservar | Pendiente de definición (igual que HU-010 y HU-011) |
| Si el personal puede reservar para un paciente desactivado | Pendiente de definición |

---

## HU-013 — Cancelar cita

> **Como** paciente (o Personal administrativo en nombre de un paciente),
> **quiero** cancelar una cita Confirmada cuando todavía hay tiempo suficiente,
> **para** no ocupar un horario que no voy a usar y que otro paciente pueda aprovecharlo, evitando huecos en la agenda del médico.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-013 |
| Título | Cancelar cita |
| Módulo | Citas |
| Actor principal | Paciente; Personal administrativo en su nombre **[P]** / **[PR]** (RF-13) |
| Prioridad (MoSCoW) | Must **[P]** (RF-13) |
| Estimación | 3 Story Points — *Justificación:* cambio de estado con una regla de tiempo (2 horas), liberación de la franja y control de quién puede cancelar; sin cálculos complejos ni integraciones. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-13 · F-09 → O-04 → P-03 · BR-003, BR-008 · A-02 (zona horaria America/La_Paz) · CU-03.

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Paciente; Personal administrativo en su nombre | [P] / [PR] |
| Necesidad | Cancelar una cita Confirmada | [P] |
| Valor | Resolver la dificultad del paciente para cancelar (P-03) y liberar la franja para otros (O-04) | [P] |
| Módulo | Citas (F-09) | [P] |
| Entrada | Una cita en estado Confirmada | [P] |
| Proceso | La cita pasa a Cancelada y la franja queda libre | [P] |
| Regla de tiempo | Solo hasta 2 horas antes de la hora programada | [P] (BR-003) |
| La cita cancelada se conserva y no se elimina | Los registros no se eliminan (BR-008); estado Cancelada del ciclo de vida | [P] / [PR] |
| Una cita Cancelada no cuenta como activa para BR-001 | RF-11 y RF-14 hablan de citas activas (Confirmada) | [I] |
| Solo se pueden cancelar citas Confirmadas | Solo ellas pueden pasar a Cancelada en el diagrama de estados | [PR] (SRS apéndice D) |
| El paciente solo cancela sus propias citas | BR-010 y HU-002 | [P] / [I] |
| La regla de 2 horas también aplica al Personal administrativo | BR-003 es general; RF-13 no la exceptúa | [I] |
| Si el límite es inclusivo (justo 2 horas antes) | "Hasta 2 horas antes" se interpreta como permitido | [I] / [PEND] |
| Cómo localiza la cita el personal | Mediante la búsqueda de citas (HU-016) | [I] |
| Si se registra el motivo de la cancelación y quién la realizó | No definido | [PEND] |
| Si se pide confirmación antes de cancelar | No definido | [PEND] |
| Notificación de la cancelación | Fuera de alcance en la v1 | [P] |

---

### 3. Precondiciones

- El usuario tiene sesión iniciada (HU-001) y su rol le permite cancelar citas (HU-002): Paciente (sus propias citas) o Personal administrativo (en nombre del paciente).
- La cita existe y está en estado Confirmada.
- Faltan más de 2 horas para la hora programada de la cita (BR-003).

---

### 4. Reglas de negocio

#### RN-01 — Cancelación hasta 2 horas antes (BR-003)
Una cita solo puede cancelarse hasta 2 horas antes de su hora programada. Pasado ese límite, el sistema rechaza la cancelación.

#### RN-02 — Solo citas Confirmadas
Solo una cita en estado Confirmada puede pasar a Cancelada. Las citas Atendida, No asistió, Cancelada y Reprogramada no se pueden cancelar **[I]**.

#### RN-03 — Liberación de la franja
Al cancelar, la franja queda libre y puede ofrecerse nuevamente en la consulta de disponibilidad (RF-13, HU-010).

#### RN-04 — Conservación del registro (BR-008)
La cita cancelada no se elimina; permanece con estado Cancelada en el historial.

#### RN-05 — Cancelación no cuenta para el límite diario
Una cita Cancelada deja de ser activa y no impide reservar otra cita el mismo día (BR-001) **[I]**.

#### RN-06 — Solo citas propias o gestionadas
El paciente solo cancela sus propias citas; el Personal administrativo lo hace en nombre del paciente (BR-010, RF-13).

---

### 5. Descripción funcional

1. **Qué hace:** permite cancelar una cita Confirmada, cambiando su estado a Cancelada y liberando la franja.
2. **Datos que introduce:** la cita a cancelar (seleccionada de la lista de citas del paciente, HU-015, o encontrada por el personal, HU-016). Motivo de cancelación: no definido.
3. **Validaciones:**
   - La cita pertenece al paciente (si quien cancela es un paciente) **[I]**.
   - La cita está en estado Confirmada.
   - Faltan más de 2 horas para la hora programada (BR-003).
4. **Resultado exitoso:** la cita pasa a Cancelada, la franja queda libre y se informa la cancelación en pantalla.
5. **Resultado ante error:** se informa el motivo (por ejemplo, faltan menos de 2 horas, o la cita no está Confirmada) y no se modifica la cita ni la franja.
6. **Información que se actualiza:** el estado de la cita y la disponibilidad de la franja. No se modifican otras citas ni datos del paciente.

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El usuario debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al Paciente (sus citas) y al Personal administrativo. |
| HU-011 Reservar cita y HU-012 Reservar cita asistida | Generan las citas Confirmadas que se pueden cancelar. |
| HU-015 Consultar mis citas | Permite al paciente localizar su cita. |
| HU-016 Buscar y consultar citas | Permite al personal localizar la cita del paciente. |
| HU-010 Consultar disponibilidad (relacionada) | Muestra de nuevo la franja liberada. |
| HU-014 Reprogramar cita (relacionada) | Comparte la regla de 2 horas (BR-003). |
| HU-020, HU-021 (relacionadas) | Mantienen y reportan las citas canceladas. |

---

### 7. Criterios de aceptación

#### CA-01 — Cancelación exitosa
**Dado que** una cita Confirmada está a más de 2 horas de su hora programada
**Cuando** el paciente (o el personal en su nombre) la cancela
**Entonces** la cita pasa a estado Cancelada y su franja queda libre.

#### CA-02 — Cancelación rechazada por tiempo
**Dado que** una cita Confirmada está a menos de 2 horas de su hora programada
**Cuando** se intenta cancelarla
**Entonces** el sistema rechaza la cancelación y la cita sigue Confirmada.

#### CA-03 — Límite de 2 horas
**Dado que** una cita Confirmada está exactamente a 2 horas de su hora programada
**Cuando** se intenta cancelarla
**Entonces** el sistema la cancela, porque la cancelación se permite hasta 2 horas antes.

#### CA-04 — Cita ya pasada
**Dado que** la hora programada de una cita ya pasó
**Cuando** se intenta cancelarla
**Entonces** el sistema rechaza la cancelación.

#### CA-05 — Solo citas Confirmadas
**Dado que** una cita está en estado Atendida, No asistió, Cancelada o Reprogramada
**Cuando** se intenta cancelarla
**Entonces** el sistema no lo permite y el estado no cambia.

#### CA-06 — La franja liberada vuelve a estar disponible
**Dado que** una cita fue cancelada
**Cuando** se consulta la disponibilidad del médico para esa fecha
**Entonces** la franja aparece como libre.

#### CA-07 — La cita cancelada se conserva
**Dado que** una cita fue cancelada
**Cuando** el paciente consulta sus citas o su historial
**Entonces** la cita aparece con estado Cancelada y no se elimina.

#### CA-08 — Una cita cancelada permite reservar otra el mismo día
**Dado que** un paciente canceló su cita del día D
**Cuando** reserva otra cita para el día D
**Entonces** el sistema la acepta.

#### CA-09 — Solo citas propias
**Dado que** un paciente está autenticado
**Cuando** intenta cancelar la cita de otro paciente
**Entonces** el sistema deniega el acceso y la cita no cambia.

#### CA-10 — Cancelación por el Personal administrativo
**Dado que** un paciente solicita cancelar su cita a más de 2 horas
**Cuando** el Personal administrativo la cancela en su nombre
**Entonces** la cita pasa a Cancelada y la franja queda libre.

#### CA-11 — Rol no autorizado
**Dado que** un usuario con rol Médico, Administrador o Contabilidad está autenticado
**Cuando** intenta cancelar una cita
**Entonces** el sistema deniega el acceso (HU-002).

---

### 8. Caso exitoso

**Escenario:** una paciente cancela su cita con anticipación.

| Paso | Detalle |
|---|---|
| Entrada | María Rojas abre "Mis citas", selecciona su cita Confirmada del lunes 08/12/2026 a las 09:30 (hoy es viernes) y elige "Cancelar". |
| Validación | El sistema verifica que la cita es suya, que está Confirmada y que faltan más de 2 horas (BR-003). |
| Procesamiento | Cambia el estado de la cita a Cancelada y libera la franja de las 09:30. |
| Resultado | Se muestra la cancelación; la cita permanece en su lista con estado Cancelada, y la franja aparece libre para otros pacientes. |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Faltan menos de 2 horas para la cita | Cancelar | Cancelación rechazada | Estado de la cita (sigue Confirmada) y franja bloqueada |
| E-02 | La hora de la cita ya pasó | Cancelar | Cancelación rechazada | Estado de la cita |
| E-03 | La cita no está Confirmada | Cancelar | Operación no permitida | Estado de la cita |
| E-04 | Paciente intenta cancelar cita ajena | Cancelar | Acceso denegado | Cita del otro paciente |
| E-05 | Rol sin permiso | Abrir la función | Acceso denegado | Ninguna cita |
| E-06 | Otro usuario cambió el estado de la cita en paralelo (por ejemplo, ya fue Reprogramada) | Cancelar | Operación rechazada; se informa el estado actual | Estado actual de la cita |

---

### 10. Integridad / No modificación

Si la cancelación falla por cualquier motivo:

- La cita permanece en estado Confirmada.
- La franja permanece bloqueada.
- No se modifican otras citas ni datos del paciente.

Cuando la cancelación se realiza:

- El cambio de estado y la liberación de la franja ocurren juntos: no puede quedar una cita Cancelada con la franja bloqueada, ni una franja libre con la cita aún Confirmada.
- No se elimina el registro de la cita ni se modifica su información histórica (paciente, médico, fecha, hora).

---

### 11. Gherkin / BDD

```gherkin
Feature: Cancelar cita

  Scenario: Cancelación exitosa con más de 2 horas de anticipación
    Given una cita Confirmada a más de 2 horas de su hora programada
    When el paciente la cancela
    Then la cita pasa a estado Cancelada
    And su franja queda libre

  Scenario: Cancelación rechazada con menos de 2 horas
    Given una cita Confirmada a menos de 2 horas de su hora programada
    When se intenta cancelarla
    Then el sistema rechaza la cancelación
    And la cita sigue Confirmada

  Scenario: Cancelación justo en el límite de 2 horas
    Given una cita Confirmada exactamente a 2 horas de su hora programada
    When se intenta cancelarla
    Then el sistema la cancela

  Scenario: Cita ya pasada
    Given la hora programada de una cita ya pasó
    When se intenta cancelarla
    Then el sistema rechaza la cancelación

  Scenario: Solo se cancelan citas Confirmadas
    Given una cita en estado Atendida, No asistió, Cancelada o Reprogramada
    When se intenta cancelarla
    Then el sistema no lo permite
    And el estado no cambia

  Scenario: La franja liberada vuelve a estar disponible
    Given una cita fue cancelada
    When se consulta la disponibilidad del médico para esa fecha
    Then la franja aparece como libre

  Scenario: La cita cancelada se conserva
    Given una cita fue cancelada
    When el paciente consulta sus citas
    Then la cita aparece con estado Cancelada

  Scenario: Reservar otra cita el mismo día tras cancelar
    Given un paciente canceló su cita del día D
    When reserva otra cita para el día D
    Then el sistema la acepta

  Scenario: Paciente no puede cancelar citas ajenas
    Given un paciente autenticado
    When intenta cancelar la cita de otro paciente
    Then el sistema deniega el acceso

  Scenario: Personal administrativo cancela en nombre del paciente
    Given un paciente solicita cancelar su cita a más de 2 horas
    When el Personal administrativo la cancela en su nombre
    Then la cita pasa a Cancelada
    And la franja queda libre
```

---

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Si el límite de 2 horas es inclusivo (exactamente 2 horas antes se permite) | Pendiente de confirmación (se asume que sí) |
| Si la regla de 2 horas también aplica al Personal administrativo o este puede cancelar fuera de plazo | Pendiente de confirmación (se asume que sí aplica) |
| Si se registra el motivo de la cancelación y el usuario que la realizó | Pendiente de definición |
| Si se solicita confirmación antes de cancelar | Pendiente de definición |
| Si el Administrador u otro rol puede cancelar citas (el SRS solo menciona Paciente y Personal administrativo) | Pendiente de definición |
| Notificación de la cancelación al paciente o al médico | Fuera de alcance en la v1 (SRS 1.2) |

---

## HU-014 — Reprogramar cita

> **Como** Personal administrativo, a pedido de un paciente,
> **quiero** cambiar su cita Confirmada a otra franja libre en una sola operación,
> **para** ajustar la atención a su disponibilidad sin tener que cancelar y volver a reservar.

**Cambio v1.6 (15/12/2026):** el paciente ya no reprograma citas; solo puede cancelarlas (HU-013). **[P]**

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-014 |
| Título | Reprogramar cita |
| Módulo | Citas |
| Actor principal | Personal administrativo, en nombre del paciente **[P]** (RF-14, v1.6) |
| Prioridad (MoSCoW) | Must **[P]** (RF-14) |
| Estimación | 5 Story Points — *Justificación:* operación atómica que combina la regla de 2 horas sobre la cita original, las validaciones de una reserva sobre la nueva, la vinculación entre ambas citas y el manejo de concurrencia. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-14 · F-09 → O-04 → P-03 · BR-001, BR-002, BR-003, BR-009 · RNF-08 · A-02 · CU-03.

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Personal administrativo, en nombre del paciente | [P] (v1.6) |
| Necesidad | Cambiar una cita a una nueva franja libre | [P] |
| Valor | Resolver la dificultad del paciente para reprogramar (P-03) y mantener organizadas las agendas (O-04) | [P] |
| Módulo | Citas (F-09) | [P] |
| Regla de tiempo | Solo hasta 2 horas antes de la hora programada de la cita | [P] (BR-003) |
| Proceso | Elegir nueva franja libre; la original pasa a Reprogramada y se crea una nueva Confirmada vinculada | [PR] |
| Atomicidad | La operación es atómica: la cita original no cuenta para BR-001 al validar la nueva | [PR] |
| Validaciones de la nueva cita | BR-001, BR-002 y BR-009 | [P] / [I] |
| La franja original queda libre | La cita Reprogramada deja de ser activa | [I] |
| Solo se reprograman citas Confirmadas | Único estado desde el que se llega a Reprogramada | [PR] (SRS apéndice D) |
| El paciente no reprograma citas, ni siquiera las propias | RF-14 (v1.6) | [P] |
| La regla de 2 horas aplica al Personal administrativo | BR-003 es general | [I] |
| La nueva cita puede ser el mismo día que la original | Al excluirse la original de BR-001, no hay conflicto | [I] |
| La nueva franja debe ser distinta de la original | No tiene sentido reprogramar a la misma | [I] |
| La nueva cita puede reprogramarse otra vez | Es Confirmada, por lo que cumple las condiciones | [I] |
| Si se puede cambiar de médico, especialidad o centro al reprogramar | RF-14 solo habla de "una nueva franja libre" | [PEND] |
| Si el motivo de la consulta se conserva o se puede editar | No definido | [PEND] |
| Límite de reprogramaciones por cita | No definido | [PEND] |
| Cómo tratan los reportes el estado Reprogramada | RF-21 no lo lista entre los estados del reporte | [PEND] |

---

### 3. Precondiciones

- El usuario tiene sesión iniciada (HU-001) con rol Personal administrativo, el único que puede reprogramar citas (HU-002, RF-14).
- La cita existe y está en estado Confirmada.
- Faltan más de 2 horas para la hora programada de la cita original (BR-003).
- Existe al menos una franja libre a la que reprogramar (HU-010).

---

### 4. Reglas de negocio

#### RN-01 — Reprogramación hasta 2 horas antes (BR-003)
Una cita solo puede reprogramarse hasta 2 horas antes de su hora programada (la de la cita original).

#### RN-02 — Nueva franja libre y válida (BR-002, BR-009)
La nueva franja debe estar libre (sin otra cita activa para ese médico, fecha y hora), ser futura y estar dentro del horario del médico.

#### RN-03 — Una cita activa por día, excluyendo la original (BR-001)
El paciente no puede tener más de una cita activa por día. Al validar la nueva cita, la cita original no se cuenta, por lo que puede reprogramarse incluso al mismo día.

#### RN-04 — Estados resultantes
La cita original pasa a Reprogramada y se crea una nueva en estado Confirmada, vinculada a la original (RF-14).

#### RN-05 — Operación atómica
La reprogramación se ejecuta completa o no se ejecuta: no puede quedar la original en Reprogramada sin la nueva cita Confirmada, ni ambas activas a la vez.

#### RN-06 — Conservación del registro (BR-008)
La cita original no se elimina; permanece con estado Reprogramada y vinculada a la nueva.

#### RN-07 — Solo el Personal administrativo
Solo el Personal administrativo reprograma, en nombre del paciente (BR-010, RF-14). El paciente no puede reprogramar ninguna cita; si necesita otro horario, la cancela y reserva de nuevo, o pide el cambio al Personal administrativo.

---

### 5. Descripción funcional

1. **Qué hace:** permite cambiar una cita Confirmada a otra franja libre. La cita original queda como Reprogramada y se crea una nueva cita Confirmada vinculada a ella.
2. **Datos que introduce:** la cita a reprogramar (HU-016) y la nueva franja libre elegida en la consulta de disponibilidad (HU-010).
3. **Validaciones:**
   - Quien reprograma tiene rol Personal administrativo **[P]**.
   - La cita está en estado Confirmada.
   - Faltan más de 2 horas para la hora de la cita original (BR-003).
   - La nueva franja es distinta de la original **[I]**.
   - La nueva franja está libre, es futura y está dentro del horario del médico (BR-002, BR-009).
   - El paciente no tiene otra cita Confirmada en la nueva fecha, sin contar la original (BR-001).
4. **Resultado exitoso:** la cita original pasa a Reprogramada y su franja queda libre; se crea la nueva cita Confirmada vinculada a la original, con su franja bloqueada, y se muestra la confirmación con centro, médico, especialidad, fecha y hora de la nueva cita.
5. **Resultado ante error:** se informa el motivo y no se modifica nada: la cita original sigue Confirmada y no se crea ninguna cita nueva.
6. **Información que se actualiza:** estado de la cita original, creación de la nueva cita, vínculo entre ambas y disponibilidad de las dos franjas.

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El usuario debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al Personal administrativo. |
| HU-011 Reservar cita y HU-012 Reservar cita asistida | Generan las citas Confirmadas y definen las validaciones que se reutilizan para la nueva cita. |
| HU-010 Consultar disponibilidad | Provee las franjas libres entre las que se elige. |
| HU-016 Buscar y consultar citas | Permite localizar la cita a reprogramar. |
| HU-013 Cancelar cita (relacionada) | Comparte la regla de 2 horas (BR-003) y la liberación de franjas. |
| HU-020 Consultar historial de citas y HU-021 Reporte de citas (relacionadas) | Deben mostrar el estado Reprogramada y el vínculo entre citas. |

---

### 7. Criterios de aceptación

#### CA-01 — Reprogramación exitosa
**Dado que** una cita Confirmada está a más de 2 horas de su hora programada y existe una franja libre
**Cuando** el Personal administrativo la reprograma a esa franja
**Entonces** la cita original pasa a Reprogramada y se crea una nueva cita Confirmada vinculada a ella.

#### CA-02 — Reprogramación rechazada por tiempo
**Dado que** una cita Confirmada está a menos de 2 horas de su hora programada
**Cuando** se intenta reprogramarla
**Entonces** el sistema rechaza la operación y la cita sigue Confirmada.

#### CA-03 — Límite de 2 horas
**Dado que** una cita Confirmada está exactamente a 2 horas de su hora programada
**Cuando** se intenta reprogramarla
**Entonces** el sistema la reprograma, porque se permite hasta 2 horas antes.

#### CA-04 — Nueva franja ocupada
**Dado que** la nueva franja elegida ya tiene una cita activa
**Cuando** se intenta reprogramar a ella
**Entonces** el sistema rechaza la operación, la cita original sigue Confirmada y no se crea ninguna cita nueva.

#### CA-05 — Nueva franja pasada o fuera de horario
**Dado que** la nueva franja ya pasó o está fuera del horario de atención del médico
**Cuando** se intenta reprogramar a ella
**Entonces** el sistema rechaza la operación (BR-009).

#### CA-06 — Reprogramar el mismo día
**Dado que** el paciente tiene una única cita Confirmada el día D
**Cuando** el Personal administrativo la reprograma a otra franja libre del mismo día D
**Entonces** el sistema lo acepta, porque la cita original no cuenta para BR-001.

#### CA-07 — Conflicto con otra cita del paciente
**Dado que** el paciente tiene una cita Confirmada el día D1 y otra el día D2
**Cuando** el Personal administrativo intenta reprogramar la del día D1 a una franja del día D2
**Entonces** el sistema rechaza la operación (BR-001) y ambas citas siguen Confirmadas.

#### CA-08 — La franja original queda libre
**Dado que** una cita fue reprogramada
**Cuando** se consulta la disponibilidad de su franja original
**Entonces** la franja aparece como libre.

#### CA-09 — Solo citas Confirmadas
**Dado que** una cita está en estado Atendida, No asistió, Cancelada o Reprogramada
**Cuando** se intenta reprogramarla
**Entonces** el sistema no lo permite y el estado no cambia.

#### CA-10 — Misma franja
**Dado que** el usuario selecciona como nueva franja la misma de la cita original
**Cuando** intenta reprogramar
**Entonces** el sistema no realiza cambios e indica que debe elegir una franja distinta.

#### CA-11 — Operación atómica
**Dado que** ocurre un fallo al crear la nueva cita
**Cuando** se procesa la reprogramación
**Entonces** la cita original permanece Confirmada y no queda ninguna cita parcial.

#### CA-12 — Concurrencia
**Dado que** otro usuario reserva la franja elegida mientras se reprograma
**Cuando** se confirman ambas operaciones
**Entonces** solo una obtiene la franja; si pierde la reprogramación, la cita original sigue Confirmada (RNF-08).

#### CA-13 — El paciente no reprograma
**Dado que** un paciente está autenticado
**Cuando** intenta reprogramar una cita, propia o de otro paciente
**Entonces** el sistema deniega el acceso y la cita no cambia. «Mis citas» no ofrece la opción de reprogramar.

#### CA-14 — Rol no autorizado
**Dado que** un usuario con rol Médico, Administrador o Contabilidad está autenticado
**Cuando** intenta reprogramar una cita
**Entonces** el sistema deniega el acceso (HU-002).

---

### 8. Caso exitoso

**Escenario:** una paciente pide al personal administrativo cambiar su cita a otro horario.

| Paso | Detalle |
|---|---|
| Entrada | A pedido de María Rojas, el Personal administrativo, autenticado, busca su cita Confirmada del lunes 08/12/2026 a las 09:30 y elige "Reprogramar". Consulta la disponibilidad y escoge el martes 09/12/2026 a las 10:00 con el mismo médico. |
| Validación | El sistema verifica que faltan más de 2 horas para la cita original, que la cita está Confirmada, que la nueva franja está libre, es futura y dentro del horario, y que María no tiene otra cita Confirmada el martes. |
| Procesamiento | En una sola operación: la cita original pasa a Reprogramada y libera su franja; se crea la nueva cita Confirmada vinculada a la original, con su franja bloqueada. |
| Resultado | Se muestra la confirmación de la nueva cita (centro, médico, especialidad, fecha y hora). La cita original aparece como Reprogramada y la franja del lunes 09:30 queda libre. |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Faltan menos de 2 horas para la cita original | Reprogramar | Operación rechazada | Cita original (sigue Confirmada) y su franja |
| E-02 | Nueva franja ya ocupada | Confirmar | Operación rechazada; se invita a elegir otra | Cita original; no se crea cita nueva |
| E-03 | Nueva franja pasada o fuera de horario | Confirmar | Operación rechazada | Cita original; no se crea cita nueva |
| E-04 | El paciente ya tiene otra cita Confirmada el día de la nueva franja | Confirmar | Operación rechazada (BR-001) | Ambas citas |
| E-05 | La cita no está Confirmada | Reprogramar | Operación no permitida | Estado de la cita |
| E-06 | Nueva franja igual a la original | Confirmar | Mensaje solicitando una franja distinta | Cita original |
| E-07 | Un paciente intenta reprogramar una cita, propia o ajena | Reprogramar | Acceso denegado | La cita y su franja |
| E-08 | Rol sin permiso | Abrir la función | Acceso denegado | Ninguna cita |
| E-09 | Fallo en la creación de la nueva cita | Confirmar | Operación completa revertida | Cita original y su franja |

---

### 10. Integridad / No modificación

Si la reprogramación falla por cualquier motivo:

- La cita original permanece Confirmada con su franja bloqueada.
- No se crea ninguna cita nueva ni se bloquea ninguna franja nueva.
- No se modifican otras citas del paciente ni de otros pacientes.

Si la reprogramación se realiza:

- Los cambios ocurren juntos: nunca quedan la original Reprogramada sin la nueva Confirmada, ni ambas activas simultáneamente.
- Ninguna cita se elimina; la original conserva sus datos históricos y queda vinculada a la nueva.

---

### 11. Gherkin / BDD

```gherkin
Feature: Reprogramar cita

  Scenario: Reprogramación exitosa
    Given una cita Confirmada a más de 2 horas de su hora programada
    And existe una franja libre
    When el Personal administrativo la reprograma a esa franja
    Then la cita original pasa a Reprogramada
    And se crea una nueva cita Confirmada vinculada a la original

  Scenario: Reprogramación rechazada con menos de 2 horas
    Given una cita Confirmada a menos de 2 horas de su hora programada
    When se intenta reprogramarla
    Then el sistema rechaza la operación
    And la cita sigue Confirmada

  Scenario: Reprogramación justo en el límite de 2 horas
    Given una cita Confirmada exactamente a 2 horas de su hora programada
    When se intenta reprogramarla
    Then el sistema la reprograma

  Scenario: Nueva franja ocupada
    Given la nueva franja elegida ya tiene una cita activa
    When se intenta reprogramar a ella
    Then el sistema rechaza la operación
    And la cita original sigue Confirmada
    And no se crea ninguna cita nueva

  Scenario: Nueva franja pasada o fuera de horario
    Given la nueva franja ya pasó o está fuera del horario del médico
    When se intenta reprogramar a ella
    Then el sistema rechaza la operación

  Scenario: Reprogramar al mismo día
    Given el paciente tiene una única cita Confirmada el día D
    When el Personal administrativo la reprograma a otra franja libre del mismo día D
    Then el sistema lo acepta

  Scenario: Conflicto con otra cita del paciente
    Given el paciente tiene citas Confirmadas el día D1 y el día D2
    When el Personal administrativo intenta reprogramar la del día D1 a una franja del día D2
    Then el sistema rechaza la operación
    And ambas citas siguen Confirmadas

  Scenario: La franja original queda libre
    Given una cita fue reprogramada
    When se consulta la disponibilidad de su franja original
    Then la franja aparece como libre

  Scenario: Solo se reprograman citas Confirmadas
    Given una cita en estado Atendida, No asistió, Cancelada o Reprogramada
    When se intenta reprogramarla
    Then el sistema no lo permite

  Scenario: Misma franja que la original
    Given el usuario selecciona la misma franja de la cita original
    When intenta reprogramar
    Then el sistema no realiza cambios
    And solicita elegir una franja distinta

  Scenario: Operación atómica ante un fallo
    Given ocurre un fallo al crear la nueva cita
    When se procesa la reprogramación
    Then la cita original permanece Confirmada
    And no queda ninguna cita parcial

  Scenario: El paciente no puede reprogramar
    Given un paciente autenticado
    When intenta reprogramar una cita, propia o de otro paciente
    Then el sistema deniega el acceso
    And la cita no cambia
```

---

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Si al reprogramar se puede cambiar de médico, especialidad o centro, o solo de franja con el mismo médico | Pendiente de definición |
| Si el motivo de la consulta se conserva o puede editarse | Pendiente de definición |
| Si existe un límite de reprogramaciones por cita | Pendiente de definición |
| Si el límite de 2 horas es inclusivo (se asume que sí) | Pendiente de confirmación (igual que HU-013) |
| Si la regla de 2 horas aplica al Personal administrativo (se asume que sí) | Pendiente de confirmación (igual que HU-013) |
| Cómo cuentan las citas Reprogramadas en los reportes (RF-21 no las lista entre los estados) | Pendiente de definición |
| Anticipación mínima y máxima de la nueva franja | Pendiente de definición (igual que HU-010 y HU-011) |
| Notificación al paciente o al médico de la reprogramación | Fuera de alcance en la v1 (SRS 1.2) |

---

## HU-015 — Consultar mis citas

> **Como** paciente,
> **quiero** ver mis citas con su fecha, hora, centro, médico, especialidad y estado,
> **para** saber cuándo y dónde debo asistir, y decidir si necesito cancelar alguna, sin tener que llamar al centro médico.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-015 |
| Título | Consultar mis citas |
| Módulo | Citas |
| Actor principal | Paciente **[P]** |
| Prioridad (MoSCoW) | Must **[P]** (RF-15) |
| Estimación | 2 Story Points — *Justificación:* consulta de solo lectura filtrada por el paciente autenticado, con 6 datos por cita; la complejidad se limita a la restricción de visibilidad y al criterio de qué citas se listan. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-15 · F-10 → O-04 → P-03 · BR-010, BR-011 · RNF-02 · A-05 (consultas sobre el último año).

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Paciente autenticado | [P] |
| Necesidad | Consultar sus citas | [P] |
| Valor | Resolver la dificultad del paciente para conocer su situación y gestionar sus citas (P-03); mantener organizadas las agendas (O-04) | [P] |
| Módulo | Citas (F-10) | [P] |
| Datos mostrados | Fecha, hora, centro, médico, especialidad y estado | [P] |
| Solo ve sus propias citas | Sí | [P] (aceptación, BR-010) |
| Estados posibles de la cita | Confirmada, Atendida, Cancelada, No asistió, Reprogramada | [PR] (SRS sección 3) |
| La lista incluye citas de todos los estados | RF-15 no restringe por estado | [I] |
| No se muestra información clínica | Solo la ve el médico que atendió la cita | [P] (BR-011) |
| Solo se consultan citas del último año; las anteriores están archivadas | Tras 1 año los registros salen de las consultas normales | [P] / [I] (BR-008, A-05) |
| Desde la lista se puede cancelar una cita Confirmada, pero no reprogramarla | HU-013 parte de esta consulta; el paciente no reprograma (RF-14, v1.6) | [I] / [P] |
| Si "mis citas" muestra solo próximas o también pasadas (diferencia con el historial, HU-020) | No definido | [PEND] |
| Orden de la lista (por fecha, más reciente primero, etc.) | No definido | [PEND] |
| Si se muestra el vínculo entre una cita Reprogramada y la nueva | No definido (RF-14 las vincula) | [PEND] |
| Si se indica visualmente cuándo ya no se puede cancelar (menos de 2 horas) | No definido | [PEND] |

---

### 3. Precondiciones

- El paciente tiene sesión iniciada (HU-001) con rol Paciente y cuenta activa (HU-004).
- Para ver resultados: el paciente tiene al menos una cita registrada (HU-011 o HU-012).

---

### 4. Reglas de negocio

#### RN-01 — Solo citas propias (BR-010)
El acceso a datos depende del rol: el paciente ve únicamente sus propias citas.

#### RN-02 — Sin información clínica (BR-011)
La información clínica solo la ve el médico que atendió la cita. El paciente consulta fecha, hora, centro, médico, especialidad y estado, pero no diagnóstico, receta, indicaciones ni exámenes.

#### RN-03 — Solo el último año (BR-008, A-05)
Las citas con más de 1 año salen de las consultas normales y pasan a archivo; no se muestran aquí.

#### RN-04 — Estados de la cita
Cada cita muestra su estado: Confirmada, Atendida, Cancelada, No asistió o Reprogramada.

---

### 5. Descripción funcional

1. **Qué hace:** muestra al paciente autenticado la lista de sus citas.
2. **Datos que introduce:** ninguno obligatorio. Se pueden ofrecer filtros (por estado o fecha) **[I]**, aún no definidos.
3. **Datos que consulta:** las citas del paciente autenticado, con fecha, hora, centro, médico, especialidad y estado.
4. **Validaciones:**
   - Se requiere sesión iniciada con rol Paciente.
   - Solo se recuperan citas asociadas al paciente autenticado.
   - Se excluye la información clínica y las citas archivadas (más de 1 año).
5. **Resultado exitoso:** se muestra la lista de citas con sus datos y estado. Desde una cita Confirmada puede iniciarse la cancelación (HU-013). La reprogramación no se ofrece al paciente (HU-014).
6. **Resultado cuando no hay citas:** se informa que el paciente no tiene citas registradas **[I]**.
7. **Información que se actualiza:** ninguna. Es una consulta de solo lectura.

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El paciente debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al paciente y a sus propias citas. |
| HU-004 Autorregistro y actualización de datos del paciente | El paciente necesita una cuenta para consultar. |
| HU-011 Reservar cita y HU-012 Reservar cita asistida | Generan las citas que se consultan. |
| HU-013 Cancelar cita (dependiente) | Parte de esta lista para localizar la cita. |
| HU-020 Consultar historial de citas (relacionada) | Debe delimitarse qué muestra cada una para no duplicar funcionalidad. |
| HU-025 Archivar registros vencidos (relacionada) | Define cuándo las citas salen de esta consulta. |

---

### 7. Criterios de aceptación

#### CA-01 — Consulta exitosa
**Dado que** un paciente autenticado tiene citas registradas
**Cuando** abre "Mis citas"
**Entonces** ve la lista de sus citas con fecha, hora, centro, médico, especialidad y estado.

#### CA-02 — Solo ve sus citas
**Dado que** existen citas de varios pacientes
**Cuando** un paciente consulta sus citas
**Entonces** ve únicamente las suyas y ninguna de otros pacientes.

#### CA-03 — Todos los estados visibles
**Dado que** un paciente tiene citas Confirmadas, Atendidas, Canceladas, No asistió y Reprogramadas
**Cuando** consulta sus citas
**Entonces** cada una aparece con su estado correspondiente.

#### CA-04 — Sin información clínica
**Dado que** una cita fue Atendida y tiene información clínica registrada
**Cuando** el paciente la consulta
**Entonces** ve fecha, hora, centro, médico, especialidad y estado, pero no el diagnóstico, receta, indicaciones ni exámenes (BR-011).

#### CA-05 — Sin citas
**Dado que** un paciente no tiene citas registradas
**Cuando** abre "Mis citas"
**Entonces** el sistema informa que no tiene citas.

#### CA-06 — Citas archivadas no se muestran
**Dado que** una cita tiene más de 1 año
**Cuando** el paciente consulta sus citas
**Entonces** esa cita no aparece en la lista.

#### CA-07 — Acceso a cancelar
**Dado que** el paciente ve una cita Confirmada en su lista
**Cuando** la selecciona
**Entonces** puede iniciar su cancelación (HU-013) y no se le ofrece reprogramarla (HU-014).

#### CA-08 — Citas nuevas y cambios visibles
**Dado que** el paciente reserva o cancela una cita, o el Personal administrativo la reprograma
**Cuando** vuelve a consultar sus citas
**Entonces** la lista refleja el cambio de estado o la nueva cita.

#### CA-09 — Acceso restringido
**Dado que** un usuario con rol Personal administrativo, Médico, Administrador o Contabilidad está autenticado
**Cuando** intenta abrir "Mis citas"
**Entonces** el sistema deniega el acceso (HU-002).

#### CA-10 — Sin sesión
**Dado que** una persona no ha iniciado sesión
**Cuando** intenta abrir "Mis citas"
**Entonces** es dirigida al inicio de sesión.

#### CA-11 — Tiempo de respuesta
**Dado que** hay uso normal del sistema
**Cuando** el paciente consulta sus citas
**Entonces** el sistema responde en un máximo de 3 segundos (RNF-02).

---

### 8. Caso exitoso

**Escenario:** una paciente revisa sus citas.

| Paso | Detalle |
|---|---|
| Entrada | María Rojas inicia sesión y abre "Mis citas". |
| Validación | El sistema verifica que tiene sesión de Paciente y recupera solo las citas asociadas a su cuenta, de los últimos 12 meses. |
| Procesamiento | Prepara la lista con fecha, hora, centro, médico, especialidad y estado, sin información clínica. |
| Resultado | María ve, por ejemplo: lunes 08/12/2026 09:30, Centro Sur, Dr. López, Pediatría, Confirmada; y una cita anterior Atendida. Solo ve las suyas; desde la Confirmada puede cancelar. |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Paciente sin citas | Abrir "Mis citas" | Mensaje de que no tiene citas | Ningún dato |
| E-02 | Sin sesión | Abrir "Mis citas" | Redirección al inicio de sesión | Ningún dato |
| E-03 | Rol sin permiso | Abrir "Mis citas" | Acceso denegado | Ningún dato |
| E-04 | Intento de ver citas de otro paciente | Abrir la dirección de citas ajenas | Acceso denegado | Citas del otro paciente |
| E-05 | Cita con información clínica | Consultar el detalle | Se muestra solo la parte no clínica | Información clínica |

---

### 10. Integridad / No modificación

Esta HU es de solo lectura; ninguna consulta, exitosa o fallida:

- Crea, modifica, cancela ni elimina citas.
- Expone información clínica ni datos de otros pacientes.
- Cambia el estado de ninguna cita.

---

### 11. Gherkin / BDD

```gherkin
Feature: Consultar mis citas

  Scenario: Paciente consulta sus citas
    Given un paciente autenticado con citas registradas
    When abre "Mis citas"
    Then ve la lista de sus citas con fecha, hora, centro, médico, especialidad y estado

  Scenario: El paciente solo ve sus propias citas
    Given existen citas de varios pacientes
    When un paciente consulta sus citas
    Then ve únicamente las suyas

  Scenario: Se muestran todos los estados
    Given un paciente tiene citas Confirmadas, Atendidas, Canceladas, No asistió y Reprogramadas
    When consulta sus citas
    Then cada cita aparece con su estado

  Scenario: No se muestra información clínica
    Given una cita fue Atendida y tiene información clínica
    When el paciente la consulta
    Then no ve diagnóstico, receta, indicaciones ni exámenes

  Scenario: Paciente sin citas
    Given un paciente no tiene citas registradas
    When abre "Mis citas"
    Then el sistema informa que no tiene citas

  Scenario: Las citas archivadas no se muestran
    Given una cita tiene más de 1 año
    When el paciente consulta sus citas
    Then esa cita no aparece en la lista

  Scenario: Acceso a cancelar
    Given el paciente ve una cita Confirmada en su lista
    When la selecciona
    Then puede iniciar su cancelación
    And no se le ofrece reprogramarla

  Scenario: La lista refleja los cambios
    Given el paciente reserva o cancela una cita, o el Personal administrativo la reprograma
    When vuelve a consultar sus citas
    Then la lista refleja el cambio

  Scenario: Rol sin permiso
    Given un usuario con rol Personal administrativo, Médico, Administrador o Contabilidad
    When intenta abrir "Mis citas"
    Then el sistema deniega el acceso

  Scenario: Consulta sin sesión
    Given una persona que no inició sesión
    When intenta abrir "Mis citas"
    Then es dirigida al inicio de sesión
```

---

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Si "Mis citas" muestra solo las próximas o también las pasadas, y cómo se distingue del historial (HU-020) | Pendiente de definición |
| Orden de la lista y posibles filtros (por estado o fecha) | Pendiente de definición |
| Si se muestra el vínculo entre una cita Reprogramada y la nueva cita | Pendiente de definición |
| Si se indica en la lista cuándo ya no es posible cancelar (menos de 2 horas) | Pendiente de definición |
| Cómo se presenta el resultado (lista, calendario, tarjetas) | Pendiente de definición (etapa de diseño, SRS 5.1) |

---

## HU-016 — Buscar y consultar citas

> **Como** miembro del Personal administrativo o Administrador,
> **quiero** buscar citas por paciente, médico, centro, fecha y estado,
> **para** ubicar rápidamente una cita, atender solicitudes de pacientes (por ejemplo, cancelar o reprogramar) y tener una visión organizada de la actividad de los centros, sin revisar registros manuales.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-016 |
| Título | Buscar y consultar citas |
| Módulo | Citas |
| Actor principal | Personal administrativo y Administrador **[P]** |
| Prioridad (MoSCoW) | Should **[P]** (RF-16) |
| Estimación | 3 Story Points — *Justificación:* consulta de solo lectura con 5 filtros combinables, control de visibilidad (sin información clínica) y restricción de citas archivadas; sin cálculos ni integraciones. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-16 · F-10 → O-04 → P-04 · BR-006, BR-010, BR-011 · RNF-02 · A-05.

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Personal administrativo, Administrador | [P] |
| Necesidad | Buscar y consultar citas | [P] |
| Valor | Reducir la sobrecarga y el tiempo del personal al gestionar citas (P-04); mantener organizadas las agendas (O-04) | [P] |
| Módulo | Citas (F-10) | [P] |
| Filtros | Paciente, médico, centro, fecha y estado | [P] |
| Resultado | Se listan solo las citas que cumplen el filtro | [P] (aceptación) |
| El personal no accede a información clínica | Sí | [P] (BR-006) |
| La información clínica solo la ve el médico que atendió la cita; tampoco el Administrador | Sí | [P] (BR-011) |
| Estados filtrables | Confirmada, Atendida, Cancelada, No asistió, Reprogramada | [PR] |
| Solo se consultan citas del último año; las anteriores están archivadas | Sí | [P] / [I] (BR-008, A-05) |
| Los filtros son opcionales y se pueden combinar | RF-16 no lo detalla | [I] |
| Desde un resultado el personal puede iniciar la cancelación o reprogramación en nombre del paciente | HU-013 y HU-014 parten de esta búsqueda | [I] |
| Los datos de cada cita incluyen al paciente, además de fecha, hora, centro, médico, especialidad y estado | Necesario para ubicar la cita | [I] |
| Si el Administrador puede cancelar o reprogramar desde la búsqueda | El SRS asigna cancelar al Paciente y al Personal administrativo, y reprogramar solo al Personal administrativo | [PEND] |
| Si el motivo de la consulta se muestra al personal y al Administrador | No es "información clínica" según el SRS, pero no se define su visibilidad | [PEND] |
| Cómo se busca al paciente (nombre, documento) | HU-005 usa nombre o documento; aquí no se detalla | [PEND] |
| Orden y paginación de resultados | No definidos | [PEND] |
| Si se permite exportar el listado | No definido (RF-23 exporta reportes) | [PEND] |

---

### 3. Precondiciones

- El usuario tiene sesión iniciada (HU-001) con rol Personal administrativo o Administrador (HU-002).
- Existen citas registradas (HU-011, HU-012) para obtener resultados.

---

### 4. Reglas de negocio

#### RN-01 — Acceso por rol (BR-010)
Solo el Personal administrativo y el Administrador usan esta búsqueda. Los demás roles no tienen acceso (HU-002).

#### RN-02 — Sin información clínica (BR-006, BR-011)
Los resultados nunca incluyen diagnóstico, receta, indicaciones, exámenes ni indicador de próxima visita, ni siquiera para el Administrador.

#### RN-03 — Solo el último año (BR-008, A-05)
Las citas con más de 1 año salen de las consultas normales y no se muestran.

#### RN-04 — Solo citas que cumplen el filtro
El listado contiene únicamente las citas que cumplen todos los filtros aplicados (RF-16).

#### RN-05 — Búsqueda de solo lectura
La búsqueda no modifica citas; cualquier cambio se realiza en la función correspondiente (HU-013, HU-014).

---

### 5. Descripción funcional

1. **Qué hace:** permite buscar citas combinando filtros y consultar el detalle no clínico de cada una.
2. **Datos que introduce:** uno o varios filtros opcionales: paciente, médico, centro, fecha y estado.
3. **Datos que consulta:** citas registradas, con paciente, fecha, hora, centro, médico, especialidad y estado.
4. **Validaciones:**
   - Se requiere sesión iniciada con rol Personal administrativo o Administrador.
   - La fecha tiene formato válido (dd/mm/aaaa) **[I]**.
   - Se excluyen la información clínica y las citas archivadas.
5. **Resultado exitoso:** se listan las citas que cumplen los filtros. Desde una cita Confirmada, el Personal administrativo puede iniciar su cancelación o reprogramación en nombre del paciente (HU-013, HU-014).
6. **Resultado cuando no hay coincidencias:** se informa que no se encontraron citas con esos filtros **[I]**.
7. **Información que se actualiza:** ninguna. Es una consulta de solo lectura.

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El usuario debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al Personal administrativo y al Administrador, y excluye la información clínica. |
| HU-011 Reservar cita y HU-012 Reservar cita asistida | Generan las citas que se consultan. |
| HU-005 Registrar y editar pacientes (relacionada) | Provee la búsqueda de pacientes que alimenta el filtro por paciente. |
| HU-006, HU-007, HU-008 (indirectas) | Proveen los datos de centro, especialidad y médico. |
| HU-013 Cancelar cita y HU-014 Reprogramar cita (dependientes) | Parten de esta búsqueda para localizar la cita. |
| HU-025 Archivar registros vencidos (relacionada) | Define cuándo las citas salen de esta consulta. |

---

### 7. Criterios de aceptación

#### CA-01 — Filtro por fecha y centro
**Dado que** existen citas de distintas fechas y centros
**Cuando** el usuario filtra por una fecha y un centro
**Entonces** se listan solo las citas que cumplen ambos filtros.

#### CA-02 — Filtro por paciente
**Dado que** un paciente tiene varias citas
**Cuando** el usuario filtra por ese paciente
**Entonces** se listan únicamente las citas de ese paciente.

#### CA-03 — Filtro por médico
**Dado que** existen citas de varios médicos
**Cuando** el usuario filtra por un médico
**Entonces** se listan únicamente las citas de ese médico.

#### CA-04 — Filtro por estado
**Dado que** existen citas en distintos estados
**Cuando** el usuario filtra por el estado "Cancelada"
**Entonces** se listan solo las citas Canceladas.

#### CA-05 — Filtros combinados
**Dado que** el usuario aplica varios filtros a la vez
**Cuando** consulta
**Entonces** se listan solo las citas que cumplen todos los filtros.

#### CA-06 — Sin filtros
**Dado que** el usuario no aplica ningún filtro
**Cuando** consulta
**Entonces** el sistema lista las citas del último año o solicita al menos un filtro, según se defina.

#### CA-07 — Sin coincidencias
**Dado que** ninguna cita cumple los filtros
**Cuando** el usuario consulta
**Entonces** el sistema informa que no se encontraron citas.

#### CA-08 — Datos mostrados
**Dado que** hay resultados
**Cuando** el usuario revisa el listado
**Entonces** cada cita muestra paciente, fecha, hora, centro, médico, especialidad y estado.

#### CA-09 — Sin información clínica
**Dado que** una cita Atendida tiene información clínica registrada
**Cuando** el Personal administrativo o el Administrador la consulta
**Entonces** no ve diagnóstico, receta, indicaciones ni exámenes (BR-006, BR-011).

#### CA-10 — Citas archivadas no se muestran
**Dado que** una cita tiene más de 1 año
**Cuando** se consulta con cualquier filtro
**Entonces** no aparece en los resultados.

#### CA-11 — Acceso a cancelar o reprogramar
**Dado que** el Personal administrativo ve una cita Confirmada en los resultados
**Cuando** la selecciona
**Entonces** puede iniciar su cancelación o reprogramación en nombre del paciente.

#### CA-12 — Rol no autorizado
**Dado que** un usuario con rol Paciente, Médico o Contabilidad está autenticado
**Cuando** intenta abrir la búsqueda de citas
**Entonces** el sistema deniega el acceso (HU-002).

#### CA-13 — Tiempo de respuesta
**Dado que** hay uso normal del sistema
**Cuando** el usuario realiza una búsqueda
**Entonces** el sistema responde en un máximo de 3 segundos (RNF-02).

---

### 8. Caso exitoso

**Escenario:** una paciente llama para cancelar su cita y el personal la ubica.

| Paso | Detalle |
|---|---|
| Entrada | El Personal administrativo abre "Buscar citas", filtra por paciente "María Rojas" y estado "Confirmada". |
| Validación | El sistema verifica la sesión y el rol, y que la búsqueda excluya información clínica y citas con más de 1 año. |
| Procesamiento | Recupera las citas de María Rojas en estado Confirmada. |
| Resultado | Se muestra su cita del lunes 08/12/2026 09:30, Centro Sur, Dr. López, Pediatría, Confirmada. El personal la selecciona para cancelarla en su nombre (HU-013). |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Ninguna cita cumple los filtros | Buscar | Mensaje de sin resultados | Ningún dato |
| E-02 | Fecha con formato inválido | Buscar | Mensaje de fecha no válida | Ningún dato |
| E-03 | Rol sin permiso | Abrir la búsqueda | Acceso denegado | Ningún dato |
| E-04 | Sin sesión | Abrir la búsqueda | Redirección al inicio de sesión | Ningún dato |
| E-05 | Intento de ver información clínica desde el detalle | Consultar detalle | Se muestra solo la parte no clínica | Información clínica |

---

### 10. Integridad / No modificación

Esta HU es de solo lectura; ninguna búsqueda, exitosa o fallida:

- Crea, modifica, cancela, reprograma ni elimina citas.
- Expone información clínica.
- Muestra citas archivadas (más de 1 año).

---

### 11. Gherkin / BDD

```gherkin
Feature: Buscar y consultar citas

  Scenario: Filtrar por fecha y centro
    Given existen citas de distintas fechas y centros
    When el usuario filtra por una fecha y un centro
    Then se listan solo las citas que cumplen ambos filtros

  Scenario: Filtrar por paciente
    Given un paciente tiene varias citas
    When el usuario filtra por ese paciente
    Then se listan únicamente las citas de ese paciente

  Scenario: Filtrar por médico
    Given existen citas de varios médicos
    When el usuario filtra por un médico
    Then se listan únicamente las citas de ese médico

  Scenario: Filtrar por estado
    Given existen citas en distintos estados
    When el usuario filtra por el estado "Cancelada"
    Then se listan solo las citas Canceladas

  Scenario: Filtros combinados
    Given el usuario aplica varios filtros a la vez
    When consulta
    Then se listan solo las citas que cumplen todos los filtros

  Scenario: Búsqueda sin coincidencias
    Given ninguna cita cumple los filtros
    When el usuario consulta
    Then el sistema informa que no se encontraron citas

  Scenario: No se muestra información clínica
    Given una cita Atendida tiene información clínica registrada
    When el Personal administrativo o el Administrador la consulta
    Then no ve diagnóstico, receta, indicaciones ni exámenes

  Scenario: Las citas archivadas no se muestran
    Given una cita tiene más de 1 año
    When se consulta con cualquier filtro
    Then no aparece en los resultados

  Scenario: Acceso a cancelar o reprogramar desde los resultados
    Given el Personal administrativo ve una cita Confirmada en los resultados
    When la selecciona
    Then puede iniciar su cancelación o reprogramación en nombre del paciente

  Scenario: Rol no autorizado
    Given un usuario con rol Paciente, Médico o Contabilidad
    When intenta abrir la búsqueda de citas
    Then el sistema deniega el acceso
```

---

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Si el Administrador, además de consultar, puede cancelar o reprogramar desde los resultados (el SRS asigna cancelar al Paciente y al Personal administrativo, y reprogramar solo al Personal administrativo) | Pendiente de definición |
| Si el motivo de la consulta se muestra al Personal administrativo y al Administrador (no es información clínica según el SRS, pero su visibilidad no está definida) | Pendiente de definición |
| Comportamiento sin filtros: listar todo el último año o exigir al menos un filtro | Pendiente de definición |
| Cómo se selecciona el paciente en el filtro (nombre, documento) y si la coincidencia es parcial | Pendiente de definición |
| Orden y paginación de los resultados | Pendiente de definición |
| Si se permite exportar el listado (RF-23 solo exporta reportes) | Pendiente de definición |
| Cómo se presenta el resultado (lista, calendario) | Pendiente de definición (etapa de diseño, SRS 5.1) |

---

## HU-017 — Consultar agenda del médico

> **Como** médico,
> **quiero** ver mi agenda de un día con las citas que me corresponden, el paciente, la hora, el motivo y el estado,
> **para** prepararme para la atención y saber a quién atenderé y cuándo, sin depender del personal administrativo ni de registros manuales.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-017 |
| Título | Consultar agenda del médico |
| Módulo | Atención médica e historial |
| Actor principal | Médico **[P]** |
| Prioridad (MoSCoW) | Must **[P]** (RF-17) |
| Estimación | 2 Story Points — *Justificación:* consulta de solo lectura filtrada por el médico autenticado y por fecha, con 4 datos por cita; la complejidad se limita a vincular al usuario con su médico y a la restricción de visibilidad. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-17 · F-10 → O-04 → P-02, P-03 · BR-007, BR-010 · RNF-02 · CU-04 (paso inicial) · A-05.

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Médico autenticado | [P] |
| Necesidad | Consultar su agenda | [P] |
| Valor | Mantener organizadas y consultables las agendas de los médicos (O-04); evitar conflictos de horario (P-02) | [P] |
| Módulo | Atención médica e historial (F-10) | [P] |
| Datos mostrados | Citas del médico por fecha, con paciente, hora, motivo y estado | [P] |
| Solo ve sus propias citas del día | Sí | [P] (aceptación, BR-010) |
| El médico solo consulta su agenda; no la modifica | Sí | [P] (PD-05, confirmado) |
| El médico se identifica por el usuario asociado a su registro | RF-08: usuario asociado | [I] |
| Estados posibles de la cita | Confirmada, Atendida, Cancelada, No asistió, Reprogramada | [PR] |
| La agenda incluye citas de todos los estados | RF-17 no restringe por estado | [I] |
| El motivo de la consulta lo ve el médico | Figura explícitamente en las salidas | [P] |
| La agenda no muestra información clínica de otros médicos | Solo la ve el médico que atendió la cita | [P] (BR-011) |
| Desde una cita Confirmada propia el médico registra la atención o marca inasistencia | HU-018 y HU-019 parten de esta agenda | [I] |
| Solo se consultan citas del último año | Tras 1 año pasan a archivo | [P] / [I] (BR-008, A-05) |
| Si la agenda muestra, para una cita ya Atendida, la información clínica que el propio médico registró | No definido | [PEND] |
| Si se puede consultar un rango (semana) o solo un día | RF-17 indica "por fecha" | [PEND] |
| Fecha mostrada por defecto al abrir la agenda | No definida (se asume hoy) | [PEND] |
| Si la agenda muestra también las franjas libres o solo las citas | No definido (RF-17 indica solo citas) | [PEND] |
| Orden de las citas | No definido (se asume por hora) | [PEND] |

---

### 3. Precondiciones

- El médico tiene sesión iniciada (HU-001) con rol Médico y cuenta activa (HU-003).
- El usuario está asociado a un médico registrado (HU-008).
- Para ver resultados: el médico tiene citas registradas en la fecha consultada (HU-011, HU-012).

---

### 4. Reglas de negocio

#### RN-01 — Solo citas propias (BR-007, BR-010)
El médico ve únicamente las citas que le corresponden. No ve la agenda de otros médicos.

#### RN-02 — Solo consulta
El médico consulta su agenda; no crea, cancela ni reprograma citas ni modifica horarios (BR-005, BR-007).

#### RN-03 — Datos de cada cita
Cada cita muestra paciente, hora, motivo y estado (RF-17).

#### RN-04 — Información clínica restringida (BR-011)
La agenda no expone información clínica de citas atendidas por otros médicos.

#### RN-05 — Solo el último año (BR-008, A-05)
Las citas con más de 1 año salen de las consultas normales y no se muestran.

---

### 5. Descripción funcional

1. **Qué hace:** muestra al médico autenticado las citas que tiene en la fecha elegida.
2. **Datos que introduce:** la fecha a consultar.
3. **Datos que consulta:** las citas asociadas al médico en esa fecha, con paciente, hora, motivo y estado.
4. **Validaciones:**
   - Se requiere sesión iniciada con rol Médico.
   - El usuario está asociado a un médico.
   - La fecha tiene formato válido (dd/mm/aaaa) **[I]**.
   - Solo se recuperan citas de ese médico dentro del último año.
5. **Resultado exitoso:** se listan las citas del día ordenadas por hora **[I]**. Desde una cita Confirmada propia, el médico puede registrar la atención (HU-018) o marcar inasistencia (HU-019).
6. **Resultado cuando no hay citas:** se informa que no tiene citas en esa fecha **[I]**.
7. **Información que se actualiza:** ninguna. Es una consulta de solo lectura.

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El médico debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al rol Médico y a sus propias citas. |
| HU-003 Gestionar usuarios y HU-008 Gestionar médicos | Vinculan al usuario con su registro de médico. |
| HU-009 Gestionar horarios de atención (relacionada) | Define las franjas donde caen las citas. |
| HU-011 Reservar cita y HU-012 Reservar cita asistida | Generan las citas que aparecen en la agenda. |
| HU-018 Registrar atención médica y HU-019 Marcar inasistencia (dependientes) | Parten de esta agenda para seleccionar la cita. |
| HU-013 Cancelar cita y HU-014 Reprogramar cita (relacionadas) | Sus cambios de estado se reflejan en la agenda. |
| HU-025 Archivar registros vencidos (relacionada) | Define cuándo las citas salen de esta consulta. |

---

### 7. Criterios de aceptación

#### CA-01 — Consulta de la agenda de un día
**Dado que** un médico autenticado tiene citas en una fecha
**Cuando** abre su agenda de ese día
**Entonces** ve solo sus citas de ese día, con paciente, hora, motivo y estado.

#### CA-02 — Solo ve sus propias citas
**Dado que** existen citas de varios médicos en la misma fecha
**Cuando** un médico abre su agenda
**Entonces** no ve citas de otros médicos.

#### CA-03 — Todos los estados visibles
**Dado que** el médico tiene citas Confirmadas, Atendidas, Canceladas, No asistió y Reprogramadas en un día
**Cuando** abre su agenda de ese día
**Entonces** cada cita aparece con su estado correspondiente.

#### CA-04 — Orden por hora
**Dado que** el médico tiene varias citas en un día
**Cuando** abre su agenda
**Entonces** las citas se muestran ordenadas por hora.

#### CA-05 — Día sin citas
**Dado que** el médico no tiene citas en la fecha elegida
**Cuando** abre su agenda de ese día
**Entonces** el sistema informa que no tiene citas.

#### CA-06 — Cambios reflejados
**Dado que** una cita del médico fue reservada, cancelada o reprogramada
**Cuando** el médico vuelve a abrir su agenda
**Entonces** la agenda refleja el cambio.

#### CA-07 — Acceso a registrar atención o inasistencia
**Dado que** el médico ve una cita propia en estado Confirmada
**Cuando** la selecciona
**Entonces** puede iniciar el registro de la atención o marcar la inasistencia (HU-018, HU-019).

#### CA-08 — Sin información clínica de otros médicos
**Dado que** una cita fue atendida por otro médico
**Cuando** el médico consulta su propia agenda
**Entonces** no ve información clínica de esa cita (BR-011).

#### CA-09 — Citas archivadas no se muestran
**Dado que** una cita tiene más de 1 año
**Cuando** el médico consulta su agenda de esa fecha
**Entonces** la cita no aparece.

#### CA-10 — Rol no autorizado
**Dado que** un usuario con rol Paciente, Personal administrativo, Administrador o Contabilidad está autenticado
**Cuando** intenta abrir la agenda del médico
**Entonces** el sistema deniega el acceso (HU-002).

#### CA-11 — Usuario Médico sin médico asociado
**Dado que** un usuario con rol Médico no está asociado a un médico registrado
**Cuando** intenta abrir su agenda
**Entonces** el sistema informa que no hay una agenda asociada y no muestra citas de nadie.

#### CA-12 — Tiempo de respuesta
**Dado que** hay uso normal del sistema
**Cuando** el médico consulta su agenda
**Entonces** el sistema responde en un máximo de 3 segundos (RNF-02).

#### CA-13 — Resumen del día y siguiente paciente (mejora v1.3)
**Dado que** el médico tiene citas en distintos estados en el día que consulta
**Cuando** abre su agenda
**Entonces** ve cuántas citas están por atender, atendidas, no asistidas y canceladas o reprogramadas, y la siguiente cita por atender aparece destacada.

#### CA-14 — Acciones desde la agenda actualizan el resumen (mejora v1.3)
**Dado que** una cita propia Confirmada ya comenzó
**Cuando** el médico la marca como No asistió (o registra la atención) desde la agenda
**Entonces** el resumen y el siguiente paciente se actualizan, y si el día mostrado es hoy la agenda se vuelve a cargar sola cada minuto.

---

### 8. Caso exitoso

**Escenario:** el Dr. López revisa su agenda al empezar el día.

| Paso | Detalle |
|---|---|
| Entrada | El Dr. López inicia sesión, abre "Mi agenda" y elige el lunes 08/12/2026. |
| Validación | El sistema verifica que tiene rol Médico, que su usuario está asociado a su registro y que la fecha es válida. |
| Procesamiento | Recupera solo las citas del Dr. López de ese día y las ordena por hora. |
| Resultado | Ve, por ejemplo: 09:30, María Rojas, "Control del niño sano", Confirmada; y 10:00, otro paciente, Confirmada. No aparece ninguna cita de otro médico. Desde la de las 09:30 puede registrar la atención. |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Sin citas en la fecha | Abrir agenda | Mensaje de sin citas | Ningún dato |
| E-02 | Fecha con formato inválido | Consultar | Mensaje de fecha no válida | Ningún dato |
| E-03 | Usuario Médico sin médico asociado | Abrir agenda | Mensaje de que no hay agenda asociada | Ningún dato |
| E-04 | Rol sin permiso | Abrir agenda | Acceso denegado | Ningún dato |
| E-05 | Intento de ver la agenda de otro médico | Abrir la dirección de otra agenda | Acceso denegado | Citas del otro médico |
| E-06 | Sin sesión | Abrir agenda | Redirección al inicio de sesión | Ningún dato |

---

### 10. Integridad / No modificación

Esta HU es de solo lectura; ninguna consulta, exitosa o fallida:

- Crea, modifica, cancela, reprograma ni elimina citas.
- Modifica horarios ni franjas.
- Expone citas de otros médicos ni información clínica ajena.

---

### 11. Gherkin / BDD

```gherkin
Feature: Consultar agenda del médico

  Scenario: Médico consulta la agenda de un día
    Given un médico autenticado con citas en una fecha
    When abre su agenda de ese día
    Then ve solo sus citas de ese día
    And cada cita muestra paciente, hora, motivo y estado

  Scenario: El médico no ve citas de otros médicos
    Given existen citas de varios médicos en la misma fecha
    When un médico abre su agenda
    Then no ve citas de otros médicos

  Scenario: Se muestran todos los estados
    Given el médico tiene citas en distintos estados en un día
    When abre su agenda de ese día
    Then cada cita aparece con su estado

  Scenario: Las citas se ordenan por hora
    Given el médico tiene varias citas en un día
    When abre su agenda
    Then las citas se muestran ordenadas por hora

  Scenario: Día sin citas
    Given el médico no tiene citas en la fecha elegida
    When abre su agenda de ese día
    Then el sistema informa que no tiene citas

  Scenario: La agenda refleja los cambios
    Given una cita del médico fue reservada, cancelada o reprogramada
    When el médico vuelve a abrir su agenda
    Then la agenda refleja el cambio

  Scenario: Acceso a registrar atención o inasistencia
    Given el médico ve una cita propia en estado Confirmada
    When la selecciona
    Then puede iniciar el registro de la atención o marcar la inasistencia

  Scenario: Sin información clínica de otros médicos
    Given una cita fue atendida por otro médico
    When el médico consulta su propia agenda
    Then no ve información clínica de esa cita

  Scenario: Rol no autorizado
    Given un usuario con rol Paciente, Personal administrativo, Administrador o Contabilidad
    When intenta abrir la agenda del médico
    Then el sistema deniega el acceso

  Scenario: Usuario Médico sin médico asociado
    Given un usuario con rol Médico sin médico asociado
    When intenta abrir su agenda
    Then el sistema informa que no hay una agenda asociada
```

---

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Si, en una cita ya Atendida, la agenda muestra la información clínica que el propio médico registró | Pendiente de definición |
| Si se puede consultar un rango de fechas (por ejemplo, la semana) o solo un día | Pendiente de definición |
| Fecha que se muestra por defecto al abrir la agenda (se asume la de hoy) | Pendiente de confirmación |
| Si la agenda muestra también las franjas libres además de las citas | Pendiente de definición |
| Orden de las citas (se asume por hora) | Pendiente de confirmación |
| Qué agenda ve un médico cuyo usuario fue desactivado o cuyo registro de médico está inactivo | Pendiente de definición |
| Cómo se presenta la agenda (lista, calendario) | Pendiente de definición (etapa de diseño, SRS 5.1) |

---

## HU-018 — Registrar atención médica

> **Como** médico,
> **quiero** registrar la información clínica de la atención de una cita propia y que la cita pase a Atendida,
> **para** dejar constancia de la consulta (diagnóstico, receta, indicaciones y exámenes) de forma ordenada y protegida, y mantener actualizado el estado de mi agenda.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-018 |
| Título | Registrar atención médica |
| Módulo | Atención médica e historial |
| Actor principal | Médico **[P]** |
| Prioridad (MoSCoW) | Must **[P]** (RF-18) |
| Estimación | 5 Story Points — *Justificación:* formulario con 5 datos clínicos, cambio de estado de la cita, control estricto de acceso al médico asignado, conservación de versiones previas en las correcciones y registro de quién modifica y cuándo (RNF-07). **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-18 · F-11 → O-05 → P-05 · BR-007, BR-008, BR-011 · RNF-07 · CU-04 · Estados de la cita (SRS apéndice D).

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Médico | [P] |
| Necesidad | Registrar la información clínica de la atención | [P] |
| Valor | Contar con información organizada para el seguimiento (P-05, O-05) | [P] |
| Módulo | Atención médica e historial (F-11) | [P] |
| Precondición | Cita propia en estado Confirmada | [P] |
| Datos de entrada | Diagnóstico, receta, indicaciones, exámenes solicitados e indicador de próxima visita para resultados (sí/no) | [P] |
| Proceso | Guarda la información y cambia el estado de la cita a Atendida | [P] |
| Correcciones | Conservan el registro previo | [PR] |
| Solo el médico asignado a la cita registra su información clínica | Sí | [P] (BR-007) |
| La información clínica solo la ve el médico que atendió la cita | Ni el paciente, ni otros médicos, ni otros roles, incluido el Administrador | [P] (BR-011) |
| Se registra qué usuario crea o modifica información clínica y cuándo | Sí | [PR] (RNF-07) |
| Citas e información clínica se conservan 1 año consultables y luego 10 años archivados | Sí | [P] (BR-008) |
| Una cita Atendida no cambia a otro estado | El diagrama de estados no define transiciones desde Atendida | [PR] (apéndice D) |
| El indicador de próxima visita es solo un sí/no; no genera una cita ni un recordatorio | Sí | [P] (PD-14) / [I] |
| La entrega de la historia clínica al paciente se hace fuera del sistema | Sí | [P] (SRS 1.2) |
| Qué campos son obligatorios | No definido | [PEND] |
| Longitud máxima y formato de cada campo | No definidos | [PEND] |
| Si se puede registrar la atención antes de la hora de la cita o en un día posterior | No definido | [PEND] |
| Cómo se corrige un registro y qué se muestra de las versiones anteriores | RF-18 solo indica que se conserva el registro previo | [PEND] |
| Hasta cuándo se puede corregir una atención | No definido | [PEND] |
| Si el médico puede consultar la información clínica que registró (para revisarla o corregirla) | Implícito por BR-011; no se define la pantalla | [I] / [PEND] |
| Qué ocurre con la cita si el guardado de la información falla a medias | No definido; se resuelve en la sección de integridad | [I] |

---

### 3. Precondiciones

- El médico tiene sesión iniciada (HU-001) con rol Médico y cuenta activa (HU-003).
- La cita existe, está asignada a ese médico y está en estado Confirmada (HU-011, HU-012, HU-017).

---

### 4. Reglas de negocio

#### RN-01 — Solo el médico asignado registra la atención (BR-007)
Solo el médico asignado a una cita registra su información clínica y su estado de atención. Ningún otro médico ni otro rol puede hacerlo.

#### RN-02 — Información clínica restringida (BR-011)
La información clínica solo puede ser vista por el médico que atendió la cita. No la ven el paciente, otros médicos ni otros roles, incluido el Administrador.

#### RN-03 — Cambio de estado a Atendida
Al guardar la atención, la cita pasa de Confirmada a Atendida (RF-18). Solo una cita Confirmada puede pasar a Atendida.

#### RN-04 — Correcciones conservan el registro previo
Una corrección no sobrescribe sin dejar rastro: se conserva el registro anterior (RF-18, [PR]).

#### RN-05 — Trazabilidad de cambios (RNF-07)
Se registra qué usuario crea o modifica la información clínica y cuándo.

#### RN-06 — Conservación (BR-008)
La información clínica se conserva 1 año consultable y luego 10 años archivada desde la fecha de la cita; no se elimina antes.

---

### 5. Descripción funcional

1. **Qué hace:** permite al médico registrar la información clínica de una cita propia Confirmada. Al guardar, la cita pasa a Atendida y la información queda asociada a ella.
2. **Datos que introduce:** diagnóstico, receta, indicaciones, exámenes solicitados e indicador de próxima visita para resultados (sí/no).
3. **Datos que consulta:** los datos de la cita (paciente, fecha, hora, motivo) para contexto, tomados de su agenda (HU-017).
4. **Validaciones:**
   - Sesión iniciada con rol Médico.
   - La cita pertenece al médico autenticado (BR-007).
   - La cita está en estado Confirmada.
   - Los campos obligatorios están completos **[PEND]** (se define cuáles).
5. **Resultado exitoso:** la información clínica queda guardada y asociada a la cita, la cita pasa a Atendida y se registra quién la guardó y cuándo (RNF-07).
6. **Corrección:** el médico puede corregir un registro ya guardado de una cita propia Atendida; el registro anterior se conserva y se registra quién corrigió y cuándo **[PR]**.
7. **Resultado ante error:** se informa el motivo y no se guarda nada ni cambia el estado.
8. **Información que se actualiza:** información clínica de la cita y su estado. No se modifican datos del paciente, horarios ni otras citas.

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El médico debe estar autenticado. |
| HU-002 Restringir acceso por rol | Garantiza que solo el médico asignado acceda y que ningún otro rol vea la información clínica. |
| HU-003 Gestionar usuarios y HU-008 Gestionar médicos | Vinculan al usuario con su registro de médico. |
| HU-011 Reservar cita y HU-012 Reservar cita asistida | Generan las citas Confirmadas. |
| HU-017 Consultar agenda del médico | Desde ella el médico selecciona la cita a atender. |
| HU-019 Marcar inasistencia (relacionada) | Alternativa excluyente para la misma cita Confirmada. |
| HU-020 Consultar historial de citas (relacionada) | Muestra el estado Atendida; la información clínica solo la ve el médico que atendió. |
| HU-025 Archivar registros vencidos (relacionada) | Aplica los plazos de conservación a lo registrado aquí. |

---

### 7. Criterios de aceptación

#### CA-01 — Registro exitoso de la atención
**Dado que** una cita propia está en estado Confirmada
**Cuando** el médico completa la información clínica y guarda
**Entonces** la cita pasa a Atendida con la información clínica asociada.

#### CA-02 — Datos clínicos registrados
**Dado que** el médico guarda la atención
**Cuando** se consulta el registro
**Entonces** contiene diagnóstico, receta, indicaciones, exámenes solicitados e indicador de próxima visita (sí/no).

#### CA-03 — Cita de otro médico
**Dado que** una cita está asignada a otro médico
**Cuando** un médico intenta registrar su atención
**Entonces** el sistema deniega la operación y la cita no cambia (BR-007).

#### CA-04 — Cita no Confirmada
**Dado que** una cita está en estado Cancelada, No asistió, Reprogramada o Atendida
**Cuando** el médico intenta registrar una atención nueva
**Entonces** el sistema no lo permite y el estado no cambia.

#### CA-05 — Campos obligatorios
**Dado que** el médico está registrando la atención
**Cuando** deja vacío un campo obligatorio y guarda
**Entonces** el sistema indica los campos faltantes y no guarda ni cambia el estado.

#### CA-06 — Corrección conserva el registro previo
**Dado que** una cita Atendida tiene información clínica guardada
**Cuando** el médico que la atendió corrige un dato y guarda
**Entonces** se guarda la versión corregida y se conserva el registro anterior.

#### CA-07 — Corrección mantiene el estado
**Dado que** el médico corrige la información clínica de una cita Atendida
**Cuando** guarda la corrección
**Entonces** la cita sigue en estado Atendida.

#### CA-08 — Registro de quién modifica y cuándo
**Dado que** se crea o corrige la información clínica
**Cuando** se guarda
**Entonces** el sistema registra qué usuario la creó o modificó y cuándo (RNF-07).

#### CA-09 — Información clínica no visible para otros roles
**Dado que** una cita fue atendida
**Cuando** el paciente, otro médico, el Personal administrativo, el Administrador o Contabilidad intenta ver su información clínica
**Entonces** el sistema deniega el acceso (BR-011).

#### CA-10 — Información clínica visible para el médico que atendió
**Dado que** el médico registró la atención de una cita
**Cuando** abre esa cita
**Entonces** puede ver la información clínica que registró.

#### CA-11 — Cambio de estado visible en la agenda
**Dado que** el médico guardó la atención
**Cuando** vuelve a abrir su agenda
**Entonces** la cita aparece como Atendida.

#### CA-12 — Rol no autorizado
**Dado que** un usuario con rol distinto de Médico está autenticado
**Cuando** intenta registrar una atención
**Entonces** el sistema deniega el acceso (HU-002).

---

### 8. Caso exitoso

**Escenario:** el Dr. López atiende a una paciente y registra la consulta.

| Paso | Detalle |
|---|---|
| Entrada | El Dr. López abre su agenda del lunes 08/12/2026, selecciona la cita de María Rojas de las 09:30 (Confirmada) e ingresa diagnóstico, receta, indicaciones, exámenes solicitados e indica que requiere próxima visita para resultados: sí. |
| Validación | El sistema verifica que la cita es suya, que está Confirmada y que los campos obligatorios están completos. |
| Procesamiento | Guarda la información clínica asociada a la cita, cambia el estado a Atendida y registra el usuario y la hora del registro. |
| Resultado | La cita aparece como Atendida en su agenda. Solo el Dr. López puede ver la información clínica; María ve la cita como Atendida, sin diagnóstico ni receta. |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Cita asignada a otro médico | Guardar | Operación denegada | Cita e información clínica del otro médico |
| E-02 | Cita no Confirmada (Cancelada, No asistió, Reprogramada) | Guardar | Operación no permitida | Estado de la cita |
| E-03 | Cita ya Atendida (registro nuevo en lugar de corrección) | Guardar | Se ofrece la corrección, no un segundo registro | Registro original |
| E-04 | Campos obligatorios vacíos | Guardar | Mensaje de campos faltantes | Estado de la cita; no se guarda nada |
| E-05 | Falla técnica al guardar | Guardar | Operación revertida; se informa el error | Estado de la cita (sigue Confirmada) e información clínica previa |
| E-06 | Rol sin permiso | Abrir la función | Acceso denegado | Ningún dato clínico |
| E-07 | Sin sesión | Guardar | Redirección al inicio de sesión | Ningún dato |

---

### 10. Integridad / No modificación

Si el guardado falla por cualquier motivo:

- La cita permanece Confirmada.
- No se guarda información clínica parcial.
- No se modifican otras citas ni datos del paciente.

Cuando el guardado se realiza:

- La información clínica y el cambio de estado a Atendida ocurren juntos: no puede quedar una cita Atendida sin información clínica, ni información clínica sin que la cita pase a Atendida.
- Las correcciones nunca eliminan el registro anterior.
- Nunca se elimina información clínica antes de cumplirse el plazo de conservación (BR-008).

---

### 11. Gherkin / BDD

```gherkin
Feature: Registrar atención médica

  Scenario: Registro exitoso de la atención
    Given una cita propia en estado Confirmada
    When el médico completa la información clínica y guarda
    Then la cita pasa a Atendida
    And la información clínica queda asociada a la cita

  Scenario: Se guardan todos los datos clínicos
    Given el médico guarda la atención
    When se consulta el registro
    Then contiene diagnóstico, receta, indicaciones, exámenes solicitados e indicador de próxima visita

  Scenario: No se puede registrar la atención de otro médico
    Given una cita está asignada a otro médico
    When un médico intenta registrar su atención
    Then el sistema deniega la operación
    And la cita no cambia

  Scenario: Solo se registra sobre citas Confirmadas
    Given una cita en estado Cancelada, No asistió, Reprogramada o Atendida
    When el médico intenta registrar una atención nueva
    Then el sistema no lo permite

  Scenario: Campos obligatorios vacíos
    Given el médico está registrando la atención
    When deja vacío un campo obligatorio y guarda
    Then el sistema indica los campos faltantes
    And no cambia el estado de la cita

  Scenario: La corrección conserva el registro previo
    Given una cita Atendida tiene información clínica guardada
    When el médico que la atendió corrige un dato y guarda
    Then se guarda la versión corregida
    And se conserva el registro anterior
    And la cita sigue Atendida

  Scenario: Se registra quién modifica y cuándo
    Given se crea o corrige información clínica
    When se guarda
    Then el sistema registra el usuario y la fecha y hora

  Scenario: Otros roles no ven la información clínica
    Given una cita fue atendida
    When el paciente, otro médico, el personal, el Administrador o Contabilidad intenta verla
    Then el sistema deniega el acceso

  Scenario: Falla técnica al guardar
    Given ocurre un fallo al guardar la atención
    When se procesa la operación
    Then la cita permanece Confirmada
    And no se guarda información parcial

  Scenario: Rol no autorizado
    Given un usuario con rol distinto de Médico
    When intenta registrar una atención
    Then el sistema deniega el acceso
```

---

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Qué campos clínicos son obligatorios (por ejemplo, ¿puede guardarse sin receta o sin exámenes?) | Pendiente de definición |
| Longitud máxima y formato de cada campo | Pendiente de definición |
| Si se puede registrar la atención antes de la hora de la cita o en días posteriores, y hasta cuándo | Pendiente de definición |
| Cómo se corrige un registro y cómo se consultan las versiones anteriores (quién las ve y con qué pantalla) | Pendiente de definición |
| Hasta cuándo se permite corregir una atención ya guardada | Pendiente de definición |
| Si el médico puede ver la información clínica de citas anteriores del mismo paciente atendidas por él para dar continuidad | Pendiente de definición (BR-011 solo permite ver la de la cita que atendió) |
| Qué significa operativamente el indicador de "próxima visita" y quién lo usa; el SRS no define recordatorios ni citas automáticas | Pendiente de definición |
| Si se permite guardar un borrador sin pasar la cita a Atendida | Pendiente de definición |

---

## HU-019 — Marcar inasistencia

> **Como** médico,
> **quiero** marcar como "No asistió" una cita propia Confirmada cuando el paciente no se presenta,
> **para** que el estado de mi agenda sea correcto y quede constancia de la inasistencia en el historial y en los reportes.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-019 |
| Título | Marcar inasistencia |
| Módulo | Atención médica e historial |
| Actor principal | Médico **[P]** |
| Prioridad (MoSCoW) | Should **[P]** (RF-19) |
| Estimación | 2 Story Points — *Justificación:* un único cambio de estado con control de que la cita sea propia y esté Confirmada; sin formularios ni cálculos. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-19 · F-11 → O-05 → P-05 · BR-007 · CU-04 (flujo alterno: paciente ausente) · Estados de la cita (SRS apéndice D).

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Médico | [P] |
| Necesidad | Marcar la inasistencia de un paciente | [P] |
| Valor | Mantener el estado de las citas correcto para el seguimiento (P-05, O-05) | [P] |
| Módulo | Atención médica e historial (F-11) | [P] |
| Proceso | Cambia una cita propia Confirmada a No asistió | [P] |
| Resultado | El estado se actualiza y la cita queda en el historial | [P] (aceptación) |
| Solo el médico asignado a la cita registra su estado de atención | Sí | [P] (BR-007) |
| Solo una cita Confirmada puede pasar a No asistió | Diagrama de estados | [PR] (apéndice D) |
| No hay transición definida desde No asistió hacia otro estado | Diagrama de estados | [PR] (apéndice D) |
| Es alternativa excluyente de registrar la atención (HU-018) | Ambas parten de una cita Confirmada | [I] |
| Una cita No asistió ya no cuenta como activa para BR-001 | BR-001 habla de citas activas (Confirmada) | [I] |
| La cita No asistió no se elimina y se conserva 1 año consultable y 10 años archivada | Sí | [P] (BR-008) |
| No se pide información clínica para marcar la inasistencia | RF-19 no define entradas | [I] |
| Si se puede marcar antes de la hora de la cita o solo a partir de ella | No definido | [PEND] |
| Hasta cuándo se puede marcar (plazo) | No definido | [PEND] |
| Si se puede revertir (por ejemplo, el paciente llegó tarde o hubo un error) | No definido; el diagrama no prevé transiciones desde No asistió | [PEND] |
| Si se registra qué usuario la marcó y cuándo | RNF-07 aplica solo a información clínica | [PEND] |
| Consecuencias para el paciente (por ejemplo, restricciones al reservar) | No definidas; no se asume ninguna | [PEND] |
| Si el personal administrativo puede marcar inasistencias | RF-19 solo asigna esta acción al Médico | [PEND] |

---

### 3. Precondiciones

- El médico tiene sesión iniciada (HU-001) con rol Médico y cuenta activa (HU-003).
- La cita existe, está asignada a ese médico y está en estado Confirmada (HU-011, HU-012, HU-017).

---

### 4. Reglas de negocio

#### RN-01 — Solo el médico asignado (BR-007)
Solo el médico asignado a una cita registra su estado de atención. Ningún otro médico ni otro rol puede marcar la inasistencia.

#### RN-02 — Solo citas Confirmadas
Solo una cita en estado Confirmada puede pasar a No asistió. Las citas Atendida, Cancelada, Reprogramada o ya marcadas como No asistió no se modifican.

#### RN-03 — Conservación del registro (BR-008)
La cita No asistió no se elimina; permanece en el historial con ese estado.

#### RN-04 — Cita ya no activa
Una cita No asistió deja de ser activa y no cuenta para el límite de una cita por día (BR-001) **[I]**.

#### RN-05 — Excluyente con la atención
Una cita Confirmada puede pasar a Atendida (HU-018) o a No asistió, pero no a ambos.

---

### 5. Descripción funcional

1. **Qué hace:** permite al médico cambiar el estado de una cita propia Confirmada a No asistió.
2. **Datos que introduce:** la cita seleccionada desde su agenda (HU-017). No se solicita información clínica **[I]**.
3. **Validaciones:**
   - Sesión iniciada con rol Médico.
   - La cita pertenece al médico autenticado (BR-007).
   - La cita está en estado Confirmada.
4. **Resultado exitoso:** la cita pasa a No asistió y se conserva en el historial; la agenda del médico refleja el nuevo estado.
5. **Resultado ante error:** se informa el motivo y no se modifica la cita.
6. **Información que se actualiza:** únicamente el estado de la cita. No se modifican datos del paciente, horarios ni otras citas, y no se crea información clínica.

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El médico debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al médico asignado. |
| HU-003 Gestionar usuarios y HU-008 Gestionar médicos | Vinculan al usuario con su registro de médico. |
| HU-011 Reservar cita y HU-012 Reservar cita asistida | Generan las citas Confirmadas. |
| HU-017 Consultar agenda del médico | Desde ella el médico selecciona la cita. |
| HU-018 Registrar atención médica (relacionada) | Alternativa excluyente para la misma cita. |
| HU-020 Consultar historial de citas y HU-021 Reporte de citas (relacionadas) | Muestran y cuentan las citas con estado No asistió. |
| HU-025 Archivar registros vencidos (relacionada) | Aplica los plazos de conservación a la cita. |

---

### 7. Criterios de aceptación

#### CA-01 — Marcar inasistencia
**Dado que** una cita propia está en estado Confirmada
**Cuando** el médico la marca como No asistió
**Entonces** el estado se actualiza a No asistió y la cita queda en el historial.

#### CA-02 — Reflejo en la agenda
**Dado que** el médico marcó una inasistencia
**Cuando** vuelve a abrir su agenda
**Entonces** la cita aparece con estado No asistió.

#### CA-03 — Cita de otro médico
**Dado que** una cita está asignada a otro médico
**Cuando** un médico intenta marcarla como No asistió
**Entonces** el sistema deniega la operación y la cita no cambia (BR-007).

#### CA-04 — Solo citas Confirmadas
**Dado que** una cita está en estado Atendida, Cancelada, Reprogramada o No asistió
**Cuando** el médico intenta marcarla como No asistió
**Entonces** el sistema no lo permite y el estado no cambia.

#### CA-05 — No se crea información clínica
**Dado que** el médico marca una inasistencia
**Cuando** se guarda el cambio
**Entonces** no se crea ni se solicita información clínica para la cita.

#### CA-06 — La cita se conserva
**Dado que** una cita fue marcada como No asistió
**Cuando** se consulta el historial
**Entonces** la cita aparece con estado No asistió y no se elimina.

#### CA-07 — Reservar otra cita ese día
**Dado que** una cita del día D fue marcada como No asistió
**Cuando** el mismo paciente reserva otra cita para el día D
**Entonces** el sistema la acepta, porque la cita No asistió ya no es activa.

#### CA-08 — Excluyente con registrar la atención
**Dado que** una cita fue marcada como No asistió
**Cuando** el médico intenta registrar su atención como si fuera una cita Confirmada
**Entonces** el sistema no lo permite.

#### CA-09 — Rol no autorizado
**Dado que** un usuario con rol distinto de Médico está autenticado
**Cuando** intenta marcar una inasistencia
**Entonces** el sistema deniega el acceso (HU-002).

#### CA-10 — Sin sesión
**Dado que** una persona no ha iniciado sesión
**Cuando** intenta marcar una inasistencia
**Entonces** es dirigida al inicio de sesión.

---

### 8. Caso exitoso

**Escenario:** una paciente no se presenta a su cita.

| Paso | Detalle |
|---|---|
| Entrada | El Dr. López abre su agenda del lunes 08/12/2026, selecciona la cita de las 10:00 (Confirmada) y elige "Marcar inasistencia". |
| Validación | El sistema verifica que la cita es suya y que está Confirmada. |
| Procesamiento | Cambia el estado de la cita a No asistió. |
| Resultado | La agenda muestra la cita de las 10:00 como No asistió, y queda registrada en el historial del paciente. |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Cita asignada a otro médico | Marcar | Operación denegada | Cita del otro médico |
| E-02 | Cita no Confirmada (Atendida, Cancelada, Reprogramada, No asistió) | Marcar | Operación no permitida | Estado de la cita |
| E-03 | Otro usuario cambió el estado de la cita en paralelo | Marcar | Operación rechazada; se informa el estado actual | Estado actual de la cita |
| E-04 | Falla técnica al guardar | Marcar | Operación revertida; se informa el error | Estado de la cita (sigue Confirmada) |
| E-05 | Rol sin permiso | Abrir la función | Acceso denegado | Ninguna cita |
| E-06 | Sin sesión | Marcar | Redirección al inicio de sesión | Ninguna cita |

---

### 10. Integridad / No modificación

Si la operación falla por cualquier motivo:

- La cita permanece Confirmada.
- No se modifican otras citas, datos del paciente ni información clínica.

Cuando la operación se realiza:

- Solo cambia el estado de esa cita; no se elimina ningún registro.
- No se crea información clínica ni se modifica la de otras citas.

---

### 11. Gherkin / BDD

```gherkin
Feature: Marcar inasistencia

  Scenario: Marcar una cita propia como No asistió
    Given una cita propia en estado Confirmada
    When el médico la marca como No asistió
    Then el estado se actualiza a No asistió
    And la cita queda en el historial

  Scenario: La agenda refleja la inasistencia
    Given el médico marcó una inasistencia
    When vuelve a abrir su agenda
    Then la cita aparece con estado No asistió

  Scenario: No se puede marcar la cita de otro médico
    Given una cita está asignada a otro médico
    When un médico intenta marcarla como No asistió
    Then el sistema deniega la operación
    And la cita no cambia

  Scenario: Solo se marcan citas Confirmadas
    Given una cita en estado Atendida, Cancelada, Reprogramada o No asistió
    When el médico intenta marcarla como No asistió
    Then el sistema no lo permite

  Scenario: No se solicita información clínica
    Given el médico marca una inasistencia
    When se guarda el cambio
    Then no se crea información clínica para la cita

  Scenario: La cita se conserva en el historial
    Given una cita fue marcada como No asistió
    When se consulta el historial
    Then la cita aparece con estado No asistió

  Scenario: Reservar otra cita el mismo día tras una inasistencia
    Given una cita del día D fue marcada como No asistió
    When el mismo paciente reserva otra cita para el día D
    Then el sistema la acepta

  Scenario: Falla técnica al guardar
    Given ocurre un fallo al guardar el cambio
    When se procesa la operación
    Then la cita permanece Confirmada

  Scenario: Rol no autorizado
    Given un usuario con rol distinto de Médico
    When intenta marcar una inasistencia
    Then el sistema deniega el acceso
```

---

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Si se puede marcar la inasistencia antes de la hora de la cita o solo a partir de ella, y hasta cuándo | Pendiente de definición |
| Si una inasistencia puede revertirse (paciente que llega tarde o error del médico); el diagrama de estados no prevé transiciones desde No asistió | Pendiente de definición |
| Si se registra qué usuario marcó la inasistencia y cuándo (RNF-07 solo cubre información clínica) | Pendiente de definición |
| Consecuencias para el paciente (restricciones, avisos); no se asume ninguna | Pendiente de definición |
| Si el Personal administrativo también puede marcar inasistencias (RF-19 solo menciona al Médico) | Pendiente de definición |
| Qué ocurre con una cita Confirmada cuya hora ya pasó y no fue marcada ni atendida | Pendiente de definición (mismo vacío que HU-020) |
| Si la franja de una cita No asistió se considera libre (la hora ya pasó, por lo que no es reservable) | Pendiente de confirmación |

---

## HU-020 — Consultar historial de citas

> **Como** paciente, médico o Administrador,
> **quiero** consultar el historial de citas pasadas con su estado,
> **para** dar seguimiento a la atención recibida o brindada, sabiendo qué ocurrió con cada cita, dentro de lo que mi rol puede ver.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-020 |
| Título | Consultar historial de citas |
| Módulo | Atención médica e historial |
| Actor principal | Paciente (el propio), Médico (sus pacientes), Administrador (todos) **[P]** |
| Prioridad (MoSCoW) | Should **[P]** (RF-20) |
| Estimación | 3 Story Points — *Justificación:* consulta de solo lectura con tres alcances de visibilidad distintos por rol, restricción de información clínica al médico que atendió y límite de un año; sin cálculos ni integraciones. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-20 · F-12 → O-05 → P-05 · BR-008, BR-010, BR-011 · RNF-02 · A-05.

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actores | Paciente (propio), Médico (sus pacientes), Administrador (todos) | [P] |
| Necesidad | Consultar el historial de citas | [P] |
| Valor | Contar con información organizada para el seguimiento de la atención (P-05, O-05) | [P] |
| Módulo | Atención médica e historial (F-12) | [P] |
| Datos mostrados | Citas pasadas con estado | [P] |
| Datos que ve el paciente | Fecha, centro, médico, especialidad y estado (sin información clínica) | [P] |
| La información clínica solo la ve el médico que atendió la cita | Sí; no la ven el paciente, otros médicos ni otros roles, incluido el Administrador | [P] (BR-011) |
| Solo se muestran las citas del último año; las anteriores están archivadas | Sí | [P] (aceptación, BR-008, A-05) |
| Roles sin acceso | Personal administrativo y Contabilidad (no figuran como actores de RF-20) | [I] (matriz de HU-002) |
| Estados posibles de la cita | Confirmada, Atendida, Cancelada, No asistió, Reprogramada | [PR] |
| El historial incluye citas pasadas de todos los estados finales | RF-20 no restringe por estado | [I] |
| Diferencia con "Mis citas" (HU-015): el historial se centra en citas pasadas | RF-20 indica "citas pasadas" | [I] |
| El médico ve la información clínica de las citas que él atendió; de las demás de ese paciente solo los datos no clínicos | Aplicación de BR-011 | [I] |
| Qué significa "sus pacientes" para el médico (los que tienen o tuvieron citas con él, o solo los que atendió) | No definido | [PEND] |
| Qué se considera "cita pasada" cuando una cita Confirmada ya venció sin marcarse como Atendida o No asistió | No definido | [PEND] |
| Filtros, orden y paginación | No definidos | [PEND] |
| Si el Administrador ve los datos de contacto del paciente en el historial | No definido | [PEND] |

---

### 3. Precondiciones

- El usuario tiene sesión iniciada (HU-001) con rol Paciente, Médico o Administrador (HU-002).
- Existen citas pasadas dentro del último año (HU-011, HU-012, HU-018, HU-019) para obtener resultados.
- Si el usuario es médico: está asociado a un médico registrado (HU-008).

---

### 4. Reglas de negocio

#### RN-01 — Alcance por rol (BR-010)
El paciente ve solo su propio historial. El médico ve el historial de sus pacientes. El Administrador ve el de todos.

#### RN-02 — Información clínica restringida (BR-011)
La información clínica de una cita solo la ve el médico que la atendió. El paciente, otros médicos y el Administrador no la ven.

#### RN-03 — Datos visibles para el paciente
El paciente consulta fecha, centro, médico, especialidad y estado de sus citas pasadas (RF-20).

#### RN-04 — Solo el último año (BR-008, A-05)
Las citas con más de 1 año salen del historial consultable y pasan a archivo; no se muestran aquí.

#### RN-05 — Solo citas pasadas
El historial muestra citas cuya fecha y hora ya pasaron **[I]**.

#### RN-06 — Roles sin acceso
El Personal administrativo y Contabilidad no consultan el historial por esta función (HU-002).

---

### 5. Descripción funcional

1. **Qué hace:** muestra el historial de citas pasadas con su estado, según el alcance del rol.
2. **Datos que introduce:** ninguno obligatorio. Para el médico y el Administrador, el paciente a consultar; filtros opcionales aún no definidos.
3. **Datos que consulta:** citas pasadas del último año, con fecha, centro, médico, especialidad y estado.
4. **Validaciones:**
   - Sesión iniciada con rol Paciente, Médico o Administrador.
   - El paciente solo recupera citas de su propia cuenta.
   - El médico solo recupera pacientes dentro de su alcance **[PEND]**.
   - Se excluyen las citas archivadas (más de 1 año).
5. **Resultado exitoso:** se muestra el listado de citas pasadas con su estado. Para el médico que atendió una cita, se puede ver además la información clínica que él registró (HU-018).
6. **Resultado cuando no hay citas:** se informa que no hay citas en el historial **[I]**.
7. **Información que se actualiza:** ninguna. Es una consulta de solo lectura.

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El usuario debe estar autenticado. |
| HU-002 Restringir acceso por rol | Define el alcance de cada rol y excluye a Personal administrativo y Contabilidad. |
| HU-008 Gestionar médicos (indirecta) | Vincula al usuario médico con su registro. |
| HU-011 Reservar cita y HU-012 Reservar cita asistida | Generan las citas del historial. |
| HU-013, HU-014, HU-018, HU-019 | Generan los estados finales (Cancelada, Reprogramada, Atendida, No asistió). |
| HU-015 Consultar mis citas (relacionada) | Debe delimitarse qué muestra cada una para no duplicar funcionalidad. |
| HU-025 Archivar registros vencidos (relacionada) | Define cuándo las citas salen del historial consultable. |

---

### 7. Criterios de aceptación

#### CA-01 — El paciente consulta su historial
**Dado que** un paciente autenticado tiene citas pasadas en el último año
**Cuando** consulta su historial
**Entonces** ve sus citas pasadas con fecha, centro, médico, especialidad y estado.

#### CA-02 — El paciente solo ve el suyo
**Dado que** existen citas pasadas de varios pacientes
**Cuando** un paciente consulta su historial
**Entonces** ve únicamente las suyas.

#### CA-03 — El paciente no ve información clínica
**Dado que** una cita pasada fue Atendida y tiene información clínica
**Cuando** el paciente la consulta en su historial
**Entonces** ve fecha, centro, médico, especialidad y estado, pero no diagnóstico, receta, indicaciones ni exámenes (BR-011).

#### CA-04 — Solo el último año
**Dado que** un historial tiene citas con más de 1 año
**Cuando** se consulta
**Entonces** solo se muestran las citas del último año.

#### CA-05 — Todos los estados pasados
**Dado que** el historial tiene citas Atendidas, Canceladas, No asistió y Reprogramadas
**Cuando** se consulta
**Entonces** cada una aparece con su estado.

#### CA-06 — El médico consulta el historial de sus pacientes
**Dado que** un médico autenticado tiene pacientes dentro de su alcance
**Cuando** consulta el historial de uno de ellos
**Entonces** ve las citas pasadas de ese paciente con su estado.

#### CA-07 — El médico ve la información clínica solo de las citas que atendió
**Dado que** un paciente tuvo citas atendidas por el médico A y por el médico B
**Cuando** el médico A consulta el historial de ese paciente
**Entonces** ve la información clínica de las citas que él atendió y no la de las atendidas por el médico B (BR-011).

#### CA-08 — El Administrador consulta todo el historial sin información clínica
**Dado que** el Administrador está autenticado
**Cuando** consulta el historial de cualquier paciente
**Entonces** ve las citas pasadas con su estado y no ve información clínica (BR-011).

#### CA-09 — Citas futuras no aparecen
**Dado que** el paciente tiene citas futuras Confirmadas
**Cuando** consulta su historial
**Entonces** esas citas no aparecen en el historial.

#### CA-10 — Historial vacío
**Dado que** no existen citas pasadas dentro del alcance
**Cuando** se consulta el historial
**Entonces** el sistema informa que no hay citas en el historial.

#### CA-11 — Roles sin acceso
**Dado que** un usuario con rol Personal administrativo o Contabilidad está autenticado
**Cuando** intenta abrir el historial de citas
**Entonces** el sistema deniega el acceso (HU-002).

#### CA-12 — Paciente no accede a historial ajeno
**Dado que** un paciente está autenticado
**Cuando** intenta ver el historial de otro paciente
**Entonces** el sistema deniega el acceso.

#### CA-13 — Tiempo de respuesta
**Dado que** hay uso normal del sistema
**Cuando** se consulta el historial
**Entonces** el sistema responde en un máximo de 3 segundos (RNF-02).

---

### 8. Caso exitoso

**Escenario:** el Dr. López revisa el historial de una paciente antes de atenderla.

| Paso | Detalle |
|---|---|
| Entrada | El Dr. López abre "Historial", selecciona a la paciente María Rojas. |
| Validación | El sistema verifica el rol Médico, que María está dentro de su alcance y que solo se consulten citas pasadas del último año. |
| Procesamiento | Recupera las citas pasadas de María con estado. Para las atendidas por el Dr. López, adjunta la información clínica que él registró. |
| Resultado | Ve, por ejemplo: 05/03/2026, Centro Sur, Pediatría, Atendida (con su información clínica); 10/07/2026, Centro Norte, Dermatología, Atendida por otro médico (sin información clínica); y 15/09/2026, Cancelada. |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Sin citas pasadas en el alcance | Consultar | Mensaje de historial vacío | Ningún dato |
| E-02 | Paciente intenta ver el historial de otro | Abrir historial ajeno | Acceso denegado | Datos del otro paciente |
| E-03 | Médico consulta un paciente fuera de su alcance | Consultar | Acceso denegado | Datos del paciente |
| E-04 | Intento de ver información clínica sin ser el médico que atendió | Abrir el detalle | Se muestra solo la parte no clínica o se deniega | Información clínica |
| E-05 | Rol sin permiso | Abrir la función | Acceso denegado | Ningún dato |
| E-06 | Sin sesión | Abrir la función | Redirección al inicio de sesión | Ningún dato |

---

### 10. Integridad / No modificación

Esta HU es de solo lectura; ninguna consulta, exitosa o fallida:

- Crea, modifica, cancela ni elimina citas ni información clínica.
- Expone información clínica a quien no atendió la cita.
- Muestra citas archivadas (más de 1 año).
- Cambia el estado de ninguna cita.

---

### 11. Gherkin / BDD

```gherkin
Feature: Consultar historial de citas

  Scenario: El paciente consulta su historial
    Given un paciente autenticado con citas pasadas en el último año
    When consulta su historial
    Then ve sus citas pasadas con fecha, centro, médico, especialidad y estado

  Scenario: El paciente solo ve su propio historial
    Given existen citas pasadas de varios pacientes
    When un paciente consulta su historial
    Then ve únicamente las suyas

  Scenario: El paciente no ve información clínica
    Given una cita pasada fue Atendida y tiene información clínica
    When el paciente la consulta en su historial
    Then no ve diagnóstico, receta, indicaciones ni exámenes

  Scenario: Solo se muestra el último año
    Given un historial tiene citas con más de 1 año
    When se consulta
    Then solo se muestran las citas del último año

  Scenario: Se muestran todos los estados pasados
    Given el historial tiene citas Atendidas, Canceladas, No asistió y Reprogramadas
    When se consulta
    Then cada cita aparece con su estado

  Scenario: El médico consulta el historial de sus pacientes
    Given un médico autenticado con pacientes dentro de su alcance
    When consulta el historial de uno de ellos
    Then ve las citas pasadas de ese paciente con su estado

  Scenario: El médico solo ve la información clínica de las citas que atendió
    Given un paciente tuvo citas atendidas por el médico A y por el médico B
    When el médico A consulta el historial de ese paciente
    Then ve la información clínica de las citas que él atendió
    And no ve la de las atendidas por el médico B

  Scenario: El Administrador consulta el historial sin información clínica
    Given el Administrador autenticado
    When consulta el historial de cualquier paciente
    Then ve las citas pasadas con su estado
    And no ve información clínica

  Scenario: Las citas futuras no aparecen
    Given el paciente tiene citas futuras Confirmadas
    When consulta su historial
    Then esas citas no aparecen

  Scenario: Historial vacío
    Given no existen citas pasadas dentro del alcance
    When se consulta el historial
    Then el sistema informa que no hay citas en el historial

  Scenario: Roles sin acceso
    Given un usuario con rol Personal administrativo o Contabilidad
    When intenta abrir el historial de citas
    Then el sistema deniega el acceso
```

---

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Qué significa "sus pacientes" para el médico: pacientes con citas con él, solo los que atendió, o los de su centro o especialidad | Pendiente de definición |
| Qué ocurre con una cita Confirmada cuya hora ya pasó y no fue marcada como Atendida ni No asistió (¿aparece como pasada y en qué estado?) | Pendiente de definición |
| Cómo localiza el médico o el Administrador al paciente cuyo historial consulta (nombre, documento) | Pendiente de definición |
| Filtros, orden y paginación del historial | Pendiente de definición |
| Si el Administrador ve datos de contacto del paciente en el historial | Pendiente de definición |
| Si el historial muestra el vínculo entre una cita Reprogramada y la nueva | Pendiente de definición |
| Diferencia exacta entre "Mis citas" (HU-015) y el historial del paciente | Pendiente de definición |
| Cómo se presenta el historial (lista, línea de tiempo) | Pendiente de definición (etapa de diseño, SRS 5.1) |

---

## HU-025 — Archivar registros vencidos

> **Como** sistema MediCita,
> **quiero** trasladar automáticamente a un archivo las citas y su información clínica con más de 1 año, conservándolas hasta completar 10 años desde la fecha de la cita,
> **para** que las consultas y los reportes se mantengan ordenados y enfocados en el último año, sin perder ningún registro antes del plazo de conservación.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-025 |
| Título | Archivar registros vencidos |
| Módulo | Atención médica e historial |
| Actor principal | Sistema **[P]** (RF-25: "Actor: sistema") |
| Prioridad (MoSCoW) | Should **[P]** (RF-25) |
| Estimación | 5 Story Points — *Justificación:* proceso automático sobre datos sensibles que debe mover registros sin perderlos ni duplicarlos, mantener la coherencia entre citas e información clínica, excluirlos de todas las consultas y reportes, y recuperarse de fallos a medias. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-25 · F-12 → O-05 → P-05 · BR-008 · CON-08 · A-05 · RNF-09 (respaldo) · R-02 (validación legal de los plazos) · SRS 6.4 (retención).

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Sistema (proceso automático; no lo ejecuta un usuario) | [P] |
| Necesidad | Archivar citas e información clínica con más de 1 año | [P] |
| Valor | Mantener las consultas y los reportes sobre el último año y conservar los registros 10 años (O-05) | [P] |
| Módulo | Atención médica e historial (F-12) | [P] |
| Precondición | Existen citas con más de 1 año | [P] |
| Qué se archiva | Citas e información clínica con más de 1 año | [P] |
| Plazo de conservación | 10 años desde la fecha de la cita; no se eliminan antes | [P] (BR-008, CON-08) |
| Resultado | Registros archivados fuera de consultas y reportes | [P] |
| Ejemplo de aceptación | Una cita de hace 13 meses deja de aparecer en historial y reportes y permanece en archivo | [P] |
| El tratamiento posterior a los 10 años (eliminación o anonimización) está fuera de la v1 | Sí | [I] (A-05) |
| El acceso al archivo (quién y cómo) está fuera de la v1 | Sí | [I] (A-05) |
| Los usuarios y los catálogos (centros, especialidades, médicos) no se archivan: se desactivan, no se eliminan | Sí | [P] (BR-008) |
| Los pacientes no se archivan; solo sus citas e información clínica | RF-25 solo menciona citas e información clínica | [I] |
| Las correcciones de la información clínica (versiones previas) y el registro de quién modificó y cuándo se archivan junto con la atención | Son parte de la información clínica | [I] (RF-18, RNF-07) |
| El archivo conserva la información íntegra y los vínculos entre cita, paciente, médico y atención | Condición para que no se pierdan registros | [I] |
| Los respaldos de la base de datos son diarios | Sí | [PR] (RNF-09) |
| El plazo de 1 año se cuenta desde la fecha de la cita | "Más de 1 año" respecto de la fecha de la cita | [I] (BR-008) |
| El archivado es una operación interna, sin pantalla para usuarios | Actor sistema | [I] |
| Los plazos de 1 y 10 años requieren validación legal | Sí | [P] (SRS 6.1, R-02) |
| Con qué frecuencia se ejecuta el archivado (diaria, semanal, mensual) | No definido | [PEND] |
| Cómo se archiva técnicamente (tabla aparte, marca de estado, otra base) | No definido; se resuelve en el diseño | [PEND] |
| Qué ocurre con una cita Confirmada que nunca se marcó y tiene más de 1 año | No definido (mismo vacío que HU-019, HU-020 y HU-021) | [PEND] |
| Si se registra cada ejecución del archivado y quién la supervisa | No definido | [PEND] |
| Si algún rol puede ver o recuperar registros archivados | Fuera de la v1 | [PEND] |

---

### 3. Precondiciones

- Existen citas con más de 1 año desde su fecha (HU-011, HU-012).
- El sistema y su base de datos están disponibles para ejecutar el proceso.
- Los respaldos diarios de la base de datos están operativos (RNF-09).

---

### 4. Reglas de negocio

#### RN-01 — Plazo de consulta de 1 año (BR-008)
Las citas e información clínica son consultables durante 1 año desde la fecha de la cita.

#### RN-02 — Archivo por 10 años (BR-008, CON-08)
Pasado el primer año, las citas y su información clínica se trasladan a archivo y se conservan hasta completar 10 años desde la fecha de la cita. No se eliminan antes.

#### RN-03 — Fuera de consultas y reportes
Los registros archivados no aparecen en ninguna consulta ni reporte normal (historial, mis citas, búsqueda de citas, agenda, reportes).

#### RN-04 — Archivar no es eliminar
Archivar traslada los registros; no los borra, no los altera ni los anonimiza.

#### RN-05 — Integridad de lo archivado
La cita y su información clínica se archivan juntas, con sus vínculos (paciente, médico, centro, especialidad, versiones previas y registro de modificaciones).

#### RN-06 — Usuarios y catálogos no se archivan (BR-008)
Usuarios, pacientes y catálogos se desactivan, no se eliminan ni se archivan por este proceso.

#### RN-07 — Alcance de la v1 (A-05)
El tratamiento posterior al vencimiento de los 10 años (eliminación o anonimización) y el acceso al archivo quedan fuera de la v1.

---

### 5. Descripción funcional

1. **Qué hace:** de forma automática, identifica las citas con más de 1 año desde su fecha y las traslada a archivo junto con su información clínica, sacándolas de las consultas y reportes.
2. **Datos que introduce:** ninguno; no lo ejecuta un usuario. Se activa según la frecuencia definida **[PEND]**.
3. **Datos que consulta:** las citas con más de 1 año y su información clínica asociada.
4. **Validaciones:**
   - Solo se archivan citas con más de 1 año desde su fecha.
   - Cada cita se archiva junto con su información clínica y sus vínculos.
   - Un registro no se archiva dos veces ni queda en ambos lugares a la vez.
5. **Resultado exitoso:** los registros vencidos dejan de aparecer en historial, "Mis citas", búsqueda de citas, agenda y reportes, y permanecen en archivo, íntegros, hasta cumplir 10 años.
6. **Resultado ante error:** si el proceso falla, ningún registro se pierde ni queda a medias; el proceso se puede reintentar sin duplicar ni perder datos **[I]**.
7. **Información que se actualiza:** la ubicación o el estado de archivo de las citas y su información clínica. No se modifican los datos de las citas, de los pacientes ni de la información clínica.

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-011 Reservar cita y HU-012 Reservar cita asistida | Generan las citas que se archivan con el tiempo. |
| HU-018 Registrar atención médica | Genera la información clínica que se archiva con la cita. |
| HU-013, HU-014, HU-019 | Definen los estados finales de las citas que se archivan. |
| HU-015, HU-016, HU-017, HU-020, HU-021, HU-022 (relacionadas) | Deben excluir los registros archivados de sus resultados. |
| RNF-09 Respaldo diario | Protege los datos mientras se conservan 10 años. |
| Validación legal de los plazos (SRS 6.1, R-02) | Los plazos de 1 y 10 años deben confirmarse antes del despliegue. |

---

### 7. Criterios de aceptación

#### CA-01 — Archivado de una cita vencida
**Dado que** existe una cita de hace 13 meses
**Cuando** se ejecuta el archivado
**Entonces** la cita deja de aparecer en el historial y en los reportes y permanece en archivo.

#### CA-02 — Se archiva la información clínica junto con la cita
**Dado que** una cita Atendida con más de 1 año tiene información clínica
**Cuando** se ejecuta el archivado
**Entonces** la cita y su información clínica se archivan juntas y mantienen su vínculo.

#### CA-03 — Citas dentro del último año no se archivan
**Dado que** existe una cita de hace 11 meses
**Cuando** se ejecuta el archivado
**Entonces** la cita sigue visible y no se archiva.

#### CA-04 — Cualquier estado vencido se archiva
**Dado que** hay citas con más de 1 año en estado Atendida, Cancelada, No asistió o Reprogramada
**Cuando** se ejecuta el archivado
**Entonces** todas se archivan.

#### CA-05 — Fuera de todas las consultas
**Dado que** una cita fue archivada
**Cuando** se consulta "Mis citas", el historial, la búsqueda de citas, la agenda del médico o un reporte
**Entonces** la cita no aparece en ninguna de esas consultas.

#### CA-06 — No se elimina antes de 10 años
**Dado que** una cita fue archivada y no han pasado 10 años desde su fecha
**Cuando** se ejecuta cualquier proceso del sistema
**Entonces** la cita y su información clínica permanecen en archivo sin eliminarse.

#### CA-07 — Los datos archivados se conservan íntegros
**Dado que** una cita fue archivada
**Cuando** se compara con su versión anterior al archivado
**Entonces** sus datos (paciente, médico, centro, especialidad, fecha, hora, motivo, estado y registro clínico) son idénticos.

#### CA-08 — Sin duplicados
**Dado que** el archivado se ejecuta varias veces
**Cuando** se revisa el archivo
**Entonces** cada cita aparece una sola vez y no queda también en las consultas normales.

#### CA-09 — Sin cambios cuando no hay registros vencidos
**Dado que** no existen citas con más de 1 año
**Cuando** se ejecuta el archivado
**Entonces** no se modifica ningún registro.

#### CA-10 — Fallo a mitad del proceso
**Dado que** ocurre un fallo mientras se archivan registros
**Cuando** el proceso se interrumpe
**Entonces** ningún registro se pierde ni queda archivado a medias, y el proceso puede reintentarse sin duplicar datos.

#### CA-11 — Pacientes, usuarios y catálogos no se archivan
**Dado que** una cita fue archivada
**Cuando** se consultan los pacientes, usuarios y catálogos vinculados a ella
**Entonces** siguen activos en el sistema y no se archivan ni se eliminan.

#### CA-12 — Sin acceso de usuarios al archivo en la v1
**Dado que** hay registros archivados
**Cuando** cualquier usuario, incluido el Administrador, intenta consultarlos desde el sistema
**Entonces** no hay una función disponible para hacerlo en la v1.

---

### 8. Caso exitoso

**Escenario:** el sistema archiva las citas que cumplieron un año.

| Paso | Detalle |
|---|---|
| Entrada | El proceso automático se ejecuta en su frecuencia definida. Existe la cita de María Rojas del 05/11/2025, Atendida, con información clínica registrada por el Dr. López. Hoy es 01/12/2026. |
| Validación | El sistema verifica que la cita tiene más de 1 año desde su fecha y que no está archivada. |
| Procesamiento | Traslada la cita y su información clínica a archivo, conservando sus vínculos y su registro de modificaciones, y las retira de las consultas y reportes. |
| Resultado | La cita ya no aparece en "Mis citas" de María, ni en el historial, ni en la agenda del Dr. López ni en los reportes. Permanece en archivo, íntegra, hasta el 05/11/2035. |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Falla técnica durante el archivado | Ejecutar el proceso | Proceso interrumpido y reintentable | Citas e información clínica (no se pierden ni se archivan a medias) |
| E-02 | Una cita no puede archivarse junto con su información clínica | Ejecutar el proceso | Esa cita queda sin archivar y se reintenta | La cita y su información clínica |
| E-03 | El proceso se ejecuta dos veces seguidas | Ejecutar el proceso | La segunda ejecución no duplica ni altera lo archivado | Registros archivados |
| E-04 | No hay citas con más de 1 año | Ejecutar el proceso | Sin cambios | Todos los registros |
| E-05 | Intento de eliminar un registro archivado antes de 10 años | Cualquier operación | Operación no permitida | Registros archivados |

---

### 10. Integridad / No modificación

Si el archivado falla por cualquier motivo:

- Ninguna cita ni información clínica se pierde, se elimina o queda a medias entre las consultas normales y el archivo.
- Cada cita y su información clínica permanecen juntas: no puede quedar una cita archivada con su información clínica visible, ni al revés.
- No se modifican pacientes, usuarios, catálogos ni citas que no hayan vencido.

Cuando el archivado se realiza:

- Los datos archivados son idénticos a los originales.
- Ningún registro se elimina antes de cumplirse 10 años desde la fecha de la cita.
- No se archiva dos veces el mismo registro.

---

### 11. Gherkin / BDD

```gherkin
Feature: Archivar registros vencidos

  Scenario: Archivado de una cita con más de 1 año
    Given existe una cita de hace 13 meses
    When se ejecuta el archivado
    Then la cita deja de aparecer en el historial y en los reportes
    And permanece en archivo

  Scenario: La información clínica se archiva junto con la cita
    Given una cita Atendida con más de 1 año tiene información clínica
    When se ejecuta el archivado
    Then la cita y su información clínica se archivan juntas

  Scenario: Las citas del último año no se archivan
    Given existe una cita de hace 11 meses
    When se ejecuta el archivado
    Then la cita sigue visible
    And no se archiva

  Scenario: Se archivan citas de cualquier estado
    Given hay citas con más de 1 año en estado Atendida, Cancelada, No asistió o Reprogramada
    When se ejecuta el archivado
    Then todas se archivan

  Scenario: Los registros archivados no aparecen en ninguna consulta
    Given una cita fue archivada
    When se consulta Mis citas, el historial, la búsqueda, la agenda o un reporte
    Then la cita no aparece

  Scenario: No se elimina antes de 10 años
    Given una cita fue archivada y no han pasado 10 años desde su fecha
    When se ejecuta cualquier proceso del sistema
    Then la cita y su información clínica permanecen en archivo

  Scenario: Los datos archivados se conservan íntegros
    Given una cita fue archivada
    When se compara con su versión anterior al archivado
    Then sus datos son idénticos

  Scenario: El archivado no genera duplicados
    Given el archivado se ejecuta varias veces
    When se revisa el archivo
    Then cada cita aparece una sola vez

  Scenario: Sin registros vencidos
    Given no existen citas con más de 1 año
    When se ejecuta el archivado
    Then no se modifica ningún registro

  Scenario: Fallo a mitad del proceso
    Given ocurre un fallo mientras se archivan registros
    When el proceso se interrumpe
    Then ningún registro se pierde ni queda archivado a medias
    And el proceso puede reintentarse sin duplicar datos

  Scenario: Pacientes, usuarios y catálogos no se archivan
    Given una cita fue archivada
    When se consultan los pacientes, usuarios y catálogos vinculados a ella
    Then siguen activos en el sistema
```

---

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Frecuencia de ejecución del archivado (diaria, semanal, mensual) y horario | Pendiente de definición |
| Mecanismo de archivo (tabla aparte, marca de estado, otra base de datos); se resuelve en el diseño | Pendiente de definición |
| Qué ocurre con una cita Confirmada con más de 1 año que nunca se marcó como Atendida ni No asistió | Pendiente de definición (mismo vacío que HU-019, HU-020 y HU-021) |
| Si se registra cada ejecución (fecha, cantidad archivada, errores) y quién la supervisa | Pendiente de definición |
| Quién y cómo accede al archivo cuando sea necesario (por ejemplo, por orden legal) | Fuera de la v1 (A-05); pendiente de definición |
| Qué ocurre al cumplirse los 10 años: eliminación o anonimización | Fuera de la v1 (A-05); pendiente de definición |
| Validación legal de los plazos de 1 año y 10 años | Pendiente de validación legal (SRS 6.1, R-02) |
| Cómo se trata una cita reprogramada y su vínculo con la nueva cita cuando una está dentro del año y la otra no | Pendiente de definición |
| Si el archivo cuenta con el mismo nivel de protección y respaldo que los datos activos | Pendiente de definición |

---

## HU-021 — Reporte de citas

> **Como** Administrador o usuario de Contabilidad,
> **quiero** generar un reporte de citas filtrado por rango de fechas, centro, médico, especialidad y estado,
> **para** conocer la actividad de los centros médicos con cantidades y listados confiables, sin acceder a información clínica.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-021 |
| Título | Reporte de citas |
| Módulo | Reportes |
| Actor principal | Administrador y Contabilidad **[P]** |
| Prioridad (MoSCoW) | Should **[P]** (RF-21) |
| Estimación | 5 Story Points — *Justificación:* consulta agregada con cinco filtros combinables, conteos por categoría que deben coincidir con las citas registradas, listado sin datos clínicos y restricción de acceso por rol; la mayor dificultad es definir y mantener coherentes las categorías de conteo. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-21 · F-13 → O-05 → P-05 · BR-012, BR-013, BR-011 · RNF-02 · A-05.

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actores | Administrador, Contabilidad | [P] |
| Necesidad | Consultar reportes de citas | [P] |
| Valor | Contar con información organizada para el seguimiento de la atención (P-05, O-05) | [P] |
| Módulo | Reportes (F-13) | [P] |
| Filtros de entrada | Rango de fechas, centro, médico, especialidad y estado | [P] |
| Salidas | Cantidad y listado de citas programadas, atendidas, canceladas, no asistidas y pendientes | [P] |
| El reporte no incluye datos clínicos | Sí | [P] (BR-013) |
| Solo el Administrador y Contabilidad consultan y exportan reportes | Sí | [P] (BR-012) |
| Las cantidades coinciden con las citas registradas | Sí | [P] (aceptación) |
| Los reportes cubren datos del último año | Las citas de más de 1 año están archivadas | [I] (A-05, RF-25) |
| Estados reales de la cita | Confirmada, Atendida, Cancelada, No asistió, Reprogramada | [PR] |
| Correspondencia entre las categorías del reporte y los estados: Atendidas = Atendida; Canceladas = Cancelada; No asistidas = No asistió | Equivalencia directa | [I] |
| Qué cuentan exactamente "programadas" y "pendientes" (no son estados del sistema) | No definido | [PEND] |
| Cómo se cuenta el estado Reprogramada, que no figura entre las categorías | No definido | [PEND] |
| Cómo se trata una cita Confirmada cuya hora ya pasó sin marcarse | No definido (mismo vacío que HU-019 y HU-020) | [PEND] |
| Si el listado incluye el nombre del paciente (Contabilidad) | BR-013 solo prohíbe información clínica | [PEND] |
| Si el reporte se genera con la fecha de la cita o de su registro | No definido | [PEND] |
| Si se permite exportar desde esta pantalla | La exportación se define en RF-23 | [I] (HU-023) |

---

### 3. Precondiciones

- El usuario tiene sesión iniciada (HU-001) con rol Administrador o Contabilidad (HU-002, BR-012).
- Existen citas registradas en el período consultado (HU-011, HU-012) para obtener resultados.

---

### 4. Reglas de negocio

#### RN-01 — Acceso restringido (BR-012)
Solo el Administrador y Contabilidad consultan reportes. Los demás roles no tienen acceso.

#### RN-02 — Sin información clínica (BR-013, BR-011)
Los reportes y listados incluyen solo cifras y listados sin información clínica, tanto para Contabilidad como para el Administrador.

#### RN-03 — Cantidades coherentes
Las cantidades del reporte coinciden con las citas registradas que cumplen los filtros (RF-21).

#### RN-04 — Solo datos del último año (A-05, BR-008)
Los reportes cubren las citas del último año; las citas archivadas no se incluyen.

#### RN-05 — Solo lectura
El reporte no modifica citas ni ningún otro dato.

---

### 5. Descripción funcional

1. **Qué hace:** genera un reporte con la cantidad y el listado de citas que cumplen los filtros, agrupadas por estado: programadas, atendidas, canceladas, no asistidas y pendientes.
2. **Datos que introduce:** rango de fechas, y opcionalmente centro, médico, especialidad y estado.
3. **Datos que consulta:** las citas registradas del último año, con sus datos no clínicos (fecha, hora, centro, médico, especialidad, estado y, según se defina, paciente).
4. **Validaciones:**
   - Sesión iniciada con rol Administrador o Contabilidad.
   - Rango de fechas completo y válido: la fecha inicial no es posterior a la final **[I]**.
   - Los filtros opcionales corresponden a elementos existentes.
5. **Resultado exitoso:** se muestran las cantidades por categoría y el listado de citas correspondiente, sin información clínica. Desde el reporte se puede exportar (HU-023).
6. **Resultado cuando no hay citas:** se muestra un reporte vacío, con cantidades en cero **[I]** (CU-06: "Sin datos: reporte vacío").
7. **Información que se actualiza:** ninguna. Es una consulta de solo lectura.

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El usuario debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al Administrador y a Contabilidad, y excluye la información clínica. |
| HU-006, HU-007, HU-008 | Proveen los filtros de centro, especialidad y médico. |
| HU-011, HU-012, HU-013, HU-014, HU-018, HU-019 | Generan las citas y los estados que se cuentan. |
| HU-022 Reporte de pacientes atendidos (relacionada) | Comparte reglas de acceso, de contenido y de período. |
| HU-023 Exportar reportes (dependiente) | Exporta el reporte que se genera aquí. |
| HU-025 Archivar registros vencidos (relacionada) | Define cuándo las citas salen de los reportes. |

---

### 7. Criterios de aceptación

#### CA-01 — Reporte por rango de fechas
**Dado que** existen citas registradas en un rango de fechas
**Cuando** el usuario genera el reporte para ese rango
**Entonces** las cantidades coinciden con las citas registradas en ese rango.

#### CA-02 — Cantidades por estado
**Dado que** el rango contiene citas Atendidas, Canceladas y No asistió
**Cuando** se genera el reporte
**Entonces** la cantidad de cada categoría coincide con la cantidad de citas en ese estado.

#### CA-03 — Listado de citas
**Dado que** se generó un reporte con resultados
**Cuando** el usuario revisa el listado
**Entonces** muestra las citas que componen las cantidades, con sus datos no clínicos.

#### CA-04 — Filtro por centro
**Dado que** existen citas de varios centros
**Cuando** el usuario filtra por un centro
**Entonces** el reporte incluye solo las citas de ese centro.

#### CA-05 — Filtro por médico
**Dado que** existen citas de varios médicos
**Cuando** el usuario filtra por un médico
**Entonces** el reporte incluye solo las citas de ese médico.

#### CA-06 — Filtro por especialidad
**Dado que** existen citas de varias especialidades
**Cuando** el usuario filtra por una especialidad
**Entonces** el reporte incluye solo las citas de esa especialidad.

#### CA-07 — Filtro por estado
**Dado que** existen citas en distintos estados
**Cuando** el usuario filtra por un estado
**Entonces** el reporte incluye solo las citas en ese estado.

#### CA-08 — Filtros combinados
**Dado que** el usuario aplica varios filtros a la vez
**Cuando** se genera el reporte
**Entonces** las cantidades y el listado cumplen todos los filtros.

#### CA-09 — Sin información clínica
**Dado que** hay citas Atendidas con información clínica registrada
**Cuando** el Administrador o Contabilidad genera el reporte
**Entonces** no aparece diagnóstico, receta, indicaciones, exámenes ni indicador de próxima visita (BR-013).

#### CA-10 — Rango sin citas
**Dado que** no hay citas en el rango elegido
**Cuando** se genera el reporte
**Entonces** el sistema muestra un reporte vacío con cantidades en cero.

#### CA-11 — Rango inválido
**Dado que** la fecha inicial es posterior a la final
**Cuando** el usuario intenta generar el reporte
**Entonces** el sistema indica que el rango no es válido y no genera el reporte.

#### CA-12 — Citas archivadas no incluidas
**Dado que** hay citas con más de 1 año
**Cuando** se genera un reporte que abarca esas fechas
**Entonces** esas citas no se incluyen.

#### CA-13 — Rol no autorizado
**Dado que** un usuario con rol Paciente, Personal administrativo o Médico está autenticado
**Cuando** intenta abrir los reportes
**Entonces** el sistema deniega el acceso (BR-012).

#### CA-14 — Tiempo de respuesta
**Dado que** hay uso normal del sistema
**Cuando** se genera un reporte
**Entonces** el sistema responde en un máximo de 3 segundos (RNF-02).

---

### 8. Caso exitoso

**Escenario:** Contabilidad revisa la actividad de un mes.

| Paso | Detalle |
|---|---|
| Entrada | Un usuario de Contabilidad abre "Reporte de citas", indica el rango del 01/11/2026 al 30/11/2026 y filtra por el centro "Centro Sur". |
| Validación | El sistema verifica el rol, que el rango sea válido y que el centro exista. |
| Procesamiento | Recupera las citas del Centro Sur en ese rango y cuenta cuántas hay por categoría, sin incluir información clínica. |
| Resultado | Ve las cantidades por categoría (por ejemplo, atendidas, canceladas y no asistidas) y el listado de citas que las componen. Puede exportar el reporte (HU-023). |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Rango de fechas incompleto | Generar | Mensaje de campos faltantes | Ningún dato |
| E-02 | Fecha inicial posterior a la final | Generar | Mensaje de rango no válido | Ningún dato |
| E-03 | Sin citas en el rango | Generar | Reporte vacío con cantidades en cero | Ningún dato |
| E-04 | Rol sin permiso | Abrir reportes | Acceso denegado | Ningún dato |
| E-05 | Sin sesión | Abrir reportes | Redirección al inicio de sesión | Ningún dato |
| E-06 | Intento de ver información clínica desde el listado | Consultar detalle | No se muestra información clínica | Información clínica |

---

### 10. Integridad / No modificación

Esta HU es de solo lectura; ningún reporte, exitoso o fallido:

- Crea, modifica, cancela ni elimina citas ni cualquier otro dato.
- Expone información clínica.
- Incluye citas archivadas (más de 1 año).

Las cantidades deben ser consistentes con el listado: la suma de las categorías y el número de filas del listado deben coincidir para los mismos filtros.

---

### 11. Gherkin / BDD

```gherkin
Feature: Reporte de citas

  Scenario: Reporte por rango de fechas
    Given existen citas registradas en un rango de fechas
    When el usuario genera el reporte para ese rango
    Then las cantidades coinciden con las citas registradas en ese rango

  Scenario: Cantidades por estado
    Given el rango contiene citas Atendidas, Canceladas y No asistió
    When se genera el reporte
    Then la cantidad de cada categoría coincide con las citas en ese estado

  Scenario: El listado muestra las citas del reporte
    Given se generó un reporte con resultados
    When el usuario revisa el listado
    Then muestra las citas que componen las cantidades

  Scenario: Filtro por centro
    Given existen citas de varios centros
    When el usuario filtra por un centro
    Then el reporte incluye solo las citas de ese centro

  Scenario: Filtro por médico
    Given existen citas de varios médicos
    When el usuario filtra por un médico
    Then el reporte incluye solo las citas de ese médico

  Scenario: Filtro por especialidad
    Given existen citas de varias especialidades
    When el usuario filtra por una especialidad
    Then el reporte incluye solo las citas de esa especialidad

  Scenario: Filtro por estado
    Given existen citas en distintos estados
    When el usuario filtra por un estado
    Then el reporte incluye solo las citas en ese estado

  Scenario: Filtros combinados
    Given el usuario aplica varios filtros a la vez
    When se genera el reporte
    Then las cantidades y el listado cumplen todos los filtros

  Scenario: El reporte no incluye información clínica
    Given hay citas Atendidas con información clínica registrada
    When el Administrador o Contabilidad genera el reporte
    Then no aparece información clínica

  Scenario: Rango sin citas
    Given no hay citas en el rango elegido
    When se genera el reporte
    Then el sistema muestra un reporte vacío con cantidades en cero

  Scenario: Rango inválido
    Given la fecha inicial es posterior a la final
    When el usuario intenta generar el reporte
    Then el sistema indica que el rango no es válido

  Scenario: Roles sin acceso
    Given un usuario con rol Paciente, Personal administrativo o Médico
    When intenta abrir los reportes
    Then el sistema deniega el acceso
```

---

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Qué cuentan exactamente las categorías "programadas" y "pendientes", que no son estados del sistema (por ejemplo, ¿programadas = Confirmadas futuras? ¿pendientes = Confirmadas vencidas sin marcar?) | Pendiente de definición |
| Cómo se cuenta el estado Reprogramada, que no figura en las categorías del reporte | Pendiente de definición |
| Cómo se trata una cita Confirmada cuya hora ya pasó sin marcarse como Atendida o No asistió | Pendiente de definición (mismo vacío que HU-019 y HU-020) |
| Si el listado incluye el nombre del paciente en el reporte de Contabilidad (BR-013 solo prohíbe información clínica) | Pendiente de definición |
| Si el rango de fechas se aplica a la fecha de la cita o a la de registro | Pendiente de definición (se asume la fecha de la cita) |
| Longitud máxima del rango y si es obligatorio indicarlo | Pendiente de definición |
| Si se muestran totales generales además de por categoría, o desglose por centro, médico o especialidad | Pendiente de definición |
| Cómo se presenta el reporte (tabla, gráficos) | Pendiente de definición (etapa de diseño, SRS 5.1) |

---

## HU-022 — Reporte de pacientes atendidos

> **Como** Administrador o usuario de Contabilidad,
> **quiero** ver cuántos pacientes fueron atendidos por día, semana o mes, por centro y en total,
> **para** conocer el volumen de atención de los centros médicos con cifras confiables, sin acceder a información clínica.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-022 |
| Título | Reporte de pacientes atendidos |
| Módulo | Reportes |
| Actor principal | Administrador y Contabilidad **[P]** |
| Prioridad (MoSCoW) | Should **[P]** (RF-22) |
| Estimación | 3 Story Points — *Justificación:* consulta agregada con un único filtro de período y un conteo de pacientes distintos por centro y en total; la dificultad está en el conteo sin duplicados y en la definición de semana y mes. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-22 · F-13 → O-05 → P-05 · BR-012, BR-013, BR-011 · RNF-02 · A-02, A-05.

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actores | Administrador, Contabilidad | [P] |
| Necesidad | Conocer la cantidad de pacientes atendidos en un período | [P] |
| Valor | Contar con información organizada para el seguimiento de la atención (P-05, O-05) | [P] |
| Módulo | Reportes (F-13) | [P] |
| Entradas | Período: día, semana o mes | [P] |
| Salidas | Cantidad de pacientes atendidos en el período, por centro y en total | [P] |
| Paciente atendido | Paciente con una cita en estado Atendida | [P] |
| Criterio de fecha | Fecha de atención | [P] |
| Se cuentan pacientes distintos, no citas: 12 citas Atendidas de 11 pacientes distintos dan 11 | Sí | [P] (aceptación) |
| El reporte no incluye datos clínicos | Sí | [P] (BR-013) |
| Solo el Administrador y Contabilidad consultan y exportan reportes | Sí | [P] (BR-012) |
| Los reportes cubren datos del último año | Sí | [I] (A-05) |
| "Fecha de atención" corresponde a la fecha de la cita Atendida | Interpretación más directa | [I] / [PEND] |
| Zona horaria America/La_Paz para delimitar días, semanas y meses | Sí | [I] (A-02) |
| Diferencia entre el alcance del SRS ("pacientes que solicitaron atención") y RF-22 ("pacientes atendidos") | El alcance 1.2 habla de pacientes que solicitaron atención; RF-22 cuenta citas Atendidas | [PEND] |
| Cuál es el primer día de la semana | No definido | [PEND] |
| Si un paciente atendido en dos centros del mismo período se cuenta en cada centro y una sola vez en el total | No definido | [PEND] |
| Si un paciente con atenciones en días distintos de la misma semana o mes se cuenta una sola vez en ese período | Coherente con contar pacientes distintos; no se confirma | [PEND] |
| Si el reporte lista a los pacientes o solo muestra cantidades | RF-22 solo define cantidades | [PEND] |
| Desglose adicional por médico o especialidad | No definido | [PEND] |

---

### 3. Precondiciones

- El usuario tiene sesión iniciada (HU-001) con rol Administrador o Contabilidad (HU-002, BR-012).
- Existen citas Atendidas en el período consultado (HU-018) para obtener resultados distintos de cero.

---

### 4. Reglas de negocio

#### RN-01 — Acceso restringido (BR-012)
Solo el Administrador y Contabilidad consultan reportes. Los demás roles no tienen acceso.

#### RN-02 — Sin información clínica (BR-013, BR-011)
El reporte incluye solo cifras sin información clínica, tanto para Contabilidad como para el Administrador.

#### RN-03 — Paciente atendido
Un paciente se cuenta como atendido cuando tiene al menos una cita en estado Atendida en el período (RF-22).

#### RN-04 — Pacientes distintos
Se cuentan pacientes distintos, no citas: un paciente con varias citas Atendidas en el mismo período cuenta una sola vez.

#### RN-05 — Criterio de fecha
El período se determina por la fecha de atención (RF-22), en la zona horaria America/La_Paz **[I]**.

#### RN-06 — Cifras por centro y en total
El reporte muestra la cantidad por centro y en total (RF-22).

#### RN-07 — Solo datos del último año (A-05, BR-008)
Las citas archivadas (más de 1 año) no se incluyen.

---

### 5. Descripción funcional

1. **Qué hace:** calcula y muestra cuántos pacientes distintos fueron atendidos en el período elegido, por centro y en total.
2. **Datos que introduce:** tipo de período (día, semana o mes) y el período concreto (la fecha, semana o mes a consultar).
3. **Datos que consulta:** citas en estado Atendida cuya fecha de atención cae en el período.
4. **Validaciones:**
   - Sesión iniciada con rol Administrador o Contabilidad.
   - Tipo de período y período concreto indicados, con fecha válida.
   - El período dentro del último año **[I]**.
5. **Resultado exitoso:** se muestra la cantidad de pacientes atendidos por centro y la cantidad total. Desde el reporte se puede exportar (HU-023).
6. **Resultado cuando no hay atenciones:** se muestra el reporte con cantidades en cero **[I]**.
7. **Información que se actualiza:** ninguna. Es una consulta de solo lectura.

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El usuario debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al Administrador y a Contabilidad, y excluye la información clínica. |
| HU-006 Gestionar centros médicos | Provee los centros por los que se desglosa. |
| HU-018 Registrar atención médica | Genera las citas en estado Atendida que se cuentan. |
| HU-021 Reporte de citas (relacionada) | Comparte reglas de acceso, de contenido y de período. |
| HU-023 Exportar reportes (dependiente) | Exporta el reporte que se genera aquí. |
| HU-025 Archivar registros vencidos (relacionada) | Define cuándo las citas salen de los reportes. |

---

### 7. Criterios de aceptación

#### CA-01 — Pacientes distintos en un día
**Dado que** un día tiene 12 citas Atendidas de 11 pacientes distintos
**Cuando** se genera el reporte diario
**Entonces** muestra 11 pacientes.

#### CA-02 — Reporte por semana
**Dado que** existen citas Atendidas durante una semana
**Cuando** se genera el reporte semanal
**Entonces** muestra los pacientes distintos atendidos en esa semana.

#### CA-03 — Reporte por mes
**Dado que** existen citas Atendidas durante un mes
**Cuando** se genera el reporte mensual
**Entonces** muestra los pacientes distintos atendidos en ese mes.

#### CA-04 — Un paciente con varias atenciones en el período
**Dado que** un paciente tuvo dos citas Atendidas en días distintos de la misma semana
**Cuando** se genera el reporte semanal
**Entonces** ese paciente se cuenta una sola vez.

#### CA-05 — Desglose por centro y total
**Dado que** hay pacientes atendidos en distintos centros
**Cuando** se genera el reporte
**Entonces** muestra la cantidad por centro y la cantidad total.

#### CA-06 — Solo citas Atendidas
**Dado que** el período tiene citas Confirmadas, Canceladas, No asistió y Reprogramadas
**Cuando** se genera el reporte
**Entonces** esas citas no se cuentan; solo las Atendidas.

#### CA-07 — Criterio de fecha
**Dado que** una cita fue atendida un día D
**Cuando** se genera el reporte de ese día
**Entonces** el paciente se cuenta en el día D según su fecha de atención.

#### CA-08 — Período sin atenciones
**Dado que** no hay citas Atendidas en el período
**Cuando** se genera el reporte
**Entonces** el sistema muestra cantidades en cero.

#### CA-09 — Sin información clínica
**Dado que** hay citas Atendidas con información clínica
**Cuando** el Administrador o Contabilidad genera el reporte
**Entonces** no aparece ningún dato clínico (BR-013).

#### CA-10 — Período inválido
**Dado que** el usuario no indica el período o ingresa una fecha inválida
**Cuando** intenta generar el reporte
**Entonces** el sistema indica el error y no genera el reporte.

#### CA-11 — Citas archivadas no incluidas
**Dado que** hay citas con más de 1 año
**Cuando** se genera un reporte que abarca esas fechas
**Entonces** esas citas no se cuentan.

#### CA-12 — Rol no autorizado
**Dado que** un usuario con rol Paciente, Personal administrativo o Médico está autenticado
**Cuando** intenta abrir los reportes
**Entonces** el sistema deniega el acceso (BR-012).

#### CA-13 — Tiempo de respuesta
**Dado que** hay uso normal del sistema
**Cuando** se genera el reporte
**Entonces** el sistema responde en un máximo de 3 segundos (RNF-02).

---

### 8. Caso exitoso

**Escenario:** el Administrador revisa el volumen de atención de un día.

| Paso | Detalle |
|---|---|
| Entrada | El Administrador abre "Reporte de pacientes atendidos", elige período "día" y la fecha 05/12/2026. |
| Validación | El sistema verifica el rol, que el tipo de período y la fecha sean válidos y que esté dentro del último año. |
| Procesamiento | Toma las citas Atendidas de esa fecha: 12 citas de 11 pacientes distintos; las agrupa por centro, por ejemplo 7 en Centro Sur y 4 en Centro Norte. |
| Resultado | Se muestra el reporte con 7 pacientes en Centro Sur, 4 en Centro Norte y 11 en total, sin ningún dato clínico. Puede exportarse (HU-023). |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Falta el tipo de período o el período concreto | Generar | Mensaje de campos faltantes | Ningún dato |
| E-02 | Fecha inválida | Generar | Mensaje de fecha no válida | Ningún dato |
| E-03 | Sin atenciones en el período | Generar | Reporte con cantidades en cero | Ningún dato |
| E-04 | Rol sin permiso | Abrir reportes | Acceso denegado | Ningún dato |
| E-05 | Sin sesión | Abrir reportes | Redirección al inicio de sesión | Ningún dato |

---

### 10. Integridad / No modificación

Esta HU es de solo lectura; ningún reporte, exitoso o fallido:

- Crea, modifica ni elimina citas, pacientes ni cualquier otro dato.
- Expone información clínica.
- Incluye citas archivadas (más de 1 año).

La cantidad total debe ser coherente con las cantidades por centro y con las citas Atendidas registradas en el período.

---

### 11. Gherkin / BDD

```gherkin
Feature: Reporte de pacientes atendidos

  Scenario: Se cuentan pacientes distintos en un día
    Given un día tiene 12 citas Atendidas de 11 pacientes distintos
    When se genera el reporte diario
    Then muestra 11 pacientes

  Scenario: Reporte por semana
    Given existen citas Atendidas durante una semana
    When se genera el reporte semanal
    Then muestra los pacientes distintos atendidos en esa semana

  Scenario: Reporte por mes
    Given existen citas Atendidas durante un mes
    When se genera el reporte mensual
    Then muestra los pacientes distintos atendidos en ese mes

  Scenario: Un paciente con varias atenciones en el período se cuenta una vez
    Given un paciente tuvo dos citas Atendidas en días distintos de la misma semana
    When se genera el reporte semanal
    Then ese paciente se cuenta una sola vez

  Scenario: Desglose por centro y total
    Given hay pacientes atendidos en distintos centros
    When se genera el reporte
    Then muestra la cantidad por centro y la cantidad total

  Scenario: Solo se cuentan citas Atendidas
    Given el período tiene citas Confirmadas, Canceladas, No asistió y Reprogramadas
    When se genera el reporte
    Then esas citas no se cuentan

  Scenario: Período sin atenciones
    Given no hay citas Atendidas en el período
    When se genera el reporte
    Then el sistema muestra cantidades en cero

  Scenario: El reporte no incluye información clínica
    Given hay citas Atendidas con información clínica
    When el Administrador o Contabilidad genera el reporte
    Then no aparece ningún dato clínico

  Scenario: Período inválido
    Given el usuario no indica el período o ingresa una fecha inválida
    When intenta generar el reporte
    Then el sistema indica el error
    And no genera el reporte

  Scenario: Roles sin acceso
    Given un usuario con rol Paciente, Personal administrativo o Médico
    When intenta abrir los reportes
    Then el sistema deniega el acceso
```

---

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| El alcance del SRS (1.2, punto 9) habla de "pacientes que solicitaron atención", mientras RF-22 cuenta pacientes atendidos (citas Atendidas); confirmar cuál es la intención | Pendiente de confirmación (se sigue RF-22) |
| Si "fecha de atención" es la fecha de la cita o la fecha en que el médico registró la atención | Pendiente de definición (se asume la fecha de la cita) |
| Cuál es el primer día de la semana y cómo se elige el período concreto (semana ISO, lunes a domingo, etc.) | Pendiente de definición |
| Si un paciente atendido en dos centros en el mismo período se cuenta en cada centro y una sola vez en el total (la suma por centro podría superar el total) | Pendiente de definición |
| Si el reporte lista a los pacientes o solo muestra cantidades | Pendiente de definición |
| Si se desglosa también por médico o especialidad | Pendiente de definición |
| Si se permite comparar períodos o ver varios a la vez | Pendiente de definición |
| Cómo se presenta el reporte (tabla, gráficos) | Pendiente de definición (etapa de diseño, SRS 5.1) |

---

## HU-023 — Exportar reportes

> **Como** Administrador o usuario de Contabilidad,
> **quiero** exportar el reporte que estoy viendo a PDF o Excel,
> **para** guardarlo, compartirlo y trabajarlo fuera del sistema con exactamente los mismos datos que muestra la pantalla.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-023 |
| Título | Exportar reportes |
| Módulo | Reportes |
| Actor principal | Administrador y Contabilidad **[P]** |
| Prioridad (MoSCoW) | Should **[P]** (RF-23) |
| Estimación | 3 Story Points — *Justificación:* generación de dos formatos de archivo (PDF y Excel) a partir de un reporte ya calculado, con fidelidad respecto a la pantalla; sin cálculos nuevos ni integraciones. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** RF-23 · F-13 → O-05 → P-05 · BR-012, BR-013 · RNF-02 · SRS 6.3 (formato de fecha y hora).

---

### 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actores | Administrador, Contabilidad | [P] |
| Necesidad | Exportar el reporte mostrado | [P] |
| Valor | Contar con información organizada para el seguimiento de la atención, fuera del sistema (P-05, O-05) | [P] |
| Módulo | Reportes (F-13) | [P] |
| Formatos | PDF y Excel | [P] |
| Qué se exporta | El reporte mostrado en pantalla | [P] |
| El archivo contiene los mismos datos que la pantalla | Sí | [P] (aceptación) |
| Solo el Administrador y Contabilidad consultan y exportan reportes | Sí | [P] (BR-012) |
| La exportación no incluye información clínica | Los reportes que se exportan no la contienen | [P] (BR-013) / [I] |
| Se exportan los reportes de HU-021 (citas) y de HU-022 (pacientes atendidos) | Son los reportes definidos en F-13 | [I] |
| Se debe haber generado un reporte antes de exportar | "El reporte mostrado" lo presupone | [I] |
| Formato de fecha dd/mm/aaaa, hora de 24 horas y zona America/La_Paz | Sí | [PR] (SRS 6.3) / [I] |
| Verificación mediante demostración | Sí | [P] (RF-23, método D) |
| Elementos del archivo además de los datos (título, filtros aplicados, fecha y hora de generación, usuario) | No definidos | [PEND] |
| Nombre del archivo | No definido | [PEND] |
| Si se puede exportar en ambos formatos a la vez o uno por vez | No definido (se asume uno por exportación) | [PEND] |
| Si se registra quién exportó y cuándo | No definido | [PEND] |
| Límite de filas o tamaño del archivo | No definido | [PEND] |
| Diseño del PDF (orientación, tamaño, encabezados) y estructura del Excel (hojas) | No definido | [PEND] |

---

### 3. Precondiciones

- El usuario tiene sesión iniciada (HU-001) con rol Administrador o Contabilidad (HU-002, BR-012).
- Se ha generado un reporte y está mostrado en pantalla (HU-021 o HU-022).

---

### 4. Reglas de negocio

#### RN-01 — Acceso restringido (BR-012)
Solo el Administrador y Contabilidad exportan reportes. Los demás roles no tienen acceso.

#### RN-02 — Mismos datos que la pantalla
El archivo exportado contiene los mismos datos que el reporte mostrado: mismas cantidades, mismo listado y mismos filtros aplicados (RF-23).

#### RN-03 — Formatos permitidos
La exportación se ofrece en PDF y en Excel (RF-23).

#### RN-04 — Sin información clínica (BR-013, BR-011)
El archivo no contiene información clínica, igual que el reporte del que proviene.

#### RN-05 — Exportar no modifica datos
La exportación no modifica citas, reportes ni ningún otro dato.

---

### 5. Descripción funcional

1. **Qué hace:** permite exportar a PDF o Excel el reporte que el usuario tiene en pantalla.
2. **Datos que introduce:** el formato de salida (PDF o Excel).
3. **Datos que consulta:** el reporte mostrado (cantidades, listado y filtros aplicados).
4. **Validaciones:**
   - Sesión iniciada con rol Administrador o Contabilidad.
   - Existe un reporte generado y mostrado.
   - El formato elegido es PDF o Excel.
5. **Resultado exitoso:** se genera un archivo en el formato elegido, con los mismos datos que la pantalla, y el usuario puede descargarlo.
6. **Resultado ante error:** se informa el motivo y no se descarga ningún archivo.
7. **Información que se actualiza:** ninguna en citas ni reportes. Se genera un archivo para descargar.

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | El usuario debe estar autenticado. |
| HU-002 Restringir acceso por rol | Limita la función al Administrador y a Contabilidad. |
| HU-021 Reporte de citas | Provee un reporte exportable. |
| HU-022 Reporte de pacientes atendidos | Provee un reporte exportable. |

---

### 7. Criterios de aceptación

#### CA-01 — Exportar a PDF
**Dado que** hay un reporte generado y mostrado
**Cuando** el usuario lo exporta a PDF
**Entonces** se descarga un archivo PDF con los mismos datos que muestra la pantalla.

#### CA-02 — Exportar a Excel
**Dado que** hay un reporte generado y mostrado
**Cuando** el usuario lo exporta a Excel
**Entonces** se descarga un archivo Excel con los mismos datos que muestra la pantalla.

#### CA-03 — Mismas cantidades y listado
**Dado que** se exporta un reporte de citas
**Cuando** se compara el archivo con la pantalla
**Entonces** las cantidades por categoría y las filas del listado coinciden.

#### CA-04 — Exportar el reporte de pacientes atendidos
**Dado que** se muestra el reporte de pacientes atendidos
**Cuando** el usuario lo exporta
**Entonces** el archivo contiene las mismas cantidades por centro y el total que la pantalla.

#### CA-05 — Se respetan los filtros aplicados
**Dado que** el reporte se generó con filtros (rango, centro, médico, especialidad, estado)
**Cuando** se exporta
**Entonces** el archivo refleja exactamente el resultado filtrado y no incluye datos fuera del filtro.

#### CA-06 — Sin información clínica
**Dado que** se exporta un reporte
**Cuando** se revisa el archivo
**Entonces** no contiene diagnóstico, receta, indicaciones, exámenes ni indicador de próxima visita (BR-013).

#### CA-07 — Reporte vacío
**Dado que** el reporte mostrado no tiene citas
**Cuando** el usuario lo exporta
**Entonces** el archivo se genera con las cantidades en cero y sin filas en el listado.

#### CA-08 — Sin reporte generado
**Dado que** el usuario no ha generado ningún reporte
**Cuando** intenta exportar
**Entonces** el sistema indica que primero debe generar un reporte y no descarga ningún archivo.

#### CA-09 — Formato de fecha y hora
**Dado que** el reporte contiene fechas y horas
**Cuando** se exporta
**Entonces** las fechas aparecen como dd/mm/aaaa y las horas en formato de 24 horas, en la zona America/La_Paz.

#### CA-10 — Rol no autorizado
**Dado que** un usuario con rol Paciente, Personal administrativo o Médico está autenticado
**Cuando** intenta exportar un reporte
**Entonces** el sistema deniega el acceso (BR-012).

#### CA-11 — La exportación no modifica datos
**Dado que** el usuario exporta un reporte
**Cuando** finaliza la exportación
**Entonces** las citas y el reporte en pantalla permanecen sin cambios.

#### CA-12 — Tiempo de respuesta
**Dado que** hay uso normal del sistema
**Cuando** el usuario exporta un reporte
**Entonces** el archivo se genera y queda disponible en un máximo de 3 segundos (RNF-02).

---

### 8. Caso exitoso

**Escenario:** Contabilidad exporta el reporte mensual.

| Paso | Detalle |
|---|---|
| Entrada | Un usuario de Contabilidad genera el reporte de citas de noviembre de 2026 para el Centro Sur (HU-021) y elige "Exportar a Excel". |
| Validación | El sistema verifica el rol, que el reporte esté generado y que el formato sea válido. |
| Procesamiento | Genera un archivo Excel con las cantidades por categoría y el listado mostrados en pantalla, con fechas en dd/mm/aaaa. |
| Resultado | Se descarga el archivo; al compararlo con la pantalla, los datos coinciden. El usuario puede repetir la exportación en PDF. |

---

### 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | No hay reporte generado | Exportar | Mensaje de que primero debe generar un reporte | Ningún dato |
| E-02 | Formato no seleccionado o no soportado | Exportar | Mensaje de formato no válido | Ningún dato |
| E-03 | Falla técnica al generar el archivo | Exportar | Mensaje de error; no se descarga archivo | Reporte en pantalla y citas |
| E-04 | Rol sin permiso | Abrir la función | Acceso denegado | Ningún dato |
| E-05 | Sin sesión | Exportar | Redirección al inicio de sesión | Ningún dato |
| E-06 | Sesión expirada tras mostrar el reporte | Exportar | Redirección al inicio de sesión; no se entrega archivo | Ningún dato |

---

### 10. Integridad / No modificación

Esta HU no modifica datos del sistema; ninguna exportación, exitosa o fallida:

- Crea, modifica ni elimina citas, pacientes ni reportes.
- Entrega un archivo con datos distintos a los de la pantalla.
- Incluye información clínica.

Si la generación del archivo falla, no se entrega ningún archivo parcial o corrupto.

---

### 11. Gherkin / BDD

```gherkin
Feature: Exportar reportes

  Scenario: Exportar un reporte a PDF
    Given hay un reporte generado y mostrado
    When el usuario lo exporta a PDF
    Then se descarga un archivo PDF con los mismos datos que muestra la pantalla

  Scenario: Exportar un reporte a Excel
    Given hay un reporte generado y mostrado
    When el usuario lo exporta a Excel
    Then se descarga un archivo Excel con los mismos datos que muestra la pantalla

  Scenario: Las cantidades y el listado coinciden con la pantalla
    Given se exporta un reporte de citas
    When se compara el archivo con la pantalla
    Then las cantidades por categoría y las filas del listado coinciden

  Scenario: Exportar el reporte de pacientes atendidos
    Given se muestra el reporte de pacientes atendidos
    When el usuario lo exporta
    Then el archivo contiene las mismas cantidades por centro y el total

  Scenario: Se respetan los filtros aplicados
    Given el reporte se generó con filtros
    When se exporta
    Then el archivo refleja exactamente el resultado filtrado

  Scenario: El archivo no contiene información clínica
    Given se exporta un reporte
    When se revisa el archivo
    Then no contiene información clínica

  Scenario: Exportar un reporte vacío
    Given el reporte mostrado no tiene citas
    When el usuario lo exporta
    Then el archivo se genera con cantidades en cero y sin filas

  Scenario: Exportar sin reporte generado
    Given el usuario no ha generado ningún reporte
    When intenta exportar
    Then el sistema indica que primero debe generar un reporte
    And no descarga ningún archivo

  Scenario: Formato de fechas y horas
    Given el reporte contiene fechas y horas
    When se exporta
    Then las fechas aparecen como dd/mm/aaaa
    And las horas en formato de 24 horas

  Scenario: Roles sin acceso
    Given un usuario con rol Paciente, Personal administrativo o Médico
    When intenta exportar un reporte
    Then el sistema deniega el acceso
```

---

### 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Qué incluye el archivo además de los datos: título, filtros aplicados, fecha y hora de generación, usuario que exportó | Pendiente de definición |
| Nombre del archivo exportado | Pendiente de definición |
| Si se puede exportar en ambos formatos a la vez o uno por exportación (se asume uno por vez) | Pendiente de confirmación |
| Si se registra quién exportó un reporte y cuándo | Pendiente de definición |
| Límite de filas o de tamaño del archivo para reportes grandes | Pendiente de definición |
| Diseño del PDF (orientación, encabezado, paginación) y estructura del Excel (hojas, cabeceras) | Pendiente de definición (etapa de diseño, SRS 5.1) |
| Si el Excel debe conservar los números como valores calculables o solo como texto | Pendiente de definición |
| Control sobre el archivo una vez descargado: queda fuera del sistema (el SRS no lo regula) | Pendiente de definición; relevante por el riesgo R-01 y la validación legal (SRS 6.1) |

---

## HU-026 — Recordatorio de cita

> **Como** paciente,
> **quiero** recibir un correo el día anterior a mi cita confirmada,
> **para** no olvidarla y, si no puedo asistir, cancelarla a tiempo y liberar la franja para otro paciente.

**Leyenda de fuentes:** **[P]** dato proporcionado · **[PR]** propuesta aceptada · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-026 |
| Título | Recordatorio de cita |
| Módulo | Mejoras v1.3 |
| Actor principal | Sistema (beneficiario: Paciente) |
| Prioridad (MoSCoW) | Could **[PR]** (RF-26) |
| Estimación | 3 Story Points — *Justificación:* un proceso programado, un correo y una marca para no repetir el envío; reutiliza el servicio de correo de HU-024. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Implementada (v1.3) |

**Trazabilidad:** RF-26 · F-09 → O-04 → P-03 · BR-003, BR-011 · Sugerencia de la revisión del segundo parcial.

---

### 3. Precondiciones

- El paciente tiene una cita en estado Confirmada para el día siguiente (HU-011, HU-012).
- El servicio de correo está configurado (el mismo de HU-024).

---

### 4. Reglas de negocio

#### RN-01 — Solo citas Confirmadas de mañana
Se recuerdan únicamente las citas Confirmadas, no archivadas, cuya fecha es el día siguiente.

#### RN-02 — Un solo recordatorio por cita
Cada cita recibe como máximo un recordatorio (`citas.recordatorio_enviado_en`); repetir el envío no duplica correos.

#### RN-03 — Destinatario
Se usa el correo de la ficha del paciente o, si no tiene, el de su cuenta. Un paciente sin correo se omite.

#### RN-04 — Sin información clínica (BR-011)
El correo solo contiene datos de la reserva: fecha, hora, médico, especialidad y centro.

#### RN-05 — Hora de envío
El envío diario es a las 18:00 (America/La_Paz), para que el paciente aún pueda cancelar con más de 2 horas de anticipación (BR-003). **[PR]**

---

### 5. Descripción funcional

1. **Qué hace:** cada día a las 18:00 el comando `citas:recordar` envía un correo a los pacientes con cita Confirmada al día siguiente.
2. **Datos que introduce:** ninguno; es un proceso automático.
3. **Resultado exitoso:** el paciente recibe el recordatorio y la cita queda marcada como recordada.
4. **Resultado ante error:** si el correo falla, la cita no se marca y el envío se reintenta en la próxima ejecución; el fallo se registra en el log.

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-011 y HU-012 | Generan las citas Confirmadas. |
| HU-013 (relacionada) | El correo invita a cancelar si el paciente no puede asistir. |
| HU-024 | Usa el mismo servicio de correo. |

---

### 7. Criterios de aceptación

#### CA-01 — Recordatorio de la cita de mañana
**Dado que** un paciente con correo tiene una cita Confirmada para mañana
**Cuando** se ejecuta el envío diario
**Entonces** el paciente recibe un correo con la fecha, la hora, el médico y el centro de su cita.

#### CA-02 — Solo citas Confirmadas de mañana
**Dado que** existen citas canceladas para mañana y citas confirmadas para otros días
**Cuando** se ejecuta el envío diario
**Entonces** esas citas no reciben recordatorio.

#### CA-03 — Sin correos repetidos
**Dado que** una cita ya recibió su recordatorio
**Cuando** el envío se ejecuta otra vez
**Entonces** no se envía un segundo correo.

#### CA-04 — Paciente sin correo
**Dado que** el paciente de una cita de mañana no tiene correo registrado
**Cuando** se ejecuta el envío diario
**Entonces** la cita se omite y el resumen del proceso la cuenta como «sin correo».

---

### 11. Gherkin / BDD

Escenarios `BDD-MEJ-026-01` a `BDD-MEJ-026-03` en `features/mejoras.feature`.

### 12. Información pendiente de definición

- Si se envía también un recordatorio el mismo día de la cita. **[PEND]**
- Si el paciente puede desactivar los recordatorios. **[PEND]**

---

## HU-027 — Lista de espera

> **Como** paciente,
> **quiero** anotarme en una lista de espera cuando el médico que necesito no tiene franjas libres en una fecha,
> **para** que me avisen si alguien cancela y poder reservar esa franja.

**Leyenda de fuentes:** **[P]** dato proporcionado · **[PR]** propuesta aceptada · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-027 |
| Título | Lista de espera |
| Módulo | Mejoras v1.3 |
| Actor principal | Paciente |
| Prioridad (MoSCoW) | Could **[PR]** (RF-27) |
| Estimación | 5 Story Points — *Justificación:* una tabla nueva, validaciones de inscripción, aviso al cancelar o reprogramar y una pantalla propia. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Implementada (v1.3) |

**Trazabilidad:** RF-27 · F-08, F-09 → O-03 → P-03 · BR-001, BR-002, BR-008, BR-010 · Sugerencia de la revisión del segundo parcial.

---

### 3. Precondiciones

- El paciente tiene sesión iniciada con rol Paciente (HU-001).
- El médico está activo y atiende ese día de la semana, pero no le quedan franjas libres en la fecha elegida (HU-010).

---

### 4. Reglas de negocio

#### RN-01 — Solo sin franjas libres
Solo se puede anotar en una fecha futura en la que el médico atiende y no tiene franjas libres; si hay franjas, se reserva directamente.

#### RN-02 — Una inscripción vigente
Un paciente tiene como máximo una inscripción vigente (en espera o avisada) por médico y fecha. Tampoco puede anotarse si ya tiene una cita Confirmada ese día (BR-001).

#### RN-03 — Aviso al liberarse una franja
Cuando una cita Confirmada de ese médico y esa fecha se cancela o se reprograma, se avisa por correo a todos los inscritos en espera, en orden de inscripción, y su inscripción pasa a «avisada».

#### RN-04 — Sin reserva automática
El aviso no reserva la franja: es de quien la reserve primero, con las reglas BR-001 y BR-002.

#### RN-05 — Cierre y retiro sin eliminar (BR-008)
Al reservar con ese médico ese día, la inscripción pasa a «reservada». El paciente puede retirarse (estado «retirada»). Las inscripciones no se eliminan.

#### RN-06 — Solo las propias (BR-010)
El paciente ve y retira solo sus propias inscripciones.

---

### 5. Descripción funcional

1. **Qué hace:** en «Reservar cita», si el médico no tiene franjas en la fecha elegida, ofrece «Anotarme en la lista de espera». La página «Lista de espera» muestra las inscripciones del paciente con su estado.
2. **Datos que introduce:** el médico y la fecha (ya elegidos en la búsqueda de franjas).
3. **Resultado exitoso:** la inscripción queda «en espera»; si se libera una franja, el paciente recibe un correo y la inscripción aparece como «avisada» con el botón «Reservar ahora».
4. **Resultado ante error:** se informa el motivo (hay franjas libres, el médico no atiende ese día, ya está anotado, ya tiene cita ese día) y no se crea la inscripción.

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-010 | Determina si quedan franjas libres. |
| HU-011 | El paciente reserva la franja liberada. |
| HU-013 y HU-014 | Cancelar o reprogramar libera la franja y dispara el aviso. |

---

### 7. Criterios de aceptación

#### CA-01 — Anotarse sin franjas libres
**Dado que** el médico no tiene franjas libres en una fecha futura en la que atiende
**Cuando** el paciente se anota en la lista de espera
**Entonces** la inscripción queda en espera y aparece en su página «Lista de espera».

#### CA-02 — Inscripciones no permitidas
**Dado que** el médico tiene franjas libres, no atiende ese día, la fecha ya pasó o el paciente ya está anotado
**Cuando** el paciente intenta anotarse
**Entonces** el sistema lo rechaza con el motivo y no crea la inscripción.

#### CA-03 — Aviso al cancelar
**Dado que** dos pacientes están en la lista de espera de un médico y una fecha
**Cuando** se cancela una cita Confirmada de ese médico y esa fecha
**Entonces** ambos reciben un correo y sus inscripciones pasan a «avisada».

#### CA-04 — Sin reserva automática
**Dado que** un paciente fue avisado de una franja libre
**Cuando** reserva esa franja
**Entonces** la cita se crea con las reglas de siempre y su inscripción pasa a «reservada».

#### CA-05 — Aviso al reprogramar
**Dado que** un paciente está en la lista de espera de un médico y una fecha
**Cuando** una cita de ese médico y esa fecha se reprograma a otro día
**Entonces** el paciente recibe el aviso de la franja liberada.

#### CA-06 — Retirarse de la lista
**Dado que** un paciente tiene una inscripción vigente
**Cuando** se retira de la lista
**Entonces** la inscripción pasa a «retirada», ya no recibe avisos, y ningún otro paciente puede retirarla por él.

---

### 11. Gherkin / BDD

Escenarios `BDD-MEJ-027-01` a `BDD-MEJ-027-06` en `features/mejoras.feature`.

### 12. Información pendiente de definición

- Si el Personal administrativo puede anotar a un paciente en la lista de espera. **[PEND]**
- Si se avisa a todos los inscritos o solo al primero, con un plazo para reservar. Se eligió avisar a todos. **[PR]**

---

## HU-028 — Indicador de inasistencias

> **Como** Administrador o usuario de Contabilidad,
> **quiero** ver qué porcentaje de las citas terminaron en inasistencia, por especialidad y por médico,
> **para** que el centro tome decisiones (por ejemplo, reforzar recordatorios donde más se falta).

**Leyenda de fuentes:** **[P]** dato proporcionado · **[PR]** propuesta aceptada · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-028 |
| Título | Indicador de inasistencias |
| Módulo | Mejoras v1.3 (Reportes) |
| Actor principal | Administrador, Contabilidad |
| Prioridad (MoSCoW) | Could **[PR]** (RF-28) |
| Estimación | 3 Story Points — *Justificación:* una consulta agregada sobre datos existentes y una pantalla con dos tablas. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Implementada (v1.3) |

**Trazabilidad:** RF-28 · F-13 → O-05 → P-05 · BR-012, BR-013 · Sugerencia de la revisión del segundo parcial.

---

### 3. Precondiciones

- El usuario tiene sesión iniciada con rol Administrador o Contabilidad (BR-012).

---

### 4. Reglas de negocio

#### RN-01 — Solo citas cerradas
La tasa se calcula sobre las citas Atendidas y No asistió del rango. Las Confirmadas, Canceladas y Reprogramadas no cuentan, porque no se sabe si el paciente faltó.

#### RN-02 — Fórmula
Tasa = citas No asistió ÷ citas cerradas × 100, con un decimal. Sin citas cerradas, la tasa no se calcula.

#### RN-03 — Orden
Las especialidades y los médicos se muestran de mayor a menor tasa.

#### RN-04 — Sin información clínica (BR-013)
El indicador solo usa estados y cantidades.

---

### 5. Descripción funcional

1. **Qué hace:** para un rango de fechas y, opcionalmente, un centro, muestra la tasa total y dos tablas: por especialidad y por médico (atendidas, no asistió y tasa, con una barra).
2. **Datos que introduce:** fecha inicial, fecha final y centro (opcional).
3. **Resultado ante error:** se indica si falta una fecha o si el rango no es válido.

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-018 y HU-019 | Generan los estados Atendida y No asistió. |
| HU-021 (relacionada) | Usa los mismos filtros de rango y centro. |

---

### 7. Criterios de aceptación

#### CA-01 — Tasa por especialidad y por médico
**Dado que** en el rango un médico de Pediatría tiene 3 citas atendidas y 1 no asistida, y uno de Cardiología 1 y 1
**Cuando** se genera el indicador
**Entonces** Cardiología muestra 50 %, Pediatría 25 % y el total 33,3 %, ordenados de mayor a menor.

#### CA-02 — Filtro por centro
**Dado que** hay citas cerradas en dos centros
**Cuando** se filtra por un centro
**Entonces** solo se cuentan las citas de ese centro.

#### CA-03 — Acceso restringido
**Dado que** el usuario es Paciente, Personal administrativo o Médico
**Cuando** intenta ver el indicador
**Entonces** el sistema deniega el acceso (BR-012).

---

### 11. Gherkin / BDD

Escenarios `BDD-MEJ-028-01` a `BDD-MEJ-028-03` en `features/mejoras.feature`.

### 12. Información pendiente de definición

- Si el indicador debe exportarse a PDF o Excel como los reportes de HU-023. **[PEND]**

---

## HU-029 — Feriados de Bolivia

> **Como** centro médico,
> **quiero** que el sistema use el calendario de feriados de Bolivia,
> **para** que nadie reserve ni reprograme citas en días en que los centros no atienden.

**Leyenda de fuentes:** **[P]** dato proporcionado · **[PR]** propuesta aceptada · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

### 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-029 |
| Título | Feriados de Bolivia |
| Módulo | Feriados (v1.5) |
| Actor principal | Sistema; Administrador (cambios decretados) |
| Prioridad (MoSCoW) | Must **[P]** (RF-29, pedido del 11/12/2026) |
| Estimación | 5 Story Points — *Justificación:* cálculo de feriados fijos y móviles con traslado, una tabla de cambios decretados, validación en reserva, reprogramación y lista de espera, calendario y pantalla de administración. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Implementada (v1.5) |

**Trazabilidad:** RF-29 · BR-014 · F-07, F-08, F-09 → O-02, O-04 → P-02 · DS 2750, DS 5483, DS 5521.

---

### 3. Precondiciones

- Los centros médicos atienden en el departamento configurado (por defecto, La Paz).

---

### 4. Reglas de negocio

#### RN-01 — Feriados nacionales (DS 2750)
Son feriados el 1 de enero, el 22 de enero, el lunes y martes de Carnaval, el Viernes Santo, el 1 de mayo, Corpus Christi, el 21 de junio, el 6 de agosto, el 2 de noviembre y el 25 de diciembre. Carnaval, Viernes Santo y Corpus Christi se calculan a partir del domingo de Pascua. **[P]**

#### RN-02 — Traslado al lunes (DS 5483)
Si un feriado cae en domingo, se traslada al lunes siguiente, salvo Carnaval, Viernes Santo y Corpus Christi. **[P]**

#### RN-03 — Efeméride departamental
Se suma la efeméride del departamento de los centros (La Paz: 16 de julio), con la misma regla de traslado. **[P]**

#### RN-04 — Cambios decretados
El Administrador registra los cambios que decreta el Gobierno cada año: un feriado adicional o la anulación de un feriado de ley que se trasladó. Los cambios no se eliminan: se desactivan (BR-008). **[PR]**

#### RN-05 — Centro cerrado (BR-014)
En un feriado nadie reserva ni reprograma citas, ni se anota en la lista de espera: ni el paciente ni el Personal administrativo. **[P]**

---

### 5. Descripción funcional

1. **Qué hace:** calcula los feriados de cualquier año, los deshabilita en el calendario de reserva y rechaza las reservas, reprogramaciones e inscripciones en la lista de espera para esas fechas.
2. **Pantalla del Administrador:** «Feriados de Bolivia» muestra el calendario del año con su origen (nacional, departamental o decretado) y las citas confirmadas que caen en un feriado, y permite registrar o desactivar cambios decretados.
3. **Resultado ante error:** se informa que la fecha es feriado y se pide elegir otra.

---

### 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-010 | Un feriado no tiene franjas disponibles. |
| HU-011, HU-012, HU-014 | La reserva, la reserva asistida y la reprogramación rechazan un feriado. |
| HU-027 | No se puede anotar en la lista de espera de un feriado. |

---

### 7. Criterios de aceptación

#### CA-01 — Calendario de feriados del año
**Dado que** se consulta el año 2027 con el departamento La Paz
**Cuando** el sistema calcula los feriados
**Entonces** incluye los 10 feriados nacionales, con Carnaval el 8 y 9 de febrero, Viernes Santo el 26 de marzo y Corpus Christi el 27 de mayo, más el 16 de julio.

#### CA-02 — Traslado al lunes
**Dado que** un feriado trasladable cae en domingo
**Cuando** el sistema calcula los feriados
**Entonces** el feriado pasa al lunes siguiente.

#### CA-03 — Cambios decretados
**Dado que** el DS 5521 trasladó el 22 de enero de 2026 al 23 y agregó el 5 de junio y el 7 de agosto
**Cuando** se consultan los feriados de 2026
**Entonces** el 22 de enero no es feriado y el 23 de enero, el 5 de junio y el 7 de agosto sí.

#### CA-04 — Nadie reserva en un feriado
**Dado que** una fecha es feriado
**Cuando** el paciente o el Personal administrativo intenta reservar
**Entonces** el sistema lo rechaza indicando el feriado y no registra la cita.

#### CA-05 — Un feriado no tiene franjas
**Dado que** una fecha es feriado
**Cuando** se consulta la disponibilidad
**Entonces** no se muestran franjas y el calendario la presenta deshabilitada.

#### CA-06 — Ni reprogramar ni lista de espera
**Dado que** una fecha es feriado
**Cuando** se intenta reprogramar una cita a esa fecha o anotarse en su lista de espera
**Entonces** el sistema lo rechaza y la cita no cambia.

#### CA-07 — Registrar un cambio decretado
**Dado que** el Gobierno decreta un feriado adicional
**Cuando** el Administrador lo registra
**Entonces** la fecha deja de admitir reservas y se avisa cuántas citas confirmadas hay ese día; si desactiva el cambio, la fecha vuelve a ser hábil.

#### CA-08 — Validaciones y permisos
**Dado que** el Administrador intenta anular una fecha que no es feriado de ley, o agregar una que ya lo es, o un usuario sin rol Administrador intenta gestionar feriados
**Cuando** envía la solicitud
**Entonces** el sistema la rechaza.

---

### 11. Gherkin / BDD

Escenarios `BDD-FER-029-01` a `BDD-FER-029-08` en `features/feriados.feature`.

### 12. Información pendiente de definición

- Si los centros de otros departamentos deben usar su propia efeméride (hoy se configura un solo departamento, `FERIADOS_DEPARTAMENTO`). **[PEND]**
- Qué hacer con las citas confirmadas cuando se decreta un feriado nuevo: hoy se avisa al Administrador para que el Personal administrativo las reprograme. **[PEND]**
