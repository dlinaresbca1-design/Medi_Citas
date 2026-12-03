HU-001 - Iniciar sesión

| Campo | Valor |
|---|---|
| ID | HU-001 |
| Título | Iniciar sesión |
| Módulo | Acceso y usuarios |
| Actor principal | Paciente |
| Prioridad | Alta |
| Estimación | 5 |
| Dependencias | - |
| Estado | Pendiente |

### 5. TÍTULO
Debe ser corto, funcional y no técnico.

Correcto:
- Iniciar sesión

### 6. ESTIMACIÓN
Usa Story Points: `1, 2, 3, 5, 8, 13`

Estimación: 5 - Representa complejidad media para implementar autenticación con validación de credenciales, captcha y control de rol. Incluye desarrollo de formulario de login, validación contra base de datos, integración con captcha para pacientes y cierre de sesión.

### 8. DEPENDENCIES
- HU-002 Registrar Socio (para crear cuentas de usuario)
- HU-003 Registrar Libro (referencia de catálogo, concepto similar de identificación)

### 9. PRECONDICIONES
- Usuario activo en el sistema.
- Credenciales de usuario registradas.
- Para pacientes: resolución de captcha disponible.

### 10. REGLAS DE NEGOCIO
### RN-01 — Acceso con credenciales
El sistema valida nombre de usuario y contraseña contra la base de datos. Las credenciales incorrectas rechazan el acceso sin revelar cuál dato falló.

### RN-02 — Acceso por rol
El sistema permite solo las funciones acordes al rol del usuario autenticado (Administrador, Personal administrativo, Médico, Contabilidad, Paciente).

### RN-03 — Captcha para pacientes
El inicio de sesión del paciente exige resolver un captcha aritmético sencillo antes de procesar el ingreso.

### RN-04 — Restablecimiento de contraseña
El sistema ofrece un enlace de restablecimiento por correo de un solo uso y con vencimiento definido.

### 11. DESCRIPCIÓN FUNCIONAL
1. **Qué hace:** Permite a usuarios autenticados acceder al sistema MediCita según su rol.
2. **Qué datos introduce/consulta:** Nombre de usuario y contraseña; para pacientes, también debe resolver un captcha aritmético.
3. **Validaciones:** Campos obligatorios completados; credenciales correctas; captcha resuelto (para pacientes).
4. **Resultado exitoso:** Sesión iniciada y redirección al panel según el rol del usuario.
5. **Resultado ante error:** Acceso rechazado sin revelar qué dato falló (usuario o contraseña); captcha no resuelto impide el progreso.
6. **Información que se actualiza:** Se crea una sesión de usuario con timestamp y registro del rol asignado.

### 12. CRITERIOS DE ACEPTACIÓ
### CA-01 — Inicio de sesión exitoso
**Dado** que el usuario tiene una cuenta activa, **cuando** ingresa el nombre de usuario y contraseña correctos, **entonces** accede a su panel correspondiente según su rol.

### CA-02 — Credenciales incorrectas
**Dado** un usuario no autenticado, **cuando** ingresa credenciales incorrectas, **entonces** se rechaza el acceso sin revelar cuál dato falló (usuario o contraseña).

### CA-03 — Captcha no resuelto (pacientes)
**Dado** un paciente que intenta iniciar sesión, **cuando** no resuelve el captcha aritmético, **entonces** no se procesa el inicio de sesión y se muestra un mensaje de error.

### CA-04 — Cierre de sesión
**Dado** un usuario con sesión activa, **cuando** cierra la sesión, **entonces** la sesión se invalida y el usuario debe autenticarse nuevamente para acceder.

### 13. CASO ÉXITO
**Entrada:** Usuario con credenciales registradas en el sistema.

**Validación:** Sistema verifica credenciales contra base de datos y, para pacientes, valida la resolución del captcha.

**Procesamiento:** Sesión creada con información del rol del usuario.

**Resultado:** Usuario autenticado accede al panel correspondiente (Paciente ve opciones de reserva de citas, Médico ve su agenda, etc.).

### 14. CASOS DE ERROR
### CA-02: Credenciales incorrectas
- **Condición:** Usuario ingresa usuario o contraseña incorrectos.
- **Acción:** Sistema intenta validar las credenciales.
- **Resultado:** Acceso rechazado; mensaje genérico "Usuario o contraseña incorrectos" sin especificar cuál falló.
- **Datos que NO deben modificarse:** Ningún dato de usuario se modifica ni elimina; el intento fallido no afecta el estado de la cuenta.

### CA-03: Captcha no resuelto
- **Condición:** Paciente no resuelve el captcha aritmético dentro del tiempo límite.
- **Acción:** Sistema bloquea el proceso de login.
- **Resultado:** No se inicia sesión; se muestra mensaje "Por favor, resuelve el captcha para continuar".
- **Datos que NO deben modificarse:** Datos del paciente se conservan intactos; no se crea ni modifica registro alguno.

### 15. INTEGRIDAD / NO MODIFICACIÓN
Si el proceso de login falla:
- No se crea una sesión de usuario.
- No se registra actividad fraudulenta o sesión inválida.
- Las credenciales del usuario no se ven comprometidas en el intento fallido.

### 16. GHERKIN / BDD
```gherkin
Feature: Acceso al sistema MediCita

  Scenario: Inicio de sesión exitoso como paciente
    Given un paciente con cuenta registrada
    When el paciente ingresa sus credenciales y resuelve el captcha
    Then el sistema crea una sesión y redirige al panel de paciente

  Scenario: Fallo en credenciales
    Given un usuario no autenticado
    When el usuario ingresa credenciales incorrectas
    Then el sistema deniega el acceso sin revelar el dato fallido

  Scenario: Captcha no resuelto por paciente
    Given un paciente intentando iniciar sesión
    When el paciente no resuelve el captcha
    Then el sistema no procesa el inicio de sesión
```