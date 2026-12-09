# language: es
# Fuentes: NFR-002 (valor [PR] propuesto en el SRS); criterios "Tiempo de respuesta" de
# HU-010 CA-10, HU-015 CA-11, HU-016 CA-13, HU-017 CA-12, HU-020 CA-13, HU-021 CA-14,
# HU-022 CA-13, HU-023 CA-12
# NFR-001 (5 minutos) se verifica en citas/reservar_cita.feature (BDD-CIT-011-02)
# Verificación prevista: prueba de carga con 30 usuarios simultáneos (SRS 7.1), no prueba funcional

@transversal @no-funcional @rendimiento @NFR-002 @pendiente-validacion
Característica: Tiempo de respuesta en uso normal
  Como usuario de MediCita
  Quiero que las consultas respondan rápido
  Para completar mis tareas sin esperas

  Antecedentes:
    Dado que el sistema está en uso normal con 30 usuarios simultáneos

  Regla: Las consultas y operaciones responden en un máximo de 3 segundos (NFR-002)

    @BDD-TRV-002-01 @prioridad-media
    Esquema del escenario: Tiempo máximo de respuesta por operación
      Cuando el usuario con rol "<rol>" ejecuta "<operación>"
      Entonces la respuesta completa llega en un máximo de 3 segundos

      @HU-010 @CA-010-10
      Ejemplos: Disponibilidad
        | rol      | operación                  |
        | Paciente | Consultar disponibilidad   |

      @HU-015 @CA-015-11
      Ejemplos: Mis citas
        | rol      | operación   |
        | Paciente | Mis citas   |

      @HU-016 @CA-016-13
      Ejemplos: Búsqueda de citas
        | rol                     | operación      |
        | Personal administrativo | Buscar citas   |

      @HU-017 @CA-017-12
      Ejemplos: Agenda
        | rol    | operación           |
        | Médico | Agenda del médico   |

      @HU-020 @CA-020-13
      Ejemplos: Historial
        | rol      | operación            |
        | Paciente | Historial de citas   |

      @HU-021 @CA-021-14
      Ejemplos: Reporte de citas
        | rol          | operación          |
        | Contabilidad | Reporte de citas   |

      @HU-022 @CA-022-13
      Ejemplos: Reporte de pacientes atendidos
        | rol           | operación                        |
        | Administrador | Reporte de pacientes atendidos   |

      @HU-023 @CA-023-12
      Ejemplos: Exportación
        | rol          | operación                 |
        | Contabilidad | Exportar reporte a Excel  |
