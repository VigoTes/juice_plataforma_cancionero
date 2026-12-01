window.initCarousels = function() {
    const carousels = document.querySelectorAll('.carousel-container');

    carousels.forEach(container => {
        const track = Array.from(container.children).find(el => !el.classList.contains('carousel-btn'));
        if (!track) return;

        if (container.carouselAPI) {
            // Solo actualiza, sin duplicar eventos
            setTimeout(() => {
                container.carouselAPI.updateDotsCount();
                container.carouselAPI.updateButtons();
            }, 50); // pequeño retraso para que el DOM aplique estilos
            return;
        }

        const prevBtn = container.querySelector('.carousel-prev');
        const nextBtn = container.querySelector('.carousel-next');
        
        const dotNav = container.nextElementSibling && container.nextElementSibling.classList.contains('dot-nav') 
            ? container.nextElementSibling 
            : null;

        const getPseudoExtraWidth = () => {
            const hasBefore = window.getComputedStyle(track, '::before').content !== 'none';
            const hasAfter = window.getComputedStyle(track, '::after').content !== 'none';
            let extraGaps = 0;
            if (hasBefore) extraGaps++;
            if (hasAfter) extraGaps++;
            const gap = parseFloat(window.getComputedStyle(track).gap) || 0;
            return extraGaps * gap;
        };

        const getTargetScroll = (direction) => {
            const clientWidth = track.clientWidth;
            const scrollLeft = track.scrollLeft;
            const pseudoWidth = getPseudoExtraWidth();
            const maxScroll = track.scrollWidth - clientWidth - pseudoWidth;
            
            const gap = parseFloat(window.getComputedStyle(track).gap) || 0;
            const effectiveWidth = clientWidth + gap;
            
            let currentPage = Math.round(scrollLeft / effectiveWidth);
            const isAtEnd = scrollLeft >= maxScroll - 5;
            const realScrollWidth = track.scrollWidth - pseudoWidth;
            const totalPages = Math.ceil((realScrollWidth + gap - 1) / effectiveWidth);
            
            if (isAtEnd) {
                currentPage = totalPages - 1;
            }

            let targetPage = currentPage + direction;
            if (targetPage < 0) targetPage = totalPages - 1;
            if (targetPage >= totalPages) targetPage = 0;
            
            return targetPage * effectiveWidth;
        };

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                track.scrollTo({ left: getTargetScroll(-1), behavior: 'smooth' });
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                track.scrollTo({ left: getTargetScroll(1), behavior: 'smooth' });
            });
        }

        const updateButtons = () => {
            const pseudoWidth = typeof getPseudoExtraWidth === 'function' ? getPseudoExtraWidth() : 0;
            const maxScroll = track.scrollWidth - track.clientWidth - pseudoWidth;
            if (prevBtn) prevBtn.style.display = maxScroll > 0 ? '' : 'none';
            if (nextBtn) nextBtn.style.display = maxScroll > 0 ? '' : 'none';
        };

        let updateDotsCount = () => {};

        if (dotNav) {
            let dots = [];
            
            updateDotsCount = () => {
                const pseudoWidth = getPseudoExtraWidth();
                const maxScroll = track.scrollWidth - track.clientWidth - pseudoWidth;
                
                if (maxScroll <= 0) {
                    dotNav.style.display = 'none';
                    return;
                } else {
                    dotNav.style.display = '';
                }

                const gap = parseFloat(window.getComputedStyle(track).gap) || 0;
                const effectiveWidth = track.clientWidth + gap;
                const realScrollWidth = track.scrollWidth - pseudoWidth;
                const pages = Math.max(2, Math.ceil((realScrollWidth + gap - 1) / effectiveWidth));
                
                dotNav.innerHTML = '';
                for (let i = 0; i < pages; i++) {
                    const span = document.createElement('span');
                    span.addEventListener('click', () => {
                        track.scrollTo({ left: i * effectiveWidth, behavior: 'smooth' });
                    });
                    dotNav.appendChild(span);
                }
                dots = dotNav.querySelectorAll('span');
                updateActiveDot();
            };

            const updateActiveDot = () => {
                if (!dots.length) return;
                const pseudoWidth = getPseudoExtraWidth();
                const maxScroll = track.scrollWidth - track.clientWidth - pseudoWidth;
                if (maxScroll <= 0) return;
                
                const gap = parseFloat(window.getComputedStyle(track).gap) || 0;
                const effectiveWidth = track.clientWidth + gap;
                const pageIndex = Math.round(track.scrollLeft / effectiveWidth);
                const isAtEnd = track.scrollLeft >= maxScroll - 5; // 5px tolerance
                
                const dotIndex = isAtEnd ? dots.length - 1 : pageIndex;
                
                dots.forEach((dot, index) => {
                    dot.classList.toggle('active', index === dotIndex);
                });
            };

            // Setup inicial
            updateDotsCount();
            
            window.addEventListener('resize', () => {
                updateDotsCount();
                updateButtons();
            });

            track.addEventListener('scroll', () => {
                updateActiveDot();
            }, { passive: true });
        } else {
            // Si no hay dotNav de todos modos actualizar botones
            window.addEventListener('resize', updateButtons);
        }
        
        // Inicializar estado de botones
        updateButtons();

        container.carouselAPI = {
            updateDotsCount,
            updateButtons
        };

        if (container.hasAttribute('data-autoplay')) {
            const delay = parseInt(container.getAttribute('data-autoplay')) || 5000;
            let autoPlayInterval;

            const startAutoPlay = () => {
                autoPlayInterval = setInterval(() => {
                    const pseudoWidth = getPseudoExtraWidth();
                    const maxScroll = track.scrollWidth - track.clientWidth - pseudoWidth;
                    if (maxScroll <= 0) return;
                    
                    let target = getTargetScroll(1);
                    if (target === track.scrollLeft && track.scrollLeft >= maxScroll - 5) {
                        target = 0; // Volver al inicio si ya está al final
                    }
                    track.scrollTo({ left: target, behavior: 'smooth' });
                }, delay);
            };

            const stopAutoPlay = () => clearInterval(autoPlayInterval);

            startAutoPlay();

            // Pausar auto-play al interactuar
            container.addEventListener('mouseenter', stopAutoPlay);
            container.addEventListener('mouseleave', startAutoPlay);
            track.addEventListener('touchstart', stopAutoPlay, { passive: true });
            track.addEventListener('touchend', startAutoPlay, { passive: true });
        }
    });
};

document.addEventListener('DOMContentLoaded', function() {
    if (typeof window.initCarousels === 'function') {
        window.initCarousels();
    }
});
