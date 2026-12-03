# language: es
# Fuentes: HU-010 (CA-01..CA-10), SRS FR-010, BR-002, BR-009
# CA-09: control_acceso_roles.feature; CA-10: transversal/rendimiento.feature

@modulo-catalogos-disponibilidad @HU-010 @FR-010
Característica: Consultar disponibilidad
  Como paciente o Personal administrativo
  Quiero ver las franjas libres de un médico en una fecha
  Para elegir una cita rápidamente

  Antecedentes:
    Dado que la fecha y hora actual del sistema es "15/03/2027 08:00" en la zona "America/La_Paz"
    Y el médico activo "Luis Paz" de "Pediatría" en el "Centro Sur" atiende los lunes de "08:00" a "10:00" con franjas de 30 minutos
    Y la paciente "Ana Rojas" inició sesión

  Regla: Solo se listan franjas libres, futuras y dentro del horario (BR-002, BR-009)

    @BDD-CAT-010-01 @CA-010-01 @positivo @prioridad-alta
    Escenario: Consulta exitosa de una fecha futura
      Cuando consulta la disponibilidad de "Centro Sur", "Pediatría", "Luis Paz" para el "22/03/2027"
      Entonces se listan las franjas libres "08:00", "08:30", "09:00" y "09:30"

    @BDD-CAT-010-02 @CA-010-02 @CA-010-03 @BR-002 @cambio-estado @prioridad-alta
    Esquema del escenario: Una franja ocupada no aparece libre hasta que se libera
      Dado que existe una cita en estado "<estado>" con "Luis Paz" el "22/03/2027" a las "08:30"
      Cuando consulta la disponibilidad de "Luis Paz" para el "22/03/2027"
      Entonces la franja "08:30" <se muestra>

      Ejemplos:
        | estado       | se muestra             |
        | Confirmada   | no aparece como libre  |
        | Cancelada    | aparece como libre     |

    @BDD-CAT-010-03 @CA-010-04 @BR-009 @limite @prioridad-alta
    Escenario: En la fecha actual solo se muestran franjas futuras
      Dado que la fecha y hora actual del sistema es "15/03/2027 08:45" en la zona "America/La_Paz"
      Cuando consulta la disponibilidad de "Luis Paz" para el "15/03/2027"
      Entonces se listan solo las franjas "09:00" y "09:30"

    @BDD-CAT-010-04 @CA-010-05 @BR-009 @negativo @prioridad-alta
    Escenario: Fecha pasada
      Cuando consulta la disponibilidad de "Luis Paz" para el "08/03/2027"
      Entonces no se muestran franjas
      Y el sistema indica que la fecha no es válida

    @BDD-CAT-010-05 @CA-010-06 @negativo @prioridad-media
    Escenario: El médico no atiende ese día
      Cuando consulta la disponibilidad de "Luis Paz" para el martes "23/03/2027"
      Entonces el sistema informa que no hay franjas disponibles

  Regla: Solo se ofrecen catálogos activos y filtros coherentes

    @BDD-CAT-010-06 @CA-010-07 @negativo @prioridad-alta
    Esquema del escenario: Elementos desactivados no se ofrecen
      Dado que <elemento> está desactivado
      Cuando consulta la disponibilidad
      Entonces <elemento> no se ofrece para nuevas reservas

      Ejemplos:
        | elemento                       |
        | el médico "Luis Paz"           |
        | la especialidad "Pediatría"    |
        | el centro "Centro Sur"         |

    @BDD-CAT-010-07 @CA-010-08 @positivo @prioridad-media
    Escenario: Los médicos se filtran por centro y especialidad
      Dado que existe el médico activo "Sara Vela" de "Pediatría" en el "Centro Norte"
      Y existe el médico activo "Raúl Soto" de "Cardiología" en el "Centro Sur"
      Cuando elige el centro "Centro Sur" y la especialidad "Pediatría"
      Entonces solo se ofrece el médico "Luis Paz"
