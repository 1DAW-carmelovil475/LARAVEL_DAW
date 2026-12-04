<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('socios', function (Blueprint $table) {
            // change() redefine la columna entera: hay que repetir nullable()
            // o la columna pasaría a ser NOT NULL.
            $table->string('telefono', 20)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('socios', function (Blueprint $table) {
            $table->string('telefono', 255)->nullable()->change();
        });
    }
};
