@extends('dashboard')
@section('section')
<div class="row">
  <div class="col-12">
    <h3 class="crud-title">DOCENTES</h3>
    <div class="row">
      <div class="col">
        <a class="btn btn-info docente_crear" href="#">NUEVO DOCENTE&nbsp<i class="fas fa-plus-circle"></i></a>
        <a class="btn btn-info descargar_pdf" href="{{route('descargarPdfDocentes')}}">DESCARGAR PDF &nbsp<i class="far fa-file-pdf"></i></a>
      </div>
    </div>
    <div style="height: 20px;"></div>
    <div class="responsive-table">
      <table id="dataTable" class="table table-bordered table-hover nowrap" style="width:100%">
        <thead class="thead-dark">
          <th>APELLIDOS</th>
          <th>NOMBRES</th>
          <th>DNI</th>
          <th>ESTADO</th>
          <th>ACCIONES</th>
        </thead>
        <tbody>
          @if($docentes->count())
            @foreach($docentes as $docente)  
              <tr>
                <td>{{$docente->apellidos}}</td>
                <td>{{$docente->nombres}}</td>
                <td>{{$docente->dni}}</td>
                <td>
                  <span style="color:white; padding: 10px; text-align: center; font-weight: bold; font-size: 14px; border-radius:10px ; {{$docente->estado_docente=='Disponible' ? 'background-color:#00a65a ' : 'background-color:#dd4b39'}}">
                    {{Str::upper($docente->estado_docente)}}
                  </span>
                </td>
                <td>
                  <div style="display: flex;">
                    <button style="margin: 5px;" class="btn btn-outline-primary docente_ver" id="{{$docente->iddocente}}">
                      <i class="fa fa fa-eye" aria-hidden="true"></i>
                    </button>
                    <button style="margin: 5px;" class="btn btn-outline-info docente_editar" id="{{$docente->iddocente}}">
                      <i class="fas fa-edit" aria-hidden="true"></i>
                    </button>
                    @if($docente->idestado == 2)
                      <button style="margin: 5px;" class="btn btn-outline-success docente_disponible" id="{{$docente->iddocente}}" name="{{Str::upper($docente->apellidos.' '.$docente->nombres)}}"><i class="far fa-arrow-alt-circle-up" aria-hidden="true"></i></button>
                      {{-- {{$grado->idestado==1 ? 'disabled' : ''}}--}}
                    @endif  
                    @if($docente->idestado == 1)
                      <button style="margin: 5px;" class="btn btn-outline-danger docente_nodisponible" id="{{$docente->iddocente}}" name="{{Str::upper($docente->apellidos.' '.$docente->nombres)}}"><i class="far fa-arrow-alt-circle-down" aria-hidden="true"></i></button>  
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
@include('docente.show')
@include('docente.create')
@include('docente.edit')
@include('docente.confirm')

<script type="text/javascript">
  $('body').on('click','.docente_ver',function(){

    var idDocenteActual = $(this).attr('id');

      $.ajax({
      type : 'GET',
      url : "{{route('docente.index')}}"+'/'+idDocenteActual,
      success : function(data)
      {
        $('#docente_nombres').val(data[0].nombres);
        $('#docente_apellidos').val(data[0].apellidos);
        $('#docente_dni').val(data[0].dni);
        $('#docente_direccion').val(data[0].direccion);
        $('#docente_telefono').val(data[0].telefono);
        $('#docente_segurosocial').val(data[0].segurosocial);
        $('#docente_fechaingreso').val(data[0].fechaingreso);
        $('#docente_estadocivil').val(data[1][0].estadocivil);
        $('#docente_ver').modal('show');
      },
    });
  });

  $('body').on('click','.docente_crear',function(){

    $.ajax({
      type : 'GET',
      url : "{{route('docente.create')}}",
      success : function(data)
      {						
        if(data)
        {
          $('#idestadocivil').append("<option value disabled selected> </option>");
            for (let i = 0; i < data[1].length; i++) 
            {
                $('#idestadocivil').append("<option value="+data[1][i].idestadocivil+" class="+data[1][i].idestadocivil+">"+data[1][i].estadocivil+"</option>");
            }	

        }
        else
        {
          alert('No se pudo insertar en la base de datos');
        }
      },
    });

    $('#idcurso').empty();
    $('#idestadocivil').empty();
    $('#docente_crear').modal('show');
  });

  $('#creardocente').click(function(){
    var valnombres=$('#nombres').val();
    var valapellidos= $('#apellidos').val();
    var valdni= $('#dni').val();
    var valestadocivil= $('#idestadocivil').val();
    var valdireccion= $('#direccion').val();
    var valtelefono= $('#telefono').val();
    var valsegurosocial= $('#segurosocial').val();
    
    $('#lblnombres').empty();
    $('#lblapellidos').empty();
    $('#lbldireccion').empty();
    $('#lblestadocivil').empty()
    $('#lbldni').empty();
    $('#lbltelefono').empty();
    $('#lblsegurosocial').empty();
    
    if(valnombres=='')
    {
      setTimeout(function(){
        $('#lblnombres').html("<span style='color:red; font-size:12px; font-weight:normal;'>Complete el campo NOMBRES</span>");
      },1000);
      $('#nombres').focus();
    }
    else if(valapellidos=='')
    {
      setTimeout(function(){
        $('#lblapellidos').html("<span style='color:red; font-size:12px; font-weight:normal;'>Complete el campo APELLIDOS</span>");
      },1000);
      $('#apellidos').focus();
    }
    else if(valdireccion=='')
    {
      setTimeout(function(){
        $('#lbldireccion').html("<span style='color:red; font-size:12px; font-weight:normal;'>Complete el campo DIRECCIÓN</span>");
      },1000);
      $('#direccion').focus();
    }
    else if(valestadocivil==null)
    {
      setTimeout(function(){
        $('#lblestadocivil').html("<span style='color:red; font-size:12px; font-weight:normal;'>Seleccione una opción para el campo ESTADO CIVIL</span>");
      },1000);
      $('#idestadocivil').focus();
    }
    else if(valdni=='')
    {
      setTimeout(function(){
        $('#lbldni').html("<span style='color:red; font-size:12px; font-weight:normal;'>Complete el campo DNI</span>");
      },1000);
      $('#dni').focus();
    }
    else if(valdni<9999999||valdni>100000000)
    {
      setTimeout(function(){
        $('#lbldni').html("<span style='color:red; font-size:12px; font-weight:normal;'>Ingrese un número de DNI válido</span>");
      },1000);
      $('#dni').focus();
    }
    else if(valtelefono=='')
    {
      setTimeout(function(){
        $('#lbltelefono').html("<span style='color:red; font-size:12px; font-weight:normal;'>Complete el campo TELÉFONO</span>");
      },1000);
      $('#telefono').focus();
    }
    else if(valtelefono<99999||valdni>1000000000)
    {
      setTimeout(function(){
        $('#lbltelefono').html("<span style='color:red; font-size:12px; font-weight:normal;'>Ingrese un número de TELÉFONO válido</span>");
      },1000);
      $('#telefono').focus();
    }
    else if(valsegurosocial=='')
    {
      setTimeout(function(){
        $('#lblsegurosocial').html("<span style='color:red; font-size:12px; font-weight:normal;'>Complete el campo SEGURO DE SALUD</span>");
      },1000);
      $('#segurosocial').focus();
    }
    else
    {
      $.ajax({
        type : 'POST',
        url : "{{route('docente.store')}}",
        data : 
        {
          '_token': $('input[name=_token').val(),

          'nombres': $('#nombres').val(),
          'apellidos': $('#apellidos').val(),
          'dni': $('#dni').val(),
          'direccion': $('#direccion').val(),
          'telefono': $('#telefono').val(),
          'segurosocial': $('#segurosocial').val(),
          'fechaingreso': $('#fechaingreso').val(),
          'idestadocivil': $('#idestadocivil').val(),
          'idestado':1,
        },
        success : function(data)
        {
    
          if(data){location.reload();}
          else{alert('No se pudo insertar en la base de datos');}
        },
      });
    }
  });

  $('body').on('click','.docente_editar',function(){

    var idDocenteActual = $(this).attr('id');

    $('#enombres').text("");
    $('#eapellidos').text("");
    $('#edni').text("");
    $('#edireccion').text("");
    $('#etelefono').text("");
    $('#esegurosocial').text("");
    $('#efechaingreso').text("");
    $('#eestadocivil').text("");
    $('#eestado').text("");

    $.ajax({
      
      type : 'GET',
      url : "{{route('docente.index')}}"+'/'+idDocenteActual+'/edit',
      success : function(data)
      {

      
        
        $('#enombres').val(data[0].nombres);
        $('#eapellidos').val(data[0].apellidos);
        $('#edni').val(data[0].dni);
        $('#edireccion').val(data[0].direccion);
        $('#etelefono').val(data[0].telefono);
        $('#esegurosocial').val(data[0].segurosocial);
        $('#efechaingreso').val(data[0].fechaingreso);

        for (let i = 0; i < data[1].length; i++) 
          {
              $('#eestadocivil').append("<option value="+data[1][i].idestadocivil+" class="+'estadocivil'+data[1][i].idestadocivil+">"+data[1][i].estadocivil+"</option>");
              var v =data[0].idestadocivil==data[1][i].idestadocivil;
              if(v==true)
              {
                  $('.estadocivil'+data[1][i].idestadocivil).attr("selected","");
              }
              
          }

          $('#docente_editar').modal('show');
      },
    });

    $('#actualizardocente').click(function(){

      $.ajax({
        type : 'PUT',
        url : "{{route('docente.index')}}"+'/'+idDocenteActual,
        data : 
        {
            '_token': $('input[name=_token').val(),
            'nombres': $('#enombres').val(),
            'apellidos': $('#eapellidos').val(),
            'dni': $('#edni').val(),
            'direccion': $('#edireccion').val(),
            'telefono': $('#etelefono').val(),
            'segurosocial': $('#esegurosocial').val(),
            'fechaingreso': $('#efechaingreso').val(),
            'idestadocivil': $('#eestadocivil').val(),
        },
        success : function(data)
        {
            if(data){location.reload();}
            else{alert('No se pudo actualizar en la base de datos');}
        },
      });
    });
  });

  $('body').on('click','.docente_disponible',function(){

    var nameDocenteActual = $(this).attr('name');

    $('.confirm_text').text('CONFIRME QUE DESEA ACTUALIZAR EL ESTADO DEL DOCENTE "'+nameDocenteActual+'" CAMBIÁNDOLO A ');
    $('.change').text('DISPONIBLE');
    $('.change').css('background-color','#00a65a');

    $('#docente_confirmar').modal('show');

    var idDocenteActual = $(this).attr('id');

    $('body').on('click','.actualizar_si',function(){

      $.ajax({
        type : 'PUT',
        url : "{{route('docente.index')}}"+'/'+idDocenteActual,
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

      $('#docente_confirmar').modal('hide');
    });
  });

  $('body').on('click','.docente_nodisponible',function(){

    var nameDocenteActual = $(this).attr('name');

    $('.confirm_text').text('CONFIRME QUE DESEA ACTUALIZAR EL ESTADO DEL DOCENTE "'+nameDocenteActual+'" CAMBIÁNDOLO A ');
    $('.change').text('NO DISPONIBLE');
    $('.change').css('background-color','#dd4b39');
    $('#docente_confirmar').modal('show');

    var idDocenteActual = $(this).attr('id');

    $('body').on('click','.actualizar_si',function(){

      $.ajax({
        type : 'PUT',
        url : "{{route('docente.index')}}"+'/'+idDocenteActual,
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

      $('#docente_confirmar').modal('hide');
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
        "searchPlaceholder": "Buscar docente",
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
