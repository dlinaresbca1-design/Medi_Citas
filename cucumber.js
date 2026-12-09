// Configuración de Cucumber para los escenarios de MediCita.
// Los .feature están en español: cada archivo empieza con "# language: es".
//
//   npm run bdd       -> ejecuta todos los escenarios (perfil "default").
//                        Mientras no haya definiciones de pasos, los pasos
//                        quedan "undefined" y Cucumber termina con código 1.
//   npm run bdd:dry   -> perfil "estructura": analiza todos los .feature con
//                        el parser oficial (@cucumber/gherkin) sin ejecutar
//                        pasos y lista los que faltan definir. Termina con 0.
//
// Filtrar por etiqueta:  npx cucumber-js --tags "@HU-011"
//                        npx cucumber-js --tags "@must and not @pendiente-validacion"

const comun = {
  paths: ['features/*.feature'],
  import: ['features/step_definitions/**/*.js'],
  format: ['progress', 'summary', 'html:reports/cucumber-report.html'],
  formatOptions: { snippetInterface: 'async-await' }
}

module.exports = {
  default: { ...comun },
  estructura: { ...comun, dryRun: true, strict: false, format: ['summary', 'usage:reports/pasos-sin-definir.txt'] }
}
