# HU-003 · 1. Agente desarrollador · commit d4ba261

Encargo: hallazgo SEC-01 (administrador inicial con contraseña fija en el código).

**Entrega (resumen del propio agente)**

- `AdministradorSeeder.php`: quita la credencial fija, valida con `GuardarUsuarioRequest` y no hace nada si ya hay un Administrador.
- `config/administrador.php` (nuevo): lee las cinco variables `ADMIN_*`, sin valores por defecto.
- `src/backend/.env.example` y `README.md`: documentan las variables.
- `AdministradorInicialTest.php` (nuevo).

| Comando | Resultado |
|---|---|
| `php vendor/bin/phpunit` | 233 pruebas, 1089 aserciones, correctas |
| `npx cucumber-js --tags "@HU-003"` | 19 escenarios correctos |
| `migrate:fresh --seed`, `APP_ENV=production`, variables vacías | Código 1, ningún usuario creado |
| `db:seed` con contraseña débil | Código 1, ningún usuario creado, la contraseña no aparece en la salida |
| `migrate --seed` dos veces con contraseñas distintas | La segunda no cambia el hash ni el estado |
| Instalación con `config:cache` activo | NO EJECUTADA |

**Riesgos que declaró:** las instalaciones existentes conservan la contraseña antigua; sigue en el historial de git; la política actual la aceptaría.
