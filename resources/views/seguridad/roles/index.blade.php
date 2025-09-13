@extends('dashboard')
@section('section')


<div class="row">
    <div class="col-12">
      <h3 class="crud-title">ROLES DE USUARIO</h3>
      <div class="row">
        <div class="col">
          <a class="btn btn-info crear_rol" href="#">CREAR UN ROL &nbsp<i class="fa fa-plus-circle"></i></a>
        </div>
      </div>
      <div style="height: 20px;"></div>
      <div class="responsive-table">
        <table id="dataTable" class="table table-bordered table-hover nowrap" style="width:100%">
          <thead class="thead-dark">
            <th>ID</th>
            <th>ROL DE USUARIO</th>
            <th>OPCIONES</th>
          </thead>
          <tbody>
            @if($roles->count())  
              @foreach($roles as $rol)  
              <tr>
                <td>{{$rol->id}}</td>
                <td>{{$rol->name}}</td>
                <td>
                  <div style="display: flex;">
                    <button style="margin: 5px;" class="btn btn-outline-primary rol_editar" id="{{$rol->id}}"><i class="fa fa fa-edit" aria-hidden="true"></i></button>
             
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

@include('seguridad.roles.create')
@include('seguridad.roles.edit')

<script type="text/javascript">


$('body').on('click','.rol_editar',function(){
    var idrol = $(this).attr('id');

    $('#enombrerol').text("");
   
    $.ajax({
        type : 'GET',
        url : "{{route('rol.index')}}"+'/'+idrol+'/edit',
        success : function(data)
        {
            $('#enombrerol').val(data.name);
            $('#rol_editar').modal('show');
        },
  });

  $('#actualizar_rol').click(function(){

      $.ajax({
          type : 'PUT',/* hace la actualizacion */
          url : "{{route('rol.index')}}"+'/'+idrol,
          data : 
          {
              '_token': $('input[name=_token').val(),
              'name': $('#enombrerol').val(),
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



$('body').on('click','.crear_rol',function(){
    
    $('#rol_create').modal('show');

});

$('#crearrol').click(function(){
    
    $.ajax({
      type : 'POST',
      url : "{{route('rol.store')}}",
      data :
      {
        '_token': $('input[name=_token').val(),
        'name': $('#nuevorol').val(),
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
          "searchPlaceholder": "Buscar rol",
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
