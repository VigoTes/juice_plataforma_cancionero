@extends ('Layout.Plantilla')
@section('titulo', 'Listar Carousels')

@section('contenido')
  <div>
    <div class="page-title">
      Listar Carousels
    </div>

    <div class="row my-2">
      <div class="col-12 text-left">
        <a href="{{ route('carousel.crear') }}" class="btn btn-primary">
          <i class="fas fa-plus"></i> Registrar Carousel
        </a>
      </div>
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
            <th>ID</th>
            <th>Nombre</th>
            <th>Código Único</th>
            <th>Estado</th>
            <th class="text-center">Opciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($lista_carousels as $carousel)
            <tr>
              <td>{{ $carousel->codCarousel }}</td>
              <td>{{ $carousel->nombre }}</td>
              <td>{{ $carousel->codigo_unico }}</td>
              <td>{{ $carousel->activo == 1 ? 'HABILITADO' : 'INHABILITADO' }}</td>
              <td class="text-center">
                <a href="{{ route('carousel.editar', $carousel->codCarousel) }}" class="btn btn-warning">
                  <i class="fas fa-edit"></i>
                </a>
                <button type="button" class="btn btn-danger" onclick="clickEliminar({{ $carousel->codCarousel }})">
                  <i class="fas fa-trash-alt"></i>
                </button>
              </td>
            </tr>
          @empty
            <tr>
              <td class="text-center" colspan="5">No hay registros</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{ $lista_carousels->appends($filtros_usados_paginacion)->links() }}
  </div>
@endsection

@section('script')
  <script>
    $(document).ready(function() {
      LOADER.hideFast()
    });

    function clickEliminar(cod) {
      confirmarConMensaje("Confirmación", "¿Desea eliminar este Carousel?", "warning", function() {
        window.location.href = '/admin/carousel/eliminar/' + cod;
      });
    }
  </script>
@endsection