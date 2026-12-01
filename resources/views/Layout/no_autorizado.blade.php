@extends ('Layout.Plantilla')
@section('titulo')
  No tienes permisos suficientes
@endsection

@section('contenido')
  <div>
    <div class="">
      <div class="page-title">
        No tienes permisos suficientes
      </div>
    </div>






  </div>
@endsection

@section('script')
  <script>
    $(document).ready(function() {
      LOADER.hideFast()
    });
  </script>
@endsection
