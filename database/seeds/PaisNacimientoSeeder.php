<?php

use App\PaisNacimiento;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class PaisNacimientoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $json = File::get("database/data/pais.json");
        $data = json_decode($json);
        foreach ($data as $obj)
        {
            PaisNacimiento::create(array(
                'idpaisnacimiento' => $obj->id,
                'paisnacimiento' => $obj->name,
            ));
        }
    }
}
