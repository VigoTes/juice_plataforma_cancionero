<!DOCTYPE html>
<html lang="es" translate="no">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title> @yield('titulo') </title>

  <link rel="icon" href="/img/logo_momentaneo.png">


  <link rel="shortcut icon" href="/img/logo_momentaneo.ico" type="image/png">

  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">



  <link rel="stylesheet" href="/plugins/fontawesome/css/all.min.css">
  <link rel="stylesheet" href="/css/source_sans_pro.css">
  <link rel="stylesheet" href="/adminlte/dist/css/adminlte.css">



  @yield('estilos')

</head>

<body class="hold-transition">


  @yield('tiempoEspera')
  <!-- Site wrapper -->
  <div class="wrapper">

    <div class="">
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
        <a href="https://maracsoft.pe" target="_blank">Powered by Maracsoft</a>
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




@yield('script')

@include('JS.validator')

</html>
