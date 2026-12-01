<tr class="item-categoria">
  <td class="text-center align-middle">
    <input type="number" name="categorias_orden[]" class="form-control form-control-sm text-center categoria-orden" value="{{ $orden ?? 1 }}" min="1" style="width: 60px; margin: 0 auto;">
  </td>
  <td class="align-middle">
    <input type="text" class="form-control form-control-sm font-weight-bold" name="categorias[]" value="{{ $categoria ?? '' }}" placeholder="Ej: Cortometraje de Animación Peruano" maxlength="50">
  </td>
  <td class="text-center align-middle text-nowrap">
    <button type="button" class="btn btn-sm btn-danger" onclick="eliminarCategoria(this)" title="Eliminar Categoría">
      <i class="fas fa-trash-alt"></i>
    </button>
  </td>
</tr>
