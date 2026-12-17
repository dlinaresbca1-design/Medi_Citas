# ADR-003: Sesión en cookie del servidor, no JWT

- **Estado:** Aceptada
- **Documentada:** 15/12/2026

## Contexto

El sistema guarda datos personales y clínicos. Al desactivar una cuenta o cambiar su contraseña, el acceso debe cortarse en el acto (BR-008, HU-003).

## Decisión

**Sesión de Laravel guardada en PostgreSQL**, identificada por una cookie `HttpOnly`, `SameSite=Lax` y `Secure` en producción. Cada escritura exige además un token CSRF. El rol se lee de la base en cada petición.

## Alternativas consideradas

| Alternativa | Por qué no |
|---|---|
| JWT en el navegador | No se puede revocar antes de que venza sin una lista de bloqueo, y guardado en `localStorage` queda expuesto a XSS. |
| Laravel Sanctum con tokens | Pensado para apps móviles o de terceros, que están fuera del alcance. |

## Consecuencias

**A favor**

- Desactivar una cuenta borra sus sesiones al instante.
- Ningún secreto queda accesible desde JavaScript.

**En contra**

- Cada petición consulta la sesión en la base.
- Una futura app móvil necesitaría otro mecanismo.
