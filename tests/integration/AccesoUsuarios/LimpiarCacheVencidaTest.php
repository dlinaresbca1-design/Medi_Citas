<?php

namespace Tests\Feature\AccesoUsuarios;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** HU-001 — Las filas vencidas de la caché se borran cada día. */
class LimpiarCacheVencidaTest extends TestCase
{
    use RefreshDatabase;

    public function test_borra_solo_las_filas_vencidas(): void
    {
        $this->freezeSecond();
        $cache = Cache::store('database');
        $cache->put('vieja', 1, 60);
        $cache->put('vigente', 2, 7200);
        $cache->lock('candado-viejo', 60)->get();
        $cache->lock('candado-vigente', 7200)->get();
        $this->travel(1)->hours();

        $this->artisan('cache:limpiar-vencida')->expectsOutput('Filas vencidas borradas: 2')->assertSuccessful();

        $this->assertSame(2, $cache->get('vigente'));
        $this->assertSame([1, 1], [DB::table('cache')->count(), DB::table('cache_locks')->count()]);
    }

    public function test_esta_programada_una_vez_al_dia(): void
    {
        $tareas = collect($this->app->make(Schedule::class)->events())
            ->filter(fn ($tarea) => str_contains((string) $tarea->command, 'cache:limpiar-vencida'));

        $this->assertSame(['0 3 * * *'], $tareas->pluck('expression')->values()->all());
    }
}
