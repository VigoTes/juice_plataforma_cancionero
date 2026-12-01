@php
  $seccion = $seccion ?? 'html';
@endphp

@if ($seccion == 'html')
  @php
    $targetId = $target ?? 'descripcion';
    $contadorId = $id ?? ('contador-' . $targetId);
    $min = isset($min) ? (int)$min : 0;
    $max = isset($max) ? (int)$max : 0;
    $class = $class ?? 'text-muted ml-auto font-weight-normal';
  @endphp

  <small id="{{ $contadorId }}" 
         class="{{ $class }} contador-caracteres" 
         data-target="{{ $targetId }}" 
         data-min="{{ $min }}" 
         data-max="{{ $max }}"></small>
@endif

@if ($seccion == 'js')
  <script>
    /**
     * Actualiza el texto de un elemento contador según la longitud del input objetivo.
     * Permite opcionalmente redefinir min y max dinámicamente.
     * @param {string} targetOrContadorId - ID del input o ID del contador
     * @param {number} [minOverride] - Mínimo opcional
     * @param {number} [maxOverride] - Máximo opcional
     */
    function actualizarContadorCaracteres(targetOrContadorId, minOverride, maxOverride) {
      let contador = document.getElementById(targetOrContadorId);
      if (!contador || !contador.classList.contains('contador-caracteres')) {
        contador = document.querySelector(`.contador-caracteres[data-target="${targetOrContadorId}"]`);
      }
      if (!contador) return;

      const targetId = contador.dataset.target;
      const input = document.getElementById(targetId);
      if (!input) return;

      if (typeof minOverride !== 'undefined') contador.dataset.min = parseInt(minOverride, 10);
      if (typeof maxOverride !== 'undefined') contador.dataset.max = parseInt(maxOverride, 10);

      const min = parseInt(contador.dataset.min || 0, 10);
      const max = parseInt(contador.dataset.max || 0, 10);

      if (max === 0) {
        contador.textContent = '';
        return;
      }

      const len = input.value.trim().length;
      if (len === 0) {
        contador.textContent = `0 / ${max} (mínimo ${min})`;
      } else if (len < min) {
        contador.textContent = `${len} / ${max} (faltan ${min - len} para el mínimo)`;
      } else if (len <= max) {
        contador.textContent = `${len} / ${max} caracteres`;
      } else {
        contador.textContent = `${len} / ${max} (excede por ${len - max})`;
      }
    }

    // Delegación global de eventos para sincronizar contadores al escribir
    document.addEventListener('input', function(e) {
      if (e.target && e.target.id) {
        const contador = document.querySelector(`.contador-caracteres[data-target="${e.target.id}"]`);
        if (contador) {
          actualizarContadorCaracteres(contador.id);
        }
      }
    });

    // Inicialización automática de todos los contadores al cargar el DOM
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.contador-caracteres').forEach(function(contador) {
          actualizarContadorCaracteres(contador.id);
        });
      });
    } else {
      document.querySelectorAll('.contador-caracteres').forEach(function(contador) {
        actualizarContadorCaracteres(contador.id);
      });
    }
  </script>
@endif
