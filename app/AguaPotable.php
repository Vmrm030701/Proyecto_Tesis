<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AguaPotable extends Model
{
    protected $table="aguas_potables";
    protected $primaryKey="idagua_potable";
    protected $fillable = ['agua_potable'];
	public $timestamps=false;
}
