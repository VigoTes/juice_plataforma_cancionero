<div class="text-center">
  @if ($archivo->esImagen())
    @include('ComponentesUI.marac_image_zoom', [
        'seccion' => 'html',
        'name' => 'foto_portada_' . $archivo->secret_code,
        'src' => '/archivo_general/img/' . $archivo->secret_code,
        'alt' => 'Descripción de la imagen',
        'max_zoom' => 5, // opcional, default: 4
        'zoom_step' => 0.5, // opcional, default: 0.5
        'max_height' => '70vh', // cualquier valor CSS válido
    ])

    <img src="" class="imagen_preview">
  @elseif ($archivo->esPDF())
    <iframe src="/archivo_general/pdf/{{ $archivo->secret_code }}/{{ $archivo->nombreAparente }}" class="iframe_preview"></iframe>
  @else
    <div class="p-3 text-center">
      Este archivo no es ni una imagen ni un PDF por lo que no tiene visualización.
    </div>
  @endif


</div>
