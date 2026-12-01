




<li class="nav-item dropdown">


  @php
    $notificaciones_mostrar = $usuarioLogeadoPlantilla->getNotificacionesNoVistasLimitadas();
    $cantidad_total = $usuarioLogeadoPlantilla->getCantidadNotificacionesNoVistas();
  @endphp


  <a class="nav-link" data-toggle="dropdown" href="#">
    <i class="fas fa-envelope fontSize19"></i>
    @if ($cantidad_total > 0)
      <span class="badge badge-danger navbar-badge">
        {{ $cantidad_total }}
      </span>
    @endif

  </a>

  <div id="notificaciones_container" class="dropdown-menu dropdown-menu-lg dropdown-menu-right">

    <div class="py-2 text-center">
      <b>
        Notificaciones pendientes
      </b>
    </div>




    @forelse ($notificaciones_mostrar as $notificacion)
      <a href="{{ $notificacion->link }}" class="dropdown-item px-3 py-1 borde_notif">
        <div class="d-flex flex-column">

          <div class="text-sm text-wrap">
            {{ $notificacion->descripcion }}

          </div>


          <div class="notificacion_fechalinda">
            {{ $notificacion->getFechaHoraLinda() }}
          </div>

        </div>
      </a>
    @empty
      <a href="#" class="dropdown-item px-3 py-1 ">
        <div class="media">
          <div>
            <p class="text-sm">
              No hay notificaciones pendientes
            </p>
          </div>
        </div>
      </a>
    @endforelse






    <a href="{{ route('notificaciones.pendientes') }}" class="dropdown-item px-3 py-1 borde_notif">
      <div class="text-center text-blue">
        @if ($cantidad_total > count($notificaciones_mostrar))
          <span class="  text-sm ">
            Tiene más notificaciones
          </span>
          <br>
        @endif
        <span class="">
          Ver todas
        </span>

      </div>
    </a>

  </div>


</li>
<li class="nav-item dropdown">

  {{-- CABECERA DE TODA LA NOTIF  --}}
  <a class="nav-link d-flex hoverear_menuser" data-toggle="dropdown" href="#">
    <div class=" container_menu_user">
      <div>
        {{ $usuarioLogeadoPlantilla->nombres }}
      </div>
      <div class="font-weight-bold">
        {{ $usuarioLogeadoPlantilla->getRol()->nombre }}
      </div>
    </div>
    <img src="{{ $usuarioLogeadoPlantilla->getUrlFotoPerfil() }}" class="foto_perfil pequeñisima">


  </a>



  <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right ">


    <a class="dropdown-item" href="{{ route('perfil.ver_mis_datos') }}">
      <i class="fas fa-address-card mr-1"></i>
      Mi Cuenta
    </a>

    <a class="dropdown-item" href="{{ route('perfil.preferencias.ver') }}">
      <i class="fas fa-user-cog mr-1"></i>
      Preferencias
    </a>



    @if ($usuarioLogeadoPlantilla->esAdminSistema())
      <a class="dropdown-item" href="{{ route('admin_panel_ver_panel') }}">
        <i class="fas fa-wrench mr-1"></i>
        AdminPanel
      </a>
    @endif


    <a class="dropdown-item" href="#" onclick="confirmarCerrarSesion()">
      <i class="fas fa-sign-out-alt mr-1"></i>
      Cerrar Sesión
    </a>





  </div>


</li>
