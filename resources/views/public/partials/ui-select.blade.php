@php
  $id = $id ?? ''; // ID único para el select (sirve para asociarlo con labels o scripts)
  $name = $name ?? $id; // Nombre (atributo "name") usado cuando el select está dentro de un formulario (ej. para enviar datos por GET/POST)
  $selected = $selected ?? 'Todas'; // Opción que debe aparecer seleccionada por defecto al cargar la página
  $width = $width ?? null; // Ancho del componente (ej. '200px' o '100%'). Si no se pone, toma el tamaño por defecto
  $asForm = $asForm ?? false; // Si es "true", el select se envuelve en un <form> (ideal para filtrar por URL o AJAX). Si es "false", usa un <div> normal
  $action = $action ?? ''; // Si $asForm es "true", esta es la URL a la que el formulario enviará los datos
  
  // ---- Opciones para el filtrado dinámico local (con filters.js) ---- //
  $filterTarget = $filterTarget ?? ''; // Clase CSS de los elementos que este select va a ocultar/mostrar (ej. '.op-lateral-item')
  $filterKey = $filterKey ?? ''; // El criterio de búsqueda. Si pones 'region', el script buscará coincidencias en el atributo 'data-region' de los elementos
  $filterLimit = $filterLimit ?? ''; // Límite máximo de elementos a mostrar después de filtrar (útil para listas resumidas de top 10)
  $filterEmptyTarget = $filterEmptyTarget ?? ''; // ID del mensaje que se mostrará si no se encuentra ningún resultado (ej. '#no-results-lateral')
  $syncGroup = $syncGroup ?? ''; // Nombre del grupo para mantener sincronizados varios selects. Si dos selects tienen el mismo grupo (ej. 'region'), al cambiar uno, el otro cambia también
  $wrapperTag = $asForm ? 'form' : 'div'; // Si asForm es true usamos <form>, si no <div>

  // Atributos del wrapper
  $wrapperAttrs = 'class="ui-select-wrap"';
  if ($width) {
      $wrapperAttrs .= ' style="width: ' . $width . ';"';
  }
  if ($asForm) {
      if ($id) {
          $wrapperAttrs .= ' id="' . $id . '-form"';
      }
      $wrapperAttrs .= ' action="' . $action . '" method="GET"';
  }

  // Atributos del select
  $selectAttrs = 'class="ui-select' . ($asForm ? '' : ' ui-filter-select') . '"';
  if ($id) {
      $selectAttrs .= ' id="' . $id . '"';
  }
  if ($name) {
      $selectAttrs .= ' name="' . $name . '"';
  }
  if ($filterTarget) {
      $selectAttrs .= ' data-filter-target="' . $filterTarget . '"';
  }
  if ($filterKey) {
      $selectAttrs .= ' data-filter-key="' . $filterKey . '"';
  }
  if ($filterLimit) {
      $selectAttrs .= ' data-filter-limit="' . $filterLimit . '"';
  }
  if ($filterEmptyTarget) {
      $selectAttrs .= ' data-filter-empty-target="' . $filterEmptyTarget . '"';
  }
  if ($syncGroup) {
      $selectAttrs .= ' data-sync-group="' . $syncGroup . '"';
  }
@endphp

<{!! $wrapperTag !!} {!! $wrapperAttrs !!}>
  <select {!! $selectAttrs !!}>
    @foreach ($options as $val => $label)
      <option value="{{ $val }}" {{ $selected === $val ? 'selected' : '' }}>{{ $label }}</option>
    @endforeach
  </select>
  <i class="fa-solid fa-chevron-down ui-select-icon"></i>
  </{!! $wrapperTag !!}>
