{{-- ESTE ARCHIVO DEBE SER LLAMADO SOLO UNA VEZ, 
AQUI ESTÁ EL CÓDIGO QUE CARGA LA LIBRERIA

para inicializarla con datos previos, se debe llamar a multitext_inicializar así

  $(document).ready(function() {

    const array_textos = //ver forma de como conseguir esto, lo mas sencillo es desde php con @json 
    multitext_inicializar('actividades_array', array_textos);
  });
  Tener en cuenta que el 2do parámetro es un string
--}}
<template id="multitext_template_element">
  <div class="position-relative mb-1 multitext_elemento_[UUID]">
    <i class="multitext_equis fas fa-times  " onclick="multitext_eliminar_elemento('[Name]','[UUID]')"></i>
    <textarea class="form-control" rows="2" id="[UUID]" oninput="multitext_oninput_textarea('[Name]',this)">[TEXTO]</textarea>
  </div>
</template>

<style>
  .multitext_equis {
    cursor: pointer;
    position: absolute;
    top: 5px;
    border-radius: 20px;
    right: 7px;
    color: var(--danger);

  }

  .multitext_equis:hover {
    background-color: rgb(255, 201, 201);
  }

  .multitext_mensaje_vacio {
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

  function multitext_agregar_elemento(name, texto) {
    const padre = multitext_get_padre(name);

    const container_textareas = padre.querySelector('.contenedor_textareas');

    const html_template = document.getElementById("multitext_template_element").innerHTML;

    let uiid = generarUUID();
    const hidr_obj = {
      UUID: uiid,
      TEXTO: texto,
      Name: name
    };
    let new_html = hidrateHtmlString(html_template, hidr_obj);
    container_textareas.insertAdjacentHTML('beforeend', new_html);

    let objeto = multitext_get_objeto(name);
    objeto[uiid] = texto;
    multitext_set_objeto(name, objeto);


  }

  function multitext_eliminar_elemento(name, uuid) {
    let objeto = multitext_get_objeto(name);
    delete objeto[uuid];
    multitext_set_objeto(name, objeto);

    const padre = multitext_get_padre(name);
    const elemento_eliminar = padre.querySelector('.multitext_elemento_' + uuid);
    elemento_eliminar.remove();
  }


  /* 
    Esta función se llama desde el oninput de los textarea 
    Se encarga de actualiza el contenido del input que se manda a backend con el valor que se está incrustando en este momento 
      en el textarea
  */
  function multitext_oninput_textarea(name, element) {
    const value = element.value;
    const uuid = element.id;

    let objeto = multitext_get_objeto(name);
    objeto[uuid] = value;
    multitext_set_objeto(name, objeto);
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
  function multitext_inicializar(name, textos_llegados) {


    textos_llegados.forEach(texto => {
      multitext_agregar_elemento(name, texto);
    });
  }

  function multitext_get_cantidad_elementos(name) {
    let obj = multitext_get_objeto(name);
    return Object.keys(obj).length;
  }

  function multitext_get_textos_array(name) {
    let obj = multitext_get_objeto(name);
    return Object.values(obj);
  }

  function multitext_validar_tamaño_maximo_y_nulidad(name, tamaño_maximo, error_acum) {
    let obj = multitext_get_objeto(name);
    const ids = Object.keys(obj);
    for (let index = 0; index < ids.length; index++) {
      const id = ids[index];
      const texto = obj[id];
      limpiarEstilos([id]);

      const label = multitext_get_label(name);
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

  function multitext_get_padre(name) {
    return document.getElementById('multitext_padre_' + name);
  }

  function multitext_get_data_input(name) {
    return document.getElementById(name);
  }



  function multitext_get_label(name) {
    const padre = multitext_get_padre(name);
    let html = padre.querySelector('.label_multitext').innerHTML;

    return html.trim();
  }




  function multitext_get_objeto(name) {
    const data_input = multitext_get_data_input(name)
    return JSON.parse(data_input.value);
  }

  function multitext_set_objeto(name, nuevo_objeto) {
    const data_input = multitext_get_data_input(name)
    data_input.value = JSON.stringify(nuevo_objeto);

    //verificamos si está vacio 
    const cantidad_elementos = multitext_get_cantidad_elementos(name);
    const padre = multitext_get_padre(name);
    const mensaje_vacio = padre.querySelector('.multitext_mensaje_vacio');

    if (cantidad_elementos == 0) {
      mensaje_vacio.classList.remove('hidden');
    } else {
      mensaje_vacio.classList.add('hidden');
    }
  }
</script>
