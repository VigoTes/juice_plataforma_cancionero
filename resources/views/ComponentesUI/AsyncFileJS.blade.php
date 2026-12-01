/* 
ARCHIVO DE CLASE JAVASCRIPT DEL COMPONENTE ASYNC FILE 
Solo se debe llamar una vez a este archivo, ya que es una clase plantilla
Al definir al constructor el name y el codigo_origen es que se configura el objeto

El código origen se obtiene de la constante JS definida globalmente "OrigenesArchivoGeneral", el código origen se estructura de la siguiente manera:
nombretabla_nombrecolumna

*/
class AsyncFile {
  /* 
  public FileInput: HTMLInputElement;
  public SpanMensaje: HTMLSpanElement;
  public TextoPorDefecto: string;
  public MaxSizeMb: number;
  public InputCodArchivoGeneral: HTMLInputElement;
  public BotonDescargar: HTMLButtonElement;
  public BotonLimpiar: HTMLButtonElement;
  public BotonVer : HTMLButtonElement;
  public Spinner: HTMLSpanElement;
  public codigo_origen: string;
  public ValidFileTypes: string[]; // ["PDF", "JPG", "PNG", "GIF", "DOC", "XLS", "XLSX", "PPT", "PPTX", "TXT", "CSV", "ZIP", "RAR", "7Z", "MP3", "MP4", "AVI", "WMV", "FLV", "MKV", "M4V", "MOV", "MPG", "WMA", "WAV", "OGG", "AAC", "AIFF", "FLAC", "M4A", "MID", "MIDI", "RMI", "RTF", "SWF", "TIFF", "DOCX", "XLSX", "PPTX", "PDF", "JPG", "PNG", "GIF", "DOC", "XLS", "XLSX", "PPT", "PPTX", "TXT", "CSV", "ZIP", "RAR", "7Z", "MP3", "MP4", "AVI", "WMV", "FLV", "MKV", "M4V", "MOV", "MPG", "WMA", "WAV", "OGG", "AAC", "AIFF", "FLAC", "M4A", "MID", "MIDI", "RMI", "RTF", "SWF", "TIFF", "DOCX", "XLSX", "PPTX"];
  public activar_limpiar: boolean;
  */

  constructor(name, codigo_origen, MaxSizeMb, ValidFileTypes = null, id_boton_bloquear, function_on_upload, activar_limpiar) {
    let padre_id = "div_" + name;
    verificarExistenciaElementoYTirarError(padre_id);
    this.Padre = document.getElementById(padre_id);
    console.log("AsyncFileJS inicializando padre", padre_id);

    verificarExistenciaElementoYTirarError(id_boton_bloquear);

    if (!codigo_origen) {
      console.log("codigo_origen", codigo_origen)
      throw new Error("argumento nulo en el constructor de AsyncFile " + name + " codigo_origen");
    }
    this.codigo_origen = codigo_origen;


    this.function_on_upload = function_on_upload;
    this.MaxSizeMb = MaxSizeMb;
    this.TextoPorDefecto = "Seleccione un archivo";
    this.TitlePorDefecto = "Click para seleccionar archivo";
    this.id_boton_bloquear = id_boton_bloquear;

    this.FileInput = this.Padre.querySelector('input[type="file"]');
    this.FileInput.addEventListener("change", this.handleChangeFile);


    this.SpanMensaje = this.Padre.querySelector('span.mensaje_mostrado');

    this.InputCodArchivoGeneral = this.Padre.querySelector('input[type="number"]');
    this.BotonDescargar = this.Padre.querySelector('button.boton_descargar_async');
    this.BotonDescargar.addEventListener("click", this.clickDescargarArchivo);
    this.Spinner = this.Padre.querySelector("span.spinner");

    this.BotonLimpiar = this.Padre.querySelector('button.boton_limpiar');
    this.BotonLimpiar.addEventListener("click", this.clickLimpiarArchivo);

    this.BotonVer = this.Padre.querySelector('button.boton_preview');
    this.BotonVer.addEventListener("click", this.clickVerArchivo);



    this.activar_limpiar = activar_limpiar;

    /* Inicializar el mensaje */
    this.SpanMensaje.innerHTML = this.TextoPorDefecto;
    this.SpanMensaje.title = this.TitlePorDefecto;



    this.ValidFileTypes = ValidFileTypes;

    this.FileInput.accept = this.buildAcceptAtribute();

    let data_existente_json = this.Padre.getAttribute('data-archivo-existente');

    if (data_existente_json != "[]" && data_existente_json != "") {
      let data_existente = JSON.parse(data_existente_json);

      this.setArchivoExistente(data_existente);
    }
  }


  buildAcceptAtribute = () => {

    if (this.ValidFileTypes == null) {
      return "*";
    }

    let str_array = [];
    for (let index = 0; index < this.ValidFileTypes.length; index++) {
      const terminacion = this.ValidFileTypes[index];
      str_array.push("." + terminacion);
    }

    return str_array.join(",");
  }


  clickLimpiarArchivo = () => {
    this.FileInput.value = null;
    this.InputCodArchivoGeneral.value = "";
    this.SpanMensaje.innerHTML = this.TextoPorDefecto;
    this.hideCleanButton();
    this.hideDownloadButton();
    this.hideSeeButton();
  }



  handleChangeFile = async () => {

    let msjError = this.validarAntesDeSubir();
    this.hideDownloadButton();
    if (msjError != "") {


      alerta(msjError);
      this.FileInput.value = null;
      this.SpanMensaje.innerHTML = this.TextoPorDefecto;
      this.InputCodArchivoGeneral.value = "";

      return;
    }



    /* solo habrá un archivo */
    let nombreAr = this.FileInput.files[0].name;


    await this.ejecutarSubidaArchivo();
    this.SpanMensaje.innerHTML = nombreAr;

  }



  validarAntesDeSubir = () => {


    let files = this.FileInput.files;


    let msj = "";
    for (let index = 0; index < files.length; index++) {
      let imgsize = files[index].size;
      let nombre = files[index].name;

      if (imgsize > this.MaxSizeMb * 1000 * 1000) {
        msj = 'El archivo ' + nombre + ' supera los  ' + this.MaxSizeMb + 'Mb, porfavor ingrese uno más liviano o comprima.';
      }

      msj = this.validarFormato(msj, nombre)


    }

    if (files.length == 0) {
      msj = "No se ha seleccionado ningún archivo.";
      this.FileInput.value = null;
      this.SpanMensaje.innerHTML = this.TextoPorDefecto;
    }





    return msj;

  }


  getSecretCode() {
    return this.InputCodArchivoGeneral.getAttribute("data-secret-code");
  }


  //validamos terminacion
  validarFormato(msj_error, nombre) {

    let msj = "";

    if (this.ValidFileTypes) {

      var nombre_mayus = nombre.toUpperCase();
      var cumple_alguna = false;
      for (let index = 0; index < this.ValidFileTypes.length; index++) {

        const terminacion = this.ValidFileTypes[index].toUpperCase();

        if (nombre_mayus.includes(terminacion)) {

          cumple_alguna = true;
        }
      }

      if (!cumple_alguna) {

        msj = "El archivo debe ser formato " + this.ValidFileTypes.toString();
      }

    }

    if (msj_error) {
      return msj_error;
    }

    return msj;
  }

  ejecutarSubidaArchivo = async () => {


    let ruta = "{{ route('archivo_general.cargar_unico') }}";
    let data = {
      codigo_origen: this.codigo_origen,
      _token: '{{ csrf_token() }}'
    };

    let file_input = this.FileInput
    let files = file_input.files;
    let name = "archivo_cargado";


    this.showSpinner();
    this.bloquearBotonExterno();

    let response = await async_sendPostWithFiles(ruta, data, name, files);

    let objetoRespuesta = JSON.parse(response);

    mostrarNotificacionSegunRespuesta(objetoRespuesta);

    let archivo_generado = objetoRespuesta.datos;

    this.InputCodArchivoGeneral.value = archivo_generado.codArchivo;
    this.InputCodArchivoGeneral.setAttribute("data-secret-code", archivo_generado.secret_code);

    this.desbloquearBotonExterno();
    this.showDownloadButton();
    this.hideSpinner();
    this.quitarRojo();
    if (this.activar_limpiar) {
      this.showCleanButton();
    } else {
      this.hideCleanButton();
    }
    this.showSeeButton();

    if (this.function_on_upload) {
      this.function_on_upload();
    }

  }

  clickDescargarArchivo = () => {
    location.href = "/admin/archivo_general/descargar/" + this.InputCodArchivoGeneral.getAttribute("data-secret-code");
  }


  clickVerArchivo = () => {
    clickVerArchivoPreview(this.InputCodArchivoGeneral.getAttribute("data-secret-code"));
  }

  showDownloadButton = () => {
    this.BotonDescargar.classList.remove("hidden");
  }
  hideDownloadButton = () => {
    this.BotonDescargar.classList.add("hidden");
  }
  showSpinner = () => {
    this.Spinner.classList.remove("hidden");
  }
  hideSpinner = () => {
    this.Spinner.classList.add("hidden");
  }


  hideSeeButton = () => {
    this.BotonVer.classList.add("hidden");
  }
  showSeeButton = () => {
    this.BotonVer.classList.remove("hidden");
  }


  hideCleanButton = () => {
    this.BotonLimpiar.classList.add("hidden");
  }
  showCleanButton = () => {
    this.BotonLimpiar.classList.remove("hidden");
  }

  ponerEnRojo = () => {
    this.Padre.classList.add("form-control-undefined");
    this.SpanMensaje.classList.add("text-red");
  }
  quitarRojo = () => {
    this.Padre.classList.remove("form-control-undefined");
    this.SpanMensaje.classList.remove("text-red");
  }

  bloquearBotonExterno = () => {
    if (this.id_boton_bloquear)
      document.getElementById(this.id_boton_bloquear).disabled = true;
  }
  desbloquearBotonExterno = () => {
    if (this.id_boton_bloquear)
      document.getElementById(this.id_boton_bloquear).disabled = false;
  }


  /* ********** FUNCIONES PARA USO EXTERNO *********** */
  /* ********** FUNCIONES PARA USO EXTERNO *********** */
  /* ********** FUNCIONES PARA USO EXTERNO *********** */
  /* ********** FUNCIONES PARA USO EXTERNO *********** */
  /* ********** FUNCIONES PARA USO EXTERNO *********** */
  /* ********** FUNCIONES PARA USO EXTERNO *********** */

  validarExistenciaArchivo = (msj_error) => {
    this.quitarRojo();
    let msj = "";

    if (this.InputCodArchivoGeneral.value == "") {
      msj = "No ha seleccionado ningún archivo";
      this.ponerEnRojo();
    }

    /* si el msj_error tiene contenido, retorna el mismo */
    if (msj_error != '') {
      return msj_error;
    }

    // si no retorna el generado aqui

    return msj;
  }


  /* esta funcion se llama externamente cuando estamos en modo edicion y el archivo ya existe */
  setArchivoExistente(archivo_general_existente) {
    this.InputCodArchivoGeneral.value = archivo_general_existente.codArchivo;
    this.SpanMensaje.innerHTML = archivo_general_existente.nombreAparente;
    this.InputCodArchivoGeneral.setAttribute("data-secret-code", archivo_general_existente.secret_code);

    this.showDownloadButton();
    this.hideSpinner();

    this.showSeeButton();

    if (this.activar_limpiar) {
      this.showCleanButton();
    } else {
      this.hideCleanButton();
    }

  }




}