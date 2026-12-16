# OWASP Top 10:2025

Se usa la edición 2025, la vigente ([owasp.org/Top10/2025](https://owasp.org/Top10/2025/)).

| Categoría | Cómo la mitiga MediCita | Comprobación | Queda pendiente |
|---|---|---|---|
| **A01** Pérdida de control de acceso | Middleware `rol` y `activo` en cada ruta; propiedad comprobada en `CitaService::autorizar`, `AtencionService::exigirPropia` y `ListaEsperaService::retirar`; el paciente se toma de la sesión; sin CORS | `@BDD-ACC-002-*`, `@BDD-CIT-013-04`, `@BDD-ATH-018-02` | — |
| **A02** Configuración incorrecta | `APP_DEBUG=false` en `docker-compose.yml`; imagen sin privilegios y sin listado de carpetas; puerto publicado solo en `127.0.0.1`; cabeceras CSP, HSTS, `nosniff` y `DENY`; cookie `Secure` en producción | `CabecerasSeguridadTest`, `ConfiguracionSeguraTest`; ZAP sobre la imagen en el pipeline | `style-src 'unsafe-inline'`, que Quasar necesita (SEC-07); `TRUSTED_PROXIES` se configura al desplegar (SEC-18) |
| **A03** Cadena de suministro | `composer.lock` y `package-lock.json`; `npm audit`, `composer audit` y Trivy en el pipeline; reglas de Semgrep fijadas a un commit | 8 vulnerabilidades corregidas (SEC-05) | Las acciones de GitHub usan etiquetas de versión, no un hash |
| **A04** Fallos criptográficos | Contraseñas con bcrypt (12 rondas); cookies cifradas con AES-256-CBC y firma; HSTS | `@BDD-ACC-001-10` | La información clínica no se cifra por columna: depende del cifrado del disco del servidor |
| **A05** Inyección | Eloquent con parámetros; `whereRaw` solo con `?`; Vue escapa la salida y no hay `v-html`; el exportador escapa XML y PDF | Semgrep; CSP `script-src 'self'` | — |
| **A06** Diseño inseguro | Modelo STRIDE; reglas críticas también en la base de datos; nada se elimina (BR-008) | `database/verificar.sql`, `@BDD-CIT-011-07` | — |
| **A07** Fallos de autenticación | Mensaje genérico; captcha para pacientes; máximo 100 contraseñas fallidas por hora y cuenta; la sesión se regenera y se puede revocar | `@BDD-ACC-001-*`, `FuerzaBrutaTest`, `EvasionLimiteContrasenasTest` | Sin segundo factor ni lista de contraseñas filtradas (SEC-06); espera del titular en un dispositivo nuevo (SEC-14); la cookie de dispositivo no se anula al cambiar la contraseña (SEC-17) |
| **A08** Fallos de integridad | Rama `main` protegida (se activa en GitHub, ver `docs/pipeline.md`); el pipeline bloquea; sesiones serializadas en JSON, no con `unserialize` | `config/session.php`, `.github/workflows/ci.yml` | Commits e imagen sin firmar |
| **A09** Fallos de registro y alerta | Autor y fecha en citas y atenciones; versiones de cada corrección; errores en el log | `@BDD-ATH-018-05` | No se registran accesos, fallos de login ni cambios de rol, y no hay alertas (SEC-08) |
| **A10** Mal manejo de condiciones excepcionales | Transacciones atómicas; un fallo del correo no deshace una cita; errores genéricos en producción | `@BDD-CIT-014-03`, `@BDD-ATH-025-06`, `@BDD-ACC-024-04` | — |
