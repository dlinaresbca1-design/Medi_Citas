# ADR-004: Una imagen Docker con frontend y API en el mismo dominio

- **Estado:** Aceptada
- **Documentada:** 15/12/2026

## Contexto

La cookie de sesión y el token CSRF funcionan mejor sin orígenes cruzados, y el centro médico no tiene un equipo de operaciones.

## Decisión

Una **imagen Docker** con la SPA compilada y la API, servidas por Apache bajo el mismo dominio (`/` y `/api`). `docker-compose.yml` agrega PostgreSQL, las tareas programadas y un correo de prueba. HTTPS termina en el proxy de entrada del servidor.

## Alternativas consideradas

| Alternativa | Por qué no |
|---|---|
| Frontend en Netlify o Vercel y API aparte | Obliga a abrir CORS con credenciales y a cookies `SameSite=None`. |
| Instalación manual en Apache | Cada servidor quedaría distinto y el DAST del pipeline no probaría lo mismo que producción. |

## Consecuencias

**A favor**

- Sin CORS.
- El pipeline analiza la misma imagen que se despliega.
- Apache corre sin privilegios, en el puerto 8080.

**En contra**

- El frontend y el backend se despliegan siempre juntos.
- El servidor debe aportar el certificado y el proxy HTTPS (RNF-04).
