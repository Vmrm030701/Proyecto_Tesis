<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    protected $table="docentes";
    protected $primaryKey="iddocente";
    protected $fillable = ['nombres','apellidos','dni','direccion','telefono','segurosocial','fechaingreso','idestadocivil','idestado'];
    public $timestamps=false;
}
