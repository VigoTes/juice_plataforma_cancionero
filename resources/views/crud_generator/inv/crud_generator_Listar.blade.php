@extends ('Layout.Plantilla')
@section('titulo')
  Listar labelplural
@endsection

@section('contenido')
  <div>
    <div class="pt-2">
      <div class="page-title">
        Listar labelplural
      </div>
    </div>

    <div class="d-flex my-3">

      <button class="btn btn-primary" type="button" onclick="clickNuevamodelname()">
        adjectivegenero labelsingular
      </button>
    </div>

    <div class="" id="container_objectname">
      @include('viewfoldername.inv_listar')
    </div>



  </div>
@endsection

@section('script')
  <script>
    $(document).ready(function() {
      LOADER.hideFast()
    });



    function recargarInvocables() {
      var ruta = "/routename/Inv_Listar";
      invocarHtmlEnID_async(ruta, "container_objectname");
    }


    function clickEliminarmodelname(primarykeyname, nombre) {
      primarykeyname = primarykeyname;

      confirmarConMensaje("Confirmación", "¿Desea eliminar articlegenero objectname \"" + nombre + "\"?", 'warning',
        async function() {

          LOADER.showFast()
          var ruta = "/routename/eliminar/" + primarykeyname;
          var data = await $.get(ruta).promise();
          objetoRespuesta = JSON.parse(data);

          mostrarNotificacion(objetoRespuesta.tipoWarning, objetoRespuesta.mensaje);

          recargarInvocables();

          LOADER.hideFast()
        });


    }




    function clickNuevamodelname() {

      clickEditarmodelname(0);
    }

    async function clickEditarmodelname(primarykeyname) {
      ModalInvocable.limpiar();

      var ruta = "/routename/inv_form/" + primarykeyname;
      LOADER.showFast()
      await ModalInvocable.invocar(ruta);

      LOADER.hideFast()
      ModalInvocable.show();
    }


    function clickGuardarmodelname() {
      msj = validarFormmodelname();
      if (msj != "") {
        alerta(msj)
        return;
      }

      let data_form = getObjetoDatosSegunForm('forminvocablename');


      datosAEnviar = {
        ...data_form,

        _token: '{{ csrf_token() }}'
      };

      ruta = "{{ route('routename.GuardarActualizar') }}";

      LOADER.showFast()
      $.post(ruta, datosAEnviar, function(dataRecibida) {

        objetoRespuesta = JSON.parse(dataRecibida);
        console.log('objetoRespuesta:', objetoRespuesta);

        mostrarNotificacion(objetoRespuesta.tipoWarning, objetoRespuesta.mensaje);

        if (objetoRespuesta.ok == '1') {
          ModalInvocable.hide();
        }
        recargarInvocables();
        LOADER.hideFast()
      });
    }

    function validarFormmodelname() {
      limpiarEstilos(['inv_nombre'])
      msj = "";

      msj = validarTamañoMaximoYNulidad(msj, 'inv_nombre', 100, "Nombre")



      return msj;
    }
  </script>
@endsection

@section('estilos')
  <style>
    .primarykeyname {
      margin-right: auto;
      margin-left: 7px;
      font-weight: bold;
      color: #d7d7d7;
    }
  </style>
@endsection
