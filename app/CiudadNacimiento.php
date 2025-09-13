<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CiudadNacimiento extends Model
{
    protected $table="ciudadesnacimiento";
    protected $primaryKey="idciudadnacimiento";
    protected $fillable = ['ciudadnacimiento','idestadonacimiento'];
	public $timestamps=false;
}
