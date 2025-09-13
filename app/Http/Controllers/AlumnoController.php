<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Estado;
use App\Alumno;
use App\AguaPotable;
use App\Desague;
use App\EnergiaElectrica;
use App\Idioma;
use App\Material;
use App\Religion;
use App\Provincia;
use App\DistritoNacimiento;
use App\DistritoVivienda;
use App\Departamento;
use App\DepartamentoVivienda;
use App\EstadoNacimiento;
use App\Pais;
use App\PaisNacimiento;
use App\PaisVivienda;
use App\ProvinciaVivienda;
use App\Sssh;
use App\CiudadNacimiento;
class AlumnoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index(Request $request)
    {
       
        $alumnos=Alumno::join('estados','estados.idestado','=','alumnos.idestado')
        ->join('desagues','desagues.iddesague','=','alumnos.iddesague')
        ->join('energias_electricas','energias_electricas.idenergia_electrica','=','alumnos.idenergia_electrica')
        ->join('idiomas','idiomas.ididioma','=','alumnos.ididioma')
        ->join('materiales','materiales.idmaterial','=','alumnos.idmaterial')
        ->join('religiones','religiones.idreligion','=','alumnos.idreligion')
        ->join('sshhs','sshhs.idsshh','=','alumnos.idsshh')
        ->join('aguas_potables','aguas_potables.idagua_potable','=','alumnos.idagua_potable')
        ->join('ciudadesnacimiento','ciudadesnacimiento.idciudadnacimiento','=','alumnos.idciudadnacimiento')  
        ->join('distritosvivienda','distritosvivienda.iddistritovivienda','=','alumnos.iddistritovivienda')      
        ->select('alumnos.CodigoEducando','alumnos.dni','estados.estado','alumnos.apellidos','alumnos.nombres',
        'alumnos.sexo','alumnos.idalumno')                
        ->get();
         return view('alumno.index',['alumnos'=>$alumnos]); 
    }

    public function show($id)
    {
        $alumno=Alumno::find($id); 
        $idagua_potable=$alumno->idagua_potable;
        $agua_potable=AguaPotable::where('idagua_potable',$idagua_potable)->get();

        $iddesague=$alumno->iddesague;
        $desague=Desague::where('iddesague',$iddesague)->get();

        $idenergia_electrica=$alumno->idenergia_electrica;
        $energia_electrica=EnergiaElectrica::where('idenergia_electrica',$idenergia_electrica)->get();
        $ididioma=$alumno->ididioma;
        $idioma=Idioma::where('ididioma',$ididioma)->get();

        $idciudadnacimiento=$alumno->idciudadnacimiento;
        $lugarnacimiento=CiudadNacimiento::where('idciudadnacimiento',$idciudadnacimiento)        
        ->join('estadosnacimiento','estadosnacimiento.idestadonacimiento','=','ciudadesnacimiento.idestadonacimiento')
        ->join('paisesnacimiento','paisesnacimiento.idpaisnacimiento','=','estadosnacimiento.idpaisnacimiento')
        ->select('ciudadesnacimiento.ciudadnacimiento','estadosnacimiento.estadonacimiento','paisesnacimiento.paisnacimiento')
        ->get();

        $iddistritovivienda=$alumno->iddistritovivienda;
        $lugarvivienda=DistritoVivienda::where('iddistritovivienda',$iddistritovivienda)       
        ->join('provinciasvivienda','provinciasvivienda.idprovinciavivienda','=','distritosvivienda.idprovinciavivienda')
        ->join('departamentosvivienda','departamentosvivienda.iddepartamentovivienda','=','provinciasvivienda.iddepartamentovivienda')
        ->join('paisesvivienda','paisesvivienda.idpaisvivienda','=','departamentosvivienda.idpaisvivienda')
        ->select('distritosvivienda.distritovivienda','provinciasvivienda.provinciavivienda','departamentosvivienda.departamentovivienda','paisesvivienda.paisvivienda')
        ->get();
        $idmaterial=$alumno->idmaterial;
        $material=Material::where('idmaterial',$idmaterial)->get();
        $idsshh=$alumno->idsshh;
        $sshh=Sssh::where('idsshh',$idsshh)->get();
        $idreligion=$alumno->idreligion;
        $religion=Religion::where('idreligion',$idreligion)->get();                 
        $idestado=$alumno->idestado;
        $estado=Estado::where('idestado',$idestado)->get();

        return response()->json([$alumno,$agua_potable,$desague,$energia_electrica, $idioma,$lugarnacimiento,$lugarvivienda,$material,$sshh, $religion,$estado]);
    }

    public function create()
    {
        $alumno=Alumno::all();
        $aguapotable=AguaPotable::all();        
        $desague=Desague::all();        
        $energia_electrica=EnergiaElectrica::all();    
        $idioma=Idioma::all();      
        $material=Material::all();      
        $sssh=Sssh::all();         
        $religion=Religion::all();  
        $paisvivienda=PaisVivienda::all();   
        $departamentovivienda=DepartamentoVivienda::all();  
        $provinciavivienda=ProvinciaVivienda::all();      
        $distritovivienda=DistritoVivienda::all();    
        $paisnacimiento=PaisNacimiento::all();
        $estadonacimiento=EstadoNacimiento::all();
        $ciudadnacimiento=DB::table('ciudadesnacimiento')->get();
        
        return response()->json([$alumno,$aguapotable,$desague,$energia_electrica,$idioma,$material,$sssh,$religion,$paisvivienda,$departamentovivienda,$provinciavivienda,$distritovivienda,$paisnacimiento,$estadonacimiento,$ciudadnacimiento]);
    }
    
    public function store(Request $request)
    {        
        $alumno=Alumno::create($request->all());       
        $alumno->save();
        return response()->json($alumno);
    }

    public function edit($id)
    {
        $alumno=Alumno::join('estados','estados.idestado','=','alumnos.idestado')
        ->join('desagues','desagues.iddesague','=','alumnos.iddesague')
        ->join('energias_electricas','energias_electricas.idenergia_electrica','=','alumnos.idenergia_electrica')
        ->join('idiomas','idiomas.ididioma','=','alumnos.ididioma')
        ->join('materiales','materiales.idmaterial','=','alumnos.idmaterial')
        ->join('religiones','religiones.idreligion','=','alumnos.idreligion')
        ->join('sshhs','sshhs.idsshh','=','alumnos.idsshh')
        ->join('aguas_potables','aguas_potables.idagua_potable','=','alumnos.idagua_potable')
        ->join('ciudadesnacimiento','ciudadesnacimiento.idciudadnacimiento','=','alumnos.idciudadnacimiento')
        ->join('estadosnacimiento','estadosnacimiento.idestadonacimiento','=','ciudadesnacimiento.idestadonacimiento')
        ->join('paisesnacimiento','paisesnacimiento.idpaisnacimiento','=','estadosnacimiento.idpaisnacimiento') 
        ->join('distritosvivienda','distritosvivienda.iddistritovivienda','=','alumnos.iddistritovivienda')
        ->join('provinciasvivienda','provinciasvivienda.idprovinciavivienda','=','distritosvivienda.idprovinciavivienda')
        ->join('departamentosvivienda','departamentosvivienda.iddepartamentovivienda','=','provinciasvivienda.iddepartamentovivienda')
        ->join('paisesvivienda','paisesvivienda.idpaisvivienda','=','departamentosvivienda.idpaisvivienda')   
        ->select('alumnos.CodigoEducando','alumnos.dni','alumnos.apellidos','alumnos.nombres','alumnos.sexo',
        'alumnos.FechaNacimiento','alumnos.FechaBautizo','alumnos.Direccion','alumnos.Telefono','alumnos.CodigoProcedencia',
        'alumnos.MedioTransporte','alumnos.DemoraCE','alumnos.NroHabitaciones','alumnos.NroHabitantes','sshhs.idsshh',
        'materiales.idmaterial','religiones.idreligion','desagues.iddesague','idiomas.ididioma','aguas_potables.idagua_potable',
        'energias_electricas.idenergia_electrica','ciudadesnacimiento.idciudadnacimiento','estadosnacimiento.idestadonacimiento',
        'paisesnacimiento.idpaisnacimiento','distritosvivienda.iddistritovivienda','provinciasvivienda.idprovinciavivienda',
        'departamentosvivienda.iddepartamentovivienda','paisesvivienda.idpaisvivienda','estados.estado')
        ->find($id);
        $aguapotable=AguaPotable::all();
        $desague=Desague::all();        
        $energia_electrica=EnergiaElectrica::all();    
        $idioma=Idioma::all();      
        $material=Material::all();       
        $religion=Religion::all();  
        $paisvivienda=PaisVivienda::all();   
        $departamentovivienda=DepartamentoVivienda::all();  
        $provinciavivienda=ProvinciaVivienda::all();      
        $distritovivienda=DistritoVivienda::all();    
        $paisnacimiento=PaisNacimiento::all();
        $estadonacimiento=EstadoNacimiento::all();
        $ciudadnacimiento=DB::table('ciudadesnacimiento')->get();
        $sssh=Sssh::all();        
        return response()->json([$alumno,$aguapotable,$desague,$energia_electrica,$idioma,$material,$sssh,$religion,$paisvivienda,$departamentovivienda,$provinciavivienda,$distritovivienda,$paisnacimiento,$estadonacimiento,$ciudadnacimiento]);
    }

   
    public function update(Request $request, $id)
    {
        Alumno::find($id)->update($request->all());
        return response()->json(['success'=>'Se han actualizado los datos de este registro correctamente']);
    }
}