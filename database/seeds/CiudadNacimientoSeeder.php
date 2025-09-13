<?php

use App\CiudadNacimiento;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class CiudadNacimientoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $json = File::get("database/data/ciudad.json");
        $data = json_decode($json);
        foreach ($data as $obj)
        {
            CiudadNacimiento::create(array(
                'idciudadnacimiento' => $obj->id,
                'ciudadnacimiento' => $obj->name,
                'idestadonacimiento' => $obj->id_state,
            ));
        }
    }
}
