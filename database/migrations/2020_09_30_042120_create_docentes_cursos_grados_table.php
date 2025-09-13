<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocentesCursosGradosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('docentes_cursos_grados', function (Blueprint $table) {
            $table->id('iddocentecursogrado');
            
            $table->foreignId('iddocente')->references('iddocente')->on('docentes')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('idgrado')->references('idgrado')->on('grados')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('docentes_cursos_grados');
    }
}
