@php
  $valTexto = $texto ?? ($btn['texto'] ?? '');
  $valUrl = $url ?? ($btn['url'] ?? '');
  $valClase = $clase ?? ($btn['clase'] ?? 'button button--pink');
@endphp
<tr class="fila-boton">
  <td class="align-middle">
    <input type="text" name="botones_texto[]" class="form-control form-control-sm" 
           value="{{ $valTexto }}" placeholder="Ej: Conoce nuestras bases" required>
  </td>
  <td class="align-middle">
    <input type="text" name="botones_url[]" class="form-control form-control-sm" 
           value="{{ $valUrl }}" placeholder="Ej: #convocatoria o /bases" required>
  </td>
  <td class="align-middle">
    <select name="botones_clase[]" class="form-control form-control-sm">
      <option value="button button--pink" {{ $valClase == 'button button--pink' ? 'selected' : '' }}>Rosa (Principal)</option>
      <option value="button button--green" {{ $valClase == 'button button--green' ? 'selected' : '' }}>Verde</option>
      <option value="button button--lime" {{ $valClase == 'button button--lime' ? 'selected' : '' }}>Lima</option>
      <option value="button button--navy" {{ $valClase == 'button button--navy' ? 'selected' : '' }}>Azul Marino</option>
    </select>
  </td>
  <td class="text-center align-middle text-nowrap">
    <button type="button" class="btn btn-sm btn-danger" onclick="eliminarFilaBoton(this)" title="Eliminar Botón">
      <i class="fas fa-trash-alt"></i>
    </button>
  </td>
</tr>
