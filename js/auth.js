/* ============================================================
   PawsCare Portal — Auth Page JavaScript
   File: js/auth.js
   Description: Tab switching, member-type selection with
                dynamic field reveal, and client-side form
                validation for login and registration.
   ============================================================ */

'use strict';

/* ── Tab Switching ────────────────────────────────────────── */
function switchTab(tab) {
  const loginForm = document.getElementById('form-login');
  const regForm   = document.getElementById('form-register');
  const tabLogin  = document.getElementById('tab-login');
  const tabReg    = document.getElementById('tab-register');

  if (tab === 'login') {
    loginForm.style.display = 'block';
    regForm.style.display   = 'none';
    tabLogin.classList.add('active');
    tabReg.classList.remove('active');
  } else {
    loginForm.style.display = 'none';
    regForm.style.display   = 'block';
    tabLogin.classList.remove('active');
    tabReg.classList.add('active');
  }
}

/* ── Member Type Selection ────────────────────────────────── */
/**
 * Highlights the chosen pill and reveals the correct extra
 * field(s) for that member type with a smooth slide-down.
 *
 * @param {string} type - 'individual' | 'volunteer' | 'corporate'
 * @param {HTMLElement} el - the clicked pill element
 */
function selectMemberType(type, el) {
  // Update pill styles
  document.querySelectorAll('.type-pill').forEach((p) => p.classList.remove('selected'));
  el.classList.add('selected');

  // Store value for form submission
  const hiddenInput = document.getElementById('member-type-input');
  if (hiddenInput) hiddenInput.value = type;

  // Show/hide dynamic fields
  const wrapper     = document.getElementById('dynamic-fields');
  const companyField = document.getElementById('field-company');
  const areaField    = document.getElementById('field-area');

  // Reset
  if (companyField) companyField.style.display = 'none';
  if (areaField)    areaField.style.display    = 'none';
  wrapper.classList.remove('open');

  if (type === 'corporate') {
    if (companyField) companyField.style.display = 'flex';
    wrapper.classList.add('open');
  } else if (type === 'volunteer') {
    if (areaField) areaField.style.display = 'flex';
    wrapper.classList.add('open');
  }
}

/* ── Client-Side Validation: Login ───────────────────────── */
function validateLogin(event) {
  event.preventDefault();
  let valid = true;

  const email    = document.getElementById('login-email');
  const password = document.getElementById('login-password');

  clearErrors();

  if (!email.value.trim() || !/\S+@\S+\.\S+/.test(email.value)) {
    showError(email, 'Please enter a valid email address.');
    valid = false;
  }

  if (!password.value || password.value.length < 6) {
    showError(password, 'Password must be at least 6 characters.');
    valid = false;
  }

  if (valid) {
    // TODO: Replace with actual form submission or AJAX call
    // For front-end demo: redirect to dashboard
    window.location.href = 'member-dashboard.html';
  }
}

/* ── Client-Side Validation: Register ────────────────────── */
function validateRegister(event) {
  event.preventDefault();
  let valid = true;

  const name     = document.getElementById('reg-name');
  const phone    = document.getElementById('reg-phone');
  const email    = document.getElementById('reg-email');
  const password = document.getElementById('reg-password');
  const typeInput= document.getElementById('member-type-input');

  clearErrors();

  if (!typeInput || !typeInput.value) {
    const typeSection = document.querySelector('.type-pills');
    if (typeSection) {
      const hint = document.createElement('p');
      hint.className = 'form-error';
      hint.textContent = 'Please select a member type.';
      typeSection.after(hint);
    }
    valid = false;
  }

  if (!name.value.trim()) {
    showError(name, 'Full name is required.');
    valid = false;
  }

  if (!phone.value.trim()) {
    showError(phone, 'Phone number is required.');
    valid = false;
  }

  if (!email.value.trim() || !/\S+@\S+\.\S+/.test(email.value)) {
    showError(email, 'Please enter a valid email address.');
    valid = false;
  }

  if (!password.value || password.value.length < 8) {
    showError(password, 'Password must be at least 8 characters.');
    valid = false;
  }

  if (valid) {
    // TODO: Replace with actual form submission
    window.location.href = 'member-dashboard.html';
  }
}

/* ── Helpers ──────────────────────────────────────────────── */
function showError(inputEl, message) {
  inputEl.style.borderColor = '#C0392B';
  const err = document.createElement('p');
  err.className = 'form-error';
  err.textContent = message;
  inputEl.parentElement.appendChild(err);
}

function clearErrors() {
  document.querySelectorAll('.form-error').forEach((el) => el.remove());
  document.querySelectorAll('.form-input').forEach((el) => {
    el.style.borderColor = '';
  });
}

/* ── Password Toggle ──────────────────────────────────────── */
function togglePassword(inputId, btn) {
  const input = document.getElementById(inputId);
  if (!input) return;
  const isHidden = input.type === 'password';
  input.type = isHidden ? 'text' : 'password';
  btn.textContent = isHidden ? 'Hide' : 'Show';
}

/* ── Initialise ───────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
  const loginBtn   = document.getElementById('btn-login');
  const registerBtn = document.getElementById('btn-register');

  if (loginBtn)    loginBtn.addEventListener('click', validateLogin);
  if (registerBtn) registerBtn.addEventListener('click', validateRegister);

  // Attach tab buttons
  document.getElementById('tab-login')
    ?.addEventListener('click', () => switchTab('login'));
  document.getElementById('tab-register')
    ?.addEventListener('click', () => switchTab('register'));
});
