# language: es
# Fuentes: HU-024 (CA-01..CA-14), SRS FR-024, NFR-003, NFR-004, NFR-006, BR-010
# database/schema.sql: password_reset_tokens (un token por correo, se elimina al usarse)
# CA-08 se verifica en autenticacion.feature (BDD-ACC-001-10)

@modulo-accesos-usuarios @HU-024 @FR-024
Característica: Restablecer la contraseña por correo
  Como usuario de MediCita
  Quiero restablecer mi contraseña con un enlace enviado a mi correo
  Para recuperar el acceso de forma segura

  Antecedentes:
    Dado que existe el usuario activo "mgarcia" con correo "mgarcia@medicita.bo" y contraseña "Clave#2027"
    Y el servicio de correo saliente está disponible

  Regla: El enlace se envía solo a usuarios activos y la respuesta es siempre genérica

    @BDD-ACC-024-01 @CA-024-01 @positivo @prioridad-media
    Escenario: Solicitud exitosa de restablecimiento
      Cuando se solicita restablecer la contraseña con el correo "mgarcia@medicita.bo"
      Entonces se envía un enlace de restablecimiento a "mgarcia@medicita.bo"
      Y el enlace no contiene la contraseña

    @BDD-ACC-024-02 @CA-024-06 @CA-024-07 @negativo @prioridad-media
    Esquema del escenario: No se revela si el correo existe ni se envía enlace
      Dado que <situación>
      Cuando se solicita restablecer la contraseña con el correo "<correo>"
      Entonces se muestra el mismo mensaje genérico que para un correo registrado
      Y no se envía ningún enlace

      Ejemplos:
        | situación                                   | correo                 |
        | no existe ninguna cuenta con ese correo     | nadie@medicita.bo      |
        | el usuario "mgarcia" está desactivado       | mgarcia@medicita.bo    |

    @BDD-ACC-024-03 @CA-024-11 @positivo @prioridad-media
    Esquema del escenario: El restablecimiento funciona igual para todos los roles
      Dado que existe un usuario activo con rol "<rol>" y correo registrado
      Cuando solicita restablecer su contraseña y define una nueva con el enlace recibido
      Entonces puede iniciar sesión con la nueva contraseña

      Ejemplos:
        | rol                     |
        | Paciente                |
        | Personal administrativo |
        | Médico                  |
        | Administrador           |
        | Contabilidad            |

    @BDD-ACC-024-04 @CA-024-14 @error-servicio-externo @prioridad-media
    Escenario: El servicio de correo no está disponible
      Dado que el servicio de correo saliente no está disponible
      Cuando se solicita restablecer la contraseña con el correo "mgarcia@medicita.bo"
      Entonces el sistema informa que no pudo procesar la solicitud y que se reintente más tarde
      Y la contraseña de "mgarcia" no cambia

  Regla: El enlace es de un solo uso, vence a los 60 minutos y solo vale el más reciente (NFR-006)

    @BDD-ACC-024-05 @CA-024-02 @CA-024-09 @CA-024-12 @positivo @prioridad-media
    Escenario: Definir una nueva contraseña con un enlace válido
      Dado que "mgarcia" recibió un enlace de restablecimiento válido
      Cuando define la nueva contraseña "Nueva#2027" con su confirmación y guarda
      Entonces puede iniciar sesión con "Nueva#2027"
      Y no puede iniciar sesión con "Clave#2027"
      Y conserva el mismo rol y los mismos permisos

    @BDD-ACC-024-06 @CA-024-03 @negativo @prioridad-media
    Escenario: Un enlace ya usado se rechaza
      Dado que "mgarcia" ya usó su enlace para cambiar la contraseña
      Cuando intenta usar el mismo enlace de nuevo
      Entonces el sistema rechaza el enlace

    @BDD-ACC-024-07 @CA-024-04 @CA-024-05 @NFR-006 @limite @prioridad-media @pendiente-validacion
    Esquema del escenario: Vencimiento del enlace a los 60 minutos
      Dado que a "mgarcia" se le envió un enlace de restablecimiento
      Cuando abre el enlace <minutos> minutos después del envío
      Entonces el enlace es "<resultado>"

      Ejemplos:
        | minutos | resultado                                    |
        | 59      | aceptado                                     |
        | 61      | rechazado con aviso de solicitar uno nuevo   |

    @BDD-ACC-024-08 @CA-024-13 @negativo @prioridad-media @pendiente-validacion
    Escenario: Una nueva solicitud invalida el enlace anterior
      Dado que "mgarcia" solicitó dos enlaces seguidos
      Cuando intenta usar el primer enlace
      Entonces el sistema lo rechaza
      Y solo el segundo enlace es válido

    @BDD-ACC-024-09 @CA-024-10 @negativo @prioridad-media @pendiente-validacion
    Escenario: La nueva contraseña no coincide con su confirmación
      Dado que "mgarcia" abrió un enlace válido
      Cuando ingresa "Nueva#2027" como nueva contraseña y "Nueva#2028" como confirmación
      Entonces el sistema rechaza el cambio
      Y la contraseña actual sigue siendo "Clave#2027"
      Y el enlace sigue siendo válido
