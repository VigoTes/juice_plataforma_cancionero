<div class="card mt-3 border-primary" id="container-fotos" style="display: none;">
  <div class="card-header d-flex align-items-center">
    <h5 class="mb-0">Fotos asignadas a esta Edición</h5>
    <button type="button" class="btn btn-sm btn-primary ml-auto" onclick="clickAgregarFoto()">
      <i class="fas fa-plus"></i> Agregar Foto
    </button>
  </div>
  
  <div class="card-body p-0">
    <div class="table-container table-responsive">
      <table class="table table-sm table-hover table-bordered mb-0">
        <thead class="thead-dark">
          <tr>
            <th class="text-center" style="width: 80px;">Orden</th>
            <th class="text-center" style="width: 120px;">Miniatura</th>
            <th>Nombre de la Foto</th>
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
                @if($foto->codArchivo)
                  <img src="{{ $foto->getImgUrl() }}" alt="{{ $foto->nombre }}" class="img-thumbnail" style="height: 45px; object-fit: cover;">
                @endif
              </td>
              <td class="align-middle">
                {{ $foto->nombre ?: '' }}
              </td>
              <td class="text-center align-middle">
                {{ $foto->activo == 1 ? 'HABILITADO' : 'INHABILITADO' }}
              </td>
              <td class="text-center align-middle text-nowrap">
                <button type="button" class="btn btn-sm btn-warning mr-1" onclick="clickEditarFoto('{{ $foto->codFoto }}')" title="Editar Foto">
                  <i class="fas fa-edit"></i>
                </button>
                <button type="button" class="btn btn-sm btn-danger" onclick="clickEliminarFoto('{{ $entrada->codEntrada }}', '{{ $foto->codFoto }}', '{{ $foto->nombre_mostrar }}')" title="Eliminar Foto">
                  <i class="fas fa-trash-alt"></i>
                </button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center py-3 text-muted">
                No hay fotos asignadas a esta edición aún.<br>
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

  let async_foto_galeria;

  async function clickEditarFoto(codFoto) {
    ModalInvocable.limpiar();
    document.querySelector('#ModalInvocable .modal-dialog').classList.add('modal-lg'); 
    var ruta = `/admin/entrada/{{ $entrada->codEntrada }}/foto/inv_form/${codFoto}`;
    LOADER.showFast();
    await ModalInvocable.invocar(ruta);
    LOADER.hideFast();
    ModalInvocable.show();

    async_foto_galeria = new AsyncFile(
      "codArchivo",
      "{{ App\Utils\OrigenArchivoGeneral::FotoEntrada_codArchivo }}",
      10,
      ["JPG", "JPEG", "PNG", "WEBP", "GIF"],
      'btnGuardarFoto',
      null,
      true
    );

    // Validación en la vista sin modificar AsyncFileJS
    async_foto_galeria.FileInput.removeEventListener("change", async_foto_galeria.handleChangeFile);
    async_foto_galeria.FileInput.addEventListener("change", async function() {
      let files = async_foto_galeria.FileInput.files;
      if (!files || files.length === 0) return;

      let file = files[0];

      // 1. Validar formato
      let nombre = file.name.toUpperCase();
      let formatos = ["JPG", "JPEG", "PNG", "WEBP", "GIF"];
      let formatoValido = formatos.some(ext => nombre.endsWith("." + ext));
      if (!formatoValido) {
        alerta("El archivo debe ser formato " + formatos.join(", "));
        async_foto_galeria.clickLimpiarArchivo();
        return;
      }

      // 2. Validar peso (Máx 200KB)
      let max_kb = 200;
      if (file.size > max_kb * 1024) {
        alerta("El peso de la imagen excede el límite permitido de 200KB. <br><small>¿Tu imagen pesa más? <a href='https://squoosh.app/' target='_blank'>Comprímela aquí</a>.</small>");
        async_foto_galeria.clickLimpiarArchivo();
        return;
      }

      // 3. Validar dimensiones (Máx 500x500 px)
      try {
        let img = new Image();
        img.src = URL.createObjectURL(file);
        await new Promise((resolve, reject) => {
          img.onload = () => resolve();
          img.onerror = () => reject("Error al procesar la imagen.");
        });

        let max_w = 500, max_h = 500;
        if (img.width > max_w || img.height > max_h) {
          alerta("Las dimensiones de la imagen superan el máximo permitido (" + max_w + "x" + max_h + " px). Dimensiones actuales: " + img.width + "x" + img.height + " px.");
          async_foto_galeria.clickLimpiarArchivo();
          return;
        }
      } catch (error) {
        alerta(error);
        async_foto_galeria.clickLimpiarArchivo();
        return;
      }

      // Si supera las validaciones, ejecutar subida asíncrona de AsyncFile
      await async_foto_galeria.ejecutarSubidaArchivo();
      async_foto_galeria.SpanMensaje.innerHTML = file.name;
    });
  }

  function clickEliminarFoto(codEntrada, codFoto, nombreFoto) {
    confirmarConMensaje('Confirmación', `¿Está seguro de eliminar la foto "${nombreFoto}"?`, 'warning', function() {
      window.location.href = `/admin/entrada/${codEntrada}/foto/eliminar/${codFoto}`;
    });
  }

  function validateModalFoto() {
    if (async_foto_galeria) {
      let msj = async_foto_galeria.validarExistenciaArchivo('');
      if (msj !== '') {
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
