@extends ('Layout.Plantilla')
@section('titulo')
  Listar usuarios
@endsection



@section('contenido')
  <div>
    <div class="p-1">
      <div class="page-title">
        Listar usuarios
      </div>
    </div>


    <div class="row">
      <div class="text-left m-2">
        <a href="{{ route('usuario.crear') }}" class = "btn btn-primary" style=" ">
          <i class="fas fa-plus"> </i>
          Registrar usuario
        </a>
      </div>
      <div class="col-md-10">

      </div>
    </div>

    @include('Layout.MensajeEmergenteDatos')

    <div class="row">
      <div class="col-12">
        {{ $comp_filtros->render() }}
      </div>
    </div>

    <div class="table-container mt-2">

      <table class="table table-sm table-hover">
        <thead class="thead-dark">
          <tr>
            <th>
              COD
            </th>
            <th>
              Email
            </th>
            <th>
              Nombres
            </th>
            <th>
              Apellidos
            </th>
            <th>
              DNI
            </th>
            <th>
              Roles
            </th>

            <th>
              Mostrar en listas
            </th>
            @if ($logeado->puede(Permiso::Usuario_AccesoRapido))
              <th class="text-center">
                Acceso Rápido
              </th>
            @endif
            <th>
              Opciones
            </th>
          </tr>
        </thead>
        <tbody>

          @foreach ($usuarios as $user)
            <tr style="background-color:{{ $user->getColorSegunActivo() }}">
              <td>
                {{ $user->codUsuario }}
              </td>
              <td>
                {{ $user->email }}
              </td>
              <td>
                {{ $user->nombres }}
              </td>
              <td>
                {{ $user->apellidos }}
              </td>

              <td>
                {{ $user->dni }}
              </td>
              <td>
                {{ $user->getRol()->nombre }}
                @if ($logeado->puede(Permiso::Rol_Gestionar))
                  <a href="{{ route('rol.editar', $user->codRol) }}" class="btn btn-warning btn-xs" target="_blank">
                    <i class="fas fa-pen"></i>
                  </a>
                @endif

              </td>

              <td>
                {{ $user->getMostrarListasString() }}
              </td>
              @if ($logeado->puede(Permiso::Usuario_AccesoRapido))
                <td class="text-center">

                  @if ($user->accesoRapidoActivado())
                    <button class="btn btn-primary btn-sm" type="button" onclick="clickDesactivarAccesoRapido({{ $user->codUsuario }})">
                      Desactivar
                      <i class="fas fa-key"></i>
                    </button>
                  @else
                    <button class="btn btn-success btn-sm" type="button" onclick="clickActivarAccesoRapido({{ $user->codUsuario }})">
                      Activar
                      <i class="fas fa-key"></i>
                    </button>
                  @endif
                </td>
              @endif
              <td>
                <a href="{{ route('usuario.editar', $user->codUsuario) }}" class="btn btn-warning btn-sm ">
                  <i class="fas fa-edit"></i>
                </a>


                @if ($user->estaActivo())
                  <button type="button" class="btn btn-danger btn-sm  " onclick="clickCesarUsuario({{ $user->codUsuario }})">
                    <i class="fas fa-trash-alt"></i>
                  </button>
                @else
                  <button type="button" class="btn btn-info btn-sm  " onclick="clickReactivarUsuario({{ $user->codUsuario }})">
                    <i class="fas fa-thumbs-up"></i>
                  </button>
                @endif

              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $usuarios->appends($filtros_usados_paginacion)->links() }}
  </div>
@endsection

@section('script')
  <script>
    $(document).ready(function() {
      LOADER.hideFast()

    });


    codUsuarioACesar = 0;

    function clickCesarUsuario(codUsuario) {
      codUsuarioACesar = codUsuario;
      confirmarConMensaje("Confirmación", "¿Desea Cesar el usuario?", "warning", function() {
        window.location.href = '/admin/usuario/' + codUsuarioACesar + '/cesar';
      });
    }

    function clickReactivarUsuario(codUsuario) {
      codUsuarioAReactivar = codUsuario;
      confirmarConMensaje("Confirmación", "¿Desea Reactivar el usuario?", "warning", function() {
        window.location.href = '/admin/usuario/' + codUsuarioAReactivar + '/reactivar';
      });


    }

    function clickActivarAccesoRapido(codUsuario) {
      confirmarConMensaje("Confirmación", "¿Desea activar el acceso administrativo a la cuenta?", "warning", function() {
        window.location.href = '/admin/usuario/activar_acceso_rapido/' + codUsuario;
      });

    }

    function clickDesactivarAccesoRapido(codUsuario) {
      confirmarConMensaje("Confirmación", "¿Desea desactivar el acceso administrativo a la cuenta?", "warning", function() {
        window.location.href = '/admin/usuario/desactivar_acceso_rapido/' + codUsuario;
      });
    }
  </script>
@endsection
