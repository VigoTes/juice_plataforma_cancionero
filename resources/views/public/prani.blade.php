@extends('public.layout')

@section('title', 'Prani — Aynimation')
@section('meta_description',
  'Conoce Prani, el programa de asesorías presenciales para proyectos peruanos de
  cortometraje de animación.')

@section('content')
  <!-- SECCIÓN: Hero Prani -->
  <section class="prani-hero" data-cursor-tone="lime" aria-labelledby="prani-title">
    <img class="deco-vector prani-vector--hero-character" src="{{ asset('img/animaton/v8.svg') }}" alt=""
      aria-hidden="true">
    <img class="deco-vector prani-vector--hero-pink" src="{{ asset('img/animaton/v9.svg') }}" alt=""
      aria-hidden="true">
    <img class="deco-vector prani-vector--hero-green" src="{{ asset('img/animaton/v10.svg') }}" alt=""
      aria-hidden="true">
    <div class="wrap prani-hero__wrap">
      <div class="prani-hero__copy">
        <h1 id="prani-title" class="hero-title text-pink">prani</h1>
        <div class="prani-hero__edition" aria-label="Quinta edición, del 4 al 6 de noviembre de 2026">
          @include('public.partials.etiquetas', [
              'texto1' => $hero ? $hero->getDato('etiqueta_1', 'V Edición') : 'V Edición',
              'texto2' => $hero ? $hero->getDato('etiqueta_2', '2026') : '2026',
              'bg1' => 'var(--navy)',
              'color1' => 'var(--lime)',
              'bg2' => 'var(--pink)',
              'color2' => 'var(--navy)',
          ])
          <strong>{!! $hero ? $hero->getDato('fecha_texto', '04 al 06<br>Noviembre') : '04 al 06<br>Noviembre' !!}</strong>
        </div>
        <div class="prani-hero__desc">
          @if ($hero && !empty($hero->descripcion))
            {!! $hero->descripcion !!}
          @else
            <p><strong class="text-pink">Programa de Asesorías de Animación</strong> de forma presencial para proyectos de
              <strong>cortometraje en
                etapa de desarrollo.</strong>
            </p>
          @endif
        </div>
        @if ($hero && count($hero->getBotones()) > 0)
          <div class="hero-actions mt-3">
            @foreach ($hero->getBotones() as $btn)
              <a class="{{ $btn['clase'] ?? 'button button--pink' }}" href="{{ $btn['url'] }}">{{ $btn['texto'] }}</a>
            @endforeach
          </div>
        @endif
      </div>
    </div>
    <div class="prani-hero__character-wrapper">
      <div class="prani-hero__character" aria-hidden="true">
        <img src="{{ asset('img/animaton/prani-mascot.png') }}" alt="">
      </div>
    </div>
  </section>

  <!-- SECCIÓN: Convocatoria -->
  <section class="prani-call" data-cursor-tone="navy" id="convocatoria" aria-labelledby="prani-call-title">
    <img class="deco-vector prani-vector--call-lines" src="{{ asset('img/animaton/v11.svg') }}" alt=""
      aria-hidden="true">
    <figure class="prani-call__image blob-container blob-left">
      <img src="{{ ($convocatoria && !empty($convocatoria->url_foto)) ? $convocatoria->url_foto : asset('img/convocatoria-prani.jpg') }}"
        alt="{{ $convocatoria->titulo ?? 'Convocatoria Prani' }}" loading="lazy" decoding="async">
    </figure>
    <div class="wrap prani-call__wrap">
      <div class="prani-call__copy">
        <img class="deco-vector prani-vector--call-star" src="{{ asset('img/animaton/v4.svg') }}" alt=""
          aria-hidden="true">
        <h2 class="section-title text-white" id="prani-call-title">{{ $convocatoria->titulo ?? 'Próxima convocatoria' }}</h2>
        @if($convocatoria && !empty($convocatoria->descripcion))
          <p class="section-body">{!! nl2br($convocatoria->descripcion) !!}</p>
        @else
          <p class="section-body">Pronto abriremos una nueva convocatoria para proyectos peruanos de cortometrajes de animación en etapa de desarrollo.</p>
          <p class="section-body">Síguenos en nuestras redes sociales para conocer las novedades y estar al tanto de nuestra próxima convocatoria.</p>
        @endif
        @if($convocatoria)
          @if(!empty($convocatoria->getUrlBases()) || !empty($convocatoria->getUrlPostulacion()))
            <div class="prani-call__actions">
              @if(!empty($convocatoria->getUrlBases()))
                <a class="button button--green" href="{{ $convocatoria->getUrlBases() }}"
                  target="_blank" rel="noopener noreferrer">Conoce nuestras bases</a>
              @endif

              @if(!empty($convocatoria->getUrlPostulacion()))
                <a class="button button--pink" href="{{ $convocatoria->getUrlPostulacion() }}"
                  @if(str_starts_with($convocatoria->getUrlPostulacion(), 'http')) target="_blank" rel="noopener noreferrer" @endif>Postula</a>
              @endif
            </div>
          @endif
        @endif
      </div>
    </div>
  </section>

  <!-- SECCIÓN: Conoce más de Prani y proceso de postulación -->
  <section class="prani-about" data-cursor-tone="lime" id="proceso" aria-labelledby="prani-about-title">
    <img class="deco-vector prani-vector--about-arrow" src="{{ asset('img/animaton/v7.svg') }}" alt=""
      aria-hidden="true">
    <div class="wrap prani-about__wrap">
      <div class="prani-about__intro">
        <div class="prani-about__copy">
          <h2 class="section-title" id="prani-about-title">Conoce más de<br><span>prani</span></h2>
          <p class="section-body">Los proyectos seleccionados recibirán asesorías en narrativa, arte y producción. Los
            asesores evaluarán la
            viabilidad real de los cortometrajes para llevarlos a su siguiente etapa.</p>
        </div>
        <figure class="prani-about__image">
          <img src="{{ asset('img/conoce-prani.jpg') }}"
            alt="Imagen genérica de animación para el programa Prani" loading="lazy" decoding="async">
        </figure>
      </div>
      <div class="process-steps prani-process" aria-label="Pasos para postular a Prani">
        <article class="process-step">
          <div class="process-step__number">
            <img src="{{ asset('img/animaton/v13.svg') }}" class="process-step__bg" alt="" aria-hidden="true">
            <span>01</span>
          </div>
          <p class="process-step__text">Revisa<br>las bases</p>
        </article>

        <img src="{{ asset('img/animaton/flecha1.svg') }}" class="process-step__arrow" alt="" aria-hidden="true">

        <article class="process-step">
          <div class="process-step__number">
            <img src="{{ asset('img/animaton/v13.svg') }}" class="process-step__bg" alt="" aria-hidden="true">
            <span>02</span>
          </div>
          <p class="process-step__text">Crea tu carpeta<br>de proyecto</p>
        </article>

        <img src="{{ asset('img/animaton/flecha1.svg') }}" class="process-step__arrow" alt=""
          aria-hidden="true">

        <article class="process-step">
          <div class="process-step__number">
            <img src="{{ asset('img/animaton/v13.svg') }}" class="process-step__bg" alt=""
              aria-hidden="true">
            <span>03</span>
          </div>
          <p class="process-step__text">Haz tu carta<br>de motivación</p>
        </article>

        <img src="{{ asset('img/animaton/flecha1.svg') }}" class="process-step__arrow" alt=""
          aria-hidden="true">

        <article class="process-step">
          <div class="process-step__number">
            <img src="{{ asset('img/animaton/v13.svg') }}" class="process-step__bg" alt=""
              aria-hidden="true">
            <span>04</span>
          </div>
          <p class="process-step__text">Completa el<br>formulario</p>
        </article>
      </div>
    </div>
  </section>

  @if(isset($asesores) && $asesores->isNotEmpty())
  <!-- SECCIÓN: Asesores -->
  <section class="prani-advisors" data-cursor-tone="lime" id="asesores" aria-labelledby="prani-advisors-title">
    <img class="deco-vector prani-vector--advisors-star" src="{{ asset('img/animaton/v4.svg') }}" alt=""
      aria-hidden="true">
    <img class="deco-vector prani-vector--advisors-lines" src="{{ asset('img/animaton/v12.svg') }}" alt=""
      aria-hidden="true">
    <div class="wrap prani-advisors__wrap">
      <h2 class="section-title" id="prani-advisors-title">Asesores</h2>
      <div class="person-grid">
        @foreach ($asesores as $asesor)
          <article class="person-card prani-advisor--{{ ($loop->index % 3) + 1 }}">
            <div class="person-card__portrait">
              <img src="{{ $asesor->url_foto ?: asset('img/animaton/jurado-persona.png') }}" alt="{{ $asesor->titulo }}"
                loading="lazy" decoding="async">
            </div>
            <p class="person-card__bio">{{ $asesor->descripcion }}</p>
          </article>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  <!-- SECCIÓN: Premios y reconocimientos -->
  <section class="prani-awards" data-cursor-tone="cream" aria-labelledby="prani-awards-title">
    <img class="deco-vector prani-vector--awards-arrow" src="{{ asset('img/animaton/v7.svg') }}" alt=""
      aria-hidden="true">
    <div class="wrap prani-awards__wrap">
      <h2 class="section-title text-navy" id="prani-awards-title">Premios</h2>
      <div class="prani-awards__grid">
        <div class="prani-awards__row prani-awards__row--top">
          <figure><img src="{{ asset('img/aliados/chilemonos.png') }}" alt="Premio a mejor corto: Monos" loading="lazy"
              decoding="async">
          </figure>
          <figure><img src="{{ asset('img/aliados/mai.png') }}" alt="Reconocimiento MAF" loading="lazy"
              decoding="async"></figure>
          <figure><img src="{{ asset('img/aliados/manuel-monteagudo.png') }}" alt="Asesoría con Manuel-Antonio Monteagudo"
              loading="lazy" decoding="async"></figure>
        </div>
        <div class="prani-awards__row prani-awards__row--bottom">
          <figure><img src="{{ asset('img/aliados/maneki.png') }}" alt="Maneki Workshops" loading="lazy"
              decoding="async"></figure>
          <figure><img src="{{ asset('img/aliados/aufiero.png') }}" alt="Aufiero Informatica" loading="lazy"
              decoding="async"></figure>
        </div>
      </div>
    </div>
  </section>

  <!-- SECCIÓN: Contacto Prani -->
  <section class="cta-strip prani-contact" data-cursor-tone="navy" id="contacto"
    aria-labelledby="prani-contact-title">
    <img class="deco-vector prani-vector--contact-star" src="{{ asset('img/animaton/v2.svg') }}" alt=""
      aria-hidden="true">
    <img class="deco-vector prani-vector--contact-shape" src="{{ asset('img/animaton/v5.svg') }}" alt=""
      aria-hidden="true">
    <div class="wrap cta-strip__wrap">
      <div class="cta-strip__copy">
        <h2 class="section-title text-white" id="prani-contact-title">Contáctanos</h2>
        <p class="section-body text-navy">Si tienes dudas sobre las bases, los requisitos o el proceso de postulación,
          escríbenos a nuestros
          canales de
          contacto. El equipo estará atento a tus consultas.</p>
      </div>
      <a class="button button--pink" href="mailto:aynimationfest@gmail.com">Escríbenos</a>
    </div>
  </section>
@endsection

@push('estilos')
  <style>
    /* ===== BASE DE PRANI =====
                                                                     Ajusta aquí las posiciones porcentuales y escalas de cada vector. */
    .prani-hero {
      position: relative;
      min-height: 100vh;
      min-height: 100dvh;
      box-sizing: border-box;
      padding-top: 72px;
      padding-bottom: 72px;
      display: flex;
      align-items: center;
      overflow: visible;
      overflow-x: clip;
      z-index: 20;
      isolation: isolate;
      background: var(--lime);
    }

    .prani-hero__wrap {
      position: relative;
      z-index: 2;
      width: 100%;
    }

    .prani-hero__copy {
      position: relative;
      z-index: 2;
      width: min(580px, 54%);
    }

    #prani-title {
      font-size: clamp(100px, 9vw, 140px);
    }

    .prani-hero__edition {
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .prani-hero__edition strong {
      color: var(--navy);
      font: 400 54px/.95 var(--font-display);
      text-transform: uppercase;
    }

    .prani-hero__desc p,
    .prani-hero__copy>p:last-child {
      max-width: 470px;
      color: var(--navy);
      font-size: var(--type-body);
      line-height: 1.4;
    }

    /* ARTE PRINCIPAL: conserva el personaje a la derecha. El wrapper lo recorta al borde. */
    .prani-hero__character-wrapper {
      position: absolute;
      inset: 0;
      overflow: hidden;
      z-index: 1;
      pointer-events: none;
    }

    .prani-hero__character {
      position: absolute;
      z-index: 1;
      right: -5%;
      bottom: -35%;
      width: min(54vw, 800px);
      line-height: 0;
    }

    /* ORIENTACIÓN DEL PERSONAJE: -90deg aplica el giro antihorario solicitado. */
    .prani-hero__character img {
      width: 100%;
      height: auto;
      transform: rotate(-65deg);
      transform-origin: center;
    }

    /* VECTORES DEL HERO: v8 arriba del personaje, v9 al borde izquierdo y v10 abajo a la izquierda. */
    .prani-vector--hero-character {
      top: 20%;
      right: 25%;
      width: clamp(54px, 7vw, 92px);
    }

    .prani-vector--hero-pink {
      top: 20%;
      left: -3%;
      width: clamp(50px, 8vw, 100px);
    }

    .prani-vector--hero-green {
      bottom: -10%;
      left: -10%;
      width: clamp(240px, 27vw, 350px);
    }

    /* ===== CONVOCATORIA 2026 ===== */
    .prani-call {
      position: relative;
      min-height: 480px;
      height: 70vh;
      display: flex;
      align-items: center;
      overflow: visible;
      overflow-x: clip;
      z-index: 10;
      background: var(--navy);
      color: var(--white);
    }

    .prani-call__wrap {
      width: 100%;
      height: 100%;
      min-height: 420px;
      display: flex;
      justify-content: flex-end;
      align-items: center;
    }

    /* RECORTE DE IMAGEN: curva asimétrica hacia el panel de texto. */
    .prani-call__image {
      position: absolute;
      top: 0;
      left: 0;
      width: 50%;
      height: 100%;
      min-height: 420px;
      margin: 0;
      overflow: hidden;
    }

    .prani-call__image img {
      width: 100%;
      height: 100%;
      display: block;
      object-fit: cover;
    }

    .prani-call__copy {
      position: relative;
      width: 50%;
      max-width: none;
      padding: 40px 0 40px clamp(28px, 5vw, 76px);
    }

    .prani-call__copy .section-title,
    .prani-advisors .section-title,
    .prani-awards .section-title,
    .prani-contact .section-title {
      margin-bottom: 18px;
    }

    .prani-call__copy .section-body {
      max-width: 500px;
      margin-bottom: 12px;
      color: var(--white);
    }

    .prani-call__actions {
      margin-top: 28px;
      display: flex;
      flex-wrap: wrap;
      gap: 14px;
    }

    .prani-vector--call-star {
      top: 0%;
      left: 2%;
      width: clamp(34px, 4vw, 56px);
    }

    .prani-vector--call-lines {
      right: -7%;
      bottom: -25%;
      width: clamp(130px, 20vw, 280px);
    }

    /* ===== CONOCE MÁS Y PROCESO ===== */
    .prani-about {
      position: relative;
      padding-top: 68px;
      padding-bottom: 64px;
      overflow: hidden;
      background: var(--lime);
    }

    .prani-about__intro {
      display: grid;
      grid-template-columns: minmax(0, .95fr) minmax(0, 1.05fr);
      align-items: center;
      gap: clamp(40px, 8vw, 112px);
    }

    .prani-about__copy {
      max-width: 560px;
      padding-left: clamp(44px, 5vw, 68px);
    }

    .prani-about .section-title {
      margin-bottom: 12px;
    }

    .prani-about .section-title span {
      color: var(--pink);
      font-size: 80px;
    }

    .prani-about__copy .section-body {
      max-width: 530px;
      margin: 0;
    }

    .prani-about__image {
      height: clamp(220px, 23vw, 320px);
      margin: 0;
      overflow: hidden;
      background: var(--cream);
    }

    /* ENCUADRE DE IMAGEN: 48% mantiene visible el centro del arte en escritorio. */
    .prani-about__image img {
      width: 100%;
      height: 100%;
      display: block;
      object-fit: cover;
      object-position: center 48%;
    }

    .prani-process {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-top: 50px;
      flex-wrap: wrap;
      gap: 20px;
    }

    .prani-process .process-step {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 16px;
      width: 140px;
    }

    .prani-process .process-step__number {
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      width: 90px;
      height: 90px;
    }

    .prani-process .process-step__bg {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
      object-fit: contain;
    }

    .prani-process .process-step__number span {
      position: relative;
      z-index: 1;
      font-family: var(--font-display);
      font-size: 44px;
      color: var(--lime);
      line-height: 1;
      padding-top: 4px;
    }

    .prani-process .process-step__text {
      margin: 0;
      font-family: var(--font-body);
      font-size: 17px;
      color: var(--pink);
      line-height: 1.2;
      font-weight: 700;
      text-align: center;
    }

    .prani-process .process-step__arrow {
      width: clamp(40px, 6vw, 90px);
      margin-top: 35px;
      flex-shrink: 0;
    }

    .prani-vector--about-arrow {
      top: 9%;
      left: 5%;
      width: clamp(35px, 4vw, 52px);
    }

    .prani-vector--about-scribble {
      top: 18%;
      right: -2%;
      width: clamp(80px, 13vw, 180px);
    }

    /* ===== ASESORES ===== */
    .prani-advisors {
      position: relative;
      padding-top: 70px;
      padding-bottom: 82px;
      overflow: hidden;
      background: var(--lime);
    }


    .prani-vector--advisors-star {
      top: 2%;
      left: 10%;
      width: clamp(34px, 4vw, 56px);
    }

    .prani-vector--advisors-lines {
      top: 5%;
      right: 0%;
      width: clamp(160px, 30vw, 380px);
    }

    /* ===== PREMIOS ===== */
    .prani-awards {
      position: relative;
      padding-top: 100px;
      padding-bottom: 70px;
      overflow: hidden;
      background: var(--cream);
    }

    .prani-awards__grid {
      display: flex;
      flex-direction: column;
      gap: clamp(32px, 5vw, 60px);
      align-items: center;
      margin-top: 24px;
    }

    .prani-awards__row {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: clamp(28px, 7vw, 100px);
      width: 100%;
    }

    .prani-awards__row figure {
      flex: 1;
      max-width: 340px;
      margin: 0;
      display: grid;
      place-items: center;
    }

    .prani-awards__grid img {
      width: 100%;
      height: auto;
      max-height: 250px;
      display: block;
      object-fit: contain;
    }

    .prani-vector--awards-arrow {
      top: 10%;
      left: 7%;
      width: clamp(35px, 4vw, 52px);
    }

    /* ===== CONTACTO ===== */
    .prani-contact {
      background: var(--green);
    }

    .prani-vector--contact-star {
      top: 15%;
      left: 6%;
      width: clamp(32px, 4vw, 54px);
    }

    .prani-vector--contact-shape {
      z-index: 0;
      top: 20%;
      right: 3%;
      width: clamp(110px, 17vw, 220px);
    }

    /* ===== AJUSTES RESPONSIVOS ===== */
    @media (max-width: 900px) {
      .prani-hero {
        min-height: 100vh;
        min-height: 100dvh;
        padding-top: 90px;
        padding-bottom: 70px;
      }

      .prani-hero__copy {
        width: min(520px, 58%);
      }

      .prani-hero__character {
        right: -10%;
        bottom: -20%;
        width: 56vw;
      }

      .prani-call {
        min-height: 380px;
      }

      .prani-call__image {
        min-height: 380px;
        width: 48%;
      }

      .prani-call__copy {
        width: 52%;
        padding: 48px 0 48px 32px;
      }

      .prani-call__actions a:first-child {
        margin-bottom: 0px !important;
      }

      .prani-vector--call-star {
        width: 50px;
      }

      .prani-about__intro {
        gap: 36px;
      }

      .prani-about__copy {
        padding-left: 0;
      }

      .prani-about .section-title span {
        font-size: clamp(52px, 7vw, 72px);
      }

      .prani-process {
        justify-content: center;
        gap: clamp(8px, 1.8vw, 18px);
      }

      .prani-process .process-step {
        width: clamp(105px, 14vw, 130px);
      }

      .prani-process .process-step__arrow {
        width: clamp(24px, 3.5vw, 50px);
        margin-top: 28px;
      }

      .prani-vector--about-arrow {
        top: 12%;
        left: 50%;
      }

      .prani-awards__row {
        gap: clamp(20px, 4vw, 40px);
      }

      .prani-awards__grid img {
        max-height: 140px;
      }
    }

    @media (max-width: 640px) {
      /* ===== HERO (MÓVIL) ===== */
      .prani-hero {
        min-height: 100vh;
        min-height: 100dvh;
        box-sizing: border-box;
        padding-top: 100px;
        padding-bottom: 40px;
        align-items: center;
        overflow: hidden;

        /* Variables para calibrar en móvil */
        --copy-margin-top: -30vh;
        --mascot-bottom: -14%;
        --mascot-right: -18%;
        --mascot-width: min(56vh, 700px);
        --mascot-rotate: -55deg;
      }

      .prani-hero__wrap {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
      }

      .prani-hero__copy {
        width: 100%;
        margin-top: var(--copy-margin-top, -8vh);
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
      }

      #prani-title {
        font-size: clamp(80px, 22vw, 96px);
        margin-bottom: 12px;
        text-align: center;
      }

      .prani-hero__edition {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
      }

      .prani-hero__edition strong {
        font-size: 28px;
        text-align: center;
      }

      .prani-hero__desc {
        width: 100%;
        text-align: center;
      }

      .prani-hero__desc p,
      .prani-hero__copy>p:last-child {
        max-width: 360px;
        margin: 0 auto;
        text-align: center;
        font-size: var(--type-body);
      }

      .prani-hero .hero-actions {
        justify-content: center;
        width: 100%;
      }

      .prani-hero__character {
        right: var(--mascot-right);
        bottom: var(--mascot-bottom);
        width: var(--mascot-width);
      }

      .prani-hero__character img {
        transform: rotate(var(--mascot-rotate));
      }

      .prani-vector--hero-character {
        top: 80px;
        right: 10%;
        width: 56px;
      }

      .prani-vector--hero-pink {
        top: 18%;
        left: -6%;
        width: 50px;
      }

      .prani-vector--hero-green {
        left: -8%;
        bottom: -5%;
        width: 150px;
      }

      /* ===== CONVOCATORIA (MÓVIL) ===== */
      .prani-call {
        height: auto;
        min-height: 0;
        display: block;
      }

      .prani-call__wrap {
        height: auto;
        min-height: 0;
        display: block;
        width: 100%;
      }

      .prani-call__image {
        position: relative;
        top: auto;
        left: auto;
        width: 100%;
        height: clamp(220px, 62vw, 320px);
        min-height: 0;
        max-height: none;
        border-radius: 0 0 36px 0;
      }

      .prani-call__copy {
        width: 100%;
        max-width: 100%;
        padding: 36px 0 44px;
        align-self: auto;
      }

      .prani-call__copy .section-title {
        font-size: var(--type-section);
      }

      .prani-call__copy .section-body {
        max-width: 100%;
        font-size: var(--type-body);
      }

      .prani-call__actions {
        display: flex;
        flex-direction: column;
        gap: 16px;
        width: 100%;
        margin-top: 28px;
      }

      .prani-call__actions .button {
        width: 100%;
        text-align: center;
        justify-content: center;
      }

      .prani-vector--call-star {
        top: -10%;
        bottom: auto;
        left: auto;
        right: -3%;
        width: 46px;
      }

      .prani-vector--call-lines {
        right: -8%;
        bottom: -5%;
        width: 110px;
      }

      /* ===== CONOCE MÁS Y PROCESO (MÓVIL) ===== */
      .prani-about {
        padding-top: 48px;
        padding-bottom: 48px;
      }

      .prani-about__intro {
        grid-template-columns: 1fr;
        gap: 24px;
      }

      .prani-about__copy {
        padding-left: 0;
      }

      .prani-about .section-title {
        font-size: var(--type-section);
      }

      .prani-about .section-title span {
        font-size: clamp(52px, 14vw, 72px);
      }

      .prani-about__copy .section-body {
        font-size: var(--type-body);
      }

      .prani-about__image {
        height: clamp(180px, 52vw, 260px);
        min-height: 0;
      }

      .prani-process {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 16px;
        margin-top: 32px;
      }

      .prani-process .process-step {
        width: 160px;
        gap: 12px;
      }

      .prani-process .process-step__arrow {
        width: 32px;
        height: auto;
        margin: 6px 0;
        transform: rotate(90deg);
      }

      .prani-vector--about-arrow {
        top: 23%;
        right: 6%;
        left: auto;
        width: 32px;
      }

      /* ===== ASESORES (MÓVIL) ===== */
      .prani-advisors {
        padding-top: 48px;
        padding-bottom: 56px;
      }

      .prani-advisors .section-title {
        font-size: var(--type-section);
        margin-bottom: 28px;
        text-align: center;
      }

      .prani-advisors .person-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
      }

      .prani-advisors .person-card__portrait {
        width: min(80vw, 290px);
        height: min(78vw, 320px);
      }

      .prani-advisors .person-card__bio {
        max-width: 330px;
        margin: 0 auto;
        font-size: 16px;
        text-align: justify;
        padding: 0 16px;
      }

      .prani-vector--advisors-star {
        top: 3%;
        left: auto;
        right: 6%;
        width: 40px;
      }

      .prani-vector--advisors-lines {
        top: 0%;
        right: -8%;
        width: 120px;
      }

      /* ===== PREMIOS (MÓVIL) ===== */
      .prani-awards {
        padding-top: 48px;
        padding-bottom: 54px;
      }

      .prani-awards .section-title {
        font-size: var(--type-section);
        text-align: center;
      }

      .prani-awards__grid {
        gap: 24px;
        margin-top: 20px;
      }

      .prani-awards__row {
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px 24px;
      }

      .prani-awards__row figure {
        flex: 0 1 calc(50% - 16px);
        max-width: 150px;
      }

      .prani-awards__grid img {
        max-width: 100%;
        max-height: 70px;
      }

      .prani-vector--awards-arrow {
        top: 3%;
        right: 6%;
        left: auto;
        width: 36px;
      }

      /* ===== CONTACTO (MÓVIL) ===== */
      .prani-vector--contact-star {
        top: 0%;
        left: 6%;
        width: 36px;
      }

      .prani-vector--contact-shape {
        top: auto;
        right: -9%;
        bottom: -16%;
        width: 140px;
      }
    }
  </style>
@endpush
