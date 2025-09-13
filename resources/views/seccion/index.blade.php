@extends('dashboard')
@section('section')
<div class="row">
  <div class="col-12">
    <h3 class="crud-title">SECCIONES</h3>
    <div class="row">
      <div class="col">
        <a class="btn btn-info seccion_crear" href="#">NUEVA SECCIÓN &nbsp<i class="fas fa-plus-circle"></i></a>
        <a class="btn btn-info descargar_pdf" href="{{route('descargarPdfSecciones')}}">DESCARGAR PDF &nbsp<i class="far fa-file-pdf"></i></a>
      </div>
    </div>
    <div style="height: 20px;"></div>
    <div class="responsive-table">
      <table id="dataTable" class="table table-bordered table-hover nowrap" style="width:100%">
        <thead class="thead-dark">
          <th>GRADO</th>
          <th>SECCIÓN</th>
          <th>ESTADO</th>
          <th>ACCIONES</th>
        </thead>
        <tbody>
          @if($secciones->count())  
            @foreach($secciones as $seccion)  
            <tr>
              <td>
                {{$seccion->grado}}
              </td>
              <td>
                {{$seccion->seccion}}
              </td>
              <td>
                <span style="color:white; padding: 10px; text-align: center; font-weight: bold; font-size: 14px; border-radius:10px ; {{$seccion->estado=='Disponible' ? 'background-color:#00a65a ' : 'background-color:#dd4b39'}}">
                  {{Str::upper($seccion->estado)}}
                </span>
              </td>
              <td>
                <div style="display: flex;">
                  <a style="margin: 5px;" class="btn btn-outline-primary seccion_ver" href="#" id="{{$seccion->idseccion}}"><i class="fa fa fa-eye" aria-hidden="true"></i></a>
                  @if($seccion->idestado==2)
                    @if($seccion->estadogrado==2)
                      <a style="margin: 5px;" class="btn btn-outline-secondary seccion_editar disabled" href="#" id="{{$seccion->idseccion}}" seccion="{{Str::upper($seccion->seccion)}}" grado="{{Str::upper($seccion->grado)}}"><i class="far fa-arrow-alt-circle-up" aria-hidden="true"></i></a>
                      {{-- {{$grado->idestado==1 ? 'disabled' : ''}}--}}
                    @else
                      <a style="margin: 5px;" class="btn btn-outline-success seccion_editar" href="#" id="{{$seccion->idseccion}}" seccion="{{Str::upper($seccion->seccion)}}" grado="{{Str::upper($seccion->grado)}}"><i class="far fa-arrow-alt-circle-up" aria-hidden="true"></i></a>
                    @endif
                  @endif
                  @if($seccion->idestado==1)
                    <a style="margin: 5px;" class="btn btn-outline-danger seccion_eliminar" href="#" id="{{$seccion->idseccion}}" seccion="{{Str::upper($seccion->seccion)}}"  grado="{{Str::upper($seccion->grado)}}"><i class="far fa-arrow-alt-circle-down" aria-hidden="true"></i></a>  
                  @endif
                </div>
              </td>
            </tr>
            @endforeach 
          @else
            <tr>
              <td colspan="5">No hay registros disponibles !!</td>
            </tr>
          @endif
        </tbody>
      </table>
    </div>
  </div>
</div>
@include('seccion.create')
@include('seccion.show')
@include('seccion.confirm')

<script type="text/javascript">
  $('body').on('click','.seccion_crear',function(){
    
    $.ajax({
      type : 'GET',
      url : "{{route('seccion.create')}}",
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

          $('body').on('change','#idgrado',function()
          {
            $('#seccion').val(String.fromCharCode(65));
            var c = document.getElementById("idgrado");
            var s = c.options[c.selectedIndex].value;

            for (let i = 0; i < data[2].length; i++)
            {
              if(s==data[2][i].idgrado)
              {
                console.log(data[2][i].cantidadSeccion);
                $('#seccion').val(String.fromCharCode(65+parseInt(data[2][i].cantidadSeccion)));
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
    $('#seccion').val("");
    $('#idgrado').empty();
    $('#seccion_crear').modal('show');
  });

  $('#crearseccion').click(function(){
    var valgrado= $('#idgrado').val();

    $('#lblgrado').empty();

    if(valgrado==null)
    {
      setTimeout(function(){
        $('#lblgrado').html("<span style='color:red; font-size:12px; font-weight:normal;'>Seleccione una opción para el campo GRADO</span>");
      },1000);
      $('#idgrado').focus();
    }
    else
    {
      $.ajax({
        type : 'POST',
        url : "{{route('seccion.store')}}",
        data :
        {
          '_token': $('input[name=_token').val(),
          'idgrado': $('#idgrado').val(),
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
    }
  });

  $('body').on('click','.seccion_ver',function(){

    var idGradoActual = $(this).attr('id');

      $.ajax({
      type : 'GET',
      url : "{{route('seccion.index')}}"+'/'+idGradoActual,
      success : function(data)
      {
        $('#sgrado').val(data[1][0].grado);
        $('#sseccion').val(data[0].seccion);
        $('#sestado').val(data[2][0].estado);
        $('#seccion_ver').modal('show');
      },
    });
  });

  $('body').on('click','.seccion_editar',function(){

    var nameSeccionActual = $(this).attr('seccion');
    var nameGradoActual = $(this).attr('grado');

    $('.confirm_text').text('CONFIRME QUE DESEA ACTUALIZAR EL ESTADO DE LA SECCIÓN "'+nameSeccionActual+'" DE "'+nameGradoActual+'" CAMBIÁNDOLO A ');
    $('.change').text('DISPONIBLE');
    $('.change').css('background-color','#00a65a');
    $('#seccion_confirmar').modal('show');

    var idGradoActual = $(this).attr('id');

    $('body').on('click','.actualizar_si',function(){

      $.ajax({
        type : 'PUT',
        url : "{{route('seccion.index')}}"+'/'+idGradoActual,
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

      $('#seccion_confirmar').modal('hide');
    });
  });

  $('body').on('click','.seccion_eliminar',function(){
    
    
    var nameSeccionActual = $(this).attr('seccion');
    var nameGradoActual = $(this).attr('grado');

    $('.confirm_text').text('CONFIRME QUE DESEA AZTUALIZAR EL ESTADO DE LA SECCIÓN "'+nameSeccionActual+'" DE "'+nameGradoActual+'" CAMBIÁNDOLO A ');
    $('.change').text('NO DISPONIBLE');
    $('.change').css('background-color','#dd4b39');
    $('#seccion_confirmar').modal('show');

    var idGradoActual = $(this).attr('id');
    
    $('body').on('click','.actualizar_si',function(){

      $.ajax({
        type : 'PUT',
        url : "{{route('seccion.index')}}"+'/'+idGradoActual,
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

      $('#seccion_confirmar').modal('hide');
    });
  });
</script>
<script>
  $(function (){
    $('#dataTable').DataTable({
      "paging": true,
      "lengthChange": true,
      "searching": true,
      "ordering": false,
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
        "searchPlaceholder": "Buscar seccion",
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