@extends('Layout.Plantilla')
@section('titulo')
  Mis Preferencias
@endsection



@section('contenido')
  <div class="py-2">
    <div class="page-title">
      Mis preferencias
    </div>

  </div>


  @include('Layout.MensajeEmergenteDatos')


  <div class="row">

    <div class="col-sm-8">


      <div class="card">
        <div class="card-header">
          <b>
            Preferencias del sistema
          </b>
        </div>
        <div class="card-body">
          <form id="formPreferencias" name="formPreferencias" role="form" action="{{ route('perfil.preferencias.actualizar') }}"
            method="post" enctype="multipart/form-data">
            @csrf

            <div class="row">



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


                <div class="explicacion">
                  Determina si el menú lateral izquierdo se renderiza por Módulos a los que tiene acceso o por Roles.
                </div>


              </div>





              <div class="col-12 col-sm-4">
                <label class="mb-0" for="">
                  Activar modo oscuro
                </label>

                @include('ComponentesUI.marac_toggle', [
                    'seccion' => 'html',
                    'name' => 'activar_modo_oscuro',
                    'initial_int_value' => $usuario->activar_modo_oscuro,
                ])

                <div class="explicacion">
                  Determina si el todo el sistema se muestra en modo oscuro.
                </div>


              </div>



            </div>


          </form>
        </div>
        <div class="card-footer d-flex justify-content-end ">
          <button type="button" class="btn btn-success" onclick="validarForm()">

            Guardar
            <i class='fas fa-save'></i>
          </button>
        </div>
      </div>




    </div>


  </div>
@endsection
@section('script')
  <script type="text/javascript">
    $(document).ready(function() {

      LOADER.hideFast()
    });


    function validarFormulario() {


      limpiarEstilos(['tipo_menu_lateral']);

      msj = "";


      msj = validarSelect(msj, 'tipo_menu_lateral', "", 'Tipo Menú Lateral');


      return msj;
    }

    function validarForm() {
      msj = validarFormulario();
      if (msj != '') {
        alerta(msj);
        return;
      }
      confirmarConMensaje('Confirmacion', '¿Seguro de guardar los cambios de la preferencia?', 'warning', ejecutarSubmit);
    }

    function ejecutarSubmit() {

      document.formPreferencias.submit(); // enviamos el formulario

    }
  </script>
@endsection

@section('estilos')
  <style>
    .explicacion {
      font-size: 9pt;
      line-height: 10pt;
      text-align: justify;
      padding-left: 8px;
      padding-bottom: 5px;
      padding-right: 8px;
      color: #606060;
      padding-top: 5px;
      background-color: whitesmoke;
      border-radius: 5px;
      outline: 1px solid #d6cfff;
      margin-top: 5px;
    }
  </style>
@endsection
