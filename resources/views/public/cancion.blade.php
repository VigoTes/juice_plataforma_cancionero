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
    <a class="barra__marca" href="{{ route('public.listado') }}">{{ Configuracion::nombreArtista }}</a>
    <a class="barra__enlace" href="{{ route('public.listado') }}" data-registro="volver_cancionero">Cancionero</a>
  </nav>

  <main>
    <section class="lanzamiento" aria-labelledby="titulo">
      <figure class="portada">
        @if ($cancion->portada)
          <img src="{{ $cancion->getUrlPortada() }}" width="1400" height="1400" alt="{{ $cancion->portada_alt ?: 'Portada de ' . $cancion->titulo }}">
        @else
          <div class="portada__vacia" aria-hidden="true">{{ $cancion->titulo }}</div>
        @endif
      </figure>

      <div class="escuchar">
        <p class="artista">{{ Configuracion::nombreArtista }}</p>
        <h1 id="titulo" class="titulo-cancion">{{ $cancion->titulo }}</h1>

        <div class="cabecera-datos">
          <span class="etiqueta etiqueta--{{ $cancion->estado }}">{{ $cancion->getEstadoNombre() }}</span>
          <span>{{ $versiones->count() }} {{ $versiones->count() == 1 ? 'versión' : 'versiones' }}</span>
          @if ($cancion->getAnioLanzamiento())
            <span>{{ $cancion->getAnioLanzamiento() }}</span>
          @endif
        </div>

        @if ($version_principal)
          <div class="reproductor">
            <p class="reproductor__ahora" aria-live="polite">
              Suena: <strong id="version-actual">{{ $version_principal->nombre }}</strong>
            </p>
            <audio id="audio" controls preload="metadata" src="{{ $version_principal->getUrlAudio() }}">
              Tu navegador no puede reproducir audio. <a href="{{ $version_principal->getUrlAudio() }}">Abre el MP3</a>.
            </audio>

            @if ($versiones->count() > 1)
              <ul class="versiones" aria-label="Versiones de {{ $cancion->titulo }}">
                @foreach ($versiones as $version)
                  @php
                    $meta = array_filter([$version->getDuracionTexto(), $version->getFechaGrabacion()]);
                  @endphp
                  <li class="versiones__fila">
                    <button type="button" class="version" data-src="{{ $version->getUrlAudio() }}" data-nombre="{{ $version->nombre }}"
                      data-version="{{ $version->codVersion }}" data-descarga="{{ $version->getNombreDescarga($cancion->titulo) }}"
                      data-peso="{{ $version->getPesoTexto() }}"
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

      // ---------- Selector de versiones: cambia el audio sin recargar ----------
      var audio = document.getElementById('audio');
      var actual = document.getElementById('version-actual');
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
          audio.src = boton.getAttribute('data-src');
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
