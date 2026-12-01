document.addEventListener('DOMContentLoaded', () => {
  /* Animación de contadores de estadísticas */
  const counters = document.querySelectorAll('.animar-numero');
  
  const countUp = (el) => {
    const text = el.innerText.trim();
    const match = text.match(/^(\D*)(\d+)(\D*)$/);
    
    if (match) {
      const prefix = match[1];
      const target = parseInt(match[2], 10);
      const suffix = match[3];
      
      let startTimestamp = null;
      const duration = 2500; // 2.5 segundos
      
      const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        // Easing Out (inicio rápido, final lento)
        const easeOut = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
        const current = Math.floor(easeOut * target);
        
        el.innerText = prefix + current + suffix;
        
        if (progress < 1) {
          window.requestAnimationFrame(step);
        } else {
          el.innerText = prefix + target + suffix;
        }
      };
      window.requestAnimationFrame(step);
    }
  };

  const observer = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        countUp(entry.target);
        obs.unobserve(entry.target); // Solo animar una vez
      }
    });
  }, { threshold: 0.1 });

  counters.forEach(counter => observer.observe(counter));
});
