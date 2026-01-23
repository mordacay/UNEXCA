<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->unique(
                ['codigo', 'trayecto_id', 'semestre_id'],
                'subjects_codigo_trayecto_semestre_unique'
            );
        });
    }

    public function down()
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropUnique('subjects_codigo_trayecto_semestre_unique');
        });
    }
};
