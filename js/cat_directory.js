/* ============================================================
   PawsCare Portal — Cat Directory JavaScript
   File: js/cat_directory.js
   Description: Cat data array, filter/search logic, and
                dynamic card rendering for cat_directory.php.
                Depends on initScrollReveal() from main.js.
   ============================================================ */

'use strict';

/* ── Cat Data ─────────────────────────────────────────────── */
/* TODO (backend): Replace this static array with a PHP-rendered
   JSON variable, e.g.:
     var CATS = <?= json_encode($cats) ?>;
*/
var CATS = [
  { name:'Mochi',     breed:'Tabby',       age:'8 months',  location:'Subang Jaya',   status:'needs',      pct:30,  emoji:'🐱', bg:'#EAF7F0' },
  { name:'Teh Tarik', breed:'Orange',      age:'2 years',   location:'Shah Alam',     status:'sponsored',  pct:100, emoji:'🐈', bg:'#FDE8D8' },
  { name:'Kopi',      breed:'Mixed',       age:'1 year',    location:'Klang',         status:'needs',      pct:65,  emoji:'🐱', bg:'#F0F0EC' },
  { name:'Hitam',     breed:'Black',       age:'3 years',   location:'Petaling Jaya', status:'recovering', pct:10,  emoji:'🐈‍⬛', bg:'#EAF7F0' },
  { name:'Putih',     breed:'White',       age:'6 months',  location:'Shah Alam',     status:'adoption',   pct:0,   emoji:'🐱', bg:'#FDE8D8' },
  { name:'Comel',     breed:'Calico',      age:'1.5 years', location:'Subang Jaya',   status:'needs',      pct:45,  emoji:'🐈', bg:'#EAF7F0' },
  { name:'Bubu',      breed:'Siamese Mix', age:'4 years',   location:'Kuala Lumpur',  status:'sponsored',  pct:100, emoji:'🐱', bg:'#F0F0EC' },
  { name:'Choco',     breed:'Brown Tabby', age:'2 years',   location:'Klang',         status:'recovering', pct:20,  emoji:'🐈', bg:'#FDE8D8' },
];

var STATUS_META = {
  needs:      { label:'Needs sponsor',   cls:'badge--orange' },
  sponsored:  { label:'Fully sponsored', cls:'badge--green'  },
  recovering: { label:'Recovering',      cls:'badge--gray'   },
  adoption:   { label:'Up for adoption', cls:'badge--green'  },
};

/* ── Filter ───────────────────────────────────────────────── */
function filterCats() {
  var searchEl   = document.getElementById('cat-search');
  var statusEl   = document.getElementById('status-filter');
  var locationEl = document.getElementById('location-filter');

  var search   = searchEl   ? searchEl.value.toLowerCase()   : '';
  var status   = statusEl   ? statusEl.value                 : '';
  var location = locationEl ? locationEl.value               : '';

  var filtered = CATS.filter(function (c) {
    var matchSearch   = !search   || c.name.toLowerCase().includes(search) || c.location.toLowerCase().includes(search);
    var matchStatus   = !status   || c.status === status;
    var matchLocation = !location || c.location === location;
    return matchSearch && matchStatus && matchLocation;
  });

  renderCats(filtered);
}

/* ── Render ───────────────────────────────────────────────── */
function renderCats(list) {
  var grid  = document.getElementById('cat-grid');
  var empty = document.getElementById('cat-empty');
  var label = document.getElementById('cat-results-label');

  if (!grid) return;

  if (label) {
    label.textContent = 'Showing ' + list.length + ' cat' + (list.length !== 1 ? 's' : '');
  }

  if (list.length === 0) {
    grid.innerHTML = '';
    if (empty) empty.style.display = 'block';
    return;
  }

  if (empty) empty.style.display = 'none';

  grid.innerHTML = list.map(function (c, i) {
    var sm = STATUS_META[c.status];
    var progressHtml = c.status !== 'adoption'
      ? '<div class="progress-wrap" style="margin-top:10px;">'
        + '<div class="progress-labels"><span>Sponsor goal</span><span>' + c.pct + '%</span></div>'
        + '<div class="progress-bar"><div class="progress-fill" style="width:' + c.pct + '%"></div></div>'
        + '</div>'
      : '';

    return '<div class="cat-card reveal reveal-delay-' + ((i % 4) + 1) + '">'
      + '<div class="cat-card__img" style="background:' + c.bg + ';">'
      + '<span class="cat-card__emoji">' + c.emoji + '</span>'
      + '</div>'
      + '<div class="cat-card__body">'
      + '<div class="cat-card__name">' + c.name + '</div>'
      + '<div class="cat-card__meta">' + c.breed + ' · ' + c.age + ' · ' + c.location + '</div>'
      + '<span class="badge ' + sm.cls + '">' + sm.label + '</span>'
      + progressHtml
      + '<a href="auth.php" class="btn btn--primary btn--sm w-full" style="margin-top:14px;display:flex;text-decoration:none;">Sponsor ' + c.name + '</a>'
      + '</div>'
      + '</div>';
  }).join('');

  /* Re-trigger scroll reveal for the newly injected cards */
  if (typeof initScrollReveal === 'function') {
    initScrollReveal();
  }
}

/* ── Init ─────────────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', function () {
  renderCats(CATS);
});
