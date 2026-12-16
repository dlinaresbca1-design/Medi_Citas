# HU-004 · 1. Agente desarrollador · commit 60250ce

Encargo: el escenario `@BDD-PAC-004-05` está en rojo. Tras 5 fallos del captcha, el visitante recibe «Too Many Attempts.».

**Causa raíz.** `throttle:N,1` sin prefijo identifica al visitante solo por su IP, así que las cinco rutas públicas sumaban en un mismo contador. Cinco fallos son 5 `GET /captcha` más 5 `POST /registro`: agotaban el límite de 10 y el intento siguiente se cortaba antes del aviso de bloqueo. También afectaba al login y al restablecimiento de contraseña.

**Cambios:** `routes/web.php` (un contador por ruta), `bootstrap/app.php` (429 en español con los minutos) y `LimitePeticionesTest.php` (8 casos).

| Comando | Antes | Después |
|---|---|---|
| PHPUnit, pruebas nuevas | 8 de 8 fallan | 8 de 8 pasan |
| PHPUnit completo | 214 pasan | 222 pasan |
| BDD HU-001 y HU-004 | 28 de 29 | pasan |
| BDD completo | no ejecutado | 346 de 346 |
