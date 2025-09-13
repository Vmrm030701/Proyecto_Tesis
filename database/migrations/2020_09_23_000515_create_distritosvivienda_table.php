<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDistritosviviendaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('distritosvivienda', function (Blueprint $table) {
            $table->id('iddistritovivienda');
            $table->char('distritovivienda');
            $table->foreignId('idprovinciavivienda')->references('idprovinciavivienda')->on('provinciasvivienda')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('distritosvivienda');
    }
}
