<?php

use Illuminate\Database\Seeder;
use  App\Material;
class MaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Material::create([
            'material'=>'Ladrillo y/o cemento',           
        ]);

        Material::create([
            'material'=>'Esteras',           
        ]);

        Material::create([
            'material'=>'Adobe',           
        ]);
    }
}
