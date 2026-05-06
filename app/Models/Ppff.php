<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ppff extends Model
{
    use HasFactory, SoftDeletes; // SoftDeletes para auditoría según tu migración

    // Definimos el nombre de la tabla explícitamente como está en tu Schema
    protected $table = 'ppffs';

    protected $fillable = [
        'persona_id',
        'parentesco',
    ];

    /**
     * Relación inversa: Un registro de PPFF pertenece a una Persona.
     * Esta es la relación 1:1 que definiste con unique().
     */
    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'persona_id');
    }

    /**
     * Un Padre de Familia puede tener varios estudiantes asociados.
     * Relación de 1 a muchos.
     */
    public function estudiantes(): HasMany
    {
        return $this->hasMany(Estudiante::class, 'ppff_id');
    }

    /**
     * Accessor para obtener el nombre completo del tutor.
     * Útil para auditoría y reportes rápidos sin lógica en la vista.
     */
    public function getFullDataAttribute(): string
    {
        if (!$this->persona) return 'Sin datos personales';

        return "{$this->persona->nombres} {$this->persona->ap_paterno} - ({$this->parentesco})";
    }
}
