const { test, expect } = require('@playwright/test')
const { AxeBuilder } = require('@axe-core/playwright')
const fs = require('node:fs')

/*
 * Accesibilidad (ISO/IEC 25010, usabilidad) con axe-core, reglas WCAG 2.1 A y AA.
 * Puntaje = reglas que pasan / reglas aplicables, en %. El mínimo de las
 * pantallas se compara con docs/calidad/umbrales.json.
 */
const PANTALLAS = [
  ['login', '/login', null], ['registro', '/registro', null],
  ['reservar', '/reservar', 'jperez'], ['mis-citas', '/mis-citas', 'jperez'],
  ['agenda', '/agenda', 'lpaz'], ['pacientes', '/pacientes', 'mgarcia'], ['reporte-citas', '/reportes/citas', 'crios']
]
const resultados = []

for (const [nombre, ruta, usuario] of PANTALLAS) {
  test(`accesibilidad de ${nombre}`, async ({ page }) => {
    if (usuario) {
      await page.goto('/login')
      const estado = await page.evaluate(async ({ usuario, paciente }) => {
        const pedir = (u, o) => fetch('/api' + u, { headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-XSRF-TOKEN': decodeURIComponent(document.cookie.match(/XSRF-TOKEN=([^;]+)/)?.[1] ?? '') }, ...o })
        await pedir('/csrf-cookie')
        const datos = { username: usuario, password: 'ClavePrueba#2027', tipo: paciente ? 'paciente' : 'interno' }
        if (paciente) {
          const { pregunta } = await (await pedir('/captcha')).json()
          const [, a, op, b] = pregunta.match(/(\d+) (más|menos) (\d+)/)
          datos.captcha = String(op === 'más' ? +a + +b : a - b)
        }
        return (await pedir('/login', { method: 'POST', body: JSON.stringify(datos) })).status
      }, { usuario, paciente: usuario === 'jperez' })
      expect(estado).toBe(200)
    }
    await page.goto(ruta)
    await page.getByRole('heading').first().waitFor()
    await page.waitForLoadState('networkidle')
    const r = await new AxeBuilder({ page }).withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa']).analyze()
    const puntaje = Math.floor(100 * r.passes.length / (r.passes.length + r.violations.length))
    resultados.push({ pantalla: nombre, puntaje, incumple: r.violations.map(v => ({ regla: v.id, impacto: v.impact, elementos: v.nodes.length, ejemplo: v.nodes[0].html.slice(0, 160) })) })
  })
}

test.afterAll(() => {
  fs.mkdirSync('reports', { recursive: true })
  fs.writeFileSync('reports/accesibilidad.json', JSON.stringify({ puntaje_minimo: Math.min(...resultados.map(r => r.puntaje)), pantallas: resultados }, null, 2))
})
