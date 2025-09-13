<?php

use Illuminate\Database\Seeder;

use App\Grado;

class GradoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Grado::create([
            'grado'=>'3 años',
            'idnivel'=>1,
            'idestado'=>2,
        ]);
        Grado::create([
            'grado'=>'4 años',
            'idnivel'=>1,
            'idestado'=>2,
        ]);
        Grado::create([
            'grado'=>'5 años',
            'idnivel'=>1,
            'idestado'=>2,
        ]);
        Grado::create([
            'grado'=>'Primero de Primaria',
            'idnivel'=>2,
            'idestado'=>1,
        ]);
        Grado::create([
            'grado'=>'Segundo de Primaria',
            'idnivel'=>2,
            'idestado'=>1,
        ]);
        Grado::create([
            'grado'=>'Tercero de Primaria',
            'idnivel'=>2,
            'idestado'=>1,
        ]);
        Grado::create([
            'grado'=>'Cuarto de Primaria',
            'idnivel'=>2,
            'idestado'=>1,
        ]);
        Grado::create([
            'grado'=>'Quinto de Primaria',
            'idnivel'=>2,
            'idestado'=>1,
        ]);
        Grado::create([
            'grado'=>'Sexto de Primaria',
            'idnivel'=>2,
            'idestado'=>1,
        ]);
        Grado::create([
            'grado'=>'Primero de Secundaria',
            'idnivel'=>3,
            'idestado'=>1,
        ]);
        Grado::create([
            'grado'=>'Segundo de Secundaria',
            'idnivel'=>3,
            'idestado'=>1,
        ]);
        Grado::create([
            'grado'=>'Tercero de Secundaria',
            'idnivel'=>3,
            'idestado'=>1,
        ]);
        Grado::create([
            'grado'=>'Cuarto de Secundaria',
            'idnivel'=>3,
            'idestado'=>1,
        ]);
        Grado::create([
            'grado'=>'Quinto de Secundaria',
            'idnivel'=>3,
            'idestado'=>1,
        ]);
    }
}
