@extends('public.layout', ['sin_indexar' => $es_vista_previa])

@php
  use App\Utils\Configuracion;

  $versiones = $cancion->versionesVisibles;
  $resena_html = $cancion->esPublicada() ? $cancion->getResenaHtml() : '';
  $enlaces = $cancion->esPublicada() ? $cancion->enlaces : collect();
  $estrofas = $cancion->getEstrofas();
  $lineas_cita = $cancion->getLineasCita();
  $creditos = $cancion->getCreditos();

  // Pestañas que existen para esta canción, en orden
  $pestanas = [];
  if ($resena_html !== '') $pestanas['sobre'] = 'Sobre la canción';
  // Letra y acordes van en la misma pestaña, con un botón para ver los acordes
  $hay_acordes = (bool) $cancion->acordes;
  if (count($estrofas) > 0 || $hay_acordes) $pestanas['letra'] = $hay_acordes ? 'Letra y acordes' : 'Letra';
  $pestana_inicial = array_key_first($pestanas);

  $hay_ficha = count($lineas_cita) > 0 || count($creditos) > 0 || $cancion->tonalidad || $cancion->fecha_lanzamiento;
  $hay_seccion = count($pestanas) > 0 || $hay_ficha;

  $titulo_pagina = $cancion->titulo . ' — ' . Configuracion::nombreArtista;
@endphp

@section('titulo_pagina', $titulo_pagina)
@section('descripcion', $cancion->getDescripcionParaCompartir())
@section('og_tipo', 'music.song')

@if ($cancion->portada)
  @section('fondo', $cancion->getUrlPortada())
  @section('og_imagen', $cancion->getUrlPortada())
  @section('precargas')
    <link rel="preload" as="image" href="{{ $cancion->getUrlPortada() }}">
  @endsection
@endif

@section('datos_estructurados')
  <script type="application/ld+json">{!! json_encode(array_filter([
      '@context' => 'https://schema.org',
      '@type' => 'MusicComposition',
      'name' => $cancion->titulo,
      'url' => $cancion->getUrlPublica(),
      'composer' => ['@type' => 'MusicGroup', 'name' => Configuracion::nombreArtista],
      'musicalKey' => $cancion->tonalidad,
      'datePublished' => $cancion->fecha_lanzamiento,
      'image' => $cancion->portada ? $cancion->getUrlPortada() : null,
  ]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endsection

@section('contenido')
  @if ($es_vista_previa)
    <p class="aviso-previa">Vista previa: esta canción todavía no se muestra en la web (está oculta o no tiene versiones visibles).</p>
  @endif

  <nav class="barra" aria-label="Navegación">
    <a class="barra__enlace" href="{{ route('public.listado') }}" data-registro="volver_cancionero">Regresar al cancionero</a>
    <a class="barra__marca" href="{{ route('public.listado') }}">{{ Configuracion::nombreArtista }}</a>
  </nav>

  <main>
    {{-- Sin portada no se muestra nada en su lugar: la ficha va en una sola columna --}}
    <section class="lanzamiento {{ $cancion->portada ? '' : 'lanzamiento--sin-portada' }}" aria-labelledby="titulo">
      @if ($cancion->portada)
        <figure class="portada">
          <img src="{{ $cancion->getUrlPortada() }}" width="1400" height="1400" alt="{{ $cancion->portada_alt ?: 'Portada de ' . $cancion->titulo }}">
        </figure>
      @endif

      <div class="escuchar">
        <h1 id="titulo" class="titulo-cancion">{{ $cancion->titulo }}</h1>

        {{-- La etiqueta Inédita/Publicada va en el reproductor; aquí solo si no hay audio --}}
        @if (!$version_principal || $versiones->count() > 1 || $cancion->getAnioLanzamiento())
          <div class="cabecera-datos">
            @if (!$version_principal)
              <span class="etiqueta etiqueta--{{ $cancion->estado }}">{{ $cancion->getEstadoNombre() }}</span>
            @endif
            @if ($versiones->count() > 1)
              <span>{{ $versiones->count() }} versiones</span>
            @endif
            @if ($cancion->getAnioLanzamiento())
              <span>{{ $cancion->getAnioLanzamiento() }}</span>
            @endif
          </div>
        @endif

        @if ($version_principal)
          <div class="reproductor" id="reproductor" data-estado="pausado">
            <div class="reproductor__fila">
              <p class="reproductor__ahora" aria-live="polite">
                <span class="ecualizador" aria-hidden="true"><span></span><span></span><span></span><span></span></span>
                <span>Suena: <strong id="version-actual">{{ $version_principal->nombre }}</strong></span>
              </p>
              <span class="etiqueta etiqueta--chica etiqueta--{{ $cancion->estado }}">{{ $cancion->getEstadoNombre() }}</span>
            </div>
            {{-- Sin JS se ven los controles nativos; con JS se reemplazan por el mando de abajo --}}
            <audio id="audio" controls preload="metadata" src="{{ $version_principal->getUrlAudio() }}"
              data-onda="{{ json_encode($version_principal->getPicosOnda()) }}">
              Tu navegador no puede reproducir audio. <a href="{{ $version_principal->getUrlAudio() }}">Abre el MP3</a>.
            </audio>

            <div class="mando" id="mando" hidden>
              <div class="mando__pista" id="mando-pista">
                <canvas class="mando__onda" id="mando-onda" aria-hidden="true"></canvas>
                <span class="mando__puntero" id="mando-puntero" aria-hidden="true"></span>
                <input type="range" class="mando__barra" id="mando-barra" min="0" max="1000" step="1" value="0"
                  aria-label="Posición en la canción" aria-valuetext="0:00">
              </div>
              <div class="mando__tiempos">
                <span id="mando-actual">0:00</span>
                <span id="mando-total">{{ $version_principal->getDuracionTexto() ?: '--:--' }}</span>
              </div>
              <div class="mando__botones">
                <button type="button" class="mando__salto" id="mando-atras" aria-label="Retroceder 10 segundos">
                  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5V2L7 6l5 4V7a6 6 0 1 1-6 6H4a8 8 0 1 0 8-8z"/></svg>
                  <span>10</span>
                </button>
                <button type="button" class="mando__play" id="mando-play" aria-label="Reproducir">
                  <svg class="mando__icono-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.4-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5z"/></svg>
                  <svg class="mando__icono-pausa" viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="5" width="4.2" height="14" rx="1.2"/><rect x="13.8" y="5" width="4.2" height="14" rx="1.2"/></svg>
                  <span class="mando__girando" aria-hidden="true"></span>
                </button>
                <button type="button" class="mando__salto" id="mando-adelante" aria-label="Adelantar 10 segundos">
                  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5V2l5 4-5 4V7a6 6 0 1 0 6 6h2a8 8 0 1 1-8-8z"/></svg>
                  <span>10</span>
                </button>
              </div>
              <div class="volumen" id="volumen">
                <button type="button" class="volumen__boton" id="volumen-silencio" aria-label="Silenciar" aria-pressed="false">
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 9v6h4l5 4V5L8 9H4z" />
                    <path class="volumen__onda1" d="M15.5 8.5a5 5 0 0 1 0 7" />
                    <path class="volumen__onda2" d="M18 6a8.5 8.5 0 0 1 0 12" />
                    <path class="volumen__tachado" d="M16 9l6 6M22 9l-6 6" />
                  </svg>
                </button>
                <input type="range" class="volumen__barra" id="volumen-barra" min="0" max="100" step="1" value="100"
                  aria-label="Volumen" aria-valuetext="100%">
                <span class="volumen__valor" id="volumen-valor">100%</span>
              </div>
            </div>

            @if ($versiones->count() > 1)
              <ul class="versiones" aria-label="Versiones de {{ $cancion->titulo }}">
                @foreach ($versiones as $version)
                  @php
                    $meta = array_filter([$version->getDuracionTexto(), $version->getFechaGrabacion()]);
                  @endphp
                  <li class="versiones__fila">
                    <button type="button" class="version" data-src="{{ $version->getUrlAudio() }}" data-nombre="{{ $version->nombre }}"
                      data-version="{{ $version->codVersion }}" data-descarga="{{ $version->getNombreDescarga($cancion->titulo) }}"
                      data-peso="{{ $version->getPesoTexto() }}" data-onda="{{ json_encode($version->getPicosOnda()) }}"
                      aria-pressed="{{ $version->codVersion == $version_principal->codVersion ? 'true' : 'false' }}">
                      <span class="version__icono" aria-hidden="true"></span>
                      <span>
                        <span class="version__nombre">{{ $version->nombre }}</span>
                        @if ($version->descripcion)
                          <span class="version__descripcion">{{ $version->descripcion }}</span>
                        @endif
                      </span>
                      <span class="version__meta">{!! implode('<br>', array_map('e', $meta)) !!}</span>
                    </button>
                    <a class="version__descarga" href="{{ $version->getUrlAudio() }}" download="{{ $version->getNombreDescarga($cancion->titulo) }}"
                      data-registro="descargar_{{ $cancion->slug }}" title="Descargar {{ $version->nombre }} en MP3"
                      aria-label="Descargar {{ $version->nombre }} en MP3 {{ $version->getPesoTexto() }}">
                      <span class="icono-descarga" aria-hidden="true"></span>
                    </a>
                  </li>
                @endforeach
              </ul>
            @elseif ($version_principal->descripcion)
              <p class="reproductor__ahora" style="margin-top: 0.5rem">{{ $version_principal->descripcion }}</p>
            @endif

            <a class="descargar" id="descargar" href="{{ $version_principal->getUrlAudio() }}"
              download="{{ $version_principal->getNombreDescarga($cancion->titulo) }}" data-registro="descargar_{{ $cancion->slug }}">
              <span class="icono-descarga" aria-hidden="true"></span>
              <span>Descargar MP3 <span class="descargar__detalle" id="descargar-detalle">· {{ $version_principal->nombre }}{{ $version_principal->getPesoTexto() ? ' · ' . $version_principal->getPesoTexto() : '' }}</span></span>
            </a>
          </div>
        @endif

        @if ($enlaces->count() > 0)
          <nav aria-label="Escuchar {{ $cancion->titulo }} en">
            <ul class="plataformas">
              @foreach ($enlaces as $enlace)
                <li>
                  <a class="plataforma" href="{{ $enlace->url }}" target="_blank" rel="noopener" data-registro="{{ $enlace->plataforma }}">
                    <span class="plataforma__nombre">{{ $enlace->getNombreBoton() }}</span>
                    <span class="plataforma__accion">{{ $enlace->getTextoAccion() }}</span>
                  </a>
                </li>
              @endforeach
            </ul>
          </nav>
        @endif

        @if ($pestana_inicial)
          <a class="ir-abajo" href="#{{ $pestana_inicial }}" data-registro="ir_{{ $pestana_inicial }}">
            {{ implode(' · ', $pestanas) }}
          </a>
        @endif
      </div>
    </section>

    @if ($hay_seccion)
      <section id="sobre-la-cancion" class="cancionero" aria-label="Sobre {{ $cancion->titulo }}">

        <div @if (count($pestanas) > 1) class="con-pestanas" @endif>
          @if (count($pestanas) > 1)
            <div class="pestanas" role="tablist" aria-label="Contenido de la canción" hidden>
              @foreach ($pestanas as $clave => $nombre)
                <button type="button" class="pestana" role="tab" id="pestana-{{ $clave }}" aria-controls="{{ $clave }}"
                  aria-selected="{{ $clave === $pestana_inicial ? 'true' : 'false' }}" tabindex="{{ $clave === $pestana_inicial ? '0' : '-1' }}"
                  data-registro="pestana_{{ $clave }}">
                  {{ $nombre }}
                </button>
              @endforeach
            </div>
          @endif

          @if (isset($pestanas['sobre']))
            <div class="panel sobre" id="sobre" role="tabpanel" aria-labelledby="pestana-sobre" tabindex="0">
              <h2 class="panel__titulo">Sobre la canción</h2>
              {!! $resena_html !!}
            </div>
          @endif

          @if (isset($pestanas['letra']))
            <div class="panel" id="letra" role="tabpanel" aria-labelledby="pestana-letra" tabindex="0">
              <h2 class="panel__titulo">{{ $pestanas['letra'] }}</h2>

              @if ($hay_acordes && count($estrofas) > 0)
                <div class="letra__controles">
                  <button type="button" class="interruptor" id="ver-acordes" aria-pressed="false" data-registro="ver_acordes" hidden>
                    <span class="interruptor__pista" aria-hidden="true"></span>
                    Ver acordes
                  </button>
                  @if ($cancion->tonalidad)
                    <span class="letra__tono">Tonalidad: {{ $cancion->tonalidad }}</span>
                  @endif
                </div>
              @elseif ($hay_acordes && $cancion->tonalidad)
                <p class="letra__tono">Tonalidad: {{ $cancion->tonalidad }}</p>
              @endif

              @if (count($estrofas) > 0)
                <div class="letra__texto" id="vista-letra">
                  @foreach ($estrofas as $estrofa)
                    <p>{!! implode("<br>\n", array_map('e', $estrofa)) !!}</p>
                  @endforeach
                </div>
              @endif

              @if ($hay_acordes)
                {{-- Sin JS se ven la letra y los acordes, uno debajo del otro --}}
                <pre class="acordes" id="vista-acordes" @if (count($estrofas) > 0) data-alternable @endif>{!! \App\Utils\TextoCancion::acordesAHtml($cancion->acordes) !!}</pre>
              @endif
            </div>
          @endif
        </div>

        @if ($hay_ficha)
          <aside class="ficha" aria-label="Ficha de la canción">
            @if (count($lineas_cita) > 0)
              <blockquote class="cita">
                <p>{!! implode("<br>\n", array_map('e', $lineas_cita)) !!}</p>
              </blockquote>
            @endif

            @if (count($creditos) > 0 || $cancion->tonalidad || $cancion->fecha_lanzamiento)
              <dl class="ficha__datos">
                @foreach ($creditos as $credito)
                  <div>
                    @if ($credito['etiqueta'] !== '')
                      <dt>{{ $credito['etiqueta'] }}</dt>
                    @endif
                    <dd>{{ $credito['valor'] }}</dd>
                  </div>
                @endforeach
                @if ($cancion->tonalidad)
                  <div>
                    <dt>Tonalidad</dt>
                    <dd>{{ $cancion->tonalidad }}</dd>
                  </div>
                @endif
                @if ($cancion->fecha_lanzamiento)
                  <div>
                    <dt>Lanzamiento</dt>
                    <dd>{{ $cancion->getFechaLanzamiento() }}</dd>
                  </div>
                @endif
              </dl>
            @endif
          </aside>
        @endif
      </section>
    @endif
  </main>
@endsection

@section('scripts')
  <script>
    (function() {
      'use strict';

      // ---------- Entrada animada: espera a que cargue la portada ----------
      var raiz = document.documentElement;
      var portada = document.querySelector('.portada img');
      var mostrado = false;

      function mostrar() {
        if (mostrado) return;
        mostrado = true;
        requestAnimationFrame(function() {
          raiz.classList.add('is-listo');
        });
      }

      if (portada && !portada.complete) {
        portada.addEventListener('load', mostrar);
        portada.addEventListener('error', mostrar);
        setTimeout(mostrar, 2500); // conexión lenta: no dejar la página en blanco
      } else {
        mostrar();
      }

      var audio = document.getElementById('audio');
      var actual = document.getElementById('version-actual');

      // Cambia el MP3 que suena; el mando la redefine para reutilizar copias en memoria
      var ponerFuente = function(src) {
        audio.src = src;
      };

      // ---------- Mando del reproductor: play grande, barra para adelantar y saltos de 10 s ----------
      var mando = document.getElementById('mando');
      if (audio && mando) {
        var reproductor = document.getElementById('reproductor');
        var btnPlay = document.getElementById('mando-play');
        var barra = document.getElementById('mando-barra');
        var txtActual = document.getElementById('mando-actual');
        var txtTotal = document.getElementById('mando-total');
        var arrastrando = false;
        var fuenteOriginal = audio.getAttribute('src');
        var enMemoria = {}; // url del MP3 -> url blob: (ya descargado completo)
        var descargando = false;
        var destinoPendiente = null;
        var esperado = null;

        audio.controls = false;
        audio.hidden = true;
        mando.hidden = false;

        function formato(s) {
          if (!isFinite(s) || s < 0) return '--:--';
          s = Math.floor(s);
          var r = s % 60;
          return Math.floor(s / 60) + ':' + (r < 10 ? '0' : '') + r;
        }

        function duracion() {
          return isFinite(audio.duration) ? audio.duration : 0;
        }

        // ---- Forma de onda (como en un DAW): barras simétricas; lo ya sonado en naranja ----
        var pista = document.getElementById('mando-pista');
        var lienzo = document.getElementById('mando-onda');
        var puntero = document.getElementById('mando-puntero');
        var pincel = lienzo.getContext ? lienzo.getContext('2d') : null;
        var picos = [];
        var avance = 0; // fracción ya sonada (0 a 1)
        var sobre = null; // fracción bajo el mouse, o null

        function leerPicos(texto) {
          try {
            var p = JSON.parse(texto || '[]');
            return Array.isArray(p) ? p : [];
          } catch (e) {
            return [];
          }
        }

        function ponerPicos(texto) {
          picos = pincel ? leerPicos(texto) : [];
          mando.classList.toggle('mando--con-onda', picos.length > 0);
          ajustarLienzo();
        }

        function ajustarLienzo() {
          if (!picos.length) return;
          var caja = lienzo.getBoundingClientRect();
          var escala = window.devicePixelRatio || 1;
          lienzo.width = Math.max(1, Math.round(caja.width * escala));
          lienzo.height = Math.max(1, Math.round(caja.height * escala));
          dibujar();
        }

        function dibujar() {
          if (!picos.length) return;
          var w = lienzo.width;
          var h = lienzo.height;
          var escala = window.devicePixelRatio || 1;
          var ancho = 2.5 * escala;
          var hueco = 1.5 * escala;
          var cantidad = Math.max(1, Math.floor((w + hueco) / (ancho + hueco)));
          var centro = h / 2;
          pincel.clearRect(0, 0, w, h);

          for (var i = 0; i < cantidad; i++) {
            // Cada barra toma el pico más alto de su tramo de la onda guardada
            var desde = Math.floor(i / cantidad * picos.length);
            var hasta = Math.max(desde + 1, Math.floor((i + 1) / cantidad * picos.length));
            var valor = 0;
            for (var j = desde; j < hasta && j < picos.length; j++) valor = Math.max(valor, picos[j]);

            var x = i * (ancho + hueco);
            var fraccion = (x + ancho / 2) / w;
            var alto = Math.max(2 * escala, valor / 100 * h * 0.94);

            if (fraccion <= avance) pincel.fillStyle = '#f6a065';
            else if (sobre !== null && fraccion <= sobre) pincel.fillStyle = 'rgba(251, 238, 219, 0.6)';
            else pincel.fillStyle = 'rgba(251, 238, 219, 0.3)';
            pincel.fillRect(x, centro - alto / 2, ancho, alto);
          }
        }

        pista.addEventListener('pointermove', function(ev) {
          if (!picos.length) return;
          var caja = pista.getBoundingClientRect();
          sobre = Math.max(0, Math.min(1, (ev.clientX - caja.left) / caja.width));
          puntero.style.left = (sobre * 100) + '%';
          puntero.textContent = formato(sobre * duracion());
          puntero.classList.add('es-visible');
          dibujar();
        });
        pista.addEventListener('pointerleave', function() {
          sobre = null;
          puntero.classList.remove('es-visible');
          dibujar();
        });
        window.addEventListener('resize', ajustarLienzo);

        // Mientras suena, el cabezal avanza suave (timeupdate solo llega ~4 veces por segundo)
        function seguir() {
          if (audio.paused) return;
          if (!arrastrando && !descargando) pintar(audio.currentTime);
          requestAnimationFrame(seguir);
        }
        audio.addEventListener('playing', function() {
          requestAnimationFrame(seguir);
        });

        function pintar(t) {
          var d = duracion();
          avance = d ? t / d : 0;
          dibujar();
          barra.style.setProperty('--progreso', (d ? t / d * 100 : 0) + '%');
          if (!arrastrando) barra.value = d ? Math.round(t / d * 1000) : 0;
          txtActual.textContent = formato(t);
          barra.setAttribute('aria-valuetext', formato(t) + ' de ' + formato(d));
        }

        function pintarCargado() {
          var d = duracion();
          if (!d || !audio.buffered.length) return;
          var fin = audio.buffered.end(audio.buffered.length - 1);
          barra.style.setProperty('--cargado', (fin / d * 100) + '%');
        }

        function estado(e) {
          reproductor.setAttribute('data-estado', e);
          btnPlay.setAttribute('aria-label', e === 'sonando' ? 'Pausar' : 'Reproducir');
        }

        function reproducir() {
          var promesa = audio.play();
          if (promesa && promesa.catch) promesa.catch(function() {});
        }

        // Si el servidor no acepta pedidos por rango (p. ej. "php artisan serve"), el navegador no puede
        // saltar dentro del MP3: se descarga completo una vez y se busca sobre esa copia en memoria.
        function pasarAMemoria(t) {
          destinoPendiente = t;
          if (descargando) return;
          var original = fuenteOriginal;
          var sonaba = !audio.paused;
          descargando = true;
          estado('cargando');
          fetch(original).then(function(r) {
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.blob();
          }).then(function(blob) {
            descargando = false;
            if (original !== fuenteOriginal) return; // cambiaron de versión mientras bajaba
            enMemoria[original] = URL.createObjectURL(blob);
            audio.src = enMemoria[original];
            audio.addEventListener('loadedmetadata', function alCargar() {
              audio.removeEventListener('loadedmetadata', alCargar);
              esperado = null;
              audio.currentTime = destinoPendiente || 0;
              destinoPendiente = null;
              if (sonaba) reproducir(); else estado('pausado');
            });
          }).catch(function() {
            descargando = false;
            estado(audio.paused ? 'pausado' : 'sonando');
          });
        }

        function irA(t) {
          var d = duracion();
          if (!d) return;
          t = Math.max(0, Math.min(t, d - 0.25));
          pintar(t);
          if (descargando) {
            destinoPendiente = t;
            return;
          }
          esperado = t;
          audio.currentTime = t;
        }

        // Comprueba que el salto funcionó; si el navegador volvió al inicio, pasa a la copia en memoria
        audio.addEventListener('seeked', function() {
          if (esperado === null) return;
          var t = esperado;
          esperado = null;
          if (Math.abs(audio.currentTime - t) > 1.5 && audio.src.indexOf('blob:') !== 0) pasarAMemoria(t);
        });

        ponerFuente = function(src, onda) {
          ponerPicos(onda);
          fuenteOriginal = src;
          esperado = null;
          destinoPendiente = null;
          audio.src = enMemoria[src] || src;
          barra.style.setProperty('--cargado', '0%');
          pintar(0);
        };

        ponerPicos(audio.getAttribute('data-onda'));

        btnPlay.addEventListener('click', function() {
          if (audio.paused) reproducir(); else audio.pause();
        });
        document.getElementById('mando-atras').addEventListener('click', function() {
          irA(audio.currentTime - 10);
        });
        document.getElementById('mando-adelante').addEventListener('click', function() {
          irA(audio.currentTime + 10);
        });

        barra.addEventListener('input', function() {
          arrastrando = true;
          pintar(barra.value / 1000 * duracion());
        });
        barra.addEventListener('change', function() {
          arrastrando = false;
          irA(barra.value / 1000 * duracion());
        });

        audio.addEventListener('play', function() { estado('sonando'); });
        audio.addEventListener('playing', function() { estado('sonando'); });
        audio.addEventListener('pause', function() { if (!descargando) estado('pausado'); });
        audio.addEventListener('waiting', function() { estado('cargando'); });
        audio.addEventListener('timeupdate', function() {
          if (!arrastrando && !descargando) pintar(audio.currentTime);
        });
        audio.addEventListener('progress', pintarCargado);
        audio.addEventListener('loadedmetadata', function() {
          txtTotal.textContent = formato(duracion());
          pintarCargado();
        });
        audio.addEventListener('durationchange', function() {
          if (duracion()) txtTotal.textContent = formato(duracion());
        });
        audio.addEventListener('ended', function() { estado('pausado'); });

        // ---- Volumen: barra de 0 a 100% y botón para silenciar; se recuerda entre visitas ----
        var cajaVolumen = document.getElementById('volumen');
        var barraVolumen = document.getElementById('volumen-barra');
        var txtVolumen = document.getElementById('volumen-valor');
        var btnSilencio = document.getElementById('volumen-silencio');
        var CLAVE_VOLUMEN = 'cancionero_volumen';
        var volumenAntes = 100; // para volver al quitar el silencio

        // En iPhone/iPad el volumen solo se cambia con los botones del equipo: ahí no se muestra
        audio.volume = 0.5;
        var volumenEditable = audio.volume === 0.5;
        audio.volume = 1;

        function ponerVolumen(valor, recordar) {
          valor = Math.max(0, Math.min(100, Math.round(valor)));
          audio.volume = valor / 100;
          barraVolumen.value = valor;
          barraVolumen.style.setProperty('--volumen', valor + '%');
          barraVolumen.setAttribute('aria-valuetext', valor + '%');
          txtVolumen.textContent = valor + '%';
          cajaVolumen.setAttribute('data-nivel', valor === 0 ? 'mudo' : (valor < 50 ? 'bajo' : 'alto'));
          btnSilencio.setAttribute('aria-pressed', valor === 0 ? 'true' : 'false');
          btnSilencio.setAttribute('aria-label', valor === 0 ? 'Quitar silencio' : 'Silenciar');
          if (recordar) {
            try {
              localStorage.setItem(CLAVE_VOLUMEN, String(valor));
            } catch (e) {}
          }
        }

        if (!volumenEditable) {
          cajaVolumen.hidden = true;
        } else {
          var guardado = null;
          try {
            guardado = localStorage.getItem(CLAVE_VOLUMEN);
          } catch (e) {}
          ponerVolumen(guardado === null ? 100 : parseInt(guardado, 10) || 0, false);

          barraVolumen.addEventListener('input', function() {
            ponerVolumen(barraVolumen.value, true);
          });
          btnSilencio.addEventListener('click', function() {
            var actualVol = parseInt(barraVolumen.value, 10);
            if (actualVol > 0) {
              volumenAntes = actualVol;
              ponerVolumen(0, true);
            } else {
              ponerVolumen(volumenAntes || 100, true);
            }
          });
        }

        // Controles en la pantalla de bloqueo / notificación del celular
        if ('mediaSession' in navigator && window.MediaMetadata) {
          navigator.mediaSession.metadata = new MediaMetadata({
            title: @json($cancion->titulo),
            artist: @json(Configuracion::nombreArtista),
            artwork: @json($cancion->portada ? [['src' => $cancion->getUrlPortada(), 'sizes' => '1400x1400']] : [])
          });
          var acciones = {
            play: reproducir,
            pause: function() { audio.pause(); },
            seekbackward: function() { irA(audio.currentTime - 10); },
            seekforward: function() { irA(audio.currentTime + 10); },
            seekto: function(e) { irA(e.seekTime); }
          };
          Object.keys(acciones).forEach(function(accion) {
            try {
              navigator.mediaSession.setActionHandler(accion, acciones[accion]);
            } catch (e) {}
          });
        }
      }

      // ---------- Selector de versiones: cambia el audio sin recargar ----------
      var botones = Array.prototype.slice.call(document.querySelectorAll('.version'));

      botones.forEach(function(boton) {
        boton.addEventListener('click', function() {
          if (!audio) return;
          var yaSuena = boton.getAttribute('aria-pressed') === 'true';

          if (yaSuena) {
            if (audio.paused) audio.play(); else audio.pause();
            return;
          }

          botones.forEach(function(b) {
            b.setAttribute('aria-pressed', b === boton ? 'true' : 'false');
          });
          ponerFuente(boton.getAttribute('data-src'), boton.getAttribute('data-onda'));
          actual.textContent = boton.getAttribute('data-nombre');

          // El botón "Descargar MP3" baja la versión que está sonando
          var descargar = document.getElementById('descargar');
          if (descargar) {
            var peso = boton.getAttribute('data-peso');
            descargar.href = boton.getAttribute('data-src');
            descargar.setAttribute('download', boton.getAttribute('data-descarga'));
            document.getElementById('descargar-detalle').textContent =
              '· ' + boton.getAttribute('data-nombre') + (peso ? ' · ' + peso : '');
          }
          var promesa = audio.play();
          if (promesa && promesa.catch) promesa.catch(function() {});
        });
      });

      // Al empezar a sonar se avisa al registro de eventos (si está activo)
      if (audio) {
        audio.addEventListener('play', function() {
          document.dispatchEvent(new CustomEvent('cancionero:reproducir', {
            detail: {
              cancion: @json($cancion->slug),
              version: actual ? actual.textContent : ''
            }
          }));
        });
      }

      // ---------- Interruptor "Ver acordes": alterna entre la letra sola y la letra con acordes ----------
      var interruptor = document.getElementById('ver-acordes');
      var vistaLetra = document.getElementById('vista-letra');
      var vistaAcordes = document.getElementById('vista-acordes');
      var CLAVE_ACORDES = 'cancionero_ver_acordes';

      function verAcordes(activo) {
        if (!interruptor) return;
        interruptor.setAttribute('aria-pressed', activo ? 'true' : 'false');
        vistaLetra.hidden = activo;
        vistaAcordes.hidden = !activo;
        try {
          localStorage.setItem(CLAVE_ACORDES, activo ? '1' : '0');
        } catch (e) {}
      }

      if (interruptor && vistaLetra && vistaAcordes) {
        interruptor.hidden = false;
        var preferido = false;
        try {
          preferido = localStorage.getItem(CLAVE_ACORDES) === '1'; // recuerda la elección de quien toca
        } catch (e) {}
        verAcordes(preferido || location.hash === '#acordes');
        interruptor.addEventListener('click', function() {
          verAcordes(interruptor.getAttribute('aria-pressed') !== 'true');
        });
      }

      // ---------- Pestañas: Sobre la canción / Letra y acordes ----------
      var lista = document.querySelector('.pestanas');
      if (!lista) return;

      var pestanas = Array.prototype.slice.call(lista.querySelectorAll('[role="tab"]'));
      lista.hidden = false;

      function activar(pestana, enfocar) {
        pestanas.forEach(function(p) {
          var activa = p === pestana;
          p.setAttribute('aria-selected', activa ? 'true' : 'false');
          p.tabIndex = activa ? 0 : -1;
          document.getElementById(p.getAttribute('aria-controls')).hidden = !activa;
        });
        if (enfocar) pestana.focus();
      }

      pestanas.forEach(function(pestana, i) {
        pestana.addEventListener('click', function() {
          activar(pestana, false);
        });
        pestana.addEventListener('keydown', function(ev) {
          var siguiente = null;
          if (ev.key === 'ArrowRight') siguiente = pestanas[(i + 1) % pestanas.length];
          if (ev.key === 'ArrowLeft') siguiente = pestanas[(i - 1 + pestanas.length) % pestanas.length];
          if (ev.key === 'Home') siguiente = pestanas[0];
          if (ev.key === 'End') siguiente = pestanas[pestanas.length - 1];
          if (siguiente) {
            ev.preventDefault();
            activar(siguiente, true);
          }
        });
      });

      // Enlace "Sobre la canción · Letra · Acordes" o #letra en la URL: abre esa pestaña
      function abrirSegunHash() {
        var id = location.hash.replace('#', '');
        if (id === 'acordes') {
          id = 'letra';
          verAcordes(true);
        }
        var pestana = document.getElementById('pestana-' + id);
        if (pestana) activar(pestana, false);
      }
      window.addEventListener('hashchange', abrirSegunHash);

      var inicial = pestanas.filter(function(p) {
        return p.getAttribute('aria-selected') === 'true';
      })[0] || pestanas[0];
      activar(inicial, false);
      abrirSegunHash();
    })();
  </script>
@endsection
