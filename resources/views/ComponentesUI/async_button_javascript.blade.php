<script>
  /* EN ESTE COMPONENTE EL PADRE ES EL BUTTON */

  function async_button_get_padre(name) {
    return document.querySelector('.async_button_' + name);
  }

  function async_button_get_icono(name) {
    const padre = async_button_get_padre(name);
    return padre.querySelector('.icono_hijo');
  }

  function async_button_get_spinner(name) {
    const padre = async_button_get_padre(name);
    return padre.querySelector('.spinner_hijo');
  }


  /*
  Gracias al disabled, esta funcion solo se puede ejecutar cuando no está cargando
  */
  async function async_button_handle_click(name) {
    console.log("ejecutando con", name)
    const button = async_button_get_padre(name);
    const icono = async_button_get_icono(name);
    const spinner = async_button_get_spinner(name);
    const async_function_name = button.getAttribute('data-function');

    // lo pasamos a cargando
    icono.classList.add('hidden')
    spinner.classList.remove('hidden');
    button.disabled = true;
    //llamamos a la funcion asincrona
    await window[async_function_name](name);
    //ahora finalizamos el cargado

    async_button_finish_loading(name);

  }

  function async_button_finish_loading(name) {
    const button = async_button_get_padre(name);
    const icono = async_button_get_icono(name);
    const spinner = async_button_get_spinner(name);

    icono.classList.remove('hidden')
    spinner.classList.add('hidden');
    button.disabled = false;
  }
</script>
