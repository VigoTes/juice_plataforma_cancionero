@extends('Layout.Plantilla')
@section('titulo')
  MaracCMS
@endsection

@section('contenido')
  @include('Layout.MensajeEmergenteDatos')

  <div class="contenedor_bienvenido">
    <div class="bienvenido">
      <div class="bienvenido_franja"></div>

      <div class="bienvenido_cuerpo">
        <img class="logo_bienvenido" src="{{ asset('img/animaton/logo_header.png') }}" alt="Aynimation - Festival de Animación">

        <div class="bienvenido_saludo">
          Hola, {{ $logeado->nombres }}
        </div>
        <div class="titulo">
          Bienvenido al panel de administración
        </div>
        <div class="bienvenido_descripcion">
          Desde el menú lateral puedes gestionar el contenido del sitio público del festival.
        </div>

        <a class="bienvenido_boton" href="{{ url('/') }}" target="_blank">
          <i class="fas fa-external-link-alt mr-1"></i>
          Ver sitio público
        </a>
      </div>

      <div class="bienvenido_pie">
        MaracCMS
      </div>
    </div>
  </div>
@endsection

@section('script')
  <script>
    $(document).ready(function() {
      LOADER.hideFast();
    });
  </script>
  <script></script>
@endsection

@section('estilos')
  <style>
    .contenedor_bienvenido {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 75vh;
      padding: 10px;
    }

    .bienvenido {
      width: 100%;
      max-width: 620px;
      background-color: #fffbf3;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 10px 30px -10px rgba(0, 9, 56, 0.25);
      text-align: center;
    }

    /* Franja con los colores de la marca */
    .bienvenido_franja {
      height: 8px;
      background: linear-gradient(90deg, #00be53 0%, #00be53 25%, #f00faf 25%, #f00faf 50%, #d2fc00 50%, #d2fc00 75%, #fac4e0 75%);
    }

    .bienvenido_cuerpo {
      padding: 45px 30px 35px;
    }

    .logo_bienvenido {
      width: 100%;
      max-width: 340px;
      height: auto;
      margin-bottom: 35px;
    }

    .bienvenido_saludo {
      color: #f00faf;
      font-size: 1rem;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
      margin-bottom: 6px;
    }

    .bienvenido .titulo {
      color: #000938;
      font-size: 1.6rem;
      font-weight: 800;
      line-height: 1.25;
    }

    .bienvenido_descripcion {
      color: #41475e;
      font-size: 1rem;
      margin: 14px auto 28px;
      max-width: 420px;
    }

    .bienvenido_boton {
      display: inline-block;
      background-color: #000938;
      color: #fff;
      font-weight: 700;
      padding: 10px 24px;
      border-radius: 999px;
      transition: background-color .2s;
    }

    .bienvenido_boton:hover {
      background-color: #00be53;
      color: #fff;
      text-decoration: none;
    }

    .bienvenido_pie {
      border-top: 1px solid #dfeaf2;
      color: #4d6072;
      font-size: 0.8rem;
      font-weight: 600;
      letter-spacing: 2px;
      padding: 12px;
    }

    @media (max-width: 576px) {
      .bienvenido_cuerpo {
        padding: 30px 18px 25px;
      }

      .bienvenido .titulo {
        font-size: 1.3rem;
      }
    }
  </style>
@endsection
