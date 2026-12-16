const fs = require('node:fs')
const { paso } = require('./comunes')
const { franjas, desactivar } = require('./catalogos')
const { assert, iso, dmy, ESTADOS } = require('../support/mundo')

const reservar = async (mundo, cli, { paciente, medico, fecha, hora, motivo }) => cli.post('/citas', {
  ...(cli.rol === 'Paciente' ? {} : { paciente_id: Number((await mundo.paciente(paciente)).id) }),
  medico_id: Number((await mundo.medico(medico)).id), fecha: iso(fecha), hora_inicio: hora, ...(motivo ? { motivo } : {})
})
const confirmadas = async (mundo, medico, fecha, hora) => mundo.contar('citas', "estado = 'confirmada' AND medico_id = $1 AND fecha = $2 AND hora_inicio = $3", [(await mundo.medico(medico)).id, iso(fecha), hora])

// === HU-011 y HU-012 Reservar ===
paso(/^existen los pacientes registrados "([^"]+)" y "([^"]+)"$/, async function (a, b) { await this.paciente(a); await this.paciente(b) })
paso(/^que la paciente "([^"]+)" inició sesión y no tiene citas el "([^"]+)"$/, async function (p, f) { await this.sesion(`la paciente "${p}"`); assert.equal(await this.contar('citas', 'fecha = $1', [iso(f)]), 0) })
paso(/^"([^"]+)" no tiene citas el "([^"]+)"$/, async function (p, f) { assert.equal(await this.contar('citas', 'paciente_id = $1 AND fecha = $2', [(await this.paciente(p)).id, iso(f)]), 0) })
paso(/^reserva con "([^"]+)" el "([^"]+)" a las "([^"]+)"(?: y confirma)?$/, async function (medico, fecha, hora) { this.res = await reservar(this, this.yo, { medico, fecha, hora }) })
paso(/^elige la franja de "([^"]+)" del "([^"]+)" a las "([^"]+)" y confirma$/, async function (medico, fecha, hora) { this.res = await reservar(this, this.yo, { medico, fecha, hora }) })
paso(/^el personal selecciona a "([^"]+)" y reserva con "([^"]+)" el "([^"]+)" a las "([^"]+)" con el motivo "([^"]+)"$/, async function (paciente, medico, fecha, hora, motivo) { this.res = await reservar(this, this.yo, { paciente, medico, fecha, hora, motivo }) })
paso(/^existe una cita "([^"]+)" de "([^"]+)" con "([^"]+)" el "([^"]+)" a las "([^"]+)"( sin motivo)?$/, async function (estado, p, m, f, h, sinMotivo) {
  this.cita = await this.buscarCita(p, f, h)
  assert.equal(this.cita.estado, ESTADOS[estado])
  assert.equal(this.cita.medico_id, (await this.medico(m)).id)
  if (sinMotivo) assert.equal(this.cita.motivo, null)
})
const DETALLE = ['centro_medico', 'medico', 'especialidad', 'fecha', 'hora_inicio']
paso(/^(?:se muestra la confirmación con|la confirmación muestra) (paciente, )?centro, médico, especialidad, fecha y hora$/, function (conPaciente) {
  assert.equal(this.res.json.message, 'Cita confirmada.')
  for (const k of [...DETALLE, ...(conPaciente ? ['paciente'] : [])]) assert.ok(this.res.json.data[k], k)
})
paso(/^la cita (?:está registrada|queda) a nombre de "([^"]+)"( y no del usuario del personal)?$/, async function (p) { assert.equal(this.cita.paciente_id, (await this.paciente(p)).id); assert.equal(this.cita.user_id, this.yo.usuario.id) })
paso(/^inicia la reserva y completa la selección y la confirmación$/, async function () {
  this.memo.inicio = Date.now()
  const { data: [centro] } = (await this.yo.get('/disponibilidad/centros')).json
  const { data: [esp] } = (await this.yo.get('/disponibilidad/especialidades', { centro_medico_id: centro.id })).json
  const { data: [med] } = (await this.yo.get('/disponibilidad/medicos', { centro_medico_id: centro.id, especialidad_id: esp.id })).json
  const { franjas: [f], fecha } = (await this.yo.get('/disponibilidad/franjas', { medico_id: med.id, fecha: '2027-03-22' })).json
  this.res = await this.yo.post('/citas', { medico_id: med.id, fecha, hora_inicio: f.hora_inicio })
})
paso(/^ve la confirmación en pantalla en un máximo de 5 minutos desde que inició$/, function () { assert.equal(this.res.estado, 201); assert.ok(Date.now() - this.memo.inicio < 5 * 60_000) })

const ponerCita = async function (paciente, estado, medico, fecha, hora) { this.cita = await this.crearCita({ paciente, estado, medico, fecha, hora }) }
paso(/^(?:que )?"([^"]+)" (?:también )?tiene una cita "([^"]+)" con "([^"]+)" el "([^"]+)" a las "([^"]+)"$/, ponerCita)
paso(/^(la paciente "[^"]+"|el usuario con rol "[^"]+") (intenta reservar|reserva) para "([^"]+)" con "([^"]+)" el "([^"]+)" a las "([^"]+)"$/, async function (_quien, _accion, paciente, medico, fecha, hora) { this.res = await reservar(this, this.yo, { paciente, medico, fecha, hora }) })
paso(/^"([^"]+)" tiene una sola cita "Confirmada" el "([^"]+)"$/, async function (p, f) { assert.equal(await this.contar('citas', "estado = 'confirmada' AND paciente_id = $1 AND fecha = $2", [(await this.paciente(p)).id, iso(f)]), 1) })
paso(/^que "([^"]+)" tenía una cita con "([^"]+)" el "([^"]+)" a las "([^"]+)" que ahora está "([^"]+)"$/, async function (paciente, medico, fecha, hora, estado) { await this.crearCita({ paciente, medico, fecha, hora, estado }) })
paso(/^que la paciente "([^"]+)" eligió la franja del "([^"]+)" a las "([^"]+)" con "([^"]+)"$/, async function (paciente, fecha, hora, medico) {
  await this.sesion(`la paciente "${paciente}"`)
  assert.ok((await franjas(this, fecha, medico)).includes(hora))
  this.memo.eleccion = { paciente, fecha, hora, medico }
})
paso(/^"([^"]+)" confirma antes una cita en esa misma franja$/, async function (p) { const r = await reservar(this, await this.actor(`el paciente "${p}"`), { ...this.memo.eleccion, paciente: p }); assert.equal(r.estado, 201, r.texto) })
paso(/^"([^"]+)" confirma su reserva$/, async function () { this.res = await reservar(this, this.yo, this.memo.eleccion) })
paso(/^el sistema rechaza la reserva de "([^"]+)" sin registrar ninguna cita$/, async function (p) { this.rechazado(422); assert.equal(await this.contar('citas', 'paciente_id = $1', [(await this.paciente(p)).id]), 0) })
paso(/^le ofrece elegir otra franja$/, function () { assert.equal(this.res.mensaje.includes('Elija otra.'), true) })

// Concurrencia: peticiones HTTP en paralelo contra varios procesos de PHP.
paso(/^que (dos pacientes|diez pacientes|un paciente y el Personal administrativo|dos usuarios del Personal administrativo) intentan reservar con "([^"]+)" el "([^"]+)" a las "([^"]+)"$/, async function (quienes, medico, fecha, hora) {
  const LETRAS = 'ABCDEFGHIJ'
  const pacientes = [...LETRAS].slice(0, quienes === 'diez pacientes' ? 10 : 2).map(l => `Paciente ${l.repeat(4)}`)
  this.memo.lote = []
  for (const [i, paciente] of pacientes.entries()) {
    const p = await this.paciente(paciente)
    let cli
    if (/pacientes$/.test(quienes) || (quienes.startsWith('un paciente') && i === 0)) cli = await this.clienteDe(p.usuario)
    else cli = await this.clienteDe(await this.usuario(`personal${i}`, 'Personal administrativo'))
    await this.sql('DELETE FROM cache') // el límite de inicios de sesión por minuto no es lo que se prueba aquí
    this.memo.lote.push({ cli, paciente, medico, fecha, hora })
  }
})
paso(/^todas las solicitudes se confirman al mismo tiempo$/, async function () { this.memo.resultados = await Promise.all(this.memo.lote.map(l => reservar(this, l.cli, l))) })
paso(/^existe exactamente una cita "Confirmada" con "([^"]+)" el "([^"]+)" a las "([^"]+)"$/, async function (m, f, h) { assert.equal(await confirmadas(this, m, f, h), 1) })
paso(/^las demás solicitudes reciben el aviso de que la franja ya no está disponible$/, function () {
  const codigos = this.memo.resultados.map(r => r.estado).sort()
  assert.deepEqual(codigos, [201, ...Array(codigos.length - 1).fill(422)])
  for (const r of this.memo.resultados.filter(r => r.estado === 422)) assert.match(r.mensaje, /ya no está disponible/)
})
paso(/^las solicitudes rechazadas no dejan ninguna cita ni bloqueo$/, async function () { assert.equal(await this.contar('citas'), 1) })

paso(/^intenta reservar con "([^"]+)" el "([^"]+)" a las "([^"]+)"$/, async function (medico, fecha, hora) { this.res = await reservar(this, this.yo, { paciente: 'Ana Rojas', medico, fecha, hora }) })
paso(/^(el médico "Luis Paz"|la especialidad "Pediatría"|el centro "Centro Sur") se desactiva antes de que confirme$/, async function (t) { await desactivar(this, t) })
paso(/^confirma una reserva sin (elegir una franja|seleccionar un paciente)$/, async function (dato) {
  const datos = { medico_id: Number((await this.medico('Luis Paz')).id), fecha: '2027-03-22' }
  if (this.yo.rol !== 'Paciente' && dato.startsWith('elegir')) datos.paciente_id = Number((await this.paciente('Ana Rojas')).id)
  if (dato.startsWith('seleccionar')) datos.hora_inicio = '09:00'
  this.memo.falta = dato.startsWith('elegir') ? 'Elija una franja horaria.' : 'Seleccione el paciente.'
  this.res = await this.yo.post('/citas', datos)
})
paso(/^el sistema indica lo que falta$/, function () { this.rechazado(422); assert.deepEqual(this.res.errores, [this.memo.falta]) })
paso(/^el sistema permite registrar primero al paciente$/, async function () {
  assert.equal(this.res.json.total, 0)
  const r = await this.yo.post('/pacientes', { nombres: 'Nora', apellidos: 'Nueva', documento_identidad: '5555555' })
  assert.equal(r.estado, 201)
  this.memo.nuevo = r.json.data.id
})
paso(/^luego continuar con la reserva para ese paciente$/, async function () { assert.equal((await this.yo.post('/citas', { paciente_id: this.memo.nuevo, medico_id: Number((await this.medico('Luis Paz')).id), fecha: '2027-03-22', hora_inicio: '09:00' })).estado, 201) })
const pagina = p => fs.readFileSync(`${__dirname}/../../05_APP/frontend/src/pages/${p}`, 'utf8').split('<script')[0]
paso(/^el formulario no le pide el motivo de la consulta$/, function () { assert.ok(!/v-model[^"]*"motivo"/.test(pagina('citas/ReservarCitaPage.vue'))) })

// === HU-013 Cancelar ===
const cancelar = async (mundo, cli, id) => { mundo.res = await cli.post(`/citas/${id}/cancelar`) }
paso(/^(?:(?:la paciente "[^"]+"|el usuario con rol "[^"]+") cancela|intenta cancelar) la cita de "([^"]+)" del "([^"]+)" a las "([^"]+)"$/, async function (p, f, h) { await cancelar(this, this.yo, (await this.buscarCita(p, f, h)).id) })
paso(/^la franja del "([^"]+)" a las "([^"]+)"(?: con "Luis Paz")? (?:queda|aparece como) libre$/, async function (f, h) { assert.ok((await franjas(this, f)).includes(h)) })
paso(/^intenta cancelar (?:su cita del "22\/03\/2027" a las "10:00"|esa cita)$/, async function () { await cancelar(this, this.yo, this.cita.id) })
paso(/^la (?:cancelación|reprogramación) es "(aceptada|rechazada)"$/, function (r) { r === 'aceptada' ? this.aceptado() : this.rechazado(422) })
paso(/^que la cita de "([^"]+)" del "([^"]+)" a las "([^"]+)" está en estado "([^"]+)"$/, async function (p, f, h, estado) { const c = await this.buscarCita(p, f, h); await this.sql('UPDATE citas SET estado = $1 WHERE id = $2', [ESTADOS[estado], c.id]) })
paso(/^que la paciente "([^"]+)" canceló su cita del "([^"]+)" a las "([^"]+)"$/, async function (p, f, h) { await this.sesion(`la paciente "${p}"`); await cancelar(this, this.yo, (await this.buscarCita(p, f, h)).id); this.aceptado() })
paso(/^la franja de las "([^"]+)" aparece como libre$/, function (h) { assert.ok(this.memo.franjas.includes(h)) })
paso(/^"([^"]+)" ve en sus citas la del "([^"]+)" a las "([^"]+)" con estado "([^"]+)"$/, async function (p, f, h, e) {
  const { data } = (await (await this.actor(`la paciente "${p}"`)).get('/mis-citas')).json
  assert.equal(data.find(c => c.fecha === iso(f) && c.hora_inicio === h).estado_texto, e)
})

// === HU-014 Reprogramar ===
paso(/^el médico activo "([^"]+)" atiende los lunes de "([^"]+)" a "([^"]+)" y los martes de "([^"]+)" a "([^"]+)" con franjas de 30 minutos$/, async function (n, a, b, c, d) { await this.horario(n, 'lunes', a, b); await this.horario(n, 'martes', c, d) })
const reprogramar = async (mundo, cli, id, fecha, hora) => { mundo.res = await cli.post(`/citas/${id}/reprogramar`, { fecha: iso(fecha), hora_inicio: hora }) }
paso(/^(?:intenta reprogramar|reprograma) la cita de "([^"]+)" del "([^"]+)" a las "([^"]+)" al "([^"]+)" a las "([^"]+)"$/, async function (p, f, h, f2, h2) {
  this.cita = await this.buscarCita(p, f, h)
  this.memo.citasAntesDeReprogramar = await this.contar('citas')
  await reprogramar(this, this.yo, this.cita.id, f2, h2)
})
paso(/^existe una nueva cita "Confirmada" de "([^"]+)" el "([^"]+)" a las "([^"]+)" vinculada a la original$/, async function (p, f, h) { const n = await this.buscarCita(p, f, h); assert.equal(n.estado, 'confirmada'); assert.equal(n.cita_original_id, this.cita.id) })
paso(/^que "([^"]+)" no tiene otras citas el "([^"]+)"$/, async function (p, f) { assert.equal(await this.contar('citas', 'paciente_id = $1 AND fecha = $2', [(await this.paciente(p)).id, iso(f)]), 1) })
paso(/^el sistema acepta la reprogramación porque la cita original no cuenta para BR-001$/, function () { this.aceptado() })
// El fallo se provoca en la base de datos: un disparador rechaza la nueva fila.
paso(/^se simula un fallo al registrar la nueva cita$/, async function () {
  await this.sql("CREATE FUNCTION fallo_de_prueba() RETURNS trigger LANGUAGE plpgsql AS $f$ BEGIN RAISE EXCEPTION 'fallo simulado'; END $f$")
  await this.sql('CREATE TRIGGER fallo_de_prueba BEFORE INSERT ON citas FOR EACH ROW EXECUTE FUNCTION fallo_de_prueba()')
})
paso(/^no existe ninguna cita de "([^"]+)" el "([^"]+)"$/, async function (p, f) { assert.equal(this.res.estado, 500); assert.equal(await this.contar('citas', 'paciente_id = $1 AND fecha = $2', [(await this.paciente(p)).id, iso(f)]), 0) })
paso(/^que el médico no atiende los miércoles$/, async function () { assert.equal(await this.contar('horarios_atencion', 'dia_semana = 3'), 0) })
paso(/^que la fecha "([^"]+)" ya pasó$/, function (f) { assert.ok(iso(f) < this.ahora.slice(0, 10)) })
paso(/^que se elige la misma franja de la cita original$/, function () {})
paso(/^no se crea ninguna cita nueva$/, async function () { assert.equal(await this.contar('citas'), this.memo.citasAntesDeReprogramar) })
paso(/^ambas citas siguen en estado "Confirmada"$/, async function () { assert.equal(await this.contar('citas', "estado = 'confirmada'"), 2) })
paso(/^que el usuario con rol "([^"]+)" está reprogramando la cita de "([^"]+)" al "([^"]+)" a las "([^"]+)"$/, async function (rol, _p, fecha, hora) { this.yo = await this.actor(`rol "${rol}"`); this.memo.destino = { fecha, hora } })
paso(/^"([^"]+)" reserva la franja del "([^"]+)" a las "([^"]+)" al mismo tiempo$/, async function (p) { this.memo.otro = await this.actor(`el paciente "${p}"`) })
paso(/^ambas operaciones se confirman$/, async function () {
  const { fecha, hora } = this.memo.destino
  const [a] = await Promise.all([
    this.yo.post(`/citas/${this.cita.id}/reprogramar`, { fecha: iso(fecha), hora_inicio: hora }),
    reservar(this, this.memo.otro, { medico: 'Luis Paz', fecha, hora })
  ])
  this.res = a
})
paso(/^si la reprogramación no obtuvo la franja, la cita original de "([^"]+)" sigue en estado "Confirmada"$/, async function () { assert.equal(await this.estadoDe(this.cita.id), this.res.estado === 201 ? 'reprogramada' : 'confirmada') })
paso(/^intenta reprogramar (?:esa cita|la cita de "Ana Rojas" del "22\/03\/2027" a las "10:00")$/, async function () { await reprogramar(this, this.yo, this.cita.id, '23/03/2027', '09:00') })

// === HU-015 y HU-016 Consultar ===
paso(/^(?:que )?existen estas citas:$/, async function (tabla) {
  this.memo.porId = {}
  for (const f of tabla.hashes()) {
    const c = await this.crearCita({
      paciente: f.paciente, medico: f['médico'], fecha: f.fecha, estado: f.estado, centro: f.centro, especialidad: f.especialidad,
      hora: f.hora ?? this.horaLibre(f.fecha), diagnostico: f['diagnóstico'] || (f['con información clínica'] === 'sí' ? 'Diagnóstico ' + f.id : undefined)
    })
    if (f.id) this.memo.porId[f.id] = c.id
  }
})
const ver = { 'Mis citas': '/mis-citas' }
paso(/^abre "([^"]+)"$/, async function (p) { this.res = await this.yo.get(ver[p]) })
paso(/^ve 5 citas(?: pasadas)?, todas de "([^"]+)"$/, async function (p) {
  const id = (await this.paciente(p)).id
  const suyas = new Set((await this.sql('SELECT id FROM citas WHERE paciente_id = $1', [id])).map(c => Number(c.id)))
  assert.equal(this.res.json.data.length, 5)
  assert.ok(this.res.json.data.every(c => suyas.has(c.id)))
})
const CLAVES = { paciente: 'paciente', fecha: 'fecha', hora: 'hora_inicio', centro: 'centro_medico', 'médico': 'medico', especialidad: 'especialidad', estado: 'estado_texto', motivo: 'motivo' }
paso(/^cada cita muestra (.+)$/, function (lista) { assert.ok(this.res.json.data.length); for (const c of this.res.json.data) for (const k of lista.split(/, | y /)) assert.ok(c[CLAVES[k]], `Falta ${k}`) })
paso(/^aparecen los estados (.+)$/, function (lista) { assert.deepEqual([...new Set(this.res.json.data.map(c => c.estado_texto))].sort(), [...lista.matchAll(/"([^"]+)"/g)].map(m => m[1]).sort()) })
paso(/^que el paciente "([^"]+)" no tiene citas(?: pasadas)?$/, async function (p) { assert.equal(await this.contar('citas', 'paciente_id = $1', [(await this.paciente(p)).id]), 0) })
paso(/^el sistema informa que no tiene citas$/, function () { assert.deepEqual(this.res.json.data, []); assert.match(this.res.json.mensaje, /^No tiene citas/) })
paso(/^selecciona la cita "Confirmada" de "([^"]+)" del "([^"]+)" desde ("Mis citas"|la búsqueda de citas)$/, async function (p, f, donde) {
  const r = await this.yo.get(donde === '"Mis citas"' ? '/mis-citas' : '/citas', donde === '"Mis citas"' ? null : { paciente: p, estado: 'confirmada' })
  this.memo.sel = r.json.data.find(c => c.fecha === iso(f))
})
paso(/^solo puede iniciar (su cancelación|su cancelación o su reprogramación)$/, async function (acciones) {
  assert.equal(this.memo.sel.admite_cambios, true)
  const html = pagina(this.yo.rol === 'Paciente' ? 'citas/MisCitasPage.vue' : 'citas/BuscarCitasPage.vue')
  assert.match(html, /@click="cancelar\(/)
  assert.equal(/@click="reprogramar\(/.test(html), acciones.includes('reprogramación'))
})
const filtros = async (mundo, t) => {
  const f = {}
  for (const [, k, v] of t.matchAll(/(fecha|centro|paciente|médico|estado|especialidad) "([^"]+)"/g)) {
    if (k === 'fecha') f.fecha = iso(v)
    if (k === 'paciente') f.paciente = v.split(' ')[1]
    if (k === 'estado') f.estado = ESTADOS[v]
    if (k === 'centro') f.centro_medico_id = (await mundo.catalogo('centros_medicos', v)).id
    if (k === 'especialidad') f.especialidad_id = (await mundo.catalogo('especialidades', v)).id
    if (k === 'médico') f.medico_id = (await mundo.medico(v)).id
  }
  return f
}
const cumplen = (filas, t) => {
  for (const [, k, v] of t.matchAll(/(fecha|centro|paciente|médico|estado|especialidad) "([^"]+)"/g)) {
    for (const c of filas) assert.equal(k === 'fecha' ? dmy(c.fecha) : c[CLAVES[k]], v)
  }
}
paso(/^busca citas con (?:los filtros|el filtro) (.+)$/, async function (t) { this.res = await this.yo.get('/citas', await filtros(this, t)) })
paso(/^se listan exactamente (\d+) citas$/, function (n) { assert.equal(this.res.json.total, Number(n)); assert.equal(this.res.json.data.length, Number(n)) })
paso(/^todas cumplen los filtros (.+)$/, function (t) { cumplen(this.res.json.data, t) })
paso(/^el sistema informa que no se encontraron citas$/, function () { assert.equal(this.res.json.total, 0); assert.match(this.res.json.mensaje, /^No se encontraron citas/) })

module.exports = { reservar, filtros, cumplen, reprogramar, cancelar }
