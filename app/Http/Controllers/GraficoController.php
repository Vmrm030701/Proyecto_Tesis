<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Alumno;
use App\Matricula;
use App\Nota;
use App\DocenteCursoGrado;
use DB;

class GraficoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function AlumnoPorGrado(){
        
        $alumno=Matricula::select(DB::raw('count(*) as CANTIDAD,g.grado as grado')) 
        ->join('grados as g','matriculas.idgrado','=','g.idgrado')      
        ->where('matriculas.idestado','=',1)         
        ->groupBy('g.grado')
        ->get();   

        
        $alumnoAño=Matricula::select(DB::raw('count(*) as CANTIDAD,añoescolar as AÑO'))              
        ->groupBy('añoescolar')
        ->get();

        $alumnoPais=Alumno::select(DB::raw('count(*) as CANTIDAD,PN.paisnacimiento AS PAIS'))
        ->join('ciudadesnacimiento as CN','CN.idciudadnacimiento','=','alumnos.idciudadnacimiento')   
        ->join('estadosnacimiento as EN','EN.idestadonacimiento','=','CN.idestadonacimiento')   
        ->join('paisesnacimiento as PN','PN.idpaisnacimiento','=','EN.idpaisnacimiento')       
        ->where('alumnos.idestado','=',1)         
        ->groupBy('PN.paisnacimiento')
        ->get();

        $alumnoEstado=Alumno::select(DB::raw('count(*) as CANTIDAD,EN.estadonacimiento AS ESTADO'))
        ->join('ciudadesnacimiento as CN','CN.idciudadnacimiento','=','alumnos.idciudadnacimiento')   
        ->join('estadosnacimiento as EN','EN.idestadonacimiento','=','CN.idestadonacimiento')   
        ->join('paisesnacimiento as PN','PN.idpaisnacimiento','=','EN.idpaisnacimiento')       
        ->where('alumnos.idestado','=',1)         
        ->groupBy('EN.estadonacimiento')
        ->get();
        
        $alumnoCiudad=Alumno::select(DB::raw('count(*) as CANTIDAD,CN.ciudadnacimiento AS CIUDAD'))
        ->join('ciudadesnacimiento as CN','CN.idciudadnacimiento','=','alumnos.idciudadnacimiento')   
        ->join('estadosnacimiento as EN','EN.idestadonacimiento','=','CN.idestadonacimiento')   
        ->join('paisesnacimiento as PN','PN.idpaisnacimiento','=','EN.idpaisnacimiento')       
        ->where('alumnos.idestado','=',1)         
        ->groupBy('CN.ciudadnacimiento')
        ->get();

        
        $alumnoPaisV=Alumno::select(DB::raw('count(*) as CANTIDAD,PAV.paisvivienda AS PAIS'))
        ->join('distritosvivienda as DV','DV.iddistritovivienda','=','alumnos.iddistritovivienda')
        ->join('provinciasvivienda as PV','PV.idprovinciavivienda','=','DV.idprovinciavivienda')   
        ->join('departamentosvivienda as DPV','PV.iddepartamentovivienda','=','DPV.iddepartamentovivienda')    
        ->join('paisesvivienda as PAV','PAV.idpaisvivienda','=','DPV.idpaisvivienda')               
        ->where('alumnos.idestado','=',1)         
        ->groupBy('PAV.paisvivienda')
        ->get();

        $alumnoDepartamentoV=Alumno::select(DB::raw('count(*) as CANTIDAD,DPV.departamentovivienda AS DEPARTAMENTO'))
        ->join('distritosvivienda as DV','DV.iddistritovivienda','=','alumnos.iddistritovivienda')
        ->join('provinciasvivienda as PV','PV.idprovinciavivienda','=','DV.idprovinciavivienda')   
        ->join('departamentosvivienda as DPV','PV.iddepartamentovivienda','=','DPV.iddepartamentovivienda')    
        ->join('paisesvivienda as PAV','PAV.idpaisvivienda','=','DPV.idpaisvivienda')               
        ->where('alumnos.idestado','=',1)         
        ->groupBy('DPV.departamentovivienda')
        ->get();

        $alumnoProvinciaV=Alumno::select(DB::raw('count(*) as CANTIDAD,PV.provinciavivienda AS PROVINCIA'))
        ->join('distritosvivienda as DV','DV.iddistritovivienda','=','alumnos.iddistritovivienda')
        ->join('provinciasvivienda as PV','PV.idprovinciavivienda','=','DV.idprovinciavivienda')   
        ->join('departamentosvivienda as DPV','PV.iddepartamentovivienda','=','DPV.iddepartamentovivienda')    
        ->join('paisesvivienda as PAV','PAV.idpaisvivienda','=','DPV.idpaisvivienda')               
        ->where('alumnos.idestado','=',1)         
        ->groupBy('PV.provinciavivienda')
        ->get();

        $alumnoDistritoV=Alumno::select(DB::raw('count(*) as CANTIDAD,DV.distritovivienda AS DISTRITO'))
        ->join('distritosvivienda as DV','DV.iddistritovivienda','=','alumnos.iddistritovivienda')
        ->join('provinciasvivienda as PV','PV.idprovinciavivienda','=','DV.idprovinciavivienda')   
        ->join('departamentosvivienda as DPV','PV.iddepartamentovivienda','=','DPV.iddepartamentovivienda')    
        ->join('paisesvivienda as PAV','PAV.idpaisvivienda','=','DPV.idpaisvivienda')               
        ->where('alumnos.idestado','=',1)         
        ->groupBy('DV.distritovivienda')
        ->get();

        $DocenteCurso=DocenteCursoGrado::select(DB::raw('count(*) as CANTIDAD, D.apellidos AS APELLIDOS'))
        ->join('docentes as D','D.iddocente','=','docentes_cursos_grados.iddocente')  
        ->join('cursos as C','C.idcurso','=','docentes_cursos_grados.idcurso')            
        ->where('D.idestado','=',1)         
        ->groupBy('D.apellidos')
        ->get();

        return view('graficos.alumnosporgrado',['DocenteCurso'=>$DocenteCurso,'alumnoPaisV'=>$alumnoPaisV,'alumnoProvinciaV'=>$alumnoProvinciaV,'alumnoDepartamentoV'=>$alumnoDepartamentoV,'alumnoDistritoV'=>$alumnoDistritoV,'alumnoEstado'=>$alumnoEstado,'alumnoCiudad'=>$alumnoCiudad,'alumno'=>$alumno,'alumnoAño'=>$alumnoAño,'alumnoPais'=>$alumnoPais]);
    }  
}