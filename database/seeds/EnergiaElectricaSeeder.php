<?php

use Illuminate\Database\Seeder;
use App\EnergiaElectrica;

class EnergiaElectricaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        EnergiaElectrica::create([
            'energia_electrica'=>'Energia Electrica Publica',           
        ]);

        EnergiaElectrica::create([
            'energia_electrica'=>'Energia Electrica Privada',           
        ]);

        EnergiaElectrica::create([
            'energia_electrica'=>' No Energia Electrica ',           
        ]);
    }
}
