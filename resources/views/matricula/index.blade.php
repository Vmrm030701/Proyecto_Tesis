@extends('dashboard')
@section('section')
<div class="row">
  <div class="col-12">
    <h3 class="crud-title">MATRÍCULAS</h3>
    <div class="row">
      <div class="col">
        <a class="btn btn-info matricula_crear" href="#">NUEVA MATRÍCULA&nbsp<i class="fas fa-plus-circle"></i></a>
        <a class="btn btn-info descargar_pdf" href="{{route('descargarPdfMatriculas')}}">DESCARGAR PDF &nbsp<i class="far fa-file-pdf"></i></a>
      </div>
    </div>
    <div style="height: 20px;"></div>
    <div class="responsive-table">
      <table id="dataTable" class="table table-bordered table-hover nowrap" style="width:100%">
        <thead class="thead-dark">
            <th>N° DE MATRÍCULA</th>
            <th>ALUMNO</th>
            <th>GRADO</th>
            <th>SECCIÓN</th>
            <th>FECHA</th>
            <th>ESTADO</th>
            <th>ACCIONES</th>
        </thead>
        <tbody>
            @if($matriculas->count())  
                @foreach($matriculas as $matricula)
                    <tr>
                        <td>
                            {{$matricula->idmatricula}}
                        </td>
                        <td>
                            {{$matricula->alumno}}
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
                        <td>
                            <span style="color:white; padding: 10px; text-align: center; font-weight: bold; font-size: 14px; border-radius:10px ; {{$matricula->estado=='Disponible' ? 'background-color:#00a65a ' : 'background-color:#dd4b39'}}">
                                {{Str::upper($matricula->estado)}}
                            </span>
                        </td>
                        <td>
                            <div style="display: flex;">
                                <button style="margin: 5px;" class="btn btn-outline-primary matricula_ver" id="{{$matricula->idmatricula}}"><i class="fa fa fa-eye" aria-hidden="true"></i></button>
                                <button style="margin: 5px;" class="btn btn-outline-info matricula_editar" id="{{$matricula->idmatricula}}"><i class="fas fa-edit" aria-hidden="true"></i></button>
                                @if($matricula->idestado==2)
                                  <button style="margin: 5px;" class="btn btn-outline-success matricula_disponible" id="{{$matricula->idmatricula}}" name="{{Str::upper($matricula->alumno)}}"   ><i class="far fa-arrow-alt-circle-up" aria-hidden="true"></i></button>
                                {{-- {{$grado->idestado==1 ? 'disabled' : ''}}--}}
                                @endif
                                @if($matricula->idestado==1)
                                  <button style="margin: 5px;" class="btn btn-outline-danger matricula_nodisponible" id="{{$matricula->idmatricula}}" name="{{Str::upper($matricula->alumno)}}"    ><i class="far fa-arrow-alt-circle-down" aria-hidden="true"></i></button>  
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

@include('matricula.show')
@include('matricula.create')
@include('matricula.edit')
@include('matricula.confirm')

<script >

  $('body').on('click','.matricula_ver',function(){

    var idMatriculaActual = $(this).attr('id');

    $.ajax({
      type : 'GET',
      url : "{{route('matricula.index')}}"+'/'+ idMatriculaActual,
      success : function(data){
        $('#smatricula').val(data[0].idmatricula);
        $('#salumno').val(data[1][0].nombres+" "+data[1][0].apellidos);
        $('#sgrado').val(data[2][0].grado);
        $('#sseccion').val(data[3][0].seccion);
        $('#sañoescolar').val(data[0].fechamatricula);
        $('#matricula_ver').modal('show');
      },
    });
  });

  $('body').on('click','.matricula_editar',function(){
      var idMatriculaActual = $(this).attr('id');

      $('#eidmatricula').text("");
      $('#eidalumno').text("");
      $('#eidgrado').text("");
      $('#eidseccion').text("");
      $('#eañoescolar').text("");

      $.ajax({
          type : 'GET',
          url : "{{route('matricula.index')}}"+'/'+idMatriculaActual+'/edit',
          success : function(data)
          {
            $('#eidmatricula').val(data[0].idmatricula);
          
            $('#eañoescolar').val(data[0].fechamatricula);
          
            
            for (let i = 0; i < data[1].length; i++) 
            {
              $('#eidalumno').append("<option value="+data[1][i].idalumno+" class="+'alumno'+data[1][i].idalumno+">"+data[1][i].nombres+" "+data[1][i].apellidos+"</option>");
              var v =data[0].idalumno==data[1][i].idalumno;
              if(v==true)
              {
                  $('.alumno'+data[1][i].idalumno).attr("selected","");
              }
            }
            for (let i = 0; i < data[2].length; i++) 
            {
              $('#eidgrado').append("<option value="+data[2][i].idgrado+" class="+'grado'+data[2][i].idgrado+">"+data[2][i].grado+"</option>");
              var v =data[0].idgrado==data[2][i].idgrado;
              if(v==true)
              {
                  $('.grado'+data[2][i].idgrado).attr("selected","");
              }
            }
            for (let i = 0; i < data[3].length; i++) 
            {
              $('#eidseccion').append("<option value="+data[3][i].idseccion+" class="+'seccion'+data[3][i].idseccion+">"+data[3][i].seccion+"</option>");
              var v =data[0].idseccion==data[3][i].idseccion;
              if(v==true)
              {
                  $('.seccion'+data[3][i].idseccion).attr("selected","");
              }
            }
            $('#matricula_editar').modal('show');
            },
      });

      $('#actualizarmatricula').click(function(){

        $.ajax({
            type : 'PUT',/* hace la actualizacion */
            url : "{{route('matricula.index')}}"+'/'+idMatriculaActual,
            data : 
            {
                '_token': $('input[name=_token').val(),
                'idmatricula': $('#eidmatricula').val(),
                'idalumno': $('#eidalumno').val(),
                'idgrado': $('#eidgrado').val(),
                'idseccion': $('#eidseccion').val(),
                'fechamatricula': $('#eañoescolar').val(),
            },
            success : function(data)
            {
              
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

  });

  $('body').on('click','.matricula_crear',function(){

    $.ajax({
      type : 'GET',
      url : "{{route('matricula.create')}}",
      success : function(data)
      {						
        if(data)
        {
          $('#idgrado').append("<option value disabled selected> </option>");
          for (let i = 0; i < data[1].length; i++) 
          {
            $('#idgrado').append("<option value="+data[1][i].idgrado+" class="+data[1][i].idgrado+">"+data[1][i].grado+"</option>");
            var v = data[1][i].idestado==2;
            if(v==true)
            {
              $('.'+data[1][i].idgrado).attr("disabled","");
            }
          }

          $('body').on('change','#idgrado',function(){
            if($('#idgrado').val()!=0)
            {
              $('#idseccion').empty();
              $('#idseccion').removeAttr("disabled");
              $('#idseccion').append("<option value disabled selected> </option>");
              var c = document.getElementById("idgrado");
              var s = c.options[c.selectedIndex].value;
              for (let i = 0; i < data[2].length; i++)
              {
                if(data[2][i].idgrado==s)
                {
                  $('#idseccion').append("<option value="+data[2][i].idseccion+" class="+'seccion'+data[2][i].idseccion+">"+data[2][i].seccion+"</option>");
                }
                var v = data[2][i].idestado==2;
                if(v==true)
                {
                  $('.seccion'+data[2][i].idseccion).attr("disabled","");
                }
              }
            }
          });

          $('body').on('change','#añoescolar',function(){
            $('#idalumno').empty();
            $('#idalumno').removeAttr("disabled");
            $('#idalumno').append("<option value disabled selected> </option>");
            for (let i = 0; i < data[3].length; i++) 
            {
              $('#idalumno').append("<option value="+data[3][i].idalumno+" class="+'alumno'+data[3][i].idalumno+">"+data[3][i].alumno+"</option>");
              var v = data[3][i].idestado==2;
              var s = $('#añoescolar').val();
              if(v==true)
              {
                $('.alumno'+data[3][i].idalumno).attr("disabled","");
              }
              for (let j = 0; j < data[0].length; j++) 
              {
                if(s==data[0][j].añoescolar&&data[0][j].idalumno==data[3][i].idalumno)
                {
                  console.log('Desabilitar')
                  $('.alumno'+data[3][i].idalumno).attr("disabled","");
                }
              }
            }
          });
        }
        else
        {
          alert('No se pudo llamar de la base de datos');
        }
      },
    });
    $('#idalumno').empty();
    $('#idgrado').empty();
    $('#idseccion').empty();
    $('#añoescolar').empty();
    $('#matricula_create').modal('show');
  });

  $('#crearmatricula').click(function(){
    
    $.ajax({
      type : 'POST',
      url : "{{route('matricula.store')}}",
      data :
      {
        '_token': $('input[name=_token').val(),
        'idalumno': $('#idalumno').val(),
        'fechamatricula': $('#fechamatricula').val(),
        'idgrado': $('#idgrado').val(),
        'idseccion': $('#idseccion').val(),
        'escala': $('#escala').val(),
        'añoescolar': $('#añoescolar').val(),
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

  $('body').on('click','.matricula_disponible',function(){

    var nameMatriculaActual = $(this).attr('name');

    $('.confirm_text').text('CONFIRME QUE DESEA ACTUALIZAR EL ESTADO DE LA MATRICULA DE "'+nameMatriculaActual+'" CAMBIÁNDOLO A ');
    $('.change').text('DISPONIBLE');
    $('.change').css('background-color','#00a65a');

    $('#matricula_confirmar').modal('show');

    var idMatriculaActual = $(this).attr('id');

    $('body').on('click','.actualizar_si',function(){

      $.ajax({
        type : 'PUT',
        url : "{{route('matricula.index')}}"+'/'+idMatriculaActual,
        data : 
        {
          '_token': $('input[name=_token').val(),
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
            alert('No se pudo actualizar en la base de datos');
          }
        },
      });
    });

    $('body').on('click','.actualizar_no',function(){

      $('#matricula_confirmar').modal('hide');
    });
  });

  $('body').on('click','.matricula_nodisponible',function(){

    var nameMatriculaActual = $(this).attr('name');

    $('.confirm_text').text('CONFIRME QUE DESEA ACTUALIZAR EL ESTADO DE LA MATRICULA DE "'+nameMatriculaActual+'" CAMBIÁNDOLO A ');
    $('.change').text('NO DISPONIBLE');
    $('.change').css('background-color','#dd4b39');
    $('#matricula_confirmar').modal('show');

    var idMatriculaActual = $(this).attr('id');

    $('body').on('click','.actualizar_si',function(){

      $.ajax({
        type : 'PUT',
        url : "{{route('matricula.index')}}"+'/'+idMatriculaActual,
        data : 
        {
          '_token': $('input[name=_token').val(),
          'idestado': 2,
        },
        success : function(data)
        {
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

      $('#matricula_confirmar').modal('hide');
    });
  });
</script>
<script>
  $(function (){
    $("#añoescolar").datepicker({
        format: "yyyy",
        viewMode: "years", 
        minViewMode: "years"
    });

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
        "searchPlaceholder": "Buscar matricula",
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