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
    Schema::create('teachers', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');
        $table->string('apellido');
        $table->string('email')->unique();
        $table->char('cedula_tipo', 1);   // Debe estar definido antes del unique
        $table->string('cedula_numero');
        $table->string('telefono_codigo', 5);
        $table->string('telefono_numero', 15);
        $table->boolean('is_active')->default(false);
        $table->timestamps();

        // Índice único compuesto
        $table->unique(['cedula_tipo', 'cedula_numero']);
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
