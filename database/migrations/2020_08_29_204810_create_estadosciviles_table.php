<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstadoscivilesTable extends Migration
{
   
    public function up()
    {
        Schema::create('estadosciviles', function (Blueprint $table) {
            $table->id('idestadocivil');
            $table->string('estadocivil');
        });
    }
    public function down()
    {
        Schema::dropIfExists('estadosciviles');
    }
}
