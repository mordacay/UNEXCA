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
    Schema::table('subjects', function (Blueprint $table) {
        // Eliminar FK actual
        $table->dropForeign(['teacher_id']);

        // Cambiar referencia a teachers
        $table->foreign('teacher_id')
              ->references('id')
              ->on('teachers')
              ->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            //
        });
    }
};
