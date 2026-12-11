# language: es
# Fuentes: HU-011 (CA-01..CA-13), HU-012 (CA-01..CA-11), HU-013 CA-08, HU-019 CA-07
# SRS: RF-11, RF-12, BR-001, BR-002, BR-006, BR-009, RNF-01, RNF-08
# database/schema.sql: citas (estado 'confirmada' al crear; índice único parcial (paciente_id, fecha)
#   para BR-001; EXCLUDE de solape por médico para BR-002; citas.user_id = quien registra)
# HU-012 CA-10: control_acceso_roles.feature (BDD-ACC-002-05); CA-11: control_acceso_roles.feature

@modulo-citas @HU-011 @HU-012 @RF-11 @RF-12
Característica: Reservar cita (directa y asistida)
  Como paciente o Personal administrativo
  Quiero reservar una cita en una franja libre
  Para obtener atención sin conflictos de horario ni citas duplicadas

  Antecedentes:
    Dado que la fecha y hora actual del sistema es "15/03/2027 08:00" en la zona "America/La_Paz"
    Y el médico activo "Luis Paz" de "Pediatría" en el "Centro Sur" atiende los lunes de "08:00" a "12:00" con franjas de 30 minutos
    Y el médico activo "Raúl Soto" de "Cardiología" en el "Centro Norte" atiende los lunes de "14:00" a "18:00" con franjas de 30 minutos
    Y existen los pacientes registrados "Ana Rojas" y "Pedro Luna"

  Regla: Una reserva válida queda Confirmada y bloquea la franja

    @BDD-CIT-011-01 @HU-011 @CA-011-01 @CA-011-12 @positivo @must
    Escenario: El paciente reserva una cita
      Dado que la paciente "Ana Rojas" inició sesión y no tiene citas el "22/03/2027"
      Cuando reserva con "Luis Paz" el "22/03/2027" a las "09:00" y confirma
      Entonces existe una cita "Confirmada" de "Ana Rojas" con "Luis Paz" el "22/03/2027" a las "09:00"
      Y se muestra la confirmación con centro, médico, especialidad, fecha y hora
      Y la cita está registrada a nombre de "Ana Rojas"

    @BDD-CIT-012-01 @HU-012 @CA-012-01 @BR-006 @positivo @must
    Escenario: El Personal administrativo reserva a nombre de un paciente
      Dado que el usuario con rol "Personal administrativo" inició sesión
      Y "Pedro Luna" no tiene citas el "22/03/2027"
      Cuando el personal selecciona a "Pedro Luna" y reserva con "Luis Paz" el "22/03/2027" a las "10:00" con el motivo "Dolor de garganta"
      Entonces existe una cita "Confirmada" de "Pedro Luna" con "Luis Paz" el "22/03/2027" a las "10:00"
      Y la confirmación muestra paciente, centro, médico, especialidad, fecha y hora
      Y la cita queda a nombre de "Pedro Luna" y no del usuario del personal

    @BDD-CIT-011-02 @HU-011 @CA-011-02 @RNF-01 @no-funcional @rendimiento @must
    Escenario: La reserva se completa en un máximo de 5 minutos
      Dado que la paciente "Ana Rojas" inició sesión
      Cuando inicia la reserva y completa la selección y la confirmación
      Entonces ve la confirmación en pantalla en un máximo de 5 minutos desde que inició

  Regla: Un paciente tiene como máximo una cita Confirmada por día, en cualquier especialidad y centro (BR-001)

    @BDD-CIT-011-03 @HU-011 @CA-011-03 @HU-012 @CA-012-02 @BR-001 @negativo @must
    Esquema del escenario: Segunda cita el mismo día rechazada
      Dado que "Ana Rojas" tiene una cita "Confirmada" con "Luis Paz" el "22/03/2027" a las "08:00"
      Y <actor> inició sesión
      Cuando <actor> intenta reservar para "Ana Rojas" con "Raúl Soto" el "22/03/2027" a las "15:00"
      Entonces el sistema rechaza la reserva
      Y "Ana Rojas" tiene una sola cita "Confirmada" el "22/03/2027"

      Ejemplos:
        | actor                                   |
        | la paciente "Ana Rojas"                 |
        | el usuario con rol "Personal administrativo" |

    @BDD-CIT-011-04 @HU-011 @CA-011-04 @BR-001 @positivo @must
    Escenario: Citas en días distintos permitidas
      Dado que "Ana Rojas" tiene una cita "Confirmada" con "Luis Paz" el "22/03/2027" a las "08:00"
      Y la paciente "Ana Rojas" inició sesión
      Cuando reserva con "Luis Paz" el "29/03/2027" a las "08:00"
      Entonces el sistema acepta la reserva

    @BDD-CIT-011-05 @BR-001 @cambio-estado @must
    Esquema del escenario: Una cita que dejó de estar activa no impide reservar ese día
      Dado que "Ana Rojas" tenía una cita con "Luis Paz" el "22/03/2027" a las "08:00" que ahora está "<estado>"
      Y <actor> inició sesión
      Cuando <actor> reserva para "Ana Rojas" con "Raúl Soto" el "22/03/2027" a las "15:00"
      Entonces el sistema acepta la reserva

      @HU-011 @CA-011-05 @HU-013 @CA-013-08
      Ejemplos: Cita cancelada, reserva del paciente
        | estado     | actor                    |
        | Cancelada  | la paciente "Ana Rojas"  |

      @HU-012 @CA-012-03
      Ejemplos: Cita cancelada, reserva asistida
        | estado     | actor                                        |
        | Cancelada  | el usuario con rol "Personal administrativo" |

      @HU-019 @CA-019-07 @pendiente-validacion
      Ejemplos: Cita marcada como No asistió
        | estado      | actor                    |
        | No asistió  | la paciente "Ana Rojas"  |

  Regla: Una franja tiene como máximo una cita Confirmada, también bajo concurrencia (BR-002, RNF-08)

    @BDD-CIT-011-06 @HU-011 @CA-011-07 @HU-012 @CA-012-04 @BR-002 @negativo @must
    Escenario: La franja fue tomada mientras se completaba la reserva
      Dado que la paciente "Ana Rojas" eligió la franja del "22/03/2027" a las "09:00" con "Luis Paz"
      Y "Pedro Luna" confirma antes una cita en esa misma franja
      Cuando "Ana Rojas" confirma su reserva
      Entonces el sistema rechaza la reserva de "Ana Rojas" sin registrar ninguna cita
      Y le ofrece elegir otra franja

    @BDD-CIT-011-07 @HU-011 @CA-011-06 @CA-011-11 @HU-012 @CA-012-09 @RNF-08 @concurrencia @must
    Esquema del escenario: Reservas simultáneas de la misma franja
      Dado que <solicitantes> intentan reservar con "Luis Paz" el "22/03/2027" a las "11:00"
      Cuando todas las solicitudes se confirman al mismo tiempo
      Entonces existe exactamente una cita "Confirmada" con "Luis Paz" el "22/03/2027" a las "11:00"
      Y las demás solicitudes reciben el aviso de que la franja ya no está disponible
      Y las solicitudes rechazadas no dejan ninguna cita ni bloqueo

      Ejemplos:
        | solicitantes                                               |
        | dos pacientes                                              |
        | diez pacientes                                             |
        | un paciente y el Personal administrativo                   |
        | dos usuarios del Personal administrativo                   |

  Regla: Solo se reserva a futuro, dentro del horario y con catálogos activos (BR-009)

    @BDD-CIT-011-08 @HU-011 @CA-011-08 @HU-012 @CA-012-05 @BR-009 @negativo @limite @must
    Esquema del escenario: Franja pasada o fuera de horario
      Dado que la paciente "Ana Rojas" inició sesión
      Cuando intenta reservar con "Luis Paz" el "<fecha>" a las "<hora>"
      Entonces el sistema rechaza la reserva
      Y no se registra ninguna cita

      Ejemplos:
        | caso                            | fecha       | hora  |
        | fecha pasada                    | 08/03/2027  | 09:00 |
        | después del fin del horario     | 22/03/2027  | 12:00 |
        | día sin horario                 | 23/03/2027  | 09:00 |

    @BDD-CIT-011-09 @HU-011 @CA-011-10 @negativo @must
    Esquema del escenario: Catálogo desactivado antes de confirmar
      Dado que la paciente "Ana Rojas" eligió la franja del "22/03/2027" a las "09:00" con "Luis Paz"
      Y <elemento> se desactiva antes de que confirme
      Cuando "Ana Rojas" confirma su reserva
      Entonces el sistema rechaza la reserva
      Y no se registra ninguna cita

      Ejemplos:
        | elemento                       |
        | el médico "Luis Paz"           |
        | la especialidad "Pediatría"    |
        | el centro "Centro Sur"         |

  Regla: Los datos obligatorios deben estar completos

    @BDD-CIT-011-10 @HU-011 @CA-011-09 @HU-012 @CA-012-06 @CA-012-08 @negativo @must
    Esquema del escenario: Falta un dato obligatorio de la reserva
      Dado que <actor> inició sesión
      Cuando confirma una reserva sin <dato>
      Entonces el sistema indica lo que falta
      Y no se registra ninguna cita

      Ejemplos:
        | actor                                        | dato                     |
        | la paciente "Ana Rojas"                      | elegir una franja        |
        | el usuario con rol "Personal administrativo" | seleccionar un paciente  |
        | el usuario con rol "Personal administrativo" | elegir una franja        |

    @BDD-CIT-012-02 @HU-012 @CA-012-07 @positivo @should
    Escenario: Paciente no registrado durante la reserva asistida
      Dado que el usuario con rol "Personal administrativo" inició sesión
      Y no existe ningún paciente con el documento "5555555"
      Cuando el personal busca por documento "5555555" durante la reserva asistida
      Entonces el sistema permite registrar primero al paciente
      Y luego continuar con la reserva para ese paciente

  Regla: El paciente no indica el motivo de la consulta (HU-011 RN-07)

    @BDD-CIT-011-13 @HU-011 @RF-11 @CA-011-13 @positivo @must
    Escenario: El paciente reserva sin escribir un motivo
      Dado que la paciente "Ana Rojas" inició sesión y no tiene citas el "22/03/2027"
      Cuando elige la franja de "Luis Paz" del "22/03/2027" a las "09:00" y confirma
      Entonces el formulario no le pide el motivo de la consulta
      Y existe una cita "Confirmada" de "Ana Rojas" con "Luis Paz" el "22/03/2027" a las "09:00" sin motivo
