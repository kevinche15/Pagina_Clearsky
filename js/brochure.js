/**
 * ============================================================
 * CLEAR SKY® — Animaciones del Brochure
 * Archivo: js/brochure.js
 *
 * Responsabilidades:
 *   1. Fade-in de elementos al entrar al viewport (.reveal)
 *   2. Animación de los rings SVG de la sección de métricas
 *   3. Delays escalonados para grupos de elementos
 *   4. Parallax suave en los orbes decorativos
 * ============================================================
 */

(function () {
  'use strict';

  /* ══════════════════════════════════════════════
     1. SCROLL REVEAL
     Activa la clase .visible cuando el elemento
     entra en el viewport → dispara la transición CSS.
  ══════════════════════════════════════════════ */
  var revealItems = document.querySelectorAll('.reveal');

  var revealObserver = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        revealObserver.unobserve(entry.target); // solo una vez
      }
    });
  }, { threshold: 0.12 });

  revealItems.forEach(function (el) {
    revealObserver.observe(el);
  });

  /* ══════════════════════════════════════════════
     2. ANIMACIÓN DE RINGS SVG (Métricas - Slide 5)
     Los anillos se dibujan cuando la sección
     entra en pantalla.
  ══════════════════════════════════════════════ */
  var slide5 = document.querySelector('.slide-5');

  if (slide5) {
    var ringObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {

          // Ring 99.9%: clase run-full → stroke-dashoffset: 1
          document.querySelectorAll('.ring-fill--full').forEach(function (r) {
            r.classList.add('run-full');
          });

          // Rings +60%: clase run-part → stroke-dashoffset: 116
          document.querySelectorAll('.ring-fill--part').forEach(function (r) {
            r.classList.add('run-part');
          });

          ringObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.25 });

    ringObserver.observe(slide5);
  }

  /* ══════════════════════════════════════════════
     3. DELAYS ESCALONADOS
     Aplica transition-delay progresivo a grupos
     de elementos hermanos para un efecto cascade.
  ══════════════════════════════════════════════ */
  var staggerSelectors = [
    '.benefit-item',
    '.metric-box',
    '.angle-row',
    '.s2-cols > div',
    '.s3-left > p',
    '.s6-left > p'
  ];

  staggerSelectors.forEach(function (selector) {
    document.querySelectorAll(selector).forEach(function (el, i) {
      el.style.transitionDelay = (i * 0.09) + 's';
    });
  });

  /* ══════════════════════════════════════════════
     4. PARALLAX SUAVE en los orbes de luz
  ══════════════════════════════════════════════ */
  var orbs = document.querySelectorAll('.bg-orb');

  if (orbs.length) {
    window.addEventListener('scroll', function () {
      var y = window.scrollY;
      orbs.forEach(function (orb, i) {
        var factor = (i % 2 === 0) ? 0.09 : -0.07;
        orb.style.transform = 'translateY(' + (y * factor) + 'px)';
      });
    }, { passive: true });
  }

})();
