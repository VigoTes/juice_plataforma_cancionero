@php

  $fondoPlomo = 'background-color: #D0CECE;';
  $textLeft = 'text-align:left';
  $textCenter = 'text-align:center';
  $textoRojo = 'color:red';
  $fonto_amarillo = 'background-color:#ffff00';

@endphp

<meta charset="utf-8">

<table border="1">
  <thead>
    <tr>
      <th>ID</th>
      <th>Tipo de Entrada</th>
      <th>Título</th>
      <th>Año</th>
      <th>Slug</th>
      <th>Fecha de Creación</th>
      <th>Descripción</th>
      <th>Datos JSON</th>
      <th>URL de la Foto</th>
      <th>Estado (1=Activo, 0=Inactivo)</th>
      <th>Código de Usuario Creador</th>
    </tr>
  </thead>
  <tbody>

    @foreach ($lista_entradas as $entrada)
      <tr>
        <td>{{ $entrada->codEntrada }}</td>
        <td>{{ $entrada->getTipoNombre() }}</td>
        <td>{{ $entrada->titulo }}</td>
        <td>{{ $entrada->anio }}</td>
        <td>{{ $entrada->slug }}</td>
        <td>{{ $entrada->getFhCreacion() }}</td>
        <td>{{ $entrada->descripcion }}</td>
        <td>{{ $entrada->datos_json ? json_encode($entrada->datos_json, JSON_UNESCAPED_UNICODE) : '' }}</td>
        <td>{{ $entrada->url_foto }}</td>
        <td>{{ $entrada->activo }}</td>
        <td>{{ $entrada->codUsuarioCreador }}</td>
      </tr>
    @endforeach

  </tbody>
</table>
