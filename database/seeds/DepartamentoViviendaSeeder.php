<?php

use App\DepartamentoVivienda;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class DepartamentoViviendaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $json = File::get("database/data/departamento.json");
        $data = json_decode($json);
        foreach ($data as $obj)
        {
            DepartamentoVivienda::create(array(
                'iddepartamentovivienda' => $obj->id,
                'departamentovivienda' => $obj->name,
                'idpaisvivienda'=>1,
            ));
        }
    }
}
