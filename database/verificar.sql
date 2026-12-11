-- =====================================================================
--  MediCita — Verificación de la base de datos
--  Ejecutar después de schema.sql y seed.sql:
--    psql -U postgres -d db_MediCitas -f database/verificar.sql
--  Cada prueba intenta violar una regla. Todo corre dentro de una
--  transacción que termina en ROLLBACK, así que no modifica los datos.
--  Debe mostrar solo líneas "OK" (ocho).
-- =====================================================================

\echo '== Conteo de registros'
SELECT 'roles' AS tabla, count(*) FROM roles
UNION ALL SELECT 'users', count(*) FROM users
UNION ALL SELECT 'pacientes', count(*) FROM pacientes
UNION ALL SELECT 'centros_medicos', count(*) FROM centros_medicos
UNION ALL SELECT 'especialidades', count(*) FROM especialidades
UNION ALL SELECT 'medicos', count(*) FROM medicos
UNION ALL SELECT 'horarios_atencion', count(*) FROM horarios_atencion
UNION ALL SELECT 'citas', count(*) FROM citas
UNION ALL SELECT 'atenciones', count(*) FROM atenciones
UNION ALL SELECT 'atencion_versiones', count(*) FROM atencion_versiones
UNION ALL SELECT 'lista_espera', count(*) FROM lista_espera
UNION ALL SELECT 'feriados (cambios decretados)', count(*) FROM feriados;

\echo '== Citas por estado'
SELECT estado, count(*) AS citas, count(archivado_en) AS archivadas
FROM citas GROUP BY estado ORDER BY estado;

\echo '== Reglas de negocio garantizadas por la base de datos'
BEGIN;
DO $$
DECLARE
    c citas%ROWTYPE;
BEGIN
    SELECT * INTO c FROM citas WHERE estado = 'confirmada' ORDER BY id LIMIT 1;

    -- BR-001 / CON-09: una cita confirmada por paciente y día
    BEGIN
        INSERT INTO citas (paciente_id, medico_id, especialidad_id, centro_medico_id, horario_atencion_id,
                           fecha, hora_inicio, hora_fin, motivo, user_id)
        SELECT c.paciente_id, m.id, m.especialidad_id, m.centro_medico_id, h.id,
               c.fecha, '23:00', '23:30', 'prueba', c.user_id
        FROM medicos m JOIN horarios_atencion h ON h.medico_id = m.id
        WHERE m.id <> c.medico_id LIMIT 1;
        RAISE NOTICE 'FALLA  BR-001: se aceptó una segunda cita confirmada el mismo día';
    EXCEPTION WHEN unique_violation THEN
        RAISE NOTICE 'OK     BR-001: una cita confirmada por paciente y día';
    END;

    -- BR-002 / RNF-08: sin solape de citas confirmadas del mismo médico
    BEGIN
        INSERT INTO citas (paciente_id, medico_id, especialidad_id, centro_medico_id, horario_atencion_id,
                           fecha, hora_inicio, hora_fin, motivo, user_id)
        SELECT p.id, c.medico_id, c.especialidad_id, c.centro_medico_id, c.horario_atencion_id,
               c.fecha, c.hora_inicio, c.hora_fin, 'prueba', c.user_id
        FROM pacientes p WHERE p.id <> c.paciente_id
          AND NOT EXISTS (SELECT 1 FROM citas x WHERE x.paciente_id = p.id AND x.fecha = c.fecha AND x.estado = 'confirmada')
        LIMIT 1;
        RAISE NOTICE 'FALLA  BR-002: se aceptó una cita solapada del mismo médico';
    EXCEPTION WHEN exclusion_violation THEN
        RAISE NOTICE 'OK     BR-002: sin citas solapadas del mismo médico';
    END;

    -- RF-09: sin solape de horarios activos del mismo médico y día
    BEGIN
        INSERT INTO horarios_atencion (medico_id, dia_semana, hora_inicio, hora_fin)
        SELECT medico_id, dia_semana, hora_inicio, hora_fin FROM horarios_atencion WHERE estado LIMIT 1;
        RAISE NOTICE 'FALLA  RF-09: se aceptó un horario solapado';
    EXCEPTION WHEN exclusion_violation THEN
        RAISE NOTICE 'OK     RF-09: sin horarios solapados';
    END;

    -- Estados válidos de la cita
    BEGIN
        UPDATE citas SET estado = 'pendiente' WHERE id = c.id;
        RAISE NOTICE 'FALLA  estado: se aceptó un estado inválido';
    EXCEPTION WHEN check_violation THEN
        RAISE NOTICE 'OK     estado: solo los 5 estados del SRS';
    END;

    -- BR-008: no se eliminan registros con dependencias
    BEGIN
        DELETE FROM medicos WHERE id = c.medico_id;
        RAISE NOTICE 'FALLA  BR-008: se eliminó un médico con citas';
    EXCEPTION WHEN foreign_key_violation THEN
        RAISE NOTICE 'OK     BR-008: no se eliminan registros relacionados';
    END;

    -- RF-14: una cita original genera como máximo una cita nueva
    BEGIN
        INSERT INTO citas (paciente_id, medico_id, especialidad_id, centro_medico_id, horario_atencion_id,
                           fecha, hora_inicio, hora_fin, motivo, estado, cita_original_id, user_id)
        SELECT paciente_id, medico_id, especialidad_id, centro_medico_id, horario_atencion_id,
               fecha - 7, hora_inicio, hora_fin, 'prueba', 'cancelada', cita_original_id, user_id
        FROM citas WHERE cita_original_id IS NOT NULL LIMIT 1;
        RAISE NOTICE 'FALLA  RF-14: una cita se reprogramó dos veces';
    EXCEPTION WHEN unique_violation THEN
        RAISE NOTICE 'OK     RF-14: una reprogramación por cita';
    END;

    -- RF-27: una sola inscripción vigente por paciente, médico y fecha
    BEGIN
        INSERT INTO lista_espera (paciente_id, medico_id, fecha, estado, user_id)
        SELECT paciente_id, medico_id, fecha, 'activa', user_id
        FROM lista_espera WHERE estado IN ('activa', 'avisada') LIMIT 1;
        RAISE NOTICE 'FALLA  RF-27: se aceptó una inscripción duplicada en la lista de espera';
    EXCEPTION WHEN unique_violation THEN
        RAISE NOTICE 'OK     RF-27: una inscripción vigente por paciente, médico y fecha';
    END;

    -- RF-29: un solo cambio vigente por fecha en el calendario de feriados
    BEGIN
        INSERT INTO feriados (fecha, nombre, tipo) SELECT fecha, 'duplicado', 'adicional' FROM feriados WHERE estado LIMIT 1;
        RAISE NOTICE 'FALLA  RF-29: se aceptó un segundo cambio vigente para la misma fecha';
    EXCEPTION WHEN unique_violation THEN
        RAISE NOTICE 'OK     RF-29: un cambio vigente por fecha en el calendario de feriados';
    END;
END $$;
ROLLBACK;
