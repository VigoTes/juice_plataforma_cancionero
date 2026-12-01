@extends('public.layout')

@section('title', 'Home — Aynimation')
@section('meta_description', 'Festival de Animación. Conoce Prani, la selección oficial y nuestras ediciones.')

@if ($datosEvento)
  @push('head')
    <script type="application/ld+json">@json($datosEvento, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
  @endpush
@endif

@section('content')
  <!-- SECCIÓN: Hero principal -->
  <section class="home-hero" data-cursor-tone="navy" aria-labelledby="home-title">
    <img class="deco-vector home-hero__vector home-hero__vector--v1" src="{{ asset('img/animaton/v1.svg') }}" alt="" aria-hidden="true">
    <img class="deco-vector home-hero__vector home-hero__vector--v2" src="{{ asset('img/animaton/v2.svg') }}" alt="" aria-hidden="true">
    <img class="deco-vector home-hero__vector home-hero__vector--v3" src="{{ asset('img/animaton/v3.svg') }}" alt=""
      aria-hidden="true">
    <div class="wrap home-hero__wrap">
      <div class="home-hero__copy home-reveal">
        <h1 id="home-title" class="text-white">
          <span class="home-hero__title-desktop">aynimation</span>
        </h1>
        <div class="home-hero__text">
          @if ($hero && !empty($hero->descripcion))
            {!! $hero->descripcion !!}
          @else
            <p>El punto de encuentro de la animación en Perú. Descubre proyecciones, charlas y espacios de formación. Acompáñanos del 4 al 8
              de noviembre en Trujillo.</p>
          @endif
        </div>
        @if ($hero && count($hero->getBotones()) > 0)
          <div class="hero-actions">
            @foreach ($hero->getBotones() as $btn)
              <a class="{{ $btn['clase'] ?? 'button button--pink' }}" href="{{ $btn['url'] }}">{{ $btn['texto'] }}</a>
            @endforeach
          </div>
        @else
          <div class="hero-actions">
            <a class="button button--pink" href="{{ route('public.seleccion_oficial') }}">Ver programa</a>
          </div>
        @endif
      </div>
      <div class="hero-art home-reveal home-reveal--visual home-reveal--delay-1" id="hero-character" aria-hidden="true">
        <div class="hero-art__character">
          <img class="hero-art__body" src="{{ asset('img/animaton/personaje.svg') }}" alt="">
          <img class="hero-art__eyes" src="{{ asset('img/animaton/ojos_personaje.svg') }}" alt="">
        </div>
      </div>
    </div>
  </section>

  <!-- SECCIÓN: Conoce al team / Nosotros -->
  <section class="home-story home-story--team" data-cursor-tone="cream" id="nosotros" aria-labelledby="nosotros-title">
    <img class="deco-vector home-story__vector home-story__vector--v4" src="{{ asset('img/animaton/v4.svg') }}" alt=""
      aria-hidden="true">
    <img class="deco-vector home-story__vector home-story__vector--v5" src="{{ asset('img/animaton/v5.svg') }}" alt=""
      aria-hidden="true">
    <div class="wrap home-story__wrap">
      <figure class="home-story__media home-reveal home-reveal--from-left blob-container blob-left">
        <img src="{{ asset('img/animaton/home-team.jpg') }}" alt="Parte del equipo de Aynimation reunido en una sala de cine">
      </figure>
      <div class="home-story__copy home-reveal home-reveal--from-right home-reveal--delay-1">
        <p class="eyebrow">Conoce al team</p>
        <h2 class="section-title" id="nosotros-title">Nosotros</h2>
        <p class="section-body">Somos un equipo apasionado por el arte, la producción y la gestión cultural, unidos para
          construir una
          plataforma colaborativa que descentralice la industria de la animación en el Perú.</p>

      </div>
    </div>
  </section>
  <!-- SECCIÓN: Selección Oficial -->
  <section class="home-story home-story--selection" data-cursor-tone="navy" id="seleccion-oficial" aria-labelledby="seleccion-title">
    <img class="deco-vector home-story__vector home-story__vector--v6" src="{{ asset('img/animaton/v7.svg') }}" alt=""
      aria-hidden="true">
    <img class="deco-vector home-story__vector home-story__vector--v7" src="{{ asset('img/animaton/v6.svg') }}" alt=""
      aria-hidden="true">
    <div class="wrap home-story__wrap home-story__wrap--reverse">
      <div class="home-story__copy home-reveal home-reveal--from-left">
        <p class="eyebrow text-green">
          Aynimation
          @if ($anio)
            {{ $anio }}
          @endif
        </p>
        <h2 class="section-title" id="seleccion-title">Selección Oficial</h2>
        <p class="section-body">Competencia de cortometrajes de animación en distintas categorías. Una selección de
          trabajos nacionales y
          extranjeros que forman parte de la programación oficial del festival este año.</p>
        <a class="button button--lime" href="{{ route('public.seleccion_oficial') }}">Postula aquí</a>
      </div>
      <figure class="home-story__media home-reveal home-reveal--from-right home-reveal--delay-1 blob-container blob-right">
        <img src="{{ asset('img/seleccion-oficial-home.jpg') }}" alt="Robot animado entre flores anaranjadas">
      </figure>
    </div>
  </section>

  <!-- SECCIÓN: Programa de asesorías Prani -->
  <section class="prani-feature" data-cursor-tone="lime" id="prani" aria-labelledby="prani-title">
    <img class="deco-vector prani-feature__vector--scribble" src="{{ asset('img/animaton/v10.svg') }}" alt="" aria-hidden="true">
    <div class="prani-feature__art home-reveal home-reveal--visual" aria-hidden="true">
      <img src="{{ asset('img/animaton/prani-mascot.png') }}" alt="">
    </div>
    <div class="wrap prani-feature__wrap">
      <div class="prani-feature__content">
        <div class="prani-feature__copy home-reveal home-reveal--from-right home-reveal--delay-1">
          <img class="deco-vector prani-feature__vector--rayo" src="{{ asset('img/animaton/rayo.svg') }}" alt="" aria-hidden="true">
          <h2 class="section-title text-pink" id="prani-title">prani</h2>
          <p class="section-body text-white">Programa de asesorías presenciales que conecta a realizadores con expertos
            de la industria
            audiovisual para
            potenciar historias, desarrollo visual y estrategias de producción en cortometrajes de animación en
            desarrollo.
          </p>
        </div>
        <ul class="prani-feature__facts home-reveal home-reveal--from-right home-reveal--delay-2" aria-label="Datos del programa Prani">
          <li>
            <span class="prani-feature__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none">
                <rect x="3.5" y="5" width="17" height="16" rx="2" />
                <path d="M7.5 3v4M16.5 3v4M3.5 10h17M8 14h3M8 17h6" />
              </svg>
            </span>
            <span>4–6 nov.</span>
          </li>
          <li>
            <span class="prani-feature__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" />
                <circle cx="12" cy="10" r="2.5" />
              </svg>
            </span>
            <span>Trujillo</span>
          </li>
          <li>
            <span class="prani-feature__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none">
                <circle cx="9" cy="8" r="3.5" />
                <path d="M2.8 20v-1.5a6.2 6.2 0 0 1 12.4 0V20H2.8ZM16 5a3.5 3.5 0 0 1 0 6.8M18 14a5.2 5.2 0 0 1 3.2 4.8V20h-3" />
              </svg>
            </span>
            <span>6 proyectos</span>
          </li>
          <li>
            <span class="prani-feature__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z" />
              </svg>
            </span>
            <span>3 asesores</span>
          </li>
        </ul>
        <div class="prani-feature__action home-reveal home-reveal--from-right home-reveal--delay-1">
          <a class="button button--pink" href="{{ route('public.prani') }}#programa">Ver programa</a>
        </div>
      </div>
    </div>
  </section>


  <!-- SECCIÓN: Acceso a Ediciones -->
  <section class="editions-strip" data-cursor-tone="navy" aria-labelledby="editions-strip-title">
    <div class="wrap editions-strip__wrap">
      <div class="editions-strip__copy home-reveal home-reveal--from-left home-reveal--delay-1">
        <p class="eyebrow text-pink">Un viaje por el festival</p>
        <h2 class="section-title" id="editions-strip-title">Revive nuestras ediciones</h2>
        <p class="section-body">Descubre las películas, historias y momentos que hicieron especial cada edición de
          Aynimation.</p>
      </div>
      <div class="home-reveal home-reveal--from-right home-reveal--delay-2">
        <a class="button button--green editions-strip__cta" href="{{ route('public.ediciones') }}">
          Ver ediciones pasadas <span aria-hidden="true">→</span>
        </a>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const revealItems = Array.from(document.querySelectorAll('.home-reveal'));
      const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      if (!reducedMotion && 'IntersectionObserver' in window) {
        document.documentElement.classList.add('home-motion');
        const revealObserver = new IntersectionObserver(function(entries, observer) {
          entries.forEach(function(entry) {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          });
        }, {
          threshold: 0.12,
          rootMargin: '0px 0px -36px 0px'
        });

        revealItems.forEach(function(item) {
          revealObserver.observe(item);
        });
      } else {
        revealItems.forEach(function(item) {
          item.classList.add('is-visible');
        });
      }

      const character = document.getElementById('hero-character');
      const maxX = 16;
      const maxY = 12;
      if (character && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        const eyeDelay = 200;
        document.addEventListener('pointermove', function(event) {
          const bounds = character.getBoundingClientRect();
          const x = ((event.clientX - bounds.left) / bounds.width) * 2 - 1;
          const y = ((event.clientY - bounds.top) / bounds.height) * 2 - 1;
          const eyeX = `${Math.max(-1, Math.min(1, x)) * maxX}px`;
          const eyeY = `${Math.max(-1, Math.min(1, y)) * maxY}px`;
          setTimeout(function() {
            character.style.setProperty('--eye-x', eyeX);
            character.style.setProperty('--eye-y', eyeY);
          }, eyeDelay);
        });

        document.addEventListener('pointerleave', function() {
          setTimeout(function() {
            character.style.setProperty('--eye-x', '0px');
            character.style.setProperty('--eye-y', '0px');
          }, eyeDelay);
        });
      } else if (character && !reducedMotion) {
        /* Sin mouse (mobile): cada 2 segundos los ojos miran a un punto aleatorio. */
        setInterval(function() {
          const x = Math.random() * 2 - 1;
          const y = Math.random() * 2 - 1;
          character.style.setProperty('--eye-x', `${x * maxX}px`);
          character.style.setProperty('--eye-y', `${y * maxY}px`);
        }, 2000);
      }

      /* LOGO ANIMADO: entrada con rebote, gelatina al tocar cada letra y una ola cada cierto tiempo. */
      const logo = document.querySelector('.home-hero__title-desktop');
      if (logo && !reducedMotion) {
        const texto = logo.textContent.trim();
        logo.closest('h1').setAttribute('aria-label', texto);
        logo.textContent = '';

        const letras = Array.from(texto).map(function(caracter, indice) {
          const letra = document.createElement('span');
          letra.className = 'logo-letra';
          letra.textContent = caracter;
          letra.setAttribute('aria-hidden', 'true');
          letra.style.setProperty('--i', indice);
          logo.appendChild(letra);
          return letra;
        });

        /* Reinicia una animación aunque la letra ya la tenga aplicada. */
        const animarLetra = function(letra, clase) {
          letra.classList.remove('logo-letra--entrada', 'logo-letra--gelatina', 'logo-letra--ola');
          void letra.offsetWidth;
          letra.classList.add(clase);
        };

        letras.forEach(function(letra) {
          animarLetra(letra, 'logo-letra--entrada');

          letra.addEventListener('animationend', function() {
            letra.classList.remove('logo-letra--entrada', 'logo-letra--gelatina', 'logo-letra--ola');
          });

          ['pointerenter', 'pointerdown'].forEach(function(evento) {
            letra.addEventListener(evento, function() {
              if (letra.classList.contains('logo-letra--entrada')) return;
              animarLetra(letra, 'logo-letra--gelatina');
            });
          });
        });

        setInterval(function() {
          if (document.hidden) return;
          letras.forEach(function(letra) {
            if (letra.classList.contains('logo-letra--entrada')) return;
            animarLetra(letra, 'logo-letra--ola');
          });
        }, 7000);
      }

    });
  </script>
@endpush

@push('estilos')
  <style>
    /* ===== BASE Y MEDIDAS COMPARTIDAS DE HOME ===== */
    :root {
      --home-section-height: 70dvh;
    }

    /* ===== HERO PRINCIPAL ===== */
    .home-hero {
      padding-top: 100px;
      position: relative;
      display: flex;
      align-items: center;
      min-height: 100vh;
      min-height: 100dvh;
      box-sizing: border-box;
      overflow: hidden;
      color: var(--white);
      background: var(--navy);
      --home-character-scale: 1;
      --home-copy-width: min(1000px, 60vw);

      /* Variables para manipular tamaño y posición de la mascota (Desktop) */
      --mascot-width: min(80vw, 1400px);
      --mascot-x: 25%;
      --mascot-y: 35%;
      --mascot-scale: 1;
    }

    .home-hero__wrap {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 30px;
      width: 100%;
    }

    .home-hero__copy {
      position: relative;
      z-index: 2;
      width: var(--home-copy-width);
    }

    /* POSICIÓN DE VECTORES DEL HERO (escritorio): ajusta top/left/bottom y width
                                   en cada variante. v1 = arriba, v2 = centro, v3 = abajo. */
    .home-hero__vector {
      z-index: 5;
    }

    .home-hero__vector--v1 {
      top: 0%;
      left: 0%;
      width: clamp(88px, 12vw, 180px);
    }

    .home-hero__vector--v2 {
      top: 32%;
      left: 3%;
      width: clamp(44px, 7vw, 105px);
      /* Estrellita flotando y palpitando. Usa translate/scale/rotate (no transform) para no pisar otros transform. */
      animation: home-estrella-flotar 4.5s ease-in-out infinite;
    }

    @keyframes home-estrella-flotar {
      0%,
      100% {
        translate: 0 0;
        scale: 1;
        rotate: 0deg;
      }

      50% {
        translate: 0 -5px;
        scale: 1.05;
        rotate: 3deg;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      .home-hero__vector--v2 {
        animation: none;
      }
    }

    .home-hero__vector--v3 {
      bottom: 0%;
      left: 0;
      width: clamp(88px, 12vw, 180px);
    }

    .home-hero h1 {
      max-width: 700px;
      margin: 0;
      /* ÚNICA EXCEPCIÓN: el nombre Aynimation del hero Home es mayor que los demás heroes. */
      font: 400 var(--type-hero-home)/.92 var(--font-display);
      letter-spacing: 2px;
    }

    /* ===== LOGO ANIMADO (letras generadas por JS) ===== */
    .home-hero__title-desktop {
      white-space: nowrap;
    }

    .logo-letra {
      display: inline-block;
      transform-origin: center bottom;
      cursor: default;
    }

    /* Entrada: cada letra cae, se aplasta al tocar el piso y rebota. */
    .logo-letra--entrada {
      animation: logo-caida .9s cubic-bezier(.3, .7, .4, 1) calc(250ms + var(--i) * 70ms) both;
    }

    /* Al pasar el mouse o tocar la letra. */
    .logo-letra--gelatina {
      animation: logo-gelatina .7s ease-out;
    }

    /* Ola periódica que recorre la palabra. */
    .logo-letra--ola {
      animation: logo-ola .8s ease-in-out calc(var(--i) * 60ms);
    }

    @keyframes logo-caida {
      0% {
        opacity: 0;
        transform: translateY(-120%) scale(.85, 1.25);
      }

      45% {
        opacity: 1;
        transform: translateY(0) scale(1.25, .7);
      }

      62% {
        transform: translateY(-22%) scale(.9, 1.12);
      }

      78% {
        transform: translateY(0) scale(1.1, .9);
      }

      90% {
        transform: translateY(0) scale(.97, 1.03);
      }

      100% {
        opacity: 1;
        transform: none;
      }
    }

    @keyframes logo-gelatina {
      0% {
        transform: none;
      }

      25% {
        transform: scale(1.25, .75);
      }

      40% {
        transform: scale(.8, 1.2);
      }

      55% {
        transform: scale(1.12, .88);
      }

      70% {
        transform: scale(.95, 1.05);
      }

      85% {
        transform: scale(1.03, .97);
      }

      100% {
        transform: none;
      }
    }

    @keyframes logo-ola {
      0% {
        transform: none;
      }

      30% {
        transform: translateY(-22%) scale(.92, 1.1) rotate(-6deg);
      }

      55% {
        transform: translateY(0) scale(1.1, .9);
      }

      75% {
        transform: translateY(-5%);
      }

      100% {
        transform: none;
      }
    }

    .home-hero__text {
      max-width: 510px;
      margin: 30px 0 24px;
      font-size: var(--type-body);
    }

    /* ARTE DEL HERO: el personaje vuelve a ser absoluto para no romper la altura al ser gigante */
    .hero-art {
      position: absolute;
      z-index: 1;
      right: 0;
      bottom: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      background: transparent;
    }

    .hero-art__character {
      position: relative;
      width: var(--mascot-width);
      aspect-ratio: 1112 / 1077;
      margin: 0;
      transform: translate(var(--mascot-x), var(--mascot-y)) scale(var(--mascot-scale));
      transform-origin: center center;
    }

    .hero-art__body,
    .hero-art__eyes {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      display: block;
      object-fit: contain;
    }

    .hero-art__body {
      z-index: 0;
    }

    .hero-art__eyes {
      z-index: 1;
      transform: translate(var(--eye-x, 0px), var(--eye-y, 0px));
      transition: transform 0.5s ease-out;
      will-change: transform;
    }

    /* ===== NOSOTROS Y SELECCIÓN OFICIAL =====
                     Vectores v4-v7: posiciones editables en relación con cada bloque. */
    .home-story {
      position: relative;
      height: var(--home-section-height);
      min-height: var(--home-section-height);
      padding: 0;
      overflow: visible;
    }

    .home-story__wrap {
      height: 100%;
      display: flex;
      align-items: center;
    }

    .home-story__wrap--reverse {
      justify-content: flex-start;
    }

    .home-story--team {
      /* z-index: 2; */
      color: var(--navy);
      background: var(--cream);
    }

    .home-story--team .home-story__wrap {
      justify-content: flex-end;
    }

    .home-story--selection {
      /* z-index: 1; */
      color: var(--white);
      background: var(--navy);
    }

    .home-story__media {
      position: absolute;
      top: 0;
      width: 50%;
      height: 100%;
      min-height: 0;
      margin: 0;
      overflow: hidden;
      background: var(--navy);
    }

    .home-story--team .home-story__media {
      left: 0;
    }

    .home-story--selection .home-story__media {
      right: 0;
    }

    .home-story__media img {
      width: 100%;
      height: 100%;
      display: block;
      object-fit: cover;
    }

    .home-story--team .home-story__media img {
      object-position: 52% center;
    }

    .home-story__copy {
      position: relative;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: flex-start;
      z-index: 2;
      width: 50%;
      max-width: none;
      height: 100%;
      padding: 38px 0;
    }

    .home-story--team .home-story__copy {
      padding-left: clamp(44px, 5vw, 100px);
    }

    .home-story--selection .home-story__copy {
      padding-right: clamp(24px, 4vw, 80px);
    }



    .home-story__copy .section-title {
      color: currentColor;
      font-size: var(--type-section);
      letter-spacing: 1px;
    }

    .home-story__copy .section-body {
      color: currentColor;
    }

    .home-story__edition {
      color: var(--pink) !important;
      font: 400 28px/1 var(--font-display);
    }



    .home-story__vector {
      z-index: 20;
    }

    .home-story__vector--v4 {
      top: 10%;
      left: 53%;
      width: clamp(32px, 3vw, 60px);
    }

    .home-story__vector--v5 {
      bottom: -12%;
      left: -3.5%;
      width: clamp(62px, 8vw, 120px);
    }

    .home-story__vector--v6 {
      top: 18%;
      left: 6%;
      width: clamp(32px, 3vw, 64px);

    }

    .home-story__vector--v7 {
      top: -10%;
      right: -3.8%;
      width: clamp(62px, 8vw, 120px);
    }

    .prani-feature {
      position: relative;
      height: var(--home-section-height);
      min-height: var(--home-section-height);
      padding: 0;
      overflow: hidden;
      background: var(--lime);

      /* Variables para manipular tamaño y posición de la mascota (Desktop) */
      --mascot-width: min(52vw, 720px);
      --mascot-x: -4%;
      --mascot-y: 20%;
      --mascot-scale: 1;
    }

    .prani-feature__art {
      position: absolute;
      left: 0;
      top: 0;
      width: 45%;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: flex-start;
      overflow: hidden;
      pointer-events: none;
    }

    /* ARTE PRANI: desplaza el personaje a la izquierda para que llegue al borde. */
    .prani-feature__art img {
      width: var(--mascot-width);
      max-width: 100%;
      height: auto;
      flex: 0 0 auto;
      display: block;
      object-fit: contain;
      object-position: left center;
      transform: translate(var(--mascot-x), var(--mascot-y)) scale(var(--mascot-scale));
      transform-origin: center center;
    }

    .prani-feature__wrap {
      height: 100%;
      display: flex;
      justify-content: flex-end;
      align-items: center;
      gap: clamp(30px, 3vw, 70px);
    }

    .prani-feature__content {
      width: 55%;
      height: 100%;
      padding: 36px 0 36px 16px;
      display: grid;
      grid-template-columns: minmax(0, 1fr) minmax(150px, .48fr);
      grid-template-rows: auto auto;
      align-content: center;
      column-gap: clamp(18px, 2.4vw, 34px);
      row-gap: 0;
    }

    .prani-feature__copy {
      position: relative;
      z-index: 1;
      grid-column: 1;
      grid-row: 1;
      max-width: 580px;
      width: 100%;
      justify-self: end;
    }

    .prani-feature__action {
      grid-column: 1;
      grid-row: 2;
      max-width: 580px;
      width: 100%;
      justify-self: end;
    }

    .prani-feature__vector--rayo {
      top: -45px;
      left: -50px;
      width: clamp(32px, 4vw, 42px);
    }

    .prani-feature__vector--scribble {
      bottom: -6%;
      right: -3%;
      width: clamp(120px, 19vw, 240px);
      transform: rotate(-13deg);
    }



    .prani-feature__copy .section-title {
      font-size: 80px;
    }

    .prani-feature__copy>p:not(.eyebrow) {
      color: var(--pink);
      font-size: var(--type-body);
      line-height: 1.2;
    }

    .prani-feature__facts {
      grid-column: 2;
      grid-row: 1 / span 2;
      align-self: center;
      min-width: 0;
      margin: 0;
      padding: 0;
      display: grid;
      gap: 16px;
      list-style: none;
      color: var(--pink);
    }

    .prani-feature__facts li {
      display: flex;
      align-items: center;
      gap: 11px;
      font-size: var(--type-supporting);
      line-height: 1.2;
    }

    .prani-feature__icon {
      width: 42px;
      height: 42px;
      flex: 0 0 42px;
      display: grid;
      place-items: center;
      border-radius: 50%;
      background: var(--navy);
    }

    .prani-feature__icon svg {
      width: 22px;
      height: 22px;
      stroke: var(--lime);
      stroke-width: 1.7;
      stroke-linecap: round;
      stroke-linejoin: round;
    }

    /* ===== ACCESO A EDICIONES ===== */
    .editions-strip {
      background: var(--white);
    }

    .editions-strip__wrap {
      min-height: 350px;
      padding-top: 42px;
      padding-bottom: 42px;
      display: grid;
      grid-template-columns: minmax(0, 1fr) auto;
      justify-content: start;
      align-items: center;
      gap: 28px;
    }



    .editions-strip__copy .section-title {
      margin-bottom: 8px;
    }

    .editions-strip__copy .section-body {
      max-width: 620px;
      margin: 0;
      line-height: 1.5;
    }

    .editions-strip__cta {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      white-space: nowrap;
    }

    .editions-strip__cta span {
      font-size: 21px;
      line-height: .8;
    }

    /* ===== ANIMACIONES DE ENTRADA ===== */
    .home-motion .home-reveal {
      opacity: 0;
      transform: translate3d(0, 24px, 0);
      transition: opacity .72s ease, transform .72s cubic-bezier(.2, .7, .2, 1);
    }

    .home-motion .home-reveal--from-left {
      transform: translate3d(-34px, 0, 0);
    }

    .home-motion .home-reveal--from-right {
      transform: translate3d(34px, 0, 0);
    }

    .home-motion .home-reveal--visual {
      transform: translate3d(0, 20px, 0) scale(.96);
    }

    .home-motion .home-reveal.is-visible {
      opacity: 1;
      transform: none;
    }

    .home-motion .home-reveal--delay-1 {
      transition-delay: 120ms;
    }

    .home-motion .home-reveal--delay-2 {
      transition-delay: 240ms;
    }

    @media (max-width: 1500px) {

      .home-story__vector--v6 {
        left: 45vw;
      }
    }

    /* ===== AJUSTES RESPONSIVOS ===== */
    @media (max-width: 900px) {
      .home-hero {
        min-height: 100vh;
        min-height: 100dvh;
        --home-copy-width: min(480px, 56vw);
        /* Manipulación de la mascota en Tablet */
        --mascot-width: min(100vw, 1500px);
        --mascot-x: 30%;
        --mascot-y: 32%;
      }

      .home-hero h1 {
        font-size: clamp(54px, 8.5vw, 84px);
      }

      .home-hero__text {
        font-size: 16px;
        margin: 20px 0 20px;
        max-width: 440px;
      }

      .home-hero__copy {
        padding: 0;
      }

      .hero-art__character {
        opacity: 0.95;
      }

      .home-story__copy {
        padding-top: 32px;
        padding-bottom: 32px;
      }

      .home-story__vector--v4 {
        top: 51%;
        right: 7%;
        left: auto;
        width: 58px;
      }

      .home-story__vector--v5 {
        bottom: -7%;
        left: 0%;
        width: 68px;
      }

      .home-story__vector--v6 {
        top: 8%;
        width: 36px;
      }

      .home-story__vector--v7 {
        top: 39%;
        right: -3%;
        width: 68px;
      }

      .prani-feature {
        height: auto;
        padding: 0;

        /* Variables de la mascota en Tablet */
        --mascot-width: min(48vw, 480px);
        --mascot-x: -5%;
        --mascot-y: 0%;
      }

      .prani-feature__content {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 0;
      }

      .prani-feature__vector--rayo {
        top: -2%;
      }

      .prani-feature__copy,
      .prani-feature__action,
      .prani-feature__facts {
        grid-column: auto;
        grid-row: auto;
        max-width: 100%;
        width: 100%;
      }

      .prani-feature__action {
        display: flex;
        justify-content: flex-start;
      }

      .prani-feature__facts li {
        gap: 8px;
        font-size: var(--type-supporting);
      }

      .prani-feature__icon {
        width: 36px;
        height: 36px;
        flex-basis: 36px;
      }

      .prani-feature__facts {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        padding: 0;
        margin: 0 0 24px 0;
        border-left: 0;
      }

      .editions-strip__wrap {
        gap: 24px;
      }
    }

    @media (max-width: 640px) {
      .prani-feature__vector--scribble {
        display: none;
      }

      .home-hero {
        min-height: 100vh;
        min-height: 100dvh;
        padding-top: 100px;
        padding-bottom: 40px;
        box-sizing: border-box;
        --home-copy-width: 100%;

        /* Variables para manipular tamaño y posición de la mascota en Móvil */
        --mascot-width: min(80vh, 1000px);
        --mascot-x: 35%;
        --mascot-y: 30%;
        --mascot-margin-top: 0px;
      }

      .home-hero__wrap {
        flex-direction: column;
        align-items: center;
        text-align: center;
      }

      .home-hero__copy {
        width: 100%;
        padding: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        margin-top: -20vh;
      }

      .home-hero h1 {
        font-size: var(--type-hero-home);
        text-align: center;
      }

      .home-hero__text {
        font-size: var(--type-body);
        margin: 18px auto 0;
        text-align: center;
        max-width: 480px;
      }

      .home-hero .button {
        align-self: center;
      }

      .home-hero .hero-actions {
        justify-content: center;
      }

      .hero-art {
        margin-top: var(--mascot-margin-top, 24px);
      }

      .hero-art__character {
        margin: 0 auto;
      }

      /* POSICIÓN DE VECTORES DEL HERO (móvil) */
      .home-hero__vector--v1 {
        width: 30vw;
      }

      .home-hero__vector--v2 {
        top: 75px;
        left: 70%;
        width: 54px;
      }

      .home-hero__vector--v3 {
        bottom: 0%;
        left: 0%;
        width: 104px;
      }

      /* ===== STORY SECTIONS (NOSOTROS Y SELECCIÓN) ===== */
      .home-story {
        height: auto;
        min-height: 0;
        padding: 0;
      }

      .home-story__wrap {
        height: auto;
        display: flex;
        flex-direction: column;
        padding-left: 0;
        padding-right: 0;
      }

      .home-story--selection .home-story__wrap {
        flex-direction: column-reverse;
      }

      .home-story__media {
        position: relative;
        top: auto;
        left: auto;
        right: auto;
        width: 100%;
        height: clamp(230px, 65vw, 320px);
        min-height: 0;
      }

      .home-story__copy {
        width: 100%;
        height: auto;
        min-height: 0;
        padding: 36px 24px;
        box-sizing: border-box;
      }

      .home-story--team .home-story__copy,
      .home-story--selection .home-story__copy {
        padding-left: 24px;
        padding-right: 24px;
      }

      .home-story__copy .section-title {
        font-size: var(--type-section);
      }

      .home-story__copy .section-body {
        font-size: var(--type-body);
      }

      .home-story--selection .button {
        align-self: flex-end;
      }

      .home-story__vector--v4 {
        top: 47%;
        right: 5%;
        width: 44px;
      }

      .home-story__vector--v5 {
        bottom: -5%;
        left: 0%;
        width: 56px;
      }

      .home-story__vector--v6 {
        top: 30%;
        left: 4%;
        width: 36px;
      }

      .home-story__vector--v7 {
        top: 43%;
      }

      /* ===== PRANI FEATURE ===== */
      .prani-feature {
        position: relative;
        height: auto;
        min-height: 0;
        padding: 0;
        padding-bottom: var(--mascot-space, 340px);

        /* Variables para manipular tamaño y posición de la mascota en Móvil */
        --mascot-width: min(100vw, 500px);
        --mascot-x: -15%;
        --mascot-y: 40%;
        --mascot-scale: 1;
        --mascot-bottom: 20px;
        --mascot-space: 250px;
        /* Espacio reservado para la mascota debajo de la info */
      }

      .prani-feature__wrap {
        height: auto;
        width: 100%;
        display: block;
      }

      .prani-feature__art {
        position: absolute;
        top: auto;
        bottom: var(--mascot-bottom, 20px);
        left: 0;
        right: 0;
        width: 100%;
        height: auto;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0;
        padding: 0;
        overflow: visible;
        pointer-events: none;
      }

      .prani-feature__art img {
        width: var(--mascot-width);
        max-width: none;
        height: auto;
        display: block;
        object-fit: contain;
        transform: translate(var(--mascot-x), var(--mascot-y)) scale(var(--mascot-scale));
        transform-origin: center bottom;
      }

      .prani-feature__content {
        width: 100%;
        height: auto;
        display: flex;
        flex-direction: column;
        gap: 0;
        padding: 40px 0 0;
      }

      .prani-feature__vector--rayo {
        top: -5%;
        right: 35%;
        left: auto;
      }

      .prani-feature__copy {
        padding: 0;
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
      }

      .prani-feature__action {
        display: flex;
        justify-content: flex-end;
        width: 100%;
      }

      .prani-feature__copy .eyebrow {
        font-size: var(--type-eyebrow);
      }

      .prani-feature__copy .section-title {
        font-size: var(--type-section);
      }

      .prani-feature__facts {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px 10px;
        padding: 0;
        margin: 0 0 24px 0;
      }

      .prani-feature__facts li {
        font-size: var(--type-supporting);
      }

      .prani-feature__icon {
        width: 34px;
        height: 34px;
        flex-basis: 34px;
      }

      /* ===== EDITIONS STRIP ===== */
      .editions-strip {
        padding: 0;
      }

      .editions-strip__wrap {
        min-height: 0;
        padding-top: 36px;
        padding-bottom: 36px;
        grid-template-columns: minmax(0, 1fr);
        gap: 20px;
      }

      .editions-strip__copy .section-title {
        font-size: var(--type-section);
      }

      .editions-strip__copy .section-body {
        font-size: var(--type-body);
      }

      .editions-strip__cta {
        width: 100%;
        justify-content: center;
      }

      .home-motion .home-reveal--from-left,
      .home-motion .home-reveal--from-right {
        transform: translate3d(0, 20px, 0);
      }
    }

    @media (prefers-reduced-motion: reduce) {
      .hero-art__eyes {
        transition: none;
      }

      .home-motion .home-reveal {
        opacity: 1;
        transform: none;
        transition: none;
      }
    }
  </style>
@endpush
