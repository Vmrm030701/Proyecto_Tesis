<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Sssh extends Model
{
    protected $table="sshhs";
    protected $primaryKey="idsshh";
    protected $fillable = ['sshh'];
	public $timestamps=false;
}
