@php
  use App\Utils\Configuracion;
@endphp
<!DOCTYPE html>
<html lang="es" class="no-js">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('titulo_pagina')</title>
  <meta name="description" content="@yield('descripcion')">
  <meta name="theme-color" content="#2a2146">
  <link rel="canonical" href="{{ Configuracion::urlCanonica() }}">
  @if (!empty($sin_indexar))
    <meta name="robots" content="noindex, nofollow">
  @endif

  {{-- Vista previa al compartir en WhatsApp, Facebook, X, etc. --}}
  <meta property="og:type" content="@yield('og_tipo', 'website')">
  <meta property="og:site_name" content="{{ Configuracion::nombreArtista }}">
  <meta property="og:locale" content="es_PE">
  <meta property="og:title" content="@yield('titulo_pagina')">
  <meta property="og:description" content="@yield('descripcion')">
  <meta property="og:url" content="{{ Configuracion::urlCanonica() }}">
  @hasSection('og_imagen')
    <meta property="og:image" content="@yield('og_imagen')">
    <meta name="twitter:card" content="summary_large_image">
  @else
    <meta name="twitter:card" content="summary">
  @endif

  <link rel="icon" type="image/png" href="{{ asset('img/cancionero/favicon.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('img/app/apple-touch-icon.png') }}">

  {{-- App instalable ("Juguito"): manifest + service worker (public/sw.js) --}}
  <link rel="manifest" href="{{ asset('manifest.json') }}">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-title" content="Juguito">
  <meta name="apple-mobile-web-app-status-bar-style" content="black">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Karla:wght@400;500;700&family=Young+Serif&display=swap" rel="stylesheet">

  @yield('precargas')

  <link rel="stylesheet" href="{{ asset('css/cancionero.css') }}?v={{ filemtime(public_path('css/cancionero.css')) }}" data-turbo-track="reload">

  {{-- Turbo: navegación sin recargar la página, para que la música siga sonando al cambiar de pantalla.
       Las páginas no se guardan en caché (siempre se piden frescas) ni se precargan al pasar el mouse. --}}
  <meta name="turbo-cache-control" content="no-cache">
  <meta name="turbo-prefetch" content="false">
  <script src="{{ asset('js/turbo-8.0.23.min.js') }}" data-turbo-track="reload"></script>
  <script src="{{ asset('js/reproductor.js') }}?v={{ filemtime(public_path('js/reproductor.js')) }}" data-turbo-track="reload"></script>

  <script type="application/ld+json">{!! json_encode(Configuracion::datosEstructuradosArtista(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
  @yield('datos_estructurados')

  <script>
    document.documentElement.classList.replace('no-js', 'js');

    // Sin conexión, Turbo no puede traer la página: se navega "a la antigua" para que el
    // service worker muestre la pantalla "Sin conexión"
    document.addEventListener('turbo:fetch-request-error', function(evento) {
      var pedido = evento.detail && evento.detail.request;
      if (pedido && pedido.url && !navigator.onLine) window.location.href = String(pedido.url);
    });

    // Android/Chrome avisan que la web se puede instalar; se guarda el aviso para el botón "Instalar app"
    window.addEventListener('beforeinstallprompt', function(evento) {
      evento.preventDefault();
      window.avisoInstalar = evento;
      document.dispatchEvent(new Event('cancionero:instalable'));
    });

    if ('serviceWorker' in navigator) {
      window.addEventListener('load', function() {
        navigator.serviceWorker.register('{{ asset('sw.js') }}').catch(function() {});
      });
    }
  </script>
</head>

<body @hasSection('fondo') style="--fondo: url('@yield('fondo')')" @endif>

  @yield('contenido')

  {{-- Mini-reproductor: Turbo lo conserva entre páginas (data-turbo-permanent); lo maneja public/js/reproductor.js --}}
  <div class="mini" id="mini" data-turbo-permanent hidden data-estado="pausado">
    <input type="range" class="mini__barra" id="mini-barra" min="0" max="1000" step="1" value="0"
      aria-label="Posición en la canción" aria-valuetext="0:00">
    <a class="mini__info" id="mini-enlace" href="{{ route('public.listado') }}" data-registro="mini_ficha">
      <img class="mini__portada" id="mini-portada" src="{{ asset('img/app/icono-192.png') }}" alt="" width="48" height="48">
      <span class="mini__textos">
        <span class="mini__titulo" id="mini-titulo"></span>
        <span class="mini__version" id="mini-version"></span>
      </span>
    </a>
    <div class="volumen mini__volumen" id="mini-volumen" data-nivel="alto">
      <button type="button" class="volumen__boton" id="mini-silencio" aria-label="Silenciar" aria-pressed="false">
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <path d="M4 9v6h4l5 4V5L8 9H4z" />
          <path class="volumen__onda1" d="M15.5 8.5a5 5 0 0 1 0 7" />
          <path class="volumen__onda2" d="M18 6a8.5 8.5 0 0 1 0 12" />
          <path class="volumen__tachado" d="M16 9l6 6M22 9l-6 6" />
        </svg>
      </button>
      <input type="range" class="volumen__barra" id="mini-volumen-barra" min="0" max="100" step="1" value="100"
        aria-label="Volumen" aria-valuetext="100%">
    </div>
    <button type="button" class="mini__play" id="mini-play" aria-label="Reproducir">
      <svg class="mini__icono-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.4-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5z"/></svg>
      <svg class="mini__icono-pausa" viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="5" width="4.2" height="14" rx="1.2"/><rect x="13.8" y="5" width="4.2" height="14" rx="1.2"/></svg>
      <span class="mini__girando" aria-hidden="true"></span>
    </button>
    <button type="button" class="mini__cerrar" id="mini-cerrar" aria-label="Cerrar el reproductor">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
    </button>
  </div>

  <footer class="pie">
    <p class="contacto">
      {{ Configuracion::responsableArtista }} ·
      <a href="mailto:{{ Configuracion::correoArtista }}" data-registro="correo">{{ Configuracion::correoArtista }}</a>
    </p>
    <p>&copy; {{ date('Y') }} {{ Configuracion::nombreArtista }}</p>
  </footer>

  @yield('scripts')
  @include('public.partials.registro_eventos')
</body>

</html>
