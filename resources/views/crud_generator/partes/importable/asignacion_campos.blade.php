@if ($type == 'date')
  ${{ $objectname }}->{{ $name }} = FechaHelper::formatoParaSQL($fila_leida['{{ $name }}']);
@else
  ${{ $objectname }}->{{ $name }} = $fila_leida['{{ $name }}'];
@endif
