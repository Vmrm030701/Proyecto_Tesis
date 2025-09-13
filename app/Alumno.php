<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    protected $table="alumnos";
    protected $primaryKey="idalumno";
    protected $fillable = ['CodigoEducando',
    'dni',
    'apellidos',
    'nombres',
    'sexo',
    'FechaNacimiento',
    'FechaBautizo',
    'Direccion',
    'Telefono',
    'CodigoProcedencia',
    'MedioTransporte',
    'DemoraCE',
    'NroHabitantes',
    'NroHabitaciones',
    'idenergia_electrica',
    'idsshh',
    'idmaterial',
    'idreligion',
    'iddesague',
    'ididioma',
    'idagua_potable',
    'idciudadnacimiento',
    'iddistritovivienda',
    'idestado'];
	public $timestamps=false;
}
