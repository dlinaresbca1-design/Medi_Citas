# Decisiones de arquitectura (ADR)

Una decisión aceptada no se edita: si cambia, se escribe otro ADR que la reemplaza. Las 001 a 005 se tomaron durante el desarrollo y se documentaron en la entrega final.

| ADR | Decisión | Estado |
|---|---|---|
| [001](ADR-001-stack-tecnologico.md) | Laravel y Vue como stack | Aceptada |
| [002](ADR-002-postgresql-integridad.md) | PostgreSQL y reglas críticas en la base de datos | Aceptada |
| [003](ADR-003-autenticacion-sesion.md) | Sesión en cookie del servidor, no JWT | Aceptada |
| [004](ADR-004-despliegue-mismo-origen.md) | Una imagen Docker con frontend y API en el mismo dominio | Aceptada |
| [005](ADR-005-conservacion-archivado.md) | Desactivar y marcar en lugar de borrar o mover | Aceptada |
| [006](ADR-006-bdd-caja-negra.md) | Escenarios BDD contra la API real | Aceptada |
| [007](ADR-007-plataforma-agentes.md) | Claude Code con subagentes | Aceptada |
| [008](ADR-008-limite-contrasenas-dispositivo.md) | Límite de contraseñas por cuenta, con cupo aparte para dispositivos conocidos | Propuesta |
