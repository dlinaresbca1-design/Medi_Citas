# language: es
# Fuentes: HU-002 (CA-01..CA-12) y los criterios "Rol no autorizado" / "Acceso restringido"
# de HU-003, 005..010, 012..023, consolidados aquí para no repetirlos en cada archivo.
# SRS: FR-002, BR-005, BR-006, BR-007, BR-010, BR-011, BR-012, BR-013

@modulo-accesos-usuarios @HU-002 @FR-002
Característica: Restringir el acceso por rol
  Como responsable de MediCita
  Quiero que cada rol acceda solo a sus funciones y datos
  Para proteger los datos personales y clínicos

  Antecedentes:
    Dado que existe un usuario activo para cada rol: "Administrador", "Personal administrativo", "Médico", "Contabilidad" y "Paciente"

  Regla: Cada función está disponible solo para los roles autorizados (BR-005, BR-010, BR-012)

    @BDD-ACC-002-01 @BR-010 @permisos @prioridad-alta
    Esquema del escenario: Un rol no autorizado no puede usar la función
      Dado que el usuario con rol "<rol>" inició sesión
      Cuando intenta abrir la función "<función>"
      Entonces el sistema deniega el acceso
      Y no se muestra ningún dato de esa función

      @HU-002 @CA-002-01
      Ejemplos: Paciente sin gestión de médicos
        | rol      | función              |
        | Paciente | Gestión de médicos   |

      @HU-002 @CA-002-04 @BR-005 @HU-003 @CA-003-10 @HU-006 @CA-006-08 @HU-007 @CA-007-08 @HU-008 @CA-008-09 @HU-009 @CA-009-10
      Ejemplos: Gestión de catálogos y usuarios reservada al Administrador
        | rol                     | función                     |
        | Personal administrativo | Gestión de usuarios         |
        | Médico                  | Gestión de centros médicos  |
        | Contabilidad            | Gestión de especialidades   |
        | Paciente                | Gestión de médicos          |
        | Personal administrativo | Gestión de horarios         |

      @HU-005 @CA-005-11 @BR-006
      Ejemplos: Registro asistido de pacientes
        | rol          | función                        |
        | Médico       | Registrar y buscar pacientes   |
        | Contabilidad | Registrar y buscar pacientes   |
        | Paciente     | Registrar y buscar pacientes   |

      @HU-010 @CA-010-09
      Ejemplos: Consulta de disponibilidad
        | rol           | función                    |
        | Médico        | Consultar disponibilidad   |
        | Administrador | Consultar disponibilidad   |
        | Contabilidad  | Consultar disponibilidad   |

      @HU-012 @CA-012-11
      Ejemplos: Reserva asistida
        | rol           | función            |
        | Paciente      | Reserva asistida   |
        | Médico        | Reserva asistida   |
        | Administrador | Reserva asistida   |
        | Contabilidad  | Reserva asistida   |

      @HU-013 @CA-013-11 @HU-014 @CA-014-14
      Ejemplos: Cancelar y reprogramar citas
        | rol           | función            |
        | Médico        | Cancelar cita      |
        | Administrador | Cancelar cita      |
        | Contabilidad  | Reprogramar cita   |

      @HU-015 @CA-015-09
      Ejemplos: Mis citas
        | rol                     | función     |
        | Personal administrativo | Mis citas   |
        | Médico                  | Mis citas   |
        | Administrador           | Mis citas   |
        | Contabilidad            | Mis citas   |

      @HU-016 @CA-016-12
      Ejemplos: Búsqueda de citas
        | rol          | función            |
        | Paciente     | Buscar citas       |
        | Médico       | Buscar citas       |
        | Contabilidad | Buscar citas       |

      @HU-017 @CA-017-10
      Ejemplos: Agenda del médico
        | rol                     | función              |
        | Paciente                | Agenda del médico    |
        | Personal administrativo | Agenda del médico    |
        | Administrador           | Agenda del médico    |
        | Contabilidad            | Agenda del médico    |

      @HU-018 @CA-018-12 @HU-019 @CA-019-09 @BR-007
      Ejemplos: Atención médica e inasistencia
        | rol                     | función                     |
        | Personal administrativo | Registrar atención médica   |
        | Administrador           | Registrar atención médica   |
        | Paciente                | Marcar inasistencia         |
        | Contabilidad            | Marcar inasistencia         |

      @HU-020 @CA-020-11
      Ejemplos: Historial de citas
        | rol                     | función               |
        | Personal administrativo | Historial de citas    |
        | Contabilidad            | Historial de citas    |

      @HU-002 @CA-002-10 @BR-012 @HU-021 @CA-021-13 @HU-022 @CA-022-12 @HU-023 @CA-023-10
      Ejemplos: Reportes reservados a Administrador y Contabilidad
        | rol                     | función                          |
        | Paciente                | Reporte de citas                 |
        | Personal administrativo | Reporte de pacientes atendidos   |
        | Médico                  | Exportar reportes                |

    @BDD-ACC-002-02 @CA-002-02 @BR-010 @permisos @prioridad-alta
    Esquema del escenario: El menú muestra solo las opciones del rol
      Dado que el usuario con rol "<rol>" inició sesión
      Cuando se muestra su menú
      Entonces el menú contiene la opción "<permitida>"
      Pero el menú no contiene la opción "<no permitida>"

      Ejemplos:
        | rol                     | permitida                  | no permitida          |
        | Administrador           | Gestión de usuarios        | Reserva asistida      |
        | Personal administrativo | Reserva asistida           | Reporte de citas      |
        | Médico                  | Agenda del médico          | Gestión de médicos    |
        | Contabilidad            | Reporte de citas           | Buscar citas          |
        | Paciente                | Mis citas                  | Agenda del médico     |

    @BDD-ACC-002-03 @CA-002-03 @BR-010 @permisos @prioridad-alta
    Escenario: El acceso directo por dirección también se deniega
      Dado que el usuario con rol "Paciente" inició sesión
      Cuando abre directamente la dirección de la función "Gestión de médicos"
      Entonces el sistema deniega el acceso igual que si hubiera usado el menú

    @BDD-ACC-002-04 @CA-002-12 @HU-015 @CA-015-10 @HU-019 @CA-019-10 @permisos @prioridad-alta
    Esquema del escenario: Sin sesión se redirige al inicio de sesión
      Dado que una persona no ha iniciado sesión
      Cuando intenta abrir la función protegida "<función>"
      Entonces el sistema no muestra la función
      Y la dirige a la pantalla de inicio de sesión

      Ejemplos:
        | función               |
        | Mis citas             |
        | Marcar inasistencia   |
        | Gestión de usuarios   |

  Regla: La información clínica solo la ve el médico que atendió la cita (BR-006, BR-011)

    @BDD-ACC-002-05 @BR-011 @permisos @prioridad-alta
    Esquema del escenario: Otros roles no ven la información clínica
      Dado que la cita de "Ana Rojas" fue atendida por el médico "Luis Paz" con el diagnóstico "Faringitis"
      Y el usuario <usuario> inició sesión
      Cuando intenta ver la información clínica de esa cita
      Entonces el sistema deniega el acceso
      Y no se muestra el diagnóstico, la receta, las indicaciones, los exámenes ni el indicador de próxima visita

      @HU-002 @CA-002-05 @BR-006 @HU-018 @CA-018-09 @HU-016 @CA-016-09
      Ejemplos: Roles internos
        | usuario                                   |
        | con rol "Personal administrativo"         |
        | con rol "Administrador"                   |
        | con rol "Contabilidad"                    |

      @HU-002 @CA-002-08 @BR-007 @HU-018 @CA-018-09 @HU-017 @CA-017-08
      Ejemplos: Otro médico
        | usuario                                   |
        | del médico "Sara Vela"                    |

      @HU-018 @CA-018-09
      Ejemplos: El propio paciente
        | usuario                                   |
        | de la paciente "Ana Rojas"                |

    @BDD-ACC-002-06 @CA-002-06 @BR-011 @permisos @prioridad-alta
    Escenario: El Administrador no ve la información clínica aunque acceda al resto del sistema
      Dado que el usuario con rol "Administrador" inició sesión
      Cuando abre el detalle de una cita Atendida
      Entonces ve los datos no clínicos de la cita
      Pero no ve su información clínica

    @BDD-ACC-002-07 @CA-002-07 @CA-002-09 @HU-015 @CA-015-04 @BR-010 @BR-011 @permisos @prioridad-alta
    Escenario: El paciente solo ve sus propias citas y sin información clínica
      Dado que existen citas de los pacientes "Ana Rojas" y "Pedro Luna"
      Y una cita de "Ana Rojas" fue Atendida con información clínica
      Cuando "Ana Rojas" consulta sus citas
      Entonces solo ve citas de "Ana Rojas"
      Y ve fecha, centro, médico, especialidad y estado
      Pero no ve la información clínica

    @BDD-ACC-002-08 @CA-002-11 @BR-013 @permisos @prioridad-alta
    Escenario: Los reportes de Contabilidad no contienen información clínica
      Dado que existen citas Atendidas con información clínica
      Y el usuario con rol "Contabilidad" inició sesión
      Cuando genera un reporte de citas
      Entonces el resultado contiene solo cifras y listados sin información clínica
