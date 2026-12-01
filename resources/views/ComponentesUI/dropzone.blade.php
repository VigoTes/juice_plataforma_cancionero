@if ($seccion == 'html')
  <div id="{{ $name }}" class="dropzone" data-codigo-origen="{{ $codigo_origen }}" data-max-size="{{ $max_size }}"
    data-on-success-function="{{ $on_success_function }}" data-hide-after-success="{{ $delete_after_success }}">

  </div>
@endif


@if ($seccion == 'js')
  <script>
    function getPadreDropzone(name) {
      return document.getElementById(name);
    }

    function inicializar_dropzone(name) {
      const padre = getPadreDropzone(name);
      const max_filesize = padre.getAttribute("data-max-size");
      const codigo_origen = padre.getAttribute("data-codigo-origen");
      const on_success_function = padre.getAttribute("data-on-success-function");
      const hide_after_success = padre.getAttribute("data-hide-after-success") == 1;

      let myDropzone = new Dropzone("#" + name, {
        paramName: "archivo_cargado",
        maxFilesize: max_filesize,
        url: "{{ route('archivo_general.cargar_unico') }}",
        dictDefaultMessage: "Arrastra tus archivos aquí o haz click para buscarlos"
      });

      myDropzone.on("sending", function(file, xhr, formData) {
        formData.append("_token", "{{ csrf_token() }}");
        formData.append("codigo_origen", codigo_origen);
      });

      myDropzone.on("success", async function(file, response_str) {

        const response = JSON.parse(response_str);
        console.log("Subida exitosa:", response);
        mostrarNotificacionSegunRespuesta(response);
        if (response.ok == "1") {
          console.log("Subida exitosa:", response);
          if (on_success_function) {
            await window[on_success_function](response);
          }

          if (hide_after_success) {
            myDropzone.removeFile(file);
          }

        } else {
          myDropzone.removeFile(file);
        }

      });

      return myDropzone;

    }
  </script>
@endif

@if ($seccion == 'css')
  <style>
    /* Área principal mínima */
    .dropzone {
      min-height: 60px;
      padding: 4px;
      border: 1px dashed #777;
      border-radius: 4px;
      font-size: 12px;
      line-height: 1.2;
    }

    /* Cada preview mucho más chico */
    .dropzone .dz-preview {
      margin: 2px;
      min-height: 50px;
    }

    /* Imagen previa reducida */
    .dropzone .dz-image {

      border-radius: 3px;
    }

    /* Texto reducido */
    .dropzone .dz-details {
      font-size: 10px;
      padding: 1px;
    }

    .dropzone .dz-progress {
      height: 4px;
    }

    .dropzone.dz-drag-hover {
      border-style: solid;
      border-color: #0053d8;
      outline: 1px solid #0047ad4d;
    }
  </style>
@endif
