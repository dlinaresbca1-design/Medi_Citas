/*
 * Prueba de carga (RNF-02) sobre el endpoint más crítico: las franjas libres,
 * que todo paciente consulta antes de reservar y que cruza horarios, citas y
 * feriados. 30 conexiones simultáneas (el «uso normal» de rendimiento.feature).
 *
 *   node tests/e2e/levantar.mjs      (en otra terminal)
 *   node tests/performance/carga.mjs [segundos]
 */
import autocannon from 'autocannon'
import { mkdirSync, writeFileSync } from 'node:fs'

const BASE = process.env.CARGA_URL || 'http://127.0.0.1:9100'
const duracion = Number(process.argv[2] || 30)

let cookies = ''
const pedir = async (ruta, o = {}) => {
  const xsrf = decodeURIComponent(cookies.match(/XSRF-TOKEN=([^;]+)/)?.[1] ?? '')
  const r = await fetch(`${BASE}/api${ruta}`, { ...o, headers: { Accept: 'application/json', 'Content-Type': 'application/json', Cookie: cookies, 'X-XSRF-TOKEN': xsrf } })
  const nuevas = r.headers.getSetCookie().map(c => c.split(';')[0])
  if (nuevas.length) cookies = nuevas.join('; ')
  return r
}
await pedir('/csrf-cookie')
const login = await pedir('/login', { method: 'POST', body: JSON.stringify({ username: 'mgarcia', password: 'Clave#2027', tipo: 'interno' }) })
if (!login.ok) throw new Error(`No se pudo iniciar sesión: ${login.status}`)
const { data: [medico] } = await (await pedir('/disponibilidad/medicos')).json()
const fecha = new Date(Date.now() + 7 * 864e5).toISOString().slice(0, 10)

const tiempos = []
const prueba = autocannon({ url: `${BASE}/api/disponibilidad/franjas?medico_id=${medico.id}&fecha=${fecha}`, connections: 30, duration: duracion, headers: { accept: 'application/json', cookie: cookies } })
prueba.on('response', (_c, _estado, _bytes, ms) => tiempos.push(ms))
const r = await prueba
tiempos.sort((a, b) => a - b)
const p = q => Math.round(tiempos[Math.min(tiempos.length - 1, Math.floor(tiempos.length * q))])
const resumen = { endpoint: 'GET /api/disponibilidad/franjas', conexiones: 30, segundos: duracion, peticiones: tiempos.length, por_segundo: Math.round(tiempos.length / duracion), errores: r.errors + r.non2xx, p50_ms: p(0.5), p95_ms: p(0.95), p99_ms: p(0.99) }
mkdirSync('reports', { recursive: true })
writeFileSync('reports/carga.json', JSON.stringify(resumen, null, 2))
console.log(resumen)
process.exit(resumen.errores ? 1 : 0)
