<?php

namespace App\Http\Controllers;

use App\Curso;
use App\Docente;
use App\DocenteCursoGrado;
use App\Estado;
use App\Grado;
use Illuminate\Http\Request;

class DocenteCursoGradoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index(Request $request)
    {
        $docentescursosgrados=DocenteCursoGrado::join('estados','estados.idestado','=','docentes_cursos_grados.idestado')
        ->join('docentes','docentes.iddocente','=','docentes_cursos_grados.iddocente')
        ->join('cursos','cursos.idcurso','=','docentes_cursos_grados.idcurso')
        ->join('grados','grados.idgrado','=','docentes_cursos_grados.idgrado')
        ->select('docentes_cursos_grados.iddocentecursogrado','docentes_cursos_grados.iddocente',DocenteCursoGrado::raw('concat(docentes.nombres," ",docentes.apellidos) as docente'),
        'docentes_cursos_grados.idcurso','cursos.codigo','cursos.curso','docentes_cursos_grados.idgrado','grados.grado','docentes_cursos_grados.idestado','docentes.idestado as idestadodocente',
        'cursos.idestado as idestadocurso','grados.idestado as idestadogrado','docentes_cursos_grados.idestado','estados.estado')
        ->orderBy('grados.grado')
        ->get();
        /*$vecesqueasignocurso=CursoGrado::select('cursos_grados.idcurso',CursoGrado::raw('count(*) as vecesQueAsignoCurso'))
        ->groupBy('cursos_grados.idcurso')->get();*/
        return view('docente_curso_grado.index',['docentescursosgrados'=>$docentescursosgrados]);
    }

    public function show($id)
    {
        $docentescursosgrados=DocenteCursoGrado::find($id);

        $idgrado=$docentescursosgrados->idgrado;
        $grado=Grado::where('idgrado',$idgrado)->get();

        $idcurso=$docentescursosgrados->idcurso;
        $curso=Curso::where('idcurso',$idcurso)->get();

        $iddocente=$docentescursosgrados->iddocente;
        $docente=Docente::where('iddocente',$iddocente)->select(Docente::raw('concat(docentes.nombres," ",docentes.apellidos) as docente'))->get();

        $idestado=$docentescursosgrados->idestado;
        $estado=Estado::where('idestado',$idestado)->get();    
       

        return response()->json([$docentescursosgrados,$grado,$curso,$docente,$estado]);
    }

    public function create()
    {
        $docente=Docente::select('docentes.iddocente',DocenteCursoGrado::raw('concat(docentes.nombres," ",docentes.apellidos) as docente'))
        ->get();
        $cursos=Curso::all();
        $grados=Grado::all();
        $docentescursosgrados=DocenteCursoGrado::all();
        return response()->json([$docente,$grados,$cursos,$docentescursosgrados]);
    }

    public function store(Request $request)
    {
        $docente_curso_grado=DocenteCursoGrado::create($request->all());
        $docente_curso_grado->save();
        return response()->json($docente_curso_grado);
    }

    public function update(Request $request, $id)
    {
        DocenteCursoGrado::find($id)->update($request->all());
        $idestado=DocenteCursoGrado::find($id)->idestado;
        return response()->json(['success'=>'Se han actualizado los datos de este registro correctamente']);
    }
}
