document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Sincronización de selects (ej: panel lateral y modal)
    const syncSelects = document.querySelectorAll('[data-sync-group]');
    syncSelects.forEach(select => {
        select.addEventListener('change', function(e) {
            if (e.detail && e.detail.isSync) return; // Evitar loop infinito
            
            const group = this.getAttribute('data-sync-group');
            const val = this.value;
            
            // Si el select es de región, avisar al mapa
            if (group === 'region' || group === 'region-diag') {
                document.dispatchEvent(new CustomEvent('highlightMapRegion', { detail: val }));
            }
            
            syncSelects.forEach(other => {
                if (other !== this && other.getAttribute('data-sync-group') === group) {
                    other.value = val;
                    other.dispatchEvent(new CustomEvent('change', { detail: { isSync: true } }));
                }
            });
        });
    });

    // 2. Filtrado en el DOM
    const filterSelects = document.querySelectorAll('.ui-filter-select');
    if (filterSelects.length === 0) return;

    // Agrupar selects por el selector objetivo
    const groups = {};
    filterSelects.forEach(select => {
        const target = select.getAttribute('data-filter-target');
        if (!target) return;
        if (!groups[target]) groups[target] = [];
        groups[target].push(select);
        
        select.addEventListener('change', () => applyFilters(target));
    });

    function applyFilters(targetSelector) {
        const selects = groups[targetSelector];
        const items = document.querySelectorAll(targetSelector);
        
        if (items.length === 0) return;

        // Recolectar valores activos
        const activeFilters = selects.map(s => {
            return {
                key: s.getAttribute('data-filter-key'),
                value: s.value.toUpperCase()
            };
        });

        // Extraer límites y mensaje vacío
        let limit = null;
        let emptyTarget = null;
        selects.forEach(s => {
            if (s.getAttribute('data-filter-limit')) limit = parseInt(s.getAttribute('data-filter-limit'), 10);
            if (s.getAttribute('data-filter-empty-target')) emptyTarget = s.getAttribute('data-filter-empty-target');
        });

        let visibleCount = 0;
        
        items.forEach(item => {
            let passesAll = true;
            activeFilters.forEach(f => {
                if (!f.key) return;
                const itemVal = (item.getAttribute('data-' + f.key) || '').toUpperCase();
                if (f.value !== 'TODAS' && !itemVal.includes(f.value)) {
                    passesAll = false;
                }
            });

            if (passesAll && (limit === null || visibleCount < limit)) {
                item.style.display = '';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        if (emptyTarget) {
            const emptyEl = document.querySelector(emptyTarget);
            if (emptyEl) {
                emptyEl.style.display = (visibleCount === 0) ? 'block' : 'none';
            }
        }

        // Re-calcular carruseles (puntos y botones) luego de ocultar/mostrar elementos
        if (typeof window.initCarousels === 'function') {
            window.initCarousels();
        }
    }

    // Inicializar filtros para aplicar valores por defecto o sincrónicos
    Object.keys(groups).forEach(target => applyFilters(target));
    
    // Escuchar el evento especial del mapa interactivo
    document.addEventListener('regionSelected', function(e) {
        const targetRegion = e.detail.toUpperCase();
        
        syncSelects.forEach(select => {
            const group = select.getAttribute('data-sync-group');
            if (group === 'region' || group === 'region-diag') {
                Array.from(select.options).forEach(opt => {
                    if (opt.value.toUpperCase() === targetRegion) {
                        select.value = opt.value;
                        select.dispatchEvent(new Event('change'));
                    }
                });
            }
        });
    });
});
