<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\CapaciadadCurso;
use App\Capacidad;
use App\Curso;
use App\CursoGrado;
use App\Docente;
use App\DocenteCursoGrado;
use App\Grado;
use App\Matricula;
use App\Nota;
use App\Seccion;
use Mockery\Matcher\Not;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade as PDF;

class PdfController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function PDFGrados()
    {
        $grados=Grado::join('estados','estados.idestado','=','grados.idestado')
        ->join('niveles','niveles.idnivel','=','grados.idnivel')
        ->select('grados.idgrado','grados.idestado','estados.estado as estado','grados.grado','grados.idnivel','niveles.nivel as nivel')
        ->orderBy('grados.idgrado')
        ->get();
        $pdf = PDF::loadView('pdf/grados',['grados'=>$grados]);
        return $pdf->download('Lista De Grados.pdf');
    }

    public function PDFSecciones()
    {
        $secciones=Seccion::join('estados','estados.idestado','=','secciones.idestado')
        ->join('grados','secciones.idgrado','=','grados.idgrado')
        ->join('niveles','niveles.idnivel','=','grados.idnivel')
        ->select('grados.idgrado','estados.idestado','grados.grado','niveles.nivel as nivel','secciones.seccion')
        ->orderBy('grados.idgrado')
        ->get();
        $pdf = PDF::loadView('pdf/secciones',['secciones'=>$secciones]);
        return $pdf->download('Lista De Secciones.pdf');
    }

    public function PDFCursos()
    {
        $cursos=Curso::join('estados','estados.idestado','=','cursos.idestado')        
        ->select('cursos.codigo','estados.idestado','cursos.curso')       
        ->get();
        $pdf = PDF::loadView('pdf/cursos',['cursos'=>$cursos]);
        return $pdf->download('Lista De Cursos.pdf');
    }

    public function PDFCapacidades()
    {
        $capacidades=Capacidad::join('estados','estados.idestado','=','capacidades.idestado')
        ->select('estados.idestado','capacidades.idcapacidad','capacidades.capacidad','capacidades.abreviatura')
        ->get();
        $pdf = PDF::loadView('pdf/capacidades',['capacidades'=>$capacidades]);
        return $pdf->download('Lista De Capacidades.pdf');
    }

    public function PDFDocentes()
    {
        $docentes=Docente::join('estados','estados.idestado','=','docentes.idestado')
        ->join('estadosciviles','estadosciviles.idestadocivil','=','docentes.idestadocivil')
        ->select('estados.idestado','docentes.nombres','docentes.apellidos','docentes.dni','docentes.fechaingreso','estadosciviles.estadocivil')
        ->get();
        $pdf = PDF::loadView('pdf/docentes',['docentes'=>$docentes]);
        return $pdf->download('Lista De Docentes.pdf');
    }

    
    public function PDfAlumnos()
    {   
        $Alumnos=Alumno::join('estados','estados.idestado','=','alumnos.idestado')
        ->select('alumnos.CodigoEducando','alumnos.dni','alumnos.apellidos','alumnos.nombres','estados.idestado')->get();
        $pdf = PDF::loadView('pdf/alumnos',['alumnos'=>$Alumnos]);
        return $pdf->download('Lista De Alumnas.pdf');
    }

    public function PDFAsignacionDocentesCursosGrado()
    {
        $docentescursosgrado=DocenteCursoGrado::join('estados','estados.idestado','=','docentes_cursos_grados.idestado')
        ->join('docentes','docentes.iddocente','=','docentes_cursos_grados.iddocente')
        ->join('cursos','cursos.idcurso','=','docentes_cursos_grados.idcurso')
        ->join('grados','grados.idgrado','=','docentes_cursos_grados.idgrado')
        ->join('niveles','niveles.idnivel','=','grados.idnivel')
        ->select(DocenteCursoGrado::raw('concat(docentes.nombres," ",docentes.apellidos) as docente'),
        'cursos.curso','cursos.codigo','grados.grado','docentes_cursos_grados.idestado','niveles.nivel')        
        ->orderBy('niveles.idnivel')
        ->get();      
        $pdf = PDF::loadView('pdf/asignaciondocentescursosgrado',['docentescursosgrado'=>$docentescursosgrado]);
        return $pdf->download('Lista De Docentes Y Cursos De Grados.pdf');
    }

    public function PDFAsignacionCapacidadesCursos()
    {
        $capacidadescursos=CapaciadadCurso::join('estados','estados.idestado','=','capacidades_cursos.idestado')
        ->join('capacidades','capacidades.idcapacidad','=','capacidades_cursos.idcapacidad')
        ->join('cursos','cursos.idcurso','=','capacidades_cursos.idcurso')        
        ->select('cursos.curso','capacidades_cursos.orden','capacidades.capacidad','estados.idestado')  
        ->orderBy('cursos.curso')
        ->orderBy('capacidades_cursos.orden')
        ->get();        
        $pdf = PDF::loadView('pdf/asignacioncapacidadescursos',['capacidadescursos'=>$capacidadescursos]);
        return $pdf->download('Lista De Capacidades Y Cursos.pdf');
    }

    public function PDFMatriculas()
    {
        $matriculas=Matricula::join('estados','estados.idestado','=','matriculas.idestado')
        ->join('alumnos','alumnos.idalumno','=','matriculas.idalumno')
        ->join('grados','matriculas.idgrado','=','grados.idgrado')
        ->join('secciones','secciones.idseccion','=','matriculas.idseccion')
        ->select('matriculas.idmatricula','matriculas.fechamatricula','estados.idestado','grados.grado','secciones.seccion','alumnos.nombres','alumnos.apellidos')
        ->orderBy('matriculas.idmatricula')
        ->get();
        $pdf = PDF::loadView('pdf/matriculas',['matriculas'=>$matriculas]);
        return $pdf->download('Lista De Matriculas.pdf');
    }

    public function PDFSeccionesGrado($idgrado)
    {
        $seccionesgrado=Seccion::join('estados','estados.idestado','=','secciones.idestado')
        ->select('secciones.seccion','secciones.idestado','estados.estado')
        ->where('secciones.idgrado','=',$idgrado)
        ->orderBy('secciones.seccion')
        ->get();
        $grado=Grado::find($idgrado);
        $nombregrado=$grado->grado;
        $pdf = PDF::loadView('pdf/seccionesgrado',['seccionesgrado'=>$seccionesgrado,'grado'=>$grado]);
        return $pdf->download('Lista De Secciones De '.$nombregrado.'.pdf');
    }

    public function PDFDocentesCursosGrado($idgrado)
    {
        $docentescursosgrado=DocenteCursoGrado::join('estados','estados.idestado','=','docentes_cursos_grados.idestado')
        ->join('docentes','docentes.iddocente','=','docentes_cursos_grados.iddocente')
        ->join('cursos','cursos.idcurso','=','docentes_cursos_grados.idcurso')
        ->join('grados','grados.idgrado','=','docentes_cursos_grados.idgrado')
        ->select(DocenteCursoGrado::raw('concat(docentes.nombres," ",docentes.apellidos) as docente'),
        'cursos.codigo','cursos.curso','grados.grado','docentes_cursos_grados.idestado')
        ->where('docentes_cursos_grados.idgrado','=',$idgrado)
        ->orderBy('cursos.curso')
        ->get();
        $grado=Grado::find($idgrado);
        $nombregrado=$grado->grado;
        $pdf = PDF::loadView('pdf/docentescursosgrado',['docentescursosgrado'=>$docentescursosgrado,'grado'=>$grado]);
        return $pdf->download('Lista De Docentes Y Cursos De '.$nombregrado.'.pdf');
    }

    public function PDFListaAlumnosGrado($idgrado)
    {
        $alumnosmatriculados=Matricula::join('alumnos','alumnos.idalumno','=','matriculas.idalumno')
        ->select(Alumno::raw('concat(alumnos.nombres," ",alumnos.apellidos) as alumno'),'matriculas.idestado')
        ->where('matriculas.idgrado','=',$idgrado)
        ->orderBy('alumnos.apellidos')
        ->orderBy('alumnos.nombres')
        ->get();
        $grado=Grado::find($idgrado);
        $nombregrado=$grado->grado;
        $pdf = PDF::loadView('pdf/listaalumnosgrado',['alumnosmatriculados'=>$alumnosmatriculados,'grado'=>$grado]);
        return $pdf->download('Lista Alumnas De '.$nombregrado.'.pdf');
    }
    
    public function PDFLibretasGrado($idgrado)
    {
        $alumnosmatriculados=Matricula::join('alumnos','alumnos.idalumno','=','matriculas.idalumno')
        ->join('secciones','secciones.idseccion','=','matriculas.idseccion')
        ->select(Alumno::raw('concat(alumnos.nombres," ",alumnos.apellidos) as alumno'),'secciones.seccion','matriculas.idestado')
        ->where('matriculas.idgrado','=',$idgrado)
        ->orderBy('alumnos.apellidos')
        ->orderBy('alumnos.nombres')
        ->get();
        $notas=Nota::join('matriculas','matriculas.idmatricula','=','notas.idmatricula')
        ->join('alumnos','alumnos.idalumno','=','matriculas.idalumno')
        ->join('capacidades_cursos','capacidades_cursos.idcapacidadcurso','=','notas.idcapacidadcurso')
        ->join('cursos','cursos.idcurso','=','capacidades_cursos.idcurso')
        ->join('capacidades','capacidades.idcapacidad','=','capacidades_cursos.idcapacidad')
        ->join('unidades','unidades.idunidad','=','notas.idunidad')
        ->select(Alumno::raw('concat(alumnos.nombres," ",alumnos.apellidos) as alumno'),'cursos.curso','capacidades.capacidad','unidades.unidad','notas.idunidad','notas.nota')
        ->orderBy('alumnos.apellidos')
        ->orderBy('alumnos.nombres')
        ->orderBy('cursos.curso')
        ->orderBy('capacidades_cursos.orden')
        ->get();
        $cursos=Nota::join('capacidades_cursos','capacidades_cursos.idcapacidadcurso','=','notas.idcapacidadcurso')
        ->join('cursos','cursos.idcurso','=','capacidades_cursos.idcurso')
        ->select('cursos.curso','cursos.idcurso')
        ->groupBy('cursos.curso','cursos.idcurso')
        ->get();
        $capacidades=Nota::join('capacidades_cursos','capacidades_cursos.idcapacidadcurso','=','notas.idcapacidadcurso')
        ->join('cursos','cursos.idcurso','=','capacidades_cursos.idcurso')
        ->join('capacidades','capacidades.idcapacidad','=','capacidades_cursos.idcapacidad')
        ->select('cursos.curso','capacidades.capacidad','capacidades_cursos.orden')
        ->groupBy('cursos.curso','capacidades.capacidad','capacidades_cursos.orden')
        ->orderBy('capacidades_cursos.orden')
        ->get();
        $capacidadesxcurso=CapaciadadCurso::select('capacidades_cursos.idcurso',Seccion::raw('count(*) as cantidadCapacidades'))->groupBy('capacidades_cursos.idcurso')->get();
        $grado=Grado::find($idgrado);
        $nombregrado=$grado->grado;
        $pdf = PDF::loadView('pdf/libretasgrado',['alumnosmatriculados'=>$alumnosmatriculados,'notas'=>$notas,'cursos'=>$cursos,'capacidades'=>$capacidades,'capacidadesxcurso'=>$capacidadesxcurso,'grado'=>$grado]);
        return $pdf->download('Libretas De '.$nombregrado.'.pdf');
    }
}