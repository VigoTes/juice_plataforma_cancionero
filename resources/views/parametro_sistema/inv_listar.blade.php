@foreach ($modulos as $nombre_modulo => $parametros)
  <h1 class="text-primary  pb-2">
    Módulo {{ $nombre_modulo }}
  </h1>


  <div class=" ">

    <div class="row">


      @foreach ($parametros as $parametro)
        <div class="col-12 col-sm-3">


          <div class="card">
            <div class="card-header font-weight-bold">
              {{ $parametro->codigo }}
            </div>

            <div class="card-body">
              <div class="row">

                <div class="col-12 col-sm-6">
                  <label class="mb-0">
                    Valor :
                  </label>
                  @if ($parametro->esBoolean())
                    <div class="bool_state {{ $parametro->valor }}">
                      {{ $parametro->valor }}
                    </div>
                  @else
                    <input type="text" class="form-control form-control-sm" value="{{ $parametro->valor }}" readonly>
                  @endif

                </div>
                <div class="col-12 col-sm-6">
                  <label class="mb-0">
                    Tipo
                  </label>
                  <input type="text" class="form-control form-control-sm" value="{{ $parametro->getTipo() }}" readonly>

                </div>


                <div class="col-12">
                  <label class="mb-0">
                    Descripción
                  </label>
                  <div class="param-description">
                    {{ $parametro->getDescripcion() }}
                  </div>
                </div>

                @if ($parametro->fecha_hora_actualizacion)
                  <div class="col-12 mt-2">
                    <label class="mb-0">
                      Última modificación
                    </label>
                    <div class="param-description">
                      Actualizado el {{ $parametro->getFechaHoraActualizacion() }}
                    </div>
                  </div>
                @endif











              </div>
            </div>
            <div class="card-footer text-right">
              <button onclick="clickEditarParametro('{{ $parametro->codigo }}')" class="btn btn-info btn-sm" data-toggle="modal"
                data-target="#ModalParametro">
                <i class="fas fa-pen  fa-sm"></i>
              </button>
              <button onclick="clickEliminarParametro('{{ $parametro->codigo }}')" class="btn btn-danger btn-sm">
                <i class="fas fa-trash  fa-sm"></i>
              </button>
            </div>

          </div>
        </div>
      @endforeach


    </div>
  </div>
@endforeach
<style>
  .listar-parametros .valor {
    background-color: #dce1f1;
    border-radius: 5px;
  }

  .fontSize16 {
    font-size: 16pt;
  }
</style>
