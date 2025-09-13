<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCiudadesnacimientoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ciudadesnacimiento', function (Blueprint $table) {
            $table->id('idciudadnacimiento');
            $table->string('ciudadnacimiento');
            $table->foreignId('idestadonacimiento')->references('idestadonacimiento')->on('estadosnacimiento')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ciudadesnacimiento');
    }
}
