<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/** El contrato docs/arquitectura/openapi.yaml y las rutas reales no pueden separarse. */
class ContratoApiTest extends TestCase
{
    #[Test]
    public function el_contrato_describe_exactamente_las_rutas_de_la_api(): void
    {
        $reales = collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($r) => str_starts_with($r->uri(), 'api/'))
            ->flatMap(fn ($r) => collect($r->methods())->reject(fn ($m) => $m === 'HEAD')->map(fn ($m) => $m.' '.substr($r->uri(), 3)))
            ->sort()->values()->all();

        $this->assertSame($reales, $this->delContrato());
    }

    /** @return list<string> Lee solo las claves «/ruta:» y «metodo:» de la sección paths. */
    private function delContrato(): array
    {
        $operaciones = [];
        $ruta = null;
        foreach (file(dirname(base_path(), 2).'/docs/arquitectura/openapi.yaml', FILE_IGNORE_NEW_LINES) as $linea) {
            if (preg_match('#^  (/\S*):$#', $linea, $m)) {
                $ruta = $m[1];
            } elseif ($ruta !== null && preg_match('#^    (get|post|put|patch|delete):$#', $linea, $m)) {
                $operaciones[] = strtoupper($m[1]).' '.$ruta;
            } elseif (preg_match('#^\S#', $linea)) {
                $ruta = null;
            }
        }
        sort($operaciones);

        return $operaciones;
    }
}
