
/**
 * Home — Links Institucionais
 * Navegação progressiva e responsiva.
 */

(() => {
  'use strict';

  const init = () => {
    document.querySelectorAll('[data-conferp-links]').forEach((root) => {
      const track = root.querySelector('.conferp-links__track');
      const controls = root.querySelector('.conferp-links__controls');
      const prev = root.querySelector('[data-conferp-links-prev]');
      const next = root.querySelector('[data-conferp-links-next]');

      if (!track || !controls || !prev || !next) return;

      if (root.dataset.conferpLinksInitialized === 'true') return;

      root.dataset.conferpLinksInitialized = 'true';

      const update = () => {
        const max = Math.max(
          0,
          track.scrollWidth - track.clientWidth
        );

        const hasOverflow = max > 2;

        controls.hidden = !hasOverflow;

        prev.disabled = !hasOverflow || track.scrollLeft <= 2;

        next.disabled =
          !hasOverflow || track.scrollLeft >= max - 2;
      };

      const move = (direction) => {
        const card = track.querySelector('.conferp-links__card');

        if (!card) return;

        const gap =
          parseFloat(getComputedStyle(track).columnGap) || 0;

        const distance =
          card.getBoundingClientRect().width + gap;

        const reduced = window.matchMedia(
          '(prefers-reduced-motion: reduce)'
        ).matches;

        track.scrollBy({
          left: direction * distance,
          behavior: reduced ? 'instant' : 'smooth'
        });
      };

      prev.addEventListener('click', () => move(-1));
      next.addEventListener('click', () => move(1));

      track.addEventListener('scroll', update, {
        passive: true
      });

      window.addEventListener('resize', update, {
        passive: true
      });

      window.addEventListener('load', update, {
        once: true
      });

      if ('ResizeObserver' in window) {
        const observer = new ResizeObserver(update);
        observer.observe(track);
      }

      update();
    });
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, {
      once: true
    });
  } else {
    init();
  }
})();
