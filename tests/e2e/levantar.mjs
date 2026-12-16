/*
 * Levanta MediCita completo para E2E, carga y DAST:
 *   - base de datos recién migrada, con UsuariosPruebaSeeder;
 *   - API Laravel (php -S con varios procesos) en el puerto 8200;
 *   - frontend compilado (src/frontend/dist/spa) en el 9100, que redirige /api
 *     a Laravel: mismo origen, como en producción.
 * Requiere: npm run build en src/frontend y E2E_DB_PASSWORD.
 */
import { spawn, execFileSync } from 'node:child_process'
import { createServer, request } from 'node:http'
import { readFile } from 'node:fs/promises'
import { randomBytes } from 'node:crypto'
import path from 'node:path'

const RAIZ = path.resolve(import.meta.dirname, '../..')
const SPA = path.join(RAIZ, 'src/frontend/dist/spa')
const API = Number(process.env.E2E_PUERTO_API || 8200)
const WEB = Number(process.env.E2E_PUERTO || 9100)
const env = {
  ...process.env,
  APP_ENV: 'testing', APP_DEBUG: 'false', APP_KEY: 'base64:' + randomBytes(32).toString('base64'),
  APP_URL: `http://127.0.0.1:${WEB}`, FRONTEND_URL: `http://127.0.0.1:${WEB}`,
  DB_CONNECTION: 'pgsql', DB_URL: '', DB_HOST: process.env.E2E_DB_HOST || '127.0.0.1', DB_PORT: process.env.E2E_DB_PORT || '5432',
  DB_DATABASE: process.env.E2E_DB_DATABASE || 'medicitas_e2e', DB_USERNAME: process.env.E2E_DB_USERNAME || 'medicitas', DB_PASSWORD: process.env.E2E_DB_PASSWORD || '',
  SESSION_DRIVER: 'database', CACHE_STORE: 'database', QUEUE_CONNECTION: 'sync', MAIL_MAILER: 'log', LOG_CHANNEL: 'single',
  SESSION_SECURE_COOKIE: 'false', BCRYPT_ROUNDS: '4', PHP_CLI_SERVER_WORKERS: process.env.E2E_WORKERS || '8',
  ADMIN_USERNAME: 'admin', ADMIN_NOMBRES: 'Admin', ADMIN_APELLIDOS: 'Pruebas', ADMIN_EMAIL: 'admin@medicita.test', ADMIN_PASSWORD: process.env.E2E_ADMIN_PASSWORD || `A1-${randomBytes(12).toString('hex')}`
}
const php = process.env.PHP_BIN || 'php'
const artisan = (...a) => execFileSync(php, ['tests/bdd/consola.php', ...a], { cwd: RAIZ, env, stdio: 'inherit' })

if (await fetch(`http://127.0.0.1:${API}/up`).then(() => true, () => false)) {
  console.error(`El puerto ${API} ya está ocupado: las pruebas correrían contra otro sistema. Use E2E_PUERTO_API.`)
  process.exit(1)
}

artisan('migrate:fresh', '--seed', '--force')
artisan('db:seed', '--class=Database\\Seeders\\UsuariosPruebaSeeder', '--force')
const api = spawn(php, ['-S', `127.0.0.1:${API}`, '-t', 'tests/bdd', 'tests/bdd/servidor.php'], { cwd: RAIZ, env, stdio: 'ignore', detached: true })

const TIPOS = { '.html': 'text/html; charset=utf-8', '.js': 'text/javascript', '.css': 'text/css', '.svg': 'image/svg+xml', '.png': 'image/png', '.jpg': 'image/jpeg', '.ico': 'image/x-icon', '.woff2': 'font/woff2', '.json': 'application/json', '.txt': 'text/plain', '.xml': 'application/xml' }
// Las mismas cabeceras que pone Apache en producción (docker/apache.conf).
const CABECERAS = Object.fromEntries((await readFile(path.join(RAIZ, 'docker/apache.conf'), 'utf8'))
  .matchAll(/Header always set (\S+) "([^"]+)"/g).map(m => [m[1], m[2]]).filter(([k]) => k !== 'Strict-Transport-Security'))

const web = createServer(async (req, res) => {
  if (req.url.startsWith('/api/') || req.url === '/up') {
    const r = request({ port: API, host: '127.0.0.1', path: req.url, method: req.method, headers: req.headers }, x => { res.writeHead(x.statusCode, x.headers); x.pipe(res) })
    r.on('error', () => { res.writeHead(502); res.end() })
    return req.pipe(r)
  }
  const ruta = path.join(SPA, path.normalize(decodeURIComponent(new URL(req.url, 'http://x').pathname)))
  const archivo = path.extname(ruta) && ruta.startsWith(SPA) ? ruta : path.join(SPA, 'index.html')
  try {
    const cuerpo = await readFile(archivo)
    res.writeHead(200, { ...CABECERAS, 'Content-Type': TIPOS[path.extname(archivo)] || 'application/octet-stream' })
    res.end(cuerpo)
  } catch { res.writeHead(404, CABECERAS); res.end() }
}).listen(WEB, '127.0.0.1', () => console.log(`MediCita de pruebas en http://127.0.0.1:${WEB}`))

const salir = () => { try { process.kill(-api.pid) } catch { /* ya terminó */ } web.close(); process.exit(0) }
process.on('SIGINT', salir)
process.on('SIGTERM', salir)
