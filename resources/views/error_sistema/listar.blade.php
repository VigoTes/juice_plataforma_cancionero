@extends('Layout.Plantilla')

@section('titulo')
  Historial de Errores
@endsection
@section('estilos')
  <style>
    .grande {
      width: 30px;
      height: 30px;

    }
  </style>
@endsection
@section('contenido')
  @include('Layout.MensajeEmergenteDatos')
  <div class="card-body">


    <div class="well">
      <H3 style="text-align: center;">
        <strong>
          HISTORIAL ERRORES
        </strong>
      </H3>
    </div>

    <br>

    <table class="table table-bordered table-hover datatable table-sm" style="font-size: 10pt" id="table-3">
      <thead>
        <tr>

          <th width="3%">Cod</th>
          <th width="10%">Usuario</th>
          <th>Controlador y Método</th>

          <th width="5%">Fecha y Hora</th>
          <th width="5%">Solucion</th>


          <th>Descripcion</th>

          <th width="4%">Ver</th>
          <th width="4%">Solucionado?</th>
        </tr>
      </thead>
      <tbody>

        @foreach ($errores as $item)
          <tr>


            <td>{{ $item->codError }}</td>
            <td>{{ $item->getNombreUsuario() }}</td>
            <td>{{ $item->controller }} </td>

            <td>{{ $item->getFechaHora() }}</td>
            <td>
              {{ $item->getFechaHoraSolucion() }}


            </td>
            <td>{{ $item->getErrorAbreviado() }}</td>

            <td>

              <a href="{{ route('error_sistema.ver', $item->codError) }}" class="btn btn-info btn-sm">
                <i class="fas fa-eye"></i>
              </a>



            </td>
            <td>
              <input class="grande" type="checkbox" id="CB{{ $item->codError }}" {{-- Este es solo pa mostrarlo en el alert --}}
                onchange="actualizarEstado({{ $item->codError }},{{ $item->estadoError }})" {{ $item->getChecked() }}>


            </td>

          </tr>
        @endforeach

      </tbody>
    </table>

    {{ $errores->links() }}
  </div>
@endsection

@section('script')
  <script>
    const listaErrores = @json($errores->items());

    $(document).ready(function() {
      LOADER.hideFast()

    });



    function actualizarEstado(codigo) {


      chekBox = document.getElementById('CB' + codigo);

      variacion = "";

      if (!chekBox.checked) //si está solucionado, pasará a no solucionado
        variacion = " NO";

      //$.get('/asignarGerentesContadores/actualizar/'+codProyecto+'*'+codGerente+'*1', function(data){
      $.get("/admin/error_sistema/cambiar_estado/" + codigo, function(data) {
        if (data == 1)
          alertaMensaje('Enbuenahora', 'Se cambió el estado del error a' + variacion + ' RESUELTO.', 'success');
        else {
          alerta('No se pudo cambiar el estado del error, verifique su conexión');
          chekBox.checked = !chekBox.checked;

        }
      });

    }



    function clickIngresarInfoError($codError) {



    }
  </script>
@endsection
