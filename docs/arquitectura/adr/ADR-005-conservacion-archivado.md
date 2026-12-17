# ADR-005: Desactivar y marcar en lugar de borrar o mover

- **Estado:** Aceptada
- **Documentada:** 15/12/2026

## Contexto

Los registros se conservan 10 años (CON-08), nada se elimina (BR-008) y las citas con más de un año dejan de aparecer en las consultas (RF-25).

## Decisión

No existe ninguna ruta `DELETE`. Usuarios y catálogos tienen una columna `estado`. El archivado pone una fecha en `citas.archivado_en`, y todas las consultas usan el filtro `noArchivadas()`. Las claves foráneas son `ON DELETE RESTRICT`.

## Alternativas consideradas

| Alternativa | Por qué no |
|---|---|
| Tabla histórica aparte | Mover citas y atenciones entre tablas puede dejar datos a medias y duplica el esquema. |
| Soft deletes de Laravel | Mezcla «eliminado» con «archivado», y BR-008 no permite eliminar. |

## Consecuencias

**A favor**

- El archivado es una sola sentencia: es atómico y se puede repetir sin efectos.

**En contra**

- La tabla `citas` crece durante 10 años; un índice parcial sobre las no archivadas mantiene el rendimiento.
- Una consulta nueva que olvide `noArchivadas()` mostraría archivadas: lo vigila `@BDD-ATH-025-03`.
