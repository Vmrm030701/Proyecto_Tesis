@extends('dashboard')
@section('section')
<div class="row">
  <div class="col-12">
    <h3 class="crud-title">CAPACIDADES</h3>
    <div class="row">
      <div class="col">
        <a class="btn btn-info capacidad_crear" href="#">NUEVA CAPACIDAD &nbsp<i class="fas fa-plus-circle"></i></a>
        <a class="btn btn-info descargar_pdf" href="{{route('descargarPdfCapacidades')}}">DESCARGAR PDF &nbsp<i class="far fa-file-pdf"></i></a>
      </div>
    </div>
    <div style="height: 20px;"></div>
    <div class="responsive-table">
      <table id="dataTable" class="table table-bordered table-hover nowrap" style="width:100%">
        <thead class="thead-dark">
          <th>DESCIPCION</th>
          <th>ABREVIATURA</th>
          <th>ESTADO</th>
          <th>ACCIONES</th>
        </thead>
        <tbody>
          @if($capacidades->count())  
            @foreach($capacidades as $capacidad)  
            <tr>
             
              <td>
                {{$capacidad->capacidad}}
              </td>
              <td>
                {{$capacidad->abreviatura}}
              </td>
              <td>
                <span style="color:white; padding: 10px; text-align: center; font-weight: bold; font-size: 14px; border-radius:10px ; {{$capacidad->estado=='Disponible' ? 'background-color:#00a65a ' : 'background-color:#dd4b39'}}">
                  {{Str::upper($capacidad->estado)}}
                </span>
              </td>
              <td>
                <div style="display: flex;">
                  <button style="margin: 5px;" class="btn btn-outline-primary capacidad_ver" id="{{$capacidad->idcapacidad}}"><i class="fa fa fa-eye" aria-hidden="true"></i></button>
                  <button style="margin: 5px;" class="btn btn-outline-info capacidad_editar" id="{{$capacidad->idcapacidad}}"><i class="fas fa-edit" aria-hidden="true"></i></button>
                  @if($capacidad->idestado==2)
                  <button style="margin: 5px;" class="btn btn-outline-success capacidad_disponible " id="{{$capacidad->idcapacidad}}" name="{{Str::upper($capacidad->capacidad)}}"><i class="far fa-arrow-alt-circle-up" aria-hidden="true"></i></button>
                  {{-- {{$grado->idestado==1 ? 'disabled' : ''}}--}}
                @endif
                @if($capacidad->idestado==1)
                  <button style="margin: 5px;" class="btn btn-outline-danger  capacidad_nodisponible " id="{{$capacidad->idcapacidad}}" name="{{Str::upper($capacidad->capacidad)}}"><i class="far fa-arrow-alt-circle-down" aria-hidden="true"></i></button>  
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
@include('capacidad.show')
@include('capacidad.create')
@include('capacidad.edit')
@include('capacidad.confirm')

<script type="text/javascript">

  $('body').on('click','.capacidad_ver',function(){

    var idCapacidadActual = $(this).attr('id');

      $.ajax({
      type : 'GET',
      url : "{{route('capacidad.index')}}"+'/'+idCapacidadActual,
      success : function(data)
      {
        $('#scapacidad').val(data[0].capacidad);
        $('#sabreviatura').val(data[0].abreviatura);
        $('#sestado').val(data[1][0].estado);
        $('#capacidad_ver').modal('show');
        
      },
    });
  });

  $('body').on('click','.capacidad_crear',function(){
      
      $('#capacidad_crear').modal('show');
  });

  $('#crearcapacidad').click(function(){
    var valcapacidad=$('#capacidad').val();
    var valabreviatura= $('#abreviatura').val();

    $('#lblcapacidad').empty();
    $('#lblabreviatura').empty();

    if(valcapacidad=='')
    {
      setTimeout(function(){
        $('#lblcapacidad').html("<span style='color:red; font-size:12px; font-weight:normal;'>Complete el campo CAPACIDAD</span>");
      },1000);
      $('#capacidad').focus();
    }
    else if(valabreviatura=='')
    {
      setTimeout(function(){
        $('#lblabreviatura').html("<span style='color:red; font-size:12px; font-weight:normal;'>Complete el campo ABREVIATURA</span>");
      },1000);
      $('#abreviatura').focus();
    }
    else
    {
      $.ajax({
        type : 'POST',
        url : "{{route('capacidad.store')}}",
        data : 
        {   
          '_token': $('input[name=_token').val(),
          'capacidad': $('#capacidad').val(),
          'abreviatura': $('#abreviatura').val(),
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

  $('body').on('click','.capacidad_editar',function(){
    var idCapacidadActual = $(this).attr('id');

    $('#ecapacidad').text("");
    $('#eabreviatura').text("");

    $.ajax({
        type : 'GET',
        url : "{{route('capacidad.index')}}"+'/'+idCapacidadActual+'/edit',
        success : function(data)
        {
            $('#ecapacidad').val(data.capacidad);
            $('#eabreviatura').val(data.abreviatura);
            $('#capacidad_editar').modal('show');
        },
  });

  $('#actualizarcapacidad').click(function(){

      $.ajax({
          type : 'PUT',/* hace la actualizacion */
          url : "{{route('capacidad.index')}}"+'/'+idCapacidadActual,
          data : 
          {
              '_token': $('input[name=_token').val(),
              'capacidad': $('#ecapacidad').val(),
              'abreviatura': $('#eabreviatura').val(),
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

  $('body').on('click','.capacidad_disponible',function(){

    var nameCapacidadActual = $(this).attr('name');

    $('.confirm_text').text('CONFIRME QUE DESEA ACTUALIZAR EL ESTADO DE LA CAPACIDAD "'+nameCapacidadActual+'" CAMBIÁNDOLO A ');
    $('.change').text('DISPONIBLE');
    $('.change').css('background-color','#00a65a');

    $('#capacidad_confirmar').modal('show');

    var idCapacidadActual = $(this).attr('id');

    $('body').on('click','.actualizar_si',function(){

      $.ajax({
        type : 'PUT',
        url : "{{route('capacidad.index')}}"+'/'+idCapacidadActual,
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

      $('#capacidad_confirmar').modal('hide');
    });
  });

  $('body').on('click','.capacidad_nodisponible',function(){

    var nameCapacidadActual = $(this).attr('name');

    $('.confirm_text').text('CONFIRME QUE DESEA ACTUALIZAR EL ESTADO DE LA CAPACIDAD "'+nameCapacidadActual+'" CAMBIÁNDOLO A ');
    $('.change').text('NO DISPONIBLE');
    $('.change').css('background-color','#dd4b39');
    $('#capacidad_confirmar').modal('show');

    var idCapacidadActual = $(this).attr('id');

    $('body').on('click','.actualizar_si',function(){

      $.ajax({
        type : 'PUT',
        url : "{{route('capacidad.index')}}"+'/'+idCapacidadActual,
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

      $('#capacidad_confirmar').modal('hide');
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
        "searchPlaceholder": "Buscar capacidad",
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