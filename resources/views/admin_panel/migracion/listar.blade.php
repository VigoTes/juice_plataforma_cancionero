@extends('Layout.Plantilla')
@section('titulo')
  Flujograma
@endsection

@section('contenido')
  @include('Layout.MensajeEmergenteDatos')

  <div class="row p-2">

    <div class="col-12 col-sm-6">
      <div class="">
        <div class="page-title">
          HAZ UNA COPIA DE SEGURIDAD DIEGO
        </div>
      </div>
    </div>
    <div class="col-12 col-sm-6">

      <label class="mb-0 fontSize9">
        Commit desplegado actual:
      </label>

      <div class="" id="resumen_commit">

      </div>





    </div>

    <div class="col-12">
      <div class="d-flex">
        <label for="">
          Log de migraciones:
        </label>
        <button class="ml-auto btn btn-sm btn-primary m-2" onclick="correrMigraciones()">
          Correr migraciones pendientes
        </button>
      </div>


      <textarea readonly id="consola" class="consola" cols="70" rows="13"></textarea>
    </div>



    <div class="col-12">
      <h1>
        Migraciones Existentes como archivo y DB
      </h1>


      <div id="ContenedorTablaMigraciones">

      </div>



    </div>
  </div>
@endsection

@section('script')
  <script>
    const Consola = document.getElementById('consola');
    const ContenedorTablaMigraciones = document.getElementById('ContenedorTablaMigraciones');



    $(document).ready(function() {

      setInterval(() => {
        actualizar_estado_deploy();
      }, 1000);

      recargarTablaMigraciones().then(() => {
        LOADER.hideFast()

      });


    });

    async function recargarTablaMigraciones() {
      let rute = "{{ route('migraciones.inv_listar') }}";
      let html = await $.get(rute).promise();
      ContenedorTablaMigraciones.innerHTML = html;

    }

    function correrMigraciones() {
      LOADER.showFast()
      let rut = "{{ route('db.correr_migraciones') }}";
      $.get(rut, function(data) {
        LOADER.hideFast()
        objetoRespuesta = JSON.parse(data);
        Consola.value = objetoRespuesta.datos;
        alertaMensaje(objetoRespuesta.titulo, objetoRespuesta.mensaje, objetoRespuesta.tipoWarning);

      });
      recargarTablaMigraciones();

    }


    function actualizar_estado_deploy() {
      const ruta = "/admin/migraciones/get_actual_commit";

      $.get(ruta, function(data) {
        LOADER.hideFast();
        console.log(data);

        const short = data.short;
        const message = data.message;
        const tiempo_transcurrido = data.tiempo_transcurrido;

        const rgb = seedToColor(short);


        const str = short + " - " + message + " (" + tiempo_transcurrido + ")";
        document.getElementById('resumen_commit').innerHTML = str;

        document.getElementById('resumen_commit').style.backgroundColor = rgb;

      });

    }




    /**
     * Convierte una seed (string) a un color RGB.
     * Sin operadores bitwise — compatible con Blade y cualquier template engine.
     *
     * @param { string } seed
     * @returns  r: number, g: number, b: number, hex: string
     */
    function seedToColor(seed) {

      function hashChannel(str, salt) {
        let n = salt;
        for (let i = 0; i < str.length; i++) {
          n += str.charCodeAt(i) * (i + 1);
        }
        // sin() dispersa bien; tomamos solo la parte fraccionaria
        return Math.abs(Math.sin(n * 127.1 + 311.7) * 43758.5453) % 1;
      }

      const r = Math.floor(hashChannel(seed, 1) * 256);
      const g = Math.floor(hashChannel(seed, 2000) * 256);
      const b = Math.floor(hashChannel(seed, 5000) * 256);

      const hex = "#" + [r, g, b]
        .map(v => v.toString(16).padStart(2, "0"))
        .join("");

      return "rgb(" + r + "," + g + "," + b + ",0.4)";
    }
  </script>
@endsection

@section('estilos')
  <style>
    .card-body>.btn {
      margin: 3px;
    }


    .consola {
      background-color: black;
      color: White;
      width: 100%;
      padding: 0.375rem 0.75rem;
    }

    .consola:focus {
      background-color: black;
      color: White;
    }

    #resumen_commit {}
  </style>
@endsection
