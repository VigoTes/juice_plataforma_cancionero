@php
    // Preparamos el código que irá dentro del <td>
    if ($type == 'date') {
        $contenido_celda = '{{ $' . $objectname . '->get' . $namePascal . '() }}';
    } else {
        $contenido_celda = '{{ $' . $objectname . '->' . $name . ' }}';
    }
@endphp

<td>
    {!! $contenido_celda !!}
</td>