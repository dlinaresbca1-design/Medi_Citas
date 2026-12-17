const { paso } = require('./comunes')
const { reservar, cancelar } = require('./citas')
const { assert, entorno, iso, ESTADOS } = require('../support/mundo')

const CLINICO = { diagnostico: 'Faringitis aguda', receta: 'Amoxicilina 500 mg', indicaciones: 'Reposo 3 días', examenes_solicitados: 'Hemograma', requiere_proxima_visita: true }

// === HU-017 Agenda ===
paso(/^el médico "([^"]+)" tiene estas citas el "([^"]+)":$/, async function (medico, fecha, tabla) {
  this.memo.porHora = {}
  for (const f of tabla.hashes()) this.memo.porHora[f.hora] = await this.crearCita({ paciente: f.paciente, medico, fecha, hora: f.hora, motivo: f.motivo, estado: f.estado })
})
paso(/^la médica "([^"]+)" tiene una cita "([^"]+)" con "([^"]+)" el "([^"]+)" a las "([^"]+)"$/, async function (medico, estado, paciente, fecha, hora) { this.memo.ajena = await this.crearCita({ paciente, medico, fecha, hora, estado }) })
paso(/^(?:"[^"]+" )?abre su agenda del "([^"]+)"$/, async function (f) { this.yo ??= await this.actor('el médico "Luis Paz"'); this.res = await this.yo.get('/agenda', { fecha: iso(f) }) })
paso(/^ve sus (\d+) citas ordenadas por hora desde "([^"]+)" hasta "([^"]+)"$/, function (n, a, b) {
  const horas = this.res.json.data.map(c => c.hora_inicio)
  assert.equal(horas.length, Number(n)); assert.deepEqual(horas, [...horas].sort()); assert.equal(horas[0], a); assert.equal(horas.at(-1), b)
})
paso(/^no ve la cita de "([^"]+)" con "([^"]+)"$/, function (p) { assert.ok(!this.res.json.data.some(c => c.paciente === p)) })
paso(/^que (registró la atención de|marcó como No asistió) la cita de las "([^"]+)" del "22\/03\/2027"$/, async function (accion, hora) {
  const { id } = this.memo.porHora[hora]
  this.res = accion.startsWith('registró') ? await this.yo.post(`/agenda/citas/${id}/atencion`, CLINICO) : await this.yo.post(`/agenda/citas/${id}/inasistencia`)
  this.aceptado()
})
paso(/^que "([^"]+)" reservó con "([^"]+)" el "([^"]+)" a las "([^"]+)"$/, async function (p, medico, fecha, hora) { const r = await reservar(this, await this.actor(`el paciente "${p}"`), { medico, fecha, hora }); assert.equal(r.estado, 201, r.texto) })
paso(/^que "([^"]+)" canceló su cita con "([^"]+)" del "([^"]+)" a las "([^"]+)"$/, async function (paciente, medico, fecha, hora) { const c = await this.crearCita({ paciente, medico, fecha, hora }); await cancelar(this, await this.actor(`el paciente "${paciente}"`), c.id); this.aceptado() })
paso(/^la cita de las "([^"]+)" aparece con estado "([^"]+)"$/, function (h, e) { assert.equal(this.res.json.data.find(c => c.hora_inicio === h).estado_texto, e) })
paso(/^selecciona en su agenda la cita "Confirmada" de las "([^"]+)"$/, async function (h) { const r = await this.yo.get('/agenda', { fecha: '2027-03-22' }); this.memo.sel = r.json.data.find(c => c.hora_inicio === h) })
paso(/^puede (?:iniciar el registro de la atención|marcar la inasistencia)$/, function () { assert.equal(this.memo.sel.puede_registrar, true) })
paso(/^que el usuario "([^"]+)" con rol "Médico" no está asociado a ningún médico$/, async function (u) { await this.usuario(u, 'Médico') })
paso(/^intenta abrir su agenda$/, async function () { this.res = await this.yo.get('/agenda') })
paso(/^el sistema informa que no hay una agenda asociada$/, function () { assert.equal(this.res.estado, 404); assert.match(this.res.mensaje, /no tiene una agenda asociada/) })
paso(/^no se muestran citas de nadie$/, function () { assert.equal(this.res.json.data, undefined) })

// === HU-018 Atención ===
paso(/^registra la atención de la cita de "([^"]+)" de las "([^"]+)" con:$/, async function (_p, hora, tabla) {
  const d = tabla.rowsHash()
  this.cita = this.memo.porHora[hora]
  this.memo.clinico = { diagnostico: d['diagnóstico'], receta: d.receta, indicaciones: d.indicaciones, examenes_solicitados: d['exámenes solicitados'], requiere_proxima_visita: d['requiere próxima visita'] === 'sí' }
  this.res = await this.yo.post(`/agenda/citas/${this.cita.id}/atencion`, this.memo.clinico)
  this.aceptado()
})
const vigente = mundo => mundo.uno('SELECT * FROM atenciones WHERE cita_id = $1', [mundo.cita.id])
paso(/^la información clínica guardada contiene esos cinco datos$/, async function () { const a = await vigente(this); for (const [k, v] of Object.entries(this.memo.clinico)) assert.equal(a[k], v, k) })
paso(/^se registra que el usuario "([^"]+)" la creó y la fecha y hora de creación$/, async function (n) {
  const a = await this.uno('SELECT a.user_id, a.created_at::text FROM atenciones a WHERE cita_id = $1', [this.cita.id])
  assert.equal(a.user_id, (await this.medico(n)).user_id); assert.equal(a.created_at, this.ahora)
})
paso(/^"([^"]+)" puede ver la información clínica que registró$/, async function () { const r = await this.yo.get(`/agenda/citas/${this.cita.id}/atencion`); assert.equal(r.json.data.diagnostico, this.memo.clinico.diagnostico) })
paso(/^intenta registrar la atención de la cita de "Lucía Cruz" con "Sara Vela"$/, async function () { this.res = await this.yo.post(`/agenda/citas/${this.memo.ajena.id}/atencion`, CLINICO) })
paso(/^intenta registrar una atención nueva en la cita de las "([^"]+)"$/, async function (h) { this.cita = this.memo.porHora[h]; this.res = await this.yo.post(`/agenda/citas/${this.cita.id}/atencion`, CLINICO) })
paso(/^intenta guardar la atención de la cita de las "([^"]+)" sin diagnóstico$/, async function (h) { this.cita = this.memo.porHora[h]; this.res = await this.yo.post(`/agenda/citas/${this.cita.id}/atencion`, { ...CLINICO, diagnostico: '' }) })
paso(/^el sistema indica los campos faltantes$/, function () { this.rechazado(422); assert.deepEqual(this.res.errores, ['El diagnóstico es obligatorio.']) })
paso(/^no se guarda la atención$/, async function () { assert.equal(await vigente(this), undefined) })
paso(/^que la cita de "([^"]+)" de las "([^"]+)" tiene registrado el diagnóstico "([^"]+)"$/, async function (_p, h, d) { this.cita = this.memo.porHora[h]; await this.sql('UPDATE atenciones SET diagnostico = $1 WHERE cita_id = $2', [d, this.cita.id]) })
paso(/^"([^"]+)" corrige el diagnóstico a "([^"]+)" y guarda$/, async function (_n, diagnostico) { this.res = await this.yo.put(`/agenda/citas/${this.cita.id}/atencion`, { ...CLINICO, diagnostico }); this.aceptado() })
paso(/^la información clínica vigente tiene el diagnóstico "([^"]+)"$/, async function (d) { assert.equal((await vigente(this)).diagnostico, d) })
paso(/^se conserva una versión anterior con el diagnóstico "([^"]+)"$/, async function (d) { assert.deepEqual((await this.sql('SELECT diagnostico FROM atencion_versiones')).map(v => v.diagnostico), [d]) })
paso(/^se registra que "([^"]+)" hizo la corrección y cuándo$/, async function (n) { const a = await this.uno('SELECT user_id, updated_at::text FROM atenciones WHERE cita_id = $1', [this.cita.id]); assert.equal(a.user_id, (await this.medico(n)).user_id); assert.equal(a.updated_at, this.ahora) })

// === HU-019 Inasistencia ===
const inasistencia = async (mundo, cita) => { mundo.cita = cita; mundo.res = await mundo.yo.post(`/agenda/citas/${cita.id}/inasistencia`) }
paso(/^(?:intenta marcar|marca) como No asistió la cita (?:de "[^"]+" )?de las "([^"]+)"$/, async function (h) { await inasistencia(this, this.memo.porHora[h]) })
paso(/^intenta marcar como No asistió la cita de "Lucía Cruz" con "Sara Vela"$/, async function () { await inasistencia(this, this.memo.ajena) })
paso(/^no se crea ni se solicita información clínica para esa cita$/, async function () { assert.equal(await vigente(this), undefined); this.sinClinica() })
paso(/^la cita sigue apareciendo en el historial con estado "([^"]+)"$/, async function (e) { const r = await this.yo.get(`/historial/pacientes/${this.cita.paciente_id}`); assert.equal(r.json.data.find(c => c.id === Number(this.cita.id)).estado_texto, e) })

// === HU-020 Historial ===
paso(/^consulta su historial$/, async function () { this.res = await this.yo.get('/historial') })
paso(/^(?:consulta|intenta ver) el historial de "([^"]+)"$/, async function (n) { this.res = await this.yo.get(`/historial/pacientes/${(await this.paciente(n)).id}`) })
paso(/^no aparece la cita futura del "([^"]+)"$/, function (f) { assert.ok(!this.res.json.data.some(c => c.fecha === iso(f))) })
paso(/^no se muestra ningún diagnóstico, receta, indicación ni examen$/, function () { this.sinClinica() })
paso(/^el sistema informa que no hay citas en el historial$/, function () { assert.equal(this.res.json.mensaje, 'No hay citas en el historial.') })
paso(/^ve las citas pasadas de "([^"]+)" con su estado$/, function (n) { assert.equal(this.res.json.paciente.nombre_completo, n); assert.equal(this.res.json.data.length, 5); assert.ok(this.res.json.data.every(c => c.estado_texto)) })
paso(/^ve el diagnóstico "([^"]+)" de la cita que él atendió$/, function (d) { assert.deepEqual(this.res.json.data.filter(c => c.atencion).map(c => c.atencion.diagnostico), [d]) })
paso(/^no ve el diagnóstico "([^"]+)" de la cita atendida por "([^"]+)"$/, function (d) { assert.ok(!this.res.texto.includes(d)) })
paso(/^ve la cita pasada del "([^"]+)" con estado "([^"]+)"$/, function (f, e) { assert.equal(this.res.json.data.find(c => c.fecha === iso(f)).estado_texto, e) })
paso(/^no ve el diagnóstico "([^"]+)" ni ninguna otra información clínica$/, function (d) { assert.ok(!this.res.texto.includes(d)); this.sinClinica() })

// === HU-025 Archivado ===
const foto = async mundo => ({
  citas: await mundo.sql('SELECT * FROM citas ORDER BY id'), atenciones: await mundo.sql('SELECT * FROM atenciones ORDER BY id'),
  catalogos: await mundo.sql(`SELECT 'p' t, id, estado FROM pacientes UNION ALL SELECT 'u', id, estado FROM users UNION ALL SELECT 'm', id, estado FROM medicos
    UNION ALL SELECT 'c', id, estado FROM centros_medicos UNION ALL SELECT 'e', id, estado FROM especialidades ORDER BY 1, 2`)
})
const archivar = async mundo => { mundo.memo.antes = await foto(mundo); await entorno.artisan(['citas:archivar'], mundo.ahora); mundo.memo.despues = await foto(mundo) }
const sinMarca = ({ archivado_en: _a, updated_at: _u, ...c }) => c
const archivadas = async mundo => (await mundo.sql('SELECT id FROM citas WHERE archivado_en IS NOT NULL ORDER BY id')).map(c => c.id)
const ids = (mundo, ...claves) => claves.map(k => mundo.memo.porId[k]).sort((a, b) => a - b)
paso(/^(?:se ejecuta|que) el proceso de archivado(?: ya se ejecutó una vez)?$/, async function () { await archivar(this) })
paso(/^las citas "C1", "C2", "C3" y "C4" quedan archivadas$/, async function () { assert.deepEqual(await archivadas(this), ids(this, 'C1', 'C2', 'C3', 'C4')) })
paso(/^la información clínica de "C1" queda archivada junto con la cita y vinculada a ella$/, async function () { assert.equal(await this.contar('atenciones a JOIN citas c ON c.id = a.cita_id', 'c.id = $1 AND c.archivado_en IS NOT NULL', [this.memo.porId.C1]), 1) })
paso(/^la cita "C5", de hace 11 meses, sigue visible y no se archiva$/, async function () { const r = await (await this.actor('la paciente "Ana Rojas"')).get('/mis-citas'); assert.deepEqual(r.json.data.map(c => c.id), [Number(this.memo.porId.C5)]) })
paso(/^los datos de "C1" \(.+\) son idénticos a los anteriores al archivado$/, function () {
  const c = f => f.citas.map(sinMarca).find(x => x.id === this.memo.porId.C1)
  assert.deepEqual(c(this.memo.despues), c(this.memo.antes)); assert.deepEqual(this.memo.despues.atenciones, this.memo.antes.atenciones)
})
paso(/^ninguna cita ni información clínica se elimina$/, function () { for (const k of ['citas', 'atenciones']) assert.equal(this.memo.despues[k].length, this.memo.antes[k].length) })
paso(/^los pacientes, usuarios y catálogos vinculados siguen activos y no se archivan$/, function () { assert.deepEqual(this.memo.despues.catalogos, this.memo.antes.catalogos); assert.ok(this.memo.despues.catalogos.every(x => x.estado)) })
paso(/^que la cita "C1" fue archivada$/, async function () { await archivar(this) })
paso(/^(la paciente "[^"]+"|el médico "[^"]+"|el usuario con rol "[^"]+") consulta (.+) incluyendo la fecha "([^"]+)"$/, async function (quien, que, fecha) {
  const cli = await this.sesion(quien); const f = iso(fecha)
  this.res = await ({
    '"Mis citas"': () => cli.get('/mis-citas'),
    'su historial': () => cli.get('/historial'),
    'el historial de "Ana Rojas"': async () => cli.get(`/historial/pacientes/${(await this.paciente('Ana Rojas')).id}`),
    'la búsqueda de citas': () => cli.get('/citas', { fecha: f }),
    'su agenda': () => cli.get('/agenda', { fecha: f }),
    'el reporte de citas': () => cli.get('/reportes/citas', { desde: f, hasta: f }),
    'el reporte de pacientes atendidos': () => cli.get('/reportes/atendidos', { periodo: 'dia', fecha: f })
  })[que]()
  this.aceptado()
})
paso(/^la cita "C1" no aparece en el resultado$/, function () {
  const filas = this.res.json.data ?? this.res.json.filas
  if (filas) assert.ok(!filas.some(c => c.id === Number(this.memo.porId.C1)))
  else assert.equal(this.res.json.total, 0) // reporte de atendidos: solo cifras
})
paso(/^se ejecuta de nuevo$/, async function () { await archivar(this) })
paso(/^cada cita archivada aparece una sola vez en el archivo$/, async function () { assert.deepEqual(await archivadas(this), ids(this, 'C1', 'C2', 'C3', 'C4')); assert.deepEqual(this.memo.despues, this.memo.antes) })
paso(/^ninguna cita archivada aparece en las consultas normales$/, async function () { const r = await (await this.actor('el Administrador')).get('/citas', { fecha_desde: '2025-01-01' }); assert.deepEqual(r.json.data.map(c => c.id), [Number(this.memo.porId.C5)]) })
paso(/^que solo existe la cita "C5"$/, async function () { await this.sql('DELETE FROM atenciones WHERE cita_id <> $1', [this.memo.porId.C5]); await this.sql('DELETE FROM citas WHERE id <> $1', [this.memo.porId.C5]) })
paso(/^ningún registro se modifica$/, function () { assert.deepEqual(this.memo.despues, this.memo.antes) })
paso(/^que se simula un fallo después de archivar la cita "C1"$/, async function () {
  await this.sql(`CREATE FUNCTION fallo_de_prueba() RETURNS trigger LANGUAGE plpgsql AS $f$ BEGIN
    IF NEW.id <> ${Number(this.memo.porId.C1)} THEN RAISE EXCEPTION 'fallo simulado'; END IF; RETURN NEW; END $f$`)
  await this.sql('CREATE TRIGGER fallo_de_prueba BEFORE UPDATE ON citas FOR EACH ROW EXECUTE FUNCTION fallo_de_prueba()')
})
paso(/^el proceso de archivado se interrumpe$/, async function () { this.memo.antes = await foto(this); await assert.rejects(() => entorno.artisan(['citas:archivar'], this.ahora)) })
paso(/^ningún registro se pierde ni queda archivado a medias$/, async function () { assert.deepEqual(await foto(this), this.memo.antes); assert.deepEqual(await archivadas(this), []) })
paso(/^al reintentar el proceso las cuatro citas vencidas quedan archivadas una sola vez$/, async function () { await this.sql('DROP TRIGGER fallo_de_prueba ON citas'); await archivar(this); assert.deepEqual(await archivadas(this), ids(this, 'C1', 'C2', 'C3', 'C4')) })
paso(/^que existen registros archivados$/, async function () { await archivar(this); assert.ok((await archivadas(this)).length) })
paso(/^el usuario con rol "Administrador" busca una función para consultar el archivo$/, async function () { await this.sesion('el Administrador'); this.memo.menu = await this.menu('Administrador') })
paso(/^no existe ninguna función disponible para hacerlo$/, async function () {
  assert.ok(!this.memo.menu.some(o => /archiv/i.test(o)))
  const rutas = JSON.parse(await entorno.artisan(['route:list', '--json'])).map(r => r.uri)
  assert.ok(rutas.length > 50 && !rutas.some(u => /archiv/i.test(u)))
})

module.exports = { ESTADOS }
