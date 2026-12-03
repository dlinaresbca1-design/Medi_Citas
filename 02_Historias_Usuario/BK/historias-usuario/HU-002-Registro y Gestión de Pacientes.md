El texto completo para la **HU 02** (correspondiente al módulo **HR02 Pacientes**, basado en los requisitos **FR-004** y **FR-005** del documento `SRS_PRD MediCita v1.0`) se generará en una sola parte, ya que cumple con la extensión adecuada para un archivo Markdown independiente.

A continuación se presenta el contenido estructurado bajo las reglas del agente de historias de usuario:

---

```markdown
docs/historias-usuario/HU-002-registro-gestion-pacientes.md

```

| Campo | Valor |
| --- | --- |
| ID | HU-002 |
| Título | Registro y Gestión de Pacientes |
| Módulo | HR02 Pacientes |
| Actor principal | Paciente / Personal administrativo |
| Prioridad | Alta |
| Estimación | 5 |
| Dependencias | Ninguna |
| Estado | Pendiente |

## 1. Historia de Usuario

> Como paciente o personal administrativo,
> quiero registrar y actualizar los datos personales de los pacientes en el sistema,
> para disponer de cuentas activas y unificar la información necesaria al momento de reservar citas médicas.
> 
> 

---

## 2. Precondiciones

* El usuario (Paciente o Personal administrativo) debe encontrarse en la interfaz correspondiente de acceso o sistema.


* Para el registro autónomo, el visitante debe contar con acceso a internet y navegador web compatible (Chrome o Edge).



---

## 3. Reglas de Negocio

### BR-001 — Cita única diaria

Un paciente no puede tener más de una cita activa (Confirmada) por día, en cualquier especialidad y centro (aplica tras la creación de la cuenta para las reservas).

### BR-006 — Restricción del personal administrativo

El Personal administrativo solo registra pacientes y asiste en la reserva y gestión de citas; no accede a información clínica.

---

## 4. Descripción Funcional

1. **Qué hace:** Permite la creación de nuevas cuentas de pacientes de forma autónoma (autorregistro) o asistida por el personal administrativo, así como la posterior edición de sus datos personales.
2. **Qué datos introduce/consulta:** Nombres, apellidos, documento de identidad, correo electrónico, teléfono, nombre de usuario, contraseña y resolución de captcha (en autorregistro). El personal administrativo también puede buscar pacientes existentes por nombre o documento.


3. **Validaciones:**
* Campos obligatorios completos.
* El documento de identidad no debe estar registrado previamente en el sistema.


* Resolución correcta del captcha aritmético en texto (en autorregistro).




4. **Resultado exitoso:** Se crea la cuenta del paciente o se actualizan sus datos correctamente, quedando habilitado para realizar o recibir reservas de citas.


5. **Resultado ante error:** Se rechaza el registro si hay campos vacíos, si el documento de identidad ya se encuentra registrado o si el captcha es incorrecto, mostrando un mensaje descriptivo sin alterar datos previos.


6. **Información que se actualiza:** Se almacena o modifica el registro del paciente en la base de datos del sistema.

---

## 5. Criterios de Aceptación

### CA-01 — Autorregistro exitoso de paciente

**Dado que** un visitante no registrado se encuentra en la pantalla de registro,
**cuando** completa todos los campos obligatorios (nombres, apellidos, documento de identidad, correo, teléfono, usuario, contraseña) y resuelve correctamente el captcha aritmético,
**entonces** el sistema crea la cuenta con rol de Paciente y muestra un mensaje de éxito.

### CA-02 — Rechazo por documento de identidad duplicado

**Dado que** ya existe un paciente registrado con un determinado documento de identidad,
**cuando** un nuevo usuario intenta registrarse utilizando ese mismo número de documento,
**entonces** el sistema rechaza el registro e indica que el documento ya está en uso.

### CA-03 — Registro asistido por personal administrativo

**Dado que** un miembro del personal administrativo ha iniciado sesión en su panel,
**cuando** ingresa los datos de un nuevo paciente para realizar un registro asistido,
**entonces** la cuenta del paciente queda guardada y disponible inmediatamente para asignarle reservas de citas.

---

## 6. Escenarios Gherkin (BDD)

```gherkin
Feature: Registro y gestión de pacientes en MediCita

  Scenario: Autorregistro exitoso de un nuevo paciente
    Given que el visitante se encuentra en el formulario de registro de pacientes
    When ingresa datos válidos de identificación, contacto y credenciales junto con un captcha correcto
    Then el sistema crea la cuenta de usuario con rol Paciente exitosamente

  Scenario: Intento de registro con documento duplicado
    Given que un paciente con el documento "1234567" ya se encuentra registrado en el sistema
    When otro usuario intenta registrarse utilizando el documento "1234567"
    Then el sistema rechaza el registro y muestra un mensaje de error por duplicidad

  Scenario: Registro asistido por parte del personal administrativo
    Given que el personal administrativo ha iniciado sesión y accede al módulo de pacientes
    When registra los datos completos de un paciente no existente
    Then el paciente queda registrado en el sistema y habilitado para reservas

```