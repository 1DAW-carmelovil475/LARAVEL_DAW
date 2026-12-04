<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('autores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('apellidos', 150);
            $table->string('nacionalidad', 60)->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->timestamps();

            // Ej. 2.3: índice compuesto (autores_apellidos_nombre_index)
            $table->index(['apellidos', 'nombre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('autores');
    }
};
