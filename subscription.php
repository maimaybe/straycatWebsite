<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PawsCare Portal — Subscription</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

  <div class="layout-sidebar">

    <!-- ── Sidebar ──────────────────────────────────────────── -->
    <aside class="sidebar">
      <div class="sidebar__logo">Paws<span>Care</span></div>
      <span class="sidebar__label">Main</span>

      <a href="member_dashboard.php" class="sidebar__item">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5z
               M14 5a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5z
               M4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4z
               M14 11a1 1 0 011-1h4a1 1 0 011 1v9a1 1 0 01-1 1h-4a1 1 0 01-1-1v-9z"/>
        </svg>
        Dashboard
      </a>
      <a href="member_profile.php" class="sidebar__item">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M16 7a4 4 0 11-8 0 4 4 0 018 0M12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
        My profile
      </a>
      <a href="subscription.php" class="sidebar__item active">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
        </svg>
        Subscription
      </a>
      <a href="member_payments.php" class="sidebar__item">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2
               M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
        </svg>
        Payments
      </a>
      <div class="sidebar__spacer"></div>
      <div class="sidebar__user">
        <div class="sidebar__avatar">AR</div>
        <div>
          <div class="sidebar__user-name">Ahmad Rizal</div>
          <div class="sidebar__user-plan">Cat Supporter</div>
        </div>
      </div>
    </aside>

    <!-- ── Main ─────────────────────────────────────────────── -->
    <main class="main-content">

      <!-- Step bar -->
      <div class="step-bar">
        <div class="step-item">
          <div class="step-circle step-circle--active" id="step-circle-1">1</div>
          <span class="step-label step-label--active" id="step-label-1">Choose plan</span>
        </div>
        <div class="step-line step-line--wait" id="step-line-1"></div>
        <div class="step-item">
          <div class="step-circle step-circle--wait" id="step-circle-2">2</div>
          <span class="step-label step-label--wait" id="step-label-2">Payment</span>
        </div>
        <div class="step-line step-line--wait" id="step-line-2"></div>
        <div class="step-item">
          <div class="step-circle step-circle--wait" id="step-circle-3">3</div>
          <span class="step-label step-label--wait" id="step-label-3">Confirmation</span>
        </div>
      </div>

      <!-- ── STEP 1: Plan selection ──────────────────────────── -->
      <div id="step-panel-1">
        <div class="mb-32">
          <span class="eyebrow">Membership plans</span>
          <h1 class="page-header__title">Choose your plan</h1>
          <p class="page-header__sub">All plans include your member dashboard and cat directory access.</p>
        </div>

        <div class="plan-grid" style="display:grid; grid-template-columns:repeat(3,1fr); gap:20px; margin-bottom:32px;">

          <!-- Plan: Basic -->
          <div class="plan-card" id="plan-card-basic"
               onclick="selectPlan('basic', this)">
            <div class="plan-card__tier">Basic Cat Friend</div>
            <div class="plan-card__price">RM10<span>/month</span></div>
            <div class="plan-card__divider"></div>
            <div class="plan-card__feature"><span class="check">✓</span> Newsletter &amp; updates</div>
            <div class="plan-card__feature"><span class="check">✓</span> Cat directory access</div>
            <div class="plan-card__feature"><span class="check">✓</span> View cat profiles</div>
            <div class="plan-card__feature"><span class="no">—</span> <span style="color:var(--ink4);">Cat sponsorship</span></div>
            <button class="btn btn--outline btn--full" style="margin-top:20px;">Select plan</button>
          </div>

          <!-- Plan: Supporter (featured) -->
          <div class="plan-card selected" id="plan-card-supporter"
               onclick="selectPlan('supporter', this)">
            <div class="plan-card__featured-tag">Most popular</div>
            <div class="plan-card__tier plan-card__tier--green">Cat Supporter</div>
            <div class="plan-card__price">RM30<span>/month</span></div>
            <div class="plan-card__divider"></div>
            <div class="plan-card__feature"><span class="check">✓</span> Everything in Basic</div>
            <div class="plan-card__feature"><span class="check">✓</span> Sponsor up to 2 cats</div>
            <div class="plan-card__feature"><span class="check">✓</span> Monthly cat progress</div>
            <div class="plan-card__feature"><span class="check">✓</span> Event invitations</div>
            <button class="btn btn--primary btn--full" style="margin-top:20px;">Select plan</button>
          </div>

          <!-- Plan: Guardian -->
          <div class="plan-card" id="plan-card-guardian"
               onclick="selectPlan('guardian', this)">
            <div class="plan-card__tier">Cat Guardian</div>
            <div class="plan-card__price">RM80<span>/month</span></div>
            <div class="plan-card__divider"></div>
            <div class="plan-card__feature"><span class="check">✓</span> Everything in Supporter</div>
            <div class="plan-card__feature"><span class="check">✓</span> Unlimited cat sponsors</div>
            <div class="plan-card__feature"><span class="check">✓</span> Name on sponsor wall</div>
            <div class="plan-card__feature"><span class="check">✓</span> Quarterly vet reports</div>
            <button class="btn btn--outline btn--full" style="margin-top:20px;">Select plan</button>
          </div>

        </div>
      </div><!-- /step-panel-1 -->

      <!-- ── STEP 2: Payment ─────────────────────────────────── -->
      <div id="step-panel-2" style="display:none;">
        <div class="mb-32">
          <span class="eyebrow">Mock payment</span>
          <h1 class="page-header__title">Payment details</h1>
          <p class="page-header__sub">Simulated payment — no real transaction is processed.</p>
        </div>

        <div style="display:grid; grid-template-columns:1.5fr 1fr; gap:24px;">

          <!-- Payment form -->
          <form class="card" id="payment-form">
            <div class="form-group">
              <label class="form-label" for="card-name">Cardholder name</label>
              <input class="form-input" type="text" id="card-name"
                     name="card_name" placeholder="Ahmad Rizal bin Abdullah" autocomplete="cc-name">
            </div>
            <div class="form-group">
              <label class="form-label" for="card-number">Card number</label>
              <input class="form-input" type="text" id="card-number"
                     name="card_number" placeholder="1234 5678 9012 3456"
                     maxlength="19" autocomplete="cc-number">
            </div>
            <div class="form-row">
              <div class="form-group">
                <label class="form-label" for="card-expiry">Expiry date</label>
                <input class="form-input" type="text" id="card-expiry"
                       name="card_expiry" placeholder="MM / YY"
                       maxlength="5" autocomplete="cc-exp">
              </div>
              <div class="form-group">
                <label class="form-label" for="card-cvv">CVV</label>
                <input class="form-input" type="text" id="card-cvv"
                       name="card_cvv" placeholder="123"
                       maxlength="4" autocomplete="cc-csc">
              </div>
            </div>

            <div style="background:var(--g50); border:1px solid var(--g100);
                 border-radius:10px; padding:12px 16px; font-size:12px;
                 color:var(--g700); margin-bottom:20px; display:flex;
                 align-items:center; gap:8px;">
              🔒 Mock payment for ICT600 demo only. No real charge is made.
            </div>

            <button class="btn btn--primary btn--full" type="submit" id="btn-pay">
              Pay RM30 now →
            </button>

            <button type="button" id="btn-back-plans"
                    style="width:100%; background:none; border:none; font-size:13px;
                           color:var(--ink3); cursor:pointer; margin-top:10px;
                           font-family:'Inter',sans-serif; padding:8px;">
              ← Change plan
            </button>
          </form>

          <!-- Order summary -->
          <div style="background:var(--surface); border:1px solid var(--border);
               border-radius:var(--r-lg); padding:24px;">
            <h3 style="font-size:14px; font-weight:600; margin-bottom:18px;">Order summary</h3>

            <div style="display:flex; justify-content:space-between; font-size:13px;
                 color:var(--ink2); padding:8px 0;">
              <span id="summary-plan-name">Cat Supporter plan</span>
              <strong id="summary-plan-price">RM30</strong>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:13px;
                 color:var(--ink3); padding:8px 0;">
              <span>Billing cycle</span><span>Monthly</span>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:13px;
                 color:var(--ink3); padding:8px 0;">
              <span>Next renewal</span><span>1 Aug 2025</span>
            </div>
            <div style="border-top:1px solid var(--border); margin:12px 0;"></div>
            <div style="display:flex; justify-content:space-between; font-size:15px; font-weight:700;">
              <span>Total due today</span>
              <span id="summary-total">RM30</span>
            </div>
          </div>

        </div>
      </div><!-- /step-panel-2 -->

      <!-- ── STEP 3: Confirmation ────────────────────────────── -->
      <div id="step-panel-3" style="display:none;">
        <div class="confirm-box">
          <div class="confirm-box__icon">✅</div>
          <h2 class="confirm-box__heading">Payment confirmed!</h2>
          <p class="confirm-box__text">
            Your <strong id="confirm-plan">Cat Supporter</strong> plan is now active.
            You'll receive an email confirmation at <strong>ahmad@gmail.com</strong>
          </p>
          <div class="confirm-box__ref" id="confirm-ref">
            Ref: TXN-00501 · RM30 · 1 Jul 2025
          </div>
          <div class="flex flex-center gap-12">
            <a href="member_dashboard.php" id="btn-go-dashboard"
               class="btn btn--primary btn--md">Go to dashboard</a>
            <button id="btn-back-from-confirm"
                    class="btn btn--outline btn--md"
                    onclick="goToStep(1)">Back to plans</button>
          </div>
        </div>
      </div><!-- /step-panel-3 -->

    </main>
  </div>

  <script src="../js/main.js"></script>
  <script src="../js/subscription.js"></script>

</body>
</html>
