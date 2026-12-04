<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('libros', function (Blueprint $table) {
            $table->dropColumn('paginas');
        });
    }

    public function down(): void
    {
        // Recupera la estructura, NO los datos.
        Schema::table('libros', function (Blueprint $table) {
            $table->unsignedInteger('paginas')->nullable();
        });
    }
};
