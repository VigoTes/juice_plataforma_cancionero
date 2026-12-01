@php
  $cantidad = $cantidad ?? 2;
  $bg1 = $bg1 ?? 'var(--pink)';
  $color1 = $color1 ?? 'var(--dark)';
  $bg2 = $bg2 ?? 'var(--green)';
  $color2 = $color2 ?? 'var(--dark)';
  $rot2 = $rot2 ?? '4deg'; // inclinación extra hacia la derecha
  $class = $class ?? '';
@endphp

<div class="etiquetas {{ $class }}">
  @if ($cantidad >= 2)
    <span class="etiqueta"
      style="--mask: url('{{ asset('img/animaton/etiqueta.svg') }}');
                   --bg: {{ $bg1 }}; --fg: {{ $color1 }}; --rot: 0deg;">
      <span style="display: inline-block; transform: rotate(-5deg);">
        {{ $texto1 ?? '' }}
      </span>
    </span>
  @endif

  <span class="etiqueta"
    style="--mask: url('{{ asset('img/animaton/etiqueta.svg') }}');
                 --bg: {{ $bg2 }}; --fg: {{ $color2 }}; --rot: {{ $rot2 }};">
    <span style="display: inline-block; transform: rotate(-4deg);">
      {{ $texto2 ?? '' }}
    </span>
  </span>
</div>

@push('estilos')
  <style>
    .etiquetas {
      display: inline-flex;
      flex-direction: column;
      align-items: stretch;
      /* Hace que ambas etiquetas midan el ancho de la más grande */
      font-family: var(--font-display);
      font-size: 30px;
    }

    .etiqueta {
      position: relative;
      z-index: 0;
      display: flex;
      justify-content: center;
      /* Centra el texto horizontalmente */
      align-items: center;
      /* Centra el texto verticalmente */
      padding: .35em 1.1em;
      color: var(--fg);
      font-weight: 800;
      white-space: nowrap;
      transform: rotate(var(--rot));
    }

    /* Aplica un margen negativo a la segunda etiqueta para pegarla a la primera */
    .etiqueta+.etiqueta {
      margin-top: -0.6em;
    }

    /* El SVG actúa como forma; el color viene de --bg */
    .etiqueta::before {
      content: "";
      position: absolute;
      inset: 0;
      z-index: -1;
      background: var(--bg);
      -webkit-mask: var(--mask) center / 100% 100% no-repeat;
      mask: var(--mask) center / 100% 100% no-repeat;
    }

    @media (max-width: 640px) {
      .etiquetas {
        font-size: 20px;
      }
    }
  </style>
@endpush
