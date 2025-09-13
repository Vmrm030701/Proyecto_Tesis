<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DocenteCursoGrado extends Model
{
    protected $table="docentes_cursos_grados";
    protected $primaryKey='iddocentecursogrado';
    protected $fillable = ['iddocente','idgrado','idcurso','idestado'];
	public $timestamps=false;
}
