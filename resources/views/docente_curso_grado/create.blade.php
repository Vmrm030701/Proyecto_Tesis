<div id="docente_curso_create" class="modal fade" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">ASIGNAR DOCENTE Y CURSO</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
            <form id="formulariomultiple" class="form-horizontal" role="form">
              <div class="form-group col">
                <label for="">DOCENTE</label>
                <select class="custom-select" name="iddocente" id="iddocente" required>
                </select>
              </div>  
              <div class="form-group col">
                <label for="">GRADO</label>
                <select class='custom-select' name='idgrado' id='idgrado' required>
                </select>
              </div>
              <div class="form-group col">
                <label for="">CURSO</label>
                <select class='custom-select' name='idcurso' id='idcurso' required>
                </select>
              </div>
              <button class="btn btn-warning" type="submit" id="asignardocentecurso" name="asignardocentecurso">GUARDAR</button>
            </form>
        </div>
      </div>
    </div>
</div>