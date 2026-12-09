# language: es
# Fuentes: HU-014 (CA-01..CA-14), SRS FR-014, BR-001, BR-002, BR-003, BR-008, BR-009, NFR-008
# database/schema.sql: citas.cita_original_id (UNIQUE, autorreferencia), índice parcial BR-001
# CA-14: control_acceso_roles.feature

@modulo-citas @HU-014 @FR-014
Característica: Reprogramar cita
  Como paciente, o Personal administrativo en su nombre
  Quiero mover una cita Confirmada a otra franja libre
  Para mantener mi atención cuando cambia mi disponibilidad

  Antecedentes:
    Dado que la fecha y hora actual del sistema es "22/03/2027 07:00" en la zona "America/La_Paz"
    Y el médico activo "Luis Paz" atiende los lunes de "08:00" a "12:00" y los martes de "08:00" a "12:00" con franjas de 30 minutos
    Y "Ana Rojas" tiene una cita "Confirmada" con "Luis Paz" el "22/03/2027" a las "10:00"

  Regla: La original pasa a Reprogramada y se crea una nueva Confirmada vinculada, de forma atómica

    @BDD-CIT-014-01 @CA-014-01 @CA-014-08 @positivo @prioridad-alta
    Esquema del escenario: Reprogramación exitosa
      Dado que <actor> inició sesión
      Cuando <actor> reprograma la cita de "Ana Rojas" del "22/03/2027" a las "10:00" al "23/03/2027" a las "09:00"
      Entonces la cita original queda en estado "Reprogramada"
      Y existe una nueva cita "Confirmada" de "Ana Rojas" el "23/03/2027" a las "09:00" vinculada a la original
      Y la franja del "22/03/2027" a las "10:00" aparece como libre

      Ejemplos:
        | actor                                        |
        | la paciente "Ana Rojas"                      |
        | el usuario con rol "Personal administrativo" |

    @BDD-CIT-014-02 @CA-014-06 @BR-001 @limite @prioridad-alta
    Escenario: Reprogramar al mismo día
      Dado que "Ana Rojas" no tiene otras citas el "22/03/2027"
      Y la paciente "Ana Rojas" inició sesión
      Cuando reprograma su cita del "22/03/2027" a las "10:00" al "22/03/2027" a las "11:30"
      Entonces el sistema acepta la reprogramación porque la cita original no cuenta para BR-001
      Y "Ana Rojas" tiene una sola cita "Confirmada" el "22/03/2027"

    @BDD-CIT-014-03 @CA-014-11 @integridad @tecnico @prioridad-alta
    Escenario: Un fallo al crear la nueva cita no deja cambios parciales
      Dado que la paciente "Ana Rojas" inició sesión
      Y se simula un fallo al registrar la nueva cita
      Cuando reprograma su cita del "22/03/2027" a las "10:00" al "23/03/2027" a las "09:00"
      Entonces la cita original sigue en estado "Confirmada"
      Y no existe ninguna cita de "Ana Rojas" el "23/03/2027"

  Regla: Se puede reprogramar hasta 2 horas antes de la cita original (BR-003)

    @BDD-CIT-014-04 @CA-014-02 @CA-014-03 @BR-003 @limite @prioridad-alta
    Esquema del escenario: Valores límite del plazo de reprogramación
      Dado que la fecha y hora actual del sistema es "<ahora>" en la zona "America/La_Paz"
      Y la paciente "Ana Rojas" inició sesión
      Cuando intenta reprogramar su cita del "22/03/2027" a las "10:00" al "23/03/2027" a las "09:00"
      Entonces la reprogramación es "<resultado>"
      Y la cita original queda en estado "<estado original>"

      Ejemplos:
        | caso                        | ahora             | resultado | estado original |
        | faltan exactamente 2 horas  | 22/03/2027 08:00  | aceptada  | Reprogramada    |
        | faltan 1 hora y 59 minutos  | 22/03/2027 08:01  | rechazada | Confirmada      |

  Regla: La nueva franja debe ser libre, válida y distinta (BR-002, BR-009)

    @BDD-CIT-014-05 @CA-014-04 @CA-014-05 @CA-014-10 @negativo @prioridad-alta
    Esquema del escenario: Nueva franja no válida
      Dado que <condición>
      Y la paciente "Ana Rojas" inició sesión
      Cuando intenta reprogramar su cita del "22/03/2027" a las "10:00" al "<fecha>" a las "<hora>"
      Entonces el sistema rechaza la reprogramación
      Y la cita original sigue en estado "Confirmada"
      Y no se crea ninguna cita nueva

      Ejemplos:
        | condición                                                             | fecha      | hora  |
        | "Pedro Luna" tiene una cita "Confirmada" con "Luis Paz" el "23/03/2027" a las "09:00" | 23/03/2027 | 09:00 |
        | el médico no atiende los miércoles                                    | 24/03/2027 | 09:00 |
        | la fecha "15/03/2027" ya pasó                                         | 15/03/2027 | 09:00 |
        | se elige la misma franja de la cita original                          | 22/03/2027 | 10:00 |

    @BDD-CIT-014-06 @CA-014-07 @BR-001 @negativo @prioridad-alta
    Escenario: Conflicto con otra cita del paciente en el día destino
      Dado que "Ana Rojas" también tiene una cita "Confirmada" con "Luis Paz" el "23/03/2027" a las "08:00"
      Y la paciente "Ana Rojas" inició sesión
      Cuando intenta reprogramar su cita del "22/03/2027" a las "10:00" al "23/03/2027" a las "11:00"
      Entonces el sistema rechaza la reprogramación
      Y ambas citas siguen en estado "Confirmada"

    @BDD-CIT-014-07 @CA-014-12 @NFR-008 @concurrencia @prioridad-alta
    Escenario: Otra persona toma la franja durante la reprogramación
      Dado que la paciente "Ana Rojas" está reprogramando su cita al "23/03/2027" a las "09:00"
      Y "Pedro Luna" reserva la franja del "23/03/2027" a las "09:00" al mismo tiempo
      Cuando ambas operaciones se confirman
      Entonces existe exactamente una cita "Confirmada" con "Luis Paz" el "23/03/2027" a las "09:00"
      Y si la reprogramación de "Ana Rojas" no obtuvo la franja, su cita original sigue en estado "Confirmada"

  Regla: Solo se reprograman citas Confirmadas y propias

    @BDD-CIT-014-08 @CA-014-09 @negativo @prioridad-alta
    Esquema del escenario: Una cita no Confirmada no se puede reprogramar
      Dado que la cita de "Ana Rojas" del "22/03/2027" a las "10:00" está en estado "<estado>"
      Y la paciente "Ana Rojas" inició sesión
      Cuando intenta reprogramar esa cita
      Entonces el sistema no lo permite
      Y la cita sigue en estado "<estado>"

      Ejemplos:
        | estado       |
        | Atendida     |
        | No asistió   |
        | Cancelada    |
        | Reprogramada |

    @BDD-CIT-014-09 @CA-014-13 @BR-010 @permisos @prioridad-alta
    Escenario: Un paciente no puede reprogramar la cita de otro
      Dado que el paciente "Pedro Luna" inició sesión
      Cuando intenta reprogramar la cita de "Ana Rojas" del "22/03/2027" a las "10:00"
      Entonces el sistema deniega el acceso
      Y la cita sigue en estado "Confirmada"
