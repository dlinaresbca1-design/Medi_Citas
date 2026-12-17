# El estudiante rechazó o corrigió a un agente

Decisiones que los agentes dejaron abiertas. La tercera columna son mis respuestas del 17/12/2026:

| Decisión | Qué propusieron los agentes | Qué decidí |
|---|---|---|
| ¿Se reescribe el historial para quitar la contraseña antigua (SEC-01)? | Señalaron que sigue visible y no lo hicieron por su cuenta | Sí |
| ¿La instalación debe rechazar contraseñas conocidas, como la antigua? | Seguridad la aprobó con hallazgo bajo; pruebas pidió tu decisión | No es necesario |
| ¿El administrador de `database/seed.sql` debe crearse desactivado (SEC-09)? | Seguridad propone que sí | Sí |
| ¿La contraseña mínima pasa de 8 a 12 caracteres (SEC-06)? | ASVS lo pide; nadie lo cambió porque afecta a todas las cuentas | Sí, cambiarlo a 12 |

| | |
|---|---|
| **Fecha** | 17/12/2026 |
| **Agente e historia** | Agente de seguridad, HU-003 |
| **Qué decidió o propuso el agente** | Señaló la política de contraseñas como hallazgo bajo (SEC-06). Nadie cambió el mínimo de 8 caracteres y la decisión quedó abierta |
| **Qué decidí yo** | Subir el mínimo a 12, quitar la contraseña antigua del historial y desactivar el administrador de ejemplo |
| **Por qué** | Me pareció que esos cambios eran necesarios porque nadie debe encontrar contraseñas en el repositorio. Las cuentas se deben crear con el módulo de gestión de usuarios, excepto la del administrador |
| **Commit o PR** | `9ebacfb`, [PR #1](https://github.com/dlinaresbca1-design/Medi_Citas/pull/1) |
