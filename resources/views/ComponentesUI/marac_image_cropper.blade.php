@if ($seccion == 'html')
  @php
    // Dimensiones de salida del recorte (en píxeles)
    $output_width = isset($output_width) ? (int) $output_width : 800;
    $output_height = isset($output_height) ? (int) $output_height : 600;

    // Relación de aspecto: null = libre, número = fija (ej. 16/9, 1, 4/3)
    // Se pasa como string desde el include y se evalúa aquí de forma segura.
    // Ejemplos válidos: '16/9', '1', '4/3', 'free'
    $aspect_raw = isset($aspect_ratio) ? trim($aspect_ratio) : 'free';
    $aspect_js = $aspect_raw === 'free' ? 'NaN' : $aspect_raw; // Cropper acepta NaN para libre

    if (!isset($label)) {
        $label = 'Seleccionar imagen';
    }
    if (!isset($placeholder)) {
        $placeholder = 'Haz clic para elegir una imagen';
    }
    if (!isset($on_crop_function_name)) {
        $on_crop_function_name = '';
    }
    if (!isset($extra)) {
        $extra = '';
    }
  @endphp



  <div class="marac_image_cropper {{ $name }}" data-name="{{ $name }}" data-output-width="{{ $output_width }}"
    data-output-height="{{ $output_height }}" data-aspect-ratio="{{ $aspect_js }}" data-on-crop-function-name="{{ $on_crop_function_name }}"
    data-extra="{{ $extra }}">

    {{-- Zona de selección --}}
    <div class="mic_dropzone" onclick="marac_ic_open_picker('{{ $name }}')"
         ondragover="marac_ic_on_dragover(event, this)" 
         ondragleave="marac_ic_on_dragleave(event, this)"
         ondrop="marac_ic_on_drop(event, '{{ $name }}', this)">
      <svg class="mic_icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
        stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="3" width="18" height="18" rx="2" />
        <circle cx="8.5" cy="8.5" r="1.5" />
        <polyline points="21 15 16 10 5 21" />
      </svg>
      <span class="mic_placeholder">{{ $placeholder }}</span>
      <span class="mic_filename"></span>
    </div>

    {{-- Input file oculto --}}
    <input type="file" id="{{ $name }}_file_picker" accept="image/*" style="display:none"
      onchange="marac_ic_on_file_selected(this)">

    {{-- Input file que se enviará con el formulario (blob) --}}
    <input type="file" id="{{ $name }}" name="{{ $name }}" style="display:none" data-name="{{ $name }}"
      tabindex="-1">

    {{-- Modal de recorte --}}
    <div class="mic_modal_overlay" id="{{ $name }}_modal" style="display:none">
      <div class="mic_modal_box">
        <div class="mic_modal_header">
          <span class="mic_modal_title">{{ $label }}</span>
          <span class="mic_info">{{ $output_width }} × {{ $output_height }} px</span>
        </div>
        <div class="mic_cropper_wrap">
          <img id="{{ $name }}_preview_img" src="" alt="preview" style="max-width:100%">
        </div>
        <div class="mic_modal_actions">
          <button type="button" class="mic_btn mic_btn_cancel" onclick="marac_ic_close_modal('{{ $name }}')">Cancelar</button>
          <button type="button" class="mic_btn mic_btn_confirm" onclick="marac_ic_confirm_crop('{{ $name }}')">Recortar y
            confirmar</button>
        </div>
      </div>
    </div>

    {{-- Vista previa del resultado --}}
    <div class="mic_result_wrap" style="display:none">
      <img class="mic_result_img" src="" alt="resultado">
      <button type="button" class="mic_btn_remove" onclick="marac_ic_reset('{{ $name }}')">✕</button>
    </div>

  </div>
@endif


@if ($seccion == 'js')
  <script src="/plugins/croppr/cropper.min.js" defer></script>

  <script>
    // Mapa de instancias Cropper activas por name
    window._marac_croppers = window._marac_croppers || {};

    function marac_ic_get_root(name) {
      return document.querySelector('.marac_image_cropper.' + name);
    }

    /* Abre el selector de archivo nativo */
    function marac_ic_open_picker(name) {
      document.getElementById(name + '_file_picker').click();
    }

    /* Al seleccionar un archivo abre el modal con Cropper */
    function marac_ic_on_file_selected(input) {
      if (!input.files || !input.files[0]) return;

      const file = input.files[0];
      const root = input.closest('.marac_image_cropper');
      const name = root.getAttribute('data-name');
      const aspectRaw = root.getAttribute('data-aspect-ratio');
      // NaN = libre, número = fijo
      const aspectRatio = isNaN(parseFloat(aspectRaw)) ? NaN : eval(aspectRaw);

      // Mostrar nombre del archivo en la dropzone
      root.querySelector('.mic_filename').textContent = file.name;

      const reader = new FileReader();
      reader.onload = function(e) {
        const previewImg = document.getElementById(name + '_preview_img');
        previewImg.src = e.target.result;

        // Abrir modal
        document.getElementById(name + '_modal').style.display = 'flex';

        // Destruir instancia previa si existe
        if (window._marac_croppers[name]) {
          window._marac_croppers[name].destroy();
        }

        // Inicializar Cropper
        window._marac_croppers[name] = new Cropper(previewImg, {
          aspectRatio: aspectRatio,
          viewMode: 1,
          autoCropArea: 1,
          movable: true,
          zoomable: true,
          scalable: false,
          rotatable: false,
        });
      };
      reader.readAsDataURL(file);

      // Reset del picker para permitir volver a elegir el mismo archivo
      input.value = '';
    }

    /* Cierra el modal y destruye Cropper sin confirmar */
    function marac_ic_close_modal(name) {
      document.getElementById(name + '_modal').style.display = 'none';
      if (window._marac_croppers[name]) {
        window._marac_croppers[name].destroy();
        delete window._marac_croppers[name];
      }
    }

    /* Eventos Drag & Drop */
    function marac_ic_on_dragover(e, element) {
      e.preventDefault();
      element.classList.add('dragover');
    }

    function marac_ic_on_dragleave(e, element) {
      e.preventDefault();
      element.classList.remove('dragover');
    }

    function marac_ic_on_drop(e, name, element) {
      e.preventDefault();
      element.classList.remove('dragover');
      if (e.dataTransfer.files && e.dataTransfer.files[0]) {
        const fileInput = document.getElementById(name + '_file_picker');
        fileInput.files = e.dataTransfer.files;
        marac_ic_on_file_selected(fileInput);
      }
    }

    /* Recorta la imagen y la convierte en Blob para el input file */
    function marac_ic_confirm_crop(name) {
      const cropper = window._marac_croppers[name];
      if (!cropper) return;

      const root = marac_ic_get_root(name);
      const outW = parseInt(root.getAttribute('data-output-width'));
      const outH = parseInt(root.getAttribute('data-output-height'));
      const extra = root.getAttribute('data-extra');
      const onCropFn = root.getAttribute('data-on-crop-function-name');

      const canvas = cropper.getCroppedCanvas({
        width: outW,
        height: outH
      });

      canvas.toBlob(function(blob) {
        // Crear un File a partir del Blob
        const croppedFile = new File([blob], 'cropped_' + name + '.jpg', {
          type: 'image/jpeg'
        });

        // Asignar al input[type=file] mediante DataTransfer
        const dt = new DataTransfer();
        dt.items.add(croppedFile);
        const fileInput = document.getElementById(name);
        fileInput.files = dt.files;

        // Mostrar thumbnail de resultado
        const resultWrap = root.querySelector('.mic_result_wrap');
        resultWrap.querySelector('.mic_result_img').src = canvas.toDataURL('image/jpeg');
        resultWrap.style.display = 'block';

        // Ocultar dropzone
        root.querySelector('.mic_dropzone').style.display = 'none';

        // Cerrar modal
        marac_ic_close_modal(name);

        // Callback externo opcional
        if (onCropFn && typeof window[onCropFn] === 'function') {
          window[onCropFn](name, croppedFile, extra);
        }
      }, 'image/jpeg', 0.92);
    }

    /* Resetea el componente a su estado inicial */
    function marac_ic_reset(name) {
      const root = marac_ic_get_root(name);

      // Limpiar input file
      const fileInput = document.getElementById(name);
      const dt = new DataTransfer();
      fileInput.files = dt.files;

      // Ocultar resultado y mostrar dropzone
      root.querySelector('.mic_result_wrap').style.display = 'none';
      root.querySelector('.mic_dropzone').style.display = 'flex';
      root.querySelector('.mic_filename').textContent = '';
    }

    /* API pública: obtener el File actual (o null) */
    function marac_ic_get_file(name) {
      const input = document.getElementById(name);
      return input.files && input.files[0] ? input.files[0] : null;
    }
  </script>
@endif


@if ($seccion == 'css')
  <link rel="stylesheet" href="/plugins/croppr/cropper.min.css">
  <style>
    /* ── Contenedor principal ── */
    .marac_image_cropper {
      display: inline-flex;
      flex-direction: column;
      gap: .5rem;
      width: 100%;

      font-family: inherit;
    }

    /* ── Dropzone ── */
    .marac_image_cropper .mic_dropzone {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: .4rem;
      padding: 1.5rem 1rem;
      border: 2px dashed #cbd5e1;
      border-radius: .75rem;
      cursor: pointer;
      background-color: #f8fafc;
      transition: border-color 200ms, background-color 200ms;
      min-height: 130px;
    }

    .marac_image_cropper .mic_dropzone:hover,
    .marac_image_cropper .mic_dropzone.dragover {
      border-color: #007bff;
      background-color: #eff6ff;
    }

    .marac_image_cropper .mic_icon {
      width: 2.5rem;
      height: 2.5rem;
      color: #94a3b8;
    }

    .marac_image_cropper .mic_placeholder {
      font-size: .875rem;
      color: #64748b;
    }

    .marac_image_cropper .mic_filename {
      font-size: .75rem;
      color: #007bff;
      word-break: break-all;
      text-align: center;
    }

    /* ── Modal overlay ── */
    .marac_image_cropper .mic_modal_overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, .65);
      z-index: 9999;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }

    .marac_image_cropper .mic_modal_box {
      background: #fff;
      border-radius: 1rem;
      width: 100%;
      max-width: 760px;
      max-height: 90vh;
      display: flex;
      flex-direction: column;
      overflow: hidden;
      box-shadow: 0 25px 50px rgba(0, 0, 0, .35);
    }

    /* ── Modal header ── */
    .marac_image_cropper .mic_modal_header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: .875rem 1.25rem;
      border-bottom: 1px solid #e2e8f0;
    }

    .marac_image_cropper .mic_modal_title {
      font-size: 1rem;
      font-weight: 600;
      color: #1e293b;
    }

    .marac_image_cropper .mic_info {
      font-size: .75rem;
      color: #94a3b8;
      background: #f1f5f9;
      padding: .2rem .6rem;
      border-radius: 999px;
    }

    /* ── Área de Cropper ── */
    .marac_image_cropper .mic_cropper_wrap {
      flex: 1;
      overflow: hidden;
      background: #1e293b;
      max-height: 60vh;
    }

    .marac_image_cropper .mic_cropper_wrap img {
      display: block;
      max-width: 100%;
    }

    /* ── Botones del modal ── */
    .marac_image_cropper .mic_modal_actions {
      display: flex;
      justify-content: flex-end;
      gap: .75rem;
      padding: .875rem 1.25rem;
      border-top: 1px solid #e2e8f0;
    }

    .marac_image_cropper .mic_btn {
      padding: .5rem 1.25rem;
      border-radius: .5rem;
      font-size: .875rem;
      font-weight: 500;
      border: none;
      cursor: pointer;
      transition: opacity 150ms;
    }

    .marac_image_cropper .mic_btn:hover {
      opacity: .85;
    }

    .marac_image_cropper .mic_btn_cancel {
      background: #e2e8f0;
      color: #475569;
    }

    .marac_image_cropper .mic_btn_confirm {
      background: #007bff;
      color: #fff;
    }

    /* ── Vista previa resultado ── */
    .marac_image_cropper .mic_result_wrap {
      position: relative;
      display: inline-block;
      border-radius: .75rem;
      overflow: hidden;
      border: 2px solid #e2e8f0;
    }

    .marac_image_cropper .mic_result_img {
      display: block;
      width: 100%;
      height: auto;
    }

    .marac_image_cropper .mic_btn_remove {
      position: absolute;
      top: .4rem;
      right: .4rem;
      width: 1.75rem;
      height: 1.75rem;
      border-radius: 9999px;
      background: rgba(0, 0, 0, .55);
      color: #fff;
      border: none;
      cursor: pointer;
      font-size: .875rem;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 150ms;
    }

    .marac_image_cropper .mic_btn_remove:hover {
      background: rgba(220, 38, 38, .85);
    }
  </style>
@endif
