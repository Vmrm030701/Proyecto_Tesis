<?php

use Illuminate\Database\Seeder;

use App\Seccion;

class SeccionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Seccion::create([
            'seccion'=>'A',
            'idgrado'=>4,
            'idestado'=>1,
        ]);
        Seccion::create([
            'seccion'=>'A',
            'idgrado'=>5,
            'idestado'=>1,
        ]);
        Seccion::create([
            'seccion'=>'A',
            'idgrado'=>6,
            'idestado'=>1,
        ]);
        Seccion::create([
            'seccion'=>'A',
            'idgrado'=>7,
            'idestado'=>1,
        ]);
        Seccion::create([
            'seccion'=>'A',
            'idgrado'=>8,
            'idestado'=>1,
        ]);
        Seccion::create([
            'seccion'=>'A',
            'idgrado'=>9,
            'idestado'=>1,
        ]);
        Seccion::create([
            'seccion'=>'A',
            'idgrado'=>10,
            'idestado'=>1,
        ]);
        Seccion::create([
            'seccion'=>'A',
            'idgrado'=>11,
            'idestado'=>1,
        ]);
        Seccion::create([
            'seccion'=>'A',
            'idgrado'=>12,
            'idestado'=>1,
        ]);
        Seccion::create([
            'seccion'=>'A',
            'idgrado'=>13,
            'idestado'=>1,
        ]);
        Seccion::create([
            'seccion'=>'A',
            'idgrado'=>14,
            'idestado'=>1,
        ]);
    }
}
