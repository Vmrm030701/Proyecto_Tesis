<div id="alumno_editar" class="modal fade" role="dialog">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">EDITAR ALUMNO</h4>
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
                  <input type="number" class="form-control" id="eCodigoEducando" name="eCodigoEducando" required>
                </div>
                <div class="form-group col-lg-4 col-md-6">
                  <label for="">DNI</label>
                  <input type="number" class="form-control" id="edni" name="edni" required>
                </div>
                <div class="form-group col-lg-4 col-md-6">
                  <label for="">SEXO</label>
                  <input type="text" class="form-control" id="esexo" name="esexo" value="Femenino" required>
                </div>
                <div class="form-group col-md-6">
                  <label for="">APELLIDOS</label>
                  <input type="text" class="form-control" id="eapellidos" name="eapellidos" required>
                </div>
                <div class="form-group col-md-6">
                  <label for="">NOMBRES</label>
                  <input type="text" class="form-control" id="enombres" name="enombres" required>
                </div>
                <div class="form-group col-lg-4 col-md-6">
                  <label for="">FECHA NACIMIENTO</label>
                  <input type="date" class="form-control" id="eFechaNacimiento" name="eFechaNacimiento" required>
                </div>
                <div class="form-group col-lg-4 col-md-6">
                  <label for="">FECHA BAUTIZO</label>
                  <input type="date" class="form-control" id="eFechaBautizo" name="eFechaBautizo" required>
                </div>
                <div class="form-group col-lg-4 col-md-6">
                  <label for="">RELIGION</label>
                  <select class="custom-select" name="ereligion" id="ereligion" required>
                  </select>
                </div>
                <div class="form-group col-md-6">
                  <label for="">DIRECCION</label>
                  <input type="text" class="form-control" id="eDireccion" name="eDireccion" required>
                </div>
                <div class="form-group col-md-6">
                  <label for="">COLEGIO DE PROCEDENCIA</label>
                  <input type="text" class="form-control" id="eCodigoProcedencia" name="eCodigoProcedencia"required>
                </div>
                <div class="form-group col-lg-4 col-md-6">
                  <label for="">TELEFONO</label>
                  <input type="text" class="form-control" id="eTelefono" name="eTelefono" required>
                </div>
                <div class="form-group col-lg-4 col-md-6">
                  <label for="">PAIS </label>
                  <select class="custom-select" name="epaisnacimiento" id="epaisnacimiento" required>
                  </select><br>
                </div>
                <div class="form-group col-lg-4 col-md-6">
                  <label for="">ESTADO</label>
                  <select class="custom-select" name="eestadonacimiento" id="eestadonacimiento" required>
                  </select> <br>
                </div>
                <div class="form-group col-lg-4 col-md-6">
                  <label for="">CIUDAD</label>
                  <select class="custom-select" name="eciudadnacimiento" id="eciudadnacimiento" required>
                  </select> <br>
                </div>
                <div class="form-group col-lg-4 col-md-6">
                  <label for="">IDIOMA</label>
                  <select class="custom-select" name="eidioma" id="eidioma" required>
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
                  <input type="text" class="form-control" id="eMedioTransporte" name="eMedioTransporte" required>
                </div>
                <div class="form-group col-md-6">
                  <label for="">DEMORA EN LLEGAR AL CE</label>
                  <input type="number" class="form-control" id="eDemoraCE" name="eDemoraCE" required>
                </div>
                <div class="form-group col-md-6">
                  <label for="">NUMERO DE HABITANTES</label>
                  <input type="number" class="form-control" id="eNroHabitantes" name="eNroHabitantes" required>
                </div>
                <div class="form-group col-md-6">
                  <label for="">NUMERO DE HABITACIONES</label>
                  <input type="number" class="form-control" id="eNroHabitaciones" name="eNroHabitaciones" required>
                </div>
                <div class="form-group col-md-6">
                  <label for="">PAIS </label>
                  <select class="custom-select" name="epaisvivienda" id="epaisvivienda" required>
                  </select>
                </div>
                <div class="form-group col-md-6">
                  <label for="">DEPARTAMENTO</label>
                  <select class="custom-select" name="edepartamentovivienda" id="edepartamentovivienda" required>
                  </select>
                </div>
                <div class="form-group col-md-6">
                  <label for="">PROVINCIA</label>
                  <select class="custom-select" name="eprovinciavivienda" id="eprovinciavivienda" required>
                  </select>
                </div>
                <div class="form-group col-md-6">
                  <label for="">DISTRITO</label>
                  <select class="custom-select" name="edistritovivienda" id="edistritovivienda" required>
                  </select><br>
                </div>
                <div class="form-group col-lg-4 col-md-6">
                  <label for="">AGUA POTABLE</label>
                  <select class="custom-select" name="eagua_potable" id="eagua_potable" required>
                  </select> <br>
                </div>
                <div class="form-group col-lg-4 col-md-6">
                  <label for="">DESAGUE</label>
                  <select class="custom-select" name="edesague" id="edesague" required>
                  </select> <br>
                </div>
                <div class="form-group col-lg-4 col-md-6">
                  <label for="">ENERGIA ELECTRICA</label>
                  <select class="custom-select" name="eenergia_electrica" id="eenergia_electrica" required>
                  </select> <br>
                </div>
                <div class="form-group col-md-6">
                  <label for="">MATERIALES</label>
                  <select class="custom-select" name="ematerial" id="ematerial" required>
                  </select> <br>
                </div>
                <div class="form-group col-md-6">
                  <label for="">SSHH</label>
                  <select class="custom-select" name="esshh" id="esshh" required>
                  </select> <br>
                </div>
              </div>
            </div>
          </section>
          <div class="boton-submit">
            <button class="btn btn-warning" type="submit" id="actualizaralumno" name="actualizaralumno">GUARDAR</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
