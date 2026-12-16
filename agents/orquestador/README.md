# Orquestador

Es la sesión principal de Claude Code. Coordina, pero no revisa ni aprueba.

**Hace**

1. Crea una rama y un *worktree* por historia, con su propia base de datos, para que los agentes no se estorben.
2. Encarga al desarrollador la historia con sus criterios de aceptación.
3. Ejecuta `alcance.py` sobre la rama.
4. Encarga la revisión a pruebas, seguridad y calidad. Cada encargo dice el commit exacto y que no hay un resultado esperado.
5. Si uno rechaza, devuelve su veredicto completo al desarrollador y repite la revisión sobre el commit nuevo.
6. Guarda cada veredicto en `evidencia/agentes/<HU>/`.

**No puede**

- Cambiar un veredicto ni resumirlo de forma que pierda un hallazgo.
- Integrar en `main` o publicar en GitHub sin la aprobación del estudiante.
- Aceptar un riesgo.

**Plantilla de encargo a un revisor**

```text
Revisa la rama agente/hu-0xx, commit <hash>, comparada con <base>.
Criterios de aceptación: …
El veredicto debe ser tuyo y honesto: no hay un resultado esperado.
```
