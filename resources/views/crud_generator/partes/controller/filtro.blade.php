@switch($type)
  @case('date')
    {{-- Filtro de Rango de Fechas --}}
    $comp_filtros->añadirFiltro([
    'name' => '{{ $name }}',
    'label' => '{{ $label }}:',
    'show_label' => true,
    'placeholder' => '',
    'type' => 'date_interval',
    'function' => 'between_dates',
    'options' => [],
    'options_label_field' => '',
    'options_id_field' => null,
    'size' => 'sm',
    'max_width' => '300px',
    ]);
  @break

  @case('number_input')
    {{-- Filtro Numérico (Exacto) --}}
    $comp_filtros->añadirFiltro([
    'name' => '{{ $name }}',
    'label' => '{{ $label }}:',
    'show_label' => true,
    'placeholder' => '{{ $label }}',
    'type' => 'text',
    'function' => 'contains',
    'options' => [],
    'options_label_field' => '',
    'options_id_field' => null,
    'size' => 'sm',
    'max_width' => '250px',
    ]);
  @break

  @default
    {{-- Filtro de Texto (Contiene / Like) --}}
    $comp_filtros->añadirFiltro([
    'name' => '{{ $name }}',
    'label' => '{{ $label }}:',
    'show_label' => true,
    'placeholder' => '{{ $label }}',
    'type' => 'text',
    'function' => 'contains',
    'options' => [],
    'options_label_field' => '',
    'options_id_field' => null,
    'size' => 'sm',
    'max_width' => '250px',
    ]);
@endswitch
