const { paso } = require('./comunes')
const { assert, iso, DIAS } = require('../support/mundo')

const TABLA = t => /centro/.test(t) ? 'centros_medicos' : 'especialidades'
const RUTA = t => /centro/.test(t) ? '/centros' : '/especialidades'
const ofrecidos = async (mundo, ruta, q) => (await (await mundo.actor('el Personal administrativo')).get(`/disponibilidad/${ruta}`, q)).json.data.map(x => x.nombre ?? x.nombre_completo)

// === HU-006 y HU-007 Centros y especialidades ===
paso(/^el Administrador registra el centro "([^"]+)" con dirección "([^"]+)" y teléfono "([^"]+)"$/, async function (nombre, direccion, telefono) { this.res = await this.yo.post('/centros', { nombre, direccion, telefono }) })
paso(/^el Administrador registra la especialidad "([^"]+)" con la descripción "([^"]+)"$/, async function (nombre, descripcion) { this.res = await this.yo.post('/especialidades', { nombre, descripcion }) })
paso(/^(el centro|la especialidad) "([^"]+)" queda registrad[oa] y activ[oa]$/, async function (t, n) { assert.equal(this.res.estado, 201); assert.equal(await this.contar(TABLA(t), 'nombre = $1 AND estado', [n]), 1) })
paso(/^aparece como opción de centro para el paciente$/, async function () { await this.medico('Luis Paz'); assert.deepEqual(await ofrecidos(this, 'centros'), ['Centro Sur']) })
paso(/^puede asignarse a médicos y ofrecerse en las reservas$/, async function () { await this.medico('Luis Paz'); assert.deepEqual(await ofrecidos(this, 'especialidades'), ['Pediatría']) })
paso(/^el Administrador intenta registrar (un centro médico|una especialidad) dejando vacío el campo "nombre"$/, async function (t) { this.res = await this.yo.post(RUTA(t), { nombre: '' }) })
paso(/^no se registra (un centro médico|una especialidad)$/, async function (t) { assert.equal(await this.contar(TABLA(t)), 0) })
paso(/^que ya existe (un centro médico|una especialidad) con el nombre "([^"]+)"$/, async function (t, n) { await this.catalogo(TABLA(t), n); this.memo.ruta = RUTA(t) })
paso(/^el Administrador intenta registrar otro con el nombre "([^"]+)"$/, async function (nombre) { this.res = await this.yo.post(this.memo.ruta, { nombre }) })
paso(/^que existe (el centro|la especialidad)(?: (activ[oa]|desactivad[oa]))? "([^"]+)"( con citas registradas)?$/, async function (t, estado, n, conCitas) {
  await this.medico('Luis Paz')
  const x = await this.catalogo(TABLA(t), n)
  if (/^desactivad/.test(estado ?? '')) await this.sql(`UPDATE ${TABLA(t)} SET estado = false WHERE id = $1`, [x.id])
  if (conCitas) await this.crearCita({ paciente: 'Ana Rojas', fecha: '22/03/2027' })
  this.memo.citas = await this.sql('SELECT * FROM citas')
  this.objeto = { ruta: `${RUTA(t)}/${x.id}`, lista: RUTA(t), x }
  this.editar = { ruta: this.objeto.ruta, datos: { nombre: x.nombre } }
})
const CLAVE_CAMPO = { 'teléfono': 'telefono', 'descripción': 'descripcion' }
paso(/^el Administrador cambia su descripción a "([^"]+)" y guarda$/, async function (v) { this.res = await this.yo.put(this.objeto.ruta, { nombre: this.objeto.x.nombre, descripcion: v }); this.aceptado() })
paso(/^el listado muestra "([^"]+)" con (teléfono|descripción) "([^"]+)"$/, async function (n, campo, v) { assert.equal((await this.yo.get(this.objeto.lista)).json.data.find(x => x.nombre === n)[CLAVE_CAMPO[campo]], v) })
const seOfrece = async (mundo, n) => [...await ofrecidos(mundo, 'centros'), ...await ofrecidos(mundo, 'especialidades'), ...await ofrecidos(mundo, 'medicos')].includes(n)
paso(/^"([^"]+)" no se ofrece para nuevas reservas$/, async function (n) { assert.equal(await seOfrece(this, n), false) })
paso(/^"([^"]+)" vuelve a ofrecerse para nuevas reservas$/, async function (n) { assert.equal(await seOfrece(this, n), true) })
paso(/^sus citas(?: anteriores se conservan sin cambios| y su historial se conservan)$/, async function () { assert.ok(this.memo.citas.length); assert.deepEqual(await this.sql('SELECT * FROM citas'), this.memo.citas) })

// === HU-008 Médicos ===
paso(/^existen el centro activo "([^"]+)" y el centro activo "([^"]+)"$/, async function (a, b) { await this.catalogo('centros_medicos', a); await this.catalogo('centros_medicos', b) })
paso(/^existe la especialidad activa "([^"]+)"$/, async function (n) { await this.catalogo('especialidades', n) })
paso(/^existe el usuario activo "lpaz" con rol "Médico" sin médico asociado$/, async function () { await this.usuario('lpaz', 'Médico', { nombres: 'Luis', apellidos: 'Paz' }) })
const datosMedico = async (mundo, centro = 'Centro Sur') => ({
  user_id: Number((await mundo.usuario('lpaz', 'Médico')).id),
  especialidad_id: Number((await mundo.catalogo('especialidades', 'Pediatría')).id),
  centro_medico_id: Number((await mundo.catalogo('centros_medicos', centro)).id)
})
paso(/^el Administrador registra al médico del usuario "lpaz" con la especialidad "Pediatría" en el centro "Centro Sur"$/, async function () { this.res = await this.yo.post('/medicos', await datosMedico(this)) })
paso(/^el médico queda registrado y activo$/, async function () { assert.equal(this.res.estado, 201); assert.equal(await this.contar('medicos', 'estado'), 1) })
const centros = mundo => mundo.sql('SELECT c.nombre FROM medicos m JOIN centros_medicos c ON c.id = m.centro_medico_id')
paso(/^(?:está asignado únicamente al|el médico conserva solo el) centro "([^"]+)"$/, async function (c) { assert.deepEqual((await centros(this)).map(x => x.nombre), [c]) })
const DATO = { especialidad: ['especialidad_id', 'Seleccione la especialidad.'], 'centro médico': ['centro_medico_id', 'Seleccione el centro médico.'], 'usuario asociado': ['user_id', 'Seleccione el usuario asociado.'] }
paso(/^el Administrador intenta registrar un médico sin (especialidad|centro médico|usuario asociado)$/, async function (d) { const datos = await datosMedico(this); delete datos[DATO[d][0]]; this.res = await this.yo.post('/medicos', datos) })
paso(/^el sistema indica que falta (especialidad|centro médico|usuario asociado)$/, function (d) { this.rechazado(422); assert.deepEqual(this.res.errores, [DATO[d][1]]) })
paso(/^no se registra el médico$/, async function () { assert.equal(await this.contar('medicos'), 0) })
const conMedico = async function () {
  const m = await this.medico('Luis Paz')
  this.objeto = { ruta: `/medicos/${m.id}` }
  this.editar = { ruta: `/medicos/${m.id}`, datos: { especialidad_id: Number(m.especialidad_id), centro_medico_id: Number(m.centro_medico_id) } }
  return m
}
paso(/^que el médico del usuario "lpaz" está registrado en el centro "Centro Sur"$/, conMedico)
paso(/^que el usuario "lpaz" ya está asociado a un médico$/, conMedico)
paso(/^se intenta asignarlo además al centro "([^"]+)"$/, async function (c) {
  const { user_id: _, ...datos } = await datosMedico(this, c)
  this.res = await this.yo.put(this.objeto.ruta, datos)
  assert.equal((await this.yo.post('/medicos', await datosMedico(this, c))).estado, 422, 'Tampoco como segundo registro')
})
paso(/^el Administrador intenta asociar "lpaz" a otro médico$/, async function () { this.res = await this.yo.post('/medicos', await datosMedico(this, 'Centro Norte')) })
paso(/^que el médico del usuario "lpaz" tiene el teléfono "([^"]+)"$/, async function (t) { const m = await conMedico.call(this); await this.sql('UPDATE users SET telefono = $1 WHERE id = $2', [t, m.user_id]) })
paso(/^el listado de médicos muestra el teléfono "([^"]+)"$/, async function (t) { assert.equal((await this.yo.get('/medicos')).json.data[0].telefono, t) })
paso(/^que el médico del usuario "lpaz" está activo y tiene citas registradas$/, async function () { await this.crearCita({ paciente: 'Ana Rojas', fecha: '22/03/2027' }); this.memo.citas = await this.sql('SELECT * FROM citas'); await conMedico.call(this) })
paso(/^que el médico del usuario "lpaz" está desactivado$/, async function () { const m = await conMedico.call(this); await this.sql('UPDATE medicos SET estado = false WHERE id = $1', [m.id]) })
paso(/^el médico (no se ofrece|vuelve a ofrecerse) para nuevas reservas$/, async function (q) { assert.equal((await ofrecidos(this, 'medicos')).includes('Luis Paz'), q !== 'no se ofrece') })

// === HU-009 Horarios ===
paso(/^existe el médico activo "Luis Paz" en el centro "Centro Sur"$/, conMedico)
const registrarHorario = async (mundo, nombre, dia, hora_inicio, hora_fin, extra = {}) => {
  const m = await mundo.medico(nombre)
  mundo.res = await mundo.yo.post('/horarios', { medico_id: Number(m.id), dias: [DIAS[dia]], hora_inicio, hora_fin, ...extra })
}
paso(/^el Administrador registra para "([^"]+)" el día "([^"]+)" de "([^"]+)" a "([^"]+)"(?: con duración de franja (por defecto|de 40 minutos))?$/, async function (n, dia, a, b, d) { await registrarHorario(this, n, dia, a, b, d === 'de 40 minutos' ? { duracion_franja_minutos: 40 } : {}) })
paso(/^el horario queda registrado$/, function () { assert.equal(this.res.estado, 201) })
paso(/^las franjas del lunes de "Luis Paz" son: (.+)$/, async function (lista) { assert.deepEqual(await franjas(this, '22/03/2027'), lista.split(', ')) })
async function franjas (mundo, fecha, nombre = 'Luis Paz') {
  const cli = await mundo.actor('el Personal administrativo')
  const r = await cli.get('/disponibilidad/franjas', { medico_id: (await mundo.medico(nombre)).id, fecha: iso(fecha) })
  assert.equal(r.estado, 200, r.texto)
  return r.json.franjas.map(f => f.hora_inicio)
}
paso(/^el Administrador intenta registrar un horario dejando vacío el campo "([^"]+)"$/, async function (c) {
  const k = { 'médico': 'medico_id', 'días': 'dias', 'hora de inicio': 'hora_inicio', 'hora de fin': 'hora_fin', 'duración de franja': 'duracion_franja_minutos' }[c]
  const datos = { medico_id: Number((await this.medico('Luis Paz')).id), dias: [1], hora_inicio: '08:00', hora_fin: '10:00', duracion_franja_minutos: 30 }
  this.res = await this.yo.post('/horarios', { ...datos, [k]: k === 'dias' ? [] : '' })
})
paso(/^no se registra el horario$/, async function () { assert.equal(await this.contar('horarios_atencion'), 0) })
paso(/^el sistema rechaza el registro e indica el error$/, function () { this.rechazado(422); assert.ok(this.res.errores.length) })
paso(/^que "([^"]+)" (?:tiene un horario|atiende) el (lunes|miércoles) de "([^"]+)" a "([^"]+)"( sin citas asociadas)?$/, async function (n, dia, a, b) { this.memo.h = await this.horario(n, dia, a, b) })
paso(/^el registro es "(aceptado porque los horarios son consecutivos|rechazado y no genera franjas)"$/, async function (r) {
  const n = await this.contar('horarios_atencion')
  if (r.startsWith('aceptado')) { assert.equal(this.res.estado, 201); return assert.equal(n, 2) }
  this.rechazado(422)
  assert.equal(n, 1)
  assert.ok(!(await franjas(this, '22/03/2027')).includes('13:00'))
})
const cambiarHorario = async (mundo, h, a, b) => { mundo.res = await mundo.yo.put(`/horarios/${h.id}`, { dia_semana: h.dia_semana, hora_inicio: a, hora_fin: b, duracion_franja_minutos: 30 }) }
const comoEsta = async (mundo, h) => { const x = await mundo.uno('SELECT * FROM horarios_atencion WHERE id = $1', [h.id]); return [x.hora_inicio.slice(0, 5), x.hora_fin.slice(0, 5)] }
paso(/^el Administrador lo cambia a "([^"]+)" - "([^"]+)" y guarda$/, async function (a, b) { await cambiarHorario(this, this.memo.h, a, b); this.aceptado() })
paso(/^(?:el horario se guarda con|el segundo horario sigue siendo) "([^"]+)" - "([^"]+)"$/, async function (a, b) { assert.deepEqual(await comoEsta(this, this.memo.h), [a, b]) })
paso(/^las franjas del miércoles se generan solo entre "09:00" y "11:00"$/, async function () { assert.deepEqual(await franjas(this, '24/03/2027'), ['09:00', '09:30', '10:00', '10:30']) })
paso(/^que "([^"]+)" tiene horarios el jueves de "([^"]+)" a "([^"]+)" y de "([^"]+)" a "([^"]+)"$/, async function (n, a, b, c, d) { await this.horario(n, 'jueves', a, b); this.memo.h = await this.horario(n, 'jueves', c, d) })
paso(/^el Administrador cambia el segundo horario a "([^"]+)" - "([^"]+)"$/, async function (a, b) { await cambiarHorario(this, this.memo.h, a, b) })
paso(/^se consulta su disponibilidad de un lunes futuro$/, async function () { this.memo.franjas = await franjas(this, '22/03/2027') })
paso(/^todas las franjas están entre "([^"]+)" y "([^"]+)"$/, function (a, b) { assert.ok(this.memo.franjas.length); assert.ok(this.memo.franjas.every(f => f >= a && f < b)) })
paso(/^no existe ninguna franja a las "([^"]+)"$/, function (h) { assert.ok(!this.memo.franjas.includes(h)) })

// === HU-010 Disponibilidad ===
paso(/^el médico activo "([^"]+)" de "([^"]+)" en el "([^"]+)" atiende los lunes de "([^"]+)" a "([^"]+)" con franjas de 30 minutos$/, async function (n, especialidad, centro, a, b) { await this.medico(n, { especialidad, centro }); await this.horario(n, 'lunes', a, b) })
const consultar = async (mundo, nombre, fecha) => {
  const cli = mundo.yo ?? await mundo.actor('el Personal administrativo')
  mundo.res = await cli.get('/disponibilidad/franjas', { medico_id: (await mundo.medico(nombre)).id, fecha: iso(fecha) })
  mundo.memo.franjas = mundo.res.json.franjas?.map(f => f.hora_inicio)
}
paso(/^(?:consulta|se consulta) la disponibilidad de (?:"[^"]+", "[^"]+", )?"([^"]+)" (?:para el|el)(?: martes)? "([^"]+)"$/, async function (n, f) { await consultar(this, n, f) })
paso(/^se listan (?:las franjas libres|solo las franjas) (.+)$/, function (t) { assert.deepEqual(this.memo.franjas, [...t.matchAll(/"([^"]+)"/g)].map(m => m[1])) })
paso(/^que existe una cita en estado "([^"]+)" con "([^"]+)" el "([^"]+)" a las "([^"]+)"$/, async function (estado, medico, fecha, hora) { await this.crearCita({ paciente: 'Pedro Luna', medico, fecha, hora, estado }) })
paso(/^la franja "([^"]+)" (no aparece|aparece) como libre$/, function (h, q) { assert.equal(this.memo.franjas.includes(h), q === 'aparece') })
paso(/^no se (?:muestran franjas|muestra ninguna franja)$/, function () { assert.equal(this.memo.franjas?.length ?? 0, 0) })
paso(/^el sistema indica que la fecha no es válida$/, function () { this.rechazado(422); assert.match(this.res.errores[0], /La fecha no es válida/) })
paso(/^el sistema informa que no hay franjas disponibles$/, function () { assert.equal(this.res.json.mensaje, 'No hay franjas disponibles para esta fecha.') })
paso(/^que (el médico "Luis Paz"|la especialidad "Pediatría"|el centro "Centro Sur") está desactivado$/, async function (t) { await desactivar(this, t) })
async function desactivar (mundo, t) {
  if (/médico/.test(t)) await mundo.sql('UPDATE medicos SET estado = false WHERE id = $1', [(await mundo.medico('Luis Paz')).id])
  else await mundo.sql(`UPDATE ${TABLA(t)} SET estado = false WHERE nombre = $1`, [t.match(/"([^"]+)"/)[1]])
}
paso(/^consulta la disponibilidad$/, async function () { await consultar(this, 'Luis Paz', '22/03/2027') })
paso(/^(?:el médico|la especialidad|el centro) "([^"]+)" no se ofrece para nuevas reservas$/, async function (n) { this.rechazado(422); assert.equal(await seOfrece(this, n), false) })
paso(/^(?:que )?existe el médico activo "([^"]+)" de "([^"]+)" en el "([^"]+)"$/, async function (n, especialidad, centro) { await this.medico(n, { especialidad, centro }) })
paso(/^elige el centro "([^"]+)" y la especialidad "([^"]+)"$/, async function (c, e) {
  this.res = await this.yo.get('/disponibilidad/medicos', { centro_medico_id: (await this.catalogo('centros_medicos', c)).id, especialidad_id: (await this.catalogo('especialidades', e)).id })
})
paso(/^solo se ofrece el médico "([^"]+)"$/, function (n) { assert.deepEqual(this.res.json.data.map(m => m.nombre_completo), [n]) })

module.exports = { franjas, desactivar }
