<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('libros', function (Blueprint $table) {
            $table->id();
            $table->string('isbn', 13)->unique();
            $table->string('titulo');
            $table->text('sinopsis')->nullable();
            $table->unsignedSmallInteger('anio_publicacion')->nullable();
            $table->unsignedInteger('paginas')->nullable();
            $table->decimal('precio', total: 8, places: 2)->default(0);
            $table->string('idioma', 2)->default('es')->comment('código ISO 639-1');
            $table->boolean('disponible')->default(true);

            // Ej. 3.1: claves foráneas
            $table->foreignId('autor_id')->constrained('autores')->restrictOnDelete();
            $table->foreignId('editorial_id')->nullable()->constrained('editoriales')->nullOnDelete();

            $table->timestamps();

            // Ej. 2.3: índice simple (libros_titulo_index)
            $table->index('titulo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};
