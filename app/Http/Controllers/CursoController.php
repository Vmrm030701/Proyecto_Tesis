<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Curso;
use App\CursoGrado;
use App\DocenteCursoGrado;
use App\Grado;

class CursoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index(Request $request)
    {
        $buscarpor=$request->get('buscarpor');
        $cursos=Curso::join('estados','estados.idestado','=','cursos.idestado')
        ->select('cursos.idcurso','cursos.codigo','cursos.curso','cursos.idestado','estados.estado as estado')
        ->where('curso','like',''.$buscarpor.'%')
        ->get();
        return view('curso.index',['cursos'=>$cursos,'buscarpor'=>$buscarpor]);
    }

    public function store(Request $request)
    {
        $curso=Curso::create($request->all());
        $curso->save();
        return response()->json($curso);
    }

    public function show($id)
    {
        $curso=Curso::join('estados','estados.idestado','=','cursos.idestado')
        ->select('cursos.idcurso','cursos.codigo','cursos.curso','cursos.idestado','estados.estado as estado')
        ->find($id);
        return response()->json($curso);
    }

    public function edit($id)
    {
        $curso=Curso::find($id);
        return response()->json($curso);
    }

    public function update(Request $request, $id)
    {
        Curso::find($id)->update($request->all());
        $idestado=Curso::find($id)->idestado;
        if($idestado=2)
        {
            $idcurso=Curso::find($id)->idcurso;
            $docente_curso_grado=DocenteCursoGrado::where('idcurso',$idcurso)->update(array('idestado'=>2));
        }
        return response()->json(['success'=>'Se han actualizado los datos de este registro correctamente']);
    }
}
