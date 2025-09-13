<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    protected $table="matriculas";
    protected $primaryKey="idmatricula";
    protected $fillable = ['fechamatricula','escala','añoescolar','idalumno','idgrado','idseccion','idestado'];
    public $timestamps=false;
}
