#!/usr/bin/env bash
# Genera en reports/ las métricas que no necesitan servicios externos.
# Uso: agents/herramientas/metricas.sh   (los BDD, la carga y la accesibilidad van aparte)
# SEMGREP_RULES: carpeta con https://github.com/semgrep/semgrep-rules
set -uo pipefail
cd "$(git -C "$(dirname "$0")" rev-parse --show-toplevel)"
mkdir -p reports/seguridad
if [ -z "${SOLO_ESTATICO:-}" ]; then # en el pipeline esto lo hace el trabajo de pruebas
(cd src/backend && php vendor/bin/phpunit --coverage-clover ../../reports/cobertura.xml --log-junit ../../reports/phpunit.xml)
(cd src/backend && php vendor/bin/pint --test --format=json app routes database config ../../tests/unit ../../tests/integration) > reports/pint.json
fi
lizard --csv src/backend/app src/frontend/src/{services,composables,config,router,stores} > reports/complejidad.csv
npx --yes jscpd@4 src/backend/app src/frontend/src/pages/{Login.vue,RegistroPaciente.vue,atencion,catalogos,citas,pacientes,reportes,usuarios} src/frontend/src/{services,composables,components/citas} --reporters json --output reports/jscpd --silent
R="${SEMGREP_RULES:?Indique la carpeta de semgrep-rules}"
semgrep scan --metrics=off --disable-version-check --quiet --config "$R/php" --config "$R/javascript" --config "$R/generic/secrets" \
  --json -o reports/seguridad/semgrep.json src/backend/{app,config,routes,database} src/frontend/src
(cd src/frontend && npm audit --json) > reports/seguridad/npm-audit-frontend.json
npm audit --json > reports/seguridad/npm-audit-raiz.json
exit 0
