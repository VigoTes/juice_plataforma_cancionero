@extends ('Layout.Plantilla')
@section('titulo')
  Listar Roles
@endsection

@php

  $comp_filtros = new App\UI\UIFiltros(false, $filtros_usados);

  $comp_filtros->añadirFiltro([
      'name' => 'codRol',
      'label' => 'COD:',
      'show_label' => true,
      'placeholder' => 'Buscar por código',
      'type' => 'text',
      'function' => 'contains',
      'options' => [],
      'options_label_field' => '',
      'options_id_field' => null,
      'size' => 'sm',
      'max_width' => '250px',
  ]);

  $comp_filtros->añadirFiltro([
      'name' => 'nombre',
      'label' => 'Nombre:',
      'show_label' => true,
      'placeholder' => 'Nombre',
      'type' => 'text',
      'function' => 'contains',
      'options' => [],
      'options_label_field' => '',
      'options_id_field' => null,
      'size' => 'sm',
      'max_width' => '250px',
  ]);

@endphp

@section('contenido')
  <div>
    <div class="">
      <div class="page-title">
        Listar Roles
      </div>
    </div>


    <div class="row my-2">
      <div class="col-12">
        <div class="text-left ">
          <a href="{{ route('rol.crear') }}" class = "btn btn-primary" style=" ">
            <i class="fas fa-plus"> </i>
            Registrar Rol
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
            <th>
              id
            </th>
            <th>
              Nombre
            </th>
            <th>
              Permisos
            </th>
            <th>
              #Usuarios
            </th>

            <th class="text-center">
              Opciones
            </th>
          </tr>
        </thead>
        <tbody>

          @forelse ($lista_roles as $rol)
            <tr>
              <td>
                {{ $rol->codRol }}
              </td>
              <td>
                {{ $rol->nombre }}
              </td>
              <td>
                @foreach ($rol->getPermisosoOtorgados() as $permiso)
                  <div class="badge badge-secondary">
                    {{ $permiso }}
                  </div>
                @endforeach
              </td>
              <td>
                {{ $rol->getCantidadUsuarios() }}
              </td>
              <td class="text-center">
                <a href="{{ route('rol.editar', $rol->codRol) }}" class="btn btn-warning ">
                  <i class="fas fa-edit"></i>
                </a>

                @if ($rol->sePuedeEliminar())
                  <button type="button" class="btn btn-danger  " onclick="clickEliminar({{ $rol->codRol }})">
                    <i class="fas fa-trash-alt"></i>
                  </button>
                @endif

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

    {{ $lista_roles->appends($filtros_usados_paginacion)->links() }}
  </div>
@endsection

@section('script')
  <script>
    $(document).ready(function() {
      LOADER.hideFast()
    });

    function clickEliminar(cod) {
      confirmarConMensaje("Confirmación", "¿Desea eliminar el Rol?", "warning", function() {
        window.location.href = '/admin/rol/eliminar/' + cod;
      });
    }
  </script>
@endsection
