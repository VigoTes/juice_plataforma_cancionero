{{-- pintamos las celdas --}}
@for ($i = 0; $i < 24; $i++)
  <div class="celda_hora" style="left: calc(var(--celda-ancho) * {{ $i }})">
    <div class="hora_label">
      {{ $i }}
    </div>
  </div>
@endfor


{{-- pintamos los puntos de tiempo --}}
@foreach ($ejecuciones as $ejecucion)
  <div class="verificacion {{ $ejecucion->estado }}"
    style="left:  calc( var(--celda-ancho) * {{ $ejecucion->getSegundosDesdeInicioDia() }} / (3600) );  "
    onclick="clickEjecucion({{ $ejecucion->getId() }})">

  </div>
@endforeach
