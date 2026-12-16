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

<!-- RESULTADOS -->

## Pirámide de pruebas

<!-- PIRAMIDE -->

Cómo ejecutar cada nivel: [`tests/README.md`](../../tests/README.md).

## Lo que estas métricas no dicen

- La cobertura indica qué líneas se ejecutan, no si la prueba comprueba algo útil. Por eso el agente de pruebas rompe el código a propósito y confirma que alguna prueba falla.
- La cobertura es del backend. El frontend se prueba por los flujos E2E y no tiene pruebas unitarias propias.
- La duplicación está cerca del límite (3 %). Se concentra en formularios y tablas parecidos del frontend (`PacientesPage.vue` y `UsuariosPage.vue`).
- El p95 se midió en un entorno de desarrollo con 2 núcleos. Sirve para comparar versiones, no para dimensionar el servidor.
