{{-- Antes de llamar a Esta libreria de clases, se debe definir como variables globales de css  

  --escala_calendario esta debe tener "px" contenido
  --cantidad_horas_calendario

  --tamaño_celda_hora
  --tamaño_celda_fecha

--}}

<style>
  /* esta clase se pone a la tabla */
  .tabla_calendario {
    border: 1px solid #dee2e6;
    width: calc(var(--cantidad_fechas) * var(--tamaño_celda_fecha) + var(--tamaño_celda_hora));
    border-collapse: collapse;
  }

  .tabla_calendario td {
    border: 1px solid #dee2e6;
    border-collapse: collapse;
  }

  .tabla_calendario th {
    border: 1px solid #dee2e6;
    border-collapse: collapse;
  }



  /* Esta es un td, cada día es una columna. el td Tiene la altura correspondiente a la cantidad de días
  que contiene
  
  */

  .celda_fecha {
    height: calc(var(--cantidad_horas_calendario) * var(--escala_calendario));
    position: relative;
  }

  .celda_fecha:hover {
    background-color: #f1f1f1;

  }

  .celda_nombre_fecha {
    text-align: center;
    font-size: 11pt;
    line-height: 12pt;
    padding: 3px;
  }

  /* Clase principal, dibuja un rectangulo (periodo de tiempo) en el dia */
  .periodo_horario_container {
    position: absolute;
    width: 100%;
    left: 0px;
    outline: 1px solid #bdbdbd;
    padding: 6px 10px;
    word-break: break-all;
    font-size: 8pt;
    display: flex;
    align-items: center;
    justify-content: center;

    z-index: 10;
  }


  .columna_hora_width {
    width: var(--tamaño_celda_hora);
  }

  .columna_fecha_width {
    width: var(--tamaño_celda_fecha);
  }


  /* Linea de la hora, esta linea debe atravesar a todas las celdas
por lo cual su width debe ser alto y depender de la cantidad de fechas a mostrar

*/
  .linea_hora {


    display: flex;
    font-size: 10pt;

    padding-right: 4px;
    position: absolute;
    width: calc(var(--tamaño_celda_hora) + (var(--tamaño_celda_fecha)) * var(--cantidad_fechas));
    z-index: 10;

    outline: 1px solid #cdcdcd;
  }


  /* 23 pixeles de margen izquierdo para que corra el num */
  .numero_hora_container {
    margin-left: calc(var(--tamaño_celda_hora) - 23px);
    position: absolute;
  }

  .numero_hora_box {
    width: 20px;
    text-align: right;
    margin-top: -2px;
    font-size: 9pt;

    z-index: 1000;
    color: #8b8b8b;
  }

  .hora_sticky {
    position: sticky;
    left: 0px;
    z-index: 1;
  }

  .div_celda_hora {
    background-color: #3c8dbc;
    height: 38px;
    display: flex;

    align-items: center;
    justify-content: center;
    margin: 0px -1px;
  }
</style>
