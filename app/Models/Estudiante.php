<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Estudiante extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'persona_id',
        'ppff_id',
        'registro_universitario',
        'estado_id'
    ];

    // Relación obligatoria: Todo estudiante es una persona
    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class);
    }

    /**
     * Relación opcional: Un estudiante puede o no tener un tutor (PPFF).
     * El artificio del 'nullable' en la BD se refleja aquí.
     */
    public function ppff(): BelongsTo
    {
        return $this->belongsTo(Ppff::class, 'ppff_id');
    }
    public function estado(): BelongsTo
    {
        return $this->belongsTo(Estado::class);
    }

    // Acceso rápido al nombre del tutor desde el estudiante
    public function getNombreTutorAttribute()
    {
        if ($this->ppff && $this->ppff->persona) {
            $p = $this->ppff->persona;
            return "{$p->nombres} {$p->ap_paterno} {$p->ap_materno}";
        }

        return 'Sin tutor registrado';
    }
}
