<div id="alumno_crear" class="modal fade" role="dialog">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">CREAR ALUMNO</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <form class="form-row" role="form">
            <section class="row col-xl-6 col-12">
              <div class="row">
                <div class="subtitulo col-12 card-header bg-dark">
                  <label style="margin: 5px" for="">DATOS PERSONALES</label>
                </div>
                <div class="row" style="padding-top:15px;">
                  <div class="form-group col-lg-4 col-md-6">
                    <label for="">CODIGO EDUCANDO</label>
                    <input type="number" class="form-control" id="cCodigoEducando" name="cCodigoEducando" required>
                  </div>
                  <div class="form-group col-lg-4 col-md-6">
                    <label for="">DNI</label>
                    <input type="number" class="form-control" id="cdni" name="cdni" required>
                  </div>
                  <div class="form-group col-lg-4 col-md-6">
                    <label for="">SEXO</label>
                    <input type="text" class="form-control" id="csexo" name="csexo" value="Femenino" required>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="">APELLIDOS</label>
                    <input type="text" class="form-control" id="capellidos" name="capellidos" required>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="">NOMBRES</label>
                    <input type="text" class="form-control" id="cnombres" name="cnombres" required>
                  </div>
                  <div class="form-group col-lg-4 col-md-6">
                    <label for="">FECHA NACIMIENTO</label>
                    <input type="date" class="form-control" id="cFechaNacimiento" name="cFechaNacimiento" value="@php echo date('Y-m-d'); @endphp" required>
                  </div>
                  <div class="form-group col-lg-4 col-md-6">
                    <label for="">FECHA BAUTIZO</label>
                    <input type="date" class="form-control" id="cFechaBautizo" name="cFechaBautizo" value="@php echo date('Y-m-d'); @endphp" required>
                  </div>
                  <div class="form-group col-lg-4 col-md-6">
                    <label for="">RELIGION</label>
                    <select class="custom-select" name="idreligion" id="idreligion" required>
                    </select>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="">DIRECCION</label>
                    <input type="text" class="form-control" id="cDireccion" name="cDireccion" required>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="">COLEGIO DE PROCEDENCIA</label>
                    <input type="text" class="form-control" id="cCodigoProcedencia" name="cCodigoProcedencia"required>
                  </div>
                  <div class="form-group col-lg-4 col-md-6">
                    <label for="">TELEFONO</label>
                    <input type="number" class="form-control" id="cTelefono" name="cTelefono" required>
                  </div>
                  <div class="form-group col-lg-4 col-md-6">
                    <label for="">PAIS </label>
                    <select class="custom-select"  name="idpaisnacimiento" id="idpaisnacimiento" required>
                    </select><br>
                  </div>
                  <div class="form-group col-lg-4 col-md-6">
                    <label for="">ESTADO</label>
                    <select class="custom-select" name="idestadonacimiento" id="idestadonacimiento" disabled required>
                    </select> <br>
                  </div>
                  <div class="form-group col-lg-4 col-md-6">
                    <label for="">CIUDAD</label>
                    <select class="custom-select" name="idciudadnacimiento" id="idciudadnacimiento" disabled required>
                    </select> <br>
                  </div>
                  <div class="form-group col-lg-4 col-md-6">
                    <label for="">IDIOMA</label>
                    <select class="custom-select" name="ididioma" id="ididioma" required>
                    </select><br>
                  </div>
                </div>
              </div>
            </section>
             <section class="row col-xl-6 col-12">
              <div class="row">
                <div class="subtitulo col-12 card-header bg-dark">
                  <label style="margin: 5px" for="">DATOS DE DOMICILIO Y SERVICIOS</label>
                </div>
                <div class="row" style="padding-top:15px;">
                  <div class="form-group col-md-6">
                    <label for="">MEDIO DE TRANSPORTE</label>
                    <input type="text" class="form-control" id="cMedioTransporte" name="cMedioTransporte" required>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="">DEMORA EN LLEGAR AL CE</label>
                    <input type="number" class="form-control" id="cDemoraCE" name="cDemoraCE" required>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="">NUMERO DE HABITANTES</label>
                    <input type="number" class="form-control" id="cNroHabitantes" name="cNroHabitantes" required>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="">NUMERO DE HABITACIONES</label>
                    <input type="number" class="form-control" id="cNroHabitaciones" name="cNroHabitaciones" required>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="">PAIS </label>
                    <select class="custom-select" name="idpaisvivienda" id="idpaisvivienda" required>
                    </select>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="">DEPARTAMENTO</label>
                    <select class="custom-select" name="iddepartamentovivienda" id="iddepartamentovivienda" disabled required>
                    </select>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="">PROVINCIA</label>
                    <select class="custom-select" name="idprovinciavivienda" id="idprovinciavivienda" disabled required>
                    </select>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="">DISTRITO</label>
                    <select class="custom-select" name="iddistritovivienda" id="iddistritovivienda" disabled required>
                    </select><br>
                  </div>
                  <div class="form-group col-lg-4 col-md-6">
                    <label for="">AGUA POTABLE</label>
                    <select class="custom-select" name="idagua_potable" id="idagua_potable" required>
                    </select> <br>
                  </div>
                  <div class="form-group col-lg-4 col-md-6">
                    <label for="">DESAGUE</label>
                    <select class="custom-select" name="iddesague" id="iddesague" required>
                    </select> <br>
                  </div>
                  <div class="form-group col-lg-4 col-md-6">
                    <label for="">ENERGIA ELECTRICA</label>
                    <select class="custom-select" name="idenergia_electrica" id="idenergia_electrica" required>
                    </select> <br>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="">MATERIALES</label>
                    <select class="custom-select" name="idmaterial" id="idmaterial" required>
                    </select> <br>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="">SSHH</label>
                    <select class="custom-select" name="idsshh" id="idsshh" required>
                    </select> <br>
                  </div>
                </div>
              </div>
            </section>
            <div class="boton-submit">
              <button class="btn btn-warning" type="submit" id="crearalumno" >GUARDAR</button>
            </div>
          </form>
        </div>
      </div>
    </div>
</div>
