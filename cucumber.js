// Configuración de Cucumber para los escenarios de MediCita.
// Los .feature están en español: cada archivo empieza con "# language: es".
//
//   npm run bdd       -> ejecuta todos los escenarios contra la API real
//                        (Laravel + PostgreSQL). Ver tests/README.md.
//   npm run bdd:must  -> solo las historias Must (excluye @should y @could).
//   npm run bdd:dry   -> perfil "estructura": analiza los .feature y comprueba
//                        que cada paso tenga definición, sin ejecutar nada.
//
// Filtrar por etiqueta:  npx cucumber-js --tags "@HU-011"

const comun = {
  paths: ['features/*.feature'],
  require: ['features/support/**/*.js', 'features/step_definitions/**/*.js'],
  format: ['progress', 'summary', 'html:reports/cucumber-report.html', 'json:reports/cucumber-report.json']
}

module.exports = {
  default: { ...comun },
  estructura: { ...comun, dryRun: true, format: ['summary', 'usage:reports/uso-de-pasos.txt'] }
}
