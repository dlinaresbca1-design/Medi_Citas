# language: es
# Fuentes: HU-005 (CA-01..CA-11), SRS FR-005, BR-006, BR-008, BR-011; database/schema.sql (pacientes.user_id anulable)
# CA-10 se verifica en transversal/conservacion_registros.feature; CA-11 en control_acceso_roles.feature
# Si se crea o no la cuenta del paciente: pendiente (HALLAZGOS H-06)

@modulo-pacientes @HU-005 @FR-005
Característica: Registrar y editar pacientes (asistido)
  Como Personal administrativo
  Quiero registrar, buscar y editar pacientes
  Para atender a pacientes sin cuenta y agilizar la reserva de citas

  Antecedentes:
    Dado que el usuario con rol "Personal administrativo" inició sesión

  Regla: El documento de identidad es único

    @BDD-PAC-005-01 @CA-005-01 @positivo @prioridad-alta
    Escenario: Registrar un paciente nuevo
      Dado que no existe ningún paciente con el documento "7654321"
      Cuando el personal registra al paciente "Pedro Luna" con el documento "7654321" y guarda
      Entonces el paciente "Pedro Luna" queda registrado
      Y está disponible para reservarle citas

    @BDD-PAC-005-02 @CA-005-02 @negativo @prioridad-alta @pendiente-validacion
    Esquema del escenario: Falta un campo obligatorio
      Cuando el personal intenta registrar un paciente dejando vacío el campo "<campo>"
      Entonces el sistema indica que falta el campo "<campo>"
      Y no se registra el paciente

      Ejemplos:
        | campo      |
        | nombres    |
        | apellidos  |
        | documento  |

    @BDD-PAC-005-03 @CA-005-03 @negativo @prioridad-alta
    Escenario: Documento de identidad ya existente
      Dado que ya existe un paciente con el documento "1234567"
      Cuando el personal intenta registrar otro paciente con el documento "1234567"
      Entonces el sistema rechaza el registro
      Y existe un solo paciente con el documento "1234567"

  Regla: El personal busca pacientes por nombre o documento

    @BDD-PAC-005-04 @CA-005-04 @CA-005-05 @positivo @prioridad-alta
    Esquema del escenario: Buscar un paciente
      Dado que existen los pacientes "Pedro Luna" con documento "7654321" y "Ana Rojas" con documento "1234567"
      Cuando el personal busca por <criterio> "<valor>"
      Entonces el resultado incluye al paciente "Pedro Luna"
      Y el resultado no incluye a "Ana Rojas"

      Ejemplos:
        | criterio  | valor    |
        | nombre    | Luna     |
        | documento | 7654321  |

    @BDD-PAC-005-05 @CA-005-06 @negativo @prioridad-media
    Escenario: Búsqueda sin resultados
      Dado que no existe ningún paciente con el documento "9999999"
      Cuando el personal busca por documento "9999999"
      Entonces el sistema informa que no hay resultados
      Y ofrece registrar un paciente nuevo

  Regla: La edición valida los datos y nunca muestra información clínica (BR-006)

    @BDD-PAC-005-06 @CA-005-07 @positivo @prioridad-alta
    Escenario: Editar los datos de un paciente
      Dado que existe el paciente "Pedro Luna" con teléfono "73333333"
      Cuando el personal cambia su teléfono a "74444444" y guarda
      Entonces el paciente "Pedro Luna" se muestra con el teléfono "74444444"

    @BDD-PAC-005-07 @CA-005-08 @negativo @prioridad-alta
    Esquema del escenario: Edición con datos inválidos
      Dado que existe el paciente "Pedro Luna"
      Cuando el personal intenta guardar sus datos con <dato inválido>
      Entonces el sistema rechaza el cambio
      Y los datos anteriores de "Pedro Luna" se conservan

      Ejemplos:
        | dato inválido                       |
        | el campo "apellidos" vacío          |
        | el correo "pluna-sin-arroba"        |

    @BDD-PAC-005-08 @CA-005-09 @HU-012 @CA-012-10 @BR-006 @permisos @prioridad-alta
    Escenario: El personal solo ve datos personales y de contacto
      Dado que el paciente "Pedro Luna" tiene una cita Atendida con información clínica
      Cuando el personal consulta o edita a "Pedro Luna", o lo selecciona en una reserva asistida
      Entonces solo ve sus datos personales y de contacto
      Y no ve información clínica
