(() => {
  'use strict';

  const header = document.getElementById('header');
  if (!header) return;

  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Mark scrolled state for subtle header elevation without hiding the bar.
  const onScroll = () => {
    header.classList.toggle('pc-nav-scrolled', window.scrollY > 8);
  };
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  // Close burger overlay with Escape for keyboard users.
  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    if (!document.documentElement.classList.contains('av-burger-overlay-active')) return;
    const burger = document.querySelector('.av-burger-menu-main a');
    if (burger) burger.click();
  });

  if (reduced) {
    header.classList.add('pc-nav-reduced-motion');
  }
})();
