<?php

namespace App\Http\Controllers;

use App\CursoGrado;
use App\DocenteCursoGrado;
use Illuminate\Http\Request;

use App\Grado;

use App\Nivel;

use App\Estado;

use App\Seccion;

class GradoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index(Request $request)
    {
        $buscarpor=$request->get('buscarpor');
        $grados=Grado::join('estados','estados.idestado','=','grados.idestado')
        ->join('niveles','niveles.idnivel','=','grados.idnivel')
        ->select('grados.idgrado','grados.idestado','estados.estado as estado','grados.grado','grados.idnivel','niveles.nivel as nivel')
        ->orderBy('grados.idgrado')
        ->where('grado','like',''.$buscarpor.'%')
        ->get();
        return view('grado.index',['grados'=>$grados,'buscarpor'=>$buscarpor]);
    }


    public function store(Request $request)
    {
        $grado=Grado::create($request->all());
        $grado->save();
        return response()->json($grado);
    }

    public function show($id)
    {
        $grado=Grado::find($id);
        $idnivel=$grado->idnivel;
        $nivel=Nivel::where('idnivel',$idnivel)->get();
        $idestado=$grado->idestado;
        $estado=Estado::where('idestado',$idestado)->get();
        return response()->json([$grado,$nivel,$estado]);
    }
    
    public function edit($id)
    {
        $grado=Grado::find($id);
        $idnivel=$grado->idnivel;
        $nivel=Nivel::where('idnivel',$idnivel)->get();
        $estado=Estado::all();
        return response()->json([$grado,$nivel,$estado]);
    }
    public function update(Request $request, $id)
    {
        Grado::find($id)->update($request->all());
        $idestado=Grado::find($id)->idestado;
        if($idestado=2)
        {
            $idgrado=Grado::find($id)->idgrado;
            $seccion=Seccion::where('idgrado',$idgrado)->update(array('idestado'=>2));
            $docente_curso_grado=DocenteCursoGrado::where('idgrado',$idgrado)->update(array('idestado'=>2));
        }
        return response()->json(['success'=>'Se han actualizado los datos de este registro correctamente']);
    }
    public function destroy(Request $request, $id)
    {
        Grado::find($id)->update($request->all());
        return response()->json(['success'=>'Se han eliminado los datos de este registro correctamente']);
    }
}
