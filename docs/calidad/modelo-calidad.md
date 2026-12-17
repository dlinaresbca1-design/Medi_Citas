# Modelo de calidad (ISO/IEC 25010)

Se eligieron seis características. La seguridad y la fiabilidad pesan más porque el sistema guarda datos clínicos y no puede duplicar citas.

| Característica | Por qué importa en MediCita |
|---|---|
| Adecuación funcional | Si una regla falla, un paciente llega y no tiene cita |
| Fiabilidad | Las reservas simultáneas no pueden duplicar una franja (RNF-08) |
| Seguridad | Guarda diagnósticos y datos personales |
| Mantenibilidad | Lo mantiene una sola persona |
| Eficiencia de desempeño | El paciente consulta franjas varias veces antes de reservar (RNF-02) |
| Usabilidad | Lo usan pacientes de cualquier edad, también desde el teléfono |

Quedan fuera la compatibilidad (no hay integraciones) y la portabilidad (se cubre con Docker).

## Métricas, umbrales y resultados

Los umbrales están en [`umbrales.json`](umbrales.json); el pipeline los aplica con `puerta_calidad.py`. La cobertura, el p95 y la accesibilidad usan los valores de ejemplo del enunciado.

| Característica | Métrica | Herramienta | Umbral | Resultado antes | Resultado final |
|---|---|---|---|---|---|
| Adecuación funcional | Pruebas unitarias y de integración fallidas | PHPUnit 12 | 0 | 0 de 214 | 0 de 322 |
| Adecuación funcional | Escenarios BDD fallidos | Cucumber 13 | 0 | **1 de 346** | 0 de 346 |
| Fiabilidad | Cobertura de líneas del backend | PHPUnit + PCOV | ≥ 70 % | 94,6 % | 95 % |
| Mantenibilidad | Código duplicado | jscpd | < 3 % | 2,95 % | 2,66 % |
| Mantenibilidad | Complejidad máxima de una función | Lizard | ≤ 15 | **18** | 13 |
| Mantenibilidad | Archivos PHP fuera de estilo | Laravel Pint | 0 | **1** | 0 |
| Seguridad | Hallazgos SAST de severidad alta | Semgrep | 0 | **2** | 0 |
| Seguridad | Dependencias con vulnerabilidad alta o crítica | `npm audit`, `composer audit` | 0 | **5** | 0 |
| Eficiencia de desempeño | Tiempo de respuesta p95, 30 usuarios | Script de Node | < 500 ms | 117 ms | 83 ms |
| Usabilidad | Accesibilidad WCAG 2.1 AA, peor de 7 pantallas | axe-core | ≥ 90 | Sin registro | 96 |

Medido en local el 16/12/2026 sobre el commit `bbf13f0`. En negrita, lo que incumplía. Los valores de «antes» no son todos del mismo commit: cada uno es el primero que se midió. Evidencia: [antes](../../evidencia/pipeline/01-puerta-rechazada.md) y [después](../../evidencia/pipeline/02-puerta-aprobada.md).

El SCA de PHP no se pudo medir en local. La [primera ejecución del pipeline](https://github.com/dlinaresbca1-design/Medi_Citas/actions/runs/49922330593) lo hizo y rechazó el cambio: 81 avisos en las dependencias y 1 prueba que dependía del `.env` local. Los dos se corrigieron (SEC-20).

## Pirámide de pruebas

| Nivel | Cantidad | Tiempo aproximado |
|---|---|---|
| Unitarias | 15 casos | menos de 1 s |
| Integración | 307 casos | 20 s |
| Aceptación (BDD) | 346 escenarios | 4 min |
| Extremo a extremo | 13 (6 flujos y 7 pantallas de accesibilidad) | 20 s |
| Rendimiento | 1 prueba de carga | 30 s |

Cómo ejecutar cada nivel: [`tests/README.md`](../../tests/README.md).

## Lo que estas métricas no dicen

- La cobertura indica qué líneas se ejecutan, no si la prueba comprueba algo útil. Por eso el agente de pruebas rompe el código a propósito y confirma que alguna prueba falla.
- La cobertura es del backend. El frontend se prueba por los flujos E2E y no tiene pruebas unitarias propias.
- La duplicación está cerca del límite (3 %). Se concentra en formularios y tablas parecidos del frontend (`PacientesPage.vue` y `UsuariosPage.vue`).
- El p95 se midió en un entorno de desarrollo con 2 núcleos. Sirve para comparar versiones, no para dimensionar el servidor.
