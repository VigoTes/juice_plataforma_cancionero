{{-- resources/views/ComponentesUI/mapa_peru.blade.php --}}
@push('estilos')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    #mapa-peru {
        width: 100%;
        height: 500px; 
        background-color: transparent;
        z-index: 1; 
        
        /* Efecto de difuminado en la parte inferior (Sur del mapa) */
        -webkit-mask-image: linear-gradient(to bottom, rgba(0,0,0,1) 70%, rgba(0,0,0,0) 100%);
        mask-image: linear-gradient(to bottom, rgba(0,0,0,1) 70%, rgba(0,0,0,0) 100%);
    }
    
    /* Quitar el rectángulo de foco del navegador en los paths SVG del mapa */
    #mapa-peru path:focus,
    #mapa-peru path:focus-visible {
        outline: none !important;
    }
    
    .leaflet-tooltip.info-tooltip {
        padding: 8px 12px;
        font-family: var(--font-body);
        background: var(--paper);
        box-shadow: var(--shadow-md, 0 4px 15px rgba(0,0,0,0.1));
        border-radius: 8px;
        color: var(--ink);
        border: 1px solid var(--line, #eaeaea);
    }
    .leaflet-tooltip.info-tooltip h4 {
        margin: 0 0 4px;
        color: var(--blue-600);
        font-size: 14px;
        font-weight: 700;
        text-transform: capitalize;
    }
    .leaflet-tooltip.info-tooltip p {
        margin: 0;
        font-size: 13px;
        color: var(--slate, #64748b);
    }
    
    .leaflet-bar a {
        background-color: #fff;
        border-bottom: 1px solid #eee;
        color: #444;
        width: 32px;
        height: 32px;
        line-height: 32px;
        border-radius: 8px !important;
        margin-bottom: 4px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .leaflet-control-zoom {
        border: none !important;
    }
</style>
@endpush

<div class="obs-mapa-card card">
    <div class="obs-mapa-placeholder" style="padding: 0; display: block; overflow: hidden; width: 100%; background: #ffffff;">
        <div id="mapa-peru"></div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        const regionData = {};
        const regionesActivas = [];

        if (window.oportunidadesData) {
            // ── Modo Oportunidades: colorear por cantidad ──
            window.oportunidadesData.forEach(op => {
                const region = op.region.toUpperCase();
                if (!regionData[region]) {
                    regionData[region] = 0;
                    regionesActivas.push(region);
                }
                regionData[region]++;
            });
        } else if (window.diagnosticoData) {
            // ── Modo Diagnóstico: marcar las regiones del array como activas ──
            window.diagnosticoData.forEach(d => {
                if (d.es_nacional) return;           // el registro nacional no es una región en el mapa
                const region = d.nombre.toUpperCase();
                regionData[region] = 1;              // valor fijo (solo se usa para "activa")
                regionesActivas.push(region);
            });
        }

        
        let maxCount = 0;
        let minCount = Infinity;
        
        for (const r in regionData) {
            if (regionData[r] > maxCount) maxCount = regionData[r];
            if (regionData[r] < minCount) minCount = regionData[r];
        }
        if (minCount === Infinity) minCount = 0;

        // CONFIGURACIÓN DEL MAPA
        const map = L.map('mapa-peru', {
            zoomControl: false, 
            scrollWheelZoom: false,
            dragging: false,
            doubleClickZoom: false,
            touchZoom: false,
            boxZoom: false,
            keyboard: false,
            attributionControl: false // Oculta el logo/texto de Leaflet en la esquina
        });

        // ESTILOS Y COLORES
        function getColor(d) {
            if (d === 0) return '#e2e8f0'; // Gris (0 empleos)
            
            const range = maxCount - minCount;
            // Si todas las regiones tienen la misma cantidad, le ponemos Nivel Alto (1)
            const percent = range === 0 ? 1 : (d - minCount) / range;
            
            return percent >= 0.6 ? '#2d9b5c' : // Nivel alto
                   percent >= 0.3 ? '#d48806' : // Nivel medio
                                    '#e63946';  // Nivel bajo
        }

        function style(feature) {
            const regionName = feature.properties.NOMBDEP;
            const count = regionData[regionName] || 0;
            return {
                fillColor: getColor(count),
                weight: 1.5,      // Grosor del borde
                opacity: 1,       // Opacidad del borde
                color: '#ffffff', // Color del borde (blanco para separar)
                fillOpacity: 0.9  // Opacidad del relleno
            };
        }

        // INTERACCIONES (Hover, click, tooltip dinámico)
        let geojson;
        let selectedLayer = null; // Referencia a la capa seleccionada

        function highlightFeature(e) {
            var layer = e.target;
            // Solo aplica hover si no está seleccionada
            if (layer !== selectedLayer) {
                layer.setStyle({
                    weight: 3,
                    color: '#ffffff',
                    fillOpacity: 1
                });
            }
            if (!L.Browser.ie && !L.Browser.opera && !L.Browser.edge) {
                layer.bringToFront();
            }
        }

        function resetHighlight(e) {
            // Solo resetea si no está seleccionada
            if (e.target !== selectedLayer) {
                geojson.resetStyle(e.target);
            }
        }

        function zoomToFeature(e) {
            const layer = e.target;
            const regionName = layer.feature.properties.NOMBDEP;
            
            // Quitar el foco del elemento HTML (evita el rectángulo negro del navegador)
            if (layer._path) layer._path.blur();
            
            // Resetear estilo de la capa previamente seleccionada
            if (selectedLayer && selectedLayer !== layer) {
                geojson.resetStyle(selectedLayer);
            }
            
            // Si hace click en la misma región, deseleccionar
            if (selectedLayer === layer) {
                geojson.resetStyle(layer);
                selectedLayer = null;
                document.dispatchEvent(new CustomEvent('regionSelected', { detail: 'Todas' }));
                return;
            }

            // Aplicar estilo de selección al departamento clickeado
            layer.setStyle({
                weight: 3,
                color: '#3FBFC4',   // Contorno oscuro (azul marino)
                fillOpacity: 1
            });
            layer.bringToFront();
            
            selectedLayer = layer;
            document.dispatchEvent(new CustomEvent('regionSelected', { detail: regionName }));
        }

        function onEachFeature(feature, layer) {
            const regionName = feature.properties.NOMBDEP;

            // Solo agregamos el tooltip y el efecto hover si la región está en la lista de activas
            if (regionesActivas.includes(regionName)) {
                const count = regionData[regionName] || 0;
                const nameCap = regionName.charAt(0) + regionName.slice(1).toLowerCase();

                // Tooltip adaptable al modo: Diagnóstico vs Oportunidades
                const subtext = window.diagnosticoData
                    ? '<p>Haz clic para ver el diagnóstico</p>'
                    : '<p><b>' + count + '</b> oportunidades</p>';
                const tooltipContent = '<h4>' + nameCap + '</h4>' + subtext;
                
                layer.bindTooltip(tooltipContent, {
                    className: 'info-tooltip',
                    sticky: true,
                    direction: 'auto',
                    offset: [0, -10]
                });

                layer.on({
                    mouseover: highlightFeature,
                    mouseout: resetHighlight,
                    click: zoomToFeature
                });
            }
        }

        // Listener para resaltar desde un select externo
        document.addEventListener('highlightMapRegion', function(e) {
            const regionName = e.detail;
            
            // Si es Todas, deseleccionar
            if (!regionName || regionName === 'Todas' || regionName === '') {
                if (selectedLayer) {
                    geojson.resetStyle(selectedLayer);
                    selectedLayer = null;
                }
                return;
            }
            
            // Buscar la capa correspondiente
            let targetLayer = null;
            if (geojson) {
                geojson.eachLayer(function(layer) {
                    if (layer.feature.properties.NOMBDEP.toUpperCase() === regionName.toUpperCase()) {
                        targetLayer = layer;
                    }
                });
            }
            
            if (targetLayer) {
                if (selectedLayer && selectedLayer !== targetLayer) {
                    geojson.resetStyle(selectedLayer);
                }
                targetLayer.setStyle({
                    weight: 3,
                    color: '#3FBFC4',
                    fillOpacity: 1
                });
                if (!L.Browser.ie && !L.Browser.opera && !L.Browser.edge) {
                    targetLayer.bringToFront();
                }
                selectedLayer = targetLayer;
            }
        });

        // CARGAR DATOS
        fetch('/data/peru_departamental.json')
            .then(response => response.json())
            .then(data => {
                geojson = L.geoJson(data, {
                    style: style,
                    onEachFeature: onEachFeature
                }).addTo(map);
                
                // encuadre manual
                // -6.5 = latitud (más negativo = más al sur)
                // -75.5 = longitud (más negativo = más al oeste)
                // 5.5 = nivel de zoom (mayor número = más cerca)
                map.setView([-5.5, -75.5], 5.5);
            })
            .catch(err => console.error("Error cargando GeoJSON:", err));
    });
</script>
@endpush
