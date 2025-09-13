@extends('layouts.app')

@section('content')
<div class="">
    <div class="row" style="height: 100vh">
        <div class="col-10 col-md-7 col-lg-5 col-xl-4 mx-auto my-auto">
            @if(session()->has('flash'))
                <div style="background-color: #fff3cd; z-index:2;" class="alert alert-warning alert-dismissible fade show" role="alert">
                    {{session('flash')}}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            <div class="target">
                <div style="padding-bottom: 40px;">
                    <div class="circulo">
                        <img class="img_login mx auto" src="img/Login2.png" alt="">
                    </div>
                </div>
                <form method="POST" action="{{route('login')}}">
                @csrf
                    <div class="form-group">
                        <input name="name" type="text" class="form-control input" id="name" placeholder="USUARIO" value="" required>
                    </div>
                    <div class="form-group">
                        <input name="password" type="password" class="form-control input" id="password" placeholder="CONTRASEÑA" value="" required>
                    </div>
                    <div class="form-group">
                        <input name="colegio" type="text" class="form-control input" id="colegio" placeholder="" value="ORION BEN CARSON" readonly>
                    </div>
                    <div>
                        <input type="submit" style="width: 100%;" class="btn negrita botones-az" value="INICIAR SESIÓN">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
