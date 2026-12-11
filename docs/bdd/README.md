# Pruebas BDD — MediCita

## Objetivo

Especificación de comportamiento de MediCita en Gherkin (español), ejecutable con Cucumber, con trazabilidad hacia el PRD, las historias de usuario y el modelo de datos. Se generó siguiendo `docs/agentes/04-agente-bdd.md` (versión 2.0).

## Fuentes

- `docs/PRD.md`: 29 RF (RF-26 a RF-28: mejoras v1.3; RF-29: feriados, v1.5), 14 BR, 14 RNF.
- `docs/historias-usuario.md`: HU-001 a HU-029, 307 criterios de aceptación.
- `docs/modelo-er/` y `database/schema.sql`: nombres de tablas, estados y restricciones.

## Ubicación de los archivos

```text
features/                          escenarios (.feature), en la raíz del repositorio
├── *.feature                      22 archivos, 176 escenarios (60 esquemas, 230 filas de Ejemplos)
└── step_definitions/              definiciones de pasos (pendientes)
cucumber.js                        configuración de Cucumber
package.json                       dependencia @cucumber/cucumber y scripts npm
docs/bdd/
├── README.md                      este archivo
├── BDD_GHERKIN.md                 índice y síntesis de la especificación
├── MATRIZ_TRAZABILIDAD_BDD.md     RF/HU/CA/BR/RNF → escenarios y estado de cobertura
├── CASOS_PRUEBA_BDD.md            un caso de prueba por escenario
├── HALLAZGOS_BDD.md               ambigüedades, contradicciones y preguntas
├── HISTORIAL_CAMBIOS_BDD.md       registro de la generación
└── herramientas/validar_bdd.py    validador de estructura y trazabilidad
```

| Módulo | Archivos `.feature` | HU |
|---|---|---|
| Accesos y usuarios | `autenticacion`, `control_acceso_roles`, `gestion_usuarios`, `restablecer_contrasena` | HU-001, 002, 003, 024 |
| Pacientes | `autorregistro_paciente`, `registro_asistido_pacientes` | HU-004, 005 |
| Catálogos y disponibilidad | `centros_especialidades`, `medicos`, `horarios_atencion`, `consultar_disponibilidad` | HU-006 a 010 |
| Citas | `reservar_cita`, `cancelar_cita`, `reprogramar_cita`, `consultar_citas` | HU-011 a 016 |
| Atención e historial | `agenda_atencion_medica`, `historial_citas`, `archivar_registros` | HU-017 a 020, 025 |
| Reportes | `reportes` | HU-021 a 023 |
| Transversal | `conservacion_registros`, `rendimiento` | BR-008, RNF-02 |
| Mejoras v1.3 | `mejoras` | HU-017 (agenda del día), HU-026, 027, 028 |
| Feriados (v1.5) | `feriados` | HU-029 |

## Convenciones

Detalladas en `BDD_GHERKIN.md` sección 5. En resumen:

- **Idioma:** Gherkin en español (`# language: es`), sin mezclar palabras clave en inglés.
- **Identificadores:** `BDD-<MÓDULO>-<HU>-<nn>` para escenarios y `CP-<MÓDULO>-<HU>-<nn>` para casos de prueba.
- **Etiquetas:** de trazabilidad (`@HU-…`, `@RF-…`, `@CA-…`, `@BR-…`, `@RNF-…`), de tipo y de prioridad MoSCoW (`@must`, `@should`). `@pendiente-validacion` marca los escenarios que dependen de un supuesto.

Filtrar con Cucumber, por ejemplo:

```text
--tags "@HU-011"
--tags "@BR-001"
--tags "@must and not @pendiente-validacion"
--tags "not @no-funcional and not @tecnico"
```

## Cómo ejecutar

Requisitos: Node.js 20 o superior y Python 3. Desde la raíz del repositorio:

```bash
npm install                 # instala @cucumber/cucumber (una sola vez)
npm run bdd:validar         # 1. estructura y trazabilidad (validar_bdd.py)
npm run bdd:dry             # 2. sintaxis con el parser oficial de Cucumber, sin ejecutar pasos
npm run bdd                 # 3. ejecución completa
```

1. **`npm run bdd:validar`** comprueba la primera línea `# language: es`, que no haya palabras clave en inglés, un `@BDD-` único por escenario, al menos un `Entonces`, que cada `<marcador>` tenga columna en sus `Ejemplos`, que cada `@CA-` exista en las HU y qué criterios quedan sin escenario. Sale con código 1 si encuentra errores.
2. **`npm run bdd:dry`** (perfil `estructura`) analiza todos los `.feature` con `@cucumber/gherkin`, cuenta escenarios y pasos y lista los pasos sin definición en `reports/pasos-sin-definir.txt`. Termina con código 0.
3. **`npm run bdd`** ejecuta los escenarios y genera `reports/cucumber-report.html`. Mientras no existan definiciones de pasos, todos quedan *undefined* y Cucumber termina con código 1, que es el comportamiento esperado en esta etapa.

Para ejecutar solo una parte: `npx cucumber-js --tags "@HU-011"`.

## Resultado de la ejecución (09/12/2026, Cucumber 13.3.0, Node 22.23)

| Comando | Resultado |
|---|---|
| `npm run bdd:validar` | 22 archivos, 176 escenarios, 60 esquemas, 230 filas; **0 errores**; 306/307 CA cubiertos (CA-016-06 bloqueado por H-04) |
| `npm run bdd:dry` | **346 escenarios (346 undefined), 2039 pasos (2039 undefined)**; 0 errores de sintaxis; código 0 |
| `npm run bdd` | 346 escenarios *undefined*; código 1 (faltan definiciones de pasos) |

Cucumber cuenta 332 escenarios porque expande cada fila de `Ejemplos`: 116 escenarios simples + 230 filas de los 60 esquemas.

Los escenarios de `mejoras.feature` tienen además pruebas automatizadas equivalentes en PHPUnit (`05_APP/backend/tests/Feature/Mejoras/`), que pasan.

## Estado de los artefactos

| Artefacto | Estado |
|---|---|
| 22 archivos `.feature`, 176 escenarios | GENERADO |
| Estructura, IDs, marcadores y referencias a CA | VALIDADO (`validar_bdd.py`, 0 errores) |
| Sintaxis con el parser oficial de Cucumber | VALIDADO (dry-run, 0 errores) |
| Ejecución con Cucumber | EJECUTADO: todos los pasos *undefined* |
| Definiciones de pasos | PENDIENTE |
| Cobertura documental | 29/29 RF · 306/307 CA |

## Siguiente paso: definiciones de pasos

Para que los escenarios pasen de *undefined* a verdes o rojos hace falta escribir las definiciones en `features/step_definitions/`. Hay dos caminos posibles:

- **@cucumber/cucumber + Playwright (JavaScript)**, contra el frontend y la API levantados en un entorno de pruebas. Es el camino ya configurado en este repositorio.
- **Behat (PHP)** sobre el backend Laravel. Lee estos mismos `.feature` y permite preparar datos con factories y transacciones.

En ambos casos hace falta:

- **Base de datos de pruebas** creada con `database/schema.sql` y `database/seed.sql` (los nombres del seed coinciden con los de los escenarios: `mgarcia`, `lpaz`, `crios`, `jperez`, Centro Sur, Pediatría…).
- **Reloj controlable** para los escenarios con hora fija (por ejemplo, `Carbon::setTestNow` o un endpoint de pruebas).
- **Doble de prueba del correo** para HU-024.
- **Forma de inyectar fallos** para los escenarios `@tecnico`.
