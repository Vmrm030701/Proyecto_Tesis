<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\CapaciadadCurso;
use App\Capacidad;
use App\Matricula;
use App\Nota;
use App\Unidad;
use App\DocenteCursoGrado;
use Illuminate\Http\Request;

class NotaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index(Request $request)
    {
        $idgrado=request('idgrado');
        $notas=Nota::join('matriculas','matriculas.idmatricula','=','notas.idmatricula')
        ->join('alumnos','alumnos.idalumno','=','matriculas.idalumno')
        ->join('capacidades_cursos','capacidades_cursos.idcapacidadcurso','=','notas.idcapacidadcurso')
        ->join('cursos','cursos.idcurso','=','capacidades_cursos.idcurso')
        ->join('capacidades','capacidades.idcapacidad','=','capacidades_cursos.idcapacidad')
        ->join('unidades','unidades.idunidad','=','notas.idunidad')
        ->select('alumnos.nombres','cursos.curso','capacidades.capacidad','unidades.unidad','notas.nota')
        ->orderBy('notas.idnota')
        ->get();
        $alumnosmatriculados=Matricula::join('alumnos','alumnos.idalumno','=','matriculas.idalumno')
        ->select('matriculas.idmatricula','matriculas.idalumno',Alumno::raw('concat(alumnos.nombres," ",alumnos.apellidos) as alumno'),'matriculas.idgrado')
        ->get();
        $cursosdelalumno=Matricula::join('docentes_cursos_grados','docentes_cursos_grados.idgrado','=','matriculas.idgrado')
        ->join('cursos','cursos.idcurso','=','docentes_cursos_grados.idcurso')
        ->join('capacidades_cursos','capacidades_cursos.idcurso','=','cursos.idcurso')
        ->select('capacidades_cursos.idcurso','cursos.curso')
        ->groupBy('capacidades_cursos.idcurso','cursos.curso')
        ->where('docentes_cursos_grados.idgrado','=',$idgrado)
        ->get();
        $capacidadesdelcurso=CapaciadadCurso::join('capacidades','capacidades.idcapacidad','=','capacidades_cursos.idcapacidad')
        ->select('capacidades_cursos.idcapacidad','capacidades.capacidad')
        ->get();
        $unidades=Unidad::all();
        $idcurso=CapaciadadCurso::select('capacidades_cursos.idcurso')
        ->groupBy('capacidades_cursos.idcurso')
        ->get();
        $cursosporgradopordocente=DocenteCursoGrado::join('docentes','docentes.iddocente','=','docentes_cursos_grados.iddocente')
        ->join('cursos','cursos.idcurso','=','docentes_cursos_grados.idcurso')
        ->join('grados','grados.idgrado','=','docentes_cursos_grados.idgrado')
        ->join('capacidades_cursos','capacidades_cursos.idcurso','=','docentes_cursos_grados.idcurso')
        ->select('docentes_cursos_grados.iddocente','docentes.dni',
        'docentes_cursos_grados.idgrado','grados.grado','docentes_cursos_grados.idcurso','cursos.codigo',
        'docentes_cursos_grados.idestado')
        ->groupBy('docentes_cursos_grados.iddocente','docentes.dni',
        'docentes_cursos_grados.idgrado','grados.grado','docentes_cursos_grados.idcurso','cursos.codigo',
        'docentes_cursos_grados.idestado')
        ->get();
        return view('nota.index',['notas'=>$notas,'alumnosmatriculados'=>$alumnosmatriculados,
        'capacidadesdelcurso'=>$capacidadesdelcurso,'unidades'=>$unidades,'cursosdelalumno'=>$cursosdelalumno,'idgrado'=>$idgrado,'cursosporgradopordocente'=>$cursosporgradopordocente]);
    }

    public function datos()
    {
        $notas=Nota::join('matriculas','matriculas.idmatricula','=','notas.idmatricula')
        ->join('alumnos','alumnos.idalumno','=','matriculas.idalumno')
        ->join('capacidades_cursos','capacidades_cursos.idcapacidadcurso','=','notas.idcapacidadcurso')
        ->join('cursos','cursos.idcurso','=','capacidades_cursos.idcurso')
        ->join('capacidades','capacidades.idcapacidad','=','capacidades_cursos.idcapacidad')
        ->join('unidades','unidades.idunidad','=','notas.idunidad')
        ->select('notas.idnota','matriculas.idmatricula','alumnos.nombres','cursos.idcurso','cursos.curso','capacidades.idcapacidad','capacidades.capacidad','unidades.unidad','notas.nota')
        ->orderBy('notas.idnota')
        ->get();

        $idgrado=request('idgrado');
        $dnidocente=request('dnidocente');
        $alumnosdelgrado=Matricula::join('alumnos','alumnos.idalumno','=','matriculas.idalumno')
        ->select('matriculas.idalumno','alumnos.nombres','alumnos.apellidos','matriculas.idmatricula')
        ->where('matriculas.idgrado','=',$idgrado)
        ->get();

        $idcurso=request('idcurso');
        $capacidadesdelcurso=CapaciadadCurso::join('capacidades','capacidades.idcapacidad','=','capacidades_cursos.idcapacidad')
        ->select('capacidades_cursos.idcapacidad','capacidades.capacidad','capacidades.abreviatura','capacidades_cursos.orden')
        ->where('capacidades_cursos.idcurso','=',$idcurso)
        ->orderBy('capacidades_cursos.orden')
        ->get();

        $unidades=Unidad::all();

        $idcapacidad=request('idcapacidad');
        $idcapacidadcurso=CapaciadadCurso::select('capacidades_cursos.idcapacidadcurso','capacidades_cursos.idcapacidad')
        ->where('capacidades_cursos.idcurso','=',$idcurso)
        ->get();

        $idunidad=request('idunidad');
        //de ese curso, de esa unidad de ese alumno
        $notasexistentes=Nota::join('matriculas','matriculas.idmatricula','=','notas.idmatricula')
        ->join('capacidades_cursos','capacidades_cursos.idcapacidadcurso','=','notas.idcapacidadcurso')
        ->join('unidades','unidades.idunidad','=','notas.idunidad')
        ->select('notas.idnota','capacidades_cursos.orden','notas.nota','matriculas.idmatricula','capacidades_cursos.idcapacidad','unidades.idunidad','capacidades_cursos.idcapacidadcurso')
        ->where('capacidades_cursos.idcurso','=',$idcurso)
        ->orderBy('capacidades_cursos.orden')
        ->get();



        return response()->json([$alumnosdelgrado,$capacidadesdelcurso,$notas,$unidades,$idcapacidadcurso,$notasexistentes]);
    }

    public function store(Request $request)
    {
        $nota=Nota::create($request->all());
        $nota->save();

        return response()->json($nota);
    }

    public function update(Request $request, $id)
    {
        Nota::find($id)->update($request->all());
        return response()->json(['success'=>'Se han actualizado los datos de este registro correctamente']);
    }
}
