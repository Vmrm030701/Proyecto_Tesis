<?php

use Illuminate\Database\Seeder;
use App\Desague;
class DesagueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Desague::create([
            'desague'=>'Desague Publico',           
        ]);

        Desague::create([
            'desague'=>'Desague Privado',           
        ]);

        Desague::create([
            'desague'=>'No tiene Desague',           
        ]);
    }
}
