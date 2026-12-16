# HU-003 · 5. Agente desarrollador, corrección · commit 4fd404d

| Motivo del rechazo | Corrección |
|---|---|
| Alcance: `README.md` | Historial de la rama rehecho sin ese archivo: `4a55e99` reemplaza a `d4ba261`. `alcance.py` pasa |
| ALTA: la siembra fallaba tras la fusión | Merge de `proyecto-final`, que ya pasa las cinco variables. `migrate:fresh --seed` termina con código 0 |
| BAJA: mensaje en inglés | «El campo contraseña debe ser un texto.» |
| BAJA: un hash se guardaba tal cual | Se rechaza con `Hash::isHashed()` |

PHPUnit: 241 pruebas, 1109 aserciones. BDD `@HU-003`: 19 de 19. Docker y Playwright: NO EJECUTADO.
Señaló además un archivo `actionlint_py-1.7.12.25.tar.gz` subido por error a `proyecto-final` (quitado en 13a38ad) y que otras rutas siguen aceptando un hash como contraseña.
