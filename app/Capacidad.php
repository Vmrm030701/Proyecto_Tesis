<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Capacidad extends Model
{
    //
    protected $table="capacidades";
    protected $primaryKey="idcapacidad";
    protected $fillable = ['capacidad','abreviatura','idestado'];
	public $timestamps=false;
}
