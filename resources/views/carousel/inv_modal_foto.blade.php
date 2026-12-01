<div class="modal-header">
  <h5 class="modal-title">{{ $titulo_modal }}</h5>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>

<form action="{{ route('carousel.foto.guardar', $carousel->codCarousel) }}" method="POST" enctype="multipart/form-data" id="formNuevaFoto">
  @csrf
  <input type="hidden" name="codFoto" id="codFoto_editar" value="{{ $foto->codFoto ?? '' }}">
  <div class="modal-body">
    <div class="row">
      <div class="col-12 col-md-9 mb-3">
        <label for="nombre_foto" class="font-weight-bold">Nombre:</label>
        <input type="text" class="form-control" name="nombre" id="nombre_foto" placeholder="Nombre de la foto"
          value="{{ $foto->nombre }}" required>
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
      <div class="col-12 col-md-12 mb-3">
        <label for="url_foto" class="font-weight-bold">URL Destino:</label>
        <input type="text" class="form-control" name="url" id="url_foto" placeholder="Ej: https://... o /servicios"
          value="{{ $foto->url }}">
      </div>
    </div>

    <div class="row">
      <div class="col-12 mb-3 text-center">
        <label class="font-weight-bold d-block">Imagen</label>
        @include('ComponentesUI.marac_image_cropper', [
            'seccion' => 'html',
            'name' => 'img_desktop',
            'label' => 'Recortar Imagen',
            'output_width' => 1440,
            'output_height' => 1080,
            'aspect_ratio' => null,
        ])
      </div>
    </div>
  </div>

  <div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
    <button type="submit" class="btn btn-primary" onclick="return validateModalFoto()">
      <i class="fas fa-save"></i> Guardar Foto
    </button>
  </div>
</form>
