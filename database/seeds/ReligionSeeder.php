<?php

use Illuminate\Database\Seeder;
use App\Religion;

class ReligionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Religion::create([
            'religion'=>'Católico',           
        ]);

        Religion::create([
            'religion'=>'Cristiano',           
        ]);

        Religion::create([
            'religion'=>'Evangelico',           
        ]);
    }
}
