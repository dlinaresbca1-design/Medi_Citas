# HU-004 · 4. Puerta de calidad · RECHAZADA

Métricas del commit 4724d2c (HU-004 fusionada con la base). Los 2 avisos SAST son de `config/session.php` y ya existían; los resuelve HU-001, que parte de esta rama. Por eso HU-004 se integra junto con HU-001.

| Característica | Métrica | Umbral | Resultado | Estado |
|---|---|---|---|---|
| Adecuación funcional | pruebas_fallidas | ≤ 0  | 0 | Cumple |
| Adecuación funcional | bdd_must_fallidos | ≤ 0  | 0 | Cumple |
| Adecuación funcional | bdd_fallidos | ≤ 0  | 0 | Cumple |
| Fiabilidad | cobertura_lineas | ≥ 70 % | 94.7 % | Cumple |
| Mantenibilidad | duplicacion | < 3 % | 2.95 % | Cumple |
| Mantenibilidad | complejidad_maxima | ≤ 15  | 13 | Cumple |
| Mantenibilidad | estilo_php_archivos | ≤ 0  | 0 | Cumple |
| Seguridad | sast_altos | ≤ 0  | 2 | NO CUMPLE |
| Seguridad | sca_altas | ≤ 0  | 0 | Cumple |
| Eficiencia de desempeño | p95_ms | < 500 ms | — | Sin dato (opcional) |
| Usabilidad | accesibilidad | ≥ 90  | — | Sin dato (opcional) |

Puerta de calidad: RECHAZADA
