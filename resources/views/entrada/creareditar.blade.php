@extends('Layout.Plantilla')

@section('titulo')
  {{ $title }}
@endsection

@section('contenido')
  @include('Layout.MensajeEmergenteDatos')

  <form method = "POST" action = "{{ $action }}" id="form_entrada" name="form_entrada" enctype="multipart/form-data">
    <input type="hidden" name="codEntrada" id="codEntrada" value="{{ $entrada->codEntrada }}">
    @csrf

    <div class="row">

      <!-- COLUMNA IZQUIERDA (Contenido) -->
      <div class="col-12 col-md-6">
        <div class="card">
          <div class="card-header ui-sortable-handle" style="cursor: move;">
            <div class="d-flex flex-row">
              <h3 class="card-title">{{ $title }} - Información General</h3>
            </div>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-12 col-sm-9 mb-3">
                <label for="tipo" class="mb-0 font-weight-bold">Tipo de Entrada:</label>
                <select class="form-control" name="tipo" id="tipo">
                  <option value="">Seleccione</option>
                  @foreach ($tipos_entrada as $value => $label)
                    <option value="{{ $value }}" @if ($entrada->tipo == $value) selected @endif>
                      {{ $label }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-12 col-sm-3">
                <label class="mb-0 font-weight-bold" for="activo">Estado:</label>
                <div class="mt-1">
                  @php
                    $activoInicial = old('activo', is_null($entrada->activo) ? 1 : (int) $entrada->activo);
                  @endphp
                  @include('ComponentesUI.marac_toggle', [
                      'seccion' => 'html',
                      'name' => 'activo',
                      'initial_int_value' => $activoInicial,
                      'on_change_function_name' => 'onChangeActivoEntrada',
                      'extra' => '',
                  ])
                  <small id="activo_texto" class="text-muted d-block mt-1">
                    {{ (int) $activoInicial === 1 ? 'HABILITADO' : 'INHABILITADO' }}
                  </small>
                </div>
              </div>

              <!-- TÍTULO / DENOMINACIÓN -->
              <div class="col-12 col-sm-9 mb-3" id="container-titulo" style="display: none;">
                <label for="titulo" class="mb-0 font-weight-bold" id="label-titulo">Nombre:</label>
                <input type="text" class="form-control" id="titulo" name="titulo" value="{{ $entrada->titulo }}" placeholder="">
              </div>

              <!-- AÑO (edición pasada o convocatoria) -->
              <div class="col-12 col-sm-3 mb-3" id="container-anio" style="display: none;">
                <label for="anio" class="mb-0 font-weight-bold" id="label-anio">Año de la Edición:</label>
                <input type="number" class="form-control" id="anio" name="anio" value="{{ $entrada->anio }}" placeholder="Ej: 2025" min="2000" max="2100">
              </div>

              <!-- ORDEN -->
              <div class="col-12 col-sm-3 mb-3" id="container-orden" style="display: none;">
                <label for="orden" class="mb-0 font-weight-bold" id="label-orden">Orden:</label>
                <input type="number" class="form-control" id="orden" name="orden" value="{{ old('orden', $entrada->orden ?? 0) }}" placeholder="Ej: 1" min="0">
              </div>

              <!-- DESCRIPCIÓN -->
              <div class="col-12 mb-3" id="container-descripcion" style="display: none;">
                <div class="d-flex align-items-center mb-1">
                  <label for="descripcion" class="mb-0 font-weight-bold" id="label-descripcion">Descripción:</label>
                  @include('ComponentesUI.contador_caracteres', [
                    'target' => 'descripcion',
                    'min' => 150,
                    'max' => 250,
                  ])
                </div>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="5" placeholder="">{{ $entrada->descripcion }}</textarea>
                <small class="form-text text-muted" id="help-descripcion" style="display: none;"></small>
              </div>

              <!-- CATEGORÍAS (Selección Oficial) -->
              <div class="col-12 mb-3" id="container-categorias" style="display: none;">
                <div class="d-flex align-items-center mb-2">
                  <label class="mb-0 font-weight-bold">Categorías Oficiales:</label>
                  <button type="button" class="btn btn-sm btn-primary ml-auto" onclick="agregarCategoria()">
                    <i class="fas fa-plus"></i> Agregar Categoría
                  </button>
                </div>
                <div class="table-container table-responsive">
                  <table class="table table-sm table-hover table-bordered mb-0" id="tabla-categorias">
                    <thead class="thead-dark">
                      <tr>
                        <th class="text-center" style="width: 70px;">Orden</th>
                        <th>Nombre de la Categoría <small class="font-weight-normal">(máx. 50 caracteres por categoría)</small></th>
                        <th class="text-center" style="width: 70px;">Opciones</th>
                      </tr>
                    </thead>
                    <tbody id="tbody-categorias">
                      @foreach ($categorias ?? [] as $k => $c)
                        @include('entrada.inv_fila_categoria', [
                          'orden' => old('categorias_orden')[$k] ?? ($loop->iteration),
                          'categoria' => $c,
                        ])
                      @endforeach
                      <tr id="empty-row-categorias" style="{{ !empty($categorias) ? 'display: none;' : '' }}">
                        <td colspan="3" class="text-center py-3 text-muted">
                          No hay categorías asignadas aún.<br>
                          <small>Haz clic en "Agregar Categoría" para empezar.</small>
                        </td>
                      </tr>
                    </tbody>
                  </table>

                  <template id="tpl-fila-categoria">
                    @include('entrada.inv_fila_categoria', [
                      'orden' => 1,
                      'categoria' => '',
                    ])
                  </template>
                </div>
                <small class="form-text text-muted mt-1">Cada categoría se mostrará como un elemento de lista en la sección "Nuestras categorías".</small>
              </div>

            </div>

          </div>
        </div>
      </div>

      <!-- COLUMNA DERECHA (Configuración) -->
      <div class="col-12 col-md-6">
        <div class="card">
          <div class="card-header ui-sortable-handle" style="cursor: move;">
            <div class="d-flex flex-row">
              <h3 class="card-title">Datos Adicionales</h3>
            </div>
          </div>
          <div class="card-body">
            <div class="row">

              <div class="col-12 mb-3" id="container-url_foto" style="display: none;">
                <label for="url_foto" class="mb-0">URL Foto:</label>
                <div class="d-flex flex-row">
                  <input type="text" name="url_foto" class="form-control" id="url_foto" value="{{ $entrada->url_foto }}"
                    placeholder="URL Foto">
                  <label type="button" class="d-block btn btn-primary mb-0 ml-2" for="foto_subir" title="Subir Imagen">
                    <i class="fas fa-upload"></i>
                  </label>
                  <input type="file" id="foto_subir" onchange="onChangeFoto()" class="d-none" accept="image/*">
                  <input type="hidden" name="codArchivoFoto" id="codArchivoFoto" value="{{ $entrada->codArchivoFoto }}">
                </div>
                <div class="d-flex justify-content-between mt-1">
                  <small class="text-muted" id="help-foto-limites">Máximo 500KB y 1000x1000 px.</small>
                  <small class="text-muted">¿Tu imagen pesa más? <a href="https://squoosh.app/" target="_blank">Comprímela aquí</a>.</small>
                </div>
                <div class="mt-2 text-center">
                  <img id="entrada_preview" class="entrada_preview img-fluid img-thumbnail" src="{{ $entrada->url_foto }}" alt="Preview"
                    style="display: {{ $entrada->url_foto ? 'inline-block' : 'none' }}; max-height: 150px;">
                </div>
              </div>

              <!-- DATOS JSON (para tipos dinámicos) -->
              <div class="col-12 mb-3" id="container-datos_json" style="display: none;">
                <label for="datos_json" class="mb-0 font-weight-bold">Datos Adicionales (JSON para categorías / estadísticas):</label>
                <small class="form-text text-muted mb-2">Ingresa un arreglo de objetos JSON válido.</small>
                <textarea class="form-control text-monospace" id="datos_json" name="datos_json" rows="8" placeholder='[{"etiqueta": "Dato", "valor": "123"}]'>{{ $entrada->datos_json ? json_encode($entrada->datos_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '' }}</textarea>
              </div>

            </div>
          </div>
        </div>

        <!-- ENLACES DE LA CONVOCATORIA (Bases y Postulación) -->
        <div class="card" id="container-convocatoria" style="display: none;">
          <div class="card-header d-flex align-items-center">
            <h5 class="mb-0">Enlaces de la Convocatoria</h5>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-12 mb-3">
                <label for="url_bases" class="mb-0 font-weight-bold">URL de las Bases:</label>
                <small class="form-text text-muted mb-1">Enlace a documento o PDF con las bases (Botón "Conoce nuestras bases").</small>
                <input type="text" class="form-control" id="url_bases" name="url_bases"
                  value="{{ old('url_bases', $entrada->getUrlBases()) }}" placeholder="https://drive.google.com/... o https://ejemplo.com/bases.pdf">
              </div>
              <div class="col-12 mb-2">
                <label for="url_postulacion" class="mb-0 font-weight-bold">URL de Postulación / Formulario:</label>
                <small class="form-text text-muted mb-1">Enlace directo al formulario de postulación (Botón "Postula").</small>
                <input type="text" class="form-control" id="url_postulacion" name="url_postulacion"
                  value="{{ old('url_postulacion', $entrada->getUrlPostulacion()) }}" placeholder="https://forms.gle/... o #contacto">
              </div>
            </div>
          </div>
        </div>

        <!-- ENLACES DE SELECCIÓN OFICIAL (Formulario y FilmFreeWay) -->
        <div class="card" id="container-seleccion_oficial" style="display: none;">
          <div class="card-header d-flex align-items-center">
            <h5 class="mb-0">Enlaces de Postulación (Selección Oficial)</h5>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-12 mb-3">
                <label for="url_formulario" class="mb-0 font-weight-bold">URL Formulario:</label>
                <small class="form-text text-muted mb-1">Enlace al formulario de postulación (Botón "Postula Formulario").</small>
                <input type="text" class="form-control" id="url_formulario" name="url_formulario"
                  value="{{ old('url_formulario', $entrada->getUrlFormulario()) }}" placeholder="https://forms.gle/... o #contacto">
              </div>
              <div class="col-12 mb-2">
                <label for="url_filmfreeway" class="mb-0 font-weight-bold">URL FilmFreeWay:</label>
                <small class="form-text text-muted mb-1">Enlace a la página de FilmFreeWay (Botón "Postula FilmFreeWay").</small>
                <input type="text" class="form-control" id="url_filmfreeway" name="url_filmfreeway"
                  value="{{ old('url_filmfreeway', $entrada->getUrlFilmfreeway()) }}" placeholder="https://filmfreeway.com/...">
              </div>
            </div>
          </div>
        </div>

        <!-- BURBUJAS INFORMATIVAS (Edición Actual) -->
        <div class="card" id="container-burbujas" style="display: none;">
          <div class="card-header d-flex align-items-center">
            <h5 class="mb-0">Burbujas asignadas a esta Edición</h5>
          </div>
          <div class="card-body p-0">
            <div class="table-container table-responsive">
              <table class="table table-sm table-hover table-bordered mb-0">
                <thead class="thead-dark">
                  <tr>
                    <th class="text-center" style="width: 70px;">Orden</th>
                    <th style="width: 160px;">Burbuja</th>
                    <th>Texto / Contenido</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="text-center align-middle">
                      <input type="number" class="form-control form-control-sm text-center" value="1" readonly style="width: 55px; margin: 0 auto;">
                    </td>
                    <td class="align-middle">
                      Ubicación
                    </td>
                    <td class="align-middle">
                      <input type="text" class="form-control form-control-sm" id="burbuja_ubicacion" name="burbuja_ubicacion" value="{{ $entrada->getBurbujaUbicacion() }}" placeholder="Ej: Trujillo, Perú">
                    </td>
                  </tr>
                  <tr>
                    <td class="text-center align-middle">
                      <input type="number" class="form-control form-control-sm text-center" value="2" readonly style="width: 55px; margin: 0 auto;">
                    </td>
                    <td class="align-middle">
                      Fechas
                    </td>
                    <td class="align-middle">
                      <input type="text" class="form-control form-control-sm" id="burbuja_fechas" name="burbuja_fechas" value="{{ $entrada->getBurbujaFechas() }}" placeholder="Ej: 4 al 8 noviembre">
                    </td>
                  </tr>
                  <tr>
                    <td class="text-center align-middle">
                      <input type="number" class="form-control form-control-sm text-center" value="3" readonly style="width: 55px; margin: 0 auto;">
                    </td>
                    <td class="align-middle">
                      Lugar
                    </td>
                    <td class="align-middle">
                      <input type="text" class="form-control form-control-sm" id="burbuja_lugar" name="burbuja_lugar" value="{{ $entrada->getBurbujaLugar() }}" placeholder="Ej: Centro Cultural Cine Chimú">
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div class="card-footer">
            <small class="text-muted d-block mb-2">Fechas exactas del festival: no se muestran en la web, las usa Google para mostrar el evento en sus resultados.</small>
            <div class="row">
              <div class="col-sm-6">
                <label for="fecha_inicio" class="mb-1">Fecha de inicio:</label>
                <input type="date" class="form-control form-control-sm" id="fecha_inicio" name="fecha_inicio" value="{{ $entrada->getFechaInicio() }}">
              </div>
              <div class="col-sm-6">
                <label for="fecha_fin" class="mb-1">Fecha de fin:</label>
                <input type="date" class="form-control form-control-sm" id="fecha_fin" name="fecha_fin" value="{{ $entrada->getFechaFin() }}">
              </div>
            </div>
          </div>
        </div>

        <!-- ESTADÍSTICAS DE IMPACTO (Edición Pasada / Selección Oficial) -->
        <div class="card" id="container-stats" style="display: none;">
          <div class="card-header d-flex align-items-center">
            <h5 class="mb-0" id="label-stats-title">Estadísticas asignadas a esta Edición</h5>
            <small class="text-muted ml-2">(Máximo 4)</small>
            <button type="button" class="btn btn-sm btn-primary ml-auto" id="btn-agregar-stat" onclick="agregarEstadistica()">
              <i class="fas fa-plus"></i> Agregar Dato
            </button>
          </div>
          <div class="card-body p-0">
            <div class="table-container table-responsive">
              <table class="table table-sm table-hover table-bordered mb-0" id="tabla-estadisticas">
                <thead class="thead-dark">
                  <tr>
                    <th class="text-center" style="width: 70px;">Orden</th>
                    <th style="width: 140px;">Cifra / Valor</th>
                    <th>Nombre / Etiqueta</th>
                    <th class="text-center" style="width: 80px;">Opciones</th>
                  </tr>
                </thead>
                <tbody id="tbody-estadisticas">
                  @foreach ($datos as $st)
                    @include('entrada.inv_fila_estadistica', [
                      'orden' => $st['orden'] ?? $loop->iteration,
                      'valor' => $st['valor'] ?? '',
                      'etiqueta' => $st['etiqueta'] ?? '',
                    ])
                  @endforeach
                  <tr id="empty-row-stats" style="{{ !empty($datos) ? 'display: none;' : '' }}">
                    <td colspan="4" class="text-center py-3 text-muted">
                      No hay estadísticas asignadas a esta edición aún.<br>
                      <small>Haz clic en "Agregar Dato" para empezar.</small>
                    </td>
                  </tr>
                </tbody>
              </table>

              <template id="tpl-fila-estadistica">
                @include('entrada.inv_fila_estadistica', [
                  'orden' => 1,
                  'valor' => '',
                  'etiqueta' => '',
                ])
              </template>
            </div>
          </div>
        </div>
      </div>

    </div>

    {{-- FOTOS DE GALERÍA (Para Edición Actual y Ediciones Pasadas) --}}
    <div class="row">
      <div class="col-12">
        @if($entrada->codEntrada)
          @include('entrada.inv_fotos', ['fotos' => $entrada->fotos])
        @else
          <div class="card mt-3 border-primary" id="container-fotos" style="display: none;">
            <div class="card-header d-flex align-items-center">
              <h5 class="mb-0">Fotos asignadas a esta Edición</h5>
            </div>
            <div class="card-body">
              <div class="alert alert-info mb-0">
                <i class="fas fa-info-circle"></i> Guarda esta edición por primera vez para poder asignarle y ordenar fotos para su galería.
              </div>
            </div>
          </div>
        @endif
      </div>
    </div>

    <!-- BLOQUE 3: ACCIONES -->
    <div class="row mt-2">
      <div class="col-12">
        <div class="card">
          <div class="card-body py-3 d-flex justify-content-end align-items-center">
            <button type="button" class="btn btn-success ml-auto" id="btnGuardar" onclick="clickGuardar()">
              <i class='fas fa-save'></i> Guardar
            </button>
          </div>
        </div>
      </div>
    </div>
    <div class="text-left mt-3">
      <a href="{{ route('entrada.listar') }}" class='btn btn-info'>
        <i class="fas fa-arrow-left"></i> Regresar al listado
      </a>
    </div>
  </form>
@endsection
@section('script')
  <script>
    @include('ComponentesUI.AsyncFileJS')
    
    const CONFIG_LIMITES_FOTO = {
      asesor:             { max_w: 800,  max_h: 800,  max_kb: 500 },
      jurado:             { max_w: 800,  max_h: 800,  max_kb: 500 },
      aliado:             { max_w: 1500, max_h: 1500, max_kb: 500 },
      default:            { max_w: 1000, max_h: 1000, max_kb: 500 }
    };

    function obtenerConfigFoto(tipo) {
      return CONFIG_LIMITES_FOTO[tipo] || CONFIG_LIMITES_FOTO.default;
    }

    async function onChangeFoto() {
      let files = document.getElementById('foto_subir').files;
      
      if (files.length > 0) {
        let file = files[0];
        let tipo = $('#tipo').val();
        let confFoto = obtenerConfigFoto(tipo);
        
        // --- VALIDACIONES DE IMAGEN  ---
        // Peso (Máx según tipo, ej: 500KB)
        if (file.size > confFoto.max_kb * 1024) {
          alerta("El peso de la imagen excede el límite permitido de " + confFoto.max_kb + "KB. <br><small>¿Tu imagen pesa más? <a href='https://squoosh.app/' target='_blank'>Comprímela aquí</a>.</small>");
          document.getElementById('foto_subir').value = null;
          return;
        }

        // Dimensiones máximas (según tipo: 800x800 o 1000x1000 px)
        try {
          let img = new Image();
          img.src = URL.createObjectURL(file);
          
          await new Promise((resolve, reject) => {
            img.onload = () => resolve();
            img.onerror = () => reject("Error al procesar la imagen.");
          });

          if (img.width > confFoto.max_w || img.height > confFoto.max_h) {
            alerta("Las dimensiones de la imagen superan el máximo permitido (" + confFoto.max_w + "x" + confFoto.max_h + " px). Dimensiones actuales: " + img.width + "x" + img.height + " px.");
            document.getElementById('foto_subir').value = null;
            return;
          }
        } catch (error) {
          alerta(error);
          document.getElementById('foto_subir').value = null;
          return;
        }
        
        let ruta = "{{ route('archivo_general.cargar_unico') }}";
        let data = {
          codigo_origen: "entrada__codArchivoFoto",
          _token: '{{ csrf_token() }}'
        };
        let name = "archivo_cargado";
        
        $(".loader").fadeIn("slow");
        
        try {
          let response = await async_sendPostWithFiles(ruta, data, name, files);
          let objetoRespuesta = JSON.parse(response);
          
          $(".loader").fadeOut("slow");
          
          if (objetoRespuesta && objetoRespuesta.ok == '1') {
            let archivo_generado = objetoRespuesta.datos;
            document.getElementById('codArchivoFoto').value = archivo_generado.codArchivo;
            
            let urlTemplate = "{{ route('archivo_general.img', 'SECRET_PLACEHOLDER') }}";
            let imgUrl = urlTemplate.replace('SECRET_PLACEHOLDER', archivo_generado.secret_code);
            
            document.getElementById('url_foto').value = imgUrl;
            let preview = document.getElementById('entrada_preview');
            preview.src = imgUrl;
            preview.style.display = 'block';
            mostrarNotificacionSegunRespuesta(objetoRespuesta);
          } else {
            if (objetoRespuesta && objetoRespuesta.mensaje) {
              mostrarNotificacionSegunRespuesta(objetoRespuesta);
            } else {
              mostrarNotificacion("error", "Error al subir la imagen");
            }
            document.getElementById('url_foto').value = '';
            document.getElementById('foto_subir').value = null;
          }
        } catch (error) {
          console.error(error);
          $(".loader").fadeOut("slow");
          mostrarNotificacion("error", "Ocurrió un error al subir el archivo.");
          document.getElementById('url_foto').value = '';
          document.getElementById('foto_subir').value = null;
        }
      }
    }

    $(document).ready(function() {
      LOADER.hideFast()

      // Event listener for Tipo
      $('#tipo').on('change', function() {
        mostrarSeccionesTipo($(this).val());
      });

      // trigger on load
      if ($('#tipo').val() != '') {
        mostrarSeccionesTipo($('#tipo').val());
      }
      actualizarEstadoBotonStats();
    });

    const CONFIG_LIMITES_DESCRIPCION = {
      edicion_actual:     { min: 150, max: 250, label: 'Descripción' },
      edicion_pasada:     { min: 150, max: 250, label: 'Descripción' },
      convocatoria_prani: { min: 150, max: 250, label: 'Descripción' },
      asesor:             { min: 150, max: 330, label: 'Descripción del Asesor' },
      jurado:             { min: 150, max: 330, label: 'Descripción del Jurado' }
    };

    function mostrarSeccionesTipo(tipo) {
      $('#container-anio, #container-orden, #container-titulo, #container-descripcion, #container-categorias, #container-burbujas, #container-url_foto, #container-stats, #container-datos_json, #container-fotos, #container-convocatoria, #container-seleccion_oficial').hide();

      let mostrar = ['#container-titulo'];
      if (tipo !== 'seleccion_oficial' && tipo !== 'aliado') {
        mostrar.push('#container-descripcion');
      }

      // Valores predeterminados para descripción y estadísticas
      $('#label-descripcion').text('Descripción:');
      $('#descripcion').attr('placeholder', '');
      $('#descripcion').removeAttr('maxlength');
      $('#help-descripcion').hide();
      $('#label-stats-title').text('Estadísticas asignadas a esta Edición');

      $('#container-titulo').removeClass('col-sm-6 col-sm-9 col-sm-12');
      if (tipo === 'edicion_pasada') {
        $('#container-titulo').addClass('col-sm-6');
      } else {
        $('#container-titulo').addClass('col-sm-9');
      }

      if (tipo === 'edicion_actual') {
        $('#label-titulo').text('Nombre de la Edición Actual:');
        $('#titulo').attr('placeholder', 'Ej: Edición 2026');
        $('#label-anio').text('Año de la Edición Actual:');
        $('#anio').attr('placeholder', 'Ej: 2026');
        mostrar.push('#container-anio', '#container-burbujas', '#container-url_foto', '#container-fotos');
      } else if (tipo === 'edicion_pasada') {
        $('#label-titulo').text('Nombre de la Edición:');
        $('#titulo').attr('placeholder', 'Ej: Edición III');
        $('#label-anio').text('Año de la Edición:');
        $('#anio').attr('placeholder', 'Ej: 2025');
        mostrar.push('#container-anio', '#container-orden', '#container-url_foto', '#container-stats', '#container-fotos');
      } else if (tipo === 'convocatoria_prani') {
        $('#label-titulo').text('Nombre de la Convocatoria:');
        $('#titulo').attr('placeholder', 'Ej: Convocatoria Prani 2026');
        $('#label-anio').text('Año de la Convocatoria:');
        $('#anio').attr('placeholder', 'Ej: 2026');
        mostrar.push('#container-anio', '#container-url_foto', '#container-convocatoria');
      } else if (tipo === 'seleccion_oficial') {
        $('#label-titulo').text('Nombre de la Convocatoria:');
        $('#titulo').attr('placeholder', 'Ej: Convocatoria Selección Oficial');
        $('#label-anio').text('Año de la Convocatoria:');
        $('#anio').attr('placeholder', 'Ej: 2026');
        $('#label-stats-title').text('Estadísticas de la Selección Oficial');
        mostrar.push('#container-anio', '#container-url_foto', '#container-seleccion_oficial', '#container-stats', '#container-categorias');
      } else if (tipo === 'asesor' || tipo === 'jurado') {
        $('#label-titulo').text(tipo === 'asesor' ? 'Nombre del Asesor:' : 'Nombre del Jurado:');
        $('#titulo').attr('placeholder', 'Ej: Nombre y Apellido');
        $('#label-descripcion').text(tipo === 'asesor' ? 'Descripción del Asesor:' : 'Descripción del Jurado:');
        $('#descripcion').attr('placeholder', 'Ej: Director y animador con más de 10 años de experiencia...');
        mostrar.push('#container-url_foto', '#container-orden');
      } else if (tipo === 'aliado') {
        $('#label-titulo').text('Nombre del Aliado:');
        $('#titulo').attr('placeholder', 'Ej: Ministerio de Cultura');
        mostrar.push('#container-url_foto', '#container-orden');
      }

      if (mostrar.length > 0) {
        $(mostrar.join(', ')).show();
      }

      // Configuración centralizada de límites, ayuda y contador para la descripción
      const confDesc = CONFIG_LIMITES_DESCRIPCION[tipo];
      if (confDesc) {
        $('#descripcion').attr('maxlength', confDesc.max);
        $('#help-descripcion').text(`La descripción debe contener entre ${confDesc.min} y ${confDesc.max} caracteres.`).show();
        if (typeof actualizarContadorCaracteres === 'function') {
          actualizarContadorCaracteres('descripcion', confDesc.min, confDesc.max);
        }
      } else {
        if (typeof actualizarContadorCaracteres === 'function') {
          actualizarContadorCaracteres('descripcion', 0, 0);
        }
      }

      // Actualizar texto de límites de foto según el tipo
      const confFoto = obtenerConfigFoto(tipo);
      $('#help-foto-limites').text(`Máximo ${confFoto.max_kb}KB y ${confFoto.max_w}x${confFoto.max_h} px.`);
    }

    function clickGuardar() {
      msj = validarFormulario();
      if (msj != '') {
        alerta(msj);
        return;
      }

      confirmarConMensaje('Confirmacion', '¿Desea guardar la información?', 'warning', function() {
        document.form_entrada.submit();
      });
    }

    function validarJSON(str) {
        try {
            JSON.parse(str);
            return true;
        } catch (e) {
            return false;
        }
    }

    function validarFormulario() {
      limpiarEstilos(['tipo', 'anio', 'orden', 'titulo', 'descripcion', 'datos_json', 'url_bases', 'url_postulacion', 'url_formulario', 'url_filmfreeway', 'url_foto']);
      document.querySelectorAll('#tbody-categorias input[name="categorias[]"]').forEach(el => el.classList.remove('form-control-undefined'));
      msj = "";

      msj = validarNulidad(msj, 'tipo', 'Tipo de Entrada');
      if (msj != '') return msj;

      let tipo = $('#tipo').val();

      if (['edicion_actual', 'edicion_pasada', 'convocatoria_prani', 'seleccion_oficial'].includes(tipo)) {
        msj = validarNulidad(msj, 'anio', (tipo === 'edicion_actual' || tipo === 'edicion_pasada') ? 'Año de la Edición' : 'Año de la Convocatoria');
        if (msj != '') return msj;
      }

      msj = validarTamañoMaximoYNulidad(msj, 'titulo', 300, 'Título / Denominación');
      if (msj != '') return msj;

      if (tipo === 'seleccion_oficial') {
        const inputsCategorias = Array.from(document.querySelectorAll('#tbody-categorias input[name="categorias[]"]'));
        const tieneCategoria = inputsCategorias.some(input => input.value.trim() !== '');
        if (!tieneCategoria) {
          return "Debe ingresar al menos una Categoría Oficial.";
        }
        msj = validarTamañoMaximoConName(msj, 'categorias[]', 50, 'Categoría');
        if (msj != '') return msj;
      } else if (tipo === 'aliado') {
        // El aliado solo muestra su logo, no lleva descripción
      } else if (CONFIG_LIMITES_DESCRIPCION[tipo]) {
        const conf = CONFIG_LIMITES_DESCRIPCION[tipo];
        msj = validarTamañoRangoYNulidad(msj, 'descripcion', conf.min, conf.max, conf.label);
        if (msj != '') return msj;
      } else {
        msj = validarNulidad(msj, 'descripcion', 'Descripción');
        if (msj != '') return msj;
      }

      // Foto obligatoria para los tipos que la requieren
      if (['convocatoria_prani', 'edicion_actual', 'edicion_pasada', 'asesor', 'jurado', 'seleccion_oficial', 'aliado'].includes(tipo)) {
        msj = validarNulidad(msj, 'url_foto', 'Foto');
        if (msj != '') return msj;
      }

      // Validar estadísticas (máximo 4 para los tipos que las usan, sin mínimo)
      if (['edicion_pasada', 'seleccion_oficial'].includes(tipo)) {
        const totalStats = document.querySelectorAll('#tbody-estadisticas .item-estadistica').length;
        if (totalStats > 4) {
          return "Solo se permite registrar un máximo de 4 estadísticas.";
        }
      }

      return msj;
    }

    function onChangeActivoEntrada(name, value, extra) {
      const el = document.getElementById('activo_texto');
      if (el) {
        el.textContent = (parseInt(value, 10) === 1) ? 'HABILITADO' : 'INHABILITADO';
      }
    }

    function actualizarEstadoBotonStats() {
      const tbody = document.getElementById('tbody-estadisticas');
      const btn = document.getElementById('btn-agregar-stat');
      if (!tbody || !btn) return;

      const totalFilas = tbody.querySelectorAll('.item-estadistica').length;
      if (totalFilas >= 4) {
        btn.disabled = true;
        btn.classList.add('disabled');
        btn.title = 'Se ha alcanzado el límite máximo de 4 estadísticas.';
      } else {
        btn.disabled = false;
        btn.classList.remove('disabled');
        btn.title = 'Agregar estadística';
      }
    }

    function agregarEstadistica(valor = '', etiqueta = '', orden = null) {
      const tbody = document.getElementById('tbody-estadisticas');
      const totalFilas = tbody.querySelectorAll('.item-estadistica').length;
      if (totalFilas >= 4) {
        alerta("Solo se permite un máximo de 4 estadísticas.");
        actualizarEstadoBotonStats();
        return;
      }

      const emptyRow = document.getElementById('empty-row-stats');
      if (emptyRow) emptyRow.style.display = 'none';

      const ordenInputs = Array.from(tbody.querySelectorAll('.stat-orden'));
      const maxOrden = ordenInputs.reduce((max, input) => Math.max(max, parseInt(input.value, 10) || 0), 0);
      const nextOrden = orden ?? (maxOrden + 1);

      const clone = document.getElementById('tpl-fila-estadistica').content.cloneNode(true);
      clone.querySelector('.stat-orden').value = nextOrden;

      const inputValor = clone.querySelector('input[name="stats_valor[]"]');
      const inputEtiqueta = clone.querySelector('input[name="stats_etiqueta[]"]');
      if (valor) inputValor.value = valor;
      if (etiqueta) inputEtiqueta.value = etiqueta;

      tbody.appendChild(clone);
      actualizarEstadoBotonStats();
      tbody.lastElementChild.querySelector('input[name="stats_valor[]"]')?.focus();
    }

    function eliminarEstadistica(btn) {
      const tr = btn.closest('.item-estadistica');
      if (tr) {
        const tbody = tr.parentNode;
        tr.remove();

        const emptyRow = document.getElementById('empty-row-stats');
        if (emptyRow && tbody.querySelectorAll('.item-estadistica').length === 0) {
          emptyRow.style.display = '';
        }
        actualizarEstadoBotonStats();
      }
    }

    function agregarCategoria(categoria = '', orden = null) {
      const tbody = document.getElementById('tbody-categorias');
      if (!tbody) return;

      const emptyRow = document.getElementById('empty-row-categorias');
      if (emptyRow) emptyRow.style.display = 'none';

      const ordenInputs = Array.from(tbody.querySelectorAll('.categoria-orden'));
      const maxOrden = ordenInputs.reduce((max, input) => Math.max(max, parseInt(input.value, 10) || 0), 0);
      const nextOrden = orden ?? (maxOrden + 1);

      const tpl = document.getElementById('tpl-fila-categoria');
      if (!tpl) return;
      const clone = tpl.content.cloneNode(true);
      const inputOrden = clone.querySelector('.categoria-orden');
      if (inputOrden) inputOrden.value = nextOrden;

      const inputCategoria = clone.querySelector('input[name="categorias[]"]');
      if (categoria && inputCategoria) inputCategoria.value = categoria;

      tbody.appendChild(clone);
      tbody.lastElementChild.querySelector('input[name="categorias[]"]')?.focus();
    }

    function eliminarCategoria(btn) {
      const tr = btn.closest('.item-categoria');
      if (tr) {
        const tbody = tr.parentNode;
        tr.remove();

        const emptyRow = document.getElementById('empty-row-categorias');
        if (emptyRow && tbody.querySelectorAll('.item-categoria').length === 0) {
          emptyRow.style.display = '';
        }
      }
    }
  </script>
@endsection

@section('estilos')
  <style>
    .text-monospace { font-family: monospace; }
  </style>
@endsection
