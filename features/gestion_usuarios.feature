# language: es
# Fuentes: HU-003 (CA-01..CA-10), SRS FR-003, BR-005, BR-008, NFR-003; database/schema.sql (users, roles)
# CA-09 se verifica en autenticacion.feature (BDD-ACC-001-10); CA-10 en control_acceso_roles.feature (BDD-ACC-002-01)
# CA-08 se verifica en transversal/conservacion_registros.feature (BDD-TRV-008-01)

@modulo-accesos-usuarios @HU-003 @FR-003
Característica: Gestionar usuarios
  Como Administrador
  Quiero crear, editar, asignar rol y activar o desactivar usuarios
  Para controlar el acceso al sistema por rol sin perder registros

  Antecedentes:
    Dado que el usuario con rol "Administrador" inició sesión
    Y existen los roles "Administrador", "Personal administrativo", "Médico", "Contabilidad" y "Paciente"

  Regla: Un usuario se crea con datos completos, nombre de usuario único y un único rol

    @BDD-ACC-003-01 @CA-003-01 @BR-005 @positivo @prioridad-alta
    Escenario: Crear un usuario correctamente
      Cuando el Administrador crea un usuario con estos datos:
        | nombres   | María             |
        | apellidos | García            |
        | correo    | mgarcia@medicita.bo |
        | teléfono  | 70000001          |
        | usuario   | mgarcia           |
        | contraseña| Clave#2027        |
        | rol       | Contabilidad      |
      Entonces el usuario "mgarcia" queda creado y activo con el rol "Contabilidad"
      Y "mgarcia" puede iniciar sesión con acceso a las funciones de "Contabilidad"

    @BDD-ACC-003-02 @CA-003-02 @negativo @prioridad-alta @pendiente-validacion
    Esquema del escenario: Falta un campo obligatorio
      Cuando el Administrador intenta crear un usuario dejando vacío el campo "<campo>"
      Entonces el sistema indica que falta el campo "<campo>"
      Y no se crea el usuario

      Ejemplos:
        | campo      |
        | nombres    |
        | apellidos  |
        | correo     |
        | usuario    |
        | contraseña |
        | rol        |

    @BDD-ACC-003-03 @CA-003-03 @negativo @prioridad-alta
    Escenario: Nombre de usuario repetido
      Dado que ya existe un usuario con el nombre de usuario "mgarcia"
      Cuando el Administrador intenta crear otro usuario con el nombre de usuario "mgarcia"
      Entonces el sistema rechaza el registro
      Y existe un solo usuario "mgarcia"

  Regla: Editar datos y rol no elimina registros (BR-008)

    @BDD-ACC-003-04 @CA-003-04 @positivo @prioridad-alta
    Escenario: Editar los datos de contacto de un usuario
      Dado que existe el usuario "mgarcia" con teléfono "70000001"
      Cuando el Administrador cambia su teléfono a "70000002" y guarda
      Entonces el listado de usuarios muestra a "mgarcia" con teléfono "70000002"

    @BDD-ACC-003-05 @CA-003-05 @BR-010 @positivo @prioridad-alta
    Escenario: Cambiar el rol de un usuario
      Dado que existe el usuario activo "mgarcia" con rol "Personal administrativo"
      Cuando el Administrador le asigna el rol "Contabilidad" y guarda
      Y "mgarcia" inicia sesión nuevamente
      Entonces "mgarcia" solo tiene las funciones del rol "Contabilidad"

  Regla: Los usuarios se desactivan y reactivan, no se eliminan (BR-008)

    @BDD-ACC-003-06 @CA-003-06 @BR-008 @cambio-estado @prioridad-alta
    Escenario: Desactivar un usuario
      Dado que existe el usuario activo "mgarcia" con registros asociados
      Cuando el Administrador lo desactiva
      Entonces "mgarcia" no puede iniciar sesión
      Y sus registros asociados se conservan sin cambios

    @BDD-ACC-003-07 @CA-003-07 @cambio-estado @prioridad-alta
    Escenario: Reactivar un usuario
      Dado que existe el usuario desactivado "mgarcia" con rol "Contabilidad"
      Cuando el Administrador lo activa
      Entonces "mgarcia" puede iniciar sesión con el rol "Contabilidad"
      Y conserva su historial
