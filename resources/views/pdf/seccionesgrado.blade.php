<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>LISTA DE SECCIONES DE {{Str::upper($grado->grado)}}</title>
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
                <span style="opacity: 0.7;">LISTA DE SECCIONES DE</span>
                <br>
                <span style="opacity: 0.7;">{{Str::upper($grado->grado)}}</span>
            </div>
        </div>
    </header>
    <table class="table table-bordered">
        <thead class="thead-light">
            <tr>
                <th>SECCIÓN</th>
            </tr>
        </thead>
        <tbody>
            @if($seccionesgrado->count())
                @foreach($seccionesgrado as $secciongrado)
                    @if($secciongrado->idestado==1)
                        <tr>
                            <td>
                                {{$secciongrado->seccion}}
                            </td>
                        </tr>
                    @endif
                @endforeach
            @endif
        </tbody>
    </table>
</body>
</html>
