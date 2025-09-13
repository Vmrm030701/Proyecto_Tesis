<?php

use Illuminate\Database\Seeder;
use App\Sssh;
class SsshSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Sssh::create([
            'sshh'=>'Inodoro con Agua Corriente',           
        ]);
    }
}
