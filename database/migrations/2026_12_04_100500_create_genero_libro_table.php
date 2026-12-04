<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('genero_libro', function (Blueprint $table) {
            $table->foreignId('genero_id')->constrained('generos')->cascadeOnDelete();
            $table->foreignId('libro_id')->constrained('libros')->cascadeOnDelete();

            $table->primary(['genero_id', 'libro_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('genero_libro');
    }
};
