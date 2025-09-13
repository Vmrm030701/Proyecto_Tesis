<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlumnosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alumnos', function (Blueprint $table) {
            $table->id('idalumno');
            $table->string('CodigoEducando'); 
            $table->string('dni');     
            $table->string('apellidos');  
            $table->string('nombres');
            $table->string('sexo');
            $table->date('FechaNacimiento');
            $table->date('FechaBautizo');
            $table->string('Direccion'); 
            $table->string('Telefono');
            $table->string('CodigoProcedencia');  
            $table->string('MedioTransporte');
            $table->integer('DemoraCE');  
            $table->integer('NroHabitaciones'); 
            $table->integer('NroHabitantes');                
            $table->foreignId('idsshh')->references('idsshh')->on('sshhs')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('idmaterial')->references('idmaterial')->on('materiales')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('idreligion')->references('idreligion')->on('religiones')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('iddesague')->references('iddesague')->on('desagues')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('ididioma')->references('ididioma')->on('idiomas')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('idagua_potable')->references('idagua_potable')->on('aguas_potables')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('idenergia_electrica')->references('idenergia_electrica')->on('energias_electricas')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('idciudadnacimiento')->references('idciudadnacimiento')->on('ciudadesnacimiento')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('iddistritovivienda')->references('iddistritovivienda')->on('distritosvivienda')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('alumnos');
    }
}
