<div id="multiinput_padre_{{ $name }}">

  {{-- Este es el input que se usará de bd local, contiene un objeto en el que cada key es un uuid y cada value es el texto ingresado --}}
  <input type="hidden" class="local_database" value="{}">

  {{-- este es el input que realmente se envia a backend --}}
  <input type="hidden" name="{{ $name }}" id="{{ $name }}" value="[]">

  <div class="d-flex flex-row">
    <div>
      <label class="mb-0 label_multiinput">
        {{ $label }}
      </label>
    </div>
    <div class="ml-auto align-self-center">
      <button class="btn btn-success btn-xs" type="button" onclick="multiinput_agregar_elemento('{{ $name }}','')">
        <i class="fas fa-plus"></i>
      </button>
    </div>
  </div>

  <div class="d-flex flex-column multiinput_contenedor_inputs">

    <div class="multiinput_mensaje_vacio">
      No ha ingresado {{ $label }}
    </div>
  </div>
</div>
