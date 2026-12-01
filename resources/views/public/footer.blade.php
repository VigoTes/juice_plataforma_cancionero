<footer class="site-footer" data-cursor-tone="navy">
  <img class="shape shape--footer-corner" src="{{ asset('img/animaton/logo_esquina_footer.png') }}" alt="">
  <div class="site-footer__grid">
    <div class="footer-brand">
      <a class="footer-brand__logo" href="{{ route('public.home') }}" aria-label="Aynimation, inicio">
        <img src="{{ asset('img/animaton/logo_footer.png') }}" alt="Aynimation, Festival de Animación">
      </a>
      <p>Aynimation es un festival trujillano de cine de animación que impulsa la industria y conecta a profesionales, creadores emergentes, estudiantes y apasionados del cine animado.</p>
    </div>
    <div class="footer-column">
      <h2>Enlaces</h2>
      <ul class="footer-links">
        <li><a href="{{ route('public.home') }}">Home</a></li>
        <li><a href="{{ route('public.seleccion_oficial') }}">Selección Oficial</a></li>
        <li><a href="{{ route('public.prani') }}">Prani</a></li>
        <li><a href="{{ route('public.ediciones') }}">Ediciones</a></li>
      </ul>
    </div>
    <div class="footer-column footer-column--contact">
      <h2>Contacto</h2>
      <div class="footer-contact-info">
        <p>
          <img class="contact-icon" src="{{ asset('img/animaton/correo.svg') }}" alt="">
          aynimationfest@gmail.com
        </p>
        <p>
          <img class="contact-icon" src="{{ asset('img/animaton/telefono.svg') }}" alt="">
          +51 949371253
        </p>
        <p>
          <img class="contact-icon" src="{{ asset('img/animaton/ubicacion.svg') }}" alt="">
          Trujillo, Perú
        </p>
      </div>

      <h2 style="margin-top: 36px;">Síguenos</h2>
      <div class="social-links" aria-label="Redes sociales">

        <a href="https://www.facebook.com/aynimationfest" aria-label="Facebook" target="_blank"
          rel="noopener noreferrer">
          <img src="{{ asset('img/animaton/facebook.svg') }}" alt="Facebook">
        </a>

        <a href="https://www.instagram.com/aynimationfest/" aria-label="Instagram" target="_blank"
          rel="noopener noreferrer">
          <img src="{{ asset('img/animaton/instagram.svg') }}" alt="Instagram">
        </a>

        <a href="https://www.youtube.com/@aynimationfest" aria-label="YouTube" target="_blank"
          rel="noopener noreferrer">
          <img src="{{ asset('img/animaton/youtube.svg') }}" alt="YouTube">
        </a>

        <a href="https://www.tiktok.com/@aynimationfest" aria-label="TikTok" target="_blank" rel="noopener noreferrer">
          <img src="{{ asset('img/animaton/tiktok.svg') }}" alt="TikTok">
        </a>

      </div>
    </div>
  </div>
  <div class="site-footer__bottom">
    <span>Hecho con <span role="img" aria-label="amor">❤️</span> por <a class="site-footer__credit" href="https://maracsoft.pe"
        target="_blank" rel="noopener">Maracsoft</a></span>
    <span>© 2026 Aynimation. Todos los derechos reservados.</span>
  </div>
</footer>
