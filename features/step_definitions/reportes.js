const { paso } = require('./comunes')
const { filtros, cumplen } = require('./citas')
const { assert, iso, dmy } = require('../support/mundo')

const MARZO = { desde: '2027-03-01', hasta: '2027-03-31' }
const FEBRERO = { desde: '2027-02-01', hasta: '2027-02-28' }
const citas = async (mundo, f) => { mundo.memo.reporte = { ruta: '/reportes/citas', f }; mundo.res = await mundo.yo.get('/reportes/citas', f); mundo.memo.pantalla = mundo.res.json }
const atendidos = async (mundo, periodo, fecha) => { mundo.memo.reporte = { ruta: '/reportes/atendidos', f: { periodo, fecha } }; mundo.res = await mundo.yo.get('/reportes/atendidos', { periodo, fecha }); mundo.memo.pantalla = mundo.res.json }
const exportar = async (mundo, formato) => { mundo.res = await mundo.yo.get(`${mundo.memo.reporte.ruta}/exportar`, { ...mundo.memo.reporte.f, formato: formato === 'PDF' ? 'pdf' : 'xlsx' }); mundo.aceptado() }
/** Textos del archivo: el PDF y el XLSX del sistema se generan sin compresión. */
const celdas = r => r.tipo.includes('pdf')
  ? [...new TextDecoder('windows-1252').decode(r.bytes).matchAll(/\(((?:\\.|[^\\)])*)\) Tj/g)].map(m => m[1].replace(/\\(.)/g, '$1'))
  : [...r.texto.matchAll(/<c [^>]*>(?:<v>|<is><t[^>]*>)([^<]*)</g)].map(m => m[1])

// === HU-021 ===
paso(/^todas las citas Atendidas tienen información clínica registrada$/, async function () { assert.equal(await this.contar('atenciones'), await this.contar('citas', "estado = 'atendida'")) })
paso(/^genera el reporte de citas del "([^"]+)" al "([^"]+)"(?: con (.+))?$/, async function (a, b, t) { await citas(this, { desde: iso(a), hasta: iso(b), ...(t ? await filtros(this, t) : {}) }); this.aceptado() })
paso(/^el reporte muestra 4 citas "Atendida", 1 "Cancelada" y 1 "No asistió"$/, function () {
  const r = Object.fromEntries(this.res.json.resumen.map(x => [x.clave, x.cantidad]))
  assert.deepEqual([r.atendidas, r.canceladas, r.no_asistidas], [4, 1, 1])
})
paso(/^el listado contiene las 6 citas del rango con sus datos no clínicos$/, function () { assert.equal(this.res.json.filas.length, 6); assert.ok(this.res.json.filas.every(f => f.paciente && f.medico && f.centro_medico)); this.sinClinica() })
paso(/^el reporte incluye exactamente (\d+) citas$/, function (n) { assert.equal(this.res.json.total, Number(n)) })
paso(/^todas cumplen ((?:el|la) .+)$/, function (t) { cumplen(this.res.json.filas, t) })
paso(/^el reporte se muestra vacío con todas las cantidades en cero$/, function () { assert.equal(this.res.json.total, 0); assert.ok(this.res.json.resumen.every(x => x.cantidad === 0)) })
paso(/^intenta generar el reporte de citas del "([^"]+)" al "([^"]+)"$/, async function (a, b) { await citas(this, { desde: iso(a), hasta: iso(b) }) })
paso(/^el sistema indica que el rango no es válido$/, function () { this.rechazado(422); assert.match(this.res.errores[0], /rango de fechas no es válido/) })
paso(/^no genera el reporte$/, function () { assert.equal(this.res.json.total, undefined) })

// === HU-022 ===
paso(/^genera el reporte de pacientes atendidos del día "([^"]+)"$/, async function (f) { await atendidos(this, 'dia', iso(f)); this.aceptado() })
const porCentro = r => Object.fromEntries(r.por_centro.map(c => [c.centro_medico, c.pacientes]))
paso(/^muestra 2 pacientes en "Centro Sur", 1 en "Centro Norte" y 3 en total$/, function () { assert.deepEqual(porCentro(this.res.json), { 'Centro Sur': 2, 'Centro Norte': 1 }); assert.equal(this.res.json.total, 3) })
paso(/^que el "([^"]+)" hay 12 citas Atendidas de 11 pacientes distintos$/, async function (fecha) {
  for (let i = 0; i < 12; i++) {
    const n = i % 11
    await this.crearCita({ paciente: `Paciente ${String.fromCharCode(65 + n).repeat(5)}`, medico: i < 6 ? 'Luis Paz' : 'Sara Vela', fecha, hora: this.horaLibre(`${fecha}${i < 6}`), estado: 'Atendida' })
  }
})
paso(/^el total es (\d+) pacientes$/, function (n) { assert.equal(this.res.json.total, Number(n)) })
paso(/^genera el reporte de pacientes atendidos del período (semana del "01\/03\/2027" al "07\/03\/2027"|mes de "marzo de 2027")$/, async function (p) { await atendidos(this, p.startsWith('semana') ? 'semana' : 'mes', '2027-03-03'); this.aceptado() })
// Ana tiene dos citas atendidas en el período: si se contara dos veces, el total superaría a los pacientes distintos.
paso(/^"([^"]+)" se cuenta una sola vez$/, async function (n) {
  const { desde, hasta } = this.res.json.filtros
  const filas = await this.sql("SELECT paciente_id FROM citas WHERE estado = 'atendida' AND fecha BETWEEN $1 AND $2", [desde, hasta])
  const ana = (await this.paciente(n)).id
  assert.equal(filas.filter(f => f.paciente_id === ana).length, 2)
  assert.equal(this.res.json.total, new Set(filas.map(f => f.paciente_id)).size)
})
paso(/^todas las cantidades son cero$/, function () { assert.equal(this.res.json.total, 0); assert.ok(Object.values(porCentro(this.res.json)).every(n => n === 0)) })
paso(/^intenta generar el reporte de pacientes atendidos con (el período vacío|la fecha "31\/02\/2027")$/, async function (p) { p.includes('vacío') ? await atendidos(this, '', '2027-03-01') : await atendidos(this, 'dia', '2027-02-31') })
paso(/^el sistema indica el error$/, function () { this.rechazado(422); assert.ok(this.res.errores.length) })

// === HU-023 ===
paso(/^genera el reporte de pacientes atendidos del mes de marzo de 2027$/, async function () { await atendidos(this, 'mes', '2027-03-01'); this.aceptado() })
paso(/^exporta a (PDF|Excel) el reporte de citas de marzo de 2027$/, async function (f) { await citas(this, MARZO); await exportar(this, f) })
paso(/^no aparece diagnóstico, receta, indicaciones, exámenes ni indicador de próxima visita$/, function () {
  this.sinClinica()
  const texto = this.res.json ? this.res.texto : celdas(this.res).join('\n')
  assert.ok(texto.length > 20)
  assert.doesNotMatch(texto, /diagn[óo]stico|receta|indicacion|ex[áa]men|pr[óo]xima visita/i)
})
paso(/^que el usuario con rol "([^"]+)" generó el reporte de citas de (marzo|febrero) de 2027(?: con el centro "([^"]+)")?$/, async function (rol, mes, centro) {
  await this.sesion(`rol "${rol}"`)
  await citas(this, { ...(mes === 'marzo' ? MARZO : FEBRERO), ...(centro ? await filtros(this, `centro "${centro}"`) : {}) }); this.aceptado()
})
paso(/^que el usuario con rol "([^"]+)" generó el reporte de pacientes atendidos del día "([^"]+)"$/, async function (rol, f) { await this.sesion(`rol "${rol}"`); await atendidos(this, 'dia', iso(f)); this.aceptado() })
paso(/^lo exporta a (PDF|Excel)$/, async function (f) { this.memo.bd = await this.sql('SELECT * FROM citas ORDER BY id'); await exportar(this, f) })
paso(/^se descarga un archivo (PDF|Excel)$/, function (f) { assert.equal(this.res.bytes.subarray(0, 4).toString('latin1'), f === 'PDF' ? '%PDF' : 'PK\x03\x04') })
paso(/^el archivo contiene las mismas cantidades por categoría y las mismas filas que la pantalla$/, function () {
  const c = celdas(this.res)
  for (const x of [...this.memo.pantalla.resumen, { categoria: 'Total', cantidad: this.memo.pantalla.total }]) assert.equal(c[c.indexOf(x.categoria) + 1], String(x.cantidad), x.categoria)
  const inicio = c.indexOf('Estado') + 1
  const n = this.memo.pantalla.total * 7
  const filas = this.memo.pantalla.filas.flatMap(f => [dmy(f.fecha), f.hora, f.paciente, f.medico, f.especialidad, f.centro_medico, f.estado_texto])
  assert.deepEqual(c.slice(inicio, inicio + n), filas)
})
paso(/^el archivo no incluye citas del "([^"]+)"$/, function (c) { assert.ok(!celdas(this.res).includes(c)) })
paso(/^las citas y el reporte en pantalla permanecen sin cambios$/, async function () { assert.deepEqual(await this.sql('SELECT * FROM citas ORDER BY id'), this.memo.bd); assert.deepEqual((await this.yo.get('/reportes/citas', this.memo.reporte.f)).json, this.memo.pantalla) })
paso(/^el archivo contiene 2 pacientes en "Centro Sur", 1 en "Centro Norte" y 3 en total$/, function () { const c = celdas(this.res); assert.equal(c[c.indexOf('Centro Sur') + 1], '2'); assert.equal(c[c.indexOf('Centro Norte') + 1], '1'); assert.equal(c[c.indexOf('Total (pacientes distintos)') + 1], '3') })
paso(/^el archivo tiene todas las cantidades en cero y ninguna fila en el listado$/, function () { const c = celdas(this.res); for (const x of this.memo.pantalla.resumen) assert.equal(c[c.indexOf(x.categoria) + 1], '0'); assert.equal(c.indexOf('Estado'), c.length - 1) })
paso(/^que el usuario con rol "([^"]+)" inició sesión y no generó ningún reporte$/, async function (rol) { await this.sesion(`rol "${rol}"`) })
paso(/^intenta exportar$/, async function () { this.res = await this.yo.get('/reportes/citas/exportar', { formato: 'pdf' }) })
paso(/^el sistema indica que primero debe generar un reporte$/, function () { this.rechazado(422); assert.match(this.res.errores[0], /Primero genere un reporte/) })
paso(/^no se descarga ningún archivo$/, function () { assert.match(this.res.tipo, /json/) })
paso(/^las fechas aparecen con el formato "dd\/mm\/aaaa"$/, function () { const t = celdas(this.res); assert.ok(t.includes('01/03/2027')); assert.ok(!t.some(x => /\d{4}-\d{2}-\d{2}/.test(x))) })
paso(/^las horas aparecen en formato de 24 horas en la zona "America\/La_Paz"$/, function () { const t = celdas(this.res).join('\n'); assert.match(t, /Generado el 31\/03\/2027 18:00 \(America\/La_Paz\)/); assert.doesNotMatch(t, /\b(am|pm)\b/i) })

// === Transversales: BR-008 y RNF-02 ===
const FICHAS = { 'un usuario': '/usuarios', 'un paciente': '/pacientes', 'un centro médico': '/centros', 'una especialidad': '/especialidades', 'un médico': '/medicos' }
paso(/^abre el detalle de (un usuario|un paciente|un centro médico|una especialidad|un médico)$/, async function (t) {
  const m = await this.medico('Luis Paz'); const p = await this.paciente('Ana Rojas')
  this.memo.ficha = `${FICHAS[t]}/${{ 'un usuario': m.user_id, 'un paciente': p.id, 'un centro médico': m.centro_medico_id, 'una especialidad': m.especialidad_id, 'un médico': m.id }[t]}`
})
paso(/^no existe la opción de eliminarlo$/, async function () { assert.equal((await this.yo.pedir('DELETE', this.memo.ficha)).estado, 405) })
// 422 = la ruta existe y valida los datos; 404/405 = la acción no existe.
paso(/^solo puede editarl[oa](?: y activarl[oa] o desactivarl[oa])?$/, async function () {
  assert.equal((await this.yo.put(this.memo.ficha, {})).estado, 422)
  assert.equal((await this.yo.patch(`${this.memo.ficha}/estado`, {})).estado, this.memo.ficha.startsWith('/pacientes') ? 404 : 422)
})
paso(/^que el centro "Centro Sur" tiene médicos registrados$/, async function () { await this.medico('Luis Paz') })
paso(/^se intenta eliminar directamente la fila del centro en la tabla "centros_medicos"$/, async function () { this.memo.error = await this.sql("DELETE FROM centros_medicos WHERE nombre = 'Centro Sur'").then(() => null, e => e) })
paso(/^la base de datos rechaza la eliminación por integridad referencial$/, function () { assert.ok(['23503', '23001'].includes(this.memo.error?.code), String(this.memo.error)) })
paso(/^el centro "Centro Sur" sigue existiendo$/, async function () { assert.equal(await this.contar('centros_medicos', "nombre = 'Centro Sur'"), 1) })

paso(/^que el sistema está en uso normal con 30 usuarios simultáneos$/, async function () {
  for (let d = 1; d <= 19; d++) for (let i = 0; i < 6; i++) await this.crearCita({ paciente: `Paciente ${String.fromCharCode(65 + i).repeat(5)}`, fecha: `2027-03-${String(d).padStart(2, '0')}`, hora: ['08:00', '08:30', '09:00', '09:30', '10:00', '10:30'][i], estado: d < 16 ? 'Atendida' : 'Confirmada' })
  this.memo.otros = []
  for (let i = 0; i < 29; i++) {
    this.memo.otros.push(await this.clienteDe((await this.paciente(`Paciente ${String.fromCharCode(65 + i % 26).repeat(5 + Math.floor(i / 26))}`)).usuario))
    if (i % 4 === 3) await this.sql('DELETE FROM cache') // el límite de inicios por minuto no es lo que se mide
  }
})
paso(/^el usuario con rol "([^"]+)" ejecuta "([^"]+)"$/, async function (rol, op) {
  await this.sql('DELETE FROM cache')
  const cli = await this.sesion(`rol "${rol}"`)
  const medico_id = (await this.medico('Luis Paz')).id
  const libre = { medico_id, fecha: '2027-03-22' }
  const llamar = {
    'Consultar disponibilidad': () => cli.get('/disponibilidad/franjas', libre), 'Mis citas': () => cli.get('/mis-citas'), 'Buscar citas': () => cli.get('/citas', { estado: 'atendida' }),
    'Agenda del médico': () => cli.get('/agenda', { fecha: '2027-03-15' }), 'Historial de citas': () => cli.get('/historial'), 'Reporte de citas': () => cli.get('/reportes/citas', MARZO),
    'Reporte de pacientes atendidos': () => cli.get('/reportes/atendidos', { periodo: 'mes', fecha: '2027-03-01' }), 'Exportar reporte a Excel': () => cli.get('/reportes/citas/exportar', { ...MARZO, formato: 'xlsx' })
  }[op]
  const t0 = performance.now()
  const propia = llamar().then(r => { this.res = r; this.memo.ms = performance.now() - t0 })
  await Promise.all([propia, ...this.memo.otros.map((o, i) => i % 2 ? o.get('/mis-citas') : o.get('/disponibilidad/franjas', libre))])
})
paso(/^la respuesta completa llega en un máximo de 3 segundos$/, function () { this.aceptado(); assert.ok(this.memo.ms < 3000, `${Math.round(this.memo.ms)} ms`) })
