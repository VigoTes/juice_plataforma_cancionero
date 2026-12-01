<table class="table table-striped table-bordered table-condensed table-hover celdas_sin_padding2">
  <thead>
    <tr>
      <th class="text-center">
        ID
      </th>
      <th class="text-center">
        Nombre
      </th>

      <th class="text-center">
        Opciones
      </th>
    </tr>
  </thead>
  <tbody>

    @foreach ($listmodelsname as $objectname)
      <tr class="col-12 col-sm-3">
        <td class="text-center">
          {{ $objectname->getId() }}
        </td>
        <td class="text-center">
          {{ $objectname->nombre }}
        </td>

        <td class="text-center">


          <button class="btn btn-sm btn-warning" type="button" onclick="clickEditarmodelname({{ $objectname->getId() }})">
            <i class="fas fa-pen"></i>
          </button>


          @php
            $disabled = '';
            if (!$objectname->sePuedeEliminar()) {
                $disabled = "disabled title='No se puede eliminar porque hay registros que utilizan thisgenero objectname'";
            }
          @endphp
          <button class="ml-1 btn btn-sm btn-danger" @php echo $disabled; @endphp type="button"
            onclick="clickEliminarmodelname({{ $objectname->getId() }},'{{ $objectname->nombre }}')">
            <i class="fas fa-trash"></i>
          </button>
        </td>



      </tr>
    @endforeach

  </tbody>
</table>
