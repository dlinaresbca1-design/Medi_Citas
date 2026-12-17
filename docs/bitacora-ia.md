# Bitácora de uso de IA — MediCita

**Integrante:** Dennis Linares · **Asignatura:** Taller 3 · **Período:** 02/12/2026 – 16/12/2026

Esta bitácora registra qué herramientas de IA se usaron en cada entregable, con qué instrucciones (agentes), qué errores cometió la IA y cómo se corrigieron, y qué decisiones se tomaron en contra de sus propuestas.

> Los datos marcados con **⚠️ COMPLETAR** no quedaron registrados en el repositorio y debe confirmarlos el integrante.

---

## 1. Herramientas y modelos

| Etapa | Herramienta | Modelo | Uso | Evidencia |
|---|---|---|---|---|
| 1. PRD | Claude (chat) | ⚠️ COMPLETAR (por ejemplo, Claude Opus 4.x / Sonnet 4.x) | Generar y validar el SRS/PRD a partir del levantamiento | `docs/agentes/01-agente-prd.md` |
| 2. Historias de usuario | Claude (chat) | ⚠️ COMPLETAR | Generar las 25 HU con reglas de negocio, criterios y Gherkin | `docs/agentes/02-agente-historias-usuario.md` |
| 3. Modelo ER y base de datos | Claude (chat) | ⚠️ COMPLETAR | Diagrama ER y `database.sql` (PostgreSQL) | `docs/agentes/03-agente-modelo-er-bd.md`; los archivos se entregaron en una carpeta «Claude outputs» |
| 4. BDD | Claude (chat) | ⚠️ COMPLETAR | Escenarios Gherkin, casos de prueba, hallazgos y matriz BDD | `docs/agentes/04-agente-bdd.md` (versión 2.0) |
| 5. Aplicación (backend y frontend) | ⚠️ COMPLETAR (por ejemplo, Claude Code) | ⚠️ COMPLETAR | API Laravel y frontend Quasar | `src/`; el frontend tiene configurado el servidor MCP de Quasar (`src/frontend/.mcp.json`) |
| 6. Correcciones tras la revisión del segundo parcial | Claude (app de escritorio, con acceso a la carpeta del proyecto) | Claude Opus 5.5 | Reorganizar el repositorio, MoSCoW, INVEST, diccionario de datos, `seed.sql`, Cucumber, trazabilidad, esta bitácora y el README | Commits del 07/12 al 09/12/2026 |
| 7. Mejoras v1.3 (ideas de la revisión) | Claude (app de escritorio, con acceso a la carpeta del proyecto) | Claude Opus 5.5 | Recordatorio de cita, lista de espera, agenda del día e indicador de inasistencias: código, pruebas, PRD, HU, escenarios, base de datos y documentación | Commits del 09/12/2026 («App: mejoras v1.1…» en adelante) |
| 8. Proyecto final | Claude (app de escritorio, rama `proyecto-final`) con subagentes | Claude Opus 5.5 | Pasos BDD, pruebas, seguridad, calidad, pipeline, Docker, agentes y documentación | `evidencia/` y commits del 15 y 16/12/2026 |

**Herramientas de apoyo usadas para verificar lo que generó la IA:** PostgreSQL 16 (ejecutar `schema.sql`, `seed.sql` y `verificar.sql`), `@cucumber/cucumber` 13.3.0 (analizar los `.feature`), `validar_bdd.py` (estructura y trazabilidad) y `@mermaid-js/mermaid-cli` (renderizar el diagrama ER).

## 2. Agentes (prompts) utilizados

Cada etapa se trabajó con un agente: un documento de instrucciones que define el rol, las entradas, el proceso, las reglas y el formato de salida. Los cuatro están en `docs/agentes/`:

| Agente | Archivo | Entrada | Salida | Rasgos principales |
|---|---|---|---|---|
| Generación y validación de SRS/PRD (v1.0) | [`01-agente-prd.md`](agentes/01-agente-prd.md) | `docs/levantamiento-inicial.md` | `docs/PRD.md` | Detecta información faltante, contradicciones y ambigüedades; hace preguntas antes de generar; marca cada dato como proporcionado, inferido, propuesto o pendiente; incluye validación automática y matriz de trazabilidad |
| Historias de usuario | [`02-agente-historias-usuario.md`](agentes/02-agente-historias-usuario.md) | PRD validado | `docs/historias-usuario.md` | Una HU por requisito, con reglas de negocio, criterios de aceptación, casos de error, dependencias, estimación y Gherkin |
| Modelo ER y base de datos | [`03-agente-modelo-er-bd.md`](agentes/03-agente-modelo-er-bd.md) | PRD + HU | `docs/modelo-er/`, `database/schema.sql` | Convenciones de Laravel, PostgreSQL, restricciones de integridad en la base de datos y supuestos registrados |
| BDD (v2.0) | [`04-agente-bdd.md`](agentes/04-agente-bdd.md) | PRD + HU + modelo ER | `features/`, `docs/bdd/` | Gherkin en español, un escenario por criterio, etiquetas de trazabilidad y separación entre hechos documentados y propuestas del agente |

**Cómo se trabajó con cada agente:** el agente recibe los archivos de la etapa anterior, pregunta lo que falta, el integrante responde y revisa la salida, y la versión aprobada se marca como validada (por ejemplo, «SRS/PRD v1.0 — VALIDADO»). Las propuestas que el integrante no confirmó quedan marcadas como `[PR]` o `[PEND]` en los documentos, y como `@pendiente-validacion` en los escenarios.

## 3. Errores de la IA y cómo se corrigieron

| # | Etapa | Error de la IA | Cómo se detectó | Corrección |
|---|---|---|---|---|
| E-01 | PRD | La primera versión del SRS tenía cuatro inconsistencias: RF-02 omitía el rol Contabilidad, RF-04 no incluía el captcha, RF-14 no exigía atomicidad frente a BR-001 (una cita por día) y RF-21 a RF-23 no citaban BR-012 ni BR-013. | Validación de consistencia del propio agente y revisión del integrante (PRD, apéndice G). | Se corrigieron los cuatro requisitos antes de validar la v1.0. |
| E-02 | PRD → HU | RF-21 pide contar citas «programadas» y «pendientes», que no son estados del sistema (los estados son Confirmada, Atendida, Cancelada, No asistió y Reprogramada). El error pasó del PRD a HU-021. | El agente BDD lo detectó al escribir los escenarios del reporte (hallazgo H-01). | Los escenarios afectados se marcaron `@pendiente-validacion` y la pregunta quedó registrada en `docs/bdd/HALLAZGOS_BDD.md` en lugar de inventar una regla. |
| E-03 | HU | La sección Gherkin de las HU mezclaba palabras clave en inglés (`Given`, `When`) con texto en español. | Hallazgo H-10 del agente BDD. | Los `.feature` definitivos se escribieron todos en español con `# language: es`; `validar_bdd.py` rechaza palabras clave en inglés. |
| E-04 | Modelo ER / BD | El agente ER generó la base para PostgreSQL mientras el SRS seguía diciendo MySQL: los documentos se contradecían. | Hallazgo H-18 del agente BDD. | Se actualizó el SRS a v1.1 (motor PostgreSQL) para alinearlo con `schema.sql` y el backend. |
| E-05 | Modelo ER / BD | El agente decidió por su cuenta que el correo del usuario es único, aunque las HU lo dejaban pendiente. | Hallazgo H-05. | Se dejó como supuesto explícito (S-02) en la cabecera de `schema.sql`, a confirmar. |
| E-06 | Modelo ER / BD | El agente entregó el diagrama solo como PNG/SVG, sin archivo fuente editable, y copió el SRS y las HU en varias carpetas (`01_PRD`, `02_Historias_Usuario`, `ER BD`, «Claude outputs»), lo que generó duplicados. | Revisión del docente del segundo parcial (puntos 4 y 10). | Se creó `docs/modelo-er/diagrama-er.mmd` y el PNG/SVG se regeneró desde él; se dejó una sola copia de cada artefacto. |
| E-07 | Correcciones (sesión con Claude Opus 5.5) | Al hacer un commit desde Linux sobre la carpeta de Windows, la IA incluyó más de 100 archivos que solo cambiaban los finales de línea (CRLF/LF), lo que ensuciaba el historial. | El integrante pidió revisar el commit; `git diff --ignore-cr-at-eol` mostró que el único cambio real era el README. | Se deshizo el commit y se rehízo con `core.autocrlf=true`, solo con el README. |
| E-08 | Correcciones (sesión con Claude Opus 5.5) | En el primer README, la IA supuso el nombre de la universidad («Universidad UBI») sin tener ese dato. | La propia IA lo señaló al entregar y pidió confirmarlo. | Se revisó en el README final. |
| E-09 | Mejoras v1.3 (sesión con Claude Opus 5.5) | La IA dejó en una prueba nueva una función auxiliar sin sentido (sumaba un conteo vacío) antes de revisarla. | Revisión del propio código antes de ejecutar las pruebas. | Se eliminó la función; las 16 pruebas nuevas usan solo las aserciones de Laravel. |
| E-10 | Aplicación | El seeder creaba al administrador con una contraseña escrita en el código. | Revisión del código al preparar la entrega final. | SEC-01: variables de entorno (HU-003). |
| E-11 | Aplicación | `throttle` sin prefijo: las rutas públicas compartían el contador de intentos. | Escenario `@BDD-PAC-004-05`, al ejecutar los BDD por primera vez. | HU-004. |
| E-12 | Proyecto final, agente desarrollador | Modificó `README.md`, fuera de su alcance. | `alcance.py`. | Rechazo y rama rehecha sin ese archivo. |
| E-13 | Proyecto final, agente desarrollador | El cambio de HU-003 rompía la instalación con Docker al fusionarse. | Agente de pruebas. | Se pasaron las cinco variables `ADMIN_*`. |
| E-14 | Proyecto final, agente desarrollador | El límite de contraseñas se evitaba con un byte nulo en el usuario. | Agentes de seguridad y de pruebas. | HU-001, antes de integrarse. |
| E-15 | Proyecto final, orquestador | Subió por error un archivo `.tar.gz` a la raíz. | Agente desarrollador. | Se quitó en `07978ba`. |
| E-16 | Proyecto final, orquestador | La primera prueba de carga usaba 30 conexiones sin pausa y daba un p95 de 9,6 s, que no representaba a 30 usuarios. | Medición de una petición aislada: 50 ms. | Se simulan 30 usuarios con 1 s entre consultas. |
| E-17 | Proyecto final, orquestador | La prueba E2E de reserva elegía una franja de hoy: pasaba de noche y fallaba de mañana, cuando faltan menos de 2 horas (BR-003). | Repetición completa de las pruebas el 16/12. | La prueba siempre elige un día del mes siguiente. |
| E-18 | Proyecto final, agente desarrollador | Una prueba de `TRUSTED_PROXIES` pasaba solo si el `.env` local no definía esa variable. | Primera ejecución del pipeline. | La prueba ignora el archivo `.env`. |
| E-19 | Aplicación | Dependencias de PHP con 81 avisos de seguridad. | `composer audit` en el pipeline. | Laravel 13.48 y Symfony 8.1.15 (SEC-20). |
| E-20 | Proyecto final, orquestador | Los reportes de Wapiti guardados como evidencia incluían tokens CSRF y cookies de sesión de un servidor local desechado. | Gitleaks en el pipeline. | Tachados. Quedan en el historial, pero no abren nada: la clave y la base se destruyeron. |
| E-21 | Proyecto final, orquestador | Apache y Laravel repetían las mismas cabeceras de seguridad. | Prueba con un Apache real antes del DAST. | Solo las pone Apache. |
| E-22 | Proyecto final, orquestador | Al actualizar dependencias, Carbon quedó en 3.14.2, con dos avisos publicados el 10/12. | Composer audit en el pipeline. | Carbon 3.15.2 y su nueva dependencia `symfony/polyfill-time`. |

**Hallazgo al implementar las mejoras:** al correr toda la suite de PHPUnit, 2 de las 190 pruebas existentes (cancelar y reprogramar) fallaban también sin los cambios nuevos, porque reutilizaban un modelo en memoria que ya no coincidía con la base de datos. Se corrigieron con `refresh()` antes de actualizarlo. Después de eso, las 190 pruebas pasan en SQLite y en PostgreSQL 16.

## 4. Decisiones en contra de la IA

| # | Propuesta o comportamiento de la IA | Decisión del integrante | Motivo |
|---|---|---|---|
| D-01 | El SRS proponía MySQL (CON-04), tal como venía del levantamiento. | Usar **PostgreSQL**. | PostgreSQL permite garantizar en la base de datos las reglas críticas: un índice único parcial para «una cita confirmada por paciente y día» (BR-001) y una restricción `EXCLUDE` para que un médico no tenga citas solapadas (BR-002), incluso con reservas simultáneas. En MySQL esas reglas habrían quedado solo en la aplicación. Lo documenta la cabecera de `database/schema.sql`. |
| D-02 | En los hallazgos BDD, el agente propuso una respuesta para cada ambigüedad (por ejemplo, qué hacer con una cita Confirmada cuya hora ya pasó, H-02). | **No convertir ninguna propuesta en requisito** hasta confirmarla. | Una regla inventada por la IA se habría probado como si fuera un requisito real. Los escenarios afectados llevan `@pendiente-validacion` y CA-016-06 quedó bloqueado. |
| D-03 | Los agentes proponían valores no pedidos, como 3 segundos de respuesta (RNF-02), 60 minutos para el enlace de restablecimiento (RNF-06) y 99 % de disponibilidad (RNF-13). | Aceptarlos solo como **propuestas `[PR]`**, a confirmar con el centro médico. | Son valores razonables, pero no salieron del levantamiento. |
| D-04 | ⚠️ COMPLETAR | ⚠️ COMPLETAR | Agregar aquí otras decisiones propias: respuestas a las preguntas de los agentes que contradijeron su propuesta, o partes del código generado que se rechazaron o reescribieron. |

## 5. Lecciones aprendidas

- **Validar cada salida contra la etapa anterior.** Los errores E-02, E-04 y E-05 pasaron de una etapa a otra y los detectó el agente siguiente. Revisar la trazabilidad al cerrar cada etapa los habría encontrado antes.
- **Ejecutar lo que la IA genera.** `schema.sql`, `seed.sql`, `verificar.sql` y los `.feature` se ejecutaron (PostgreSQL y Cucumber) en lugar de darlos por buenos solo porque se ven bien.
- **Separar hechos de propuestas.** Las marcas `[P]`, `[I]`, `[PR]` y `[PEND]` del PRD y la etiqueta `@pendiente-validacion` permiten ver qué decidió el integrante y qué propuso la IA.
- **Pedir a la IA una sola fuente por artefacto** y revisar los commits antes de subirlos, para que el historial muestre el proceso.
