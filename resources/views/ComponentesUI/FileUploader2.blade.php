@php

  $file_id = $file_input_name . '_' . $r;

  $contenido_label_defecto = "$showedText <i class='fas fa-upload'></i>";
  if ($isMultiple) {
      $multiple_text = 'multiple';
      $corchetes = '[]';
  } else {
      $multiple_text = '';
      $corchetes = '';
  }

@endphp

<div>

  {{-- El input real que es un FILE y contiene las referencias a los archivos, OCULTO --}}
  <input type="file" {{ $multiple_text }} class="file_uploader2 d-none" name="{{ $file_input_name }}{{ $corchetes }}"
    id="{{ $file_id }}" dusk="file_input" onchange="onFileInput_{{ $r }}()">

  {{-- Esto es lo que se muestra, es un label que contiene los nombres de los archivos a enviar  --}}
  <label class="label mb-0" for="{{ $file_id }}">
    <div id="div_mostrable{{ $r }}" class="fileuploader_div_mostrable cursor-pointer px-2 py-1">
      @php
        echo $contenido_label_defecto;
      @endphp

    </div>
  </label>
</div>



<script>
  function onFileInput_{{ $r }}() {

    const FileInput = document.getElementById('{{ $file_id }}');
    const DivMostrable = document.getElementById("div_mostrable{{ $r }}");
    const ContenidoOriginal = "@php echo $contenido_label_defecto @endphp";


    let msjError = validarArchivos_{{ $r }}();

    if (msjError != "") {
      alerta(msjError);
      FileInput.value = null;
      DivMostrable.innerHTML = ContenidoOriginal
      return;
    }

    let vectorNombresArchivos = [];

    let cantidadArchivos = FileInput.files.length;

    console.log('----- Cant archivos seleccionados:' + cantidadArchivos);
    for (let index = 0; index < cantidadArchivos; index++) {
      nombreAr = FileInput.files[index].name;
      console.log('Archivo ' + index + ': ' + nombreAr);

      vectorNombresArchivos.push(nombreAr);
    }


    DivMostrable.innerHTML = vectorNombresArchivos.join(',');

    @if ($handleChangeFunction)
      {{ $handleChangeFunction }}(resetearFileInput_{{ $r }}, FileInput);
    @endif

  }

  function resetearFileInput_{{ $r }}() {
    const FileInput = document.getElementById('{{ $file_id }}');
    const DivMostrable = document.getElementById("div_mostrable{{ $r }}");
    const ContenidoOriginal = "@php echo $contenido_label_defecto @endphp";
    FileInput.value = null;
    DivMostrable.innerHTML = ContenidoOriginal
  }

  function validarArchivos_{{ $r }}() {

    const ValidFileTypes = @json($file_types);

    const FileInput = document.getElementById('{{ $file_id }}');
    const DivMostrable = document.getElementById("div_mostrable{{ $r }}");
    const ContenidoOriginal = "@php echo $contenido_label_defecto @endphp";


    cantidadArchivos = FileInput.files.length;

    msj = "";
    for (let index = 0; index < cantidadArchivos; index++) {
      var imgsize = FileInput.files[index].size;
      nombre = FileInput.files[index].name;

      if (imgsize > {{ $maxSize }} * 1000 * 1000) {
        msj = ('El archivo ' + nombre +
          ' supera los  {{ $maxSize }}Mb, porfavor ingrese uno más liviano o comprima.');
      }

      //validamos terminacion
      if (ValidFileTypes) {
        var nombre_mayus = nombre.toUpperCase();
        var cumple_alguna = false;
        for (let index = 0; index < ValidFileTypes.length; index++) {
          const terminacion = ValidFileTypes[index];
          if (nombre_mayus.includes(terminacion)) {
            cumple_alguna = true;
          }
        }

        if (!cumple_alguna) {
          msj = "El archivo debe ser formato " + ValidFileTypes.toString();
        }

      }

    }

    if (cantidadArchivos == 0) {
      msj = "No se ha seleccionado ningún archivo.";
      FileInput.value = null;
      DivMostrable.innerHTML = ContenidoOriginal;
    }





    return msj;

  }
</script>
<style>
  .fileuploader_div_mostrable {
    outline: 1px solid #dddddd;
    border-radius: 3px;
  }

  .fileuploader_div_mostrable:hover {
    background-color: rgb(221, 221, 221);
  }


  input.file_uploader2.form-control-undefined+label {

    box-shadow: 0 0 5px 3px rgba(220, 53, 69, 0.6);
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;

  }

  .form-control-undefined {}
</style>
