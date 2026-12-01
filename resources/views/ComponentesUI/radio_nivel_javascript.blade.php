<script>
  /* FUNCIONES LLAMADAS DESDE HTML */

  function radio_nivel_click(name, value) {
    const input = radio_nivel_get_data_input(name);
    input.value = value;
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

  function radio_nivel_get_padre(name) {
    return document.querySelector('.radio_nivel_padre_' + name)
  }

  function radio_nivel_get_value(name) {
    const input = radio_nivel_get_data_input(name);
    return input.value;
  }

  function radio_nivel_get_data_input(name) {
    return document.getElementById(name);
  }


  function radio_nivel_limpiar_error(name) {
    const padre = radio_nivel_get_padre(name);
    padre.classList.remove("error");
  }

  function radio_nivel_pintar_error(name) {
    const padre = radio_nivel_get_padre(name);
    padre.classList.add("error");
  }



  /* En este caso la unica validacion que permite el componente es si se seleccionó o no */
  function radio_nivel_validar_seleccion(name, error_acum, nombre_referencial) {
    const value = radio_nivel_get_value(name);
    radio_nivel_limpiar_error(name);

    console.log("value", value)
    if (value == "") {
      radio_nivel_pintar_error(name)
      return "Error en " + nombre_referencial + ": Por favor seleccione una opción";
    }

    return error_acum;
  }
</script>
<style>
  .respuesta_container {

    display: flex;
    flex-direction: row;
    justify-content: space-between;
    text-align: center;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    border-radius: 0.25rem;
    border: 1px solid #ced4da;
  }

  /* desktop */
  @media (min-width: 500px) {
    .label_satis {
      font-size: 12pt;
    }

    .respuesta_container {
      padding: 20px 10px;
    }

    .respuesta_container .radio {
      height: 20px;
      width: 20px;
    }
  }

  /* mobile */
  @media (max-width: 500px) {
    .label_satis {
      font-size: 10pt;
    }

    .respuesta_container {
      padding: 5px;
    }

    .respuesta_container .radio {
      height: 15px;
      width: 15px;
    }
  }


  .respuesta_container .radio {
    cursor: pointer;

  }

  .radios_container {
    display: flex;
    width: 100%;
    justify-content: space-evenly;
  }

  .respuesta_container.error {
    box-shadow: 0 0 5px 3px rgba(220, 53, 69, 0.6);
  }
</style>
