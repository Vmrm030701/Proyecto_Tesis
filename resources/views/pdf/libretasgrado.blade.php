<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>LISTA DE ALUMNOS DE {{Str::upper($grado->grado)}}</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="css/estilospdf.css">
    <link rel="stylesheet" href="css/estiloslibreta.css">
</head>
<body>
    <header>
        <div class="row">
            <div class="col" style="text-align: left">
                <img class="img_cabecera" src="img/Logo.png" alt="">
            </div>
            <div class="col" style="text-align: left">
                <div class="text_cabecera">
                    <span>Colegio Privado</span>
                    <br>
                    <span>"Orion Ben Carson"</span>
                    <br>
                    <span>Trujillo - Perú</span>
                </div>
            </div>
            <div class="col" style="text-align: right; padding-top:20px;">
                <span style="opacity: 0.7;">LIBRETA DE NOTAS DE</span>
                <br>
                <span style="opacity: 0.7;">{{Str::upper($grado->grado)}}</span>
            </div>
        </div>
    </header>
    <div style="font-size: 10px;">
        @php
            $i=1;
        @endphp
        @if($alumnosmatriculados->count())
            @foreach($alumnosmatriculados as $alumnomatriculado)
                @if($alumnomatriculado->idestado==1)
                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th>N° O</th>
                                <th>ALUMNA</th>
                                <th>SECCIÓN</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    {{$i++}}
                                </td>
                                <td>
                                    {{$alumnomatriculado->alumno}}
                                </td>
                                <td>
                                    {{$alumnomatriculado->seccion}}
                                </td>
                            </tr>
                        </tbody>
                        <table class="table table-bordered">
                            <thead class="thead-light">
                                <tr>
                                    <th colspan="6">REGISTRO DE NOTAS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($cursos->count())
                                    @foreach($cursos as $curso)
                                        <tr>
                                            @if($capacidadesxcurso->count())
                                                @foreach($capacidadesxcurso as $item)
                                                    @if($item->idcurso==$curso->idcurso)
                                                        <td style="vertical-align: middle" rowspan="{{$item->cantidadCapacidades+2}}">
                                                            {{$curso->curso}}
                                                        </td>
                                                    @endif
                                                @endforeach
                                            @endif
                                            <td>
                                                CAPACIDADES
                                            </td>
                                            <td>
                                                U1
                                            </td>
                                            <td>
                                                U2
                                            </td>
                                            <td>
                                                U3
                                            </td>
                                            <td>
                                                U4
                                            </td>
                                        </tr>
                                        @php
                                            $suma1=0;
                                            $suma2=0;
                                            $suma3=0;
                                            $suma4=0;
                                        @endphp
                                        @if($capacidades->count())
                                            @foreach($capacidades as $capacidad)
                                                @if($curso->curso==$capacidad->curso)
                                                    <tr>
                                                        <td>
                                                            {{$capacidad->capacidad}}
                                                        </td>
                                                        <td>
                                                            @if($notas->count())
                                                                @foreach($notas as $nota)
                                                                    @if($nota->alumno==$alumnomatriculado->alumno&&$nota->curso==$curso->curso&&$nota->capacidad==$capacidad->capacidad&&$nota->idunidad==1)
                                                                        {{$nota->nota}}
                                                                        @php
                                                                            $suma1=$suma1+$nota->nota;
                                                                        @endphp
                                                                    @endif
                                                                @endforeach
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($notas->count())
                                                                @foreach($notas as $nota)
                                                                    @if($nota->alumno==$alumnomatriculado->alumno&&$nota->curso==$curso->curso&&$nota->capacidad==$capacidad->capacidad&&$nota->idunidad==2)
                                                                        {{$nota->nota}}
                                                                        @php
                                                                            $suma2=$suma2+$nota->nota;
                                                                        @endphp
                                                                    @endif
                                                                @endforeach
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($notas->count())
                                                                @foreach($notas as $nota)
                                                                    @if($nota->alumno==$alumnomatriculado->alumno&&$nota->curso==$curso->curso&&$nota->capacidad==$capacidad->capacidad&&$nota->idunidad==3)
                                                                        {{$nota->nota}}
                                                                        @php
                                                                            $suma3=$suma3+$nota->nota;
                                                                        @endphp
                                                                    @endif
                                                                @endforeach
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($notas->count())
                                                                @foreach($notas as $nota)
                                                                    @if($nota->alumno==$alumnomatriculado->alumno&&$nota->curso==$curso->curso&&$nota->capacidad==$capacidad->capacidad&&$nota->idunidad==4)
                                                                        {{$nota->nota}}
                                                                        @php
                                                                            $suma4=$suma4+$nota->nota;
                                                                        @endphp
                                                                    @endif
                                                                @endforeach
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        @endif
                                        <tr>
                                            <td style="font-weight: bold">PROMEDIO</td>
                                            <td style="font-weight: bold">
                                                @if($capacidadesxcurso->count())
                                                    @foreach($capacidadesxcurso as $item)
                                                        @if($item->idcurso==$curso->idcurso)
                                                            @if($suma1!=0)
                                                                @php
                                                                    $promedio1=round($suma1/$item->cantidadCapacidades);
                                                                @endphp
                                                                {{$promedio1}}
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </td>
                                            <td style="font-weight: bold">
                                                @if($capacidadesxcurso->count())
                                                    @foreach($capacidadesxcurso as $item)
                                                        @if($item->idcurso==$curso->idcurso)
                                                            @if($suma2!=0)
                                                                @php
                                                                    $promedio2=round($suma2/$item->cantidadCapacidades);
                                                                @endphp
                                                                {{$promedio2}}
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </td>
                                            <td style="font-weight: bold">
                                                @if($capacidadesxcurso->count())
                                                    @foreach($capacidadesxcurso as $item)
                                                        @if($item->idcurso==$curso->idcurso)
                                                            @if($suma3!=0)
                                                                @php
                                                                    $promedio3=round($suma3/$item->cantidadCapacidades);
                                                                @endphp
                                                                {{$promedio3}}
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </td>
                                            <td style="font-weight: bold">
                                                @if($capacidadesxcurso->count())
                                                    @foreach($capacidadesxcurso as $item)
                                                        @if($item->idcurso==$curso->idcurso)
                                                            @if($suma4!=0)
                                                                @php
                                                                    $promedio4=round($suma4/$item->cantidadCapacidades);
                                                                @endphp
                                                                {{$promedio4}}
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </table>
                    <div style="page-break-after:always;"></div>
                @endif
            @endforeach
        @endif
    </div>
</body>
</html>
