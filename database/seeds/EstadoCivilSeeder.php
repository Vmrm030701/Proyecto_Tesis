<?php

use Illuminate\Database\Seeder;
use App\EstadoCivil;

class EstadoCivilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        EstadoCivil::create(['estadocivil'=>'Soltero',]);
        EstadoCivil::create(['estadocivil'=>'Casado',]);
        EstadoCivil::create(['estadocivil'=>'Divorciado',]);
        EstadoCivil::create(['estadocivil'=>'Conviviente',]);
    }
}
