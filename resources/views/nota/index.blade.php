@extends('dashboard')
@section('section')
<div>
    <div class="form-group col-12">
        <label for="curso">CURSO</label>
        <select class="custom-select" name="idcursogrado" id="idcursogrado">
            <option value="" selected disabled></option>
            @foreach($cursosporgradopordocente as $item)
                @if(auth()->user()->name==$item->dni)
                    <option grado="{{$item->idgrado}}" curso="{{$item->idcurso}}" docente="{{$item->iddocente}}">{{$item->codigo}} - {{$item->grado}}</option>
                @endif
            @endforeach
        </select>
    </div>
    <div class="form-group col-12">
        <label for="unidad">UNIDAD</label>
        <select class="custom-select" name="idunidad" id="idunidad" disabled>
            <option value="" selected disabled></option>
            @foreach($unidades as $item)
            <option value="{{$item->unidad}}" unidad="{{$item->idunidad}}">{{$item->unidad}}</option>
            @endforeach
        </select>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="responsive-table">
                <table id="dataTable" class="table table-bordered table-hover nowrap" style="width:100%">
                    <thead class="thead-dark">
                        <tr>
                            <th class="thead" colspan="5">UNIDAD
                            </th>
                        </tr>
                    </thead>
                    <tbody class="tbody">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    $('body').on('change','#idcursogrado',function(){
        $('#idunidad').removeAttr("disabled");
        $('.cabecera').empty();
        $('th.thead').empty();
        $('.tbody').empty();
        $('.fila').empty();
        $('th.thead').append("UNIDAD");
        $('#idunidad').val(0);
    });

    $('body').on('change','#idunidad',function(){
        var curso = document.getElementById("idcursogrado");
        idCurso = curso.options[curso.selectedIndex].getAttribute('curso');

        var grado = document.getElementById("idcursogrado");
        idGrado = grado.options[grado.selectedIndex].getAttribute('grado');

        $('.cabecera').empty();
        $('.tbody').empty();
        $('.thead').empty();

        var unidad = document.getElementById("idunidad");
        idunidad = unidad.options[unidad.selectedIndex].getAttribute('unidad');
        nombreunidad = unidad.options[unidad.selectedIndex].value;

        $('th.thead').append(nombreunidad);

        var paso=0;

        if(paso==0)
        {
            $.ajax({
                type : 'POST',
                url : "{{route('notas.datos')}}"+"?idgrado="+idGrado,
                data:
                {
                    '_token': $('input[name=_token').val(),
                },
                success : function(data){
                    if(data)
                    {
                        $('.tbody').append("<tr class='cabecera'><td>ALUMNO</td></tr>");
                        if(data[0].length>0)
                        {
                            $('th.thead').append("<span style='float: right;'>"+
                            "<button style='margin: 5px;' class='btn btn-outline-info' id='habilitar_cajas'><i class='fas fa-edit' aria-hidden='true'></i></button>"+
                            "<button style='margin: 5px;' class='btn btn-outline-info' id='guardar_cajas' disabled><i class='fas fa-save' aria-hidden='true'></i></button></span>");
                        }
                        for (let i = 0; i < data[0].length; i++)
                        {
                            $('.tbody').append("<tr alumno='"+data[0][i].idalumno+"' matricula='"+data[0][i].idmatricula+"' class='fila "+data[0][i].idalumno+"'></tr>");
                        }
                    }
                },
            });
            paso+1;
        }

        if(paso=1)
        {
            $.ajax({
                type : 'POST',
                url : "{{route('notas.datos')}}"+"?idcurso="+idCurso,
                data:
                {
                    '_token': $('input[name=_token').val(),
                },
                success : function(data){
                    if(data)
                    {
                        for (let i = 0; i < data[1].length; i++)
                        {
                            $('.cabecera').append("<td class='"+data[1][i].idcapacidad+"caja'>"+data[1][i].abreviatura.toUpperCase()+"</td>"+
                            "</td>");
                        }
                    }
                },
            });
            paso+1;
        }

        if(paso=2)
        {
            $.ajax({
                type : 'POST',
                url : "{{route('notas.datos')}}"+"?idgrado="+idGrado,
                data:
                {
                    '_token': $('input[name=_token').val(),
                },
                success : function(data){
                    if(data)
                    {

                        $('.fila').each(function(){
                            for (let i = 0; i < data[0].length; i++)
                            {
                                if(data[0][i].idalumno==($(this).attr('alumno')))
                                {
                                    $('.fila.'+data[0][i].idalumno).append("<td>"+data[0][i].nombres+" "+data[0][i].apellidos+"</td>");
                                }
                            }
                        });
                    }
                },
            });
            paso+1;
        }

        if(paso=3)
        {
            $.ajax({
                type : 'POST',
                url : "{{route('notas.datos')}}"+"?idcurso="+idCurso,
                data:
                {
                    '_token': $('input[name=_token').val(),
                },
                success : function(data){
                    if(data)
                    {
                        for (let i = 0; i < data[1].length; i++)
                        {
                            $('.fila').append("<td class='caja'><input type='number' class='"+data[1][i].idcapacidad+" caja' idcapacidad='"+data[1][i].idcapacidad+"' idcurso='"+idCurso+"' idunidad='"+idunidad+"' disabled></td>"+
                            "</td>");
                        }
                    }
                },
            });
            paso+1;
        }

        if(paso=4)
        {
            $.ajax({
                type : 'POST',
                url : "{{route('notas.datos')}}"+"?idcurso="+idCurso,
                data:
                {
                    '_token': $('input[name=_token').val(),
                },
                success : function(data){
                    if(data)
                    {
                        for (let i = 0; i < data[5].length; i++)
                        {
                            if(data[5][i].idunidad==idunidad)
                            {
                                $('tr.fila.'+data[5][i].idmatricula+' td.caja input.caja.'+data[5][i].idcapacidad).val(data[5][i].nota)
                                $('tr.fila.'+data[5][i].idmatricula+' td.caja input.caja.'+data[5][i].idcapacidad).attr('idnota',data[5][i].idnota);
                            }
                        }
                        $('input.caja').each(function(){
                            for(let j = 0; j < data[4].length; j++)
                            {
                                if($(this).attr('idcapacidad')==data[4][j].idcapacidad)
                                {
                                    $(this).attr('idcapacidadcurso',data[4][j].idcapacidadcurso);
                                }
                            }
                        });
                    }
                },
            });
            paso-4;
        }
    });

    var salir=true;

    $('body').on('click','#habilitar_cajas',function(){
        $('#guardar_cajas').removeAttr("disabled");
        $('#habilitar_cajas').attr("disabled","");
        $('input.caja').removeAttr("disabled");
        $('input.caja').each(function(){
            var valor_inicial=$(this).val();
            var elemento_actual=$(this);
            if(valor_inicial!="")
            {
                $(this).change(function(){
                    $('body').on('click','#guardar_cajas',function(){
                        $.ajax({
                            type : 'PUT',
                            url : "{{route('registro_de_notas.index')}}"+'/'+elemento_actual.attr('idnota'),
                            data :
                            {
                                '_token': $('input[name=_token').val(),
                                'nota': elemento_actual.val(),
                            },
                            success : function(data)
                            {
                                if(data)
                                {
                                    console.log('Edición Correcta')
                                }
                                else
                                {
                                    alert('No se pudo insertar en la base de datos');
                                }
                            },
                        });
                    });
                    $(this).attr("disabled","");
                });
            }
            else
            {
                $(this).change(function(){
                    $('body').on('click','#guardar_cajas',function(){
                        $.ajax({
                            type : 'POST',
                            url : "{{route('registro_de_notas.store')}}",
                            data :
                            {
                                '_token': $('input[name=_token').val(),
                                'idmatricula': elemento_actual.parent().parent().attr('matricula'),
                                'idcapacidadcurso': elemento_actual.attr('idcapacidadcurso'),
                                'idunidad': elemento_actual.attr('idunidad'),
                                'nota': elemento_actual.val(),
                            },
                            success : function(data)
                            {
                                if(data)
                                {
                                    console.log('Insersión Correcta')
                                }
                                else
                                {
                                    alert('No se pudo insertar en la base de datos');
                                }
                            },
                        });
                    });
                    $(this).attr("disabled","");
                });
            }
        });
    });

    $('body').on('click','#guardar_cajas',function(){
        $('input.caja').attr("disabled","");
        location.reload();
    });
</script>
@endsection
