@if ($seccion == 'html')
  @php
    $src = isset($src) ? $src : '';
    $max_zoom = isset($max_zoom) ? (float) $max_zoom : 4;
    $max_height = isset($max_height) ? $max_height : '70vh';
    $zoom_step = isset($zoom_step) ? (float) $zoom_step : 0.5;
    $alt = isset($alt) ? $alt : '';
    if (!isset($name)) {
        $name = 'miz_' . uniqid();
    }
  @endphp

  {{--
    Estado almacenado como data-attributes en el elemento raíz:
      data-zoom      → nivel de zoom actual
      data-pan-x     → desplazamiento X actual
      data-pan-y     → desplazamiento Y actual
      data-dragging  → "1" si está arrastrando, "0" si no
      data-last-x    → última posición X del puntero
      data-last-y    → última posición Y del puntero
      data-max-zoom  → zoom máximo permitido
      data-zoom-step → paso de zoom
  --}}
  <div class="marac_image_zoom {{ $name }}" data-name="{{ $name }}" data-max-zoom="{{ $max_zoom }}"
    data-zoom-step="{{ $zoom_step }}" data-zoom="1" data-pan-x="0" data-pan-y="0" data-dragging="0" data-last-x="0" data-last-y="0"
    style="max-height: {{ $max_height }}">

    <div class="miz_viewport" id="{{ $name }}_viewport">
      <img class="miz_img" id="{{ $name }}_img" src="{{ $src }}" alt="{{ $alt }}" draggable="false">
      <div class="miz_zoom_badge" id="{{ $name }}_badge">1×</div>
    </div>

    <div class="miz_controls">
      <div class="d-flex flex-row">
        <button type="button" class="miz_btn" onclick="marac_iz_zoom_by('{{ $name }}', -1)" title="Reducir zoom">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
            stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8" />
            <line x1="21" y1="21" x2="16.65" y2="16.65" />
            <line x1="8" y1="11" x2="14" y2="11" />
          </svg>
        </button>
        <span class="miz_zoom_label" id="{{ $name }}_label">1×</span>
        <button type="button" class="miz_btn" onclick="marac_iz_zoom_by('{{ $name }}', 1)" title="Aumentar zoom">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
            stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8" />
            <line x1="21" y1="21" x2="16.65" y2="16.65" />
            <line x1="11" y1="8" x2="11" y2="14" />
            <line x1="8" y1="11" x2="14" y2="11" />
          </svg>
        </button>
      </div>

      <div class="miz_hint">🔍 Usa la rueda del mouse para hacer zoom</div>

      <button type="button" class="miz_btn miz_btn_reset" onclick="marac_iz_reset('{{ $name }}')" title="Restablecer">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
          stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
          <path d="M3 3v5h5" />
        </svg>
      </button>
    </div>

  </div>
@endif


@if ($seccion == 'js')
  <script>
    /* ─────────────────────────────────────────────
         Helpers: leer / escribir estado desde el DOM
         ───────────────────────────────────────────── */
    function _miz_root(name) {
      return document.querySelector('.marac_image_zoom.' + name);
    }

    function _miz_get(name) {
      const el = _miz_root(name);
      return {
        zoom: parseFloat(el.dataset.zoom),
        panX: parseFloat(el.dataset.panX),
        panY: parseFloat(el.dataset.panY),
        dragging: el.dataset.dragging === '1',
        lastX: parseFloat(el.dataset.lastX),
        lastY: parseFloat(el.dataset.lastY),
        maxZoom: parseFloat(el.dataset.maxZoom),
        zoomStep: parseFloat(el.dataset.zoomStep),
      };
    }

    function _miz_set(name, patch) {
      const el = _miz_root(name);
      if (patch.zoom !== undefined) el.dataset.zoom = patch.zoom;
      if (patch.panX !== undefined) el.dataset.panX = patch.panX;
      if (patch.panY !== undefined) el.dataset.panY = patch.panY;
      if (patch.dragging !== undefined) el.dataset.dragging = patch.dragging ? '1' : '0';
      if (patch.lastX !== undefined) el.dataset.lastX = patch.lastX;
      if (patch.lastY !== undefined) el.dataset.lastY = patch.lastY;
    }

    /* ─────────────────────────────────────────────
       Aplicar transform + actualizar UI
       ───────────────────────────────────────────── */
    function _miz_apply(name) {
      const s = _miz_get(name);
      const img = document.getElementById(name + '_img');
      const viewport = document.getElementById(name + '_viewport');
      const badge = document.getElementById(name + '_badge');
      const lbl = document.getElementById(name + '_label');

      img.style.transform = `translate(${s.panX}px, ${s.panY}px) scale(${s.zoom})`;
      viewport.style.cursor = s.zoom > 1 ? 'grab' : 'zoom-in';

      const label = s.zoom % 1 === 0 ? s.zoom + '×' : s.zoom.toFixed(1) + '×';
      if (badge) badge.textContent = label;
      if (lbl) lbl.textContent = label;
    }

    /* ─────────────────────────────────────────────
       Clamp del paneo
       ───────────────────────────────────────────── */
    function _miz_clamp(name) {
      const s = _miz_get(name);
      const img = document.getElementById(name + '_img');
      const viewport = document.getElementById(name + '_viewport');

      const minX = viewport.offsetWidth - img.offsetWidth * s.zoom;
      const minY = viewport.offsetHeight - img.offsetHeight * s.zoom;

      _miz_set(name, {
        panX: Math.max(minX, Math.min(0, s.panX)),
        panY: Math.max(minY, Math.min(0, s.panY)),
      });
    }

    /* ─────────────────────────────────────────────
       Zoom con punto de origen
       ───────────────────────────────────────────── */
    function _miz_zoom_at(name, newZoom, clientX, clientY) {
      const s = _miz_get(name);
      const viewport = document.getElementById(name + '_viewport');
      const rect = viewport.getBoundingClientRect();

      newZoom = Math.max(1, Math.min(s.maxZoom, newZoom));
      if (newZoom === s.zoom) return;

      const cx = clientX - rect.left;
      const cy = clientY - rect.top;
      const imgX = (cx - s.panX) / s.zoom;
      const imgY = (cy - s.panY) / s.zoom;

      _miz_set(name, {
        zoom: newZoom,
        panX: cx - imgX * newZoom,
        panY: cy - imgY * newZoom,
      });
      _miz_clamp(name);
      _miz_apply(name);
    }

    /* ─────────────────────────────────────────────
       Inicializar un componente (adjunta listeners)
       ───────────────────────────────────────────── */
    function marac_iz_init(name) {
      const viewport = document.getElementById(name + '_viewport');
      if (!viewport || viewport.dataset.mizReady) return;
      viewport.dataset.mizReady = '1';

      /* ── Handlers con nombre para poder removerlos ── */
      function onWheel(e) {
        e.preventDefault();
        const s = _miz_get(name);
        const delta = e.deltaY < 0 ? s.zoomStep : -s.zoomStep;
        _miz_zoom_at(name, parseFloat((s.zoom + delta).toFixed(2)), e.clientX, e.clientY);
      }

      function onMousedown(e) {
        const s = _miz_get(name);
        if (s.zoom <= 1) return;
        _miz_set(name, {
          dragging: true,
          lastX: e.clientX,
          lastY: e.clientY
        });
        viewport.style.cursor = 'grabbing';
      }

      function onMousemove(e) {
        const s = _miz_get(name);
        if (!s.dragging) return;
        _miz_set(name, {
          panX: s.panX + (e.clientX - s.lastX),
          panY: s.panY + (e.clientY - s.lastY),
          lastX: e.clientX,
          lastY: e.clientY,
        });
        _miz_clamp(name);
        _miz_apply(name);
      }

      function onMouseup() {
        const root = _miz_root(name);
        if (!root) {
          cleanup();
          return;
        } // ya no existe, limpiar
        const s = _miz_get(name);
        if (!s.dragging) return;
        _miz_set(name, {
          dragging: false
        });
        viewport.style.cursor = _miz_get(name).zoom > 1 ? 'grab' : 'zoom-in';
      }

      function onTouchstart(e) {
        if (e.touches.length === 2) {
          const dist = Math.hypot(
            e.touches[0].clientX - e.touches[1].clientX,
            e.touches[0].clientY - e.touches[1].clientY
          );
          viewport.dataset.touchDist = dist;
          viewport.dataset.touchMidX = (e.touches[0].clientX + e.touches[1].clientX) / 2;
          viewport.dataset.touchMidY = (e.touches[0].clientY + e.touches[1].clientY) / 2;
        } else if (e.touches.length === 1) {
          const s = _miz_get(name);
          if (s.zoom > 1)
            _miz_set(name, {
              dragging: true,
              lastX: e.touches[0].clientX,
              lastY: e.touches[0].clientY
            });
        }
      }

      function onTouchmove(e) {
        if (e.touches.length === 2 && viewport.dataset.touchDist) {
          e.preventDefault();
          const s = _miz_get(name);
          const dist = Math.hypot(
            e.touches[0].clientX - e.touches[1].clientX,
            e.touches[0].clientY - e.touches[1].clientY
          );
          const midX = (e.touches[0].clientX + e.touches[1].clientX) / 2;
          const midY = (e.touches[0].clientY + e.touches[1].clientY) / 2;
          _miz_zoom_at(name, parseFloat((s.zoom * (dist / parseFloat(viewport.dataset.touchDist))).toFixed(2)), midX, midY);
          viewport.dataset.touchDist = dist;
          viewport.dataset.touchMidX = midX;
          viewport.dataset.touchMidY = midY;
        } else if (e.touches.length === 1) {
          const s = _miz_get(name);
          if (!s.dragging) return;
          _miz_set(name, {
            panX: s.panX + (e.touches[0].clientX - s.lastX),
            panY: s.panY + (e.touches[0].clientY - s.lastY),
            lastX: e.touches[0].clientX,
            lastY: e.touches[0].clientY,
          });
          _miz_clamp(name);
          _miz_apply(name);
        }
      }

      function onTouchend() {
        _miz_set(name, {
          dragging: false
        });
        delete viewport.dataset.touchDist;
        delete viewport.dataset.touchMidX;
        delete viewport.dataset.touchMidY;
      }

      /* ── Registro de listeners ── */
      viewport.addEventListener('wheel', onWheel, {
        passive: false
      });
      viewport.addEventListener('mousedown', onMousedown);
      viewport.addEventListener('mousemove', onMousemove);
      viewport.addEventListener('touchstart', onTouchstart, {
        passive: true
      });
      viewport.addEventListener('touchmove', onTouchmove, {
        passive: false
      });
      viewport.addEventListener('touchend', onTouchend);
      document.addEventListener('mouseup', onMouseup);

      /* ── Cleanup: remueve todos los listeners ── */
      function cleanup() {
        viewport.removeEventListener('wheel', onWheel);
        viewport.removeEventListener('mousedown', onMousedown);
        viewport.removeEventListener('mousemove', onMousemove);
        viewport.removeEventListener('touchstart', onTouchstart);
        viewport.removeEventListener('touchmove', onTouchmove);
        viewport.removeEventListener('touchend', onTouchend);
        document.removeEventListener('mouseup', onMouseup);
        observer.disconnect();
      }

      /* ── MutationObserver: detecta cuando el componente es removido del DOM ── */
      const observer = new MutationObserver(function() {
        if (!document.contains(_miz_root(name))) cleanup();
      });
      observer.observe(document.body, {
        childList: true,
        subtree: true
      });

      _miz_apply(name);
    }

    /* ─────────────────────────────────────────────
       API pública
       ───────────────────────────────────────────── */
    function marac_iz_zoom_by(name, direction) {
      const s = _miz_get(name);
      const viewport = document.getElementById(name + '_viewport');
      const rect = viewport.getBoundingClientRect();
      _miz_zoom_at(
        name,
        parseFloat((s.zoom + direction * s.zoomStep).toFixed(2)),
        rect.left + rect.width / 2,
        rect.top + rect.height / 2
      );
    }

    function marac_iz_reset(name) {
      _miz_set(name, {
        zoom: 1,
        panX: 0,
        panY: 0,
        dragging: false
      });
      _miz_apply(name);
    }

    /* ─────────────────────────────────────────────
       Auto-inicializar (incluso instancias SSR tardías)
       ───────────────────────────────────────────── */
    function marac_iz_init_all(root) {
      (root || document).querySelectorAll('.marac_image_zoom').forEach(function(el) {
        const name = el.getAttribute('data-name');
        if (name) marac_iz_init(name);
      });
    }

    document.addEventListener('DOMContentLoaded', function() {
      marac_iz_init_all(document);
    });
  </script>
@endif


@if ($seccion == 'css')
  <style>
    .marac_image_zoom {
      display: inline-flex;
      flex-direction: column;
      gap: .5rem;
      width: 100%;
      font-family: inherit;
      user-select: none;
    }

    .marac_image_zoom .miz_viewport {
      position: relative;
      width: 100%;
      overflow: hidden;
      border-radius: .75rem;
      background: #0f172a;
      cursor: zoom-in;
      border: 2px solid #e2e8f0;
      max-height: inherit;
    }

    .marac_image_zoom .miz_img {
      display: block;
      width: 100%;
      height: auto;
      max-height: inherit;
      object-fit: contain;
      will-change: transform;
      transition: transform 80ms linear;
      pointer-events: none;
      transform-origin: 0 0;
    }

    .marac_image_zoom .miz_zoom_badge {
      position: absolute;
      top: .5rem;
      right: .5rem;
      background: rgba(0, 0, 0, .55);
      color: #fff;
      font-size: .7rem;
      font-weight: 600;
      padding: .15rem .5rem;
      border-radius: 999px;
      pointer-events: none;
      backdrop-filter: blur(4px);
    }

    .marac_image_zoom .miz_hint {
      font-size: 1rem;
      color: #94a3b8;
      text-align: center;
      margin: 0;
    }

    .marac_image_zoom .miz_controls {
      display: flex;
      align-items: center;
      gap: .5rem;
      justify-content: space-between;
    }

    .marac_image_zoom .miz_btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 2rem;
      height: 2rem;
      border-radius: .5rem;
      border: 1px solid #e2e8f0;
      background: #f8fafc;
      color: #475569;
      cursor: pointer;
      transition: background 150ms, color 150ms;
      padding: 0;
    }

    .marac_image_zoom .miz_btn svg {
      width: 1rem;
      height: 1rem;
    }

    .marac_image_zoom .miz_btn:hover {
      background: #007bff;
      color: #fff;
      border-color: #007bff;
    }

    .marac_image_zoom .miz_zoom_label {
      font-size: .8rem;
      align-self: center;
      font-weight: 600;
      color: #475569;
      min-width: 2.5rem;
      text-align: center;
    }
  </style>
@endif
