# HU-001 · 3. Comprobación del hallazgo 1 (byte nulo)

El agente de seguridad es de solo lectura y no pudo ejecutar el ataque. La sesión orquestadora lo comprobó con PHP 8.4.28 y PostgreSQL 16:

```text
SELECT count(*) FROM t WHERE LOWER(username) = ?     con el parámetro "mgarcia\0a1"
coincidencias con mgarcia\0a1: 1
```

PostgreSQL recibió solo `mgarcia`. El hallazgo es real: cada sufijo distinto usaba un contador nuevo contra la misma cuenta.
