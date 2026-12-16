const { Given } = require('@cucumber/cucumber')
const { assert } = require('../support/mundo')

// En Cucumber la palabra clave (Dado/Cuando/Entonces) no forma parte del paso,
// así que un solo `paso` sirve para los tres.
// Cucumber exige que la función declare tantos parámetros como grupos tenga la
// expresión; aquí se completan los que el paso no necesita usar.
const paso = (patron, fn) => {
  const grupos = new RegExp(patron.source + '|').exec('').length - 1
  if (fn.length < grupos) Object.defineProperty(fn, 'length', { value: grupos })
  Given(patron, fn)
}

paso(/^que la fecha y hora actual del sistema es "([^"]+)" en la zona "America\/La_Paz"$/, function (t) { this.reloj(t) })
paso(/^la fecha y hora actual del sistema es "([^"]+)" en la zona "America\/La_Paz"$/, function (t) { this.reloj(t) })
paso(/^(?:que )?((?:el usuario (?:con rol|del médico|de la paciente)|el usuario|la paciente|el paciente|el médico|el Administrador).*|"[^"]+") inició sesión$/, async function (quien) { await this.sesion(quien) })

// --- Negativas comunes ------------------------------------------------------
paso(/^el sistema deniega (?:el acceso|la operación)$/, function () {
  // "Reserva asistida" del paciente: la API prohíbe el campo paciente_id (422).
  if (this.memo.prohibido422) return this.rechazado(422)
  this.rechazado(403, 404, 401)
})
paso(/^el sistema (?:rechaza (?:la reserva|el registro|el cambio|la operación|la reprogramación|el enlace)|no lo permite|lo impide|lo rechaza)$/, function () { this.rechazado(422) })
paso(/^el sistema acepta la reserva$/, function () { this.aceptado() })
paso(/^no se registra ninguna cita$/, async function () { assert.equal(await this.contar('citas'), this.memo.citasAntes ?? 0) })

const CAMPOS = {
  nombres: 'nombres', apellidos: 'apellidos', correo: 'correo', usuario: 'nombre de usuario', 'contraseña': 'contraseña', rol: 'rol',
  documento: 'documento de identidad', nombre: 'nombre', 'médico': 'médico', 'días': 'días', 'hora de inicio': 'hora de inicio',
  'hora de fin': 'hora de fin', 'duración de franja': 'duración de franja', 'nombre de usuario': 'nombre de usuario'
}
paso(/^el sistema indica que (?:falta el campo|el campo) "([^"]+)"(?: es obligatorio)?$/, function (campo) {
  this.rechazado(422)
  const texto = CAMPOS[campo]
  assert.ok(this.res.errores.some(e => e.toLowerCase().includes(texto) && /obligatori[oa]/.test(e)), `Ningún error menciona "${texto}": ${this.res.errores}`)
})

// --- Estado de las citas ----------------------------------------------------
const { ESTADOS } = require('../support/mundo')
paso(/^(?:la cita|la cita original) (?:sigue en|pasa a|queda en) estado "([^"]+)"$/, async function (estado) {
  assert.equal(await this.estadoDe(this.cita.id), ESTADOS[estado])
})
paso(/^la cita de "([^"]+)" sigue en estado "([^"]+)"$/, async function (paciente, estado) {
  const p = await this.paciente(paciente)
  const filas = await this.sql('SELECT estado FROM citas WHERE paciente_id = $1', [p.id])
  assert.deepEqual(filas.map(f => f.estado), [ESTADOS[estado]])
})

module.exports = { paso }
