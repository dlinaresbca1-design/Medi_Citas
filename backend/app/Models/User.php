<?php

namespace App\Models;

use App\Notifications\RestablecerContrasenaNotification;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

/**
 * Cuenta de acceso (FR-001, FR-003). Un único rol por usuario (S-01).
 * No se elimina: se desactiva con `estado = false` (BR-008).
 */
#[Fillable(['rol_id', 'nombres', 'apellidos', 'email', 'telefono', 'username', 'password', 'estado'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'estado' => 'boolean',
        ];
    }

    /** El correo se guarda en minúsculas: el restablecimiento lo busca exacto. */
    protected function email(): Attribute
    {
        return Attribute::make(set: fn (?string $valor) => $valor === null ? null : mb_strtolower(trim($valor)));
    }

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    /** Ficha del paciente asociada a esta cuenta (solo rol Paciente). */
    public function paciente(): HasOne
    {
        return $this->hasOne(Paciente::class);
    }

    public function tieneRol(string $nombre): bool
    {
        return $this->rol?->nombre === $nombre;
    }

    /** Usuarios internos: todos menos los de rol Paciente (HU-003). */
    public function scopeInternos(Builder $query): Builder
    {
        return $query->whereHas('rol', fn ($q) => $q->where('nombre', '!=', Rol::PACIENTE));
    }

    public function scopePorUsername(Builder $query, string $username): Builder
    {
        return $query->whereRaw('LOWER(username) = ?', [mb_strtolower(trim($username))]);
    }

    public function scopePorEmail(Builder $query, string $email): Builder
    {
        return $query->whereRaw('LOWER(email) = ?', [mb_strtolower(trim($email))]);
    }

    /** ¿Es el único Administrador activo? (no se puede desactivar ni quitarle el rol) */
    public function esUltimoAdministradorActivo(): bool
    {
        if (! $this->estado || ! $this->tieneRol(Rol::ADMINISTRADOR)) {
            return false;
        }

        return static::query()
            ->where('estado', true)
            ->whereHas('rol', fn ($q) => $q->where('nombre', Rol::ADMINISTRADOR))
            ->count() <= 1;
    }

    /** Cierra todas las sesiones abiertas del usuario (sesiones en base de datos). */
    public function cerrarSesiones(?string $exceptoSesionId = null): void
    {
        if (config('session.driver') !== 'database') {
            return;
        }

        DB::table(config('session.table', 'sessions'))
            ->where('user_id', $this->id)
            ->when($exceptoSesionId, fn ($q) => $q->where('id', '!=', $exceptoSesionId))
            ->delete();
    }

    public function sendPasswordResetNotification(#[\SensitiveParameter] $token): void
    {
        $this->notify(new RestablecerContrasenaNotification($token));
    }
}
