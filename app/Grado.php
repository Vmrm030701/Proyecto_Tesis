<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Grado extends Model
{
    protected $table="grados";
    protected $primaryKey="idgrado";
    protected $fillable = ['grado','idnivel','idestado'];
    public $timestamps=false;
}
