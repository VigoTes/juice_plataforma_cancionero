@php
  /*
  el name debe coincidir con el name cuando se llama a new AsyncFile
  Esta vista se debe llamar por cada file que se quiera cargar, siempre con un name distinto en la pagina

  para obtenerlo del controller usar request->get(name)
  */
@endphp

<div id="div_{{ $name }}" class="form-control" data-archivo-existente="{{ $archivo_existente }}">
  <label class="async_file_label" for="fileasync_id_{{ $name }}">

    {{-- span con mensajes que verá el usuario --}}
    <span class="mensaje_mostrado"></span>

    {{-- spinner de carga --}}
    <span class="hidden spinner spinner-border spinner-border-sm"></span>





    {{-- boton para limpiar el archivo --}}
    <button class="boton_limpiar hidden" type="button" title="Eliminar archivo">
      <i class="fas fa-trash"></i>
    </button>


    {{-- boton para descargar el archivo --}}
    <button class="boton_descargar_async hidden" type="button" title="Descargar archivo">
      <i class="fas fa-download"></i>
    </button>

    {{-- boton para previsualizar el archivo --}}
    <button class="boton_preview hidden" type="button" title="Ver archivo">
      <i class="fas fa-eye"></i>
    </button>
  </label>


  <div class="hidden">

    {{-- input File que contiene el archivo --}}
    <input type="file" id="fileasync_id_{{ $name }}" class="">

    {{-- input number que contiene el codArchivoGeneral una vez que se selecciona --}}
    <input type="number" name="{{ $name }}" class="" data-secret-code="{{ $archivo_existente ? $archivo_existente->secret_code : '' }}">

  </div>

</div>
