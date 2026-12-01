@if ($seccion == 'html')
  @php
    $initial_int_value = (int) $initial_int_value;
    $initial_state = $initial_int_value == 1 ? 'on' : 'off';
    if (!isset($on_change_function_name)) {
        $on_change_function_name = '';
    }
    if (!isset($extra)) {
        $extra = '';
    }

  @endphp

  <div class="marac_toggle {{ $name }}">
    <button onclick="marac_toggle_handle_change(this)" data-name="{{ $name }}" type="button" role="switch" aria-checked="true"
      class="baseButton button {{ $initial_state }}" data-on-change-function-name="{{ $on_change_function_name }}" tabindex="-1">
      <span aria-hidden="true" class="circleBase circle {{ $initial_state }}"></span>
    </button>

    <input type="hidden" id="{{ $name }}" name="{{ $name }}" value="{{ $initial_int_value }}"
      data-name="{{ $name }}" data-extra="{{ $extra }}" tabindex="-1">


  </div>
@endif


@if ($seccion == 'js')
  <script>
    function marac_toggle_get_padre(name) {
      return document.querySelector('.marac_toggle.' + name);
    }

    /* setearemos el valor desde forma externa */
    function marac_toggle_set_value(name, boolean_new_value) {
      //validamos que sea booleano
      if (typeof boolean_new_value !== 'boolean') {
        throw new Error('boolean_new_value debe ser un booleano');
      }

      const input = document.getElementById(name);
      input.value = boolean_new_value ? 1 : 0;
      marac_toggle_actualizar_clases(name);
    }

    function marac_toggle_handle_change(element) {
      const name = element.getAttribute('data-name');
      const input = document.getElementById(name);
      const extra = input.getAttribute('data-extra');
      // invertimos el valor actual
      input.value = 1 - input.value;
      //lo cambiamos
      marac_toggle_actualizar_clases(name);

      //enviaremos por el evento primero el name y luego el valor actual
      const on_change_function_name = element.getAttribute('data-on-change-function-name');
      if (on_change_function_name) {
        //ejecutamos la función 
        window[on_change_function_name](name, input.value, extra);
      }
    }

    /* se actualizan las clases segun el valor actual del input */
    function marac_toggle_actualizar_clases(name) {
      const padre = marac_toggle_get_padre(name);

      const button = padre.querySelector('.button');
      const circle = padre.querySelector('.circle');
      const boolean_val = document.getElementById(name).value == 1;
      if (boolean_val) {
        button.className = "baseButton button on";
        circle.className = "circleBase circle on";
      } else {
        button.className = "baseButton button off";
        circle.className = "circleBase circle off";
      }
    }
  </script>
@endif
@if ($seccion == 'css')
  <style>
    .marac_toggle .button.on {
      background-color: rgb(0 123 255) !important
    }

    .marac_toggle .button.off {
      background-color: rgb(229 231 235) !important;
    }

    .marac_toggle .baseButton {
      padding: 0px;

      display: inline-flex;

      width: 3.75rem;
      border-style: solid;

      border-radius: 100px;
      border-width: 3px;
      border-color: #d5d5d5;

      transition-duration: 200ms;
      transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);

    }


    .marac_toggle .baseButton:focus {
      outline: 0px;
    }


    .marac_toggle .circle.off {
      transform: translateX(0rem);
    }

    .marac_toggle .circle.on {
      transform: translateX(1.65rem);
    }

    .marac_toggle .circleBase {

      height: 1.75rem;
      width: 1.75rem;

      border-radius: 9999px;
      --tw-bg-opacity: 1;
      background-color: rgb(255 255 255 / var(--tw-bg-opacity));

      transition-duration: 200ms;
      transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);


    }
  </style>
@endif
