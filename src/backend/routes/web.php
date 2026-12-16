<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegistroPacienteController;
use App\Http\Controllers\CentroMedicoController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\DisponibilidadController;
use App\Http\Controllers\EspecialidadController;
use App\Http\Controllers\FeriadoController;
use App\Http\Controllers\HistorialController;
use App\Http\Controllers\HorarioAtencionController;
use App\Http\Controllers\ListaEsperaController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\MisDatosController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UserController;
use App\Models\Rol;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
 * API del frontend (Quasar). Usa el grupo "web" para tener sesión y CSRF:
 * el frontend pide /api/csrf-cookie y envía la cookie XSRF-TOKEN en la
 * cabecera X-XSRF-TOKEN en cada POST/PUT/PATCH.
 *
 * Permisos por rol (RF-02): middleware "rol:<Rol>[,<Rol>...]".
 */
Route::prefix('api')->group(function () {
    // --- Público --------------------------------------------------------
    // El tercer valor de throttle separa el contador de cada ruta: sin él,
    // Laravel cuenta juntas todas las peticiones de un visitante (misma IP).
    Route::get('/csrf-cookie', [AuthController::class, 'csrf']);
    Route::get('/captcha', [AuthController::class, 'captcha'])->middleware('throttle:30,1,captcha');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1,login');

    // HU-024 Restablecer contraseña por correo
    Route::post('/password/solicitar', [PasswordResetController::class, 'solicitar'])->middleware('throttle:5,1,password-solicitar');
    Route::post('/password/restablecer', [PasswordResetController::class, 'restablecer'])->middleware('throttle:10,1,password-restablecer');

    // HU-004 Autorregistro del paciente (con captcha)
    Route::post('/registro', RegistroPacienteController::class)->middleware('throttle:10,1,registro');

    // --- Con sesión -----------------------------------------------------
    Route::middleware(['auth', 'activo'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);

        // HU-003 Gestionar usuarios (solo Administrador, BR-005).
        // Sin ruta de eliminación: los usuarios se desactivan (BR-008).
        Route::middleware('rol:'.Rol::ADMINISTRADOR)->group(function () {
            Route::get('/roles', [RolController::class, 'index']);
            Route::get('/usuarios', [UserController::class, 'index']);
            Route::post('/usuarios', [UserController::class, 'store']);
            Route::get('/usuarios/{usuario}', [UserController::class, 'show'])->whereNumber('usuario');
            Route::put('/usuarios/{usuario}', [UserController::class, 'update'])->whereNumber('usuario');
            Route::patch('/usuarios/{usuario}/estado', [UserController::class, 'cambiarEstado'])->whereNumber('usuario');

            // HU-006 a HU-009 Catálogos (solo Administrador, BR-005). Sin eliminación (BR-008).
            Route::get('/centros', [CentroMedicoController::class, 'index']);
            Route::post('/centros', [CentroMedicoController::class, 'store']);
            Route::put('/centros/{centro}', [CentroMedicoController::class, 'update'])->whereNumber('centro');
            Route::patch('/centros/{centro}/estado', [CentroMedicoController::class, 'cambiarEstado'])->whereNumber('centro');

            Route::get('/especialidades', [EspecialidadController::class, 'index']);
            Route::post('/especialidades', [EspecialidadController::class, 'store']);
            Route::put('/especialidades/{especialidad}', [EspecialidadController::class, 'update'])->whereNumber('especialidad');
            Route::patch('/especialidades/{especialidad}/estado', [EspecialidadController::class, 'cambiarEstado'])->whereNumber('especialidad');

            Route::get('/medicos', [MedicoController::class, 'index']);
            Route::get('/medicos/usuarios-disponibles', [MedicoController::class, 'usuariosDisponibles']);
            Route::post('/medicos', [MedicoController::class, 'store']);
            Route::put('/medicos/{medico}', [MedicoController::class, 'update'])->whereNumber('medico');
            Route::patch('/medicos/{medico}/estado', [MedicoController::class, 'cambiarEstado'])->whereNumber('medico');

            Route::get('/horarios', [HorarioAtencionController::class, 'index']);
            Route::post('/horarios', [HorarioAtencionController::class, 'store']);
            Route::put('/horarios/{horario}', [HorarioAtencionController::class, 'update'])->whereNumber('horario');
            Route::patch('/horarios/{horario}/estado', [HorarioAtencionController::class, 'cambiarEstado'])->whereNumber('horario');

            // HU-029 Feriados de Bolivia (RF-29): calendario y cambios decretados.
            Route::get('/feriados', [FeriadoController::class, 'index']);
            Route::post('/feriados', [FeriadoController::class, 'store']);
            Route::patch('/feriados/{feriado}/estado', [FeriadoController::class, 'cambiarEstado'])->whereNumber('feriado');
        });

        // HU-011 a HU-016 Citas.
        Route::middleware('rol:'.Rol::PACIENTE)->get('/mis-citas', [CitaController::class, 'misCitas']);
        Route::middleware('rol:'.Rol::PACIENTE.','.Rol::PERSONAL_ADMINISTRATIVO)->group(function () {
            Route::post('/citas', [CitaController::class, 'store']);
            Route::post('/citas/{cita}/cancelar', [CitaController::class, 'cancelar'])->whereNumber('cita');
        });
        // Solo el Personal administrativo reprograma; el paciente cancela y vuelve a reservar.
        Route::middleware('rol:'.Rol::PERSONAL_ADMINISTRATIVO)
            ->post('/citas/{cita}/reprogramar', [CitaController::class, 'reprogramar'])->whereNumber('cita');
        // El Administrador solo consulta (no cancela ni reprograma).
        Route::middleware('rol:'.Rol::PERSONAL_ADMINISTRATIVO.','.Rol::ADMINISTRADOR)->group(function () {
            Route::get('/citas', [CitaController::class, 'index']);
            Route::get('/citas/filtros', [CitaController::class, 'filtros']);
        });

        // HU-017 a HU-019 Agenda y atención médica (solo Médico; solo sus citas, BR-007).
        Route::middleware('rol:'.Rol::MEDICO)->prefix('agenda')->group(function () {
            Route::get('/', [AgendaController::class, 'index']);
            Route::get('/citas/{cita}/atencion', [AgendaController::class, 'verAtencion'])->whereNumber('cita');
            Route::post('/citas/{cita}/atencion', [AgendaController::class, 'registrarAtencion'])->whereNumber('cita');
            Route::put('/citas/{cita}/atencion', [AgendaController::class, 'corregirAtencion'])->whereNumber('cita');
            Route::post('/citas/{cita}/inasistencia', [AgendaController::class, 'marcarInasistencia'])->whereNumber('cita');
        });

        // HU-020 Historial de citas. No hay ninguna ruta para consultar el archivo (A-05).
        Route::middleware('rol:'.Rol::PACIENTE)->get('/historial', [HistorialController::class, 'mio']);
        Route::middleware('rol:'.Rol::MEDICO.','.Rol::ADMINISTRADOR)->group(function () {
            Route::get('/historial/pacientes', [HistorialController::class, 'pacientes']);
            Route::get('/historial/pacientes/{paciente}', [HistorialController::class, 'dePaciente'])->whereNumber('paciente');
        });

        // HU-021 a HU-023 Reportes (solo Administrador y Contabilidad, BR-012).
        Route::middleware('rol:'.Rol::ADMINISTRADOR.','.Rol::CONTABILIDAD)->prefix('reportes')->group(function () {
            Route::get('/filtros', [ReporteController::class, 'filtros']);
            Route::get('/citas', [ReporteController::class, 'citas']);
            Route::get('/citas/exportar', [ReporteController::class, 'exportarCitas']);
            Route::get('/atendidos', [ReporteController::class, 'atendidos']);
            Route::get('/atendidos/exportar', [ReporteController::class, 'exportarAtendidos']);
            Route::get('/inasistencias', [ReporteController::class, 'inasistencias']); // RF-28
        });

        // HU-010 Consultar disponibilidad (Paciente y Personal administrativo).
        Route::middleware('rol:'.Rol::PACIENTE.','.Rol::PERSONAL_ADMINISTRATIVO)->prefix('disponibilidad')->group(function () {
            Route::get('/centros', [DisponibilidadController::class, 'centros']);
            Route::get('/especialidades', [DisponibilidadController::class, 'especialidades']);
            Route::get('/medicos', [DisponibilidadController::class, 'medicos']);
            Route::get('/franjas', [DisponibilidadController::class, 'franjas']);
            Route::get('/feriados', [DisponibilidadController::class, 'feriados']); // RF-29: para el calendario
        });

        // HU-027 Lista de espera (RF-27): solo el paciente, sobre sus inscripciones.
        Route::middleware('rol:'.Rol::PACIENTE)->prefix('lista-espera')->group(function () {
            Route::get('/', [ListaEsperaController::class, 'index']);
            Route::post('/', [ListaEsperaController::class, 'store']);
            Route::post('/{listaEspera}/retirar', [ListaEsperaController::class, 'retirar'])->whereNumber('listaEspera');
        });

        // HU-004 El paciente ve y edita solo sus propios datos (BR-010).
        Route::middleware('rol:'.Rol::PACIENTE)->group(function () {
            Route::get('/mis-datos', [MisDatosController::class, 'show']);
            Route::put('/mis-datos', [MisDatosController::class, 'update']);
        });

        // HU-005 Registro asistido de pacientes (solo Personal administrativo, BR-006).
        // Sin eliminación ni desactivación (BR-008).
        Route::middleware('rol:'.Rol::PERSONAL_ADMINISTRATIVO)->group(function () {
            Route::get('/pacientes', [PacienteController::class, 'index']);
            Route::post('/pacientes', [PacienteController::class, 'store']);
            Route::get('/pacientes/{paciente}', [PacienteController::class, 'show'])->whereNumber('paciente');
            Route::put('/pacientes/{paciente}', [PacienteController::class, 'update'])->whereNumber('paciente');
            Route::post('/pacientes/{paciente}/cuenta', [PacienteController::class, 'crearCuenta'])->whereNumber('paciente');
        });
    });
});
