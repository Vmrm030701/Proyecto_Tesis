<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notas', function (Blueprint $table) {
            $table->id('idnota');
            $table->integer('nota');

            $table->foreignId('idmatricula')->references('idmatricula')->on('matriculas')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('idcapacidadcurso')->references('idcapacidadcurso')->on('capacidades_cursos')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('idunidad')->references('idunidad')->on('unidades')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('notas');
    }
}
