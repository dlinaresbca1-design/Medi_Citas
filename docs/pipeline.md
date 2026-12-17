# Pipeline CI/CD

Definido en [`.github/workflows/ci.yml`](../.github/workflows/ci.yml). Corre en cada push y en cada pull request hacia `main`.

```mermaid
flowchart LR
    A["Compilación y pruebas<br/>1 dependencias y build<br/>2 unitarias, integración, BDD y E2E<br/>3 cobertura y carga"] --> C
    B["Seguridad y calidad estática<br/>4 Semgrep, npm audit, Gitleaks<br/>5 duplicación, complejidad<br/>alcance de los agentes"] --> C
    C{"Puerta de calidad<br/>umbrales.json"} -->|Aprobada| D["Imagen Docker y DAST<br/>6 build y Trivy<br/>7 OWASP ZAP"]
    C -->|Rechazada| X["No se integra"]
    D --> E["Aprobación humana y merge"]
```

## Qué bloquea la integración

| Paso | Bloquea si |
|---|---|
| Pruebas, BDD, E2E | Falla una sola |
| Puerta de calidad | Una métrica incumple [`umbrales.json`](calidad/umbrales.json) o falta |
| Gitleaks | Hay un secreto en cualquier commit del historial |
| Alcance de agentes | Un agente escribió fuera de su carpeta o un prompt no está sincronizado |
| ZAP | Falta una cabecera de seguridad, hay CORS abierto o se filtran errores ([`reglas.tsv`](../.zap/reglas.tsv)) |

Trivy solo informa: sus hallazgos suelen estar en la imagen base y se resuelven actualizándola.

En lugar de SonarQube se usa `puerta_calidad.py` con jscpd (duplicación), Lizard (complejidad), Pint (estilo) y PHPUnit (cobertura). Así no hace falta guardar un token externo y el agente de calidad decide con las mismas cifras que el pipeline.

## Proteger `main` en GitHub

*Settings → Rules → Rulesets → New branch ruleset*:

1. Nombre `main`, estado **Active** y, en *Target branches*, **Include default branch**.
2. Marca **Require a pull request before merging**.
3. Marca **Require status checks to pass** y agrega `Puerta de calidad` e `Imagen Docker y DAST`. Aparecen en la lista después de la primera ejecución.
4. Marca **Block force pushes** y guarda.
