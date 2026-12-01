<div id="multitext_padre_{{ $name }}">

  {{-- Este es el input que se mandará a backend con el nombre que se configure como $name --}}
  <input type="hidden" id="{{ $name }}" name="{{ $name }}" value="{}">

  <div class="d-flex flex-row">
    <div>
      <label class="mb-0 label_multitext">
        {{ $label }}
      </label>
    </div>
    <div class="ml-auto align-self-center">
      <button class="btn btn-success btn-xs" type="button" onclick="multitext_agregar_elemento('{{ $name }}','')">
        <i class="fas fa-plus"></i>
      </button>
    </div>
  </div>

  <div class="d-flex flex-column contenedor_textareas">

    <div class="multitext_mensaje_vacio">
      No ha ingresado {{ $label }}
    </div>
  </div>
</div>
