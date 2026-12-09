# language: es
# Fuentes: HU-006 (CA-01..CA-08), HU-007 (CA-01..CA-08), SRS FR-006, FR-007, BR-005, BR-008
# database/schema.sql: centros_medicos, especialidades (nombre UNIQUE, estado BOOLEAN)
# CA-07 de ambas HU: transversal/conservacion_registros.feature; CA-08: control_acceso_roles.feature
# Obligatoriedad de dirección y teléfono del centro: pendiente (HALLAZGOS H-08)

@modulo-catalogos-disponibilidad @HU-006 @HU-007 @FR-006 @FR-007
Característica: Gestionar centros médicos y especialidades
  Como Administrador
  Quiero mantener los catálogos de centros y especialidades
  Para que el paciente elija dónde y con qué especialidad atenderse

  Antecedentes:
    Dado que el usuario con rol "Administrador" inició sesión

  Regla: Un catálogo nuevo queda activo y se ofrece para reservar (FR-006, FR-007)

    @BDD-CAT-006-01 @HU-006 @CA-006-01 @positivo @prioridad-alta
    Escenario: Registrar un centro médico
      Cuando el Administrador registra el centro "Centro Sur" con dirección "Av. Blanco Galindo 123" y teléfono "4400000"
      Entonces el centro "Centro Sur" queda registrado y activo
      Y aparece como opción de centro para el paciente

    @BDD-CAT-007-01 @HU-007 @CA-007-01 @positivo @prioridad-alta
    Escenario: Registrar una especialidad
      Cuando el Administrador registra la especialidad "Pediatría" con la descripción "Atención infantil"
      Entonces la especialidad "Pediatría" queda registrada y activa
      Y puede asignarse a médicos y ofrecerse en las reservas

    @BDD-CAT-006-02 @HU-006 @CA-006-02 @HU-007 @CA-007-02 @negativo @prioridad-alta @pendiente-validacion
    Esquema del escenario: Falta un campo obligatorio
      Cuando el Administrador intenta registrar <catálogo> dejando vacío el campo "<campo>"
      Entonces el sistema indica que falta el campo "<campo>"
      Y no se registra <catálogo>

      Ejemplos:
        | catálogo           | campo     |
        | un centro médico   | nombre    |
        | una especialidad   | nombre    |

    @BDD-CAT-006-03 @HU-006 @CA-006-03 @HU-007 @CA-007-03 @negativo @prioridad-alta
    Esquema del escenario: Nombre repetido
      Dado que ya existe <catálogo> con el nombre "<nombre>"
      Cuando el Administrador intenta registrar otro con el nombre "<nombre>"
      Entonces el sistema rechaza el registro

      Ejemplos:
        | catálogo          | nombre       |
        | un centro médico  | Centro Sur   |
        | una especialidad  | Pediatría    |

    @BDD-CAT-006-04 @HU-006 @CA-006-04 @HU-007 @CA-007-04 @positivo @prioridad-alta
    Esquema del escenario: Editar un catálogo
      Dado que existe <catálogo> "<nombre>"
      Cuando el Administrador cambia su <campo> a "<nuevo valor>" y guarda
      Entonces el listado muestra "<nombre>" con <campo> "<nuevo valor>"

      Ejemplos:
        | catálogo         | nombre      | campo        | nuevo valor             |
        | el centro        | Centro Sur  | teléfono     | 4411111                 |
        | la especialidad  | Pediatría   | descripción  | Atención de 0 a 14 años |

  Regla: Desactivar retira el catálogo de nuevas reservas y conserva las citas (BR-008)

    @BDD-CAT-006-05 @HU-006 @CA-006-05 @HU-007 @CA-007-05 @BR-008 @cambio-estado @prioridad-alta
    Esquema del escenario: Desactivar un catálogo con citas registradas
      Dado que existe <catálogo> "<nombre>" con citas registradas
      Cuando el Administrador lo desactiva
      Entonces "<nombre>" no se ofrece para nuevas reservas
      Y sus citas anteriores se conservan sin cambios

      Ejemplos:
        | catálogo                 | nombre      |
        | el centro activo         | Centro Sur  |
        | la especialidad activa   | Pediatría   |

    @BDD-CAT-006-06 @HU-006 @CA-006-06 @HU-007 @CA-007-06 @cambio-estado @prioridad-alta
    Esquema del escenario: Reactivar un catálogo
      Dado que existe <catálogo> "<nombre>"
      Cuando el Administrador lo activa
      Entonces "<nombre>" vuelve a ofrecerse para nuevas reservas

      Ejemplos:
        | catálogo                     | nombre      |
        | el centro desactivado        | Centro Sur  |
        | la especialidad desactivada  | Pediatría   |
