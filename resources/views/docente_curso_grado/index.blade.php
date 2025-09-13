@extends('dashboard')
@section('section')
<div class="row">
  <div class="col-12">
    <h3 class="crud-title">ASIGNAR DOCENTES Y CURSOS A GRADOS</h3>
    <div class="row">
      <div class="col">
        <a class="btn btn-info docente_curso_grado_create" href="#">NUEVA ASIGNACIÓN&nbsp<i class="fas fa-plus-circle"></i></a>
        <a class="btn btn-info descargar_pdf" href="{{route('descargarPdfAsignacionDocentesCursosGrado')}}">DESCARGAR PDF &nbsp<i class="far fa-file-pdf"></i></a>
      </div>
    </div>
    <div style="height: 20px;"></div>
    <div class="responsive-table">
      <table id="dataTable" class="table table-bordered table-hover nowrap" style="width:100%">
        <thead class="thead-dark">
          <th>GRADO</th>
          <th>CURSO</th>
          <th>DOCENTE</th>
          <th>ESTADO</th>
          <th>ACCIONES</th>
        </thead>
        <tbody>
          @if($docentescursosgrados->count())  
            @foreach($docentescursosgrados as $item)
              <tr>
                <td>
                  {{$item->grado}}
                </td>
                <td>
                  {{$item->curso}}
                </td>
                <td>
                  {{$item->docente}}
                </td>
                <td>
                  <span style="color:white; padding: 10px; text-align: center; font-weight: bold; font-size: 14px; border-radius:10px ; {{$item->estado=='Disponible' ? 'background-color:#00a65a ' : 'background-color:#dd4b39'}}">
                    {{Str::upper($item->estado)}}
                  </span>
                </td>
                <td>
                  <div style="display: flex;">
                    <button style="margin: 5px;" class="btn btn-outline-primary docente_curso_grado_ver" id="{{$item->iddocentecursogrado}}"><i class="fa fa fa-eye" aria-hidden="true"></i></button>
                    @if($item->idestado==2)
                      @if($item->idestadogrado==2 || $item->idestadocurso==2 || $item->idestadodocente==2)
                        <button style="margin: 5px;" class="btn btn-outline-secondary docente_curso_grado_disponible disabled" id="{{$item->iddocentecursogrado}}" curso="{{Str::upper($item->curso)}}" grado="{{Str::upper($item->grado)}}" docente="{{Str::upper($item->docente)}}"><i class="far fa-arrow-alt-circle-up" aria-hidden="true"></i></button>
                      @else
                      <button style="margin: 5px;" class="btn btn-outline-success docente_curso_grado_disponible" id="{{$item->iddocentecursogrado}}" curso="{{Str::upper($item->curso)}}" grado="{{Str::upper($item->grado)}}" docente="{{Str::upper($item->docente)}}"><i class="far fa-arrow-alt-circle-up" aria-hidden="true"></i></button>
                      @endif
                    @endif
                    @if($item->idestado==1)
                      <button style="margin: 5px;" class="btn btn-outline-danger docente_curso_grado_nodisponible" id="{{$item->iddocentecursogrado}}" curso="{{Str::upper($item->curso)}}" grado="{{Str::upper($item->grado)}}" docente="{{Str::upper($item->docente)}}"><i class="far fa-arrow-alt-circle-down" aria-hidden="true"></i></button>  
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
@include('docente_curso_grado.create')
@include('docente_curso_grado.show')
@include('docente_curso_grado.confirm')

<script>

  $('body').on('click','.docente_curso_grado_ver',function(){

    var idCursoGradoActual = $(this).attr('id');

    $.ajax({
      type : 'GET',
      url : "{{route('docente_curso_grado.index')}}"+'/'+idCursoGradoActual,
      success : function(data)
      {        
        $('#sgrado').val(data[1][0].grado);
        $('#scurso').val(data[2][0].curso);
        $('#sdocente').val(data[3][0].docente);
        $('#sestado').val(data[4][0].estado);      
        $('#docente_curso_grado').modal('show');
      },
    });
  });



  $('body').on('click','.docente_curso_grado_create',function(){
    
    $('#idcurso').attr("disabled","");
    $.ajax({
      type : 'GET',
      url : "{{route('docente_curso_grado.create')}}",
      success : function(data)
      {						
        if(data)
        {
          $('#iddocente').append("<option value disabled selected> </option>");
          for (let i = 0; i < data[0].length; i++) 
          {
              $('#iddocente').append("<option value="+data[0][i].iddocente+" class="+data[0][i].iddocente+">"+data[0][i].docente+"</option>");
              var v = data[0][i].idestado==2;
              if(v==true)
              {
              $('.'+data[0][i].iddocente).attr("disabled","");
              }
          }

          if($('#iddocente').val()!=0)
          {
              $('#idgrado').empty();
              $('#idgrado').removeAttr("disabled");
              $('#idgrado').append("<option value disabled selected> </option>");
              for (let i = 0; i < data[1].length; i++) 
              {
                  $('#idgrado').append("<option value="+data[1][i].idgrado+" class="+'grado'+data[1][i].idgrado+">"+data[1][i].grado+"</option>");
                  var v = data[1][i].idestado==2;
                  if(v==true)
                  {
                      $('.grado'+data[1][i].idgrado).attr("disabled","");
                  }
              }
          }
            
          $('body').on('change','#idgrado',function(){
            if($('#idgrado').val()!=0)
            {
                $('#idcurso').empty();
                $('#idcurso').removeAttr("disabled");
                $('#idcurso').append("<option value disabled selected> </option>");
                var c = document.getElementById("idgrado");
                var s = c.options[c.selectedIndex].value;
                for (let i = 0; i < data[2].length; i++) 
                {
                    $('#idcurso').append("<option value="+data[2][i].idcurso+" class="+'curso'+data[2][i].idcurso+">"+data[2][i].curso+"</option>");
                    var v = data[2][i].idestado==2;
                    if(v==true)
                    {
                      $('.curso'+data[2][i].idcurso).attr("disabled","");
                    }
                    for (let j = 0; j < data[3].length; j++) 
                    {
                      if(data[2][i].idcurso==data[3][j].idcurso&&s==data[3][j].idgrado)
                      {
                        $('.curso'+data[2][i].idcurso).attr("disabled","");
                      }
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
    $('#iddocente').empty();
    $('#idgrado').empty();
    $('#idcurso').empty();
    $('#docente_curso_create').modal('show');
  });

  $('#asignardocentecurso').click(function(){
    
    $.ajax({
      type : 'POST',
      url : "{{route('docente_curso_grado.store')}}",
      data :
      {
        '_token': $('input[name=_token').val(),
        'iddocente': $('#iddocente').val(),
        'idgrado': $('#idgrado').val(),
        'idcurso': $('#idcurso').val(),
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

  $('body').on('click','.docente_curso_grado_disponible',function(){

    var cursoCursoGradoActual = $(this).attr('curso');
    var docenteDocenteGradoActual = $(this).attr('docente');
    var gradoCursoGradoActual = $(this).attr('grado');
    
    $('.confirm_text').text('CONFIRME QUE DESEA ACTUALIZAR EL ESTADO DE LA RELACIÓN ENTRE EL CURSO "'+cursoCursoGradoActual+'", EL DOCENTE "'+docenteDocenteGradoActual+'" Y EL GRADO "'+gradoCursoGradoActual+'" CAMBIÁNDOLA A ');
    $('.change').text('DISPONIBLE');
    $('.change').css('background-color','#00a65a');

    $('#docente_cruso_grado_confirmar').modal('show');

    var idActual = $(this).attr('id');

    $('body').on('click','.actualizar_si',function(){

      $.ajax({
        type : 'PUT',
        url : "{{route('docente_curso_grado.index')}}"+'/'+idActual,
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

      $('#docente_curso_grado_confirmar').modal('hide');
    });
  });

  $('body').on('click','.docente_curso_grado_nodisponible',function(){

    var cursoCursoGradoActual = $(this).attr('curso');
    var docenteDocenteGradoActual = $(this).attr('docente');
    var gradoCursoGradoActual = $(this).attr('grado');
    
    $('.confirm_text').text('CONFIRME QUE DESEA ACTUALIZAR EL ESTADO DE LA RELACIÓN ENTRE EL CURSO "'+cursoCursoGradoActual+'", EL DOCENTE "'+docenteDocenteGradoActual+'" Y EL GRADO "'+gradoCursoGradoActual+'" CAMBIÁNDOLA A ');
    $('.change').text('NO DISPONIBLE');
    $('.change').css('background-color','#dd4b39');

    $('#docente_cruso_grado_confirmar').modal('show');

    var idActual = $(this).attr('id');

    $('body').on('click','.actualizar_si',function(){

      $.ajax({
        type : 'PUT',
        url : "{{route('docente_curso_grado.index')}}"+'/'+idActual,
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

      $('#docente_curso_grado_confirmar').modal('hide');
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