# Modelo de amenazas

## 1. Qué se protege

| Activo | Por qué importa |
|---|---|
| Información clínica (`atenciones`, `atencion_versiones`) | Diagnósticos y recetas: solo los ve el médico que atendió (BR-011) |
| Datos personales (`pacientes`, `users`) | Documento, correo y teléfono |
| Credenciales y sesiones (`users.password`, `sessions`, `password_reset_tokens`) | Dan acceso a todo lo anterior |
| Agenda y citas (`citas`, `horarios_atencion`) | Si no están disponibles o se alteran, el centro no puede atender |
| Código, prompts y pipeline | Quien los altera controla lo que se despliega |

## 2. Diagrama de flujo de datos

Las líneas discontinuas son **límites de confianza**: todo lo que las cruza se valida al otro lado.

```mermaid
flowchart LR
    subgraph TB1["Límite 1 · Internet (no confiable)"]
        U(["Usuarios con cuenta"])
        V(["Visitante sin cuenta"])
        N["SPA en el navegador"]
    end
    subgraph TB2["Límite 2 · Servidor de aplicación"]
        P1(("P1 Acceso<br/>login, registro,<br/>contraseña"))
        P2(("P2 API con sesión<br/>citas, catálogos,<br/>reportes"))
        P3(("P3 Atención médica"))
        P4(("P4 Tareas<br/>programadas"))
    end
    subgraph TB3["Límite 3 · Red interna de datos"]
        D1[("D1 users, sessions,<br/>password_reset_tokens,<br/>cache (intentos)")]
        D2[("D2 citas, pacientes,<br/>catálogos")]
        D3[("D3 atenciones<br/>información clínica")]
    end
    subgraph TB4["Límite 4 · Terceros"]
        M["Servicio SMTP"]
    end
    subgraph TB5["Límite 5 · Desarrollo"]
        DEV(["Estudiante"])
        AG(("P5 Agentes de IA"))
        G[("D4 Repositorio y CI")]
    end

    U & V --> N
    N -->|"F1 credenciales, captcha, datos personales"| P1
    N -->|"F2 cookie de sesión + CSRF + JSON"| P2
    N -->|"F3 información clínica"| P3
    P1 <-->|F4| D1
    P2 <-->|F5| D2
    P3 <-->|F6| D3
    P3 --> D2
    P4 --> D2
    P4 -->|"borra caché vencida"| D1
    P1 -->|"F7 enlace de contraseña"| M
    P4 & P2 -->|"F8 recordatorios y avisos"| M
    DEV -->|"F9 encargos y aprobaciones"| AG
    AG <-->|"F10 ramas, pruebas, veredictos"| G
    G -->|"F11 imagen Docker"| TB2

    classDef limite stroke-dasharray: 6 4
    class TB1,TB2,TB3,TB4,TB5 limite
```

## 3. Análisis STRIDE

**Riesgo = probabilidad (1 a 3) × impacto (1 a 3).** 6 o más es alto, 3 o 4 medio y 1 o 2 bajo. Es el riesgo **antes** del control. Estado: **Mitigada**, **Parcial** (queda algo por hacer, descrito en [`hallazgos.md`](hallazgos.md)) o **Pendiente de despliegue** (depende del servidor).

| ID | Categoría | Elemento | Amenaza | P | I | Riesgo | Control | Evidencia | Estado |
|---|---|---|---|---|---|---|---|---|---|
| T-01 | **S** Suplantación | P1 | Entrar con la contraseña por defecto del administrador, pública en el repositorio | 3 | 3 | **9** | El administrador inicial sale de variables de entorno y se valida con la política común | SEC-01 · `AdministradorInicialTest` | Parcial: rotar en instalaciones previas |
| T-02 | **S** | P1 | Probar contraseñas de una cuenta de forma masiva | 3 | 3 | **9** | Máximo 100 fallos por hora y cuenta, con espera progresiva, y 120 inicios por minuto e IP ([ADR-008](../arquitectura/adr/ADR-008-limite-contrasenas-dispositivo.md)) | SEC-03 y SEC-13 · `FuerzaBrutaTest`, `EvasionLimiteContrasenasTest` | Mitigada |
| T-03 | **S** | F2 | Robar o fijar la cookie de sesión | 2 | 3 | **6** | Cookie `HttpOnly`, `SameSite=Lax`, `Secure` en producción; la sesión se regenera al entrar | `AuthController::login`, `config/session.php` | Mitigada |
| T-04 | **S** | F7 | Usar un enlace de contraseña ajeno o viejo | 2 | 3 | **6** | Un solo uso, vence en 60 minutos y el nuevo anula al anterior | `@BDD-ACC-024-05` a `08` | Mitigada |
| T-05 | **T** Manipulación | F2 | Petición falsificada desde otro sitio (CSRF) | 2 | 3 | **6** | Token CSRF en toda escritura; sin CORS | Los BDD envían el token real; sin él la API responde 419 | Mitigada |
| T-06 | **T** | P2 | Inyección SQL en búsquedas y filtros | 2 | 3 | **6** | Eloquent con parámetros; los `whereRaw` usan marcadores `?` | Semgrep en el pipeline | Mitigada |
| T-07 | **T** | P2 | Reservar dos veces la misma franja o alterar una cita ajena | 3 | 2 | **6** | Transacción con bloqueo, `EXCLUDE` en la base y comprobación de propiedad | `@BDD-CIT-011-07`, `@BDD-CIT-013-04` | Mitigada |
| T-08 | **T** | P2 | Enviar campos no previstos (`paciente_id`, `rol_id`, `estado`) | 2 | 3 | **6** | Solo se usa `validated()`; `paciente_id` prohibido al paciente | `CitaController::store`, `MisDatosRequest` | Mitigada |
| T-09 | **R** Repudio | P3 | Un médico niega haber cambiado un diagnóstico | 1 | 3 | 3 | Cada corrección guarda la versión anterior con autor y fecha | `@BDD-ATH-018-05` | Mitigada |
| T-10 | **R** | P1, P2 | No saber quién entró, falló o cambió un permiso | 2 | 2 | 4 | Se guarda quién registró cada cita y atención; no hay registro de accesos | SEC-08 | Parcial |
| T-11 | **I** Revelación | P3 | Otro rol lee información clínica | 2 | 3 | **6** | Solo `AgendaController` la entrega y exige que la cita sea del médico; los reportes no la consultan | `@BDD-ACC-002-05` a `08`, `@BDD-REP-021-05` | Mitigada |
| T-12 | **I** | P2 | Ver datos de otro paciente cambiando el número de la URL (IDOR) | 3 | 3 | **9** | El paciente nunca envía su identificador: se toma de la sesión | `@BDD-PAC-004-08`, `@BDD-ATH-020-02` | Mitigada |
| T-13 | **I** | P1 | Averiguar quién es paciente con el registro o la recuperación de contraseña | 2 | 2 | 4 | Captcha y bloqueo antes de consultar; mismo mensaje exista o no el correo | SEC-04 · `@BDD-ACC-024-02` | Parcial: la demora del correo lo delata (SEC-15) y un captcha puede servir más de una vez (SEC-16) |
| T-14 | **I** | F1-F3 | Leer el tráfico en la red del centro médico | 2 | 3 | **6** | HTTPS en el proxy de entrada y HSTS; el puerto de la aplicación solo escucha en `127.0.0.1` | `docker/apache.conf`, `docker-compose.yml`, RNF-04 | Pendiente de despliegue |
| T-15 | **I** | P2 | Errores con rutas, consultas o versiones | 2 | 2 | 4 | `APP_DEBUG=false` al desplegar con Docker; sin `X-Powered-By` | `docker-compose.yml`, HU-001 | Mitigada |
| T-16 | **D** Denegación | P1 | Agotar el límite de una IP compartida y dejar al personal sin entrar | 3 | 2 | **6** | Contadores separados por ruta, límite amplio por IP, cookie `dispositivo_conocido` y `TRUSTED_PROXIES` | SEC-02 · `LimitePeticionesTest`, `FuerzaBrutaTest`, `ConfiguracionSeguraTest` | Parcial: SEC-14 y SEC-18 |
| T-17 | **D** | P2 | Reportes o rangos enormes que saturan el servidor | 2 | 2 | 4 | Solo Administrador y Contabilidad; paginación en listados; rango de feriados acotado | `ReporteController` | Parcial: el rango de los reportes no tiene tope |
| T-18 | **D** | D1-D3 | Perder la base de datos | 1 | 3 | 3 | Copia de respaldo diaria (RNF-09) | — | Pendiente de despliegue |
| T-19 | **E** Elevación | P2 | Usar funciones de otro rol | 3 | 3 | **9** | Middleware `rol` en cada ruta; el rol se lee de la base en cada petición | `@BDD-ACC-002-01` (33 casos) | Mitigada |
| T-20 | **E** | P2 | Seguir operando con una cuenta desactivada | 2 | 3 | **6** | Se borran sus sesiones y `EnsureUsuarioActivo` la rechaza | `@BDD-ACC-003-06` | Mitigada |
| T-21 | **T** | D4 | Dependencia vulnerable o alterada | 3 | 2 | **6** | Versiones fijadas en los lock; `npm audit` y `composer audit` bloquean el pipeline | SEC-05 | Mitigada |
| T-22 | **E** | P5 | Un agente obedece instrucciones escondidas en el código | 2 | 3 | **6** | Ver [`agentes-llm.md`](agentes-llm.md) | `alcance.py`, revisión cruzada, PR | Mitigada |
