@if ($seccion == 'html')
  @php
    if (!isset($accept)) {
        $accept = ['*/*'];
    }
    if (!isset($max_size_mb)) {
        $max_size_mb = 10;
    }
    if (!isset($label)) {
        $label = 'Arrastra tu archivo aquí o haz clic para seleccionar';
    }
    if (!isset($on_done_function_name)) {
        $on_done_function_name = '';
    }
    if (!isset($on_error_function_name)) {
        $on_error_function_name = '';
    }
    if (!isset($extra)) {
        $extra = '';
    }
  @endphp

  <div class="marac_dropzone" id="marac_dropzone_{{ $name }}" data-name="{{ $name }}">

    <div class="mdz_area" id="mdz_area_{{ $name }}" ondragover="marac_dropzone_on_dragover(event, '{{ $name }}')"
      ondragleave="marac_dropzone_on_dragleave(event, '{{ $name }}')" ondrop="marac_dropzone_on_drop(event, '{{ $name }}')"
      onclick="document.getElementById('mdz_input_{{ $name }}').click()">

      <div class="mdz_icon">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
          stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
          <polyline points="17 8 12 3 7 8" />
          <line x1="12" y1="3" x2="12" y2="15" />
        </svg>
      </div>
      <p class="mdz_label">{{ $label }}</p>
      <p class="mdz_hint">Tamaño máximo: {{ $max_size_mb }} MB</p>
    </div>

    <input type="file" id="mdz_input_{{ $name }}" class="mdz_hidden_input" accept="{{ implode(',', $accept) }}" multiple
      onchange="marac_dropzone_on_input_change(this, '{{ $name }}')" data-url="{{ $upload_url }}"
      data-token="{{ csrf_token() }}" data-codigo-origen="{{ $codigo_origen }}" data-max-size="{{ $max_size_mb }}"
      data-on-done="{{ $on_done_function_name }}" data-on-error="{{ $on_error_function_name }}" data-extra="{{ $extra }}">

    <div class="mdz_files_list" id="mdz_files_list_{{ $name }}"></div>

  </div>
@endif


@if ($seccion == 'js')
  <script>
    function marac_dropzone_get_input(name) {
      return document.getElementById('mdz_input_' + name);
    }

    function marac_dropzone_get_area(name) {
      return document.getElementById('mdz_area_' + name);
    }

    function marac_dropzone_get_list(name) {
      return document.getElementById('mdz_files_list_' + name);
    }

    function marac_dropzone_format_size(bytes) {
      if (bytes < 1024) return bytes + ' B';
      if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
      return (bytes / 1048576).toFixed(1) + ' MB';
    }

    /* ─── drag events ─────────────────────────────────────── */
    function marac_dropzone_on_dragover(e, name) {
      e.preventDefault();
      marac_dropzone_get_area(name).classList.add('mdz_dragover');
    }

    function marac_dropzone_on_dragleave(e, name) {
      marac_dropzone_get_area(name).classList.remove('mdz_dragover');
    }

    function marac_dropzone_on_drop(e, name) {
      e.preventDefault();
      marac_dropzone_get_area(name).classList.remove('mdz_dragover');
      marac_dropzone_process_files(e.dataTransfer.files, name);
    }

    function marac_dropzone_on_input_change(input, name) {
      marac_dropzone_process_files(input.files, name);
      input.value = '';
    }

    /* ─── core ────────────────────────────────────────────── */
    function marac_dropzone_process_files(files, name) {
      const input = marac_dropzone_get_input(name);
      const maxBytes = parseFloat(input.getAttribute('data-max-size')) * 1024 * 1024;

      Array.from(files).forEach(file => {
        if (file.size > maxBytes) {
          mostrarNotificacion('error', 'El archivo "' + file.name + '" supera el tamaño máximo permitido.');
          return;
        }
        marac_dropzone_upload(file, name);
      });
    }

    function marac_dropzone_upload(file, name) {
      const input = marac_dropzone_get_input(name);
      const url = input.getAttribute('data-url');
      const token = input.getAttribute('data-token');
      const codigoOrigen = input.getAttribute('data-codigo-origen');
      const onDone = input.getAttribute('data-on-done');
      const onError = input.getAttribute('data-on-error');
      const extra = input.getAttribute('data-extra');

      /* ── renderizar item de progreso desde template ── */
      const itemId = 'mdz_item_' + name + '_' + Date.now();
      const tpl = document.getElementById('mdz_tpl_item');
      const html = hidrateHtmlString(tpl.innerHTML, {
        itemId: itemId,
        fileName: file.name,
        fileSize: marac_dropzone_format_size(file.size),
      });
      $(marac_dropzone_get_list(name)).append(html);

      /* ── FormData ── */
      const form = new FormData();
      form.append('archivo_cargado', file);
      form.append('codigo_origen', codigoOrigen);
      form.append('_token', token);

      /* ── jQuery Ajax ── */
      $.ajax({
        url: url,
        type: 'POST',
        data: form,
        processData: false,
        contentType: false,

        xhr: function() {
          const xhr = new XMLHttpRequest();
          xhr.upload.addEventListener('progress', function(e) {
            if (!e.lengthComputable) return;
            const pct = Math.round((e.loaded / e.total) * 100);
            $('#' + itemId + '_bar').css('width', pct + '%');
          });
          return xhr;
        },

        success: function(str_response) {
          $('#' + itemId).remove();
          const response = JSON.parse(str_response);


          const ok = response.ok === '1';
          const mensaje = response.mensaje || (ok ? 'Archivo cargado exitosamente.' : 'Ocurrió un error al cargar el archivo.');
          mostrarNotificacion(ok ? 'success' : 'error', mensaje);

          if (ok && onDone && window[onDone]) window[onDone](name, response, extra);
          if (!ok && onError && window[onError]) window[onError](name, response, extra);
        },

        error: function() {
          $('#' + itemId).remove();
          mostrarNotificacion('error', 'Error de conexión, no se pudo subir el archivo.');
          if (onError && window[onError]) window[onError](name, null, extra);
        }
      });
    }

    /* ─── API pública ─────────────────────────────────────── */
    function marac_dropzone_clear(name) {
      $(marac_dropzone_get_list(name)).empty();
    }
  </script>
@endif


@if ($seccion == 'css')
  <style>
    .marac_dropzone {
      width: 100%;
      font-family: inherit;
    }

    .marac_dropzone .mdz_area {
      border: 2px dashed #cbd5e1;
      border-radius: 12px;
      padding: 2rem 1.5rem;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: .5rem;
      cursor: pointer;
      background: #f8fafc;
      transition: border-color 180ms ease, background 180ms ease;
      user-select: none;
    }

    .marac_dropzone .mdz_area:hover,
    .marac_dropzone .mdz_area.mdz_dragover {
      border-color: #007bff;
      background: #eff6ff;
    }

    .marac_dropzone .mdz_icon svg {
      width: 2.5rem;
      height: 2.5rem;
      color: #94a3b8;
      transition: color 180ms ease;
    }

    .marac_dropzone .mdz_area:hover .mdz_icon svg,
    .marac_dropzone .mdz_area.mdz_dragover .mdz_icon svg {
      color: #007bff;
    }

    .marac_dropzone .mdz_label {
      margin: 0;
      font-size: .95rem;
      font-weight: 500;
      color: #374151;
      text-align: center;
    }

    .marac_dropzone .mdz_hint {
      margin: 0;
      font-size: .78rem;
      color: #9ca3af;
    }

    .marac_dropzone .mdz_hidden_input {
      display: none;
    }

    .marac_dropzone .mdz_files_list {
      margin-top: .75rem;
      display: flex;
      flex-direction: column;
      gap: .5rem;
    }

    .marac_dropzone .mdz_file_item {
      background: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      padding: .6rem .85rem;
    }

    .marac_dropzone .mdz_file_info {
      display: flex;
      justify-content: space-between;
      margin-bottom: .35rem;
    }

    .marac_dropzone .mdz_file_name {
      font-size: .85rem;
      font-weight: 500;
      color: #1f2937;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 75%;
    }

    .marac_dropzone .mdz_file_size {
      font-size: .78rem;
      color: #6b7280;
    }

    .marac_dropzone .mdz_progress_wrap {
      height: 6px;
      background: #e5e7eb;
      border-radius: 999px;
      overflow: hidden;
    }

    .marac_dropzone .mdz_progress_bar {
      height: 100%;
      width: 0%;
      background: #007bff;
      border-radius: 999px;
      transition: width 120ms linear;
    }

    .marac_dropzone .mdz_status {
      margin-top: .3rem;
      font-size: .75rem;
      color: #6b7280;
    }
  </style>
@endif

@if ($seccion == 'templates')
  {{-- Template para el item de progreso --}}
  <template id="mdz_tpl_item">
    <div class="mdz_file_item" id="[itemId]">
      <div class="mdz_file_info">
        <span class="mdz_file_name">[fileName]</span>
        <span class="mdz_file_size">[fileSize]</span>
      </div>
      <div class="mdz_progress_wrap">
        <div class="mdz_progress_bar" id="[itemId]_bar"></div>
      </div>
      <div class="mdz_status" id="[itemId]_status">Subiendo…</div>
    </div>
  </template>
@endif
