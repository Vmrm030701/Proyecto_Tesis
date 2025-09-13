<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CapaciadadCurso extends Model
{
    protected $table="capacidades_cursos";
    protected $primaryKey="idcapacidadcurso";
    protected $fillable = ['orden','idcapacidad','idcurso','idestado'];
	public $timestamps=false;
}
