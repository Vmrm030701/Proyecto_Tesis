<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Seccion;

use App\Grado;

use App\Estado;

use App\Nivel;

class SeccionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index(Request $request)
    {
        $secciones=Seccion::join('estados','estados.idestado','=','secciones.idestado')
        ->join('grados','grados.idgrado','=','secciones.idgrado')
        ->select('secciones.idseccion','secciones.idestado','estados.estado as estado','secciones.seccion','secciones.idgrado','grados.grado as grado', 'grados.idestado as estadogrado')
        ->orderBy('secciones.idgrado')
        ->orderBy('secciones.seccion')
        ->get();
        return view('seccion.index',['secciones'=>$secciones]);
    }

    public function create()
    {
        $seccion=Seccion::all();
        $cantidadSeccion=Seccion::select('secciones.idgrado',Seccion::raw('count(*) as cantidadSeccion'))->groupBy('secciones.idgrado')->get();
        $grado=Grado::all();
        return response()->json([$seccion,$grado,$cantidadSeccion]);
    }

    public function store(Request $request)
    {
        $seccion=Seccion::create($request->all());
        $grado=Grado::all();
        $seccion->save();
        return response()->json([$seccion,$grado]);
    }

    public function show($id)
    {
        $seccion=Seccion::find($id);
        $idgrado=$seccion->idgrado;
        $grado=Grado::where('idgrado',$idgrado)->get();
        $idestado=$seccion->idestado;
        $estado=Estado::where('idestado',$idestado)->get();
        return response()->json([$seccion,$grado,$estado]);
    }

    public function edit($id)
    {
        $seccion=Seccion::find($id);
        $idgrado=$seccion->idgrado;
        $grado=Grado::where('idgrado',$idgrado)->get();
        return response()->json([$seccion,$grado]);
    }

    public function update(Request $request, $id)
    {
        Seccion::find($id)->update($request->all());
        $idestado=Seccion::find($id)->idestado;
        return response()->json(['success'=>'Se han actualizado los datos de este registro correctamente']);
    }
}
