<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EstadoCivil extends Model
{
    protected $table="estadosciviles";
    protected $primaryKey="idestadocivil";
    protected $fillable = ['estadocivil'];
	public $timestamps=false;
}
