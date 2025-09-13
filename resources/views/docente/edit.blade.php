<div id="docente_editar" class="modal fade" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">EDITAR DOCENTE</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">

          <form class="form-horizontal" role="form">
            
            <div class="row">
                <div class="col-sm-6">
                    <div class="form-group">
                        <label for="nombres">NOMBRES</label>
                        <input type="text" class="form-control" id="enombres" name="enombres" required> 
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group">
                        <label for="nombres">APELLIDOS</label>
                        <input type="text" class="form-control" id="eapellidos" name="eapellidos" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-16">
                    <div class="form-group">
                        <label for="nombres">DIRECCION</label>
                        <input type="text" class="form-control" id="edireccion" name="edireccion" required>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group">
                        <label for="nombres">ESTADO CIVIL</label>
                        <select class="custom-select" name="eestadocivil" id="eestadocivil" required></select> 
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-6">
                    <div class="form-group">
                        <label for="dni">DNI</label>
                        <input type="text" class="form-control" id="edni"  name="edni" required> 
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group">
                        <label for="telefono">TELEFONO</label>
                        <input type="text" class="form-control" id="etelefono" name="etelefono" required>
                    </div>
                </div>
            </div>
            <div class="col">
                <label for="nombres">SEGURO DE SALUD</label>
                <input type="text" class="form-control" id="esegurosocial"  name="esegurosocial" required>
                <br> 
                <label for="nombres">FECHA DE INGRESO</label>
                <input type="text" class="form-control" id="efechaingreso" name="efechaingreso" required>
            </div>
            <br>

            <div class="row">
                <div class="col-sm-12">
                    <button class="btn btn-warning" type="submit" id="actualizardocente" name="actualizardocente">GUARDAR</button>
                </div>
              </div>
            
          </form>
        </div>
      </div>
    </div>
</div>