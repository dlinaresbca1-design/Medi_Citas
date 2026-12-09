# Definiciones de pasos

Aquí van los archivos `*.js` con las definiciones de pasos (`Dado`, `Cuando`, `Entonces`) que conectan los escenarios con la aplicación. Cucumber carga todo lo que haya en esta carpeta (ver `cucumber.js`).

Todavía no hay definiciones: al ejecutar `npm run bdd`, todos los pasos aparecen como *undefined*. Cucumber imprime para cada uno un esqueleto de código (snippet) que se puede copiar aquí como punto de partida.

```js
// Ejemplo: features/step_definitions/autenticacion.steps.js
const { Given, When, Then } = require('@cucumber/cucumber')

Given('que el usuario {string} está activo', async function (usuario) {
  // preparar los datos, por ejemplo con database/seed.sql
})
```
