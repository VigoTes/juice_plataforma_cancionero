@extends ('Layout.Plantilla')
@section('titulo')
  Listar secciones hero
@endsection

@section('contenido')
  <div>
    <div class="pt-2">
      <div class="page-title">
        Listar secciones hero
      </div>
    </div>

    @include('Layout.MensajeEmergenteDatos')

    <div class="table-responsive my-3">
      <table class="table table-striped table-bordered table-condensed table-hover celdas_sin_padding2">
        <thead>
          <tr>
            <th class="text-center" style="width: 60px;">
              ID
            </th>
            <th class="text-center">
              Página / Sección
            </th>
            <th class="text-center">
              Código Único
            </th>
            <th class="text-center" style="width: 140px;">
              Estado
            </th>
            <th class="text-center" style="width: 80px;">
              Opciones
            </th>
          </tr>
        </thead>
        <tbody>
          @forelse ($heroes as $hero)
            <tr>
              <td class="text-center">
                {{ $hero->codSeccionHero }}
              </td>
              <td class="text-center">
                {{ $hero->nombre }}
              </td>
              <td class="text-center">
                {{ $hero->codigo_unico }}
              </td>
              <td class="text-center">
                @if ($hero->activo)
                  HABILITADO
                @else
                  INHABILITADO
                @endif
              </td>
              <td class="text-center">
                <a href="{{ route('seccion_hero.editar', $hero->codSeccionHero) }}" class="btn btn-sm btn-warning" title="Editar">
                  <i class="fas fa-pen"></i>
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td class="text-center py-4" colspan="6">No hay registros de secciones hero</td>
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
  </script>
@endsection
