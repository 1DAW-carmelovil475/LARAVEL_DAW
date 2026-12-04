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
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->char('dni', 9)->unique();
            $table->string('name');
            $table->string('surnames');
            $table->string('email')->unique();
            $table->integer('phone')->nullable();
            $table->enum('type', ['student', 'teacher', 'staff'])->default('student');
            $table->timestamp('date_of_registration')->useCurrent();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};
