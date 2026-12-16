const { defineConfig } = require('@playwright/test')

// Flujos críticos de extremo a extremo. tests/e2e/levantar.mjs arranca el sistema.
module.exports = defineConfig({
  testDir: 'tests/e2e',
  workers: 1,
  timeout: 45_000,
  retries: 0,
  reporter: [['list'], ['html', { open: 'never' }], ['json', { outputFile: 'reports/e2e.json' }]],
  use: {
    baseURL: 'http://127.0.0.1:9100', locale: 'es-BO', timezoneId: 'America/La_Paz',
    screenshot: 'only-on-failure', trace: 'retain-on-failure',
    // NAVEGADOR=chrome usa el Chrome instalado en lugar del Chromium de Playwright.
    channel: process.env.NAVEGADOR || undefined
  },
  webServer: { command: 'node tests/e2e/levantar.mjs', url: 'http://127.0.0.1:9100/up', reuseExistingServer: !process.env.CI, timeout: 60_000, gracefulShutdown: { signal: 'SIGTERM', timeout: 3000 } }
})
