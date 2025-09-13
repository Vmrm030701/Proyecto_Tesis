<div class="modal fade modal-slide-in-right" aria-hidden="true" role="dialog" tabindex="-1" id="modal-delete-{{$us->id}}">
	{{Form::Open(array('action'=>array('UserController@destroy',$us->id),'method'=>'delete'))}}
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">ELIMINAR USUARIO</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			</div>
			<div class="modal-body">
				<p>Confirme si desea el usuario</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
				<button type="submit" class="btn btn-danger">Confirmar</button>
			</div>
		</div>
	</div>
	{{Form::Close()}}
</div>