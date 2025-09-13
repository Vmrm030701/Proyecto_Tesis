<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Desague extends Model
{
    protected $table="desagues";
    protected $primaryKey="iddesague";
    protected $fillable = ['desague'];
	public $timestamps=false;
}
