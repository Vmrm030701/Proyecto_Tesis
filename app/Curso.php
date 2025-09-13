<?php

namespace App;
use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $table="cursos";
    protected $primaryKey="idcurso";
    protected $fillable = ['codigo','curso','idestado'];
    public $timestamps=false;
}
