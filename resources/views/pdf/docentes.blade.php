<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>LISTA DE DOCENTES</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="css/estilospdf.css">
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
                <span style="opacity: 0.7;">LISTA DE DOCENTES</span>
            </div>
        </div>
    </header>
    <table class="table table-bordered">
        <thead class="thead-light">
            <tr>
                <th>NOMBRES COMPLETOS</th>
                <th>DNI</th>
                <th>FECHA INGRESO</th>
                <th>ESTADO CIVIL</th>
            </tr>
        </thead>
        <tbody>
            @if($docentes->count())
                @foreach($docentes as $docente)
                @if($docente->idestado == 1)
                <tr>
                    <td>
                        {{$docente->nombres.' '.$docente->apellidos}}
                    </td>
                    <td>
                        {{$docente->dni}}
                    </td>
                    <td>
                        {{$docente->fechaingreso}}
                    </td>
                    <td>
                        {{$docente->estadocivil}}
                    </td>
                </tr>

                @endif

                @endforeach
            @endif
        </tbody>
    </table>
</body>
</html>
