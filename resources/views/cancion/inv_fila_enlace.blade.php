<tr class="fila_enlace">
  <td>
    <select class="form-control form-control-sm" name="enlace_plataforma[]">
      @foreach ($plataformas as $value => $label)
        <option value="{{ $value }}" @if ($fila['plataforma'] == $value) selected @endif>{{ $label }}</option>
      @endforeach
    </select>
  </td>
  <td>
    <input type="text" class="form-control form-control-sm mb-1" name="enlace_nombre[]" maxlength="100" value="{{ $fila['nombre'] }}"
      placeholder="Nombre del botón">
    <input type="text" class="form-control form-control-sm" name="enlace_accion[]" maxlength="50" value="{{ $fila['accion'] }}"
      placeholder="Escuchar" title="Texto de la acción (ej: Ver videolyric). Vacío = el de la plataforma">
  </td>
  <td>
    <input type="url" class="form-control form-control-sm" name="enlace_url[]" maxlength="500" value="{{ $fila['url'] }}" placeholder="https://...">
  </td>
  <td class="text-nowrap text-center">
    <button type="button" class="btn btn-xs btn-outline-secondary" onclick="moverEnlace(this, -1)" title="Subir"><i class="fas fa-arrow-up"></i></button>
    <button type="button" class="btn btn-xs btn-outline-secondary" onclick="moverEnlace(this, 1)" title="Bajar"><i class="fas fa-arrow-down"></i></button>
    <button type="button" class="btn btn-xs btn-outline-danger" onclick="eliminarEnlace(this)" title="Quitar"><i class="fas fa-times"></i></button>
  </td>
</tr>
