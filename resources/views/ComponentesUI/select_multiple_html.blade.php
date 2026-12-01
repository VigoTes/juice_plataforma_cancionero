@php
  //para que laravel no arroje error, la ponemos como string vacio
  if (!isset($external_function_name)) {
      $external_function_name = '';
  }
@endphp

<div class="select_multiple_padre_{{ $name }}" data-external-change-function="{{ $external_function_name }}">

  {{-- Este es el que llegará a backend --}}
  <input type="text" class="select_multiple_bd" name="{{ $name }}" value="{{ $initial_json_value }}">

  <select class="form-control select2 select2-hidden-accessible selectpicker" id="select_multiple_{{ $name }}" multiple
    data-actions-box="true" data-deselect-all-text="Quitar todos" data-select-all-text="Seleccionar todos" tabindex="-1" aria-hidden="true"
    data-live-search="true" multiple onchange="select_multiple_handle_change('{{ $name }}')">
    @foreach ($options as $option)
      <option value="{{ $option[$option_keyname] }}">
        {{ $option[$option_labelname] }}
      </option>
    @endforeach
  </select>

</div>
