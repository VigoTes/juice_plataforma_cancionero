@extends('Layout.Plantilla')

@section('titulo')
  Editar Usuario
@endsection

@section('contenido')
  @include('Layout.MensajeEmergenteDatos')


  <form method = "POST" action = "{{ route('usuario.Actualizar') }}" id="userForm" name="userForm" enctype="multipart/form-data">
    <input type="hidden" name="codUsuario" id="codUsuario" value="{{ $usuario->codUsuario }}">
    @csrf

    <div class="row">
      <div class="col-sm-2"></div>
      <div class="col-12 col-sm-8">

        <div class="card mx-2">
          <div class="card-header ui-sortable-handle" style="cursor: move;">
            <div class="d-flex flex-row">
              <div class="">
                <h3 class="card-title">
                  Actualizar datos del usuario
                </h3>

              </div>

              <div class="ml-1 mt-1">

              </div>

            </div>
          </div>
          <div class="card-body">


            <div class="row ">

              <div class="col-12 col-sm-4">
                <label for="" class="">
                  DNI:
                </label>
                <input type="text" class="form-control" id="dni" name="dni" value="{{ $usuario->dni }}">
              </div>

              <div class="col-12 col-sm-4">
                <label for="" class="">
                  Nombres:
                </label>
                <input type="text" class="form-control" id="nombres" name="nombres" value="{{ $usuario->nombres }}">
              </div>

              <div class="col-12 col-sm-4">
                <label for="" class="">
                  Apellidos:
                </label>
                <input type="text" class="form-control" id="apellidos" name="apellidos" value="{{ $usuario->apellidos }}">
              </div>



              <div class="col-12 col-sm-4">
                <label for="" class="">
                  Email:
                </label>
                <input type="text" class="form-control" id="email" name="email" value="{{ $usuario->email }}">
              </div>





              <div class="col-12 col-sm-3">
                <label for="">
                  Fecha registro:
                </label>
                <input type="text" class="form-control" value="{{ $usuario->getFechaHoraRegistro() }}" readonly>

              </div>
              <div class="col-sm-2">
                <label class="">
                  Mostrar en Listas:
                </label>
                <x-toggle-button name="mostrarEnListas" :initialValue="$usuario->mostrarEnListas" onChangeFunctionName="" setExternalValueFunctionName="" />
              </div>



              <div class="col-12 col-sm-4">
                <label class="mb-0" for="">
                  Tipo de Menú seleccionable
                </label>

                <select class="form-control" name="tipo_menu_lateral" id="tipo_menu_lateral">
                  <option value="">- Tipo de Menú -</option>
                  @foreach ($tiposMenus as $tipo => $label)
                    <option value="{{ $tipo }}" @if ($usuario->tipo_menu_lateral == $tipo) selected @endif>
                      {{ $label }}
                    </option>
                  @endforeach

                </select>
              </div>


              <div class="col-12 col-sm-4">
                <label class="mb-0" for="">
                  Rol
                </label>

                <select class="form-control" name="codRol" id="codRol">
                  <option value="">- Tipo de Menú -</option>
                  @foreach ($roles as $rol)
                    <option value="{{ $rol->codRol }}" @if ($usuario->codRol == $rol->codRol) selected @endif>
                      {{ $rol->nombre }}
                    </option>
                  @endforeach

                </select>
              </div>

            </div>
            <div class="row">






            </div>

            <div class="row my-3">
              <div class="col-12">
                <input type="checkbox" name="update_password_cb" id="update_password_cb" onclick="toggleUpdate()">
                <label for="update_password_cb" class="cursor-pointer">
                  Actualizar Contraseña
                </label>
                <input type="hidden" id="is_active_update_password" name="is_active_update_password" value="0">

              </div>
            </div>

            <div class="row hidden" id="update_password_container">



              <div class="col-12 col-sm-6">
                <label for="" class="">
                  Nueva contraseña:
                </label>
                <input type="password" class="form-control" id="new_password" name="new_password" value="">
              </div>

              <div class="col-12 col-sm-6">
                <label for="" class="">
                  Repetir nueva contraseña:
                </label>
                <input type="password" class="form-control" id="new_password_repeat" name="new_password_repeat" value="">
              </div>


            </div>


            <div class="row">
              <div class="ml-auto m-3">

                <button type="button" class="btn btn-primary" id="btnEditar"
                  data-loading-text="<i class='fa a-spinner fa-spin'></i> Registrando" onclick="clickGuardar()">
                  <i class='fas fa-save'></i>
                  Guardar
                </button>

              </div>

            </div>

          </div>
        </div>



      </div>

      <div class="col-sm-2"></div>
    </div>

    <div class="text-left">

      <a href="{{ route('usuario.listar') }}" class='btn btn-info '>
        <i class="fas fa-arrow-left"></i>
        Regresar al listado
      </a>

    </div>



  </form>
  <style>
    .grande {
      width: 100px;
      height: 40px;

    }
  </style>
@endsection
@section('script')
  <script>
    $(document).ready(function() {
      LOADER.hideFast()
    });

    function clickGuardar() {
      msj = validarFormulario();
      if (msj != '') {
        alerta(msj);
        return;
      }

      confirmarConMensaje('Confirmacion', '¿Desea guardar los cambios?', 'warning', ejecutarSubmit);
    }

    function ejecutarSubmit() {

      document.userForm.submit(); // enviamos el formulario

    }


    function validarFormulario() {
      let is_active = isActiveUpdatePassword();

      limpiarEstilos(['new_password', 'new_password_repeat', 'email', 'codRol'])
      msj = "";


      msj = validarTamañoMaximoYNulidad(msj, 'nombres', 200, 'Nombres');
      msj = validarTamañoMaximoYNulidad(msj, 'apellidos', 200, 'Apellidos');
      msj = validarTamañoMaximoYNulidad(msj, 'email', 200, 'email');
      msj = validarTamañoMaximoYNulidad(msj, 'codRol', 200, 'Rol');



      msj = validarSelect(msj, 'tipo_menu_lateral', '', 'Tipo Menu Lateral');


      if (is_active) {

        msj = validarTamañoMaximoYNulidad(msj, 'new_password', 50, 'Repetir Contraseña');
        msj = validarTamañoMaximoYNulidad(msj, 'new_password_repeat', 50, 'Repetir Contraseña');
        msj = validarContenidosIguales(msj, 'new_password', 'new_password_repeat', 'Las contraseñas deben coincidir');
      }

      return msj;
    }

    const UpdateContainer = document.getElementById('update_password_container');

    function toggleUpdate() {
      let is_active = isActiveUpdatePassword();

      if (!is_active) {
        UpdateContainer.classList.remove('hidden');
        document.getElementById('is_active_update_password').value = 1;

      } else {
        UpdateContainer.classList.add('hidden');
        document.getElementById('is_active_update_password').value = 0;
      }

    }

    function isActiveUpdatePassword() {
      return !UpdateContainer.classList.contains('hidden');

    }



    function actualizarEstado(codigo_rol) {
      var codUsuario = {{ $usuario->getId() }};
      var data = {
        codUsuario: codUsuario,
        codigo_rol: codigo_rol
      }

      let route_ = "{{ route('usuario.toggle_usuario_rol') }}";

      LOADER.showFast() //para mostrar la pantalla de carga
      $.get(route_, data, function(resp) {
        objetoRespuesta = JSON.parse(resp)
        console.log(resp)

        mostrarNotificacionSegunRespuesta(objetoRespuesta);

        LOADER.hideFast()
      });


    }
  </script>
@endsection
