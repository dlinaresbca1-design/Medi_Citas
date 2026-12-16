# ADR-008: Límite de contraseñas por cuenta, con dispositivo conocido

- **Estado:** Propuesta. Está implementada en HU-001; falta que el estudiante la acepte junto con su riesgo residual (SEC-14)
- **Documentada:** 16/12/2026

## Contexto

Nadie debe poder probar más de 100 contraseñas por hora contra una cuenta (ASVS 2.2.1), aunque use muchas IP. A la vez, un ataque no debe dejar fuera al titular, y todo un centro médico sale a Internet por la misma IP.

## Decisión

**Contar los fallos por cuenta y obligar a esperar, sin bloquearla nunca.** Los dispositivos donde el titular ya entró tienen un cupo aparte (`LimiteContrasenas`, `DispositivoConocido`).

| Origen del fallo | Regla |
|---|---|
| Misma cuenta y misma IP | 5 fallos libres; después, 5, 10, 20, 40 y 60 s de espera |
| Misma cuenta, cualquier IP | Con 70 fallos en la última hora, 180 s entre intentos: 90 por hora como máximo |
| Dispositivo conocido | 10 fallos por hora sin espera; agotados, se aplican las reglas anteriores |

El total es 90 + 10 = 100. Un acceso correcto no borra los fallos, y una cuenta inexistente se comporta igual.

El dispositivo se reconoce por la cookie `dispositivo_conocido`, que se entrega solo tras un acceso correcto. Va cifrada, es `HttpOnly`, vale 90 días, se envía solo a `/api/login` y recuerda hasta 10 cuentas. No da acceso.

Además, cada IP admite 120 inicios de sesión por minuto.

## Alternativas consideradas

| Alternativa | Por qué no |
|---|---|
| Limitar solo por IP, como antes de HU-001 | Cambiar de IP renueva el límite, y un centro que comparte IP se queda sin entrar. |
| Bloquear la cuenta tras varios fallos | Cualquiera podría bloquear a otra persona con solo conocer su usuario. |
| Solo la espera por cuenta (primera versión, 120 s) | El atacante reinicia la espera en cada plazo. En la simulación de 2 horas del agente de pruebas, el titular no pudo entrar en 29 de 60 intentos. |

## Consecuencias

**A favor**

- En la simulación de 3 horas del agente de pruebas, el titular entró las 60 veces desde su dispositivo, y hubo como máximo 98 fallos en una hora.
- Lo cubren `FuerzaBrutaTest` y `EvasionLimiteContrasenasTest`.

**En contra**

- Desde un dispositivo nuevo, un ataque sostenido con varias IP puede dejar fuera al titular mientras dure: en la misma simulación no entró ninguna de las 60 veces (SEC-14). Se propuso entregar la cookie también al restablecer la contraseña; no está hecho.
- Cambiar la contraseña no anula la cookie, y los 10 fallos se comparten entre todos los dispositivos conocidos de la cuenta (SEC-17).
- Depende de conocer la IP real: detrás de un proxy hay que configurar `TRUSTED_PROXIES` (SEC-18).
- Un solo equipo puede agotar los 120 inicios por minuto de la IP de su centro; habría que limitarlo en el proxy de entrada.
- Cada nombre probado deja una fila en la tabla `cache`: la tarea `cache:limpiar-vencida` la borra a las 03:00 cuando vence.
