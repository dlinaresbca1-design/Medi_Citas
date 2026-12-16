# ADR-006: Escenarios BDD contra la API real

- **Estado:** Aceptada
- **Documentada:** 15/12/2026

## Contexto

Los 176 escenarios del segundo parcial no tenían definiciones de pasos. Deben probar el comportamiento, incluidas la concurrencia y las fechas.

## Decisión

**Cucumber (JavaScript)** hace peticiones HTTP a la API real sobre PostgreSQL. El reloj se fija desde `tests/bdd/arranque.php`, los correos se capturan con un SMTP local y los fallos se provocan con disparadores de la base. Nada de eso está en el código de producción.

## Alternativas consideradas

| Alternativa | Por qué no |
|---|---|
| Behat dentro de Laravel | Más rápido, pero sin sesiones, CSRF ni concurrencia reales. |
| Todo por navegador (Playwright) | 346 casos tardarían demasiado; el navegador se reserva para los flujos críticos en `tests/e2e`. |

## Consecuencias

**A favor**

- Detectó un defecto que las 200 pruebas de PHPUnit no veían: los límites de intentos se compartían entre rutas (HU-004).

**En contra**

- Tarda unos 4 minutos y necesita PostgreSQL.
- Los textos de pantalla se comprueban sobre la respuesta de la API; el salto visual al login lo prueba E2E.
