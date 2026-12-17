const { paso } = require('./comunes')
const { assert, entorno, Cliente, CLAVE } = require('../support/mundo')

const ROL_DE = { mgarcia: 'Personal administrativo' }
const GENERICO = 'Usuario o contraseña incorrectos.'

// === HU-001 Iniciar y cerrar sesión ===
paso(/^(?:que )?existen los roles "Administrador", "Personal administrativo", "Médico", "Contabilidad" y "Paciente"$/, async function () { assert.equal(await this.contar('roles'), 5) })
paso(/^existe el usuario interno activo "([^"]+)" con rol "([^"]+)" y contraseña "([^"]+)"$/, async function (u, rol, clave) { await this.usuario(u, rol, { clave }) })
paso(/^existe el paciente activo con usuario "jperez" y contraseña "([^"]+)"$/, async function () { await this.paciente('Juan Perez') })

paso(/^"([^"]+)" ingresa el usuario "([^"]+)" y la contraseña "([^"]+)"$/, async function (quien, username, password) {
  this.cli = new Cliente(this)
  this.memo.credenciales = { username, password }
  const u = await this.uno('SELECT r.nombre FROM users u JOIN roles r ON r.id = u.rol_id WHERE username = $1', [username])
  this.memo.rol = u?.nombre
  if (u?.nombre !== 'Paciente') this.res = await this.cli.entrar(username, password, false) // al paciente le falta el captcha
})
paso(/^responde (correctamente|incorrectamente) el captcha aritmético$/, async function (como) {
  const correcta = await this.cli.resolverCaptcha()
  this.res = await this.cli.post('/login', { ...this.memo.credenciales, tipo: 'paciente', captcha: como === 'correctamente' ? correcta : String(+correcta + 1) })
})
const sesionAbierta = async cli => (await cli.get('/me')).estado === 200
paso(/^se abre su sesión$/, async function () { this.aceptado(); assert.ok(await sesionAbierta(this.cli)) })
paso(/^accede al panel de "([^"]+)"$/, async function (rol) { assert.equal((await this.cli.get('/me')).json.user.rol, rol) })
paso(/^no se le solicita captcha$/, function () { this.aceptado(); assert.equal(this.memo.rol, 'Personal administrativo') })
paso(/^se intenta iniciar sesión con el usuario "([^"]+)" y la contraseña "([^"]+)"$/, async function (u, c) { this.cli = new Cliente(this); this.res = await this.cli.entrar(u, c, false) })
paso(/^se rechaza el acceso$/, function () { this.rechazado(422) })
paso(/^se muestra un mensaje genérico que no indica qué dato falló$/, function () { assert.deepEqual(this.res.errores, [GENERICO]) })
paso(/^no se abre ninguna sesión$/, async function () { assert.equal((await this.cli.get('/me')).estado, 401) })
const huella = async (mundo, username) => JSON.stringify(await mundo.sql('SELECT c.* FROM citas c JOIN users u ON u.id = c.user_id WHERE u.username = $1 ORDER BY c.id', [username]))
async function conRegistros (mundo, username) {
  const c = await mundo.crearCita({ paciente: 'Ana Rojas', fecha: '22/03/2027' })
  await mundo.sql('UPDATE citas SET user_id = (SELECT id FROM users WHERE username = $1) WHERE id = $2', [username, c.id])
  mundo.memo.huella = await huella(mundo, username)
}
async function cambiarEstado (mundo, username, estado) {
  const admin = await mundo.actor('el Administrador')
  const u = await mundo.uno('SELECT id FROM users WHERE username = $1', [username])
  mundo.res = await admin.patch(`/usuarios/${u.id}/estado`, { estado })
  mundo.aceptado()
}
paso(/^que el Administrador desactivó la cuenta "([^"]+)"$/, async function (u) { await conRegistros(this, u); await cambiarEstado(this, u, false) })
paso(/^los registros asociados a "([^"]+)" permanecen sin cambios$/, async function (u) { assert.equal(await huella(this, u), this.memo.huella); assert.notEqual(this.memo.huella, '[]') })
paso(/^se intenta iniciar sesión dejando vacío el campo "([^"]+)"$/, async function (campo) {
  this.cli = new Cliente(this)
  this.res = await this.cli.entrar(campo === 'contraseña' ? 'mgarcia' : '', campo === 'contraseña' ? '' : CLAVE, false)
})
paso(/^se muestra su menú$/, async function () { this.memo.menu = await this.menu(this.yo.rol) })
const MENU_PERSONAL = ['Registrar y buscar pacientes', 'Consultar disponibilidad', 'Reserva asistida', 'Buscar citas']
paso(/^solo aparecen las opciones permitidas para el rol "Personal administrativo"$/, function () { assert.deepEqual(this.memo.menu, MENU_PERSONAL) })
paso(/^el menú contiene la opción "([^"]+)"$/, function (o) { assert.ok(this.memo.menu.includes(o), this.memo.menu.join(', ')) })
paso(/^el menú no contiene la opción "([^"]+)"$/, function (o) { assert.ok(!this.memo.menu.includes(o)) })

paso(/^no se procesa el inicio de sesión$/, async function () { this.rechazado(422); assert.ok(this.res.json.errors.captcha); assert.equal((await this.cli.get('/me')).estado, 401) })
paso(/^se le presenta un captcha nuevo$/, async function () {
  assert.match((await this.cli.get('/captcha')).json.pregunta, /^¿Cuánto es \d (más|menos) \d\?$/)
})
async function fallarCaptcha (mundo) {
  mundo.cli ??= new Cliente(mundo)
  const ok = await mundo.cli.resolverCaptcha()
  mundo.res = await mundo.cli.post('/login', { username: 'jperez', password: CLAVE, tipo: 'paciente', captcha: String(+ok + 1) })
}
paso(/^que "jperez" respondió incorrectamente el captcha 4 veces seguidas$/, async function () { for (let i = 0; i < 4; i++) { await fallarCaptcha(this); this.rechazado(422) } })
paso(/^lo responde incorrectamente por quinta vez$/, async function () { await fallarCaptcha(this) })
paso(/^el sistema bloquea temporalmente su inicio de sesión$/, async function () {
  assert.equal(this.res.estado, 429)
  assert.equal((await this.cli.entrar('jperez', CLAVE, true)).estado, 429, 'Ni con el captcha correcto debe entrar mientras dura el bloqueo')
})
paso(/^le informa que debe esperar(?: antes de reintentar)?$/, function () { assert.match(this.res.mensaje, /Espere \d+ minuto/) })

paso(/^que "([^"]+)" tiene una sesión iniciada$/, async function (u) { await this.sesion(`"${u}"`) })
paso(/^selecciona cerrar sesión$/, async function () { assert.equal((await this.yo.post('/logout')).estado, 204) })
paso(/^intenta abrir una página protegida$/, async function () { this.res = await this.yo.get('/pacientes') })
// La API responde 401 y el frontend lleva al login; el salto en pantalla lo prueba tests/e2e.
paso(/^(?:es dirigido|la dirige) a la pantalla de inicio de sesión$/, function () { assert.equal(this.res.estado, 401) })

paso(/^que (un usuario al cambiar su contraseña|el Administrador al crear un usuario|un visitante al registrarse como paciente|un usuario al restablecer su contraseña) guarda la contraseña "([^"]+)"$/, async function (origen, clave) {
  const admin = await this.actor('el Administrador')
  const datos = { nombres: 'Eva', apellidos: 'Prueba', email: 'eprueba@medicita.bo', username: 'eprueba', password: clave }
  const rol = (await admin.get('/roles')).json.data.find(r => r.nombre === 'Contabilidad').id
  if (origen.startsWith('el Administrador')) {
    this.res = await admin.post('/usuarios', { ...datos, rol_id: rol })
  } else if (origen.includes('visitante')) {
    const cli = new Cliente(this)
    this.res = await cli.post('/registro', { ...datos, email: undefined, correo: datos.email, documento_identidad: '5551234', captcha: await cli.resolverCaptcha('registro') })
  } else {
    // Parte de otra contraseña, para comprobar que la nueva es la que se guarda.
    const u = await this.usuario('eprueba', 'Contabilidad', { clave: 'ClaveAnterior#1', nombres: 'Eva', apellidos: 'Prueba' })
    if (origen.includes('restablecer')) {
      const enlace = await pedirEnlace(this, u.email)
      this.res = await new Cliente(this).post('/password/restablecer', { ...enlace, password: clave, password_confirmation: clave })
    } else {
      this.res = await admin.put(`/usuarios/${u.id}`, { ...datos, rol_id: rol })
    }
  }
  this.aceptado()
})
paso(/^se inspecciona la columna "password" de la tabla "users"$/, async function () { this.memo.password = (await this.uno("SELECT password FROM users WHERE username = 'eprueba'")).password })
paso(/^el valor almacenado es un hash$/, function () { assert.match(this.memo.password, /^\$2y\$\d{2}\$.{53}$/) })
paso(/^el valor almacenado es distinto de "([^"]+)"$/, function (c) { assert.ok(!this.memo.password.includes(c)) })

// === HU-002 Acceso por rol ===
paso(/^que existe un usuario activo para cada rol: .*$/, async function () { for (const { nombre } of await this.sql('SELECT nombre FROM roles')) await this.usuarioDeRol(nombre) })

const RANGO = { desde: '2027-03-01', hasta: '2027-03-31' }
async function abrir (mundo, cli, funcion) {
  const cita = await mundo.crearCita({ paciente: 'Pedro Luna', fecha: '22/03/2027', hora: '10:00' })
  const clinico = { diagnostico: 'X' }
  const llamadas = {
    'Gestión de usuarios': () => cli.get('/usuarios'),
    'Gestión de centros médicos': () => cli.get('/centros'),
    'Gestión de especialidades': () => cli.get('/especialidades'),
    'Gestión de médicos': () => cli.get('/medicos'),
    'Gestión de horarios': () => cli.get('/horarios', { medico_id: cita.medico_id }),
    'Registrar y buscar pacientes': () => cli.get('/pacientes'),
    'Consultar disponibilidad': () => cli.get('/disponibilidad/franjas', { medico_id: cita.medico_id, fecha: '2027-03-22' }),
    'Reserva asistida': () => cli.post('/citas', { paciente_id: cita.paciente_id, medico_id: cita.medico_id, fecha: '2027-03-29', hora_inicio: '09:00' }),
    'Cancelar cita': () => cli.post(`/citas/${cita.id}/cancelar`),
    'Reprogramar cita': () => cli.post(`/citas/${cita.id}/reprogramar`, { fecha: '2027-03-29', hora_inicio: '09:00' }),
    'Mis citas': () => cli.get('/mis-citas'),
    'Buscar citas': () => cli.get('/citas'),
    'Agenda del médico': () => cli.get('/agenda'),
    'Registrar atención médica': () => cli.post(`/agenda/citas/${cita.id}/atencion`, clinico),
    'Marcar inasistencia': () => cli.post(`/agenda/citas/${cita.id}/inasistencia`),
    'Historial de citas': () => cli.get(`/historial/pacientes/${cita.paciente_id}`),
    'Reporte de citas': () => cli.get('/reportes/citas', RANGO),
    'Reporte de pacientes atendidos': () => cli.get('/reportes/atendidos', { periodo: 'mes', fecha: '2027-03-01' }),
    'Exportar reportes': () => cli.get('/reportes/citas/exportar', { ...RANGO, formato: 'pdf' })
  }
  mundo.memo.citasAntes = 1
  mundo.res = await llamadas[funcion]()
}
paso(/^(?:intenta abrir|abre directamente la dirección de) la función "([^"]+)"$/, async function (f) {
  await abrir(this, this.yo, f)
  assert.ok(!(await this.menu(this.yo.rol)).includes(f), 'El menú tampoco debe ofrecerla')
  this.memo.prohibido422 = f === 'Reserva asistida' && this.yo.rol === 'Paciente' && !!this.res.json.errors?.paciente_id
})
paso(/^no se muestra ningún dato de esa función$/, async function () {
  assert.equal(this.res.json.data, undefined)
  assert.equal(await this.contar('citas'), 1)
})
paso(/^el sistema deniega el acceso igual que si hubiera usado el menú$/, function () { this.rechazado(403); assert.equal(this.res.mensaje, 'No tiene permiso para acceder a esta función.') })
paso(/^que una persona no ha iniciado sesión$/, function () { this.yo = new Cliente(this) })
paso(/^intenta abrir la función protegida "([^"]+)"$/, async function (f) { await abrir(this, this.yo, f) })
paso(/^el sistema no muestra la función$/, function () { assert.equal(this.res.estado, 401); assert.equal(this.res.json.data, undefined) })

paso(/^que la cita de "([^"]+)" fue atendida por el médico "([^"]+)" con el diagnóstico "([^"]+)"$/, async function (paciente, medico, diagnostico) {
  this.cita = await this.crearCita({ paciente, medico, fecha: '15/03/2027', estado: 'Atendida', diagnostico })
  this.memo.diagnostico = diagnostico
})
paso(/^intenta ver la información clínica de esa cita$/, async function () { this.res = await this.yo.get(`/agenda/citas/${this.cita.id}/atencion`) })
paso(/^no se muestra el diagnóstico, la receta, las indicaciones, los exámenes ni el indicador de próxima visita$/, function () { this.sinClinica(); assert.ok(!this.res.texto.includes(this.memo.diagnostico)) })
paso(/^abre el detalle de una cita Atendida$/, async function () { await this.crearCita({ paciente: 'Ana Rojas', fecha: '15/03/2027', estado: 'Atendida' }); this.res = await this.yo.get('/citas', { estado: 'atendida' }) })
paso(/^ve los datos no clínicos de la cita$/, function () { const [c] = this.res.json.data; for (const k of ['paciente', 'fecha', 'medico', 'centro_medico', 'estado']) assert.ok(c[k], k) })
paso(/^no ve (?:su|la) información clínica$/, function () { this.sinClinica() })
paso(/^que existen citas de los pacientes "Ana Rojas" y "Pedro Luna"$/, async function () { await this.crearCita({ paciente: 'Ana Rojas', fecha: '22/03/2027' }); await this.crearCita({ paciente: 'Pedro Luna', fecha: '22/03/2027', hora: '10:00' }) })
paso(/^una cita de "([^"]+)" fue Atendida con información clínica$/, async function (p) { await this.crearCita({ paciente: p, fecha: '15/03/2027', estado: 'Atendida' }) })
paso(/^"([^"]+)" consulta sus citas$/, async function (p) { await this.sesion(`la paciente "${p}"`); this.res = await this.yo.get('/mis-citas') })
paso(/^solo ve citas de "([^"]+)"$/, async function (nombre) {
  const p = await this.paciente(nombre)
  const propias = (await this.sql('SELECT id FROM citas WHERE paciente_id = $1', [p.id])).map(c => Number(c.id)).sort()
  assert.deepEqual(this.res.json.data.map(c => c.id).sort(), propias)
})
paso(/^ve fecha, centro, médico, especialidad y estado$/, function () { for (const c of this.res.json.data) for (const k of ['fecha', 'centro_medico', 'medico', 'especialidad', 'estado_texto']) assert.ok(c[k], k) })
paso(/^que existen citas Atendidas con información clínica$/, async function () { await this.crearCita({ paciente: 'Ana Rojas', fecha: '15/03/2027', estado: 'Atendida' }) })
paso(/^genera un reporte de citas$/, async function () { this.res = await this.yo.get('/reportes/citas', RANGO) })
paso(/^el resultado contiene solo cifras y listados sin información clínica$/, function () { assert.equal(this.res.json.total, 1); assert.ok(this.res.json.resumen.length); this.sinClinica() })

// === HU-003 Gestionar usuarios ===
const idRol = async (m, nombre) => Number((await m.uno('SELECT id FROM roles WHERE nombre = $1', [nombre])).id)
const nuevoUsuario = async (m, cambios = {}) => ({ nombres: 'María', apellidos: 'García', email: 'mgarcia@medicita.bo', telefono: '70000001', username: 'mgarcia', password: CLAVE, rol_id: await idRol(m, 'Contabilidad'), ...cambios })
paso(/^el Administrador crea un usuario con estos datos:$/, async function (tabla) {
  const d = tabla.rowsHash()
  this.res = await this.yo.post('/usuarios', { nombres: d.nombres, apellidos: d.apellidos, email: d.correo, telefono: d['teléfono'], username: d.usuario, password: d['contraseña'], rol_id: await idRol(this, d.rol) })
})
paso(/^el usuario "([^"]+)" queda creado y activo con el rol "([^"]+)"$/, async function (u, rol) {
  assert.equal(this.res.estado, 201)
  const f = await this.uno('SELECT u.estado, r.nombre FROM users u JOIN roles r ON r.id = u.rol_id WHERE username = $1', [u])
  assert.deepEqual({ ...f }, { estado: true, nombre: rol })
})
async function entraComo (mundo, username, rol, clave = CLAVE) {
  const cli = new Cliente(mundo)
  const r = await cli.entrar(username, clave, rol === 'Paciente')
  assert.equal(r.estado, 200, r.texto)
  if (rol) assert.equal((await cli.get('/me')).json.user.rol, rol)
  return cli
}
paso(/^"([^"]+)" puede iniciar sesión con acceso a las funciones de "Contabilidad"$/, async function (u) { const cli = await entraComo(this, u, 'Contabilidad'); assert.equal((await cli.get('/reportes/citas', RANGO)).estado, 200) })
paso(/^el Administrador intenta crear un usuario dejando vacío el campo "([^"]+)"$/, async function (campo) {
  const k = { nombres: 'nombres', apellidos: 'apellidos', correo: 'email', usuario: 'username', 'contraseña': 'password', rol: 'rol_id' }[campo]
  this.memo.usuarios = await this.contar('users')
  this.res = await this.yo.post('/usuarios', await nuevoUsuario(this, { [k]: '' }))
})
paso(/^no se crea el usuario$/, async function () { assert.equal(await this.contar('users'), this.memo.usuarios) })
paso(/^que ya existe un usuario con el nombre de usuario "([^"]+)"$/, async function (u) { await this.usuario(u, 'Contabilidad') })
paso(/^el Administrador intenta crear otro usuario con el nombre de usuario "([^"]+)"$/, async function (u) { this.res = await this.yo.post('/usuarios', await nuevoUsuario(this, { username: u, email: 'otro@medicita.bo' })) })
paso(/^existe un solo usuario "([^"]+)"$/, async function (u) { assert.equal(await this.contar('users', 'lower(username) = $1', [u]), 1) })
paso(/^que existe el usuario "([^"]+)" con teléfono "([^"]+)"$/, async function (u, t) { const x = await this.usuario(u, 'Contabilidad', { telefono: t }); this.editar = { tipo: 'usuario', ruta: `/usuarios/${x.id}`, datos: await nuevoUsuario(this, { password: '' }) } })
paso(/^que existe el usuario (activo|desactivado) "([^"]+)" con rol "([^"]+)"$/, async function (e, u, rol) { const x = await this.usuario(u, rol, { estado: e === 'activo' }); this.objeto = { ruta: `/usuarios/${x.id}` }; await conRegistros(this, u) })
paso(/^el Administrador le asigna el rol "([^"]+)" y guarda$/, async function (rol) { this.res = await this.yo.put(this.objeto.ruta, await nuevoUsuario(this, { password: '', rol_id: await idRol(this, rol) })); this.aceptado() })
paso(/^"([^"]+)" inicia sesión nuevamente$/, async function (u) { this.cli = await entraComo(this, u) })
paso(/^"([^"]+)" solo tiene las funciones del rol "Contabilidad"$/, async function (u) { assert.equal((await this.cli.get('/reportes/citas', RANGO)).estado, 200); assert.equal((await this.cli.get('/pacientes')).estado, 403) })
paso(/^el listado de usuarios muestra a "([^"]+)" con teléfono "([^"]+)"$/, async function (u, t) { assert.equal((await this.yo.get('/usuarios', { buscar: u })).json.data[0].telefono, t) })
paso(/^que existe el usuario activo "([^"]+)" con registros asociados$/, async function (u) { const x = await this.usuario(u, 'Personal administrativo'); this.objeto = { ruta: `/usuarios/${x.id}` }; await conRegistros(this, u) })
paso(/^"([^"]+)" no puede iniciar sesión$/, async function (u) { assert.equal((await new Cliente(this).entrar(u, CLAVE, false)).estado, 422) })
paso(/^sus registros asociados se conservan sin cambios$/, async function () { assert.equal(await huella(this, 'mgarcia'), this.memo.huella) })
paso(/^"([^"]+)" puede iniciar sesión con el rol "([^"]+)"$/, async function (u, rol) { await entraComo(this, u, rol) })
paso(/^conserva su historial$/, async function () { assert.equal(await huella(this, 'mgarcia'), this.memo.huella) })
// Compartido por usuarios, centros, especialidades y médicos (BR-008).
paso(/^el Administrador lo (activa|desactiva)$/, async function (a) { this.res = await this.yo.patch(`${this.objeto.ruta}/estado`, { estado: a === 'activa' }); this.aceptado() })
// Compartido por usuarios y médicos.
paso(/^el Administrador cambia su teléfono a "([^"]+)" y guarda$/, async function (t) { this.res = await this.yo.put(this.editar.ruta, { ...this.editar.datos, telefono: t }); this.aceptado() })

// === HU-024 Restablecer contraseña ===
const SOLICITUD = 'Si el correo está registrado, recibirá un enlace para restablecer su contraseña. Revise su bandeja de entrada.'
const INVALIDO = 'El enlace no es válido o ya venció. Solicite uno nuevo.'
function leerEnlace (correo) {
  const url = new URL(correo.texto.match(/http:\/\/localhost:9005\/restablecer-contrasena\?[^\s"<\])]+/)[0].replaceAll('&amp;', '&'))
  return { token: url.searchParams.get('token'), email: url.searchParams.get('email') }
}
async function pedirEnlace (mundo, email) {
  const antes = entorno.correos.length
  mundo.res = await new Cliente(mundo).post('/password/solicitar', { email })
  mundo.aceptado()
  assert.equal(entorno.correos.length, antes + 1, 'No llegó el correo')
  return leerEnlace(entorno.correos.at(-1))
}
async function usar (mundo, enlace, clave = 'ClaveNueva#2027', confirmacion = clave) {
  mundo.res = await new Cliente(mundo).post('/password/restablecer', { ...enlace, password: clave, password_confirmation: confirmacion })
}
const CORREO = 'mgarcia@medicita.bo'
const avanzar = (mundo, min) => { mundo.ahora = new Date(new Date(mundo.ahora.replace(' ', 'T') + 'Z').getTime() + min * 60000).toISOString().slice(0, 19).replace('T', ' ') }
paso(/^que existe el usuario activo "([^"]+)" con correo "([^"]+)" y contraseña "([^"]+)"$/, async function (u, email, clave) { await this.usuario(u, ROL_DE[u], { email, clave }) })
paso(/^el servicio de correo saliente está disponible$/, async function () { await entorno.iniciarCorreo() })
paso(/^que el servicio de correo saliente no está disponible$/, async function () { await entorno.detenerCorreo() })
paso(/^se solicita restablecer la contraseña con el correo "([^"]+)"$/, async function (email) { this.res = await new Cliente(this).post('/password/solicitar', { email }) })
paso(/^se envía un enlace de restablecimiento a "([^"]+)"$/, function (email) { assert.deepEqual(entorno.correos.map(c => c.para), [[email]]); assert.ok(leerEnlace(entorno.correos[0]).token) })
paso(/^el enlace no contiene la contraseña$/, function () { assert.ok(!entorno.correos[0].texto.includes(CLAVE)); assert.ok(!entorno.correos[0].texto.includes(encodeURIComponent(CLAVE))) })
paso(/^que no existe ninguna cuenta con ese correo$/, async function () { assert.equal(await this.contar('users', "email = 'nadie@medicita.bo'"), 0) })
paso(/^que el usuario "([^"]+)" está desactivado$/, async function (u) { await this.sql('UPDATE users SET estado = false WHERE username = $1', [u]) })
paso(/^se muestra el mismo mensaje genérico que para un correo registrado$/, function () { assert.equal(this.res.estado, 200); assert.equal(this.res.json.message, SOLICITUD) })
paso(/^no se envía ningún enlace$/, function () { assert.equal(entorno.correos.length, 0) })
paso(/^que existe un usuario activo con rol "([^"]+)" y correo registrado$/, async function (rol) { this.memo.u = await this.usuarioDeRol(rol); this.memo.rol = rol })
paso(/^solicita restablecer su contraseña y define una nueva con el enlace recibido$/, async function () { await usar(this, await pedirEnlace(this, this.memo.u.email)); this.aceptado() })
paso(/^puede iniciar sesión con la nueva contraseña$/, async function () { await entraComo(this, this.memo.u.username, this.memo.rol, 'ClaveNueva#2027') })
paso(/^el sistema informa que no pudo procesar la solicitud y que se reintente más tarde$/, function () { assert.equal(this.res.estado, 503); assert.match(this.res.mensaje, /No se pudo procesar la solicitud\. Intente nuevamente más tarde/) })
paso(/^la contraseña de "([^"]+)" no cambia$/, async function (u) { await entraComo(this, u) })
paso(/^que "([^"]+)" (?:recibió un enlace de restablecimiento válido|abrió un enlace válido)$/, async function () { this.memo.enlace = await pedirEnlace(this, CORREO) })
paso(/^que a "([^"]+)" se le envió un enlace de restablecimiento$/, async function () { this.memo.enlace = await pedirEnlace(this, CORREO) })
paso(/^define la nueva contraseña "([^"]+)" con su confirmación y guarda$/, async function (c) { await usar(this, this.memo.enlace, c); this.aceptado() })
paso(/^puede iniciar sesión con "([^"]+)"$/, async function (c) { this.cli = await entraComo(this, 'mgarcia', null, c) })
paso(/^no puede iniciar sesión con "([^"]+)"$/, async function (c) { assert.equal((await new Cliente(this).entrar('mgarcia', c, false)).estado, 422) })
paso(/^conserva el mismo rol y los mismos permisos$/, async function () { assert.equal((await this.cli.get('/me')).json.user.rol, ROL_DE.mgarcia); assert.equal((await this.cli.get('/pacientes')).estado, 200) })
paso(/^que "([^"]+)" ya usó su enlace para cambiar la contraseña$/, async function () { this.memo.enlace = await pedirEnlace(this, CORREO); await usar(this, this.memo.enlace); this.aceptado() })
paso(/^intenta usar el mismo enlace de nuevo$/, async function () { await usar(this, this.memo.enlace, 'Tercera#2027') })
paso(/^abre el enlace (\d+) minutos después del envío$/, async function (min) { avanzar(this, Number(min)); await usar(this, this.memo.enlace) })
paso(/^el enlace es "(aceptado|rechazado con aviso de solicitar uno nuevo)"$/, function (r) { if (r === 'aceptado') return this.aceptado(); this.rechazado(422); assert.equal(this.res.json.message, INVALIDO) })
paso(/^que "([^"]+)" solicitó dos enlaces seguidos$/, async function () { this.memo.primero = await pedirEnlace(this, CORREO); avanzar(this, 2); this.memo.segundo = await pedirEnlace(this, CORREO) })
paso(/^intenta usar el primer enlace$/, async function () { await usar(this, this.memo.primero) })
paso(/^solo el segundo enlace es válido$/, async function () { await usar(this, this.memo.segundo); this.aceptado() })
paso(/^ingresa "([^"]+)" como nueva contraseña y "([^"]+)" como confirmación$/, async function (a, b) { await usar(this, this.memo.enlace, a, b) })
paso(/^la contraseña actual sigue siendo "([^"]+)"$/, async function (c) { await entraComo(this, 'mgarcia', null, c) })
paso(/^el enlace sigue siendo válido$/, async function () { await usar(this, this.memo.enlace); this.aceptado() })

module.exports = { entraComo }
