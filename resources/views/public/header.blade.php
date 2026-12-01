<header class="site-header @if(request()->routeIs('public.prani')) is-scrolled @endif" data-cursor-tone="white">
  <div class="site-header__inner">
    <a class="brand @if(request()->routeIs('public.home')) brand--hidden-top @endif" href="{{ route('public.home') }}" aria-label="Aynimation, inicio">
      <img src="{{ asset('img/animaton/logo_header.png') }}" alt="Aynimation, Festival de Animación">
    </a>

    {{-- Navegación para escritorio --}}
    <nav class="site-nav" aria-label="Navegación principal">
      <a href="{{ route('public.home') }}" @if(request()->routeIs('public.home')) aria-current="page" @endif>Home</a>
      <a href="{{ route('public.seleccion_oficial') }}" @if(request()->routeIs('public.seleccion_oficial')) aria-current="page" @endif>Selección Oficial</a>
      <a href="{{ route('public.prani') }}" @if(request()->routeIs('public.prani')) aria-current="page" @endif>Prani</a>
      <a href="{{ route('public.ediciones') }}" @if(request()->routeIs('public.ediciones')) aria-current="page" @endif>Ediciones</a>
    </nav>

    {{-- Botón menú hamburguesa (visible en pantallas móviles/tablets) --}}
    <button type="button" class="site-header__toggle" id="menuToggleBtn" aria-expanded="false" aria-controls="mobileNavModal" aria-label="Abrir menú de navegación">
      <span class="hamburger-bar"></span>
      <span class="hamburger-bar"></span>
      <span class="hamburger-bar"></span>
    </button>
  </div>

  {{-- Modal / Drawer de Navegación Móvil --}}
  <div class="mobile-nav-modal" id="mobileNavModal" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Menú principal">
    <div class="mobile-nav-modal__backdrop" id="mobileNavBackdrop"></div>
    <div class="mobile-nav-modal__panel">
      <div class="mobile-nav-modal__header">
        <a class="mobile-nav-modal__brand" href="{{ route('public.home') }}" aria-label="Aynimation, inicio">
          <img src="{{ asset('img/animaton/logo_header.png') }}" alt="Aynimation, Festival de Animación">
        </a>
        <button type="button" class="mobile-nav-modal__close" id="menuCloseBtn" aria-label="Cerrar menú de navegación">
          <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
          </svg>
        </button>
      </div>

      <nav class="mobile-nav-modal__body" aria-label="Navegación móvil">
        <ul class="mobile-nav-modal__links">
          <li>
            <a href="{{ route('public.home') }}" class="mobile-nav-link @if(request()->routeIs('public.home')) is-active @endif">
              Home
            </a>
          </li>
          <li>
            <a href="{{ route('public.seleccion_oficial') }}" class="mobile-nav-link @if(request()->routeIs('public.seleccion_oficial')) is-active @endif">
              Selección Oficial
            </a>
          </li>
          <li>
            <a href="{{ route('public.prani') }}" class="mobile-nav-link @if(request()->routeIs('public.prani')) is-active @endif">
              Prani
            </a>
          </li>
          <li>
            <a href="{{ route('public.ediciones') }}" class="mobile-nav-link @if(request()->routeIs('public.ediciones')) is-active @endif">
              Ediciones
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </div>
</header>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('menuToggleBtn');
    const closeBtn = document.getElementById('menuCloseBtn');
    const modal = document.getElementById('mobileNavModal');
    const backdrop = document.getElementById('mobileNavBackdrop');
    const navLinks = modal ? modal.querySelectorAll('.mobile-nav-link') : [];

    if (!toggleBtn || !modal) return;

    function openMenu() {
      modal.classList.add('is-open');
      toggleBtn.setAttribute('aria-expanded', 'true');
      modal.setAttribute('aria-hidden', 'false');
      document.body.classList.add('menu-open');
      if (closeBtn) closeBtn.focus();
    }

    function closeMenu() {
      modal.classList.remove('is-open');
      toggleBtn.setAttribute('aria-expanded', 'false');
      modal.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('menu-open');
      toggleBtn.focus();
    }

    toggleBtn.addEventListener('click', function () {
      const isOpen = modal.classList.contains('is-open');
      if (isOpen) {
        closeMenu();
      } else {
        openMenu();
      }
    });

    if (closeBtn) closeBtn.addEventListener('click', closeMenu);
    if (backdrop) backdrop.addEventListener('click', closeMenu);

    navLinks.forEach(function (link) {
      link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && modal.classList.contains('is-open')) {
        closeMenu();
      }
    });

    window.addEventListener('resize', function () {
      if (window.innerWidth > 768 && modal.classList.contains('is-open')) {
        closeMenu();
      }
    });
  });
</script>
