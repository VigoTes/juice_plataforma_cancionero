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

  <link rel="stylesheet" href="{{ asset('css/cancionero.css') }}?v={{ filemtime(public_path('css/cancionero.css')) }}">

  <script type="application/ld+json">{!! json_encode(Configuracion::datosEstructuradosArtista(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
  @yield('datos_estructurados')

  <script>
    document.documentElement.className = 'js';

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
