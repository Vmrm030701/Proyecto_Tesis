<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>LISTA DE MATRICULAS</title>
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
                <span style="opacity: 0.7;">LISTA DE MATRICULAS</span>
            </div>
        </div>
    </header>
    <table class="table table-bordered">
        <thead class="thead-light">
            <tr>
                <th>N°</th>
                <th>ALUMNA</th>
                <th>GRADO</th>
                <th>SECCION</th>
                <th>FECHA</th>
            </tr>
        </thead>
        <tbody>
            @if($matriculas->count())
                @foreach($matriculas as $matricula)
                @if($matricula->idestado == 1)
                <tr>
                    <td>
                        {{$matricula->idmatricula}}
                    </td>
                    <td>
                        {{$matricula->nombres.' '.$matricula->apellidos}}
                    </td>
                    <td>
                        {{$matricula->grado}}
                    </td>
                    <td>
                        {{$matricula->seccion}}
                    </td>
                    <td>
                        {{$matricula->fechamatricula}}
                    </td>
                </tr>

                @endif

                @endforeach
            @endif
        </tbody>
    </table>
</body>
</html>
