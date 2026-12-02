/*
  Service worker del cancionero (app instalable "Juguito").
  No guarda canciones ni páginas para usar sin internet: solo la pantalla "Sin conexión",
  que se muestra cuando falla la carga de una página. El audio, CSS e imágenes van directo a la red.
  Al cambiar sin-conexion.html o el ícono, subir VERSION para que los celulares bajen la nueva.
*/
var VERSION = 'v1';
var CACHE = 'cancionero-' + VERSION;
var SIN_CONEXION = '/sin-conexion.html';
var PRECARGA = [SIN_CONEXION, '/img/app/icono-192.png'];

self.addEventListener('install', function(evento) {
  evento.waitUntil(
    caches.open(CACHE).then(function(cache) {
      return cache.addAll(PRECARGA);
    }).then(function() {
      return self.skipWaiting();
    })
  );
});

self.addEventListener('activate', function(evento) {
  evento.waitUntil(
    caches.keys().then(function(claves) {
      return Promise.all(claves.map(function(clave) {
        if (clave.indexOf('cancionero-') === 0 && clave !== CACHE) return caches.delete(clave);
      }));
    }).then(function() {
      // Pide las páginas a la red mientras el service worker arranca (más rápido)
      if (self.registration.navigationPreload) return self.registration.navigationPreload.enable();
    }).then(function() {
      return self.clients.claim();
    })
  );
});

self.addEventListener('fetch', function(evento) {
  var pedido = evento.request;

  // El ícono de la pantalla sin conexión sale de la caché
  if (pedido.method === 'GET' && new URL(pedido.url).pathname === '/img/app/icono-192.png') {
    evento.respondWith(caches.match(pedido).then(function(guardado) {
      return guardado || fetch(pedido);
    }));
    return;
  }

  // Solo se intervienen las páginas; todo lo demás sigue su curso normal
  if (pedido.mode !== 'navigate') return;

  evento.respondWith((async function() {
    try {
      var adelantada = await evento.preloadResponse;
      if (adelantada) return adelantada;
      return await fetch(pedido);
    } catch (e) {
      return (await caches.match(SIN_CONEXION)) || Response.error();
    }
  })());
});
