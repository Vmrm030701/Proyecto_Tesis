<?php

use Illuminate\Database\Seeder;
use App\Curso;
class CursoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Curso::create([
            'codigo'=>'CO',
            'curso'=>'COMUNICACIÓN',
            'idestado'=>1,
        ]);
        Curso::create([
            'codigo'=>'MA',
            'curso'=>'MATEMÁTICA',
            'idestado'=>1,
        ]);
        Curso::create([
            'codigo'=>'IG',
            'curso'=>'INGLÉS',
            'idestado'=>1,
        ]);
        Curso::create([
            'codigo'=>'AR',
            'curso'=>'ARTE',
            'idestado'=>1,
        ]);
        Curso::create([
            'codigo'=>'HGE',
            'curso'=>'HISTORIA, GEOGRAFIA Y ECONOMÍA',
            'idestado'=>1,
        ]);
        Curso::create([
            'codigo'=>'FCC',
            'curso'=>'FORMACIÓN CIUDADANA Y CÍVICA',
            'idestado'=>1,
        ]);
        Curso::create([
            'codigo'=>'PFRH',
            'curso'=>'PERSONA, FAMILIA Y RELACIONES HUMANAS',
            'idestado'=>1,
        ]);
        Curso::create([
            'codigo'=>'EF',
            'curso'=>'EDUCACIÓN FÍSICA',
            'idestado'=>1,
        ]);
        Curso::create([
            'codigo'=>'ER',
            'curso'=>'EDUCACIÓN RELIGIOSA',
            'idestado'=>1,
        ]);
        Curso::create([
            'codigo'=>'CTA',
            'curso'=>'CIENCIA, TECNOLOGÍA Y AMBIENTE',
            'idestado'=>1,
        ]);
        Curso::create([
            'codigo'=>'ET',
            'curso'=>'EDUCACIÓN PARA EL TRABAJO',
            'idestado'=>1,
        ]);
    }
}
