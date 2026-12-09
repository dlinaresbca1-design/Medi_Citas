# language: es
# Fuentes: HU-025 (CA-01..CA-12), SRS FR-025, BR-008, CON-08, A-05
# También: HU-015 CA-06, HU-016 CA-10, HU-017 CA-09, HU-020 CA-04, HU-021 CA-12, HU-022 CA-11
# database/schema.sql: citas.archivado_en (marca de archivado, supuesto S-07); FK ON DELETE RESTRICT
# Mecanismo técnico del archivado pendiente en HU-025; el modelo ER eligió la marca archivado_en (HALLAZGOS H-17)

@modulo-atencion-historial @HU-025 @FR-025
Característica: Archivar registros vencidos
  Como sistema
  Quiero archivar las citas y la información clínica con más de 1 año
  Para mantener las consultas y los reportes sobre el último año y conservar los registros 10 años

  Antecedentes:
    Dado que la fecha y hora actual del sistema es "22/03/2027 02:00" en la zona "America/La_Paz"
    Y existen estas citas:
      | id  | paciente   | médico    | fecha      | estado       | con información clínica |
      | C1  | Ana Rojas  | Luis Paz  | 22/02/2026 | Atendida     | sí                      |
      | C2  | Ana Rojas  | Luis Paz  | 10/01/2026 | Cancelada    | no                      |
      | C3  | Pedro Luna | Luis Paz  | 05/02/2026 | No asistió   | no                      |
      | C4  | Pedro Luna | Sara Vela | 15/01/2026 | Reprogramada | no                      |
      | C5  | Ana Rojas  | Luis Paz  | 22/04/2026 | Atendida     | sí                      |

  Regla: Se archivan las citas con más de 1 año, junto con su información clínica (BR-008)

    @BDD-ATH-025-01 @CA-025-01 @CA-025-02 @CA-025-03 @CA-025-04 @positivo @prioridad-media
    Escenario: Ejecutar el archivado
      Cuando se ejecuta el proceso de archivado
      Entonces las citas "C1", "C2", "C3" y "C4" quedan archivadas
      Y la información clínica de "C1" queda archivada junto con la cita y vinculada a ella
      Y la cita "C5", de hace 11 meses, sigue visible y no se archiva

    @BDD-ATH-025-02 @CA-025-07 @CA-025-06 @CA-025-11 @integridad @prioridad-media
    Escenario: Archivar no altera ni elimina los registros
      Cuando se ejecuta el proceso de archivado
      Entonces los datos de "C1" (paciente, médico, centro, especialidad, fecha, hora, motivo, estado e información clínica) son idénticos a los anteriores al archivado
      Y ninguna cita ni información clínica se elimina
      Y los pacientes, usuarios y catálogos vinculados siguen activos y no se archivan

  Regla: Las citas archivadas no aparecen en ninguna consulta ni reporte

    @BDD-ATH-025-03 @CA-025-05 @prioridad-media
    Esquema del escenario: Una cita archivada no aparece en las consultas
      Dado que la cita "C1" fue archivada
      Cuando <usuario> consulta <consulta> incluyendo la fecha "22/02/2026"
      Entonces la cita "C1" no aparece en el resultado

      @HU-015 @CA-015-06
      Ejemplos: Mis citas
        | usuario                   | consulta     |
        | la paciente "Ana Rojas"   | "Mis citas"  |

      @HU-020 @CA-020-04
      Ejemplos: Historial
        | usuario                   | consulta                |
        | la paciente "Ana Rojas"   | su historial            |
        | el médico "Luis Paz"      | el historial de "Ana Rojas" |

      @HU-016 @CA-016-10
      Ejemplos: Búsqueda de citas
        | usuario                                       | consulta              |
        | el usuario con rol "Personal administrativo"  | la búsqueda de citas  |

      @HU-017 @CA-017-09
      Ejemplos: Agenda del médico
        | usuario                   | consulta     |
        | el médico "Luis Paz"      | su agenda    |

      @HU-021 @CA-021-12 @HU-022 @CA-022-11
      Ejemplos: Reportes
        | usuario                              | consulta                           |
        | el usuario con rol "Administrador"   | el reporte de citas                |
        | el usuario con rol "Contabilidad"    | el reporte de pacientes atendidos  |

  Regla: El archivado es idempotente y atómico

    @BDD-ATH-025-04 @CA-025-08 @idempotencia @prioridad-media
    Escenario: Ejecutar el archivado varias veces no duplica registros
      Dado que el proceso de archivado ya se ejecutó una vez
      Cuando se ejecuta de nuevo
      Entonces cada cita archivada aparece una sola vez en el archivo
      Y ninguna cita archivada aparece en las consultas normales

    @BDD-ATH-025-05 @CA-025-09 @negativo @prioridad-media
    Escenario: Sin registros vencidos no se modifica nada
      Dado que solo existe la cita "C5"
      Cuando se ejecuta el proceso de archivado
      Entonces ningún registro se modifica

    @BDD-ATH-025-06 @CA-025-10 @integridad @tecnico @prioridad-media
    Escenario: Fallo a mitad del archivado
      Dado que se simula un fallo después de archivar la cita "C1"
      Cuando el proceso de archivado se interrumpe
      Entonces ningún registro se pierde ni queda archivado a medias
      Y al reintentar el proceso las cuatro citas vencidas quedan archivadas una sola vez

  Regla: En la v1 no hay acceso de usuarios al archivo (A-05)

    @BDD-ATH-025-07 @CA-025-12 @permisos @prioridad-media
    Escenario: Ningún usuario consulta el archivo desde el sistema
      Dado que existen registros archivados
      Cuando el usuario con rol "Administrador" busca una función para consultar el archivo
      Entonces no existe ninguna función disponible para hacerlo
