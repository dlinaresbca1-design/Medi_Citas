/*
 * Entorno de los escenarios BDD: levanta la API real de Laravel sobre
 * PostgreSQL y un servidor SMTP local que captura los correos.
 *
 * Variables (con sus valores por defecto): BDD_DB_HOST=127.0.0.1,
 * BDD_DB_PORT=5432, BDD_DB_DATABASE=medicitas_bdd, BDD_DB_USERNAME=medicitas,
 * BDD_DB_PASSWORD (sin valor por defecto), BDD_PUERTO=8099.
 */
const { spawn, execFile } = require('node:child_process')
const { promisify } = require('node:util')
const path = require('node:path')
const { randomBytes } = require('node:crypto')
const { Pool } = require('pg')
const { SMTPServer } = require('smtp-server')
const { simpleParser } = require('mailparser')

const RAIZ = path.resolve(__dirname, '../..')
const PHP = process.env.PHP_BIN || 'php'
const PUERTO = Number(process.env.BDD_PUERTO || 8099)
const PUERTO_SMTP = PUERTO + 1
const URL_API = `http://127.0.0.1:${PUERTO}`

const bd = {
  host: process.env.BDD_DB_HOST || '127.0.0.1',
  port: Number(process.env.BDD_DB_PORT || 5432),
  database: process.env.BDD_DB_DATABASE || 'medicitas_bdd',
  user: process.env.BDD_DB_USERNAME || 'medicitas',
  password: process.env.BDD_DB_PASSWORD
}

const pool = new Pool({ ...bd, max: 5 })
const entornoPhp = {
  ...process.env,
  APP_ENV: 'testing', APP_DEBUG: 'false', APP_KEY: 'base64:' + randomBytes(32).toString('base64'),
  APP_URL: URL_API, FRONTEND_URL: 'http://localhost:9005',
  DB_CONNECTION: 'pgsql', DB_HOST: bd.host, DB_PORT: String(bd.port), DB_DATABASE: bd.database,
  DB_USERNAME: bd.user, DB_PASSWORD: bd.password || '', DB_URL: '',
  SESSION_DRIVER: 'database', CACHE_STORE: 'database', QUEUE_CONNECTION: 'sync',
  SESSION_SECURE_COOKIE: 'false', LOG_CHANNEL: 'single', BCRYPT_ROUNDS: '4',
  MAIL_MAILER: 'smtp', MAIL_HOST: '127.0.0.1', MAIL_PORT: String(PUERTO_SMTP), MAIL_SCHEME: 'smtp',
  MAIL_USERNAME: '', MAIL_PASSWORD: '', MAIL_FROM_ADDRESS: 'no-responder@medicita.test',
  PHP_CLI_SERVER_WORKERS: '12' // concurrencia real (RNF-08)
}

// --- Correo -----------------------------------------------------------------
const correos = []
let smtp = null
function iniciarCorreo () {
  if (smtp) return Promise.resolve()
  smtp = new SMTPServer({
    authOptional: true,
    disabledCommands: ['STARTTLS', 'AUTH'],
    onData (flujo, _sesion, listo) {
      simpleParser(flujo).then(m => {
        correos.push({ para: m.to.value.map(v => v.address), asunto: m.subject, texto: `${m.text || ''}\n${m.html || ''}` })
        listo()
      }, listo)
    }
  })
  return new Promise((resolve, reject) => { smtp.on('error', reject); smtp.listen(PUERTO_SMTP, '127.0.0.1', resolve) })
}
function detenerCorreo () {
  if (!smtp) return Promise.resolve()
  const s = smtp
  smtp = null
  return new Promise(resolve => s.close(resolve))
}

// --- Servidor ---------------------------------------------------------------
let servidor = null
// Asíncrono: el servidor SMTP vive en este mismo proceso y debe poder contestar.
const artisan = async (args, reloj) => (await promisify(execFile)(PHP, ['tests/bdd/consola.php', ...args], {
  cwd: RAIZ, env: { ...entornoPhp, ...(reloj ? { RELOJ_PRUEBA: reloj } : {}) }, encoding: 'utf8', maxBuffer: 10_000_000
})).stdout

async function iniciar () {
  await artisan(['migrate:fresh', '--force', '--no-interaction'])
  await artisan(['db:seed', '--class=Database\\Seeders\\RolSeeder', '--force'])
  await pool.query('CREATE TABLE _feriados_base AS SELECT * FROM feriados')
  await iniciarCorreo()
  servidor = spawn(PHP, ['-S', `127.0.0.1:${PUERTO}`, '-t', 'tests/bdd', 'tests/bdd/servidor.php'],
    { cwd: RAIZ, env: entornoPhp, stdio: 'ignore', detached: true })
  for (let i = 0; i < 100; i++) {
    try { if ((await fetch(`${URL_API}/up`)).ok) return } catch { /* todavía no escucha */ }
    await new Promise(resolve => setTimeout(resolve, 100))
  }
  throw new Error('La API de pruebas no respondió en 10 s.')
}

async function detener () {
  if (servidor) { try { process.kill(-servidor.pid) } catch { /* ya terminó */ } }
  await detenerCorreo()
  await pool.end()
}

/** Deja la base como recién instalada: roles y feriados decretados, sin nada más. */
async function limpiar () {
  await pool.query('DROP TRIGGER IF EXISTS fallo_de_prueba ON citas; DROP FUNCTION IF EXISTS fallo_de_prueba();')
  await pool.query(`TRUNCATE users, pacientes, centros_medicos, especialidades, medicos, horarios_atencion, citas, atenciones,
    atencion_versiones, lista_espera, feriados, sessions, cache, cache_locks, password_reset_tokens RESTART IDENTITY CASCADE`)
  await pool.query(`INSERT INTO feriados SELECT * FROM _feriados_base;
    SELECT setval('feriados_id_seq', (SELECT max(id) FROM feriados))`)
  correos.length = 0
  await iniciarCorreo()
}

module.exports = { URL_API, pool, correos, iniciar, detener, limpiar, artisan, iniciarCorreo, detenerCorreo }
