<?php

use Illuminate\Database\Seeder;
use App\Capacidad;
class CapacidadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Capacidad::create([
            'capacidad'=>'Razonamiento y demostración',
            'abreviatura'=>'Raz. Demost.',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Comunicación matemática',
            'abreviatura'=>'Com. Mat.',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Resolución de problemas',
            'abreviatura'=>'Res. Probl.',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Expresión y comprensión oral',
            'abreviatura'=>'Exp. Comp. Oral',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Comrprension de textos',
            'abreviatura'=>'Comp. Textos',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Producción de textos',
            'abreviatura'=>'Prod. Textos',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Actitudes ante el área',
            'abreviatura'=>'Act. Área',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Expresión artística',
            'abreviatura'=>'Exp. Art.',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Apreciación artística',
            'abreviatura'=>'Apr. Art.',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Manejo de información',
            'abreviatura'=>'Manj. Info.',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Comprensión espacio temporal',
            'abreviatura'=>'Comp. Esp. Temp.',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Juicio crítico',
            'abreviatura'=>'Juic. Crítico',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Construcción de cultura cívica',
            'abreviatura'=>'Const. Colt. Civ.',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Ejercicio ciudadano',
            'abreviatura'=>'Ejer. Ciud.',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Construcción de autonomía',
            'abreviatura'=>'Const. Auto.',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Relaciones interpersonales',
            'abreviatura'=>'Rel. Interp.',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Comprensión y desarrollo de la corporeidad y la salud',
            'abreviatura'=>'Comp. Des. Corp. Salud',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Dominio corporal y expresión creativa',
            'abreviatura'=>'Dom. Corp. Exp. Creat.',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Comprensión doctrinal cristiana',
            'abreviatura'=>'Comp. Doct. Crist.',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Discernimiento de la fe',
            'abreviatura'=>'Disc. Fe',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Comprención de información',
            'abreviatura'=>'Comp. Inf.',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Indagación y experimentación',
            'abreviatura'=>'Indag. Expe.',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Gestión de procesos',
            'abreviatura'=>'Gest. Proc.',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Ejecución de procesos',
            'abreviatura'=>'Ejec. Proc.',
            'idestado'=>1,
        ]);
        Capacidad::create([
            'capacidad'=>'Comprensión y aplicación de tecnologías',
            'abreviatura'=>'Comp. Aplic. Tecn.',
            'idestado'=>1,
        ]);
    }
}
