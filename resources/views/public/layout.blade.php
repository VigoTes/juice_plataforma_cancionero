<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="@yield('meta_description', 'Festival de Animación.')">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Aynimation — Festival de Animación')</title>
  {{-- URL canónica: siempre aynimation.com sin parámetros (?fbclid=..., www, http) para que Google no duplique páginas. --}}
  <link rel="canonical" href="{{ \App\Utils\Configuracion::urlCanonica() }}">
  {{-- Open Graph / Twitter: vista previa al compartir el enlace (WhatsApp, Facebook, etc.). Las URLs deben ser absolutas. --}}
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Aynimation">
  <meta property="og:locale" content="es_PE">
  <meta property="og:url" content="{{ \App\Utils\Configuracion::urlCanonica() }}">
  <meta property="og:title" content="@yield('title', 'Aynimation — Festival de Animación')">
  <meta property="og:description" content="@yield('meta_description', 'Festival de Animación.')">
  <meta property="og:image" content="@yield('og_image', \App\Utils\Configuracion::dominioPublico . '/img/og-aynimation.jpg')">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="Aynimation, Festival de Animación">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="@yield('title', 'Aynimation — Festival de Animación')">
  <meta name="twitter:description" content="@yield('meta_description', 'Festival de Animación.')">
  <meta name="twitter:image" content="@yield('og_image', \App\Utils\Configuracion::dominioPublico . '/img/og-aynimation.jpg')">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/favicon-32x32.png') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('img/favicon-16x16.png') }}">
  {{-- Icono al guardar la web en la pantalla de inicio (iPhone) y color de la barra del navegador en móvil. --}}
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('img/apple-touch-icon.png') }}">
  <meta name="theme-color" content="#000938">
  {{-- Datos estructurados para Google: la organización en todas las páginas; cada vista puede añadir más con @push('head'). --}}
  <script type="application/ld+json">@json(\App\Utils\Configuracion::datosEstructuradosOrganizacion(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
  @stack('head')
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Host+Grotesk:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  {{-- CSS padre: variables, estilos globales, cabecera, pie y elementos reutilizables. --}}
  <link rel="stylesheet" href="{{ asset('css/aynimation.css') }}?v={{ rand() }}">
  @stack('estilos')
</head>
<body>
  {{-- Cursor decorativo global: toma su color del atributo data-cursor-tone de cada sección. --}}
  <span class="site-cursor" aria-hidden="true"></span>
  @include('public.header')
  <main id="contenido">@yield('content')</main>
  @include('public.footer')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      /* Cursor v9.svg: el color se elige según el fondo de la sección bajo el puntero (solo puntero fino / escritorio). */
      const cursor = document.querySelector('.site-cursor');

      if (cursor && window.matchMedia('(pointer: fine)').matches) {
        const toneClasses = ['site-cursor--lime', 'site-cursor--navy', 'site-cursor--pink', 'site-cursor--green'];
        const cursorByBackground = {
          navy: 'site-cursor--lime',
          pink: 'site-cursor--navy',
          green: 'site-cursor--pink',
          lime: 'site-cursor--pink',
          white: 'site-cursor--green',
          cream: 'site-cursor--green'
        };

        document.documentElement.classList.add('has-custom-cursor');

        document.addEventListener('pointermove', function (event) {
          if (event.pointerType && event.pointerType !== 'mouse') return;

          const surface = document.elementFromPoint(event.clientX, event.clientY)?.closest('[data-cursor-tone]');
          const cursorClass = cursorByBackground[surface?.dataset.cursorTone || 'white'];

          cursor.classList.remove(...toneClasses);
          cursor.classList.add(cursorClass, 'is-visible');
          cursor.style.transform = `translate3d(${event.clientX}px, ${event.clientY}px, 0) translate(-50%, -50%)`;
        });

        document.addEventListener('mouseout', function (event) {
          if (!event.relatedTarget) cursor.classList.remove('is-visible');
        });

        window.addEventListener('blur', function () {
          cursor.classList.remove('is-visible');
        });
      }

      /* Cambiar a fondo blanco al hacer scroll (para todos los dispositivos) */
      const header = document.querySelector('.site-header');
      const forceScrolled = {{ request()->routeIs('public.prani') ? 'true' : 'false' }};
      
      if (header) {
        if (forceScrolled) {
          header.classList.add('is-scrolled');
        } else {
          const updateHeaderScroll = function () {
            const scrollPos = window.scrollY || window.pageYOffset || document.documentElement.scrollTop || 0;
            if (scrollPos > 20) {
              header.classList.add('is-scrolled');
            } else {
              header.classList.remove('is-scrolled');
            }
          };

          window.addEventListener('scroll', updateHeaderScroll, { passive: true });
          updateHeaderScroll();
        }
      }
    });
  </script>
  <script src="{{ asset('js/animar_numeros.js') }}" defer></script>
  @stack('scripts')
</body>
</html>
