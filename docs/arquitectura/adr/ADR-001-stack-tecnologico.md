# ADR-001: Laravel y Vue como stack

- **Estado:** Aceptada
- **Documentada:** 15/12/2026

## Contexto

El sistema necesita formularios con muchas validaciones, sesiones, correo, tareas diarias y pantallas distintas para cinco roles. Lo desarrolla una sola persona en un semestre.

## Decisión

Backend en **Laravel 13 (PHP 8.4)** como API REST y frontend en **Vue 3 con Quasar 2** como SPA.

## Alternativas consideradas

| Alternativa | Por qué no |
|---|---|
| Spring Boot + Angular | Sólido, pero con más configuración y código repetitivo para una sola persona. |
| Laravel con Blade (sin SPA) | Más simple de desplegar, pero calendario, agenda y selector de franjas piden una interfaz reactiva. |
| Node (Express) + React | Habría que elegir e integrar por separado validación, ORM, sesiones, correo y programador de tareas. |

## Consecuencias

**A favor**

- Laravel ya trae CSRF, hash de contraseñas, límites de peticiones, colas y programador.
- Quasar da componentes accesibles y adaptables a móvil (RNF-12).

**En contra**

- Hay dos proyectos y dos gestores de dependencias que mantener al día.
- `composer.lock` fija paquetes que exigen PHP 8.4.1: un servidor con 8.3 no sirve.
