@extends('Layout.Plantilla')
@section('titulo')
  Mis Datos
@endsection



@section('contenido')
  <div class="py-2">
    <div class="page-title">
      Mis datos personales
    </div>

  </div>


  @include('Layout.MensajeEmergenteDatos')


  <div class="row">

    <div class="col-sm-8">
      <div class="card">
        <div class="card-header">
          <b>
            Mis Datos Personales
          </b>
        </div>
        <div class="card-body">
          <form id="frmUsuario" name="frmUsuario" role="form" action="{{ route('perfil.actualizar_mis_datos') }}" method="post"
            enctype="multipart/form-data">
            @csrf

            <div class="row">

              <div class="col-12 text-center mb-3">
                <img src="{{ $usuario->getUrlFotoPerfil() }}" class="foto_perfil grande" alt="Foto de perfil">
              </div>


              <div class="col-sm-6">
                <label class="mb-0" style="">Nombres:</label>
                <input type="text" class="form-control" id="nombres" name="nombres" placeholder="Nombres..."
                  value="{{ $usuario->nombres }}" readonly>

              </div>

              <div class="col-sm-6">
                <label class="mb-0" style="">Apellidos:</label>

                <input type="text" class="form-control" id="apellidos" name="apellidos" placeholder="Apellidos..."
                  value="{{ $usuario->apellidos }}" readonly>

              </div>



              <div class="col-sm-6">
                <label class="mb-0" style="">DNI:</label>

                <input type="number" class="form-control" id="DNI" name="DNI" placeholder="DNI..." value="{{ $usuario->dni }}"
                  readonly>

              </div>






            </div>

            <div class="row mt-3">
              <div class="col-12">
                <input type="checkbox" name="update_password_cb" id="update_password_cb" onclick="toggleUpdate()">
                <label for="update_password_cb" class="cursor-pointer">
                  Actualizar Contraseña
                </label>
                <input type="hidden" id="is_active_update_password" name="is_active_update_password" value="0">

              </div>
            </div>

            <div class="row hidden" id="update_password_container">

              <div class="col-12 col-sm-12">
                <label for="" class="mb-0">
                  Contraseña Actual:
                </label>
                <input type="password" class="form-control" id="password_actual" name="password_actual" value="">
              </div>


              <div class="col-12 col-sm-6">
                <label for="" class="mb-0">
                  Nueva contraseña:
                </label>
                <input type="password" class="form-control" id="new_password" name="new_password" value="">
              </div>

              <div class="col-12 col-sm-6">
                <label for="" class="mb-0">
                  Repetir nueva contraseña:
                </label>
                <input type="password" class="form-control" id="new_password_repeat" name="new_password_repeat" value="">
              </div>


            </div>


          </form>
        </div>
        <div class="card-footer text-right">
          <button type="button" class="btn btn-success" onclick="validarForm()">

            Guardar
            <i class='fas fa-save'></i>
          </button>

        </div>
      </div>












    </div>
    <div class="col-sm-4">

      <div class="card">
        <div class="card-header font-weight-bold">
          Rol: {{ $usuario->getRol()->nombre }}
        </div>
        <div class="card-body p-0">

          <table class="table table-sm table-hover table-bordered">
            <thead class="thead-dark">
              <tr>
                <th>
                  Permiso
                </th>
                <th>
                  Descripción del permiso
                </th>

              </tr>
            </thead>
            <tbody>
              @foreach ($usuario->getPermisosArray() as $code_permiso)
                <tr>
                  <td>
                    {{ $code_permiso }}
                  </td>
                  <td>
                    {{ $labels_permisos[$code_permiso] ?? $code_permiso }}
                  </td>
                </tr>
              @endforeach

            </tbody>


          </table>

        </div>

      </div>


    </div>

  </div>
@endsection
@section('script')
  <script>
    $(document).ready(function() {


      LOADER.hideFast()
    });


    function validarFormulario() {
      let is_active = isActiveUpdatePassword();
      limpiarEstilos(['password_actual', 'new_password', 'new_password_repeat']);

      msj = "";
      if (is_active) {
        msj = validarTamañoMaximoYNulidad(msj, 'password_actual', 300, 'Contraseña Actual');
        msj = validarTamañoMaximoYNulidad(msj, 'new_password', 300, 'Nueva Contraseña');
        msj = validarTamañoMaximoYNulidad(msj, 'new_password_repeat', 300, 'Repetir nueva contraseña');

        msj = validarContenidosIguales(msj, "new_password", 'new_password_repeat', "Las contraseñas deben coincidir");
      }

      return msj;
    }

    function validarForm() {
      msj = validarFormulario();
      if (msj != '') {
        alerta(msj);
        return;
      }
      confirmarConMensaje('Confirmacion', '¿Seguro de guardar los cambios de los datos personales?', 'warning',
        ejecutarSubmit);
    }

    function ejecutarSubmit() {
      document.frmUsuario.submit(); // enviamos el formulario
    }

    const UpdateContainer = document.getElementById('update_password_container');
    const InputIsActivePassword = document.getElementById('is_active_update_password');

    function toggleUpdate() {
      let is_active = isActiveUpdatePassword();

      if (!is_active) {
        UpdateContainer.classList.remove('hidden');
        InputIsActivePassword.value = 1;

      } else {
        UpdateContainer.classList.add('hidden');
        InputIsActivePassword.value = 0;
      }
    }

    function isActiveUpdatePassword() {
      return !UpdateContainer.classList.contains('hidden');
    }





  </script>
@endsection
