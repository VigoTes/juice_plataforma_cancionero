<div class="radio_nivel_padre_{{ $name }} respuesta_container">

  {{--
  Este input contendrá el valor real seleccionado, este valor será mutado cuando se haga click en los
  inputs radio (o en sus respectivos labels),
  --}}

  <div class="label_satis">
    {{ $label_inferior }}
  </div>
  <div class="radios_container">
    @for ($k = $min_value; $k <= $max_value; $k++)
      <div class="radio_group">
        <div class="radio_number">
          <label class=" font-weight-normal mb-0 cursor-pointer" for="rb_{{ $name }}_{{ $k }}">
            {{ $k }}
          </label>
        </div>
        <input type="radio" class="radio" name="radio_nivel_group_{{ $name }}"
          onclick="radio_nivel_click('{{ $name }}',{{ $k }})" />
      </div>
    @endfor
  </div>
  <div class="label_satis">
    {{ $label_superior }}
  </div>
</div>

<input type="hidden" id="{{ $name }}" name="{{ $name }}">
