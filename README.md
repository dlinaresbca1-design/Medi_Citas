# MediCita — Sistema de Gestión de Citas Médicas

Aplicación web para gestionar las citas médicas entre pacientes, médicos y personal administrativo de dos centros médicos (Centro Sur y Centro Norte). Permite reservar, cancelar y reprogramar citas sin conflictos de horario, consultar la agenda de cada médico, registrar la atención clínica y obtener reportes.

| | |
|---|---|
| **Integrante** | Dennis Linares (`dlinaresbca1`) |
| **Asignatura** | Taller 3 — UBI La Paz, semestre 2-2026 |
| **Base de datos** | PostgreSQL 16 o superior (probado en 16.15) |
| **Aplicación** | Laravel 13 (PHP 8.4) + Vue 3 / Quasar 2 |

## Entregables

| Entregable | Archivo |
|---|---|
| PRD (SRS) con prioridad MoSCoW | [`docs/PRD.md`](docs/PRD.md) |
| Historias de usuario y tabla INVEST | [`docs/historias-usuario.md`](docs/historias-usuario.md) |
| Modelo ER: diagrama, fuente y diccionario de datos | [`docs/modelo-er/`](docs/modelo-er/) — [`diagrama-er.png`](docs/modelo-er/diagrama-er.png), [`diagrama-er.mmd`](docs/modelo-er/diagrama-er.mmd), [`diccionario-datos.md`](docs/modelo-er/diccionario-datos.md) |
| Base de datos | [`database/schema.sql`](database/schema.sql), [`database/seed.sql`](database/seed.sql), [`database/verificar.sql`](database/verificar.sql) |
| Escenarios BDD | [`features/*.feature`](features/) (22 archivos, 176 escenarios) |
| Matriz de trazabilidad | [`docs/trazabilidad.md`](docs/trazabilidad.md) |
| Bitácora de uso de IA | [`docs/bitacora-ia.md`](docs/bitacora-ia.md) |
| Aplicación (código fuente) | [`src/`](src/) |

### Proyecto final

| Entregable | Archivo |
|---|---|
| Arquitectura: C4, ADR y OpenAPI | [`docs/arquitectura/`](docs/arquitectura/c4.md) |
| Seguridad: STRIDE, ASVS, Top 10, agentes LLM y hallazgos | [`docs/seguridad/`](docs/seguridad/modelo-amenazas.md) |
| Calidad: modelo ISO/IEC 25010, umbrales y resultados | [`docs/calidad/`](docs/calidad/modelo-calidad.md) |
| Pipeline CI/CD con puerta de calidad | [`.github/workflows/ci.yml`](.github/workflows/ci.yml), explicado en [`docs/pipeline.md`](docs/pipeline.md) |
| Sistema de agentes | [`agents/`](agents/README.md) |
| Evidencia de ejecución | [`evidencia/`](evidencia/README.md) |
| Reflexión crítica | [`docs/reflexion.md`](docs/reflexion.md) |

### Arranque rápido con Docker

```bash
cp .env.example .env     # completa los valores vacíos; para probar sin HTTPS: SESSION_SECURE_COOKIE=false
docker compose up --build
```

MediCita queda en `http://localhost:8080` y los correos que envía, en `http://localhost:8025`.

## Índice

1. [Descripción del sistema](#1-descripción-del-sistema)
2. [Objetivo](#2-objetivo)
3. [Roles de usuario](#3-roles-de-usuario)
4. [Módulos](#4-módulos)
5. [Estructura del repositorio](#5-estructura-del-repositorio)
6. [Base de datos: cómo ejecutar los scripts](#6-base-de-datos-cómo-ejecutar-los-scripts)
7. [Escenarios BDD: cómo ejecutarlos](#7-escenarios-bdd-cómo-ejecutarlos)
8. [Arquitectura de la aplicación](#8-arquitectura-de-la-aplicación)
9. [Tecnologías](#9-tecnologías)
10. [Instalación de la aplicación](#10-instalación-de-la-aplicación)
11. [Configuración](#11-configuración)
12. [Pruebas de la aplicación](#12-pruebas-de-la-aplicación)
13. [Estado del sistema](#13-estado-del-sistema)

---

## 1. Descripción del sistema

Hoy las citas se piden por llamada, WhatsApp, en persona o en registros manuales. Por eso hay información perdida o duplicada, choques de horario y sobrecarga del personal. MediCita centraliza todo ese proceso en una sola aplicación web:

- El **paciente** se registra, consulta la disponibilidad, reserva o cancela su cita y revisa su historial. No puede reprogramar: lo hace el personal administrativo a su pedido.
- El **personal administrativo** registra pacientes y reserva citas en su nombre (atención presencial o telefónica).
- El **médico** consulta su agenda, registra la atención clínica y marca inasistencias.
- El **administrador** gestiona usuarios, centros, especialidades, médicos y horarios.
- **Contabilidad** consulta y exporta reportes.

Desde la versión 1.3 incluye además cuatro mejoras sugeridas en la revisión: **recordatorio de cita** por correo el día anterior, **lista de espera** cuando no quedan franjas, **agenda del día** del médico y **indicador de inasistencias** (ver [sección 4](#4-módulos)).

El sistema aplica automáticamente las reglas de negocio del SRS. Entre ellas:

| Regla | Descripción |
| --- | --- |
| BR-001 | Un paciente solo puede tener **una cita activa por día**, en cualquier especialidad y centro. |
| BR-002 | No puede haber dos citas activas para el mismo médico, fecha y hora. |
| BR-003 | Una cita solo se cancela o reprograma hasta **2 horas antes** de la hora programada. Solo el personal administrativo reprograma (RF-14). |
| BR-008 | Los registros no se eliminan: se desactivan. |
| CON-08 | Las citas son consultables durante 1 año; después se archivan y se conservan 10 años. |

Estados de una cita: **Confirmada, Atendida, Cancelada, No asistió, Reprogramada**.

## 2. Objetivo

**Objetivo general:** centralizar y automatizar la gestión de citas médicas de los dos centros, para eliminar los conflictos de horario y que el paciente obtenga una cita en pocos minutos.

**Objetivos específicos** (SRS/PRD v1.0, sección 1.2):

| ID | Objetivo |
| --- | --- |
| O-01 | Centralizar la información de pacientes, médicos, especialidades, horarios y citas. |
| O-02 | Evitar conflictos de horario y citas duplicadas. |
| O-03 | Permitir que un paciente obtenga una cita en un máximo de **5 minutos**. |
| O-04 | Mantener organizadas las agendas de los médicos y permitir su consulta. |
| O-05 | Ofrecer reportes e historial de citas para el seguimiento de la atención. |
| O-06 | Proteger los datos personales y clínicos con control de acceso por rol. |

**Fuera del alcance de la versión 1:** notificaciones por SMS o WhatsApp, integraciones externas (salvo el correo para restablecer la contraseña, el recordatorio de cita y el aviso de la lista de espera), consulta del archivo (más de 1 año), apps móviles nativas, facturación y pagos.

## 3. Roles de usuario

| Rol | Puede hacer |
| --- | --- |
| Administrador | Usuarios, centros, especialidades, médicos y horarios; consulta citas, historial y reportes. No ve información clínica. |
| Personal administrativo | Registrar y buscar pacientes, crear su cuenta, reserva asistida, cancelar, reprogramar y buscar citas. |
| Médico | Agenda propia, registro y corrección de la atención, marcar inasistencia, historial de sus pacientes. |
| Paciente | Autorregistro, mis datos, disponibilidad, reservar, cancelar, mis citas e historial. |
| Contabilidad | Reportes de citas y de pacientes atendidos, con exportación. |

El backend verifica el rol en cada petición (middleware `rol`). El frontend además oculta las opciones no permitidas y bloquea las rutas por rol.

## 4. Módulos

| Módulo | Historias de usuario | Funcionalidad | Roles |
| --- | --- | --- | --- |
| **Acceso y usuarios** | HU-001, HU-002, HU-003, HU-024 | Inicio/cierre de sesión, captcha para pacientes, control de acceso por rol, gestión de usuarios (alta, edición, activación/desactivación), restablecimiento de contraseña por correo. | Todos / Administrador |
| **Pacientes** | HU-004, HU-005 | Autorregistro con captcha y edición de los propios datos; registro asistido y creación de cuenta por el personal. | Paciente, Personal adm. |
| **Catálogos** | HU-006 a HU-009 | Gestión de centros médicos, especialidades, médicos y horarios de atención. | Administrador |
| **Disponibilidad** | HU-010 | Consulta de franjas libres por centro, especialidad y médico. | Paciente, Personal adm. |
| **Citas** | HU-011 a HU-016 | Reserva directa y asistida, cancelación, reprogramación, mis citas y búsqueda de citas. | Paciente, Personal adm., Administrador |
| **Atención médica** | HU-017 a HU-019 | Agenda del médico con resumen del día y siguiente paciente destacado (v1.3), registro y corrección de la atención (con versiones), marcar inasistencia. | Médico |
| **Historial y archivo** | HU-020, HU-025 | Historial de citas del último año; archivado automático diario de los registros con más de 1 año. | Paciente, Médico, Administrador |
| **Reportes** | HU-021 a HU-023 | Reporte de citas por estado, médico y especialidad; reporte de pacientes atendidos por día, semana y mes; exportación a PDF y Excel (XLSX). | Administrador, Contabilidad |
| **Mejoras v1.3** | HU-026 a HU-028 | **Recordatorio de cita:** correo el día anterior (comando `citas:recordar`, 18:00). **Lista de espera:** el paciente se anota si no hay franjas y recibe un correo cuando alguien cancela o reprograma. **Indicador de inasistencias:** tasa de «No asistió» por especialidad y médico. | Paciente, sistema / Administrador, Contabilidad |
| **Feriados de Bolivia (v1.5)** | HU-029 | Feriados nacionales del DS 2750 calculados para cualquier año (con traslado al lunes, DS 5483) y efeméride departamental (La Paz, 16 de julio). En un feriado **nadie** puede reservar ni reprogramar: el calendario los muestra deshabilitados. El Administrador registra los cambios decretados cada año. | Todos / Administrador |

## 5. Estructura del repositorio

```text
Medi_Citas/
├── README.md
├── Dockerfile, docker-compose.yml, .env.example
├── .github/workflows/ci.yml        Pipeline con puerta de calidad
├── src/
│   ├── backend/                    API Laravel 13
│   └── frontend/                   SPA Vue 3 + Quasar
├── tests/
│   ├── unit/                       Lógica sin base de datos (PHPUnit)
│   ├── integration/                API y base de datos (PHPUnit)
│   ├── bdd/                        Arranque de Laravel con reloj de prueba
│   ├── e2e/                        Flujos críticos y accesibilidad (Playwright, axe)
│   └── performance/                Prueba de carga
├── features/                       Escenarios Gherkin, step_definitions/ y support/
├── database/                       schema.sql, seed.sql y verificar.sql
├── docker/                         Configuración de Apache y arranque del contenedor
├── agents/                         Los 5 agentes: prompt, permisos y límites; herramientas/
├── .claude/agents/                 Los mismos agentes, en el formato que carga Claude Code
├── docs/
│   ├── PRD.md, historias-usuario.md, trazabilidad.md, bitacora-ia.md, reflexion.md, pipeline.md
│   ├── arquitectura/               C4, ADR y openapi.yaml
│   ├── seguridad/                  STRIDE, ASVS, OWASP Top 10, LLM Top 10 y hallazgos
│   ├── calidad/                    Modelo ISO/IEC 25010 y umbrales
│   ├── modelo-er/, bdd/, agentes/  Entregables del segundo parcial
│   └── levantamiento-inicial.md
└── evidencia/                      Veredictos de los agentes y ejecuciones
```

## 6. Base de datos: cómo ejecutar los scripts

**Motor:** PostgreSQL **16 o superior**. Los scripts se probaron en PostgreSQL 16.15; usan `btree_gist`, restricciones `EXCLUDE` e índices únicos parciales, que no existen en MySQL.

Requisitos: PostgreSQL 16+ con el cliente `psql` y un usuario con permiso para crear bases y extensiones (por ejemplo, `postgres`). Desde la raíz del repositorio:

```bash
# 1. Crear una base vacía
createdb -U postgres -E UTF8 db_MediCitas

# 2. Estructura: 13 tablas, claves, restricciones, índices y comentarios
psql -U postgres -d db_MediCitas -v ON_ERROR_STOP=1 -f database/schema.sql

# 3. Datos de prueba
psql -U postgres -d db_MediCitas -v ON_ERROR_STOP=1 -f database/seed.sql

# 4. (Opcional) Comprobar las reglas que garantiza la base de datos
psql -U postgres -d db_MediCitas -f database/verificar.sql
```

En Windows, si `psql` no está en el PATH, usa la ruta completa (por ejemplo, `"C:\Program Files\PostgreSQL\16\bin\psql.exe"`) o ejecuta los archivos desde pgAdmin (*Query Tool* → abrir archivo → ejecutar) en el mismo orden.

**`seed.sql`** carga datos realistas con fechas relativas al día en que se ejecuta, así que las citas futuras siempre son futuras:

| Datos | Cantidad |
|---|---|
| Roles | 5 |
| Usuarios | 16: 1 Administrador, 2 Personal administrativo, 6 Médicos, 1 Contabilidad, 6 Pacientes. `admin` y `pchavez` están desactivados |
| Pacientes | 8 (2 sin cuenta, registrados en ventanilla) |
| Centros / especialidades | 2 / 6 (una inactiva) |
| Médicos / horarios | 6 / 16 (uno inactivo) |
| Citas | 22: 8 confirmadas, 8 atendidas, 2 canceladas, 2 no asistió, 2 reprogramadas (2 archivadas) |
| Atenciones / versiones | 8 / 2 |
| Lista de espera (v1.3) | 4 inscripciones, una por estado; 7 citas con el recordatorio ya enviado |
| Feriados decretados (v1.5) | 5 cambios de 2026 (DS 5521); los feriados de ley los calcula la aplicación |

Usuarios de prueba (contraseña de todos: `ClavePrueba#2027`): `mgarcia` y `ehuanca` (Personal administrativo), `lpaz`, `arojas`, `jquispe`, `smamani`, `rvargas` y `cflores` (Médicos), `crios` (Contabilidad), `jperez`, `lcondori`, `mtorrez`, `vgutierrez` y `dalanoca` (Pacientes). Son datos solo para desarrollo y pruebas.

El administrador `admin` se carga **desactivado**, porque la contraseña de ese archivo es pública. Para usarlo, ejecuta `php artisan tinker` en `src/backend` y escribe, con tu propia contraseña:

```php
App\Models\User::firstWhere('username', 'admin')->update(['password' => 'TU_CONTRASEÑA', 'estado' => true]);
```

**`verificar.sql`** muestra el conteo de registros y de citas por estado, e intenta violar ocho reglas: BR-001 (una cita por paciente y día), BR-002 (sin citas solapadas por médico), RF-09 (sin horarios solapados), estados válidos, BR-008 (no eliminar registros relacionados) y RF-14 (una reprogramación por cita). Debe mostrar seis líneas `OK`. Todo corre dentro de una transacción que se revierte, así que no modifica los datos.

El diseño del modelo (diccionario de datos, normalización a 3FN y justificación de los índices) está en [`docs/modelo-er/diccionario-datos.md`](docs/modelo-er/diccionario-datos.md).

## 7. Escenarios BDD: cómo ejecutarlos

Requisitos: Node.js 20 o superior (para Cucumber) y Python 3 (para el validador). Desde la raíz del repositorio:

```bash
npm install            # instala @cucumber/cucumber (una sola vez)
npm run bdd:validar    # estructura y trazabilidad de los .feature
npm run bdd:dry        # sintaxis con el parser oficial de Cucumber, sin ejecutar pasos
npm run bdd            # ejecución completa (genera reports/cucumber-report.html)
```

Para ejecutar solo una parte, filtra por etiqueta: `npx cucumber-js --tags "@HU-011"` o `npx cucumber-js --tags "@must and not @pendiente-validacion"`.

La ejecución completa necesita PHP 8.4, las dependencias del backend y una base PostgreSQL vacía:

```bash
createdb medicitas_bdd
BDD_DB_USERNAME=postgres BDD_DB_PASSWORD=tu_clave npm run bdd     # todos
BDD_DB_USERNAME=postgres BDD_DB_PASSWORD=tu_clave npm run bdd:must  # solo historias Must
```

**Resultado (16/12/2026):** 346 de 346 escenarios y 2384 pasos en verde, en unos 4 minutos. Cucumber cuenta 346 porque expande cada fila de `Ejemplos`. Más detalle en [`docs/bdd/README.md`](docs/bdd/README.md) y [`tests/README.md`](tests/README.md).

## 8. Arquitectura de la aplicación

Aplicación web de tres capas: una SPA (Single Page Application) que consume una API REST del backend, y una base de datos relacional.

```mermaid
flowchart LR
    U["Usuarios<br/>(Chrome / Edge,<br/>PC, tablet o móvil)"] -->|HTTPS| F

    subgraph Cliente
      F["Frontend SPA<br/>Vue 3 + Quasar<br/>Pinia · Vue Router"]
    end

    subgraph Servidor
      A["API Laravel 13 (PHP 8.4)<br/>/api/*<br/>Controladores · Middleware rol/activo<br/>Form Requests · Servicios"]
      S["Programador de tareas<br/>citas:archivar (02:00)<br/>cache:limpiar-vencida (03:00)<br/>citas:recordar (18:00)"]
    end

    F -->|"JSON + cookie de sesión<br/>X-XSRF-TOKEN"| A
    A -->|Eloquent ORM| DB[("PostgreSQL 16")]
    S --> DB
    A -->|SMTP| M["Servicio de correo<br/>(restablecer contraseña)"]
```

**Puntos clave**

- **Autenticación por sesión** de Laravel (cookie), no tokens. El frontend pide `/api/csrf-cookie` y envía el token CSRF en la cabecera `X-XSRF-TOKEN` en cada POST/PUT/PATCH.
- **Mismo origen:** en desarrollo, el servidor de Quasar (puerto 9005) hace de proxy de `/api` hacia Laravel (puerto 8000). Así las cookies funcionan sin configurar CORS. En producción conviene servir el frontend compilado y la API bajo el mismo dominio.
- **Autorización en dos capas:** `config/funciones.js` define el menú y las rutas de cada rol en el frontend. El middleware `rol:<Rol>` de Laravel vuelve a verificar el rol en cada petición.
- **Seguridad:**
  - **Contraseñas:** como máximo 100 fallos por hora y cuenta, con espera progresiva y sin bloquear la cuenta. La cookie cifrada `dispositivo_conocido` da al titular 10 fallos por hora aparte; no da acceso ([ADR-008](docs/arquitectura/adr/ADR-008-limite-contrasenas-dispositivo.md)).
  - **Captcha** aritmético accesible para pacientes: 5 fallos seguidos bloquean 15 minutos.
  - **Límite de peticiones por IP y por minuto**, con un contador por ruta: 120 en login y captcha, 10 en registro y en restablecer la contraseña, y 5 al pedir el enlace.
  - Contraseñas con bcrypt (mínimo 12 caracteres, con letras y números), cookie de sesión `Secure` en producción, API sin CORS y cuentas inactivas bloqueadas (middleware `activo`).
  - Riesgos abiertos: [`docs/seguridad/hallazgos.md`](docs/seguridad/hallazgos.md).
- **Tareas programadas** (hora de La Paz): `citas:archivar` (02:00) archiva las citas con más de 1 año; `cache:limpiar-vencida` (03:00) borra los contadores de intentos vencidos; `citas:recordar` (18:00) envía el recordatorio de las citas de mañana (RF-26).
- **Lista de espera (RF-27):** al cancelar o reprogramar una cita, `CitaService` llama a `ListaEsperaService`, que avisa por correo a los inscritos de ese médico y esa fecha.

**Capas del backend (`src/backend/app`)**

| Capa | Contenido |
| --- | --- |
| `Http/Controllers` | `Auth/` (login, captcha, registro, contraseña), `UserController`, `RolController`, `CentroMedicoController`, `EspecialidadController`, `MedicoController`, `HorarioAtencionController`, `DisponibilidadController`, `CitaController`, `AgendaController`, `HistorialController`, `PacienteController`, `MisDatosController`, `ReporteController` |
| `Http/Middleware` | `EnsureRol`, `EnsureUsuarioActivo`, `CabecerasSeguridad` |
| `Http/Requests` | Validación de formularios (reglas de paciente, registro, etc.) |
| `Models` | `User`, `Rol`, `Paciente`, `CentroMedico`, `Especialidad`, `Medico`, `HorarioAtencion`, `Cita`, `Atencion`, `AtencionVersion`, `ListaEspera` |
| `Services` | `CitaService`, `DisponibilidadService`, `ListaEsperaService`, `ReporteService`, `FeriadoService`, `Captcha`, `LimiteContrasenas`, `DispositivoConocido`, `Exportacion/PdfSimple`, `Exportacion/XlsxSimple` |
| `Notifications` | `RestablecerContrasenaNotification`, `RecordatorioCitaNotification`, `FranjaLiberadaNotification` |
| `Console/Commands` | `ArchivarCitasVencidas` (`citas:archivar`), `EnviarRecordatoriosCitas` (`citas:recordar`), `LimpiarCacheVencida` (`cache:limpiar-vencida`) |

**Modelo de datos**

El modelo de 13 tablas está en `database/schema.sql`, con su diagrama y diccionario en `docs/modelo-er/` (sección 6). La aplicación crea sus tablas con las migraciones de `src/backend/database/migrations`.

## 9. Tecnologías

### Backend

| Tecnología | Versión | Uso |
| --- | --- | --- |
| PHP | ≥ 8.4.1 | Lenguaje del servidor |
| Laravel | 13.x | Framework web y API REST: rutas, Eloquent ORM, validación, sesiones, colas, programador de tareas |
| Composer | 2.x | Gestor de dependencias PHP |
| PostgreSQL | ≥ 16 | Base de datos relacional |
| PHPUnit | 12.x | Pruebas automatizadas |
| Laravel Pint | 1.x | Formato de código PHP |
| Laravel Pail / Tinker | — | Logs en vivo / consola interactiva (desarrollo) |
| Apache | — | Servidor web propuesto para producción (SRS CON-04) |

### Frontend

| Tecnología | Versión | Uso |
| --- | --- | --- |
| Node.js | ^22.12, ^24 o ≥ 26 | Entorno de compilación |
| Vue.js | 3.5 | Framework de interfaz |
| Quasar Framework | 2.x (`@quasar/app-vite` 3.x, Vite) | Componentes UI (Material Design 3), compilación y servidor de desarrollo |
| Vue Router | 5.x | Navegación y protección de rutas por rol |
| Pinia | 4.x | Estado global (sesión del usuario) |
| ECharts + vue-echarts | 6.x / 8.x | Gráficos de los reportes |
| Quasar QCalendar | 5.x | Calendario de agenda y disponibilidad |

La interfaz partió de la plantilla *Quasar Admin* y se adaptó a MediCita.

### Herramientas de calidad y documentación

- **Gherkin / Cucumber 13** — escenarios BDD en español (`features/`), ejecutables con `@cucumber/cucumber`.
- **Python 3** — validador de estructura y trazabilidad de los `.feature` (`docs/bdd/herramientas/validar_bdd.py`).
- **Mermaid** — fuente del diagrama ER (`docs/modelo-er/diagrama-er.mmd`).
- **Git** — control de versiones, con un commit por entregable.

## 10. Instalación de la aplicación

### Requisitos previos

- PHP 8.4.1 o superior (lo exige `composer.lock`), con las extensiones `pdo_pgsql`, `mbstring`, `openssl`, `zip` y `fileinfo`
- Composer 2
- PostgreSQL 16 o superior
- Node.js 22.12+ (o 24) y npm
- Git

### 1. Clonar el repositorio

```bash
git clone https://github.com/dlinaresbca1-design/Medi_Citas.git
cd Medi_Citas
```

### 2. Crear la base de datos

```sql
CREATE DATABASE "db_MediCitas" ENCODING 'UTF8';
```

La aplicación crea sus tablas con las migraciones de Laravel (paso 3). Para revisar solo el modelo de datos, sin la aplicación, usa los scripts de la sección 6.

### 3. Backend (Laravel)

```bash
cd src/backend
composer install
cp .env.example .env           # En Windows: copy .env.example .env
php artisan key:generate
# Edita .env con los datos de tu base de datos (ver sección 11)
php artisan migrate --seed     # Crea las tablas, los roles y el administrador inicial
php artisan serve              # http://127.0.0.1:8000
```

**Datos de prueba (opcional, solo en desarrollo):**

```bash
php artisan db:seed --class=UsuariosPruebaSeeder
```

Crea un usuario por rol (`mgarcia` Personal administrativo, `lpaz` Médico, `crios` Contabilidad, `jperez` Paciente), además de los centros Sur y Norte, las especialidades Pediatría y Cardiología y un horario de ejemplo. La contraseña de prueba está en el propio seeder. Este seeder no se ejecuta en producción.

### 4. Frontend (Quasar)

En otra terminal:

```bash
cd src/frontend
npm install
npm run dev                    # http://localhost:9005
```

El frontend redirige `/api` a `http://127.0.0.1:8000`. Para usar otra dirección del backend, define la variable `API_URL` antes de `npm run dev`.

### 5. Primer ingreso

Entra en `http://localhost:9005` con el administrador inicial. Sus datos salen de las variables `ADMIN_USERNAME`, `ADMIN_NOMBRES`, `ADMIN_APELLIDOS`, `ADMIN_EMAIL` y `ADMIN_PASSWORD` del archivo `.env`, que debes completar **antes** de `php artisan migrate --seed`. Si falta alguna, o la contraseña tiene menos de 12 caracteres o no combina letras y números, la siembra se detiene y explica qué corregir. Si ya existe un administrador, no se modifica.

> **Instalaciones anteriores al 15/12/2026:** creaban el administrador con una contraseña fija que estuvo publicada en el repositorio. Cámbiala desde *Gestión de usuarios*.

### Compilación para producción

```bash
# Frontend: genera src/frontend/dist/spa
cd src/frontend && npm run build

# Backend (desde la raíz del repositorio)
cd src/backend
composer install --no-dev --optimize-autoloader
php artisan migrate --force --seed
# Borra ahora ADMIN_PASSWORD del .env: si no, quedaría en texto plano en la caché
php artisan config:cache && php artisan route:cache
```

Publica `src/frontend/dist/spa` y la API (`src/backend/public`) bajo el **mismo dominio** con Apache. Dirige `/api/*` a Laravel y el resto a la SPA, que debe responder con `index.html` en rutas desconocidas. Usa HTTPS.

## 11. Configuración

### Variables principales de `src/backend/.env`

| Variable | Ejemplo | Descripción |
| --- | --- | --- |
| `APP_NAME` | `MediCita` | Nombre que aparece en los correos |
| `APP_ENV` | `local` / `production` | Entorno |
| `APP_DEBUG` | `true` / `false` | Debe ser `false` en producción |
| `APP_URL` | `http://localhost:8000` | URL del backend |
| `FRONTEND_URL` | `http://localhost:9005` | URL del frontend (para el enlace de restablecer contraseña) |
| `APP_LOCALE` | `es` | Idioma (el SRS pide español de Bolivia) |
| `FERIADOS_DEPARTAMENTO` | `La Paz` | Departamento de los centros: agrega su efeméride departamental al calendario de feriados. Vacío = solo feriados nacionales (`config/feriados.php`) |
| `DB_CONNECTION` | `pgsql` | Motor de base de datos |
| `DB_HOST` / `DB_PORT` | `127.0.0.1` / `5432` | Servidor PostgreSQL |
| `DB_DATABASE` | `db_MediCitas` | Nombre de la base de datos |
| `DB_USERNAME` / `DB_PASSWORD` | — | Credenciales de PostgreSQL |
| `SESSION_DRIVER` | `database` | Las sesiones se guardan en la base de datos |
| `SESSION_LIFETIME` | `120` | Minutos de inactividad antes de cerrar sesión |
| `SESSION_SECURE_COOKIE` | `true` / `false` | La cookie de sesión exige HTTPS. En producción es `true` aunque quede vacía; usa `false` solo para probar sin HTTPS |
| `TRUSTED_PROXIES` | `10.0.0.5` | IP exacta con la que el proxy HTTPS llega a la aplicación (varias, separadas por comas). Vacía = ninguna. Si hay proxy y no se indica, todos los usuarios comparten los límites de intentos. `*` no se admite |
| `ADMIN_USERNAME`, `ADMIN_NOMBRES`, `ADMIN_APELLIDOS`, `ADMIN_EMAIL`, `ADMIN_PASSWORD` | — | Administrador inicial. Obligatorias en la primera instalación; después, borra `ADMIN_PASSWORD` |
| `QUEUE_CONNECTION` / `CACHE_STORE` | `database` | Colas y caché en la base de datos |
| `MAIL_MAILER` | `log` / `smtp` | Con `log` los correos se escriben en `storage/logs`. Usa `smtp` para enviarlos de verdad |
| `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` | — | Servidor de correo saliente |

Con Docker, las variables van en el `.env` de la raíz (ver `.env.example`). La aplicación solo escucha en `127.0.0.1`, en el puerto `PUERTO` (8080 por defecto): en un servidor, el proxy HTTPS recibe las visitas y las reenvía ahí.

La zona horaria está fijada en `config/app.php` como `America/La_Paz` (UTC-4).

> El archivo `.env` contiene credenciales y **no se sube al repositorio** (está en `.gitignore`). Sube solo `.env.example`.

### Tareas programadas (archivado y recordatorios)

El archivado de citas de más de 1 año (02:00) y el recordatorio de las citas de mañana (18:00) necesitan que el programador de Laravel corra cada minuto:

- **Linux (cron):**
  ```
  * * * * * cd /ruta/a/src/backend && php artisan schedule:run >> /dev/null 2>&1
  ```
- **Windows:** crea una tarea en el *Programador de tareas* que ejecute `php artisan schedule:run` cada minuto en la carpeta `src/backend`.
- **Desarrollo:** `php artisan schedule:work`.

También se pueden lanzar a mano: `php artisan citas:archivar` y `php artisan citas:recordar` (o `php artisan citas:recordar --fecha=AAAA-MM-DD` para otra fecha).

### Frontend

| Archivo / variable | Descripción |
| --- | --- |
| `quasar.config.js` → `devServer.port` | Puerto del servidor de desarrollo (9005) |
| `API_URL` (variable de entorno) | Destino del proxy `/api` (por defecto `http://127.0.0.1:8000`) |
| `src/config/funciones.js` | Funciones del sistema, sección del menú y roles permitidos |

## 12. Pruebas de la aplicación

Los escenarios BDD se ejecutan con Cucumber (sección 7). La aplicación tiene además sus propias pruebas:

### Backend (PHPUnit)

```bash
cd src/backend
composer test        # o: php artisan test
```

Están en `tests/unit` (lógica sin base de datos) y `tests/integration`, organizadas por módulo. Cómo ejecutar cada nivel de la pirámide: [`tests/README.md`](tests/README.md).

### Frontend

```bash
cd src/frontend
npm run check        # Revisa componentes, tokens de diseño y fuentes
```

## 13. Estado del sistema

**Versión:** 1.7 — proyecto final (aplicación, seguridad, calidad, pipeline y agentes; pendiente el despliegue en un servidor)

| Fase | Estado |
| --- | --- |
| Levantamiento de información | ✅ Completado |
| PRD | ✅ Validado (v1.2: MoSCoW e IDs RF-xx / RNF-xx) |
| Historias de usuario (HU-001 a HU-025) | ✅ Completadas, con evaluación INVEST |
| Modelo ER, diccionario de datos y 3FN | ✅ Completado |
| Base de datos: `schema.sql`, `seed.sql` y `verificar.sql` | ✅ Probados en PostgreSQL 16.15 |
| Especificación BDD (Gherkin) y trazabilidad | ✅ Completada; ejecutable con Cucumber |
| Mejoras v1.3: recordatorio, lista de espera, agenda del día e indicador de inasistencias | ✅ Implementadas y probadas |
| Feriados de Bolivia (v1.5) | ✅ Implementado y probado |
| Bitácora de IA | ✅ Completada (faltan los modelos de las etapas 1 a 5) |
| Backend: API de los 8 módulos | ✅ Implementado |
| Frontend: pantallas de los 8 módulos | ✅ Implementado |
| Pruebas unitarias y de integración | ✅ Cobertura superior al 94 % de líneas |
| Escenarios BDD ejecutables | ✅ 346 de 346 en verde |
| Despliegue en producción (hosting, HTTPS, correo SMTP) | ⏳ Pendiente |

**Avance por módulo**

| Módulo | Backend | Frontend |
| --- | :---: | :---: |
| Acceso y usuarios | ✅ | ✅ |
| Pacientes | ✅ | ✅ |
| Catálogos | ✅ | ✅ |
| Disponibilidad | ✅ | ✅ |
| Citas | ✅ | ✅ |
| Atención médica | ✅ | ✅ |
| Historial y archivo | ✅ | ✅ |
| Reportes y exportación | ✅ | ✅ |
| Mejoras v1.3 | ✅ | ✅ |
| Feriados de Bolivia | ✅ | ✅ |

**Pendientes conocidos**

- Hay hallazgos abiertos en `docs/bdd/HALLAZGOS_BDD.md`. Por ejemplo, qué pasa con una cita *Confirmada* cuya fecha ya pasó, y los estados que debe incluir el reporte de citas.
- Falta la validación legal sobre la protección de datos de salud en Bolivia (SRS CON-07).
- El correo viene configurado en modo `log`. Hay que configurar SMTP para que el restablecimiento de contraseña, el recordatorio de cita y el aviso de la lista de espera envíen correos reales.
- El frontend aún incluye páginas de demostración de la plantilla original (`Dashboard`, `Pricing`, `Map`, etc.) que conviene eliminar.
- Seguridad: los hallazgos abiertos están en `docs/seguridad/hallazgos.md`.

---

**Integrante:** Dennis Linares — Taller 3, UBI La Paz (2026)
