<div id="seccion_crear" class="modal fade" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">CREAR SECCIÓN</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <form class="form-horizontal" role="form">
            <div class="form-group">
              <label for="grado">GRADO</label>
              <select class="custom-select" name="idgrado" id="idgrado">
              </select>
              <label id="lblgrado"></label>
            </div>
            <div class="form-group">
                <label for="seccion">SECCIÓN</label>
                <input type="text" class="form-control" id="seccion" name="seccion" required disabled>
            </div>
            <div class="row">
              <div class="col-sm-12">
                <button class="btn btn-warning" type="button" id="crearseccion" name="crearseccion">GUARDAR</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
</div>