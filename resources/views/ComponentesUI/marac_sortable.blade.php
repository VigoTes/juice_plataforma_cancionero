@if ($seccion == 'html')
  @php
    usort($items, fn($a, $b) => $a['orden'] <=> $b['orden']);

    foreach ($items as $i => &$item) {
        $item['orden'] = $i + 1;
    }
    unset($item);

    $initial_json = json_encode(array_map(fn($it) => ['id' => $it['id'], 'orden' => $it['orden']], $items));

    if (!isset($on_change_function_name)) {
        $on_change_function_name = '';
    }
    if (!isset($extra)) {
        $extra = '';
    }
  @endphp

  <div class="marac_sortable {{ $name }}" data-name="{{ $name }}" data-on-change-function-name="{{ $on_change_function_name }}"
    data-extra="{{ $extra }}">

    <ul class="ms_list" id="{{ $name }}_list">
      @foreach ($items as $item)
        <li class="ms_item" draggable="true" data-id="{{ $item['id'] }}" data-orden="{{ $item['orden'] }}"
          ondragstart="marac_sortable_dragstart(this, event)" ondragend="marac_sortable_dragend(this, event)"
          ondragover="marac_sortable_dragover(this, event, '{{ $name }}')"
          ondrop="marac_sortable_drop(this, event, '{{ $name }}')">
          <span class="ms_handle">⠿</span>
          <span class="ms_label">{{ $item['label'] }}</span>
          <span class="ms_badge">{{ $item['orden'] }}</span>
        </li>
      @endforeach
    </ul>

    <input type="hidden" id="{{ $name }}" name="{{ $name }}" value="{{ $initial_json }}"
      data-name="{{ $name }}" data-extra="{{ $extra }}">

  </div>
@endif


@if ($seccion == 'js')
  <script>
    // Referencia al elemento que se está arrastrando
    window._marac_sortable_drag_src = null;

    function marac_sortable_dragstart(el, e) {
      window._marac_sortable_drag_src = el;
      el.classList.add('ms_dragging');
      e.dataTransfer.effectAllowed = 'move';
      e.dataTransfer.setData('text/plain', el.getAttribute('data-id'));
    }

    function marac_sortable_dragend(el, e) {
      el.classList.remove('ms_dragging');
      // Limpiar resaltado de todos los items de todas las listas
      document.querySelectorAll('.ms_item').forEach(i => i.classList.remove('ms_over'));
    }

    function marac_sortable_dragover(el, e, name) {
      e.preventDefault();
      e.dataTransfer.dropEffect = 'move';

      const src = window._marac_sortable_drag_src;
      if (!src || src === el) return;

      // Resaltar solo el target actual
      document.querySelectorAll('#' + name + '_list .ms_item')
        .forEach(i => i.classList.remove('ms_over'));
      el.classList.add('ms_over');

      // Reordenar en el DOM en tiempo real
      const list = document.getElementById(name + '_list');
      const items = [...list.querySelectorAll('.ms_item')];
      const srcIdx = items.indexOf(src);
      const tgtIdx = items.indexOf(el);

      if (srcIdx < tgtIdx) {
        list.insertBefore(src, el.nextSibling);
      } else {
        list.insertBefore(src, el);
      }
    }

    function marac_sortable_drop(el, e, name) {
      e.preventDefault();
      document.querySelectorAll('#' + name + '_list .ms_item')
        .forEach(i => i.classList.remove('ms_over'));
      marac_sortable_sync(name);
    }

    /* Recalcula órdenes, actualiza badges e input oculto */
    function marac_sortable_sync(name) {
      const root = document.querySelector('.marac_sortable.' + name);
      const list = document.getElementById(name + '_list');
      const input = document.getElementById(name);
      const extra = input.getAttribute('data-extra');
      const onChangeFn = root.getAttribute('data-on-change-function-name');

      const json = [...list.querySelectorAll('.ms_item')].map((el, i) => {
        const orden = i + 1;
        el.setAttribute('data-orden', orden);
        el.querySelector('.ms_badge').textContent = orden;
        return {
          id: el.getAttribute('data-id'),
          orden,
          label: el.querySelector('.ms_label').textContent.trim()
        };
      });

      input.value = JSON.stringify(json);

      if (onChangeFn && typeof window[onChangeFn] === 'function') {
        window[onChangeFn](name, json, extra);
      }
    }

    /* API pública: obtener el JSON actual como array JS */
    function marac_sortable_get_value(name) {
      return JSON.parse(document.getElementById(name).value);
    }

    /* API pública: reordenar programáticamente pasando un array [{id, orden}] */
    function marac_sortable_set_value(name, new_order_array) {
      const list = document.getElementById(name + '_list');
      const items = [...list.querySelectorAll('.ms_item')];

      new_order_array
        .slice()
        .sort((a, b) => a.orden - b.orden)
        .forEach(entry => {
          const el = items.find(i => i.getAttribute('data-id') == entry.id);
          if (el) list.appendChild(el);
        });

      marac_sortable_sync(name);
    }
  </script>
@endif


@if ($seccion == 'css')
  <style>
    .marac_sortable {
      width: 100%;
      font-family: inherit;
    }

    .marac_sortable .ms_list {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      gap: .375rem;
    }

    .marac_sortable .ms_item {
      display: flex;
      align-items: center;
      gap: .75rem;
      padding: .625rem .875rem;
      background: #fff;
      border: 1px solid #e2e8f0;
      border-radius: .5rem;
      cursor: grab;
      user-select: none;
      transition: box-shadow 150ms, border-color 150ms, opacity 150ms;
    }

    .marac_sortable .ms_item:hover {
      border-color: #007bff;
      box-shadow: 0 1px 6px rgba(0, 123, 255, .15);
    }

    .marac_sortable .ms_item.ms_dragging {
      opacity: .4;
      cursor: grabbing;
    }

    .marac_sortable .ms_item.ms_over {
      border-color: #007bff;
      box-shadow: 0 0 0 2px rgba(0, 123, 255, .35);
      background: #eff6ff;
    }

    .marac_sortable .ms_handle {
      font-size: 1.1rem;
      color: #94a3b8;
      line-height: 1;
      flex-shrink: 0;
    }

    .marac_sortable .ms_label {
      flex: 1;
      font-size: .9rem;
      color: #1e293b;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .marac_sortable .ms_badge {
      flex-shrink: 0;
      min-width: 1.5rem;
      text-align: center;
      font-size: .75rem;
      font-weight: 600;
      color: #fff;
      background: #007bff;
      border-radius: 999px;
      padding: .1rem .45rem;
      transition: background 150ms;
    }
  </style>
@endif
