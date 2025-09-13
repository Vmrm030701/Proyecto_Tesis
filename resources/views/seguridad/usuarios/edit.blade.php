@extends('dashboard')
@section('section')


<div class="row">
    <div class="col-md-12">
        <div class="card card-primary">
            <div class="card-header">
            <h3 class="card-title">EDITAR USUARIO : {{$user->name}}</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="{{route('usuario.update',$user->id)}}">
                    <input name="_method" type="hidden" value="PATCH">
                    @csrf
                    

                    <div class="form-group">
                        <label for="name">{{ __('Nombre') }}</label>
                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{$user->name}}" required autocomplete="name" autofocus readOnly>

                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                     
                    </div>

                    <div class="form-group">
                        <label for="email">{{ __('Correo Electronico') }}</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{$user->email}}" required autocomplete="email">

                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">{{ __('Contraseña') }}</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                    </div>

                    <div class="form-group">
                        <label for="password-confirm">{{ __('Confirmar Contraseña') }}</label>
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                    </div>

                    <div class="form-group">
                    <a href="{{route('cancelar_usuarios')}}" class="btn btn-danger"><i class="fas fa-ban"></i> CANCELAR</a>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> GUARDAR</button>
                    </div>
                </form>
            </div>
           
        </div>
    </div>
</div>
</div>

@stop

