/**
 * Flavor Starter — Main JavaScript
 *
 * Compiled via Webpack from src/js/main.js → dist/js/main.js
 *
 * @package FlavorStarter
 */

(function () {
  'use strict';

  /**
   * Mobile Navigation Toggle
   * Manages hamburger menu open/close with aria-expanded.
   */
  function initMobileNav() {
    const toggle = document.querySelector('.nav-toggle');
    const nav = document.querySelector('.primary-nav');

    if (!toggle || !nav) return;

    toggle.addEventListener('click', () => {
      const isOpen = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(isOpen));
    });

    // Close nav when clicking outside.
    document.addEventListener('click', (e) => {
      if (!nav.contains(e.target) && !toggle.contains(e.target)) {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });

    // Close nav on Escape key.
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.focus();
      }
    });
  }

  /**
   * Smooth scroll for anchor links.
   */
  function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
      anchor.addEventListener('click', (e) => {
        const targetId = anchor.getAttribute('href').slice(1);
        const target = document.getElementById(targetId);

        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });

          // Set focus for accessibility.
          target.setAttribute('tabindex', '-1');
          target.focus({ preventScroll: true });
        }
      });
    });
  }

  /**
   * Lazy-load images with IntersectionObserver.
   * Adds a fade-in class when images enter the viewport.
   */
  function initLazyFade() {
    const images = document.querySelectorAll('img[loading="lazy"]');
    if (!images.length || !('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-loaded');
            observer.unobserve(entry.target);
          }
        });
      },
      { rootMargin: '50px' }
    );

    images.forEach((img) => observer.observe(img));
  }

  // Initialize on DOM ready.
  document.addEventListener('DOMContentLoaded', () => {
    initMobileNav();
    initSmoothScroll();
    initLazyFade();
  });
})();
