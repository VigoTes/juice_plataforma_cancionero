@extends ('Layout.Plantilla')
@section('titulo')
  Crons Ejecutados hoy
@endsection

@section('contenido')
  <div class="p-2">
    <div class="row">
      <div class="col-12 col-sm-6">
        <div class="page-title">
          Crons Ejecutados hoy
        </div>

      </div>
      <div class="col-12 col-sm-2 d-flex">
        <input type="text" class="form-control text-center" placeholder="dd/mm/yyyy" id="fecha" name="fecha" value="{{ $fecha_front }}">
        <div>
          <button type="button" class="btn btn-success ml-1" onclick="actualizarTodasEjecuciones()">
            <i class="fas fa-search"></i>
          </button>

        </div>

      </div>
      <div class="col-12 col-sm-2  text-center">
        <div>
          AnchoCron:
        </div>
        <div>
          <input type="range" min="1" max="8" value="2" oninput="cambiarAnchoCron(this.value)">
          <span id="valor_ancho">2</span>px
        </div>
      </div>
      <div class="col-12 col-sm-2 text-center">
        <div>
          Escala:
        </div>
        <div>
          <input type="range" min="50" max="1800" value="55" oninput="cambiarEscala(this.value)" id="range_escala">
          <span id="valor_escala">55</span>px
        </div>

      </div>




    </div>


    @include('Layout.MensajeEmergenteDatos')

    <div class="table-container mt-2" id="table_container">


      <table class="table table-sm table-hover table-bordered">
        <thead>
          <tr>
            <th>
              Cron Code / Ver Log / Eliminar log / Ejecutar
            </th>


            <th>
              Ejecuciones
            </th>
          </tr>


        </thead>
        <tbody>
          @foreach ($crons as $cron_name => $classname)
            <tr>
              <td>
                <div>
                  {{ $cron_name }}

                </div>
                <div>

                  <a href="{{ route('admin_panel.get_log', $cron_name . '.log') }}" class="btn btn-primary btn-sm" target="_blank">
                    {{ $pesos_logs[$cron_name] }}
                    <i class="fas fa-eye"></i>
                  </a>
                  <button onclick="clickEliminarLog('{{ $cron_name }}.log')" class="btn btn-danger btn-sm">
                    <i class="fas fa-trash"></i>
                  </button>


                  @include('ComponentesUI.async_button_html', [
                      'name' => $cron_name,
                      'async_function_name' => 'clickEjecutarCron',
                      'button_class' => 'btn btn-success btn-sm',
                      'icon' => 'fas fa-play',
                      'seccion' => 'html',
                  ])
                </div>


              </td>


              <td class="p-0" style="width: calc( var(--celda-ancho) * 24); height: var(--celda-alto)">
                <div class="position-relative" style="width: calc( var(--celda-ancho) * 24); height: var(--celda-alto)"
                  id="container_ejecuciones_{{ $cron_name }}">


                </div>


              </td>

            </tr>
          @endforeach

        </tbody>
      </table>

    </div>


  </div>

  <div class="modal fade" id="ModalInvocable" tabindex="-1" aria-labelledby="" aria-hidden="true">
    <div class="modal-dialog modal modal-dialog-centered modal-xl">
      <div class="modal-content" id="container_modal_invocable">

      </div>
    </div>
  </div>
@endsection

@section('script')
  <script>
    const crons = @json($crons);

    function getCronsCodes() {
      let arr = [];
      Object.keys(crons).forEach(function(key) {
        arr.push(key);
      });
      return arr;
    }

    const date_config = {
      format: 'dd/mm/yyyy',
      autoclose: true,
      calendarWeeks: false,
      todayHighlight: true,
    }

    $(document).ready(function() {
      actualizarTodasEjecuciones();
      $("#fecha").datepicker(date_config);
      // Inicializar zoom con scroll del mouse
      initZoomWithMouse();

      LOADER.hideFast();


    });

    async function actualizarTodasEjecuciones() {


      const fecha_sql = formatearFechaParaSql(getVal('fecha'));
      const ruta = "/ejecucion_cron/inv_ejecuciones/" + fecha_sql;

      const resp_str = await $.get(ruta).promise();
      const resp = JSON.parse(resp_str);

      mostrarNotificacionSegunRespuesta(resp)
      const htmls = resp.datos;

      getCronsCodes().forEach(cron_name => {

        const id = "container_ejecuciones_" + cron_name;
        document.getElementById(id).innerHTML = htmls[cron_name];

      });


    }




    function cambiarAnchoCron(valor) {
      document.documentElement.style.setProperty('--ancho-cron', valor + 'px');
      document.getElementById('valor_ancho').textContent = valor;
    }


    function cambiarEscala(valor) {
      document.documentElement.style.setProperty('--celda-ancho', valor + 'px');
      document.getElementById('valor_escala').textContent = valor;
    }

    function clickEliminarLog(nombre_log) {
      confirmarConMensaje("Confirmación", "¿Desea eliminar el log " + nombre_log + "?", "warning", function() {
        ruta = "/admin_panel/delete_log/" + nombre_log;
        $(".loader").show();
        $.get(ruta, function(data) {
          $(".loader").fadeOut("slow");
          objetoRespuesta = JSON.parse(data);
          alertaMensaje(objetoRespuesta.titulo, objetoRespuesta.mensaje, objetoRespuesta.tipoWarning);

          location.reload();
        });

      });

    }

    var ModalInvocable = new bootstrap.Modal(document.getElementById("ModalInvocable"), {});

    async function clickEjecucion(codEjecucion) {
      $(".loader").fadeIn("fast");
      await invocarHtmlEnID_async('/admin/ejecucion_cron/inv_form/' + codEjecucion, 'container_modal_invocable')
      ModalInvocable.show();
      $(".loader").fadeOut("fast");
    }

    // Función para manejar el zoom con el mouse
    function initZoomWithMouse() {
      const tableContainer = document.getElementById('table_container');
      const rangeInput = document.getElementById('range_escala');

      tableContainer.addEventListener('wheel', function(e) {
        // Solo activar si se presiona ALT
        if (e.altKey) {
          e.preventDefault();

          // Obtener el valor actual de escala
          let currentScale = parseInt(document.documentElement.style.getPropertyValue('--celda-ancho')) || 55;

          // Obtener la posición del scroll antes del zoom
          const scrollLeft = tableContainer.scrollLeft;
          const scrollTop = tableContainer.scrollTop;

          // Obtener la posición del mouse relativa al contenedor
          const rect = tableContainer.getBoundingClientRect();
          const mouseX = e.clientX - rect.left + scrollLeft;
          const mouseY = e.clientY - rect.top + scrollTop;

          // Calcular el ratio de posición del mouse en el contenido
          const ratioX = mouseX / tableContainer.scrollWidth;
          const ratioY = mouseY / tableContainer.scrollHeight;

          // Determinar la dirección del zoom (deltaY negativo = zoom in, positivo = zoom out)
          const velocidad_zoom = 40;
          const delta = e.deltaY > 0 ? -1 : 1;
          let newScale = currentScale + delta * velocidad_zoom;

          // Limitar el valor entre min y max del range
          newScale = Math.max(50, Math.min(1800, newScale));

          // Aplicar la nueva escala
          cambiarEscala(newScale);
          rangeInput.value = newScale;

          // Esperar a que el DOM se actualice
          requestAnimationFrame(() => {
            // Calcular la nueva posición del scroll para mantener el mouse en el mismo punto
            const newMouseX = ratioX * tableContainer.scrollWidth;
            const newMouseY = ratioY * tableContainer.scrollHeight;

            tableContainer.scrollLeft = newMouseX - (e.clientX - rect.left);
            tableContainer.scrollTop = newMouseY - (e.clientY - rect.top);
          });
        }
      }, {
        passive: false
      });
    }


    async function clickEjecutarCron(croncode) {

      console.log("Ejecutando " + croncode);

      const url = "/execute_cron/" + croncode;
      const resp_str = await $.get(url).promise();
      const resp = JSON.parse(resp_str);

      alertaMensaje(resp.titulo, resp.mensaje, resp.tipoWarning);
      actualizarTodasEjecuciones();

    }
  </script>
@endsection
@section('estilos')
  <style>
    html {
      --celda-ancho: 55px;
      --celda-alto: 60px;
      --ancho-cron: 2px;
    }

    .table-container {
      overflow: auto;
      position: relative;
    }

    .celda_hora {
      width: var(--celda-ancho);
      outline: 1px solid rgb(226, 226, 226);
      position: absolute;
      height: var(--celda-alto);


    }

    .hora_label {
      position: absolute;
      top: -2px;
      left: 2px;

      font-size: 10pt;
    }

    .verificacion {
      position: absolute;
      top: 0;
      width: var(--ancho-cron);

      height: var(--celda-alto);
      cursor: pointer;
    }


    .verificacion.success_procesado {
      background-color: rgb(0, 7, 131);
    }

    .verificacion.success_vacio {
      background-color: green;
    }

    .verificacion.success_no_procesado {
      background-color: rgb(149, 97, 0);
    }

    .verificacion.exception {
      background-color: rgb(149, 0, 0);
    }
  </style>
@endsection
