const { test, expect } = require('@playwright/test')

const CLAVE = 'ClavePrueba#2027' // UsuariosPruebaSeeder: solo existe en la base de pruebas

async function entrar (page, usuario, { paciente = false, clave = CLAVE } = {}) {
  await page.goto('/login')
  if (paciente) await page.getByRole('tab', { name: 'Paciente' }).click()
  await page.getByLabel('Nombre de usuario').fill(usuario)
  await page.getByLabel('Contraseña', { exact: true }).fill(clave)
  if (paciente) {
    const texto = await page.getByText(/Verificación: ¿Cuánto es/).textContent()
    const [, a, op, b] = texto.match(/(\d+) (más|menos) (\d+)/)
    await page.getByLabel('Respuesta (en números)').fill(String(op === 'más' ? +a + +b : a - b))
  }
  await page.getByRole('button', { name: 'Ingresar' }).click()
}

async function elegir (page, etiqueta, opcion) {
  await page.getByLabel(etiqueta, { exact: true }).click()
  await page.getByRole('option', { name: opcion }).click()
}

test('HU-002: sin sesión, una página protegida lleva al inicio de sesión', async ({ page }) => {
  await page.goto('/mis-citas')
  await expect(page).toHaveURL(/\/login\?redirect=/)
  await expect(page.getByRole('button', { name: 'Ingresar' })).toBeVisible()
})

test('HU-001: credenciales incorrectas muestran un mensaje genérico', async ({ page }) => {
  await entrar(page, 'mgarcia', { clave: 'Incorrecta#1' })
  await expect(page.getByRole('alert')).toContainText('Usuario o contraseña incorrectos.')
})

test('HU-002: el paciente no entra a una función de otro rol aunque escriba la dirección', async ({ page }) => {
  await entrar(page, 'jperez', { paciente: true })
  await expect(page).not.toHaveURL(/login/)
  await page.goto('/medicos')
  await expect(page).toHaveURL(/acceso-denegado/)
})

test('HU-011 y HU-013: el paciente reserva una cita, la ve y la cancela', async ({ page }) => {
  await entrar(page, 'jperez', { paciente: true })
  await expect(page).not.toHaveURL(/login/)
  await page.goto('/reservar')
  await elegir(page, 'Centro médico *', 'Centro Sur')
  await elegir(page, 'Especialidad *', 'Pediatría')
  await elegir(page, 'Médico *', 'Luis Paz')

  // Primer día del mes siguiente con franjas libres (evita fines de semana y feriados).
  // Hay que esperar a que cambie el mes: una franja de hoy podría no admitir cancelación (BR-003).
  await page.getByRole('button', { name: /Mes siguiente|Next month/i }).click()
  const hoy = new Date()
  const mes = new Date(hoy.getFullYear(), hoy.getMonth() + 1, 1).toLocaleDateString('es', { month: 'long' })
  await expect(page.locator('.q-date__navigation')).toContainText(new RegExp(mes, 'i'))
  await expect(page.locator('.q-date__calendar-days')).toHaveCount(1)
  const franjas = page.getByRole('radiogroup', { name: 'Franjas libres' }).getByRole('radio')
  const dias = page.locator('.q-date__calendar-days button:not([disabled])')
  await expect(dias.first()).toBeVisible()
  // Al elegir el médico ya se ven las franjas de hoy: hay que cambiar de día al menos una vez.
  let i = 0
  do {
    await Promise.all([page.waitForResponse(/disponibilidad\/franjas/), dias.nth(i).click()])
    await page.waitForTimeout(200)
  } while (!(await franjas.count()) && ++i < 10)
  await franjas.first().click()
  await page.getByRole('button', { name: 'Confirmar cita' }).click()
  await expect(page.getByText('Estado: Confirmada')).toBeVisible()

  await page.getByRole('link', { name: 'Ver mis citas' }).click()
  await expect(page.getByText('Luis Paz · Pediatría').first()).toBeVisible()
  await page.getByRole('button', { name: 'Cancelar', exact: true }).click()
  await page.getByRole('button', { name: 'Cancelar cita' }).click()
  await expect(page.getByText('Cita cancelada. La franja quedó libre.')).toBeVisible()
})

test('HU-005: el personal registra un paciente y lo encuentra por documento', async ({ page }) => {
  await entrar(page, 'mgarcia')
  await expect(page).not.toHaveURL(/login/)
  await page.goto('/pacientes')
  await page.getByRole('button', { name: /Registrar paciente|Nuevo paciente/ }).first().click()
  const dialogo = page.getByRole('dialog')
  await dialogo.getByLabel(/Nombres/).fill('Elena')
  await dialogo.getByLabel(/Apellidos/).fill('Quisbert')
  await dialogo.getByLabel(/Documento/).fill('4455667')
  await dialogo.getByRole('button', { name: /Guardar|Registrar/ }).click()
  await expect(dialogo).toBeHidden()
  await page.getByLabel(/Buscar/).first().fill('4455667')
  await expect(page.getByText('Quisbert').first()).toBeVisible()
})

test('HU-021: contabilidad genera el reporte de citas y lo descarga en PDF', async ({ page }) => {
  await entrar(page, 'crios')
  await expect(page).not.toHaveURL(/login/)
  await page.goto('/reportes/citas')
  await page.getByRole('button', { name: /Generar/ }).click()
  const [descarga] = await Promise.all([page.waitForEvent('download'), page.getByRole('button', { name: /PDF/ }).click()])
  expect(descarga.suggestedFilename()).toMatch(/^reporte-citas_\d{8}-\d{8}\.pdf$/)
})
