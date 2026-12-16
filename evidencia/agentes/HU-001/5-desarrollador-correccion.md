# HU-001 · 5. Agente desarrollador, corrección · commit dcbadc2

| Motivo del rechazo | Corrección |
|---|---|
| CRITICA: byte nulo | El login valida el formato del nombre antes de calcular cualquier clave; misma respuesta exista o no la cuenta |
| ALTA: `BloqueoCaptchaTest` con cupos antiguos | Lee `AppServiceProvider::PETICIONES_POR_MINUTO` |
| MEDIA: denegación de servicio al titular | Cookie cifrada de dispositivo conocido con 10 fallos por hora; la espera general sube a 180 s: 90 + 10 = 100 |
| MEDIA: IP no fiable | `TRUSTED_PROXIES`; vacía = ninguno, y `*` impide arrancar |
| BAJA | Cookie `Secure` con variable vacía, candado de 2 s, limpieza diaria de caché, 422 en listas, rechazo de hashes en la política común, tope en `atacar()` |

| Comando | Resultado |
|---|---|
| PHPUnit completo | 322 de 322 |
| BDD `@HU-001`, `@HU-003`, `@HU-004`, `@HU-024` | 15, 19, 15 y 16 en verde |
| `alcance.py --base proyecto-final` | Dentro del alcance |
| Semgrep en `config` y `app` | 0 hallazgos (antes 2) |
| API real: `u0\0…` con la clave correcta | 422 |
| API real: titular en espera, sin cookie y con cookie | 429 y 200 |

**Límite que declaró:** en un dispositivo nuevo, sin la cookie, un ataque sostenido todavía puede dejar fuera al titular.
