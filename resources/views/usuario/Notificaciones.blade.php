@extends('Layout.Plantilla')
@section('titulo')
  Mis Notificaciones
@endsection

@section('contenido')
  <div class=" ">

    <div class="container " id="container_notificaciones">
      <div class="row justify-content-center">

        <div class="col-lg-8 mb-3">

          <div class="page-title">
            Mis Notificaciones
          </div>
          @include('Layout.MensajeEmergenteDatos')
        </div>


        {{-- 
        <div class="col-lg-8 ">
          <div class="card">
            <div class="card-body p-3">

              <div class="d-flex flex-row text-center text-info">
                <div class="mr-1">
                  <i class="fas fa-info-circle"></i>
                </div>
                <div class="">
                  @if ($url == 'vistas')
                    Haga click en ojo para marcar la notificacion como no leida.
                  @endif
                  @if ($url == 'pendientes')
                    Haga click en la notificación para marcar la notificacion como leida.
                  @endif

                </div>

              </div>

            </div>
          </div>
        </div> 
        --}}

        <div class="col-lg-8">
          <div class="card shadow">
            <div class="text-center d-flex flex-row">

              <a href="{{ route('notificaciones.pendientes') }}" class="tipo_notificacion @if ($url == 'pendientes') active @endif">
                {{ $usuario->getCantidadNotificacionesNoVistas() }} Pendientes
              </a>
              <a href="{{ route('notificaciones.vistas') }}" class="tipo_notificacion @if ($url == 'vistas') active @endif">
                {{ $usuario->getCantidadNotificacionesVistas() }} Vistas
              </a>
            </div>
            <div class="card-body p-0">


              <div class="p-2 hidden" id="acciones_masivas">


                @if ($url == 'pendientes')
                  <form action="{{ route('notificaciones.marcar_como_vistas') }}" method="POST" name="form_masivas" id="form_masivas">
                    @csrf
                    <input type="hidden" id="codsNotificacionesSeleccionadas" name="codsNotificacionesSeleccionadas" value="">

                    <button class="btn btn-success btn-sm" type="button" id="" onclick="clickMasivaActualizarEstado()">
                      Marcar como vistas
                      <i class="fas fa-check"></i>
                    </button>


                  </form>
                @endif

                @if ($url == 'vistas')
                  <form action="{{ route('notificaciones.marcar_como_pendientes') }}" method="POST" name="form_masivas" id="form_masivas">
                    @csrf
                    <input type="hidden" id="codsNotificacionesSeleccionadas" name="codsNotificacionesSeleccionadas" value="">

                    <button class="btn btn-warning btn-sm" type="button" id="" onclick="clickMasivaActualizarEstado()">
                      Marcar como pendientes
                      <i class="fas fa-eye-slash"></i>
                    </button>


                  </form>
                @endif




              </div>


              <table class="table table-sm table-hover table-bordered">
                <thead class="thead-dark">
                  <tr>
                    <th class="p-2 text-center">
                      <input type="checkbox" class="cb_seleccionar" id="cb_marcar_todos" onchange="togleMarcarTodos()">
                    </th>
                    <th>
                      Notificación
                    </th>
                    <th class="text-center">
                      Fecha
                    </th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($listaNotificaciones as $notificacion)
                    <tr>
                      <td class="p-2  text-center">

                        <input type="checkbox" class="cb_seleccionar" onchange="handleChange(this.checked,{{ $notificacion->getId() }})"
                          id="seleccionado_{{ $notificacion->getId() }}">

                      </td>
                      <td class="p-0">
                        <a href="{{ route('notificaciones.revisar', $notificacion->codNotificacion) }}" class="   unread  ">


                          {{ $notificacion->descripcion }}


                        </a>
                      </td>
                      <td>
                        <div class="notification-time">
                          <i class="fas fa-clock mr-1"></i>
                          {{ $notificacion->getFechaHoraLinda() }}
                        </div>
                      </td>


                    </tr>



                  @empty
                    <tr>
                      <td colspan="3">
                        <div class=" p-2 text-center text-muted">

                          No hay notificaciones {{ $url }}

                        </div>
                      </td>
                    </tr>
                  @endforelse

                </tbody>

              </table>


            </div>

          </div>
        </div>


        <div class="col-lg-8">

          {{ $listaNotificaciones->links() }}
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

    let codsSeleccionados = [];

    const Notificaciones = (@json($listaNotificaciones)).data

    function handleChange(checked, codNotificacion) {

      //lo añadimos
      if (checked) {
        codsSeleccionados.push(codNotificacion);
      } else {
        codsSeleccionados = codsSeleccionados.filter(e => e != codNotificacion);
      }

      let todos_marcados = verificarSiTodosEstanMarcados();
      console.log("todos_marcados", todos_marcados);
      document.getElementById('cb_marcar_todos').checked = todos_marcados;
    }


    function verificarSiTodosEstanMarcados() {
      updateEstadoContainerMasivos(codsSeleccionados.length > 0)

      for (let index = 0; index < Notificaciones.length; index++) {
        const element = Notificaciones[index];
        var i = codsSeleccionados.findIndex(e => e == element.codNotificacion)

        if (i == -1) {
          return false;
        }
      }




      return true;
    }

    function updateEstadoContainerMasivos(mostrar_bool) {
      let element = document.getElementById('acciones_masivas');
      console.log("mostrar_bool", mostrar_bool);
      if (mostrar_bool) {
        element.classList.remove('hidden');
      } else {
        element.classList.add('hidden');
      }
    }

    function togleMarcarTodos() {
      var todosMarcados = verificarSiTodosEstanMarcados();

      if (todosMarcados) {
        desmarcarTodos();
      } else {
        marcarTodos();
      }

      document.getElementById('cb_marcar_todos').checked = verificarSiTodosEstanMarcados();

    }

    function marcarTodos() {
      codsSeleccionados = [];
      Notificaciones.forEach(element => {
        document.getElementById('seleccionado_' + element.codNotificacion).checked = true;
        codsSeleccionados.push(element.codNotificacion);

      })
    }

    function desmarcarTodos() {
      codsSeleccionados = [];
      Notificaciones.forEach(element => {
        document.getElementById('seleccionado_' + element.codNotificacion).checked = false;

      })
    }

    function clickMasivaActualizarEstado() {
      if (codsSeleccionados.length == 0) {
        alerta("Debe seleccionar al menos una notificación");
        return;
      }

      LOADER.showFast()
      document.getElementById('codsNotificacionesSeleccionadas').value = codsSeleccionados.join(",");
      document.form_masivas.submit();

    }
  </script>
@endsection
@section('estilos')
  <style>
    .notification-item {
      transition: background-color 0.3s;
      border-bottom: 1px solid #f3f3f3;

    }

    .notification-item:hover {
      background-color: #f8f9fa;
    }

    a.unread {
      color: #3c3c3c;
      text-decoration: none;
      display: block;
      width: 100%;
      padding: 5px;
      height: 100%;

    }

    .read {
      border-left: 4px solid #6c757d;
      opacity: 0.8;
    }

    .notification-time {
      font-size: 10pt;
      color: #6c757d;
      text-align: center;
    }

    .dropdown-toggle::after {
      display: none;
    }

    .notification-badge {
      position: absolute;
      top: -8px;
      right: -8px;
    }

    .cb_seleccionar {
      width: 18px;
      height: 18px;
      cursor: pointer;
    }

    .tipo_notificacion {
      width: 50%;
      padding: 10px 20px;
      outline: 1px solid #e9e9e9;

      color: #3c3c3c;
    }

    .tipo_notificacion.active {
      background-color: var(--primary);
      color: var(--white);
    }

    .br-leve {
      border-right: 1px solid #e9e9e9;
    }
  </style>
@endsection
