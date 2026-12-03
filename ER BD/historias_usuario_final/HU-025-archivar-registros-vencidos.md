# HU-025 — Archivar registros vencidos

> **Como** sistema MediCita,
> **quiero** trasladar automáticamente a un archivo las citas y su información clínica con más de 1 año, conservándolas hasta completar 10 años desde la fecha de la cita,
> **para** que las consultas y los reportes se mantengan ordenados y enfocados en el último año, sin perder ningún registro antes del plazo de conservación.

**Leyenda de fuentes:** **[P]** dato proporcionado en el SRS/PRD · **[PR]** propuesta aceptada en el SRS · **[I]** inferencia razonable · **[PEND]** pendiente de definición.

---

## 1. Identificación

| Campo | Valor |
|---|---|
| ID | HU-025 |
| Título | Archivar registros vencidos |
| Módulo | Atención médica e historial |
| Actor principal | Sistema **[P]** (FR-025: "Actor: sistema") |
| Prioridad | Media **[P]** (FR-025) |
| Estimación | 5 Story Points — *Justificación:* proceso automático sobre datos sensibles que debe mover registros sin perderlos ni duplicarlos, mantener la coherencia entre citas e información clínica, excluirlos de todas las consultas y reportes, y recuperarse de fallos a medias. **[I]** |
| Dependencias | Ver sección 6 |
| Estado | Pendiente |

**Trazabilidad:** FR-025 · F-12 → O-05 → P-05 · BR-008 · CON-08 · A-05 · NFR-009 (respaldo) · R-02 (validación legal de los plazos) · SRS 6.4 (retención).

---

## 2. Análisis previo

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
| Los pacientes no se archivan; solo sus citas e información clínica | FR-025 solo menciona citas e información clínica | [I] |
| Las correcciones de la información clínica (versiones previas) y el registro de quién modificó y cuándo se archivan junto con la atención | Son parte de la información clínica | [I] (FR-018, NFR-007) |
| El archivo conserva la información íntegra y los vínculos entre cita, paciente, médico y atención | Condición para que no se pierdan registros | [I] |
| Los respaldos de la base de datos son diarios | Sí | [PR] (NFR-009) |
| El plazo de 1 año se cuenta desde la fecha de la cita | "Más de 1 año" respecto de la fecha de la cita | [I] (BR-008) |
| El archivado es una operación interna, sin pantalla para usuarios | Actor sistema | [I] |
| Los plazos de 1 y 10 años requieren validación legal | Sí | [P] (SRS 6.1, R-02) |
| Con qué frecuencia se ejecuta el archivado (diaria, semanal, mensual) | No definido | [PEND] |
| Cómo se archiva técnicamente (tabla aparte, marca de estado, otra base) | No definido; se resuelve en el diseño | [PEND] |
| Qué ocurre con una cita Confirmada que nunca se marcó y tiene más de 1 año | No definido (mismo vacío que HU-019, HU-020 y HU-021) | [PEND] |
| Si se registra cada ejecución del archivado y quién la supervisa | No definido | [PEND] |
| Si algún rol puede ver o recuperar registros archivados | Fuera de la v1 | [PEND] |

---

## 3. Precondiciones

- Existen citas con más de 1 año desde su fecha (HU-011, HU-012).
- El sistema y su base de datos están disponibles para ejecutar el proceso.
- Los respaldos diarios de la base de datos están operativos (NFR-009).

---

## 4. Reglas de negocio

### RN-01 — Plazo de consulta de 1 año (BR-008)
Las citas e información clínica son consultables durante 1 año desde la fecha de la cita.

### RN-02 — Archivo por 10 años (BR-008, CON-08)
Pasado el primer año, las citas y su información clínica se trasladan a archivo y se conservan hasta completar 10 años desde la fecha de la cita. No se eliminan antes.

### RN-03 — Fuera de consultas y reportes
Los registros archivados no aparecen en ninguna consulta ni reporte normal (historial, mis citas, búsqueda de citas, agenda, reportes).

### RN-04 — Archivar no es eliminar
Archivar traslada los registros; no los borra, no los altera ni los anonimiza.

### RN-05 — Integridad de lo archivado
La cita y su información clínica se archivan juntas, con sus vínculos (paciente, médico, centro, especialidad, versiones previas y registro de modificaciones).

### RN-06 — Usuarios y catálogos no se archivan (BR-008)
Usuarios, pacientes y catálogos se desactivan, no se eliminan ni se archivan por este proceso.

### RN-07 — Alcance de la v1 (A-05)
El tratamiento posterior al vencimiento de los 10 años (eliminación o anonimización) y el acceso al archivo quedan fuera de la v1.

---

## 5. Descripción funcional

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

## 6. Dependencias

| Dependencia | Motivo |
|---|---|
| HU-011 Reservar cita y HU-012 Reservar cita asistida | Generan las citas que se archivan con el tiempo. |
| HU-018 Registrar atención médica | Genera la información clínica que se archiva con la cita. |
| HU-013, HU-014, HU-019 | Definen los estados finales de las citas que se archivan. |
| HU-015, HU-016, HU-017, HU-020, HU-021, HU-022 (relacionadas) | Deben excluir los registros archivados de sus resultados. |
| NFR-009 Respaldo diario | Protege los datos mientras se conservan 10 años. |
| Validación legal de los plazos (SRS 6.1, R-02) | Los plazos de 1 y 10 años deben confirmarse antes del despliegue. |

---

## 7. Criterios de aceptación

### CA-01 — Archivado de una cita vencida
**Dado que** existe una cita de hace 13 meses
**Cuando** se ejecuta el archivado
**Entonces** la cita deja de aparecer en el historial y en los reportes y permanece en archivo.

### CA-02 — Se archiva la información clínica junto con la cita
**Dado que** una cita Atendida con más de 1 año tiene información clínica
**Cuando** se ejecuta el archivado
**Entonces** la cita y su información clínica se archivan juntas y mantienen su vínculo.

### CA-03 — Citas dentro del último año no se archivan
**Dado que** existe una cita de hace 11 meses
**Cuando** se ejecuta el archivado
**Entonces** la cita sigue visible y no se archiva.

### CA-04 — Cualquier estado vencido se archiva
**Dado que** hay citas con más de 1 año en estado Atendida, Cancelada, No asistió o Reprogramada
**Cuando** se ejecuta el archivado
**Entonces** todas se archivan.

### CA-05 — Fuera de todas las consultas
**Dado que** una cita fue archivada
**Cuando** se consulta "Mis citas", el historial, la búsqueda de citas, la agenda del médico o un reporte
**Entonces** la cita no aparece en ninguna de esas consultas.

### CA-06 — No se elimina antes de 10 años
**Dado que** una cita fue archivada y no han pasado 10 años desde su fecha
**Cuando** se ejecuta cualquier proceso del sistema
**Entonces** la cita y su información clínica permanecen en archivo sin eliminarse.

### CA-07 — Los datos archivados se conservan íntegros
**Dado que** una cita fue archivada
**Cuando** se compara con su versión anterior al archivado
**Entonces** sus datos (paciente, médico, centro, especialidad, fecha, hora, motivo, estado y registro clínico) son idénticos.

### CA-08 — Sin duplicados
**Dado que** el archivado se ejecuta varias veces
**Cuando** se revisa el archivo
**Entonces** cada cita aparece una sola vez y no queda también en las consultas normales.

### CA-09 — Sin cambios cuando no hay registros vencidos
**Dado que** no existen citas con más de 1 año
**Cuando** se ejecuta el archivado
**Entonces** no se modifica ningún registro.

### CA-10 — Fallo a mitad del proceso
**Dado que** ocurre un fallo mientras se archivan registros
**Cuando** el proceso se interrumpe
**Entonces** ningún registro se pierde ni queda archivado a medias, y el proceso puede reintentarse sin duplicar datos.

### CA-11 — Pacientes, usuarios y catálogos no se archivan
**Dado que** una cita fue archivada
**Cuando** se consultan los pacientes, usuarios y catálogos vinculados a ella
**Entonces** siguen activos en el sistema y no se archivan ni se eliminan.

### CA-12 — Sin acceso de usuarios al archivo en la v1
**Dado que** hay registros archivados
**Cuando** cualquier usuario, incluido el Administrador, intenta consultarlos desde el sistema
**Entonces** no hay una función disponible para hacerlo en la v1.

---

## 8. Caso exitoso

**Escenario:** el sistema archiva las citas que cumplieron un año.

| Paso | Detalle |
|---|---|
| Entrada | El proceso automático se ejecuta en su frecuencia definida. Existe la cita de María Rojas del 05/11/2025, Atendida, con información clínica registrada por el Dr. López. Hoy es 01/12/2026. |
| Validación | El sistema verifica que la cita tiene más de 1 año desde su fecha y que no está archivada. |
| Procesamiento | Traslada la cita y su información clínica a archivo, conservando sus vínculos y su registro de modificaciones, y las retira de las consultas y reportes. |
| Resultado | La cita ya no aparece en "Mis citas" de María, ni en el historial, ni en la agenda del Dr. López ni en los reportes. Permanece en archivo, íntegra, hasta el 05/11/2035. |

---

## 9. Casos de error

| # | Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|---|
| E-01 | Falla técnica durante el archivado | Ejecutar el proceso | Proceso interrumpido y reintentable | Citas e información clínica (no se pierden ni se archivan a medias) |
| E-02 | Una cita no puede archivarse junto con su información clínica | Ejecutar el proceso | Esa cita queda sin archivar y se reintenta | La cita y su información clínica |
| E-03 | El proceso se ejecuta dos veces seguidas | Ejecutar el proceso | La segunda ejecución no duplica ni altera lo archivado | Registros archivados |
| E-04 | No hay citas con más de 1 año | Ejecutar el proceso | Sin cambios | Todos los registros |
| E-05 | Intento de eliminar un registro archivado antes de 10 años | Cualquier operación | Operación no permitida | Registros archivados |

---

## 10. Integridad / No modificación

Si el archivado falla por cualquier motivo:

- Ninguna cita ni información clínica se pierde, se elimina o queda a medias entre las consultas normales y el archivo.
- Cada cita y su información clínica permanecen juntas: no puede quedar una cita archivada con su información clínica visible, ni al revés.
- No se modifican pacientes, usuarios, catálogos ni citas que no hayan vencido.

Cuando el archivado se realiza:

- Los datos archivados son idénticos a los originales.
- Ningún registro se elimina antes de cumplirse 10 años desde la fecha de la cita.
- No se archiva dos veces el mismo registro.

---

## 11. Gherkin / BDD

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

## 12. Información pendiente de definición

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
