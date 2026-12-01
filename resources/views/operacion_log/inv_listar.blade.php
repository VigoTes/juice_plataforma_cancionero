@php
  $i = 1;
@endphp

<table class="table table-striped table-bordered table-condensed table-hover tabla_celdas_sin_padding mb-0 tabla_historial_operaciones">
  <thead>
    <tr>
      <th>
        #
      </th>
      <th class="text-center">
        Usuario
      </th>
      <th class="text-center">
        F. Hora
      </th>
      <th>
        Operación
      </th>
      <th>
        Rol
      </th>


    </tr>
  </thead>
  <tbody>

    @foreach ($operaciones as $operacion)
      <tr class="">
        <td>
          {{ $i++ }}
        </td>
        <td class="text-center">
          {{ $operacion->getusuario()->getNombreCompleto() }}
        </td>
        <td class="text-center">
          {{ $operacion->getFechaHoraEscrita() }}
        </td>

        <td class="text-center">
          {{ $operacion->codigo_operacion }}

          @if ($operacion->descripcion != '')
            <br>
            <button type="button" class="btn btn-primary btn-xs"
              onclick="alertaMensaje('Observación',`{{ $operacion->descripcion }}`,'info')">
              <i class="fas fa-eye"></i>
            </button>
          @endif
          {{ $operacion->descripcion }}


        </td>
        <td class="text-center">
          {{ $operacion->getNombreRol() }}
        </td>




      </tr>
    @endforeach

  </tbody>
</table>
