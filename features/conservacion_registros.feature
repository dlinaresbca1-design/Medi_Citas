# language: es
# Fuentes: BR-008; HU-003 CA-08, HU-005 CA-10, HU-006 CA-07, HU-007 CA-07, HU-008 CA-08
# database/schema.sql: todas las FK con ON DELETE RESTRICT; estado BOOLEAN para activar/desactivar

@transversal @BR-008
Característica: Conservación de registros
  Como responsable de MediCita
  Quiero que usuarios, pacientes y catálogos se desactiven en lugar de eliminarse
  Para conservar la información y la trazabilidad de las citas

  Regla: No existe la acción de eliminar; solo editar y activar o desactivar (BR-008)

    @BDD-TRV-008-01 @integridad @prioridad-alta
    Esquema del escenario: El detalle no ofrece eliminar
      Dado que el usuario con rol "<rol>" inició sesión
      Cuando abre el detalle de <registro>
      Entonces no existe la opción de eliminarlo
      Y <acciones disponibles>

      @HU-003 @CA-003-08
      Ejemplos: Usuarios
        | rol           | registro            | acciones disponibles                          |
        | Administrador | un usuario          | solo puede editarlo y activarlo o desactivarlo |

      @HU-005 @CA-005-10 @pendiente-validacion
      Ejemplos: Pacientes
        | rol                     | registro      | acciones disponibles      |
        | Personal administrativo | un paciente   | solo puede editarlo       |

      @HU-006 @CA-006-07
      Ejemplos: Centros médicos
        | rol           | registro            | acciones disponibles                          |
        | Administrador | un centro médico    | solo puede editarlo y activarlo o desactivarlo |

      @HU-007 @CA-007-07
      Ejemplos: Especialidades
        | rol           | registro            | acciones disponibles                          |
        | Administrador | una especialidad    | solo puede editarla y activarla o desactivarla |

      @HU-008 @CA-008-08
      Ejemplos: Médicos
        | rol           | registro            | acciones disponibles                          |
        | Administrador | un médico           | solo puede editarlo y activarlo o desactivarlo |

    @BDD-TRV-008-02 @integridad @inspeccion-bd @prioridad-media @pendiente-validacion
    Escenario: La base de datos impide borrar un catálogo con registros asociados
      Dado que el centro "Centro Sur" tiene médicos registrados
      Cuando se intenta eliminar directamente la fila del centro en la tabla "centros_medicos"
      Entonces la base de datos rechaza la eliminación por integridad referencial
      Y el centro "Centro Sur" sigue existiendo
