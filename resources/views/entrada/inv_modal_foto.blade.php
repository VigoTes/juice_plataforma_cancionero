<div class="modal-header">
  <h5 class="modal-title">{{ $titulo_modal }}</h5>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>

<form action="{{ route('entrada.foto.guardar', $entrada->codEntrada) }}" method="POST" enctype="multipart/form-data" id="formNuevaFoto">
  @csrf
  <input type="hidden" name="codFoto" id="codFoto_editar" value="{{ $foto->codFoto ?? '' }}">
  <div class="modal-body">
    <div class="row">
      <div class="col-12 col-md-9 mb-3">
        <label for="nombre_foto" class="font-weight-bold">Nombre / Descripción: <small class="text-muted font-weight-normal">(Opcional)</small></label>
        <input type="text" class="form-control" name="nombre" id="nombre_foto" placeholder="Opcional. Si se deja vacío se mostrará 'Edición [año]'"
          value="{{ $foto->nombre }}">
      </div>

      <div class="col-12 col-md-3 mb-3">
        <label class="font-weight-bold d-block">Estado:</label>
        @php
          $activoInicial = old('activo_foto', is_null($foto->activo) ? 1 : (int) $foto->activo);
        @endphp
        @include('ComponentesUI.marac_toggle', [
            'seccion' => 'html',
            'name' => 'activo_foto',
            'initial_int_value' => $activoInicial,
            'on_change_function_name' => 'onChangeActivoFoto',
            'extra' => '',
        ])
        <small id="activo_foto_texto" class="text-muted d-block mt-1">
          {{ (int) $activoInicial === 1 ? 'HABILITADO' : 'INHABILITADO' }}
        </small>
      </div>
    </div>

    <div class="row">
      <div class="col-12 mb-3 text-center">
        <label class="font-weight-bold d-block">Imagen</label>
        @include('ComponentesUI.AsyncFileHtml', [
            'name' => 'codArchivo',
            'archivo_existente' => $foto->archivo ?? null,
        ])
        <div class="d-flex justify-content-between mt-1 px-1 text-left">
          <small class="text-muted">Máximo 200KB y 500x500 px.</small>
          <small class="text-muted">¿Tu imagen pesa más? <a href="https://squoosh.app/" target="_blank">Comprímela aquí</a>.</small>
        </div>
      </div>
    </div>
  </div>

  <div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
    <button type="submit" class="btn btn-primary" id="btnGuardarFoto" onclick="return validateModalFoto()">
      <i class="fas fa-save"></i> Guardar Foto
    </button>
  </div>
</form>
