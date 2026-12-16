# language: es
# Fuentes: HU-029 (CA-01..CA-08), PRD v1.5 RF-29, BR-014; DS 2750, DS 5483 y DS 5521
# Pruebas automatizadas equivalentes: 05_APP/backend/tests/Feature/Mejoras/FeriadosTest.php

@modulo-feriados @HU-029 @RF-29 @BR-014 @must
Característica: Feriados de Bolivia
  Como centro médico
  Quiero que el sistema use el calendario de feriados de Bolivia
  Para que nadie reserve ni reprograme citas en días en que los centros no atienden

  Antecedentes:
    Dado que los centros médicos están en el departamento "La Paz"
    Y "Luis Paz" atiende los lunes, martes y viernes de "08:00" a "12:00"

  Regla: El calendario sigue el DS 2750, con traslado al lunes (DS 5483) y cambios decretados

    @BDD-FER-029-01 @CA-029-01 @positivo
    Escenario: Feriados de 2027 en La Paz
      Cuando el sistema calcula los feriados de 2027
      Entonces son feriados el "01/01", "22/01", "08/02", "09/02", "26/03", "01/05", "27/05", "21/06", "16/07", "06/08", "02/11" y "25/12"

    @BDD-FER-029-02 @CA-029-02 @borde
    Esquema del escenario: Traslado al lunes cuando el feriado cae en domingo
      Cuando el sistema calcula los feriados de <año>
      Entonces el "<domingo>" no es feriado
      Y el "<lunes>" es feriado por "<feriado>"

      Ejemplos:
        | año  | domingo    | lunes      | feriado                             |
        | 2028 | 16/07/2028 | 17/07/2028 | Efeméride departamental de La Paz   |
        | 2028 | 06/08/2028 | 07/08/2028 | Día de la Independencia de Bolivia  |
        | 2031 | 02/11/2031 | 03/11/2031 | Día de Todos los Difuntos           |

    @BDD-FER-029-03 @CA-029-03 @positivo
    Escenario: Cambios decretados por el DS 5521 en 2026
      Cuando el sistema calcula los feriados de 2026
      Entonces el "22/01/2026" no es feriado
      Y son feriados el "23/01/2026", el "05/06/2026", el "22/06/2026" y el "07/08/2026"

  Regla: En un feriado el centro está cerrado (BR-014)

    @BDD-FER-029-04 @CA-029-04 @negativo
    Esquema del escenario: Nadie reserva en un feriado
      Dado que la fecha y hora actual del sistema es "20/03/2027 08:00" en la zona "America/La_Paz"
      Y <actor> inició sesión
      Cuando intenta reservar con "Luis Paz" el "26/03/2027" a las "09:00"
      Entonces el sistema rechaza la reserva con el mensaje "El 26/03/2027 es feriado (Viernes Santo): los centros no atienden ese día. Elija otra fecha."
      Y no se registra ninguna cita

      Ejemplos:
        | actor                                        |
        | la paciente "Ana Rojas"                      |
        | el usuario con rol "Personal administrativo" |

    @BDD-FER-029-05 @CA-029-05 @negativo
    Escenario: Un feriado no tiene franjas y aparece deshabilitado
      Dado que la paciente "Ana Rojas" inició sesión
      Cuando consulta la disponibilidad de "Luis Paz" el "26/03/2027"
      Entonces no se muestra ninguna franja
      Y se indica que es feriado por "Viernes Santo"
      Y el calendario muestra el "26/03/2027" deshabilitado

    @BDD-FER-029-06 @CA-029-06 @negativo
    Escenario: No se reprograma ni se anota en la lista de espera para un feriado
      Dado que "Ana Rojas" tiene una cita "Confirmada" con "Luis Paz" el "22/03/2027" a las "10:00"
      Cuando el Personal administrativo intenta reprogramarla al "26/03/2027" a las "09:00"
      Entonces el sistema lo rechaza y la cita sigue "Confirmada"
      Y "Pedro Luna" tampoco puede anotarse en la lista de espera de "Luis Paz" para el "26/03/2027"

  Regla: El Administrador registra los cambios decretados cada año

    @BDD-FER-029-07 @CA-029-07 @positivo
    Escenario: Registrar y desactivar un feriado decretado
      Dado que "Ana Rojas" tiene una cita "Confirmada" con "Luis Paz" el "23/03/2027" a las "10:00"
      Y el Administrador inició sesión
      Cuando registra el "23/03/2027" como feriado adicional
      Entonces se le avisa que hay 1 cita confirmada ese día por reprogramar
      Y nadie puede reservar el "23/03/2027"
      Cuando desactiva ese cambio
      Entonces el "23/03/2027" vuelve a ser día hábil

    @BDD-FER-029-08 @CA-029-08 @BR-012 @negativo
    Esquema del escenario: Validaciones y permisos de la gestión de feriados
      Dado que <usuario> inició sesión
      Cuando intenta <acción>
      Entonces el sistema la rechaza con "<resultado>"

      Ejemplos:
        | usuario                                      | acción                                       | resultado                                                  |
        | el Administrador                             | anular el "24/03/2027", que no es feriado    | Esa fecha no es un feriado de ley: no hay nada que anular. |
        | el Administrador                             | agregar el "25/12/2027" como adicional       | Esa fecha ya es feriado por ley.                           |
        | la paciente "Ana Rojas"                      | ver la gestión de feriados                   | acceso denegado                                            |
        | el usuario con rol "Personal administrativo" | registrar un feriado                         | acceso denegado                                            |
