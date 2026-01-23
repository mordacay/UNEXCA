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

        // RELACIÓN OBLIGATORIA
        $table->foreignId('user_id')
              ->constrained()
              ->cascadeOnDelete()
              ->unique();

        $table->string('cedula_tipo', 1);
        $table->string('cedula_numero');

        $table->string('telefono_codigo', 4);
        $table->string('telefono_numero', 7);

        $table->boolean('is_active')->default(true);
        $table->timestamps();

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
