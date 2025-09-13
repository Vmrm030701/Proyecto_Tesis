@extends('dashboard')
@section('section')
<div class="row">
  <div class="col-12">
    <h3 class="crud-title">ASIGNAR CAPACIDADES A CURSOS</h3>
    <div class="row">
      <div class="col">
        <a class="btn btn-info capacidad_curso_create" href="#">NUEVA ASIGNACIÓN&nbsp<i class="fas fa-plus-circle"></i></a>
        <a class="btn btn-info descargar_pdf" href="{{route('descargarPdfAsignacionCapacidadesCursos')}}">DESCARGAR PDF &nbsp<i class="far fa-file-pdf"></i></a>
      </div>
    </div>
    <div style="height: 20px;"></div>
    <div class="responsive-table">
      <table id="dataTable" class="table table-bordered table-hover nowrap" style="width:100%">
        <thead class="thead-dark">
          <th>CURSO</th>
          <th>CAPACIDAD</th>
          <th>ÓRDEN</th>
          <th>ESTADO</th>
          <th>ACCIONES</th>
        </thead>
        <tbody>
          @if($capacidadescursos->count())  
            @foreach($capacidadescursos as $item)
              <tr>
                <td>
                  {{$item->curso}}
                </td>
                <td>
                  {{$item->capacidad}}
                </td>
                <td>
                  {{$item->orden}}
                </td>
                <td>
                  <span style="color:white; padding: 10px; text-align: center; font-weight: bold; font-size: 14px; border-radius:10px ; {{$item->estado=='Disponible' ? 'background-color:#00a65a ' : 'background-color:#dd4b39'}}">
                    {{Str::upper($item->estado)}}
                  </span>
                </td>
                <td>
                  <div style="display: flex;">
                    <button style="margin: 5px;" class="btn btn-outline-primary capacidad_curso_ver" id="{{$item->idcapacidadcurso}}" curso="{{Str::upper($item->curso)}}" capacidad="{{Str::upper($item->capacidad)}}"><i class="fa fa fa-eye" aria-hidden="true"></i></button>
                    @if($item->idestado==2)
                      @if($item->idestadocapacidad==2 || $item->idestadocurso==2)
                        <button style="margin: 5px;" class="btn btn-outline-secondary capacidad_curso_disponible disabled" href="#" id="{{$item->idcapacidadcurso}}" curso="{{Str::upper($item->curso)}}" capacidad="{{Str::upper($item->capacidad)}}"><i class="far fa-arrow-alt-circle-up" aria-hidden="true"></i></button>
                      @else
                      <button style="margin: 5px;" class="btn btn-outline-success capacidad_curso_disponible" href="#" id="{{$item->idcapacidadcurso}}" curso="{{Str::upper($item->curso)}}" capacidad="{{Str::upper($item->capacidad)}}"><i class="far fa-arrow-alt-circle-up" aria-hidden="true"></i></button>
                      @endif
                    @endif
                    @if($item->idestado==1)
                      <button style="margin: 5px;" class="btn btn-outline-danger capacidad_curso_nodisponible" href="#" id="{{$item->idcapacidadcurso}}" curso="{{Str::upper($item->curso)}}" capacidad="{{Str::upper($item->capacidad)}}"><i class="far fa-arrow-alt-circle-down" aria-hidden="true"></i></button>  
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
@include('capacidad_curso.create')
@include('capacidad_curso.show')
@include('capacidad_curso.confirm')

<script>
  
  $('body').on('click','.capacidad_curso_ver',function(){
    var idACapacidadCursoActual = $(this).attr('id');
    $.ajax({
      type : 'GET',
      url : "{{route('capacidad_curso.index')}}"+'/'+ idACapacidadCursoActual,
      success : function(data){
        console.log(data),
        $('#sidcurso').val(data[1][0].curso);
        $('#sidcapacidad').val(data[2][0].capacidad);
        $('#sorden').val(data[0].orden);
        $('#capacidad_curso_ver').modal('show');
      },
    });
  });
  
  $('body').on('click','.capacidad_curso_create',function(){

    $('#idcapacidad').attr("disabled","");
    $.ajax({
      type : 'GET',
      url : "{{route('capacidad_curso.create')}}",
      success : function(data)
      {
        if(data)
        {
          console.log(data);
          $('#idcurso').append("<option value disabled selected> </option>");
          for (let i = 0; i < data[0].length; i++) 
          {
              $('#idcurso').append("<option value="+data[0][i].idcurso+" class="+data[0][i].idcurso+">"+data[0][i].curso+"</option>");
              var v = data[0][i].idestado==2;
              if(v==true)
              {
              $('.'+data[0][i].idcurso).attr("disabled","");
              }
          }
            
          $('body').on('change','#idcurso',function(){
            if($('#idcurso').val()!=0)
            {
                $('#idcapacidad').empty();
                $('#orden').val("")
                $('#idcapacidad').removeAttr("disabled");
                $('#idcapacidad').append("<option value disabled selected> </option>");
                var c = document.getElementById("idcurso");
                var s = c.options[c.selectedIndex].value;
                for (let i = 0; i < data[1].length; i++) 
                {
                    $('#idcapacidad').append("<option value="+data[1][i].idcapacidad+" class="+'capacidad'+data[1][i].idcapacidad+">"+data[1][i].capacidad+"</option>");
                    var v = data[1][i].idestado==2;
                    if(v==true)
                    {
                      $('.capacidad'+data[1][i].idcapacidad).attr("disabled","");
                    }
                    for (let j = 0; j < data[2].length; j++) 
                    {
                      if(data[1][i].idcapacidad==data[2][j].idcapacidad&&s==data[2][j].idcurso)
                      {
                        $('.capacidad'+data[1][i].idcapacidad).attr("disabled","");
                      }
                    }
                }
            }
          });

          $('body').on('change','#idcapacidad',function()
          {
            $('#orden').val(1);
            var c = document.getElementById("idcurso");
            var s = c.options[c.selectedIndex].value;

            for (let i = 0; i < data[3].length; i++)
            {
              if(s==data[3][i].idcurso)
              {
                console.log(data[3][i].cantidadCapacidadesCurso);
                $('#orden').val(1+parseInt(data[3][i].cantidadCapacidadesCurso));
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
    $('#idcurso').empty();
    $('#idcapacidad').empty();
    $('#capacidad_curso_create').modal('show');
  });

  $('#asignarcapacidad').click(function(){
    
    $.ajax({
      type : 'POST',
      url : "{{route('capacidad_curso.store')}}",
      data :
      {
        '_token': $('input[name=_token').val(),
        'idcurso': $('#idcurso').val(),
        'idcapacidad': $('#idcapacidad').val(),
        'orden': $('#orden').val(),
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

  $('body').on('click','.capacidad_curso_disponible',function(){

    var CursoItemActual = $(this).attr('curso');
    var CapacidadItemActual = $(this).attr('capacidad');
    
    $('.confirm_text').text('CONFIRME QUE DESEA ACTUALIZAR EL ESTADO DE LA RELACIÓN ENTRE EL CURSO "'+CursoItemActual+'" Y LA CAPACIDAD "'+CapacidadItemActual+'" CAMBIÁNDOLA A ');
    $('.change').text('DISPONIBLE');
    $('.change').css('background-color','#00a65a');

    $('#capacidad_curso_confirmar').modal('show');

    var idActual = $(this).attr('id');

    $('body').on('click','.actualizar_si',function(){

      $.ajax({
        type : 'PUT',
        url : "{{route('capacidad_curso.index')}}"+'/'+idActual,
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

      $('#capacidad_curso_confirmar').modal('hide');
    });
  });

  $('body').on('click','.capacidad_curso_nodisponible',function(){

    var CursoItemActual = $(this).attr('curso');
    var CapacidadItemActual = $(this).attr('capacidad');
    
    $('.confirm_text').text('CONFIRME QUE DESEA ACTUALIZAR EL ESTADO DE LA RELACIÓN ENTRE EL CURSO "'+CursoItemActual+'" Y LA CAPACIDAD "'+CapacidadItemActual+'" CAMBIÁNDOLA A ');
    $('.change').text('NO DISPONIBLE');
    $('.change').css('background-color','#dd4b39');

    $('#capacidad_curso_confirmar').modal('show');

    var idActual = $(this).attr('id');

    $('body').on('click','.actualizar_si',function(){

      $.ajax({
        type : 'PUT',
        url : "{{route('capacidad_curso.index')}}"+'/'+idActual,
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

      $('#capacidad_curso_confirmar').modal('hide');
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
      "order": [[0, 'asc'], [2, 'asc']],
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
        "searchPlaceholder": "Buscar asignación",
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