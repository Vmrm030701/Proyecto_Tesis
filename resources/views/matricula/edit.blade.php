<div id="matricula_editar" class="modal fade" role="dialog">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">EDITAR MATRICULA</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <form class="form-horizontal" role="form">
          <div class="form-group">
              <label for="">N° DE MATRICULA</label>
              <input type="text" class="form-control" id="eidmatricula" name="eidmatricula" required>
          </div>
          <div class="form-group">
              <label for="">ALUMNO</label>
              <select class="form-control" id="eidalumno" name="eidalumno"    required></select>
                     </div>
          <div class="form-group">
              <label for="">GRADO</label>
              <select class="form-control" id="eidgrado" name="eidgrado"  required ></select>
             
          </div>
          <div class="form-group">
              <label for="">SECCIÓN</label>
              <select class="form-control" id="eidseccion" name="eidseccion"    required></select>
              
          </div>
          <div class="form-group">
              <label for="">FECHA</label>
              
              <input type="date" class="form-control" id="eañoescolar" name="eañoescolar"    required>
          </div>
          <button class="btn btn-warning" type="submit" id="actualizarmatricula" >GUARDAR</button>
        </form>
      </div>
    </div>
  </div>
</div>