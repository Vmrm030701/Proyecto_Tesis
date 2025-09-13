<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProvinciasviviendaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('provinciasvivienda', function (Blueprint $table) {
            $table->id('idprovinciavivienda');
            $table->char('provinciavivienda');
            $table->foreignId('iddepartamentovivienda')->references('iddepartamentovivienda')->on('departamentosvivienda')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('provinciasvivienda');
    }
}
