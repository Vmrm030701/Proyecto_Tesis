<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\Grado;
use App\Matricula;
use App\Nivel;
use App\Seccion;
use Illuminate\Http\Request;

class MatriculaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index(Request $request)
    {
        $matriculas=Matricula::join('estados','estados.idestado','=','matriculas.idestado')
        ->join('grados','grados.idgrado','=','matriculas.idgrado')
        ->join('secciones','secciones.idseccion','=','matriculas.idseccion')
        ->join('alumnos','alumnos.idalumno','=','matriculas.idalumno')
        ->select('matriculas.idmatricula','matriculas.fechamatricula','matriculas.escala','matriculas.añoescolar',
        Matricula::raw('concat(alumnos.nombres," ",alumnos.apellidos) as alumno'),'grados.grado',
        'secciones.seccion','matriculas.idestado','estados.estado')
        ->orderBy('matriculas.idmatricula')
        ->get();
        return view('matricula.index',['matriculas'=>$matriculas]);
    }

    public function create()
    {   
        $matriculas=Matricula::all();
        $grados=Grado::all();
        $secciones=Seccion::all();
        $alumnos=Alumno::select('alumnos.idalumno',Alumno::raw('concat(alumnos.nombres," ",alumnos.apellidos) as alumno'),'alumnos.idestado')
        ->get();
        return response()->json([$matriculas,$grados,$secciones,$alumnos]);
    }

    public function store(Request $request)
    {
        $matricula=Matricula::create($request->all());
        $matricula->save();
        return response()->json($matricula);
    }

    public function show($id)
    {
        $matriculas=Matricula::find($id);
        $idalumno=$matriculas->idalumno;
        $alumno=Alumno::where('idalumno',$idalumno)->get();
        $idgrado=$matriculas->idgrado;
        $grado=Grado::where('idgrado',$idgrado)->get(); 
        $idseccion=$matriculas->idseccion;
        $secciones=Seccion::where('idseccion',$idseccion)->get();     
        return response()->json([$matriculas,$alumno,$grado,$secciones]);
    }
    
    public function edit($id)
    {
        $matriculas=Matricula::find($id);
        $grado=Grado::all();
        
        $secciones=Seccion::all();
        $alumno=Alumno::all();
        return response()->json([$matriculas,$alumno,$grado,$secciones]);
    }
    
    public function update(Request $request, $id)
    {
        Matricula::find($id)->update($request->all());
        return response()->json(['success'=>'Se han actualizado los datos de este registro correctamente']);
    }
}
