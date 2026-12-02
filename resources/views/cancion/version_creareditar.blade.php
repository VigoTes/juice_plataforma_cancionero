@extends('Layout.Plantilla')

@section('titulo')
  {{ $title }}
@endsection

@php
  $limite_mb = min($peso_maximo_audio_mb, $limite_php_mb);
  $es_principal = (int) old('es_principal', $version->es_principal ?? 0);
  $visible = (int) old('visible', $version->visible ?? 1);
@endphp

@section('contenido')
  @include('Layout.MensajeEmergenteDatos')

  <div class="my-2">
    <a href="{{ route('cancion.editar', $cancion->codCancion) }}#versiones" class="btn btn-sm btn-outline-secondary">
      <i class="fas fa-arrow-left"></i> Volver a {{ $cancion->titulo }}
    </a>
  </div>

  <form method="POST" action="{{ $action }}" id="form_version" name="form_version" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="codVersion" value="{{ $version->codVersion }}">
    <input type="hidden" name="duracion_seg" id="duracion_seg" value="{{ old('duracion_seg', $version->duracion_seg) }}">
    {{-- Forma de onda del MP3 nuevo, calculada en el navegador; solo se usa si se sube un archivo --}}
    <input type="hidden" name="onda" id="onda" value="">

    <div class="row">
      <div class="col-12 col-lg-8 col-xl-6">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">{{ $title }}</h3>
          </div>
          <div class="card-body">

            <div class="mb-3">
              <label for="archivo" class="mb-0 font-weight-bold">
                {{ $version->existe() ? 'Reemplazar MP3 (opcional):' : 'Archivo MP3:' }}
              </label>
              <input type="file" class="form-control-file" id="archivo" name="archivo" accept=".mp3,audio/mpeg">
              <small class="text-muted d-block">
                Solo MP3, máximo {{ $limite_mb }} MB.
                @if ($limite_php_mb < $peso_maximo_audio_mb)
                  <span class="text-danger">
                    El servidor solo acepta {{ $limite_php_mb }} MB: sube upload_max_filesize y post_max_size en php.ini
                    para llegar a {{ $peso_maximo_audio_mb }} MB.
                  </span>
                @endif
              </small>
              <audio id="audio_preview" controls preload="metadata" class="mt-2 w-100"
                src="{{ $version->existe() ? $version->getUrlAudio() : '' }}" style="{{ $version->existe() ? '' : 'display:none' }}"></audio>
              <small class="text-muted" id="duracion_texto">
                @if ($version->getDuracionTexto())
                  Duración: {{ $version->getDuracionTexto() }}
                @endif
              </small>
            </div>

            <div class="row">
              <div class="col-12 col-sm-8 mb-3">
                <label for="nombre" class="mb-0 font-weight-bold">Nombre de la versión:</label>
                <input type="text" class="form-control" id="nombre" name="nombre" maxlength="150"
                  value="{{ old('nombre', $version->nombre) }}" placeholder="Ej: Demo voz y guitarra, Versión final">
              </div>
              <div class="col-12 col-sm-4 mb-3">
                <label for="fecha_grabacion" class="mb-0 font-weight-bold">Grabada el:</label>
                <input type="date" class="form-control" id="fecha_grabacion" name="fecha_grabacion"
                  value="{{ old('fecha_grabacion', $version->fecha_grabacion) }}">
              </div>

              <div class="col-12 mb-3">
                <label for="descripcion" class="mb-0 font-weight-bold">Qué cambia en esta versión:</label>
                <input type="text" class="form-control" id="descripcion" name="descripcion" maxlength="500"
                  value="{{ old('descripcion', $version->descripcion) }}" placeholder="Ej: Primera grabación en casa, con otra letra en el segundo verso">
              </div>

              <div class="col-4 mb-3">
                <label for="orden" class="mb-0 font-weight-bold">Orden:</label>
                <input type="number" class="form-control" id="orden" name="orden" min="0" value="{{ old('orden', $version->orden) }}">
              </div>
              <div class="col-8 mb-3 pt-4">
                <input type="hidden" name="es_principal" value="0">
                <div class="custom-control custom-switch">
                  <input type="checkbox" class="custom-control-input" id="es_principal" name="es_principal" value="1"
                    @if ($es_principal == 1) checked @endif>
                  <label class="custom-control-label" for="es_principal">Principal (suena al abrir la canción)</label>
                </div>
                <input type="hidden" name="visible" value="0">
                <div class="custom-control custom-switch mt-1">
                  <input type="checkbox" class="custom-control-input" id="visible" name="visible" value="1" @if ($visible == 1) checked @endif>
                  <label class="custom-control-label" for="visible">Visible en la web</label>
                </div>
              </div>
            </div>

          </div>
          <div class="card-footer text-right">
            <button type="button" class="btn btn-primary" onclick="clickGuardar()">
              <i class="fas {{ $version->existe() ? 'fa-save' : 'fa-upload' }}"></i>
              {{ $version->existe() ? 'Guardar cambios' : 'Subir versión' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </form>
@endsection

@section('script')
  <script>
    $(document).ready(function() {
      LOADER.hideFast();
    });

    const LIMITE_MB = {{ $limite_mb }};
    const ES_NUEVA = {{ $version->existe() ? 'false' : 'true' }};
    const inputArchivo = document.getElementById('archivo');
    const audio = document.getElementById('audio_preview');

    /* Al elegir el MP3: validar, escucharlo y calcular su duración */
    inputArchivo.addEventListener('change', function() {
      const archivo = this.files[0];
      if (!archivo) return;

      if (!/\.mp3$/i.test(archivo.name)) {
        alerta("El archivo debe ser un MP3.");
        this.value = null;
        return;
      }
      if (archivo.size > LIMITE_MB * 1024 * 1024) {
        alerta("El MP3 pesa " + (archivo.size / 1024 / 1024).toFixed(1) + " MB y el máximo es " + LIMITE_MB + " MB.");
        this.value = null;
        return;
      }

      audio.src = URL.createObjectURL(archivo);
      audio.style.display = '';
      document.getElementById('duracion_seg').value = '';
      calcularOnda(archivo);

      // Sugerir el nombre a partir del archivo si aún no se escribió uno
      const inputNombre = document.getElementById('nombre');
      if (inputNombre.value.trim() === '') {
        inputNombre.value = archivo.name.replace(/\.mp3$/i, '').replace(/[_-]+/g, ' ').trim();
      }
    });

    audio.addEventListener('loadedmetadata', function() {
      if (!isFinite(audio.duration) || inputArchivo.files.length === 0) return;
      const segundos = Math.round(audio.duration);
      document.getElementById('duracion_seg').value = segundos;
      document.getElementById('duracion_texto').textContent =
        'Duración: ' + Math.floor(segundos / 60) + ':' + String(segundos % 60).padStart(2, '0');
    });

    /* Forma de onda para el reproductor público: 200 picos de 0 a 100.
       Si el navegador no puede decodificar el MP3, el servidor la intenta con ffmpeg. */
    const PUNTOS_ONDA = 200;
    let ondaEnCurso = null;

    function calcularOnda(archivo) {
      const inputOnda = document.getElementById('onda');
      inputOnda.value = '';
      const Contexto = window.AudioContext || window.webkitAudioContext;
      if (!Contexto) return;

      ondaEnCurso = archivo.arrayBuffer().then(function(buffer) {
        const contexto = new Contexto();
        return contexto.decodeAudioData(buffer).finally(function() {
          contexto.close();
        });
      }).then(function(sonido) {
        if (inputArchivo.files[0] !== archivo) return; // eligieron otro archivo mientras tanto
        const canales = [];
        for (let c = 0; c < sonido.numberOfChannels; c++) canales.push(sonido.getChannelData(c));
        const total = canales[0].length;
        const tramo = total / PUNTOS_ONDA;
        const paso = Math.max(1, Math.floor(tramo / 400)); // no hace falta leer cada muestra
        const picos = [];
        for (let i = 0; i < PUNTOS_ONDA; i++) {
          const desde = Math.floor(i * tramo);
          const hasta = Math.min(total, Math.floor((i + 1) * tramo));
          let suma = 0;
          let n = 0;
          for (let j = desde; j < hasta; j += paso) {
            let v = 0;
            for (let c = 0; c < canales.length; c++) v += canales[c][j];
            v /= canales.length;
            suma += v * v;
            n++;
          }
          picos.push(Math.sqrt(suma / Math.max(1, n)));
        }
        const mayor = Math.max.apply(null, picos) || 1;
        inputOnda.value = JSON.stringify(picos.map(function(p) {
          return Math.round(p / mayor * 100);
        }));
      }).catch(function() {
        inputOnda.value = '';
      }).finally(function() {
        ondaEnCurso = null;
      });
    }

    function validarFormulario() {
      limpiarEstilos(['nombre', 'archivo']);
      let msj = "";

      if (ES_NUEVA && inputArchivo.files.length === 0) {
        inputArchivo.classList.add('form-control-undefined');
        return "Elige el archivo MP3 de esta versión.";
      }

      msj = validarTamañoMaximoYNulidad(msj, 'nombre', 150, 'Nombre de la versión');
      return msj;
    }

    function clickGuardar() {
      const msj = validarFormulario();
      if (msj != '') {
        alerta(msj);
        return;
      }
      LOADER.show(inputArchivo.files.length ? "Subiendo MP3..." : "Guardando...");
      // Si la onda aún se está calculando, se espera a que termine antes de enviar
      Promise.resolve(ondaEnCurso).finally(function() {
        document.form_version.submit();
      });
    }
  </script>
@endsection
