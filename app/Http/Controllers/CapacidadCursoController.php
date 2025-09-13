<?php

namespace App\Http\Controllers;

use App\CapaciadadCurso;
use App\Capacidad;
use App\Curso;
use Illuminate\Http\Request;

class CapacidadCursoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index(Request $request)
    {
        $capacidadescursos=CapaciadadCurso::join('estados','estados.idestado','=','capacidades_cursos.idestado')
        ->join('capacidades','capacidades.idcapacidad','=','capacidades_cursos.idcapacidad')
        ->join('cursos','cursos.idcurso','=','capacidades_cursos.idcurso')
        ->select('capacidades_cursos.idcapacidadcurso','capacidades_cursos.idcapacidad','capacidades.capacidad',
        'capacidades_cursos.idcurso','cursos.curso','capacidades_cursos.orden','capacidades_cursos.idestado','estados.estado',
        'capacidades.idestado as idestadocapacidad','cursos.idestado as idestadocurso')
        ->orderBy('cursos.curso')
        ->get();
        return view('capacidad_curso.index',['capacidadescursos'=>$capacidadescursos]);
    }

    public function show($id)
    {
        $capacidades_curso=CapaciadadCurso::find($id);
        $idcurso=$capacidades_curso->idcurso;
        $cursos=Curso::where('idcurso',$idcurso)->get();
        $idcapacidad=$capacidades_curso->idcapacidad;
        $capacidades=Capacidad::where('idcapacidad',$idcapacidad)->get();
        return response()->json([$capacidades_curso,$cursos,$capacidades]);
    }

    public function create()
    {
        $capacidades=Capacidad::all();
        $cursos=Curso::all();
        $capacidadescursos=CapaciadadCurso::all();
        $cantidadCapacidadesCurso=CapaciadadCurso::select('capacidades_cursos.idcurso',CapaciadadCurso::raw('count(*) as cantidadCapacidadesCurso'))->groupBy('capacidades_cursos.idcurso')->get();         
        return response()->json([$cursos,$capacidades,$capacidadescursos,$cantidadCapacidadesCurso]);
    }

    public function store(Request $request)
    {
        $capacidad_curso=CapaciadadCurso::create($request->all());
        $capacidad_curso->save();
        return response()->json($capacidad_curso);
    }

    public function update(Request $request, $id)
    {
        CapaciadadCurso::find($id)->update($request->all());
        $idestado=CapaciadadCurso::find($id)->idestado;
        return response()->json(['success'=>'Se han actualizado los datos de este registro correctamente']);
    }
}
