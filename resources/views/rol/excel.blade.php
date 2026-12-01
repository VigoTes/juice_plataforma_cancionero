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
      <th>
        ID
      </th>
      <th>
        Nombre
      </th>
    </tr>
  </thead>
  <tbody>

    @foreach ($lista_roles as $rol)
      <tr>
        <td>
          {{ $rol->codRol }}
        </td>
        <td>
          {{ $rol->nombre }}
        </td>


      </tr>
    @endforeach

  </tbody>
</table>
