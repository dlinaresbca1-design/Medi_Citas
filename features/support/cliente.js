const { URL_API } = require('./entorno')

/** Navegador mínimo: guarda las cookies y envía el token CSRF, como el frontend. */
class Cliente {
  constructor (mundo) { this.mundo = mundo; this.cookies = new Map() }

  async pedir (metodo, ruta, cuerpo) {
    const cabeceras = { Accept: 'application/json', 'X-Reloj-Prueba': this.mundo.ahora }
    if (this.cookies.size) cabeceras.Cookie = [...this.cookies].map(([k, v]) => `${k}=${v}`).join('; ')
    if (metodo !== 'GET') {
      if (!this.cookies.has('XSRF-TOKEN')) { await this.pedir('GET', '/csrf-cookie'); return this.pedir(metodo, ruta, cuerpo) }
      cabeceras['X-XSRF-TOKEN'] = decodeURIComponent(this.cookies.get('XSRF-TOKEN'))
      cabeceras['Content-Type'] = 'application/json'
    }
    const r = await fetch(`${URL_API}/api${ruta}`, { method: metodo, headers: cabeceras, body: metodo === 'GET' ? undefined : JSON.stringify(cuerpo ?? {}) })
    for (const c of r.headers.getSetCookie()) {
      const [par] = c.split(';')
      const i = par.indexOf('=')
      this.cookies.set(par.slice(0, i), par.slice(i + 1))
    }
    const bytes = Buffer.from(await r.arrayBuffer())
    let json = null
    try { json = JSON.parse(bytes.toString('utf8')) } catch { /* archivo descargado o sin cuerpo */ }
    const respuesta = { estado: r.status, json, bytes, tipo: r.headers.get('content-type') || '', texto: bytes.toString('utf8') }
    respuesta.errores = Object.values(json?.errors ?? {}).flat()
    respuesta.mensaje = [json?.message, json?.mensaje, ...respuesta.errores].filter(Boolean).join(' ')
    return respuesta
  }

  get (ruta, parametros) {
    const q = parametros ? '?' + new URLSearchParams(Object.entries(parametros).filter(([, v]) => v != null && v !== '')) : ''
    return this.pedir('GET', ruta + q)
  }
  post (ruta, cuerpo) { return this.pedir('POST', ruta, cuerpo) }
  put (ruta, cuerpo) { return this.pedir('PUT', ruta, cuerpo) }
  patch (ruta, cuerpo) { return this.pedir('PATCH', ruta, cuerpo) }

  /** Pide el captcha y devuelve su respuesta correcta leyendo la pregunta, como una persona. */
  async resolverCaptcha (contexto = 'login') {
    const { json } = await this.get('/captcha', { contexto })
    const [, a, op, b] = json.pregunta.match(/(\d+) (más|menos) (\d+)/)
    return String(op === 'más' ? +a + +b : a - b)
  }

  async entrar (username, password, esPaciente) {
    const datos = { username, password, tipo: esPaciente ? 'paciente' : 'interno' }
    if (esPaciente) datos.captcha = await this.resolverCaptcha()
    return this.post('/login', datos)
  }
}

module.exports = { Cliente }
