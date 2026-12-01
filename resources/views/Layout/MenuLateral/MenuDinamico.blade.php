<div class="menu-search-container">

  <div class="sidebar-search-icon text-center nav-link">
    <i class="fas fa-search nav-icon mr-3"></i>
  </div>

  <div class="sidebar-search-select">
    <select class="form-control form-control-sm select2 selectpicker" id="select_menu_lateral" tabindex="-1" data-live-search="true"
      onchange="handleBuscarMenu(this)">
      <option data-icon="fas fa-search" disabled selected>
        Buscar en mi menú
      </option>
      @foreach ($usuarioLogeadoPlantilla->getAccesibleRoutes() as $route_option)
        <option value="{{ route($route_option->url) }}" title="{{ $route_option->module }}">
          {{ $route_option->label }}
        </option>
      @endforeach

    </select>
  </div>
</div>

@if ($usuarioLogeadoPlantilla->seDebeAgruparMenu())

  @foreach ($usuarioLogeadoPlantilla->getRoutesAgrupadosSegunConfiguracion() as $role_or_module_name => $rutas)
    @if (count($rutas) > 0)
      <li class="nav-item has-treeview @if ($usuarioLogeadoPlantilla->tieneMenuAbierto($role_or_module_name)) menu-open @endif">
        <a href="#" class="nav-link" onclick="handleNavItemClick(this)" data-rolname="{{ $role_or_module_name }}">
          <i class="fas fa-list nav-icon"></i>
          <p>
            {{ $role_or_module_name }}
            <i class="right fas fa-angle-left"></i>
          </p>
        </a>
        <ul class="nav nav-treeview" @if (!$usuarioLogeadoPlantilla->tieneMenuAbierto($role_or_module_name)) style="display:none" @endif>

          @foreach ($rutas as $key => $route)
            <li class="nav-item">
              <a href="{{ route($route->url) }}" class="nav-link">
                <i class="{{ $route->icon_class }} nav-icon"></i>
                <p>
                  {{ $route->label }}
                </p>
              </a>
            </li>
          @endforeach

        </ul>
      </li>
    @endif
  @endforeach
@else
  @foreach ($usuarioLogeadoPlantilla->getAccesibleRoutes() as $route)
    <li class="nav-item">
      <a href="{{ route($route->url) }}" class="nav-link" onclick="handleNavItemClick(this)">
        <i class="{{ $route->icon_class }} nav-icon"></i>
        <p>
          {{ $route->label }}

        </p>
      </a>
    </li>
  @endforeach

@endif
