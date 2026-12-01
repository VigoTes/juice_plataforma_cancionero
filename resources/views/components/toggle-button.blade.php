@php

  $button_id = "togleButton_$r-$name";
  $circle_id = "circleButton_$r-$name";
  $inputValue_id = "inputValue_$r-$name";

  if ($initialValue == '1') {
      $initialClass = 'On';
  } else {
      $initialClass = 'Off';
  }
@endphp

<div class="toggle_button_component">


  <button id="{{ $button_id }}" onclick="JS_SEP_toggle()" type="button" role="switch" aria-checked="true"
    class="baseButton button{{ $initialClass }}">
    <span aria-hidden="true" id="{{ $circle_id }}" class="circleBase circle{{ $initialClass }}"></span>
  </button>

  <input type="{{ App\Utils\Configuracion::getInputTextOHidden() }}" name="{{ $name }}" id="{{ $inputValue_id }}"
    value="{{ $initialValue }}">


</div>


<script>
  function JS_SEP_toggle() {
    const input = document.getElementById('{{ $inputValue_id }}');

    var estado = JS_SEP_getState();

    JS_SEP_setState(!estado)

    @if ($onChangeFunctionName != '')
      {{ $onChangeFunctionName }}(input.value, input.name);
    @endif

  }

  /* boolean = new_state */
  function JS_SEP_setState(new_state) {
    const button = document.getElementById('{{ $button_id }}');
    const circle = document.getElementById('{{ $circle_id }}')
    const input = document.getElementById('{{ $inputValue_id }}');

    if (new_state) {
      button.className = "baseButton buttonOn";
      circle.className = "circleBase circleOn";
      input.value = 1;
    } else {
      button.className = "baseButton buttonOff";
      circle.className = "circleBase circleOff";
      input.value = 0;
    }

  }

  @if ($setExternalValueFunctionName != '')
    function {{ $setExternalValueFunctionName }}(state) {
      JS_SEP_setState(!state);
      JS_SEP_toggle();
    }
  @endif


  function JS_SEP_getState() {
    const button = document.getElementById('{{ $button_id }}');
    if (button.className.includes("buttonOn"))
      return true;

    return false;
  }
</script>
