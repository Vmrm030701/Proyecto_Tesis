<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProvinciaVivienda extends Model
{
    protected $table="provinciasvivienda";
    protected $primaryKey="idprovinciavivienda";
    protected $fillable = ['provinciavivienda','iddepartamentovivienda'];
	public $timestamps=false;
}
