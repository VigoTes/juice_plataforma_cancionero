<div class="modal fade" id="ModalContainerOperacionesLog" tabindex="-1" aria-labelledby="" aria-hidden="true">
  <div class="modal-xl modal-dialog modal modal-dialog-centered">
    <div class="modal-content" id="">
      <div class="modal-header">
        <h5 class="modal-title">
          Historial de operaciones
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-center p-0" id="container_operaciones_log">



      </div>
    </div>
  </div>
</div>

<script>
  var ModalContainerOperacionesLog = new bootstrap.Modal(document.getElementById("ModalContainerOperacionesLog"), {});

  function clickVerOperaciones(url_operaciones) {
    const spinner = '<span class="spinner-border m-3"></span>';
    const container = document.getElementById("container_operaciones_log");

    container.innerHTML = "";
    ModalContainerOperacionesLog.show();

    container.innerHTML = spinner;


    Async_InvocarHtmlEnID(url_operaciones, 'container_operaciones_log')


  }
</script>
