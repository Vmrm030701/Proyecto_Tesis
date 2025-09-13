@extends('dashboard')
@section('section')


<div class="row">
    <div class="col-md-12">
        <div class="card card-primary">
            <div class="card-header">
            <h3 class="card-title">CREAR USUARIO</h3>
            </div>
            <div class="card-body">

                <form role="form" method="POST" action="{{route('usuario.store')}}">
                @csrf

                    <div class="form-group">
                        <label for="rol">Rol de Usuario</label>
                        <select class="form-control select2" style="width: 100%;" name="rol" id="rolChange" required>
                            <option selected disabled>Elige un rol para el usuario</option>
                            @foreach ($roles as $rol)
                                <option value="{{$rol->id}}">{{$rol->name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group" id="soloDocente" style="display:none">
                        <label for="rol">Docente</label>
                        <select class="form-control select2" style="width: 100%;" name="docente" id="docente">
                            <option selected disabled>Elige un docente</option>
                            @foreach ($docentes as $docente)
                                <option id="docente{{$docente->dni}}" value="{{$docente->dni}}">{{$docente->nombres}} {{$docente->apellidos}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="name">{{ __('Username') }}</label>
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">{{ __('Correo Electronico') }}</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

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
<script type="text/javascript">

    $('body').on('change','#rolChange',function(){

        var c = document.getElementById("rolChange");
        var s = c.options[c.selectedIndex].value;

        if(s==3)
        {
            $("#docente").val("");
            $("#soloDocente").css("display", "block");
            $("#name").attr('readOnly','true');
        }
        else
        {
            $("#soloDocente").css("display", "none");
            $("#name").removeAttr('readOnly');
            $("#name").val("");
        }
    });

    $.ajax({
        type : 'GET',
        url : "/datos",
        success : function(data){
            for (let i = 0; i < data[0].length; i++)
            {
                for (let j = 0; j < data[1].length; j++)
                {
                    if(data[0][i].dni==data[1][j].name)
                    {
                        $('#docente'+data[1][j].name).attr("disabled","");
                    }
                }
            }
        },
    });


    $('body').on('change','#docente',function(){

        var c = document.getElementById("docente");
        var s = c.options[c.selectedIndex].value;
        console.log(s);
        $("#name").val(s);
    });

</script>
@stop

