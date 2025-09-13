@extends('dashboard')
@section('section')


<div class="row">
  <div class="col-12">
    <h3 class="crud-title">GRADOS</h3>
    <div class="row">
      <div class="col">
        <a class="btn btn-info descargar_pdf" href="{{route('descargarPdfGrados')}}">DESCARGAR PDF &nbsp<i class="far fa-file-pdf"></i></a>
      </div>
    </div>
    <div style="height: 20px;"></div>
    <div class="responsive-table">
      <table id="dataTable" class="table table-bordered table-hover nowrap" style="width:100%">
        <thead class="thead-dark">
          <th>NIVEL</th>
          <th>GRADO</th>
          <th>ESTADO</th>
          <th>ACCIONES</th>
        </thead>
        <tbody>
          @if($grados->count())  
            @foreach($grados as $grado)  
            <tr>
              <td>
                {{$grado->nivel}}
              </td>
              <td>
                {{$grado->grado}}
              </td>
              <td>
                <span style="color:white; padding: 10px; text-align: center; font-weight: bold; font-size: 14px; border-radius:10px ; {{$grado->estado=='Disponible' ? 'background-color:#00a65a ' : 'background-color:#dd4b39'}}">
                  {{Str::upper($grado->estado)}}
                </span>
              </td>
              <td>
                <div style="display: flex;">
                  <button style="margin: 5px;" class="btn btn-outline-primary grado_ver" id="{{$grado->idgrado}}"><i class="fa fa fa-eye" aria-hidden="true"></i></button>
                  @if($grado->idestado==2)
                    <button style="margin: 5px;" class="btn btn-outline-success grado_editar" id="{{$grado->idgrado}}" name="{{Str::upper($grado->grado)}}"><i class="far fa-arrow-alt-circle-up" aria-hidden="true"></i></button>
                    {{-- {{$grado->idestado==1 ? 'disabled' : ''}}--}}
                  @endif
                  @if($grado->idestado==1)
                    <button style="margin: 5px;" class="btn btn-outline-danger grado_eliminar" id="{{$grado->idgrado}}" name="{{Str::upper($grado->grado)}}"><i class="far fa-arrow-alt-circle-down" aria-hidden="true"></i></button>  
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



@include('grado.show')
@include('grado.edit')
@include('grado.confirm')

<script type="text/javascript">

  $('body').on('click','.grado_ver',function(){

    var idGradoActual = $(this).attr('id');

      $.ajax({
      type : 'GET',
      url : "{{route('grado.index')}}"+'/'+idGradoActual,
      success : function(data)
      {
        $('#snivel').val(data[1][0].nivel);
        $('#sgrado').val(data[0].grado);
        $('#sestado').val(data[2][0].estado);
        $('#grado_ver').modal('show');
      },
    });
  });

  $('body').on('click','.grado_editar',function(){

    var nameGradoActual = $(this).attr('name');

    $('.confirm_text').text('CONFIRME QUE DESEA ACTUALIZAR EL ESTADO DEL GRADO "'+nameGradoActual+'" CAMBIÁNDOLO A ');
    $('.change').text('DISPONIBLE');
    $('.change').css('background-color','#00a65a');

    $('#grado_confirmar').modal('show');

    var idGradoActual = $(this).attr('id');

    $('body').on('click','.actualizar_si',function(){

      $.ajax({
        type : 'PUT',
        url : "{{route('grado.index')}}"+'/'+idGradoActual,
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

      $('#grado_confirmar').modal('hide');
    });
  });

  $('body').on('click','.grado_eliminar',function(){
    
    var nameGradoActual = $(this).attr('name');

    $('.confirm_text').text('CONFIRME QUE DESEA ACTUALIZAR EL ESTADO DEL GRADO "'+nameGradoActual+'" CAMBIÁNDOLO A ');
    $('.change').text('NO DISPONIBLE');
    $('.change').css('background-color','#dd4b39');
    $('#grado_confirmar').modal('show');

    var idGradoActual = $(this).attr('id');
    
    $('body').on('click','.actualizar_si',function(){

      $.ajax({
        type : 'PUT',
        url : "{{route('grado.index')}}"+'/'+idGradoActual,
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

      $('#grado_confirmar').modal('hide');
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
        "searchPlaceholder": "Buscar grado",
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