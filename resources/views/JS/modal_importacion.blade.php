<div class="modal fade" id="ModalGlobalImportExcel" tabindex="-1" aria-labelledby="ModalGlobalImportExcelLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="ModalGlobalImportExcelLabel">Importar Datos</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        
        <div id="seccion_subir">
          
          <div class="text-right mb-3 d-none" id="contenedor_descargar_plantilla">
            <a href="#" id="enlace_descargar_plantilla" class="btn btn-outline-info btn-sm" download target="_blank">
              <i class="fas fa-download"></i> Descargar Plantilla
            </a>
          </div>

          <div class="actions_container" id="contenedor_input_excel">
            <div class="actions_title">
              Archivo excel
            </div>
            <div class="actions_filediv">
              <input type="file" class="form-control-file" id="input_excel_global" accept=".xlsx, .xls, .csv" onchange="procesarArchivoExcel(this)">
            </div>
          </div>

          <div id="loading_leer_excel" style="display: none; text-align: center; padding: 20px;">
            <div class="spinner-border text-secondary" role="status"></div>
            <p class="mt-2 font-weight-bold text-secondary">Leyendo archivo, por favor espera...</p>
          </div>
        </div>

        <div id="seccion_preview" style="display: none;">
          <div class="alert alert-warning">
            Revisa los datos antes de guardarlos. Si todo está correcto, confirma la importación.
          </div>
          <div class="table-responsive" style="max-height: 400px;">
            <table class="table table-sm table-bordered table-hover" id="tabla_preview_excel">
              <thead class="thead-dark" id="thead_preview_excel">
                </thead>
              <tbody id="tbody_preview_excel">
                </tbody>
            </table>
          </div>
        </div>

        <div id="seccion_exito" style="display: none; text-align: center; padding: 2rem;">
          <i class="fas fa-check-circle text-success" style="font-size: 4rem; margin-bottom: 1rem;"></i>
          <h4>¡Importación Exitosa!</h4>
          <p id="lbl_mensaje_exito">Se importaron los registros correctamente.</p>
        </div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal" id="btn_cancelar_1">Cancelar</button>

        <button type="button" class="btn btn-secondary" id="btn_volver_1" onclick="volverASubir()" style="display: none;">Volver</button>
        <button type="button" class="btn btn-success" id="btn_confirmar" onclick="clickConfirmarImportacion()" style="display: none;">
          Confirmar y Guardar <i class="fas fa-save"></i>
        </button>
      </div>

    </div>
  </div>
</div>

<form id="form_importacion_final" method="POST" style="display: none;">
  @csrf
  <input type="hidden" name="datos" id="input_datos_json">
</form>

<script>
  let configImportacionActual = {};
  let datosJsonListosParaGuardar = [];
  let modalImportacion = null;

  function abrirModalImportacion(config) {
    configImportacionActual = config;
    
    // Resetear valores visuales
    document.getElementById('input_excel_global').value = "";

    if (config.ruta_plantilla && config.ruta_plantilla.trim() !== "") {
      document.getElementById('contenedor_descargar_plantilla').classList.remove("d-none");
      document.getElementById('contenedor_descargar_plantilla').classList.add("d-block");
      document.getElementById('enlace_descargar_plantilla').href = config.ruta_plantilla;
    } else {
      document.getElementById('contenedor_descargar_plantilla').classList.remove("d-block");
      document.getElementById('contenedor_descargar_plantilla').classList.add("d-none");
      document.getElementById('enlace_descargar_plantilla').href = "#";
    }
    
    mostrarSeccion('subir');

    modalImportacion = new bootstrap.Modal(document.getElementById('ModalGlobalImportExcel'), {});
    modalImportacion.show();
  }

  /**
   * Se dispara automáticamente al elegir un archivo en el input
   */
  async function procesarArchivoExcel(inputElement) {
    if (inputElement.files.length === 0) return;

    // Mostrar estado de carga y ocultar input
    document.getElementById('contenedor_input_excel').style.display = 'none';
    document.getElementById('loading_leer_excel').style.display = 'block';
    document.getElementById('btn_cancelar_1').disabled = true; // Evitar que cierre mientras lee el excel

    // Preparar los datos
    const formData = new FormData();
    formData.append('archivo', inputElement.files[0]);
    formData.append('fila_primer_dato', configImportacionActual.fila_primer_dato);
    formData.append('campos', JSON.stringify(configImportacionActual.campos));
    formData.append('campos_fecha', JSON.stringify(configImportacionActual.campos_fecha || []));
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    try {
      const respuesta = await $.ajax({
        url: '/leer_excel',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: { 'X-CSRF-TOKEN': csrfToken }
      }).promise();

      const data = JSON.parse(respuesta);

      // Restaurar visuales por si el usuario hace click en "Volver"
      resetearInputYCarga(inputElement);

      if (data.error) throw new Error(data.error);
      if (!data.datos ||data.datos.length === 0) throw new Error('El archivo parece estar vacío o no tiene datos válidos.');

      // Mostrar tabla
      datosJsonListosParaGuardar = data.datos;
      dibujarTablaPreview(data.datos, configImportacionActual.campos);
      
      mostrarSeccion('preview');

    } catch (error) {
      modalImportacion.hide();
      location.reload();
    }
  }

  function clickConfirmarImportacion() {
    try {
      const form = document.getElementById('form_importacion_final');
      const inputDatos = document.getElementById('input_datos_json');

      form.action = configImportacionActual.import_url;

      inputDatos.value = JSON.stringify(datosJsonListosParaGuardar);

      const btn = document.getElementById('btn_confirmar');
      btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Guardando...';
      btn.disabled = true;
      document.getElementById('btn_volver_1').disabled = true;

      form.submit();

    } catch (error) {
      console.error("Error al intentar guardar:", error);
    }
  }

  // --- FUNCIONES AUXILIARES ---

  function resetearInputYCarga(inputElement) {
    document.getElementById('contenedor_input_excel').style.display = 'block';
    document.getElementById('loading_leer_excel').style.display = 'none';
    document.getElementById('btn_cancelar_1').disabled = false;
    inputElement.value = ''; // Limpiamos para que pueda subir el mismo archivo si se equivocó
  }

  function dibujarTablaPreview(datos, campos) {
    const thead = document.getElementById('thead_preview_excel');
    const tbody = document.getElementById('tbody_preview_excel');
    
    let htmlThead = '<tr><th>#</th>';
    campos.forEach(campo => {
      htmlThead += `<th>${campo.toUpperCase().replace('_', ' ')}</th>`;
    });
    htmlThead += '</tr>';
    thead.innerHTML = htmlThead;

    let htmlTbody = '';
    datos.forEach((fila, index) => {
      htmlTbody += `<tr><td>${index + 1}</td>`;
      campos.forEach(campo => {
        htmlTbody += `<td>${fila[campo] || ''}</td>`;
      });
      htmlTbody += '</tr>';
    });
    tbody.innerHTML = htmlTbody;
  }

  function mostrarSeccion(seccion) {
    document.getElementById('seccion_subir').style.display = 'none';
    document.getElementById('seccion_preview').style.display = 'none';
    
    document.getElementById('btn_cancelar_1').style.display = 'none';
    document.getElementById('btn_volver_1').style.display = 'none';
    document.getElementById('btn_confirmar').style.display = 'none';

    if (seccion === 'subir') {
      document.getElementById('seccion_subir').style.display = 'block';
      document.getElementById('btn_cancelar_1').style.display = 'inline-block';
    } else if (seccion === 'preview') {
      document.getElementById('seccion_preview').style.display = 'block';
      document.getElementById('btn_volver_1').style.display = 'inline-block';
      document.getElementById('btn_confirmar').style.display = 'inline-block';
    }
  }

  function volverASubir() {
    mostrarSeccion('subir');
  }

  function recargarPagina() {
    location.reload(); 
  }
</script>