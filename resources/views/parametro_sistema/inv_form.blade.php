<div class="modal-header">
  <h5 class="modal-title">
    {{ $title }}
  </h5>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>
<div class="modal-body">


  <form id="form_parametro" name="form_parametro" action="" method="POST">

    @csrf

    <div class="row">

      <div class="col-12">
        <label for="" class="mb-0">
          Código
        </label>
        <input type="text" name="codigo" id="codigo" class="form-control" value="{{ $parametro->codigo }}" readonly>
      </div>



      <div class="col-12">
        <label for="" class="mb-0">
          Valor
        </label>
        @if ($parametro->esString())
          <input type="text" class="form-control" id="input_value_string" value="{{ $parametro->valor }}"
            oninput="updateValueParameter(this.value)">
        @endif
        @if ($parametro->esInt())
          <input type="number" class=" form-control" id="input_value_int" value="{{ $parametro->valor }}"
            oninput="updateValueParameter(this.value)">
        @endif
        @if ($parametro->esBoolean())
          <div class="" id="">

            <input type="checkbox" class="cursor-pointer" id="input_value_boolean" name="input_value_boolean"
              onchange="updateValueParameterFromToggle(this)" {{ $parametro->getCheckedBoolean() }}>



          </div>
        @endif
        @if ($parametro->esLargeString())
          <textarea type="text" class=" form-control" id="input_value_large_string" oninput="updateValueParameter(this.value)">{{ $parametro->valor }}</textarea>
        @endif


        <div class="d-flex m-1">
          <input type="text" class="ml-auto mostrador-valor" name="valor" id="valor" readonly value="{{ $parametro->valor }}">
        </div>

      </div>


      <div class="col-12">
        <label for="" class="mb-0">Descripción</label>
        <textarea class="form-control" name="descripcion" id="descripcion" cols="" rows="5">{{ $parametro->getDescripcion() }}</textarea>

      </div>




    </div>

  </form>

</div>
<div class="modal-footer">


  <button type="button" class="m-1 btn btn-primary" onclick="clickGuardarNuevoParametro()">
    Guardar <i class="fas fa-save"></i>
  </button>
</div>
