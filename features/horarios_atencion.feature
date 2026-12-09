# language: es
# Fuentes: HU-009 (CA-01..CA-10), SRS FR-009, BR-004, BR-005, BR-009
# database/schema.sql: horarios_atencion (dia_semana 1..7, CHECK hora_fin > hora_inicio,
#   EXCLUDE sin solape de horarios activos del mismo médico, rango semiabierto [inicio, fin))
# Supuesto S-04 de database/schema.sql: los "días" son días de la semana recurrentes (HALLAZGOS H-16)
# CA-10: control_acceso_roles.feature

@modulo-catalogos-disponibilidad @HU-009 @FR-009
Característica: Gestionar horarios de atención
  Como Administrador
  Quiero definir los horarios de atención de cada médico
  Para generar franjas reservables sin conflictos de horario

  Antecedentes:
    Dado que el usuario con rol "Administrador" inició sesión
    Y existe el médico activo "Luis Paz" en el centro "Centro Sur"

  Regla: El horario genera franjas de la duración indicada (por defecto 30 minutos)

    @BDD-CAT-009-01 @CA-009-01 @CA-009-02 @positivo @prioridad-alta
    Esquema del escenario: Registrar un horario y generar sus franjas
      Cuando el Administrador registra para "Luis Paz" el día "lunes" de "08:00" a "10:00" con duración de franja <duración>
      Entonces el horario queda registrado
      Y las franjas del lunes de "Luis Paz" son: <franjas>

      Ejemplos:
        | duración             | franjas                                  |
        | por defecto          | 08:00, 08:30, 09:00, 09:30               |
        | de 40 minutos        | 08:00, 08:40, 09:20                      |

    @BDD-CAT-009-02 @CA-009-06 @negativo @prioridad-alta
    Esquema del escenario: Falta un campo obligatorio
      Cuando el Administrador intenta registrar un horario dejando vacío el campo "<campo>"
      Entonces el sistema indica que falta el campo "<campo>"
      Y no se registra el horario

      Ejemplos:
        | campo                 |
        | médico                |
        | días                  |
        | hora de inicio        |
        | hora de fin           |
        | duración de franja    |

    @BDD-CAT-009-03 @CA-009-05 @negativo @limite @prioridad-alta
    Esquema del escenario: La hora de fin debe ser posterior a la de inicio
      Cuando el Administrador registra para "Luis Paz" el día "martes" de "<inicio>" a "<fin>"
      Entonces el sistema rechaza el registro e indica el error

      Ejemplos:
        | inicio | fin   |
        | 10:00  | 10:00 |
        | 10:00  | 09:00 |

  Regla: Los horarios activos de un mismo médico no se solapan

    @BDD-CAT-009-04 @CA-009-03 @CA-009-04 @limite @prioridad-alta
    Esquema del escenario: Solapamiento con un horario existente
      Dado que "Luis Paz" tiene un horario el lunes de "08:00" a "12:00"
      Cuando el Administrador registra para "Luis Paz" el día "lunes" de "<inicio>" a "<fin>"
      Entonces el registro es "<resultado>"

      Ejemplos:
        | inicio | fin   | resultado                              |
        | 11:00  | 14:00 | rechazado y no genera franjas          |
        | 12:00  | 16:00 | aceptado porque los horarios son consecutivos |

    @BDD-CAT-009-05 @CA-009-07 @positivo @prioridad-media
    Escenario: Editar un horario sin citas asociadas
      Dado que "Luis Paz" tiene un horario el miércoles de "08:00" a "12:00" sin citas asociadas
      Cuando el Administrador lo cambia a "09:00" - "11:00" y guarda
      Entonces el horario se guarda con "09:00" - "11:00"
      Y las franjas del miércoles se generan solo entre "09:00" y "11:00"

    @BDD-CAT-009-06 @CA-009-08 @negativo @prioridad-media
    Escenario: Editar un horario generando solapamiento
      Dado que "Luis Paz" tiene horarios el jueves de "08:00" a "10:00" y de "14:00" a "16:00"
      Cuando el Administrador cambia el segundo horario a "09:00" - "16:00"
      Entonces el sistema rechaza el cambio
      Y el segundo horario sigue siendo "14:00" - "16:00"

  Regla: Solo son reservables las franjas dentro del horario (BR-009)

    @BDD-CAT-009-07 @CA-009-09 @BR-009 @limite @prioridad-alta
    Escenario: No existen franjas fuera del horario
      Dado que "Luis Paz" atiende el lunes de "08:00" a "12:00"
      Cuando se consulta su disponibilidad de un lunes futuro
      Entonces todas las franjas están entre "08:00" y "12:00"
      Y no existe ninguna franja a las "13:00"
