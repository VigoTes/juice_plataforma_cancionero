<script>
  /* retorna el id del select base desde el que se renderiza el select2 */
  function select_multiple_get_select_id(name) {
    return "select_multiple_" + name
  }

  function select_multiple_get_padre(name) {
    return document.querySelector('.select_multiple_padre_' + name)
  }

  function select_multiple_get_input_bd(name) {
    const padre = select_multiple_get_padre(name);
    return padre.querySelector('.select_multiple_bd');
  }

  function select_multiple_get_external_change_function_name(name) {
    const padre = select_multiple_get_padre(name);
    return padre.getAttribute('data-external-change-function');
  }

  // Actualiza el input que tiene la bd del select multiple
  // llama a la funcion externa si es que se configuró
  function select_multiple_handle_change(name) {
    const input = select_multiple_get_input_bd(name);
    const select_id = select_multiple_get_select_id(name);
    const array = getSecureArraySelect2(select_id);
    input.value = JSON.stringify(array);

    const function_name = select_multiple_get_external_change_function_name(name);
    if (function_name) {
      window[function_name](array, name);
    }

  }


  /* FUNCION EXTERNA PARA CUANDO SE LLAMA DESDE INVOCABLE
  Lo que hace es inicializar el select2 en base al select normal
  */

  function select_multiple_inicializar_select2(name) {
    const id = select_multiple_get_select_id(name);
    $('#' + id).selectpicker('refresh');
  }
</script>
