/*
  Reproductor del cancionero: UN solo audio para toda la web pública.

  Con Turbo (public/js/turbo-*.min.js) las páginas cambian sin recargar, así que este archivo se
  ejecuta una sola vez y el audio sigue sonando al navegar. Tiene tres partes:
    1. window.Reproductor: el audio, la canción cargada, saltos, volumen y controles del celular.
    2. Mini-reproductor fijo abajo (#mini, permanente en el layout): visible mientras hay algo cargado.
    3. Tarjeta grande de la ficha de una canción: se conecta en cada página que la tenga
       (datos en <script type="application/json" id="datos-cancion">) y se desconecta al salir.
*/
(function() {
  'use strict';
  if (window.Reproductor) return;

  var ICONO_APP = '/img/app/icono-192.png';

  function formato(s) {
    if (!isFinite(s) || s < 0) return '--:--';
    s = Math.floor(s);
    var r = s % 60;
    return Math.floor(s / 60) + ':' + (r < 10 ? '0' : '') + r;
  }

  function leerJson(texto, porDefecto) {
    try {
      return JSON.parse(texto);
    } catch (e) {
      return porDefecto;
    }
  }

  /* =====================================================================
     1. Reproductor global
     ===================================================================== */

  var audio = new Audio();
  audio.preload = 'metadata';

  var pista = null; // { slug, titulo, url, portada, version: { id, nombre, src, onda, duracion, ... } }
  var estadoActual = 'pausado'; // pausado | sonando | cargando
  var suscriptores = [];

  // Si el servidor no acepta pedidos por rango (p. ej. "php artisan serve"), el navegador no puede
  // saltar dentro del MP3: se descarga completo una vez y se busca sobre esa copia en memoria.
  var enMemoria = {}; // url del MP3 -> url blob:
  var descargando = false;
  var destinoPendiente = null;
  var esperado = null;

  function emitir(tipo) {
    suscriptores.slice().forEach(function(fn) {
      try {
        fn(tipo);
      } catch (e) {
        if (window.console) console.error(e);
      }
    });
  }

  function suscribir(fn) {
    suscriptores.push(fn);
    return function() {
      var i = suscriptores.indexOf(fn);
      if (i !== -1) suscriptores.splice(i, 1);
    };
  }

  function duracion() {
    if (isFinite(audio.duration) && audio.duration > 0) return audio.duration;
    return pista && pista.version.duracion ? pista.version.duracion : 0;
  }

  function estado(e) {
    estadoActual = e;
    emitir('estado');
  }

  function reproducir() {
    if (!pista) return;
    var promesa = audio.play();
    if (promesa && promesa.catch) promesa.catch(function() {});
  }

  function alternar() {
    if (audio.paused) reproducir();
    else audio.pause();
  }

  function cuandoHayaMetadatos(fn) {
    if (audio.readyState >= 1) {
      fn();
      return;
    }
    audio.addEventListener('loadedmetadata', function alCargar() {
      audio.removeEventListener('loadedmetadata', alCargar);
      fn();
    });
  }

  function pasarAMemoria(t) {
    destinoPendiente = t;
    if (descargando || !pista) return;
    var original = pista.version.src;
    var sonaba = !audio.paused;
    descargando = true;
    estado('cargando');
    fetch(original).then(function(r) {
      if (!r.ok) throw new Error('HTTP ' + r.status);
      return r.blob();
    }).then(function(blob) {
      descargando = false;
      if (!pista || original !== pista.version.src) return; // cambiaron de canción mientras bajaba
      enMemoria[original] = URL.createObjectURL(blob);
      audio.src = enMemoria[original];
      cuandoHayaMetadatos(function() {
        esperado = null;
        audio.currentTime = destinoPendiente || 0;
        destinoPendiente = null;
        if (sonaba) reproducir();
        else estado('pausado');
      });
    }).catch(function() {
      descargando = false;
      estado(audio.paused ? 'pausado' : 'sonando');
    });
  }

  function irA(t) {
    if (!pista) return;
    if (descargando) {
      destinoPendiente = t;
      return;
    }
    cuandoHayaMetadatos(function() {
      var d = duracion();
      if (!d) return;
      t = Math.max(0, Math.min(t, d - 0.25));
      esperado = t;
      audio.currentTime = t;
      emitir('tiempo');
    });
  }

  // Comprueba que el salto funcionó; si el navegador volvió al inicio, pasa a la copia en memoria
  audio.addEventListener('seeked', function() {
    if (esperado === null) return;
    var t = esperado;
    esperado = null;
    if (Math.abs(audio.currentTime - t) > 1.5 && audio.src.indexOf('blob:') !== 0) pasarAMemoria(t);
  });

  /* Carga una canción (o versión). opciones: { reproducir: bool, desde: segundos } */
  function cargar(nueva, opciones) {
    opciones = opciones || {};
    var misma = pista && pista.version.src === nueva.version.src;
    if (!misma) {
      pista = nueva;
      esperado = null;
      destinoPendiente = null;
      audio.src = enMemoria[nueva.version.src] || nueva.version.src;
      actualizarSesionMedia();
      emitir('pista');
    }
    if (opciones.desde) irA(opciones.desde);
    if (opciones.reproducir) reproducir();
  }

  function cerrar() {
    audio.pause();
    pista = null;
    audio.removeAttribute('src');
    audio.load();
    estado('pausado');
    emitir('pista');
  }

  audio.addEventListener('play', function() {
    estado('sonando');
    pedirLista();
    // Aviso para el registro de eventos (partials/registro_eventos)
    if (pista) {
      document.dispatchEvent(new CustomEvent('cancionero:reproducir', {
        detail: { cancion: pista.slug, version: pista.version.nombre }
      }));
    }
  });
  audio.addEventListener('playing', function() {
    estado('sonando');
    requestAnimationFrame(seguir);
  });
  audio.addEventListener('pause', function() {
    if (!descargando) estado('pausado');
  });
  audio.addEventListener('waiting', function() {
    estado('cargando');
  });
  audio.addEventListener('ended', function() {
    if (!siguiente()) estado('pausado');
  });

  // ---- Lista de reproducción: el orden del home. Al terminar una canción suena la siguiente;
  //      después de la última vuelve a la primera. Se pide una vez, cuando empieza a sonar algo,
  //      para que el cambio sea inmediato (también con el celular bloqueado). ----
  var lista = null;
  var pidiendoLista = false;

  function pedirLista() {
    if (lista || pidiendoLista) return;
    pidiendoLista = true;
    fetch('/lista_reproduccion', { headers: { 'Accept': 'application/json' } }).then(function(r) {
      if (!r.ok) throw new Error('HTTP ' + r.status);
      return r.json();
    }).then(function(datos) {
      if (Array.isArray(datos) && datos.length) lista = datos;
    }).catch(function() {}).then(function() {
      pidiendoLista = false;
    });
  }

  function posicionEnLista() {
    if (!lista || !pista) return -1;
    for (var i = 0; i < lista.length; i++) {
      if (lista[i].slug === pista.slug) return i;
    }
    return -1;
  }

  // Salta en la lista (+1 siguiente, -1 anterior), dando la vuelta en los extremos
  function moverEnLista(paso) {
    if (!lista || !lista.length) return false;
    var i = posicionEnLista();
    var destino = i === -1 ? 0 : (i + paso + lista.length) % lista.length;
    cargar(lista[destino], { reproducir: true });
    return true;
  }

  function siguiente() {
    return moverEnLista(1);
  }

  function anterior() {
    // Como en cualquier reproductor: si ya avanzó unos segundos, "anterior" vuelve al inicio
    if (audio.currentTime > 3) {
      irA(0);
      return true;
    }
    return moverEnLista(-1);
  }
  audio.addEventListener('timeupdate', function() {
    if (!descargando) emitir('tiempo');
  });
  audio.addEventListener('progress', function() {
    emitir('cargado');
  });
  audio.addEventListener('loadedmetadata', function() {
    emitir('duracion');
  });
  audio.addEventListener('durationchange', function() {
    emitir('duracion');
  });

  // Mientras suena, el cabezal avanza suave (timeupdate solo llega ~4 veces por segundo)
  function seguir() {
    if (audio.paused) return;
    if (!descargando) emitir('tiempo');
    requestAnimationFrame(seguir);
  }

  function cargadoHasta() {
    var d = duracion();
    if (!d || !audio.buffered.length) return 0;
    return audio.buffered.end(audio.buffered.length - 1) / d;
  }

  // ---- Volumen: 0 a 100%, se recuerda entre visitas. En iPhone/iPad solo con los botones del equipo ----
  var CLAVE_VOLUMEN = 'cancionero_volumen';
  audio.volume = 0.5;
  var volumenEditable = audio.volume === 0.5;
  audio.volume = 1;
  var volumenAntes = 100;

  function volumen() {
    return Math.round(audio.volume * 100);
  }

  function ponerVolumen(valor) {
    valor = Math.max(0, Math.min(100, Math.round(valor)));
    audio.volume = valor / 100;
    try {
      localStorage.setItem(CLAVE_VOLUMEN, String(valor));
    } catch (e) {}
    emitir('volumen');
  }

  function alternarSilencio() {
    if (volumen() > 0) {
      volumenAntes = volumen();
      ponerVolumen(0);
    } else {
      ponerVolumen(volumenAntes || 100);
    }
  }

  if (volumenEditable) {
    try {
      var guardado = localStorage.getItem(CLAVE_VOLUMEN);
      if (guardado !== null) audio.volume = (parseInt(guardado, 10) || 0) / 100;
    } catch (e) {}
  }

  // ---- Controles en la pantalla de bloqueo / notificación del celular ----
  function actualizarSesionMedia() {
    if (!('mediaSession' in navigator) || !window.MediaMetadata || !pista) return;
    navigator.mediaSession.metadata = new MediaMetadata({
      title: pista.titulo,
      artist: pista.artista || '',
      album: pista.version.nombre,
      artwork: [{ src: pista.portada || ICONO_APP }]
    });
  }

  if ('mediaSession' in navigator) {
    var acciones = {
      play: reproducir,
      pause: function() { audio.pause(); },
      seekbackward: function() { irA(audio.currentTime - 10); },
      seekforward: function() { irA(audio.currentTime + 10); },
      seekto: function(e) { irA(e.seekTime); },
      nexttrack: function() { siguiente(); },
      previoustrack: function() { anterior(); }
    };
    Object.keys(acciones).forEach(function(accion) {
      try {
        navigator.mediaSession.setActionHandler(accion, acciones[accion]);
      } catch (e) {}
    });
  }

  window.Reproductor = {
    audio: audio,
    suscribir: suscribir,
    cargar: cargar,
    cerrar: cerrar,
    reproducir: reproducir,
    pausar: function() { audio.pause(); },
    alternar: alternar,
    siguiente: siguiente,
    anterior: anterior,
    irA: irA,
    saltar: function(segundos) { irA(audio.currentTime + segundos); },
    actual: function() { return pista; },
    estado: function() { return estadoActual; },
    tiempo: function() { return audio.currentTime || 0; },
    duracion: duracion,
    cargadoHasta: cargadoHasta,
    volumenEditable: volumenEditable,
    volumen: volumen,
    ponerVolumen: ponerVolumen,
    alternarSilencio: alternarSilencio,
    formato: formato
  };

  /* =====================================================================
     Utilidades de dibujo compartidas
     ===================================================================== */

  /* Forma de onda tipo DAW: barras simétricas; lo ya sonado en naranja */
  function dibujarOnda(lienzo, picos, avance, sobre) {
    var pincel = lienzo.getContext && lienzo.getContext('2d');
    if (!pincel || !picos.length) return;
    var w = lienzo.width;
    var h = lienzo.height;
    var escala = window.devicePixelRatio || 1;
    var ancho = 2.5 * escala;
    var hueco = 1.5 * escala;
    var cantidad = Math.max(1, Math.floor((w + hueco) / (ancho + hueco)));
    var centro = h / 2;
    pincel.clearRect(0, 0, w, h);

    for (var i = 0; i < cantidad; i++) {
      // Cada barra toma el pico más alto de su tramo de la onda guardada
      var desde = Math.floor(i / cantidad * picos.length);
      var hasta = Math.max(desde + 1, Math.floor((i + 1) / cantidad * picos.length));
      var valor = 0;
      for (var j = desde; j < hasta && j < picos.length; j++) valor = Math.max(valor, picos[j]);

      var x = i * (ancho + hueco);
      var fraccion = (x + ancho / 2) / w;
      var alto = Math.max(2 * escala, valor / 100 * h * 0.94);

      if (fraccion <= avance) pincel.fillStyle = '#f6a065';
      else if (sobre !== null && fraccion <= sobre) pincel.fillStyle = 'rgba(251, 238, 219, 0.6)';
      else pincel.fillStyle = 'rgba(251, 238, 219, 0.3)';
      pincel.fillRect(x, centro - alto / 2, ancho, alto);
    }
  }

  function ajustarLienzo(lienzo) {
    var caja = lienzo.getBoundingClientRect();
    var escala = window.devicePixelRatio || 1;
    lienzo.width = Math.max(1, Math.round(caja.width * escala));
    lienzo.height = Math.max(1, Math.round(caja.height * escala));
  }

  /* =====================================================================
     2. Mini-reproductor (fijo abajo, permanente entre páginas)
     ===================================================================== */

  var mini = null;
  var miniVisibleEnFicha = true; // en la ficha de la misma canción solo se ve si la tarjeta grande no está a la vista

  function prepararMini() {
    var nodo = document.getElementById('mini');
    if (!nodo || nodo === mini) return;
    mini = nodo;
    var el = {
      enlace: document.getElementById('mini-enlace'),
      portada: document.getElementById('mini-portada'),
      titulo: document.getElementById('mini-titulo'),
      version: document.getElementById('mini-version'),
      play: document.getElementById('mini-play'),
      cerrar: document.getElementById('mini-cerrar'),
      barra: document.getElementById('mini-barra')
    };
    var arrastrando = false;

    el.play.addEventListener('click', alternar);
    el.cerrar.addEventListener('click', cerrar);
    el.barra.addEventListener('input', function() {
      arrastrando = true;
      el.barra.style.setProperty('--progreso', (el.barra.value / 10) + '%');
    });
    el.barra.addEventListener('change', function() {
      arrastrando = false;
      irA(el.barra.value / 1000 * duracion());
    });

    function pintarTiempo() {
      if (arrastrando) return;
      var d = duracion();
      var avance = d ? audio.currentTime / d : 0;
      el.barra.value = Math.round(avance * 1000);
      el.barra.style.setProperty('--progreso', (avance * 100) + '%');
      el.barra.setAttribute('aria-valuetext', formato(audio.currentTime) + ' de ' + formato(d));
    }

    function pintarPista() {
      if (!pista) return;
      el.enlace.href = pista.url;
      el.portada.src = pista.portada || ICONO_APP;
      el.titulo.textContent = pista.titulo;
      el.version.textContent = pista.version.nombre;
      pintarTiempo();
    }

    function pintarEstado() {
      mini.setAttribute('data-estado', estadoActual);
      el.play.setAttribute('aria-label', estadoActual === 'sonando' ? 'Pausar' : 'Reproducir');
    }

    // ---- Volumen (oculto donde no se puede cambiar: iPhone/iPad) ----
    var cajaVolumen = document.getElementById('mini-volumen');
    var barraVolumen = document.getElementById('mini-volumen-barra');
    var btnSilencio = document.getElementById('mini-silencio');

    function pintarVolumen() {
      var valor = volumen();
      barraVolumen.value = valor;
      barraVolumen.style.setProperty('--volumen', valor + '%');
      barraVolumen.setAttribute('aria-valuetext', valor + '%');
      cajaVolumen.setAttribute('data-nivel', valor === 0 ? 'mudo' : (valor < 50 ? 'bajo' : 'alto'));
      btnSilencio.setAttribute('aria-pressed', valor === 0 ? 'true' : 'false');
      btnSilencio.setAttribute('aria-label', valor === 0 ? 'Quitar silencio' : 'Silenciar');
    }

    if (!volumenEditable) {
      cajaVolumen.hidden = true;
    } else {
      barraVolumen.addEventListener('input', function() {
        ponerVolumen(barraVolumen.value);
      });
      btnSilencio.addEventListener('click', alternarSilencio);
      pintarVolumen();
    }

    suscribir(function(tipo) {
      if (tipo === 'pista') {
        pintarPista();
        actualizarVisibilidadMini();
      } else if (tipo === 'estado') {
        pintarEstado();
      } else if (tipo === 'tiempo' || tipo === 'duracion') {
        pintarTiempo();
      } else if (tipo === 'volumen' && volumenEditable) {
        pintarVolumen();
      }
    });
    pintarPista();
    pintarEstado();
  }

  function actualizarVisibilidadMini() {
    if (!mini) return;
    var visible = !!pista && miniVisibleEnFicha;
    mini.hidden = !visible;
    document.documentElement.classList.toggle('con-mini', visible);
  }

  /* =====================================================================
     3. Tarjeta grande de la ficha
     ===================================================================== */

  function conectarFicha() {
    var nodoDatos = document.getElementById('datos-cancion');
    var tarjeta = document.getElementById('reproductor');
    if (!nodoDatos || !tarjeta) {
      miniVisibleEnFicha = true;
      actualizarVisibilidadMini();
      return null;
    }

    var datos = leerJson(nodoDatos.textContent, null);
    if (!datos || !datos.versiones || !datos.versiones.length) return null;

    var limpiezas = [];
    var fin = new AbortController();
    limpiezas.push(function() { fin.abort(); });

    function escuchar(nodo, evento, fn) {
      if (nodo) nodo.addEventListener(evento, fn, { signal: fin.signal });
    }

    var el = {
      mando: document.getElementById('mando'),
      ahora: document.getElementById('version-actual'),
      play: document.getElementById('mando-play'),
      atras: document.getElementById('mando-atras'),
      adelante: document.getElementById('mando-adelante'),
      barra: document.getElementById('mando-barra'),
      pista: document.getElementById('mando-pista'),
      lienzo: document.getElementById('mando-onda'),
      puntero: document.getElementById('mando-puntero'),
      txtActual: document.getElementById('mando-actual'),
      txtTotal: document.getElementById('mando-total'),
      descargar: document.getElementById('descargar'),
      descargarDetalle: document.getElementById('descargar-detalle'),
      volumen: document.getElementById('volumen'),
      volBarra: document.getElementById('volumen-barra'),
      volValor: document.getElementById('volumen-valor'),
      volSilencio: document.getElementById('volumen-silencio')
    };
    var botonesVersion = Array.prototype.slice.call(document.querySelectorAll('.version[data-version]'));

    function versionPorId(id) {
      for (var i = 0; i < datos.versiones.length; i++) {
        if (String(datos.versiones[i].id) === String(id)) return datos.versiones[i];
      }
      return datos.versiones[0];
    }

    function crearPista(version) {
      return {
        slug: datos.slug,
        titulo: datos.titulo,
        artista: datos.artista,
        url: datos.url,
        portada: datos.portada,
        version: version
      };
    }

    // ¿Lo que suena (o está cargado) es esta canción?
    function esEsta() {
      return !!pista && pista.slug === datos.slug;
    }

    function versionMostrada() {
      return esEsta() ? versionPorId(pista.version.id) : versionPorId(datos.principal);
    }

    function duracionMostrada() {
      return esEsta() ? duracion() : (versionMostrada().duracion || 0);
    }

    el.mando.hidden = false;

    // ---- Onda ----
    var picos = [];
    var sobre = null;
    var arrastrando = false;

    function ponerOnda(version) {
      picos = Array.isArray(version.onda) ? version.onda : [];
      el.mando.classList.toggle('mando--con-onda', picos.length > 0);
      if (picos.length) {
        ajustarLienzo(el.lienzo);
        pintarTiempo();
      }
    }

    function avanceMostrado() {
      var d = duracionMostrada();
      return esEsta() && d ? audio.currentTime / d : 0;
    }

    function pintarTiempo(t) {
      var d = duracionMostrada();
      if (t === undefined) t = esEsta() ? audio.currentTime : 0;
      var avance = d ? t / d : 0;
      dibujarOnda(el.lienzo, picos, avance, sobre);
      el.barra.style.setProperty('--progreso', (avance * 100) + '%');
      if (!arrastrando) el.barra.value = Math.round(avance * 1000);
      el.txtActual.textContent = formato(t);
      el.txtTotal.textContent = formato(d);
      el.barra.setAttribute('aria-valuetext', formato(t) + ' de ' + formato(d));
    }

    function pintarCargado() {
      el.barra.style.setProperty('--cargado', (esEsta() ? cargadoHasta() * 100 : 0) + '%');
    }

    function pintarEstado() {
      var e = esEsta() ? estadoActual : 'pausado';
      tarjeta.setAttribute('data-estado', e);
      el.play.setAttribute('aria-label', e === 'sonando' ? 'Pausar' : 'Reproducir');
    }

    function pintarVersion() {
      var v = versionMostrada();
      el.ahora.textContent = v.nombre;
      botonesVersion.forEach(function(b) {
        b.setAttribute('aria-pressed', String(b.getAttribute('data-version')) === String(v.id) ? 'true' : 'false');
      });
      // El botón "Descargar MP3" baja la versión mostrada
      if (el.descargar) {
        el.descargar.href = v.src;
        el.descargar.setAttribute('download', v.descarga);
        el.descargarDetalle.textContent = '· ' + v.nombre + (v.peso ? ' · ' + v.peso : '');
      }
      ponerOnda(v);
      pintarTiempo();
      pintarCargado();
      pintarEstado();
    }

    // Toca algo de esta canción: si no es lo que suena, la carga y la reproduce
    function tocar(version, desde) {
      cargar(crearPista(version), { reproducir: true, desde: desde || 0 });
    }

    function buscar(t) {
      if (esEsta()) irA(t);
      else tocar(versionMostrada(), t);
    }

    escuchar(el.play, 'click', function() {
      if (esEsta()) alternar();
      else tocar(versionMostrada());
    });
    escuchar(el.atras, 'click', function() {
      if (esEsta()) irA(audio.currentTime - 10);
    });
    escuchar(el.adelante, 'click', function() {
      if (esEsta()) irA(audio.currentTime + 10);
      else tocar(versionMostrada(), 10);
    });
    escuchar(el.barra, 'input', function() {
      arrastrando = true;
      pintarTiempo(el.barra.value / 1000 * duracionMostrada());
    });
    escuchar(el.barra, 'change', function() {
      arrastrando = false;
      buscar(el.barra.value / 1000 * duracionMostrada());
    });

    escuchar(el.pista, 'pointermove', function(ev) {
      if (!picos.length) return;
      var caja = el.pista.getBoundingClientRect();
      sobre = Math.max(0, Math.min(1, (ev.clientX - caja.left) / caja.width));
      el.puntero.style.left = (sobre * 100) + '%';
      el.puntero.textContent = formato(sobre * duracionMostrada());
      el.puntero.classList.add('es-visible');
      pintarTiempo();
    });
    escuchar(el.pista, 'pointerleave', function() {
      sobre = null;
      el.puntero.classList.remove('es-visible');
      pintarTiempo();
    });
    escuchar(window, 'resize', function() {
      if (picos.length) {
        ajustarLienzo(el.lienzo);
        pintarTiempo();
      }
    });

    botonesVersion.forEach(function(boton) {
      escuchar(boton, 'click', function() {
        var v = versionPorId(boton.getAttribute('data-version'));
        if (esEsta() && String(pista.version.id) === String(v.id)) alternar();
        else tocar(v);
      });
    });

    // ---- Volumen ----
    function pintarVolumen() {
      var valor = volumen();
      el.volBarra.value = valor;
      el.volBarra.style.setProperty('--volumen', valor + '%');
      el.volBarra.setAttribute('aria-valuetext', valor + '%');
      el.volValor.textContent = valor + '%';
      el.volumen.setAttribute('data-nivel', valor === 0 ? 'mudo' : (valor < 50 ? 'bajo' : 'alto'));
      el.volSilencio.setAttribute('aria-pressed', valor === 0 ? 'true' : 'false');
      el.volSilencio.setAttribute('aria-label', valor === 0 ? 'Quitar silencio' : 'Silenciar');
    }

    if (!volumenEditable) {
      el.volumen.hidden = true;
    } else {
      pintarVolumen();
      escuchar(el.volBarra, 'input', function() {
        ponerVolumen(el.volBarra.value);
      });
      escuchar(el.volSilencio, 'click', alternarSilencio);
    }

    // ---- Cambios del reproductor global ----
    limpiezas.push(suscribir(function(tipo) {
      if (tipo === 'pista') pintarVersion();
      else if (tipo === 'estado') pintarEstado();
      else if (tipo === 'tiempo' || tipo === 'duracion') {
        if (esEsta() && !arrastrando) pintarTiempo();
      } else if (tipo === 'cargado') pintarCargado();
      else if (tipo === 'volumen' && volumenEditable) pintarVolumen();
    }));

    // ---- Mini-reproductor: en esta ficha solo aparece si la tarjeta grande no está a la vista ----
    if (window.IntersectionObserver) {
      var observador = new IntersectionObserver(function(entradas) {
        var tarjetaVisible = entradas[0].isIntersecting;
        miniVisibleEnFicha = !(tarjetaVisible && esEsta());
        actualizarVisibilidadMini();
      });
      observador.observe(tarjeta);
      limpiezas.push(function() { observador.disconnect(); });
      limpiezas.push(suscribir(function(tipo) {
        if (tipo !== 'pista') return;
        // Re-evaluar: la canción cargada pudo pasar a ser esta
        observador.unobserve(tarjeta);
        observador.observe(tarjeta);
      }));
    }

    pintarVersion();

    return function desconectar() {
      limpiezas.forEach(function(fn) { fn(); });
      miniVisibleEnFicha = true;
    };
  }

  /* =====================================================================
     Arranque y cambios de página (Turbo)
     ===================================================================== */

  var desconectarFicha = null;

  function alCargarPagina() {
    prepararMini();
    if (desconectarFicha) desconectarFicha();
    desconectarFicha = conectarFicha();
    actualizarVisibilidadMini();
  }

  // Antes de pintar la página nueva se suelta la ficha anterior (sus eventos y suscripciones)
  document.addEventListener('turbo:before-render', function() {
    if (desconectarFicha) {
      desconectarFicha();
      desconectarFicha = null;
    }
  });

  if (window.Turbo) {
    document.addEventListener('turbo:load', alCargarPagina);
  } else if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', alCargarPagina);
  } else {
    alCargarPagina();
  }
})();
