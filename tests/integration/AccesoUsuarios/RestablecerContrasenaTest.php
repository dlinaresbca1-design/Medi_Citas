<?php

namespace Tests\Feature\AccesoUsuarios;

use App\Models\Rol;
use App\Models\User;
use App\Notifications\RestablecerContrasenaNotification;
use Illuminate\Contracts\Auth\PasswordBroker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

/** HU-024 — Restablecer contraseña por correo (restablecer_contrasena.feature). */
class RestablecerContrasenaTest extends TestCase
{
    use CreaUsuarios, RefreshDatabase;

    private User $usuario;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sembrarRoles();
        $this->usuario = $this->crearUsuario(Rol::PERSONAL_ADMINISTRATIVO, [
            'username' => 'mgarcia',
            'email' => 'mgarcia@medicita.bo',
        ]);
        Notification::fake();
    }

    private function solicitarYObtenerToken(): string
    {
        $this->postJson('/api/password/solicitar', ['email' => 'mgarcia@medicita.bo'])->assertOk();

        $token = null;
        Notification::assertSentTo($this->usuario, RestablecerContrasenaNotification::class,
            function (RestablecerContrasenaNotification $n) use (&$token) {
                $token = $n->token;

                return true;
            });

        return $token;
    }

    private function restablecer(string $token, string $clave = 'ClaveNueva#2027', ?string $confirmacion = null)
    {
        return $this->postJson('/api/password/restablecer', [
            'token' => $token,
            'email' => 'mgarcia@medicita.bo',
            'password' => $clave,
            'password_confirmation' => $confirmacion ?? $clave,
        ]);
    }

    /** BDD-ACC-024-01 */
    public function test_solicitud_exitosa_envia_enlace_sin_contrasena(): void
    {
        $this->postJson('/api/password/solicitar', ['email' => 'MGarcia@medicita.bo'])
            ->assertOk()->assertJsonPath('message', fn ($m) => str_starts_with($m, 'Si el correo está registrado'));

        Notification::assertSentTo($this->usuario, RestablecerContrasenaNotification::class,
            function (RestablecerContrasenaNotification $n) {
                $correo = $n->toMail($this->usuario);

                return str_contains($correo->actionUrl, '/restablecer-contrasena?token=')
                    && ! str_contains($correo->actionUrl, 'ClavePrueba#2027');
            });
    }

    /** BDD-ACC-024-02 */
    public function test_no_revela_si_el_correo_existe(): void
    {
        $respuestaExiste = $this->postJson('/api/password/solicitar', ['email' => 'mgarcia@medicita.bo'])->json('message');
        Notification::fake();

        $this->postJson('/api/password/solicitar', ['email' => 'nadie@medicita.bo'])
            ->assertOk()->assertJsonPath('message', $respuestaExiste);

        $this->usuario->update(['estado' => false]);
        $this->postJson('/api/password/solicitar', ['email' => 'mgarcia@medicita.bo'])
            ->assertOk()->assertJsonPath('message', $respuestaExiste);

        Notification::assertNothingSent();
    }

    /** BDD-ACC-024-03 */
    public function test_funciona_para_todos_los_roles(): void
    {
        foreach ([Rol::PACIENTE, Rol::MEDICO, Rol::ADMINISTRADOR, Rol::CONTABILIDAD] as $i => $rol) {
            $user = $this->crearUsuario($rol, ['email' => "rol{$i}@medicita.bo"]);
            $this->postJson('/api/password/solicitar', ['email' => $user->email])->assertOk();
            Notification::assertSentTo($user, RestablecerContrasenaNotification::class);
        }
    }

    /** BDD-ACC-024-04 */
    public function test_servicio_de_correo_no_disponible(): void
    {
        $broker = $this->mock(PasswordBroker::class);
        $broker->shouldReceive('sendResetLink')->andThrow(new \RuntimeException('SMTP caído'));
        Password::shouldReceive('broker')->andReturn($broker);

        $this->postJson('/api/password/solicitar', ['email' => 'mgarcia@medicita.bo'])->assertStatus(503);
        $this->assertTrue(password_verify('ClavePrueba#2027', $this->usuario->fresh()->password));
    }

    /** BDD-ACC-024-05 */
    public function test_definir_nueva_contrasena_con_enlace_valido(): void
    {
        $token = $this->solicitarYObtenerToken();

        $this->restablecer($token)->assertOk();

        $this->postJson('/api/login', ['username' => 'mgarcia', 'password' => 'ClavePrueba#2027'])->assertStatus(422);
        $this->postJson('/api/login', ['username' => 'mgarcia', 'password' => 'ClaveNueva#2027'])
            ->assertOk()->assertJsonPath('user.rol', Rol::PERSONAL_ADMINISTRATIVO);
    }

    /** BDD-ACC-024-06 */
    public function test_enlace_usado_se_rechaza(): void
    {
        $token = $this->solicitarYObtenerToken();
        $this->restablecer($token)->assertOk();
        $this->restablecer($token, 'Otra#2028')->assertStatus(422);
    }

    /** BDD-ACC-024-07 */
    public function test_vencimiento_a_los_60_minutos(): void
    {
        $token = $this->solicitarYObtenerToken();
        $this->travel(61)->minutes();
        $this->restablecer($token)->assertStatus(422);
    }

    public function test_enlace_aceptado_a_los_59_minutos(): void
    {
        $token = $this->solicitarYObtenerToken();
        $this->travel(59)->minutes();
        $this->restablecer($token)->assertOk();
    }

    /** BDD-ACC-024-08 */
    public function test_nueva_solicitud_invalida_el_enlace_anterior(): void
    {
        $primero = $this->solicitarYObtenerToken();
        $this->travel(2)->minutes(); // pasa el límite de 60 s entre solicitudes
        Notification::fake();
        $segundo = $this->solicitarYObtenerToken();

        $this->restablecer($primero)->assertStatus(422);
        $this->restablecer($segundo)->assertOk();
    }

    /** BDD-ACC-024-09 */
    public function test_confirmacion_distinta_no_cambia_nada(): void
    {
        $token = $this->solicitarYObtenerToken();

        $this->restablecer($token, 'ClaveNueva#2027', 'ClaveNueva#2028')
            ->assertStatus(422)->assertJsonValidationErrors(['password']);
        $this->assertTrue(password_verify('ClavePrueba#2027', $this->usuario->fresh()->password));

        // El enlace sigue siendo válido.
        $this->restablecer($token)->assertOk();
    }
}
