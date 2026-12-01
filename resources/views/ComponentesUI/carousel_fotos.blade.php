@php
  $codigo = $codigo_unico ?? '';
  $carouselData = \App\Models\Carousel::getByCodigoUnico($codigo);
  
  $listaFotos = $carouselData ? $carouselData->fotos : collect();
@endphp

@if($carouselData && count($listaFotos) > 0)

<div id="Carousel_{{ $codigo }}" class="carousel slide" data-ride="carousel">
  
  {{-- Indicadores --}}
  <div class="carousel-indicators dot-nav dot-nav-dark" style="gap: 8px; margin-bottom: 0;">
    @foreach($listaFotos as $foto)
      <span data-target="#Carousel_{{ $codigo }}" 
          data-slide-to="{{ $loop->index }}" 
          class="{{ $loop->first ? 'active' : '' }}"></span>
    @endforeach
  </div>

  {{-- Imágenes del carrusel --}}
  <div class="carousel-inner">
    @foreach($listaFotos as $foto)
      <div class="carousel-item carrousel_item {{ $loop->first ? 'active' : '' }}">
        
        @if($foto->url)
          <a href="{{ $foto->url }}" target="_blank">
        @endif

          {{-- Imagen --}}
          <img class="carrousel_img" 
               src="{{ $foto->getImgUrl() }}" 
               alt="{{ $foto->nombre }}" 
               title="{{ $foto->nombre }}">

        @if($foto->url)
          </a>
        @endif

      </div>
    @endforeach
  </div>

  {{-- Flechas de navegación (solo si hay más de 1 foto) --}}
  @if(count($listaFotos) > 1)
    <a class="carousel-btn carousel-prev text-decoration-none" href="#Carousel_{{ $codigo }}" role="button" data-slide="prev">
      <i class="fa-solid fa-chevron-left"></i>
      <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-btn carousel-next text-decoration-none" href="#Carousel_{{ $codigo }}" role="button" data-slide="next">
      <i class="fa-solid fa-chevron-right"></i>
      <span class="sr-only">Next</span>
    </a>
  @endif
</div>

<style>
  .carrousel_img {
    width: 100%;
    object-fit: cover;
  }

  .carrousel_item {
    text-align: center;
    padding-bottom: 40px; /* Espacio para los indicadores y evitar solapamiento */
  }


</style>

@endif