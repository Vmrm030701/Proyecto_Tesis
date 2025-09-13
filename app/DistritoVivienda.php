<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DistritoVivienda extends Model
{
    protected $table="distritosvivienda";
    protected $primaryKey="iddistritovivienda";
    protected $fillable = ['distritovivienda','idprovinciavivienda'];
	public $timestamps=false;
}
