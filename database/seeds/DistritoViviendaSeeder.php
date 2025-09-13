<?php

use Illuminate\Database\Seeder;
use App\DistritoVivienda;
use Illuminate\Support\Facades\File;

class DistritoViviendaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $json = File::get("database/data/distrito.json");
        $data = json_decode($json);
        foreach ($data as $obj)
        {
            DistritoVivienda::create(array(
                'iddistritovivienda' => $obj->id,
                'distritovivienda' => $obj->name,
                'idprovinciavivienda'=>$obj->province_id,
            ));
        }
    }
}
