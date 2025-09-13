<div id="matricula_create" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">CREAR MATRÍCULA</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
            <form class="form-horizontal" role="form">
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label for="">AÑO ESCOLAR</label>
                            <input type="text" class="form-control" id="añoescolar" name="añoescolar" required>
                        </div>
                        <div class="form-group">
                            <label for="">FECHA DE MATRÍCULA</label>
                            <input type="date" class="form-control" id="fechamatricula" name="fechamatricula" value="@php echo date('Y-m-d'); @endphp" required>
                        </div>
                        <div class="form-group">
                            <label for="">ESCALA</label>
                            <input type="text" class="form-control" id="escala" name="escala" required>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group col">
                            <label for="">ALUMNO</label>
                            <select class="custom-select" name="idalumno" id="idalumno" required disabled>
                            </select>
                        </div>
                        <div class="form-group col">
                            <label for="">GRADO</label>
                            <select class="custom-select" name="idgrado" id="idgrado" required>
                            </select>
                        </div>
                        <div class="form-group col">
                            <label for="">SECCIÓN</label>
                            <select class="custom-select" name="idseccion" id="idseccion" required disabled>
                            </select>
                        </div>
                    </div>
                </div>
            <button class="btn btn-warning" type="submit" id="crearmatricula" name="crearmatricula">GUARDAR</button>
          </form>
        </div>
      </div>
    </div>
</div>