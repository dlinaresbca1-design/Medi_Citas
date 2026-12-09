# language: es
# Fuentes: PRD v1.3 sección 3.8 (RF-26, RF-27, RF-28 y mejora de RF-17), HU-017 (CA-13, CA-14), HU-026, HU-027, HU-028
# Mejoras sugeridas en la revisión del segundo parcial. Pruebas automatizadas equivalentes en
# 05_APP/backend/tests/Feature/Mejoras/ (RecordatorioCitaTest, ListaEsperaTest, AgendaDelDiaTest, InasistenciasTest).

@modulo-mejoras @could
Característica: Mejoras v1.3 de MediCita
  Como centro médico
  Quiero recordar las citas, aprovechar las franjas que se liberan y medir las inasistencias
  Para reducir las faltas de los pacientes y organizar mejor las agendas

  Antecedentes:
    Dado que "Luis Paz" atiende Pediatría en el "Centro Sur" los lunes y martes de "08:00" a "12:00" con franjas de 30 minutos

  Regla: Recordatorio por correo el día anterior a la cita (RF-26)

    @BDD-MEJ-026-01 @HU-026 @RF-26 @CA-026-01 @CA-026-02 @positivo
    Escenario: Recordatorio de las citas confirmadas de mañana
      Dado que la fecha y hora actual del sistema es "21/03/2027 18:00" en la zona "America/La_Paz"
      Y "Ana Rojas" tiene una cita "Confirmada" con "Luis Paz" el "22/03/2027" a las "10:00"
      Y "Pedro Luna" tiene una cita "Cancelada" con "Luis Paz" el "22/03/2027" a las "10:30"
      Y "Pedro Luna" tiene una cita "Confirmada" con "Luis Paz" el "23/03/2027" a las "09:00"
      Cuando se ejecuta el envío diario de recordatorios
      Entonces "Ana Rojas" recibe un correo con la fecha "22/03/2027", la hora "10:00", el médico y el centro de su cita
      Y "Pedro Luna" no recibe ningún recordatorio

    @BDD-MEJ-026-02 @HU-026 @RF-26 @CA-026-03 @negativo
    Escenario: El recordatorio no se repite
      Dado que "Ana Rojas" ya recibió el recordatorio de su cita del "22/03/2027" a las "10:00"
      Cuando el envío diario de recordatorios se ejecuta otra vez
      Entonces no se envía un segundo correo a "Ana Rojas"

    @BDD-MEJ-026-03 @HU-026 @RF-26 @CA-026-04 @borde
    Escenario: Paciente sin correo
      Dado que el paciente "Rosa Ticona" no tiene correo registrado
      Y tiene una cita "Confirmada" con "Luis Paz" el "22/03/2027" a las "11:00"
      Cuando se ejecuta el envío diario de recordatorios del "21/03/2027"
      Entonces no se envía ningún correo
      Y el resumen del proceso indica "0 enviados, 1 sin correo, 0 fallidos"

  Regla: Lista de espera cuando no hay franjas libres (RF-27)

    @BDD-MEJ-027-01 @HU-027 @RF-27 @CA-027-01 @positivo
    Escenario: Anotarse cuando el médico no tiene franjas libres
      Dado que todas las franjas de "Luis Paz" del "22/03/2027" están ocupadas
      Y la paciente "Ana Rojas" inició sesión
      Cuando se anota en la lista de espera de "Luis Paz" para el "22/03/2027"
      Entonces su inscripción queda "En espera"
      Y aparece en su página "Lista de espera"

    @BDD-MEJ-027-02 @HU-027 @RF-27 @CA-027-02 @negativo
    Esquema del escenario: Inscripciones no permitidas
      Dado que todas las franjas de "Luis Paz" del "22/03/2027" están ocupadas
      Y la paciente "Ana Rojas" inició sesión
      Cuando intenta anotarse en la lista de espera de "Luis Paz" para el "<fecha>"
      Entonces el sistema rechaza la inscripción con el mensaje "<mensaje>"

      Ejemplos:
        | caso                    | fecha      | mensaje                                                   |
        | hay franjas libres      | 23/03/2027 | Todavía hay franjas libres ese día: reserve directamente. |
        | el médico no atiende    | 24/03/2027 | El médico no atiende ese día.                             |
        | fecha pasada            | 15/03/2027 | No puede anotarse para una fecha pasada.                  |

    @BDD-MEJ-027-03 @HU-027 @RF-27 @CA-027-03 @positivo
    Escenario: Al cancelar una cita se avisa a la lista de espera
      Dado que todas las franjas de "Luis Paz" del "22/03/2027" están ocupadas
      Y "Ana Rojas" y "Pedro Luna", en ese orden, están en la lista de espera de "Luis Paz" para el "22/03/2027"
      Cuando el Personal administrativo cancela la cita de las "10:00" de ese día
      Entonces "Ana Rojas" y "Pedro Luna" reciben un correo que avisa que se liberó la franja de las "10:00"
      Y sus inscripciones quedan "Avisado: hay una franja libre"

    @BDD-MEJ-027-04 @HU-027 @RF-27 @CA-027-04 @BR-001 @positivo
    Escenario: La franja liberada no se reserva sola
      Dado que "Ana Rojas" fue avisada de que se liberó la franja de las "10:00" del "22/03/2027" con "Luis Paz"
      Entonces "Ana Rojas" todavía no tiene cita ese día
      Cuando "Ana Rojas" reserva esa franja
      Entonces la cita queda "Confirmada"
      Y su inscripción queda "Cita reservada"

    @BDD-MEJ-027-05 @HU-027 @RF-27 @CA-027-05 @positivo
    Escenario: Reprogramar también libera la franja
      Dado que "Ana Rojas" está en la lista de espera de "Luis Paz" para el "22/03/2027"
      Cuando el Personal administrativo reprograma la cita de las "11:30" de ese día al "23/03/2027" a las "09:00"
      Entonces "Ana Rojas" recibe el aviso de la franja liberada de las "11:30"

    @BDD-MEJ-027-06 @HU-027 @RF-27 @CA-027-06 @BR-010 @negativo
    Escenario: Retirarse de la lista de espera
      Dado que "Ana Rojas" está en la lista de espera de "Luis Paz" para el "22/03/2027"
      Cuando "Pedro Luna" intenta retirar la inscripción de "Ana Rojas"
      Entonces el sistema deniega la operación
      Cuando "Ana Rojas" se retira de la lista
      Entonces su inscripción queda "Retirado de la lista"
      Y al cancelarse una cita de ese día no recibe ningún aviso

  Regla: Agenda del día del médico (mejora de RF-17)

    @BDD-MEJ-017-01 @HU-017 @RF-17 @CA-017-13 @positivo
    Escenario: Resumen del día y siguiente paciente
      Dado que la fecha y hora actual del sistema es "22/03/2027 09:10" en la zona "America/La_Paz"
      Y "Luis Paz" tiene ese día una cita "Atendida" a las "08:00", "Confirmada" a las "09:00", "Confirmada" a las "10:00" y "Cancelada" a las "11:00"
      Cuando "Luis Paz" abre su agenda del "22/03/2027"
      Entonces ve "2 por atender", "1 atendida", "0 no asistió" y "1 cancelada o reprogramada"
      Y la cita de las "09:00" aparece destacada como "Siguiente"

    @BDD-MEJ-017-02 @HU-017 @RF-17 @CA-017-14 @positivo
    Escenario: Marcar una inasistencia actualiza el resumen
      Dado que la fecha y hora actual del sistema es "22/03/2027 09:10" en la zona "America/La_Paz"
      Y "Luis Paz" tiene ese día una cita "Confirmada" a las "09:00" y otra "Confirmada" a las "10:00"
      Cuando "Luis Paz" marca como "No asistió" la cita de las "09:00" desde su agenda
      Entonces el resumen muestra "1 por atender" y "1 no asistió"
      Y la cita de las "10:00" aparece destacada como "Siguiente"

  Regla: Indicador de inasistencias por especialidad y médico (RF-28)

    @BDD-MEJ-028-01 @HU-028 @RF-28 @CA-028-01 @positivo
    Escenario: Tasa de inasistencias por especialidad y por médico
      Dado que en marzo de 2027 "Luis Paz" (Pediatría) tiene 3 citas "Atendida" y 1 "No asistió"
      Y "Raúl Soto" (Cardiología) tiene 1 cita "Atendida", 1 "No asistió" y 1 "Cancelada"
      Y el Administrador inició sesión
      Cuando genera el indicador de inasistencias del "01/03/2027" al "31/03/2027"
      Entonces la tasa total es "33,3 %"
      Y "Cardiología" aparece primero con "50 %" y "Pediatría" después con "25 %"

    @BDD-MEJ-028-02 @HU-028 @RF-28 @CA-028-02 @positivo
    Escenario: Filtrar el indicador por centro
      Dado que hay citas cerradas en el "Centro Sur" y en el "Centro Norte"
      Y el usuario con rol "Contabilidad" inició sesión
      Cuando genera el indicador de marzo de 2027 solo para el "Centro Sur"
      Entonces solo se cuentan las citas del "Centro Sur"

    @BDD-MEJ-028-03 @HU-028 @RF-28 @CA-028-03 @BR-012 @negativo
    Esquema del escenario: Solo Administrador y Contabilidad ven el indicador
      Dado que el usuario con rol "<rol>" inició sesión
      Cuando intenta ver el indicador de inasistencias
      Entonces el sistema deniega el acceso

      Ejemplos:
        | rol                     |
        | Paciente                |
        | Personal administrativo |
        | Médico                  |
