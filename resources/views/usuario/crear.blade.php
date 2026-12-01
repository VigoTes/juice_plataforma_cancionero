@extends('Layout.Plantilla')

@section('titulo')
  Crear Usuario
@endsection

@section('contenido')
  <form id="frmCrearUsuario" name="frmCrearUsuario" role="form" action="{{ route('usuario.guardar') }}"
    class="form-horizontal form-groups-bordered" method="post">

    @csrf

    <div class="row pt-3">
      <div class="col-sm-1">

      </div>
      <div class="col-sm-10">

        <div class="card mx-2">
          <div class="card-header ui-sortable-handle">
            <div class="d-flex flex-row">
              <div class="">
                <h3 class="card-title">
                  <b>
                    Datos del nuevo usuario
                  </b>
                </h3>
              </div>

            </div>
          </div>
          <div class="card-body">

            <div class="row">
              <div class="col-sm-6">

                <div class="row contenedor_inicio_sesion m-1">

                  <div class="col-sm-12 text-center text-md text-bold">
                    Datos de Inicio de Sesión
                  </div>

                  <div class="col-sm-12">
                    <label for="" class="">
                      Contraseña:
                    </label>
                    <input type="password" class="form-control" id="password" name="password" value="">
                  </div>

                  <div class="col-sm-12">
                    <label for="" class="">
                      Repetir Contraseña:
                    </label>
                    <input type="password" class="form-control" id="password_repeat" name="password_repeat" value="">
                  </div>

                </div>
              </div>

              <div class="col-sm-6">
                <div class="row contenedor_inicio_sesion m-1">

                  <div class="col-12 col-sm-4">
                    <label for="" class="">
                      Email:
                    </label>
                    <input type="text" class="form-control" id="email" name="email" value="">
                  </div>

                  <div class="col-sm-6">
                    <label for="" class="">
                      DNI:
                    </label>
                    <input type="text" class="form-control" id="dni" name="dni" value="">
                  </div>

                  <div class="col-sm-6">
                    <label for="" class="">
                      Nombres:
                    </label>
                    <input type="text" class="form-control" id="nombres" name="nombres" value="">
                  </div>

                  <div class="col-sm-6">
                    <label for="" class="">
                      Apellidos:
                    </label>
                    <input type="text" class="form-control" id="apellidos" name="apellidos" value="">
                  </div>

                  <div class="col-sm-6">
                    <label class="">
                      Mostrar en Listas:
                    </label>
                    <x-toggle-button name="mostrarEnListas" :initialValue="1" onChangeFunctionName="b" setExternalValueFunctionName="a" />
                  </div>

                  <div class="col-12 col-sm-4">
                    <label class="mb-0" for="">
                      Tipo de Menú seleccionable
                    </label>

                    <select class="form-control" name="tipo_menu_lateral" id="tipo_menu_lateral">
                      <option value="">- Tipo de Menú -</option>
                      @foreach ($tiposMenus as $tipo => $label)
                        <option value="{{ $tipo }}">
                          {{ $label }}
                        </option>
                      @endforeach

                    </select>
                  </div>

                </div>

              </div>
            </div>

            <div class="row mt-3">

              <div class="col-12 col-sm-4">
                <label class="mb-0" for="codRol">
                  Rol
                </label>

                <select class="form-control" name="codRol" id="codRol">
                  <option value="">- Seleccione un rol -</option>
                  @foreach ($roles as $rol)
                    <option value="{{ $rol->codRol }}">
                      {{ $rol->nombre }}
                    </option>
                  @endforeach
                </select>
              </div>

            </div>

          </div>

        </div>
      </div>
      <div class="col-sm-1"></div>

    </div>

    <div class="row">
      <div class="col-sm-6">
        <div class="text-left">

          <a href="{{ route('usuario.listar') }}" class='btn btn-info'>
            <i class="fas fa-arrow-left"></i>
            Regresar al Menú
          </a>

        </div>
      </div>
      <div class="col-sm-6 text-right ">

        <button type="button" class="btn btn-primary" onclick="clickGuardar()">
          <i class='fas fa-save'></i>
          Registrar
        </button>

      </div>

    </div>

  </form>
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

      confirmarConMensaje('Confirmacion', '¿Desea crear el usuario?', 'warning', ejecutarSubmit);
    }

    function ejecutarSubmit() {

      document.frmCrearUsuario.submit(); // enviamos el formulario

    }


    function validarFormulario() {

      limpiarEstilos(['password', 'password_repeat', 'dni', 'nombres', 'apellidos', 'tipo_menu_lateral', 'email', 'codRol'])
      msj = "";


      msj = validarTamañoExacto(msj, 'dni', 8, 'DNI');

      msj = validarTamañoMaximoYNulidad(msj, 'nombres', 200, 'Nombres');
      msj = validarTamañoMaximoYNulidad(msj, 'apellidos', 200, 'Apellidos');
      msj = validarTamañoMaximoYNulidad(msj, 'email', 200, 'email');



      msj = validarTamañoMaximoYNulidad(msj, 'password', 50, 'Repetir Contraseña');
      msj = validarTamañoMaximoYNulidad(msj, 'password_repeat', 50, 'Repetir Contraseña');
      msj = validarContenidosIguales(msj, 'password', 'password_repeat', 'Las contraseñas deben coincidir');


      msj = validarSelect(msj, 'tipo_menu_lateral', '', 'Tipo Menu Lateral');
      msj = validarSelect(msj, 'codRol', '', 'Rol');


      return msj;
    }
  </script>
@endsection
@section('estilos')
  <style>
    .contenedor_inicio_sesion {
      background-color: #f0f0f0ed;
      border-radius: 5px;
      padding: 15px;
    }
  </style>
@endsection
