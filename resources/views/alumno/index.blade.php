@extends('dashboard')
@section('section')
<div class="row">
  <div class="col-12">
    <h3 class="crud-title">ALUMNOS</h3>
    <div class="row">
      <div class="col">
        <a class="btn btn-info alumno_crear" href="#">NUEVO ALUMNO&nbsp<i class="fas fa-plus-circle"></i></a>
        <a class="btn btn-info descargar_pdf" href="{{route('descargarPdfAlumnos')}}">DESCARGAR PDF &nbsp<i class="far fa-file-pdf"></i></a>
      </div>
    </div>
    <div style="height: 20px;"></div>
    <div class="responsive-table">
      <table id="dataTable" class="table table-bordered table-hover nowrap" style="width:100%">
        <thead class="thead-dark">
          <th>CODIGO EDUCANDO</th>
          <th>DNI</th>
          <th>APELLIDOS</th>
          <th>NOMBRES</th>
          <th>SEXO</th>
          <th>ESTADO</th>
          <th>ACCIONES</th>
        </thead>
        <tbody>
          @if($alumnos->count())
            @foreach($alumnos as $a)
            <tr>
              <td>
                {{$a->CodigoEducando}}
              </td>
              <td>
                {{$a->dni}}
              </td>
              <td>
                {{$a->apellidos}}
              </td>
              <td>
                {{$a->nombres}}
              </td>
              <td>
                {{$a->sexo}}
              </td>
              <td>
                <span style="color:white; padding: 10px; text-align: center; font-weight: bold; font-size: 14px; border-radius:10px ; {{$a->estado=='Disponible' ? 'background-color:#00a65a ' : 'background-color:#dd4b39'}}">
                  {{Str::upper($a->estado)}}
                </span>
              </td>
              <td>
                <div style="display: flex;">
                  <button style="margin: 5px;" class="btn btn-outline-primary alumno_ver"  id="{{$a->idalumno}}"><i class="fa fa fa-eye" aria-hidden="true"></i></button>
                  <button style="margin: 5px;" class="btn btn-outline-info alumno_editar"  id="{{$a->idalumno}}"><i class="fas fa-edit" aria-hidden="true"></i></button>

                @if($a->idestado==2)
                  <button style="margin: 5px;" class="btn btn-outline-success alumno_disponible "  id="{{$a->idalumno}}" name="{{Str::upper($a->nombres)}}"><i class="far fa-arrow-alt-circle-up" aria-hidden="true"></i></button>
                  {{-- {{$grado->idestado==1 ? 'disabled' : ''}}--}}
                @endif
                @if($a->idestado==1)
                  <button style="margin: 5px;" class="btn btn-outline-danger  alumno_nodisponible "  id="{{$a->idalumno}}" name="{{Str::upper($a->nombres)}}"><i class="far fa-arrow-alt-circle-down" aria-hidden="true"></i></button>
                @endif
               </div>
              </td>
            </tr>
            @endforeach
          @endif
        </tbody>
      </table>
    </div>
  </div>
</div>
@include('alumno.show')
@include('alumno.create')
@include('alumno.edit')
@include('alumno.confirm')

<script type="text/javascript">
  $('body').on('click','.alumno_ver',function(){
    var idAlumnoActual = $(this).attr('id');
    $.ajax({
      type : 'GET',
      url : "{{route('alumno.index')}}"+'/'+ idAlumnoActual,
      success : function(data){
        console.log(data),
        $('#aCodigoEducando').val(data[0].CodigoEducando);
        $('#adni').val(data[0].dni);
        $('#aapellidos').val(data[0].apellidos);
        $('#anombres').val(data[0].nombres);
        $('#asexo').val(data[0].sexo);
        $('#aFechaNacimiento').val(data[0].FechaNacimiento);
        $('#aFechaBautizo').val(data[0].FechaBautizo);
        $('#aDireccion').val(data[0].Direccion);
        $('#aTelefono').val(data[0].Telefono);
        $('#aCodigoProcedencia').val(data[0].CodigoProcedencia);
        $('#aMedioTransporte').val(data[0].MedioTransporte);
        $('#aDemoraCE').val(data[0].DemoraCE);
        $('#aNroHabitantes').val(data[0].NroHabitantes);
        $('#aNroHabitaciones').val(data[0].NroHabitaciones);
        $('#aagua_potable').val(data[1][0].agua_potable);
        $('#adesague').val(data[2][0].desague);
        $('#aenergia_electrica').val(data[3][0].energia_electrica);
        $('#aidioma').val(data[4][0].idioma);
        $('#aprovinciaN').val(data[5][0].ciudadnacimiento);
        $('#adepartamentoN').val(data[5][0].estadonacimiento);
        $('#apaisN').val(data[5][0].paisnacimiento);
        $('#adistritoV').val(data[6][0].distritovivienda);
        $('#aprovinciaV').val(data[6][0].provinciavivienda);
        $('#adepartamentoV').val(data[6][0].departamentovivienda);
        $('#apaisV').val(data[6][0].paisvivienda);
        $('#amaterial').val(data[7][0].material);
        $('#asshh').val(data[8][0].sshh);
        $('#areligion').val(data[9][0].religion);
        $('#aestado').val(data[10][0].estado);
        $('#alumno_ver').modal('show');
      },
    });
  });

  $('body').on('click','.alumno_crear',function(){

    $.ajax({
        type : 'GET',
        url : "{{route('alumno.create')}}",
        success : function(data){

          if(data)
          {
            $('#idagua_potable').append("<option value disabled selected> </option>");
            for (let i = 0; i < data[1].length; i++)
            {
              $('#idagua_potable').append("<option value="+data[1][i].idagua_potable+" class="+data[1][i].idagua_potable+">"+data[1][i].agua_potable+"</option>");
            }

            $('#iddesague').append("<option value disabled selected> </option>");
            for (let i = 0; i < data[2].length; i++)
            {
              $('#iddesague').append("<option value="+data[2][i].iddesague+" class="+data[2][i].iddesague+">"+data[2][i].desague+"</option>");
            }

            $('#idenergia_electrica').append("<option value disabled selected> </option>");
            for (let i = 0; i < data[3].length; i++)
            {
              $('#idenergia_electrica').append("<option value="+data[3][i].idenergia_electrica+" class="+data[3][i].idenergia_electrica+">"+data[3][i].energia_electrica+"</option>");
            }

            $('#ididioma').append("<option value disabled selected> </option>");
            for (let i = 0; i < data[4].length; i++)
            {
              $('#ididioma').append("<option value="+data[4][i].ididioma+" class="+data[4][i].ididioma+">"+data[4][i].idioma+"</option>");
            }

            $('#idmaterial').append("<option value disabled selected> </option>");

            for (let i = 0; i < data[5].length; i++)
            {
              $('#idmaterial').append("<option value="+data[5][i].idmaterial+" class="+data[5][i].idmaterial+">"+data[5][i].material+"</option>");
            }

            $('#idsshh').append("<option value disabled selected> </option>");

            for (let i = 0; i < data[6].length; i++)
            {
              $('#idsshh').append("<option value="+data[6][i].idsshh+" class="+data[6][i].idsshh+">"+data[6][i].sshh+"</option>");
            }

            $('#idreligion').append("<option value disabled selected> </option>");
            for (let i = 0; i < data[7].length; i++)
            {
              $('#idreligion').append("<option value="+data[7][i].idreligion+" class="+data[7][i].idreligion+">"+data[7][i].religion+"</option>");
            }

            $('#idpaisvivienda').append("<option value disabled selected> </option>");

            for (let i = 0; i < data[8].length; i++)
            {
              $('#idpaisvivienda').append("<option value="+data[8][i].idpaisvivienda+" class="+data[8][i].idpaisvivienda+">"+data[8][i].paisvivienda+"</option>");
            }

            $('body').on('change','#idpaisvivienda',function(){

              $('#iddepartamentovivienda').empty();
              $('#idprovinciavivienda').empty();
              $('#iddistritovivienda').empty();
              $('#iddepartamentovivienda').removeAttr('disabled');
              $('#idprovinciavivienda').attr('disabled','true');
              $('#iddistritovivienda').attr('disabled','true');
              $('#iddepartamentovivienda').append("<option value disabled selected> </option>");
              var c = document.getElementById("idpaisvivienda");
              var s = c.options[c.selectedIndex].value;

              for (let i = 0; i < data[9].length; i++)
              {
                if(s==data[9][i].idpaisvivienda)
                {
                  $('#iddepartamentovivienda').append("<option value="+data[9][i].iddepartamentovivienda+" class="+data[9][i].iddepartamentovivienda+">"+data[9][i].departamentovivienda+"</option>");

                }
              }
            });

            $('body').on('change','#iddepartamentovivienda',function(){

              $('#idprovinciavivienda').empty();
              $('#iddistritovivienda').empty();
              $('#idprovinciavivienda').removeAttr('disabled');
              $('#iddistritovivienda').attr('disabled','true');
              $('#idprovinciavivienda').append("<option value disabled selected> </option>");
              var c = document.getElementById("iddepartamentovivienda");
              var s = c.options[c.selectedIndex].value;

              for (let i = 0; i < data[10].length; i++)
              {
                if(s==data[10][i].iddepartamentovivienda)
                {
                  $('#idprovinciavivienda').append("<option value="+data[10][i].idprovinciavivienda+" class="+data[10][i].idprovinciavivienda+">"+data[10][i].provinciavivienda+"</option>");

                }
              }
            });

            $('body').on('change','#idprovinciavivienda',function(){

              $('#iddistritovivienda').empty();
              $('#iddistritovivienda').removeAttr('disabled');
              $('#iddistritovivienda').append("<option value disabled selected> </option>");
              var c = document.getElementById("idprovinciavivienda");
              var s = c.options[c.selectedIndex].value;

              for (let i = 0; i < data[11].length; i++)
              {
                if(s==data[11][i].idprovinciavivienda)
                {
                  $('#iddistritovivienda').append("<option value="+data[11][i].iddistritovivienda+" class="+data[11][i].iddistritovivienda+">"+data[11][i].distritovivienda+"</option>");

                }
              }
            });

            $('#idpaisnacimiento').append("<option value disabled selected> </option>");

            for (let i = 0; i < data[12].length; i++)
            {
              $('#idpaisnacimiento').append("<option value="+data[12][i].idpaisnacimiento+" class="+data[12][i].idpaisnacimiento+">"+data[12][i].paisnacimiento+"</option>");
            }

            $('body').on('change','#idpaisnacimiento',function(){

              $('#idestadonacimiento').empty();
              $('#idciudadnacimiento').empty();
              $('#idestadonacimiento').removeAttr('disabled');
              $('#idciudadnacimiento').attr('disabled','true');
              $('#idestadonacimiento').append("<option value disabled selected> </option>");
              var c = document.getElementById("idpaisnacimiento");
              var s = c.options[c.selectedIndex].value;

              for (let i = 0; i < data[13].length; i++)
              {
                if(s==data[13][i].idpaisnacimiento)
                {
                  $('#idestadonacimiento').append("<option value="+data[13][i].idestadonacimiento+" class="+data[13][i].idestadonacimiento+">"+data[13][i].estadonacimiento+"</option>");

                }
              }
            });

            $('body').on('change','#idestadonacimiento',function(){

              $('#idciudadnacimiento').empty();
              $('#idciudadnacimiento').removeAttr('disabled');
              $('#idciudadnacimiento').append("<option value disabled selected> </option>");
              var c = document.getElementById("idestadonacimiento");
              var s = c.options[c.selectedIndex].value;

              for (let i = 0; i < data[14].length; i++)
              {
                if(s==data[14][i].idestadonacimiento)
                {
                  $('#idciudadnacimiento').append("<option value="+data[14][i].idciudadnacimiento+" class="+data[14][i].idciudadnacimiento+">"+data[14][i].ciudadnacimiento+"</option>");

                }
              }
            });
          }
          else
          {
            alert('No se pudo insertar en la base de datos');
          }
        },
    });

    $('#idagua_potable').empty();
    $('#iddesague').empty();
    $('#idenergia_electrica').empty();
    $('#ididioma').empty();
    $('#idmaterial').empty();
    $('#idmaterial').empty();
    $('#idsshh').empty();
    $('#iddepartamento').empty();
    $('#idreligion').empty();
    $('#idprovincia').empty();
    $('#idpais').empty();
    $('#iddistritoN').empty();
    $('#idpaisvivienda').empty();
    $('#iddepartamentovivienda').empty();
    $('#idprovinciavivienda').empty();
    $('#iddistritovivienda').empty();
    $('#alumno_crear').modal('show');
  });

  $('#crearalumno').click(function(){
    $.ajax({
      type : 'POST',
      url : "{{route('alumno.store')}}",
      data :
      {
        '_token': $('input[name=_token').val(),
        'CodigoEducando': $('#cCodigoEducando').val(),
        'dni': $('#cdni').val(),
        'apellidos': $('#capellidos').val(),
        'nombres': $('#cnombres').val(),
        'sexo': $('#csexo').val(),
        'FechaNacimiento': $('#cFechaNacimiento').val(),
        'FechaBautizo': $('#cFechaBautizo').val(),
        'Direccion': $('#cDireccion').val(),
        'Telefono': $('#cTelefono').val(),
        'CodigoProcedencia': $('#cCodigoProcedencia').val(),
        'MedioTransporte': $('#cMedioTransporte').val(),
        'DemoraCE': $('#cDemoraCE').val(),
        'NroHabitantes': $('#cNroHabitantes').val(),
        'NroHabitaciones': $('#cNroHabitaciones').val(),
        'idsshh':  $('#idsshh').val(),
        'idmaterial': $('#idmaterial').val(),
        'idreligion': $('#idreligion').val(),
        'iddesague':  $('#iddesague').val(),
        'ididioma':  $('#ididioma').val(),
        'idagua_potable': $('#idagua_potable').val(),
        'idenergia_electrica':  $('#idenergia_electrica').val(),
        'idciudadnacimiento':$('#idciudadnacimiento').val(),
        'iddistritovivienda': $('#iddistritovivienda').val(),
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

  $('body').on('click','.alumno_editar',function(){

    var idAlumnoActual = $(this).attr('id');

    $('#eCodigoEducando').text("");
    $('#edni').text("");
    $('#eapellidos').text("");
    $('#enombres').text("");
    $('#esexo').text("");
    $('#eFechaNacimiento').text("");
    $('#eFechaBautizo').text("");
    $('#eDireccion').text("");
    $('#eTelefono').text("");
    $('#eCodigoProcedencia').text("");
    $('#eMedioTransporte').text("");
    $('#eDemoraCE').text("");
    $('#eNroHabitantes').text("");
    $('#eNroHabitaciones').text("");
    $('#eagua_potable').text("");
    $('#edesague').text("");
    $('#eenergia_electrica').text("");
    $('#eidioma').text("");
    $('#epaisnacimiento').text("");
    $('#eestadonacimiento').text("");
    $('#eciudadnacimiento').text("");
    $('#epaisvivienda').text("");
    $('#edepartamentovivienda').text("");
    $('#eprovinciavivienda').text("");
    $('#edistritovivienda').text("");
    $('#ematerial').text("");
    $('#esshh').text("");
    $('#ereligion').text("");

    $.ajax({

      type : 'GET',
      url : "{{route('alumno.index')}}"+'/'+idAlumnoActual+'/edit',
      success : function(data){
        $('#eCodigoEducando').val(data[0].CodigoEducando);
        $('#edni').val(data[0].dni);
        $('#eapellidos').val(data[0].apellidos);
        $('#enombres').val(data[0].nombres);
        $('#esexo').val(data[0].sexo);
        $('#eFechaNacimiento').val(data[0].FechaNacimiento);
        $('#eFechaBautizo').val(data[0].FechaBautizo);
        $('#eDireccion').val(data[0].Direccion);
        $('#eTelefono').val(data[0].Telefono);
        $('#eCodigoProcedencia').val(data[0].CodigoProcedencia);
        $('#eMedioTransporte').val(data[0].MedioTransporte);
        $('#eDemoraCE').val(data[0].DemoraCE);
        $('#eNroHabitantes').val(data[0].NroHabitantes);
        $('#eNroHabitaciones').val(data[0].NroHabitaciones);

        for (let i = 0; i < data[1].length; i++)
        {
          $('#eagua_potable').append("<option value="+data[1][i].idagua_potable+" class="+'agua_potable'+data[1][i].idagua_potable+">"+data[1][i].agua_potable+"</option>");
          var v =data[0].idagua_potable==data[1][i].idagua_potable;
          if(v==true)
          {
              $('.agua_potable'+data[1][i].idagua_potable).attr("selected","");
          }
        }

        for (let i = 0; i < data[2].length; i++)
        {
          $('#edesague').append("<option value="+data[2][i].iddesague+" class="+'desague'+data[2][i].iddesague+">"+data[2][i].desague+"</option>");
          var v =data[0].iddesague==data[2][i].iddesague;
          if(v==true)
          {
              $('.desague'+data[2][i].iddesague).attr("selected","");
          }
        }

        for (let i = 0; i < data[3].length; i++)
        {
          $('#eenergia_electrica').append("<option value="+data[3][i].idenergia_electrica+" class="+'energia_electrica'+data[3][i].idenergia_electrica+">"+data[3][i].energia_electrica+"</option>");
          var v =data[0].idenergia_electrica==data[3][i].idenergia_electrica;
          if(v==true)
          {
              $('.energia_electrica'+data[3][i].idenergia_electrica).attr("selected","");
          }
        }

        for (let i = 0; i < data[4].length; i++)
        {
          $('#eidioma').append("<option value="+data[4][i].ididioma+" class="+'idioma'+data[4][i].ididioma+">"+data[4][i].idioma+"</option>");
          var v =data[0].ididioma==data[4][i].ididioma;
          if(v==true)
          {
              $('.idioma'+data[4][i].ididioma).attr("selected","");
          }
        }

        for (let i = 0; i < data[5].length; i++)
        {
          $('#ematerial').append("<option value="+data[5][i].idmaterial+" class="+'material'+data[5][i].idmaterial+">"+data[5][i].material+"</option>");
          var v =data[0].idmaterial==data[5][i].idmaterial;
          if(v==true)
          {
              $('.material'+data[5][i].idmaterial).attr("selected","");
          }
        }

        for (let i = 0; i < data[6].length; i++)
        {
          $('#esshh').append("<option value="+data[6][i].idsshh+" class="+'sshh'+data[6][i].idsshh+">"+data[6][i].sshh+"</option>");
          var v =data[0].idsshh==data[6][i].idsshhl;
          if(v==true)
          {
              $('.sshh'+data[6][i].idsshh).attr("selected","");
          }
        }

        for (let i = 0; i < data[7].length; i++)
        {
          $('#ereligion').append("<option value="+data[7][i].idreligion+" class="+'religion'+data[7][i].idreligion+">"+data[7][i].religion+"</option>");
          var v =data[0].idreligion==data[7][i].idreligion;
          if(v==true)
          {
              $('.religion'+data[7][i].idreligion).attr("selected","");
          }
        }

        for (let i = 0; i < data[8].length; i++)
        {
          $('#epaisvivienda').append("<option value="+data[8][i].idpaisvivienda+" class="+'paisvivienda'+data[8][i].idpaisvivienda+">"+data[8][i].paisvivienda+"</option>");
          var v =data[0].idpaisvivienda==data[8][i].idpaisvivienda;
          if(v==true)
          {
              $('.paisvivienda'+data[8][i].idpaisvivienda).attr("selected","");
          }
        }

        var spav = document.getElementById("epaisvivienda").options[document.getElementById("epaisvivienda").selectedIndex].value;

        for (let i = 0; i < data[9].length; i++)
        {
          if(spav==data[9][i].idpaisvivienda)
          {
            $('#edepartamentovivienda').append("<option value="+data[9][i].iddepartamentovivienda+" class="+'departamentovivienda'+data[9][i].iddepartamentovivienda+">"+data[9][i].departamentovivienda+"</option>");
            var v =data[0].iddepartamentovivienda==data[9][i].iddepartamentovivienda;
            if(v==true)
            {
                $('.departamentovivienda'+data[9][i].iddepartamentovivienda).attr("selected","");
            }
          }
        }

        $('body').on('change','#edepartamentovivienda',function(){

          $('#eprovinciavivienda').empty();
          $('#edistritovivienda').empty();
          $('#edistritovivienda').attr('disabled','true');
          $('#eprovinciavivienda').append("<option value disabled selected> </option>");
          var c = document.getElementById("edepartamentovivienda");
          var s = c.options[c.selectedIndex].value;

          for (let i = 0; i < data[10].length; i++)
          {
            if(s==data[10][i].iddepartamentovivienda)
            {
              $('#eprovinciavivienda').append("<option value="+data[10][i].idprovinciavivienda+" class="+data[10][i].idprovinciavivienda+">"+data[10][i].provinciavivienda+"</option>");

            }
          }
        });

        var sdev = document.getElementById("edepartamentovivienda").options[document.getElementById("edepartamentovivienda").selectedIndex].value;

        for (let i = 0; i < data[10].length; i++)
        {
          if(sdev==data[10][i].iddepartamentovivienda)
          {
            $('#eprovinciavivienda').append("<option value="+data[10][i].idprovinciavivienda+" class="+'provinciavivienda'+data[10][i].idprovinciavivienda+">"+data[10][i].provinciavivienda+"</option>");
            var v =data[0].idprovinciavivienda==data[10][i].idprovinciavivienda;
            if(v==true)
            {
                $('.provinciavivienda'+data[10][i].idprovinciavivienda).attr("selected","");
            }
          }
        }

        $('body').on('change','#eprovinciavivienda',function(){

          $('#edistritovivienda').empty();
          $('#edistritovivienda').removeAttr('disabled');
          $('#edistritovivienda').append("<option value disabled selected> </option>");
          var c = document.getElementById("eprovinciavivienda");
          var s = c.options[c.selectedIndex].value;

          for (let i = 0; i < data[11].length; i++)
          {
            if(s==data[11][i].idprovinciavivienda)
            {
              $('#edistritovivienda').append("<option value="+data[11][i].iddistritovivienda+" class="+data[11][i].iddistritovivienda+">"+data[11][i].distritovivienda+"</option>");

            }
          }
        });

        var sprv = document.getElementById("eprovinciavivienda").options[document.getElementById("eprovinciavivienda").selectedIndex].value;

        for (let i = 0; i < data[11].length; i++)
        {
          if(sprv==data[11][i].idprovinciavivienda)
          {
            $('#edistritovivienda').append("<option value="+data[11][i].iddistritovivienda+" class="+'distritovivienda'+data[11][i].iddistritovivienda+">"+data[11][i].distritovivienda+"</option>");
            var v =data[0].iddistritovivienda==data[11][i].iddistritovivienda;
            if(v==true)
            {
                $('.distritovivienda'+data[11][i].iddistritovivienda).attr("selected","");
            }
          }
        }

        for (let i = 0; i < data[12].length; i++)
        {
          $('#epaisnacimiento').append("<option value="+data[12][i].idpaisnacimiento+" class="+'paisnacimiento'+data[12][i].idpaisnacimiento+">"+data[12][i].paisnacimiento+"</option>");
          var v =data[0].idpaisnacimiento==data[12][i].idpaisnacimiento;
          if(v==true)
          {
              $('.paisnacimiento'+data[12][i].idpaisnacimiento).attr("selected","");
          }
        }

        $('body').on('change','#epaisnacimiento',function(){

          $('#eestadonacimiento').empty();
          $('#eciudadnacimiento').empty();
          $('#eciudadnacimiento').attr('disabled','true');
          $('#eestadonacimiento').append("<option value disabled selected> </option>");
          var c = document.getElementById("epaisnacimiento");
          var s = c.options[c.selectedIndex].value;

          for (let i = 0; i < data[13].length; i++)
          {
            if(s==data[13][i].idpaisnacimiento)
            {
              $('#eestadonacimiento').append("<option value="+data[13][i].idestadonacimiento+" class="+data[13][i].idestadonacimiento+">"+data[13][i].estadonacimiento+"</option>");

            }
          }
        });

        var span = document.getElementById("epaisnacimiento").options[document.getElementById("epaisnacimiento").selectedIndex].value;

        for (let i = 0; i < data[13].length; i++)
        {
          if(span==data[13][i].idpaisnacimiento)
          {
            $('#eestadonacimiento').append("<option value="+data[13][i].idestadonacimiento+" class="+'estadonacimiento'+data[13][i].idestadonacimiento+">"+data[13][i].estadonacimiento+"</option>");
            var v =data[0].idestadonacimiento==data[13][i].idestadonacimiento;
            if(v==true)
            {
                $('.estadonacimiento'+data[13][i].idestadonacimiento).attr("selected","");
            }
          }
        }

        $('body').on('change','#eestadonacimiento',function(){

          $('#eciudadnacimiento').empty();
          $('#eciudadnacimiento').removeAttr('disabled');
          $('#eciudadnacimiento').append("<option value disabled selected> </option>");
          var c = document.getElementById("eestadonacimiento");
          var s = c.options[c.selectedIndex].value;

          for (let i = 0; i < data[14].length; i++)
          {
            if(s==data[14][i].idestadonacimiento)
            {
              $('#eciudadnacimiento').append("<option value="+data[14][i].idciudadnacimiento+" class="+data[14][i].idciudadnacimiento+">"+data[14][i].ciudadnacimiento+"</option>");

            }
          }
        });

        var sesn = document.getElementById("eestadonacimiento").options[document.getElementById("eestadonacimiento").selectedIndex].value;

        for (let i = 0; i < data[14].length; i++)
        {
          if(sesn==data[14][i].idestadonacimiento)
          {
            $('#eciudadnacimiento').append("<option value="+data[14][i].idciudadnacimiento+" class="+'ciudadnacimiento'+data[14][i].idciudadnacimiento+">"+data[14][i].ciudadnacimiento+"</option>");
            var v =data[0].idciudadnacimiento==data[14][i].idciudadnacimiento;
            if(v==true)
            {
                $('.ciudadnacimiento'+data[14][i].idciudadnacimiento).attr("selected","");
            }
          }
        }

        $('#alumno_editar').modal('show');
      },
    });

    $('#actualizaralumno').click(function(){

    $.ajax({
        type : 'PUT',
        url : "{{route('alumno.index')}}"+'/'+idAlumnoActual,
        data :
        {
          '_token': $('input[name=_token').val(),
          'CodigoEducando': $('#eCodigoEducando').val(),
          'dni': $('#edni').val(),
          'apellidos': $('#eapellidos').val(),
          'nombres': $('#enombres').val(),
          'sexo': $('#esexo').val(),
          'FechaNacimiento': $('#eFechaNacimiento').val(),
          'FechaBautizo': $('#eFechaBautizo').val(),
          'Direccion': $('#eDireccion').val(),
          'Telefono': $('#eTelefono').val(),
          'CodigoProcedencia': $('#eCodigoProcedencia').val(),
          'MedioTransporte': $('#eMedioTransporte').val(),
          'DemoraCE': $('#eDemoraCE').val(),
          'NroHabitantes': $('#eNroHabitantes').val(),
          'NroHabitaciones': $('#eNroHabitaciones').val(),
          'idsshh':  $('#esshh').val(),
          'idmaterial': $('#ematerial').val(),
          'idreligion': $('#ereligion').val(),
          'iddesague':  $('#edesague').val(),
          'ididioma':  $('#eidioma').val(),
          'idagua_potable': $('#eagua_potable').val(),
          'idenergia_electrica':  $('#eenergia_electrica').val(),
          'idciudadnacimiento':$('#eciudadnacimiento').val(),
          'iddistritovivienda': $('#edistritovivienda').val(),
        },
        success : function(data)
        {
            if(data){location.reload();}
            else{alert('No se pudo actualizar en la base de datos');}
        },
      });
    });
  });

  $('body').on('click','.alumno_disponible',function(){

    var nameAlumnoActual = $(this).attr('name');

    $('.confirm_text').text('CONFIRME QUE DESEA ACTUALIZAR EL ESTADO DEL ALUMNO "'+nameAlumnoActual+'" CAMBIÁNDOLO A ');
    $('.change').text('DISPONIBLE');
    $('.change').css('background-color','#00a65a');

    $('#alumno_confirmar').modal('show');

    var idAlumnoActual = $(this).attr('id');

    $('body').on('click','.actualizar_si',function(){

      $.ajax({
        type : 'PUT',
        url : "{{route('alumno.index')}}"+'/'+idAlumnoActual,
        data :
        {
          '_token': $('input[name=_token').val(),
          'idestado': 1,
        },
        success : function(data){
          if(data)
          {
            location.reload();
          }
          else
          {
            alert('No se pudo actualizar en la base de datos');
          }
        },
      });
    });

    $('body').on('click','.actualizar_no',function(){

      $('#alumno_confirmar').modal('hide');
    });
  });

  $('body').on('click','.alumno_nodisponible',function(){

    var nameAlumnoActual = $(this).attr('name');

    $('.confirm_text').text('CONFIRME QUE DESEA ACTUALIZAR EL ESTADO DEL ALUMNO "'+nameAlumnoActual+'" CAMBIÁNDOLO A ');
    $('.change').text('NO DISPONIBLE');
    $('.change').css('background-color','#dd4b39');
    $('#alumno_confirmar').modal('show');

    var idAlumnoActual = $(this).attr('id');

    $('body').on('click','.actualizar_si',function(){

      $.ajax({
        type : 'PUT',
        url : "{{route('alumno.index')}}"+'/'+idAlumnoActual,
        data :
        {
          '_token': $('input[name=_token').val(),
          'idestado': 2,
        },
        success : function(data){
          if(data)
          {
            location.reload();
          }
          else
          {
            alert('No se pudo actualizar en la base de datos');
          }
        },
      });
    });

    $('body').on('click','.actualizar_no',function(){

      $('#alumno_confirmar').modal('hide');
    });
  });
</script>
<script>
  $(function (){
    $('#dataTable').DataTable({
      "paging": true,
      "lengthChange": true,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
      "language": {
        "sProcessing":     "Procesando...",
        "sLengthMenu":     "Mostrar _MENU_ registros",
        "sZeroRecords":    "No se encontraron resultados",
        "sEmptyTable":     "Ningún dato disponible en esta tabla",
        "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
        "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
        "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
        "searchPlaceholder": "Buscar alumno",
        "sSearch":         "Buscar:",
        "sLoadingRecords": "Cargando...",
        "oPaginate": {
            "sFirst":    "Primero",
            "sLast":     "Último",
            "sNext":     "Siguiente",
            "sPrevious": "Anterior"
        }
      }
    });
  });
</script>
@endsection
