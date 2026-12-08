# MediCita — Sistema de Gestión de Citas Médicas

Aplicación web para gestionar las citas médicas entre pacientes, médicos y personal administrativo de dos centros médicos.

Proyecto académico — UBI, Taller 3, Etapa 1 (Semestre 2-2026).

---

## Índice

1. [Función del sistema](#1-función-del-sistema)
2. [Objetivo](#2-objetivo)
3. [Roles de usuario](#3-roles-de-usuario)
4. [Módulos](#4-módulos)
5. [Arquitectura](#5-arquitectura)
6. [Tecnologías](#6-tecnologías)
7. [Estructura del repositorio](#7-estructura-del-repositorio)
8. [Instalación](#8-instalación)
9. [Configuración](#9-configuración)
10. [Pruebas](#10-pruebas)
11. [Estado del sistema](#11-estado-del-sistema)
12. [Documentación del proyecto](#12-documentación-del-proyecto)

---

## 1. Función del sistema

Hoy las citas se piden por llamada, WhatsApp, en persona o en registros manuales. Por eso hay información perdida o duplicada, choques de horario y sobrecarga del personal. MediCita centraliza todo ese proceso en una sola aplicación web:

- El **paciente** se registra, consulta la disponibilidad, reserva, cancela o reprograma su cita y revisa su historial.
- El **personal administrativo** registra pacientes y reserva citas en su nombre (atención presencial o telefónica).
- El **médico** consulta su agenda, registra la atención clínica y marca inasistencias.
- El **administrador** gestiona usuarios, centros, especialidades, médicos y horarios.
- **Contabilidad** consulta y exporta reportes.

El sistema aplica automáticamente las reglas de negocio del SRS. Entre ellas:

| Regla | Descripción |
| --- | --- |
| BR-001 | Un paciente solo puede tener **una cita activa por día**, en cualquier especialidad y centro. |
| BR-002 | No puede haber dos citas activas para el mismo médico, fecha y hora. |
| BR-003 | Una cita solo se cancela o reprograma hasta **2 horas antes** de la hora programada. |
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

**Fuera del alcance de la versión 1:** notificaciones y recordatorios, integraciones externas (salvo el correo para restablecer contraseña), consulta del archivo (más de 1 año), apps móviles nativas, facturación y pagos.

## 3. Roles de usuario

| Rol | Puede hacer |
| --- | --- |
| Administrador | Usuarios, centros, especialidades, médicos y horarios; consulta citas, historial y reportes. No ve información clínica. |
| Personal administrativo | Registrar y buscar pacientes, crear su cuenta, reserva asistida, cancelar, reprogramar y buscar citas. |
| Médico | Agenda propia, registro y corrección de la atención, marcar inasistencia, historial de sus pacientes. |
| Paciente | Autorregistro, mis datos, disponibilidad, reservar, cancelar, reprogramar, mis citas e historial. |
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
| **Atención médica** | HU-017 a HU-019 | Agenda del médico, registro y corrección de la atención (con versiones), marcar inasistencia. | Médico |
| **Historial y archivo** | HU-020, HU-025 | Historial de citas del último año; archivado automático diario de los registros con más de 1 año. | Paciente, Médico, Administrador |
| **Reportes** | HU-021 a HU-023 | Reporte de citas por estado, médico y especialidad; reporte de pacientes atendidos por día, semana y mes; exportación a PDF y Excel (XLSX). | Administrador, Contabilidad |

## 5. Arquitectura

Aplicación web de tres capas: una SPA (Single Page Application) que consume una API REST del backend, y una base de datos relacional.

```mermaid
flowchart LR
    U["Usuarios<br/>(Chrome / Edge,<br/>PC, tablet o móvil)"] -->|HTTPS| F

    subgraph Cliente
      F["Frontend SPA<br/>Vue 3 + Quasar<br/>Pinia · Vue Router"]
    end

    subgraph Servidor
      A["API Laravel 13 (PHP 8.3)<br/>/api/*<br/>Controladores · Middleware rol/activo<br/>Form Requests · Servicios"]
      S["Programador de tareas<br/>citas:archivar (02:00)"]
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
- **Seguridad:** captcha aritmético accesible (bloqueo tras 5 fallos), límite de peticiones (`throttle`) en login, registro y restablecimiento, contraseñas con bcrypt, y usuarios inactivos bloqueados (middleware `activo`).
- **Tarea programada:** el comando `citas:archivar` corre a diario a las 02:00 (America/La_Paz) y archiva las citas con más de 1 año.

**Capas del backend (`05_APP/backend/app`)**

| Capa | Contenido |
| --- | --- |
| `Http/Controllers` | `Auth/` (login, captcha, registro, contraseña), `UserController`, `RolController`, `CentroMedicoController`, `EspecialidadController`, `MedicoController`, `HorarioAtencionController`, `DisponibilidadController`, `CitaController`, `AgendaController`, `HistorialController`, `PacienteController`, `MisDatosController`, `ReporteController` |
| `Http/Middleware` | `EnsureRol`, `EnsureUsuarioActivo` |
| `Http/Requests` | Validación de formularios (reglas de paciente, registro, etc.) |
| `Models` | `User`, `Rol`, `Paciente`, `CentroMedico`, `Especialidad`, `Medico`, `HorarioAtencion`, `Cita`, `Atencion`, `AtencionVersion` |
| `Services` | `Captcha`, `Exportacion/PdfSimple`, `Exportacion/XlsxSimple` |
| `Console/Commands` | `ArchivarCitasVencidas` (`citas:archivar`) |

**Modelo de datos**

Las tablas se crean con las migraciones de `05_APP/backend/database/migrations`: usuarios y roles, pacientes, catálogos (centros, especialidades, médicos, horarios), citas, y atenciones con su historial de versiones. El script SQL de referencia y el diagrama entidad-relación están en `03_ER BD/`.

## 6. Tecnologías

### Backend

| Tecnología | Versión | Uso |
| --- | --- | --- |
| PHP | ≥ 8.3 | Lenguaje del servidor |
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

- **Gherkin / Cucumber** — especificación BDD en español (`04_BDD/docs/pruebas/bdd`).
- **Python 3** — validador estructural de los `.feature` (`herramientas/validar_bdd.py`).
- **Git** — control de versiones.

## 7. Estructura del repositorio

```text
Medi_Citas/
├── 01_PRD/                  Levantamiento inicial y SRS/PRD v1.0 validado
├── 02_Historias_Usuario/    Historias de usuario HU-001 … HU-025
├── 03_ER BD/                Modelo entidad-relación y script database.sql
├── 04_BDD/                  Especificación BDD (Gherkin), casos de prueba y trazabilidad
├── 05_APP/                  Código fuente de la aplicación
│   ├── backend/             API Laravel 13
│   │   ├── app/             Controladores, modelos, middleware, servicios, comandos
│   │   ├── database/        Migraciones y seeders
│   │   ├── routes/web.php   Rutas /api/*
│   │   ├── routes/console.php  Tareas programadas
│   │   └── tests/           Pruebas Feature y Unit (PHPUnit)
│   └── frontend/            SPA Vue 3 + Quasar
│       ├── src/config/funciones.js  Funciones del sistema y roles (menú y rutas)
│       ├── src/pages/       Páginas por módulo (usuarios, catalogos, pacientes, citas, atencion, reportes)
│       ├── src/services/api.js  Cliente HTTP de la API
│       ├── src/stores/auth.js   Estado de sesión
│       └── quasar.config.js Configuración, puerto 9005 y proxy /api
└── Entregables/             Presentación y PDF de la Etapa 2
```

## 8. Instalación

### Requisitos previos

- PHP 8.3 o superior, con las extensiones `pdo_pgsql`, `mbstring`, `openssl`, `zip` y `fileinfo`
- Composer 2
- PostgreSQL 16 o superior
- Node.js 22.12+ (o 24) y npm
- Git

### 1. Clonar el repositorio

```bash
git clone https://gitlab.com/medicitas/medicitas.git
cd medicitas
```

### 2. Crear la base de datos

```sql
CREATE DATABASE "db_MediCitas" ENCODING 'UTF8';
```

### 3. Backend (Laravel)

```bash
cd 05_APP/backend
composer install
cp .env.example .env           # En Windows: copy .env.example .env
php artisan key:generate
# Edita .env con los datos de tu base de datos (ver sección 9)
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
cd 05_APP/frontend
npm install
npm run dev                    # http://localhost:9005
```

El frontend redirige `/api` a `http://127.0.0.1:8000`. Para usar otra dirección del backend, define la variable `API_URL` antes de `npm run dev`.

### 5. Primer ingreso

Entra en `http://localhost:9005` con el administrador inicial que crea `AdministradorSeeder`. **Antes de producción, cambia en ese seeder el usuario, el correo y la contraseña.**

### Compilación para producción

```bash
# Frontend: genera 05_APP/frontend/dist/spa
cd 05_APP/frontend && npm run build

# Backend (desde la raíz del repositorio)
cd 05_APP/backend
composer install --no-dev --optimize-autoloader
php artisan config:cache && php artisan route:cache
php artisan migrate --force --seed
```

Publica `05_APP/frontend/dist/spa` y la API (`05_APP/backend/public`) bajo el **mismo dominio** con Apache. Dirige `/api/*` a Laravel y el resto a la SPA, que debe responder con `index.html` en rutas desconocidas. Usa HTTPS.

## 9. Configuración

### Variables principales de `05_APP/backend/.env`

| Variable | Ejemplo | Descripción |
| --- | --- | --- |
| `APP_NAME` | `MediCita` | Nombre que aparece en los correos |
| `APP_ENV` | `local` / `production` | Entorno |
| `APP_DEBUG` | `true` / `false` | Debe ser `false` en producción |
| `APP_URL` | `http://localhost:8000` | URL del backend |
| `FRONTEND_URL` | `http://localhost:9005` | URL del frontend (para el enlace de restablecer contraseña) |
| `APP_LOCALE` | `es` | Idioma (el SRS pide español de Bolivia) |
| `DB_CONNECTION` | `pgsql` | Motor de base de datos |
| `DB_HOST` / `DB_PORT` | `127.0.0.1` / `5432` | Servidor PostgreSQL |
| `DB_DATABASE` | `db_MediCitas` | Nombre de la base de datos |
| `DB_USERNAME` / `DB_PASSWORD` | — | Credenciales de PostgreSQL |
| `SESSION_DRIVER` | `database` | Las sesiones se guardan en la base de datos |
| `SESSION_LIFETIME` | `120` | Minutos de inactividad antes de cerrar sesión |
| `QUEUE_CONNECTION` / `CACHE_STORE` | `database` | Colas y caché en la base de datos |
| `MAIL_MAILER` | `log` / `smtp` | Con `log` los correos se escriben en `storage/logs`. Usa `smtp` para enviarlos de verdad |
| `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` | — | Servidor de correo saliente |

La zona horaria está fijada en `config/app.php` como `America/La_Paz` (UTC-4).

> El archivo `.env` contiene credenciales y **no se sube al repositorio** (está en `.gitignore`). Sube solo `.env.example`.

### Tarea programada (archivado diario)

El archivado de citas de más de 1 año necesita que el programador de Laravel corra cada minuto:

- **Linux (cron):**
  ```
  * * * * * cd /ruta/a/05_APP/backend && php artisan schedule:run >> /dev/null 2>&1
  ```
- **Windows:** crea una tarea en el *Programador de tareas* que ejecute `php artisan schedule:run` cada minuto en la carpeta `05_APP/backend`.
- **Desarrollo:** `php artisan schedule:work`.

También se puede lanzar a mano con `php artisan citas:archivar`.

### Frontend

| Archivo / variable | Descripción |
| --- | --- |
| `quasar.config.js` → `devServer.port` | Puerto del servidor de desarrollo (9005) |
| `API_URL` (variable de entorno) | Destino del proxy `/api` (por defecto `http://127.0.0.1:8000`) |
| `src/config/funciones.js` | Funciones del sistema, sección del menú y roles permitidos |

## 10. Pruebas

### Backend (PHPUnit)

```bash
cd 05_APP/backend
composer test        # o: php artisan test
```

Las pruebas Feature están organizadas por módulo: `AccesoUsuarios`, `Pacientes`, `Catalogos`, `Citas`, `Atencion` y `Reportes`.

### Especificación BDD

`04_BDD/docs/pruebas/bdd` contiene los escenarios Gherkin en español, organizados por módulo, con casos de prueba y una matriz de trazabilidad FR → HU → escenario. Para validar su estructura:

```bash
cd 04_BDD/docs/pruebas/bdd
python3 herramientas/validar_bdd.py . ../../../../02_Historias_Usuario/historias_usuario_final
```

### Frontend

```bash
cd 05_APP/frontend
npm run check        # Revisa componentes, tokens de diseño y fuentes
```

## 11. Estado del sistema

**Versión:** 1.0 — **En desarrollo (Etapa 1 del Taller 3)**

| Fase | Estado |
| --- | --- |
| Levantamiento de información | ✅ Completado |
| SRS/PRD | ✅ Validado (v1.0; v1.1 cambia el motor a PostgreSQL) |
| Historias de usuario (HU-001 a HU-025) | ✅ Completadas |
| Modelo entidad-relación y script SQL | ✅ Completado |
| Especificación BDD (Gherkin) y trazabilidad | ✅ Completada |
| Backend: API de los 8 módulos | ✅ Implementado |
| Frontend: pantallas de los 8 módulos | ✅ Implementado |
| Pruebas automatizadas del backend | 🟡 Pruebas Feature por módulo; falta ampliar la cobertura |
| Automatización de los escenarios BDD con Cucumber | ⏳ Pendiente |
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

**Pendientes conocidos**

- Hay hallazgos abiertos en `04_BDD/docs/pruebas/bdd/HALLAZGOS_BDD.md`. Por ejemplo, qué pasa con una cita *Confirmada* cuya fecha ya pasó, y los estados que debe incluir el reporte de citas.
- Falta la validación legal sobre la protección de datos de salud en Bolivia (SRS CON-07).
- El correo viene configurado en modo `log`. Hay que configurar SMTP para que el restablecimiento de contraseña envíe correos reales.
- El frontend aún incluye páginas de demostración de la plantilla original (`Dashboard`, `Pricing`, `Map`, etc.) que conviene eliminar.
- Hay que cambiar los datos del administrador inicial (`AdministradorSeeder`) antes de producción.

## 12. Documentación del proyecto

| Documento | Ubicación |
| --- | --- |
| Levantamiento inicial | `01_PRD/Levantamiento_Inicial_Informacion.md` |
| SRS/PRD v1.0 validado | `01_PRD/SRS_PRD MediCita v1.0 — VALIDADO.md` |
| Historias de usuario | `02_Historias_Usuario/historias_usuario_final/` |
| Modelo ER y script SQL | `03_ER BD/` |
| Especificación BDD, casos de prueba y trazabilidad | `04_BDD/docs/pruebas/bdd/` |
| Presentación de la Etapa 2 | `Entregables/` |

---

**Autor:** D. Linares — Universidad UBI, Taller 3 (2026)
