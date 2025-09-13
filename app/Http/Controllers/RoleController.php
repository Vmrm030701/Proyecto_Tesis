<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Role;
use DB;

class RoleController extends Controller
{
    public function index(Request $request){

        $buscarpor=$request->get('buscarpor');
        
        $roles=DB::table('roles')
        ->where('name','like','%'.$buscarpor.'%')        
        ->paginate(7);
        return view('seguridad.roles.index',['roles'=>$roles]);

    }


    public function create()
    {   
        $roles=Role::all();
        return response()->json([$roles]);
    }

    public function store(Request $request)
    {
        $rol=Role::create($request->all());
        $rol->save();
        return response()->json($rol);
    }


    public function edit($id)
    {
        $rol=Role::find($id);
        return response()->json($rol);
    }

    public function update(Request $request, $id)
    {
        Role::find($id)->update($request->all());
        return response()->json(['success'=>'Se han actualizado los datos de este registro correctamente']);
    
    }
  
    public function destroy($id)
    {
        $rol=Role::where('id','=',$id)->delete();
        return redirect()->route('rol.index');
    }


}
