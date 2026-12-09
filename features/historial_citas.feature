# language: es
# Fuentes: HU-020 (CA-01..CA-13), SRS FR-020, BR-008, BR-010, BR-011
# CA-04 (solo último año): archivar_registros.feature; CA-11: control_acceso_roles.feature;
# CA-13: transversal/rendimiento.feature
# "Sus pacientes" para el médico no está definido: CA-06 PENDIENTE (HALLAZGOS H-11)

@modulo-atencion-historial @HU-020 @FR-020
Característica: Consultar historial de citas
  Como paciente, médico o Administrador
  Quiero consultar las citas pasadas
  Para dar seguimiento a la atención

  Antecedentes:
    Dado que la fecha y hora actual del sistema es "22/03/2027 12:00" en la zona "America/La_Paz"
    Y existen estas citas:
      | paciente   | médico    | fecha      | hora  | estado       | diagnóstico   |
      | Ana Rojas  | Luis Paz  | 01/03/2027 | 09:00 | Atendida     | Faringitis    |
      | Ana Rojas  | Sara Vela | 05/03/2027 | 10:00 | Atendida     | Dermatitis    |
      | Ana Rojas  | Luis Paz  | 08/03/2027 | 09:00 | Cancelada    |               |
      | Ana Rojas  | Luis Paz  | 10/03/2027 | 09:00 | No asistió   |               |
      | Ana Rojas  | Sara Vela | 12/03/2027 | 10:00 | Reprogramada |               |
      | Ana Rojas  | Luis Paz  | 29/03/2027 | 09:00 | Confirmada   |               |
      | Pedro Luna | Luis Paz  | 02/03/2027 | 09:30 | Atendida     | Gastritis     |

  Regla: El paciente ve solo su historial de citas pasadas, sin información clínica (BR-010, BR-011)

    @BDD-ATH-020-01 @CA-020-01 @CA-020-02 @CA-020-03 @CA-020-05 @CA-020-09 @positivo @prioridad-media
    Escenario: El paciente consulta su historial
      Dado que la paciente "Ana Rojas" inició sesión
      Cuando consulta su historial
      Entonces ve 5 citas pasadas, todas de "Ana Rojas"
      Y cada cita muestra fecha, centro, médico, especialidad y estado
      Y aparecen los estados "Atendida", "Cancelada", "No asistió" y "Reprogramada"
      Y no aparece la cita futura del "29/03/2027"
      Y no se muestra ningún diagnóstico, receta, indicación ni examen

    @BDD-ATH-020-02 @CA-020-12 @BR-010 @permisos @prioridad-media
    Escenario: El paciente no accede al historial de otro paciente
      Dado que la paciente "Ana Rojas" inició sesión
      Cuando intenta ver el historial de "Pedro Luna"
      Entonces el sistema deniega el acceso

    @BDD-ATH-020-03 @CA-020-10 @negativo @prioridad-media
    Escenario: Historial vacío
      Dado que el paciente "Carlos Mena" no tiene citas pasadas
      Y el paciente "Carlos Mena" inició sesión
      Cuando consulta su historial
      Entonces el sistema informa que no hay citas en el historial

  Regla: El médico ve la información clínica solo de las citas que atendió (BR-011)

    @BDD-ATH-020-04 @CA-020-06 @CA-020-07 @BR-011 @permisos @prioridad-media @pendiente-validacion
    Escenario: El médico consulta el historial de su paciente
      Dado que el médico "Luis Paz" inició sesión
      Cuando consulta el historial de "Ana Rojas"
      Entonces ve las citas pasadas de "Ana Rojas" con su estado
      Y ve el diagnóstico "Faringitis" de la cita que él atendió
      Pero no ve el diagnóstico "Dermatitis" de la cita atendida por "Sara Vela"

  Regla: El Administrador consulta todo el historial sin información clínica (BR-011)

    @BDD-ATH-020-05 @CA-020-08 @BR-011 @permisos @prioridad-media
    Escenario: El Administrador consulta el historial de cualquier paciente
      Dado que el usuario con rol "Administrador" inició sesión
      Cuando consulta el historial de "Pedro Luna"
      Entonces ve la cita pasada del "02/03/2027" con estado "Atendida"
      Pero no ve el diagnóstico "Gastritis" ni ninguna otra información clínica
