# Pruebas BDD — MediCita

## Objetivo

Especificación de comportamiento de MediCita en Gherkin, lista para automatizar con Cucumber, con trazabilidad hacia el SRS/PRD, las historias de usuario y el modelo de datos. Generada siguiendo `04_BDD/04 agente_BDD.md` (versión 2.0).

## Fuentes analizadas (solo lectura, sin modificar)

- `02_Historias_Usuario/SRS_PRD MediCita v1.0 — VALIDADO.md`: 25 FR, 13 BR, 14 NFR.
- `02_Historias_Usuario/historias_usuario_final/HU-001 … HU-025`: 283 criterios de aceptación.
- `02_Historias_Usuario/lista_historia_usuario_final.md`: agrupación por módulos.
- `ER BD/modelo_entidad_relacion.svg` y `ER BD/database.sql`: nombres de tablas, estados y restricciones.

Las copias del SRS en `01_PRD` y `ER BD`, y las HU en `ER BD/historias_usuario_final`, son idénticas byte a byte a las de `02_Historias_Usuario`, así que no hay conflicto de versiones.

## Estructura

```text
docs/pruebas/bdd/
├── README.md                      este archivo
├── BDD_GHERKIN.md                 índice y síntesis de la especificación
├── MATRIZ_TRAZABILIDAD_BDD.md     FR/HU/CA/BR/NFR → escenarios y estado de cobertura
├── CASOS_PRUEBA_BDD.md            un caso de prueba por escenario
├── HALLAZGOS_BDD.md               ambigüedades, contradicciones y preguntas
├── HISTORIAL_CAMBIOS_BDD.md       registro de esta generación
├── herramientas/
│   └── validar_bdd.py             validador estructural y extractor de trazabilidad
└── features/
    ├── accesos_usuarios/          HU-001, 002, 003, 024
    ├── pacientes/                 HU-004, 005
    ├── catalogos_disponibilidad/  HU-006 a 010
    ├── citas/                     HU-011 a 016
    ├── atencion_historial/        HU-017 a 020, 025
    ├── reportes/                  HU-021 a 023
    └── transversal/               BR-008 y NFR-002 (criterios comunes a varias HU)
```

## Convenciones

Detalladas en `BDD_GHERKIN.md` sección 5. En resumen:

- **Idioma:** Gherkin en español (`# language: es`), sin mezclar palabras clave en inglés.
- **Identificadores:** `BDD-<MÓDULO>-<HU>-<nn>` para escenarios y `CP-<MÓDULO>-<HU>-<nn>` para casos de prueba.
- **Etiquetas:** de trazabilidad (`@HU-…`, `@FR-…`, `@CA-…`, `@BR-…`, `@NFR-…`), de tipo y de prioridad. `@pendiente-validacion` marca los escenarios que dependen de un supuesto.

Filtrar con Cucumber, por ejemplo:

```text
--tags "@HU-011"
--tags "@BR-001"
--tags "@prioridad-alta and not @pendiente-validacion"
--tags "not @no-funcional and not @tecnico"
```

## Procedimiento de validación

1. **Estructura y trazabilidad (disponible ahora):**

   ```bash
   python3 herramientas/validar_bdd.py . ../../../../02_Historias_Usuario/historias_usuario_final
   ```

   El script comprueba:
   - la primera línea `# language: es` y que no haya palabras clave en inglés;
   - un `@BDD-` único por escenario y al menos un `Entonces`;
   - que cada `<marcador>` de un esquema tenga columna en todos sus `Ejemplos`;
   - que todas las filas de una tabla tengan el mismo número de celdas;
   - que cada etiqueta `@CA-` exista en las HU;
   - qué criterios de aceptación quedan sin escenario.

   Sale con código 1 si encuentra errores. **No sustituye al parser oficial de Cucumber.**
2. **Sintaxis oficial (pendiente):** con Node disponible, ejecutar `npx @cucumber/cucumber --dry-run` sobre `features/`. Detecta escenarios sin definiciones de pasos y errores del parser `@cucumber/gherkin`.
3. **Ejecución (pendiente):** requiere definiciones de pasos contra la aplicación real (ver más abajo).

## Estado de los artefactos (02/12/2026)

| Artefacto | Estado |
|---|---|
| 20 archivos `.feature`, 153 escenarios (55 esquemas, 216 filas de Ejemplos) | GENERADO |
| Estructura, unicidad de IDs, marcadores y referencias a CA | VALIDADO (validador propio, 0 errores) |
| Sintaxis con el parser oficial de Cucumber | PENDIENTE |
| Definiciones de pasos | PENDIENTE (no generadas) |
| Ejecución de escenarios | NO EJECUTADO |
| Cobertura documental | 25/25 FR · 282/283 CA (CA-016-06 BLOQUEADO) |

## Integración con Cucumber (siguiente paso, no realizado)

El proyecto no tiene Cucumber ni Behat configurados:

- `backend`: Laravel 13, PHPUnit 12, PostgreSQL (`DB_CONNECTION=pgsql`).
- `frontend`: Quasar 2 / Vue 3, sin pruebas (`"test": "echo \"No test specified\""`).

Hay dos caminos posibles, y la decisión es del equipo:

- **Behat (PHP)** sobre el backend Laravel. Lee estos mismos `.feature` y permite preparar datos con factories y transacciones de la base de pruebas.
- **@cucumber/cucumber + Playwright (JavaScript)** contra el frontend y la API desplegados en un entorno de pruebas.

En ambos casos hace falta:

- **Reloj controlable** para los escenarios con hora fija (por ejemplo, `Carbon::setTestNow` o un endpoint de pruebas).
- **Base de datos de pruebas** creada con `ER BD/database.sql` o con las migraciones equivalentes.
- **Doble de prueba del correo** para HU-024.
- **Forma de inyectar fallos** para los escenarios `@tecnico`.

No se instaló ninguna dependencia ni se modificó la configuración del proyecto.
