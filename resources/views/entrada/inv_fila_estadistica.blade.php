<tr class="item-estadistica">
  <td class="text-center align-middle">
    <input type="number" name="stats_orden[]" class="form-control form-control-sm text-center stat-orden" value="{{ $orden ?? 1 }}" min="1" style="width: 60px; margin: 0 auto;">
  </td>
  <td class="align-middle">
    <input type="text" class="form-control form-control-sm font-weight-bold" name="stats_valor[]" value="{{ $valor ?? '' }}" placeholder="Ej: +180">
  </td>
  <td class="align-middle">
    <input type="text" class="form-control form-control-sm" name="stats_etiqueta[]" value="{{ $etiqueta ?? '' }}" placeholder="Ej: Asistentes presenciales">
  </td>
  <td class="text-center align-middle text-nowrap">
    <button type="button" class="btn btn-sm btn-danger" onclick="eliminarEstadistica(this)" title="Eliminar Dato">
      <i class="fas fa-trash-alt"></i>
    </button>
  </td>
</tr>
