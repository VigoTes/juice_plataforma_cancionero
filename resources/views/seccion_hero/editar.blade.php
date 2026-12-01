@extends('Layout.Plantilla')
@section('titulo', 'Editar Hero')

@section('contenido')
  @include('Layout.MensajeEmergenteDatos')

  <form method="POST" action="{{ $action }}" id="form_hero" name="form_hero">
    @csrf
    <input type="hidden" name="codSeccionHero" value="{{ $hero->codSeccionHero }}">

    <div class="row">
      <!-- COLUMNA IZQUIERDA (Contenido) -->
      <div class="col-12 col-md-6">
        
        {{-- TARJETA PRINCIPAL --}}
        <div class="card">
          <div class="card-header ui-sortable-handle" style="cursor: move;">
            <div class="d-flex flex-row">
              <h3 class="card-title">Editar Hero {{ $hero->nombre }} - Información General</h3>
            </div>
          </div>
          
          <div class="card-body">
            <div class="row">
              
              {{-- Nombre de la Sección --}}
              <div class="col-12 col-sm-9 mb-3">
                <label for="nombre" class="mb-0 font-weight-bold">Sección:</label>
                <input type="text" class="form-control" id="nombre" value="{{ $hero->nombre }}" disabled>
              </div>

              {{-- Estado --}}
              <div class="col-12 col-sm-3">
                <label class="mb-0 font-weight-bold" for="activo">Estado:</label>
                <div class="mt-1">
                  @php
                    $activoInicial = old('activo', is_null($hero->activo) ? 1 : (int) $hero->activo);
                  @endphp
                  @include('ComponentesUI.marac_toggle', [
                      'seccion' => 'html',
                      'name' => 'activo',
                      'initial_int_value' => $activoInicial,
                      'on_change_function_name' => 'onChangeActivo',
                      'extra' => '',
                  ])
                  <small id="activo_texto" class="text-muted d-block mt-1">
                    {{ (int) $activoInicial === 1 ? 'HABILITADO' : 'INHABILITADO' }}
                  </small>
                </div>
              </div>

              {{-- EDITOR DE TEXTO ENRIQUECIDO (CKEditor 4) - Solo para heroes que tienen descripción --}}
              @if ($hero->codigo_unico !== 'ediciones')
                <div class="col-12 mb-3">
                  <label for="descripcion" class="mb-0 font-weight-bold">Descripción:</label>
                  <textarea class="form-control" name="descripcion" id="descripcion" rows="4">{{ old('descripcion', $hero->descripcion) }}</textarea>
                  <small class="text-muted d-block mt-1">
                    Puedes resaltar palabras en negrita o aplicar los colores de la marca Aynimation usando el selector de color.
                  </small>
                </div>
              @endif

            </div>
          </div>
        </div>

      </div>

      <!-- COLUMNA DERECHA (Configuración) -->
      <div class="col-12 col-md-6">

        {{-- CAMPOS ESPECÍFICOS SEGÚN EL HERO --}}
        @if ($hero->codigo_unico === 'seleccion_oficial')
          {{-- IMAGEN DE FONDO (Desktop obligatoria, Mobile opcional) --}}
          <div class="card">
            <div class="card-header ui-sortable-handle" style="cursor: move;">
              <div class="d-flex flex-row">
                <h3 class="card-title">Imagen de Fondo del Hero</h3>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                {{-- Desktop (Obligatorio) --}}
                <div class="col-12 mb-3">
                  <label for="url_foto_desktop" class="mb-0 font-weight-bold">
                    Imagen Desktop:
                  </label>
                  <div class="d-flex flex-row">
                    <input type="text" name="url_foto_desktop" class="form-control" id="url_foto_desktop" 
                           value="{{ $hero->getImgDesktopUrl() }}" placeholder="URL Imagen Desktop" readonly>
                    <label type="button" class="d-block btn btn-primary mb-0 ml-2" for="foto_desktop_subir" title="Subir Imagen Desktop">
                      <i class="fas fa-upload"></i>
                    </label>
                    <input type="file" id="foto_desktop_subir" onchange="onChangeFotoHero('desktop')" class="d-none" accept="image/*">
                    <input type="hidden" name="codArchivoDesktop" id="codArchivoDesktop" value="{{ $hero->codArchivoDesktop }}">
                  </div>
                  <div class="d-flex justify-content-between mt-1">
                    <small class="text-muted">Recomendado: 1920x1080 px (Máx 300KB).</small>
                    <small class="text-muted">¿Tu imagen pesa más? <a href="https://squoosh.app/" target="_blank">Comprímela aquí</a>.</small>
                  </div>
                  <div class="mt-2 text-center">
                    <img id="preview_desktop" class="img-fluid img-thumbnail" src="{{ $hero->getImgDesktopUrl() }}" alt="Preview Desktop"
                         style="display: {{ $hero->codArchivoDesktop ? 'inline-block' : 'none' }}; max-height: 120px; object-fit: cover;">
                  </div>
                </div>

                {{-- Mobile (Opcional) --}}
                <div class="col-12 mb-2">
                  <label for="url_foto_mobile" class="mb-0 font-weight-bold">
                    Imagen Mobile <small class="text-muted">(Opcional)</small>:
                  </label>
                  <div class="d-flex flex-row">
                    <input type="text" name="url_foto_mobile" class="form-control" id="url_foto_mobile" 
                           value="{{ $hero->getImgMobileUrl() }}" placeholder="URL Imagen Mobile" readonly>
                    <label type="button" class="d-block btn btn-primary mb-0 ml-2" for="foto_mobile_subir" title="Subir Imagen Mobile">
                      <i class="fas fa-upload"></i>
                    </label>
                    <input type="file" id="foto_mobile_subir" onchange="onChangeFotoHero('mobile')" class="d-none" accept="image/*">
                    <input type="hidden" name="codArchivoMobile" id="codArchivoMobile" value="{{ $hero->codArchivoMobile }}">
                  </div>
                  <div class="d-flex justify-content-between mt-1">
                    <small class="text-muted">Recomendado: 768x1024 px (Máx 300KB).</small>
                    <small class="text-muted">¿Tu imagen pesa más? <a href="https://squoosh.app/" target="_blank">Comprímela aquí</a>.</small>
                  </div>
                  <div class="mt-2 text-center">
                    <img id="preview_mobile" class="img-fluid img-thumbnail" src="{{ $hero->getImgMobileUrl() }}" alt="Preview Mobile"
                         style="display: {{ $hero->codArchivoMobile ? 'inline-block' : 'none' }}; max-height: 120px; object-fit: cover;">
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header ui-sortable-handle" style="cursor: move;">
              <div class="d-flex flex-row">
                <h3 class="card-title">Etiquetas del Hero</h3>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-12 col-sm-6 mb-3">
                  <label for="etiqueta_1" class="mb-0 font-weight-bold">Etiqueta 1:</label>
                  <input type="text" class="form-control" name="etiqueta_1" id="etiqueta_1" 
                         value="{{ old('etiqueta_1', $hero->getDato('etiqueta_1', 'iv Edición')) }}" placeholder="Ej: iv Edición">
                </div>
                <div class="col-12 col-sm-6 mb-3">
                  <label for="etiqueta_2" class="mb-0 font-weight-bold">Etiqueta 2:</label>
                  <input type="text" class="form-control" name="etiqueta_2" id="etiqueta_2" 
                         value="{{ old('etiqueta_2', $hero->getDato('etiqueta_2', '2026')) }}" placeholder="Ej: 2026">
                </div>
              </div>
            </div>
          </div>
        @elseif ($hero->codigo_unico === 'prani')
          <div class="card">
            <div class="card-header ui-sortable-handle" style="cursor: move;">
              <div class="d-flex flex-row">
                <h3 class="card-title">Etiquetas y Fechas del Hero</h3>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-12 col-sm-6 mb-3">
                  <label for="etiqueta_1" class="mb-0 font-weight-bold">Etiqueta 1:</label>
                  <input type="text" class="form-control" name="etiqueta_1" id="etiqueta_1" 
                         value="{{ old('etiqueta_1', $hero->getDato('etiqueta_1', 'V Edición')) }}" placeholder="Ej: V Edición">
                </div>
                <div class="col-12 col-sm-6 mb-3">
                  <label for="etiqueta_2" class="mb-0 font-weight-bold">Etiqueta 2:</label>
                  <input type="text" class="form-control" name="etiqueta_2" id="etiqueta_2" 
                         value="{{ old('etiqueta_2', $hero->getDato('etiqueta_2', '2026')) }}" placeholder="Ej: 2026">
                </div>
                <div class="col-12 mb-3">
                  <label for="fecha_texto" class="mb-0 font-weight-bold">Texto de Fechas:</label>
                  <input type="text" class="form-control" name="fecha_texto" id="fecha_texto" 
                         value="{{ old('fecha_texto', $hero->getDato('fecha_texto', '04 al 06 Noviembre')) }}" placeholder="Ej: 04 al 06 Noviembre">
                </div>
              </div>
            </div>
          </div>
        @elseif ($hero->codigo_unico === 'ediciones')
          <div class="card">
            <div class="card-header ui-sortable-handle" style="cursor: move;">
              <div class="d-flex flex-row">
                <h3 class="card-title">Etiquetas del Hero</h3>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-12 col-sm-4 mb-3">
                  <label for="etiqueta_1" class="mb-0 font-weight-bold">Etiqueta 1:</label>
                  <input type="text" class="form-control" name="etiqueta_1" id="etiqueta_1" 
                         value="{{ old('etiqueta_1', $hero->getDato('etiqueta_1', $hero->getDato('etiqueta_edicion', 'IV Edición'))) }}" placeholder="Ej: IV Edición">
                </div>
                <div class="col-12 col-sm-4 mb-3">
                  <label for="etiqueta_2" class="mb-0 font-weight-bold">Etiqueta 2:</label>
                  <input type="text" class="form-control" name="etiqueta_2" id="etiqueta_2" 
                         value="{{ old('etiqueta_2', $hero->getDato('etiqueta_2', $hero->getDato('etiqueta_fecha_mes', 'Noviembre'))) }}" placeholder="Ej: Noviembre">
                </div>
                <div class="col-12 col-sm-4 mb-3">
                  <label for="etiqueta_3" class="mb-0 font-weight-bold">Etiqueta 3:</label>
                  <input type="text" class="form-control" name="etiqueta_3" id="etiqueta_3" 
                         value="{{ old('etiqueta_3', $hero->getDato('etiqueta_3', $hero->getDato('etiqueta_fecha_anio', '2026'))) }}" placeholder="Ej: 2026">
                </div>
              </div>
            </div>
          </div>
        @endif

        {{-- GESTIÓN DINÁMICA DE BOTONES (Guardados en datos_json['botones']) - Solo para heroes con botones --}}
        @if ($hero->codigo_unico !== 'ediciones')
          <div class="card">
            <div class="card-header d-flex align-items-center">
              <h5 class="mb-0">Botones asignados a este Hero</h5>
              <small class="text-muted ml-2">(Máximo 2)</small>
              <button type="button" class="btn btn-sm btn-primary ml-auto" id="btn-agregar-boton" onclick="agregarFilaBoton()">
                <i class="fas fa-plus"></i> Agregar Botón
              </button>
            </div>
            <div class="card-body p-0">
              <div class="table-container table-responsive">
                <table class="table table-sm table-hover table-bordered mb-0" id="tabla_botones">
                  <thead class="thead-dark">
                    <tr>
                      <th style="width: 35%;">Texto del Botón</th>
                      <th style="width: 35%;">Enlace (URL o #sección)</th>
                      <th style="width: 22%;">Estilo Visual</th>
                      <th class="text-center" style="width: 8%;">Opciones</th>
                    </tr>
                  </thead>
                  <tbody id="contenedor_botones">
                    @php
                      $botones = [];
                      if (old('botones_texto')) {
                        foreach (old('botones_texto') as $k => $t) {
                          $botones[] = [
                            'texto' => $t,
                            'url' => old('botones_url')[$k] ?? '',
                            'clase' => old('botones_clase')[$k] ?? 'button button--pink',
                          ];
                        }
                      } elseif (old('botones')) {
                        $botones = old('botones');
                      } else {
                        $botones = $hero->getBotones();
                      }
                    @endphp
                    @foreach ($botones as $btn)
                      @include('seccion_hero.inv_fila_boton', [
                        'texto' => $btn['texto'] ?? '',
                        'url' => $btn['url'] ?? '',
                        'clase' => $btn['clase'] ?? 'button button--pink',
                      ])
                    @endforeach
                    <tr id="fila_sin_botones" style="{{ !empty($botones) ? 'display: none;' : '' }}">
                      <td colspan="4" class="text-center py-3 text-muted">
                        No hay botones asignados a este hero aún.<br>
                        <small>Haz clic en "Agregar Botón" para empezar.</small>
                      </td>
                    </tr>
                  </tbody>
                </table>

                <template id="tpl-fila-boton">
                  @include('seccion_hero.inv_fila_boton', [
                    'texto' => '',
                    'url' => '',
                    'clase' => 'button button--pink',
                  ])
                </template>
              </div>
            </div>
          </div>
        @endif

      </div>
    </div>

    <!-- BLOQUE: ACCIONES -->
    <div class="row mt-2">
      <div class="col-12">
        <div class="card">
          <div class="card-body py-3 d-flex justify-content-end align-items-center">
            <button type="button" class="btn btn-success ml-auto" id="btnGuardar" onclick="clickGuardar()">
              <i class="fas fa-save"></i> Guardar
            </button>
          </div>
        </div>
      </div>
    </div>
    <div class="text-left mt-3">
      <a href="{{ route('seccion_hero.listar') }}" class="btn btn-info">
        <i class="fas fa-arrow-left"></i> Regresar al listado
      </a>
    </div>
  </form>

@endsection

@section('script')
  <!-- CDN de CKEditor 4 Full -->
  <script src="https://cdn.ckeditor.com/4.16.2/full/ckeditor.js"></script>

  <script>
    @include('ComponentesUI.AsyncFileJS')

    $(document).ready(function() {
      if (typeof LOADER !== 'undefined') {
        LOADER.hideFast();
      }

      // 1. Inicializar CKEditor con la paleta de colores de marca solo si existe el textarea
      if (document.getElementById('descripcion')) {
        CKEDITOR.config.versionCheck = false;

        CKEDITOR.replace('descripcion', {
          height: 150,
          pasteFromWordRemoveFontStyles: true,
          pasteFromWordRemoveStyles: true,
          allowedContent: true,
          extraPlugins: 'font,justify,colorbutton',

          // Paleta exacta de Aynimation (rosa, lima, verde, navy, blush, blanco)
          colorButton_colors: 'f00faf,d2fc00,00be53,000938,fac4e0,ffffff',
          colorButton_enableMore: false, // Deshabilita "Más colores..." para respetar el manual de marca

          toolbar: [
            {
              name: 'clipboard',
              items: ['Undo', 'Redo', '-', 'Paste', 'PasteText', 'PasteFromWord']
            },
            {
              name: 'basicstyles',
              items: ['Bold', 'Italic', 'Underline', 'Strike']
            },
            {
              name: 'paragraph',
              items: ['NumberedList', 'BulletedList', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock']
            },
            {
              name: 'links',
              items: ['Link', 'Unlink']
            },
            {
              name: 'styles',
              items: ['Format', 'Font', 'FontSize']
            },
            {
              name: 'colors',
              items: ['TextColor', 'BGColor']
            },
            {
              name: 'tools',
              items: ['Maximize', 'RemoveFormat', 'Source']
            }
          ]
        });
      }
      actualizarEstadoBotonBotones();
    });

    // Subida asíncrona de imágenes de fondo (Desktop y Mobile)
    async function onChangeFotoHero(tipo) {
      const inputId = tipo === 'desktop' ? 'foto_desktop_subir' : 'foto_mobile_subir';
      const inputEl = document.getElementById(inputId);
      const files = inputEl.files;
      if (!files || files.length === 0) return;

      const file = files[0];
      const max_kb = 300; // 300KB
      if (file.size > max_kb * 1024) {
        alerta("El peso de la imagen excede el límite permitido de 300KB. <br><small>¿Tu imagen pesa más? <a href='https://squoosh.app/' target='_blank'>Comprímela aquí</a>.</small>");
        inputEl.value = null;
        return;
      }

      const codigo_origen = tipo === 'desktop' 
        ? "seccion_hero__codArchivoDesktop" 
        : "seccion_hero__codArchivoMobile";

      const ruta = "{{ route('archivo_general.cargar_unico') }}";
      const data = {
        codigo_origen: codigo_origen,
        _token: '{{ csrf_token() }}'
      };

      if (typeof LOADER !== 'undefined') LOADER.showFast();

      try {
        const response = await async_sendPostWithFiles(ruta, data, "archivo_cargado", files);
        const objetoRespuesta = JSON.parse(response);

        if (typeof LOADER !== 'undefined') LOADER.hideFast();

        if (objetoRespuesta && objetoRespuesta.ok == '1') {
          const archivo_generado = objetoRespuesta.datos;
          const urlTemplate = "{{ route('archivo_general.img', 'SECRET_PLACEHOLDER') }}";
          const imgUrl = urlTemplate.replace('SECRET_PLACEHOLDER', archivo_generado.secret_code);

          if (tipo === 'desktop') {
            document.getElementById('codArchivoDesktop').value = archivo_generado.codArchivo;
            document.getElementById('url_foto_desktop').value = imgUrl;
            const preview = document.getElementById('preview_desktop');
            preview.src = imgUrl;
            preview.style.display = 'inline-block';
          } else {
            document.getElementById('codArchivoMobile').value = archivo_generado.codArchivo;
            document.getElementById('url_foto_mobile').value = imgUrl;
            const preview = document.getElementById('preview_mobile');
            preview.src = imgUrl;
            preview.style.display = 'inline-block';
          }
          mostrarNotificacionSegunRespuesta(objetoRespuesta);
        } else {
          if (objetoRespuesta && objetoRespuesta.mensaje) {
            mostrarNotificacionSegunRespuesta(objetoRespuesta);
          } else {
            mostrarNotificacion("error", "Error al subir la imagen");
          }
          inputEl.value = null;
        }
      } catch (error) {
        console.error(error);
        if (typeof LOADER !== 'undefined') LOADER.hideFast();
        mostrarNotificacion("error", "Ocurrió un error al subir la imagen.");
        inputEl.value = null;
      }
    }



    function actualizarEstadoBotonBotones() {
      const tbody = document.getElementById('contenedor_botones');
      const btn = document.getElementById('btn-agregar-boton');
      if (!tbody || !btn) return;

      const totalFilas = tbody.querySelectorAll('.fila-boton').length;
      if (totalFilas >= 2) {
        btn.disabled = true;
        btn.classList.add('disabled');
        btn.title = 'Se ha alcanzado el límite máximo de 2 botones para el hero.';
      } else {
        btn.disabled = false;
        btn.classList.remove('disabled');
        btn.title = 'Agregar Botón';
      }
    }

    function agregarFilaBoton(texto = '', url = '', clase = 'button button--pink') {
      const tbody = document.getElementById('contenedor_botones');
      const totalFilas = tbody.querySelectorAll('.fila-boton').length;
      if (totalFilas >= 2) {
        alerta("Solo se permite un máximo de 2 botones para el hero.");
        actualizarEstadoBotonBotones();
        return;
      }

      const emptyRow = document.getElementById('fila_sin_botones');
      if (emptyRow) emptyRow.style.display = 'none';

      const clone = document.getElementById('tpl-fila-boton').content.cloneNode(true);

      const inputTexto = clone.querySelector('input[name="botones_texto[]"]');
      const inputUrl = clone.querySelector('input[name="botones_url[]"]');
      const selectClase = clone.querySelector('select[name="botones_clase[]"]');

      if (texto && inputTexto) inputTexto.value = texto;
      if (url && inputUrl) inputUrl.value = url;
      if (clase && selectClase) selectClase.value = clase;

      tbody.appendChild(clone);
      actualizarEstadoBotonBotones();
      tbody.lastElementChild.querySelector('input[name="botones_texto[]"]')?.focus();
    }

    function eliminarFilaBoton(btn) {
      const tr = btn.closest('.fila-boton');
      if (tr) {
        const tbody = tr.parentNode;
        tr.remove();

        const emptyRow = document.getElementById('fila_sin_botones');
        if (emptyRow && tbody.querySelectorAll('.fila-boton').length === 0) {
          emptyRow.style.display = '';
        }
        actualizarEstadoBotonBotones();
      }
    }

    function clickGuardar() {
      const totalBotones = document.querySelectorAll('#contenedor_botones .fila-boton').length;
      if (totalBotones > 2) {
        alerta("Solo se permite un máximo de 2 botones para el hero.");
        return;
      }

      // 1. Sincronizar CKEditor con el textarea nativo
      if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.descripcion) {
        CKEDITOR.instances.descripcion.updateElement();
      }

      @if ($hero->codigo_unico === 'seleccion_oficial')
        const codDesktop = document.getElementById('codArchivoDesktop').value;
        if (!codDesktop) {
          alerta("La imagen de fondo para Desktop es obligatoria.");
          return;
        }
      @endif

      confirmarConMensaje('Confirmación', '¿Deseas guardar los cambios de este Hero?', 'warning', function() {
        document.getElementById('form_hero').submit();
      });
    }

    function onChangeActivo(name, value, extra) {
      const el = document.getElementById('activo_texto');
      if (el) {
        el.textContent = (parseInt(value, 10) === 1) ? 'HABILITADO' : 'INHABILITADO';
      }
    }
  </script>
@endsection
