@php
  $texto1 = $texto1 ?? '';
  $texto2 = $texto2 ?? '';
  $texto3 = $texto3 ?? '';
  $class = $class ?? '';
@endphp

<div class="burbujas {{ $class }}">
  <div class="burbuja burbuja--1" style="background-image: url('{{ asset('img/animaton/burbuja1.svg') }}');">
    <span class="burbuja__text">{{ $texto1 }}</span>
  </div>

  <div class="burbuja burbuja--2" style="background-image: url('{{ asset('img/animaton/burbuja2.svg') }}');">
    <span class="burbuja__text">{{ $texto2 }}</span>
  </div>

  <div class="burbuja burbuja--3" style="background-image: url('{{ asset('img/animaton/burbuja3.svg') }}');">
    <span class="burbuja__text">{!! nl2br($texto3) !!}</span>
  </div>
</div>

@push('estilos')
  <style>
    .burbujas {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      font-family: var(--font-display);
      max-width: fit-content;
    }

    .burbuja {
      position: relative;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: var(--navy);
      padding: 0.7em 1.15em;
      background-size: 100% 100%;
      background-position: center;
      background-repeat: no-repeat;
      font-size: clamp(16px, 2vw, 26px);
    }

    .burbuja--1 {
      padding: 0.9em 1.4em 1.4em 1.4em;
      z-index: 3;
    }

    .burbuja--2 {
      align-self: flex-end;
      margin-left: 3.5em;
      margin-top: -1.3em;
      padding: 1em 1.35em 1.35em 1.35em;
      z-index: 2;
    }

    .burbuja--3 {
      align-self: flex-start;
      margin-left: 1.7em;
      margin-top: -1.15em;
      padding: .7em 1.35em 1.35em 1.55em;
      z-index: 1;
      min-height: 5.6em;
      box-sizing: border-box;
    }

    .burbuja--3 .burbuja__text {
      text-align: left;
      display: inline-block;
      max-width: 11ch;
      white-space: normal;
      word-break: normal;
      overflow-wrap: break-word;
      line-height: 1.05;
    }

    .burbuja__text {
      position: relative;
      z-index: 1;
      font-size: 1em;
      font-weight: 800;
      line-height: 1;
      text-align: center;
    }
  </style>
@endpush
