<?php

use App\PaisVivienda;
use Illuminate\Database\Seeder;

class PaisViviendaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        PaisVivienda::create([
            'paisvivienda'=>'Perú',           
        ]);
    }
}
