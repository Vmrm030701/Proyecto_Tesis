<?php

use App\Unidad;
use Illuminate\Database\Seeder;

class UnidadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Unidad::create([
            'unidad'=>'UNIDAD 1',
            'idestado'=>1,
        ]);
        Unidad::create([
            'unidad'=>'UNIDAD 2',
            'idestado'=>1,
        ]);
        Unidad::create([
            'unidad'=>'UNIDAD 3',
            'idestado'=>1,
        ]);
        Unidad::create([
            'unidad'=>'UNIDAD 4',
            'idestado'=>1,
        ]);
    }
}
