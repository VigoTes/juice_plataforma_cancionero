@php
  $usuarioLogeadoPlantilla = App\Models\Usuario::getUsuarioLogeado();
@endphp
<!DOCTYPE html>
<html lang="es" translate="no" @if ($usuarioLogeadoPlantilla->activar_modo_oscuro == 1) style="filter: invert(1) hue-rotate(180deg);" @endif>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title> @yield('titulo') </title>

  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/favicon-cms-32x32.png') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('img/favicon-cms-16x16.png') }}">

  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="stylesheet" href="/plugins/fontawesome/css/all.min.css">
  <link rel="stylesheet" href="/css/source_sans_pro.css">
  <link rel="stylesheet" href="/adminlte/dist/css/adminlte.css">

  <link rel="stylesheet" href="/css/marac_styles.css?v={{ md5_file(public_path('css/marac_styles.css')) }}">
  <link rel="stylesheet" href="/css/estados.css?v={{ md5_file(public_path('css/estados.css')) }}">

  <link rel="stylesheet" href="/css/componentes?v={{ \App\Utils\MaracUtils::getComponentsCssVersion() }}">

  @yield('estilos')

</head>

<body class="hold-transition sidebar-mini {{ $usuarioLogeadoPlantilla->menu_lateral_abierto ? '' : 'sidebar-collapse' }}">

  @yield('tiempoEspera')
  <!-- Site wrapper -->
  <div class="wrapper">
    <!-- Navbar -->
    <nav class="main-header main_header_replaced navbar navbar-expand navbar-white navbar-light">
      <!-- Left navbar links -->
      <ul class="navbar-nav">

        <li class="nav-item">
          <a id="boton_ocultar_menu" class="nav-link" data-widget="pushmenu" href="#" role="button" onclick="guardarEstadoSidebar()">
            <i id="iconoOcultarMenuLateral" class="fas fa-chevron-left"></i>
          </a>
        </li>

        <a class="btn btn-primary   " title="Volver al Inicio" href="{{ route('user.home') }}">

          <i class="fas fa-home"></i>
        </a>
        @if ($usuarioLogeadoPlantilla->esAdminSistema())
          <a class="btn btn-success ml-1  hidden d-sm-block " href="{{ route('admin_panel_ver_panel') }}">
            AdminPanel
          </a>
        @endif

      </ul>

      <ul class="navbar-nav ml-auto">

        @include('Layout.menu_usuario')

      </ul>

    </nav>

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4 marac_sidebar">
      <!-- Brand Logo -->
      <div class="d-flex flex-row justify-content-center align-items-center container_img_logoplantilla">
        <img src="{{ asset('img/logo_horizontal.png') }}" alt="MaracCMS" class="img-fluid">
      </div>

      <!-- Sidebar -->
      <div class="sidebar">

        @if ($usuarioLogeadoPlantilla->esAdminSistema())

          @if (App\Models\ParametroSistema::mostrarMsj())
            <div class="msj_parametros_faltantes">
              {{ App\Models\ParametroSistema::getMsjFaltantes() }}
            </div>
          @endif
        @endif

        @php
          $entorno = App\Models\ParametroSistema::getEntorno();
        @endphp
        @if ($entorno != 'produccion')
          <div class="nombre_entorno">
            {{ $entorno }}
          </div>
        @endif

        <!-- Sidebar Menu -->
        <nav class="">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false"
            style="min-height:700px">

            @include('Layout.MenuLateral.MenuDinamico')

          </ul>
        </nav>

      </div>

    </aside>

    <div class="content-wrapper">
      @if (in_array($entorno, ['devel', 'local']))
        <div class="cintillo_entorno_pruebas">
          Este es un entorno de pruebas
        </div>
      @endif
      <section class="marac_content">

        <div class="loader">
          <div class="loader_container">
            <img src="/img/espera.gif" class="gif_loader" alt="">
            <div class="loader_mensaje" id="loader_mensaje">
            </div>
          </div>
        </div>

        @yield('contenido')

      </section>

    </div>

    <footer class="main-footer">
      <div style="text-align:right;">
        <strong>Copyright &copy; {{ date('Y') }}
          .
        </strong>
        <a href="https://maracsoft.pe" target="_blank">Hecho con ♥ por Maracsoft </a>
      </div>

    </footer>

  </div>

  <div class="modal fade" id="ModalInvocable" tabindex="-1" aria-labelledby="" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" id="container_modal_invocado">

      </div>
    </div>
  </div>

</body>

<link rel="stylesheet" href="/calendario/css/bootstrap-datepicker.standalone.css">
<link rel="stylesheet" href="/plugins/select2/bootstrap-select.min.css">

<script src="/plugins/fontawesome/js/pro.min.js"></script>

{{-- La lógica del loader show y hide depende de esta librería --}}
<script src="/plugins/jquery1_9_1.min.js" type="text/javascript"></script>

<!-- Bootstrap 4 -->
<script src="/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/plugins/select2/bootstrap-select.min.js"></script>

<script src="/adminlte/dist/js/adminlte.min.js"></script>

<script src="/plugins/sweetalert2_11.js"></script>

<script src="/calendario/js/bootstrap-datepicker.js"></script>
<script src="/plugins/popper.min.js"></script>

@include('JS.dashboard')
@include('JS.modal_archivo_general')
@include('JS.modal_operaciones_log')
@include('JS.modal_importacion')

@yield('script')
<script src="/js/validator.js?v={{ md5_file(public_path('js/validator.js')) }}"></script>
<script src="/js/swal.js?v={{ md5_file(public_path('js/swal.js')) }}"></script>
<script src="/js/loader.js?v={{ md5_file(public_path('js/loader.js')) }}"></script>
<script src="/js/plantilla.js?v={{ md5_file(public_path('js/plantilla.js')) }}"></script>

<script src="/js/componentes?v={{ \App\Utils\MaracUtils::getComponentsJsVersion() }}"></script>

<script>
  const OrigenesArchivoGeneral = JSON.parse(`@json(App\Utils\OrigenArchivoGeneral::GetOrigenesParaFront())`);

  const OrigenApi = "aynimation";
  const NombreUsuarioLogeado = "{{ $usuarioLogeadoPlantilla->getNombreCompleto() }}";

  $(document).on('click', '.btn-importar-excel', function() {
    let stringCampos = $(this).data('campos');
    let arrayCampos = stringCampos.split(',');

    let stringCamposFecha = $(this).data('fechas') || '';
    let arrayCamposFecha = stringCamposFecha ? stringCamposFecha.split(',') : [];

    abrirModalImportacion({
      import_url: $(this).data('url'),
      nombre_entidad: $(this).data('entidad'),
      fila_primer_dato: parseInt($(this).data('fila')),
      campos: arrayCampos,
      campos_fecha: arrayCamposFecha,
      ruta_plantilla: $(this).data('plantilla')
    });
  });

  // Filtro en tiempo real para campos clave / código único
  function formatearCodigoUnico(input) {
    let valor = input.value;
    // 1. Quitar tildes y diacríticos
    valor = valor.normalize("NFD").replace(/[\u0300-\u036f]/g, "");
    // 2. A minúsculas
    valor = valor.toLowerCase();
    // 3. Dejar solo letras y números
    valor = valor.replace(/[^a-z0-9_]/g, "");
    input.value = valor;
  }
</script>
<script src="/plugins/dropzone/main.js"></script>
<link href="/plugins/dropzone/main.css" rel="stylesheet" type="text/css" />

</html>
