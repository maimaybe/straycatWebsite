/* ============================================================
   PawsCare Portal — Subscription Wizard JavaScript
   File: js/subscription.js
   Description: Multi-step subscription flow: plan selection,
                mock payment form, and confirmation screen.
   ============================================================ */

'use strict';

/* ── State ────────────────────────────────────────────────── */
const state = {
  selectedPlan: null,       // 'basic' | 'supporter' | 'guardian'
  planPrices:   { basic: 10, supporter: 30, guardian: 80 },
  planNames:    { basic: 'Basic Cat Friend', supporter: 'Cat Supporter', guardian: 'Cat Guardian' },
};

/* ── Step Navigation ──────────────────────────────────────── */
/**
 * Moves the wizard to the given step (1, 2, or 3).
 * Updates the visual step-bar and shows/hides the correct panel.
 *
 * @param {number} step - Target step number.
 */
function goToStep(step) {
  // Show/hide content panels
  [1, 2, 3].forEach((n) => {
    const panel = document.getElementById(`step-panel-${n}`);
    if (panel) panel.style.display = n === step ? 'block' : 'none';
  });

  // Update step indicator circles and labels
  [1, 2, 3].forEach((n) => {
    const circle = document.getElementById(`step-circle-${n}`);
    const label  = document.getElementById(`step-label-${n}`);
    if (!circle || !label) return;

    circle.className = 'step-circle';
    label.className  = 'step-label';

    if (n < step) {
      circle.classList.add('step-circle--done');
      label.classList.add('step-label--done');
    } else if (n === step) {
      circle.classList.add('step-circle--active');
      label.classList.add('step-label--active');
    } else {
      circle.classList.add('step-circle--wait');
      label.classList.add('step-label--wait');
    }
  });

  // Update connector lines
  [1, 2].forEach((n) => {
    const line = document.getElementById(`step-line-${n}`);
    if (!line) return;
    line.className = `step-line ${n < step ? 'step-line--done' : 'step-line--wait'}`;
  });
}

/* ── Plan Selection ───────────────────────────────────────── */
/**
 * Called when user clicks a plan card.
 * Highlights it, stores the selection, updates the order summary,
 * then advances to step 2 after a short delay.
 *
 * @param {string} planKey - 'basic' | 'supporter' | 'guardian'
 * @param {HTMLElement} cardEl - the clicked plan card element
 */
function selectPlan(planKey, cardEl) {
  state.selectedPlan = planKey;

  // Update card highlight
  document.querySelectorAll('.plan-card').forEach((c) => c.classList.remove('selected'));
  cardEl.classList.add('selected');

  // Populate order summary
  updateOrderSummary();

  // Move to step 2 after brief visual pause
  setTimeout(() => goToStep(2), 200);
}

function updateOrderSummary() {
  if (!state.selectedPlan) return;
  const name  = state.planNames[state.selectedPlan];
  const price = state.planPrices[state.selectedPlan];

  const nameEl  = document.getElementById('summary-plan-name');
  const priceEl = document.getElementById('summary-plan-price');
  const totalEl = document.getElementById('summary-total');

  if (nameEl)  nameEl.textContent  = name;
  if (priceEl) priceEl.textContent = `RM${price}`;
  if (totalEl) totalEl.textContent = `RM${price}`;

  // Update payment button label too
  const payBtn = document.getElementById('btn-pay');
  if (payBtn) payBtn.textContent = `Pay RM${price} now →`;
}

/* ── Payment Form Validation ──────────────────────────────── */
function validatePayment(event) {
  event.preventDefault();

  const cardName   = document.getElementById('card-name');
  const cardNumber = document.getElementById('card-number');
  const cardExpiry = document.getElementById('card-expiry');
  const cardCvv    = document.getElementById('card-cvv');

  clearPaymentErrors();
  let valid = true;

  if (!cardName.value.trim()) {
    showPayError(cardName, 'Cardholder name is required.');
    valid = false;
  }

  // Simple Luhn-free check: 16 digits (spaces allowed)
  const rawNumber = cardNumber.value.replace(/\s/g, '');
  if (!/^\d{16}$/.test(rawNumber)) {
    showPayError(cardNumber, 'Enter a valid 16-digit card number.');
    valid = false;
  }

  if (!/^(0[1-9]|1[0-2])\/\d{2}$/.test(cardExpiry.value.trim())) {
    showPayError(cardExpiry, 'Use MM/YY format (e.g. 08/27).');
    valid = false;
  }

  if (!/^\d{3,4}$/.test(cardCvv.value.trim())) {
    showPayError(cardCvv, 'CVV must be 3 or 4 digits.');
    valid = false;
  }

  if (valid) processPayment();
}

/* ── Mock Payment Processing ──────────────────────────────── */
function processPayment() {
  const btn = document.getElementById('btn-pay');
  if (btn) {
    btn.textContent = 'Processing…';
    btn.disabled = true;
  }

  // Simulate network delay
  setTimeout(() => {
    const ref = 'TXN-' + String(Math.floor(10000 + Math.random() * 90000));

    // Populate confirmation card
    const refEl  = document.getElementById('confirm-ref');
    const planEl = document.getElementById('confirm-plan');
    if (refEl)  refEl.textContent  = `Ref: ${ref} · RM${state.planPrices[state.selectedPlan]} · ${new Date().toLocaleDateString('en-MY')}`;
    if (planEl) planEl.textContent = state.planNames[state.selectedPlan];

    goToStep(3);

    if (btn) {
      btn.textContent = `Pay RM${state.planPrices[state.selectedPlan]} now →`;
      btn.disabled = false;
    }
  }, 1200);
}

/* ── Helpers ──────────────────────────────────────────────── */
function showPayError(inputEl, message) {
  inputEl.style.borderColor = '#C0392B';
  const err = document.createElement('p');
  err.className = 'form-error pay-error';
  err.textContent = message;
  inputEl.parentElement.appendChild(err);
}

function clearPaymentErrors() {
  document.querySelectorAll('.pay-error').forEach((el) => el.remove());
  document.querySelectorAll('#step-panel-2 .form-input').forEach((el) => {
    el.style.borderColor = '';
  });
}

/* ── Card Number Auto-Format ──────────────────────────────── */
function formatCardNumber(input) {
  const val = input.value.replace(/\D/g, '').substring(0, 16);
  input.value = val.replace(/(.{4})/g, '$1 ').trim();
}

function formatExpiry(input) {
  let val = input.value.replace(/\D/g, '').substring(0, 4);
  if (val.length >= 2) val = val.substring(0, 2) + '/' + val.substring(2);
  input.value = val;
}

/* ── Initialise ───────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
  // Start on step 1
  goToStep(1);

  // Payment form submit
  const payForm = document.getElementById('payment-form');
  if (payForm) payForm.addEventListener('submit', validatePayment);

  // Card number formatting
  document.getElementById('card-number')
    ?.addEventListener('input', (e) => formatCardNumber(e.target));

  document.getElementById('card-expiry')
    ?.addEventListener('input', (e) => formatExpiry(e.target));

  // "Back to plans" button
  document.getElementById('btn-back-plans')
    ?.addEventListener('click', () => goToStep(1));

  // "Go to dashboard" button from confirmation
  document.getElementById('btn-go-dashboard')
    ?.addEventListener('click', () => {
      window.location.href = 'member-dashboard.html';
    });
});
