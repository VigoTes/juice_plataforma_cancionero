{{--
  Registro de visitas, clics y reproducciones → API de eventos de Edulys (el mismo de la landing de Canto).
  Solo se activa si EVENTOS_LANDING_URL está definido en el .env.
  - Cada evento se guarda primero en una cola en localStorage y solo se borra cuando el servidor
    responde OK; si falla, se reintenta (espera creciente, al volver la conexión y en la próxima visita).
  - Al ocultar/cerrar la página se envía lo pendiente con sendBeacon.
  - Cada evento lleva un "id" único: el servidor debe ignorar ids repetidos.
  - Se envía como text/plain (JSON dentro) para que sea una petición "simple" sin preflight CORS.
  - Con Turbo las páginas cambian sin recargar: este script corre una sola vez y cada cambio de
    página (turbo:load) cuenta como una visita nueva, con su propio vista_id.
--}}
@php
  $url_eventos = config('services.eventos_landing.url');
@endphp
@if ($url_eventos)
  <script>
    (function() {
      'use strict';
      // Turbo vuelve a ejecutar los scripts del <body> en cada página: solo la primera vez sirve
      if (window.registroCancioneroIniciado) return;
      window.registroCancioneroIniciado = true;

      var URL_API = @json($url_eventos);
      var LANDING = @json(config('services.eventos_landing.landing'));
      var CLAVE_COLA = 'cancionero_cola_v1';
      var MAX_COLA = 300;
      var CADUCIDAD_MS = 7 * 24 * 60 * 60 * 1000;
      var TAM_LOTE = 20;
      var ESPERAS = [2000, 5000, 15000, 30000, 60000];

      function almacen(nombre) {
        try {
          var s = window[nombre];
          s.setItem('__cancionero__', '1');
          s.removeItem('__cancionero__');
          return s;
        } catch (e) {
          return null;
        }
      }

      var local = almacen('localStorage');
      var sesion = almacen('sessionStorage');

      function uuid() {
        if (window.crypto && typeof crypto.randomUUID === 'function') return crypto.randomUUID();
        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
          var r = Math.random() * 16 | 0;
          return (c === 'x' ? r : (r & 0x3 | 0x8)).toString(16);
        });
      }

      function idPersistente(s, clave) {
        var valor = s ? s.getItem(clave) : null;
        var nuevo = !valor;
        if (nuevo) {
          valor = uuid();
          if (s) s.setItem(clave, valor);
        }
        return { id: valor, nuevo: nuevo };
      }

      var visitante = idPersistente(local, 'cancionero_visitante');
      var sesionId = idPersistente(sesion, 'cancionero_sesion').id;
      var vistaId = uuid();

      function parametrosUrl() {
        var r = {};
        try {
          new URLSearchParams(location.search).forEach(function(v, k) { r[k] = v; });
        } catch (e) {}
        return r;
      }

      var zonaHoraria = '';
      try {
        zonaHoraria = Intl.DateTimeFormat().resolvedOptions().timeZone || '';
      } catch (e) {}

      var contexto = {
        url: location.href,
        ruta: location.pathname,
        referrer: document.referrer || '',
        parametros: parametrosUrl(),
        idioma: navigator.language || '',
        zona_horaria: zonaHoraria,
        pantalla: (screen.width || 0) + 'x' + (screen.height || 0),
        ventana: (window.innerWidth || 0) + 'x' + (window.innerHeight || 0),
        tactil: ('ontouchstart' in window) || navigator.maxTouchPoints > 0,
        automatizado: navigator.webdriver === true
      };

      // ---------- Cola persistente ----------
      var cola = [];
      (function cargarCola() {
        if (!local) return;
        try {
          var guardada = JSON.parse(local.getItem(CLAVE_COLA) || '[]');
          var limite = Date.now() - CADUCIDAD_MS;
          cola = guardada.filter(function(e) { return e && e.id && e.ts >= limite; });
        } catch (e) {
          cola = [];
        }
      })();

      function persistir() {
        if (cola.length > MAX_COLA) cola = cola.slice(cola.length - MAX_COLA);
        if (!local) return;
        try {
          local.setItem(CLAVE_COLA, JSON.stringify(cola));
        } catch (e) {}
      }

      function quitar(lote) {
        var ids = {};
        lote.forEach(function(e) { ids[e.id] = true; });
        cola = cola.filter(function(e) { return !ids[e.id]; });
        persistir();
      }

      function cuerpo(lote) {
        return JSON.stringify({ eventos: lote });
      }

      // ---------- Envío ----------
      var enVuelo = false;
      var intento = 0;
      var temporizador = null;

      function programarReintento() {
        if (temporizador) return;
        var espera = ESPERAS[Math.min(intento, ESPERAS.length - 1)];
        intento++;
        temporizador = setTimeout(function() {
          temporizador = null;
          vaciar();
        }, espera);
      }

      function vaciar() {
        if (enVuelo || !cola.length) return;
        if (!window.fetch) {
          enviarBeacon();
          return;
        }

        var lote = cola.slice(0, TAM_LOTE);
        enVuelo = true;

        fetch(URL_API, {
            method: 'POST',
            mode: 'cors',
            credentials: 'omit',
            cache: 'no-store',
            keepalive: true,
            headers: { 'Content-Type': 'text/plain;charset=UTF-8' },
            body: cuerpo(lote)
          })
          .then(function(r) {
            // 2xx: recibido. 4xx (salvo 408/429): datos inválidos, reintentar no sirve.
            var descartar = r.status >= 400 && r.status < 500 && r.status !== 408 && r.status !== 429;
            if (r.ok || descartar) {
              quitar(lote);
              intento = 0;
            } else {
              throw new Error('HTTP ' + r.status);
            }
          })
          .catch(function() {
            programarReintento();
          })
          .then(function() {
            enVuelo = false;
            if (cola.length && intento === 0) vaciar();
          });
      }

      function enviarBeacon() {
        if (!cola.length || !navigator.sendBeacon) return;
        for (var i = 0; i < cola.length; i += TAM_LOTE) {
          try {
            var blob = new Blob([cuerpo(cola.slice(i, i + TAM_LOTE))], { type: 'text/plain;charset=UTF-8' });
            if (!navigator.sendBeacon(URL_API, blob)) break;
          } catch (e) {
            break;
          }
        }
      }

      function registrar(evento, detalle) {
        cola.push({
          id: uuid(),
          landing: LANDING,
          evento: evento,
          detalle: detalle || {},
          ts: Date.now(),
          ocurrido_en: new Date().toISOString(),
          vista_id: vistaId,
          sesion_id: sesionId,
          visitante_id: visitante.id,
          visitante_nuevo: visitante.nuevo,
          contexto: contexto
        });
        persistir();
        vaciar();
      }

      // ---------- Eventos ----------

      // 1. Visita
      registrar('visita');

      // 2. Clics en elementos marcados con data-registro
      function alClic(ev) {
        if (ev.type === 'auxclick' && ev.button !== 1) return;
        var el = ev.target.closest ? ev.target.closest('[data-registro]') : null;
        if (!el) return;
        registrar('clic', {
          destino: el.getAttribute('data-registro'),
          href: el.getAttribute('href') || ''
        });
      }
      document.addEventListener('click', alClic, true);
      document.addEventListener('auxclick', alClic, true);

      // 3. Reproducciones (lo emite la ficha de la canción)
      document.addEventListener('cancionero:reproducir', function(ev) {
        registrar('reproducir', ev.detail || {});
      });

      // 4. Profundidad de scroll (25/50/75/100 %), cada umbral una sola vez
      var umbrales = [25, 50, 75, 100];
      var scrollMax = 0;
      var pendienteScroll = false;

      function medirScroll() {
        pendienteScroll = false;
        var doc = document.documentElement;
        var recorrible = doc.scrollHeight - window.innerHeight;
        var pct = recorrible <= 0 ? 100 : Math.round((window.scrollY / recorrible) * 100);
        if (pct <= scrollMax) return;
        scrollMax = Math.min(pct, 100);
        while (umbrales.length && scrollMax >= umbrales[0]) {
          registrar('scroll', { profundidad: umbrales.shift() });
        }
      }

      window.addEventListener('scroll', function() {
        if (pendienteScroll) return;
        pendienteScroll = true;
        requestAnimationFrame(medirScroll);
      }, { passive: true });

      // 5. Tiempo real en la página (solo mientras está visible); el servidor se queda con el MAYOR por vista_id
      var visibleMs = 0;
      var visibleDesde = document.visibilityState === 'visible' ? Date.now() : null;

      function alOcultar() {
        if (visibleDesde !== null) {
          visibleMs += Date.now() - visibleDesde;
          visibleDesde = null;
          registrar('permanencia', {
            segundos_visibles: Math.round(visibleMs / 1000),
            scroll_max: scrollMax
          });
        }
        enviarBeacon();
      }

      document.addEventListener('visibilitychange', function() {
        if (document.visibilityState === 'hidden') {
          alOcultar();
        } else {
          visibleDesde = Date.now();
          vaciar();
        }
      });
      window.addEventListener('pagehide', alOcultar);

      window.addEventListener('online', function() {
        if (temporizador) {
          clearTimeout(temporizador);
          temporizador = null;
        }
        intento = 0;
        vaciar();
      });

      // 6. Cambio de página con Turbo (sin recarga): se cierra la vista anterior y empieza otra.
      //    El primer turbo:load es la carga inicial, ya registrada arriba.
      var primeraCarga = true;
      var urlAnterior = location.href;
      document.addEventListener('turbo:load', function() {
        if (primeraCarga) {
          primeraCarga = false;
          return;
        }
        if (location.href === urlAnterior) return;

        // Permanencia de la vista que termina
        if (visibleDesde !== null) {
          visibleMs += Date.now() - visibleDesde;
          registrar('permanencia', {
            segundos_visibles: Math.round(visibleMs / 1000),
            scroll_max: scrollMax
          });
        }

        // Vista nueva: contexto nuevo (objeto nuevo, para no tocar los eventos ya en la cola)
        vistaId = uuid();
        contexto = Object.assign({}, contexto, {
          url: location.href,
          ruta: location.pathname,
          referrer: urlAnterior,
          parametros: parametrosUrl(),
          ventana: (window.innerWidth || 0) + 'x' + (window.innerHeight || 0)
        });
        urlAnterior = location.href;
        umbrales = [25, 50, 75, 100];
        scrollMax = 0;
        visibleMs = 0;
        visibleDesde = document.visibilityState === 'visible' ? Date.now() : null;

        registrar('visita', { navegacion: 'turbo' });
      });
    })();
  </script>
@endif
