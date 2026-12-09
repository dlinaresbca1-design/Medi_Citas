# language: es
# Fuentes: HU-004 (CA-01..CA-11), SRS FR-004, BR-010, NFR-003, NFR-014; database/schema.sql (pacientes, users)
# CA-07 se verifica en autenticacion.feature (BDD-ACC-001-10)
# Lista exacta de campos obligatorios y editables: pendiente (HALLAZGOS H-08)

@modulo-pacientes @HU-004 @FR-004
Característica: Autorregistro y actualización de datos del paciente
  Como paciente
  Quiero crear mi cuenta y editar mis datos
  Para reservar citas por mí mismo

  Regla: El registro crea una cuenta con rol Paciente si el documento y el usuario no existen

    @BDD-PAC-004-01 @CA-004-01 @CA-004-11 @positivo @prioridad-alta
    Escenario: Registro exitoso
      Dado que no existe ningún paciente con el documento "1234567"
      Y no existe ninguna cuenta con el usuario "arojas"
      Cuando un visitante se registra con estos datos:
        | nombres             | Ana               |
        | apellidos           | Rojas             |
        | documento           | 1234567           |
        | correo              | arojas@correo.bo  |
        | teléfono            | 71111111          |
        | usuario             | arojas            |
        | contraseña          | Clave#2027        |
      Y responde correctamente el captcha
      Entonces se crea su cuenta con el rol "Paciente"
      Y puede iniciar sesión
      Y solo accede a las funciones del rol "Paciente"

    @BDD-PAC-004-02 @CA-004-02 @negativo @prioridad-alta @pendiente-validacion
    Esquema del escenario: Falta un campo obligatorio
      Cuando un visitante intenta registrarse dejando vacío el campo "<campo>"
      Entonces el sistema indica que falta el campo "<campo>"
      Y no se crea la cuenta

      Ejemplos:
        | campo       |
        | nombres     |
        | apellidos   |
        | documento   |
        | usuario     |
        | contraseña  |

    @BDD-PAC-004-03 @CA-004-03 @CA-004-04 @negativo @prioridad-alta
    Esquema del escenario: Documento o usuario ya registrados
      Dado que ya existe <registro previo>
      Cuando un visitante intenta registrarse con <dato repetido>
      Entonces el sistema rechaza el registro
      Y no se crea la cuenta

      Ejemplos:
        | registro previo                         | dato repetido                  |
        | un paciente con el documento "1234567"  | el documento "1234567"         |
        | una cuenta con el usuario "jperez"      | el usuario "jperez"            |

  Regla: El registro exige captcha con bloqueo temporal tras 5 fallos (NFR-014)

    @BDD-PAC-004-04 @CA-004-05 @NFR-014 @negativo @prioridad-alta
    Escenario: Captcha incorrecto en el registro
      Dado que un visitante completó correctamente el formulario de registro
      Cuando responde incorrectamente el captcha
      Entonces el sistema no procesa el registro
      Y le presenta un captcha nuevo

    @BDD-PAC-004-05 @CA-004-06 @NFR-014 @limite @prioridad-alta @pendiente-validacion
    Escenario: Bloqueo temporal tras 5 fallos consecutivos del captcha
      Dado que un visitante falló el captcha del registro 5 veces seguidas
      Cuando intenta registrarse de nuevo
      Entonces el sistema lo bloquea temporalmente
      Y le informa que debe esperar

  Regla: El paciente solo ve y edita sus propios datos (BR-010)

    @BDD-PAC-004-06 @CA-004-08 @positivo @prioridad-alta @pendiente-validacion
    Escenario: Actualizar los datos propios
      Dado que la paciente "Ana Rojas" inició sesión
      Cuando cambia su teléfono a "72222222" y guarda
      Entonces sus datos se muestran con el teléfono "72222222"

    @BDD-PAC-004-07 @CA-004-09 @negativo @prioridad-alta
    Esquema del escenario: Actualización con datos inválidos
      Dado que la paciente "Ana Rojas" inició sesión
      Cuando intenta guardar sus datos con <dato inválido>
      Entonces el sistema rechaza el cambio
      Y sus datos anteriores se conservan

      Ejemplos:
        | dato inválido                          |
        | el campo "nombres" vacío               |
        | el correo "arojas-arroba-correo"       |

    @BDD-PAC-004-08 @CA-004-10 @BR-010 @permisos @prioridad-alta
    Escenario: No puede ver ni editar los datos de otro paciente
      Dado que la paciente "Ana Rojas" inició sesión
      Cuando intenta abrir los datos del paciente "Pedro Luna"
      Entonces el sistema deniega el acceso
