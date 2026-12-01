@if ($seccion == 'html')
  @php
    if (!isset($placeholder)) {
        $placeholder = '';
    }
    if (!isset($value)) {
        $value = '';
    }

    if (!isset($class_extra)) {
        $class_extra = '';
    }
    if (!isset($readonly)) {
        $readonly = false;
    }
    $readonly_str = $readonly ? 'readonly' : '';

  @endphp

  <div class="marac_password {{ $name }} {{ $class_extra }}">
    <div class="input_wrapper">
      <input type="password" id="{{ $name }}" name="{{ $name }}" value="{{ $value }}" placeholder="{{ $placeholder }}"
        data-name="{{ $name }}" class="form-control password_input" autocomplete="current-password" {{ $readonly_str }}>

      <button type="button" class="boton_toggle_visibilidad" onclick="marac_password_toggle_visibility(this)"
        data-name="{{ $name }}" aria-label="Mostrar u ocultar contraseña" tabindex="-1">

        {{-- Icono del candado --}}
        <svg class="icon icon-lock" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
          <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
        </svg>

        {{-- icono del ojo --}}
        <svg class="icon icon-eye" style="display: none;" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
          viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
          <circle cx="12" cy="12" r="3"></circle>
        </svg>
      </button>
    </div>
  </div>
@endif


@if ($seccion == 'js')
  <script>
    function marac_password_get_padre(name) {
      return document.querySelector('.marac_password.' + name);
    }

    /* función para alternar la visibilidad de la contraseña */
    function marac_password_toggle_visibility(button) {
      const name = button.getAttribute('data-name');
      const padre = marac_password_get_padre(name);
      const input = document.getElementById(name);
      const iconLock = button.querySelector('.icon-lock');
      const iconEye = button.querySelector('.icon-eye');

      // Alternamos entre password y text
      if (input.type === 'password') {
        input.type = 'text';
        iconLock.style.display = 'none';
        iconEye.style.display = 'block';
        button.setAttribute('aria-label', 'Ocultar contraseña');
      } else {
        input.type = 'password';
        iconLock.style.display = 'block';
        iconEye.style.display = 'none';
        button.setAttribute('aria-label', 'Mostrar contraseña');
      }
    }

    /* función pública para obtener el valor */
    function marac_password_get_value(name) {
      const input = document.getElementById(name);
      if (!input) {
        console.error('Input marac_password "' + name + '" no encontrado');
        return '';
      }
      return input.value;
    }

    /* función pública para setear el valor */
    function marac_password_set_value(name, value) {
      const input = document.getElementById(name);
      if (!input) {
        console.error('Input marac_password "' + name + '" no encontrado');
        return;
      }
      input.value = value;
    }

    /* función pública para resetear a password oculto */
    function marac_password_reset_visibility(name) {
      const padre = marac_password_get_padre(name);
      const input = document.getElementById(name);
      const button = padre.querySelector('.boton_toggle_visibilidad');
      const iconLock = button.querySelector('.icon-lock');
      const iconEye = button.querySelector('.icon-eye');

      input.type = 'password';
      iconLock.style.display = 'block';
      iconEye.style.display = 'none';
      button.setAttribute('aria-label', 'Mostrar contraseña');
    }
  </script>
@endif

@if ($seccion == 'css')
  <style>
    .marac_password {
      display: inline-block;
      width: 100%;
    }

    .marac_password .input_wrapper {
      position: relative;
      display: flex;
      align-items: center;
    }

    .marac_password .password_input {
      width: 100%;

      font-size: 1rem;
      line-height: 1.5;
      border: 1px solid #d1d5db;
      border-radius: 0.375rem;
      transition: all 0.15s ease-in-out;
      outline: none;
    }





    .marac_password .boton_toggle_visibilidad {
      position: absolute;
      right: 0.5rem;
      padding: 0.375rem;
      background: transparent;
      border: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 0.25rem;
      transition: background-color 0.15s ease-in-out;
      background-color: #f3f4f6;
      color: #6b7280;
    }

    .marac_password .boton_toggle_visibilidad:hover {

      color: #374151;
    }





    .marac_password .icon {
      width: 1.25rem;
      height: 1.25rem;
      transition: all 0.2s ease-in-out;
    }
  </style>
@endif
