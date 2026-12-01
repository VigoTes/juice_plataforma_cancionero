@extends ('Layout.Plantilla')
@section('titulo')
  Listar labelplural
@endsection

@php
@endphp

@section('contenido')
  <div>
    <div class="">
      <div class="page-title">
        Listar labelplural
      </div>
    </div>


    <div class="row my-2">
      <div class="col-6">
        <div class="text-left ">
          <a href="{{ route('routename.crear') }}" class = "btn btn-primary" dusk="registrar_objectname">
            <i class="fas fa-plus"> </i>
            Registrar labelsingular
          </a>
        </div>
      </div>

      {boton_importar_generado}

    </div>

    @include('Layout.MensajeEmergenteDatos')

    <div class="row my-2">
      <div class="col-12">
        {{ $comp_filtros->render() }}
      </div>
    </div>

    <div class="table-container">


      <table class="table table-sm table-hover table-bordered">
        <thead class="thead-dark">
          <tr>
            <th>
              id
            </th>
            {table_headers_generado}

            <th class="text-center">
              Opciones
            </th>
          </tr>
        </thead>
        <tbody>

          @forelse ($listmodelsname as $objectname)
            <tr>
              <td>
                {{ $objectname->primarykeyname }}
              </td>
              {table_body_generado}
              
              <td class="text-center">
                <a href="{{ route('routename.editar', $objectname->primarykeyname) }}" class="btn btn-warning " dusk="boton_editar_{{ $objectname->primarykeyname }}">
                  <i class="fas fa-edit"></i>
                </a>
                <button type="button" class="btn btn-danger  " onclick="clickEliminar({{ $objectname->primarykeyname }})" dusk="boton_eliminar_{{ $objectname->primarykeyname }}">
                  <i class="fas fa-trash-alt"></i>
                </button>
              </td>
            </tr>
          @empty
            <tr>
              <td class="text-center" colspan="100%">
                No hay registros
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>

    </div>

    {{ $listmodelsname->appends($filtros_usados_paginacion)->links() }}
  </div>

@endsection

@section('script')
  <script>
    $(document).ready(function() {
      LOADER.hideFast()
    });

    function clickEliminar(cod) {
      confirmarConMensaje("Confirmación", "¿Desea eliminar el labelsingular?", "warning", function() {
        window.location.href = '/routename/eliminar/' + cod;
      });
    };

    const configImportacionExcel = {
      import_url: "{{ route('routename.import_json') }}",
      nombre_entidad: "labelplural",
      fila_primer_dato: 2,
      campos: array_campos_js,
      campos_fecha: array_campos_fecha_js,
      ruta_plantilla: "{ruta_plantilla_generado}"
    };

  </script>
@endsection
