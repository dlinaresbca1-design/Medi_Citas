# language: es
# Fuentes: HU-008 (CA-01..CA-09), SRS FR-008, BR-004, BR-005, BR-008
# database/schema.sql: medicos (user_id UNIQUE, centro_medico_id único por fila)
# CA-08: transversal/conservacion_registros.feature; CA-09: control_acceso_roles.feature

@modulo-catalogos-disponibilidad @HU-008 @FR-008
Característica: Gestionar médicos
  Como Administrador
  Quiero registrar médicos con su especialidad, su centro y su usuario
  Para que el paciente pueda elegir médico y cada agenda esté organizada

  Antecedentes:
    Dado que el usuario con rol "Administrador" inició sesión
    Y existen el centro activo "Centro Sur" y el centro activo "Centro Norte"
    Y existe la especialidad activa "Pediatría"
    Y existe el usuario activo "lpaz" con rol "Médico" sin médico asociado

  Regla: Todo médico tiene una especialidad, un único centro y un usuario propio (BR-004)

    @BDD-CAT-008-01 @CA-008-01 @BR-004 @positivo @prioridad-alta
    Escenario: Registrar un médico
      Cuando el Administrador registra al médico del usuario "lpaz" con la especialidad "Pediatría" en el centro "Centro Sur"
      Entonces el médico queda registrado y activo
      Y está asignado únicamente al centro "Centro Sur"

    @BDD-CAT-008-02 @CA-008-02 @negativo @prioridad-alta
    Esquema del escenario: Falta un dato obligatorio
      Cuando el Administrador intenta registrar un médico sin <dato>
      Entonces el sistema indica que falta <dato>
      Y no se registra el médico

      Ejemplos:
        | dato               |
        | especialidad       |
        | centro médico      |
        | usuario asociado   |

    @BDD-CAT-008-03 @CA-008-03 @BR-004 @negativo @prioridad-alta
    Escenario: Un médico no puede tener un segundo centro
      Dado que el médico del usuario "lpaz" está registrado en el centro "Centro Sur"
      Cuando se intenta asignarlo además al centro "Centro Norte"
      Entonces el sistema lo impide
      Y el médico conserva solo el centro "Centro Sur"

    @BDD-CAT-008-04 @CA-008-04 @negativo @prioridad-alta
    Escenario: Un usuario no puede asociarse a dos médicos
      Dado que el usuario "lpaz" ya está asociado a un médico
      Cuando el Administrador intenta asociar "lpaz" a otro médico
      Entonces el sistema rechaza la operación

    @BDD-CAT-008-05 @CA-008-05 @positivo @prioridad-alta
    Escenario: Editar los datos de contacto de un médico
      Dado que el médico del usuario "lpaz" tiene el teléfono "75555555"
      Cuando el Administrador cambia su teléfono a "76666666" y guarda
      Entonces el listado de médicos muestra el teléfono "76666666"

  Regla: Un médico inactivo no recibe nuevas reservas y conserva su historial (BR-008)

    @BDD-CAT-008-06 @CA-008-06 @BR-008 @cambio-estado @prioridad-alta
    Escenario: Desactivar un médico con citas
      Dado que el médico del usuario "lpaz" está activo y tiene citas registradas
      Cuando el Administrador lo desactiva
      Entonces el médico no se ofrece para nuevas reservas
      Y sus citas y su historial se conservan

    @BDD-CAT-008-07 @CA-008-07 @cambio-estado @prioridad-alta
    Escenario: Reactivar un médico
      Dado que el médico del usuario "lpaz" está desactivado
      Cuando el Administrador lo activa
      Entonces el médico vuelve a ofrecerse para nuevas reservas
