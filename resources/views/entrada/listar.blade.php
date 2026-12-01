@extends ('Layout.Plantilla')
@section('titulo')
  Listar Entradas
@endsection

@php
@endphp

@section('contenido')
  <div>
    <div class="">
      <div class="page-title">
        Listar Entradas
      </div>
    </div>

    <div class="row my-2">
      <div class="col-12">
        <div class="text-left ">
          <a href="{{ route('entrada.crear') }}" class = "btn btn-primary" dusk="registrar_entrada">
            <i class="fas fa-plus"> </i>
            Registrar Entrada
          </a>
        </div>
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
            <th>Tipo</th>
            <th>Título</th>
            <th>Año</th>
            <th>Orden</th>
            <th>Fecha de Creación</th>
            <th>Descripción</th>
            <th>Foto</th>
            <th>Estado</th>
            <th class="text-center">Opciones</th>
          </tr>
        </thead>
        <tbody>

          @forelse ($lista_entradas as $entrada)
            <tr>
              <td>
                {{ $entrada->codEntrada }}
              </td>
              <td>
                {{ $entrada->getTipoNombre() }}
              </td>
              <td>
                {{ $entrada->titulo }}
              </td>
              <td>
                {{ $entrada->anio }}
              </td>
              <td>
                {{ $entrada->orden }}
              </td>
              <td>
                {{ $entrada->getFhCreacion() }}
              </td>
              <td>
                {{ Str::limit($entrada->descripcion, 50) }}
              </td>
              <td>
                @if($entrada->url_foto)
                  <img src="{{ $entrada->url_foto }}" alt="" class="foto_listado">
                @else
                  -
                @endif
              </td>
              <td>
                {{ $entrada->activo == 1 ? 'HABILITADO' : 'INHABILITADO' }}
              </td>

              <td class="text-center">
                <a href="{{ route('entrada.editar', $entrada->codEntrada) }}" class="btn btn-warning "
                  dusk="boton_editar_{{ $entrada->codEntrada }}">
                  <i class="fas fa-edit"></i>
                </a>
                <button type="button" class="btn btn-danger  " onclick="clickEliminar({{ $entrada->codEntrada }})"
                  dusk="boton_eliminar_{{ $entrada->codEntrada }}">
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

    {{ $lista_entradas->appends($filtros_usados_paginacion)->links() }}
  </div>
@endsection

@section('script')
  <script>
    $(document).ready(function() {
      LOADER.hideFast()
    });

    function clickEliminar(cod) {
      confirmarConMensaje("Confirmación", "¿Desea eliminar la entrada?", "warning", function() {
        window.location.href = '/admin/entrada/eliminar/' + cod;
      });
    }
  </script>
@endsection

@section('estilos')
  <style>
    .foto_listado {
      max-height: 50px;
    }
  </style>
@endsection
