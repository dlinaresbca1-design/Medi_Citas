const { paso } = require('./comunes')
const { franjas } = require('./catalogos')
const { reservar, reprogramar, cancelar } = require('./citas')
const { assert, entorno, iso, usuarioDe, DIAS, ESTADOS } = require('../support/mundo')

const correosDe = nombre => entorno.correos.filter(c => c.para.includes(`${usuarioDe(nombre)}@correo.bo`))
const recordar = async (mundo, reloj) => { mundo.memo.salida = await entorno.artisan(['citas:recordar'], reloj ?? mundo.ahora) }

// === RF-26 Recordatorio ===
paso(/^que "Luis Paz" atiende Pediatría en el "Centro Sur" los lunes y martes de "([^"]+)" a "([^"]+)" con franjas de 30 minutos$/, async function (a, b) { await this.horario('Luis Paz', 'lunes', a, b); await this.horario('Luis Paz', 'martes', a, b) })
paso(/^(?:se ejecuta el envío diario de recordatorios|el envío diario de recordatorios se ejecuta otra vez)$/, async function () { await recordar(this) })
paso(/^"([^"]+)" recibe un correo con la fecha "([^"]+)", la hora "([^"]+)", el médico y el centro de su cita$/, function (p, f, h) { const c = correosDe(p); assert.equal(c.length, 1); for (const t of [f, h, 'Luis Paz', 'Centro Sur']) assert.ok(c[0].texto.includes(t), t) })
paso(/^"([^"]+)" no recibe ningún recordatorio$/, function (p) { assert.equal(correosDe(p).length, 0) })
paso(/^que "([^"]+)" ya recibió el recordatorio de su cita del "([^"]+)" a las "([^"]+)"$/, async function (paciente, fecha, hora) { await this.crearCita({ paciente, fecha, hora }); this.reloj('21/03/2027 18:00'); await recordar(this); assert.equal(correosDe(paciente).length, 1) })
paso(/^no se envía un segundo correo a "([^"]+)"$/, function (p) { assert.equal(correosDe(p).length, 1) })
paso(/^que el paciente "([^"]+)" no tiene correo registrado$/, async function (p) { await this.paciente(p, { sinCuenta: true, correo: null }); this.memo.p = p })
paso(/^tiene una cita "([^"]+)" con "([^"]+)" el "([^"]+)" a las "([^"]+)"$/, async function (estado, medico, fecha, hora) { await this.crearCita({ paciente: this.memo.p, estado, medico, fecha, hora }) })
paso(/^se ejecuta el envío diario de recordatorios del "([^"]+)"$/, async function (f) { await recordar(this, `${iso(f)} 18:00:00`) })
paso(/^no se envía ningún correo$/, function () { assert.equal(entorno.correos.length, 0) })
paso(/^el resumen del proceso indica "([^"]+)"$/, function (t) { assert.ok(this.memo.salida.includes(t), this.memo.salida) })

// === RF-27 Lista de espera ===
async function llenarDia (mundo, fecha = '22/03/2027') {
  mundo.memo.porHora = {}
  for (let i = 0; i < 8; i++) {
    const hora = `${String(8 + Math.floor(i / 2)).padStart(2, '0')}:${i % 2 ? '30' : '00'}`
    mundo.memo.porHora[hora] = await mundo.crearCita({ paciente: `Paciente ${String.fromCharCode(75 + i).repeat(5)}`, fecha, hora })
  }
  assert.deepEqual(await franjas(mundo, fecha), [])
}
const anotar = async (mundo, quien, medico, fecha) => (await mundo.actor(`la paciente "${quien}"`)).post('/lista-espera', { medico_id: Number((await mundo.medico(medico)).id), fecha: iso(fecha) })
paso(/^que todas las franjas de "Luis Paz" del "([^"]+)" están ocupadas$/, async function (f) { await llenarDia(this, f) })
paso(/^(?:se anota|intenta anotarse) en la lista de espera de "([^"]+)" para el "([^"]+)"$/, async function (m, f) { this.res = await anotar(this, 'Ana Rojas', m, f) })
const inscripcion = async (mundo, p) => (await (await mundo.actor(`la paciente "${p}"`)).get('/lista-espera')).json.data
paso(/^su inscripción queda "([^"]+)"$/, async function (e) { assert.deepEqual((await inscripcion(this, 'Ana Rojas')).map(i => i.estado_texto), [e]) })
paso(/^aparece en su página "Lista de espera"$/, async function () { assert.equal((await inscripcion(this, 'Ana Rojas')).length, 1); assert.ok((await this.menu('Paciente')).includes('Lista de espera')) })
paso(/^el sistema rechaza la (?:inscripción|reserva) con el mensaje "([^"]+)"$/, function (m) { this.rechazado(422); assert.deepEqual(this.res.errores, [m]) })
paso(/^"([^"]+)" y "([^"]+)", en ese orden, están en la lista de espera de "([^"]+)" para el "([^"]+)"$/, async function (a, b, m, f) { for (const p of [a, b]) assert.equal((await anotar(this, p, m, f)).estado, 201) })
paso(/^que "([^"]+)" está en la lista de espera de "([^"]+)" para el "([^"]+)"$/, async function (p, m, f) { await llenarDia(this, f); assert.equal((await anotar(this, p, m, f)).estado, 201) })
const cancelarHora = async (mundo, hora) => { await cancelar(mundo, await mundo.actor('el Personal administrativo'), mundo.memo.porHora[hora].id); mundo.aceptado() }
paso(/^el Personal administrativo cancela la cita de las "([^"]+)" de ese día$/, async function (h) { await cancelarHora(this, h) })
paso(/^"([^"]+)" y "([^"]+)" reciben un correo que avisa que se liberó la franja de las "([^"]+)"$/, function (a, b, h) { assert.deepEqual(entorno.correos.map(c => c.para[0]), [a, b].map(p => `${usuarioDe(p)}@correo.bo`)); assert.ok(entorno.correos.every(c => /Se liberó una franja/.test(c.texto) && c.texto.includes(`a las ${h}`))) })
paso(/^sus inscripciones quedan "([^"]+)"$/, async function (e) { for (const p of ['Ana Rojas', 'Pedro Luna']) assert.equal((await inscripcion(this, p))[0].estado_texto, e) })
paso(/^que "([^"]+)" fue avisada de que se liberó la franja de las "([^"]+)" del "([^"]+)" con "([^"]+)"$/, async function (p, hora, fecha, medico) {
  await llenarDia(this, fecha); await anotar(this, p, medico, fecha); await cancelarHora(this, hora)
  assert.equal(correosDe(p).length, 1); this.memo.eleccion = { medico, fecha, hora }
})
paso(/^"([^"]+)" todavía no tiene cita ese día$/, async function (p) { assert.equal(await this.contar('citas', 'paciente_id = $1', [(await this.paciente(p)).id]), 0) })
paso(/^"([^"]+)" reserva esa franja$/, async function (p) { this.res = await reservar(this, await this.actor(`la paciente "${p}"`), this.memo.eleccion) })
paso(/^la cita queda "([^"]+)"$/, function (e) { assert.equal(this.res.json.data.estado_texto, e) })
paso(/^el Personal administrativo reprograma la cita de las "([^"]+)" de ese día al "([^"]+)" a las "([^"]+)"$/, async function (h, f, h2) { await reprogramar(this, await this.actor('el Personal administrativo'), this.memo.porHora[h].id, f, h2); this.aceptado() })
paso(/^"([^"]+)" recibe el aviso de la franja liberada de las "([^"]+)"$/, function (p, h) { assert.equal(correosDe(p).length, 1); assert.ok(correosDe(p)[0].texto.includes(`a las ${h}`)) })
const retirar = async (mundo, quien) => { const { id } = await mundo.uno('SELECT id FROM lista_espera'); mundo.res = await (await mundo.actor(`la paciente "${quien}"`)).post(`/lista-espera/${id}/retirar`) }
paso(/^"([^"]+)" intenta retirar la inscripción de "([^"]+)"$/, async function (p) { await retirar(this, p) })
paso(/^"([^"]+)" se retira de la lista$/, async function (p) { await retirar(this, p); this.aceptado() })
paso(/^al cancelarse una cita de ese día no recibe ningún aviso$/, async function () { await cancelarHora(this, '10:00'); assert.equal(entorno.correos.length, 0) })

// === Agenda del día ===
const PACIENTES = ['Ana Rojas', 'Pedro Luna', 'Rosa Quispe', 'Juan Mamani']
paso(/^"Luis Paz" tiene ese día una cita (.+)$/, async function (t) {
  this.memo.porHora = {}
  for (const [i, [, estado, hora]] of [...t.matchAll(/"([^"]+)" a las "([^"]+)"/g)].entries()) this.memo.porHora[hora] = await this.crearCita({ paciente: PACIENTES[i], fecha: '22/03/2027', hora, estado })
})
const CLAVE = { 'por atender': 'por_atender', atendida: 'atendidas', 'no asistió': 'no_asistio', 'cancelada o reprogramada': 'canceladas' }
paso(/^(?:ve|el resumen muestra) ("\d+ .+")$/, function (t) { for (const [, n, k] of t.matchAll(/"(\d+) ([^"]+)"/g)) assert.equal(this.res.json.resumen[CLAVE[k]], Number(n), k) })
paso(/^la cita de las "([^"]+)" aparece destacada como "Siguiente"$/, function (h) { assert.equal(this.res.json.siguiente_id, Number(this.memo.porHora[h].id)) })
paso(/^"([^"]+)" marca como "No asistió" la cita de las "([^"]+)" desde su agenda$/, async function (m, h) {
  const cli = await this.sesion(`el médico "${m}"`)
  assert.equal((await cli.post(`/agenda/citas/${this.memo.porHora[h].id}/inasistencia`)).estado, 200)
  this.res = await cli.get('/agenda', { fecha: '2027-03-22' })
})

// === RF-28 Inasistencias ===
async function cerradas (mundo, medico, t, desde = 1) {
  let d = desde
  for (const [, n, estado] of t.matchAll(/(\d+) (?:citas? )?"([^"]+)"/g)) for (let i = 0; i < Number(n); i++) await mundo.crearCita({ paciente: 'Ana Rojas', medico, fecha: `2027-03-${String(d++).padStart(2, '0')}`, estado })
}
paso(/^(que en marzo de 2027 )?"([^"]+)" \((?:Pediatría|Cardiología)\) tiene (.+)$/, async function (_x, m, t) { await cerradas(this, m, t, m === 'Luis Paz' ? 1 : 8) })
const indicador = async (mundo, extra = {}) => { mundo.res = await mundo.yo.get('/reportes/inasistencias', { desde: '2027-03-01', hasta: '2027-03-31', ...extra }) }
paso(/^genera el indicador de inasistencias del "01\/03\/2027" al "31\/03\/2027"$/, async function () { await indicador(this); this.aceptado() })
const tasa = t => Number(t.replace(',', '.').replace(' %', ''))
paso(/^la tasa total es "([^"]+)"$/, function (t) { assert.equal(this.res.json.total.tasa, tasa(t)) })
paso(/^"([^"]+)" aparece primero con "([^"]+)" y "([^"]+)" después con "([^"]+)"$/, function (a, ta, b, tb) { assert.deepEqual(this.res.json.por_especialidad.map(e => [e.nombre, e.tasa]), [[a, tasa(ta)], [b, tasa(tb)]]) })
paso(/^que hay citas cerradas en el "Centro Sur" y en el "Centro Norte"$/, async function () { await cerradas(this, 'Luis Paz', '2 "Atendida" 1 "No asistió"'); await cerradas(this, 'Raúl Soto', '1 "Atendida"', 8) })
paso(/^genera el indicador de marzo de 2027 solo para el "([^"]+)"$/, async function (c) { await indicador(this, { centro_medico_id: (await this.catalogo('centros_medicos', c)).id }) })
paso(/^solo se cuentan las citas del "Centro Sur"$/, function () { assert.equal(this.res.json.total.cerradas, 3); assert.deepEqual(this.res.json.por_medico.map(m => m.nombre), ['Luis Paz']) })
paso(/^intenta ver el indicador de inasistencias$/, async function () { await indicador(this) })

// === RF-29 Feriados ===
paso(/^que los centros médicos están en el departamento "La Paz"$/, async function () { assert.equal((await (await this.actor('el Administrador')).get('/feriados')).json.departamento, 'La Paz') })
paso(/^"([^"]+)" atiende los lunes, martes y viernes de "([^"]+)" a "([^"]+)"$/, async function (n, a, b) { for (const d of ['lunes', 'martes', 'viernes']) await this.horario(n, DIAS[d], a, b) })
paso(/^el sistema calcula los feriados de (\d+)$/, async function (anio) { this.res = await (await this.actor('el Administrador')).get('/feriados', { anio }); this.memo.feriados = new Map(this.res.json.feriados.map(f => [f.fecha, f.nombre])); this.memo.anio = anio })
paso(/^son feriados el (.+)$/, function (lista) {
  const fechas = [...lista.matchAll(/"([^"]+)"/g)].map(m => m[1].length === 5 ? iso(`${m[1]}/${this.memo.anio}`) : iso(m[1]))
  for (const f of fechas) assert.ok(this.memo.feriados.has(f), f)
  if (this.memo.anio === '2027') assert.deepEqual([...this.memo.feriados.keys()], fechas, 'No debe haber otros feriados')
})
paso(/^el "([^"]+)" no es feriado$/, function (f) { assert.ok(!this.memo.feriados.has(iso(f))) })
paso(/^el "([^"]+)" es feriado por "([^"]+)"$/, function (f, n) { assert.ok(this.memo.feriados.get(iso(f))?.includes(n)) })
paso(/^se indica que es feriado por "([^"]+)"$/, function (n) { assert.equal(this.res.json.feriado, n) })
paso(/^el calendario muestra el "([^"]+)" deshabilitado$/, async function (f) { const r = await this.yo.get('/disponibilidad/feriados', { desde: '2027-03-01', hasta: '2027-03-31' }); assert.ok(r.json.data.some(x => x.fecha === iso(f))) })
paso(/^el Personal administrativo intenta reprogramarla al "([^"]+)" a las "([^"]+)"$/, async function (f, h) { await reprogramar(this, await this.actor('el Personal administrativo'), this.cita.id, f, h) })
paso(/^el sistema lo rechaza y la cita sigue "([^"]+)"$/, async function (e) { this.rechazado(422); assert.match(this.res.mensaje, /es feriado/); assert.equal(await this.estadoDe(this.cita.id), ESTADOS[e]) })
paso(/^"([^"]+)" tampoco puede anotarse en la lista de espera de "([^"]+)" para el "([^"]+)"$/, async function (p, m, f) { const r = await anotar(this, p, m, f); assert.equal(r.estado, 422); assert.match(r.mensaje, /es feriado/) })
const feriado = (mundo, fecha, tipo) => mundo.yo.post('/feriados', { fecha: iso(fecha), tipo, nombre: 'Feriado de prueba' })
paso(/^registra el "([^"]+)" como feriado adicional$/, async function (f) { this.res = await feriado(this, f, 'adicional'); this.aceptado(); this.memo.feriadoId = this.res.json.data.id })
paso(/^se le avisa que hay 1 cita confirmada ese día por reprogramar$/, function () { assert.match(this.res.json.message, /hay 1 cita\(s\) confirmada\(s\) ese día/) })
paso(/^nadie puede reservar el "([^"]+)"$/, async function (fecha) { for (const a of ['el paciente "Pedro Luna"', 'el Personal administrativo']) assert.equal((await reservar(this, await this.actor(a), { paciente: 'Pedro Luna', medico: 'Luis Paz', fecha, hora: '09:00' })).estado, 422) })
paso(/^desactiva ese cambio$/, async function () { this.res = await this.yo.patch(`/feriados/${this.memo.feriadoId}/estado`, { estado: false }); this.aceptado() })
paso(/^el "([^"]+)" vuelve a ser día hábil$/, async function (f) { assert.ok((await franjas(this, f)).length) })
paso(/^intenta (anular el "24\/03\/2027", que no es feriado|agregar el "25\/12\/2027" como adicional|ver la gestión de feriados|registrar un feriado)$/, async function (a) {
  if (a.startsWith('ver')) this.res = await this.yo.get('/feriados')
  else if (a.startsWith('registrar')) this.res = await feriado(this, '24/03/2027', 'adicional')
  else this.res = await feriado(this, a.match(/"([^"]+)"/)[1], a.startsWith('anular') ? 'anulado' : 'adicional')
})
paso(/^el sistema la rechaza con "([^"]+)"$/, function (r) { if (r === 'acceso denegado') return this.rechazado(403); this.rechazado(422); assert.deepEqual(this.res.errores, [r]) })
