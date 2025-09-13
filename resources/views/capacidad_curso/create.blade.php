<div id="capacidad_curso_create" class="modal fade" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">ASIGNAR CAPACIDAD</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
            <form id="formulariomultiple" class="form-horizontal" role="form">
              <div class="form-group col">
                <label for="">CURSO</label>
                <select class="custom-select" name="idcurso" id="idcurso" required>
                </select>
              </div>  
              <div class="form-group col">
                <label for="">CAPACIDAD</label>
                <select class='custom-select' name='idcapacidad' id='idcapacidad' required>
                </select>
              </div>
              <div class="form-group">
                <label for="">ÓRDEN</label>
                <input type="text" class="form-control" id="orden" name="orden" required readonly>
            </div>
              <button class="btn btn-warning" type="submit" id="asignarcapacidad" name="asignarcapacidad">GUARDAR</button>
            </form>
        </div>
      </div>
    </div>
</div>