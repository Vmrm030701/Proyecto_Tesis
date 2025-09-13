<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Unidad extends Model
{
    protected $table="unidades";
    protected $primaryKey="idunidad";
    protected $fillable = ['unidad','idestado'];
    public $timestamps=false;
}
