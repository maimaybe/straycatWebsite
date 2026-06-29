/* ============================================================
   PawsCare Portal — Main JavaScript Utilities
   File: js/main.js
   Description: Scroll reveal observer, counter animation,
                and shared helpers used on every page.
   ============================================================ */

'use strict';

/* ── Scroll Reveal ────────────────────────────────────────── */
/**
 * Initialises IntersectionObserver on every element that carries
 * .reveal, .reveal-left, or .reveal-right.  When the element
 * enters the viewport it receives the class 'visible', which
 * CSS transitions pick up.
 *
 * Call this once per page-load, or after dynamically injecting
 * content.  Safe to call multiple times (observer de-duplicates).
 */
function initScrollReveal() {
  const selector = '.reveal, .reveal-left, .reveal-right';
  const elements = document.querySelectorAll(selector);

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target); // trigger once only
        }
      });
    },
    { threshold: 0.12 }
  );

  elements.forEach((el) => observer.observe(el));
}

/* ── Animated Counter ─────────────────────────────────────── */
/**
 * Counts a number up from 0 to `target` over ~1.5 s.
 *
 * @param {string} elementId  - ID of the DOM element to update.
 * @param {number} target     - Final value to count to.
 * @param {string} [suffix='']- Optional suffix (e.g. '+', 'k').
 */
function animateCounter(elementId, target, suffix = '') {
  const el = document.getElementById(elementId);
  if (!el) return;

  let current  = 0;
  const step   = Math.max(1, Math.ceil(target / 60));
  const timer  = setInterval(() => {
    current = Math.min(current + step, target);
    el.textContent = current + suffix;
    if (current >= target) clearInterval(timer);
  }, 25);
}

/* ── Active Nav Link ──────────────────────────────────────── */
/**
 * Marks the nav link whose href matches the current page as
 * 'active'.  Works with both full paths and filename-only hrefs.
 */
function setActiveNavLink() {
  const current = window.location.pathname.split('/').pop();
  document.querySelectorAll('.site-nav__links a').forEach((link) => {
    const href = link.getAttribute('href').split('/').pop();
    if (href === current || (current === '' && href === 'index.html')) {
      link.classList.add('active');
    }
  });
}

/* ── Mobile Nav Toggle ────────────────────────────────────── */
function initMobileNav() {
  const toggle = document.getElementById('nav-toggle');
  const menu   = document.getElementById('nav-menu');
  if (!toggle || !menu) return;

  toggle.addEventListener('click', () => {
    const open = menu.classList.toggle('open');
    toggle.setAttribute('aria-expanded', open);
  });
}

/* ── Initialise on DOMContentLoaded ──────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
  setActiveNavLink();
  initScrollReveal();
  initMobileNav();
});
