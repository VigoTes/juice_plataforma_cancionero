{{-- ESTE ARCHIVO DEBE SER LLAMADO SOLO UNA VEZ,
AQUI ESTÁ EL CÓDIGO QUE CARGA LA LIBRERIA

para inicializarla con datos previos, se debe llamar a multiinput_inicializar así

  $(document).ready(function() {

    const array_textos = //ver forma de como conseguir esto, lo mas sencillo es desde php con @json
    multiinput_inicializar('actividades_array', array_textos);
  });
  Tener en cuenta que el 2do parámetro es un string
--}}
<template id="multiinput_template_element">
  <div class="position-relative mb-1 multiinput_elemento_[UUID]">
    <i class="multiinput_equis fas fa-times  " onclick="multiinput_eliminar_elemento('[Name]','[UUID]')"></i>
    <input class="form-control" id="[UUID]" type="text" oninput="multiinput_handle_input_event('[Name]',this)" value="[TEXTO]">
  </div>
</template>

<style>
  .multiinput_equis {
    cursor: pointer;
    position: absolute;
    top: 5px;
    border-radius: 20px;
    right: 7px;
    color: var(--danger);

  }

  .multiinput_equis:hover {
    background-color: rgb(255, 201, 201);
  }

  .multiinput_mensaje_vacio {
    text-align: center;
    outline: 1px solid #d7d7d7;
    padding: 9px;
    border-radius: 5px;
    color: #a08a8a;
    background-color: #fff0f0;
  }
</style>
<script>
  /* FUNCIONES LLAMADAS DESDE HTML */

  function multiinput_agregar_elemento(name, texto) {

    const padre = multiinput_get_padre(name);

    const container_inputs = padre.querySelector('.multiinput_contenedor_inputs');

    const html_template = document.getElementById("multiinput_template_element").innerHTML;

    let uiid = generarUUID();
    const hidr_obj = {
      UUID: uiid,
      TEXTO: "",
      Name: name
    };
    let new_html = hidrateHtmlString(html_template, hidr_obj);
    container_inputs.insertAdjacentHTML('beforeend', new_html);

    //actualizaremos el input con ese uuid con el TEXTO de forma manual, debido a que si lo metemos como html tenemos limitaciones con los caracteres
    setVal(uiid, texto);

    let objeto = multiinput_get_objeto(name);

    objeto[uiid] = texto;
    multiinput_set_objeto(name, objeto);


  }

  function multiinput_eliminar_elemento(name, uuid) {
    let objeto = multiinput_get_objeto(name);
    delete objeto[uuid];
    multiinput_set_objeto(name, objeto);

    const padre = multiinput_get_padre(name);
    const elemento_eliminar = padre.querySelector('.multiinput_elemento_' + uuid);
    elemento_eliminar.remove();
  }


  /*
    Esta función se llama desde el oninput de los input
    Se encarga de actualiza el contenido del input que se manda a backend con el valor que se está incrustando en este momento
      en el input
  */
  function multiinput_handle_input_event(name, element) {
    const value = element.value;
    const uuid = element.id;

    let objeto = multiinput_get_objeto(name);
    objeto[uuid] = value;
    multiinput_set_objeto(name, objeto);
  }


  /* FUNCIONES LLAMABLES DESDE JAVASCRIPT DESDE AFUERA */
  /* FUNCIONES LLAMABLES DESDE JAVASCRIPT DESDE AFUERA */
  /* FUNCIONES LLAMABLES DESDE JAVASCRIPT DESDE AFUERA */
  /* FUNCIONES LLAMABLES DESDE JAVASCRIPT DESDE AFUERA */
  /* FUNCIONES LLAMABLES DESDE JAVASCRIPT DESDE AFUERA */
  /* FUNCIONES LLAMABLES DESDE JAVASCRIPT DESDE AFUERA */
  /* FUNCIONES LLAMABLES DESDE JAVASCRIPT DESDE AFUERA */


  /*
  textos_llegados array
  */
  function multiinput_inicializar(name, textos_llegados) {
    textos_llegados.forEach(texto => {
      multiinput_agregar_elemento(name, texto);
    });
  }

  function multiinput_get_cantidad_elementos(name) {
    let obj = multiinput_get_objeto(name);
    return Object.keys(obj).length;
  }

  function multiinput_get_textos_array(name) {
    let obj = multiinput_get_objeto(name);
    return Object.values(obj);
  }

  function multiinput_validar_tamaño_maximo_y_nulidad(name, tamaño_maximo, error_acum) {
    let obj = multiinput_get_objeto(name);
    const ids = Object.keys(obj);
    for (let index = 0; index < ids.length; index++) {
      const id = ids[index];
      const texto = obj[id];
      limpiarEstilos([id]);

      const label = multiinput_get_label(name);
      if (texto == "") {
        error_acum = "Hay textos vacíos en el campo " + label;
        ponerEnRojo(id);
      }

      if (texto.length > tamaño_maximo) {
        error_acum = "Los textos de " + label + " debe tener menos de " + tamaño_maximo + " caracteres. Actualmente tiene " + texto.length;
        ponerEnRojo(id);
      }

    }

    return error_acum;
  }


  /* FUNCIONES INTERNAS DE LOGICA */
  /* FUNCIONES INTERNAS DE LOGICA */
  /* FUNCIONES INTERNAS DE LOGICA */
  /* FUNCIONES INTERNAS DE LOGICA */
  /* FUNCIONES INTERNAS DE LOGICA */
  /* FUNCIONES INTERNAS DE LOGICA */
  /* FUNCIONES INTERNAS DE LOGICA */
  /* FUNCIONES INTERNAS DE LOGICA */
  /* FUNCIONES INTERNAS DE LOGICA */
  /* FUNCIONES INTERNAS DE LOGICA */
  /* FUNCIONES INTERNAS DE LOGICA */
  /* FUNCIONES INTERNAS DE LOGICA */
  /* FUNCIONES INTERNAS DE LOGICA */
  /* FUNCIONES INTERNAS DE LOGICA */

  function multiinput_get_padre(name) {
    return document.getElementById('multiinput_padre_' + name);
  }

  /* input que se mandará a backend */
  function multiinput_get_input_backend(name) {
    return document.getElementById(name);
  }



  function multiinput_get_label(name) {
    const padre = multiinput_get_padre(name);
    let html = padre.querySelector('.label_multiinput').innerHTML;

    return html.trim();
  }

  function multiinput_get_input_database(name) {
    const padre = multiinput_get_padre(name);
    const input = padre.querySelector('.local_database');
    if (input) {
      return input;
    }
    throw new Error("No se pudo obtener");
  }



  function multiinput_get_objeto(name) {
    const data_input = multiinput_get_input_database(name)
    return JSON.parse(data_input.value);
  }


  function multiinput_set_objeto(name, nuevo_objeto) {
    const input_bd = multiinput_get_input_database(name)
    input_bd.value = JSON.stringify(nuevo_objeto);

    const input_backend = multiinput_get_input_backend(name);
    input_backend.value = JSON.stringify(multiinput_get_textos_array(name));

    //verificamos si está vacio
    const cantidad_elementos = multiinput_get_cantidad_elementos(name);
    const padre = multiinput_get_padre(name);
    const mensaje_vacio = padre.querySelector('.multiinput_mensaje_vacio');

    if (cantidad_elementos == 0) {
      mensaje_vacio.classList.remove('hidden');
    } else {
      mensaje_vacio.classList.add('hidden');
    }
  }
</script>
