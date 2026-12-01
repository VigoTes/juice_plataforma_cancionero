@php
    // Preparar código que se imprimirá en el archivo final
    // Ejemplo resultado: {{ $producto->nombre }}
    if ($type == 'date') {
        $valor_generado = '{{ $' . $objectname . '->get' . $namePascal . '() }}';
    } else {
        $valor_generado = '{{ $' . $objectname . '->' . $name . ' }}';
    }
@endphp

<div class="col-12 col-sm-6">
    <label for="{{ $name }}" class="mb-0">
      {{ $label }}:
    </label>

    @switch($type)
        @case('textarea')
            <textarea class="form-control" id="{{ $name }}" name="{{ $name }}" rows="3" placeholder="">{!! $valor_generado !!}</textarea>
            @break

        @case('number_input')
            <input type="number" class="form-control" id="{{ $name }}" name="{{ $name }}" value="{!! $valor_generado !!}" placeholder="">
            @break

        @case('date')
            <input type="text" class="form-control datepicker text-center" id="{{ $name }}" name="{{ $name }}" value="{!! $valor_generado !!}" placeholder="dd/mm/yyyy">
            @break

        @default
            <input type="text" class="form-control" id="{{ $name }}" name="{{ $name }}" value="{!! $valor_generado !!}" placeholder="">
    @endswitch
</div>