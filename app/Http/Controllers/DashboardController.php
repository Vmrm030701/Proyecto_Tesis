<?php

namespace App\Http\Controllers;

use App\Curso;
use App\DocenteCursoGrado;
use Illuminate\Http\Request;

use App\Grado;
use App\Seccion;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $grados=Grado::join('estados','estados.idestado','=','grados.idestado')
        ->join('niveles','niveles.idnivel','=','grados.idnivel')
        ->select('grados.idgrado','grados.idestado','estados.estado as estado','grados.grado','grados.idnivel','niveles.nivel as nivel')
        ->orderBy('grados.idgrado')
        ->get();
        return view('principal.index',['grados'=>$grados]);
    }

    public function grado($idgrado)
    {
        $seccionesgrado=Seccion::where('secciones.idgrado','=',$idgrado)
        ->orderBy('secciones.seccion')
        ->get();
        $docentescursosgrado=DocenteCursoGrado::join('estados','estados.idestado','=','docentes_cursos_grados.idestado')
        ->join('docentes','docentes.iddocente','=','docentes_cursos_grados.iddocente')
        ->join('cursos','cursos.idcurso','=','docentes_cursos_grados.idcurso')
        ->join('grados','grados.idgrado','=','docentes_cursos_grados.idgrado')
        ->select('docentes_cursos_grados.iddocentecursogrado','docentes_cursos_grados.iddocente',DocenteCursoGrado::raw('concat(docentes.nombres," ",docentes.apellidos) as docente'),'docentes_cursos_grados.idcurso','cursos.curso','cursos.codigo','docentes_cursos_grados.idgrado','grados.grado','docentes_cursos_grados.idestado','estados.estado')
        ->where('docentes_cursos_grados.idgrado','=',$idgrado)
        ->orderBy('cursos.curso')
        ->get();
        $grado=Grado::find($idgrado);
        return view('principal.grado.index',['grado'=>$grado,'seccionesgrado'=>$seccionesgrado,'docentescursosgrado'=>$docentescursosgrado]);
    }
}
