# ADR-002: PostgreSQL y reglas críticas en la base de datos

- **Estado:** Aceptada
- **Documentada:** 15/12/2026

## Contexto

BR-001 (una cita confirmada por paciente y día) y BR-002 (un médico no atiende dos citas a la vez) deben cumplirse aunque lleguen reservas simultáneas (RNF-08). El levantamiento proponía MySQL.

## Decisión

Usar **PostgreSQL 16** y garantizar esas reglas también en la base: un índice único parcial para BR-001 y una restricción `EXCLUDE USING gist` para BR-002. La aplicación las comprueba antes para dar un mensaje claro; la base es la última barrera.

## Alternativas consideradas

| Alternativa | Por qué no |
|---|---|
| MySQL 8 | No tiene restricciones de exclusión ni índices únicos parciales: las reglas quedarían solo en el código. |
| Solo bloqueos en la aplicación | Cualquier script o tarea que no los use podría duplicar citas. |

## Consecuencias

**A favor**

- Ninguna vía de escritura puede duplicar una cita.
- `database/verificar.sql` lo comprueba de forma directa.

**En contra**

- Las pruebas rápidas usan SQLite, que no tiene `EXCLUDE`; por eso los escenarios BDD corren sobre PostgreSQL.
- Cambiar de motor exigiría rediseñar estas reglas.
