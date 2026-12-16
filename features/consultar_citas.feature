# language: es
# Fuentes: HU-015 (CA-01..CA-11), HU-016 (CA-01..CA-13), SRS RF-15, RF-16, BR-006, BR-008, BR-010, BR-011
# Archivadas (HU-015 CA-06, HU-016 CA-10): atencion_historial/archivar_registros.feature (BDD-ATH-025-03)
# Roles (HU-015 CA-09, HU-016 CA-12) y sin sesión (HU-015 CA-10): control_acceso_roles.feature
# Información clínica (HU-015 CA-04, HU-016 CA-09): control_acceso_roles.feature (BDD-ACC-002-05/07)
# Tiempos de respuesta (HU-015 CA-11, HU-016 CA-13): transversal/rendimiento.feature
# HU-016 CA-06 (sin filtros "según se defina"): BLOQUEADO, ver HALLAZGOS H-04

@modulo-citas @HU-015 @HU-016 @RF-15 @RF-16
Característica: Consultar mis citas y buscar citas
  Como paciente quiero ver mis citas,
  y como Personal administrativo o Administrador quiero buscar citas,
  para conocer y gestionar su estado

  Antecedentes:
    Dado que existen estas citas:
      | paciente   | médico     | centro       | fecha      | hora  | estado       |
      | Ana Rojas  | Luis Paz   | Centro Sur   | 22/03/2027 | 08:00 | Confirmada   |
      | Ana Rojas  | Luis Paz   | Centro Sur   | 01/03/2027 | 09:00 | Atendida     |
      | Ana Rojas  | Raúl Soto  | Centro Norte | 02/03/2027 | 15:00 | Cancelada    |
      | Ana Rojas  | Raúl Soto  | Centro Norte | 03/03/2027 | 15:00 | No asistió   |
      | Ana Rojas  | Luis Paz   | Centro Sur   | 04/03/2027 | 08:30 | Reprogramada |
      | Pedro Luna | Luis Paz   | Centro Sur   | 22/03/2027 | 09:00 | Confirmada   |
      | Pedro Luna | Raúl Soto  | Centro Norte | 23/03/2027 | 14:00 | Cancelada    |

  Regla: El paciente ve solo sus citas, con todos sus estados (RF-15, BR-010)

    @BDD-CIT-015-01 @HU-015 @CA-015-01 @CA-015-02 @CA-015-03 @positivo @must
    Escenario: Consultar mis citas
      Dado que la paciente "Ana Rojas" inició sesión
      Cuando abre "Mis citas"
      Entonces ve 5 citas, todas de "Ana Rojas"
      Y cada cita muestra fecha, hora, centro, médico, especialidad y estado
      Y aparecen los estados "Confirmada", "Atendida", "Cancelada", "No asistió" y "Reprogramada"

    @BDD-CIT-015-02 @HU-015 @CA-015-05 @negativo @should
    Escenario: Paciente sin citas
      Dado que el paciente "Carlos Mena" no tiene citas
      Y el paciente "Carlos Mena" inició sesión
      Cuando abre "Mis citas"
      Entonces el sistema informa que no tiene citas

    @BDD-CIT-015-03 @HU-015 @CA-015-07 @CA-015-08 @HU-016 @CA-016-11 @positivo @should
    Esquema del escenario: Acciones disponibles desde una cita Confirmada
      Dado que <actor> inició sesión
      Cuando selecciona la cita "Confirmada" de "Ana Rojas" del "22/03/2027" desde <consulta>
      Entonces solo puede iniciar <acciones>

      Ejemplos:
        | actor                                        | consulta              | acciones                              |
        | la paciente "Ana Rojas"                      | "Mis citas"           | su cancelación                        |
        | el usuario con rol "Personal administrativo" | la búsqueda de citas  | su cancelación o su reprogramación    |

  Regla: La búsqueda devuelve solo las citas que cumplen todos los filtros (RF-16)

    @BDD-CIT-016-01 @HU-016 @CA-016-01 @CA-016-02 @CA-016-03 @CA-016-04 @CA-016-05 @positivo @should
    Esquema del escenario: Buscar citas con filtros
      Dado que el usuario con rol "<rol>" inició sesión
      Cuando busca citas con los filtros <filtros>
      Entonces se listan exactamente <cantidad> citas
      Y todas cumplen los filtros <filtros>

      Ejemplos:
        | rol                     | filtros                                       | cantidad |
        | Personal administrativo | fecha "22/03/2027" y centro "Centro Sur"      | 2        |
        | Personal administrativo | paciente "Pedro Luna"                         | 2        |
        | Administrador           | médico "Raúl Soto"                            | 3        |
        | Administrador           | estado "Cancelada"                            | 2        |
        | Personal administrativo | médico "Luis Paz" y estado "Confirmada"       | 2        |

    @BDD-CIT-016-02 @HU-016 @CA-016-07 @negativo @should
    Escenario: Búsqueda sin coincidencias
      Dado que el usuario con rol "Personal administrativo" inició sesión
      Cuando busca citas con los filtros paciente "Pedro Luna" y estado "Atendida"
      Entonces el sistema informa que no se encontraron citas

    @BDD-CIT-016-03 @HU-016 @CA-016-08 @positivo @should
    Escenario: Datos mostrados en los resultados
      Dado que el usuario con rol "Administrador" inició sesión
      Cuando busca citas con el filtro paciente "Pedro Luna"
      Entonces cada cita muestra paciente, fecha, hora, centro, médico, especialidad y estado
