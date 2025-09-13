<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EnergiaElectrica extends Model
{
    protected $table="energias_electricas";
    protected $primaryKey="idenergia_electrica";
    protected $fillable = ['energia_electrica'];
	public $timestamps=false;
}
