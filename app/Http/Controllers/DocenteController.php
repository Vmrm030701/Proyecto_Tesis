<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Docente;
use App\Estado;
use App\Curso;
use App\EstadoCivil;

class DocenteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
  
    public function index()
    {
        $docentes=Docente::join('estadosciviles','estadosciviles.idestadocivil','=','docentes.idestadocivil')
        ->join('estados','estados.idestado','=','docentes.idestado')
        ->select(
            'docentes.iddocente',
            'docentes.dni',
            'docentes.nombres',
            'docentes.apellidos',
            'docentes.idestado',
            'estados.estado as estado_docente'  
        )
        ->orderBy('docentes.iddocente')
        ->get();
        return view('docente.index',['docentes'=>$docentes]);
    }

  
    public function create()
    {
        $docente=Docente::all();
        $estadocivil=EstadoCivil::all();
        return response()->json([$docente,$estadocivil]);
    }

   
    public function store(Request $request)
    {
        $docente=Docente::create($request->all());
        $estadocivil=EstadoCivil::all();
        $docente->save();
        return response()->json([$docente,$estadocivil]);
    }

   
    public function show($id)
    {
        $docente=Docente::find($id); 
       
        $idestadocivil=$docente->idestadocivil;
        $estadocivil=EstadoCivil::where('idestadocivil',$idestadocivil)->get();
       
        $idestado=$docente->idestado;
        $estado=Estado::where('idestado',$idestado)->get();

        return response()->json([$docente,$estadocivil,$estado]);
    }

    public function edit($id)
    {
        $docente=Docente::find($id); 
       
        $estadocivil=EstadoCivil::all();

        $idestado=$docente->idestado;
        $estado=Estado::where('idestado',$idestado)->get();

        return response()->json([$docente,$estadocivil,$estado]);
    }

   
    public function update(Request $request, $id)
    {
        Docente::find($id)->update($request->all());
        return response()->json(['success'=>'Se han actualizado los datos de este registro correctamente']);
    }

  
    public function destroy($id)
    {
    }
}
