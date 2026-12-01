@extends('Layout.Plantilla')
@section('titulo')
  Verificar Integridad BD
@endsection

@section('contenido')
  @include('Layout.MensajeEmergenteDatos')

  <div class="container mt-5">
    <div class="card shadow-sm">
      <div class="card-header">
        <h1 class="h3 mb-0">Verificador de Integridad Referencial de la Base de Datos</h1>
      </div>
      <div class="card-body">
        <p class="card-text">
          Esta herramienta analiza todas las relaciones de claves foráneas en la base de datos
          y reporta cualquier registro "huérfano". Un registro huérfano es aquel en una tabla
          "hija" que apunta a un registro inexistente en la tabla "padre".
        </p>
        <form action="{{ route('admin_panel.verificar') }}" method="POST">
          @csrf
          <button type="submit" class="btn btn-primary">Iniciar Verificación</button>
        </form>
      </div>
    </div>

    @isset($relacionesRotas)
      <div class="mt-4">
        @if (empty($relacionesRotas))
          <div class="alert alert-success" role="alert">
            <strong>¡Excelente!</strong> No se encontraron errores de integridad referencial. La base de datos está íntegra.
          </div>
        @else
          <div class="alert alert-danger" role="alert">
            <strong>¡Atención!</strong> Se encontraron {{ count($relacionesRotas) }} relaciones con errores de integridad.
          </div>

          @foreach ($relacionesRotas as $elemento)
            <div class="card mb-4">
              <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Error en la relación</h5>
              </div>
              <div class="card-body relacion">
                <p><strong>Tabla Hija:</strong> <code>{{ $elemento['relacion']['hija_tabla'] }}</code> (Columna:
                  <code>{{ $elemento['relacion']['hija_columna'] }}</code>)
                </p>
                <p><strong>Tabla Padre:</strong> <code>{{ $elemento['relacion']['padre_tabla'] }}</code> (Columna:
                  <code>{{ $elemento['relacion']['padre_columna'] }}</code>)
                </p>
                <hr>
                <h6>Registros Huérfanos Encontrados ({{ count($elemento['registros']) }}):</h6>

                <div class="table-responsive">
                  <table class="table table-bordered table-striped table-sm">
                    <thead class="thead-dark">
                      <tr>
                        @foreach (array_keys($elemento['registros'][0]) as $cabecera)
                          <th>{{ $cabecera }}</th>
                        @endforeach
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($elemento['registros'] as $registro)
                        <tr>
                          @foreach ($registro as $valor)
                            <td>{{ $valor }}</td>
                          @endforeach
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          @endforeach
        @endif
      </div>
    @endisset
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
    .table-responsive {
      max-height: 300px;
    }

    .relacion {
      border-left: 4px solid #dc3545;
    }
  </style>
@endsection
