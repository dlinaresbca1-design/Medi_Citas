<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Feriado;
use App\Services\FeriadoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Feriados de Bolivia (RF-29, HU-029), solo Administrador.
 * Muestra el calendario efectivo de un año y permite registrar los cambios
 * que decreta el Gobierno: un feriado adicional o la anulación de un feriado
 * calculado (traslado). Los cambios no se eliminan: se desactivan (BR-008).
 */
class FeriadoController extends Controller
{
    public function __construct(private FeriadoService $servicio) {}

    public function index(Request $request): JsonResponse
    {
        $anio = (int) ($request->validate(['anio' => ['nullable', 'integer', 'between:2000,2100']])['anio'] ?? now()->year);

        $cambios = Feriado::whereDate('fecha', '>=', "{$anio}-01-01")->whereDate('fecha', '<=', "{$anio}-12-31")
            ->orderBy('fecha')->orderBy('id')->get();

        return response()->json([
            'anio' => $anio,
            'departamento' => config('feriados.departamento'),
            'feriados' => collect($this->servicio->delAnio($anio))
                ->map(fn ($f, $fecha) => ['fecha' => $fecha] + $f + ['citas_confirmadas' => $this->citasDe($fecha)])
                ->values(),
            'cambios' => $cambios->map(fn (Feriado $f) => $this->datos($f)),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate(
            [
                'fecha' => ['required', 'date_format:Y-m-d'],
                'nombre' => ['required', 'string', 'max:150'],
                'tipo' => ['required', 'in:'.Feriado::ADICIONAL.','.Feriado::ANULADO],
                'norma' => ['nullable', 'string', 'max:100'],
            ],
            [
                'fecha.required' => 'Indique la fecha.',
                'nombre.required' => 'Indique el nombre del feriado o el motivo del cambio.',
                'tipo.in' => 'El tipo debe ser «adicional» o «anulado».',
            ]
        );

        if (Feriado::vigentes()->whereDate('fecha', $datos['fecha'])->exists()) {
            throw ValidationException::withMessages(['fecha' => 'Ya hay un cambio vigente para esa fecha. Desactívelo primero.']);
        }
        $calculado = array_key_exists($datos['fecha'], $this->servicio->calculados((int) substr($datos['fecha'], 0, 4)));
        if ($datos['tipo'] === Feriado::ANULADO && ! $calculado) {
            throw ValidationException::withMessages(['fecha' => 'Esa fecha no es un feriado de ley: no hay nada que anular.']);
        }
        if ($datos['tipo'] === Feriado::ADICIONAL && $calculado) {
            throw ValidationException::withMessages(['fecha' => 'Esa fecha ya es feriado por ley.']);
        }

        $feriado = Feriado::create($datos + ['estado' => true, 'user_id' => $request->user()->id]);
        $citas = $datos['tipo'] === Feriado::ADICIONAL ? $this->citasDe($datos['fecha']) : 0;

        return response()->json([
            'message' => $citas > 0
                ? "Feriado registrado. Atención: hay {$citas} cita(s) confirmada(s) ese día; el Personal administrativo debe reprogramarlas o cancelarlas."
                : 'Cambio registrado.',
            'data' => $this->datos($feriado),
        ], 201);
    }

    public function cambiarEstado(Request $request, Feriado $feriado): JsonResponse
    {
        $estado = $request->validate(['estado' => ['required', 'boolean']])['estado'];

        if ($estado && Feriado::vigentes()->whereDate('fecha', $feriado->fecha)->whereKeyNot($feriado->id)->exists()) {
            throw ValidationException::withMessages(['estado' => 'Ya hay otro cambio vigente para esa fecha.']);
        }

        $feriado->update(['estado' => (bool) $estado]);

        return response()->json(['message' => $estado ? 'Cambio activado.' : 'Cambio desactivado.', 'data' => $this->datos($feriado)]);
    }

    private function citasDe(string $fecha): int
    {
        return Cita::confirmadas()->whereDate('fecha', $fecha)->count();
    }

    private function datos(Feriado $f): array
    {
        return [
            'id' => $f->id,
            'fecha' => $f->fecha->toDateString(),
            'nombre' => $f->nombre,
            'tipo' => $f->tipo,
            'norma' => $f->norma,
            'estado' => $f->estado,
        ];
    }
}
