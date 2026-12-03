# HU-002 — Restringir acceso por rol

> **Como** usuario autenticado de MediCita (Paciente, Personal administrativo, Médico, Administrador o Contabilidad),
> **quiero** que el sistema me permita usar solo las funciones y ver solo los datos que corresponden a mi rol,
> **para** que la información personal y clínica esté protegida y cada persona trabaje únicamente con lo que le compete.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-002 |
| Título | Restringir acceso por rol |
| Módulo | Accesos y usuarios |
| Actor principal | Usuario autenticado de cualquier rol; el control lo aplica el sistema **[P]** (FR-002: "Actor: sistema") |
| Prioridad | Alta **[P]** (FR-002) |
| Estimación | 5 Story Points — *Justificación:* es una funcionalidad transversal con 5 roles y varias reglas de visibilidad (incluida la restricción de información clínica); la complejidad está en aplicarla de forma consistente en menús, pantallas y datos, no en una pantalla propia. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-002 · F-01 → O-06 → P-01 · BR-005, BR-006, BR-010 (y BR-007, BR-011, BR-012, BR-013 como reglas de visibilidad relacionadas).

---

## 2. Análisis previo

| Elemento | Detalle | Fuente |
|---|---|---|
| Actor | Los cinco roles: Administrador, Personal administrativo, Médico, Paciente, Contabilidad | [P] |
| Necesidad | Que cada rol acceda solo a lo suyo | [P] |
| Valor | Proteger datos personales y clínicos (O-06) | [P] |
| Funcionalidad | Permitir o denegar funciones y datos según el rol | [P] |
| Módulo | Accesos y usuarios (F-01) | [P] |
| Datos | Rol asignado al usuario (se asigna en la gestión de usuarios) | [P] (FR-003) |
| Un usuario tiene un único rol | El SRS habla de "asigna rol" en singular | [I] |
| Resultado del control | Acceso o denegación | [P] |
| Comportamiento visible al denegar (mensaje, pantalla destino) | No definido | [PEND] |
| Registro (bitácora) de accesos denegados | No definido | [PEND] |
| Si Contabilidad ve nombres de pacientes en listados | El SRS solo exige que no haya información clínica (BR-013) | [PEND] |

---

## 3. Precondiciones

- El usuario tiene una sesión iniciada (HU-001).
- El usuario tiene un rol asignado (HU-003).

---

## 4. Reglas de negocio

### RN-01 — Acceso según rol (BR-010)
El acceso a funciones y datos depende del rol del usuario.

### RN-02 — Gestión reservada al Administrador (BR-005)
Solo el Administrador gestiona usuarios, médicos, especialidades, horarios y centros.

### RN-03 — Alcance del Personal administrativo (BR-006)
El Personal administrativo solo registra pacientes y asiste en la reserva y gestión de citas; no accede a información clínica.

### RN-04 — Información clínica restringida (BR-011)
La información clínica solo puede ser vista por el médico que atendió la cita. No la ven el paciente, otros médicos ni otros roles, incluido el Administrador.

### RN-05 — Registro clínico solo del médico asignado (BR-007)
Solo el médico asignado a una cita registra su información clínica y su estado de atención.

### RN-06 — Reportes restringidos (BR-012 y BR-013)
Solo el Administrador y Contabilidad consultan y exportan reportes. Los reportes y listados para Contabilidad incluyen solo cifras y listados sin información clínica.

### RN-07 — Datos propios del paciente
El paciente ve únicamente sus propias citas y su propio historial (FR-015, FR-020).

---

## 5. Descripción funcional

1. **Qué hace:** tras iniciar sesión, el sistema muestra al usuario solo las opciones de su rol y deniega el acceso a cualquier función o dato fuera de él, incluso si intenta entrar escribiendo la dirección directamente **[I]**.
2. **Datos que consulta:** el rol del usuario autenticado. No hay datos que el usuario introduzca.
3. **Matriz de acceso por rol** (derivada de los FR y BR del SRS):

| Función | Paciente | Personal adm. | Médico | Administrador | Contabilidad |
|---|:---:|:---:|:---:|:---:|:---:|
| Gestionar usuarios, centros, especialidades, médicos y horarios (FR-003, 006 a 009) | ✗ | ✗ | ✗ | ✓ | ✗ |
| Registrar/editar pacientes (FR-005) | ✗ | ✓ | ✗ | ✗ | ✗ |
| Actualizar sus propios datos (FR-004) | ✓ | ✗ | ✗ | ✗ | ✗ |
| Consultar disponibilidad (FR-010) | ✓ | ✓ | ✗ | ✗ | ✗ |
| Reservar cita (FR-011) / asistida (FR-012) | ✓ propia | ✓ asistida | ✗ | ✗ | ✗ |
| Cancelar / reprogramar cita (FR-013, 014) | ✓ propia | ✓ en nombre del paciente | ✗ | ✗ | ✗ |
| Consultar mis citas (FR-015) | ✓ propias | ✗ | ✗ | ✗ | ✗ |
| Buscar y consultar citas (FR-016) | ✗ | ✓ | ✗ | ✓ | ✗ |
| Consultar agenda propia (FR-017) | ✗ | ✗ | ✓ | ✗ | ✗ |
| Registrar atención / marcar inasistencia (FR-018, 019) | ✗ | ✗ | ✓ citas propias | ✗ | ✗ |
| Historial de citas (FR-020) | ✓ propio | ✗ | ✓ sus pacientes | ✓ todos | ✗ |
| Ver información clínica (BR-011) | ✗ | ✗ | ✓ solo de citas que atendió | ✗ | ✗ |
| Reportes y exportación (FR-021 a 023) | ✗ | ✗ | ✗ | ✓ | ✓ sin datos clínicos |

   *La matriz solo recoge lo que el SRS establece; si una celda no figura como permitida en un FR, se interpreta como denegada* **[I]**. *Las funciones de HU posteriores deben respetarla.*

4. **Validaciones:** en cada solicitud, el sistema verifica que haya sesión y que el rol del usuario tenga permiso sobre la función y sobre los datos solicitados.
5. **Resultado exitoso:** el usuario accede a lo permitido para su rol.
6. **Resultado ante error:** el sistema deniega el acceso y no muestra ni modifica datos. *El mensaje y la pantalla destino están pendientes de definición.*
7. **Información que se actualiza:** ninguna. Es un control de acceso, no modifica datos.

---

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-001 Iniciar y cerrar sesión | Sin sesión autenticada no se puede determinar el rol. |
| HU-003 Gestionar usuarios | Es donde el Administrador asigna el rol que este control utiliza. |
| HU-005 a HU-023 (consumidoras) | Cada una debe aplicar la matriz de la sección 5; esta HU define el criterio común. |

---

## 7. Criterios de aceptación

### CA-01 — Paciente sin acceso a gestión de médicos
**Dado que** un paciente está autenticado
**Cuando** intenta abrir la gestión de médicos
**Entonces** el sistema deniega el acceso.

### CA-02 — Menú según rol
**Dado que** un usuario inicia sesión
**Cuando** se muestra su menú
**Entonces** solo aparecen las opciones permitidas para su rol según la matriz de acceso.

### CA-03 — Acceso directo por dirección
**Dado que** un usuario autenticado conoce la dirección de una función que no es de su rol
**Cuando** intenta abrirla directamente
**Entonces** el sistema deniega el acceso, igual que si hubiera usado el menú.

### CA-04 — Gestión reservada al Administrador
**Dado que** un usuario de rol Personal administrativo, Médico, Paciente o Contabilidad está autenticado
**Cuando** intenta gestionar usuarios, centros, especialidades, médicos u horarios
**Entonces** el sistema deniega el acceso; solo el Administrador puede hacerlo.

### CA-05 — Personal administrativo sin información clínica
**Dado que** un usuario de Personal administrativo está autenticado
**Cuando** intenta ver el diagnóstico, receta, indicaciones o exámenes de una cita
**Entonces** el sistema deniega el acceso y no muestra información clínica.

### CA-06 — Administrador sin información clínica
**Dado que** el Administrador está autenticado
**Cuando** intenta ver la información clínica de una cita
**Entonces** el sistema deniega el acceso, aunque tenga acceso al resto del sistema.

### CA-07 — Paciente sin información clínica
**Dado que** un paciente está autenticado
**Cuando** consulta su historial de citas
**Entonces** ve fecha, centro, médico, especialidad y estado, pero no la información clínica.

### CA-08 — Médico solo accede a la información clínica de sus citas
**Dado que** un médico está autenticado
**Cuando** intenta ver o registrar información clínica de una cita atendida o asignada a otro médico
**Entonces** el sistema deniega el acceso.

### CA-09 — Paciente solo ve sus propios datos
**Dado que** un paciente está autenticado
**Cuando** consulta sus citas
**Entonces** ve únicamente las suyas y no las de otros pacientes.

### CA-10 — Reportes solo para Administrador y Contabilidad
**Dado que** un usuario con rol distinto de Administrador o Contabilidad está autenticado
**Cuando** intenta abrir o exportar un reporte
**Entonces** el sistema deniega el acceso.

### CA-11 — Contabilidad sin datos clínicos
**Dado que** un usuario de Contabilidad genera un reporte
**Cuando** se muestra el resultado
**Entonces** contiene solo cifras y listados sin información clínica.

### CA-12 — Sin sesión
**Dado que** una persona no ha iniciado sesión
**Cuando** intenta abrir cualquier función protegida
**Entonces** el sistema no la muestra y la dirige al inicio de sesión.

---

## 8. Caso exitoso

**Escenario:** el Personal administrativo trabaja dentro de su alcance.

| Paso | Detalle |
|---|---|
| Entrada | Una persona con rol Personal administrativo inicia sesión y abre la búsqueda de citas. |
| Validación | El sistema verifica la sesión y que el rol tiene permiso sobre "Buscar y consultar citas". |
| Procesamiento | Se muestra el menú de su rol (registrar pacientes, reservar de forma asistida, cancelar, reprogramar, buscar citas). |
| Resultado | Ve el listado de citas sin información clínica. Si intenta abrir la gestión de médicos, el sistema se lo deniega. |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Rol sin permiso sobre la función | Abrir la función desde el menú o por dirección | Acceso denegado | Ningún dato; la función no se ejecuta |
| E-02 | Intento de ver información clínica fuera de BR-011 | Consultar una cita | Acceso denegado a la información clínica | Información clínica y estado de la cita |
| E-03 | Médico intenta registrar atención de cita ajena | Guardar atención | Operación rechazada | Cita, estado e información clínica de la cita |
| E-04 | Paciente intenta ver citas de otro paciente | Consultar o modificar cita ajena | Acceso denegado | Citas del otro paciente |
| E-05 | Sin sesión o sesión cerrada | Abrir función protegida | Redirección al inicio de sesión | Ningún dato |

---

## 10. Integridad / No modificación

Si el acceso es denegado:

- No se ejecuta la función solicitada ni parcialmente.
- No se muestran datos fuera del alcance del rol (ni en pantalla, ni en listados, ni en exportaciones).
- No se modifican citas, estados, información clínica, usuarios ni catálogos.
- La sesión del usuario no se cierra ni se altera por intentar una acción no permitida **[I]**.

---

## 11. Gherkin / BDD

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

## 12. Información pendiente de definición

| Tema | Estado |
|---|---|
| Mensaje y pantalla mostrados al denegar el acceso | Pendiente de definición |
| Registro (bitácora) de intentos de acceso denegados | Pendiente de definición |
| Si los listados de Contabilidad incluyen nombres de pacientes (el SRS solo exige que no haya información clínica) | Pendiente de definición |
| Si el Médico puede consultar disponibilidad u otros catálogos en modo lectura (el SRS no lo indica) | Pendiente de definición |
| Si un usuario puede tener más de un rol (se asume uno solo) | Pendiente de confirmación |
