<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $table="materiales";
    protected $primaryKey="idmaterial";
    protected $fillable = ['material'];
	public $timestamps=false;
}
