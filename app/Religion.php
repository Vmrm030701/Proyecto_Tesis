<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Religion extends Model
{
    protected $table="religiones";
    protected $primaryKey="idreligion";
    protected $fillable = ['religion'];
	public $timestamps=false;
}
