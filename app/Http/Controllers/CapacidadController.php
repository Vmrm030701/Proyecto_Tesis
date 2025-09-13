<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Grado;

use App\Nivel;

use App\Estado;

use App\Seccion;

use App\Capacidad;
use App\Curso;

class CapacidadController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
  
    public function index(Request $request)
    {   
        $capacidades=Capacidad::join('estados','estados.idestado','=','capacidades.idestado')
        ->select('capacidades.idcapacidad','capacidades.capacidad','capacidades.abreviatura','capacidades.idestado','estados.estado as estado')
        ->get();
        return view('capacidad.index',['capacidades'=>$capacidades]);
    }

 
    public function create()
    {   
        $capacidad=Capacidad::all();
        return response()->json([$capacidad]);
    }

    public function store(Request $request)
    {
        $capacidad=Capacidad::create($request->all());
        $capacidad->save();
        return response()->json($capacidad);
    }
    public function show($id)
    {
        $capacidad=Capacidad::find($id);
        $idestado=$capacidad->idestado;
        $estado=Estado::where('idestado',$idestado)->get();
        return response()->json([$capacidad,$estado]);
    }

    public function edit($id)
    {
        $capacidad=Capacidad::find($id);
        return response()->json($capacidad);
    }

    public function update(Request $request, $id)
    {
        Capacidad::find($id)->update($request->all());
        return response()->json(['success'=>'Se han actualizado los datos de este registro correctamente']);
    
    }

    public function destroy(Request $request,$id)
    {
        Capacidad::find($id)->update($request->all());
        return response()->json(['success'=>'Se han eliminado los datos de este registro correctamente']);
    }
}
