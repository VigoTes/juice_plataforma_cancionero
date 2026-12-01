<div class="card mt-3 border-primary">
  <div class="card-header d-flex align-items-center">
    <h5 class="mb-0">Fotos asignadas a este Carousel</h5>
    <button type="button" class="btn btn-sm btn-primary ml-auto" onclick="clickAgregarFoto()">
      <i class="fas fa-plus"></i> Agregar Foto
    </button>
  </div>
  
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table table-sm table-hover table-bordered">
        <thead class="thead-dark">
          <tr>
            <th class="text-center" style="width: 80px;">Orden</th>
            <th class="text-center" style="width: 120px;">Miniatura</th>
            <th>Nombre de la Foto</th>
            <th>URL Destino</th>
            <th class="text-center" style="width: 100px;">Estado</th>
            <th class="text-center" style="width: 80px;">Opciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($fotos as $foto)
            <tr>
              <td class="text-center align-middle">
                {{-- Input que viaja con el formulario principal --}}
                <input type="number" name="orden_foto[{{ $foto->codFoto }}]" 
                       class="form-control form-control-sm text-center" 
                       value="{{ $foto->orden }}" min="0" style="width: 60px; margin: 0 auto;">
              </td>
              <td class="align-middle text-center">
                @if($foto->codArchivoDesktop)
                  <img src="{{ $foto->getImgUrl() }}" alt="{{ $foto->nombre }}" class="img-thumbnail" style="height: 45px; object-fit: cover;">
                @endif
              </td>
              <td class="align-middle">{{ $foto->nombre }}</td>
              <td class="align-middle">{{ $foto->url }}</td>
              <td class="text-center align-middle">
                {{ $foto->activo == 1 ? 'HABILITADO' : 'INHABILITADO' }}
              </td>
              <td class="text-center align-middle text-nowrap">
                <button type="button" class="btn btn-sm btn-warning mr-1" onclick="clickEditarFoto('{{ $foto->codFoto }}')" title="Editar Foto">
                  <i class="fas fa-edit"></i>
                </button>
                <button type="button" class="btn btn-sm btn-danger" onclick="clickEliminarFoto('{{ $carousel->codCarousel }}', '{{ $foto->codFoto }}', '{{ $foto->nombre }}')" title="Eliminar Foto">
                  <i class="fas fa-trash-alt"></i>
                </button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-3 text-muted">
                No hay fotos asignadas a este carrusel aún.<br>
                <small>Haz clic en "Agregar Foto" para empezar.</small>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
  async function clickAgregarFoto() {
    await clickEditarFoto(0);
  }

  async function clickEditarFoto(codFoto) {
    ModalInvocable.limpiar();
    document.querySelector('#ModalInvocable .modal-dialog').classList.add('modal-lg'); 
    var ruta = `/admin/carousel/{{ $carousel->codCarousel }}/foto/inv_form/${codFoto}`;
    LOADER.showFast();
    await ModalInvocable.invocar(ruta);
    
    if (window._marac_croppers) {
      if (window._marac_croppers['img_desktop']) window._marac_croppers['img_desktop'].destroy();
      window._marac_croppers = {};
    }

    LOADER.hideFast();
    ModalInvocable.show();
  }

  function clickEliminarFoto(codCarousel, codFoto, nombreFoto) {
    confirmarConMensaje('Confirmación', `¿Está seguro de eliminar la foto "${nombreFoto}"?`, 'warning', function() {
      window.location.href = `/admin/carousel/${codCarousel}/foto/eliminar/${codFoto}`;
    });
  }

  function validateModalFoto() {
    const nombre = document.getElementById('nombre_foto').value.trim();
    if (nombre === '') {
      alerta('Por favor, ingrese un nombre para la foto.');
      return false;
    }
    
    const codFoto = document.getElementById('codFoto_editar').value;
    const isEditing = codFoto !== "";

    if (!isEditing) {
      const imgDesktop = marac_ic_get_file('img_desktop');
      if (!imgDesktop) {
        alerta('Por favor, seleccione una imagen para la foto.');
        return false;
      }
    }
    
    LOADER.showFast();
    return true;
  }

  function onChangeActivoFoto(name, value, extra) {
    const el = document.getElementById('activo_foto_texto');
    if (el) {
      el.textContent = (parseInt(value, 10) === 1) ? 'HABILITADO' : 'INHABILITADO';
    }
  }
</script>