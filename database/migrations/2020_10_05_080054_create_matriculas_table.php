<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatriculasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('matriculas', function (Blueprint $table) {
            $table->id('idmatricula');
            $table->date('fechamatricula');
            $table->char('escala');
            $table->year('añoescolar');

            $table->foreignId('idalumno')->references('idalumno')->on('alumnos')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('idgrado')->references('idgrado')->on('grados')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('idseccion')->references('idseccion')->on('secciones')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('idestado')->references('idestado')->on('estados')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('matriculas');
    }
}
