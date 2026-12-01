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
      {excel_headers_generado}
    </tr>
  </thead>
  <tbody>

    @foreach ($listmodelsname as $objectname)
      <tr>
        <td>
          {{ $objectname->primarykeyname }}
        </td>
        {excel_body_generado}


      </tr>
    @endforeach

  </tbody>
</table>
