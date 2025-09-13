<?php

use App\ProvinciaVivienda;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ProvinciaViviendaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $json = File::get("database/data/provincia.json");
        $data = json_decode($json);
        foreach ($data as $obj)
        {
            ProvinciaVivienda::create(array(
                'idprovinciavivienda' => $obj->id,
                'provinciavivienda' => $obj->name,
                'iddepartamentovivienda'=> $obj->department_id,
            ));
        }
    }
}
