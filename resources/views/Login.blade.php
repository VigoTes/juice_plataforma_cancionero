<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8" />
  <title>MaracCMS | Login</title>
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/favicon-cms-32x32.png') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('img/favicon-cms-16x16.png') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    :root {
      /* ── Paleta Oficial Maracsoft ── */
      --marac-blue: #002A3C;
      --marac-gold: #F0A500;
      --marac-gold-hover: #ffb72b;
      --marac-blue-dark: #001a26;
      --marac-blue-light: #00435f;

      --bg-main: #050d14;
      --card-bg: rgba(0, 35, 50, 0.85);
      --card-border: rgba(240, 165, 0, 0.35);
      --input-bg: rgba(0, 20, 30, 0.75);
      --input-border: #004868;
      --text-main: #f8fafc;
      --text-muted: #8ba8b8;
      --danger: #ef4444;
    }

    html,
    body {
      height: 100%;
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: var(--bg-main);
      background-image: 
        radial-gradient(circle at 50% 0%, rgba(0, 67, 95, 0.45) 0%, transparent 65%),
        linear-gradient(rgba(255, 255, 255, 0.015) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.015) 1px, transparent 1px);
      background-size: 100% 100%, 40px 40px, 40px 40px;
      overflow: hidden;
      position: relative;
    }

    /* ── Brillo ambiental superior en tono ámbar/azul ── */
    .glow-sphere {
      position: fixed;
      width: 450px;
      height: 450px;
      background: radial-gradient(circle, rgba(240, 165, 0, 0.12) 0%, transparent 70%);
      top: -120px;
      left: 50%;
      transform: translateX(-50%);
      filter: blur(60px);
      pointer-events: none;
      z-index: 0;
    }

    /* ── Tarjeta Central ── */
    .card {
      position: relative;
      z-index: 10;
      width: 100%;
      max-width: 440px;
      background: var(--card-bg);
      backdrop-filter: blur(16px);
      border: 1px solid var(--card-border);
      border-radius: 16px;
      padding: 40px 40px 32px;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.75), 0 0 30px rgba(0, 42, 60, 0.5);
      animation: cardIn 0.4s ease-out both;
      margin: 20px;
    }

    @keyframes cardIn {
      from {
        opacity: 0;
        transform: translateY(16px) scale(0.98);
      }
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    /* Línea superior de acento dorado Maracsoft */
    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 15%;
      right: 15%;
      height: 2px;
      background: linear-gradient(90deg, transparent, var(--marac-gold), transparent);
      border-radius: 2px;
    }

    /* ── Logo y Cabecera ── */
    .logo-area {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-bottom: 28px;
      text-align: center;
    }

    .logo-icon-box {
      width: 58px;
      height: 58px;
      background: linear-gradient(135deg, var(--marac-blue), var(--marac-blue-light));
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 26px;
      color: var(--marac-gold);
      margin-bottom: 14px;
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.6);
      border: 1px solid rgba(240, 165, 0, 0.4);
    }

    .logo-title {
      font-size: 26px;
      font-weight: 800;
      color: var(--text-main);
      letter-spacing: 1.5px;
    }

    .logo-title span {
      color: var(--marac-gold);
      font-weight: 700;
    }

    .logo-sub {
      margin-top: 4px;
      color: var(--text-muted);
      font-size: 11px;
      letter-spacing: 2px;
      text-transform: uppercase;
      font-weight: 600;
    }

    /* ── Títulos de Formulario ── */
    .form-title {
      font-size: 18px;
      font-weight: 700;
      color: var(--text-main);
      margin-bottom: 4px;
    }

    .form-sub {
      color: var(--text-muted);
      font-size: 13px;
      margin-bottom: 24px;
    }

    .form-sub span {
      color: var(--marac-gold);
    }

    /* ── Caja de Alertas ── */
    .alert-box {
      background: rgba(239, 68, 68, 0.12);
      border: 1px solid rgba(239, 68, 68, 0.35);
      border-radius: 8px;
      padding: 10px 14px;
      color: #f87171;
      font-size: 13px;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    /* ── Campos de Entrada ── */
    .field-group {
      margin-bottom: 18px;
    }

    .field-label {
      display: block;
      color: #cbd5e1;
      font-size: 12px;
      font-weight: 600;
      margin-bottom: 6px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .field-wrap {
      position: relative;
    }

    .field-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #5d7e90;
      font-size: 14px;
      transition: color 0.2s;
    }

    .field-input {
      width: 100%;
      background: var(--input-bg);
      border: 1px solid var(--input-border);
      border-radius: 8px;
      padding: 11px 14px 11px 38px;
      color: #ffffff;
      font-size: 14px;
      transition: all 0.2s;
      outline: none;
    }

    .field-input::placeholder {
      color: #486678;
    }

    .field-input:focus {
      border-color: var(--marac-gold);
      background: rgba(0, 26, 38, 0.95);
      box-shadow: 0 0 0 3px rgba(240, 165, 0, 0.18);
    }

    .field-wrap:focus-within .field-icon {
      color: var(--marac-gold);
    }

    .toggle-pwd {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      cursor: pointer;
      color: #5d7e90;
      font-size: 14px;
      padding: 4px;
      transition: color 0.2s;
    }

    .toggle-pwd:hover {
      color: var(--marac-gold);
    }

    .err-msg {
      color: #f87171;
      font-size: 12px;
      margin-top: 6px;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    /* ── Botón Principal (Dorado Maracsoft) ── */
    .btn-login {
      width: 100%;
      padding: 13px;
      border: none;
      border-radius: 8px;
      background: var(--marac-gold);
      color: var(--marac-blue-dark);
      font-size: 14px;
      font-weight: 800;
      letter-spacing: 0.5px;
      cursor: pointer;
      position: relative;
      overflow: hidden;
      transition: all 0.2s;
      margin-top: 8px;
      box-shadow: 0 4px 15px rgba(240, 165, 0, 0.35);
    }

    .btn-login:hover {
      background: var(--marac-gold-hover);
      box-shadow: 0 6px 20px rgba(240, 165, 0, 0.5);
      transform: translateY(-1px);
    }

    .btn-login:active {
      transform: translateY(0);
    }

    /* Estado de carga del botón */
    .btn-login.loading {
      pointer-events: none;
      opacity: 0.85;
    }

    .btn-login.loading .btn-text {
      opacity: 0;
    }

    .btn-login.loading .btn-spinner {
      opacity: 1;
    }

    .btn-spinner {
      position: absolute;
      inset: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0;
      transition: opacity 0.2s;
    }

    .btn-spinner::after {
      content: '';
      width: 18px;
      height: 18px;
      border: 2px solid rgba(0, 42, 60, 0.25);
      border-top-color: var(--marac-blue-dark);
      border-radius: 50%;
      animation: spin 0.6s linear infinite;
    }

    @keyframes spin {
      to {
        transform: rotate(360deg);
      }
    }

    /* ── Pie de tarjeta ── */
    .divider {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-top: 28px;
    }

    .divider hr {
      flex: 1;
      border: none;
      border-top: 1px solid rgba(255, 255, 255, 0.08);
    }

    .divider span {
      color: #5d7e90;
      font-size: 10px;
      letter-spacing: 1.5px;
      font-weight: 700;
    }

    /* ── Logo y Cabecera ── */
    .logo-area {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-bottom: 28px;
      text-align: center;
    }

    .logo-img {
      height: 100px;
      width: auto;
      max-width: 100%;
      object-fit: contain;
      margin-bottom: 8px;
    }

    .logo-sub {
      margin-top: 4px;
      color: var(--text-muted);
      font-size: 11px;
      letter-spacing: 2px;
      text-transform: uppercase;
      font-weight: 600;
    }

    /* ── Overlay de Verificación ── */
    .login-overlay {
      position: fixed;
      inset: 0;
      z-index: 999;
      background: rgba(0, 18, 28, 0.92);
      backdrop-filter: blur(8px);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s;
    }

    .login-overlay.active {
      opacity: 1;
      pointer-events: all;
    }

    .ov-icon {
      width: 64px;
      height: 64px;
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
      animation: pulseIcon 1.5s infinite;
    }

    .ov-icon img {
      width: 50px;
      height: 50px;
      object-fit: contain;
      display: block;
    }

    @keyframes pulseIcon {
      0%, 100% {
        box-shadow: 0 0 0 0 rgba(240, 165, 0, 0.4);
      }
      50% {
        box-shadow: 0 0 0 15px rgba(240, 165, 0, 0);
      }
    }

    .ov-text {
      color: #fff;
      font-size: 16px;
      font-weight: 700;
    }

    .ov-sub {
      margin-top: 4px;
      color: var(--text-muted);
      font-size: 12px;
    }

    @media (max-width: 480px) {
      .card {
        padding: 32px 24px 28px;
      }
    }
  </style>
</head>

<body>

  <!-- Brillo ambiental sutil en dorado/ámbar -->
  <div class="glow-sphere"></div>

  <!-- Overlay de Carga -->
  <div class="login-overlay" id="overlay">
    <div class="ov-icon">
      <img src="{{ asset('img/logo_b.png') }}" alt="Logo">
    </div>
    <div class="ov-text">Verificando credenciales...</div>
    <div class="ov-sub">MARACSOFT · Content Manager</div>
  </div>

  <!-- Tarjeta Central -->
  <div class="card">

    <!-- Logo / Identidad MaracCMS -->
    <div class="logo-area">
      <img src="{{ asset('img/logo_principal.png') }}" alt="MaracCMS" class="logo-img">
      <div class="logo-sub">Maracsoft &middot; Content Manager</div>
    </div>

    <!-- Caja de Alertas JS -->
    <div class="alert-box" id="alertBox" style="display:none">
      <i class="fas fa-triangle-exclamation"></i>
      <span id="alertMsg"></span>
    </div>

    <!-- Textos de Cabecera -->
    <div class="form-title">Bienvenido</div>
    <div class="form-sub">Ingresa al <span>panel de administración</span></div>

    <form id="loginForm" method="POST" action="{{ route('user.logearse') }}" onsubmit="handleSubmit(event)">
      @csrf

      <!-- Correo Electrónico -->
      <div class="field-group">
        <label class="field-label" for="email">Correo electrónico</label>
        <div class="field-wrap">
          <i class="fas fa-envelope field-icon"></i>
          <input type="text" name="email" id="email" class="field-input" 
                 value="{{ old('email') }}" placeholder="usuario@gmail.com" 
                 autocomplete="username" required>
        </div>
        @error('email')
          <div class="err-msg"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>
        @enderror
      </div>

      <!-- Contraseña -->
      <div class="field-group">
        <label class="field-label" for="password">Contraseña</label>
        <div class="field-wrap">
          <i class="fas fa-lock field-icon"></i>
          <input type="password" name="password" id="password" class="field-input" 
                 placeholder="••••••••••••" style="padding-right:42px" 
                 autocomplete="current-password" required>
          <button type="button" class="toggle-pwd" onclick="togglePassword()" title="Mostrar/ocultar contraseña">
            <i class="fas fa-eye" id="eyeIcon"></i>
          </button>
        </div>
        @error('password')
          <div class="err-msg"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>
        @enderror
      </div>

      <!-- Botón Maracsoft Gold -->
      <button type="submit" class="btn-login" id="btnLogin">
        <span class="btn-text">
          <i class="fas fa-arrow-right-to-bracket" style="margin-right:8px;"></i>Ingresar
        </span>
        <span class="btn-spinner"></span>
      </button>
    </form>

    <div class="divider">
      <hr><span>MARACSOFT</span><hr>
    </div>

  </div>

  <script>
    // Mostrar u ocultar contraseña
    let pwdVisible = false;

    function togglePassword() {
      pwdVisible = !pwdVisible;
      const inp = document.getElementById('password');
      const eye = document.getElementById('eyeIcon');
      inp.type = pwdVisible ? 'text' : 'password';
      eye.className = pwdVisible ? 'fas fa-eye-slash' : 'fas fa-eye';
      inp.focus();
    }

    // Validación en el navegador y animación de carga
    function handleSubmit(e) {
      const email = document.getElementById('email').value.trim();
      const pwd = document.getElementById('password').value;
      const box = document.getElementById('alertBox');
      const alertMsg = document.getElementById('alertMsg');

      if (!email || !pwd) {
        e.preventDefault();
        alertMsg.textContent = !email ?
          'Por favor ingresa tu correo electrónico.' :
          'Por favor ingresa tu contraseña.';
        box.style.display = 'flex';
        return;
      }

      box.style.display = 'none';
      document.getElementById('overlay').classList.add('active');
      document.getElementById('btnLogin').classList.add('loading');
    }

    // Alerta desde sesión en Laravel
    @if (session('datos'))
      const box = document.getElementById('alertBox');
      document.getElementById('alertMsg').textContent = "{{ session('datos') }}";
      box.style.display = 'flex';
    @endif

    @if (session('datos_error'))
      const boxErr = document.getElementById('alertBox');
      document.getElementById('alertMsg').textContent = "{{ session('datos_error') }}";
      boxErr.style.display = 'flex';
    @endif
  </script>
</body>

</html>