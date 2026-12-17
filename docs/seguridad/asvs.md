# Verificación con OWASP ASVS, nivel 1

Se usa **ASVS 4.0.3, nivel 1**. Ya existe la versión 5.0, pero los capítulos V2 a V8 de la 4.0.3 coinciden uno a uno con las categorías que pide el proyecto y tienen traducción oficial al español. El enunciado dejó el nivel sin definir; el 1 es el mínimo que OWASP recomienda para cualquier aplicación.

Se revisaron los **85 controles** de nivel 1 de esos capítulos. El texto está abreviado; el completo se busca por su número en el [estándar](https://github.com/OWASP/ASVS/tree/master/4.0).

| Capítulo | Cumple | No cumple | No aplica |
|---|---|---|---|
| V2 Autenticación | 13 | 8 | 6 |
| V3 Gestión de sesiones | 9 | 2 | 1 |
| V4 Control de acceso | 7 | 1 | 0 |
| V5 Validación de entradas y codificación de salidas | 21 | 0 | 6 |
| V6 Criptografía | 1 | 0 | 0 |
| V7 Manejo de errores y registros | 3 | 0 | 0 |
| V8 Protección de datos | 4 | 3 | 0 |
| **Total** | **58** | **14** | **13** |

De los 72 controles aplicables se cumplen 58 (81 %). Los que no se cumplen llevan su código SEC y están en [`hallazgos.md`](hallazgos.md) con su plan.

## V2 Autenticación

| Control | Requisito | Estado | Evidencia |
|---|---|---|---|
| 2.1.1 | Las contraseñas del usuarios tienen al menos 12 caracteres de longitud (después de combinar varios espacios) | Cumple | `src/backend/app/Http/Requests/GuardarUsuarioRequest.php` pide 12 y cuenta los espacios seguidos como uno; `GestionUsuariosTest.php` |
| 2.1.2 | Se permitan contraseñas de al menos 64 caracteres y que se denieguen contraseñas de más de 128 caracteres | **No cumple** | Admite 64, pero el tope es 255 y bcrypt solo usa los primeros 72 bytes (`GuardarUsuarioRequest.php`, SEC-06) |
| 2.1.3 | No se realiza el truncamiento de contraseña | **No cumple** | bcrypt ignora lo que pasa de 72 bytes sin avisar (SEC-06) |
| 2.1.4 | Cualquier carácter Unicode imprimible, incluidos los caracteres neutros del idioma, como espacios y Emojis esté permitido en las contraseñas | Cumple | Se admite cualquier carácter imprimible. Solo se exige una letra y un número, y se rechazan el byte nulo y un texto con forma de hash (`GuardarUsuarioRequest.php`; `EntradaInvalidaTest.php`) |
| 2.1.5 | Los usuarios pueden cambiar su contraseña | Cumple | Cualquier usuario la cambia con «¿Olvidó su contraseña?» (`PasswordResetController.php`); `@BDD-ACC-024-03` |
| 2.1.6 | La funcionalidad de cambio de contraseña requiere la contraseña actual y nueva del usuario | **No cumple** | No hay pantalla de cambio con la contraseña actual; solo el enlace por correo (SEC-06) |
| 2.1.7 | Las contraseñas enviadas durante el registro de la cuenta, el inicio de sesión y el cambio de contraseña se comprueban localmente contra un conjunto… | **No cumple** | No se compara con listas de contraseñas filtradas: riesgo aceptado por el estudiante (SEC-06) |
| 2.1.8 | Se proporciona un medidor de fortaleza de la contraseña para ayudar a los usuarios a establecer una contraseña más segura | **No cumple** | No hay medidor de fortaleza (SEC-06) |
| 2.1.9 | No hay reglas de composición de contraseñas que limiten el tipo de caracteres permitidos | **No cumple** | Se exige combinar letras y números (SEC-06) |
| 2.1.10 | No haya rotación periódica de credenciales o solicitud del historial de contraseñas | Cumple | No hay rotación periódica ni historial |
| 2.1.11 | Se permite la funcionalidad "pegar", las aplicaciones auxiliares de contraseñas del browser y los administradores externos de contraseñas | Cumple | Campos `password` normales con `autocomplete` (`src/frontend/src/pages/Login.vue`) |
| 2.1.12 | El usuario puede elegir entre ver temporalmente toda la contraseña enmascarada o ver temporalmente el último caracter escrito de la contraseña en… | Cumple | Botón «Mostrar contraseña» (`Login.vue`) |
| 2.2.1 | Los controles anti-automatización son efectivos para mitigar las pruebas de credenciales filtradas, fuerza bruta y ataques de bloqueo de cuentas | Cumple | `src/backend/app/Services/LimiteContrasenas.php`: máximo 100 fallos por hora y cuenta, con espera y sin bloqueo; `tests/integration/AccesoUsuarios/FuerzaBrutaTest.php` y `EvasionLimiteContrasenasTest.php`. Desde un dispositivo nuevo, un ataque sostenido puede dejar fuera al titular (SEC-14) |
| 2.2.2 | El uso de autenticadores débiles (como SMS y correo electrónico) se limita a la verificación secundaria y la aprobación de transacciones y no como un… | Cumple | El correo solo sirve para restablecer la contraseña, no como factor de entrada |
| 2.2.3 | Las notificaciones seguras se envían a los usuarios después de las actualizaciones de los detalles de autenticación, como restablecimientos de… | **No cumple** | No se avisa por correo al cambiar la contraseña, el correo o el rol (SEC-06) |
| 2.3.1 | Las contraseñas iniciales o los códigos de activación generados por el sistema DEBEN ser generados de forma aleatoreamente segura, DEBE tener al… | No aplica | El sistema no genera contraseñas iniciales ni códigos de activación |
| 2.5.1 | Un secreto de activación o recuperación inicial generado por el sistema no se envíe en texto claro al usuario | Cumple | Se envía un enlace con token de un solo uso, nunca la contraseña; `@BDD-ACC-024-01` |
| 2.5.2 | Verificar sugerencias de contraseña o autenticación basada en conocimientos (las llamadas "preguntas secretas") no están presentes | Cumple | No existen preguntas secretas |
| 2.5.3 | Verificar la recuperación de credenciales de contraseña no revela la contraseña actual de ninguna manera | Cumple | La contraseña solo se guarda como hash; `@BDD-ACC-001-10` |
| 2.5.4 | Verificar que las cuentas compartidas o predeterminadas no estén presentes (por ejemplo | Cumple | El administrador inicial sale de variables de entorno (`src/backend/database/seeders/AdministradorSeeder.php`); `AdministradorInicialTest.php`. `database/seed.sql` trae cuentas de ejemplo solo para desarrollo, con el administrador desactivado (SEC-09) |
| 2.5.5 | Si se cambia o reemplaza un factor de autenticación, se notifica al usuario de este evento | **No cumple** | No se notifica al usuario (SEC-06) |
| 2.5.6 | La contraseña olvidada y otras rutas de recuperación utilizan un mecanismo de recuperación seguro, como OTP basado en el tiempo (TOTP) u otro token… | Cumple | Token aleatorio, un solo uso y 60 minutos (`src/backend/config/auth.php`); `@BDD-ACC-024-05` a `08` |
| 2.7.1 | Los autenticadores de texto sin cifrar fuera de banda tales como PSTN o SMS ("restringido por NIST") no se ofrecen de forma predeterminada, y que en… | No aplica | No hay autenticación fuera de banda |
| 2.7.2 | El verificador fuera de banda expira después de 10 minutos, fuera de las solicitudes de autenticación de banda, códigos o tokens | No aplica | No hay autenticación fuera de banda |
| 2.7.3 | Las solicitudes de autenticación, los códigos o los tokens de verificador fuera de banda solo se pueden usar una vez y solo para la solicitud de… | No aplica | No hay autenticación fuera de banda |
| 2.7.4 | El autenticador y el verificador fuera de banda se comuniquen a través de un canal independiente seguro | No aplica | No hay autenticación fuera de banda |
| 2.8.1 | Los OTP basados en el tiempo tienen una duración definida antes de expirar | No aplica | No se usan códigos OTP |

## V3 Gestión de sesiones

| Control | Requisito | Estado | Evidencia |
|---|---|---|---|
| 3.1.1 | La aplicación nunca revela tokens de sesión en parámetros de dirección URL | Cumple | La sesión viaja solo en la cookie |
| 3.2.1 | La aplicación genera un nuevo token de sesión en la autenticación de usuario | Cumple | `session()->regenerate()` en `src/backend/app/Http/Controllers/Auth/AuthController.php` |
| 3.2.2 | Los tokens de sesión posean al menos 64 bits de entropía | Cumple | Identificador aleatorio de 40 caracteres generado por Laravel |
| 3.2.3 | La aplicación solo almacena tokens de sesión en el navegador mediante métodos seguros, como proteger las cookies adecuadamente (consulte la sección… | Cumple | Solo en cookie `HttpOnly`; `localStorage` guarda únicamente el tema visual |
| 3.3.1 | El cierre de sesión y la expiración invalidan el token de sesión, de modo que el botón "Atrás" o un usuario de confianza posterior no reanude una… | Cumple | `logout` invalida la sesión en la base; `@BDD-ACC-001-09` |
| 3.3.2 | Si los autenticadores permiten a los usuarios permanecer conectados, compruebe que la re-autenticación se produce periódicamente tanto cuando se… | Cumple | La sesión vence a los 120 minutos de inactividad (`src/backend/config/session.php`); no hay «recordarme» |
| 3.4.1 | Los tokens de sesión basados en cookies tengan el atributo 'Secure' establecido | Cumple | `Secure` por defecto en producción, también con `SESSION_SECURE_COOKIE` vacía (`src/backend/config/session.php`, `AppServiceProvider.php`); `ConfiguracionSeguraTest.php` |
| 3.4.2 | Los tokens de sesión basados en cookies tienen el atributo 'HttpOnly' establecido | Cumple | `http_only` activo en `src/backend/config/session.php`. `XSRF-TOKEN` es legible a propósito: no es un token de sesión |
| 3.4.3 | Los tokens de sesión basados en cookies utilizan el atributo 'SameSite' para limitar la exposición a ataques de falsificación de solicitudes entre… | Cumple | `same_site` = `lax` en `src/backend/config/session.php` |
| 3.4.4 | Los tokens de sesión basados en cookies utilizan el prefijo "__Host-" para que las cookies solo se envíen al host que configuró inicialmente la cookie | **No cumple** | La cookie no usa el prefijo `__Host-` (SEC-07) |
| 3.4.5 | Si la aplicación se publica bajo un nombre de dominio con otras aplicaciones que establecen o usan cookies de sesión que podrían revelar las cookies… | No aplica | El dominio es solo de MediCita (ADR-004) |
| 3.7.1 | La aplicación garantiza una sesión de inicio de sesión completa y válida o requiere una re-autenticación o verificación secundaria antes de permitir… | **No cumple** | No se pide la contraseña de nuevo antes de cambiar roles o usuarios (SEC-06) |

## V4 Control de acceso

| Control | Requisito | Estado | Evidencia |
|---|---|---|---|
| 4.1.1 | La aplicación aplica las reglas de control de acceso en una capa de servicio de confianza, especialmente si el control de acceso del lado cliente… | Cumple | Middleware `rol` en `src/backend/routes/web.php`; ocultar el menú es solo una ayuda |
| 4.1.2 | Todos los atributos de usuario y datos y la información de directiva utilizada por los controles de acceso no pueden ser manipulados por los usuarios… | Cumple | El rol se lee de la base y nunca se acepta del cliente; `MisDatosRequest` prohíbe documento y usuario |
| 4.1.3 | Existe el principio de privilegios mínimos: los usuarios solo deben poder acceder a funciones, archivos de datos, direcciones URL, controladores,… | Cumple | `@BDD-ACC-002-01`: 33 combinaciones de rol y función denegadas |
| 4.1.5 | Los controles de acceso fallan de forma segura, incluso cuando se produce una excepción | Cumple | `src/backend/app/Http/Middleware/EnsureRol.php`: sin rol responde 403 |
| 4.2.1 | Los datos confidenciales y las API están protegidos contra ataques de referencia insegura directa de objetos (IDOR; por sus siglas en inglés)… | Cumple | `CitaService::autorizar`, `AtencionService::exigirPropia`; `@BDD-CIT-013-04`, `@BDD-ATH-018-02` |
| 4.2.2 | La aplicación o el framework aplica un mecanismo anti-CSRF seguro para proteger la funcionalidad autenticada, y eficaz anti-automatización o… | Cumple | Token CSRF en toda escritura: sin él, 419. Captcha y límites en las rutas públicas |
| 4.3.1 | Las interfaces administrativas utilicen la autenticación multifactor adecuada para evitar el uso no autorizado | **No cumple** | El Administrador no usa segundo factor (SEC-06) |
| 4.3.2 | La exploración de directorios está deshabilitada a menos que se desee deliberadamente | Cumple | `Options -Indexes` en `docker/apache.conf`; `.git` no entra en la imagen (`.dockerignore`) |

## V5 Validación de entradas y codificación de salidas

| Control | Requisito | Estado | Evidencia |
|---|---|---|---|
| 5.1.1 | La aplicación tiene defensas contra los ataques de contaminación de parámetros HTTP, especialmente si el marco de la aplicación no hace ninguna… | Cumple | Laravel separa consulta y cuerpo, y cada campo tiene un tipo validado |
| 5.1.2 | Los frameworks protegen contra ataques de asignación de parámetros masivos o que la aplicación tiene contramedidas para proteger contra la asignación… | Cumple | Solo se guarda `validated()` y los modelos declaran los campos permitidos |
| 5.1.3 | Todas las entradas (campos de formulario HTML, solicitudes REST, parámetros de URL, encabezados HTTP, cookies, archivos por lotes, fuentes RSS, etc.)… | Cumple | `src/backend/app/Http/Requests/` y `validate()` en cada controlador |
| 5.1.4 | Las estructuras de datos están fuertemente tipados y validados con un esquema definido que incluya caracteres permitidos, longitud y patrón (p | Cumple | Tipos, longitudes y expresiones en las reglas; el contrato está en `docs/arquitectura/openapi.yaml` |
| 5.1.5 | Las redirecciones y reenvíos de URL solo permiten destinos que aparecen en una lista de permitidos, o muestra una advertencia al redirigir a… | Cumple | La API no redirige; el frontend solo navega a rutas internas de Vue Router |
| 5.2.1 | Todas las entradas HTML que no son de confianza de los editores WYSIWYG o similares se sanitizan correctamente con una biblioteca de sanitización… | No aplica | No hay editores de texto enriquecido |
| 5.2.2 | Los datos no estructurados están sanitizados para aplicar medidas de seguridad, como caracteres permitidos y longitud | Cumple | Los textos libres tienen longitud máxima |
| 5.2.3 | La aplicación sanitiza la entrada del usuario antes de pasar a los sistemas de correo para protegerse contra la inyección SMTP o IMAP | Cumple | Los correos se arman con Symfony Mailer, que valida direcciones y codifica cabeceras |
| 5.2.4 | La aplicación evita el uso de eval() u otras características de ejecución de código dinámico | Cumple | No se usa `eval()`; CSP `script-src 'self'` |
| 5.2.5 | La aplicación protege contra ataques de inyección de plantilla asegurándose que cualquier entrada de usuario que se incluya está sanitizada o en un… | Cumple | Plantillas de correo fijas; los datos se insertan escapados |
| 5.2.6 | La aplicación protege contra ataques SSRF, validando o desinfectando datos que no son de confianza o metadatos de archivos HTTP, como nombres de… | No aplica | El servidor no hace peticiones a direcciones indicadas por el usuario |
| 5.2.7 | La aplicación desinfecta, deshabilita o pone en sandbox el contenido proporcionado por el usuario, con scripts de gráficos vectoriales escalables… | No aplica | No se suben archivos ni SVG |
| 5.2.8 | La aplicación desinfecta, deshabilita o pone en sandbox el contenido proporcionado por el usuario, con expresiones en lenguaje de plantilla o script… | No aplica | No se acepta Markdown, CSS ni plantillas de usuarios |
| 5.3.1 | La codificación de salida es relevante para el intérprete y el contexto requerido | Cumple | Vue escapa HTML; `XlsxSimple::xml` y `PdfSimple::cadena` escapan XML y PDF |
| 5.3.2 | La codificación de salida conserva el juego de caracteres y la configuración regional elegidos por el usuario, de modo que cualquier punto de… | Cumple | UTF-8 en base, API y páginas |
| 5.3.3 | El escape de salida basado en contexto, preferiblemente automatizado - o en el peor de los casos, manual - protege contra XSS reflejado, almacenado y… | Cumple | Sin `v-html` ni `innerHTML` en `src/frontend/src`; CSP en `docker/apache.conf` |
| 5.3.4 | La selección de datos o las consultas de base de datos (por ejemplo, SQL, HQL, ORM, NoSQL) utilizan consultas parametrizadas, ORM, marcos de… | Cumple | Eloquent con parámetros; los `whereRaw` usan `?`. Semgrep en el pipeline |
| 5.3.5 | Donde los mecanismos parametrizados o más seguros no están presentes, la codificación de la salida en el contexto específico se utiliza para proteger… | Cumple | No hay SQL armado con datos del usuario |
| 5.3.6 | La aplicación protege contra ataques de inyección de JSON, ataques de "eval" en JSON y evaluación de expresiones de JavaScript | Cumple | `JSON.parse` del navegador y `json_decode` |
| 5.3.7 | La aplicación protege contra vulnerabilidades de inyección LDAP o que se han implementado controles de seguridad específicos para evitar la inyección… | No aplica | No se usa LDAP |
| 5.3.8 | La aplicación protege contra la inyección de comandos del sistema operativo y que las llamadas al sistema operativo utilizan consultas de sistema… | Cumple | No se ejecutan comandos del sistema |
| 5.3.9 | La aplicación protege contra ataques de inclusión de archivos locales (LFI) o de inclusión remota de archivos (RFI) | Cumple | Ninguna ruta de archivo depende de la entrada |
| 5.3.10 | La aplicación protege contra ataques de inyección XPath o de inyección XML | Cumple | No se interpreta XML; al generar Excel se escapa |
| 5.5.1 | Los objetos serializados utilizan comprobaciones de integridad o están cifrados para evitar la creación de objetos hostiles o la manipulación de datos | Cumple | Cookies cifradas y firmadas; sesiones en JSON (`src/backend/config/session.php`) |
| 5.5.2 | La aplicación restringe correctamente los analizadores XML para que solo usen la configuración más restrictiva posible y para asegurarse de que las… | No aplica | No se leen documentos XML |
| 5.5.3 | La deserialización de datos que no son de confianza se evita o está protegida tanto en código personalizado como en bibliotecas de terceros (como… | Cumple | No se usa `unserialize` con datos del usuario |
| 5.5.4 | Al analizar JSON en exploradores o backends basados en JavaScript, JSON.parse se utiliza para analizar el documento JSON | Cumple | `response.json()` en `src/frontend/src/services/api.js` |

## V6 Criptografía

| Control | Requisito | Estado | Evidencia |
|---|---|---|---|
| 6.2.1 | Todos los módulos criptográficos fallan de forma segura y que los errores se gestionan de forma que no se habiliten los ataques "Padding Oracle" | Cumple | AES-256-CBC con MAC de Laravel: una cookie alterada se descarta sin detallar el motivo |

## V7 Manejo de errores y registros

| Control | Requisito | Estado | Evidencia |
|---|---|---|---|
| 7.1.1 | La aplicación no registra las credenciales ni los detalles de pago | Cumple | Los registros solo guardan identificadores y mensajes de error; el token de restablecimiento lleva `#[SensitiveParameter]` |
| 7.1.2 | La aplicación no registra otros datos confidenciales tal como se definen en las leyes de privacidad locales o la política de seguridad pertinente | Cumple | No se registran datos clínicos ni personales (`ListaEsperaService.php`, `EnviarRecordatoriosCitas.php`) |
| 7.4.1 | Se muestra un mensaje genérico cuando se produce un error inesperado o sensible a la seguridad, potencialmente con un identificador único que el… | Cumple | `APP_DEBUG=false` en `docker-compose.yml`; el frontend muestra un texto genérico en los errores 500 |

## V8 Protección de datos

| Control | Requisito | Estado | Evidencia |
|---|---|---|---|
| 8.2.1 | La aplicación establece suficientes encabezados anti-almacenamiento en caché para que los datos confidenciales no se almacenen en caché en los… | Cumple | `Cache-Control: no-store` en `src/backend/app/Http/Middleware/CabecerasSeguridad.php`; `CabecerasSeguridadTest.php` |
| 8.2.2 | Los datos almacenados en el almacenamiento del navegador (como localStorage, sessionStorage, IndexedDB o cookies) no contengan datos confidenciales | Cumple | `localStorage` solo guarda el tema visual. La cookie `dispositivo_conocido` va cifrada y contiene un hash del nombre de usuario y la fecha de acceso (`DispositivoConocido.php`) |
| 8.2.3 | Los datos autenticados se borran del almacenamiento del cliente, como el DOM del explorador, después de que se termine el cliente o la sesión | Cumple | Al cerrar sesión el estado de Pinia se vacía (`src/frontend/src/stores/auth.js`) |
| 8.3.1 | Los datos confidenciales se envían al servidor en el cuerpo o encabezados del mensaje HTTP y que los parámetros de cadena de consulta de cualquier… | **No cumple** | Las búsquedas envían nombre o documento en la URL (`GET /pacientes?buscar=`) y quedan en el registro de Apache (SEC-10) |
| 8.3.2 | Los usuarios tienen un método para eliminar o exportar sus datos sobre demanda (on demand) | **No cumple** | No hay exportación de los datos propios. La eliminación está prohibida por BR-008 (10 años) (SEC-11) |
| 8.3.3 | Se proporciona a los usuarios un lenguaje claro con respecto a la recopilación y el uso de la información personal suministrada y que los usuarios… | **No cumple** | El registro no muestra un aviso de privacidad (SEC-11) |
| 8.3.4 | Se han identificado todos los datos confidenciales creados y procesados por la aplicación, y asegúrese de que existe una política sobre cómo tratar… | Cumple | Activos clasificados en `modelo-amenazas.md`; acceso según BR-006 y BR-011 |
