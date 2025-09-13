<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EstadoNacimiento extends Model
{
    protected $table="estadosnacimiento";
    protected $primaryKey="idestadonacimiento";
    protected $fillable = ['estadonacimiento','idpaisnacimiento'];
	public $timestamps=false;
}
