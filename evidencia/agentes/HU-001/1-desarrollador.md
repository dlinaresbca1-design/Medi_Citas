# HU-001 · 1. Agente desarrollador · commit d67d3e3

Encargo: hallazgos 1, 2, 4 y 6 de la revisión de seguridad de HU-004, más la cookie `Secure`, CORS y las cabeceras de la API.

| # | Criterio | Cómo quedó |
|---|---|---|
| 1 | Fuerza bruta por cuenta | 5 fallos libres por cuenta e IP; luego 5, 10, 20, 40 y 60 s. Con 70 fallos en una hora desde cualquier IP, 120 s entre intentos. Peor caso: 100 por hora. Sin bloqueo rígido. Un usuario inexistente responde igual |
| 2 | IP compartida | `login` y `captcha` pasan a 120 peticiones por minuto e IP |
| 3 | Sesión abierta | Las rutas públicas cuentan siempre por IP |
| 4 | Autorregistro | Bloqueo, captcha y después consulta de datos existentes |
| 5 | Bloqueo del captcha | 15 minutos desde el quinto fallo |
| 6 | Cookie | `Secure` por defecto en producción |
| 7 | Cabeceras | `nosniff`, `DENY`, `Referrer-Policy`, `no-store`; sin CORS ni `X-Powered-By` |

| Comando | Resultado |
|---|---|
| PHPUnit completo | 250 de 250 (antes 222) |
| BDD `@HU-001`, `@HU-004`, `@HU-024` | 15, 15 y 16 en verde |
| 40 fallos simultáneos a una cuenta | Solo 5 comprobados, 35 con 429 |
| 60 accesos correctos simultáneos desde una IP | Los 60 con 200 |

**Riesgos que declaró:** un ataque sostenido puede hacer esperar al titular hasta 120 s; el bloqueo del captcha sigue siendo rígido por IP; detrás de un proxy hay que configurar los proxies de confianza.
