@php
    $carouselId = $id ?? 'pdfCarousel_' . uniqid();
    $pdfUrl = $pdf_url ?? '';
@endphp

@if($pdfUrl)
{{-- Importar PDF.js desde CDN --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.min.js"></script>

<div id="{{ $carouselId }}" class="carousel slide" data-ride="carousel">
  
  {{-- Indicadores (Se generan por JS) --}}
  <div class="carousel-indicators dot-nav dot-nav-dark" id="indicators-{{ $carouselId }}">
  </div>

  {{-- Contenedor de las diapositivas (Se generan por JS) --}}
  <div class="carousel-inner" id="inner-{{ $carouselId }}">
  </div>

  {{-- Flechas de navegación (Se muestran si hay más de 1 página) --}}
  <a class="carousel-btn carousel-prev text-decoration-none" href="#{{ $carouselId }}" role="button" data-slide="prev" style="display:none;" id="prev-{{ $carouselId }}">
    <i class="fa-solid fa-chevron-left"></i>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-btn carousel-next text-decoration-none" href="#{{ $carouselId }}" role="button" data-slide="next" style="display:none;" id="next-{{ $carouselId }}">
    <i class="fa-solid fa-chevron-right"></i>
    <span class="sr-only">Next</span>
  </a>
</div>

<style>
  #{{ $carouselId }} .pdf-canvas {
    width: 100%;
    /* max-height: 80vh; Opcional: para que no sea muy alto en pantallas grandes */
    object-fit: contain; /* Para que la diapositiva no se recorte */
    background-color: #f8f9fa; /* Fondo en caso de que el PDF tenga proporciones diferentes */
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
  }

  #{{ $carouselId }} .carrousel_item {
    text-align: center;
    padding-bottom: 30px; /* Espacio para los indicadores */
  }
  
  /* loader animado mientras carga el PDF */
  #{{ $carouselId }} .pdf-loader {
      padding: 30px;
      text-align: center;
      font-weight: bold;
      color: #666;
  }
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const url = '{{ $pdfUrl }}';
    const carouselId = '{{ $carouselId }}';
    
    // Configurar worker de PDF.js
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.worker.min.js';

    const indicatorsContainer = document.getElementById('indicators-' + carouselId);
    const innerContainer = document.getElementById('inner-' + carouselId);

    // Loader temporal
    innerContainer.innerHTML = '<div class="pdf-loader">Cargando documento...</div>';

    const loadingTask = pdfjsLib.getDocument(url);
    
    loadingTask.promise.then(async function(pdf) {
        const numPages = pdf.numPages;
        
        // Limpiar loader
        innerContainer.innerHTML = '';
        
        // Mostrar flechas si hay más de 1 pág
        if (numPages > 1) {
            document.getElementById('prev-' + carouselId).style.display = 'flex';
            document.getElementById('next-' + carouselId).style.display = 'flex';
        }

        // Renderizar las páginas secuencialmente para no saturar la memoria
        for (let pageNum = 1; pageNum <= numPages; pageNum++) {
            
            // 1. Crear indicador
            let indicator = document.createElement('span');
            indicator.setAttribute('data-target', '#' + carouselId);
            indicator.setAttribute('data-slide-to', (pageNum - 1));
            if (pageNum === 1) indicator.classList.add('active');
            indicatorsContainer.appendChild(indicator);

            // 2. Crear item del carrusel
            let itemDiv = document.createElement('div');
            itemDiv.className = 'carousel-item carrousel_item' + (pageNum === 1 ? ' active' : '');
            
            // 3. Crear canvas para la imagen
            let canvas = document.createElement('canvas');
            canvas.className = 'pdf-canvas';
            itemDiv.appendChild(canvas);
            innerContainer.appendChild(itemDiv);

            // 4. Extraer y pintar la página en el canvas
            let page = await pdf.getPage(pageNum);
            
            // Escala 2.0 o 1.5 para mejor nitidez/resolución (equivalente a un retina display)
            let viewport = page.getViewport({scale: 1.5}); 
            let context = canvas.getContext('2d');
            canvas.height = viewport.height;
            canvas.width = viewport.width;

            let renderContext = {
                canvasContext: context,
                viewport: viewport
            };
            
            // Esperar a que pinte esta página antes de continuar con la siguiente
            await page.render(renderContext).promise;
        }

        // Reiniciar el componente del carrusel de Bootstrap
        if (typeof $ !== 'undefined' && $.fn.carousel) {
            $('#' + carouselId).carousel();
        }

    }).catch(function (reason) {
        innerContainer.innerHTML = '<div class="pdf-loader">Error al cargar el documento.</div>';
        console.error('Error al cargar el PDF: ', reason);
    });
});
</script>
@endif
