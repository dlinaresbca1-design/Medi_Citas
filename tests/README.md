# Pruebas

| Nivel | Carpeta | Herramienta | Qué comprueba |
|---|---|---|---|
| Unitarias | `tests/unit` | PHPUnit | Franjas, feriados y períodos, sin base de datos |
| Integración | `tests/integration` | PHPUnit | API, permisos y base de datos; contrato OpenAPI |
| Aceptación | `features` + `tests/bdd` | Cucumber | 346 escenarios contra la API real en PostgreSQL |
| Extremo a extremo | `tests/e2e` | Playwright + axe | Flujos críticos en el navegador y accesibilidad |
| Rendimiento | `tests/performance` | Script de Node | 30 usuarios simultáneos consultando franjas |

## Preparación (una vez)

```bash
composer install --working-dir=src/backend
npm ci && npm ci --prefix src/frontend && npm run build --prefix src/frontend
npx playwright install chromium
createdb medicitas_bdd && createdb medicitas_e2e
```

Las bases de prueba **se borran en cada ejecución**: no uses una con datos.

## Ejecución

```bash
# Unitarias y de integración (SQLite en memoria). --coverage-text necesita PCOV o Xdebug
(cd src/backend && php vendor/bin/phpunit)

# BDD
BDD_DB_USERNAME=postgres BDD_DB_PASSWORD=tu_clave npm run bdd

# E2E y accesibilidad. NAVEGADOR=chrome usa el Chrome instalado
E2E_DB_USERNAME=postgres E2E_DB_PASSWORD=tu_clave npx playwright test

# Carga: en una terminal el sistema y en otra la prueba
E2E_DB_USERNAME=postgres E2E_DB_PASSWORD=tu_clave node tests/e2e/levantar.mjs
node tests/performance/carga.mjs 30
```

En Windows (PowerShell), define antes cada variable: `$env:BDD_DB_PASSWORD = "tu_clave"`. El servidor de pruebas usa varios procesos de PHP (`PHP_CLI_SERVER_WORKERS`), que Windows no admite: ejecuta los BDD y E2E desde WSL.

`tests/bdd/arranque.php` permite fijar el reloj de la aplicación. Está fuera de `src/`, no entra en la imagen Docker y se niega a funcionar si `APP_ENV` no es `testing`.
