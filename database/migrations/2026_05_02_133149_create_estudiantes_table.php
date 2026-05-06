<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('estudiantes', function (Blueprint $table) {
            $table->id();

            // Relación 1:1 con personas (El estudiante ES una persona)
            $table->foreignId('persona_id')
                ->unique()
                ->constrained('personas')
                ->onDelete('cascade');

            // Relación Opcional con PPFF (Artificio para mayores de edad)
            $table->foreignId('ppff_id')
                ->nullable()
                ->constrained('ppffs') // Apunta a la tabla que acabas de crear
                ->onDelete('set null');

            // Identificador académico único
            $table->string('registro_universitario', 20)->unique();

            // Estado académico (Viene de tu tabla 'estados')
            $table->foreignId('estado_id')
                ->default(1) // Por defecto 'Activo'
                ->constrained('estados');

            $table->timestamps();
            $table->softDeletes(); // Fundamental para auditoría en el SIG@
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estudiantes');
    }
};
