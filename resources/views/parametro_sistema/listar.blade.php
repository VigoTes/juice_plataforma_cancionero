@extends('Layout.Plantilla')

@section('titulo')
  Listar Parámetros del sistema
@endsection

@section('contenido')
  <style>
    .parametro_descripcion {
      max-width: 200px;
    }
  </style>
  <div class="">



    <div class="row">

      <div class="col-12 col-sm-10">

        <div class="">
          <div class="page-title">
            Parametros del sistema
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-2">
        <button class="btn btn-primary btn-sm" onclick="clickGenerarFaltantes()">
          <i class="fas fa-plus"></i>
          Generar faltantes
        </button>
      </div>



      <div class="col-md-10">

      </div>
    </div>
    @include('Layout.MensajeEmergenteDatos')

    <div id="contenedor" class="">
      @include('parametro_sistema.inv_listar')
    </div>



  </div>
@endsection

@section('script')
  <script>
    $(document).ready(function() {
      LOADER.hideFast()
      actualizarTabla();
    });


    function actualizarTabla() {
      invocarHtmlEnID("{{ route('parametro_sistema.inv_listar') }}", 'contenedor')
    }


    function updateValueParameterFromToggle(checkbox) {
      const InputValor = document.getElementById('valor');

      if (checkbox.checked) {
        InputValor.value = "true";
      } else {
        InputValor.value = "false";
      }
    }

    function updateValueParameter(value) {
      const InputValor = document.getElementById('valor');

      InputValor.value = value;
    }




    async function invocarModalParametro(codigo) {

      ModalInvocable.limpiar();

      var ruta = "/parametro_sistema/inv_form/" + codigo;
      LOADER.showFast()
      await ModalInvocable.invocar(ruta);
      LOADER.hideFast()
      ModalInvocable.show();

    }




    function clickGuardarNuevoParametro() {

      msjError = validarFormParametro();
      if (msjError != "") {
        alerta(msjError);
        return;
      }
      let data = getObjetoDatosSegunForm('form_parametro');
      data = {
        _token: '{{ csrf_token() }}',
        ...data
      }

      ruta = "{{ route('parametro_sistema.guardar_y_actualizar') }}";

      $.post(ruta, data, function(dataRecibida) {
        console.log('DATA RECIBIDA:');
        console.log(dataRecibida);

        objetoRespuesta = JSON.parse(dataRecibida);
        alertaMensaje(objetoRespuesta.titulo, objetoRespuesta.mensaje, objetoRespuesta.tipoWarning);

        actualizarTabla();

      });

      ModalInvocable.hide();
      ModalInvocable.limpiar();
    }


    function validarFormParametro() {
      msjError = "";
      msjError = validarTamañoMaximoYNulidad(msjError, 'codigo', 200, 'codigo');
      msjError = validarTamañoMaximoYNulidad(msjError, 'valor', 1000, 'Valor');

      return msjError;
    }


    function clickEditarParametro(codigo) {
      console.log("codigo", codigo);
      invocarModalParametro(codigo);
    }



    function clickEliminarParametro(codigo) {


      confirmarConMensaje('Confirmación', '¿Seguro de eliminar el parámetro "' + codigo + '" ?', 'warning', function() {
        let ruta = "/admin/parametro_sistema/eliminar/" + codigo;
        $.get(ruta, function(dataRecibida) {
          console.log('DATA RECIBIDA:');
          console.log(dataRecibida);

          objetoRespuesta = JSON.parse(dataRecibida);
          alertaMensaje(objetoRespuesta.titulo, objetoRespuesta.mensaje, objetoRespuesta.tipoWarning);
          actualizarTabla();
        });
      });

    }

    function clickGenerarFaltantes() {
      let ruta = "{{ route('parametro_sistema.generar_faltantes') }}";
      LOADER.showFast()
      $.get(ruta, function(dataRecibida) {

        objetoRespuesta = JSON.parse(dataRecibida);
        console.log(objetoRespuesta);

        alertaMensaje(objetoRespuesta.titulo, objetoRespuesta.mensaje, objetoRespuesta.tipoWarning);
        actualizarTabla();
        LOADER.hideFast()
      });
    }
  </script>
@endsection
@section('estilos')
  <style>
    .mostrador-valor {
      background-color: #e3e3e3;
      border: 0px;
      border-radius: 5px;
      font-size: 9pt;
      min-width: 180px;
      outline: 0;
    }

    #input_value_boolean {
      width: 20px;
      height: 20px;

    }

    .bool_state {
      width: 100%;
      border-radius: 5px;
      padding: 0px 5px;
      text-align: center;
      text-transform: uppercase;
    }

    .bool_state.true {
      background-color: #00a600;
      color: white;
    }

    .bool_state.false {
      background-color: #6c6c6c;
      color: white;
    }

    .param-description {
      font-size: 10pt;
      line-height: 10pt;
    }
  </style>
@endsection
