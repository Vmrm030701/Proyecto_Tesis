@extends('dashboard')
@section('section')
    @if($grado->idestado==1)
        <div class="row">
            @if($seccionesgrado->count())
                @foreach($seccionesgrado as $secciongrado)
                    @if($secciongrado->idestado==1)
                        <div class="col-xl-2 col-lg-3 col-sm-4 col-6">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <p>SECCIÓN</p>
                                    <h4 style="font-weight: bold">{{Str::upper($secciongrado->seccion)}}</h4>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-puzzle-piece" style="font-size: 60px;"></i>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            @else
                <div class="col-12">
                    <div style="background-color: #d1ecf1; color: #0c5460;" class="alert alert-info alert-dismissible fade show" role="alert">
                        AÚN NO SE AÑADIERON SECCIONES A <strong>{{Str::upper($grado->grado)}}</strong>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            @endif
        </div>
        @if(Gate::check('ADMINISTRADOR') || Gate::check('DIRECTOR') || Gate::check('SECRETARIA'))
            <div class="row grupo_botones">
                <div class="col">
                    <a class="btn btn-outline-info seccion_crear" href="#"><i class="fas fa-plus-circle" style="font-size:20px;"></i><i class="fas fa-puzzle-piece" style="font-size: 30px; margin:10px;"></i></a>
                    <a class="btn btn-outline-info" href="/pdf/seccionesgrado/{{$grado->idgrado}}"><i class="far fa-file-pdf" style="font-size:20px;"></i></i><i class="fas fa-puzzle-piece" style="font-size: 30px; margin:10px;"></i></a>
                </div>
            </div>
        @endif
        <div class="row">
            @if($docentescursosgrado->count())
                @foreach($docentescursosgrado as $docentecursogrado)
                    @if($docentecursogrado->idestado==1)
                        <div class="col-xl-4 col-6">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <p>{{Str::upper($docentecursogrado->docente)}}</p>
                                    <h4 style="font-weight: bold">{{Str::upper($docentecursogrado->codigo)}}</h4>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-book" style="font-size: 60px;"></i>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            @else
                <div class="col-12">
                    <div style="background-color: #d1ecf1; color: #0c5460;" class="alert alert-info alert-dismissible fade show" role="alert">
                        AÚN NO SE AÑADIERON CURSOS Y DOCENTES A <strong>{{Str::upper($grado->grado)}}</strong>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            @endif
        </div>
        @if(Gate::check('ADMINISTRADOR') || Gate::check('SECRETARIA'))
            <div class="row grupo_botones">
                <div class="col">
                    <a class="btn btn-outline-info docente_curso_grado_create" href="#"><i class="fas fa-plus-circle" style="font-size:20px;"></i><i class="fas fa-book" style="font-size: 30px; margin:10px;"></i></a>
                    <a class="btn btn-outline-info" href="/pdf/docentescursosgrado/{{$grado->idgrado}}"><i class="far fa-file-pdf" style="font-size:20px;"></i></i><i class="fas fa-book" style="font-size: 30px; margin:10px;"></i></a>
                </div>
            </div>
        @endif
        <div class="row">
            <div class="col-xl-4 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <p>LISTA DE ALUMNOS</p>
                        <h4 style="font-weight: bold">REPORTE</h4>
                    </div>
                    <div class="icon">
                        <i class="fas fa-list-ol" style="font-size: 60px;"></i>
                    </div>
                    <a class="small-box-footer" href="/pdf/listaalumnosgrado/{{$grado->idgrado}}">GENERAR</a>
                </div>
            </div>
            @if(Gate::check('ADMINISTRADOR') || Gate::check('DIRECTOR') || Gate::check('SECRETARIA'))
                <div class="col-xl-4 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <p>LIBRETAS</p>
                            <h4 style="font-weight: bold">REPORTE</h4>
                        </div>
                        <div class="icon">
                            <i class="fas fa-file-alt" style="font-size: 60px;"></i>
                        </div>
                        <a class="small-box-footer" href="/pdf/libretasgrado/{{$grado->idgrado}}">GENERAR</a>
                    </div>
                </div>
            @endif
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div style="background-color: #f8d7da; color: #721c24;" class="alert alert-danger alert-dismissible fade show" role="alert">
                    NO ES POSIBLE INGRESAR AL GRADO <strong>{{Str::upper($grado->grado)}}</strong> YA QUE SU ESTADO ACTUAL ES <strong>NO DISPONIBLE</strong>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    @include('principal.grado.create_seccion')
    @include('principal.grado.create_curso_docente')

    <script>
        $('body').on('click','.seccion_crear',function(){

            $.ajax({
                type : 'GET',
                url : "{{route('seccion.create')}}",
                success : function(data)
                {
                    if(data)
                    {
                        var s = $('#idgrado').attr('name');

                        $('#seccion').val(String.fromCharCode(65));

                        for (let i = 0; i < data[2].length; i++)
                        {
                            if(s==data[2][i].idgrado)
                            {
                                $('#seccion').val(String.fromCharCode(65+data[2][i].cantidadSeccion));
                            }
                        }
                    }
                    else
                    {
                        alert('No se pudo insertar en la base de datos');
                    }
                    $('#seccion_crear').modal('show');
                },
            });
            $('#seccion').val("");
            $('#idgrado').empty();
        });

        $('#crearseccion').click(function(){

            $.ajax({
            type : 'POST',
            url : "{{route('seccion.store')}}",
            data :
            {
                '_token': $('input[name=_token').val(),
                'idgrado': $('#idgrado').attr('name'),
                'seccion': $('#seccion').val(),
                'idestado': 1,
            },
            success : function(data)
            {
                if(data)
                {
                location.reload();
                }
                else
                {
                alert('No se pudo insertar en la base de datos');
                }
            },
            });
        });

        $('body').on('click','.docente_curso_grado_create',function(){

            $('#idcurso').attr("disabled","");

            $.ajax({
                type : 'GET',
                url : "{{route('docente_curso_grado.create')}}",
                success : function(data)
                {
                    if(data)
                    {
                        if($('#idgrado').val()!=0)
                        {
                            $('#idcurso').empty();
                            $('#idcurso').removeAttr("disabled");
                            $('#idcurso').append("<option value disabled selected> </option>");
                            var s = $('#idgrado').attr('name');
                            for (let i = 0; i < data[2].length; i++)
                            {
                                $('#idcurso').append("<option value="+data[2][i].idcurso+" class="+'curso'+data[2][i].idcurso+">"+data[2][i].curso+"</option>");
                                var v = data[2][i].idestado==2;
                                if(v==true)
                                {
                                $('.curso'+data[2][i].idcurso).attr("disabled","");
                                }
                                for (let j = 0; j < data[3].length; j++)
                                {
                                    if(data[2][i].idcurso==data[3][j].idcurso&&s==data[3][j].idgrado)
                                    {
                                        $('.curso'+data[2][i].idcurso).attr("disabled","");
                                    }
                                }
                            }
                        }

                        $('#iddocente').append("<option value disabled selected> </option>");
                        for (let i = 0; i < data[0].length; i++)
                        {
                            $('#iddocente').append("<option value="+data[0][i].iddocente+" class="+data[0][i].iddocente+">"+data[0][i].docente+"</option>");
                            var v = data[0][i].idestado==2;
                            if(v==true)
                            {
                                $('.'+data[0][i].iddocente).attr("disabled","");
                            }
                        }
                    }
                    else
                    {
                        alert('No se pudo llamar de la base de datos');
                    }
                    $('#curso_grado_create').modal('show');
                },
            });
            $('#idgrado').empty();
            $('#idcurso').empty();
        });

        $('#asignarcurso').click(function(){

            $.ajax({
            type : 'POST',
            url : "{{route('docente_curso_grado.store')}}",
            data :
            {
                '_token': $('input[name=_token').val(),
                'idgrado': $('#idgrado').attr('name'),
                'idcurso': $('#idcurso').val(),
                'iddocente': $('#iddocente').val(),
                'idestado': 1,
            },
            success : function(data)
            {
                if(data)
                {
                location.reload();
                }
                else
                {
                alert('No se pudo insertar en la base de datos');
                }
            },
            });
        });
    </script>
@endsection
