@extends('dashboard')
@section('section')


<div class="container-fluid">
        
    <div class="row">
        <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">USUARIOS</h3>
            </div>
            <div class="card-body">
               
                <a class="btn btn-primary" href="{{route('usuario.create')}}"><i class="fas fa-plus-circle"></i> AGREGAR USUARIO</a>
                
            </div>
        </div>
        </div>
    </div>

    @if(session('datos'))
    <div class="alert alert-warning alert-dismissible fade show mt-3" role="alert">
      {{session('datos')}}
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
   </div>
    @endif
   
    <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                     <h3 class="card-title">LISTA DE USUARIOS</h3>
                    </div>
                            
                    <div class="card-body">
                        <table class="table table-bordered table-hover table-condensed table">
                            <thead class="thead-light">                     
                            <tr>
                                <th>Username</th>
                                <th>Correo</th>
                                <th>Rol</th>
                                <th style="align:center;width:360px;">Opciones</th>
                            </tr>
                        </thead>
                        <tbody>
                         @foreach($users as $us)
                            <tr>
                                <td>{{$us->name}}</td>
                                <td>{{$us->email}}</td>
                                <td>

                                        {{$us->name_rol}}

                                </td>
                                <td>
                                <div class="btn-group btn-group-toggle">   
                                    <a class="btn btn-success btn-sm" href="{{route('usuario.edit',$us->id)}}"><i class="fa fa fa-edit" aria-hidden="true"></i> EDITAR</a>
                                    <a class="btn btn-danger btn-sm"  href="" data-target="#modal-delete-{{$us->id}}" data-toggle="modal"><i class="fa fa fa-trash" aria-hidden="true"></i> ELIMINAR</a>  
                                </td>
                                </div>
                            </tr>
                            @include('seguridad.usuarios.modal')
                        @endforeach 
                        </tbody>
                        </table>
                    </div>  
                </div>
            </div>
    </div>
</div> 
@endsection

