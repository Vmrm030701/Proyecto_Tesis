<?php

use Illuminate\Database\Seeder;
use App\AguaPotable;
class AguaPotableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        AguaPotable::create([
            'agua_potable'=>'Agua Potable Publica',           
        ]);

        AguaPotable::create([
            'agua_potable'=>'Agua Potable Privada',           
        ]);

        AguaPotable::create([
            'agua_potable'=>'No tiene Agua Potable ',           
        ]);
    }
}
