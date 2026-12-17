# SRS/PRD — MediCita: Sistema de Gestión de Citas Médicas

**Versión:** v1.6 — **ESTADO: VALIDADO** (v1.3: mejoras de la sección 3.8; v1.4: motivo opcional en RF-11; v1.5: feriados de Bolivia, sección 3.9; v1.6: el paciente ya no reprograma, RF-14) **Estado del proceso:** VALIDADO (revisado y confirmado por el estudiante) **Base:** Levantamiento_Inicial_Informacion.md + respuestas del estudiante **Estructura:** adaptación práctica compatible con buenas prácticas de ISO/IEC/IEEE 29148 (no reproduce la norma).

**Leyenda de fuentes:** **\[P\]** proporcionada · **\[I\]** inferida · **\[PR\]** propuesta del agente, aceptada por el estudiante en la revisión · **\[PEND\]** pendiente de definición.

**Historial de versiones:** v0.1 levantamiento inicial · v0.2 información complementaria · v0.3 primera generación · v0.4 correcciones y validación · **v1.0 versión final validada** · v1.1 motor de base de datos cambiado de MySQL a PostgreSQL (CON-04, 2.5, 5.3, 6.2 y apéndice F), en línea con `database/schema.sql` y el backend (hallazgo BDD H-18) · **v1.2 prioridad MoSCoW (Alta → Must, Media → Should) e identificadores RF-xx / RNF-xx (antes FR-0xx / NFR-0xx), por la revisión del segundo parcial** · **v1.3 mejoras sugeridas en la revisión: RF-26 recordatorio de cita, RF-27 lista de espera, RF-28 indicador de inasistencias y agenda del día en RF-17 (sección 3.8)** · **v1.4 el paciente reserva sin indicar el motivo de la consulta (RF-11); en la reserva asistida es opcional** · **v1.5 feriados de Bolivia: RF-29 y BR-014 (sección 3.9)** · **v1.6 solo el Personal administrativo reprograma citas; el paciente únicamente cancela (RF-14)**.

---

# 1. INTRODUCCIÓN

## 1.1 Propósito

Este documento especifica los requisitos de **MediCita**, una aplicación web para gestionar citas médicas entre pacientes, médicos y personal administrativo en dos centros médicos. Sirve como base para las etapas posteriores de diseño, desarrollo y pruebas. **\[P\]**

## 1.2 Alcance

### Problema (IDs para trazabilidad)

| ID | Problema | Fuente |
| --- | --- | --- |
| P-01 | Las citas se gestionan por llamada, WhatsApp, presencialmente o en registros manuales, sin centralización; hay pérdida o duplicación de información. | \[P\] |
| P-02 | Existen conflictos de horario y citas duplicadas. | \[P\] |
| P-03 | El paciente tiene dificultad para conocer la disponibilidad y para cancelar o reprogramar citas. | \[P\] |
| P-04 | El personal administrativo sufre sobrecarga y alto consumo de tiempo al agendar. | \[P\] |
| P-05 | No hay información organizada para seguimiento (reportes e historial). | \[P\] |

### Objetivos

El levantamiento no declaraba objetivos explícitos; se derivaron de la sección "Solución propuesta" y de tus respuestas, y fueron **confirmados por el estudiante**.

| ID | Objetivo | Resuelve | Fuente |
| --- | --- | --- | --- |
| O-01 | Centralizar en un solo sistema la información de pacientes, médicos, especialidades, horarios y citas. | P-01, P-05 | \[P\] confirmado |
| O-02 | Evitar conflictos de horario y que no existan citas duplicadas. | P-02 | \[P\] (respuesta 12) |
| O-03 | Permitir que un paciente obtenga una cita en un máximo de 5 minutos. | P-03, P-04 | \[P\] (respuesta 12) |
| O-04 | Mantener organizadas las agendas de los médicos y permitir su consulta. | P-02, P-03 | \[P\] confirmado |
| O-05 | Ofrecer reportes e historial de citas para el seguimiento de la atención. | P-05 | \[P\] |
| O-06 | Proteger los datos personales y clínicos mediante control de acceso por rol. | P-01 | \[P\] (restricciones) |

### El sistema cubre (versión 1)

1. Autenticación con captcha para pacientes, control de acceso por roles y restablecimiento de contraseña por correo. **\[P\]**
2. Gestión de usuarios, pacientes, médicos, especialidades y horarios de atención. **\[P\]**
3. Gestión de los dos centros médicos; el paciente elige el centro. **\[P\]**
4. Reserva de citas por el paciente y asistida por el personal administrativo. **\[P\]**
5. Cancelación y reprogramación de citas. **\[P\]** (el paciente puede cancelar hasta 2 horas antes de la cita; solo el personal administrativo reprograma, v1.6) **\[P\]**
6. Consulta de citas y agenda de los médicos. **\[P\]**
7. Registro de información clínica y del estado de la cita por el médico. **\[P\]**
8. Historial de citas consultable durante 1 año y conservado en archivo hasta completar 10 años. **\[P\]**
9. Reportes de citas por estado, médico y especialidad, y de pacientes que solicitaron atención por día, semana y mes. **\[P\]**

### El sistema NO cubre (versión 1)

- Notificaciones por SMS, WhatsApp o dentro de la aplicación (respuesta 4). **\[P\]** Desde la v1.3 el correo se usa para restablecer la contraseña, para el recordatorio de cita del día anterior (RF-26) y para el aviso de la lista de espera (RF-27).
- Integraciones con sistemas o APIs externos (salvo el servicio de correo) e importación de datos. **\[P\]**
- Consulta desde el sistema de registros archivados (más de 1 año). **\[I\]**
- Aplicaciones móviles nativas. **\[I\]**
- Entrega de la historia clínica al paciente: la solicita al área legal del centro, fuera del sistema. **\[P\]**
- Facturación o pagos: no mencionados en el levantamiento. **\[I\]**

## 1.3 Audiencia y uso del documento

| Audiencia | Uso |
| --- | --- |
| Estudiante / responsable del proyecto | Revisar, corregir y aprobar los requisitos |
| Analistas | Refinar requisitos, historias de usuario y casos de uso |
| Desarrolladores | Implementar el sistema |
| Testers | Derivar casos de prueba de los criterios de aceptación |
| Usuarios y centros médicos | Validar que el sistema cubre sus necesidades |

## 1.4 Referencias

- ISO/IEC/IEEE 29148 (referencia metodológica de estructura).
- ISO/IEC 25010 (modelo de calidad del software).
- Levantamiento_Inicial_Informacion.md (documento del estudiante).
- AGENT_PRD.md (instrucciones del agente).
- Normativa boliviana vigente sobre protección de datos personales y confidencialidad de la información de salud (referencia general): **PENDIENTE DE VALIDACIÓN LEGAL.**

## 1.5 Definiciones, acrónimos y abreviaciones

| Término | Definición |
| --- | --- |
| Cita | Reserva de un horario específico entre un paciente y un médico en un centro médico. |
| Centro médico | Sede física donde se atiende. El sistema gestiona dos. |
| Horario de atención | Días y horas en que un médico atiende en un centro. |
| Franja (slot) | Intervalo reservable dentro de un horario de atención. **\[PR\]** |
| Cita duplicada | Dos citas activas para el mismo médico, fecha y hora, o dos citas activas del mismo paciente en un mismo día. **\[PR\]** |
| Información clínica | Datos de la atención médica registrados por el médico. Diagnóstico, receta, indicaciones, exámenes solicitados e indicador de próxima visita para resultados. **\[P\]** |
| usuario_interno / usuario_paciente | Categorías de usuario: interno (Administrador, Personal administrativo, Médico, Contabilidad) y paciente. |
| Personal administrativo | Usuario que ayuda a pacientes a generar citas y a registrarlos. |
| SRS/PRD | Especificación de requisitos de software / documento de requisitos del producto. |
| RF / RNF / BR | Requisito funcional / no funcional / regla de negocio. |

## 1.6 Descripción general del documento

La sección 2 describe el contexto del producto. La 3 detalla los requisitos funcionales. La 4 trata los atributos de calidad. La 5 define las interfaces. La 6 reúne otros requisitos (legal, datos, localización). La 7 define la verificación. Los apéndices incluyen el glosario, los casos de uso, la matriz de trazabilidad y los riesgos.

---

# 2. DESCRIPCIÓN GENERAL

## 2.1 Perspectiva del sistema/producto

MediCita es un **sistema independiente y nuevo**: no reemplaza ni se integra con otros sistemas, salvo un servicio de correo saliente, y no hay base de datos previa que migrar. **\[P\]** Se accede por navegador a través de Internet y usa una base de datos propia. Da servicio a **dos centros médicos**. **\[P\]**

```
Paciente ──┐
Personal admin. ──┤
Médico ──┼──► [ Navegador ] ──► [ MediCita (web) ] ──► [ Base de datos ]
Administrador ──┘
(Única integración: correo saliente para restablecer contraseña)
```

## 2.2 Funciones principales

| ID | Función | Actores | Fuente |
| --- | --- | --- | --- |
| F-01 | Autenticación, control de acceso y restablecimiento de contraseña | Todos | \[P\] |
| F-02 | Gestión de usuarios | Administrador | \[P\] |
| F-03 | Registro y gestión de pacientes (autoservicio y asistido) | Paciente, Personal adm. | \[P\] |
| F-04 | Gestión de centros médicos | Administrador | \[I\] |
| F-05 | Gestión de especialidades | Administrador | \[P\] |
| F-06 | Gestión de médicos | Administrador | \[P\] |
| F-07 | Gestión de horarios de atención | Administrador | \[P\] |
| F-08 | Reserva de citas (directa y asistida) | Paciente, Personal adm. | \[P\] |
| F-09 | Cancelación y reprogramación de citas | Paciente (solo cancelar), Personal adm. | \[P\]; reglas \[P\]/\[PR\] |
| F-10 | Consulta de citas y agenda | Paciente, Médico, Personal adm. | \[P\] |
| F-11 | Registro de información clínica y estado de la cita | Médico | \[P\] |
| F-12 | Historial de citas | Paciente, Médico, Admin. | \[P\] |
| F-13 | Reportes de citas y solicitudes de atención | Administrador, Contabilidad | \[P\] |

## 2.3 Características de los usuarios

| Rol | Responsabilidad | Nivel de conocimiento | Interacción |
| --- | --- | --- | --- |
| Administrador | Acceso a todo el sistema excepto la información clínica; gestiona médicos, especialidades, horarios y usuarios \[P\] | Básico \[P\] | Escritorio y web |
| Personal administrativo | Ayuda a los pacientes a generar citas; registra pacientes \[P\] | Básico \[P\] | Uso frecuente, atención presencial o telefónica \[I\] |
| Médico | Consulta su agenda; registra información clínica y estado de la cita \[P\] | Básico \[P\] | Uso diario durante la atención \[I\] |
| Paciente | Se registra, reserva y consulta sus citas \[P\] | Variable, sin conocimiento técnico asumido \[I\] | Uso ocasional, desde computadora, tablet o móvil \[P\] |
| Contabilidad | Consulta y exporta reportes \[P\] | Básico \[P\] | Uso periódico, solo reportes \[I\] |
| Sistema externo | Actor del levantamiento para notificaciones; **fuera de alcance en v1** \[P\] | N/A | N/A |

## 2.4 Restricciones, supuestos y dependencias

### Restricciones

| ID | Restricción | Fuente |
| --- | --- | --- |
| CON-01 | Tiempo de desarrollo limitado: se priorizan funciones principales | \[P\] |
| CON-02 | Presupuesto limitado: herramientas gratuitas o de bajo costo | \[P\] |
| CON-03 | Personal limitado y equipos convencionales | \[P\] |
| CON-04 | Tecnología propuesta: PHP, Laravel, PostgreSQL, Apache (modificable) | \[P\] (motor actualizado a PostgreSQL en v1.1) |
| CON-05 | Navegadores soportados: Chrome y Edge | \[P\] (respuesta 14) |
| CON-06 | Idioma: español de Bolivia | \[P\] (respuesta 13) |
| CON-07 | Cumplimiento de normas del centro médico y de privacidad en Bolivia (**pendiente de validación legal**) | \[P\] |
| CON-08 | Retención: los datos de citas e información clínica son consultables 1 año; luego se archivan y se conservan 10 años desde la fecha de la cita | \[P\] (PD-08, PD-21) |
| CON-09 | Un paciente puede tener **una sola cita por día**, en cualquier especialidad | \[P\] (respuesta 8) |

### Supuestos

| ID | Supuesto | Fuente |
| --- | --- | --- |
| A-01 | 10 usuarios internos (Administrador, Personal administrativo, Médicos, Contabilidad); pacientes sin límite; 30 citas por día en total | \[P\] confirmado |
| A-02 | Zona horaria única: America/La_Paz (UTC-4) | \[I\] |
| A-03 | Los dos centros comparten una única instalación y base de datos | \[I\], confirmar |
| A-04 | "Máximo 5 minutos" se mide desde que el paciente autenticado inicia la reserva hasta recibir la confirmación en pantalla | \[PR\] |
| A-05 | Tras 1 año los registros salen de las consultas normales; el archivo se cuenta 10 años desde la fecha de la cita; el tratamiento posterior (eliminación o anonimización) y el acceso al archivo quedan fuera de la v1. Los reportes cubren datos del último año | \[I\], confirmar |

### Dependencias

- Conexión a Internet de usuarios y servidor. **\[I\]**
- Disponibilidad de los datos de médicos, especialidades y horarios por parte de los centros. **\[I\]**
- Navegadores Chrome o Edge actualizados. **\[P\]**

## 2.5 Entorno operativo

| Elemento | Descripción |
| --- | --- |
| Hardware cliente | Computadora, tablet o teléfono con conexión a Internet \[P\] |
| Navegador | Chrome y Edge, versiones recientes \[P/PR\]; uso móvil con Chrome o Edge móvil **\[PR\]** |
| Servidor | Apache + PHP (Laravel) \[PR, tecnología propuesta\] |
| Base de datos | PostgreSQL 16 o superior \[P\] (v1.1) |
| Infraestructura | Equipos convencionales; hosting: ver 6.2 |
| Red | Internet; comunicación segura HTTPS \[PR\] |

---

# 3. REQUERIMIENTOS FUNCIONALES

**Convenciones.** Prioridad según MoSCoW: **Must** (imprescindible para la v1), **Should** (importante, pero la v1 funciona sin él), **Could** (deseable si hay tiempo) y **Won't** (fuera de la v1); el resumen está en la sección 3.7. Verificación: Prueba (P), Demostración (D), Inspección (I). Trazabilidad: Función → Objetivo → Problema. Estados de la cita **\[PR, aceptados en tu respuesta 7\]**: Confirmada, Atendida, Cancelada, No asistió, Reprogramada. Cada requisito lista Actor, Precondición, Entradas, Procesamiento, Salidas, Reglas relacionadas, Prioridad, Aceptación, Verificación y Trazabilidad.

## 3.0 Reglas de negocio

| ID | Regla | Fuente |
| --- | --- | --- |
| BR-001 | Un paciente no puede tener más de una cita activa (Confirmada) por día, en cualquier especialidad y centro. | \[P\] |
| BR-002 | No puede existir más de una cita activa para el mismo médico, fecha y hora. | \[P\] |
| BR-003 | Una cita solo puede cancelarse o reprogramarse hasta 2 horas antes de su hora programada. | \[P\] |
| BR-004 | Cada médico pertenece a un único centro médico. | \[P\] |
| BR-005 | Solo el Administrador gestiona usuarios, médicos, especialidades, horarios y centros. | \[P\] |
| BR-006 | El Personal administrativo solo registra pacientes y asiste en la reserva y gestión de citas; no accede a información clínica. | \[P\] / restricción clínica \[PR\] |
| BR-007 | Solo el médico asignado a una cita registra su información clínica y su estado de atención. | \[P\] |
| BR-008 | Citas e información clínica se conservan 1 año consultables y luego 10 años archivados desde la fecha de la cita. Usuarios y catálogos se desactivan, no se eliminan. | \[P\] |
| BR-009 | No se pueden reservar citas en fechas u horas pasadas ni fuera del horario de atención del médico. | \[I\] |
| BR-010 | El acceso a funciones y datos depende del rol del usuario. | \[P\] |
| BR-011 | La información clínica solo puede ser vista por el médico que atendió la cita; no la ven el paciente, otros médicos ni otros roles, incluido el Administrador. | \[P\] |
| BR-012 | Los reportes solo los consultan y exportan el Administrador y Contabilidad. | \[P\] |
| BR-013 | Los reportes y listados para Contabilidad incluyen solo cifras y listados sin información clínica. | \[P\] |
| BR-014 | En un feriado de Bolivia (nacional, departamental del centro o decretado) no se reservan ni reprograman citas, para ningún rol: el centro está cerrado. | \[P\] (v1.5) |

## 3.1 Acceso y usuarios (F-01, F-02)

**RF-01 — Iniciar y cerrar sesión.** Actor: todos · Prioridad: Must · Verif.: P · Traz.: F-01 → O-06 → P-01

- **Pre:** usuario activo. **Entradas:** nombre de usuario y contraseña; captcha si es paciente. **Proceso:** valida credenciales y abre sesión según el rol. **Salidas:** acceso a las funciones del rol. **BR:** BR-010.
- **Aceptación:** DADO un usuario activo, CUANDO ingresa credenciales correctas, ENTONCES accede a su panel; CUANDO son incorrectas, ENTONCES se rechaza el acceso sin revelar cuál dato falló; CUANDO un paciente no resuelve el captcha, ENTONCES no se procesa el inicio de sesión.

**RF-02 — Restringir acceso por rol.** Actor: sistema · Prioridad: Must · Verif.: P · Traz.: F-01 → O-06 → P-01

- **Pre:** sesión iniciada. **Proceso:** permite solo las funciones del rol (Administrador, Personal administrativo, Médico, Contabilidad, Paciente). **Salidas:** acceso o denegación. **BR:** BR-005, 006, 010.
- **Aceptación:** DADO un paciente autenticado, CUANDO intenta abrir la gestión de médicos, ENTONCES el sistema deniega el acceso.

**RF-03 — Gestionar usuarios.** Actor: Administrador · Prioridad: Must · Verif.: P · Traz.: F-02 → O-06 → P-01

- **Pre:** sesión de Administrador. **Entradas:** nombres, apellidos, correo, teléfono, usuario, contraseña, rol. **Proceso:** crea, edita, asigna rol y activa o desactiva usuarios (sin eliminar). **Salidas:** usuario guardado. **BR:** BR-005, 008.
- **Aceptación:** DADO un usuario existente, CUANDO el Administrador lo desactiva, ENTONCES no puede iniciar sesión y sus registros se conservan.

**RF-24 — Restablecer contraseña por correo.** Actor: todos los usuarios (extensión a usuarios internos **\[PR\]**) · Prioridad: Should · Verif.: P · Traz.: F-01 → O-06 → P-01

- **Pre:** usuario activo con correo registrado. **Entradas:** correo. **Proceso:** envía un enlace de un solo uso y con vencimiento; permite definir una nueva contraseña. **Salidas:** contraseña actualizada. **BR:** BR-010.
- **Aceptación:** DADO un usuario con correo registrado, CUANDO solicita restablecer, ENTONCES recibe un enlace y puede fijar una nueva contraseña; DADO un enlace usado o vencido, ENTONCES se rechaza.

## 3.2 Pacientes (F-03)

**RF-04 — Autorregistro y actualización de datos del paciente.** Actor: Paciente · Prioridad: Must · Verif.: P · Traz.: F-03 → O-01, O-03 → P-01, P-04

- **Entradas:** nombres, apellidos, documento de identidad **\[PR\]**, correo, teléfono, usuario, contraseña y captcha. **Proceso:** valida campos obligatorios, crea cuenta con rol Paciente y permite editar sus datos. **Salidas:** cuenta creada.
- **Aceptación:** DADO un visitante, CUANDO completa los datos obligatorios, ENTONCES se crea su cuenta de paciente; CUANDO el documento ya existe, ENTONCES se rechaza el registro.

**RF-05 — Registrar y editar pacientes (asistido).** Actor: Personal administrativo · Prioridad: Must · Verif.: P · Traz.: F-03 → O-01, O-03 → P-01, P-04

- **Entradas y proceso:** igual que RF-04, a nombre del paciente; permite búsqueda por nombre o documento. **BR:** BR-006, 008.
- **Aceptación:** DADO un paciente sin cuenta, CUANDO el personal lo registra, ENTONCES queda disponible para reservar citas.

## 3.3 Catálogos y disponibilidad (F-04 a F-07)

**RF-06 — Gestionar centros médicos.** Actor: Administrador · Prioridad: Must · Verif.: P · Traz.: F-04 → O-01 → P-01

- **Entradas:** nombre, dirección y teléfono del centro **\[PR\]**. **Proceso:** crear, editar, activar y desactivar. **BR:** BR-005, 008.
- **Aceptación:** DADO el Administrador, CUANDO registra un centro, ENTONCES aparece como opción para el paciente.

**RF-07 — Gestionar especialidades.** Actor: Administrador · Prioridad: Must · Verif.: P · Traz.: F-05 → O-01 → P-01

- **Entradas:** nombre y descripción. **Proceso:** crear, editar, activar y desactivar. **BR:** BR-005, 008.
- **Aceptación:** DADO el Administrador, CUANDO desactiva una especialidad, ENTONCES no se ofrece para nuevas reservas y las citas previas se conservan.

**RF-08 — Gestionar médicos.** Actor: Administrador · Prioridad: Must · Verif.: P · Traz.: F-06 → O-01, O-04 → P-01, P-03

- **Entradas:** datos personales y de contacto, especialidad, centro médico y usuario asociado. **Proceso:** asigna cada médico a un único centro. **BR:** BR-004, 005, 008.
- **Aceptación:** DADO un médico registrado, CUANDO se intenta asignarlo a un segundo centro, ENTONCES el sistema lo impide.

**RF-09 — Gestionar horarios de atención.** Actor: Administrador · Prioridad: Must · Verif.: P · Traz.: F-07 → O-02, O-04 → P-02, P-03

- **Entradas:** médico, días, hora de inicio y fin, duración de cada franja (por defecto 30 minutos, configurable por el Administrador) **\[P\] confirmado**. **Proceso:** genera franjas reservables; impide solapar horarios del mismo médico. **BR:** BR-005, 009.
- **Aceptación:** DADO un horario ya definido, CUANDO se registra otro que se solapa para el mismo médico, ENTONCES se rechaza.

**RF-10 — Consultar disponibilidad.** Actor: Paciente, Personal administrativo · Prioridad: Must · Verif.: P · Traz.: F-07, F-08 → O-03 → P-03

- **Entradas:** centro, especialidad, médico y fecha. **Proceso:** lista solo franjas libres futuras. **Salidas:** franjas disponibles. **BR:** BR-002, 009.
- **Aceptación:** DADO una franja ya reservada, CUANDO se consulta la disponibilidad, ENTONCES no aparece como libre.

## 3.4 Citas (F-08 a F-10)

**RF-11 — Reservar cita.** Actor: Paciente · Prioridad: Must · Verif.: P · Traz.: F-08 → O-02, O-03 → P-02, P-03, P-04

- **Pre:** paciente autenticado. **Entradas:** centro, especialidad, médico, fecha y franja; el paciente no indica el motivo de la consulta (cambio v1.4). **Proceso:** valida BR-001, 002 y 009 y registra la cita en estado Confirmada, bloqueando la franja. **Salidas:** confirmación en pantalla con centro, médico, especialidad, fecha y hora. **BR:** BR-001, 002, 009.
- **Aceptación:** DADO un paciente sin cita ese día, CUANDO elige una franja libre y confirma, ENTONCES la cita queda Confirmada en máximo 5 minutos desde el inicio del proceso. DADO un paciente con cita ese día, CUANDO intenta reservar otra, ENTONCES se rechaza. DADO dos pacientes que reservan la misma franja, ENTONCES solo uno la obtiene.

**RF-12 — Reservar cita asistida.** Actor: Personal administrativo · Prioridad: Must · Verif.: P · Traz.: F-08 → O-02, O-03 → P-02, P-04

- **Pre:** paciente registrado. **Entradas y proceso:** igual que RF-11, seleccionando al paciente. **BR:** BR-001, 002, 006, 009.
- **Aceptación:** DADO un paciente registrado, CUANDO el personal reserva por él una franja libre, ENTONCES la cita queda Confirmada a nombre del paciente.

**RF-13 — Cancelar cita.** Actor: Paciente; Personal administrativo en su nombre **\[PR\]** · Prioridad: Must · Verif.: P · Traz.: F-09 → O-04 → P-03

- **Entradas:** cita Confirmada. **Proceso:** cambia el estado a Cancelada y libera la franja. **BR:** BR-003, 008.
- **Aceptación:** DADO una cita a más de 2 horas, CUANDO se cancela, ENTONCES pasa a Cancelada y la franja queda libre. DADO una cita a menos de 2 horas, ENTONCES se rechaza la cancelación.

**RF-14 — Reprogramar cita.** Actor: Personal administrativo, en nombre del paciente **\[P\]** (v1.6) · Prioridad: Must · Verif.: P · Traz.: F-09 → O-04 → P-03

- **Proceso \[PR\]:** elige una nueva franja libre; la cita original pasa a Reprogramada y se crea una nueva Confirmada vinculada. La operación es atómica: la cita original no cuenta para BR-001 al validar la nueva. **BR:** BR-001, 002, 003, 009.
- **Aceptación:** DADO una cita a más de 2 horas, CUANDO se reprograma a una franja libre, ENTONCES la original queda Reprogramada y la nueva Confirmada. DADO un paciente con sesión iniciada, CUANDO intenta reprogramar una cita, propia o ajena, ENTONCES el sistema deniega el acceso.

**RF-15 — Consultar mis citas.** Actor: Paciente · Prioridad: Must · Verif.: P · Traz.: F-10 → O-04 → P-03

- **Salidas:** citas del paciente con fecha, hora, centro, médico, especialidad y estado. **BR:** BR-010.
- **Aceptación:** DADO un paciente, CUANDO consulta sus citas, ENTONCES ve solo las suyas.

**RF-16 — Buscar y consultar citas.** Actor: Personal administrativo, Administrador · Prioridad: Should · Verif.: P · Traz.: F-10 → O-04 → P-04

- **Entradas:** filtros por paciente, médico, centro, fecha y estado. **BR:** BR-006, 010.
- **Aceptación:** DADO un filtro por fecha y centro, CUANDO se consulta, ENTONCES se listan solo las citas que cumplen el filtro.

## 3.5 Atención médica e historial (F-10 a F-12)

**RF-17 — Consultar agenda del médico.** Actor: Médico · Prioridad: Must · Verif.: P · Traz.: F-10 → O-04 → P-02, P-03

- **Salidas:** citas del médico por fecha, con paciente, hora, motivo y estado. **BR:** BR-007, 010.
- **Aceptación:** DADO un médico, CUANDO abre su agenda de un día, ENTONCES ve solo sus citas de ese día.

**RF-18 — Registrar atención médica.** Actor: Médico · Prioridad: Must · Verif.: P · Traz.: F-11 → O-05 → P-05

- **Pre:** cita Confirmada propia. **Entradas:** diagnóstico, receta, indicaciones, exámenes solicitados e indicador de próxima visita para resultados (sí/no) **\[P\]**. **Proceso:** guarda la información y cambia el estado a Atendida; las correcciones conservan el registro previo **\[PR\]**. **BR:** BR-007, 008, 011.
- **Aceptación:** DADO una cita propia Confirmada, CUANDO el médico guarda la atención, ENTONCES la cita pasa a Atendida con la información clínica asociada. DADO una cita de otro médico, ENTONCES no puede registrarla.

**RF-19 — Marcar inasistencia.** Actor: Médico · Prioridad: Should · Verif.: P · Traz.: F-11 → O-05 → P-05

- **Proceso:** cambia una cita propia Confirmada a No asistió. **BR:** BR-007.
- **Aceptación:** DADO una cita propia Confirmada, CUANDO el médico la marca como No asistió, ENTONCES el estado se actualiza y queda en el historial.

**RF-20 — Consultar historial de citas.** Actor: Paciente (propio), Médico (sus pacientes), Administrador (todos) · Prioridad: Should · Verif.: P · Traz.: F-12 → O-05 → P-05

- **Salidas:** citas pasadas con estado. La información clínica solo la ve el médico que atendió la cita (BR-011); el paciente consulta fecha, centro, médico, especialidad y estado. **BR:** BR-008, 010, 011.
- **Aceptación:** DADO un historial con citas de más de 1 año, CUANDO se consulta, ENTONCES solo se muestran las del último año.

**RF-25 — Archivar registros vencidos.** Actor: sistema · Prioridad: Should · Verif.: P · Traz.: F-12 → O-05 → P-05

- **Pre:** existen citas con más de 1 año. **Proceso:** traslada citas e información clínica con más de 1 año a archivo, conservándolas 10 años desde la fecha de la cita; no se eliminan antes. **Salidas:** registros archivados fuera de consultas y reportes. **BR:** BR-008.
- **Aceptación:** DADO una cita de hace 13 meses, CUANDO se ejecuta el archivado, ENTONCES deja de aparecer en historial y reportes y permanece en archivo.

## 3.6 Reportes (F-13)

**RF-21 — Reporte de citas.** Actor: Administrador, Contabilidad **\[P\]** · Prioridad: Should · Verif.: P · Traz.: F-13 → O-05 → P-05

- **Entradas:** rango de fechas, centro, médico, especialidad y estado. **BR:** BR-012, 013. **Salidas:** cantidad y listado (sin datos clínicos, BR-013) de citas programadas, atendidas, canceladas, no asistidas y pendientes.
- **Aceptación:** DADO un rango de fechas, CUANDO se genera el reporte, ENTONCES las cantidades coinciden con las citas registradas.

**RF-22 — Reporte de pacientes atendidos.** Actor: Administrador, Contabilidad **\[P\]** · Prioridad: Should · Verif.: P · Traz.: F-13 → O-05 → P-05

- **Entradas:** día, semana o mes. **BR:** BR-012, 013. **Salidas:** cantidad de pacientes atendidos (cita en estado Atendida) en el período, por centro y en total. Criterio de fecha: fecha de atención **\[P\]**.
- **Aceptación:** DADO un día con 12 citas Atendidas de 11 pacientes distintos, CUANDO se genera el reporte diario, ENTONCES muestra 11 pacientes.

**RF-23 — Exportar reportes.** Actor: Administrador, Contabilidad · Prioridad: Should · Verif.: D · Traz.: F-13 → O-05 → P-05

- **Proceso:** exporta el reporte mostrado. **BR:** BR-012. Formatos: PDF y Excel **\[P\]**.
- **Aceptación:** DADO un reporte generado, CUANDO se exporta, ENTONCES el archivo contiene los mismos datos que la pantalla.

**Totales:** 25 requisitos funcionales (RF-01 a RF-25) y 13 reglas de negocio (BR-001 a BR-013).

## 3.8 Mejoras v1.3 (revisión del segundo parcial)

La revisión del segundo parcial sugirió cuatro mejoras opcionales. Se incorporaron como requisitos **Could**: no eran necesarias para aceptar la v1, pero se implementaron porque atacan problemas del levantamiento (P-03 y P-05) con poco costo. **\[PR\]**

**RF-26 — Recordatorio de cita.** Actor: sistema · Prioridad: Could · Verif.: P · Traz.: F-09 → O-04 → P-03

- **Proceso:** cada día a las 18:00 se envía un correo a cada paciente con una cita Confirmada para el día siguiente, con la fecha, la hora, el médico, la especialidad y el centro, y la indicación de que puede cancelar hasta 2 horas antes. Cada cita recibe un solo recordatorio. Los pacientes sin correo se omiten. No incluye información clínica. **BR:** BR-003, BR-011.
- **Aceptación:** DADO una cita Confirmada para mañana de un paciente con correo, CUANDO se ejecuta el envío diario, ENTONCES el paciente recibe un recordatorio y, si el envío se repite, no recibe otro.

**RF-27 — Lista de espera.** Actor: Paciente; sistema · Prioridad: Could · Verif.: P · Traz.: F-08, F-09 → O-03 → P-03

- **Proceso:** si un médico no tiene franjas libres en una fecha futura en la que atiende, el paciente puede anotarse en la lista de espera de ese médico y esa fecha. Cuando una cita Confirmada de ese médico y esa fecha se cancela o se reprograma, se avisa por correo a todos los inscritos, en orden de inscripción. La franja **no se reserva automáticamente**: es de quien la reserve primero, con las reglas de siempre. Al reservar con ese médico ese día, la inscripción se cierra. El paciente puede retirarse de la lista. **BR:** BR-001, BR-002, BR-008, BR-010.
- **Aceptación:** DADO un paciente en la lista de espera de un médico y una fecha, CUANDO otra cita de ese médico y esa fecha se cancela, ENTONCES el paciente recibe un aviso por correo y puede reservar la franja liberada.

**RF-28 — Indicador de inasistencias.** Actor: Administrador, Contabilidad · Prioridad: Could · Verif.: P · Traz.: F-13 → O-05 → P-05

- **Proceso:** para un rango de fechas y, opcionalmente, un centro, muestra entre las citas cerradas (Atendidas + No asistió) cuántas fueron inasistencias y su porcentaje, por especialidad y por médico, ordenado de mayor a menor tasa. Las citas Confirmadas, Canceladas o Reprogramadas no cuentan. Sin información clínica. **BR:** BR-012, BR-013.
- **Aceptación:** DADO 3 citas atendidas y 1 no asistida de un médico en el rango, CUANDO se genera el indicador, ENTONCES la tasa de ese médico es 25 %.

**Mejora de RF-17 — Agenda del día.** La agenda del médico muestra además un resumen del día (por atender, atendidas, no asistió, canceladas o reprogramadas), destaca al siguiente paciente por atender y, si el día mostrado es hoy, se actualiza sola cada minuto. Los botones «Atendido» (abre el registro de la atención, RF-18) y «No asistió» (RF-19) siguen en cada cita que ya comenzó. Prioridad: Could.

## 3.9 Feriados de Bolivia (v1.5)

**RF-29 — Feriados de Bolivia.** Actor: sistema; Administrador (cambios decretados) · Prioridad: Must · Verif.: P · Traz.: F-07, F-08, F-09 → O-02, O-04 → P-02

- **Proceso:** el sistema calcula los feriados nacionales del DS 2750 (1 de enero, 22 de enero, lunes y martes de Carnaval, Viernes Santo, 1 de mayo, Corpus Christi, 21 de junio, 6 de agosto, 2 de noviembre y 25 de diciembre; los móviles, a partir del domingo de Pascua), los traslada al lunes si caen en domingo (DS 5483; salvo Carnaval, Viernes Santo y Corpus Christi) y suma la efeméride del departamento de los centros (La Paz: 16 de julio). El Administrador registra los cambios que decreta el Gobierno cada año (feriados adicionales o traslados); no se eliminan, se desactivan. En un feriado no hay franjas disponibles y se rechazan la reserva, la reserva asistida, la reprogramación y la inscripción en la lista de espera. **BR:** BR-008, BR-012, BR-014.
- **Aceptación:** DADO que el 26/03/2027 es Viernes Santo, CUANDO un paciente o el Personal administrativo intenta reservar ese día, ENTONCES el sistema lo rechaza indicando el feriado y el calendario muestra la fecha deshabilitada.

## 3.7 Priorización MoSCoW

La prioridad Alta del SRS original pasa a **Must** y la Media a **Should**. Los requisitos no funcionales no tenían prioridad: se asignó **Must** a los que protegen datos o sostienen las reglas críticas (seguridad, unicidad de citas, respaldo, idioma y navegadores) y **Should** a los de calidad que no bloquean la entrega. **\[PR\]**

| Categoría | Requisitos funcionales | Requisitos no funcionales |
| --- | --- | --- |
| **Must** (18 RF, 10 RNF) | RF-01 Iniciar y cerrar sesión<br>RF-02 Restringir acceso por rol<br>RF-03 Gestionar usuarios<br>RF-04 Autorregistro y actualización de datos del paciente<br>RF-05 Registrar y editar pacientes (asistido)<br>RF-06 Gestionar centros médicos<br>RF-07 Gestionar especialidades<br>RF-08 Gestionar médicos<br>RF-09 Gestionar horarios de atención<br>RF-10 Consultar disponibilidad<br>RF-11 Reservar cita<br>RF-12 Reservar cita asistida<br>RF-13 Cancelar cita<br>RF-14 Reprogramar cita<br>RF-15 Consultar mis citas<br>RF-17 Consultar agenda del médico<br>RF-18 Registrar atención médica<br>RF-29 Feriados de Bolivia (v1.5) | RNF-01 Reserva en máximo 5 minutos<br>RNF-03 Contraseñas con hash<br>RNF-04 HTTPS<br>RNF-05 Captcha en el login del paciente<br>RNF-06 Enlace de restablecimiento de un solo uso<br>RNF-08 Sin citas duplicadas bajo concurrencia<br>RNF-09 Respaldo diario<br>RNF-10 Interfaz en español (Bolivia)<br>RNF-11 Chrome y Edge<br>RNF-14 Captcha accesible |
| **Should** (8 RF, 4 RNF) | RF-16 Buscar y consultar citas<br>RF-19 Marcar inasistencia<br>RF-20 Consultar historial de citas<br>RF-21 Reporte de citas<br>RF-22 Reporte de pacientes atendidos<br>RF-23 Exportar reportes<br>RF-24 Restablecer contraseña por correo<br>RF-25 Archivar registros vencidos | RNF-02 Respuesta en máximo 3 segundos<br>RNF-07 Registro de cambios en información clínica<br>RNF-12 Diseño adaptable<br>RNF-13 Disponibilidad 99 % mensual |
| **Could** (3 RF, implementados en v1.3) | RF-26 Recordatorio de cita<br>RF-27 Lista de espera<br>RF-28 Indicador de inasistencias<br>Mejora de RF-17: agenda del día | — |
| **Won't (v1)** | Notificaciones por SMS, WhatsApp o dentro de la aplicación<br>Reserva automática de la franja liberada para la lista de espera<br>Integraciones con sistemas externos (salvo el correo)<br>Consulta del archivo (registros de más de 1 año)<br>Aplicaciones móviles nativas<br>Entrega de la historia clínica al paciente<br>Facturación y pagos | — |

**Criterio de entrega:** la v1 se acepta cuando todos los requisitos **Must** superan sus pruebas (sección 7.2). Los **Should** se incluyen si el plazo lo permite; los **Could** son mejoras opcionales (las de la sección 3.8 ya están implementadas) y los **Won't** se registran para una versión futura.

---

# 4. REQUERIMIENTOS NO FUNCIONALES

Solo se incluyen las categorías relevantes. Mantenibilidad, testabilidad e interoperabilidad no tienen requisitos propios en el levantamiento y no se generaron artificialmente. Los valores marcados **\[PR\]** son propuestas por confirmar.

## 4.1 Rendimiento

| ID | Requisito | Fuente | Verif. | MoSCoW |
| --- | --- | --- | --- | --- |
| RNF-01 | Un paciente con cuenta debe poder completar una reserva (RF-11) en un máximo de 5 minutos, desde que inicia el proceso hasta ver la confirmación. | \[P\] (O-03) | Prueba cronometrada con usuarios | Must |
| RNF-02 | En uso normal, las consultas y operaciones del sistema deben responder en un máximo de 3 segundos. | \[PR\] | Prueba de carga con 30 usuarios simultáneos | Should |

## 4.2 Seguridad

| ID | Requisito | Fuente | Verif. | MoSCoW |
| --- | --- | --- | --- | --- |
| RNF-03 | Las contraseñas se almacenan cifradas con hash; nunca en texto plano. | \[PR\] | Inspección de la base de datos | Must |
| RNF-04 | Toda comunicación entre navegador y servidor usa HTTPS. | \[PR\] | Inspección | Must |
| RNF-05 | El inicio de sesión del paciente exige resolver un captcha. | \[P\] | Prueba | Must |
| RNF-06 | El enlace de restablecimiento de contraseña es de un solo uso y vence en un plazo definido (propuesta: 60 minutos). | \[PR\] | Prueba | Must |
| RNF-07 | Se registra qué usuario crea o modifica información clínica y cuándo. | \[PR\] | Inspección | Should |

## 4.3 Disponibilidad y confiabilidad

| ID | Requisito | Fuente | Verif. | MoSCoW |
| --- | --- | --- | --- | --- |
| RNF-08 | Bajo reservas simultáneas, el sistema no debe generar citas duplicadas; la unicidad la garantiza también la base de datos. | \[P\] (O-02) | Prueba de concurrencia | Must |
| RNF-09 | Se realizan copias de respaldo de la base de datos, dado que los datos se conservan 10 años. Frecuencia: diaria. | \[P\] | Inspección | Must |

**RNF-13 — Disponibilidad.** El sistema debe estar disponible las 24 horas, todos los días, con un objetivo de 99 % mensual (unas 7 horas de indisponibilidad como máximo al mes). Pediste "siempre disponible"; se propone 99 % por ser verificable y realista con hosting de bajo costo. **\[PR\]** Verif.: análisis de monitoreo. Prioridad: Should.

## 4.4 Usabilidad y accesibilidad

| ID | Requisito | Fuente | Verif. | MoSCoW |
| --- | --- | --- | --- | --- |
| RNF-10 | Toda la interfaz está en español (Bolivia). | \[P\] | Inspección | Must |

La facilidad de uso se mide con RNF-01. **RNF-14 — Captcha accesible.** El captcha es una pregunta aritmética sencilla en texto, compatible con lectores de pantalla, con bloqueo temporal tras 5 intentos fallidos seguidos. Aplica al inicio de sesión del paciente y a su registro. **\[P\] confirmado** El código fija la duración del bloqueo en 15 minutos desde el quinto fallo, por usuario e IP en el inicio de sesión y por IP en el registro; falta que el responsable funcional lo confirme (hallazgo BDD H-07). **\[PEND\]** Verif.: prueba. Prioridad: Must.

## 4.5 Portabilidad y compatibilidad

| ID | Requisito | Fuente | Verif. | MoSCoW |
| --- | --- | --- | --- | --- |
| RNF-11 | El sistema funciona en las dos últimas versiones estables de Chrome y Edge. | \[P\] navegadores / \[PR\] versiones | Prueba | Must |
| RNF-12 | La interfaz se adapta a pantallas de computadora, tablet y teléfono. | \[P\] | Demostración en tres tamaños | Should |

---

# 5. REQUERIMIENTOS DE INTERFACES EXTERNAS

## 5.1 Interfaces de usuario

- **Tipo:** aplicación web responsive, en español. **Usuarios:** Administrador, Personal administrativo, Médico, Contabilidad y Paciente, cada uno con las opciones de su rol.
- **Navegación:** menú según rol (RF-02). **Accesibilidad:** ver 4.4.
- No se definen diseños visuales; se diseñarán en una etapa posterior.

## 5.2 Interfaces de hardware

No aplica.

## 5.3 Interfaces de software

| Interfaz | Descripción | Fuente |
| --- | --- | --- |
| Base de datos | PostgreSQL 16+ propia | \[P\] (v1.1) |
| Servicio de correo saliente | Envío del enlace de restablecimiento (RF-24). Propuesta: SMTP del hosting o proveedor con plan gratuito (CON-02) **\[P\] confirmado** | \[P\] |
| Captcha | Implementación local, sin servicio externo | \[P\] |

No hay otras integraciones, APIs ni importación de datos en la v1.

## 5.4 Interfaces de comunicación

- HTTPS entre navegador y servidor (RNF-04). **\[PR\]**
- SMTP con cifrado para el envío de correo. **\[PR\]**
- Requiere conexión a Internet de usuarios y servidor.

---

# 6. OTROS REQUERIMIENTOS

## 6.1 Requisitos legales y regulatorios

**PENDIENTE DE VALIDACIÓN LEGAL.** El sistema trata datos personales y datos de salud en Bolivia. No se citan normas específicas hasta validarlas. La historia clínica pertenece al centro médico; el paciente la solicita al área legal, fuera del sistema **\[P\]**. Punto recomendado a validar con el área legal: los plazos de retención de 1 año y 10 años (CON-08).

## 6.2 Instalación, despliegue y distribución

- Se despliega en servidor con Apache, PHP y PostgreSQL, en equipos convencionales. **\[P/PR\]**
- Hosting: VPS o hosting con Apache, PHP y PostgreSQL, HTTPS con certificado gratuito y respaldo diario (RNF-09). Ambientes: desarrollo local y producción. **\[P\] confirmado**
- Se crea un usuario Administrador inicial al instalar, porque no hay datos previos que importar. **\[PR\]**

## 6.3 Internacionalización y localización

Idioma español (Bolivia). **\[P\]** Zona horaria America/La_Paz, fecha dd/mm/aaaa y hora de 24 horas. **\[PR\]** Moneda: no aplica.

## 6.4 Requisitos de datos

| Entidad | Datos principales | Fuente |
| --- | --- | --- |
| Usuario | nombres, apellidos, correo, teléfono, usuario, contraseña, rol, estado | \[P\] |
| Paciente | datos personales y documento de identidad | \[P\]/\[PR\] |
| Médico | datos personales, especialidad, centro | \[P\] |
| Centro médico, Especialidad | nombre, descripción, estado | \[P\]/\[I\] |
| Horario y franja | médico, días, horas, duración | \[P\] |
| Cita | paciente, médico, centro, especialidad, fecha, hora, motivo, estado | \[P\] |
| Atención clínica | diagnóstico, receta, indicaciones, exámenes, próxima visita (sí/no) | \[P\] |

- **Retención:** 1 año consultable y 10 años archivado desde la fecha de la cita; tratamiento posterior: fuera de la v1 (A-05). **\[P\]**
- **Integridad y consistencia:** RNF-08. **Archivado:** RF-25. **Respaldo:** RNF-09.

**Totales acumulados:** 25 RF, 13 BR, 14 RNF.

---

# 7. VERIFICACIÓN Y VALIDACIÓN

## 7.1 Métodos de verificación

| Método | Se aplica a |
| --- | --- |
| Prueba funcional | RF-01 a RF-22, RF-24 y RF-25; reglas BR-001 a BR-013 |
| Prueba de concurrencia | RNF-08 (reservas simultáneas) |
| Prueba de carga | RNF-02 (30 usuarios simultáneos) |
| Prueba cronometrada con usuarios | RNF-01 (reserva en máximo 5 minutos) |
| Demostración | RF-23, RNF-12 |
| Inspección | RNF-03, 04, 07, 09, 10 |
| Análisis (monitoreo) | RNF-13 |

El método de cada requisito figura en su ficha (secciones 3 y 4).

## 7.2 Criterios de aceptación

Cada requisito funcional incluye criterios DADO/CUANDO/ENTONCES en la sección 3. Criterio global propuesto **\[PR\]**: la v1 se acepta cuando todos los RF de prioridad Must superan sus pruebas y se cumplen RNF-01 y RNF-08.

---

# 8. APÉNDICES

## A. Glosario

Ver sección 1.5.

## B. Casos de uso y escenarios

| ID | Caso de uso | Flujo principal | Flujos alternos |
| --- | --- | --- | --- |
| CU-01 | Reservar cita (Paciente) | Inicia sesión con captcha → elige centro, especialidad, médico, fecha y franja → confirma → ve la confirmación | Ya tiene cita ese día: se rechaza (BR-001). Franja tomada por otro: se pide elegir otra |
| CU-02 | Reserva asistida (Personal adm.) | Busca o registra al paciente → elige franja → confirma | Paciente con cita ese día: se rechaza |
| CU-03 | Cancelar o reprogramar | Selecciona la cita → cancela (paciente o personal), o elige nueva franja (solo personal) | Faltan menos de 2 horas: se rechaza (BR-003) |
| CU-04 | Atender paciente (Médico) | Abre su agenda → selecciona la cita → registra información clínica → cita Atendida | Paciente ausente: marca No asistió |
| CU-05 | Configurar agenda (Administrador) | Registra centros, especialidades, médicos y horarios | Horario solapado: se rechaza |
| CU-06 | Consultar reportes (Administrador, Contabilidad) | Elige filtros → ve resultados → exporta a PDF o Excel | Sin datos: reporte vacío |
| CU-07 | Restablecer contraseña | Solicita con su correo → recibe enlace → define nueva contraseña | Enlace vencido o usado: se rechaza |

## C. Matriz de trazabilidad

| ID Problema | Objetivo | Funcionalidad | Requisitos | Criterio de aceptación (resumen) | Verificación |
| --- | --- | --- | --- | --- | --- |
| P-01 | O-06 | F-01 Acceso | RF-01, 02, 24; RNF-03 a 06 | Solo accede con credenciales y captcha; acceso denegado fuera del rol | Prueba, inspección |
| P-01 | O-06 | F-02 Usuarios | RF-03; BR-005, 008 | Desactivar conserva los registros | Prueba |
| P-01, P-04 | O-01, O-03 | F-03 Pacientes | RF-04, 05 | Cuenta creada; documento repetido rechazado | Prueba |
| P-01 | O-01 | F-04, F-05, F-06 Centros, especialidades, médicos | RF-06, 07, 08; BR-004 | Médico asignado a un solo centro | Prueba |
| P-02, P-03 | O-02, O-04 | F-07 Horarios | RF-09, 10; BR-009 | Horarios sin solapes; solo franjas libres | Prueba |
| P-02, P-03, P-04 | O-02, O-03 | F-08 Reserva | RF-11, 12; BR-001, 002; RNF-01, 08 | Una cita por día; sin duplicados; reserva en 5 minutos | Prueba, concurrencia, cronometrada |
| P-03 | O-04 | F-09 Cancelar y reprogramar | RF-13, 14; BR-003 | Permitido hasta 2 horas antes | Prueba |
| P-03, P-04 | O-04 | F-10 Consulta y agenda | RF-15, 16, 17 | Cada rol ve solo lo suyo | Prueba |
| P-05 | O-05 | F-11 Atención | RF-18, 19; BR-007, 011; RNF-07 | Solo el médico asignado registra y ve la información clínica | Prueba, inspección |
| P-05 | O-05 | F-12 Historial | RF-20, 25; BR-008 | Último año visible; anteriores archivadas | Prueba |
| P-05 | O-05 | F-13 Reportes | RF-21, 22, 23; BR-012, 013 | Cifras coinciden con las citas; sin datos clínicos | Prueba, demostración |
| P-01 a P-05 | O-01 a O-06 | Transversal | RNF-02, 09, 10, 11, 12, 13, 14 | Según ficha de cada requisito | Carga, inspección, demostración |

## D. Diagramas y material de apoyo

Estados de la cita **\[PR\]**:

```mermaid
stateDiagram-v2
    [*] --> Confirmada: reserva
    Confirmada --> Cancelada: cancelar (hasta 2 h antes)
    Confirmada --> Reprogramada: reprogramar, solo personal (hasta 2 h antes)
    Confirmada --> Atendida: médico registra atención
    Confirmada --> NoAsistio: médico marca inasistencia
```

## E. Riesgos

| ID | Riesgo | Probabilidad | Impacto | Mitigación |
| --- | --- | --- | --- | --- |
| R-01 | Exposición de datos personales o clínicos | Media | Alto | Roles, hash de contraseñas, HTTPS, registro de cambios (RNF-03, 04, 07) |
| R-02 | Los plazos de retención (1 año y 10 años) no cumplen la normativa | Media | Alto | Validar los plazos con el área legal antes del despliegue |
| R-03 | Tiempo y personal limitados impiden el alcance completo | Alta | Medio | Implementar primero los RF de prioridad Must |
| R-04 | Reservas simultáneas generan citas duplicadas | Baja | Alto | Restricción única en la base de datos y pruebas de concurrencia (RNF-08) |
| R-05 | El servicio de correo gratuito falla o tiene límites | Media | Medio | Usar el SMTP del hosting o un proveedor con plan gratuito y probar el envío |
| R-06 | Reglas multi-centro mal entendidas generan retrabajo | Media | Medio | Confirmar BR-004 y el número de médicos por centro |
| R-07 | Pérdida de datos por falta de respaldo | Baja | Alto | Respaldo diario (RNF-09) |
| R-08 | Captcha local poco accesible o fácil de evadir | Media | Bajo | Captcha accesible (RNF-14) |

## F. Informe de viabilidad

**VIABILIDAD GENERAL — resultado: VIABLE CON RESTRICCIONES**

| Dimensión | Evaluación |
| --- | --- |
| Funcional | Los requisitos responden a los cinco problemas (ver matriz) |
| Técnica | PHP, Laravel, PostgreSQL y Apache cubren roles, formularios, validaciones y reportes |
| Temporal | Razonable si se prioriza; 25 RF con equipo y tiempo limitados es el mayor riesgo (R-03) |
| Infraestructura | Suficiente: equipos convencionales y hosting propuesto (6.2) |
| Integración | Solo correo saliente; técnicamente simple, proveedor propuesto |
| Seguridad | Alcanzable con las medidas de la sección 4.2 |

**Restricciones:** validación legal pendiente (R-02), hosting y correo propuestos, por confirmar. **Recomendaciones:** validar la parte legal primero; implementar en dos etapas, primero acceso, catálogos y reserva de citas, luego atención, historial y reportes.

## G. Informe de validación automática (v1.0)

| Criterio | Resultado | Detalle |
| --- | --- | --- |
| Completitud | Cumple con observaciones | Sin pendientes que bloqueen; recomendada la validación legal de plazos (6.1) y la confirmación de A-05 |
| Consistencia | Cumple tras correcciones | Corregido: RF-02 omitía el rol Contabilidad, RF-04 no incluía captcha, RF-14 sin atomicidad frente a BR-001, y RF-21 a 23 no citaban BR-012 y BR-013 |
| Claridad | Cumple | Sin términos ambiguos en RF ni RNF; "organizadas" (P-05, O-04) se concreta en RF-09, 10 y 17 |
| Verificabilidad | Cumple | 25 RF con criterios DADO/CUANDO/ENTONCES; 14 RNF con método. Valores propuestos por confirmar: RNF-02, 06, 13 y 14. "Siempre disponible" se reformuló como 99 % mensual |
| Trazabilidad | Cumple | Los 25 RF figuran en la matriz; se cubren 5 problemas, 6 objetivos y 13 funciones |
| No duplicidad | Cumple con solapes tolerados | CON-09 repite BR-001 (prevalece BR-001); RF-01 y RNF-05 mencionan el captcha (comportamiento y exigencia) |
| Factibilidad | Viable con restricciones | Ver apéndice F |

**Resultado de generación:** 13 funcionalidades, 25 requisitos funcionales, 13 reglas de negocio, 14 requisitos no funcionales, 7 casos de uso y 8 riesgos.

---

# ANEXO — Información pendiente y supuestos por confirmar

| ID | Tema | Estado |
| --- | --- | --- |
| PD-08 | Retención: decidida (1 año consultable, 10 años archivado). Se recomienda que el área legal valide los plazos antes del despliegue | **Decidido**; validación legal recomendada |
| A-05 | Interpretación de retención: plazo de 10 años contado desde la fecha de la cita; qué ocurre al vencer (eliminar o anonimizar); quién y cómo accede al archivo; reportes solo sobre el último año | **Por confirmar** (no bloquea la v1) |
| PD-07, 09, 13, 16, 19 | Franjas de 30 minutos, hosting y SMTP, captcha aritmético, respaldo diario, disponibilidad 99 % | **Confirmados** |
| PD-05, 14, 18, 20, 21 | Médico solo consulta agenda, próxima visita como indicador, roles con categorías, nivel de conocimiento básico, archivo de 10 años | **Confirmados** |