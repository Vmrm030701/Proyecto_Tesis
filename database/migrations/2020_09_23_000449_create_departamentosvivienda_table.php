<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDepartamentosviviendaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('departamentosvivienda', function (Blueprint $table) {
            $table->id('iddepartamentovivienda');
            $table->char('departamentovivienda');
            $table->foreignId('idpaisvivienda')->references('idpaisvivienda')->on('paisesvivienda')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('departamentosvivienda');
    }
}
