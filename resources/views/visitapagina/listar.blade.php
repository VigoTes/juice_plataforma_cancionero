@extends ('Layout.Plantilla')
@section('titulo')
  Listar requests
@endsection

@php

  $comp_filtros = new App\UI\UIFiltros(false, $filtros_usados);

  $comp_filtros->añadirFiltro([
      'name' => 'ip',
      'label' => 'IP:',
      'show_label' => true,
      'placeholder' => 'Buscar por IP',
      'type' => 'text',
      'function' => 'contains',
      'options' => [],
      'options_label_field' => '',
      'options_id_field' => null,
      'size' => 'sm',
      'max_width' => '250px',
  ]);

  $comp_filtros->añadirFiltro([
      'name' => 'url',
      'label' => 'url:',
      'show_label' => true,
      'placeholder' => 'Buscar por url',
      'type' => 'text',
      'function' => 'contains',
      'options' => [],
      'options_label_field' => '',
      'options_id_field' => null,
      'size' => 'sm',
      'max_width' => '250px',
  ]);

  $comp_filtros->añadirFiltro([
      'name' => 'query',
      'label' => 'Query:',
      'show_label' => true,
      'placeholder' => 'Buscar por ref',
      'type' => 'text',
      'function' => 'contains',
      'options' => [],
      'options_label_field' => '',
      'options_id_field' => null,
      'size' => 'sm',
      'max_width' => '250px',
  ]);

  $comp_filtros->añadirFiltro([
      'name' => 'codUsuario',
      'label' => 'Usuario:',
      'show_label' => true,
      'placeholder' => 'Usuario',
      'type' => 'select2',
      'function' => 'equals',
      'options' => $listaUsuarios,
      'options_label_field' => 'getNombreCompleto',
      'options_id_field' => 'codUsuario',
      'size' => 'sm',
      'max_width' => '250px',
  ]);

@endphp
@section('contenido')
  <div class="">


    <div class="">
      <div class="page-title">
        Listar requests a la pagina
      </div>

    </div>


    <div class="row my-2">
      <div class="col-12">
        {{ $comp_filtros->render() }}
      </div>

    </div>

    @include('Layout.MensajeEmergenteDatos')


    <div class="table-container">

      <table class="table table-sm table-hover table-bordered">
        <thead class="thead-dark">
          <tr>
            <th class="text-center">
              codRequest
            </th>
            <th>
              ip
            </th>


            <th>
              Usuario
            </th>

            <th>
              fechaHora
            </th>
            <th>
              url
            </th>
            <th>
              Query
            </th>

            <th>
              dispositivo
            </th>
            <th>
              Sist oper
            </th>


          </tr>
        </thead>
        <tbody>

          @foreach ($listaVisitas as $visita)
            <tr style="background-color:{{ $visita->getColorPastel() }}" class="visita_hover" id="fila_{{ $visita->codRequest }}">
              <td class="text-center">
                {{ $visita->codRequest }}
                <button type="button" onclick="clickEliminar({{ $visita->codRequest }})" class="btn btn-danger btn-sm">
                  <i class="fas fa-trash-alt"></i>
                </button>
              </td>
              <td>
                {{ $visita->ip }}
              </td>

              <td>
                {{ $visita->getNombreUsuarioOId() }}
              </td>
              <td>
                {{ $visita->getFechaHora() }}
              </td>
              <td>
                {{ $visita->url }}


              </td>
              <td>
                @if ($visita->seDebeAbreviarQuery())
                  <button type="button" onclick="alertaMensaje('visita','{{ $visita->query }}','info')" class="btn btn-sm btn-primary">
                    <i class="fas fa-eye"></i>
                  </button>
                @else
                  {{ $visita->query }}
                @endif


              </td>
              <td>
                {{ $visita->dispositivo }}
              </td>
              <td>
                {{ $visita->sistema_operativo }}
              </td>


            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $listaVisitas->appends($filtros_usados_paginacion)->links() }}
  </div>
@endsection

@section('script')
  <script>
    $(document).ready(function() {
      LOADER.hideFast()

    });

    function clickEliminar(codRequest) {
      confirmarConMensaje("Eliminar visita", "¿Está seguro que desea eliminar la visita " + codRequest + "?", 'warning', function() {
        let ruta = "/admin/request_log/eliminar/" + codRequest;
        $.get(ruta, function(resp_str) {
          let resp = JSON.parse(resp_str);
          mostrarNotificacionSegunRespuesta(resp);
          if (resp.ok = '1') {
            document.getElementById('fila_' + codRequest).remove();
          }
        });
      });
    }
  </script>
@endsection

@section('estilos')
  <style>
    .visita_hover:hover {
      background-color: white !important;
    }
  </style>
@endsection
