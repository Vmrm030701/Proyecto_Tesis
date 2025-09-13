<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Role;
use App\Docente;
use DB;
class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest',['only' => 'showLogin']);
    }

    
    public function index(Request $request){

        $buscarpor=$request->get('buscarpor');
        
        $users=DB::table('users as u')
        ->join('role_user as r','u.id','=','r.user_id')
        ->join('roles as ro','r.role_id','=','ro.id')
        ->select('u.id','u.name','u.email','ro.name as name_rol')
        ->where('u.name','like','%'.$buscarpor.'%')        
        ->orderBy('u.id','desc')
        ->paginate(7);
        return view('seguridad.usuarios.index',['users'=>$users]);

    }
     
    public function create()
    {
        $roles=Role::all();
        $docentes=Docente::all();

        return view('seguridad.usuarios.create',['roles'=>$roles,'docentes'=>$docentes]);
    }

    public function datos()
    {
        $docentes=Docente::all();
        $usuarios=User::all();
        $users=DB::table('users as u')
        ->join('role_user as r','u.id','=','r.user_id')
        ->join('roles as ro','r.role_id','=','ro.id')
        ->select('u.id','u.name','u.email','r.role_id','ro.name as name_rol')
        ->get();
        return response()->json([$docentes,$usuarios,$users]);
    }

    
    public function store(Request $request)
    {
        $user= new User();
        $user->name=$request->name;
        $user->email=$request->email;
        $user->password=bcrypt($request->password);
        $user->save();

        $user->asignarRol($request->get('rol'));
        return redirect()->route('usuario.index');
    
    }      
    
    public function edit($id)
    {
        $user=User::findOrFail($id);
        return  view('seguridad.usuarios.edit',['user'=>$user]);
    }

    public function update(Request $request, $id)
    {
        $user=User::findOrFail($id);
        $user->name=$request->name;
        $user->email=$request->email;
        $user->password=bcrypt($request->password);
        $user->save();
        return redirect()->route('usuario.index');
    }
  
    public function show($name){

        $user=DB::table('users')->where('name',$name)->first();
        return view ('layout.plantilla',['user'=>$user]);  
    }

    public function destroy($id)
    {
        $user=User::where('id','=',$id)->delete();
        return redirect()->route('usuario.index');
    }
    
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $data=request()->validate([
            'name'=>'required',
            'password'=>'required'
        ],
        [
            'name.required'=>'Ingrese Usuario',
            'password.required'=>'Ingrese Contraseña',
        ]);
        if(Auth::attempt($data))
        {
            $con='OK';
        }
        $name=$request->get('name');
        $query=User::where('name','=',$name)->get();
        if($query->count()!=0)
        {
            $hashp=$query[0]->password;
            $password=$request->get('password');
            if(password_verify($password,$hashp))
            {
                /*$rol=User::join('role_user','role_user.user_id','=','User.id')
                ->join('grados','grados.idgrado','=','secciones.idgrado')
                ->select('secciones.idseccion','secciones.idestado','estados.estado as estado','secciones.seccion','secciones.idgrado','grados.grado as grado', 'grados.idestado as estadogrado')
                ->orderBy('secciones.idgrado')
                ->orderBy('secciones.seccion')
                ->get();*/
                return redirect()->route('dashboard'); 
            }
            else
            {
                return back()->withErrors(['password'=>'Contraseña inválida'])->withInput([request('password')]);
            }
        }
        else
        {
            return back()->withErrors(['name'=>'Usuario inválido'])->withInput([request('name')]);
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}
