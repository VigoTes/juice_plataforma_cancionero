<div class="modal-header">
  <h5 class="modal-title">
    {{ $titulo_modal }}
  </h5>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>
<div class="modal-body">
  <form name="forminvocablename" id="forminvocablename" action="">
    <input type="hidden" id="inv_primarykeyname" name="primarykeyname" value="{{ $objectname->getId() }}">

    <div class="row">

      <div class="col-12">
        <label class="mb-0">
          Nombre
        </label>
        <input type="text" class="form-control" id="inv_nombre" name="nombre" value="{{ $objectname->nombre }}">
      </div>




    </div>

  </form>


</div>
<div class="modal-footer">

  <button type="button" class="m-1 btn btn-primary" onclick="clickGuardarmodelname()">
    Guardar <i class="fas fa-save"></i>
  </button>
</div>
