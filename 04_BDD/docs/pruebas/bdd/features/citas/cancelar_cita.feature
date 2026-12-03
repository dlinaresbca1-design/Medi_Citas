# language: es
# Fuentes: HU-013 (CA-01..CA-11), SRS FR-013, BR-003, BR-008, BR-010
# Límite de 2 horas inclusivo y aplicable al Personal administrativo: supuesto [I] de HU-013 (HALLAZGOS H-03)
# CA-08: reservar_cita.feature (BDD-CIT-011-05); CA-11: control_acceso_roles.feature

@modulo-citas @HU-013 @FR-013
Característica: Cancelar cita
  Como paciente, o Personal administrativo en su nombre
  Quiero cancelar una cita Confirmada
  Para liberar la franja cuando no podré asistir

  Antecedentes:
    Dado que la fecha y hora actual del sistema es "22/03/2027 07:00" en la zona "America/La_Paz"
    Y "Ana Rojas" tiene una cita "Confirmada" con "Luis Paz" el "22/03/2027" a las "10:00"

  Regla: Se puede cancelar hasta 2 horas antes de la hora programada (BR-003)

    @BDD-CIT-013-01 @CA-013-01 @CA-013-10 @positivo @prioridad-alta
    Esquema del escenario: Cancelación exitosa a más de 2 horas
      Dado que <actor> inició sesión
      Cuando <actor> cancela la cita de "Ana Rojas" del "22/03/2027" a las "10:00"
      Entonces la cita pasa a estado "Cancelada"
      Y la franja del "22/03/2027" a las "10:00" con "Luis Paz" queda libre

      Ejemplos:
        | actor                                        |
        | la paciente "Ana Rojas"                      |
        | el usuario con rol "Personal administrativo" |

    @BDD-CIT-013-02 @CA-013-02 @CA-013-03 @CA-013-04 @BR-003 @limite @prioridad-alta
    Esquema del escenario: Valores límite del plazo de cancelación
      Dado que la fecha y hora actual del sistema es "<ahora>" en la zona "America/La_Paz"
      Y la paciente "Ana Rojas" inició sesión
      Cuando intenta cancelar su cita del "22/03/2027" a las "10:00"
      Entonces la cancelación es "<resultado>"
      Y la cita queda en estado "<estado final>"

      Ejemplos:
        | caso                          | ahora              | resultado | estado final |
        | faltan 2 horas y 1 minuto     | 22/03/2027 07:59   | aceptada  | Cancelada    |
        | faltan exactamente 2 horas    | 22/03/2027 08:00   | aceptada  | Cancelada    |
        | faltan 1 hora y 59 minutos    | 22/03/2027 08:01   | rechazada | Confirmada   |
        | la hora de la cita ya pasó    | 22/03/2027 10:30   | rechazada | Confirmada   |

  Regla: Solo se cancelan citas Confirmadas y propias

    @BDD-CIT-013-03 @CA-013-05 @negativo @prioridad-alta
    Esquema del escenario: Una cita no Confirmada no se puede cancelar
      Dado que la cita de "Ana Rojas" del "22/03/2027" a las "10:00" está en estado "<estado>"
      Y la paciente "Ana Rojas" inició sesión
      Cuando intenta cancelar esa cita
      Entonces el sistema no lo permite
      Y la cita sigue en estado "<estado>"

      Ejemplos:
        | estado       |
        | Atendida     |
        | No asistió   |
        | Cancelada    |
        | Reprogramada |

    @BDD-CIT-013-04 @CA-013-09 @BR-010 @permisos @prioridad-alta
    Escenario: Un paciente no puede cancelar la cita de otro
      Dado que el paciente "Pedro Luna" inició sesión
      Cuando intenta cancelar la cita de "Ana Rojas" del "22/03/2027" a las "10:00"
      Entonces el sistema deniega el acceso
      Y la cita sigue en estado "Confirmada"

  Regla: La cita cancelada se conserva y su franja vuelve a estar disponible (BR-008)

    @BDD-CIT-013-05 @CA-013-06 @CA-013-07 @BR-008 @integridad @prioridad-alta
    Escenario: La cancelación libera la franja y conserva el registro
      Dado que la paciente "Ana Rojas" canceló su cita del "22/03/2027" a las "10:00"
      Cuando se consulta la disponibilidad de "Luis Paz" para el "22/03/2027"
      Entonces la franja de las "10:00" aparece como libre
      Y "Ana Rojas" ve en sus citas la del "22/03/2027" a las "10:00" con estado "Cancelada"
