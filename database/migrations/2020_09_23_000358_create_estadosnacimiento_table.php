<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstadosnacimientoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('estadosnacimiento', function (Blueprint $table) {
            $table->id('idestadonacimiento');
            $table->string('estadonacimiento');
            $table->foreignId('idpaisnacimiento')->references('idpaisnacimiento')->on('paisesnacimiento')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('estadosnacimiento');
    }
}
