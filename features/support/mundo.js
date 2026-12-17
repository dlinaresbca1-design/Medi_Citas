const assert = require('node:assert/strict')
const path = require('node:path')
const { setWorldConstructor, World, BeforeAll, AfterAll, Before, setDefaultTimeout } = require('@cucumber/cucumber')
const bcrypt = require('bcryptjs')
const entorno = require('./entorno')
const { Cliente } = require('./cliente')

setDefaultTimeout(60_000)

const CLAVE = 'ClavePrueba#2027' // contraseña de ejemplo de los .feature; solo existe en la base de pruebas
const hashes = new Map()
const hash = clave => {
  // PHP identifica bcrypt con $2y$; bcryptjs lo escribe como $2b$ (mismo algoritmo).
  if (!hashes.has(clave)) hashes.set(clave, bcrypt.hashSync(clave, 4).replace(/^\$2[ab]\$/, '$2y$'))
  return hashes.get(clave)
}

const ESTADOS = { Confirmada: 'confirmada', Atendida: 'atendida', Cancelada: 'cancelada', 'No asistió': 'no_asistio', Reprogramada: 'reprogramada' }
const DIAS = { lunes: 1, martes: 2, 'miércoles': 3, jueves: 4, viernes: 5, 'sábado': 6, domingo: 7 }
const PACIENTES = { 'Ana Rojas': '1234567', 'Pedro Luna': '7654321' }
const MEDICOS = { 'Luis Paz': ['Pediatría', 'Centro Sur'], 'Raúl Soto': ['Cardiología', 'Centro Norte'], 'Sara Vela': ['Dermatología', 'Centro Norte'] }
const CLINICOS = ['diagnostico', 'receta', 'indicaciones', 'examenes_solicitados', 'requiere_proxima_visita']
// Textos clínicos que siembran los pasos: si aparecen en una respuesta, hay fuga.
const TEXTOS_CLINICOS = ['RECETA-PRUEBA', 'INDICACION-PRUEBA', 'EXAMEN-PRUEBA']

const iso = f => { const [d, m, a] = f.split('/'); return `${a}-${m}-${d}` }
const dmy = f => f.split('-').reverse().join('/')
const sumar = (hora, min) => { const [h, m] = hora.split(':').map(Number); const t = h * 60 + m + min; return `${String(Math.floor(t / 60)).padStart(2, '0')}:${String(t % 60).padStart(2, '0')}` }
const diaSemana = f => new Date(f + 'T12:00:00Z').getUTCDay() || 7
const sinTildes = t => t.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase()
const usuarioDe = nombre => { const [n, ...a] = sinTildes(nombre).split(' '); return n[0] + a.join('') }

class Mundo extends World {
  constructor (opciones) {
    super(opciones)
    this.ahora = '2027-03-16 08:00:00' // martes; los escenarios con hora fija la cambian
    this.clientes = new Map()
    this.res = null
    this.cita = null // cita de la que habla el escenario
    this.memo = {}
  }

  async sql (q, p) { return (await entorno.pool.query(q, p)).rows }
  async uno (q, p) { return (await this.sql(q, p))[0] }
  reloj (texto) { const [f, h] = texto.split(' '); this.ahora = `${iso(f)} ${h}:00` }

  async insertar (tabla, datos) {
    const claves = Object.keys(datos)
    return this.uno(`INSERT INTO ${tabla} (${claves.join(',')}, created_at, updated_at)
      VALUES (${claves.map((_, i) => `$${i + 1}`).join(',')}, '${this.ahora}', '${this.ahora}') RETURNING *`, Object.values(datos))
  }

  // --- Datos de prueba ------------------------------------------------------
  async usuario (username, rol, extra = {}) {
    const previo = await this.uno('SELECT * FROM users WHERE username = $1', [username])
    if (previo) return previo
    const { clave = CLAVE, ...resto } = extra
    const { id } = await this.uno('SELECT id FROM roles WHERE nombre = $1', [rol])
    return this.insertar('users', { rol_id: id, nombres: 'Usuario', apellidos: username, email: `${username}@medicita.bo`, username, password: hash(clave), estado: true, ...resto })
  }

  async usuarioDeRol (rol) {
    if (rol === 'Paciente') return (await this.paciente('Ana Rojas')).usuario
    if (rol === 'Médico') return (await this.medico('Luis Paz')).usuario
    return this.usuario({ Administrador: 'admin', 'Personal administrativo': 'personal', Contabilidad: 'conta' }[rol], rol)
  }

  async paciente (nombre, extra = {}) {
    const [nombres, ...ap] = nombre.split(' ')
    const apellidos = ap.join(' ')
    const { sinCuenta, ...datos } = extra
    let p = await this.uno('SELECT * FROM pacientes WHERE nombres = $1 AND apellidos = $2', [nombres, apellidos])
    if (!p) {
      const username = usuarioDe(nombre)
      const u = sinCuenta ? null : await this.usuario(username, 'Paciente', { nombres, apellidos })
      p = await this.insertar('pacientes', {
        user_id: u?.id ?? null, documento_identidad: PACIENTES[nombre] ?? String(8000000 + [...nombre].reduce((s, c) => (s * 31 + c.codePointAt(0)) % 999999, 7)),
        nombres, apellidos, correo: `${username}@correo.bo`, telefono: '70000000', ...datos
      })
    }
    p.usuario = p.user_id ? await this.uno('SELECT * FROM users WHERE id = $1', [p.user_id]) : null
    return p
  }

  async catalogo (tabla, nombre) {
    return (await this.uno(`SELECT * FROM ${tabla} WHERE nombre = $1`, [nombre])) ?? this.insertar(tabla, { nombre, estado: true })
  }

  async medico (nombre, { especialidad, centro } = {}) {
    const [nombres, ...ap] = nombre.split(' ')
    const [espDef, cenDef] = MEDICOS[nombre] ?? ['Pediatría', 'Centro Sur']
    const usuario = await this.usuario(usuarioDe(nombre), 'Médico', { nombres, apellidos: ap.join(' ') })
    let m = await this.uno('SELECT * FROM medicos WHERE user_id = $1', [usuario.id])
    if (!m) {
      m = await this.insertar('medicos', {
        user_id: usuario.id, estado: true,
        especialidad_id: (await this.catalogo('especialidades', especialidad ?? espDef)).id,
        centro_medico_id: (await this.catalogo('centros_medicos', centro ?? cenDef)).id
      })
    }
    return { ...m, usuario }
  }

  async horario (nombreMedico, dia, inicio, fin, duracion = 30) {
    const m = await this.medico(nombreMedico)
    return this.insertar('horarios_atencion', { medico_id: m.id, dia_semana: DIAS[dia] ?? dia, hora_inicio: inicio, hora_fin: fin, duracion_franja_minutos: duracion, estado: true })
  }

  async crearCita ({ paciente, medico = 'Luis Paz', fecha, hora = '09:00', estado = 'Confirmada', motivo = 'Control', diagnostico, centro, especialidad }) {
    const f = fecha.includes('/') ? iso(fecha) : fecha
    const p = await this.paciente(paciente)
    const m = await this.medico(medico, { centro, especialidad })
    const fin = sumar(hora, 30)
    let h = await this.uno('SELECT * FROM horarios_atencion WHERE medico_id = $1 AND dia_semana = $2 AND hora_inicio <= $3 AND hora_fin >= $4', [m.id, diaSemana(f), hora, fin])
    h ??= hora < '13:00' ? await this.horario(medico, diaSemana(f), '08:00', '12:00') : await this.horario(medico, diaSemana(f), '14:00', '18:00')
    const c = await this.insertar('citas', {
      paciente_id: p.id, medico_id: m.id, especialidad_id: m.especialidad_id, centro_medico_id: m.centro_medico_id, horario_atencion_id: h.id,
      fecha: f, hora_inicio: hora, hora_fin: fin, motivo, estado: ESTADOS[estado] ?? estado, user_id: p.user_id ?? m.user_id
    })
    if (diagnostico || estado === 'Atendida') await this.atencion(c.id, m.user_id, diagnostico || 'Diagnóstico de prueba')
    return c
  }

  /** Siguiente franja libre del día, para tablas que no indican la hora. */
  horaLibre (fecha) {
    this.memo.horas ??= {}
    const n = this.memo.horas[fecha] = (this.memo.horas[fecha] ?? -1) + 1
    return sumar('08:00', n * 30)
  }

  atencion (citaId, userId, diagnostico) {
    return this.insertar('atenciones', {
      cita_id: citaId, diagnostico, receta: 'RECETA-PRUEBA', indicaciones: 'INDICACION-PRUEBA',
      examenes_solicitados: 'EXAMEN-PRUEBA', requiere_proxima_visita: true, user_id: userId
    })
  }

  async buscarCita (paciente, fecha, hora) {
    const p = await this.paciente(paciente)
    const c = await this.uno(`SELECT * FROM citas WHERE paciente_id = $1 AND fecha = $2 ${hora ? 'AND hora_inicio = $3' : ''} ORDER BY id LIMIT 1`, hora ? [p.id, iso(fecha), hora] : [p.id, iso(fecha)])
    assert.ok(c, `No existe la cita de ${paciente} del ${fecha} ${hora ?? ''}`)
    return c
  }

  async estadoDe (id) { return (await this.uno('SELECT estado FROM citas WHERE id = $1', [id])).estado }
  async contar (tabla, donde = 'true', p) { return Number((await this.uno(`SELECT count(*) n FROM ${tabla} WHERE ${donde}`, p)).n) }

  // --- Sesiones -------------------------------------------------------------
  async clienteDe (usuario, clave = CLAVE) {
    if (!this.clientes.has(usuario.username)) {
      const c = new Cliente(this)
      const { nombre: rol } = await this.uno('SELECT nombre FROM roles WHERE id = $1', [usuario.rol_id])
      const r = await c.entrar(usuario.username, clave, rol === 'Paciente')
      assert.equal(r.estado, 200, `No se pudo iniciar sesión como ${usuario.username}: ${r.texto}`)
      Object.assign(c, { usuario, rol })
      this.clientes.set(usuario.username, c)
    }
    return this.clientes.get(usuario.username)
  }

  /** Convierte 'la paciente "Ana Rojas"', 'el usuario con rol "X"', 'el Administrador'... en su sesión. */
  async actor (texto) {
    let m
    if ((m = texto.match(/rol "([^"]+)"/))) return this.clienteDe(await this.usuarioDeRol(m[1]))
    if ((m = texto.match(/m[ée]dic[oa] "([^"]+)"/))) return this.clienteDe((await this.medico(m[1])).usuario)
    if ((m = texto.match(/paciente "([^"]+)"/))) return this.clienteDe((await this.paciente(m[1])).usuario)
    if (/Administrador/.test(texto)) return this.clienteDe(await this.usuarioDeRol('Administrador'))
    if (/[Pp]ersonal/.test(texto)) return this.clienteDe(await this.usuarioDeRol('Personal administrativo'))
    if ((m = texto.match(/^"([^"]+)"$/))) {
      if (m[1].includes(' ')) return this.clienteDe((await (MEDICOS[m[1]] ? this.medico(m[1]) : this.paciente(m[1]))).usuario)
      return this.clienteDe(await this.uno('SELECT * FROM users WHERE username = $1', [m[1]]))
    }
    throw new Error(`Actor desconocido: ${texto}`)
  }

  async sesion (texto) { this.yo = await this.actor(texto); return this.yo }

  // --- Comprobaciones -------------------------------------------------------
  rechazado (...estados) {
    const validos = estados.length ? estados : [422, 403, 404, 409]
    assert.ok(validos.includes(this.res.estado), `Se esperaba ${validos.join('/')} y llegó ${this.res.estado}: ${this.res.texto.slice(0, 400)}`)
  }

  aceptado () { assert.ok(this.res.estado >= 200 && this.res.estado < 300, `Se esperaba éxito y llegó ${this.res.estado}: ${this.res.texto.slice(0, 400)}`) }

  sinClinica (respuesta = this.res) {
    const claves = []
    JSON.stringify(respuesta.json ?? {}, (k, v) => { if (k) claves.push(k); return v })
    for (const c of CLINICOS) assert.ok(!claves.includes(c), `La respuesta contiene el campo clínico "${c}"`)
    for (const t of TEXTOS_CLINICOS) assert.ok(!respuesta.texto.includes(t), `La respuesta contiene información clínica (${t})`)
  }

  async menu (rol) {
    const { funcionesDe } = await import(path.resolve(__dirname, '../../src/frontend/src/config/funciones.js'))
    return funcionesDe(rol).map(f => f.label)
  }
}

setWorldConstructor(Mundo)
BeforeAll(entorno.iniciar)
Before(entorno.limpiar)
AfterAll(entorno.detener)

module.exports = { assert, entorno, Cliente, CLAVE, ESTADOS, DIAS, hash, iso, dmy, sumar, sinTildes, usuarioDe }
