@extends('public.layout')

@php
  use App\Utils\Configuracion;
  $con_portada = $canciones->first(fn($c) => $c->portada);
@endphp

@section('titulo_pagina', 'Cancionero — ' . Configuracion::nombreArtista)
@section('descripcion',
  Configuracion::nombreArtista .
  ': cantautor de Trujillo con raíces cajamarquinas. Escucha sus canciones en todas sus
  versiones, con su letra y acordes.')

  @if ($con_portada)
    @section('fondo', $con_portada->getUrlPortada())
  @endif
  @section('og_imagen', asset('img/fotos/luna-roja.jpg'))
@section('precargas')
  <link rel="preload" as="image" href="{{ asset('img/fotos/luna-roja.jpg') }}">
@endsection

@section('contenido')
  <main>
    <header class="portada-listado">
      <figure class="portada-listado__foto">
        <img src="{{ asset('img/fotos/luna-roja.jpg') }}" width="817" height="791"
          alt="Juguito de Maracuyá canta bajo luz roja frente a una luna llena proyectada">
      </figure>

      <div class="portada-listado__texto-bloque">
        <p class="portada-listado__artista">Juguito de Maracuyá</p>
        <h1 class="portada-listado__titulo">Cancionerso</h1>
        <p class="portada-listado__texto">
          Cantautor multiinstrumentista y productor desde Trujillo, con raíces cajamarquinas. Aquí están sus canciones
          en todas sus versiones, de los primeros demos a la versión final, con su letra y sus acordes.
        </p>

        {{-- Instalar como app: lo muestra el script de abajo solo si el equipo lo permite --}}
        <div class="instalar" id="instalar" hidden>
          <button type="button" class="instalar__boton" id="instalar-boton" data-registro="instalar_app" aria-expanded="false">
            <img src="{{ asset('img/app/icono-192.png') }}" alt="" width="192" height="192">
            <span>
              <span class="instalar__titulo">Instalar app</span>
              <span class="instalar__detalle">Juguito en tu pantalla de inicio</span>
            </span>
          </button>
          <p class="instalar__ayuda" id="instalar-ayuda" hidden>
            En iPhone o iPad: toca
            <svg viewBox="0 0 24 24" aria-label="Compartir" role="img">
              <path d="M12 3v12M8 7l4-4 4 4M6 11H5v10h14V11h-1" />
            </svg>
            <strong>Compartir</strong> y luego <strong>«Agregar a inicio»</strong>.
          </p>
        </div>

        @if ($canciones->count() > 1)
          <div class="buscador" role="search">
            <label for="buscar" class="visualmente-oculto">Buscar canción por título</label>
            <input type="search" id="buscar" placeholder="Buscar canción" autocomplete="off">
          </div>
        @endif
      </div>
    </header>

    @if ($canciones->isEmpty())
      <p class="sin-resultados">Muy pronto las primeras canciones.</p>
    @else
      <ul class="canciones" id="canciones">
        @foreach ($canciones as $cancion)
          @php
            $cant_versiones = $cancion->versionesVisibles->count();
          @endphp
          <li data-titulo="{{ $cancion->titulo }}">
            <a class="tarjeta" href="{{ $cancion->getUrlPublica() }}" data-registro="cancion_{{ $cancion->slug }}">
              <div class="tarjeta__portada">
                @if ($cancion->portada)
                  <img src="{{ $cancion->getUrlPortada() }}" alt="" width="600" height="600" loading="lazy">
                @else
                  <div class="tarjeta__inicial" aria-hidden="true">{{ mb_substr($cancion->titulo, 0, 1) }}</div>
                @endif
                <span class="etiqueta etiqueta--{{ $cancion->estado }}">{{ $cancion->getEstadoNombre() }}</span>
              </div>
              <h2 class="tarjeta__titulo">{{ $cancion->titulo }}</h2>
              @php
                // "3 versiones · 2024"; con una sola versión no se menciona
                $datos_tarjeta = array_filter([
                    $cant_versiones > 1 ? $cant_versiones . ' versiones' : null,
                    $cancion->getAnioLanzamiento(),
                ]);
              @endphp
              @if (count($datos_tarjeta) > 0)
                <p class="tarjeta__datos">{{ implode(' · ', $datos_tarjeta) }}</p>
              @endif
            </a>
          </li>
        @endforeach
      </ul>
      <p class="sin-resultados" id="sin-resultados" hidden>No hay canciones con ese título.</p>
    @endif

    <section class="proyecto" aria-labelledby="sobre-proyecto">
      <div class="proyecto__contenido">
        <h2 id="sobre-proyecto" class="proyecto__titulo">Sobre {{ Configuracion::nombreArtista }}</h2>
        <p class="proyecto__entrada">
          Cantautor multiinstrumentista y productor, {{ Configuracion::nombreArtista }} hace música desde Trujillo, con raíces
          cajamarquinas. Sus canciones cruzan el canto popular, la canción latinoamericana y las coplas de carnaval con el indie
          y los sintetizadores, en una fusión entre lo autóctono y lo tecnológico.
        </p>
        <p>
          Compone desde 2016, de manera artesanal. En 2017 entra a la escena trujillana como baterista y productor de
          Distensión, banda que serviría de patio de experimentación del sonido. En 2019 presenta por primera vez sus
          composiciones, y desde entonces ha tocado en diversos lugares de la macrorregión Norte del Perú.
        </p>
        <p>
          Su primer single, <a href="{{ route('public.cancion', 'canto') }}" data-registro="bio_canto">“Canto”</a>, se inspira en
          las tradiciones del carnaval de Namora, en la provincia de Cajamarca: una copla carnavalesca que habla del derecho a la
          memoria, de los que ya no están y de lo que aún queda por contar.
        </p>
        <p>
          En esa misma línea, en 2023 creó <a href="https://copleando.pe" target="_blank" rel="noopener"
            data-registro="copleando">copleando.pe</a>,
          una plataforma para preservar las coplas de carnaval cajamarquino, patrimonio oral de Cajamarca.
        </p>
      </div>

      <div class="proyecto__lateral">
        <figure class="proyecto__foto">
          <img src="{{ asset('img/fotos/escalinata.jpg') }}" width="1335" height="1178" loading="lazy"
            alt="Juguito de Maracuyá sentado en una escalinata de concreto, bajo un cielo nublado">
        </figure>

        <ul class="proyecto__datos">
          <li><span>Desde</span> Trujillo, con raíces en Cajamarca</li>
          <li><span>Sonido</span> Canto popular, coplas de carnaval, indie y sintetizadores</li>
          <li><span>Compone desde</span> 2016</li>
          <li><span>Síguelo en</span> <a href="{{ Configuracion::instagramArtista }}" target="_blank" rel="noopener"
              data-registro="instagram">Instagram</a></li>
        </ul>
      </div>
    </section>

    @php
      $fotos_vivo = [
          ['vivo-microfono-flor', 881, 1100, 'Cantando al micrófono con una flor en la mano, entre luces rojas'],
          ['bateria-alianza', 1400, 933, 'Tocando la batería en la Alianza Francesa de Trujillo'],
          ['vivo-luz-verde', 733, 1100, 'Cantando con camisa roja, iluminado de verde y magenta'],
          ['vivo-proyeccion-luna', 619, 1100, 'Tocando guitarra eléctrica frente a una proyección de la superficie lunar'],
          ['vivo-bandera', 733, 1100, 'Cantando con los brazos abiertos frente a una pared de ladrillo con banderines'],
          ['vivo-farol', 733, 1100, 'Cantando de noche bajo un farol, con luz violeta'],
          ['vivo-cantando', 733, 1100, 'Cantando con los ojos cerrados, flores atadas al pie de micrófono'],
          ['bateria-retrato', 1400, 934, 'Retrato tras la batería en la Alianza Francesa de Trujillo'],
          ['vivo-ladrillos', 733, 1100, 'Cantando frente a una pared de ladrillo, con un amplificador detrás'],
      ];
    @endphp
    <section class="en-vivo" aria-labelledby="titulo-en-vivo">
      <h2 id="titulo-en-vivo" class="en-vivo__titulo">En vivo</h2>
      <p class="en-vivo__texto">Desde 2019, en escenarios de la macrorregión Norte del Perú.</p>
      <ul class="galeria">
        @foreach ($fotos_vivo as [$foto, $ancho, $alto, $alt])
          <li>
            <img src="{{ asset('img/fotos/' . $foto . '.jpg') }}" width="{{ $ancho }}" height="{{ $alto }}" loading="lazy"
              alt="{{ $alt }}">
          </li>
        @endforeach
      </ul>
    </section>
  </main>
@endsection

@section('scripts')
  <script>
    // Botón "Instalar app": en Android/Chrome abre el aviso del sistema; en iPhone explica los pasos
    (function() {
      'use strict';
      var caja = document.getElementById('instalar');
      var boton = document.getElementById('instalar-boton');
      var ayuda = document.getElementById('instalar-ayuda');
      if (!caja) return;

      var yaInstalada = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
      if (yaInstalada) return;

      // Con Turbo esta página se va sin recargar: los eventos globales se sueltan al salir
      var salida = new AbortController();
      document.addEventListener('turbo:before-render', function() {
        salida.abort();
      }, {
        once: true
      });

      var esIOS = /iphone|ipad|ipod/i.test(navigator.userAgent) ||
        (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1); // iPad se presenta como Mac

      function mostrar() {
        caja.hidden = false;
      }

      if (esIOS || window.avisoInstalar) mostrar();
      document.addEventListener('cancionero:instalable', mostrar, {
        signal: salida.signal
      });

      boton.addEventListener('click', function() {
        if (window.avisoInstalar) {
          window.avisoInstalar.prompt();
          // El aviso solo se usa una vez: se esconde el botón hasta que el navegador mande otro
          window.avisoInstalar = null;
          caja.hidden = true;
          return;
        }
        if (esIOS) {
          ayuda.hidden = !ayuda.hidden;
          boton.setAttribute('aria-expanded', ayuda.hidden ? 'false' : 'true');
        }
      });

      window.addEventListener('appinstalled', function() {
        caja.hidden = true;
      }, {
        signal: salida.signal
      });
    })();
  </script>
  <script>
    // Buscador: filtra las tarjetas en el navegador, sin consultar al servidor
    (function() {
      'use strict';
      var input = document.getElementById('buscar');
      if (!input) return;

      var items = Array.prototype.slice.call(document.querySelectorAll('#canciones > li'));
      var vacio = document.getElementById('sin-resultados');

      function normalizar(texto) {
        return (texto || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').trim();
      }

      items.forEach(function(li) {
        li._titulo = normalizar(li.getAttribute('data-titulo'));
      });

      input.addEventListener('input', function() {
        var buscado = normalizar(input.value);
        var visibles = 0;
        items.forEach(function(li) {
          var coincide = li._titulo.indexOf(buscado) !== -1;
          li.hidden = !coincide;
          if (coincide) visibles++;
        });
        vacio.hidden = visibles > 0;
      });
    })();
  </script>
@endsection
