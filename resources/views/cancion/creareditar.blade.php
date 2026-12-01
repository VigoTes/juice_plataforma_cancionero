@extends('Layout.Plantilla')

@section('titulo')
  {{ $title }}
@endsection

@php
  // Filas de enlaces: si hubo un error se recupera lo que se había escrito
  if (old('enlace_url') !== null) {
      $filas_enlaces = [];
      foreach (old('enlace_url', []) as $i => $url) {
          $filas_enlaces[] = [
              'plataforma' => old('enlace_plataforma')[$i] ?? 'otro',
              'nombre' => old('enlace_nombre')[$i] ?? '',
              'accion' => old('enlace_accion')[$i] ?? '',
              'url' => $url,
          ];
      }
  } else {
      $filas_enlaces = collect($enlaces)->map(fn($e) => [
          'plataforma' => $e->plataforma,
          'nombre' => $e->nombre,
          'accion' => $e->texto_accion,
          'url' => $e->url,
      ])->all();
  }
  $visible = (int) old('visible', $cancion->visible ?? 0);
@endphp

@section('contenido')
  @include('Layout.MensajeEmergenteDatos')

  <div class="d-flex flex-wrap align-items-center my-2">
    <a href="{{ route('cancion.listar') }}" class="btn btn-sm btn-outline-secondary mr-2">
      <i class="fas fa-arrow-left"></i> Canciones
    </a>
    @if ($cancion->existe())
      <a href="{{ $cancion->getUrlPublica() }}" class="btn btn-sm btn-info" target="_blank">
        <i class="fas fa-external-link-alt"></i> Ver en la web
      </a>
    @endif
  </div>

  <form method="POST" action="{{ $action }}" id="form_cancion" name="form_cancion" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="codCancion" value="{{ $cancion->codCancion }}">

    <div class="row">

      {{-- ==================== COLUMNA IZQUIERDA ==================== --}}
      <div class="col-12 col-lg-6">

        <div class="card">
          <div class="card-header">
            <h3 class="card-title">{{ $title }} — Datos generales</h3>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-12 col-sm-8 mb-3">
                <label for="titulo" class="mb-0 font-weight-bold">Título:</label>
                <input type="text" class="form-control" id="titulo" name="titulo" maxlength="200"
                  value="{{ old('titulo', $cancion->titulo) }}" placeholder="Ej: Canto">
              </div>
              <div class="col-12 col-sm-4 mb-3">
                <label for="estado" class="mb-0 font-weight-bold">Estado:</label>
                <select class="form-control" id="estado" name="estado">
                  @foreach ($estados as $value => $label)
                    <option value="{{ $value }}" @if (old('estado', $cancion->estado) == $value) selected @endif>{{ $label }}</option>
                  @endforeach
                </select>
              </div>

              <div class="col-12 col-sm-8 mb-3">
                <label for="slug" class="mb-0 font-weight-bold">Dirección en la web:</label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">/cancion/</span>
                  </div>
                  <input type="text" class="form-control" id="slug" name="slug" maxlength="200"
                    value="{{ old('slug', $cancion->slug) }}" placeholder="se genera del título">
                </div>
                <small class="text-muted">Sin espacios ni tildes. Si la cambias, los enlaces ya compartidos dejarán de funcionar.</small>
              </div>
              <div class="col-12 col-sm-4 mb-3">
                <label class="mb-0 font-weight-bold d-block">En la web:</label>
                <input type="hidden" name="visible" value="0">
                <div class="custom-control custom-switch mt-2">
                  <input type="checkbox" class="custom-control-input" id="visible" name="visible" value="1" @if ($visible == 1) checked @endif>
                  <label class="custom-control-label" for="visible">Visible</label>
                </div>
                <small class="text-muted">Además necesita al menos una versión visible.</small>
              </div>

              <div class="col-6 col-sm-4 mb-3">
                <label for="orden" class="mb-0 font-weight-bold">Orden:</label>
                <input type="number" class="form-control" id="orden" name="orden" min="0" value="{{ old('orden', $cancion->orden) }}">
              </div>
              <div class="col-6 col-sm-4 mb-3">
                <label for="tonalidad" class="mb-0 font-weight-bold">Tonalidad:</label>
                <input type="text" class="form-control" id="tonalidad" name="tonalidad" maxlength="20"
                  value="{{ old('tonalidad', $cancion->tonalidad) }}" placeholder="Ej: Am">
              </div>
              <div class="col-12 col-sm-4 mb-3">
                <label for="fecha_lanzamiento" class="mb-0 font-weight-bold">Lanzamiento:</label>
                <input type="date" class="form-control" id="fecha_lanzamiento" name="fecha_lanzamiento"
                  value="{{ old('fecha_lanzamiento', $cancion->fecha_lanzamiento) }}">
              </div>

              <div class="col-12 mb-3">
                <div class="d-flex align-items-center">
                  <label for="descripcion_corta" class="mb-0 font-weight-bold">Descripción corta:</label>
                  <small class="text-muted ml-auto"><span id="cont_descripcion_corta">0</span>/300</small>
                </div>
                <textarea class="form-control" id="descripcion_corta" name="descripcion_corta" rows="2" maxlength="300"
                  placeholder="Una o dos frases. Sale al compartir el enlace en WhatsApp o redes.">{{ old('descripcion_corta', $cancion->descripcion_corta) }}</textarea>
              </div>
            </div>
          </div>
        </div>

        {{-- PORTADA --}}
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Portada</h3>
          </div>
          <div class="card-body">
            <div class="d-flex flex-wrap">
              <div class="mr-3 mb-2">
                <img id="portada_preview" class="portada_preview" src="{{ $cancion->getUrlPortada() }}" alt=""
                  style="{{ $cancion->portada ? '' : 'display:none' }}">
                <div id="portada_vacia" class="portada_preview portada_vacia" style="{{ $cancion->portada ? 'display:none' : '' }}">
                  Sin portada
                </div>
              </div>
              <div class="flex-grow-1">
                <label for="portada" class="mb-0 font-weight-bold">{{ $cancion->portada ? 'Cambiar portada:' : 'Subir portada:' }}</label>
                <input type="file" class="form-control-file" id="portada" name="portada" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                <small class="text-muted d-block">JPG, PNG o WEBP, cuadrada (ideal 1400×1400), máximo {{ $peso_maximo_portada_mb }} MB.</small>
                @if ($cancion->portada)
                  <a href="{{ route('cancion.quitar_portada', $cancion->codCancion) }}" class="btn btn-sm btn-outline-danger mt-2"
                    onclick="return confirmarQuitarPortada(this)">
                    <i class="fas fa-times"></i> Quitar portada
                  </a>
                @endif
              </div>
            </div>
            <div class="mt-2">
              <label for="portada_alt" class="mb-0 font-weight-bold">Descripción de la imagen:</label>
              <input type="text" class="form-control" id="portada_alt" name="portada_alt" maxlength="500"
                value="{{ old('portada_alt', $cancion->portada_alt) }}" placeholder="Qué se ve en la portada (para lectores de pantalla)">
            </div>
          </div>
        </div>

        {{-- ENLACES --}}
        <div class="card">
          <div class="card-header d-flex align-items-center">
            <h3 class="card-title mb-0">Enlaces a plataformas</h3>
            <button type="button" class="btn btn-sm btn-primary ml-auto" onclick="agregarEnlace()">
              <i class="fas fa-plus"></i> Agregar enlace
            </button>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-sm mb-0">
                <thead class="thead-dark">
                  <tr>
                    <th style="width: 150px">Plataforma</th>
                    <th>Botón</th>
                    <th>URL</th>
                    <th style="width: 40px"></th>
                  </tr>
                </thead>
                <tbody id="tbody_enlaces">
                  @foreach ($filas_enlaces as $fila)
                    @include('cancion.inv_fila_enlace', ['fila' => $fila])
                  @endforeach
                </tbody>
              </table>
            </div>
            <p class="text-muted small px-3 py-2 mb-0">
              Solo se muestran en la web si el estado es <b>Publicada</b>. Se ordenan como aparecen aquí; usa las flechas para moverlos.
            </p>
            <template id="tpl_fila_enlace">
              @include('cancion.inv_fila_enlace', ['fila' => ['plataforma' => 'youtube', 'nombre' => '', 'accion' => '', 'url' => '']])
            </template>
          </div>
        </div>
      </div>

      {{-- ==================== COLUMNA DERECHA ==================== --}}
      <div class="col-12 col-lg-6">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Letra y acordes</h3>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label for="letra" class="mb-0 font-weight-bold">Letra:</label>
              <small class="text-muted d-block mb-1">Separa las estrofas con una línea en blanco.</small>
              <textarea class="form-control texto_mono" id="letra" name="letra" rows="12">{{ old('letra', $cancion->letra) }}</textarea>
            </div>

            <div class="mb-3">
              <label for="acordes" class="mb-0 font-weight-bold">Acordes:</label>
              <small class="text-muted d-block mb-1">
                Escribe el acorde en su propia línea, encima de la sílaba donde cae. Usa espacios (no tabulaciones) para alinearlo.
              </small>
              <textarea class="form-control texto_mono" id="acordes" name="acordes" rows="14" wrap="off"
                placeholder="Am           G&#10;Canto, y vivo cantando">{{ old('acordes', $cancion->acordes) }}</textarea>
            </div>

            <div class="mb-1">
              <label for="cita" class="mb-0 font-weight-bold">Cita destacada:</label>
              <small class="text-muted d-block mb-1">Unos versos que aparecen resaltados junto a la reseña.</small>
              <textarea class="form-control" id="cita" name="cita" rows="3">{{ old('cita', $cancion->cita) }}</textarea>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Sobre la canción y créditos</h3>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label for="resena" class="mb-0 font-weight-bold">Reseña ("Sobre la canción"):</label>
              <small class="text-muted d-block mb-1">
                Solo se muestra si está <b>Publicada</b>. Texto plano: línea en blanco = nuevo párrafo,
                <code>## Título</code> = subtítulo, <code>- texto</code> = viñeta, <code>**texto**</code> = negrita.
              </small>
              <textarea class="form-control" id="resena" name="resena" rows="12">{{ old('resena', $cancion->resena) }}</textarea>
            </div>

            <div class="mb-1">
              <label for="creditos" class="mb-0 font-weight-bold">Créditos:</label>
              <small class="text-muted d-block mb-1">Un dato por línea, con el formato <code>Etiqueta: valor</code>.</small>
              <textarea class="form-control" id="creditos" name="creditos" rows="4"
                placeholder="Letra y música: Juguito de Maracuyá&#10;Género: Canto popular latinoamericano">{{ old('creditos', $cancion->creditos) }}</textarea>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row mb-4">
      <div class="col-12 text-right">
        <button type="button" class="btn btn-primary" onclick="clickGuardar()" dusk="boton_guardar">
          <i class="fas fa-save"></i> {{ $cancion->existe() ? 'Guardar cambios' : 'Registrar canción' }}
        </button>
      </div>
    </div>
  </form>

  {{-- ==================== VERSIONES (fuera del formulario principal) ==================== --}}
  @if ($cancion->existe())
    <div class="card" id="versiones">
      <div class="card-header d-flex align-items-center">
        <h3 class="card-title mb-0">Versiones (MP3)</h3>
        <a href="{{ route('cancion.version.crear', $cancion->codCancion) }}" class="btn btn-sm btn-primary ml-auto">
          <i class="fas fa-upload"></i> Subir versión
        </a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-sm table-hover mb-0">
            <thead class="thead-dark">
              <tr>
                <th class="text-center">Orden</th>
                <th>Versión</th>
                <th>Grabación</th>
                <th>Escuchar</th>
                <th class="text-center">Principal</th>
                <th class="text-center">Visible</th>
                <th class="text-center">Opciones</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($cancion->versiones as $version)
                <tr class="{{ $version->visible == 1 ? '' : 'version_oculta' }}">
                  <td class="text-center align-middle">{{ $version->orden }}</td>
                  <td class="align-middle">
                    <b>{{ $version->nombre }}</b>
                    @if ($version->descripcion)
                      <div class="text-muted small">{{ $version->descripcion }}</div>
                    @endif
                  </td>
                  <td class="align-middle text-nowrap">
                    {{ $version->getFechaGrabacion() ?: '—' }}
                    @if ($version->getDuracionTexto())
                      <div class="text-muted small">{{ $version->getDuracionTexto() }}</div>
                    @endif
                  </td>
                  <td class="align-middle">
                    <audio controls preload="none" src="{{ $version->getUrlAudio() }}" class="audio_panel"></audio>
                  </td>
                  <td class="text-center align-middle">
                    @if ($version->es_principal == 1)
                      <span class="badge badge-success"><i class="fas fa-star"></i> Principal</span>
                    @else
                      <a href="{{ route('cancion.version.marcar_principal', [$cancion->codCancion, $version->codVersion]) }}"
                        class="btn btn-xs btn-outline-success" title="Que suene esta al abrir la canción">
                        <i class="far fa-star"></i>
                      </a>
                    @endif
                  </td>
                  <td class="text-center align-middle">
                    <a href="{{ route('cancion.version.cambiar_visible', [$cancion->codCancion, $version->codVersion]) }}"
                      class="btn btn-xs {{ $version->visible == 1 ? 'btn-outline-primary' : 'btn-outline-secondary' }}"
                      title="{{ $version->visible == 1 ? 'Ocultar sin borrar' : 'Mostrar en la web' }}">
                      <i class="fas {{ $version->visible == 1 ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                    </a>
                  </td>
                  <td class="text-center align-middle text-nowrap">
                    <a href="{{ route('cancion.version.editar', [$cancion->codCancion, $version->codVersion]) }}" class="btn btn-sm btn-warning"
                      title="Editar">
                      <i class="fas fa-edit"></i>
                    </a>
                    <button type="button" class="btn btn-sm btn-danger" title="Eliminar"
                      onclick="clickEliminarVersion({{ $version->codVersion }}, {{ json_encode($version->nombre) }})">
                      <i class="fas fa-trash-alt"></i>
                    </button>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="100%" class="text-center py-3 text-muted">
                    Esta canción aún no tiene versiones. Sube un MP3 para que pueda aparecer en la web.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  @endif
@endsection

@section('script')
  <script>
    $(document).ready(function() {
      LOADER.hideFast();
      actualizarContador();
      actualizarFilasEnlaces();
    });

    const ACCIONES_POR_DEFECTO = @json($acciones_por_defecto);
    const PESO_MAXIMO_PORTADA_MB = {{ $peso_maximo_portada_mb }};

    /* ---------- Slug automático mientras no se haya escrito uno ---------- */
    const inputSlug = document.getElementById('slug');
    let slugEditadoAMano = inputSlug.value.trim() !== '';
    inputSlug.addEventListener('input', () => slugEditadoAMano = inputSlug.value.trim() !== '');
    document.getElementById('titulo').addEventListener('input', function() {
      if (!slugEditadoAMano) inputSlug.value = aSlug(this.value);
    });

    function aSlug(texto) {
      return texto.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '')
        .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    }

    /* ---------- Contador de la descripción corta ---------- */
    document.getElementById('descripcion_corta').addEventListener('input', actualizarContador);

    function actualizarContador() {
      document.getElementById('cont_descripcion_corta').textContent = document.getElementById('descripcion_corta').value.length;
    }

    /* ---------- Vista previa de la portada ---------- */
    document.getElementById('portada').addEventListener('change', function() {
      const archivo = this.files[0];
      if (!archivo) return;

      if (archivo.size > PESO_MAXIMO_PORTADA_MB * 1024 * 1024) {
        alerta("La portada pesa más de " + PESO_MAXIMO_PORTADA_MB + " MB. <a href='https://squoosh.app/' target='_blank'>Comprímela aquí</a>.");
        this.value = null;
        return;
      }

      const preview = document.getElementById('portada_preview');
      preview.src = URL.createObjectURL(archivo);
      preview.style.display = '';
      document.getElementById('portada_vacia').style.display = 'none';
    });

    function confirmarQuitarPortada(enlace) {
      confirmarConMensaje("Confirmación", "¿Quitar la portada? Se borrará la imagen del servidor.", "warning", function() {
        window.location.href = enlace.href;
      });
      return false;
    }

    /* ---------- Filas de enlaces ---------- */
    function agregarEnlace() {
      const clon = document.getElementById('tpl_fila_enlace').content.cloneNode(true);
      document.getElementById('tbody_enlaces').appendChild(clon);
      actualizarFilasEnlaces();
      const filas = document.querySelectorAll('#tbody_enlaces .fila_enlace');
      filas[filas.length - 1].querySelector('input[name="enlace_url[]"]').focus();
    }

    function eliminarEnlace(boton) {
      boton.closest('.fila_enlace').remove();
    }

    function moverEnlace(boton, direccion) {
      const fila = boton.closest('.fila_enlace');
      if (direccion < 0 && fila.previousElementSibling) fila.parentNode.insertBefore(fila, fila.previousElementSibling);
      if (direccion > 0 && fila.nextElementSibling) fila.parentNode.insertBefore(fila.nextElementSibling, fila);
    }

    /* El nombre del botón solo se pide para "Otro"; la acción sugiere el texto por defecto */
    function actualizarFilasEnlaces() {
      document.querySelectorAll('#tbody_enlaces .fila_enlace').forEach(function(fila) {
        const plataforma = fila.querySelector('select[name="enlace_plataforma[]"]').value;
        const inputNombre = fila.querySelector('input[name="enlace_nombre[]"]');
        inputNombre.style.display = plataforma === 'otro' ? '' : 'none';
        fila.querySelector('input[name="enlace_accion[]"]').placeholder = ACCIONES_POR_DEFECTO[plataforma] || 'Abrir';
      });
    }

    $(document).on('change', 'select[name="enlace_plataforma[]"]', actualizarFilasEnlaces);

    /* ---------- Guardar ---------- */
    function validarFormulario() {
      limpiarEstilos(['titulo', 'slug']);
      let msj = "";

      msj = validarTamañoMaximoYNulidad(msj, 'titulo', 200, 'Título');
      if (msj != '') return msj;

      const slug = inputSlug.value.trim();
      if (slug !== '' && slug !== aSlug(slug)) {
        return "La dirección solo puede tener minúsculas, números y guiones. Sugerencia: " + aSlug(slug);
      }

      const urls = Array.from(document.querySelectorAll('input[name="enlace_url[]"]'));
      for (const input of urls) {
        const url = input.value.trim();
        if (url !== '' && !/^https?:\/\//i.test(url)) {
          input.classList.add('form-control-undefined');
          return "Los enlaces deben empezar con https://";
        }
      }
      return msj;
    }

    function clickGuardar() {
      const msj = validarFormulario();
      if (msj != '') {
        alerta(msj);
        return;
      }
      LOADER.show("Guardando...");
      document.form_cancion.submit();
    }

    /* ---------- Versiones ---------- */
    function clickEliminarVersion(codVersion, nombre) {
      const nombre_seguro = $('<div>').text(nombre).html();
      confirmarConMensaje("Confirmación",
        "¿Eliminar la versión <b>" + nombre_seguro + "</b>? Se borrará el MP3 del servidor.<br>Si solo quieres que no se vea, mejor ocúltala.",
        "warning",
        function() {
          window.location.href = '/admin/cancion/{{ $cancion->codCancion }}/version/eliminar/' + codVersion;
        });
    }
  </script>
@endsection

@section('estilos')
  <style>
    .texto_mono {
      font-family: ui-monospace, Menlo, Consolas, "Liberation Mono", monospace;
      font-size: 0.875rem;
      line-height: 1.5;
    }

    textarea#acordes {
      white-space: pre;
      overflow-x: auto;
    }

    .portada_preview {
      width: 140px;
      height: 140px;
      object-fit: cover;
      border-radius: 4px;
      border: 1px solid #ddd;
    }

    .portada_vacia {
      display: flex;
      align-items: center;
      justify-content: center;
      color: #999;
      background: #f4f4f4;
    }

    .audio_panel {
      height: 32px;
      max-width: 240px;
    }

    .version_oculta td {
      opacity: 0.55;
    }

    .btn-xs {
      padding: 0.1rem 0.4rem;
      font-size: 0.8rem;
    }
  </style>
@endsection
