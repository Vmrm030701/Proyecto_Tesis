<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DepartamentoVivienda extends Model
{
    protected $table="departamentosvivienda";
    protected $primaryKey="iddepartamentovivienda";
    protected $fillable = ['departamentovivienda','idpaisvivienda'];
	public $timestamps=false;
}
