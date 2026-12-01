@php
  $x = $minutos_reseteo;
@endphp

<div class="d-flex">
  <div class="container_reloj">
    <div class="hora_actual">
      HORA ACTUAL:
    </div>
    <input type="text" class="reloj" name="reloj" id="reloj" readonly>
  </div>

  <div class="container_reloj">
    <span id="msj_falta"></span>
    <div style="margin-top: -13px;">
      para el siguiente cron
    </div>

  </div>

</div>


<script>
  const MinutosReseteoReloj = {{ $minutos_reseteo }};

  function inicializarReloj() {
    mueveReloj();
  }

  function mueveReloj() {
    let momentoActual = new Date()
    let hora = momentoActual.getHours()
    let minuto = momentoActual.getMinutes()
    let segundo = momentoActual.getSeconds()

    let str_segundo = new String(segundo)
    if (str_segundo.length == 1)
      str_segundo = "0" + segundo

    let str_minuto = new String(minuto)
    if (str_minuto.length == 1)
      str_minuto = "0" + minuto

    let str_hora = new String(hora)
    if (str_hora.length == 1)
      str_hora = "0" + hora

    let horaImprimible = str_hora + " : " + str_minuto + " : " + str_segundo

    document.getElementById("reloj").value = horaImprimible;


    let s_reseteo = MinutosReseteoReloj * 60; //cada esta cantidad el contador se resetea
    let s_actuales = (minuto * 60 + segundo); // segundos actuales del día

    //segundos del dia desde la ultima corrida
    let s_tiempo_ultima_corrida = parseInt(minuto / MinutosReseteoReloj) * MinutosReseteoReloj * 60;

    // hace estos segundos se corrio el ultimo
    // s_desde_ultima_corrida  pasa de 59 a 101040 
    let s_desde_ultima_corrida = s_actuales - s_tiempo_ultima_corrida;
    let s_faltantes = s_reseteo - s_desde_ultima_corrida;


    document.getElementById("msj_falta").innerHTML = s_faltantes + "s";

    setTimeout("mueveReloj()", 1000)
  }
</script>
<style>
  .reloj {
    background-color: white;
    color: black;
    font-family: Verdana, Arial, Helvetica;
    font-size: 15pt;
    text-align: center;
    font-weight: bold;
    border-radius: 5px;
    border-width: 1px;
  }

  #msj_falta {
    margin: 0px;
    font-weight: bold;
    font-size: 20pt;


    color: #393939;
  }

  .container_reloj {
    padding: 10px 20px;
    text-align: center;
    border-radius: 8px;
    background-color: #ffffff;
    outline: 1px solid #e1e1e1;
    margin: 10px;
  }
</style>
