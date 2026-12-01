@extends('Layout.Plantilla')

@section('titulo')
  Canciones
@endsection

@section('contenido')
  <div>
    <div class="page-title">
      Canciones
    </div>

    <div class="row my-2">
      <div class="col-12">
        <a href="{{ route('cancion.crear') }}" class="btn btn-primary" dusk="registrar_cancion">
          <i class="fas fa-plus"></i>
          Registrar canción
        </a>
        <a href="{{ route('public.listado') }}" class="btn btn-outline-secondary ml-1" target="_blank">
          <i class="fas fa-external-link-alt"></i>
          Ver cancionero en la web
        </a>
      </div>
    </div>

    @include('Layout.MensajeEmergenteDatos')

    <div class="table-container">
      <table class="table table-sm table-hover table-bordered">
        <thead class="thead-dark">
          <tr>
            <th class="text-center">Orden</th>
            <th>Portada</th>
            <th>Título</th>
            <th>Estado</th>
            <th class="text-center">Versiones</th>
            <th class="text-center">Enlaces</th>
            <th>En la web</th>
            <th class="text-center">Opciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($lista_canciones as $cancion)
            @php
              $en_web = $cancion->visible == 1 && $cancion->versiones_visibles_count > 0;
            @endphp
            <tr>
              <td class="text-center align-middle">{{ $cancion->orden }}</td>
              <td class="align-middle">
                @if ($cancion->portada)
                  <img src="{{ $cancion->getUrlPortada() }}" alt="" class="portada_listado">
                @else
                  <span class="text-muted">—</span>
                @endif
              </td>
              <td class="align-middle">
                <b>{{ $cancion->titulo }}</b>
                <div class="text-muted small">/cancion/{{ $cancion->slug }}</div>
              </td>
              <td class="align-middle">
                <span class="badge {{ $cancion->esPublicada() ? 'badge-success' : 'badge-secondary' }}">
                  {{ $cancion->getEstadoNombre() }}
                </span>
              </td>
              <td class="text-center align-middle">
                {{ $cancion->versiones_visibles_count }}
                @if ($cancion->versiones_count != $cancion->versiones_visibles_count)
                  <span class="text-muted small">(+{{ $cancion->versiones_count - $cancion->versiones_visibles_count }} ocultas)</span>
                @endif
              </td>
              <td class="text-center align-middle">{{ $cancion->enlaces_count }}</td>
              <td class="align-middle">
                @if ($en_web)
                  <span class="text-success"><i class="fas fa-eye"></i> Visible</span>
                @elseif ($cancion->visible == 1)
                  <span class="text-warning" title="Marcada como visible, pero no tiene ninguna versión visible">
                    <i class="fas fa-exclamation-triangle"></i> Falta un MP3
                  </span>
                @else
                  <span class="text-muted"><i class="fas fa-eye-slash"></i> Oculta</span>
                @endif
              </td>
              <td class="text-center align-middle text-nowrap">
                <a href="{{ $cancion->getUrlPublica() }}" class="btn btn-sm btn-info" target="_blank" title="Ver en la web">
                  <i class="fas fa-external-link-alt"></i>
                </a>
                <a href="{{ route('cancion.editar', $cancion->codCancion) }}" class="btn btn-sm btn-warning" title="Editar"
                  dusk="boton_editar_{{ $cancion->codCancion }}">
                  <i class="fas fa-edit"></i>
                </a>
                <button type="button" class="btn btn-sm btn-danger" title="Eliminar"
                  onclick="clickEliminar({{ $cancion->codCancion }}, {{ json_encode($cancion->titulo) }}, {{ $cancion->versiones_count }})"
                  dusk="boton_eliminar_{{ $cancion->codCancion }}">
                  <i class="fas fa-trash-alt"></i>
                </button>
              </td>
            </tr>
          @empty
            <tr>
              <td class="text-center" colspan="100%">
                Todavía no hay canciones. Registra la primera.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection

@section('script')
  <script>
    $(document).ready(function() {
      LOADER.hideFast();
    });

    function clickEliminar(cod, titulo, versiones) {
      const titulo_seguro = $('<div>').text(titulo).html();
      confirmarConMensaje("Confirmación",
        "¿Eliminar la canción <b>" + titulo_seguro + "</b>?<br>También se borrarán sus " + versiones + " versiones (MP3), su portada y sus enlaces.",
        "warning",
        function() {
          window.location.href = '/admin/cancion/eliminar/' + cod;
        });
    }
  </script>
@endsection

@section('estilos')
  <style>
    .portada_listado {
      height: 50px;
      width: 50px;
      object-fit: cover;
      border-radius: 3px;
    }
  </style>
@endsection
