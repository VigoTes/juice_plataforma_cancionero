@extends('public.layout')

@section('title', 'Selección Oficial — Aynimation')
@section('meta_description',
  'Conoce la Selección Oficial del Festival de Animación Aynimation y el proceso para
  participar.')

@section('content')
  <!-- SECCIÓN: Hero de Selección Oficial -->
  <section class="selection-hero" data-cursor-tone="navy" aria-labelledby="selection-title">
    <picture class="selection-hero__picture">
      @if($hero && $hero->getImgMobileUrl())
        <source media="(max-width: 767px)" srcset="{{ $hero->getImgMobileUrl() }}">
      @endif
      <img class="selection-hero__background" 
           src="{{ ($hero && $hero->getImgDesktopUrl()) ? $hero->getImgDesktopUrl() : asset('img/animaton/gallery/eyes-in-the-garden.jpg') }}" 
           alt="" aria-hidden="true">
    </picture>
    <img class="deco-vector selection-vector selection-vector--hero" src="{{ asset('img/animaton/v16.svg') }}" alt=""
      aria-hidden="true">
    <div class="wrap">
      <div class="selection-hero__copy">
        <h1 id="selection-title" class="hero-title text-white">Selección<br>Oficial</h1>

        <div class="selection-hero__info">
          @include('public.partials.etiquetas', [
              'texto1' => $hero ? $hero->getDato('etiqueta_1', 'iv Edición') : 'iv Edición',
              'texto2' => $hero ? $hero->getDato('etiqueta_2', '2026') : '2026',
              'bg1' => 'var(--green)',
              'color1' => 'var(--navy)',
              'bg2' => 'var(--lime)',
              'color2' => 'var(--navy)',
              'class' => 'selection-hero__etiquetas',
          ])
          <div class="selection-hero__text">
            @if ($hero && !empty($hero->descripcion))
              {!! $hero->descripcion !!}
            @else
              <p class="selection-hero__announcement">¡Abrimos convocatoria!</p>
              <p>Postula tu cortometraje de animación en nuestras categorías oficiales.</p>
            @endif
          </div>
        </div>

        @if ($hero && count($hero->getBotones()) > 0)
          <div class="hero-actions">
            @foreach ($hero->getBotones() as $btn)
              <a class="{{ $btn['clase'] ?? 'button button--pink' }}" target="_blank" href="{{ $btn['url'] }}">{{ $btn['texto'] }}</a>
            @endforeach
          </div>
        @else
          <div class="hero-actions">
            <a class="button button--pink" href="#convocatoria">Conoce nuestras bases</a>
          </div>
        @endif
      </div>
    </div>
  </section>

  <!-- SECCIÓN: Convocatoria y categorías -->
  <section class="selection-overview" data-cursor-tone="cream" id="convocatoria" aria-labelledby="convocatoria-title">
    <img class="deco-vector selection-vector selection-vector--overview" src="{{ asset('img/animaton/v14.svg') }}"
      alt="" aria-hidden="true">

    <figure class="selection-overview__media blob-container blob-left">
      <img src="{{ ($seleccion && !empty($seleccion->url_foto)) ? $seleccion->url_foto : asset('img/seleccion-oficial.jpg') }}"
        alt="{{ $seleccion->titulo ?? 'Fotograma de animación con un gato en medio de un remolino azul' }}">
    </figure>
    <div class="wrap selection-overview__wrap">
      <div class="selection-overview__copy">
        <h2 id="convocatoria-title" class="section-title convocatoria-title">
          {!! $seleccion ? nl2br(e($seleccion->titulo)) : 'Convocatoria<br>Selección Oficial' !!}
        </h2>
        <h3 class="section-title nuestras-categorias">Nuestras categorías</h3>
        <ul class="selection-categories">
          @if($seleccion && count($seleccion->getCategorias()) > 0)
            @foreach($seleccion->getCategorias() as $categoria)
              <li>{{ $categoria }}</li>
            @endforeach
          @else
            <li>Cortometraje de Animación Peruano</li>
            <li>Cortometraje de Animación Latinoamericano</li>
            <li>Cortometraje de Animación Internacional</li>
            <li>Competencia Nacional de Cortometraje de Estudiante</li>
          @endif
        </ul>
        @if($seleccion)
          @if(!empty($seleccion->getUrlFormulario()) || !empty($seleccion->getUrlFilmfreeway()))
            <div class="selection-apply__actions">
              @if(!empty($seleccion->getUrlFormulario()))
                <a class="button button--navy" href="{{ $seleccion->getUrlFormulario() }}"
                  @if(str_starts_with($seleccion->getUrlFormulario(), 'http')) target="_blank" rel="noopener noreferrer" @endif>Postula <span class="button-highlight">Formulario</span></a>
              @endif
              @if(!empty($seleccion->getUrlFilmfreeway()))
                <a class="button button--green" href="{{ $seleccion->getUrlFilmfreeway() }}"
                  @if(str_starts_with($seleccion->getUrlFilmfreeway(), 'http')) target="_blank" rel="noopener noreferrer" @endif>Postula <span class="button-highlight">FilmFreeWay</span></a>
              @endif
            </div>
          @endif
        @endif
        @if($seleccion && count($seleccion->getEstadisticas()) > 0)
          <div class="stats-grid" aria-label="Estadísticas de participación">
            @foreach($seleccion->getEstadisticas() as $st)
              <div>
                <strong class="animar-numero">{{ $st['valor'] ?? '' }}</strong>
                <span>{{ $st['etiqueta'] ?? '' }}</span>
              </div>
            @endforeach
          </div>
        @elseif(!$seleccion)
          <div class="stats-grid" aria-label="Estadísticas de participación">
            <div><strong class="animar-numero">+500</strong><span>Cortos animados en competencia en total</span></div>
            <div><strong class="animar-numero">+170</strong><span>Cortos animados internacionales en competencia</span></div>
            <div><strong class="animar-numero">+340</strong><span>Cortos animados nacionales en competencia</span></div>
          </div>
        @endif
      </div>
    </div>
  </section>

  @if(isset($jurados) && $jurados->isNotEmpty())
  <!-- SECCIÓN: Jurados -->
  <section class="selection-jury" data-cursor-tone="cream" id="jurados" aria-labelledby="jury-title">
    <img class="deco-vector selection-vector selection-vector--jury-star" src="{{ asset('img/animaton/v4.svg') }}"
      alt="" aria-hidden="true">
    <img class="deco-vector selection-vector selection-vector--jury-lines" src="{{ asset('img/animaton/v12.svg') }}"
      alt="" aria-hidden="true">
    <div class="wrap selection-jury__wrap">
      <header class="selection-jury__heading">
        <h2 id="jury-title" class="section-title">Jurados</h2>
      </header>
      <div class="person-grid selection-jury__grid">
        @foreach ($jurados as $juror)
          <article class="person-card jury-card--{{ ($loop->index % 6) + 1 }}">
            <div class="person-card__portrait">
              <img src="{{ $juror->url_foto ?: asset('img/animaton/jurado-persona.png') }}" alt="{{ $juror->titulo }}"
                loading="lazy" decoding="async">
            </div>
            <p class="person-card__bio">{{ $juror->descripcion }}</p>
          </article>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  <!-- SECCIÓN: Proceso de postulación -->
  <section class="selection-process" data-cursor-tone="cream" id="proceso" aria-labelledby="process-title">
    <img class="deco-vector selection-vector selection-vector--process" src="{{ asset('img/animaton/v7.svg') }}"
      alt="" aria-hidden="true">
    <div class="wrap selection-process__wrap">
      <h2 class="section-title" id="process-title">Proceso de postulación</h2>
      <div class="process-steps selection-process__steps">
        <article class="process-step">
          <div class="process-step__number">
            <img src="{{ asset('img/animaton/v17.svg') }}" class="process-step__bg" alt="" aria-hidden="true">
            <span>01</span>
          </div>
          <p class="process-step__text">Revisa<br>las bases</p>
        </article>

        <img src="{{ asset('img/animaton/flecha1.svg') }}" class="process-step__arrow" alt="" aria-hidden="true">

        <article class="process-step">
          <div class="process-step__number">
            <img src="{{ asset('img/animaton/v17.svg') }}" class="process-step__bg" alt="" aria-hidden="true">
            <span>02</span>
          </div>
          <p class="process-step__text">Completa el<br>formulario</p>
        </article>

        <img src="{{ asset('img/animaton/flecha1.svg') }}" class="process-step__arrow" alt=""
          aria-hidden="true">

        <article class="process-step">
          <div class="process-step__number">
            <img src="{{ asset('img/animaton/v17.svg') }}" class="process-step__bg" alt=""
              aria-hidden="true">
            <span>03</span>
          </div>
          <p class="process-step__text">Sube tu<br>cortometraje</p>
        </article>

        <img src="{{ asset('img/animaton/flecha1.svg') }}" class="process-step__arrow" alt=""
          aria-hidden="true">

        <article class="process-step">
          <div class="process-step__number">
            <img src="{{ asset('img/animaton/v17.svg') }}" class="process-step__bg" alt=""
              aria-hidden="true">
            <span>04</span>
          </div>
          <p class="process-step__text">Listo, estás<br>participando!!</p>
        </article>
      </div>
    </div>
  </section>

  <!-- SECCIÓN: Contacto -->
  <section class="cta-strip selection-contact" data-cursor-tone="pink" id="contacto" aria-labelledby="contact-title">
    <img class="deco-vector selection-vector selection-vector--contact-2" src="{{ asset('img/animaton/v2.svg') }}"
      alt="" aria-hidden="true">
    <img class="deco-vector selection-vector selection-vector--contact" src="{{ asset('img/animaton/v5.svg') }}"
      alt="" aria-hidden="true">
    <div class="wrap cta-strip__wrap">
      <div class="cta-strip__copy">
        <h2 class="section-title text-white" id="contact-title">Contáctanos</h2>
        <p class="section-body">Si tienes dudas sobre las bases, los requisitos o el proceso de postulación,
          escríbenos a nuestros
          canales de
          contacto. El equipo estará atento a tus consultas.</p>
      </div>
      <a class="button button--navy" href="mailto:aynimationfest@gmail.com">Escríbenos</a>
    </div>
  </section>
@endsection

@push('estilos')
  <style>
    /* ===== BASE DE SELECCIÓN OFICIAL =====
        Comparte el gutter de Home y permite que las imágenes lleguen a los bordes. */

    .selection-vector {
      z-index: 5;
    }

    .selection-hero {
      position: relative;
      isolation: isolate;
      min-height: 100vh;
      min-height: 100dvh;
      box-sizing: border-box;
      padding-top: 100px;
      padding-bottom: 44px;
      display: flex;
      align-items: center;
      overflow: hidden;
      background: var(--navy);
      color: var(--white);
    }

    .selection-hero::after {
      position: absolute;
      z-index: -1;
      inset: 0;
      background: linear-gradient(90deg, rgb(0 9 56 / 88%) 0%, rgb(0 9 56 / 65%) 48%, rgb(0 9 56 / 20%) 100%);
      content: '';
    }

    /* ARTE DE FONDO: el 45% vertical mantiene el foco visual del arte detrás del texto. */
    .selection-hero__picture {
      position: absolute;
      z-index: -2;
      inset: 0;
      width: 100%;
      height: 100%;
      display: block;
    }

    .selection-hero__background {
      position: absolute;
      z-index: -2;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center 45%;
    }

    .selection-hero__copy {
      position: relative;
      z-index: 2;
      width: min(620px, 65%);
      max-width: 620px;
    }

    .selection-hero__copy .eyebrow {
      width: fit-content;
      margin: 0 0 14px;
      padding: 5px 12px;
      border-radius: 4px;
      background: var(--green);
      color: var(--navy);
      font-size: var(--type-eyebrow);
      font-weight: 800;
    }

    .selection-hero__info {
      display: flex;
      align-items: center;
      gap: 20px;
      margin-bottom: 32px;
    }

    .selection-hero__etiquetas {
      font-size: 24px;
      flex-shrink: 0;
    }

    .selection-hero__announcement {
      margin: 0 0 4px;
      color: var(--white);
      font-size: 24px;
      font-weight: 700;
    }

    .selection-hero__copy p:not(.eyebrow, .selection-hero__announcement) {
      max-width: 470px;
      margin: 0;
      color: var(--white);
      font-size: var(--type-body);
      line-height: 1.35;
    }

    /* VECTORES DEL HERO: posiciones expresadas en porcentaje relativo a la sección. */
    .selection-vector--hero {
      top: 20%;
      left: 6%;
      width: clamp(32px, 4vw, 72px);
    }

    .selection-vector--hero-lines {
      bottom: 0%;
      left: 0%;
      width: clamp(100px, 15vw, 210px);
    }

    /* ===== CONVOCATORIA Y CATEGORÍAS ===== */
    .selection-overview {
      position: relative;
      min-height: 590px;
      padding: 0;
      overflow: visible;
      background: var(--cream);
    }

    .selection-overview__wrap {
      min-height: 590px;
      display: flex;
      justify-content: flex-end;
      align-items: stretch;
    }

    /* RECORTE DE IMAGEN: curva irregular del lado que se une al texto. */
    .selection-overview__media {
      position: absolute;
      top: 0;
      left: 0;
      width: 45%;
      height: 100%;
      min-height: 590px;
      margin: 0;
      overflow: hidden;
      background: var(--navy);
    }

    .selection-overview__media img {
      width: 100%;
      height: 100%;
      display: block;
      object-fit: cover;
      object-position: center;
    }

    .selection-overview__copy {
      align-self: center;
      width: 55%;
      max-width: none;
      padding: 100px 0 80px clamp(24px, 4vw, 72px);
    }



    .convocatoria-title {
      color: var(--navy);
      margin: 0 0 40px;
      line-height: 0.9;
      font-size: 56px;
    }

    .nuestras-categorias {
      font-size: 32px;
    }

    .title-icon {
      height: 0.85em;
      margin-left: 8px;
      vertical-align: middle;
      display: inline-block;
    }

    .selection-overview__copy h3.section-title {
      margin-bottom: 24px;
    }

    .selection-vector--overview {
      top: 5%;
      right: 20%;
      width: clamp(30px, 5vw, 70px);
    }

    .selection-categories {
      margin: 0 0 60px;
      padding: 0;
      display: grid;
      gap: 7px;
      list-style: none;
    }

    .selection-categories li {
      position: relative;
      padding-left: 26px;
      color: var(--navy);
      font-size: var(--type-body);
      line-height: 1.35;
    }

    .selection-categories li::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0.15em;
      width: 22px;
      height: 18px;
      background: url('{{ asset('img/animaton/v4.svg') }}') center / contain no-repeat;
    }

    .selection-vector--overview-image {
      right: 1%;
      bottom: 4%;
      width: clamp(62px, 8vw, 112px);
    }

    .selection-apply__actions {
      margin-bottom: 26px;
      display: flex;
      gap: 40px;
    }

    .selection-apply__actions .button {
      min-width: 0;
      min-height: 40px;
      border-radius: 12px;
      font-family: var(--font-body);
      font-weight: 600;
      color: var(--lime);
    }

    .button-highlight {
      font-family: var(--font-display);
      margin-left: 6px;
      letter-spacing: 1px;
      color: var(--lime);
    }


    .selection-jury {
      position: relative;
      isolation: isolate;
      padding-top: 120px;
      padding-bottom: 60px;
      overflow: hidden;
      background: var(--cream);
    }

    .selection-jury__heading {
      position: relative;
      z-index: 1;
      margin: 0 0 24px;
    }



    .selection-jury__heading .section-title {
      margin: 0;
    }

    .selection-vector--jury-star {
      top: 5%;
      left: 7%;
      width: clamp(38px, 4vw, 58px);
    }

    .selection-vector--jury-lines {
      top: 0%;
      right: -1%;
      width: clamp(150px, 22vw, 340px);
    }

    .selection-jury__grid {
      column-gap: clamp(24px, 5vw, 72px);
      row-gap: 42px;
    }

    .jury-card--2,
    .jury-card--6 {
      --jury-accent: var(--lime);
    }

    .jury-card--3,
    .jury-card--4 {
      --jury-accent: var(--navy);
    }

    .selection-process {
      position: relative;
      padding-top: 100px;
      padding-bottom: 60px;
      background: var(--cream);
      text-align: left;
    }

    .selection-process .section-title {
      margin-bottom: 40px;
    }

    .selection-vector--process {
      top: 12%;
      left: 8%;
      width: clamp(24px, 3vw, 44px);
    }



    .selection-process__steps {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-top: 60px;
      flex-wrap: wrap;
      gap: 20px;
    }

    .process-step {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 16px;
      width: 120px;
    }

    .process-step__number {
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      width: 90px;
      height: 90px;
    }

    .process-step__bg {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
      object-fit: contain;
    }

    .process-step__number span {
      position: relative;
      z-index: 1;
      font-family: var(--font-display);
      font-size: 44px;
      color: var(--navy);
      line-height: 1;
      padding-top: 4px;
      /* Centrado óptico de la tipografía display */
    }

    .process-step__text {
      margin: 0;
      font-family: var(--font-body);
      font-size: 17px;
      color: var(--navy);
      line-height: 1.2;
      font-weight: 700;
      text-align: center;
    }

    .process-step__arrow {
      width: clamp(40px, 6vw, 90px);
      margin-top: 35px;
      /* Alineación con el círculo de 90px */
      flex-shrink: 0;
    }

    .selection-contact {
      background: var(--pink);
      color: var(--navy);
    }

    .selection-vector--contact {
      top: 20%;
      right: 4.5%;
      width: clamp(90px, 14vw, 190px);
    }

    .selection-vector--contact-2 {
      top: 17%;
      left: 8%;
      width: clamp(40px, 3vw, 80px);
      transform: rotate(-60deg);
      /* Cambia el valor -15deg a los grados que prefieras */
    }

    /* ===== AJUSTES RESPONSIVOS ===== */
    @media (max-width: 900px) {
      .selection-hero {
        padding-top: 110px;
        padding-bottom: 48px;
      }

      .selection-hero__copy {
        width: min(560px, 80%);
      }

      .selection-overview {
        min-height: auto;
      }

      .selection-overview__wrap {
        min-height: auto;
      }

      .selection-overview__copy {
        width: 55%;
        padding: 48px 0 48px clamp(16px, 3vw, 40px);
      }

      .convocatoria-title {
        font-size: clamp(38px, 5.5vw, 48px);
        margin-bottom: 24px;
      }

      .selection-categories {
        margin-bottom: 40px;
      }

      .selection-apply__actions {
        gap: 16px;
        flex-wrap: wrap;
      }

      .selection-apply__actions a:first-child {
        margin-bottom: 0px !important;
      }

      .selection-vector--overview {
        top: 18%;
        right: 4%;
        left: auto;
      }

      .selection-jury__grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 36px 24px;
      }

      .selection-vector--jury-lines {
        width: 180px;
      }

      .selection-process__steps {
        justify-content: center;
        gap: clamp(10px, 2vw, 24px);
        margin-top: 40px;
      }

      .process-step__arrow {
        width: clamp(28px, 4vw, 50px);
        margin-top: 35px;
      }
    }

    @media (max-width: 640px) {
      .selection-hero {
        min-height: 100vh;
        min-height: 100dvh;
        box-sizing: border-box;
        padding-top: 100px;
        padding-bottom: 48px;
      }

      .selection-hero__copy {
        width: 100%;
        max-width: 100%;
      }

      .selection-hero__info {
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 24px;
      }

      .selection-hero__announcement {
        font-size: 20px;
      }

      .selection-hero__copy p:not(.eyebrow, .selection-hero__announcement) {
        font-size: var(--type-body);
      }

      .selection-vector--hero {
        top: 80px;
        left: 8%;
        width: 44px;
      }

      .selection-vector--hero-lines {
        width: 120px;
      }

      /* ===== CONVOCATORIA Y CATEGORÍAS (MÓVIL) ===== */
      .selection-overview {
        height: auto;
        min-height: 0;
        padding: 0;
      }

      .selection-overview__media {
        position: relative;
        top: auto;
        left: auto;
        width: 100%;
        height: clamp(230px, 68vw, 340px);
        min-height: 0;
        max-height: none;
        border-radius: 0;
      }

      .selection-overview__wrap {
        min-height: 0;
        height: auto;
        display: block;
      }

      .selection-overview__copy {
        width: 100%;
        padding: 36px 0 48px;
      }

      .convocatoria-title {
        font-size: var(--type-section);
        margin-bottom: 24px;
      }

      .nuestras-categorias {
        font-size: 24px;
        margin-bottom: 18px;
      }

      .selection-categories {
        margin-bottom: 32px;
      }

      .selection-categories li {
        font-size: var(--type-body);
      }

      .selection-apply__actions {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-bottom: 32px;
      }

      .selection-apply__actions .button {
        width: 100%;
        justify-content: center;
        min-height: 44px;
      }

      .selection-vector--overview {
        top: 22%;
        right: 6%;
        left: auto;
        width: 50px;
      }

      .selection-vector--overview-image {
        width: 70px;
      }

      /* ===== JURADOS (MÓVIL) ===== */
      .selection-jury {
        padding-top: 48px;
        padding-bottom: 52px;
      }

      .selection-jury__grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 36px;
      }

      .selection-jury .person-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
      }

      .selection-jury .person-card__portrait {
        width: 100%;
        height: min(76vw, 320px);
      }

      .selection-jury .person-card__bio {
        max-width: 320px;
        margin: 0 auto;
        font-size: var(--type-body);
      }

      .selection-vector--jury-star {
        top: 3%;
        left: auto;
        right: 6%;
        width: 42px;
      }

      .selection-vector--jury-lines {
        top: 0%;
        right: -8%;
        width: 125px;
      }

      /* ===== PROCESO DE POSTULACIÓN (MÓVIL) ===== */
      .selection-process {
        padding-top: 48px;
        padding-bottom: 54px;
        text-align: center;
      }

      .selection-process .section-title {
        margin-bottom: 32px;
        font-size: var(--type-section);
      }

      .selection-process__steps {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 16px;
        margin-top: 24px;
      }

      .process-step__arrow {
        width: 32px;
        height: auto;
        margin: 6px 0;
        transform: rotate(90deg);
      }

      .selection-vector--process {
        top: 3%;
        left: auto;
        right: 6%;
        width: 34px;
      }

      /* ===== CONTACTO (MÓVIL) ===== */
      .selection-vector--contact {
        top: auto;
        right: -6%;
        bottom: -6%;
        width: 100px;
      }

      .selection-vector--contact-2 {
        top: 6%;
        left: 4%;
        width: 42px;
      }
    }
  </style>
@endpush
