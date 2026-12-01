/* **************************** FUNCIONES SWEET ALERT 2 **************************** */
/* **************************** FUNCIONES SWEET ALERT 2 **************************** */
/* **************************** FUNCIONES SWEET ALERT 2 **************************** */
/* **************************** FUNCIONES SWEET ALERT 2 **************************** */
/* **************************** FUNCIONES SWEET ALERT 2 **************************** */
/* **************************** FUNCIONES SWEET ALERT 2 **************************** */
/* **************************** FUNCIONES SWEET ALERT 2 **************************** */
/* **************************** FUNCIONES SWEET ALERT 2 **************************** */
/* **************************** FUNCIONES SWEET ALERT 2 **************************** */

/**
   * Muestra un modal de confirmación usando SweetAlert2.
   *
   * @param {string} titulo - Título del modal.
   * @param {string} html - Contenido HTML que se mostrará como mensaje.
   * @param {('success'|'error'|'warning'|'info'|'question')} tipoMensaje - Tipo de ícono.
   * @param {Function} nombreFuncionAEjecutar - Función que se ejecutará si el usuario confirma.
   */
function confirmarConMensaje(titulo, html, tipoMensaje, nombreFuncionAEjecutar) {

  Swal.fire({
    title: titulo,
    html: html,
    icon: tipoMensaje,
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'SÍ',
    cancelButtonText: 'NO',
    reverseButtons: true
  }).then((result) => {

    if (result.isConfirmed) {
      nombreFuncionAEjecutar();
    }
  });
}


/**
 * Muestra un modal de confirmación y ejecuta una función distinta
 * dependiendo de si el usuario confirma o cancela.
 *
 * @param {string} titulo - Título del modal.
 * @param {string} html - Contenido HTML del mensaje.
 * @param {('success'|'error'|'warning'|'info'|'question')} tipoMensaje - Tipo de ícono.
 * @param {Function} nombreFuncionAEjecutar - Función a ejecutar si confirma.
 * @param {Function} nombreFuncionNo - Función a ejecutar si cancela.
 */
function confirmarConMensajeYCancelar(titulo, html, tipoMensaje, nombreFuncionAEjecutar, nombreFuncionNo) {

  Swal.fire({
    title: titulo,
    html: html,
    icon: tipoMensaje,
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'SÍ',
    cancelButtonText: 'NO',
    reverseButtons: true
  }).then((result) => {

    if (result.isConfirmed) {
      nombreFuncionAEjecutar();
    } else {
      nombreFuncionNo();
    }
  });
}


/**
 * Muestra un modal de confirmación y, si el usuario acepta,
 * envía automáticamente un formulario por su ID.
 *
 * @param {string} msj - Título del mensaje.
 * @param {('success'|'error'|'warning'|'info'|'question')} type - Tipo de ícono.
 * @param {string} formName - ID del formulario a enviar.
 */
function confirmar(msj, type, formName) {

  Swal.fire({
    title: msj,
    text: '',
    icon: type,
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'SÍ',
    cancelButtonText: 'NO',
    reverseButtons: true
  }).then((result) => {

    if (result.isConfirmed) {
      document.getElementById(formName).submit();
    }
  });
}


/**
 * Muestra un modal de error simple.
 *
 * @param {string} msj - Mensaje HTML a mostrar.
 */
function alerta(msj) {

  Swal.fire({
    icon: 'error',
    title: 'Error',
    html: msj,
    confirmButtonColor: "#3085d6"
  });
}


/**
 * Muestra un modal informativo genérico.
 * Usado comúnmente para mostrar respuestas de la API.
 *
 * @param {string} title - Título del modal.
 * @param {string} msj - Contenido HTML del mensaje.
 * @param {('success'|'error'|'warning'|'info'|'question')} type - Tipo de ícono.
 */
function alertaMensaje(title, msj, type) {

  Swal.fire({
    title: title,
    html: msj,
    icon: type,
    showCancelButton: false,
    confirmButtonColor: '#3085d6',
    confirmButtonText: 'OK',
  });
}


/**
 * Muestra un modal de éxito.
 *
 * @param {string} titulo - Título del mensaje.
 * @param {string} msj - Contenido HTML del mensaje.
 */
function alertaExitosa(titulo, msj) {

  Swal.fire({
    title: titulo,
    html: msj,
    icon: "success",
    showCancelButton: false,
    confirmButtonColor: '#3085d6',
    confirmButtonText: 'OK',
  });
}


/**
 * Configuración base para notificaciones tipo "toast"
 * ubicadas en la esquina inferior derecha.
 */
const NotificacionAbajoDerecha = Swal.mixin({
  toast: true,
  position: 'bottom-end',
  showConfirmButton: false,
  timer: 3000,
});


/**
 * Muestra una notificación tipo toast en la esquina inferior derecha.
 *
 * @param {('success'|'error'|'warning'|'info'|'question')} icono - Tipo de ícono.
 * @param {string} texto - Texto a mostrar.
 */
function mostrarNotificacion(icono, texto) {

  NotificacionAbajoDerecha.fire({
    icon: icono,
    title: texto
  });
}


/**
 * Muestra una notificación o alerta según la respuesta estándar de la API.
 *
 * Estructura esperada de api_response:
 * {
 *   ok: 1 | 0,
 *   titulo: string,
 *   mensaje: string,
 *   tipoWarning: 'success'|'error'|'warning'|'info'|'question'
 * }
 *
 * @param {Object} api_response - Objeto de respuesta de la API.
 */
function mostrarNotificacionSegunRespuesta(api_response) {

  if (api_response.ok == 1 || api_response.ok == "1") {

    mostrarNotificacion(api_response.tipoWarning, api_response.mensaje);

  } else {

    alertaMensaje(
      api_response.titulo,
      api_response.mensaje,
      api_response.tipoWarning
    );
  }
}



