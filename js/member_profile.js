/* ============================================================
   PawsCare Portal — Member Profile JavaScript
   File: js/member_profile.js
   Description: Client-side profile form handling —
                password match validation and success flash.
                TODO: replace form submit with CI POST action.
   ============================================================ */

'use strict';

/**
 * Called on profile form submit.
 * Validates new password match, then shows a success banner.
 * TODO: Remove e.preventDefault() and let the form POST to
 *       the CI controller once backend is ready.
 *
 * @param {Event} e
 */
function saveProfile(e) {
  e.preventDefault();

  var pw  = document.getElementById('prof-new-pw');
  var cpw = document.getElementById('prof-confirm-pw');

  if (pw && cpw && pw.value && pw.value !== cpw.value) {
    alert('New passwords do not match. Please try again.');
    cpw.focus();
    return;
  }

  /* Show success banner, hide after 4 s */
  var msg = document.getElementById('profile-success');
  if (msg) {
    msg.style.display = 'flex';
    setTimeout(function () {
      msg.style.display = 'none';
    }, 4000);
  }
}

/**
 * Resets the profile form to its original values.
 */
function resetProfile() {
  var form = document.getElementById('profile-form');
  if (form) form.reset();
}

/* ── Attach listeners on load ─────────────────────────────── */
document.addEventListener('DOMContentLoaded', function () {
  var form = document.getElementById('profile-form');
  if (form) {
    form.addEventListener('submit', saveProfile);
  }
});
