-- =====================================================================
--  MediCita — Datos de prueba realistas
--  Motor: PostgreSQL 16 o superior
--  Requiere: haber ejecutado antes database/schema.sql en una base vacía
--  Uso:      psql -U postgres -d db_MediCitas -f database/seed.sql
-- =====================================================================
--
--  Contenido
--  ---------------------------------------------------------------------
--  * 5 roles.
--  * 16 usuarios: 1 Administrador, 2 Personal administrativo, 6 Médicos,
--    1 Contabilidad y 6 Pacientes con cuenta (uno desactivado).
--  * 8 pacientes: 6 con cuenta y 2 registrados en ventanilla sin cuenta.
--  * 2 centros médicos (Centro Sur y Centro Norte) y 6 especialidades
--    (una inactiva).
--  * 6 médicos con 16 horarios semanales (uno inactivo).
--  * 22 citas en los 5 estados: confirmada, atendida, cancelada,
--    no_asistio y reprogramada, incluidas 2 reprogramaciones, 5 reservas
--    asistidas y 2 citas archivadas (más de 1 año).
--  * 8 atenciones médicas (una por cita atendida) y 2 versiones previas
--    (correcciones, RF-18).
--  * v1.3: 7 recordatorios ya enviados (RF-26) y 4 inscripciones en la
--    lista de espera, una por estado (RF-27).
--  * v1.5: cambios decretados al calendario de feriados de 2026 (DS 5521).
--    Las citas usan fechas relativas: si una semana cae en un feriado, la
--    base la acepta igual (la regla BR-014 la aplica la aplicación).
--
--  Fechas relativas
--  ---------------------------------------------------------------------
--  Las fechas se calculan a partir de la fecha en que se ejecuta el
--  script, para que las citas "futuras" sigan siendo futuras.
--  pg_temp.dia(semana, dia_iso) devuelve el día de la semana indicado
--  (1 = lunes ... 7 = domingo) de la semana actual (0), de las semanas
--  siguientes (1, 2, ...) o de las anteriores (-1, -2, ...).
--
--  Contraseña de todos los usuarios de prueba: ClavePrueba#2027
--  (se guarda solo su hash bcrypt, RNF-03). Solo para desarrollo y
--  pruebas: no cargar este script en producción.
-- =====================================================================

BEGIN;

SET client_encoding = 'UTF8';

CREATE FUNCTION pg_temp.dia(semana INT, dia_iso INT) RETURNS DATE
    LANGUAGE sql IMMUTABLE
    AS $$ SELECT (date_trunc('week', CURRENT_DATE)::date + (dia_iso - 1) + 7 * semana) $$;


-- ---------------------------------------------------------------------
-- 1. Roles (RF-02)
-- ---------------------------------------------------------------------
INSERT INTO roles (id, nombre, descripcion, created_at, updated_at) VALUES
 (1, 'Administrador',           'Gestiona usuarios, centros, especialidades, médicos y horarios. No ve información clínica.', now(), now()),
 (2, 'Personal administrativo', 'Registra pacientes y reserva, cancela o reprograma citas en su nombre.',                   now(), now()),
 (3, 'Médico',                  'Consulta su agenda y registra la atención médica o la inasistencia.',                       now(), now()),
 (4, 'Contabilidad',            'Consulta y exporta reportes.',                                                              now(), now()),
 (5, 'Paciente',                'Reserva y cancela sus citas y consulta su historial.',                                     now(), now());


-- ---------------------------------------------------------------------
-- 2. Usuarios (RF-03). Contraseña: ClavePrueba#2027
-- ---------------------------------------------------------------------
INSERT INTO users (id, rol_id, nombres, apellidos, email, telefono, username, password, estado, created_at, updated_at) VALUES
 -- Administrador: desactivado, porque la contraseña de este archivo es pública (SEC-09).
 -- El README explica cómo activarlo con una contraseña propia.
 ( 1, 1, 'Roberto',  'Choque Mamani',    'admin@medicita.bo',         '22441100', 'admin',      '$2y$12$HuFEGfOLktHrhkmmkGsqUuq5XS.i5ZbmucDee6ipksnOmXdkVogjS', FALSE, now(), now()),
 -- Personal administrativo
 ( 2, 2, 'María',    'García López',     'mgarcia@medicita.bo',       '71234501', 'mgarcia',    '$2y$12$HuFEGfOLktHrhkmmkGsqUuq5XS.i5ZbmucDee6ipksnOmXdkVogjS', TRUE,  now(), now()),
 ( 3, 2, 'Elena',    'Huanca Apaza',     'ehuanca@medicita.bo',       '71234502', 'ehuanca',    '$2y$12$HuFEGfOLktHrhkmmkGsqUuq5XS.i5ZbmucDee6ipksnOmXdkVogjS', TRUE,  now(), now()),
 -- Médicos
 ( 4, 3, 'Luis',     'Paz Rojas',        'lpaz@medicita.bo',          '72345601', 'lpaz',       '$2y$12$HuFEGfOLktHrhkmmkGsqUuq5XS.i5ZbmucDee6ipksnOmXdkVogjS', TRUE,  now(), now()),
 ( 5, 3, 'Ana',      'Rojas Vargas',     'arojas@medicita.bo',        '72345602', 'arojas',     '$2y$12$HuFEGfOLktHrhkmmkGsqUuq5XS.i5ZbmucDee6ipksnOmXdkVogjS', TRUE,  now(), now()),
 ( 6, 3, 'Jorge',    'Quispe Limachi',   'jquispe@medicita.bo',       '72345603', 'jquispe',    '$2y$12$HuFEGfOLktHrhkmmkGsqUuq5XS.i5ZbmucDee6ipksnOmXdkVogjS', TRUE,  now(), now()),
 ( 7, 3, 'Sofía',    'Mamani Callisaya', 'smamani@medicita.bo',       '72345604', 'smamani',    '$2y$12$HuFEGfOLktHrhkmmkGsqUuq5XS.i5ZbmucDee6ipksnOmXdkVogjS', TRUE,  now(), now()),
 ( 8, 3, 'Ricardo',  'Vargas Siles',     'rvargas@medicita.bo',       '72345605', 'rvargas',    '$2y$12$HuFEGfOLktHrhkmmkGsqUuq5XS.i5ZbmucDee6ipksnOmXdkVogjS', TRUE,  now(), now()),
 ( 9, 3, 'Carmen',   'Flores Aguilar',   'cflores@medicita.bo',       '72345606', 'cflores',    '$2y$12$HuFEGfOLktHrhkmmkGsqUuq5XS.i5ZbmucDee6ipksnOmXdkVogjS', TRUE,  now(), now()),
 -- Contabilidad
 (10, 4, 'Carla',    'Ríos Gutiérrez',   'crios@medicita.bo',         '73456701', 'crios',      '$2y$12$HuFEGfOLktHrhkmmkGsqUuq5XS.i5ZbmucDee6ipksnOmXdkVogjS', TRUE,  now(), now()),
 -- Pacientes con cuenta (pchavez está desactivado: no puede iniciar sesión)
 (11, 5, 'Juan',     'Pérez Condori',    'juan.perez@example.com',    '76543201', 'jperez',     '$2y$12$HuFEGfOLktHrhkmmkGsqUuq5XS.i5ZbmucDee6ipksnOmXdkVogjS', TRUE,  now(), now()),
 (12, 5, 'Lucía',    'Condori Ticona',   'lucia.condori@example.com', '76543202', 'lcondori',   '$2y$12$HuFEGfOLktHrhkmmkGsqUuq5XS.i5ZbmucDee6ipksnOmXdkVogjS', TRUE,  now(), now()),
 (13, 5, 'Marco',    'Torrez Blanco',    'marco.torrez@example.com',  '76543203', 'mtorrez',    '$2y$12$HuFEGfOLktHrhkmmkGsqUuq5XS.i5ZbmucDee6ipksnOmXdkVogjS', TRUE,  now(), now()),
 (14, 5, 'Valeria',  'Gutiérrez Mendoza','valeria.gutierrez@example.com','76543204','vgutierrez','$2y$12$HuFEGfOLktHrhkmmkGsqUuq5XS.i5ZbmucDee6ipksnOmXdkVogjS', TRUE,  now(), now()),
 (15, 5, 'Diego',    'Alanoca Quispe',   'diego.alanoca@example.com', '76543205', 'dalanoca',   '$2y$12$HuFEGfOLktHrhkmmkGsqUuq5XS.i5ZbmucDee6ipksnOmXdkVogjS', TRUE,  now(), now()),
 (16, 5, 'Patricia', 'Chávez Rocha',     'patricia.chavez@example.com','76543206','pchavez',    '$2y$12$HuFEGfOLktHrhkmmkGsqUuq5XS.i5ZbmucDee6ipksnOmXdkVogjS', FALSE, now(), now());


-- ---------------------------------------------------------------------
-- 3. Pacientes (RF-04, RF-05). Los dos últimos no tienen cuenta:
--    los registró el Personal administrativo en ventanilla (HU-005).
-- ---------------------------------------------------------------------
INSERT INTO pacientes (id, user_id, documento_identidad, nombres, apellidos, correo, telefono, estado, created_at, updated_at) VALUES
 (1, 11,   '6123456 LP', 'Juan',     'Pérez Condori',     'juan.perez@example.com',        '76543201', TRUE,  now(), now()),
 (2, 12,   '7234567 LP', 'Lucía',    'Condori Ticona',    'lucia.condori@example.com',     '76543202', TRUE,  now(), now()),
 (3, 13,   '5345678 CB', 'Marco',    'Torrez Blanco',     'marco.torrez@example.com',      '76543203', TRUE,  now(), now()),
 (4, 14,   '8456789 LP', 'Valeria',  'Gutiérrez Mendoza', 'valeria.gutierrez@example.com', '76543204', TRUE,  now(), now()),
 (5, 15,   '9567890 OR', 'Diego',    'Alanoca Quispe',    'diego.alanoca@example.com',     '76543205', TRUE,  now(), now()),
 (6, 16,   '4678901 LP', 'Patricia', 'Chávez Rocha',      'patricia.chavez@example.com',   '76543206', FALSE, now(), now()),
 (7, NULL, '3789012 LP', 'Pedro',    'Luna Mamani',       NULL,                            '22456789', TRUE,  now(), now()),
 (8, NULL, '2890123 LP', 'Rosa',     'Ticona Huanca',     'rosa.ticona@example.com',       '79876543', TRUE,  now(), now());


-- ---------------------------------------------------------------------
-- 4. Centros médicos (RF-06) y especialidades (RF-07)
-- ---------------------------------------------------------------------
INSERT INTO centros_medicos (id, nombre, direccion, telefono, estado, created_at, updated_at) VALUES
 (1, 'Centro Sur',   'Av. Ballivián N° 1250, Calacoto, La Paz', '22771000', TRUE, now(), now()),
 (2, 'Centro Norte', 'Av. Juan Pablo II N° 3400, El Alto',      '22842000', TRUE, now(), now());

INSERT INTO especialidades (id, nombre, descripcion, estado, created_at, updated_at) VALUES
 (1, 'Pediatría',        'Atención médica de niños y adolescentes.',                       TRUE,  now(), now()),
 (2, 'Cardiología',      'Diagnóstico y tratamiento de enfermedades del corazón.',          TRUE,  now(), now()),
 (3, 'Medicina General', 'Consulta general y derivación a especialistas.',                 TRUE,  now(), now()),
 (4, 'Traumatología',    'Lesiones del sistema musculoesquelético.',                       TRUE,  now(), now()),
 (5, 'Ginecología',      'Salud del sistema reproductor femenino.',                        TRUE,  now(), now()),
 (6, 'Dermatología',     'Enfermedades de la piel. Inactiva: no se ofrece por ahora.',     FALSE, now(), now());


-- ---------------------------------------------------------------------
-- 5. Médicos (RF-08): un único centro por médico (BR-004)
-- ---------------------------------------------------------------------
INSERT INTO medicos (id, user_id, especialidad_id, centro_medico_id, estado, created_at, updated_at) VALUES
 (1, 4, 1, 1, TRUE, now(), now()),   -- Luis Paz,        Pediatría,        Centro Sur
 (2, 5, 2, 1, TRUE, now(), now()),   -- Ana Rojas,       Cardiología,      Centro Sur
 (3, 6, 3, 1, TRUE, now(), now()),   -- Jorge Quispe,    Medicina General, Centro Sur
 (4, 7, 1, 2, TRUE, now(), now()),   -- Sofía Mamani,    Pediatría,        Centro Norte
 (5, 8, 4, 2, TRUE, now(), now()),   -- Ricardo Vargas,  Traumatología,    Centro Norte
 (6, 9, 5, 2, TRUE, now(), now());   -- Carmen Flores,   Ginecología,      Centro Norte


-- ---------------------------------------------------------------------
-- 6. Horarios de atención (RF-09). dia_semana: 1 = lunes ... 7 = domingo
-- ---------------------------------------------------------------------
INSERT INTO horarios_atencion (id, medico_id, dia_semana, hora_inicio, hora_fin, duracion_franja_minutos, estado, created_at, updated_at) VALUES
 -- Luis Paz: lunes a viernes 08:00-12:00, franjas de 30 min
 ( 1, 1, 1, '08:00', '12:00', 30, TRUE, now(), now()),
 ( 2, 1, 2, '08:00', '12:00', 30, TRUE, now(), now()),
 ( 3, 1, 3, '08:00', '12:00', 30, TRUE, now(), now()),
 ( 4, 1, 4, '08:00', '12:00', 30, TRUE, now(), now()),
 ( 5, 1, 5, '08:00', '12:00', 30, TRUE, now(), now()),
 -- Ana Rojas: lunes, miércoles y viernes 14:00-18:00, franjas de 30 min
 ( 6, 2, 1, '14:00', '18:00', 30, TRUE, now(), now()),
 ( 7, 2, 3, '14:00', '18:00', 30, TRUE, now(), now()),
 ( 8, 2, 5, '14:00', '18:00', 30, TRUE, now(), now()),
 -- Jorge Quispe: lunes, martes y jueves 08:00-13:00, franjas de 20 min
 ( 9, 3, 1, '08:00', '13:00', 20, TRUE, now(), now()),
 (10, 3, 2, '08:00', '13:00', 20, TRUE, now(), now()),
 (11, 3, 4, '08:00', '13:00', 20, TRUE, now(), now()),
 -- Sofía Mamani: martes y jueves 08:00-12:00
 (12, 4, 2, '08:00', '12:00', 30, TRUE, now(), now()),
 (13, 4, 4, '08:00', '12:00', 30, TRUE, now(), now()),
 -- Ricardo Vargas: miércoles 15:00-19:00
 (14, 5, 3, '15:00', '19:00', 30, TRUE, now(), now()),
 -- Carmen Flores: sábado 09:00-13:00 (inactivo: ya no atiende los sábados)
 (15, 6, 6, '09:00', '13:00', 30, FALSE, now(), now());

-- Carmen Flores: martes 09:00-13:00 (activo)
INSERT INTO horarios_atencion (id, medico_id, dia_semana, hora_inicio, hora_fin, duracion_franja_minutos, estado, created_at, updated_at) VALUES
 (16, 6, 2, '09:00', '13:00', 30, TRUE, now(), now());


-- ---------------------------------------------------------------------
-- 7. Citas (RF-11 a RF-19, RF-25)
--    user_id = quién registró la cita: el propio paciente o el Personal
--    administrativo (reserva asistida, RF-12). Los pacientes 7 y 8 no
--    tienen cuenta: todas sus citas son asistidas.
-- ---------------------------------------------------------------------
INSERT INTO citas (id, paciente_id, medico_id, especialidad_id, centro_medico_id, horario_atencion_id,
                   fecha, hora_inicio, hora_fin, motivo, estado, cita_original_id, user_id, archivado_en, created_at, updated_at) VALUES
 -- Archivadas (más de 1 año; RF-25): siguen en la base, fuera de las consultas normales
 ( 1, 1, 3, 3, 1,  9, pg_temp.dia(-60, 1), '08:00', '08:20', 'Control de presión arterial.',               'atendida',   NULL, 11, now() - INTERVAL '30 days', now() - INTERVAL '425 days', now() - INTERVAL '30 days'),
 ( 2, 2, 1, 1, 1,  3, pg_temp.dia(-58, 3), '09:00', '09:30', 'Vacunación de su hijo menor.',               'no_asistio', NULL, 12, now() - INTERVAL '30 days', now() - INTERVAL '410 days', now() - INTERVAL '30 days'),

 -- Pasadas: atendidas
 ( 3, 1, 2, 2, 1,  6, pg_temp.dia(-3, 1), '14:00', '14:30', 'Dolor en el pecho al subir escaleras.',      'atendida',   NULL, 11, NULL, now() - INTERVAL '30 days', now() - INTERVAL '21 days'),
 ( 4, 3, 3, 3, 1, 10, pg_temp.dia(-2, 2), '08:20', '08:40', 'Fiebre y dolor de garganta desde hace 3 días.','atendida',  NULL, 13, NULL, now() - INTERVAL '20 days', now() - INTERVAL '14 days'),
 ( 5, 7, 1, 1, 1,  2, pg_temp.dia(-2, 2), '10:00', '10:30', 'Control de crecimiento de su hija.',         'atendida',   NULL,  2, NULL, now() - INTERVAL '18 days', now() - INTERVAL '14 days'),
 ( 6, 4, 6, 5, 2, 16, pg_temp.dia(-1, 2), '09:00', '09:30', 'Control ginecológico anual.',                'atendida',   NULL, 14, NULL, now() - INTERVAL '12 days', now() - INTERVAL '7 days'),
 ( 7, 8, 5, 4, 2, 14, pg_temp.dia(-1, 3), '15:30', '16:00', 'Dolor de rodilla tras una caída.',           'atendida',   NULL,  3, NULL, now() - INTERVAL '10 days', now() - INTERVAL '6 days'),

 -- Pasadas: no asistió, cancelada y reprogramada
 ( 8, 5, 3, 3, 1, 11, pg_temp.dia(-1, 4), '11:00', '11:20', 'Chequeo general.',                           'no_asistio', NULL, 15, NULL, now() - INTERVAL '9 days',  now() - INTERVAL '5 days'),
 ( 9, 2, 4, 1, 2, 12, pg_temp.dia(-1, 2), '08:30', '09:00', 'Tos persistente de su hijo.',                'cancelada',  NULL, 12, NULL, now() - INTERVAL '10 days', now() - INTERVAL '8 days'),
 (10, 3, 2, 2, 1,  7, pg_temp.dia(-1, 3), '16:00', '16:30', 'Revisión de electrocardiograma.',            'reprogramada', NULL, 13, NULL, now() - INTERVAL '12 days', now() - INTERVAL '9 days'),
 (11, 3, 2, 2, 1,  8, pg_temp.dia(-1, 5), '15:00', '15:30', 'Revisión de electrocardiograma.',            'atendida',   10, 13, NULL, now() - INTERVAL '9 days',  now() - INTERVAL '3 days'),
 (12, 6, 3, 3, 1,  9, pg_temp.dia(-2, 1), '09:00', '09:20', 'Dolor de cabeza frecuente.',                 'atendida',   NULL, 16, NULL, now() - INTERVAL '20 days', now() - INTERVAL '14 days'),

 -- Futuras: confirmadas (reservadas por el paciente y asistidas)
 (13, 1, 1, 1, 1,  1, pg_temp.dia(1, 1), '08:00', '08:30', 'Control pediátrico de su hijo.',             'confirmada', NULL, 11, NULL, now() - INTERVAL '2 days', now() - INTERVAL '2 days'),
 (14, 2, 2, 2, 1,  7, pg_temp.dia(1, 3), '14:30', '15:00', 'Palpitaciones ocasionales.',                 'confirmada', NULL, 12, NULL, now() - INTERVAL '1 day',  now() - INTERVAL '1 day'),
 (15, 7, 3, 3, 1, 10, pg_temp.dia(1, 2), '10:00', '10:20', 'Renovación de receta para hipertensión.',    'confirmada', NULL,  2, NULL, now() - INTERVAL '1 day',  now() - INTERVAL '1 day'),
 (16, 8, 6, 5, 2, 16, pg_temp.dia(2, 2), '11:00', '11:30', 'Consulta por dolor abdominal.',              'confirmada', NULL,  3, NULL, now(),                     now()),
 (17, 5, 5, 4, 2, 14, pg_temp.dia(1, 3), '17:00', '17:30', 'Dolor lumbar al levantar peso.',             'confirmada', NULL, 15, NULL, now(),                     now()),
 (18, 4, 4, 1, 2, 13, pg_temp.dia(2, 4), '09:00', '09:30', 'Primera consulta de su recién nacido.',      'confirmada', NULL, 14, NULL, now(),                     now()),

 -- Futuras: cancelada y reprogramada (la original queda como historial)
 (19, 3, 3, 3, 1, 11, pg_temp.dia(1, 4), '12:00', '12:20', 'Resultados de laboratorio.',                 'cancelada',  NULL, 13, NULL, now() - INTERVAL '3 days', now() - INTERVAL '1 day'),
 (20, 1, 2, 2, 1,  6, pg_temp.dia(1, 1), '15:00', '15:30', 'Control posterior a la consulta cardiológica.','reprogramada', NULL, 11, NULL, now() - INTERVAL '5 days', now() - INTERVAL '1 day'),
 (21, 1, 2, 2, 1,  8, pg_temp.dia(2, 5), '15:00', '15:30', 'Control posterior a la consulta cardiológica.','confirmada', 20,   2, NULL, now() - INTERVAL '1 day', now() - INTERVAL '1 day'),

 -- Futura: otra confirmada de Luis Paz, en otro día y franja
 (22, 3, 1, 1, 1,  5, pg_temp.dia(1, 5), '11:30', '12:00', 'Dolor de oído de su hija.',                  'confirmada', NULL, 13, NULL, now(),                     now());


-- ---------------------------------------------------------------------
-- 8. Atenciones médicas (RF-18): solo citas atendidas
-- ---------------------------------------------------------------------
INSERT INTO atenciones (id, cita_id, diagnostico, receta, indicaciones, examenes_solicitados, requiere_proxima_visita, user_id, created_at, updated_at) VALUES
 (1,  1, 'Hipertensión arterial estadio 1.',             'Losartán 50 mg, 1 tableta cada 24 h.',          'Dieta baja en sal y caminata de 30 min diarios.', NULL,                                 TRUE,  6, now() - INTERVAL '425 days', now() - INTERVAL '425 days'),
 (2,  3, 'Angina estable de esfuerzo, en estudio.',      'Ácido acetilsalicílico 100 mg cada 24 h.',      'Evitar esfuerzos intensos hasta el control.',     'Electrocardiograma de esfuerzo; perfil lipídico.', TRUE,  5, now() - INTERVAL '21 days', now() - INTERVAL '20 days'),
 (3,  4, 'Faringoamigdalitis bacteriana.',               'Amoxicilina 500 mg cada 8 h por 7 días.',       'Líquidos abundantes y reposo 2 días.',            NULL,                                 FALSE, 6, now() - INTERVAL '14 days', now() - INTERVAL '14 days'),
 (4,  5, 'Niña sana, crecimiento acorde a su edad.',     NULL,                                            'Continuar con alimentación complementaria.',      NULL,                                 FALSE, 4, now() - INTERVAL '14 days', now() - INTERVAL '14 days'),
 (5,  6, 'Control ginecológico sin hallazgos.',          NULL,                                            'Repetir el control en un año.',                   'Papanicolaou.',                      FALSE, 9, now() - INTERVAL '7 days',  now() - INTERVAL '7 days'),
 (6,  7, 'Esguince de rodilla derecha grado I.',         'Ibuprofeno 400 mg cada 8 h por 5 días.',        'Reposo relativo, hielo 20 min 3 veces al día.',   'Radiografía de rodilla.',            TRUE,  8, now() - INTERVAL '6 days',  now() - INTERVAL '5 days'),
 (7, 11, 'Electrocardiograma dentro de parámetros normales.', NULL,                                       'Mantener actividad física moderada.',             NULL,                                 FALSE, 5, now() - INTERVAL '3 days',  now() - INTERVAL '3 days'),
 (8, 12, 'Cefalea tensional.',                           'Paracetamol 500 mg cada 8 h si hay dolor.',     'Dormir 7 a 8 horas y pausas frente a pantallas.', NULL,                                 FALSE, 6, now() - INTERVAL '14 days', now() - INTERVAL '14 days');

-- Versiones previas (RF-18, RNF-07): antes de cada corrección se guarda el
-- contenido anterior. La atención 2 se corrigió una vez y la 6 también.
INSERT INTO atencion_versiones (id, atencion_id, version, diagnostico, receta, indicaciones, examenes_solicitados, requiere_proxima_visita, user_id, created_at) VALUES
 (1, 2, 1, 'Dolor torácico en estudio.',            'Ácido acetilsalicílico 100 mg cada 24 h.', 'Evitar esfuerzos intensos.',        'Electrocardiograma de esfuerzo.', TRUE, 5, now() - INTERVAL '21 days'),
 (2, 6, 1, 'Contusión de rodilla derecha.',          'Ibuprofeno 400 mg cada 8 h por 5 días.',   'Reposo relativo y hielo local.',    NULL,                              FALSE, 8, now() - INTERVAL '6 days');


-- ---------------------------------------------------------------------
-- 9. Mejoras v1.3
--    RF-26: las citas pasadas cuyo paciente tiene correo ya recibieron el
--    recordatorio a las 18:00 del día anterior.
--    RF-27: lista de espera, una inscripción por estado.
-- ---------------------------------------------------------------------
UPDATE citas SET recordatorio_enviado_en = (fecha - 1) + TIME '18:00'
WHERE id IN (3, 4, 6, 7, 8, 11, 12);

INSERT INTO lista_espera (id, paciente_id, medico_id, fecha, estado, avisado_en, user_id, created_at, updated_at) VALUES
 -- Lucía espera una franja con Ana Rojas (Cardiología) el miércoles de la próxima semana
 (1, 2, 2, pg_temp.dia(1, 3), 'activa',    NULL,                       12, now() - INTERVAL '2 days', now() - INTERVAL '2 days'),
 -- Diego fue avisado cuando se canceló la cita 19 de Jorge Quispe (jueves próximo)
 (2, 5, 3, pg_temp.dia(1, 4), 'avisada',   now() - INTERVAL '1 day',   15, now() - INTERVAL '4 days', now() - INTERVAL '1 day'),
 -- Juan consiguió la cita 21 con Ana Rojas: su inscripción quedó cerrada
 (3, 1, 2, pg_temp.dia(2, 5), 'reservada', now() - INTERVAL '2 days',  11, now() - INTERVAL '6 days', now() - INTERVAL '1 day'),
 -- Marco se retiró de la lista de Luis Paz
 (4, 3, 1, pg_temp.dia(1, 1), 'retirada',  NULL,                       13, now() - INTERVAL '5 days', now() - INTERVAL '3 days');


-- ---------------------------------------------------------------------
-- 10. Feriados decretados (RF-29): gestión 2026, DS 5521. Los feriados del
--     DS 2750 no se cargan: los calcula la aplicación.
-- ---------------------------------------------------------------------
INSERT INTO feriados (id, fecha, nombre, tipo, norma, estado, user_id, created_at, updated_at) VALUES
 (1, DATE '2026-01-02', 'Año Nuevo (ampliación)',                                          'adicional', 'Comunicado del Ministerio de Trabajo', TRUE, 1, now(), now()),
 (2, DATE '2026-01-22', 'Día de la Creación del Estado Plurinacional (trasladado al 23/01)', 'anulado',   'DS 5521', TRUE, 1, now(), now()),
 (3, DATE '2026-01-23', 'Día de la Creación del Estado Plurinacional (traslado)',          'adicional', 'DS 5521', TRUE, 1, now(), now()),
 (4, DATE '2026-06-05', 'Feriado adicional de Corpus Christi',                             'adicional', 'DS 5521', TRUE, 1, now(), now()),
 (5, DATE '2026-08-07', 'Feriado adicional de la Independencia',                           'adicional', 'DS 5521', TRUE, 1, now(), now());


-- ---------------------------------------------------------------------
-- 11. Ajustar las secuencias de identidad después de los id explícitos
-- ---------------------------------------------------------------------
DO $$
BEGIN
    PERFORM setval(pg_get_serial_sequence('roles', 'id'),              (SELECT max(id) FROM roles));
    PERFORM setval(pg_get_serial_sequence('users', 'id'),              (SELECT max(id) FROM users));
    PERFORM setval(pg_get_serial_sequence('pacientes', 'id'),          (SELECT max(id) FROM pacientes));
    PERFORM setval(pg_get_serial_sequence('centros_medicos', 'id'),    (SELECT max(id) FROM centros_medicos));
    PERFORM setval(pg_get_serial_sequence('especialidades', 'id'),     (SELECT max(id) FROM especialidades));
    PERFORM setval(pg_get_serial_sequence('medicos', 'id'),            (SELECT max(id) FROM medicos));
    PERFORM setval(pg_get_serial_sequence('horarios_atencion', 'id'),  (SELECT max(id) FROM horarios_atencion));
    PERFORM setval(pg_get_serial_sequence('citas', 'id'),              (SELECT max(id) FROM citas));
    PERFORM setval(pg_get_serial_sequence('atenciones', 'id'),         (SELECT max(id) FROM atenciones));
    PERFORM setval(pg_get_serial_sequence('atencion_versiones', 'id'), (SELECT max(id) FROM atencion_versiones));
    PERFORM setval(pg_get_serial_sequence('lista_espera', 'id'), (SELECT max(id) FROM lista_espera));
    PERFORM setval(pg_get_serial_sequence('feriados', 'id'), (SELECT max(id) FROM feriados));
END $$;

COMMIT;

-- Comprobación rápida (opcional):
--   SELECT estado, count(*) FROM citas GROUP BY estado ORDER BY estado;
