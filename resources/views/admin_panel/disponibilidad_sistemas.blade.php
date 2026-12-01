@extends('Layout.Plantilla')
@section('titulo')
  Flujograma
@endsection

@section('contenido')
  @include('Layout.MensajeEmergenteDatos')

  <div class="row">

    <div class="col-12">

      @include('ComponentesUI.Reloj', ['minutos_reseteo' => 15])





    </div>









  </div>
@endsection

@section('script')
  <script>
    $(document).ready(function() {


      inicializarReloj();
      LOADER.hideFast();
    });
  </script>
@endsection

@section('estilos')
  <style>

  </style>
@endsection
