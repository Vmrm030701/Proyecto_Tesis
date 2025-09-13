<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PaisNacimiento extends Model
{
    protected $table="paisesnacimiento";
    protected $primaryKey="idpaisnacimiento";
    protected $fillable = ['paisnacimiento'];
	public $timestamps=false;
}
