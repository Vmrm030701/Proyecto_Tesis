<?php

use App\CapaciadadCurso;
use App\DocenteCursoGrado;
use App\Matricula;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(UserSeeder::class);
        $this->call(EstadoSeeder::class);
        $this->call(NivelSeeder::class);
        $this->call(GradoSeeder::class);
        $this->call(SeccionSeeder::class);
        $this->call(CursoSeeder::class);
        $this->call(AguaPotableSeeder::class);
        $this->call(DesagueSeeder::class);
        $this->call(EnergiaElectricaSeeder::class);
        $this->call(IdiomaSeeder::class);
        $this->call(MaterialSeeder::class);
        $this->call(ReligionSeeder::class);
        $this->call(SsshSeeder::class);
        $this->call(PaisNacimientoSeeder::class);
        $this->call(EstadoNacimientoSeeder::class);
        $this->call(CiudadNacimientoSeeder::class);
        $this->call(PaisViviendaSeeder::class);
        $this->call(DepartamentoViviendaSeeder::class);
        $this->call(ProvinciaViviendaSeeder::class);
        $this->call(DistritoViviendaSeeder::class);        
        $this->call(AlumnoSeeder::class);
        $this->call(EstadoCivilSeeder::class);
        $this->call(DocenteSeeder::class);
        $this->call(CapacidadSeeder::class);
        $this->call(MatriculaSeeder::class);
        $this->call(UnidadSeeder::class);
    }
}
