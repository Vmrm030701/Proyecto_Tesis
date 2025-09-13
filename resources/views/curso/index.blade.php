@extends('dashboard')
@section('section')
<div class="row">
  <div class="col-12">
    <h3 class="crud-title">CURSOS</h3>
    <div class="row">
      <div class="col">
        <a class="btn btn-info curso_crear" href="#">NUEVO CURSO&nbsp<i class="fas fa-plus-circle"></i></a>
        <a class="btn btn-info descargar_pdf" href="{{route('descargarPdfCursos')}}">DESCARGAR PDF &nbsp<i class="far fa-file-pdf"></i></a>
      </div>
    </div>
    <div style="height: 20px;"></div>
    <div class="responsive-table">
      <table id="dataTable" class="table table-bordered table-hover nowrap" style="width:100%">
        <thead class="thead-dark">
            <th>CÓDIGO</th>
            <th>CURSO</th>
            <th>ESTADO</th>
            <th>ACCIONES</th>
        </thead>
        <tbody>
          @if($cursos->count())  
            @foreach($cursos as $curso)
              <tr>
                <td>
                  {{$curso->codigo}}
                </td>
                <td>
                  {{$curso->curso}}
                </td>
                <td>
                  <span style="color:white; padding: 10px; text-align: center; font-weight: bold; font-size: 14px; border-radius:10px ; {{$curso->estado=='Disponible' ? 'background-color:#00a65a ' : 'background-color:#dd4b39'}}">
                    {{Str::upper($curso->estado)}}
                  </span>
                </td>
                <td>
                  <div style="display: flex;">
                    <button style="margin: 5px;" class="btn btn-outline-primary curso_ver"  id="{{$curso->idcurso}}"><i class="fa fa fa-eye" aria-hidden="true"></i></button>
                    <button style="margin: 5px;" class="btn btn-outline-info curso_editar" id="{{$curso->idcurso}}"><i class="fas fa-edit" aria-hidden="true"></i></button>
                    @if($curso->idestado==2)
                      <button style="margin: 5px;" class="btn btn-outline-success curso_disponible"  id="{{$curso->idcurso}}" name="{{Str::upper($curso->curso)}}"><i class="far fa-arrow-alt-circle-up" aria-hidden="true"></i></button>
                      {{-- {{$grado->idestado==1 ? 'disabled' : ''}}--}}
                    @endif
                    @if($curso->idestado==1)
                      <button style="margin: 5px;" class="btn btn-outline-danger curso_nodisponible" id="{{$curso->idcurso}}" name="{{Str::upper($curso->curso)}}"><i class="far fa-arrow-alt-circle-down" aria-hidden="true"></i></button>  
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
@include('curso.create')
@include('curso.show')
@include('curso.edit')
@include('curso.confirm')

<script>

  $('body').on('click','.curso_crear',function(){
    
    $('#curso_crear').modal('show');
  });

  $('#crearcurso').click(function(){
    var valcodigo=$('#codigo').val();
    var valcurso= $('#curso').val();

    $('#lblcodigo').empty();
    $('#lblcurso').empty();

    if(valcodigo=='')
    {
      setTimeout(function(){
        $('#lblcodigo').html("<span style='color:red; font-size:12px; font-weight:normal;'>Complete el campo CÓDIGO</span>");
      },1000);
      $('#codigo').focus();
    }
    else if(valcurso=='')
    {
      setTimeout(function(){
        $('#lblcurso').html("<span style='color:red; font-size:12px; font-weight:normal;'>Complete el campo CURSO</span>");
      },1000);
      $('#curso').focus();
    }
    else
    {
      $.ajax({
        type : 'POST',
        url : "{{route('curso.store')}}",
        data : 
        {
          '_token': $('input[name=_token').val(),
          'codigo': $('#codigo').val().toUpperCase(),
          'curso': $('#curso').val().toUpperCase(),
          'idestado':1,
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
    }
  });

  $('body').on('click','.curso_ver',function(){

    var idCursoActual = $(this).attr('id');

      $.ajax({
      type : 'GET',
      url : "{{route('curso.index')}}"+'/'+idCursoActual,
      success : function(data)
      {
        $('#scodigo').val(data.codigo);
        $('#scurso').val(data.curso);
        $('#sestado').val(data.estado);
        $('#curso_ver').modal('show');
      },
    });
  });

  $('body').on('click','.curso_editar',function(){

    var idCursoActual = $(this).attr('id');

    $('#ecodigo').text("");
    $('#ecurso').text("");

    $.ajax({
        type : 'GET',
        url : "{{route('curso.index')}}"+'/'+idCursoActual+'/edit',
        success : function(data)
        {
            $('#ecodigo').val(data.codigo);
            $('#ecurso').val(data.curso);
            $('#curso_editar').modal('show');
        },
    });

    $('#actualizarcurso').click(function(){

      $.ajax({
          type : 'PUT',
          url : "{{route('curso.index')}}"+'/'+idCursoActual,
          data : 
          {
              '_token': $('input[name=_token').val(),
              'codigo': $('#ecodigo').val(),
              'curso': $('#ecurso').val(),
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

  $('body').on('click','.curso_disponible',function(){

    var nameCursoActual = $(this).attr('name');

    $('.confirm_text').text('CONFIRME QUE DESEA ACTUALIZAR EL ESTADO DEL CURSO "'+nameCursoActual+'" CAMBIÁNDOLO A ');
    $('.change').text('DISPONIBLE');
    $('.change').css('background-color','#00a65a');

    $('#curso_confirmar').modal('show');

    var idCursoActual = $(this).attr('id');

    $('body').on('click','.actualizar_si',function(){

      $.ajax({
        type : 'PUT',
        url : "{{route('curso.index')}}"+'/'+idCursoActual,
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

      $('#curso_confirmar').modal('hide');
    });
  });

  $('body').on('click','.curso_nodisponible',function(){
    
    var nameCursoActual = $(this).attr('name');

    $('.confirm_text').text('CONFIRME QUE DESEA ACTUALIZAR EL ESTADO DEL CURSO "'+nameCursoActual+'" CAMBIÁNDOLO A ');
    $('.change').text('NO DISPONIBLE');
    $('.change').css('background-color','#dd4b39');
    $('#curso_confirmar').modal('show');

    var idCursoActual = $(this).attr('id');
    
    $('body').on('click','.actualizar_si',function(){

      $.ajax({
        type : 'PUT',
        url : "{{route('curso.index')}}"+'/'+idCursoActual,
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

      $('#curso_confirmar').modal('hide');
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
      "order": [[ 1, "asc" ]],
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
        "searchPlaceholder": "Buscar curso",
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