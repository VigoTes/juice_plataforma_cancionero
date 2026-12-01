@extends('Layout.Plantilla')
@section('titulo', $title)

@section('contenido')
  @include('Layout.MensajeEmergenteDatos')

  <form method="POST" action="{{ $action }}" id="form_carousel" name="form_carousel">
    @csrf
    @if($carousel->codCarousel)
      <input type="hidden" name="codCarousel" value="{{ $carousel->codCarousel }}">
    @endif

    <div class="row">
      <div class="col-2"></div>
      <div class="col-12 col-sm-8">
        
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">{{ $title }}</h3>
          </div>
          
          <div class="card-body">
            <div class="row">
              
              {{-- Nombre --}}
              <div class="col-12 col-sm-5 mb-3">
                <label for="nombre" class="mb-0 font-weight-bold">Nombre:</label>
                <input type="text" class="form-control" id="nombre" name="nombre" 
                       value="{{ $carousel->nombre }}" placeholder="Ej: Carrusel Principal" required>
              </div>

              {{-- Código Único --}}
              <div class="col-12 col-sm-5 mb-3">
                <label for="codigo_unico" class="mb-0 font-weight-bold">Código Único:</label>
                <input type="text" class="form-control" id="codigo_unico" name="codigo_unico" 
                       value="{{ $carousel->codigo_unico }}" 
                       oninput="formatearCodigoUnico(this)" 
                       placeholder="ejemplo: homeprincipal" required>
                <small class="text-muted">Sin espacios, sin tildes, solo minúsculas y números.</small>
              </div>

              {{-- Estado --}}
              <div class="col-12 col-sm-2 mb-3">
                <label class="mb-0 font-weight-bold" for="activo">Estado:</label>
                @php
                  $activoInicial = old('activo', is_null($carousel->activo) ? 1 : (int) $carousel->activo);
                @endphp
                @include('ComponentesUI.marac_toggle', [
                    'seccion' => 'html',
                    'name' => 'activo',
                    'initial_int_value' => $activoInicial,
                    'on_change_function_name' => 'onChangeActivo',
                    'extra' => '',
                ])
                <small id="activo_texto" class="text-muted d-block mt-1">
                  {{ (int) $activoInicial === 1 ? 'HABILITADO' : 'INHABILITADO' }}
                </small>
              </div>

            </div>
          </div>
        </div>

        {{-- INVOCACIÓN DEL INVENTARIO DE FOTOS (Solo si ya se creó el carrusel) --}}
        @if($carousel->codCarousel)
          @include('carousel.inv_fotos', ['fotos' => $carousel->fotos])
        @else
          <div class="alert alert-info mt-3">
            <i class="fas fa-info-circle"></i> Guarda este Carousel por primera vez para poder asignarle y ordenar fotos.
          </div>
        @endif

        <div class="card mt-3">
          <div class="card-body text-right">
            <button type="button" class="btn btn-success ml-auto" onclick="clickGuardar()">
              <i class='fas fa-save'></i> Guardar
            </button>
          </div>
        </div>

      </div>
      <div class="col-2"></div>
    </div>

    <div class="text-left mt-3">
      <a href="{{ route('carousel.listar') }}" class='btn btn-info'>
        <i class="fas fa-arrow-left"></i> Regresar al listado
      </a>
    </div>

  </form>

  @if($carousel->codCarousel) {{-- Modal para agregar foto --}}
  @endif

@endsection

@section('estilos')
  @include('ComponentesUI.marac_image_cropper', ['seccion' => 'css'])
@endsection

@section('script')
  @include('ComponentesUI.marac_image_cropper', ['seccion' => 'js'])
  <script>
    $(document).ready(function() {
      LOADER.hideFast()
    });


    function clickGuardar() {
      msj = validarFormulario();
      if (msj != '') {
        alerta(msj);
        return;
      }

      confirmarConMensaje('Confirmacion', '¿Desea guardar la información?', 'warning', function() {
        document.form_carousel.submit();
      });
    }

    function validarFormulario() {
      limpiarEstilos(['codigo_unico', 'nombre'])
      msj = "";
      msj = validarTamañoMaximoYNulidad(msj, 'codigo_unico', 50, 'Código Único');
      msj = validarTamañoMaximoYNulidad(msj, 'nombre', 100, 'Nombre');
      return msj;
    }

    function onChangeActivo(name, value, extra) {
      const el = document.getElementById('activo_texto');
      if (el) {
        el.textContent = (parseInt(value, 10) === 1) ? 'HABILITADO' : 'INHABILITADO';
      }
    }
  </script>
@endsection