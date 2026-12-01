<div class="modal-header">
  <h5 class="modal-title">
    Ver Ejecución {{ $ejecucion->getId() }}
  </h5>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>
<div class="modal-body">

  <div class="row">
    <div class="col-12 col-sm-6">
      <label class="mb-0">
        Fecha Hora Inicio
      </label>
      <div>
        {{ $ejecucion->getFechaHoraInicio() }}
      </div>
    </div>



    <div class="col-12 col-sm-6">
      <label class="mb-0">
        Fecha Hora Fin
      </label>
      <div>
        {{ $ejecucion->getFechaHoraFin() }}
      </div>
    </div>


    <div class="col-12 col-sm-6">
      <label class="mb-0">
        Tipo
      </label>
      <div>
        {{ $ejecucion->tipo }}
      </div>
    </div>


    <div class="col-12 col-sm-6">
      <label class="mb-0">
        Estado
      </label>
      <div class="{{ $ejecucion->estado }}">
        {{ $ejecucion->estado }}
      </div>
    </div>


    <div class="col-12">
      <label class="mb-0">
        Log de ejecución:
      </label>
      <textarea class="form-control" rows="20" readonly>{{ $ejecucion->log }}</textarea>
    </div>
  </div>


</div>
