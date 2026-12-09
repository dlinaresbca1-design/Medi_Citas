<?php

namespace App\Http\Controllers;

use App\Http\Requests\AtencionRequest;
use App\Models\Cita;
use App\Services\AtencionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * Agenda del médico (HU-017), con resumen del día y siguiente paciente
 * (mejora "agenda del día"), registro de la atención (HU-018) e
 * inasistencia (HU-019). Solo rol Médico, y solo sobre sus propias citas.
 */
class AgendaController extends Controller
{
    public function __construct(private AtencionService $servicio) {}

    public function index(Request $request): JsonResponse
    {
        $fecha = $request->validate(['fecha' => ['nullable', 'date_format:Y-m-d']], ['fecha.date_format' => 'La fecha no es válida.'])['fecha']
            ?? now()->toDateString();

        $medico = AtencionService::medicoDe($request->user());
        abort_if($medico === null, 404, 'Su usuario no tiene una agenda asociada. Pida al Administrador que lo registre como médico.');

        $citas = Cita::with(['paciente', 'atencion'])
            ->noArchivadas()
            ->where('medico_id', $medico->id)
            ->whereDate('fecha', $fecha)
            ->orderBy('hora_inicio')
            ->get();

        // Mejora "agenda del día": resumen y siguiente paciente por atender.
        $porEstado = $citas->countBy('estado');
        $siguiente = $fecha < now()->toDateString() ? null : $citas
            ->where('estado', Cita::CONFIRMADA)
            ->first(fn (Cita $c) => $fecha > now()->toDateString()
                || substr($c->hora_fin, 0, 5) > now()->format('H:i'));

        return response()->json([
            'fecha' => $fecha,
            'es_hoy' => $fecha === now()->toDateString(),
            'resumen' => [
                'total' => $citas->count(),
                'por_atender' => $porEstado[Cita::CONFIRMADA] ?? 0,
                'atendidas' => $porEstado[Cita::ATENDIDA] ?? 0,
                'no_asistio' => $porEstado[Cita::NO_ASISTIO] ?? 0,
                'canceladas' => ($porEstado[Cita::CANCELADA] ?? 0) + ($porEstado[Cita::REPROGRAMADA] ?? 0),
            ],
            'siguiente_id' => $siguiente?->id,
            'medico' => ['id' => $medico->id, 'nombre_completo' => $medico->load('user')->nombreCompleto()],
            'data' => $citas->map(fn (Cita $c) => [
                'id' => $c->id,
                'hora_inicio' => substr($c->hora_inicio, 0, 5),
                'hora_fin' => substr($c->hora_fin, 0, 5),
                'paciente' => trim($c->paciente->nombres.' '.$c->paciente->apellidos),
                'documento_identidad' => $c->paciente->documento_identidad,
                'motivo' => $c->motivo,
                'estado' => $c->estado,
                'estado_texto' => Cita::ESTADOS[$c->estado] ?? $c->estado,
                'tiene_atencion' => $c->atencion !== null,
                // HU-017 CA-07: desde una cita Confirmada que ya comenzó se registra atención o inasistencia.
                'puede_registrar' => $c->estado === Cita::CONFIRMADA && $c->yaComenzo(),
            ]),
            'mensaje' => $citas->isEmpty() ? 'No tiene citas para esta fecha.' : null,
        ]);
    }

    /** Información clínica vigente y versiones anteriores (solo el médico de la cita, BR-011). */
    public function verAtencion(Request $request, Cita $cita): JsonResponse
    {
        $this->servicio->exigirPropia($cita, $request->user());
        abort_if($cita->archivado_en !== null || $cita->atencion === null, 404, 'Esta cita no tiene atención registrada.');

        return response()->json(['data' => AtencionService::datosAtencion($cita->atencion->load('registradaPor'), true)]);
    }

    public function registrarAtencion(AtencionRequest $request, Cita $cita): JsonResponse
    {
        $atencion = $this->servicio->registrar($cita, $request->user(), $request->validated());

        return response()->json([
            'message' => 'Atención registrada. La cita quedó Atendida.',
            'data' => AtencionService::datosAtencion($atencion->load('registradaPor')),
        ], 201);
    }

    public function corregirAtencion(AtencionRequest $request, Cita $cita): JsonResponse
    {
        $atencion = $this->servicio->corregir($cita, $request->user(), $request->validated());

        return response()->json([
            'message' => 'Atención corregida. Se conservó el registro anterior.',
            'data' => AtencionService::datosAtencion($atencion->load('registradaPor'), true),
        ]);
    }

    public function marcarInasistencia(Request $request, Cita $cita): JsonResponse
    {
        $cita = $this->servicio->marcarInasistencia($cita, $request->user());

        return response()->json([
            'message' => 'Cita marcada como No asistió.',
            'data' => ['id' => $cita->id, 'estado' => $cita->estado, 'estado_texto' => Cita::ESTADOS[$cita->estado]],
        ]);
    }
}
