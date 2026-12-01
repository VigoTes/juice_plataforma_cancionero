@php
  $desplegable = new App\UI\UIDesplegable('Filtrar');

@endphp

@if ($hacerDesplegable)
  {{ $desplegable->renderOpen() }}
@endif


<form action="" name="filtros_form_{{ $r }}">


  <div class="filter_container my-2">

    <div class="d-flex flex-row justify-content-between ">
      <div></div>
      <div>
        <div class="titulo_filtros_container">
          <i class="fas fa-filter mr-1"></i>
          Filtros para buscar
        </div>

      </div>
      <div class="cantidad_filtros_activos {{ $cantidad_filtro_activos > 0 ? 'activo' : 'text-muted' }}">
        @if ($cantidad_filtro_activos > 0)
          {{ $cantidad_filtro_activos }}
          @if ($cantidad_filtro_activos > 1)
            filtros activos
          @else
            filtro activo
          @endif
        @else
          Ningún filtro aplicado
        @endif

      </div>

    </div>






    <div class="d-flex flex-row align-items-end   flex-wrap" id="componente_filtros_{{ $r }}">




      @php
        $i = 0;
      @endphp
      @foreach ($filtros as $filtro)
        @php
          $modificadorTamaño = '';
          if ($filtro['size'] != '') {
              $modificadorTamaño = 'form-control-' . $filtro['size'];
          }

          $styles = '';
          if ($filtro['max_width'] != '') {
              $styles .= 'max-width: ' . $filtro['max_width'] . ' ;';
          }

          $name = $filtro['name'] . '.' . $filtro['function'];
          $id = $name . '_' . $r;

          $filtro['value'] = '';
          if (array_key_exists($filtro['name'], $filtros_usados)) {
              //Verificamos si en los filtros usados actualmente está incluido este filtro, si sí -> le asignamos el valor que viene en la URL
              $filtro['value'] = $filtros_usados[$filtro['name']];
          }
        @endphp
        <div class="m-1">

          @if ($filtro['show_label'])
            <label for="" class="fontSize10 mb-0">
              {{ $filtro['label'] }}
            </label>
          @endif


          @switch($filtro['type'])
            @case('text')
              <input type="text" class="form-control {{ $modificadorTamaño }} {{ $filtro['value'] ? 'filtro_activo' : '' }} "
                id="{{ $id }}" value="{{ $filtro['value'] }}" placeholder="{{ $filtro['placeholder'] }}">
            @break

            @case('date')
              <div class="input-group date form_date mr-1" data-date-format="dd/mm/yyyy" data-provide="datepicker">
                <input type="text" class="form-control {{ $modificadorTamaño }} w-date {{ $filtro['value'] ? 'filtro_activo' : '' }}"
                  id="{{ $id }}" value="{{ $filtro['value'] }}" placeholder="{{ $filtro['placeholder'] }}">
                <div class="input-group-btn d-flex flex-col align-items-center">
                  <button class="btn btn-primary btn-sm date-set" type="button">
                    <i class="fa fa-calendar"></i>
                  </button>
                </div>
              </div>
            @break

            @case('select')
              <select style="{{ $styles }}"
                class="form-control {{ $modificadorTamaño }} {{ $filtro['value'] ? 'filtro_activo' : '' }} " id="{{ $id }}">
                <option value="">
                  {{ $filtro['placeholder'] }}
                </option>

                @foreach ($filtro['options'] as $option)
                  @php

                    if (is_null($filtro['options_id_field'])) {
                        //si no se le indicó nada, usara el getId() porque es un modelo de laravel

                        $actual_id = $option->getId();
                    } else {
                        //si se le indicó que hay un campo para usar de id
                        $actual_id = $option[$filtro['options_id_field']];
                    }
                  @endphp
                  <option value="{{ $actual_id }}" title="{{ $option[$filtro['options_label_field']] }}"
                    @if (strval($filtro['value']) == strval($actual_id)) selected @endif>
                    {{ $option[$filtro['options_label_field']] }}
                  </option>
                @endforeach
              </select>
            @break

            @case('select2')
              <div style="{{ $styles }}" class="{{ $filtro['value'] ? 'filtro_activo_select2' : '' }}">
                <select id="{{ $id }}" data-select2-id="-1" tabindex="-1" aria-hidden="true" data-live-search="true"
                  class="fondoBlanco form-control  {{ $modificadorTamaño }} select2 select2-hidden-accessible selectpicker  ">

                  <option value="">
                    {{ $filtro['placeholder'] }}
                  </option>
                  @foreach ($filtro['options'] as $option)
                    @php
                      if (is_null($filtro['options_id_field'])) {
                          //si no se le indicó nada, usara el getId() porque es un modelo de laravel
                          $actual_id = $option->getId();
                      } else {
                          //si se le indicó que hay un campo para usar de id
                          $actual_id = $option[$filtro['options_id_field']];
                      }
                    @endphp

                    <option value="{{ $actual_id }}" title="{{ $option[$filtro['options_label_field']] }}"
                      @if (strval($filtro['value']) == strval($actual_id)) selected @endif>
                      {{ $option[$filtro['options_label_field']] }}
                    </option>
                  @endforeach

                </select>

              </div>
            @break

            @case('date_interval')
              @php
                $date_start = '';
                $date_end = '';

                if ($filtro['value'] != '') {
                    $date_start = explode(',', $filtro['value'])[0];
                    $date_end = explode(',', $filtro['value'])[1];
                }
              @endphp
              <div class="d-flex flex-row">

                <div class="input-group date form_date mr-1" data-date-format="dd/mm/yyyy" data-provide="datepicker">
                  <input type="text" class="form-control form-control-sm w-date {{ $date_start ? 'filtro_activo' : '' }} "
                    id="{{ $id }}_start" value="{{ $date_start }}" placeholder="Inicio">
                  <div class="input-group-btn d-flex flex-col align-items-center">
                    <button class="btn btn-primary btn-sm date-set" type="button">
                      <i class="fa fa-calendar"></i>
                    </button>
                  </div>
                </div>

                <div class="input-group date form_date " data-date-format="dd/mm/yyyy" data-provide="datepicker">
                  <input type="text" class="form-control form-control-sm w-date {{ $date_end ? 'filtro_activo' : '' }} "
                    id="{{ $id }}_end" value="{{ $date_end }}" placeholder="Fin">
                  <div class="input-group-btn d-flex flex-col align-items-center">
                    <button class="btn btn-primary btn-sm date-set" type="button">
                      <i class="fa fa-calendar"></i>
                    </button>
                  </div>
                </div>

              </div>
            @break

            @case('multiple_select')
              <div class="{{ $filtro['value'] ? 'filtro_activo' : '' }}">


                @php
                  $new_name = $filtro['name'] . '_' . $filtro['function'];
                  $selectMult = new App\UI\UISelectMultiple([], $filtro['value'], $new_name, $filtro['placeholder'], false, 30);
                  $selectMult->setOptionsWithModel($filtro['options'], $filtro['options_label_field'], $filtro['options_id_field']);

                  $filtros[$i]['select_multiple_id'] = $selectMult->getId();

                @endphp

                {{ $selectMult->render() }}
              </div>
            @break

            @default
          @endswitch

        </div>
        @php
          $i++;
        @endphp
      @endforeach

      <div class="align-bottom mb-1">
        <button class="btn btn-success btn-sm ml-1" title="Buscar" type="button" onclick="clickSubmit_{{ $r }}()">
          <i class="fas fa-search"></i>
        </button>

        @if ($activar_boton_descarga)
          <button class="btn btn-success btn-sm " title="Descargar en excel" type="button"
            onclick="clickDescargarExcelFiltros_{{ $r }}()">
            <i class="fas fa-file-excel"></i>
          </button>
        @endif

        <button class="btn btn-success btn-xs" title="Borrar filtros" type="button" onclick="clickRestart_{{ $r }}()">
          <i class="fas fa-trash"></i>
        </button>

      </div>



    </div>
  </div>

</form>
@if ($hacerDesplegable)
  {{ $desplegable->renderClose() }}
@endif


<script>
  function clickSubmit_{{ $r }}() {

    let msj = validateForm_{{ $r }}();
    if (msj != "") {
      alerta(msj);
      return;
    }


    let query_url = getQueryUrl_{{ $r }}();

    console.log("query_url", query_url)


    let urlActualSinFiltros = window.location.pathname;
    location.href = urlActualSinFiltros + "?" + query_url

  }


  function clickRestart_{{ $r }}() {
    var urlActualSinFiltros = window.location.pathname;
    location.href = urlActualSinFiltros + "?limpiar_filtros=1";


  }


  function getQueryUrl_{{ $r }}() {


    let query_array = [];


    @foreach ($filtros as $filtro)
      @php
        $name = $filtro['name'] . '.' . $filtro['function'];
        $id = $name . '_' . $r;
      @endphp

      var type = "";
      type = "{{ $filtro['type'] }}";
      direct_search = {{ $filtro['direct_search'] ? 'true' : 'false' }};


      /* different ways  To obtain the values */
      @switch($filtro['type'])
        @case('date_interval')
        var actual_value = document.getElementById('{{ $id }}_start').value + "," + document.getElementById(
          '{{ $id }}_end').value
        @break

        @case('multiple_select')
        var actual_value = document.getElementById("{{ $filtro['select_multiple_id'] }}").value;
        actual_value = actual_value
        console.log("actual_value", actual_value)
        @break

        @default
        var actual_value = document.getElementById('{{ $id }}').value
      @endswitch



      if (type == "date_interval") {
        if (actual_value != ",") {
          if (direct_search) { // direct search case
            query_array.push("{{ $filtro['name'] }}.direct_search=" + actual_value)
          } else { //Normal case
            query_array.push("{{ $filtro['name'] }}.{{ $filtro['function'] }}=" + actual_value)
          }
        }
      } else {
        if (actual_value != "") {
          if (direct_search) { // direct search case
            query_array.push("{{ $filtro['name'] }}.direct_search=" + actual_value)
          } else { //Normal case
            query_array.push("{{ $filtro['name'] }}.{{ $filtro['function'] }}=" + actual_value)
          }

        }


      }
    @endforeach

    let query_url = query_array.join("&");

    return query_url;
  }

  function validateForm_{{ $r }}() {

    msj = "";


    @foreach ($filtros as $filtro)
      @php
        $name = $filtro['name'] . '.' . $filtro['function'];
        $id = $name . '_' . $r;
      @endphp

      var type = "";
      type = "{{ $filtro['type'] }}";



      @switch($filtro['type'])
        @case('date_interval')
        /* Validamos fechas */

        msj = validarFechaAnterior(msj, '{{ $id }}_start', '{{ $id }}_end',
          "La fecha inicial debe ser menor que la final");
        @break

        @default
        @break
      @endswitch
    @endforeach

    return msj;


  }


  /* esta lista solo son los form_control */
  const listaFiltros = document.querySelectorAll('#componente_filtros_{{ $r }} .form-control')
  listaFiltros.forEach(input => {

    input.addEventListener("keypress", function(event) {
      if (event.key === "Enter") {
        event.preventDefault();
        clickSubmit_{{ $r }}();
      }
    });

  });


  const UrlDescargaExcel = "{{ $url_descarga }}";

  /* exportacion a excel */
  function clickDescargarExcelFiltros_{{ $r }}() {
    let query_url = getQueryUrl_{{ $r }}();

    let complete_download_url = UrlDescargaExcel + "?" + query_url;
    console.log("complete_download_url", complete_download_url);
    location.href = complete_download_url
  }
</script>

<style>
  .w-date {
    width: 100px;

    text-align: center;
  }

  .filter_container {
    background-color: #d4d4d4;
    border-radius: 5px;
    padding: 4px;

  }

  .titulo_filtros_container {
    color: #717171;
    border-bottom: 1px solid #c3c3c3;
    margin-left: -4px;
    margin-right: -4px;
    text-align: center;
    padding: 2px 5px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 12pt;
  }

  .cantidad_filtros_activos {


    font-size: 12pt;
    padding-right: 5px;
  }

  .cantidad_filtros_activos.activo {
    color: rgb(0 63 145);
    font-weight: bold;
  }

  .filtro_activo {
    outline: 1px solid blue;
  }

  .filtro_activo_select2 {
    outline: 1px solid blue;
    padding: 1px;
    border-radius: 5px;
  }
</style>
