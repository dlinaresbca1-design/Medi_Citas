# Hallazgos de seguridad

Estado: **Corregido**, **Abierto** (con plan) o **Decisión pendiente** (solo el estudiante puede aceptar un riesgo).

| ID | Hallazgo | Severidad | Detectado por | Estado |
|---|---|---|---|---|
| SEC-01 | Contraseña del administrador escrita en el código, en un repositorio público | Crítica | Revisión del código | Corregido en HU-003 y borrada del historial el 17/12/2026 |
| SEC-02 | Las rutas públicas compartían un contador: cargar el captcha agotaba el login | Media | Escenario `@BDD-PAC-004-05` y pruebas E2E | Corregido en HU-004 |
| SEC-03 | Sin límite de contraseñas fallidas por cuenta, evitable con una sesión abierta | Media | Agente de seguridad | Corregido en HU-001 |
| SEC-04 | El registro revelaba quién es paciente sin resolver el captcha | Media | Agente de seguridad | Corregido en HU-001 |
| SEC-05 | 8 dependencias vulnerables en el frontend (1 crítica, 4 altas) | Alta | `npm audit` | Corregido |
| SEC-06 | Política de contraseñas por debajo de ASVS y sin segundo factor | Baja | Checklist ASVS | En parte: el mínimo subió de 8 a 12. No rechazar contraseñas conocidas es un riesgo aceptado por el estudiante (17/12/2026) |
| SEC-07 | CSP con `style-src 'unsafe-inline'` y cookie sin prefijo `__Host-` | Baja | ZAP y ASVS | Abierto |
| SEC-08 | No se registran accesos, fallos de login ni cambios de rol | Media | STRIDE T-10 | Abierto |
| SEC-09 | `database/seed.sql` trae un administrador con contraseña publicada | Baja | Agente de seguridad | Corregido: se carga desactivado |
| SEC-10 | Las búsquedas de pacientes viajan en la URL y quedan en el registro de Apache | Baja | Checklist ASVS | Abierto |
| SEC-11 | Sin aviso de privacidad ni exportación de los datos propios | Baja | Checklist ASVS | Abierto |
| SEC-12 | La API respondía `Access-Control-Allow-Origin: *`, `X-Powered-By` y sin cabeceras de seguridad | Baja | Wapiti (DAST) | Corregido en HU-001 |
| SEC-13 | Un byte nulo en el usuario evitaba el nuevo límite de contraseñas | Crítica | Agentes de seguridad y de pruebas | Corregido antes de integrarse |
| SEC-14 | Un ataque sostenido puede dejar fuera al titular **desde un dispositivo nuevo** | Baja | Agente de seguridad | Decisión pendiente |
| SEC-15 | La demora o el error del correo de recuperación revela si una cuenta existe | Baja | Agente de seguridad | Abierto |
| SEC-16 | Peticiones simultáneas pueden usar un captcha más de una vez | Baja | Agente de pruebas | Abierto |
| SEC-17 | La cookie de dispositivo conocido no se anula al cambiar la contraseña | Baja | Agente de seguridad | Abierto |
| SEC-18 | Sin `TRUSTED_PROXIES` correcto, detrás de un proxy todos comparten los límites de intentos | Media | Agentes de seguridad y de pruebas | Corregido en el código; se configura al desplegar |
| SEC-19 | Un solo equipo puede agotar los 120 inicios por minuto de la IP de su centro | Baja | Agente de seguridad | Abierto: limitar en el proxy de entrada |
| SEC-20 | Laravel 13.35 y Symfony 8.1.8 con vulnerabilidades publicadas: 81 avisos en las dependencias de PHP | Alta | `composer audit`, en la primera ejecución del pipeline | Corregido |

## Antes y después

### SEC-01 · Contraseña del administrador en el código

**Antes** (`AdministradorSeeder.php`, commit `c9d47f8`)

```php
User::updateOrCreate(
    ['username' => 'dlinares'],
    [
        // …
        'password' => '••••••••', // valor fijo, visible en el repositorio
        'estado' => true,
    ]
);
```

Se ejecutaba en la instalación normal (`migrate --seed`), también en producción. Además, volver a sembrar restablecía la contraseña a ese valor.

**Después** (commits `4a55e99` y `4fd404d`): los datos salen de `ADMIN_*`, se validan con la política común, se rechaza un hash en lugar de una contraseña y no se toca a un administrador existente. Lo cubren `AdministradorInicialTest` y `AdministradorInicialAccesoTest`.

**Historial.** Quitarla del código no la borraba de los commits anteriores. El estudiante decidió reescribir el historial: con `git filter-repo --replace-text` se conservaron los commits, autores y fechas, y solo cambió ese valor. Por eso cambiaron todos los hashes; los que cita esta documentación ya son los nuevos. Las ejecuciones del pipeline anteriores al 17/12/2026 muestran los antiguos.

**Qué falta.** Cambiar la contraseña de `dlinares` en toda instalación hecha con la versión anterior: estuvo publicada y se debe dar por conocida.

### SEC-05 · Dependencias vulnerables

| | Crítica | Alta | Moderada | Baja |
|---|---|---|---|---|
| Antes ([reporte](../../evidencia/seguridad/npm-audit-antes.json)) | 1 | 4 | 2 | 1 |
| Después ([reporte](../../evidencia/seguridad/npm-audit-despues.json)) | 0 | 0 | 0 | 0 |

Se actualizaron con `npm audit fix` (entre ellas `vite`, `serialize-javascript` y `source-map-js`), sin cambios de versión mayor. El frontend compila y pasa las pruebas E2E. En las herramientas de prueba de la raíz quedan 2 avisos moderados de `semver`, que llega con Cucumber y no se despliega.

### SEC-20 · Dependencias de PHP vulnerables

La [primera ejecución del pipeline](https://github.com/dlinaresbca1-design/Medi_Citas/actions/runs/49922330593) quedó en rojo: `composer audit` encontró 81 avisos que el entorno local no podía consultar. Entre ellos, uno que el agente de seguridad ya había deducido leyendo el código: Laravel aceptaba una IP falsificada según el `Host`.

| | Laravel | Symfony HTTP | Guzzle | Avisos en la base FriendsOfPHP |
|---|---|---|---|---|
| Antes | 13.35.0 | 8.1.8 | 8.2.0 | 63 |
| Después | 13.48.0 | 8.1.15 | 8.8.0 | 0 |

Se actualizaron 52 paquetes sin cambiar de versión mayor y se quitó uno que ya no hacía falta. Las 322 pruebas, los 346 escenarios y los 13 E2E siguen en verde. El conteo de `composer audit` (81) es mayor porque consulta más fuentes.

La [segunda ejecución](https://github.com/dlinaresbca1-design/Medi_Citas/actions/runs/49924851589) bajó a 2 avisos, ambos de gravedad media en `nesbot/carbon` 3.14.2 (GHSA-2v85-79j8-g549 y GHSA-5m4p-gmwq-gpww, publicados el 10/12/2026). Se corrigieron con Carbon 3.15.2.

La [tercera ejecución](https://github.com/dlinaresbca1-design/Medi_Citas/actions/runs/49968593902) encontró un aviso de Guzzle (GHSA-jxpx-53gf-mvvw, gravedad alta) publicado esa misma noche, después de la ejecución anterior. Se corrigió con Guzzle 8.8.1.

### SEC-13 · Evasión del límite con un byte nulo

Es el caso más instructivo: **lo introdujo un agente y lo detectaron otros dos por caminos distintos.** PostgreSQL corta el texto en `\0`, así que `mgarcia\0a1` comprobaba la cuenta `mgarcia` con un contador nuevo. La suite no lo veía porque usa SQLite. Ejecutado contra un servidor real: 150 contraseñas malas en 33 segundos, ningún bloqueo. Evidencia en [`evidencia/agentes/HU-001/`](../../evidencia/agentes/HU-001/).

## Plan para lo abierto

| ID | Qué hacer |
|---|---|
| SEC-06 | Quitar las reglas de composición, pantalla de cambio que pida la actual, aviso por correo y TOTP para el Administrador |
| SEC-07 | Renombrar la cookie a `__Host-medicita` cuando haya HTTPS. `unsafe-inline` solo afecta a estilos: Quasar los necesita |
| SEC-08 | Tabla de auditoría con accesos, fallos y cambios de usuarios, visible para el Administrador |
| SEC-10 | Excluir la cadena de consulta del formato de registro de Apache |
| SEC-11 | Aviso en el registro, sujeto a la validación legal pendiente (SRS CON-07) |
| SEC-14 | Aceptarlo por escrito o entregar la cookie de dispositivo al restablecer la contraseña |
| SEC-15 | Enviar el correo después de responder. Cambia `@BDD-ACC-024-04`, que hoy exige avisar del fallo |
| SEC-16 | Guardar la respuesta en la caché con un identificador de un solo uso |
| SEC-17 | Incluir en la cookie una versión de la cuenta que cambie con la contraseña. Mientras tanto, quien la robe no entra, pero puede gastar los 10 fallos por hora que comparten todos los dispositivos conocidos de la cuenta |
| SEC-18 | Al desplegar detrás de un proxy, poner en `TRUSTED_PROXIES` la IP exacta con la que llega a la aplicación. No se ha probado con un proxy real |

## Escáneres

Los 2 avisos SAST eran de `config/session.php`. Uno era real (la cookie podía salir sin `Secure`). El otro, `SESSION_DOMAIN` sin valor por defecto, se ajustó para cumplir la regla, pero no cambia el comportamiento.

| Tipo | Herramienta | Dónde se ejecutó |
|---|---|---|
| SAST | Semgrep 1.189.0 con las reglas oficiales de PHP, JavaScript y secretos | Local y pipeline |
| SCA | `npm audit` | Local y pipeline |
| SCA | `composer audit` | Solo en el pipeline: el entorno local no tenía acceso a Packagist |
| DAST | Wapiti 3.3.7, sin iniciar sesión: 37 páginas, sin inyecciones ni XSS | Local |
| DAST | OWASP ZAP sobre la imagen Docker: 63 reglas aprobadas, 0 fallas y 5 advertencias ([ejecución](https://github.com/dlinaresbca1-design/Medi_Citas/actions/runs/49969655639)) | Solo en el pipeline |
| Imagen | Trivy: 6 avisos críticos con corrección disponible, **pendientes**. Trivy solo informa y no bloquea | Solo en el pipeline |
| Secretos | detect-secrets | Local |
| Secretos | Gitleaks, historial completo: encontró 4 tokens CSRF de un servidor de pruebas en los reportes de Wapiti, ya tachados | Solo en el pipeline |

Los reportes locales están en [`evidencia/seguridad/`](../../evidencia/seguridad/).
