/*
 * Prueba de carga (RNF-02) sobre el endpoint más crítico: las franjas libres,
 * que todo paciente consulta antes de reservar y que cruza horarios, citas y
 * feriados. Simula 30 usuarios a la vez (el «uso normal» de rendimiento.feature),
 * cada uno con 1 segundo de pausa entre consultas.
 *
 *   node tests/e2e/levantar.mjs      (en otra terminal)
 *   node tests/performance/carga.mjs [segundos]
 */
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
const login = await pedir('/login', { method: 'POST', body: JSON.stringify({ username: 'mgarcia', password: 'ClavePrueba#2027', tipo: 'interno' }) })
if (!login.ok) throw new Error(`No se pudo iniciar sesión: ${login.status}`)
const { data: [medico] } = await (await pedir('/disponibilidad/medicos')).json()
const fecha = new Date(Date.now() + 7 * 864e5).toISOString().slice(0, 10)

const USUARIOS = 30
const PAUSA = 1000
const tiempos = []
let errores = 0
const fin = Date.now() + duracion * 1000
const esperar = ms => new Promise(resolve => setTimeout(resolve, ms))

async function usuario (n) {
  await esperar(n * PAUSA / USUARIOS) // no llegan todos en el mismo milisegundo
  while (Date.now() < fin) {
    const t0 = performance.now()
    const r = await fetch(`${BASE}/api/disponibilidad/franjas?medico_id=${medico.id}&fecha=${fecha}`, { headers: { Accept: 'application/json', Cookie: cookies } }).catch(() => null)
    await r?.arrayBuffer()
    tiempos.push(performance.now() - t0)
    if (!r?.ok) errores++
    await esperar(PAUSA)
  }
}
await Promise.all(Array.from({ length: USUARIOS }, (_, n) => usuario(n)))

tiempos.sort((a, b) => a - b)
const p = q => Math.round(tiempos[Math.min(tiempos.length - 1, Math.floor(tiempos.length * q))])
const resumen = {
  endpoint: 'GET /api/disponibilidad/franjas', usuarios: USUARIOS, pausa_ms: PAUSA, segundos: duracion,
  peticiones: tiempos.length, por_segundo: Math.round(tiempos.length / duracion), errores, p50_ms: p(0.5), p95_ms: p(0.95), p99_ms: p(0.99)
}
mkdirSync('reports', { recursive: true })
writeFileSync('reports/carga.json', JSON.stringify(resumen, null, 2))
console.log(resumen)
process.exit(errores ? 1 : 0)
