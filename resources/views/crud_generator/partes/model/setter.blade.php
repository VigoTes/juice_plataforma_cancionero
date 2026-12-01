@switch($type)
  @case('date')
    {{-- Para Fechas usar Helper y manejar nulos --}}
    if ($request->{{ $name }}) {
    $this->{{ $name }} = FechaHelper::formatoParaSQL($request->{{ $name }});
    } else {
    $this->{{ $name }} = null;
    }
  @break

  @default
    {{-- Texto, Números, Textarea --}}
    $this->{{ $name }} = $request->{{ $name }};
@endswitch
