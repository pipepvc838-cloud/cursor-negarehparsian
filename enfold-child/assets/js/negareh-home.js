(() => {
  'use strict';

  const initDust = () => {
    const canvas = document.querySelector('.np-dust');
    const hero = canvas?.closest('.np-hero');
    const context = canvas?.getContext('2d');

    if (!canvas || !hero || !context) return;

    const motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    const particles = [];
    let width = 0;
    let height = 0;
    let frame = 0;
    let intersecting = true;
    let destroyed = false;
    let resizeObserver;
    let intersectionObserver;

    const canAnimate = () => (
      !destroyed
      && intersecting
      && !document.hidden
      && !motionQuery.matches
    );

    const stop = () => {
      if (!frame) return;
      window.cancelAnimationFrame(frame);
      frame = 0;
    };

    const draw = (timestamp) => {
      frame = 0;
      if (!canAnimate()) return;

      context.clearRect(0, 0, width, height);
      particles.forEach((particle) => {
        particle.phase += 0.001 * (timestamp || 0);
        particle.x += particle.velocityX + Math.sin(particle.phase) * 0.02;
        particle.y += particle.velocityY;

        if (particle.y < -8 || particle.x < -8 || particle.x > width + 8) {
          particle.x = Math.random() * width;
          particle.y = height + 8;
        }

        context.fillStyle = `rgba(255,245,238,${particle.alpha})`;
        context.beginPath();
        context.arc(particle.x, particle.y, particle.radius, 0, 6.28);
        context.fill();
      });

      frame = window.requestAnimationFrame(draw);
    };

    const start = () => {
      if (!frame && canAnimate()) frame = window.requestAnimationFrame(draw);
    };

    const syncAnimation = () => {
      if (canAnimate()) start();
      else stop();
    };

    const resize = () => {
      const rect = hero.getBoundingClientRect();
      const pixelRatio = Math.min(window.devicePixelRatio || 1, 1.5);
      width = rect.width;
      height = rect.height;
      canvas.width = Math.max(1, Math.round(width * pixelRatio));
      canvas.height = Math.max(1, Math.round(height * pixelRatio));
      context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);
      particles.length = 0;

      const particleCount = Math.min(85, Math.max(35, width / 23));
      for (let index = 0; index < particleCount; index += 1) {
        particles.push({
          x: Math.random() * width,
          y: Math.random() * height,
          radius: 0.4 + Math.random() * 1.2,
          alpha: 0.08 + Math.random() * 0.3,
          velocityX: (Math.random() - 0.5) * 0.08,
          velocityY: -0.03 - Math.random() * 0.1,
          phase: Math.random() * 6.28,
        });
      }

      syncAnimation();
    };

    const handleVisibility = () => syncAnimation();
    const handleMotionChange = () => syncAnimation();
    const handleResize = () => resize();

    if ('ResizeObserver' in window) {
      resizeObserver = new ResizeObserver(resize);
      resizeObserver.observe(hero);
    } else {
      window.addEventListener('resize', handleResize, { passive: true });
    }

    if ('IntersectionObserver' in window) {
      intersectionObserver = new IntersectionObserver(([entry]) => {
        intersecting = entry.isIntersecting;
        syncAnimation();
      }, { threshold: 0 });
      intersectionObserver.observe(hero);
    }

    document.addEventListener('visibilitychange', handleVisibility);
    motionQuery.addEventListener?.('change', handleMotionChange);
    resize();

    window.addEventListener('pagehide', () => {
      destroyed = true;
      stop();
      resizeObserver?.disconnect();
      intersectionObserver?.disconnect();
      document.removeEventListener('visibilitychange', handleVisibility);
      motionQuery.removeEventListener?.('change', handleMotionChange);
      window.removeEventListener('resize', handleResize);
    }, { once: true });
  };

  const initCarpetCarousel = () => {
    const scroller = document.querySelector('.np-carpet-scroller');
    const track = document.querySelector('.np-carpet-track');

    if (!scroller || !track || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const cards = [...track.querySelectorAll('.np-carpet-card')];
    if (!cards.length) return;

    let timer = 0;
    let paused = false;
    let step = 0;

    const measureStep = () => {
      const cardWidth = cards[0]?.getBoundingClientRect().width || 0;
      const gap = Number.parseFloat(window.getComputedStyle(track).gap) || 0;
      step = cardWidth + gap;
    };

    const tick = () => {
      if (paused || document.hidden || step <= 0) return;
      const atEnd = scroller.scrollLeft + scroller.clientWidth >= scroller.scrollWidth - 8;
      scroller.scrollTo({ left: atEnd ? 0 : scroller.scrollLeft + step, behavior: 'smooth' });
    };

    const start = () => {
      if (!timer) timer = window.setInterval(tick, 5200);
    };

    measureStep();

    if ('ResizeObserver' in window) {
      const ro = new ResizeObserver(measureStep);
      ro.observe(scroller);
      window.addEventListener('pagehide', () => ro.disconnect(), { once: true });
    } else {
      window.addEventListener('resize', measureStep, { passive: true });
    }

    scroller.addEventListener('pointerenter', () => { paused = true; }, { passive: true });
    scroller.addEventListener('pointerleave', () => { paused = false; }, { passive: true });
    scroller.addEventListener('focusin', () => { paused = true; });
    scroller.addEventListener('focusout', () => { paused = false; });

    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver(([entry]) => {
        if (!entry.isIntersecting) return;
        start();
        observer.disconnect();
      }, { rootMargin: '120px 0px' });
      observer.observe(scroller);
    } else {
      start();
    }

    window.addEventListener('pagehide', () => window.clearInterval(timer), { once: true });
  };

  initDust();
  initCarpetCarousel();
})();
