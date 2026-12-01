


/* SECCIÓN: FUNCIONES UTILITARIAS DE VALIDACIÓN */

/**
 * Valida que un campo contenga un punto decimal en lugar de coma
 * @param {string} msjError - Mensaje de error acumulado
* @param {string} id - ID del elemento a validar
* @param {string} nombreReferencial - Nombre del campo para el mensaje de error
* @returns {string} Mensaje de error o string vacío si es válido
*/
function validarPuntoDecimal(msjError, id, nombreReferencial) {
  mensaje = "";

  cantidad = document.getElementById(id).value;
  var amount_parts = cantidad.split(',');
  console.log('enhorabuean');
  console.log(amount_parts);
  if (amount_parts.length > 1) {
    ponerEnRojo(id);
    mensaje = "En el campo '" + nombreReferencial +
      "' no se permiten comas, solo puntos para separar la parte decimal de la entera."
  }

  if (msjError != "") //significa que ya hay un error en el flujo de validaciones
    return msjError;
  else //si no hay ningun error, retorna el mensaje generado en esta funcion (el cual será nulo si no hubo error)
    return mensaje;
}

// Expresión regular para validar nombres (permite letras, tildes y espacios)
var expRegNombres = new RegExp("^[A-Za-zÑñ À-ÿ]+$");

/* ================================================
   SECCIÓN: FUNCIONES DE ESTILOS (ROJO/VERDE)
   ================================================ */

/**
 * Elimina estilos de error (borde rojo) de múltiples inputs
 * @param {string[]} listaInputs - Array de IDs de inputs a limpiar
*/
function limpiarEstilos(listaInputs) {
  listaInputs.forEach(element => {
    quitarElRojo(element)
  });
}

/**
 * Limpia todos los estilos de error en un formulario completo
 * @param {string} formId - ID del formulario
* @throws {Error} Si el formulario no existe
*/
function limpiarEstilosFormulario(formId) {
  const form = document.getElementById(formId);
  if (!form) {
    throw new Error("No se encontró el formulario con ID: " + formId);
  }

  const childrens = form.querySelectorAll('.form-control');

  childrens.forEach(child => {
    child.classList.remove('form-control-undefined');
  });
}

/**
 * Quita el color rojo (clase form-control-undefined) de un elemento
 * @param {string} id - ID del elemento
* @throws {Error} Si el elemento no existe
*/
function quitarElRojo(id) {
  const element = document.getElementById(id);
  if (element) {
    element.classList.remove("form-control-undefined");
  } else {
    throw new Error("No existe ningun elemento con id " + id);
  }
}

/**
 * Pone el color rojo (clase form-control-undefined) en un elemento para indicar error
 * @param {string} id - ID del elemento
*/
function ponerEnRojo(id) {
  const elem = document.getElementById(id);
  listaDeClases = elem.classList

  if (!elem.classList.contains('form-control-undefined')) //si no está ya en ROJO
  {
    elem.classList.add("form-control-undefined");
  }
}

/**
 * Pone el color rojo (clase form-control-undefined) directamente en un elemento DOM
 * @param {HTMLElement} elem - Elemento DOM
 */
function ponerEnRojoElemento(elem) {
  if (elem && !elem.classList.contains('form-control-undefined')) {
    elem.classList.add("form-control-undefined");
  }
}

/**
 * Quita el color rojo (clase form-control-undefined) directamente de un elemento DOM
 * @param {HTMLElement} elem - Elemento DOM
 */
function quitarElRojoElemento(elem) {
  if (elem) {
    elem.classList.remove("form-control-undefined");
  }
}

/* ================================================
   SECCIÓN: VALIDACIONES DE CANTIDAD/NÚMEROS
   ================================================ */

/**
 * Valida cantidad máxima de detalles/items en un elemento
 * @param {string} msjError - Mensaje de error acumulado
* @param {string} id - ID del input
* @param {number} cantidadMax - Cantidad máxima permitida
* @returns {string} Mensaje de error o string vacío
*/
function validarCantidadMaximaYNulidadDetalles(msjError, id, cantidadMax) {
  mensaje = "";

  cantidad = document.getElementById(id).value;
  if (cantidad == 0 || cantidad == null) {
    mensaje = 'Debe ingresar Items';
  } else {
    cantidad = parseFloat(cantidad);
    if (cantidad > cantidadMax)
      mensaje = 'No se puede ingresar mas de ' + cantidadMax + ' Items. La cantidad actual es de ' + cantidad +
        ' Items';
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida que un número sea positivo (mayor a 0) y no sea nulo
 * @param {string} msjError - Mensaje de error acumulado
* @param {string} id - ID del input
* @param {string} nombreReferencial - Nombre del campo
* @returns {string} Mensaje de error o string vacío
*/
function validarPositividadYNulidad(msjError, id, nombreReferencial) {
  msjError = validarPositividad(msjError, id, nombreReferencial);
  msjError = validarNulidad(msjError, id, nombreReferencial);
  return msjError;
}

/**
 * Valida que un número no sea negativo y no sea nulo
 * @param {string} msjError - Mensaje de error acumulado
* @param {string} id - ID del input
* @param {string} nombreReferencial - Nombre del campo
* @returns {string} Mensaje de error o string vacío
*/
function validarNoNegatividadYNulidad(msjError, id, nombreReferencial) {
  msjError = validarNoNegatividad(msjError, id, nombreReferencial);
  msjError = validarNulidad(msjError, id, nombreReferencial);
  return msjError;
}

/**
 * Valida que un número sea estrictamente positivo (> 0)
 * @param {string} msjError - Mensaje de error acumulado
* @param {string} id - ID del input
* @param {string} nombreReferencial - Nombre del campo
* @returns {string} Mensaje de error o string vacío
*/
function validarPositividad(msjError, id, nombreReferencial) {
  verificarExistenciaElementoYTirarError(id);

  mensaje = "";

  cantidad = document.getElementById(id).value;
  cantidad = parseFloat(cantidad);
  if (cantidad < 0) {
    ponerEnRojo(id);
    mensaje = "El valor del campo '" + nombreReferencial + "' debe ser positivo.";
  }
  if (cantidad == 0) {
    ponerEnRojo(id);
    mensaje = "El valor del campo '" + nombreReferencial + "' debe ser mayor a 0.";
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida que un número sea mayor o igual a un valor mínimo
 * @param {string} msjError - Mensaje de error acumulado
* @param {string} id - ID del input
* @param {number} valor_minimo - Valor mínimo permitido
* @param {string} nombreReferencial - Nombre del campo
* @returns {string} Mensaje de error o string vacío
*/
function validarValorMinimo(msjError, id, valor_minimo, nombreReferencial) {
  mensaje = "";

  cantidad = document.getElementById(id).value;
  cantidad = parseFloat(cantidad);

  if (cantidad < valor_minimo) {
    ponerEnRojo(id);
    mensaje = "El valor del campo '" + nombreReferencial + "' debe ser mayor que " + valor_minimo + ".";
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida que un número sea menor o igual a un valor máximo
 * @param {string} msjError - Mensaje de error acumulado
* @param {string} id - ID del input
* @param {number} valor_maximo - Valor máximo permitido
* @param {string} nombreReferencial - Nombre del campo
* @returns {string} Mensaje de error o string vacío
*/
function validarValorMaximo(msjError, id, valor_maximo, nombreReferencial) {
  mensaje = "";

  cantidad = document.getElementById(id).value;
  cantidad = parseFloat(cantidad);

  if (cantidad > valor_maximo) {
    ponerEnRojo(id);
    mensaje = "El valor del campo '" + nombreReferencial + "' debe ser menor que " + valor_maximo + ".";
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida que un número esté dentro de un rango específico
 * @param {string} msjError - Mensaje de error acumulado
* @param {string} id - ID del input
* @param {number} valor_minimo - Valor mínimo permitido
* @param {number} valor_maximo - Valor máximo permitido
* @param {string} nombreReferencial - Nombre del campo
* @returns {string} Mensaje de error o string vacío
*/
function validarValorRangoNumeros(msjError, id, valor_minimo, valor_maximo, nombreReferencial) {
  mensaje = "";

  cantidad = document.getElementById(id).value;
  cantidad = parseFloat(cantidad);

  if (valor_maximo < cantidad || cantidad < valor_minimo) {
    ponerEnRojo(id);
    mensaje = "El valor del campo '" + nombreReferencial + "' debe ser menor que " + valor_maximo + " y mayor que " +
      valor_minimo + ".";
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida que un número no sea negativo (>= 0)
 * @param {string} msjError - Mensaje de error acumulado
* @param {string} id - ID del input
* @param {string} nombreReferencial - Nombre del campo
* @returns {string} Mensaje de error o string vacío
*/
function validarNoNegatividad(msjError, id, nombreReferencial) {
  verificarExistenciaElementoYTirarError(id);

  mensaje = "";

  cantidad = document.getElementById(id).value;
  cantidad = parseFloat(cantidad);
  if (cantidad < 0) {
    ponerEnRojo(id);
    mensaje = "El valor del campo '" + nombreReferencial + "' debe ser positivo.";
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/* ================================================
   SECCIÓN: VALIDACIONES DE TEXTO/NOMBRES
   ================================================ */

/**
 * Valida que el contenido sea nombres válidos (solo letras, tildes y espacios)
 * @param {string} msjError - Mensaje de error acumulado
* @param {string} id - ID del input
* @returns {string} Mensaje de error o string vacío
*/
function validarRegExpNombres(msjError, id) {
  mensaje = "";

  contenido = document.getElementById(id).value;
  if (!expRegNombres.test(contenido)) {
    ponerEnRojo(id);
    mensaje = "Ingrese nombres válidos";
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida que el contenido sean apellidos válidos (solo letras, tildes y espacios)
 * @param {string} msjError - Mensaje de error acumulado
* @param {string} id - ID del input
* @returns {string} Mensaje de error o string vacío
*/
function validarRegExpApellidos(msjError, id) {
  mensaje = "";
  contenido = document.getElementById(id).value;
  if (!expRegNombres.test(contenido)) {
    ponerEnRojo(id);
    mensaje = "Ingrese apellidos válidos";
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida que dos campos contengan el mismo valor
 * @param {string} msjError - Mensaje de error acumulado
* @param {string} id1 - ID del primer input
* @param {string} id2 - ID del segundo input
* @param {string} mensajeAMostrar - Mensaje personalizado si no coinciden
* @returns {string} Mensaje de error o string vacío
*/
function validarContenidosIguales(msjError, id1, id2, mensajeAMostrar) {
  mensaje = "";
  contenido1 = document.getElementById(id1).value;
  contenido2 = document.getElementById(id2).value;

  if (contenido1 != contenido2) {
    ponerEnRojo(id1);
    ponerEnRojo(id2);
    mensaje = mensajeAMostrar;
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/* ================================================
   SECCIÓN: VALIDACIONES DE TAMAÑO/LONGITUD
   ================================================ */

/**
 * Valida tamaño máximo y que no sea nulo
 * @param {string} msjError - Mensaje de error acumulado
* @param {string} id - ID del input
* @param {number} tamañoMax - Tamaño máximo en caracteres
* @param {string} nombreReferencial - Nombre del campo
* @returns {string} Mensaje de error o string vacío
*/
function validarTamañoMaximoYNulidad(msjError, id, tamañoMax, nombreReferencial) {
  msjError = validarTamañoMaximo(msjError, id, tamañoMax, nombreReferencial);
  msjError = validarNulidad(msjError, id, nombreReferencial);
  return msjError;
}

/**
 * Valida que la longitud no exceda un máximo
 * @param {string} msjError - Mensaje de error acumulado
* @param {string} id - ID del input
* @param {number} tamañoMax - Tamaño máximo en caracteres
* @param {string} nombreReferencial - Nombre del campo
* @returns {string} Mensaje de error o string vacío
*/
function validarTamañoMaximo(msjError, id, tamañoMax, nombreReferencial) {
  verificarExistenciaElementoYTirarError(id);

  mensaje = "";

  contenido = document.getElementById(id).value;
  tamañoActual = contenido.length;
  if (tamañoActual > tamañoMax) {
    ponerEnRojo(id);
    mensaje = "La longitud máxima del campo '" + nombreReferencial + "' es de " +
      tamañoMax + " caracteres. El tamaño actual es de " + tamañoActual + " caracteres.";
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida que el campo no esté vacío (nulo)
 * @param {string} msjError - Mensaje de error acumulado
* @param {string} id - ID del input
* @param {string} nombreReferencial - Nombre del campo
* @returns {string} Mensaje de error o string vacío
*/
function validarNulidad(msjError, id, nombreReferencial) {
  verificarExistenciaElementoYTirarError(id);

  mensaje = "";

  contenido = document.getElementById(id).value;
  if (contenido == "") {
    ponerEnRojo(id);
    mensaje = "Por favor ingrese el campo '" + nombreReferencial + "' . ";
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida que la longitud sea exactamente un valor especificado
 * @param {string} msjError - Mensaje de error acumulado
* @param {string} id - ID del input
* @param {number} tamañoExacto - Tamaño exacto esperado
* @param {string} nombreReferencial - Nombre del campo
* @returns {string} Mensaje de error o string vacío
*/
function validarTamañoExacto(msjError, id, tamañoExacto, nombreReferencial) {
  verificarExistenciaElementoYTirarError(id);

  mensaje = "";

  contenido = document.getElementById(id).value;
  tamañoActual = contenido.length;
  if (tamañoActual != tamañoExacto) {
    ponerEnRojo(id);
    mensaje = "La longitud del campo '" + nombreReferencial + "' debe ser de " +
      tamañoExacto + " caracteres. El tamaño actual es de " + tamañoActual + " caracteres.";
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida tamaño exacto o permite cadena vacía
 * @param {string} msjError - Mensaje de error acumulado
* @param {string} id - ID del input
* @param {number} tamañoExacto - Tamaño exacto esperado (si no está vacío)
* @param {string} nombreReferencial - Nombre del campo
* @returns {string} Mensaje de error o string vacío
*/
function validarTamañoExactoONulidad(msjError, id, tamañoExacto, nombreReferencial) {
  verificarExistenciaElementoYTirarError(id);

  mensaje = "";

  contenido = document.getElementById(id).value;
  tamañoActual = contenido.length;
  if (tamañoActual != 0)
    if (tamañoActual != tamañoExacto) {
      ponerEnRojo(id);
      mensaje = "La longitud del campo '" + nombreReferencial + "' debe ser de " +
        tamañoExacto + " caracteres. El tamaño actual es de " + tamañoActual + " caracteres.";
    }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida que un email sea válido
 * @param {string} msjError - Mensaje de error acumulado
* @param {string} id - ID del input
* @param {string} nombreReferencial - Nombre del campo
* @returns {string} Mensaje de error o string vacío
*/
function validarEmail(msjError, id, nombreReferencial) {
  mensaje = "";

  contenido = document.getElementById(id).value;

  if (contenido != "") {
    if (!validateEmail(contenido)) {
      ponerEnRojo(id);
      mensaje = "El email " + nombreReferencial + " es inválido";
    }
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Verifica si una cadena es un email válido usando expresión regular
 * @param {string} email - Email a validar
* @returns {boolean} True si es válido, false si no
*/
const validateEmail = (email) => {
  return email.match(
    /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1, 3}\.[0-9]{1, 3}\.[0-9]{1, 3}\.[0-9]{1, 3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/
  );
};

/**
 * Valida que la longitud sea mayor o igual a un mínimo
 * @param {string} msjError - Mensaje de error acumulado
  * @param {string} id - ID del input
  * @param {number} tamañoMinimo - Tamaño mínimo esperado
  * @param {string} nombreReferencial - Nombre del campo
  * @returns {string} Mensaje de error o string vacío
  */
function validarTamañoMinimo(msjError, id, tamañoMinimo, nombreReferencial) {
  verificarExistenciaElementoYTirarError(id);

  mensaje = "";

  contenido = document.getElementById(id).value.trim();
  tamañoActual = contenido.length;
  if (tamañoActual < tamañoMinimo) {
    ponerEnRojo(id);
    mensaje = "La longitud mínima del campo '" + nombreReferencial + "' es de " +
      tamañoMinimo + " caracteres. El tamaño actual es de " + tamañoActual + " caracteres.";
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida que la longitud de un campo esté dentro de un rango [tamañoMinimo, tamañoMaximo]
 * @param {string} msjError - Mensaje de error acumulado
 * @param {string} id - ID del input o textarea
 * @param {number} tamañoMinimo - Longitud mínima esperada
 * @param {number} tamañoMaximo - Longitud máxima esperada
 * @param {string} nombreReferencial - Nombre del campo
 * @returns {string} Mensaje de error o string vacío
 */
function validarTamañoRango(msjError, id, tamañoMinimo, tamañoMaximo, nombreReferencial) {
  verificarExistenciaElementoYTirarError(id);

  mensaje = "";

  contenido = document.getElementById(id).value.trim();
  tamañoActual = contenido.length;
  if (tamañoActual < tamañoMinimo || tamañoActual > tamañoMaximo) {
    ponerEnRojo(id);
    mensaje = "La longitud del campo '" + nombreReferencial + "' debe estar entre " +
      tamañoMinimo + " y " + tamañoMaximo + " caracteres. El tamaño actual es de " + tamañoActual + " caracteres.";
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida que un campo no sea nulo y que su longitud esté entre [tamañoMinimo, tamañoMaximo]
 * @param {string} msjError - Mensaje de error acumulado
 * @param {string} id - ID del input o textarea
 * @param {number} tamañoMinimo - Longitud mínima esperada
 * @param {number} tamañoMaximo - Longitud máxima esperada
 * @param {string} nombreReferencial - Nombre del campo
 * @returns {string} Mensaje de error o string vacío
 */
function validarTamañoRangoYNulidad(msjError, id, tamañoMinimo, tamañoMaximo, nombreReferencial) {
  msjError = validarNulidad(msjError, id, nombreReferencial);
  msjError = validarTamañoRango(msjError, id, tamañoMinimo, tamañoMaximo, nombreReferencial);
  return msjError;
}

/**
 * Valida que ningún input o textarea con el atributo 'name' especificado supere una longitud máxima
 * @param {string} msjError - Mensaje de error acumulado
 * @param {string} name - Atributo name de los inputs
 * @param {number} tamañoMax - Longitud máxima permitida
 * @param {string} nombreReferencial - Nombre del campo
 * @returns {string} Mensaje de error o string vacío
 */
function validarTamañoMaximoConName(msjError, name, tamañoMax, nombreReferencial) {
  mensaje = "";

  const elements = document.querySelectorAll('input[name="' + name + '"], textarea[name="' + name + '"]');
  for (let el of elements) {
    let val = el.value.trim();
    if (val.length > tamañoMax) {
      if (typeof ponerEnRojoElemento === 'function') {
        ponerEnRojoElemento(el);
      } else {
        el.classList.add('form-control-undefined');
      }
      mensaje = "La longitud máxima de cada '" + nombreReferencial + "' es de " +
        tamañoMax + " caracteres. El tamaño actual es de " + val.length + " caracteres.";
      break;
    }
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida que un select tenga un valor seleccionado
 * @param {string} msjError - Mensaje de error acumulado
  * @param {string} id - ID del select
  * @param {number | string} indiceSeleccionNula - Valor que indica "sin seleccionar"
  * @param {string} nombreReferencial - Nombre del campo
  * @returns {string} Mensaje de error o string vacío
  */
function validarSelect(msjError, id, indiceSeleccionNula, nombreReferencial) {
  verificarExistenciaElementoYTirarError(id);
  mensaje = "";

  indiceSeleccionado = document.getElementById(id).value;
  if (indiceSeleccionado == indiceSeleccionNula) {
    ponerEnRojo(id);
    mensaje = "El campo '" + nombreReferencial + "' debe ser seleccionado.";
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida que un select2 múltiple tenga al menos una opción seleccionada
 * @param {string} msjError - Mensaje de error acumulado
  * @param {string} id - ID del select
  * @param {string} nombreReferencial - Nombre del campo
  * @returns {string} Mensaje de error o string vacío
  */
function validarSelect2Multiple(msjError, id, nombreReferencial) {
  verificarExistenciaElementoYTirarError(id);
  var mensaje = "";

  var value = $('#' + id).val();
  if (!value) {
    ponerEnRojo(id);
    mensaje = "El campo '" + nombreReferencial + "' debe ser seleccionado.";
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida que uno de varios radio buttons esté seleccionado (por IDs)
 * @param {string} msjError - Mensaje de error acumulado
  * @param {string[]} vectorIDs - Array de IDs de los radio buttons
  * @param {string} nombreReferencial - Nombre del campo
  * @returns {string} Mensaje de error o string vacío
  */
function validarGroupButton(msjError, vectorIDs, nombreReferencial) {
  mensaje = "";

  algunoSeleccionado = false;
  for (let index = 0; index < vectorIDs.length && !algunoSeleccionado; index++) {
    const element = document.getElementById(vectorIDs[index]);
    if (element.checked) algunoSeleccionado = true;
  }

  if (!algunoSeleccionado)
    mensaje = "No ha seleccionado ningún " + nombreReferencial + "."

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida que uno de varios radio buttons esté seleccionado (por name)
 * @param {string} msjError - Mensaje de error acumulado
  * @param {string} name - Atributo name de los radio buttons
  * @param {string} nombreReferencial - Nombre del campo
  * @returns {string} Mensaje de error o string vacío
  */
function validarGroupButtonConName(msjError, name, nombreReferencial) {
  mensaje = "";

  let selected_element = document.querySelector('input[name="' + name + '"]:checked')
  if (!selected_element)
    mensaje = "No ha seleccionado ningún " + nombreReferencial + "."

  if (msjError != "") return msjError;
  else return mensaje;
}

/* ================================================
   SECCIÓN: VALIDACIONES DE FECHAS
   ================================================ */

/**
 * Valida que una fecha sea anterior a otra
 * @param {string} msjError - Mensaje de error acumulado
  * @param {string} id_fechaAnterior - ID del input con fecha inicial
  * @param {string} id_fechaPosterior - ID del input con fecha final
  * @param {string} mensajeAMostrar - Mensaje personalizado si no se cumple
  * @returns {string} Mensaje de error o string vacío
  */
function validarFechaAnterior(msjError, id_fechaAnterior, id_fechaPosterior, mensajeAMostrar) {
  mensaje = "";

  var dateString1 = document.getElementById(id_fechaAnterior).value
  var dateString2 = document.getElementById(id_fechaPosterior).value
  var fechasValidas = compararFechas(dateString1, dateString2);
  if (!fechasValidas) {
    mensaje = mensajeAMostrar;
    ponerEnRojo(id_fechaAnterior);
    ponerEnRojo(id_fechaPosterior)
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Compara dos fechas en formato dd/mm/yyyy
 * @param {string} dateString1 - Primera fecha (dd/mm/yyyy)
  * @param {string} dateString2 - Segunda fecha (dd/mm/yyyy)
  * @returns {boolean} True si fecha1 < fecha2, false en caso contrario
  */
function compararFechas(dateString1, dateString2) {
  var dateParts1 = dateString1.split("/");
  var dateParts2 = dateString2.split("/");

  var dateObject1 = new Date(dateParts1[2], dateParts1[1] - 1, dateParts1[0]);
  var dateObject2 = new Date(dateParts2[2], dateParts2[1] - 1, dateParts2[0]);

  if (dateObject1.getTime() > dateObject2.getTime()) {
    return false;
  }

  return true;
}

/* ================================================
   SECCIÓN: VALIDACIONES DE ARCHIVOS
   ================================================ */

/**
 * Valida que se haya cargado al menos un archivo
 * @param {string} msjError - Mensaje de error acumulado
  * @param {string} id - ID del input type="file"
  * @param {string} nombreReferencial - Nombre del campo
  * @param {boolean} es_multiple - True si acepta múltiples archivos
  * @returns {string} Mensaje de error o string vacío
  */
function validarNulidadArchivo(msjError, id, nombreReferencial, es_multiple) {
  verificarExistenciaElementoYTirarError(id);

  var mensaje = "";

  const FileElement = document.getElementById(id);
  if (FileElement.files.length == 0) {
    ponerEnRojo(id);

    if (es_multiple) {
      mensaje = "Se debe añadir los archivos \"" + nombreReferencial + "\".";
    } else {
      mensaje = "Se debe añadir el archivo \"" + nombreReferencial + "\".";
    }
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida que los archivos no excedan un tamaño máximo
 * @param {string} msjError - Mensaje de error acumulado
  * @param {string} id - ID del input type="file"
  * @param {number} tamaño_maximo_mb - Tamaño máximo en MB
  * @param {string} nombreReferencial - Nombre del campo
  * @param {boolean} es_multiple - True si acepta múltiples archivos
  * @returns {string} Mensaje de error o string vacío
  */
function validarPesoArchivos(msjError, id, tamaño_maximo_mb, nombreReferencial, es_multiple) {
  verificarExistenciaElementoYTirarError(id);

  var mensaje = "";

  const FileElement = document.getElementById(id);
  var files = FileElement.files;
  for (let index = 0; index < files.length; index++) {
    const file_element = files[index];

    var size_bytes = file_element.size;
    var size_kb = size_bytes / 1024;
    var size_mb = size_kb / 1024;

    if (size_mb > tamaño_maximo_mb) {
      if (es_multiple) {
        mensaje = "El tamaño máximo permitido para los archivos \"" + nombreReferencial + "\" es de " +
          tamaño_maximo_mb + " MB.";
      } else {
        mensaje = "El tamaño máximo permitido para el archivo \"" + nombreReferencial + "\" es de " +
          tamaño_maximo_mb + " MB.";
      }
    }
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida peso de archivos usando atributo name en lugar de id
 * @param {string} msjError - Mensaje de error acumulado
  * @param {string} name - Atributo name del input
  * @param {number} tamaño_maximo_mb - Tamaño máximo en MB
  * @param {string} nombreReferencial - Nombre del campo
  * @param {boolean} es_multiple - True si acepta múltiples archivos
  * @returns {string} Mensaje de error o string vacío
  */
function validarPesoArchivosConName(msjError, name, tamaño_maximo_mb, nombreReferencial, es_multiple) {
  var id = verificarExistenciaNameElementoYTirarError(name);
  var mensaje = validarPesoArchivos(msjError, id, tamaño_maximo_mb, nombreReferencial, es_multiple);

  if (msjError != "") return msjError;
  else return mensaje;
}

/* ================================================
   SECCIÓN: VALIDACIONES ESPECIALIZADAS
   ================================================ */

/**
 * Valida que un código presupuestal coincida con el del proyecto
 * @param {string} msjError - Mensaje de error acumulado
  * @param {string} id - ID del input
  * @param {string} codPresupProyecto - Código presupuestal esperado
  * @param {string} nombreReferencial - Nombre del campo
  * @returns {string} Mensaje de error o string vacío
  */
function validarCodigoPresupuestal(msjError, id, codPresupProyecto, nombreReferencial) {
  mensaje = "";

  codigoPresupuestal = document.getElementById(id).value;
  if (!codigoPresupuestal.startsWith(codPresupProyecto)) {
    ponerEnRojo(id);
    mensaje = "El " + nombreReferencial + " debe coincidir con el código presupuestal del proyecto [" +
      codPresupProyecto + "]. ";
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida que el código de un nuevo proyecto no sea duplicado
 * @param {string} msjError - Mensaje de error acumulado
  * @param {string} idNuevoCodigo - ID del input con el nuevo código
  * @param {Object[]} listaProyectos - Lista de proyectos existentes
  * @returns {string} Mensaje de error o string vacío
  */
function validarOrigenNuevoProyecto(msjError, idNuevoCodigo, listaProyectos) {
  mensaje = "";

  codigoPresupuestalNuevo = document.getElementById(idNuevoCodigo).value;

  busqueda = listaProyectos.find(element => element.codigoPresupuestal == codigoPresupuestalNuevo);
  if (!(busqueda === undefined)) {
    msjError = "El origen " + busqueda.codigoPresupuestal + " ya está siendo usado por el proyecto " + busqueda
      .nombre;
    ponerEnRojo(idNuevoCodigo);
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida cantidad mínima de palabras en un campo
 * @param {string} msjError - Mensaje de error acumulado
  * @param {string} id - ID del input
  * @param {number} cantidad_palabras - Cantidad mínima de palabras
  * @param {string} nombreReferencial - Nombre del campo
  * @returns {string} Mensaje de error o string vacío (permite campo vacío)
  */
function validarCantidadPalabrasMinimas(msjError, id, cantidad_palabras, nombreReferencial) {
  mensaje = "";

  contenido = document.getElementById(id).value;
  if (contenido != "") {
    var cant = contenido.split(" ").length;
    if (cant < cantidad_palabras) {
      ponerEnRojo(id);
      mensaje = "El campo '" + nombreReferencial + "' debe tener al menos " +
        cantidad_palabras + " palabras.";
    }
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/* ================================================
   SECCIÓN: UTILIDADES DE DOM Y EVENTOS
   ================================================ */

/**
 * Invoca HTML remoto y lo inyecta en un elemento
 * @param {string} ruta - URL del recurso a obtener
  * @param {string} idElemento - ID del elemento donde inyectar
  */
function invocarHtmlEnID(ruta, idElemento) {
  $.get(ruta, function (data) {
    console.log('Se ha actualizado el objeto de id ' + idElemento + ' con contenido invocado de  ' + ruta);
    objeto = document.getElementById(idElemento);
    objeto.innerHTML = data;
  });
}

/**
 * Invoca HTML remoto de forma asincrónica (promise-based)
 * @param {string} ruta - URL del recurso a obtener
  * @param {string} idElemento - ID del elemento donde inyectar
  * @returns {Promise} Promise con los datos obtenidos
  */
async function invocarHtmlEnID_async(ruta, idElemento) {
  var data = await $.get(ruta).promise();
  console.log('Se ha actualizado el objeto de id ' + idElemento + ' con contenido invocado de  ' + ruta);
  var objeto = document.getElementById(idElemento);
  objeto.innerHTML = data;

  return data;
}

/**
 * Convierte bytes a megabytes
 * @param {number} bytes - Cantidad en bytes
  * @returns {number} Cantidad en MB
  */
function parseBytesToMb(bytes) {
  return bytes / 1024 / 1024;
}

/**
 * Envia petición POST usando fetch
 * @deprecated Función sin implementación, no usar
 * @param {string} ruta - URL destino
  * @param {Object} datos - Datos a enviar
  */
function enviarPeticionPOST(ruta, datos) {
  // Función sin implementar
}

/**
  * Cierra un modal de Bootstrap
  * @param {string} idModal - ID del modal a cerrar
  */
function cerrarModal(idModal) {
  $("#" + idModal + " .close").click()
}

/**
  * Gira un ícono 90 grados (toggle de clase 'rotado')
  * @param {string} idIcono - ID del elemento con el ícono
  */
function girarIcono(idIcono) {
  elemento = document.querySelector('#' + idIcono);
  estaGirado = elemento.classList.contains('rotado');

  if (estaGirado)
    elemento.classList.remove('rotado')
  else
    elemento.classList.add('rotado')
}

/**
 * Realiza una petición fetch personalizada con manejo de errores
 * @param {string} url - URL del recurso
  * @param {Object} request - Configuración de fetch
  * @param {Function} callback - Función a ejecutar con los datos obtenidos
  */
function maracFetch(url, request, callback) {
  fetch(url, request).then(function (response) {
    if (response.ok)
      return response.json();
    else
      return Promise.reject(response);
  }).then(function (data) {
    callback(data);
  });
}

/* ================================================
   SECCIÓN: UTILIDADES DE FORMATO
   ================================================ */

/**
 * Formatea una fecha SQL a formato español legible
 * @param {string} fecha - Fecha en formato "2022-11-25"
  * @returns {string} Fecha formateada "viernes, 25 de noviembre de 2022"
  */
function formatearFechaAEspañol(fecha) {
  var date = new Date(fecha)
  var options = {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  };

  var formated = date.toLocaleDateString('es-ES', options);

  return formated;
}

/**
 * Convierte fecha de formato SQL (yyyy-mm-dd) a vistas (dd/mm/yyyy)
 * @param {string} fecha_sql - Fecha en formato "2022-11-25"
  * @returns {string} Fecha en formato "25/11/2022"
  */
function formatearFechaParaVistas(fecha_sql) {
  var dateParts1 = fecha_sql.split("-");
  var año = dateParts1[0];
  var mes = dateParts1[1];
  var dia = dateParts1[2];

  return dia + "/" + mes + "/" + año;
}

/**
 * Convierte fecha de vistas (dd/mm/yyyy) a SQL (yyyy-mm-dd)
 * @param {string} fecha_front - Fecha en formato "25/11/2022"
  * @returns {string} Fecha en formato "2022-11-25"
  */
function formatearFechaParaSql(fecha_front) {
  var dateParts1 = fecha_front.split("/");
  var año = dateParts1[2];
  var mes = dateParts1[1];
  var dia = dateParts1[0];

  return año + "-" + mes + "-" + dia;
}

/**
 * Remplaza placeholders en un string HTML con valores de un objeto
 * @param {string} html_string - String con placeholders [fieldName]
  * @param {Object} object - Objeto con pares clave-valor para reemplazar
  * @returns {string} String con placeholders reemplazados
  */
function hidrateHtmlString(html_string, object) {
  for (let field_name in object) {
    html_string = html_string.replaceAll("[" + field_name + "]", object[field_name]);
  }
  return html_string;
}

/**
 * Obtiene todos los datos de un formulario como objeto JSON
 * @param {string} form_id - ID del formulario
  * @returns {Object} Objeto con los datos del formulario
  */
function getObjetoDatosSegunForm(form_id) {
  var formulario_archivos = document.getElementById(form_id);
  var formData = new FormData(formulario_archivos);

  var data_form = {};
  for (const pair of formData.entries()) {
    var key = pair[0];
    var value = pair[1];
    data_form[key] = value;
  }
  console.log("data_form", data_form);
  return data_form;
}

/**
 * Envía un archivo mediante POST multipart
 * @param {string} ruta - URL destino
  * @param {Object} data - Datos adicionales a enviar
  * @param {string} file_form_id - ID del formulario con el file input
  * @param {Function} onSuccessFunction - Callback de éxito
  */
function sendPostFileRequest(ruta, data, file_form_id, onSuccessFunction) {
  var formulario_archivos = document.getElementById(file_form_id);
  var formData = new FormData(formulario_archivos);

  for (const key in data) {
    var value = data[key];
    formData.append(key, value);
  }

  $.ajax({
    type: "POST",
    enctype: 'multipart/form-data',
    url: ruta,
    data: formData,
    processData: false,
    contentType: false,
    cache: false,
    timeout: 600000,
    success: onSuccessFunction
  });
}

/**
 * Envía archivos y datos mediante POST multipart (async/await)
 * @param {string} ruta - URL destino
  * @param {Object} data - Datos adicionales
  * @param {string} name - Nombre del campo de archivo
  * @param {File[]} files - Array de archivos
  * @returns {Promise} Promise que resuelve con la respuesta
  */
async function async_sendPostWithFiles(ruta, data, name, files) {
  let formData = new FormData();

  for (let index = 0; index < files.length; index++) {
    const file = files[index];
    formData.append(name, file, file.name)
  }

  for (const key in data) {
    let value = data[key];
    formData.append(key, value);
  }

  return new Promise((resolve, reject) => {
    $.ajax({
      type: "POST",
      enctype: 'multipart/form-data',
      url: ruta,
      data: formData,
      processData: false,
      contentType: false,
      cache: false,
      timeout: 600000,
      success: function (data_response) {
        resolve(data_response)
      },
      error: function (error) {
        reject(error)
      },
    })
  })
}

/**
 * Convierte array a array de strings
 * @param {any[]} array - Array a convertir
  * @returns {string[]} Array con elementos como strings
  */
function parseArrayElementsToString(array) {
  var new_array = [];
  for (let index = 0; index < array.length; index++) {
    const element = array[index];
    new_array.push(element.toString());
  }
  return new_array;
}

/**
 * Llena opciones de un select normal a partir de un array de objetos
 * @param {string} select_id - ID del select
  * @param {Object[]} options_array - Array de opciones
  * @param {string} value_fieldname - Nombre del campo para value
  * @param {string} label_fieldname - Nombre del campo para label
  * @param {string} placeholder - Texto del placeholder
  * @param {string | number} valor_seleccion_nula - Valor del placeholder
  * @param {boolean} añadir_fila_vacia - Si añadir fila vacía al inicio
  */
function hidrateSelect(select_id, options_array, value_fieldname, label_fieldname, placeholder, valor_seleccion_nula, añadir_fila_vacia) {
  verificarExistenciaElementoYTirarError(select_id);
  const SelectAHidratar = document.getElementById(select_id);

  var html = "";
  if (añadir_fila_vacia)
    html += "<option disabled selected value='" + valor_seleccion_nula + "'> - " + placeholder + " - </option>";

  for (let index = 0; index < options_array.length; index++) {
    const option_ = options_array[index];

    var hidr = {
      Label: option_[label_fieldname],
      Id: option_[value_fieldname]
    }

    html += hidrateHtmlString("<option value='[Id]'>[Label]</option>", hidr);
  }

  SelectAHidratar.innerHTML = html;
}

/**
 * Llena un select con un solo elemento (para cuando no hay opciones)
 * @param {string} select_id - ID del select
  * @param {string} placeholder - Texto a mostrar
  * @param {string | number} valor_seleccion_nula - Valor de la opción
  */
function llenarSelectNulo(select_id, placeholder, valor_seleccion_nula) {
  const SelectAHidratar = document.getElementById(select_id);
  SelectAHidratar.innerHTML = "<option value='" + valor_seleccion_nula + "'>" + placeholder + "</option>";;
}

/* ================================================
   SECCIÓN: UTILIDADES DE VERIFICACIÓN Y ERRORES
   ================================================ */

/**
 * Verifica que un elemento exista, sino tira error
 * @param {string} element_id - ID del elemento
  * @throws {Error} Si el elemento no existe
  */
function verificarExistenciaElementoYTirarError(element_id) {
  var el = document.getElementById(element_id);
  if (el == null) {
    throw new Error("No existe ningun elemento con el id '" + element_id + "'");
  }
}

/**
 * Verifica que un elemento exista (sin tirar error)
 * @param {string} element_id - ID del elemento
  * @returns {boolean} True si existe, false si no
  */
function verificarExistenciaElemento(element_id) {
  return document.getElementById(element_id) != null;
}

/**
 * Obtiene el valor de un input por su ID
 * @param {string} id - ID del input
  * @returns {string} Valor del input
  * @throws {Error} Si el input no existe
  */
function getVal(id) {
  verificarExistenciaElementoYTirarError(id);
  return document.getElementById(id).value;
}

/**
 * Establece el valor de un input por su ID
 * @param {string} id - ID del input
  * @param {*} new_value - Nuevo valor a asignar
  * @throws {Error} Si el input no existe
  */
function setVal(id, new_value) {
  verificarExistenciaElementoYTirarError(id);
  document.getElementById(id).value = new_value;
}

/**
 * Obtiene el valor de un select2 normal
 * @param {string} id - ID del select2
  * @returns {*} Valor seleccionado
  * @throws {Error} Si el select no existe
  */
function getValSelect2(id) {
  verificarExistenciaElementoYTirarError(id);
  return $("#" + id).val();
}

/**
 * Obtiene el array de valores de un select2 múltiple (seguro)
 * Retorna array vacío en lugar de null si no hay selección
 * @param {string} id - ID del select2
  * @returns {string[]} Array de valores seleccionados
  * @throws {Error} Si el select no existe
  */
function getSecureArraySelect2(id) {
  verificarExistenciaElementoYTirarError(id);
  let value = $("#" + id).val();
  if (value == null) {
    return [];
  }
  return value;
}

/**
 * Obtiene string con valores separados por coma de un select2 múltiple
 * @param {string} id - ID del select2
  * @returns {string} Valores unidos por comas, o string vacío
  * @throws {Error} Si el select no existe
  */
function getSecureStringValSelect2(id) {
  verificarExistenciaElementoYTirarError(id);
  let arr = getSecureArraySelect2(id);
  if (arr.length == 0) {
    return "";
  }
  return arr.join(",");
}

/**
 * Split seguro: retorna array vacío si la cadena está vacía
 * @param {string} str - Cadena a separar
  * @returns {string[]} Array de elementos
  */
function secureSplit(str) {
  if (str == "") {
    return [];
  }
  return str.split(",");
}

/**
 * Quita el color rojo de un select2 (elimina clase del parent)
 * @param {string} id - ID del select2
  * @throws {Error} Si el select no existe
  */
function quitarElRojoSelect2(id) {
  verificarExistenciaElementoYTirarError(id);
  const element = document.getElementById(id);
  const parent = element.parentElement;
  parent.classList.remove("form-control-undefined");
}

/**
 * Vacía el contenido HTML de un elemento
 * @param {string} id - ID del elemento
  * @throws {Error} Si el elemento no existe
  */
function limpiarContenidoElemento(id) {
  verificarExistenciaElementoYTirarError(id);
  const element = document.getElementById(id);
  element.innerHTML = "";
}

/* ================================================
   SECCIÓN: UTILIDADES DE FECHAS Y HORA
   ================================================ */

/**
 * Genera array de fechas futuras (próximos N años)
 * @param {number} cantidad_años - Cantidad de años hacia adelante
  * @returns {string[]} Array con fechas en formato dd/mm/yyyy
  */
function getFechasFuturas(cantidad_años) {
  var fechas = [];

  var cantidad_dias = 365 * cantidad_años;

  var hoy = new Date();
  for (let index = 0; index < cantidad_dias; index++) {
    var timestamp = hoy.setDate(hoy.getDate() + 1);
    var new_date = new Date(timestamp);

    const yyyy = new_date.getFullYear();
    let mm = new_date.getMonth() + 1;
    let dd = new_date.getDate();

    if (dd < 10) dd = '0' + dd;
    if (mm < 10) mm = '0' + mm;

    const formatted_day = dd + '/' + mm + '/' + yyyy;
    fechas.push(formatted_day);
  }

  return fechas;
}

/**
 * Genera array de fechas pasadas (últimos N años)
 * @param {number} cantidad_años - Cantidad de años hacia atrás
  * @returns {string[]} Array con fechas en formato dd/mm/yyyy
  */
function getFechasPasadas(cantidad_años) {
  var fechas = [];

  var cantidad_dias = 365 * cantidad_años;

  var hoy = new Date();
  for (let index = 0; index < cantidad_dias; index++) {
    var timestamp = hoy.setDate(hoy.getDate() - 1);
    var new_date = new Date(timestamp);

    const yyyy = new_date.getFullYear();
    let mm = new_date.getMonth() + 1;
    let dd = new_date.getDate();

    if (dd < 10) dd = '0' + dd;
    if (mm < 10) mm = '0' + mm;

    const formatted_day = dd + '/' + mm + '/' + yyyy;
    fechas.push(formatted_day);
  }

  return fechas;
}

/**
 * Valida si una hora final es mayor que una hora inicial
 * Ambas en formato HH:mm:ss
 * @param {string} hora_inicio - Hora inicial (15:00:33)
  * @param {string} hora_fin - Hora final (15:00:33)
  * @returns {boolean} True si hora_fin > hora_inicio
  */
function esHoraFinMayor(hora_inicio, hora_fin) {
  const [h1, m1, s1] = hora_inicio.split(':').map(Number);
  const [h2, m2, s2] = hora_fin.split(':').map(Number);

  const segundos_inicio = h1 * 3600 + m1 * 60 + s1;
  const segundos_fin = h2 * 3600 + m2 * 60 + s2;

  return segundos_fin > segundos_inicio;
}

/**
 * Formatea mes y año al formato usado en gráficos Morris
 * @param {Date} año_mes - Objeto Date con mes y año
  * @returns {string} String formateado (Ene-2022)
  */
const FormatearMesAEspañolParaMorris = function (año_mes) {
  let IndexToMonth = ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dic"];
  let month = IndexToMonth[año_mes.getMonth()];
  let year = año_mes.getFullYear();
  return month + '-' + year;
}

/**
 * Formatea una fecha para el eje X en gráficos
 * @param {Date} date_object - Objeto Date
  * @returns {string} Fecha formateada
  */
const FormatearFechaAEspañolParaEjeX = function (date_object) {
  let resp = date_object.toLocaleDateString();
  return resp;
}

/**
 * Formatea timestamp para hover en gráficos Morris
 * @param {number} timestamp - Timestamp en milisegundos
  * @returns {string} Fecha formateada
  */
const FormateoFechaEspañolParaMorrisHover = function (timestamp) {
  return new Date(timestamp).toLocaleDateString();
}

/**
 * Obtiene el nombre del mes en español
 * @param {number} codMes - Código del mes (1-12)
  * @returns {string} Nombre del mes
  */
const NombresMeses_ = [
  "Mes no valido",
  "Enero",
  "Febrero",
  "Marzo",
  "Abril",
  "Mayo",
  "Junio",
  "Julio",
  "Agosto",
  "Septiembre",
  "Octubre",
  "Noviembre",
  "Diciembre"
]

/**
 * Obtiene el nombre de un mes dado su código
 * @param {number} codMes - Código del mes (1-12)
  * @returns {string} Nombre del mes en español
  */
const getNombreMes = (codMes) => {
  return NombresMeses_[codMes];
}

/**
 * Invoca HTML remoto de forma asincrónica (async/await)
 * @param {string} ruta - URL del recurso
  * @param {string} idElemento - ID del elemento donde inyectar
  */
async function Async_InvocarHtmlEnID(ruta, idElemento) {
  var data = await $.get(ruta).promise();
  console.log('Se ha actualizado el objeto de id ' + idElemento + ' con contenido invocado de  ' + ruta);
  objeto = document.getElementById(idElemento);
  objeto.innerHTML = data;
}

/* ================================================
   SECCIÓN: UTILIDADES DE IDS Y UUIDS
   ================================================ */

/**
 * Genera un UUID versión 4 (UUIDv4)
 * Formato: xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx
 * @returns {string} UUID generado
  */
function generarUUID() {
  return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (c) {
    const r = Math.random() * 16 | 0;
    const v = c === 'x' ? r : (r & 0x3 | 0x8);
    return v.toString(16);
  });
}

/**
 * Genera un UUID personalizado Maracsoft
 * Formato: xxxxxxxxxxxx4xxxyxxxxxxxxxxxxxxx
 * @returns {string} UUID Maracsoft generado
  */
function generarMaracUUID() {
  return 'xxxxxxxxxxxx4xxxyxxxxxxxxxxxxxxx'.replace(/[xy]/g, function (c) {
    const r = Math.random() * 16 | 0;
    const v = c === 'x' ? r : (r & 0x3 | 0x8);
    return v.toString(16);
  });
}

/**
 * Genera un ID único basado en timestamp y número aleatorio
 * @returns {string} ID único generado
  */
const GenerateUniqueId = function () {
  return Date.now().toString(36) + Math.random().toString(36).substr(2);
}

/* ================================================
   SECCIÓN: UTILIDADES DE EVENTOS DOM
   ================================================ */

/**
 * Dispara un evento 'change' en un elemento
 * @param {string} id - ID del elemento
  * @throws {Error} Si el elemento no existe
  */
function lanzarEventoChange(id) {
  verificarExistenciaElementoYTirarError(id);
  const elem = document.getElementById(id);
  elem.dispatchEvent(new Event('change'));
}

/**
 * Dispara un evento 'input' en un elemento
 * @param {string} id - ID del elemento
  * @throws {Error} Si el elemento no existe
  */
function lanzarEventoInput(id) {
  verificarExistenciaElementoYTirarError(id);
  const elem = document.getElementById(id);
  elem.dispatchEvent(new Event('input'));
}

/* ================================================
   SECCIÓN: VALIDACIÓN DE VALORES (LARAVEL-STYLE)
   ================================================ */

/**
 * Valida un valor basándose en reglas de validación estilo Laravel
 * Ejemplo: "required|string|min:3|max:100"
 * @param {*} valor - Valor a validar
  * @param {string} reglas_validacion_string - Reglas separadas por "|"
  * @param {string} label - Nombre del campo para mensajes
  * @returns {string[]} Array de errores (vacío si es válido)
  */
function validar_valor(valor, reglas_validacion_string, label) {
  const errores = [];

  const reglas = reglas_validacion_string
    .split("|")
    .map(r => r.trim())
    .filter(r => r.length > 0);

  const esString = reglas.includes("string");
  const esNumeric = reglas.includes("numeric") || reglas.includes("integer");
  const esArray = reglas.includes("array");

  for (let regla of reglas) {
    let [nombreRegla, parametro = null] = regla.split(":");
    parametro = parametro !== null ? parseInt(parametro, 10) : null;

    switch (nombreRegla) {
      case "required":
        if (valor === null || valor === undefined || valor === "") {
          errores.push(`El campo "${label}" es obligatorio.`);
        }
        break;

      case "string":
        if (valor !== null && valor !== undefined && typeof valor !== "string") {
          errores.push(`El campo "${label}" debe ser una cadena de texto.`);
        }
        break;

      case `numeric`:
        if (valor === `` || isNaN(Number(valor))) {
          errores.push(`El campo "${label}" debe ser un número.`);
        }
        break;

      case `integer`:
        if (!Number.isInteger(Number(valor))) {
          errores.push(`El campo "${label}" debe ser un número entero.`);
        }
        break;

      case `array`:
        if (!Array.isArray(valor)) {
          errores.push(`El campo "${label}" debe ser un array.`);
        }
        break;

      case `file`:
        if (!valor || typeof valor !== `object` || !(`size` in valor)) {
          errores.push(`El campo "${label}" debe ser un archivo con propiedad size en bytes.`);
        }
        break;

      case `min`:
        if (parametro !== null && valor !== null && valor !== undefined) {
          if (esString && String(valor).length < parametro) {
            errores.push(`El campo "${label}" debe tener al menos ${parametro} caracteres.`);
          } else if (esNumeric && Number(valor) < parametro) {
            errores.push(`El campo "${label}" debe ser mayor que ${parametro}.`);
          } else if (esArray && Array.isArray(valor) && valor.length < parametro) {
            errores.push(`El array "${label}" debe tener al menos ${parametro} elementos.`);
          }
        }
        break;

      case `size`:
        if (parametro !== null && valor !== null && valor !== undefined) {
          if (esString && String(valor).length != parametro) {
            errores.push(`El campo "${label}" debe tener ${parametro} caracteres.`);
          } else if (esArray && Array.isArray(valor) && valor.length == parametro) {
            errores.push(`El array "${label}" debe tener  ${parametro} elementos.`);
          }
        }
        break;

      case `digits`:
        if (parametro !== null && valor !== null && valor !== undefined) {
          if (String(valor).length != parametro) {
            errores.push(`El campo "${label}" debe tener ${parametro} digitos. (actualmente tiene ${String(valor).length})`);
          }
        }
        break;

      case `max`:
        if (parametro !== null && valor !== null && valor !== undefined) {
          if (esString && String(valor).length > parametro) {
            errores.push(
              `El campo "${label}" debe tener como máximo ${parametro} caracteres (actualmente tiene ${String(valor).length}).`);
          } else if (esNumeric && Number(valor) > parametro) {
            errores.push(`El valor "${label}" numérico debe ser menor que ${parametro}.`);
          } else if (esArray && Array.isArray(valor) && valor.length > parametro) {
            errores.push(`El array "${label}" no debe tener más de ${parametro} elementos. (actualmente tiene ${String(valor).length})`);
          }
        }
        break;

      case `email`:
        const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (valor && !regexEmail.test(String(valor))) {
          errores.push(`El campo "${label}" debe ser un correo electrónico válido.`);
        }
        break;

      case 'nullable':
        break;

      default:
        if (![`string`, `numeric`, `integer`, `array`, `file`].includes(nombreRegla)) {
          errores.push(`Regla desconocida: ${nombreRegla}`);
        }
    }
  }

  return errores;
}

/**
 * Valida un input contra reglas de validación estilo Laravel
 * @param {string} msjError - Mensaje de error acumulado
  * @param {string} id - ID del input
  * @param {string} reglas_string - Reglas de validación (ej: "required|string|min:3")
  * @param {string} nombre_referencial - Nombre del campo
  * @returns {string} Mensaje de error o string vacío
  */
function validarValorInputSegunReglasValidacion(msjError, id, reglas_string, nombre_referencial) {
  verificarExistenciaElementoYTirarError(id);
  mensaje = "";

  if (!reglas_string) {
    return msjError;
  }

  const value = getVal(id);
  const errores = validar_valor(value, reglas_string);
  if (errores.length > 0) {
    ponerEnRojo(id);
    mensaje = "Error en " + nombre_referencial + ": " + errores[0];
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida múltiples datos según un objeto de reglas de validación
 * @param {Object} datos - Objeto con datos a validar
  * @param {Object} reglas_validacion - Objeto con reglas por campo
  * @returns {string[]} Array de errores encontrados
  */
function validar_datos(datos, reglas_validacion) {
  let errores = [];
  Object.keys(reglas_validacion).forEach(function (column) {
    const reglas_validacion_str = reglas_validacion[column];
    const valor = datos[column];
    const errores_generados = validar_valor(valor, reglas_validacion_str, column);
    if (errores_generados.length > 0) {
      ponerEnRojo(column);
    }
    errores = errores.concat(errores_generados);
  });

  return errores;
}



/**
 * Valida que un string de reglas de validación sea válido
 * @param {string} msjError - Mensaje de error acumulado
  * @param {string} id - ID del input que contiene las reglas
  * @returns {string} Mensaje de error o string vacío
  */
function validarInputReglasValidacion(msjError, id) {
  verificarExistenciaElementoYTirarError(id);
  mensaje = "";

  const reglas_str = getVal(id);
  const error = validar_reglas_string(reglas_str);
  if (error != "") {
    ponerEnRojo(id);
    mensaje = "ERROR VALIDANDO LAS REGLAS DE VALIDACIÓN: " + error;
  }

  if (msjError != "") return msjError;
  else return mensaje;
}

/**
 * Valida que una cadena de reglas de validación sea correcta
 * @param {string} reglas_validacion_string - Cadena con reglas separadas por "|"
  * @returns {string} "" si es válido, o mensaje de error
  */
function validar_reglas_string(reglas_validacion_string) {
  const reglasDisponibles = {
    "obligatorio": false,
    "longitud_maxima": true,
    "longitud_minima": true,
    "numero": false,
    "mayor_que": true,
    "menor_que": true,
    "correo": false,
    "positivo": false,
    "negativo": false,
    "entero": false
  };

  if (typeof reglas_validacion_string !== "string") {
    return "La definición de reglas debe ser un string.";
  }

  if (reglas_validacion_string === "") {
    return "";
  }

  if (/\s/.test(reglas_validacion_string)) {
    return "La cadena de reglas no debe contener espacios.";
  }

  const reglas = reglas_validacion_string.split("|");

  for (let regla of reglas) {
    let [nombreRegla, parametro = null] = regla.split(":");

    if (!(nombreRegla in reglasDisponibles)) {
      return `Regla desconocida: ${nombreRegla}`;
    }

    if (reglasDisponibles[nombreRegla]) {
      if (parametro === null || parametro === "") {
        return `La regla "${nombreRegla}" requiere un parámetro.`;
      } else if (isNaN(Number(parametro))) {
        return `El parámetro de la regla "${nombreRegla}" debe ser numérico.`;
      }
    }
  }

  return "";
}

/* ================================================
   SECCIÓN: UTILIDADES DE CODIFICACIÓN DE TEXTO
   ================================================ */

/**
 * Convierte un texto a formato snake_case limpio
 * - Elimina tildes y acentos
 * - Reemplaza símbolos por guiones bajos
 * - Convierte a minúsculas
 * - Elimina guiones bajos repetidos
 * @param {string} texto - Texto a convertir
  * @returns {string} Texto en snake_case
  */
function codificar_texto(texto) {
  if (typeof texto !== "string") return "";

  let resultado = texto.normalize("NFD").replace(/[\u0300-\u036f]/g, "");
  resultado = resultado.replace(/[^a-zA-Z0-9]+/g, "_");
  resultado = resultado.toLowerCase();
  resultado = resultado.replace(/_+/g, "_");
  resultado = resultado.replace(/^_+|_+$/g, "");

  return resultado;
}

/* ================================================
   SECCIÓN: UTILIDADES DIVERSAS
   ================================================ */

/**
 * Espera un número de milisegundos (para async/await)
 * @param {number} ms - Milisegundos a esperar
  * @returns {Promise} Promise que se resuelve después del tiempo
  */
function esperar(ms) {
  return new Promise(resolve => setTimeout(resolve, ms));
}

/**
 * 
 * Verifica que un elemento con atributo name exista
 * @param {string} name - Atributo name del elemento
  * @returns {string} ID del elemento encontrado
  * @throws {Error} Si no existe elemento con ese name
  */
function verificarExistenciaNameElementoYTirarError(name) {
  var el = document.querySelector('[name="' + name + '"]');
  if (el == null) {
    throw new Error("No existe ningun elemento con el name '" + name + "'");
  }
  return el.id;
}



function goToLink(link) {
  window.open(link, '_blank');
}

function mostrarTextoCompleto(ElementoHtml, texto_completo) {
  ElementoHtml.innerHTML = texto_completo;
  ElementoHtml.classList.remove("cursor-pointer");
  ElementoHtml.removeAttribute("onclick");
}

async function clickCopiarPortapapeles(contenido) {
  try {
    const resp = await navigator.clipboard.writeText(contenido);
    console.log("resp", resp);
    mostrarNotificacion("success", "Link copiado al portapapeles")
  } catch (err) {
    console.error('Error al copiar: ', err);
  }
}



/*                       input= id del elemento del que vamos a contar caracteres
  output = bold que está dentro del label en el que pondremos el avance */
function contadorCaracteres(input, output, valValidacion) {
  //console.log('entro');
  setInterval(function () {
    var c = $('#' + input).val();
    var longMax = valValidacion;
    longMax = parseInt(longMax);

    if (c.length > longMax) {
      color = "red";
    } else {
      color = "rgba(0, 0, 0, 0.548)";
    }
    document.getElementById(output).style.color = color;
    document.getElementById(output).innerHTML = '(' + c.length + '/' + longMax + ')';
  }, 300);


}


/*
  REMAKE de la funcion de arriba xd
*/
function inicializarContador(input_id, label_id, longitud_maxima) {

  document.getElementById(input_id).addEventListener("input", function () {

    var texto_ingresado = document.getElementById(input_id).value;
    var longMax = longitud_maxima;
    longMax = parseInt(longMax);

    if (texto_ingresado.length > longMax) {
      color = "red";
    } else {
      color = "rgba(0, 0, 0, 0.548)";
    }
    document.getElementById(label_id).style.color = color;
    document.getElementById(label_id).innerHTML = '(' + texto_ingresado.length + '/' + longMax + ')';

  });

}



function girarIconoGirador(elemento_html) {
  var card = elemento_html.childNodes[1]
  var icono = card.childNodes[3];

  let nombreClase = icono.className;
  estaRotado = (nombreClase.includes("rotado"))

  if (!estaRotado)
    icono.classList.add("rotado");
  else
    icono.classList.remove("rotado");

}

function mostrarMaracOcultos() {
  let lista_elementos_ocultos = document.querySelectorAll('.marac_oculto');

  lista_elementos_ocultos.forEach(element => {
    element.classList.remove('marac_oculto')
  });

}



function delay(time) {
  return new Promise(resolve => setTimeout(resolve, time));
}


const PlantillaOptionGenerica = "<option value='[Id]'>[Label]</option>"


function startCursorLoading() {
  document.body.style.cursor = 'wait';
}

function stopCursorLoading() {
  document.body.style.cursor = '';
}




