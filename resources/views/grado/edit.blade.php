<div id="grado_editar" class="modal fade" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">EDITAR GRADO</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <form class="form-horizontal" role="form">
            <div class="form-group">
                <input type="text" class="form-control" id="enivel" name="enivel" readonly>
                <br>
                <input type="text" class="form-control" id="egrado" name="egrado" readonly>
                <br>
                <select id="eestado" name="eestado" class="custom-select" required>
                  {{--@foreach($nivel)
                    <option value="{{$nivel->idnivel}}" {{$nivel->idnivel==$grado->idgrado ? 'selected' : ''}}>{{$nivel->nivel}}</option>
                  @endforeach--}}
                </select>
            </div>
            <button class="btn btn-warning" type="submit" id="actualizargrado" name="actualizargrado">GUARDAR CAMBIOS</button>
          </form>
        </div>
      </div>
    </div>
</div>