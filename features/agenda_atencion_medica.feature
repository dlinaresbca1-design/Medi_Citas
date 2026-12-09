# language: es
# Fuentes: HU-017 (CA-01..CA-12), HU-018 (CA-01..CA-12), HU-019 (CA-01..CA-10)
# SRS: FR-017, FR-018, FR-019, BR-007, BR-008, BR-011, NFR-007; apéndice D (diagrama de estados)
# database/schema.sql: atenciones (cita_id UNIQUE, user_id), atencion_versiones (version, user_id)
# Roles: control_acceso_roles.feature (HU-017 CA-10, HU-018 CA-12, HU-019 CA-09/CA-10)
# Información clínica para otros roles (HU-017 CA-08, HU-018 CA-09): control_acceso_roles.feature (BDD-ACC-002-05)
# Archivadas (HU-017 CA-09): archivar_registros.feature; tiempo (HU-017 CA-12): transversal/rendimiento.feature
# Campos clínicos obligatorios: pendiente (HALLAZGOS H-09)

@modulo-atencion-historial @HU-017 @HU-018 @HU-019 @FR-017 @FR-018 @FR-019
Característica: Agenda del médico, atención médica e inasistencia
  Como médico
  Quiero consultar mi agenda y registrar la atención o la inasistencia de mis citas
  Para contar con información organizada para el seguimiento

  Antecedentes:
    Dado que la fecha y hora actual del sistema es "22/03/2027 12:00" en la zona "America/La_Paz"
    Y el médico "Luis Paz" tiene estas citas el "22/03/2027":
      | hora  | paciente    | motivo            | estado       |
      | 10:00 | Pedro Luna  | Dolor de garganta | Confirmada   |
      | 08:00 | Ana Rojas   | Control anual     | Confirmada   |
      | 09:00 | Carlos Mena | Fiebre            | Cancelada    |
      | 08:30 | Rosa Quispe | Vacunas           | Atendida     |
      | 09:30 | Juan Mamani | Revisión          | No asistió   |
      | 11:00 | Eva Torrez  | Control           | Reprogramada |
    Y la médica "Sara Vela" tiene una cita "Confirmada" con "Lucía Cruz" el "22/03/2027" a las "08:00"
    Y el médico "Luis Paz" inició sesión

  Regla: El médico consulta solo su agenda, ordenada por hora (FR-017, BR-007)

    @BDD-ATH-017-01 @HU-017 @CA-017-01 @CA-017-02 @CA-017-03 @CA-017-04 @positivo @prioridad-alta
    Escenario: Consultar la agenda de un día
      Cuando abre su agenda del "22/03/2027"
      Entonces ve sus 6 citas ordenadas por hora desde "08:00" hasta "11:00"
      Y cada cita muestra paciente, hora, motivo y estado
      Y no ve la cita de "Lucía Cruz" con "Sara Vela"

    @BDD-ATH-017-02 @HU-017 @CA-017-05 @negativo @prioridad-media
    Escenario: Día sin citas
      Cuando abre su agenda del "23/03/2027"
      Entonces el sistema informa que no tiene citas

    @BDD-ATH-017-03 @HU-017 @CA-017-06 @HU-018 @CA-018-11 @HU-019 @CA-019-02 @cambio-estado @prioridad-alta
    Esquema del escenario: La agenda refleja los cambios
      Dado que <cambio>
      Cuando abre su agenda del "<fecha>"
      Entonces la cita de las "<hora>" aparece con estado "<estado>"

      Ejemplos:
        | cambio                                                                   | fecha      | hora  | estado      |
        | registró la atención de la cita de las "08:00" del "22/03/2027"          | 22/03/2027 | 08:00 | Atendida    |
        | marcó como No asistió la cita de las "10:00" del "22/03/2027"            | 22/03/2027 | 10:00 | No asistió  |
        | "Carlos Mena" reservó con "Luis Paz" el "29/03/2027" a las "09:00"       | 29/03/2027 | 09:00 | Confirmada  |
        | "Carlos Mena" canceló su cita con "Luis Paz" del "29/03/2027" a las "09:00" | 29/03/2027 | 09:00 | Cancelada   |

    @BDD-ATH-017-04 @HU-017 @CA-017-07 @positivo @prioridad-media
    Escenario: Desde una cita Confirmada propia se registra atención o inasistencia
      Cuando selecciona en su agenda la cita "Confirmada" de las "08:00"
      Entonces puede iniciar el registro de la atención
      Y puede marcar la inasistencia

    @BDD-ATH-017-05 @HU-017 @CA-017-11 @negativo @prioridad-media
    Escenario: Usuario Médico sin médico asociado
      Dado que el usuario "nmedico" con rol "Médico" no está asociado a ningún médico
      Y "nmedico" inició sesión
      Cuando intenta abrir su agenda
      Entonces el sistema informa que no hay una agenda asociada
      Y no se muestran citas de nadie

  Regla: Registrar la atención guarda la información clínica y pasa la cita a Atendida (FR-018, BR-007)

    @BDD-ATH-018-01 @HU-018 @CA-018-01 @CA-018-02 @CA-018-08 @CA-018-10 @NFR-007 @positivo @prioridad-alta
    Escenario: Registrar la atención de una cita propia
      Cuando registra la atención de la cita de "Ana Rojas" de las "08:00" con:
        | diagnóstico               | Faringitis aguda          |
        | receta                    | Amoxicilina 500 mg        |
        | indicaciones              | Reposo 3 días             |
        | exámenes solicitados      | Hemograma                 |
        | requiere próxima visita   | sí                        |
      Entonces la cita pasa a estado "Atendida"
      Y la información clínica guardada contiene esos cinco datos
      Y se registra que el usuario "Luis Paz" la creó y la fecha y hora de creación
      Y "Luis Paz" puede ver la información clínica que registró

    @BDD-ATH-018-02 @HU-018 @CA-018-03 @BR-007 @permisos @prioridad-alta
    Escenario: No se registra la atención de la cita de otro médico
      Cuando intenta registrar la atención de la cita de "Lucía Cruz" con "Sara Vela"
      Entonces el sistema deniega la operación
      Y la cita de "Lucía Cruz" sigue en estado "Confirmada"

    @BDD-ATH-018-03 @HU-018 @CA-018-04 @HU-019 @CA-019-08 @negativo @prioridad-alta
    Esquema del escenario: No se registra una atención nueva en una cita no Confirmada
      Cuando intenta registrar una atención nueva en la cita de las "<hora>"
      Entonces el sistema no lo permite
      Y la cita sigue en estado "<estado>"

      Ejemplos:
        | hora  | estado       |
        | 09:00 | Cancelada    |
        | 09:30 | No asistió   |
        | 11:00 | Reprogramada |
        | 08:30 | Atendida     |

    @BDD-ATH-018-04 @HU-018 @CA-018-05 @negativo @prioridad-alta @pendiente-validacion
    Escenario: Falta un campo clínico obligatorio
      Cuando intenta guardar la atención de la cita de las "08:00" sin diagnóstico
      Entonces el sistema indica los campos faltantes
      Y no se guarda la atención
      Y la cita sigue en estado "Confirmada"

    @BDD-ATH-018-05 @HU-018 @CA-018-06 @CA-018-07 @CA-018-08 @NFR-007 @integridad @prioridad-alta
    Escenario: La corrección conserva el registro previo
      Dado que la cita de "Rosa Quispe" de las "08:30" tiene registrado el diagnóstico "Resfrío común"
      Cuando "Luis Paz" corrige el diagnóstico a "Rinitis alérgica" y guarda
      Entonces la información clínica vigente tiene el diagnóstico "Rinitis alérgica"
      Y se conserva una versión anterior con el diagnóstico "Resfrío común"
      Y se registra que "Luis Paz" hizo la corrección y cuándo
      Y la cita sigue en estado "Atendida"

  Regla: Marcar inasistencia cambia una cita Confirmada propia a No asistió (FR-019)

    @BDD-ATH-019-01 @HU-019 @CA-019-01 @CA-019-05 @CA-019-06 @cambio-estado @prioridad-media
    Escenario: Marcar inasistencia
      Cuando marca como No asistió la cita de "Pedro Luna" de las "10:00"
      Entonces la cita pasa a estado "No asistió"
      Y no se crea ni se solicita información clínica para esa cita
      Y la cita sigue apareciendo en el historial con estado "No asistió"

    @BDD-ATH-019-02 @HU-019 @CA-019-03 @BR-007 @permisos @prioridad-media
    Escenario: No se marca la inasistencia en la cita de otro médico
      Cuando intenta marcar como No asistió la cita de "Lucía Cruz" con "Sara Vela"
      Entonces el sistema deniega la operación
      Y la cita de "Lucía Cruz" sigue en estado "Confirmada"

    @BDD-ATH-019-03 @HU-019 @CA-019-04 @negativo @prioridad-media
    Esquema del escenario: Solo una cita Confirmada puede pasar a No asistió
      Cuando intenta marcar como No asistió la cita de las "<hora>"
      Entonces el sistema no lo permite
      Y la cita sigue en estado "<estado>"

      Ejemplos:
        | hora  | estado       |
        | 08:30 | Atendida     |
        | 09:00 | Cancelada    |
        | 11:00 | Reprogramada |
        | 09:30 | No asistió   |
