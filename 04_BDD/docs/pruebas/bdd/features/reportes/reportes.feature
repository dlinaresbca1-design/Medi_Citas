# language: es
# Fuentes: HU-021 (CA-01..CA-14), HU-022 (CA-01..CA-13), HU-023 (CA-01..CA-12)
# SRS: FR-021, FR-022, FR-023, BR-012, BR-013, A-02, 6.3 (formato de fecha y hora)
# Roles: control_acceso_roles.feature; archivadas: archivar_registros.feature; tiempos: transversal/rendimiento.feature
# Categorías "programadas" y "pendientes" y el estado Reprogramada en FR-021: sin definir (HALLAZGOS H-01, H-02)

@modulo-reportes @HU-021 @HU-022 @HU-023 @FR-021 @FR-022 @FR-023
Característica: Reportes de citas y de pacientes atendidos
  Como Administrador o Contabilidad
  Quiero generar y exportar reportes sin información clínica
  Para dar seguimiento a la atención

  Antecedentes:
    Dado que la fecha y hora actual del sistema es "31/03/2027 18:00" en la zona "America/La_Paz"
    Y existen estas citas:
      | paciente    | médico    | especialidad | centro       | fecha      | estado       |
      | Ana Rojas   | Luis Paz  | Pediatría    | Centro Sur   | 01/03/2027 | Atendida     |
      | Ana Rojas   | Luis Paz  | Pediatría    | Centro Sur   | 03/03/2027 | Atendida     |
      | Pedro Luna  | Luis Paz  | Pediatría    | Centro Sur   | 01/03/2027 | Atendida     |
      | Rosa Quispe | Sara Vela | Dermatología | Centro Norte | 01/03/2027 | Atendida     |
      | Juan Mamani | Sara Vela | Dermatología | Centro Norte | 02/03/2027 | Cancelada    |
      | Eva Torrez  | Luis Paz  | Pediatría    | Centro Sur   | 02/03/2027 | No asistió   |
      | Lucía Cruz  | Sara Vela | Dermatología | Centro Norte | 15/03/2027 | Atendida     |
    Y todas las citas Atendidas tienen información clínica registrada

  Regla: El reporte de citas cuenta y lista las citas que cumplen los filtros (FR-021)

    @BDD-REP-021-01 @HU-021 @CA-021-01 @CA-021-02 @CA-021-03 @positivo @prioridad-media
    Escenario: Reporte de citas por rango de fechas
      Dado que el usuario con rol "Contabilidad" inició sesión
      Cuando genera el reporte de citas del "01/03/2027" al "07/03/2027"
      Entonces el reporte muestra 4 citas "Atendida", 1 "Cancelada" y 1 "No asistió"
      Y el listado contiene las 6 citas del rango con sus datos no clínicos

    @BDD-REP-021-02 @HU-021 @CA-021-04 @CA-021-05 @CA-021-06 @CA-021-07 @CA-021-08 @positivo @prioridad-media
    Esquema del escenario: Reporte de citas con filtros
      Dado que el usuario con rol "Administrador" inició sesión
      Cuando genera el reporte de citas del "01/03/2027" al "31/03/2027" con <filtros>
      Entonces el reporte incluye exactamente <cantidad> citas
      Y todas cumplen <filtros>

      Ejemplos:
        | filtros                                             | cantidad |
        | el centro "Centro Norte"                            | 3        |
        | el médico "Luis Paz"                                | 4        |
        | la especialidad "Dermatología"                      | 3        |
        | el estado "Atendida"                                | 5        |
        | el centro "Centro Sur" y el estado "Atendida"       | 3        |

    @BDD-REP-021-03 @HU-021 @CA-021-10 @limite @prioridad-media
    Escenario: Rango sin citas
      Dado que el usuario con rol "Contabilidad" inició sesión
      Cuando genera el reporte de citas del "01/02/2027" al "28/02/2027"
      Entonces el reporte se muestra vacío con todas las cantidades en cero

    @BDD-REP-021-04 @HU-021 @CA-021-11 @negativo @prioridad-media
    Escenario: Rango de fechas inválido
      Dado que el usuario con rol "Contabilidad" inició sesión
      Cuando intenta generar el reporte de citas del "31/03/2027" al "01/03/2027"
      Entonces el sistema indica que el rango no es válido
      Y no genera el reporte

  Regla: El reporte de pacientes atendidos cuenta pacientes distintos con cita Atendida (FR-022)

    @BDD-REP-022-01 @HU-022 @CA-022-01 @CA-022-05 @CA-022-06 @CA-022-07 @positivo @prioridad-media
    Escenario: Reporte diario de pacientes atendidos
      Dado que el usuario con rol "Administrador" inició sesión
      Cuando genera el reporte de pacientes atendidos del día "01/03/2027"
      Entonces muestra 2 pacientes en "Centro Sur", 1 en "Centro Norte" y 3 en total

    @BDD-REP-022-02 @HU-022 @CA-022-01 @limite @prioridad-media
    Escenario: Doce citas Atendidas de once pacientes distintos en un día
      Dado que el "10/03/2027" hay 12 citas Atendidas de 11 pacientes distintos
      Y el usuario con rol "Contabilidad" inició sesión
      Cuando genera el reporte de pacientes atendidos del día "10/03/2027"
      Entonces el total es 11 pacientes

    @BDD-REP-022-03 @HU-022 @CA-022-02 @CA-022-03 @CA-022-04 @positivo @prioridad-media @pendiente-validacion
    Esquema del escenario: Reporte semanal y mensual sin duplicar pacientes
      Dado que el usuario con rol "Contabilidad" inició sesión
      Cuando genera el reporte de pacientes atendidos del período <período>
      Entonces el total es <total> pacientes
      Y "Ana Rojas" se cuenta una sola vez

      Ejemplos:
        | período                              | total |
        | semana del "01/03/2027" al "07/03/2027" | 3     |
        | mes de "marzo de 2027"               | 4     |

    @BDD-REP-022-04 @HU-022 @CA-022-08 @limite @prioridad-media
    Escenario: Período sin atenciones
      Dado que el usuario con rol "Administrador" inició sesión
      Cuando genera el reporte de pacientes atendidos del día "02/03/2027"
      Entonces todas las cantidades son cero

    @BDD-REP-022-05 @HU-022 @CA-022-10 @negativo @prioridad-media
    Esquema del escenario: Período no indicado o inválido
      Dado que el usuario con rol "Administrador" inició sesión
      Cuando intenta generar el reporte de pacientes atendidos con <período>
      Entonces el sistema indica el error
      Y no genera el reporte

      Ejemplos:
        | período                    |
        | el período vacío           |
        | la fecha "31/02/2027"      |

  Regla: Ningún reporte ni exportación contiene información clínica (BR-013)

    @BDD-REP-021-05 @BR-013 @permisos @prioridad-alta
    Esquema del escenario: Reportes y archivos sin información clínica
      Dado que el usuario con rol "<rol>" inició sesión
      Cuando <acción>
      Entonces no aparece diagnóstico, receta, indicaciones, exámenes ni indicador de próxima visita

      @HU-021 @CA-021-09
      Ejemplos: Reporte de citas
        | rol           | acción                                                                |
        | Administrador | genera el reporte de citas del "01/03/2027" al "31/03/2027"           |
        | Contabilidad  | genera el reporte de citas del "01/03/2027" al "31/03/2027"           |

      @HU-022 @CA-022-09
      Ejemplos: Reporte de pacientes atendidos
        | rol           | acción                                                   |
        | Contabilidad  | genera el reporte de pacientes atendidos del mes de marzo de 2027 |

      @HU-023 @CA-023-06
      Ejemplos: Archivo exportado
        | rol           | acción                                                      |
        | Contabilidad  | exporta a PDF el reporte de citas de marzo de 2027          |
        | Administrador | exporta a Excel el reporte de citas de marzo de 2027        |

  Regla: El archivo exportado contiene exactamente lo que muestra la pantalla (FR-023)

    @BDD-REP-023-01 @HU-023 @CA-023-01 @CA-023-02 @CA-023-03 @CA-023-05 @CA-023-11 @positivo @prioridad-media
    Esquema del escenario: Exportar el reporte de citas
      Dado que el usuario con rol "Contabilidad" generó el reporte de citas de marzo de 2027 con el centro "Centro Sur"
      Cuando lo exporta a <formato>
      Entonces se descarga un archivo <formato>
      Y el archivo contiene las mismas cantidades por categoría y las mismas filas que la pantalla
      Y el archivo no incluye citas del "Centro Norte"
      Y las citas y el reporte en pantalla permanecen sin cambios

      Ejemplos:
        | formato |
        | PDF     |
        | Excel   |

    @BDD-REP-023-02 @HU-023 @CA-023-04 @positivo @prioridad-media
    Escenario: Exportar el reporte de pacientes atendidos
      Dado que el usuario con rol "Administrador" generó el reporte de pacientes atendidos del día "01/03/2027"
      Cuando lo exporta a PDF
      Entonces el archivo contiene 2 pacientes en "Centro Sur", 1 en "Centro Norte" y 3 en total

    @BDD-REP-023-03 @HU-023 @CA-023-07 @limite @prioridad-media
    Escenario: Exportar un reporte vacío
      Dado que el usuario con rol "Contabilidad" generó el reporte de citas de febrero de 2027
      Cuando lo exporta a Excel
      Entonces el archivo tiene todas las cantidades en cero y ninguna fila en el listado

    @BDD-REP-023-04 @HU-023 @CA-023-08 @negativo @prioridad-media
    Escenario: Exportar sin haber generado un reporte
      Dado que el usuario con rol "Contabilidad" inició sesión y no generó ningún reporte
      Cuando intenta exportar
      Entonces el sistema indica que primero debe generar un reporte
      Y no se descarga ningún archivo

    @BDD-REP-023-05 @HU-023 @CA-023-09 @positivo @prioridad-media
    Escenario: Formato de fecha y hora del archivo exportado
      Dado que el usuario con rol "Administrador" generó el reporte de citas de marzo de 2027
      Cuando lo exporta a PDF
      Entonces las fechas aparecen con el formato "dd/mm/aaaa"
      Y las horas aparecen en formato de 24 horas en la zona "America/La_Paz"
