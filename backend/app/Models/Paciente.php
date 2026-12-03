<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Paciente (FR-004, FR-005). Puede tener cuenta (user_id) o no.
 * Solo guarda datos personales y de contacto: la información clínica vive
 * en otra tabla y nunca se expone aquí (BR-006, BR-011).
 */
#[Fillable(['user_id', 'documento_identidad', 'nombres', 'apellidos', 'correo', 'telefono', 'estado'])]
class Paciente extends Model
{
    protected $table = 'pacientes';

    protected function casts(): array
    {
        return ['estado' => 'boolean'];
    }

    /** El documento se guarda sin espacios y en mayúsculas (p. ej. "1234567-1A"). */
    protected function documentoIdentidad(): Attribute
    {
        return Attribute::make(set: fn (?string $v) => $v === null ? null : self::normalizarDocumento($v));
    }

    protected function correo(): Attribute
    {
        return Attribute::make(set: fn (?string $v) => blank($v) ? null : mb_strtolower(trim($v)));
    }

    public static function normalizarDocumento(string $documento): string
    {
        return mb_strtoupper(preg_replace('/\s+/', '', $documento));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class);
    }

    public function tieneCuenta(): bool
    {
        return $this->user_id !== null;
    }

    /** Búsqueda parcial, sin distinguir mayúsculas, por nombre, apellido o documento. */
    public function scopeBuscar(Builder $query, ?string $texto): Builder
    {
        $texto = trim((string) $texto);
        if ($texto === '') {
            return $query;
        }

        $documento = '%'.self::normalizarDocumento($texto).'%';
        $palabras = preg_split('/\s+/', mb_strtolower($texto));

        return $query->where(function (Builder $q) use ($documento, $palabras) {
            $q->where('documento_identidad', 'like', $documento)
                ->orWhere(function (Builder $nombre) use ($palabras) {
                    // Cada palabra debe aparecer en nombres o apellidos ("pedro luna").
                    foreach ($palabras as $palabra) {
                        $like = '%'.$palabra.'%';
                        $nombre->where(fn ($w) => $w
                            ->whereRaw('LOWER(nombres) LIKE ?', [$like])
                            ->orWhereRaw('LOWER(apellidos) LIKE ?', [$like]));
                    }
                });
        });
    }
}
