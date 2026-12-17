/*
 * Cliente HTTP del backend Laravel (sin dependencias: usa fetch).
 *
 * - En desarrollo, /api pasa por el proxy de quasar.config.js.
 * - La sesión viaja en cookie; cada POST/PUT/PATCH/DELETE envía la cookie
 *   XSRF-TOKEN de Laravel en la cabecera X-XSRF-TOKEN.
 */

const BASE = import.meta.env.API_BASE || '/api'

export class ApiError extends Error {
  constructor (status, data) {
    super(data?.message || `Error ${status}`)
    this.status = status
    this.data = data
    this.errors = data?.errors || {}
  }

  /** Primer mensaje de error de un campo, o el mensaje general. */
  primerError (campo) {
    if (campo && this.errors[campo]) return this.errors[campo][0]
    const todos = Object.values(this.errors).flat()
    return todos[0] || this.message
  }
}

/** Mensaje en español para mostrar al usuario ante cualquier error. */
export function mensajeDeError (e) {
  if (!(e instanceof ApiError)) return 'No se pudo conectar con el servidor. Intente más tarde.'
  if (e.status === 422 || e.status === 429) return e.primerError()
  if (e.status === 403) return 'No tiene permiso para realizar esta acción.'
  if (e.status === 404) return 'El registro no existe.'
  if (e.status === 419) return 'La página venció. Vuelva a intentarlo.'
  if (e.status >= 500) return e.data?.message && e.status === 503 ? e.data.message : 'Ocurrió un error en el servidor. Intente más tarde.'
  return e.message
}

function leerCookie (nombre) {
  const fila = document.cookie.split('; ').find(c => c.startsWith(nombre + '='))
  return fila ? decodeURIComponent(fila.split('=')[1]) : null
}

let csrfListo = false
let alExpirarSesion = null

/** Registra qué hacer cuando una petición protegida responde 401. */
export function onSesionExpirada (fn) {
  alExpirarSesion = fn
}

async function asegurarCsrf () {
  if (csrfListo && leerCookie('XSRF-TOKEN')) return
  await fetch(`${BASE}/csrf-cookie`, { credentials: 'same-origin' })
  csrfListo = true
}

function conQuery (ruta, query) {
  if (!query) return ruta
  const params = new URLSearchParams()
  for (const [k, v] of Object.entries(query)) {
    if (v !== null && v !== undefined && v !== '') params.append(k, v)
  }
  const qs = params.toString()
  return qs ? `${ruta}?${qs}` : ruta
}

/** Cabeceras de la petición; las que escriben llevan el token CSRF. */
async function cabeceras (method, conCuerpo) {
  const h = { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
  if (conCuerpo) h['Content-Type'] = 'application/json'
  if (method !== 'GET' && method !== 'HEAD') {
    await asegurarCsrf()
    const xsrf = leerCookie('XSRF-TOKEN')
    if (xsrf) h['X-XSRF-TOKEN'] = xsrf
  }
  return h
}

export async function api (ruta, { method = 'GET', body, query, reintento = true } = {}) {
  const conCuerpo = body !== undefined
  const res = await fetch(`${BASE}${conQuery(ruta, query)}`, {
    method,
    headers: await cabeceras(method, conCuerpo),
    credentials: 'same-origin',
    body: conCuerpo ? JSON.stringify(body) : undefined
  })

  // 419: el token CSRF venció; se pide uno nuevo y se reintenta una vez.
  if (res.status === 419 && reintento) {
    csrfListo = false
    return api(ruta, { method, body, query, reintento: false })
  }

  const data = res.status === 204 ? null : await res.json().catch(() => null)

  if (res.status === 401 && ruta !== '/me' && ruta !== '/login' && alExpirarSesion) {
    alExpirarSesion()
  }

  if (!res.ok) throw new ApiError(res.status, data)
  return data
}

/**
 * Descarga un archivo del backend (PDF o Excel) con la sesión actual (HU-023).
 * Usa el nombre que envía el servidor en Content-Disposition.
 */
export async function descargar (ruta, query) {
  const res = await fetch(`${BASE}${conQuery(ruta, query)}`, {
    headers: { Accept: 'application/json, application/pdf, application/octet-stream', 'X-Requested-With': 'XMLHttpRequest' },
    credentials: 'same-origin'
  })

  if (!res.ok) {
    const data = await res.json().catch(() => null)
    if (res.status === 401 && alExpirarSesion) alExpirarSesion()
    throw new ApiError(res.status, data)
  }

  const disposicion = res.headers.get('Content-Disposition') || ''
  const nombre = /filename="([^"]+)"/.exec(disposicion)?.[1] || 'reporte'
  const url = URL.createObjectURL(await res.blob())
  const enlace = document.createElement('a')
  enlace.href = url
  enlace.download = nombre
  document.body.appendChild(enlace)
  enlace.click()
  enlace.remove()
  setTimeout(() => URL.revokeObjectURL(url), 1000)
  return nombre
}
