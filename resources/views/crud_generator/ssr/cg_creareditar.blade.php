@extends('Layout.Plantilla')

@section('titulo')
  {{ $title }}
@endsection

@section('contenido')
  @include('Layout.MensajeEmergenteDatos')


  <form method = "POST" action = "{{ $action }}" id="form_objectname" name="form_objectname" enctype="multipart/form-data">
    <input type="hidden" name="primarykeyname" id="primarykeyname" value="{{ $objectname->primarykeyname }}">
    @csrf

    <div class="row">
      <div class="col-sm-2"></div>
      <div class="col-12 col-sm-8">

        <div class="card mx-2">
          <div class="card-header ui-sortable-handle" style="cursor: move;">
            <div class="d-flex flex-row">
              <div class="">
                <h3 class="card-title">
                  {{ $title }}
                </h3>

              </div>

            </div>
          </div>
          <div class="card-body">
            <div class="row ">

              {html_inputs_generado}

            </div>
          </div>
          <div class="card-footer d-flex">
            <div class="ml-auto ">
              <button type="button" class="btn btn-success" onclick="clickGuardar()">
                <i class='fas fa-save'></i>
                Guardar
              </button>
            </div>

          </div>
        </div>



      </div>

      <div class="col-sm-2"></div>
    </div>

    <div class="text-left">

      <a href="{{ route('routename.listar') }}" class='btn btn-info '>
        <i class="fas fa-arrow-left"></i>
        Regresar al listado
      </a>

    </div>



  </form>
@endsection
@section('script')
  <script>
    {date_config_generado}

    $(document).ready(function() {
      LOADER.hideFast()

      {js_datepicker_generado}
    });

    function clickGuardar() {
      msj = validarFormulario();
      if (msj != '') {
        alerta(msj);
        return;
      }

      confirmarConMensaje('Confirmacion', '¿Desea guardar la información?', 'warning', function() {
        document.form_objectname.submit();

      });
    }



    function validarFormulario() {

      limpiarEstilos({js_limpiar_estilos_generado})
      msj = "";

      {js_validation_generado}

      return msj;
    }
  </script>
@endsection
