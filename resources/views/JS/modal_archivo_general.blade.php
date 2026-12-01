<div class="modal fade" id="ModalArchivoPreview" tabindex="-1" aria-labelledby="" aria-hidden="true">
  <div class="modal-xl modal-dialog modal modal-dialog-centered">
    <div class="modal-content" id="">
      <div class="modal-header">
        <h5 class="modal-title">
          Preview archivo
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-center p-0" id="container_archivo_preview">



      </div>
      <div class="modal-footer text-right">
        <a id="boton_descargar_archivo" class="btn btn-primary">
          Descargar
          <i class="fas fa-download"></i>
        </a>
      </div>
    </div>
  </div>
</div>
<style>
  .imagen_preview {
    max-width: 100%;

  }

  /* desktop */
  @media(min-width: 600px) {
    .imagen_preview {
      max-height: 800px;
    }
  }

  /* mobile */
  @media(max-width: 600px) {
    .imagen_preview {
      max-height: 500px;
    }
  }


  .iframe_preview {
    width: 100%;
    min-height: 500px;
  }
</style>
<script>
  const SpinnerLoadingHtml = '<span class="spinner-border"></span>';
  var ModalArchivoPreview = new bootstrap.Modal(document.getElementById("ModalArchivoPreview"), {});

  async function clickVerArchivoPreview(secret_code) {
    const container = document.getElementById("container_archivo_preview");

    container.innerHTML = "";
    ModalArchivoPreview.show();

    container.innerHTML = SpinnerLoadingHtml;

    let ruta = "/admin/archivo_general/inv_ver/" + secret_code;
    await Async_InvocarHtmlEnID(ruta, 'container_archivo_preview')

    marac_iz_init_all()

    document.getElementById('boton_descargar_archivo').href = "/admin/archivo_general/descargar/" + secret_code;

  }
</script>
