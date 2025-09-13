<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocentesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('docentes', function (Blueprint $table) {
            $table->id('iddocente');
            $table->string('nombres');
            $table->string('apellidos');
            $table->string('dni');
            $table->string('direccion');
            $table->string('telefono');
            $table->string('segurosocial');
            $table->date('fechaingreso');

            $table->foreignId('idestadocivil')->references('idestadocivil')->on('estadosciviles')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('docentes');
    }
}
