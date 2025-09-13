<?php

use App\EstadoNacimiento;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class EstadoNacimientoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $json = File::get("database/data/estado.json");
        $data = json_decode($json);
        foreach ($data as $obj)
        {
            EstadoNacimiento::create(array(
                'idestadonacimiento' => $obj->id,
                'estadonacimiento' => $obj->name,
                'idpaisnacimiento' => $obj->id_country,
            ));
        }
    }
}
