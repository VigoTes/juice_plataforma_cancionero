@extends('Layout.Plantilla')
@section('titulo')
  Flujograma
@endsection

@section('contenido')
  @include('Layout.MensajeEmergenteDatos')
  <div class="py-3">
    <div class="page-title">

      Bienvenido

    </div>

  </div>



  <div class="row mt-1">
    <div class="col">
      <div class="card">
        <div class="card-header">
          <b>
            Servicios
          </b>
        </div>
        <div class="card-body">





          <a href="{{ route('request_log.listar') }}" class="btn btn-primary">
            Visitas
            <i class="fas list"></i>
          </a>



          <a href="{{ route('error_sistema.listar') }}" class="btn btn-primary">
            Historial de Errores
          </a>
          <a href="{{ route('logeo_historial.listar') }}" class="btn btn-primary">
            Historial de Logeos
          </a>


          <a href="{{ route('parametro_sistema.listar') }}" class="btn btn-primary">
            Parametros
          </a>

          <a href="{{ route('jobs.listar') }}" class="btn btn-primary">
            JOBS
          </a>

          <a href="{{ route('migraciones.listar') }}" class="btn btn-primary">
            Migraciones
          </a>

          <a href="{{ route('archivo_general.listar') }}" class="btn btn-primary">
            Archivo General
          </a>

          <a href="{{ route('admin_panel.ver_php_info') }}" class="btn btn-primary">
            PHP INFO
          </a>

          <a href="{{ route('admin_panel.analizar_laravel_log') }}" class="btn btn-success">
            Analizar laravel.log para SQL
          </a>

          <a href="{{ route('admin_panel.verificador_integridad') }}" class="btn btn-success">
            Verificar integridad BD
          </a>
          <a href="{{ route('admin_panel.crons') }}" class="btn btn-success">
            Crons
            <i class="fas fa-clock"></i>
          </a>

        </div>
      </div>
    </div>
  </div>





  <div class="row mt-1">
    <div class="col">
      <div class="card">
        <div class="card-header">
          <b>
            Almacenamiento
          </b>
        </div>
        <div class="card-body">

          <div class="row">

            <div class="col-12 col-sm-2">
              <label class="mb-0">
                Espacio total disponible
              </label>
              <div>
                {{ $tamaño_disponible }} GB
              </div>
            </div>

            <div class="col-12 col-sm-2">
              <label class="mb-0">
                SUM archivo_general
              </label>
              <div>
                {{ $f->limitarNumero2Decimales($tamaño_archivos) }} GB
              </div>
            </div>

            <div class="col-12 col-sm-2">
              <div class="d-flex flex-row">
                <label class="mb-0">
                  Espacio total ocupado
                </label>
                @include('ComponentesUI.async_button_html', [
                    'name' => 'calcular_espacio_real',
                    'label' => 'Recalcular',
                    'icon' => 'fas fa-sync',
                    'button_class' => 'btn btn-success btn-xs',
                    'async_function_name' => 'calcular_espacio_real',
                ])

              </div>
              <div id="container_espacio_real">

              </div>
            </div>



            <div class="col-12 col-sm-2">
              <label class="mb-0">
                % Usado Real
              </label>
              <div id="porcentaje_usado_real">

              </div>
            </div>



            <div class="col-12 col-sm-2">

              <div id="grafico">
                <div id="grafico_uso" style="      width: 0px;">

                </div>

              </div>
            </div>


          </div>


        </div>
      </div>
    </div>
  </div>
  @csrf




  <div class="row">

    @php
      $logs = ['maraclog.log', 'procesamiento_pj.log', 'vision_ai.log'];
    @endphp

    <div class="col-sm-4">
      <div class="card">
        <div class="card-header">
          <b>
            LOGS
          </b>

        </div>
        <div class="card-body p-0">

          <table class="table table-sm table-hover table-bordered">
            <thead class="thead-dark">
              <tr>
                <th>
                  Nombre log
                </th>
                <th>
                  Opciones
                </th>
              </tr>
            </thead>
            <tbody>
              @foreach ($logs as $log)
                <tr>
                  <td>
                    {{ $log }}
                  </td>
                  <td class="text-center">

                    <a href="{{ route('admin_panel.get_log', $log) }}" class="btn btn-primary btn-sm" target="_blank">
                      <i class="fas fa-eye"></i>
                    </a>

                    <button onclick="clickEliminarLog('{{ $log }}')" class="btn btn-danger btn-sm">
                      <i class="fas fa-trash"></i>
                    </button>
                  </td>

                </tr>
              @endforeach


            </tbody>
          </table>



        </div>
      </div>
    </div>


    <div class="col-sm-6">
      <div class="card">
        <div class="card-header font-weight-bold">
          Procesamiento de BD Rucs
        </div>
        <div class="card-body p-0">

          <table class="table table-sm table-hover table-bordered">
            <thead class="thead-dark">
              <tr>
                <th>
                  Operación
                </th>
                <th>
                  Carga
                </th>
                <th>
                  Opciones
                </th>
              </tr>
            </thead>
            <tbody>

              <tr>
                <td>
                  Descargar BD Zipeada
                </td>
                <td class="text-center">
                  @include('ComponentesUI.loading_bar', [
                      'seccion' => 'html',
                      'time_ms' => 40000,
                      'name' => 'paso_descarga',
                  ])
                </td>
                <td class="text-center">

                  <button onclick="ejecutarDescarga()" class="btn btn-success btn-sm">
                    <i class="fas fa-play"></i>
                  </button>
                </td>
              </tr>

              <tr>
                <td>
                  Descomprimir BD
                </td>
                <td class="text-center">
                  @include('ComponentesUI.loading_bar', [
                      'seccion' => 'html',
                      'time_ms' => 8000,
                      'name' => 'paso_descomprimir',
                  ])
                </td>
                <td class="text-center">

                  <button onclick="ejecutar_descomprimir()" class="btn btn-success btn-sm">
                    <i class="fas fa-play"></i>
                  </button>
                </td>
              </tr>
              <tr>
                <td>
                  Leer archivo e ingresar bd
                </td>
                <td class="text-center">
                  @include('ComponentesUI.loading_bar', [
                      'seccion' => 'html',
                      'time_ms' => 70000,
                      'name' => 'paso_leer_archivo',
                  ])
                </td>
                <td class="text-center">

                  <button onclick="ejecutar_leer_archivo()" class="btn btn-success btn-sm">
                    <i class="fas fa-play"></i>
                  </button>
                </td>
              </tr>
              <tr>
                <td>
                  Indexar
                </td>
                <td class="text-center">
                  @include('ComponentesUI.loading_bar', [
                      'seccion' => 'html',
                      'time_ms' => 45000,
                      'name' => 'paso_indexar',
                  ])
                </td>
                <td class="text-center">

                  <button onclick="ejecutar_indexar()" class="btn btn-success btn-sm">
                    <i class="fas fa-play"></i>
                  </button>
                </td>
              </tr>


            </tbody>
          </table>


        </div>
      </div>
    </div>


  </div>
@endsection

@section('script')
  <script>
    const ActualizarAutomaticamente = {{ $actualizar_automaticamente ? 'true' : 'false' }};


    $(document).ready(function() {
      if (ActualizarAutomaticamente) {
        calcular_espacio_real();
      }
      LOADER.hideFast()
    });







    function clickEliminarLog(nombre_log) {
      confirmarConMensaje("Confirmación", "¿Desea eliminar el log " + nombre_log + "?", "warning", function() {
        ruta = "/admin_panel/delete_log/" + nombre_log;
        LOADER.showFast()
        $.get(ruta, function(data) {
          LOADER.hideFast()
          objetoRespuesta = JSON.parse(data);
          alertaMensaje(objetoRespuesta.titulo, objetoRespuesta.mensaje, objetoRespuesta.tipoWarning);
        });

      });

    }



    function testearPOST() {
      document.formTestearPost.submit();
    }
  </script>
  <script>
    async function ejecutarDescarga() {
      const ruta = "/padron_ruc/descargar";
      iniciar_animacion('paso_descarga')
      const resp_str = await $.get(ruta).promise();
      const resp = JSON.parse(resp_str);
      mostrarNotificacionSegunRespuesta(resp);
      detener_animacion('paso_descarga')

    }





    async function ejecutar_descomprimir() {
      const ruta = "/padron_ruc/descomprimir";
      iniciar_animacion('paso_descomprimir')
      const resp_str = await $.get(ruta).promise();
      const resp = JSON.parse(resp_str);
      mostrarNotificacionSegunRespuesta(resp);
      detener_animacion('paso_descomprimir')
    }

    async function ejecutar_leer_archivo() {
      const ruta = "/padron_ruc/leer_archivo";
      iniciar_animacion('paso_leer_archivo')
      const resp_str = await $.get(ruta).promise();
      const resp = JSON.parse(resp_str);
      mostrarNotificacionSegunRespuesta(resp);
      detener_animacion('paso_leer_archivo')
    }

    async function ejecutar_indexar() {
      const ruta = "/padron_ruc/indexar";
      iniciar_animacion('paso_indexar')
      const resp_str = await $.get(ruta).promise();
      const resp = JSON.parse(resp_str);
      mostrarNotificacionSegunRespuesta(resp);
      detener_animacion('paso_indexar')
    }
  </script>
  <script>
    async function calcular_espacio_real() {
      const ruta = "{{ route('admin_panel.get_peso_total') }}";
      const resp = await $.get(ruta).promise();
      console.log("resp", resp);

      const porcentaje_usado = resp.porcentaje_usado;

      document.getElementById('container_espacio_real').innerHTML = resp.total_usado_gb;
      document.getElementById('porcentaje_usado_real').innerHTML = porcentaje_usado + "%";

      const grafico_uso = document.getElementById('grafico_uso');
      grafico_uso.style.width = porcentaje_usado + "%";
    }
  </script>
@endsection

@section('estilos')
  <style>
    .card-body>.btn {
      margin: 3px;
    }

    #grafico {
      height: 100%;
      outline: 1px solid blue;
    }

    #grafico_uso {
      height: 100%;
      background-color: #7da6ff;

    }
  </style>
@endsection
