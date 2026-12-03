# language: es
# Fuentes: HU-001 (CA-01..CA-10), SRS FR-001, BR-010, NFR-003, NFR-005, NFR-014
# Escenarios agrupados en HALLAZGOS: H-07 (duración del bloqueo no definida)

@modulo-accesos-usuarios @HU-001 @FR-001
Característica: Iniciar y cerrar sesión
  Como usuario de MediCita
  Quiero autenticarme y cerrar mi sesión
  Para acceder solo a las funciones de mi rol y proteger los datos personales y clínicos

  Antecedentes:
    Dado que existen los roles "Administrador", "Personal administrativo", "Médico", "Contabilidad" y "Paciente"
    Y existe el usuario interno activo "mgarcia" con rol "Personal administrativo" y contraseña "Clave#2027"
    Y existe el paciente activo con usuario "jperez" y contraseña "Clave#2027"

  Regla: Solo los usuarios activos con credenciales válidas inician sesión (FR-001, BR-010)

    @BDD-ACC-001-01 @CA-001-01 @BR-010 @positivo @prioridad-alta
    Escenario: Usuario interno inicia sesión sin captcha
      Cuando "mgarcia" ingresa el usuario "mgarcia" y la contraseña "Clave#2027"
      Entonces se abre su sesión
      Y accede al panel de "Personal administrativo"
      Y no se le solicita captcha

    @BDD-ACC-001-02 @CA-001-02 @NFR-005 @positivo @prioridad-alta
    Escenario: Paciente inicia sesión resolviendo el captcha
      Cuando "jperez" ingresa el usuario "jperez" y la contraseña "Clave#2027"
      Y responde correctamente el captcha aritmético
      Entonces se abre su sesión
      Y accede al panel de "Paciente"

    @BDD-ACC-001-03 @CA-001-03 @negativo @prioridad-alta
    Esquema del escenario: Credenciales incorrectas con mensaje genérico
      Cuando se intenta iniciar sesión con el usuario "<usuario>" y la contraseña "<contraseña>"
      Entonces se rechaza el acceso
      Y se muestra un mensaje genérico que no indica qué dato falló
      Y no se abre ninguna sesión

      Ejemplos:
        | caso                   | usuario    | contraseña  |
        | contraseña incorrecta  | mgarcia    | Otra#0000   |
        | usuario inexistente    | noexiste   | Clave#2027  |

    @BDD-ACC-001-04 @CA-001-06 @BR-008 @negativo @prioridad-alta
    Escenario: Usuario desactivado no puede iniciar sesión
      Dado que el Administrador desactivó la cuenta "mgarcia"
      Cuando "mgarcia" ingresa el usuario "mgarcia" y la contraseña "Clave#2027"
      Entonces se rechaza el acceso
      Y los registros asociados a "mgarcia" permanecen sin cambios

    @BDD-ACC-001-05 @CA-001-07 @negativo @prioridad-media
    Esquema del escenario: Campos obligatorios vacíos
      Cuando se intenta iniciar sesión dejando vacío el campo "<campo>"
      Entonces el sistema indica que el campo "<campo>" es obligatorio
      Y no se abre ninguna sesión

      Ejemplos:
        | campo              |
        | nombre de usuario  |
        | contraseña         |

    @BDD-ACC-001-06 @CA-001-08 @BR-010 @permisos @prioridad-alta
    Escenario: El menú muestra solo las funciones del rol
      Dado que "mgarcia" inició sesión
      Cuando se muestra su menú
      Entonces solo aparecen las opciones permitidas para el rol "Personal administrativo"

  Regla: El paciente debe resolver un captcha accesible; hay bloqueo temporal tras 5 fallos (NFR-005, NFR-014)

    @BDD-ACC-001-07 @CA-001-04 @NFR-005 @negativo @prioridad-alta
    Escenario: Captcha incorrecto impide el inicio de sesión del paciente
      Cuando "jperez" ingresa el usuario "jperez" y la contraseña "Clave#2027"
      Y responde incorrectamente el captcha aritmético
      Entonces no se procesa el inicio de sesión
      Y se le presenta un captcha nuevo

    @BDD-ACC-001-08 @CA-001-05 @NFR-014 @limite @prioridad-alta @pendiente-validacion
    Escenario: Bloqueo temporal al quinto fallo consecutivo del captcha
      Dado que "jperez" respondió incorrectamente el captcha 4 veces seguidas
      Cuando lo responde incorrectamente por quinta vez
      Entonces el sistema bloquea temporalmente su inicio de sesión
      Y le informa que debe esperar antes de reintentar

  Regla: Cerrar sesión termina el acceso a funciones protegidas

    @BDD-ACC-001-09 @CA-001-09 @positivo @prioridad-alta
    Escenario: Cierre de sesión
      Dado que "mgarcia" tiene una sesión iniciada
      Cuando selecciona cerrar sesión
      Y intenta abrir una página protegida
      Entonces es dirigido a la pantalla de inicio de sesión

  Regla: Las contraseñas se almacenan solo como hash (NFR-003)

    @BDD-ACC-001-10 @NFR-003 @integridad @inspeccion-bd @prioridad-alta
    Esquema del escenario: La contraseña nunca se guarda en texto plano
      Dado que <origen> guarda la contraseña "Clave#2027"
      Cuando se inspecciona la columna "password" de la tabla "users"
      Entonces el valor almacenado es un hash
      Y el valor almacenado es distinto de "Clave#2027"

      @CA-001-10 @HU-001
      Ejemplos: Inicio de sesión y registro
        | origen                                   |
        | un usuario al cambiar su contraseña      |

      @CA-003-09 @HU-003
      Ejemplos: Gestión de usuarios
        | origen                                   |
        | el Administrador al crear un usuario     |

      @CA-004-07 @HU-004
      Ejemplos: Autorregistro de paciente
        | origen                                   |
        | un visitante al registrarse como paciente |

      @CA-024-08 @HU-024
      Ejemplos: Restablecimiento por correo
        | origen                                   |
        | un usuario al restablecer su contraseña  |
