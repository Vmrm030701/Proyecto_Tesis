<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCapacidadesCursosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('capacidades_cursos', function (Blueprint $table) {
            $table->id('idcapacidadcurso');
            $table->integer('orden');
            
            $table->foreignId('idcapacidad')->references('idcapacidad')->on('capacidades')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('idcurso')->references('idcurso')->on('cursos')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('capacidades_cursos');
    }
}
