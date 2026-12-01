@extends('Layout.Plantilla')

@section('titulo')
  {{ $title }}
@endsection

@section('contenido')
  @include('Layout.MensajeEmergenteDatos')


  <form method = "POST" action = "{{ $action }}" id="form_rol" name="form_rol" enctype="multipart/form-data">
    <input type="hidden" name="codRol" id="codRol" value="{{ $rol->codRol }}">
    @csrf

    <div class="row">
      <div class="col-sm-2"></div>
      <div class="col-12 col-sm-8">

        <div class="card mx-2">
          <div class="card-header ui-sortable-handle" style="cursor: move;">
            <div class="d-flex flex-row">
              <div class="fontSize16">
                {{ $title }}
              </div>
              <div class="ml-auto">

                <button class="btn btn-primary btn-sm" type="button" onclick="mostrarContenidoCopiar()">
                  Copiar <i class="fas fa-copy"></i>
                </button>

                <button class="btn btn-success btn-sm" type="button" onclick="abrirModalImportar()">
                  Importar <i class="fas fa-upload"></i>
                </button>

              </div>

            </div>
          </div>
          <div class="card-body">
            <div class="row ">

              <div class="col-12  ">
                <label for="" class="">
                  Nombre:
                </label>
                <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $rol->nombre }}">
              </div>

              <div class="col-12 hidden mt-3" id="contenido_copiar">
                <label for="" class="mb-0">
                  Códigos de permisos otorgados:
                </label>
                <input type="text" class="form-control" name="json_array_permisos" id="json_array_permisos"
                  value="{{ json_encode($permisos_otorgados) }}" readonly>

              </div>



              <div class="col-12 d-flex mt-3 mb-1">
                <div>
                  <label class="mb-0">
                    Configuración de Permisos
                  </label>

                </div>
                <div class="text-right ml-auto">
                  <input type="text" class="form-control form-control-sm" id="buscar" placeholder="Buscar" oninput="filtrarPermisos()">
                </div>
              </div>
              <div class="col-12 max_h_300">


                <table class="table table-sm table-hover table-bordered   ">
                  <thead>

                    <tr class="cabecera_fijada">
                      <th>
                        Código
                      </th>
                      <th>
                        Descripción
                      </th>
                      <th class="text-center">
                        Estado
                      </th>
                    </tr>
                  </thead>
                  <tbody>
                    @php
                      $i = 0;
                    @endphp
                    @foreach ($permisos_existentes as $codigo_permiso => $descripcion)
                      <tr class="fila_detectable" data-text="{{ $codigo_permiso }} {{ $descripcion }}">
                        <td>
                          {{ $codigo_permiso }}
                        </td>
                        <td>
                          {{ $descripcion }}
                        </td>
                        <td class="text-center">
                          @include('ComponentesUI.marac_toggle', [
                              'seccion' => 'html',
                              'initial_int_value' => in_array($codigo_permiso, $permisos_otorgados) ? 1 : 0,
                              'name' => 'toggle_' . $i,
                              'on_change_function_name' => 'togglePermiso',
                              'extra' => $codigo_permiso,
                          ])
                        </td>
                      </tr>
                      @php
                        $i++;
                      @endphp
                    @endforeach
                  </tbody>


                </table>

              </div>


            </div>
          </div>
          <div class="card-footer d-flex">
            <div class="ml-auto ">
              <button type="button" class="btn btn-success" onclick="clickGuardar()">
                <i class='fas fa-save'></i>
                Guardar
              </button>
            </div>

          </div>
        </div>



      </div>

      <div class="col-sm-2"></div>
    </div>

    <div class="text-left">

      <a href="{{ route('rol.listar') }}" class='btn btn-info '>
        <i class="fas fa-arrow-left"></i>
        Regresar al listado
      </a>

    </div>



  </form>


  <div class="modal fade" id="ModalImportar" tabindex="-1" aria-labelledby="" aria-hidden="true">
    <div class="modal-xl modal-dialog modal modal-dialog-centered">
      <div class="modal-content" id="">
        <div class="modal-header">
          <h5 class="modal-title">
            Importar permisos de otro rol
          </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-12">
              <label class="mb-0">
                Pegue aquí lo copiado del otro rol
              </label>
              <textarea id="contenido_importar" class="form-control" rows="3"></textarea>
            </div>



          </div>


        </div>
        <div class="modal-footer text-right">

          <button class="btn btn-success" onclick="ejecutarImportacion()">
            <i class='fas fa-save'></i>
            Importar

          </button>

        </div>

      </div>
    </div>
  </div>
@endsection
@section('script')
  <script>
    $(document).ready(function() {
      LOADER.hideFast()

    });

    function clickGuardar() {
      msj = validarFormulario();
      if (msj != '') {
        alerta(msj);
        return;
      }

      confirmarConMensaje('Confirmacion', '¿Desea guardar la información?', 'warning', function() {
        LOADER.showFast()
        document.form_rol.submit();

      });
    }



    function validarFormulario() {

      limpiarEstilos(['nombre'])
      msj = "";

      msj = validarTamañoMaximoYNulidad(msj, 'nombre', 200, 'Nombre');

      return msj;
    }

    function togglePermiso(name, int_value, extra) {
      console.log('cambio de permiso ' + name + ' valor ' + int_value);
      const permiso = extra;
      let array_actual = JSON.parse(getVal('json_array_permisos'));
      if (int_value == 1) {
        //lo agregamos al array 
        array_actual.push(permiso);
      } else {
        //lo eliminamos del array 
        array_actual = array_actual.filter(function(item) {
          return item != permiso;
        });
      }

      setVal('json_array_permisos', JSON.stringify(array_actual));

    }

    function filtrarPermisos() {
      const filas = document.querySelectorAll('.fila_detectable');
      for (let i = 0; i < filas.length; i++) {
        const fila = filas[i];
        const text = fila.getAttribute('data-text');
        const buscado = document.getElementById('buscar').value;
        if (text.toLowerCase().indexOf(buscado.toLowerCase()) == -1) {
          fila.classList.add('hidden');
        } else {
          fila.classList.remove('hidden');
        }
      }

    }

    var ModalImportar = new bootstrap.Modal(document.getElementById("ModalImportar"), {});

    function mostrarContenidoCopiar() {

      const contenido_copiar = document.getElementById('contenido_copiar');
      contenido_copiar.classList.remove('hidden');
    }

    function abrirModalImportar() {
      ModalImportar.show();

    }



    function ejecutarImportacion() {
      const contenido_importar = getVal('contenido_importar');
      if (contenido_importar == "") {
        alerta("Debe pegar el contenido del rol que quiere importar");
        return;
      }

      let codigos_importar = null;
      try {
        codigos_importar = JSON.parse(contenido_importar);
      } catch (error) {
        alerta("No se pudo leer el contenido del rol que quiere importar");
        return;
      }

      console.log("codigos_importar", codigos_importar);


      //obtenemos todos los inputs de los toggles
      const array_inputs_toggles = document.querySelectorAll('.marac_toggle input');
      for (let i = 0; i < array_inputs_toggles.length; i++) {
        const input = array_inputs_toggles[i];
        const name = input.getAttribute('data-name');
        const codigo_permiso = input.getAttribute('data-extra');

        const is_selected = codigos_importar.includes(codigo_permiso);

        marac_toggle_set_value(name, is_selected)
      }


      setVal('json_array_permisos', JSON.stringify(codigos_importar));
      ModalImportar.hide();
    }
  </script>
@endsection
@section('estilos')
  <style>
    .max_h_300 {
      max-height: 600px;
      overflow-y: auto;
    }


    .cabecera_fijada {
      position: sticky;
      top: 1px;
      z-index: 2;
      outline: 1px solid #b1b1b1;

      background: #fff;
    }
  </style>
@endsection
