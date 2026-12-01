@extends('Layout.Plantilla')
@section('titulo')
  Flujograma
@endsection

@section('contenido')
  @include('Layout.MensajeEmergenteDatos')

  <div class="row p-2">

    <div class="col-12">

      <div class="card">
        <div class="card-header">
          <ul class="nav nav-tabs card-header-tabs" role="tablist">
            <li class="nav-item">
              <a class="nav-link active" data-toggle="tab" href="#v2" role="tab">
                Aynimation API v2
              </a>
            </li>
          </ul>
        </div>
        <div class="card-body tab-content">
          <div class="tab-pane fade  show active" id="v2" role="tabpanel">

            <div class="row">
              <div class="col-12 col-sm-6">
                <div class="">
                  <label class="mb-0">
                    RUC
                  </label>
                  <div class="d-flex">
                    <input type="text" name="ruc" id="ruc" class="form-control" placeholder="" value="20613523961">
                    <button type="button" onclick="busqueda_individual_ruc()" class="btn btn-success">
                      <i class="fas fa-search"></i>
                    </button>
                  </div>

                </div>


                <textarea class="form-control form-control-sm mt-2" id="respuesta_ruc" rows="18" readonly></textarea>


              </div>



              <div class="col-12 col-sm-6">
                <div class="">
                  <label class="mb-0">
                    DNI
                  </label>
                  <div class="d-flex">
                    <input type="text" name="dni" id="dni" class="form-control" placeholder="" value="71208489">
                    <button type="button" onclick="busqueda_individual_dni()" class="btn btn-success">
                      <i class="fas fa-search"></i>
                    </button>
                  </div>
                </div>
                <textarea class="form-control form-control-sm mt-2" id="respuesta_dni" rows="18" readonly></textarea>
              </div>



              <div class="col-12 col-sm-6">
                <div class="">
                  <label class="mb-0">
                    Razón Social
                  </label>
                  <div class="d-flex">
                    <input type="text" id="razon_social" class="form-control" placeholder="" value="software">
                    <button type="button" onclick="busqueda_por_razon_social()" class="btn btn-success">
                      <i class="fas fa-search"></i>
                    </button>
                  </div>
                </div>
                <textarea class="form-control form-control-sm mt-2" id="respuesta_busqueda_razon" rows="18" readonly></textarea>
              </div>


              <div class="col-12 col-sm-6">
                <div class="">
                  <label class="mb-0">
                    Búsqueda compleja por nombres, apellidos
                  </label>
                  <div class="d-flex">

                    <div>
                      <input type="text" id="busqueda_nombres" class="form-control" placeholder="Nombres" value="diego">
                      <div class="d-flex">

                        @include('ComponentesUI.marac_toggle', [
                            'seccion' => 'html',
                            'initial_int_value' => 0,
                            'name' => 'sc_nombres',
                        ])



                        <div class="texto_toggle">
                          Buscar subcadenas
                        </div>

                      </div>


                    </div>
                    <div>
                      <input type="text" id="busqueda_apellido_paterno" class="form-control" placeholder="Ap. Paterno" value="vigo">


                      <div class="d-flex">
                        @include('ComponentesUI.marac_toggle', [
                            'seccion' => 'html',
                            'initial_int_value' => 0,
                            'name' => 'sc_apellido_paterno',
                        ])
                        <div class="texto_toggle">
                          Buscar subcadenas
                        </div>

                      </div>

                    </div>
                    <div>
                      <input type="text" id="busqueda_apellido_materno" class="form-control" placeholder="Ap. Materno" value="">


                      <div class="d-flex">
                        @include('ComponentesUI.marac_toggle', [
                            'seccion' => 'html',
                            'initial_int_value' => 0,
                            'name' => 'sc_apellido_materno',
                        ])
                        <div class="texto_toggle">
                          Buscar subcadenas
                        </div>

                      </div>

                    </div>

                    <button type="button" onclick="busqueda_por_nombres()" class="btn btn-success">
                      <i class="fas fa-search"></i>
                    </button>
                  </div>

                </div>


                <textarea class="form-control form-control-sm mt-2" id="respuesta_busqueda_nombres" rows="18" readonly></textarea>


              </div>


              <div class="col-12 col-sm-6">
                <div>

                  <div class="row">
                    <div class="col-12">
                      EXTRAER DATA DE UNA FACTURA
                    </div>

                    <div class="col-12 col-sm-3">
                      <label class="mb-0">
                        RUC Receptor
                      </label>
                      <input type="text" id="ruc_receptor" value="20613523961" class="form-control">
                    </div>
                    <div class="col-12 col-sm-9">
                      <label class="mb-0">
                        Razón social Receptor
                      </label>
                      <input type="text" id="razon_social_receptor" value="MaracSoft Consultoría y software" class="form-control">
                    </div>
                    <div class="col-12 col-sm-4">

                      <input type="file" id="archivo_factura">

                    </div>
                    <div class="col-12 col-sm-8 text-right">

                      @include('ComponentesUI.async_button_html', [
                          'async_function_name' => 'clickExtraerFactura',
                          'name' => 'factura',
                          'button_class' => 'btn btn-success btn-sm',
                          'icon' => 'fas fa-search',
                      ])
                    </div>

                  </div>




                </div>
                <div>

                </div>
                <div>
                  <textarea class="form-control form-control-sm mt-2" id="respuesta_factura" rows="18" readonly></textarea>
                </div>

              </div>







              <div class="col-12 col-sm-6">
                <div>

                  <div class="row">
                    <div class="col-12">
                      DAR - Extraer gasto
                    </div>

                    <div class="col-12 col-sm-3">
                      <label class="mb-0">
                        RUC Receptor
                      </label>
                      <input type="text" id="ruc_receptor_dar" value="20508802651" class="form-control">
                    </div>
                    <div class="col-12 col-sm-9">
                      <label class="mb-0">
                        Razón social Receptor
                      </label>
                      <input type="text" id="razon_social_receptor_dar" value="DERECHO, AMBIENTE Y RECURSOS NATURALES"
                        class="form-control">
                    </div>
                    <div class="col-12 col-sm-4">

                      <input type="file" id="archivo_gasto_dar">

                    </div>
                    <div class="col-12 col-sm-8 text-right">

                      @include('ComponentesUI.async_button_html', [
                          'async_function_name' => 'clickExtraerGastoDar',
                          'name' => 'gasto_dar2',
                          'button_class' => 'btn btn-success btn-sm',
                          'icon' => 'fas fa-search',
                      ])
                    </div>

                  </div>




                </div>
                <div>

                </div>
                <div>
                  <textarea class="form-control form-control-sm mt-2" id="respuesta_gasto_dar" rows="18" readonly></textarea>
                </div>

              </div>



              <div class="col-12 col-sm-6">
                <div>

                  <div class="row">
                    <div class="col-12">
                      DAR - Extraer lista de asistencia
                    </div>



                    <div class="col-12 col-sm-4">

                      <input type="file" id="archivo_asistencia_dar">

                    </div>
                    <div class="col-12 col-sm-8 text-right">

                      @include('ComponentesUI.async_button_html', [
                          'async_function_name' => 'clickExtraerListaAsistencia',
                          'name' => 'asistencia_dar',
                          'button_class' => 'btn btn-success btn-sm',
                          'icon' => 'fas fa-search',
                      ])
                    </div>

                  </div>




                </div>
                <div>

                </div>
                <div>
                  <textarea class="form-control form-control-sm mt-2" id="respuesta_asistencia_dar" rows="18" readonly></textarea>
                </div>

              </div>








              <div class="col-12 col-sm-6">
                <div>

                  <div class="row">


                    <div class="col-12  ">
                      <div class="d-flex">


                        <label for="">
                          DAR - Resumir lista asistencia
                        </label>
                        <div>

                          @include('ComponentesUI.async_button_html', [
                              'async_function_name' => 'clickResumirAsistenciaDar',
                              'name' => 'resumen_asistencia_dar',
                              'button_class' => 'btn btn-success btn-xs',
                              'icon' => 'fas fa-search',
                          ])
                        </div>
                      </div>

                      <textarea class="form-control" id="json_lista_asistencia" rows="2"></textarea>
                    </div>


                  </div>




                </div>
                <div>

                </div>
                <div>
                  <textarea class="form-control form-control-sm mt-2" id="respuesta_resumen_asistencia_dar" rows="18" readonly></textarea>
                </div>

              </div>









              <div class="col-12 col-sm-6">
                <div>
                  <label class="mb-0">
                    Extraer datos de un pago
                  </label>

                  @include('ComponentesUI.async_button_html', [
                      'async_function_name' => 'clickExtraerPago',
                      'name' => 'pago',
                      'button_class' => 'btn btn-success btn-sm',
                      'icon' => 'fas fa-search',
                  ])


                </div>
                <div>
                  <input type="file" id="archivo_pago">
                </div>
                <div>
                  <textarea class="form-control form-control-sm mt-2" id="respuesta_pago" rows="18" readonly></textarea>
                </div>
              </div>

              <div class="col-12 col-sm-6">
                <div>
                  <label class="mb-0">
                    Extraer datos de una transferencia (pagoburs)
                  </label>

                  @include('ComponentesUI.async_button_html', [
                      'async_function_name' => 'clickExtraerTransferencia',
                      'name' => 'transferencia',
                      'button_class' => 'btn btn-success btn-sm',
                      'icon' => 'fas fa-search',
                  ])


                </div>
                <div>
                  <input type="file" id="archivo_transferencia">
                </div>
                <div>
                  <textarea class="form-control form-control-sm mt-2" id="respuesta_transferencia" rows="18" readonly></textarea>
                </div>
              </div>




              <div class="col-12 col-sm-6">
                <div>
                  <label class="mb-0">
                    Extraer datos de una transferencia bancaria
                  </label>

                  @include('ComponentesUI.async_button_html', [
                      'async_function_name' => 'clickExtraerTransferenciaBancaria',
                      'name' => 'transferencia_bancaria',
                      'button_class' => 'btn btn-success btn-sm',
                      'icon' => 'fas fa-search',
                  ])


                </div>
                <div>
                  <input type="file" id="archivo_transferencia_bancaria">
                </div>
                <div>
                  <textarea class="form-control form-control-sm mt-2" id="respuesta_transferencia_bancaria" rows="18" readonly></textarea>
                </div>
              </div>










              <div class="col-12"></div>


              <div class="col-12 col-sm-4">
                <div class="d-flex">
                  <label class="mb-0">
                    DNI multiple
                  </label>
                  <button type="button" onclick="busqueda_multiple_dni()" class="btn btn-success btn-xs">
                    <i class="fas fa-search"></i>
                  </button>

                </div>

                <textarea class="form-control form-control-sm mt-2" id="multiple_request_dni" rows="6"></textarea>
                <textarea class="form-control form-control-sm mt-2" id="multiple_response_dni" rows="18" readonly></textarea>
              </div>


              <div class="col-12 col-sm-8">
                <div class="d-flex">
                  <label class="mb-0">
                    RUC multiple
                  </label>
                  <button type="button" onclick="busqueda_multiple_ruc()" class="btn btn-success btn-xs">
                    <i class="fas fa-search"></i>
                  </button>

                </div>

                <textarea class="form-control form-control-sm mt-2" id="multiple_request_ruc" rows="6"></textarea>
                <textarea class="form-control form-control-sm mt-2" id="multiple_response_ruc" rows="18" readonly></textarea>
              </div>



            </div>











          </div>
        </div>
      </div>




    </div>









  </div>
@endsection

@section('script')
  <script>
    $(document).ready(function() {




      const multiple_dni_data = {
        dnis_array: [
          '71208489',
          '71208488',
          '71208487',
          '71208486',
          '71208485',
          '26682687',
          '26682688',
        ],

        nombre_usuario_logeado: "Diego ernesto vigo briones",
        access_token: AccessToken
      };

      const multiple_ruc_data = {
        rucs_array: [
          '10712084893',
          '20613523961',
          '20613521234'
        ],

        nombre_usuario_logeado: "Diego ernesto vigo briones",
        access_token: AccessToken
      };


      setVal('multiple_request_dni', JSON.stringify(multiple_dni_data, null, 2));
      setVal('multiple_request_ruc', JSON.stringify(multiple_ruc_data, null, 2));


      LOADER.hideFast();


    });
  </script>
  <script>
    /* VERSION 2 */
    function busqueda_individual_ruc() {
      const data = {
        ruc: getVal('ruc'),
        nombre_usuario_logeado: "Diego ernesto vigo briones2",
        access_token: AccessToken
      };
      setVal('respuesta_ruc', "");

      $.post('/api/v2/consulta/ruc', data, function(response_str) {
        console.log(response_str);
        const response = JSON.parse(response_str);

        setVal('respuesta_ruc', JSON.stringify(response, null, 2));
      });

    }

    function busqueda_individual_dni() {
      const data = {
        dni: getVal('dni'),
        nombre_usuario_logeado: "Diego ernesto vigo briones3",
        access_token: AccessToken
      };
      setVal('respuesta_dni', "");

      $.post('/api/v2/consulta/dni', data, function(response_str) {
        const response = JSON.parse(response_str);

        setVal('respuesta_dni', JSON.stringify(response, null, 2));
      });

    }





    function busqueda_multiple_dni() {


      setVal('multiple_response_dni', "");
      const json = JSON.parse(getVal('multiple_request_dni'));

      $.post('/api/v2/consulta/dni_multiple', json, function(response_str) {
        const response = JSON.parse(response_str);

        setVal('multiple_response_dni', JSON.stringify(response, null, 2));
      });

    }

    function busqueda_por_nombres() {
      //no validaremos porque justo esa es la idea del testing
      setVal('respuesta_busqueda_nombres', '');

      const busqueda_nombres = getVal('busqueda_nombres');
      const busqueda_apellido_paterno = getVal('busqueda_apellido_paterno');
      const busqueda_apellido_materno = getVal('busqueda_apellido_materno');
      const sc_nombres = getVal('sc_nombres');
      const sc_apellido_paterno = getVal('sc_apellido_paterno');
      const sc_apellido_materno = getVal('sc_apellido_materno');

      const json = {
        nombres: busqueda_nombres,
        apellidoPaterno: busqueda_apellido_paterno,
        apellidoMaterno: busqueda_apellido_materno,
        buscar_subcadenas_nombres: sc_nombres,
        buscar_subcadenas_apellido_paterno: sc_apellido_paterno,
        buscar_subcadenas_apellido_materno: sc_apellido_materno,
        access_token: AccessToken
      };

      console.log(json);

      $.post('/api/v2/consulta/buscar_dni', json, function(response_str) {
        const response = JSON.parse(response_str);

        setVal('respuesta_busqueda_nombres', JSON.stringify(response, null, 2));
      });

    }


    function busqueda_por_razon_social() {
      //no validaremos porque justo esa es la idea del testing
      setVal('respuesta_busqueda_razon', '');

      const razon_social = getVal('razon_social');


      const json = {
        razon_social: razon_social,
        nombre_usuario_logeado: "Diego ernesto vigo briones",
        access_token: AccessToken
      };

      console.log(json);

      $.post('/api/v2/consulta/buscar_razon_social', json, function(response_str) {
        const response = JSON.parse(response_str);

        setVal('respuesta_busqueda_razon', JSON.stringify(response, null, 2));
      });

    }




    function busqueda_multiple_ruc() {


      setVal('multiple_response_ruc', "");
      const json = JSON.parse(getVal('multiple_request_ruc'));

      $.post('/api/v2/consulta/ruc_multiple', json, function(response_str) {
        const response = JSON.parse(response_str);

        setVal('multiple_response_ruc', JSON.stringify(response, null, 2));
      });

    }
  </script>
  <script>
    async function clickExtraerFactura() {
      const file_selector = document.getElementById('archivo_factura');
      const ruta = '/api/v2/extraer_data/factura';



      const data = {
        access_token: AccessToken,
        razon_social_receptor: getVal('razon_social_receptor'),
        ruc_receptor: getVal('ruc_receptor'),
      };
      const files = file_selector.files
      const name = 'file';
      const respo_str = await async_sendPostWithFiles(ruta, data, name, files)
      const resp = JSON.parse(respo_str);

      setVal('respuesta_factura', JSON.stringify(resp, null, 2));
    }
  </script>

  <script>
    async function clickExtraerGastoDar() {
      setVal('respuesta_gasto_dar', null);

      const file_selector = document.getElementById('archivo_gasto_dar');
      const ruta = '/api/v2/extraer_data/gasto_dar';

      const data = {
        access_token: AccessToken,
        razon_social_receptor: getVal('razon_social_receptor_dar'),
        ruc_receptor: getVal('ruc_receptor_dar'),
      };
      const files = file_selector.files
      const name = 'file';
      const respo_str = await async_sendPostWithFiles(ruta, data, name, files)
      const resp = JSON.parse(respo_str);

      setVal('respuesta_gasto_dar', JSON.stringify(resp, null, 2));
    }
  </script>
  <script>
    async function clickExtraerListaAsistencia() {
      setVal('respuesta_asistencia_dar', null);

      const file_selector = document.getElementById('archivo_asistencia_dar');
      const ruta = '/api/v2/extraer_data/lista_asistencia_dar';

      const data = {
        access_token: AccessToken,
      };
      const files = file_selector.files
      const name = 'file';
      const respo_str = await async_sendPostWithFiles(ruta, data, name, files)
      const resp = JSON.parse(respo_str);

      setVal('respuesta_asistencia_dar', JSON.stringify(resp, null, 2));
    }
  </script>
  <script>
    async function clickResumirAsistenciaDar() {
      setVal('respuesta_resumen_asistencia_dar', null);


      const ruta = '/api/v2/extraer_data/resumen_asistencia_dar';

      const data = {
        access_token: AccessToken,
        encoded_json: getVal('json_lista_asistencia'),
      };

      const name = 'file';
      const respo_str = await $.post(ruta, data).promise();
      const resp = JSON.parse(respo_str);

      setVal('respuesta_resumen_asistencia_dar', JSON.stringify(resp, null, 2));
    }
  </script>
  <script>
    async function clickExtraerPago() {
      const file_selector = document.getElementById('archivo_pago');
      const ruta = '/api/v2/extraer_data/pago';
      const data = {
        access_token: AccessToken
      };
      const files = file_selector.files
      const name = 'file';
      const respo_str = await async_sendPostWithFiles(ruta, data, name, files)
      const resp = JSON.parse(respo_str);

      setVal('respuesta_pago', JSON.stringify(resp, null, 2));
    }
    async function clickExtraerTransferencia() {
      const file_selector = document.getElementById('archivo_transferencia');
      const ruta = '/api/v2/extraer_data/transferencia';
      const data = {
        access_token: AccessToken
      };
      const files = file_selector.files
      const name = 'file';
      const respo_str = await async_sendPostWithFiles(ruta, data, name, files)
      const resp = JSON.parse(respo_str);

      setVal('respuesta_transferencia', JSON.stringify(resp, null, 2));
    }



    async function clickExtraerTransferenciaBancaria() {
      const file_selector = document.getElementById('archivo_transferencia_bancaria');
      const ruta = '/api/v2/extraer_data/transferencia_bancaria';
      const data = {
        access_token: AccessToken
      };
      const files = file_selector.files
      const name = 'file';
      const respo_str = await async_sendPostWithFiles(ruta, data, name, files)
      const resp = JSON.parse(respo_str);

      setVal('respuesta_transferencia_bancaria', JSON.stringify(resp, null, 2));
    }
  </script>
@endsection

@section('estilos')
  <style>
    .texto_toggle {
      font-size: 11pt;
      padding-bottom: 5px;
      margin-left: 8px;
      color: #5a5a5a;
      display: flex;
      justify-content: center;
      align-items: center;
    }
  </style>
@endsection
