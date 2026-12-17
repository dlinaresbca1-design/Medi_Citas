const { paso } = require('./comunes')
const { entraComo } = require('./accesos')
const { assert, Cliente, CLAVE } = require('../support/mundo')

// === HU-004 Autorregistro ===
const VISITANTE = { nombres: 'Ana', apellidos: 'Rojas', documento_identidad: '1234567', correo: 'arojas@correo.bo', telefono: '71111111', username: 'arojas', password: CLAVE }
const CAMPO = { nombres: 'nombres', apellidos: 'apellidos', documento: 'documento_identidad', usuario: 'username', 'contraseña': 'password' }
async function registrar (mundo, datos, captchaBien = true) {
  mundo.cli ??= new Cliente(mundo)
  const ok = await mundo.cli.resolverCaptcha('registro')
  mundo.memo.cuentas = await mundo.contar('users')
  mundo.res = await mundo.cli.post('/registro', { ...datos, captcha: captchaBien ? ok : String(+ok + 1) })
}
paso(/^(?:que )?no existe ningún paciente con el documento "([^"]+)"$/, async function (d) { assert.equal(await this.contar('pacientes', 'documento_identidad = $1', [d]), 0) })
paso(/^no existe ninguna cuenta con el usuario "([^"]+)"$/, async function (u) { assert.equal(await this.contar('users', 'username = $1', [u]), 0) })
paso(/^un visitante se registra con estos datos:$/, function (t) {
  const d = t.rowsHash()
  this.memo.formulario = { nombres: d.nombres, apellidos: d.apellidos, documento_identidad: d.documento, correo: d.correo, telefono: d['teléfono'], username: d.usuario, password: d['contraseña'] }
})
paso(/^que un visitante completó correctamente el formulario de registro$/, function () { this.memo.formulario = VISITANTE })
paso(/^responde (correctamente|incorrectamente) el captcha$/, async function (como) { await registrar(this, this.memo.formulario, como === 'correctamente') })
paso(/^se crea su cuenta con el rol "Paciente"$/, async function () {
  assert.equal(this.res.estado, 201)
  assert.equal(await this.contar('pacientes p JOIN users u ON u.id = p.user_id JOIN roles r ON r.id = u.rol_id', "u.username = 'arojas' AND r.nombre = 'Paciente'"), 1)
})
paso(/^puede iniciar sesión$/, async function () { this.cli = await entraComo(this, 'arojas', 'Paciente') })
paso(/^solo accede a las funciones del rol "Paciente"$/, async function () { assert.equal((await this.cli.get('/mis-citas')).estado, 200); for (const r of ['/usuarios', '/pacientes', '/agenda', '/citas']) assert.equal((await this.cli.get(r)).estado, 403, r) })
paso(/^un visitante intenta registrarse dejando vacío el campo "([^"]+)"$/, async function (c) { await registrar(this, { ...VISITANTE, [CAMPO[c]]: '' }) })
paso(/^no se crea la cuenta$/, async function () { assert.equal(await this.contar('users'), this.memo.cuentas) })
paso(/^que ya existe un paciente con el documento "([^"]+)"$/, async function (d) { await this.paciente('Otro Paciente', { documento_identidad: d }) })
paso(/^que ya existe una cuenta con el usuario "([^"]+)"$/, async function (u) { await this.usuario(u, 'Paciente') })
paso(/^un visitante intenta registrarse con (el documento|el usuario) "([^"]+)"$/, async function (q, v) { await registrar(this, { ...VISITANTE, [q === 'el documento' ? 'documento_identidad' : 'username']: v }) })
paso(/^el sistema no procesa el registro$/, async function () { this.rechazado(422); assert.ok(this.res.json.errors.captcha); assert.equal(await this.contar('users'), this.memo.cuentas) })
paso(/^le presenta un captcha nuevo$/, async function () { assert.equal((await this.cli.get('/captcha', { contexto: 'registro' })).estado, 200) })
paso(/^que un visitante falló el captcha del registro 5 veces seguidas$/, async function () { for (let i = 0; i < 5; i++) await registrar(this, VISITANTE, false) })
paso(/^intenta registrarse de nuevo$/, async function () { await registrar(this, VISITANTE) })
paso(/^el sistema lo bloquea temporalmente$/, async function () { assert.equal(this.res.estado, 429); assert.equal(await this.contar('users'), 0) })

const misDatos = async (mundo, cambios) => {
  const { data } = (await mundo.yo.get('/mis-datos')).json
  mundo.memo.previos = data
  mundo.res = await mundo.yo.put('/mis-datos', { nombres: data.nombres, apellidos: data.apellidos, correo: data.correo, telefono: data.telefono, ...cambios })
}
paso(/^cambia su teléfono a "([^"]+)" y guarda$/, async function (t) { await misDatos(this, { telefono: t }); this.aceptado() })
paso(/^sus datos se muestran con el teléfono "([^"]+)"$/, async function (t) { assert.equal((await this.yo.get('/mis-datos')).json.data.telefono, t) })
const invalido = t => { const m = t.match(/el campo "([^"]+)" vacío/); return m ? { [m[1]]: '' } : { correo: t.match(/el correo "([^"]+)"/)[1] } }
paso(/^intenta guardar sus datos con (.+)$/, async function (t) { await misDatos(this, invalido(t)) })
paso(/^sus datos anteriores se conservan$/, async function () { assert.deepEqual((await this.yo.get('/mis-datos')).json.data, this.memo.previos) })
paso(/^intenta abrir los datos del paciente "([^"]+)"$/, async function (n) { const p = await this.paciente(n); this.res = await this.yo.get(`/pacientes/${p.id}`) })

// === HU-005 Registro asistido ===
const ficha = (nombre, documento) => { const [nombres, ...a] = nombre.split(' '); return { nombres, apellidos: a.join(' '), documento_identidad: documento } }
paso(/^el personal registra al paciente "([^"]+)" con el documento "([^"]+)" y guarda$/, async function (n, d) { this.res = await this.yo.post('/pacientes', ficha(n, d)) })
paso(/^el paciente "([^"]+)" queda registrado$/, async function (n) { assert.equal(this.res.estado, 201); this.memo.id = this.res.json.data.id; assert.equal(await this.contar('pacientes', "nombres || ' ' || apellidos = $1", [n]), 1) })
paso(/^está disponible para reservarle citas$/, async function () {
  await this.horario('Luis Paz', 'lunes', '08:00', '12:00')
  const m = await this.medico('Luis Paz')
  assert.equal((await this.yo.post('/citas', { paciente_id: this.memo.id, medico_id: Number(m.id), fecha: '2027-03-22', hora_inicio: '09:00' })).estado, 201)
})
paso(/^el personal intenta registrar un paciente dejando vacío el campo "([^"]+)"$/, async function (c) { this.res = await this.yo.post('/pacientes', { ...ficha('Pedro Luna', '7654321'), [CAMPO[c]]: '' }) })
paso(/^no se registra el paciente$/, async function () { assert.equal(await this.contar('pacientes'), 0) })
paso(/^el personal intenta registrar otro paciente con el documento "([^"]+)"$/, async function (d) { this.res = await this.yo.post('/pacientes', ficha('Pedro Luna', d)) })
paso(/^existe un solo paciente con el documento "([^"]+)"$/, async function (d) { assert.equal(await this.contar('pacientes', 'documento_identidad = $1', [d]), 1) })
paso(/^que existen los pacientes "([^"]+)" con documento "([^"]+)" y "([^"]+)" con documento "([^"]+)"$/, async function (a, da, b, db) { await this.paciente(a, { documento_identidad: da }); await this.paciente(b, { documento_identidad: db }) })
paso(/^el personal busca por (?:nombre|documento) "([^"]+)"( durante la reserva asistida)?$/, async function (v) { this.res = await this.yo.get('/pacientes', { buscar: v }) })
const nombres = r => r.json.data.map(p => `${p.nombres} ${p.apellidos}`)
paso(/^el resultado incluye al paciente "([^"]+)"$/, function (n) { assert.ok(nombres(this.res).includes(n)) })
paso(/^el resultado no incluye a "([^"]+)"$/, function (n) { assert.ok(!nombres(this.res).includes(n)) })
paso(/^el sistema informa que no hay resultados$/, function () { assert.equal(this.res.json.total, 0) })
paso(/^ofrece registrar un paciente nuevo$/, async function () { assert.equal((await this.yo.post('/pacientes', ficha('Nuevo Paciente', '9999999'))).estado, 201) })
paso(/^que existe el paciente "([^"]+)"(?: con teléfono "([^"]+)")?$/, async function (n, t) { this.memo.p = await this.paciente(n, t ? { telefono: t } : {}) })
const editar = async (mundo, cambios) => {
  const ruta = `/pacientes/${mundo.memo.p.id}`
  const { data } = (await mundo.yo.get(ruta)).json
  mundo.memo.previos = data
  mundo.res = await mundo.yo.put(ruta, { nombres: data.nombres, apellidos: data.apellidos, documento_identidad: data.documento_identidad, correo: mundo.memo.p.usuario.email, telefono: data.telefono, ...cambios })
}
paso(/^el personal cambia su teléfono a "([^"]+)" y guarda$/, async function (t) { await editar(this, { telefono: t }); this.aceptado() })
paso(/^el paciente "([^"]+)" se muestra con el teléfono "([^"]+)"$/, async function (n, t) { assert.equal((await this.yo.get('/pacientes', { buscar: n.split(' ')[1] })).json.data[0].telefono, t) })
paso(/^el personal intenta guardar sus datos con (.+)$/, async function (t) { await editar(this, invalido(t)) })
paso(/^los datos anteriores de "([^"]+)" se conservan$/, async function () { assert.deepEqual((await this.yo.get(`/pacientes/${this.memo.p.id}`)).json.data, this.memo.previos) })
paso(/^que el paciente "([^"]+)" tiene una cita Atendida con información clínica$/, async function (n) { await this.crearCita({ paciente: n, fecha: '15/03/2027', estado: 'Atendida' }); this.memo.p = await this.paciente(n) })
paso(/^el personal consulta o edita a "([^"]+)", o lo selecciona en una reserva asistida$/, async function () {
  const { id } = this.memo.p
  const vistas = [await this.yo.get(`/pacientes/${id}`), await this.yo.get('/pacientes', { buscar: 'Luna' })]
  await editar(this, { telefono: '74444444' })
  this.memo.vistas = [...vistas, this.res]
})
paso(/^solo ve sus datos personales y de contacto$/, function () {
  const permitidos = ['id', 'nombres', 'apellidos', 'nombre_completo', 'documento_identidad', 'correo', 'telefono', 'estado', 'tiene_cuenta', 'username', 'creado', 'actualizado', 'cuenta_activa']
  for (const v of this.memo.vistas) {
    assert.equal(v.estado, 200)
    const extra = Object.keys([v.json.data].flat()[0]).filter(k => !permitidos.includes(k))
    assert.deepEqual(extra, [], 'Campos no previstos')
  }
})
paso(/^no ve información clínica$/, function () { this.memo.vistas.forEach(v => this.sinClinica(v)) })
