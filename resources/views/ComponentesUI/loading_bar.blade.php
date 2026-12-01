@if ($seccion == 'html')
  <div class="barra_loader {{ $name }}" data-duracion-aproximada="{{ $time_ms }}" data-name="{{ $name }}"
    data-forzar-acabado="false">
    <div class="barra">0%</div>
  </div>
@endif


@if ($seccion == 'js')
  <script>
    function iniciar_animacion(name) {
      const inicio = Date.now();
      const padre = document.querySelector('.barra_loader.' + name);
      const barra = padre.querySelector('.barra');
      const duracion_aproximada = parseInt(padre.getAttribute('data-duracion-aproximada'), 10); // ms

      console.log("duracion_aproximada", duracion_aproximada);


      let progreso = 0; //valor de 0 a 100 del progreso de la barra, empieza en uno
      const interval = 20; // cada 20ms actualizamos

      //si cada iteracion toma 20ms, y todo debe demorar 1000ms, entonces habrán 50 iteraciones idealmente
      const cantidad_iteraciones_ideales = duracion_aproximada / (2 *
        interval); //el 2 lo puse porque probando, los tiempos dan exactos con este numero
      //si se debe recorrer un 100% en 50 iteraciones, cada iteracion debe avanzar 2%
      const rapidez = 100 / cantidad_iteraciones_ideales;

      const timer = setInterval(() => {

        // lo vamos haciendo mas lento conforme llega a su fin, si progreso es 90 (%), delta_incremento sera 90 (%)

        //la multa es el factor que va a multiplicar el incremento por cada iteración, va creciendo cada vez mas (inicia en 0 y acaba en 0.999)
        const multa_porcentual = Math.pow(progreso / 100, 3);

        let incremento_porcentual = rapidez * (1 - multa_porcentual);

        progreso += incremento_porcentual;

        barra.style.width = progreso + '%';
        barra.textContent = Math.floor(progreso) + '%';

        // si existe el atributo "acabado", finalizamos inmediatamente
        if (padre.getAttribute('data-forzar-acabado') == 'true') {
          progreso = 100;
          barra.style.width = progreso + '%';
          barra.textContent = '100%';
          clearInterval(timer);
          return;
        }



      }, interval);
    }

    function detener_animacion(name) {
      const padre = document.querySelector('.barra_loader.' + name);
      padre.setAttribute('data-forzar-acabado', 'true');
      setTimeout(() => {
        padre.setAttribute('data-forzar-acabado', 'false');
      }, 200);
    }
  </script>
@endif
@if ($seccion == 'css')
  <style>
    .barra_loader {
      width: 100%;
      max-width: 500px;
      height: 30px;
      border: 2px solid #333;
      border-radius: 5px;
      overflow: hidden;
      background-color: #eee;

    }

    .barra {
      height: 100%;
      width: 0%;
      background: linear-gradient(90deg, #4caf50, #81c784);
      transition: width 0.1s linear;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-weight: bold;
    }
  </style>
@endif
