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
        Schema::create('ppffs', function (Blueprint $table) {
            $table->id();

            // Relación 1:1 con la tabla personas
            // Usamos unique() para que una persona no sea registrada dos veces como PPFF
            $table->foreignId('persona_id')
                ->unique()
                ->constrained('personas')
                ->onDelete('cascade'); // Si se borra la persona, se borra su perfil de PPFF

            // El "Artificio" del ENUM para normalizar los datos ggg
            $table->enum('parentesco', ['Padre', 'Madre', 'Tutor', 'Apoderado']);

            $table->timestamps();
            $table->softDeletes(); // Para mantener historial de auditoría
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppffs');
    }
};
