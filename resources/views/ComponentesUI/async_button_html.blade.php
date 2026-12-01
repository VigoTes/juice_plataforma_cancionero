@php
  $text = $text ?? '';
@endphp

<button class="{{ $button_class }} async_button_{{ $name }}" type="button" data-function="{{ $async_function_name }}"
  onclick="async_button_handle_click('{{ $name }}')">
  {{ $text }}
  <i class="{{ $icon }} icono_hijo"></i>
  <span class="hidden spinner_hijo spinner spinner-border spinner-border-sm"></span>
</button>
