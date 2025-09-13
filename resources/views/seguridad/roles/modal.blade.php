<div class="modal fade" aria-hidden="true" role="dialog" tabindex="-1" id="modal-delete-{{$rol->id}}">
	{{Form::Open(array('action'=>array('RoleController@destroy',$rol->id),'method'=>'delete'))}}
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">ELIMINAR ROL</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			</div>
			<div class="modal-body">
				<p>Confirme si desea el rol</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
				<button type="submit" class="btn btn-danger">Confirmar</button>
			</div>
		</div>
	</div>
	{{Form::Close()}}
</div>