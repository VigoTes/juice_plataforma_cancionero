@extends('public.layout')

@php
  use App\Utils\Configuracion;
  $con_portada = $canciones->first(fn($c) => $c->portada);
@endphp

@section('titulo_pagina', 'Cancionero — ' . Configuracion::nombreArtista)
@section('descripcion', 'El cancionero de ' . Configuracion::nombreArtista . ': escucha cada canción en todas sus versiones, con su letra y acordes.')

@if ($con_portada)
  @section('fondo', $con_portada->getUrlPortada())
  @section('og_imagen', $con_portada->getUrlPortada())
@endif

@section('contenido')
  <main>
    <header class="portada-listado">
      <p class="portada-listado__artista">{{ Configuracion::nombreArtista }}</p>
      <h1 class="portada-listado__titulo">Cancionero</h1>
      <p class="portada-listado__texto">
        Cada canción en todas sus versiones, de los primeros demos a la versión final, con su letra y sus acordes.
      </p>

      @if ($canciones->count() > 1)
        <div class="buscador" role="search">
          <label for="buscar" class="visualmente-oculto">Buscar canción por título</label>
          <input type="search" id="buscar" placeholder="Buscar canción" autocomplete="off">
        </div>
      @endif
    </header>

    @if ($canciones->isEmpty())
      <p class="sin-resultados">Muy pronto las primeras canciones.</p>
    @else
      <ul class="canciones" id="canciones">
        @foreach ($canciones as $cancion)
          @php
            $cant_versiones = $cancion->versionesVisibles->count();
          @endphp
          <li data-titulo="{{ $cancion->titulo }}">
            <a class="tarjeta" href="{{ $cancion->getUrlPublica() }}" data-registro="cancion_{{ $cancion->slug }}">
              <div class="tarjeta__portada">
                @if ($cancion->portada)
                  <img src="{{ $cancion->getUrlPortada() }}" alt="" width="600" height="600" loading="lazy">
                @else
                  <div class="tarjeta__inicial" aria-hidden="true">{{ mb_substr($cancion->titulo, 0, 1) }}</div>
                @endif
                <span class="etiqueta etiqueta--{{ $cancion->estado }}">{{ $cancion->getEstadoNombre() }}</span>
              </div>
              <h2 class="tarjeta__titulo">{{ $cancion->titulo }}</h2>
              <p class="tarjeta__datos">
                {{ $cant_versiones }} {{ $cant_versiones == 1 ? 'versión' : 'versiones' }}
                @if ($cancion->getAnioLanzamiento())
                  · {{ $cancion->getAnioLanzamiento() }}
                @endif
              </p>
            </a>
          </li>
        @endforeach
      </ul>
      <p class="sin-resultados" id="sin-resultados" hidden>No hay canciones con ese título.</p>
    @endif
  </main>
@endsection

@section('scripts')
  <script>
    // Buscador: filtra las tarjetas en el navegador, sin consultar al servidor
    (function() {
      'use strict';
      var input = document.getElementById('buscar');
      if (!input) return;

      var items = Array.prototype.slice.call(document.querySelectorAll('#canciones > li'));
      var vacio = document.getElementById('sin-resultados');

      function normalizar(texto) {
        return (texto || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').trim();
      }

      items.forEach(function(li) {
        li._titulo = normalizar(li.getAttribute('data-titulo'));
      });

      input.addEventListener('input', function() {
        var buscado = normalizar(input.value);
        var visibles = 0;
        items.forEach(function(li) {
          var coincide = li._titulo.indexOf(buscado) !== -1;
          li.hidden = !coincide;
          if (coincide) visibles++;
        });
        vacio.hidden = visibles > 0;
      });
    })();
  </script>
@endsection
