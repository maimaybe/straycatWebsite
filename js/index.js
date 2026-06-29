/* ============================================================
   PawsCare Portal — Landing Page JavaScript
   File: js/index.js
   Description: Animated stat counters for the hero section.
                Depends on animateCounter() from main.js.
   ============================================================ */

'use strict';

document.addEventListener('DOMContentLoaded', function () {
  // Delay slightly so the page paints first
  setTimeout(function () {
    animateCounter('count-rescued',  312);
    animateCounter('count-members',   87);
    animateCounter('count-neutered', 204);
  }, 600);
});
