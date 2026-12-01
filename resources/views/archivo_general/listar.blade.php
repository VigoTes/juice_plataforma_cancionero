@extends ('Layout.Plantilla')
@section('titulo')
  Archivos Generales
@endsection

@section('contenido')
  <div>

    <div class="row">
      <div class="col-12 col-sm-9">

        <div class="p-1">
          <div class="page-title">
            Archivos Generales
          </div>
        </div>


      </div>
      <div class="col-12 col-sm-3 text-right">
        <a href="{{ route('archivo_general.descargar_todos_zip') }}" class="btn btn-primary btn-sm mb-1">
          <i class="fas fa-file-archive"></i>
          Descargar todos en zip
        </a>
        <div>
          cantidad_pendientes: {{ $cantidad_pendientes }}
        </div>
      </div>
    </div>




    @include('Layout.MensajeEmergenteDatos')

    <div class="row my-2">
      <div class="col-12">
        {{ $comp_filtros->render() }}
      </div>
    </div>
    <div class="row mt-2">
      <div class="col-12">
        <div class="table-container">

          <table class="table table-sm table-hover table-bordered">
            <thead class="thead-dark">
              <tr>
                <th>
                  ID
                </th>
                <th>
                  Nombre Aparente
                </th>

                <th>
                  Tabla
                </th>
                <th>
                  Columna
                </th>
                <th>
                  Secret
                </th>
                <th>
                  Tamaño
                </th>
                <th>
                  Creador
                </th>
                <th>
                  F. Hora
                </th>
                <th>
                  En Drive
                </th>
                <th>
                  hora envio drive
                </th>
              </tr>

            </thead>
            <tbody>

              @foreach ($lista_archivos as $archivo)
                <tr>
                  <td>
                    {{ $archivo->getId() }}
                  </td>
                  <td class="text-center" title=" {{ $archivo->nombreGuardado }}">
                    {{ $archivo->nombreAparente }}
                  </td>
                  <td>
                    {{ $archivo->tabla }}
                  </td>
                  <td>
                    {{ $archivo->columna }}
                  </td>
                  <td>
                    {{ $archivo->secret_code }}
                  </td>
                  <td>
                    {{ $archivo->getTamañoMb() }} MB
                  </td>
                  <td>
                    {{ $archivo->getUsuarioCreador()->getNombreCompleto() }}
                  </td>
                  <td>
                    {{ $archivo->getFechaHoraCreacion() }}
                  </td>
                  <td class="text-center">
                    <div class="badge {{ $archivo->estaEnviadoADrive() ? 'badge-success' : 'badge-danger' }}">
                      {{ $archivo->estaEnviadoADrive() ? 'Si' : 'No' }}
                    </div>

                  </td>
                  <td>
                    {{ $archivo->getFechaHoraEnvioADrive() }}
                  </td>


                </tr>
              @endforeach


            </tbody>
          </table>
        </div>

        {{ $lista_archivos->appends($filtros_usados_paginacion)->links() }}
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

@section('estilos')
  <style>


  </style>
@endsection
