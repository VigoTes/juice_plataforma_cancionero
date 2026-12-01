  @php

    $comp_filtros = new App\UI\UIFiltros(false, $filtros_usados);

    $comp_filtros->añadirFiltro([
        'name' => 'codUsuario',
        'label' => 'Usuario:',
        'show_label' => true,
        'placeholder' => 'Buscar por empleado',
        'type' => 'select2',
        'function' => 'equals',
        'options' => $listaUsuarios,
        'options_label_field' => 'nombreCompleto',
        'options_id_field' => null,
        'size' => 'sm',
        'max_width' => '',
    ]);

    $comp_filtros->añadirFiltro([
        'name' => 'fechaHoraLogeo',
        'label' => 'Fecha (rango)',
        'show_label' => true,
        'placeholder' => '',
        'type' => 'date_interval',
        'function' => 'between_dates',
        'options' => [],
        'options_label_field' => 'nombre',
        'options_id_field' => null,
        'size' => 'sm',
        'max_width' => '250px',
    ]);

  @endphp

  @extends('Layout.Plantilla')

  @section('titulo')
    Historial de Logeos
  @endsection

  @section('contenido')
    <div class="p-2">





      <div class="row">
        <div class="col-md-12">
          {{ $comp_filtros->render() }}
        </div>


        <div class="col-12">
          <table class="text-center table table-bordered table-hover datatable table-sm fontsize8" style="" id="table-3">
            <thead>
              <tr>
                <th class="">Cod</th>
                <th class="">CodUsuario</th>
                <th class="">Usuario</th>
                <th class="">Rol</th>
                <th class="">Fecha y Hora</th>
                <th class="">IP</th>
                <th>IP Principal</th>

              </tr>
            </thead>
            <tbody>
              @foreach ($listaLogeos as $itemLogeo)
                <tr style="">
                  <td class="">
                    {{ $itemLogeo->codLogeoHistorial }}
                  </td>
                  <td class="">
                    {{ $itemLogeo->getUsuario()->codUsuario }}
                  </td>
                  <td class="">
                    {{ $itemLogeo->getNombreUsuario() }}
                  </td>
                  <td class="">
                    {{ $itemLogeo->getUsuario()->getRol()->nombre }}
                  </td>
                  <td class="">
                    {{ $itemLogeo->getFechaHora() }}
                  </td>
                  <td class="">
                    {{ $itemLogeo->ipLogeo }}
                  </td>
                  <td class="">

                  </td>

                </tr>
              @endforeach

            </tbody>
          </table>


          {{ $listaLogeos->appends($filtros_usados_paginacion)->links() }}



        </div>

      </div>





    </div>
  @endsection


  @section('script')
    <script>
      $(document).ready(function() {
        LOADER.hideFast()

      });
    </script>
  @endsection
