@extends('public.layout')

@section('title', 'Ediciones — Aynimation')
@section('meta_description', 'Revive las ediciones del Festival de Animación Aynimation en Trujillo, Perú.')

@if ($datosEvento)
  @push('head')
    <script type="application/ld+json">@json($datosEvento, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
  @endpush
@endif

@section('content')
  <main class="editions-page">
    <!-- SECCIÓN: Hero Aynimation 2026 -->
    <section class="editions-hero" data-cursor-tone="navy" aria-labelledby="editions-title">
      <img class="deco-vector editions-vector editions-vector--hero-pink" src="{{ asset('img/animaton/v1.svg') }}" alt=""
        aria-hidden="true">
      <img class="deco-vector editions-vector editions-vector--hero-green" src="{{ asset('img/animaton/v12.svg') }}" alt=""
        aria-hidden="true">
      <img class="deco-vector editions-vector editions-vector--hero-lime" src="{{ asset('img/animaton/v19.svg') }}" alt=""
        aria-hidden="true">
      <img class="deco-vector editions-vector editions-vector--hero-white" src="{{ asset('img/animaton/v4.svg') }}" alt=""
        aria-hidden="true">
      <img class="deco-vector editions-vector editions-vector--hero-circle" src="{{ asset('img/animaton/v18.svg') }}" alt=""
        aria-hidden="true">
      <img class="deco-vector editions-vector editions-vector--hero-star-yellow" src="{{ asset('img/animaton/v5.svg') }}" alt=""
        aria-hidden="true">
      <img class="deco-vector editions-vector editions-vector--hero-lines-pink" src="{{ asset('img/animaton/v15.svg') }}" alt=""
        aria-hidden="true">

      <div class="wrap editions-hero__wrap">
        <div class="editions-hero__content">
          <div class="editions-hero__edition">
            @include('public.partials.etiquetas', [
                'cantidad' => 1,
                'texto2' => $hero ? $hero->getDato('etiqueta_1', $hero->getDato('etiqueta_edicion', 'IV Edición')) : 'IV Edición',
                'bg2' => 'var(--lime)',
                'color2' => 'var(--navy)',
            ])
          </div>
          <div class="editions-hero__brand">
            <h1 id="editions-title" class="hero-title text-pink"><span>ayni</span><span>mation</span></h1>
            <p class="editions-hero__tagline">Festival de Animación</p>
          </div>
          <div class="editions-hero__date">
            @include('public.partials.etiquetas', [
                'texto1' => $hero ? $hero->getDato('etiqueta_2', $hero->getDato('etiqueta_fecha_mes', 'Noviembre')) : 'Noviembre',
                'texto2' => $hero ? $hero->getDato('etiqueta_3', $hero->getDato('etiqueta_fecha_anio', '2026')) : '2026',
                'bg1' => 'var(--pink)',
                'color1' => 'var(--lime)',
                'bg2' => 'var(--lime)',
                'color2' => 'var(--navy)',
            ])
          </div>
        </div>
      </div>
    </section>

    <!-- SECCIÓN: Edición 2026 -->
    <section class="editions-current" data-cursor-tone="cream" aria-labelledby="current-edition-title">
      <img class="deco-vector editions-vector editions-vector--current-star" src="{{ asset('img/animaton/v4.svg') }}" alt=""
        aria-hidden="true">
      <img class="deco-vector editions-vector editions-vector--current-lines" src="{{ asset('img/animaton/v20.svg') }}" alt=""
        aria-hidden="true">
      <figure class="editions-current__image blob-container blob-right">
        <img src="{{ $edicionActual->url_foto }}" alt="{{ $edicionActual->titulo }}" loading="lazy"
          decoding="async">
      </figure>
      <div class="wrap editions-current__wrap">
        <div class="editions-current__copy">
          <h2 class="section-title" id="current-edition-title">{{ $edicionActual->titulo }}</h2>
          <p class="section-body">{!! nl2br($edicionActual->descripcion) !!}</p>
          @include('public.partials.burbujas', [
              'texto1' => $edicionActual->getBurbujaUbicacion(),
              'texto2' => $edicionActual->getBurbujaFechas(),
              'texto3' => $edicionActual->getBurbujaLugar(),
          ])
        </div>
      </div>
    </section>

    <!-- SECCIÓN: Galería de la edición actual -->
    @if ($edicionActual && $edicionActual->fotos && $edicionActual->fotos->isNotEmpty())
    <section class="editions-gallery editions-gallery--current" data-cursor-tone="navy" aria-labelledby="current-gallery-title">

      <div class="wrap">
        <h2 class="section-title text-lime" id="current-gallery-title">Galería</h2>
        <div class="edition-carousel" data-edition-carousel role="region" aria-roledescription="carrusel"
          aria-label="Galería de la {{ $edicionActual->titulo }}">
          @if ($edicionActual->fotos->count() > 1)
            <button class="edition-carousel__arrow" type="button" data-carousel-prev aria-label="Ver imágenes anteriores">
              <img src="{{ asset('img/animaton/izquierda_flecha.svg') }}" alt="">
            </button>
          @endif
          <div class="edition-carousel__viewport">
            <div class="edition-carousel__track">
              @foreach ($edicionActual->fotos as $foto)
                <figure>
                  <div class="edition-carousel__image">
                    <img src="{{ $foto->getImgUrl() }}" alt="{{ $foto->nombre ?: 'Edición ' . $edicionActual->anio }}" loading="lazy"
                      decoding="async">
                  </div>
                  <figcaption>
                    @if ($foto->nombre)
                      {{ $foto->nombre }}
                    @else
                      Edición {{ $edicionActual->anio }}
                    @endif
                  </figcaption>
                </figure>
              @endforeach
            </div>
          </div>
          @if ($edicionActual->fotos->count() > 1)
            <button class="edition-carousel__arrow" type="button" data-carousel-next aria-label="Ver imágenes siguientes">
              <img src="{{ asset('img/animaton/derecha_flecha.svg') }}" alt="">
            </button>
          @endif
        </div>
      </div>
    </section>
    @endif

    <!-- SECCIÓN: Nuestros aliados -->
    @if ($aliados->isNotEmpty())
    <section class="editions-partners" data-cursor-tone="cream" aria-labelledby="partners-title">
      <img class="deco-vector editions-vector editions-vector--partners-arrow" src="{{ asset('img/animaton/v7.svg') }}" alt=""
        aria-hidden="true">
      <div class="wrap editions-partners__wrap">
        <h2 class="section-title" id="partners-title">Nuestros aliados</h2>
        <div class="editions-partners__grid" aria-label="Logos de aliados">
          @foreach ($aliados->chunk((int) ceil($aliados->count() / 2)) as $fila)
            <div class="editions-partners__row editions-partners__row--{{ $loop->first ? 'top' : 'bottom' }}">
              @foreach ($fila as $aliado)
                <figure><img src="{{ $aliado->url_foto }}" alt="{{ $aliado->titulo }}" loading="lazy" decoding="async"></figure>
              @endforeach
            </div>
          @endforeach
        </div>
      </div>
    </section>
    @endif

    <!-- SECCIÓN: Archivo de ediciones y selector de años -->
    <section class="editions-archive" data-cursor-tone="cream" aria-labelledby="archive-title">
      <div class="editions-archive__top">
        <img class="deco-vector editions-vector editions-vector--archive-star" src="{{ asset('img/animaton/v21.svg') }}" alt=""
          aria-hidden="true">
        <div class="wrap">
          <header class="editions-archive__heading" data-cursor-tone="pink">
            <h2 class="section-title text-white" id="archive-title">Nuestras Ediciones</h2>
          </header>
          <div class="edition-tabs" role="tablist" aria-label="Seleccionar una edición anterior">
            @foreach ($edicionesPasadas as $ep)
              <button class="edition-tab{{ $loop->first ? ' is-active' : '' }}" id="tab-{{ $ep->anio }}" type="button"
                role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}" aria-controls="panel-{{ $ep->anio }}"
                tabindex="{{ $loop->first ? '0' : '-1' }}">{{ $ep->anio }}</button>
            @endforeach
          </div>
        </div>
      </div>

      <img class="deco-vector editions-vector editions-vector--panel-star" src="{{ asset('img/animaton/v4.svg') }}"
        alt="" aria-hidden="true">
      <img class="deco-vector editions-vector editions-vector--panel-scribble" src="{{ asset('img/animaton/v22.svg') }}"
        alt="" aria-hidden="true">
      <img class="deco-vector editions-vector editions-vector--panel-strokes" src="{{ asset('img/animaton/v15.svg') }}"
        alt="" aria-hidden="true">
      <div class="wrap editions-archive__wrap">

        @foreach ($edicionesPasadas as $ep)
          <div class="edition-panel" id="panel-{{ $ep->anio }}" role="tabpanel" aria-labelledby="tab-{{ $ep->anio }}"
            tabindex="0" @if (!$loop->first) hidden @endif>
            <div class="edition-panel__feature">
              <div class="wrap edition-panel__wrap">
                <div class="edition-panel__copy">
                  <h3 class="section-title">
                    {{ $ep->titulo }}
                  </h3>
                  <p class="section-body">{!! nl2br($ep->descripcion) !!}</p>
                  @if (!empty($ep->getEstadisticas()))
                    <div class="stats-grid">
                      @foreach ($ep->getEstadisticas() as $st)
                        <div><strong class="animar-numero">{{ $st['valor'] ?? '—' }}</strong><span>{{ $st['etiqueta'] ?? '' }}</span></div>
                      @endforeach
                    </div>
                  @endif
                </div>
                <figure class="edition-panel__image">
                  <img src="{{ $ep->url_foto }}" alt="{{ $ep->titulo }}" loading="lazy"
                    decoding="async">
                </figure>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </section>

    <!-- SECCIÓN: Galerías de archivo -->
    <section class="editions-archive-galleries" aria-label="Galerías de ediciones pasadas">
      @foreach ($edicionesPasadas as $ep)
        <div id="gallery-{{ $ep->anio }}" @if (!$loop->first) hidden @endif>
          @if ($ep->fotos && $ep->fotos->isNotEmpty())
          <div class="edition-panel__gallery">
            <div class="wrap">
              <h4 class="section-title text-pink">Galería</h4>
              <div class="edition-carousel" data-edition-carousel role="region" aria-roledescription="carrusel"
                aria-label="Galería de la edición {{ $ep->anio }}">
                @if ($ep->fotos->count() > 1)
                  <button class="edition-carousel__arrow" type="button" data-carousel-prev aria-label="Ver imágenes anteriores">
                    <img src="{{ asset('img/animaton/izquierda_flecha.svg') }}" alt="">
                  </button>
                @endif
                <div class="edition-carousel__viewport">
                  <div class="edition-carousel__track">
                    @foreach ($ep->fotos as $foto)
                      <figure>
                        <div class="edition-carousel__image">
                          <img src="{{ $foto->getImgUrl() }}" alt="{{ $foto->nombre ?: 'Edición ' . $ep->anio }}"
                            loading="lazy" decoding="async">
                        </div>
                        <figcaption>
                          @if ($foto->nombre)
                            {{ $foto->nombre }}
                          @else
                            Edición {{ $ep->anio }}
                          @endif
                        </figcaption>
                      </figure>
                    @endforeach
                  </div>
                </div>
                @if ($ep->fotos->count() > 1)
                  <button class="edition-carousel__arrow" type="button" data-carousel-next aria-label="Ver imágenes siguientes">
                    <img src="{{ asset('img/animaton/derecha_flecha.svg') }}" alt="">
                  </button>
                @endif
              </div>
            </div>
          </div>
          @endif
        </div>
      @endforeach
    </section>

    <!-- MODAL: Foto ampliada de las galerías. Es un div fijo (no <dialog>) para que el cursor decorativo siga visible encima. -->
    <div class="gallery-lightbox" data-gallery-lightbox data-cursor-tone="navy" role="dialog" aria-modal="true"
      aria-label="Foto ampliada" hidden>
      <button class="gallery-lightbox__close" type="button" data-lightbox-close aria-label="Cerrar foto">&times;</button>
      <button class="gallery-lightbox__arrow gallery-lightbox__arrow--prev" type="button" data-lightbox-prev
        aria-label="Foto anterior">
        <img src="{{ asset('img/animaton/izquierda_flecha.svg') }}" alt="">
      </button>
      <figure class="gallery-lightbox__figure">
        <img class="gallery-lightbox__image" data-lightbox-image src="" alt="">
        <figcaption class="gallery-lightbox__caption" data-lightbox-caption></figcaption>
      </figure>
      <button class="gallery-lightbox__arrow gallery-lightbox__arrow--next" type="button" data-lightbox-next
        aria-label="Foto siguiente">
        <img src="{{ asset('img/animaton/derecha_flecha.svg') }}" alt="">
      </button>
    </div>
  </main>
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const carousels = Array.from(document.querySelectorAll('[data-edition-carousel]')).map(function(carousel) {
        const track = carousel.querySelector('.edition-carousel__track');
        if (!track) return null;
        const originals = Array.from(track.children);
        if (originals.length === 0) return null;

        const previous = carousel.querySelector('[data-carousel-prev]');
        const next = carousel.querySelector('[data-carousel-next]');
        let visibleCount = 0;
        let currentSlide = 0;
        let position = 0;
        let step = 0;

        function measureVisibleCount() {
          return Math.min(window.matchMedia('(max-width: 640px)').matches ? 1 : 3, originals.length);
        }

        function moveTo(nextPosition, animate) {
          position = nextPosition;
          track.style.transition = animate ? '' : 'none';
          track.style.transform = `translateX(${-position * step}px)`;
        }

        function refresh() {
          const isMobileView = window.matchMedia('(max-width: 640px)').matches;
          if (!isMobileView && originals.length <= 3) {
            carousel.classList.add('is-static');
            track.querySelectorAll('[data-carousel-clone]').forEach(function(clone) {
              clone.remove();
            });
            track.style.transform = '';
            track.style.transition = '';
            visibleCount = 0;
            return;
          }
          carousel.classList.remove('is-static');

          if (originals.length <= 1) {
            track.querySelectorAll('[data-carousel-clone]').forEach(function(clone) {
              clone.remove();
            });
            track.style.transform = '';
            track.style.transition = '';
            visibleCount = 1;
            return;
          }

          const nextVisibleCount = measureVisibleCount();
          if (nextVisibleCount !== visibleCount) {
            track.querySelectorAll('[data-carousel-clone]').forEach(function(clone) {
              clone.remove();
            });
            visibleCount = nextVisibleCount;
            const makeClone = function(slide) {
              const clone = slide.cloneNode(true);
              clone.setAttribute('data-carousel-clone', '');
              clone.setAttribute('aria-hidden', 'true');
              // Los clones no deben recibir foco de teclado (las fotos originales son enfocables para el visor).
              clone.querySelectorAll('[tabindex]').forEach(function(el) {
                el.tabIndex = -1;
              });
              return clone;
            };
            originals.slice(-visibleCount).forEach(function(slide) {
              track.insertBefore(makeClone(slide), originals[0]);
            });
            originals.slice(0, visibleCount).forEach(function(slide) {
              track.appendChild(makeClone(slide));
            });
          }

          const firstSlide = track.querySelector('figure:not([data-carousel-clone])');
          if (!firstSlide) return;
          step = firstSlide.getBoundingClientRect().width + (parseFloat(getComputedStyle(track).columnGap || getComputedStyle(track).gap) || 0);
          if (!step) return;
          moveTo(visibleCount + currentSlide, false);
          requestAnimationFrame(function() {
            track.style.transition = '';
          });
        }

        function snapAfterWrap() {
          if (position === visibleCount + originals.length) {
            moveTo(visibleCount, false);
          } else if (position === visibleCount - 1) {
            moveTo(visibleCount + originals.length - 1, false);
          } else {
            return;
          }
          requestAnimationFrame(function() {
            track.style.transition = '';
          });
        }

        if (next && previous) {
          next.addEventListener('click', function() {
            if (originals.length <= 1) return;
            currentSlide = (currentSlide + 1) % originals.length;
            moveTo(currentSlide === 0 ? visibleCount + originals.length : visibleCount + currentSlide, true);
          });

          previous.addEventListener('click', function() {
            if (originals.length <= 1) return;
            currentSlide = (currentSlide - 1 + originals.length) % originals.length;
            moveTo(currentSlide === originals.length - 1 ? visibleCount - 1 : visibleCount + currentSlide,
              true);
          });
        }

        track.addEventListener('transitionend', function(event) {
          if (event.target === track && event.propertyName === 'transform') snapAfterWrap();
        });

        refresh();
        return {
          refresh: refresh
        };
      }).filter(Boolean);

      const tablist = document.querySelector('.edition-tabs');
      const tabs = Array.from(tablist.querySelectorAll('[role="tab"]'));
      const activateTab = function(tab, moveFocus) {
        tabs.forEach(function(item) {
          const selected = item === tab;
          item.classList.toggle('is-active', selected);
          item.setAttribute('aria-selected', selected ? 'true' : 'false');
          item.tabIndex = selected ? 0 : -1;
          const panelId = item.getAttribute('aria-controls');
          document.getElementById(panelId).hidden = !selected;
          
          const galleryId = panelId.replace('panel-', 'gallery-');
          const galleryEl = document.getElementById(galleryId);
          if (galleryEl) galleryEl.hidden = !selected;
        });
        carousels.forEach(function(carousel) {
          carousel.refresh();
        });
        if (moveFocus) tab.focus();
      };

      tabs.forEach(function(tab, index) {
        tab.addEventListener('click', function() {
          activateTab(tab, false);
        });
        tab.addEventListener('keydown', function(event) {
          let nextIndex = index;
          if (event.key === 'ArrowRight') nextIndex = (index + 1) % tabs.length;
          else if (event.key === 'ArrowLeft') nextIndex = (index - 1 + tabs.length) % tabs.length;
          else if (event.key === 'Home') nextIndex = 0;
          else if (event.key === 'End') nextIndex = tabs.length - 1;
          else return;
          event.preventDefault();
          activateTab(tabs[nextIndex], true);
        });
      });

      window.addEventListener('resize', function() {
        carousels.forEach(function(carousel) {
          carousel.refresh();
        });
      });

      /* VISOR DE FOTOS: al hacer clic en una foto de cualquier galería se abre en grande y se puede
         recorrer el resto de fotos de esa misma galería (flechas, teclado o deslizando en móvil). */
      const lightbox = document.querySelector('[data-gallery-lightbox]');
      if (lightbox) {
        const lightboxImage = lightbox.querySelector('[data-lightbox-image]');
        const lightboxCaption = lightbox.querySelector('[data-lightbox-caption]');
        const lightboxPrev = lightbox.querySelector('[data-lightbox-prev]');
        const lightboxNext = lightbox.querySelector('[data-lightbox-next]');
        const lightboxClose = lightbox.querySelector('[data-lightbox-close]');
        let photos = [];
        let photoIndex = 0;
        let returnFocus = null;
        let touchStartX = null;

        // Solo las fotos originales: los clones del carrusel infinito repiten las mismas imágenes.
        const getGalleryPhotos = function(carousel) {
          return Array.from(carousel.querySelectorAll('.edition-carousel__track > figure:not([data-carousel-clone])'))
            .map(function(figure) {
              const img = figure.querySelector('.edition-carousel__image img');
              const caption = figure.querySelector('figcaption');
              return {
                src: img.currentSrc || img.src,
                alt: img.alt,
                caption: caption ? caption.textContent.trim() : ''
              };
            });
        };

        const showPhoto = function(index) {
          photoIndex = (index + photos.length) % photos.length;
          const photo = photos[photoIndex];
          lightboxImage.src = photo.src;
          lightboxImage.alt = photo.alt;
          lightboxCaption.textContent = photos.length > 1 ?
            photo.caption + ' · ' + (photoIndex + 1) + ' / ' + photos.length :
            photo.caption;
        };

        const openLightbox = function(img) {
          const carousel = img.closest('[data-edition-carousel]');
          photos = getGalleryPhotos(carousel);
          if (photos.length === 0) return;
          const clickedSrc = img.currentSrc || img.src;
          const index = photos.findIndex(function(photo) {
            return photo.src === clickedSrc;
          });
          returnFocus = document.activeElement;
          lightboxPrev.hidden = photos.length < 2;
          lightboxNext.hidden = photos.length < 2;
          showPhoto(index < 0 ? 0 : index);
          lightbox.hidden = false;
          document.documentElement.classList.add('has-lightbox-open');
          lightboxClose.focus();
        };

        const closeLightbox = function() {
          lightbox.hidden = true;
          lightboxImage.src = '';
          document.documentElement.classList.remove('has-lightbox-open');
          if (returnFocus) returnFocus.focus();
        };

        // Fotos accesibles con teclado (los clones quedan fuera porque tienen aria-hidden).
        document.querySelectorAll('.edition-carousel__track > figure:not([data-carousel-clone]) .edition-carousel__image img')
          .forEach(function(img) {
            img.tabIndex = 0;
            img.setAttribute('role', 'button');
            img.setAttribute('aria-label', 'Ampliar foto: ' + img.alt);
          });

        // Delegado: también funciona con los clones que el carrusel crea y destruye.
        document.addEventListener('click', function(event) {
          const img = event.target.closest('.edition-carousel__image img');
          if (img) openLightbox(img);
        });

        document.addEventListener('keydown', function(event) {
          if (!lightbox.hidden) {
            if (event.key === 'Escape') closeLightbox();
            else if (event.key === 'ArrowLeft' && photos.length > 1) showPhoto(photoIndex - 1);
            else if (event.key === 'ArrowRight' && photos.length > 1) showPhoto(photoIndex + 1);
            else if (event.key === 'Tab') {
              // Mantiene el foco dentro del modal.
              const focusables = Array.from(lightbox.querySelectorAll('button:not([hidden])'));
              const first = focusables[0];
              const last = focusables[focusables.length - 1];
              if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
              } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
              }
            }
            return;
          }
          const img = event.target.closest && event.target.closest('.edition-carousel__image img');
          if (img && (event.key === 'Enter' || event.key === ' ')) {
            event.preventDefault();
            openLightbox(img);
          }
        });

        lightboxClose.addEventListener('click', closeLightbox);
        lightboxPrev.addEventListener('click', function() {
          showPhoto(photoIndex - 1);
        });
        lightboxNext.addEventListener('click', function() {
          showPhoto(photoIndex + 1);
        });

        // Clic en el fondo oscuro (fuera de la foto y los botones) cierra el modal.
        lightbox.addEventListener('click', function(event) {
          if (event.target === lightbox || event.target.classList.contains('gallery-lightbox__figure')) closeLightbox();
        });

        lightbox.addEventListener('touchstart', function(event) {
          touchStartX = event.touches[0].clientX;
        }, {
          passive: true
        });

        lightbox.addEventListener('touchend', function(event) {
          if (touchStartX === null || photos.length < 2) return;
          const deltaX = event.changedTouches[0].clientX - touchStartX;
          touchStartX = null;
          if (Math.abs(deltaX) < 50) return;
          showPhoto(deltaX < 0 ? photoIndex + 1 : photoIndex - 1);
        });
      }
    });
  </script>
@endpush

@push('estilos')
  <style>
    /* ===== BASE DE EDICIONES =====
                                                       Ajusta aquí posiciones y escalas de cada vector decorativo. */
    .editions-page {
      width: 100%;
      max-width: none;
      margin: 0;
      overflow: hidden;
      background: var(--cream);
    }

    .editions-vector {
      z-index: 4;
    }

    /* ===== HERO AYNIMATION 2026 ===== */
    .editions-hero {
      position: relative;
      z-index: 10;
      min-height: 100vh;
      min-height: 100dvh;
      box-sizing: border-box;
      padding-top: 100px;
      padding-bottom: 42px;
      display: grid;
      place-content: center;
      overflow: visible;
      isolation: isolate;
      background: var(--navy);
      color: var(--pink);
      text-align: center;
    }

    .editions-hero__content {
      position: relative;
      z-index: 2;
      width: min(100%, 1040px);
      display: grid;
      grid-template-columns: minmax(130px, 1fr) auto minmax(130px, 1fr);
      align-items: center;
      gap: clamp(14px, 3vw, 48px);
    }

    .editions-hero__edition {
      justify-self: end;
      font-size: 36px;
    }

    .editions-hero__brand {
      text-align: center;
    }

    .editions-hero h1 {
      display: flex;
      flex-direction: column;
    }

    #editions-title {
      font-size: clamp(68px, 10vw, 130px);
      line-height: 0.88;
    }

    .editions-hero__tagline {
      margin: 16px 0;
      color: var(--pink);
      font-size: 28px;
      font-weight: 700;
      letter-spacing: .025em;
    }

    .editions-hero__date {
      justify-self: start;
      font-size: 36px;
    }

    /* VECTORES DEL HERO: cada posición es porcentual y relativa al banner. */
    .editions-vector--hero-pink {
      top: 0%;
      left: 0%;
      width: clamp(86px, 12vw, 148px);
    }

    .editions-vector--hero-green {
      top: 0%;
      right: -8%;
      rotate: 25;
      width: clamp(200px, 30vw, 400px);
      transform: rotate(30deg);
    }

    .editions-vector--hero-lime {
      top: 25%;
      left: 8%;
      width: clamp(80px, 8vw, 120px);
      transform: rotate(-30deg);
    }

    .editions-vector--hero-white {
      top: 24%;
      right: 11%;
      width: clamp(30px, 6vw, 60px);
      filter: brightness(0) invert(1);
    }

    .editions-vector--hero-circle {
      top: 55%;
      left: -4%;
      width: clamp(50px, 8vw, 100px);
      filter: brightness(0) invert(1);
    }

    .editions-vector--hero-star-yellow {
      bottom: -13%;
      left: -9%;
      width: clamp(120px, 20vw, 280px);
    }

    .editions-vector--hero-lines-pink {
      bottom: -16%;
      right: -8%;
      width: clamp(150px, 28vw, 380px);
    }

    .editions-vector--hero-scribble {
      right: -5%;
      bottom: -18%;
      width: clamp(150px, 22vw, 280px);
      transform: rotate(-12deg);
      filter: brightness(0) saturate(100%) invert(14%) sepia(100%) saturate(5291%) hue-rotate(308deg) brightness(97%) contrast(113%);
    }

    /* ===== EDICIÓN 2026 ===== */
    .editions-current {
      position: relative;
      min-height: 480px;
      overflow: visible;
      background: var(--cream);
    }

    .editions-current__wrap {
      min-height: 480px;
      display: flex;
      justify-content: flex-start;
      align-items: center;
      padding-top: 100px;
      padding-bottom: 60px;
    }

    .editions-current__copy {
      position: relative;
      z-index: 1;
      width: 50%;
      max-width: 500px;
      padding-left: 54px;
    }

    .editions-current__copy .section-title,
    .editions-gallery .section-title {
      margin-bottom: 14px;
    }

    .editions-current__copy>p:not(.eyebrow) {
      max-width: 440px;
    }

    /* ARTE DESTACADO: imagen a sangre en el lado derecho, de arriba a abajo de la sección. */
    .editions-current__image {
      position: absolute;
      z-index: 1;
      top: 0;
      right: 0;
      bottom: 0;
      width: 50%;
      margin: 0;
      overflow: hidden;
      background: #9293a5;
    }

    .editions-current__image img {
      width: 100%;
      height: 100%;
      display: block;
      object-fit: cover;
    }

    .editions-vector--current-star {
      top: 9%;
      left: 12%;
      width: 40px;
    }

    .editions-vector--current-lines {
      right: -5%;
      bottom: -18%;
      width: clamp(100px, 16vw, 200px);
    }

    /* ===== GALERÍA DE LA EDICIÓN ACTUAL ===== */
    .editions-gallery {
      position: relative;
      padding-top: 60px;
      padding-bottom: 60px;
      overflow: hidden;
      background: var(--navy);
      color: var(--white);
    }

    .editions-gallery h2 {
      margin: 0 0 16px 72px;
    }

    .edition-carousel {
      position: relative;
      display: grid;
      grid-template-columns: 60px minmax(0, 1fr) 60px;
      align-items: center;
      gap: 12px;
    }

    /* Cuando hay 3 fotos o menos, en escritorio se ocultan flechas y se centran las imágenes */
    @media (min-width: 641px) {
      .edition-carousel.is-static,
      .edition-carousel:has(.edition-carousel__track > figure:nth-last-child(-n+3):first-child) {
        display: block;
      }

      .edition-carousel.is-static .edition-carousel__arrow,
      .edition-carousel:has(.edition-carousel__track > figure:nth-last-child(-n+3):first-child) .edition-carousel__arrow {
        display: none !important;
      }

      .edition-carousel.is-static .edition-carousel__viewport,
      .edition-carousel:has(.edition-carousel__track > figure:nth-last-child(-n+3):first-child) .edition-carousel__viewport {
        width: 100%;
        overflow: visible;
      }

      .edition-carousel.is-static .edition-carousel__track,
      .edition-carousel:has(.edition-carousel__track > figure:nth-last-child(-n+3):first-child) .edition-carousel__track {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        flex-wrap: wrap;
        width: 100%;
        transform: none !important;
        transition: none !important;
      }

      .edition-carousel.is-static .edition-carousel__track figure,
      .edition-carousel:has(.edition-carousel__track > figure:nth-last-child(-n+3):first-child) .edition-carousel__track figure {
        flex: 0 0 calc((100% - 36px) / 3);
        max-width: calc((100% - 36px) / 3);
        min-width: 0;
      }

      .edition-carousel.is-static .edition-carousel__track figure:only-child,
      .edition-carousel .edition-carousel__track figure:only-child {
        flex: 0 0 min(280px, 100%);
        max-width: 280px;
      }
    }

    .edition-carousel__viewport {
      min-width: 0;
      overflow: hidden;
    }

    .edition-carousel__track {
      width: 100%;
      display: flex;
      gap: 18px;
      transition: transform .45s cubic-bezier(.22, .61, .36, 1);
      will-change: transform;
    }

    .edition-carousel__track figure {
      flex: 0 0 calc((100% - 36px) / 3);
      max-width: calc((100% - 36px) / 3);
      min-width: 0;
      margin: 0;
    }

    .edition-carousel__image {
      height: clamp(112px, 13vw, 172px);
      overflow: hidden;
      background: #ececec;
      border-radius: 8px;
    }

    .edition-carousel__image img {
      width: 100%;
      height: 100%;
      display: block;
      object-fit: cover;
      cursor: zoom-in;
      transition: transform .35s ease;
    }

    .edition-carousel__image img:hover {
      transform: scale(1.04);
    }

    .edition-carousel__image img:focus-visible {
      outline: 3px solid var(--green);
      outline-offset: -3px;
    }

    /* ===== VISOR DE FOTOS (MODAL) =====
       z-index bajo el cursor decorativo (10000) y sobre la cabecera (100). */
    .gallery-lightbox {
      position: fixed;
      inset: 0;
      z-index: 9000;
      display: grid;
      grid-template-columns: 72px minmax(0, 1fr) 72px;
      grid-template-rows: minmax(0, 1fr);
      align-items: center;
      gap: 12px;
      padding: 56px 24px 32px;
      background: rgba(0, 9, 56, .94);
      animation: gallery-lightbox-in .2s ease;
    }

    .gallery-lightbox[hidden] {
      display: none;
    }

    @keyframes gallery-lightbox-in {
      from {
        opacity: 0;
      }
    }

    /* Bloquea el scroll de la página mientras el visor está abierto. */
    html.has-lightbox-open {
      overflow: hidden;
    }

    .gallery-lightbox__figure {
      grid-column: 2;
      grid-row: 1;
      height: 100%;
      min-height: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 14px;
    }

    /* La foto ocupa todo el espacio libre (object-fit: contain), aunque el archivo sea pequeño. */
    .gallery-lightbox__image {
      flex: 1 1 auto;
      width: 100%;
      min-height: 0;
      display: block;
      object-fit: contain;
    }

    .gallery-lightbox__caption {
      color: var(--lime);
      font-size: 16px;
      line-height: 1.3;
      text-align: center;
    }

    .gallery-lightbox__close {
      position: absolute;
      top: 12px;
      right: 18px;
      width: 48px;
      height: 48px;
      padding: 0;
      border: 0;
      background: transparent;
      color: var(--lime);
      font-size: 48px;
      line-height: 1;
      cursor: pointer;
    }

    .gallery-lightbox__arrow {
      width: 72px;
      height: 90px;
      padding: 0;
      display: grid;
      place-items: center;
      border: 0;
      background: transparent;
      cursor: pointer;
    }

    .gallery-lightbox__arrow--prev {
      grid-column: 1;
      grid-row: 1;
    }

    .gallery-lightbox__arrow--next {
      grid-column: 3;
      grid-row: 1;
    }

    .gallery-lightbox__arrow[hidden] {
      display: none;
    }

    .gallery-lightbox__arrow img {
      width: 56px;
      height: 80px;
      object-fit: contain;
      filter: brightness(0) invert(1);
    }

    .gallery-lightbox__close:focus-visible,
    .gallery-lightbox__arrow:focus-visible {
      outline: 3px solid var(--green);
      outline-offset: 3px;
    }

    @media (max-width: 640px) {
      .gallery-lightbox {
        grid-template-columns: 1fr 1fr;
        grid-template-rows: minmax(0, 1fr) auto;
        padding: 64px 12px 20px;
        gap: 8px;
      }

      .gallery-lightbox__figure {
        grid-column: 1 / -1;
        grid-row: 1;
      }

      .gallery-lightbox__arrow {
        width: 56px;
        height: 64px;
        grid-row: 2;
      }

      .gallery-lightbox__arrow--prev {
        grid-column: 1;
        justify-self: start;
      }

      .gallery-lightbox__arrow--next {
        grid-column: 2;
        justify-self: end;
      }

      .gallery-lightbox__arrow img {
        width: 40px;
        height: 56px;
      }
    }

    .edition-carousel__track figcaption {
      padding-top: 6px;
      color: var(--lime);
      font-size: 14px;
      line-height: 1.2;
      text-align: center;
    }

    .edition-carousel__arrow {
      width: 60px;
      height: 80px;
      padding: 0;
      display: grid;
      place-items: center;
      border: 0;
      background: transparent;
      cursor: pointer;
      transform: translateY(-9px);
    }

    .edition-carousel__arrow img {
      width: 60px;
      height: 80px;
      display: block;
      object-fit: contain;
      filter: brightness(0) saturate(100%) invert(14%) sepia(100%) saturate(5291%) hue-rotate(308deg) brightness(97%) contrast(113%);
    }

    .edition-carousel__arrow:focus-visible,
    .edition-tab:focus-visible {
      outline: 3px solid var(--green);
      outline-offset: 3px;
    }

    .editions-vector--gallery-lines {
      top: -8%;
      right: 0%;
      width: clamp(100px, 15vw, 190px);
      transform: rotate(180deg);
    }

    /* ===== NUESTROS ALIADOS ===== */
    .editions-partners {
      position: relative;
      padding-top: 100px;
      padding-bottom: 80px;
      background: var(--cream);
    }

    .editions-partners__grid {
      display: flex;
      flex-direction: column;
      gap: clamp(32px, 5vw, 60px);
      align-items: center;
      margin-top: 36px;
    }

    .editions-partners__row {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: clamp(20px, 4vw, 56px);
      width: 100%;
    }

    .editions-partners__row figure {
      flex: 1;
      max-width: 200px;
      margin: 0;
      display: grid;
      place-items: center;
    }

    .editions-partners__grid img {
      width: 100%;
      height: auto;
      max-height: 100px;
      display: block;
      object-fit: contain;
    }

    .editions-vector--partners-arrow {
      top: 10%;
      left: 8%;
      width: 40px;
    }

    /* ===== ARCHIVO DE EDICIONES ===== */
    .editions-archive {
      position: relative;
      padding-top: 0;
      padding-bottom: 54px;
      overflow: hidden;
      background: var(--cream);
    }

    .editions-archive__top {
      position: relative;
      background: var(--pink);
    }

    .editions-archive__heading {
      position: relative;
      z-index: 2;
      margin: 0;
      padding: 48px 30px 48px;
      display: grid;
      place-items: center;
      text-align: center;
    }

    .editions-archive__heading h2 {
      margin: 0;
    }

    .editions-vector--archive-star {
      top: 10%;
      right: 34%;
      margin-left: clamp(210px, 25vw, 320px);
      width: clamp(30px, 6vw, 80px);
      z-index: 1;
    }

    .edition-tabs {
      position: relative;
      z-index: 2;
      margin: 0;
      /* Asegurar que se asienten en el borde */
      display: flex;
      justify-content: center;
      /* Centrar pestañas */
      gap: 0;
    }

    .edition-tab {
      min-width: min(205px, 33.333%);
      min-height: 60px;
      padding: 9px 22px;
      border: 0;
      border-radius: 14px 14px 0 0;
      background: transparent;
      color: var(--white);
      /* Texto blanco cuando no está activa */
      cursor: pointer;
      font: 400 32px/1 var(--font-display);
      transition: background 0.3s, color 0.3s;
    }

    .edition-tab.is-active {
      background: var(--cream);
      color: var(--navy);
      /* Texto azul marino cuando está activa */
    }

    .edition-panel {
      position: relative;
      padding: 48px 0 0;
      background: var(--cream);
    }

    .edition-panel[hidden] {
      display: none;
    }

    .edition-panel__feature {
      position: relative;
      padding: 12px 0 46px;
      overflow: visible;
    }

    .edition-panel__wrap {
      position: relative;
      display: flex;
      justify-content: flex-start;
      align-items: center;
    }

    .edition-panel__copy {
      position: relative;
      z-index: 1;
      width: 45%;
      max-width: 500px;
      padding-right: 40px;
    }

    .edition-panel__copy h3 {
      margin-bottom: 12px;
    }

    .edition-panel__copy>p:not(.eyebrow) {
      margin: 0;
      line-height: 1.35;
    }

    /* IMAGEN DEL AÑO SELECCIONADO */
    .edition-panel__image {
      position: relative;
      flex: 0 1 640px;
      width: 640px;
      height: 420px;
      max-width: 100%;
      margin: 0;
      overflow: hidden;
      background: #d8d8d8;
    }

    .edition-panel__image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    /* Override local de stats-grid para que encaje en la columna de ediciones con Flex adaptativo */
    .edition-panel .stats-grid {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      align-items: flex-start;
      gap: 24px 20px;
      margin-top: 36px;
    }

    .edition-panel .stats-grid > div {
      flex: 0 0 30%;
      min-width: 30%;
      max-width: 30%;
      display: flex;
      flex-direction: column;
      gap: 4px;
      box-sizing: border-box;
      container-type: inline-size;
    }

    .edition-panel .stats-grid strong {
      display: inline-block;
      width: 100%;
      min-width: 100%;
      font-family: var(--font-display);
      font-variant-numeric: tabular-nums;
      font-size: clamp(32px, 42cqi, 64px);
      line-height: 1;
      color: var(--navy);
      letter-spacing: -0.02em;
      overflow-wrap: anywhere;
    }

    .edition-panel .stats-grid span {
      color: var(--navy);
      font-size: 18px;
      font-weight: 600;
      word-break: normal;
      overflow-wrap: break-word;
    }

    @media (max-width: 480px) {
      .edition-panel .stats-grid {
        gap: 20px 14px;
      }

      .edition-panel .stats-grid > div {
        flex: 0 0 46%;
        min-width: 46%;
        max-width: 46%;
      }
    }



    .edition-panel__gallery {
      position: relative;
      padding: 50px 0 60px;
      color: var(--navy);
    }

    .edition-panel__gallery h4 {
      margin: 0 0 16px 72px;
    }

    .edition-panel__gallery .edition-carousel__arrow img {
      filter: brightness(0) saturate(100%) invert(6%) sepia(39%) saturate(6142%) hue-rotate(221deg) brightness(91%) contrast(128%);
    }

    .edition-panel__gallery .edition-carousel__track figcaption {
      color: var(--navy);
    }

    .edition-panel__gallery .edition-carousel__image {
      height: clamp(112px, 13vw, 172px);
    }

    .editions-vector--panel-star {
      top: 30%;
      left: 10%;
      width: clamp(35px, 4vw, 55px);
      z-index: 2;
    }

    .editions-vector--panel-scribble {
      bottom: 5%;
      left: -4%;
      width: clamp(100px, 20vw, 300px);
      transform: rotate(-140deg);
      z-index: 3;
    }

    .editions-vector--panel-strokes {
      top: 30%;
      right: -2%;
      width: clamp(140px, 20vw, 240px);
      transform: rotate(70deg);
      z-index: 5;
    }

    /* ===== AJUSTES RESPONSIVOS ===== */
    @media (max-width: 900px) {
      .editions-hero {
        min-height: 100vh;
        min-height: 100dvh;
        padding-top: 100px;
        padding-bottom: 60px;
      }

      .editions-hero__content {
        grid-template-columns: 1fr 1fr;
        gap: 20px 16px;
      }

      .editions-hero__brand {
        grid-column: 1 / -1;
        grid-row: 1;
      }

      #editions-title {
        font-size: clamp(64px, 11vw, 96px);
      }

      .editions-hero__edition {
        grid-column: 1;
        grid-row: 2;
        justify-self: end;
      }

      .editions-hero__date {
        grid-column: 2;
        grid-row: 2;
        justify-self: start;
      }

      .editions-vector--hero-star-yellow {
        bottom: -5%;
        left: -6%;
        width: 150px;
      }

      .editions-vector--current-star {
        top: 20%;
        left: 50%;
        right: auto;
      }

      .editions-current {
        min-height: 0;
      }

      .editions-current__wrap {
        min-height: 0;
        padding-top: 60px;
        padding-bottom: 40px;
        gap: 28px;
      }

      .editions-current__copy {
        width: 50%;
        padding-left: 0;
      }

      .editions-current__image {
        width: 48%;
      }

      .edition-panel__wrap {
        gap: 28px;
      }

      .edition-panel__copy {
        width: 50%;
        padding-right: 0;
      }

      .edition-panel__image {
        flex: 1 1 48%;
        width: auto;
        height: 340px;
      }

      .editions-partners__grid {
        gap: 28px;
      }

      .editions-partners__row {
        flex-wrap: wrap;
        gap: 24px 20px;
      }

      .editions-partners__row figure {
        flex: 0 1 calc(33.333% - 20px);
        max-width: 170px;
      }

      .editions-partners__grid img {
        max-height: 80px;
      }
    }

    @media (max-width: 640px) {
      :root {
        --page-gutter: 20px;
      }

      /* ===== HERO (MÓVIL) ===== */
      .editions-hero {
        min-height: 100vh;
        min-height: 100dvh;
        box-sizing: border-box;
        padding-top: 100px;
        padding-bottom: 48px;

        /* Variables para calibrar el hero en móvil */
        --tag-font-size: clamp(26px, 7vw, 32px);
      }

      #editions-title {
        font-size: clamp(52px, 20vw, 80px);
        line-height: 0.9;
      }

      .editions-hero__tagline {
        margin: 12px 0 0;
        font-size: var(--type-eyebrow);
      }

      .editions-hero__content {
        grid-template-columns: 1fr;
        gap: 8vh;
        justify-items: center;
      }

      .editions-hero__brand {
        grid-column: 1;
        grid-row: 2;
      }

      .editions-hero__edition {
        grid-column: 1;
        grid-row: 1;
        justify-self: center;
        font-size: var(--tag-font-size);
      }

      .editions-hero__date {
        grid-column: 1;
        grid-row: 3;
        justify-self: center;
        font-size: var(--tag-font-size);
      }

      .editions-hero .etiquetas {
        font-size: 24px;
      }

      .editions-vector--hero-pink {
        top: 0%;
        left: 0%;
        width: 100px;
      }

      .editions-vector--hero-green {
        top: 75px;
        right: -8%;
        width: 140px;
      }

      .editions-vector--hero-lime {
        top: 35%;
        left: 8%;
        width: 55px;
      }

      .editions-vector--hero-star-yellow {
        bottom: -5%;
        left: -14%;
        width: 120px;
      }

      .editions-vector--hero-lines-pink {
        bottom: -4%;
        right: -14%;
      }

      .editions-vector--hero-white {
        top: 20%;
        right: 15%;
        width: 40px;
      }

      .editions-vector--hero-circle {
        top: 70%;
        left: -4%;
      }

      .editions-vector--hero-scribble {
        right: -12%;
        bottom: -8%;
        width: 110px;
      }

      /* ===== EDICIÓN ACTUAL (MÓVIL) ===== */
      .editions-current {
        min-height: 0;
        padding-top: 0;
      }

      .editions-current__wrap {
        min-height: 0;
        flex-direction: column;
        padding-top: 44px;
        padding-bottom: 24px;
        gap: 20px;
      }

      .editions-current__copy {
        width: 100%;
        max-width: 100%;
        padding-left: 0;
      }

      .editions-current__copy .section-title {
        font-size: var(--type-section);
      }

      .editions-current__copy .burbujas {
        margin-inline: auto;
        width: fit-content;
      }

      .editions-current__image {
        position: relative;
        inset: auto;
        width: 100%;
        height: clamp(220px, 60vw, 320px);
        min-height: 0;
        max-height: none;
        margin: 0;
        border-radius: 0 0 32px 32px;
      }

      .editions-vector--current-star {
        top: 30%;
        left: 6%;
        right: auto;
        width: 40px;
      }

      .editions-vector--current-lines {
        bottom: -4%;
        width: 110px;
      }

      /* ===== GALERÍA (MÓVIL) ===== */
      .editions-gallery {
        padding-top: 36px;
        padding-bottom: 36px;
      }

      .editions-gallery .section-title {
        margin: 0 0 16px 0;
        text-align: center;
        font-size: var(--type-section);
      }

      .edition-carousel {
        display: grid !important;
        grid-template-columns: 40px minmax(0, 1fr) 40px;
        align-items: center;
        gap: 20px;
      }

      .edition-carousel__arrow {
        display: grid !important;
        place-items: center;
        width: 100%;
        height: 100%;
      }

      .edition-carousel__arrow img {
        width: 100%;
        height: auto;
      }

      .edition-carousel__viewport {
        min-width: 0;
        overflow: hidden !important;
      }

      .edition-carousel__track {
        gap: 12px;
      }

      .edition-carousel__track figure {
        flex: 0 0 100%;
        max-width: 100%;
        min-width: 0;
        margin: 0;
      }

      .edition-carousel.is-static .edition-carousel__track figure,
      .edition-carousel:has(.edition-carousel__track > figure:nth-last-child(-n+4):first-child) .edition-carousel__track figure {
        flex: 0 0 100%;
        max-width: 100%;
      }

      /* Si solo hay una imagen en galería en móvil, no se muestran botones y se centra */
      .edition-carousel:has(.edition-carousel__track > figure:only-child) {
        display: block !important;
      }

      .edition-carousel:has(.edition-carousel__track > figure:only-child) .edition-carousel__arrow {
        display: none !important;
      }

      .edition-carousel__track figure:only-child,
      .edition-carousel.is-static .edition-carousel__track figure:only-child,
      .edition-carousel:has(.edition-carousel__track > figure:only-child) .edition-carousel__track figure:only-child {
        flex: 0 0 min(280px, 100%);
        max-width: 280px;
        margin: 0 auto;
      }

      .edition-carousel__image,
      .edition-panel__gallery .edition-carousel__image {
        height: 120px;
      }

      .editions-vector--gallery-lines {
        right: -6%;
        top: -6%;
        width: 88px;
      }

      /* ===== ALIADOS (MÓVIL) ===== */
      .editions-partners {
        padding-top: 44px;
        padding-bottom: 48px;
      }

      .editions-partners .section-title {
        margin: 0 0 20px 0;
        text-align: center;
        font-size: var(--type-section);
      }

      .editions-partners__grid {
        gap: 20px;
        margin-top: 20px;
      }

      .editions-partners__row {
        flex-wrap: wrap;
        justify-content: center;
        gap: 16px 14px;
      }

      .editions-partners__row figure {
        flex: 0 1 calc(50% - 14px);
        max-width: 140px;
      }

      .editions-partners__grid img {
        max-height: 60px;
      }

      .editions-vector--partners-arrow {
        top: 4%;
        left: 5%;
        width: 30px;
      }

      /* ===== ARCHIVO (MÓVIL) ===== */
      .editions-archive {
        padding-top: 0;
        padding-bottom: 38px;
      }

      .editions-archive__heading {
        min-height: 0;
        padding: 32px 20px;
      }

      .editions-archive__heading .section-title {
        max-width: none;
        font-size: var(--type-section);
      }

      .editions-vector--archive-star {
        top: 20px;
        right: 4%;
        width: 40px;
      }

      .edition-tab {
        min-width: 0;
        min-height: 0;
        flex: 1;
        padding: 10px 8px;
        font-size: 28px;
      }

      .edition-panel {
        padding-top: 28px;
      }

      .edition-panel__feature {
        padding-top: 8px;
        padding-bottom: 28px;
      }

      .edition-panel__wrap {
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
      }

      .edition-panel__image {
        order: 1;
        position: relative;
        top: auto;
        right: auto;
        bottom: auto;
        width: 100%;
        height: auto;
        aspect-ratio: 640 / 420;
        min-height: 0;
        max-height: none;
      }

      .edition-panel__copy {
        order: 2;
        width: 100%;
        max-width: none;
        padding-right: 0;
      }

      .edition-panel__copy .section-title {
        margin-top: 0;
        font-size: var(--type-section);
      }

      .edition-panel__copy>p:not(.eyebrow) {
        font-size: var(--type-body);
      }

      .edition-panel__gallery {
        padding-top: 24px;
        padding-bottom: 24px;
      }

      .edition-panel__gallery .section-title {
        margin: 0 0 16px 0;
        text-align: center;
      }

      .editions-vector--panel-star {
        top: 65%;
        right: 3%;
        left: auto;
        width: 40px;
      }

      .editions-vector--panel-scribble {
        bottom: 3%;
        right: auto;
        left: -13%;
        width: 120px;
      }

      .editions-vector--panel-strokes {
        top: 30%;
        right: -5%;
      }
    }
  </style>
@endpush
