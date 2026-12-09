<?php

namespace App\Http\Controllers;

use App\Models\ListaEspera;
use App\Models\Paciente;
use App\Services\ListaEsperaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Lista de espera del paciente (RF-27, HU-027). Solo rol Paciente y solo
 * sus propias inscripciones (BR-010).
 */
class ListaEsperaController extends Controller
{
    public function __construct(private ListaEsperaService $servicio) {}

    public function index(Request $request): JsonResponse
    {
        $paciente = $this->miFicha($request);

        $inscripciones = ListaEspera::with(['medico.user', 'medico.especialidad', 'medico.centroMedico'])
            ->where('paciente_id', $paciente->id)
            ->whereDate('fecha', '>=', now()->subDays(30)->toDateString())
            ->orderByDesc('fecha')->orderByDesc('id')
            ->get();

        return response()->json([
            'data' => $inscripciones->map(fn (ListaEspera $l) => ListaEsperaService::datos($l)),
            'mensaje' => $inscripciones->isEmpty() ? 'No está anotado en ninguna lista de espera.' : null,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate(
            [
                'medico_id' => ['required', 'integer'],
                'fecha' => ['required', 'date_format:Y-m-d'],
            ],
            [
                'medico_id.required' => 'Seleccione el médico.',
                'fecha.required' => 'Seleccione la fecha.',
                'fecha.date_format' => 'La fecha no es válida.',
            ]
        );

        $inscripcion = $this->servicio->inscribir($this->miFicha($request), (int) $datos['medico_id'], $datos['fecha'], $request->user());

        return response()->json([
            'message' => 'Quedó anotado en la lista de espera. Le avisaremos por correo si se libera una franja.',
            'data' => ListaEsperaService::datos($inscripcion->load(['medico.user', 'medico.especialidad', 'medico.centroMedico'])),
        ], 201);
    }

    public function retirar(Request $request, ListaEspera $listaEspera): JsonResponse
    {
        $inscripcion = $this->servicio->retirar($listaEspera, $this->miFicha($request));

        return response()->json([
            'message' => 'Salió de la lista de espera.',
            'data' => ListaEsperaService::datos($inscripcion->load(['medico.user', 'medico.especialidad', 'medico.centroMedico'])),
        ]);
    }

    private function miFicha(Request $request): Paciente
    {
        $paciente = Paciente::where('user_id', $request->user()->id)->first();
        abort_if($paciente === null, 404, 'No se encontró su ficha de paciente. Acuda al personal administrativo.');

        return $paciente;
    }
}
