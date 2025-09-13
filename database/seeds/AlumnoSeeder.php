<?php

use Illuminate\Database\Seeder;
use App\Alumno;
use Carbon\Carbon;
class AlumnoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Alumno::create([
            'CodigoEducando'=>'12345678',
            'dni'=>'72733330',
            'apellidos'=>'Rodríguez Huamán',
            'nombres'=> 'Rosa Emily',
            'sexo'=>'Femenino',
            'FechaNacimiento'=>Carbon::parse('1999-11-24'),
            'FechaBautizo'=>Carbon::parse('2005-10-20'),
            'Direccion'=>'Av. Pumacahua #1274',
            'Telefono'=>'044402228',
            'CodigoProcedencia'=>'I.E.P. Santa Rita',
            'MedioTransporte'=>'Taxi',
            'DemoraCE'=>15,
            'NroHabitantes'=>6,
            'NroHabitaciones'=>10,           
            'idsshh'=>1,
            'idmaterial'=>1,
            'idreligion'=>1,
            'iddesague'=>2,
            'ididioma'=>1,
            'idagua_potable'=>2,
            'idenergia_electrica'=>2,
            'idciudadnacimiento'=>434867,
            'iddistritovivienda'=>130102,
            'idestado'=>1,
        ]);
        Alumno::create([
            'CodigoEducando'=>'12321113',
            'dni'=>'72733335',
            'apellidos'=>'Rodríguez Huamán',
            'nombres'=> 'Carol Lizeth',
            'sexo'=>'Femenino',
            'FechaNacimiento'=>Carbon::parse('2002-03-01'),
            'FechaBautizo'=>Carbon::parse('2010-11-20'),
            'Direccion'=>'Av. Pumacahua #1274',
            'Telefono'=>'044402228',
            'CodigoProcedencia'=>'I.E.P. Santa Rita',
            'MedioTransporte'=>'Taxi',
            'DemoraCE'=>15,
            'NroHabitantes'=>6,
            'NroHabitaciones'=>10,           
            'idsshh'=>1,
            'idmaterial'=>1,
            'idreligion'=>1,
            'iddesague'=>2,
            'ididioma'=>1,
            'idagua_potable'=>2,
            'idenergia_electrica'=>2,
            'idciudadnacimiento'=>434867,
            'iddistritovivienda'=>130102,
            'idestado'=>1,
        ]);
    }
}
