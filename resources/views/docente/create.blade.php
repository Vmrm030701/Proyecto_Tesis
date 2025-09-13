<div id="docente_crear" class="modal fade" role="dialog">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">CREAR DOCENTE</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <form id="frmcreardocente" class="form-horizontal" role="form">
          <div class="row">
            <div class="col-sm-6"> 
              <label for="nombres">NOMBRES</label>
              <input type="text" class="form-control" id="nombres" name="nombres"> 
              <label id="lblnombres"></label>
            </div>
            <div class="col-sm-6">
              <label for="nombres">APELLIDOS</label>
              <input type="text" class="form-control" id="apellidos" name="apellidos">
              <label id="lblapellidos"></label>
            </div>
          </div>
          <div class="row">
            <div class="col-sm-12">
              <label for="nombres">DIRECCION</label>
              <input type="text" class="form-control" id="direccion" name="direccion">
              <label id="lbldireccion"></label>
            </div>    
          </div>
          <div class="row">
            <div class="col-sm-12">
                
                  <label for="nombres">ESTADO CIVIL</label>
                  <select class="custom-select" name="idestadocivil" id="idestadocivil" required></select>
                <label id="lblestadocivil"></label>
            </div>
          </div>
          <div class="row">
              <div class="col-sm-6">
                <label for="dni">DNI</label>
                <input type="number" class="form-control" id="dni" name="dni">
                <label id="lbldni"></label>
              </div>
              <div class="col-sm-6">
                <label for="telefono">TELEFONO</label>
                <input type="number" class="form-control" id="telefono" name="telefono">
                <label id="lbltelefono"></label>
              </div>
          </div>
          <div class="row">
            <div class="col-sm-12">
              <label for="nombres">SEGURO DE SALUD</label>
              <input type="text" class="form-control" id="segurosocial" name="segurosocial">
              <label id="lblsegurosocial"></label>
            </div>
          </div>
          <div class="row">
            <div class="col-sm-12">
    
                <label for="nombres">FECHA DE INGRESO</label>
                <input type="date" class="form-control" id="fechaingreso" name="fechaingreso" value="@php echo date('Y-m-d'); @endphp" required>
            
            </div>
          </div>
          <br>
          <div class="row">
            <div class="col-sm-12">
              
                <button class="btn btn-warning" type="button" id="creardocente">GUARDAR</button>
            
            </div>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>