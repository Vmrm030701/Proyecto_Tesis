<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PaisVivienda extends Model
{
    protected $table="paisesvivienda";
    protected $primaryKey="idpaisvivienda";
    protected $fillable = ['paisvivienda'];
	public $timestamps=false;
}
