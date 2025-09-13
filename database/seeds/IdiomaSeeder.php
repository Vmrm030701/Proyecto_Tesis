<?php

use Illuminate\Database\Seeder;
use App\Idioma;

class IdiomaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Idioma::create([
            'idioma'=>'Catellano',           
        ]);

        Idioma::create([
            'idioma'=>'Quechua',           
        ]);

        Idioma::create([
            'idioma'=>'Aimara',           
        ]);
        
    }
}
