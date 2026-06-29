<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PawsCare Portal — My Dashboard</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

  <div class="layout-sidebar">

    <!-- ── Sidebar ──────────────────────────────────────────── -->
    <aside class="sidebar">
      <div class="sidebar__logo">Paws<span>Care</span></div>

      <span class="sidebar__label">Main</span>

      <a href="member_dashboard.php" class="sidebar__item active">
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

      <a href="subscription.php" class="sidebar__item">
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
               M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        Payments
        <span class="sidebar__badge">1</span>
      </a>

      <a href="member_cats.php" class="sidebar__item">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682
               a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
        </svg>
        My cats
      </a>

      <div class="sidebar__spacer"></div>

      <!-- Logged-in user chip -->
      <div class="sidebar__user">
        <div class="sidebar__avatar">AR</div>
        <div>
          <div class="sidebar__user-name">Ahmad Rizal</div>
          <div class="sidebar__user-plan">Cat Supporter</div>
        </div>
      </div>

      <a href="index.php" class="sidebar__item" style="color:#e05; margin-top:8px;">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0
               01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
        </svg>
        Logout
      </a>
    </aside>

    <!-- ── Main Content ──────────────────────────────────────── -->
    <main class="main-content">

      <!-- Page header -->
      <div class="page-header">
        <div>
          <h1 class="page-header__title">Good morning, Ahmad 👋</h1>
          <p class="page-header__sub">Cat Supporter plan · Renews 1 Aug 2025 · 10 days left</p>
        </div>
        <a href="subscription.php" class="btn btn--orange btn--sm">Renew plan</a>
      </div>

      <!-- Renewal alert -->
      <div class="alert alert--warning">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3
               L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        Your subscription expires in <strong>&nbsp;10 days</strong>.&nbsp;
        <a href="subscription.php">Renew now →</a>
      </div>

      <!-- Stats row -->
      <div class="grid-4 mb-24">
        <div class="stat-card">
          <div class="stat-card__label">Cats sponsored</div>
          <div class="stat-card__value">2</div>
          <div class="stat-card__change">Active this month</div>
        </div>
        <div class="stat-card">
          <div class="stat-card__label">Days as member</div>
          <div class="stat-card__value">142</div>
          <div class="stat-card__change">Since Feb 2025</div>
        </div>
        <div class="stat-card">
          <div class="stat-card__label">Total contributed</div>
          <div class="stat-card__value">RM150</div>
          <div class="stat-card__change">5 payments made</div>
        </div>
        <div class="stat-card">
          <div class="stat-card__label">Plan status</div>
          <div class="stat-card__value" style="font-size:20px;">Active</div>
          <div class="stat-card__change stat-card__change--neg">Expires soon</div>
        </div>
      </div>

      <!-- Sponsored cats + mini chart -->
      <div class="grid-2 mb-24">

        <!-- My cats -->
        <div class="card">
          <div class="flex-between mb-16">
            <div>
              <h2 class="page-header__title" style="font-size:15px;">My sponsored cats</h2>
              <p class="page-header__sub" style="font-size:12px;">
                You are sponsoring 2 of 2 slots on your plan
              </p>
            </div>
          </div>

          <!-- Cat row 1 -->
          <div class="cat-row" style="display:flex; gap:12px; align-items:center;
               padding:14px; background:var(--surface); border-radius:10px; margin-bottom:10px; cursor:pointer;">
            <div style="font-size:28px; width:48px; height:48px; background:var(--white);
                 border-radius:10px; display:flex; align-items:center; justify-content:center;
                 border:1px solid var(--border);">🐱</div>
            <div>
              <div style="font-size:14px; font-weight:600;">Mochi</div>
              <div style="font-size:12px; color:var(--ink3);">Tabby · 8 months · Subang Jaya</div>
            </div>
            <div style="margin-left:auto;">
              <span class="badge badge--green">Healthy</span>
            </div>
          </div>

          <!-- Cat row 2 -->
          <div class="cat-row" style="display:flex; gap:12px; align-items:center;
               padding:14px; background:var(--surface); border-radius:10px; margin-bottom:10px; cursor:pointer;">
            <div style="font-size:28px; width:48px; height:48px; background:var(--white);
                 border-radius:10px; display:flex; align-items:center; justify-content:center;
                 border:1px solid var(--border);">🐈</div>
            <div>
              <div style="font-size:14px; font-weight:600;">Teh Tarik</div>
              <div style="font-size:12px; color:var(--ink3);">Orange · 2 years · Shah Alam</div>
            </div>
            <div style="margin-left:auto;">
              <span class="badge badge--gray">Post-surgery</span>
            </div>
          </div>

          <a href="cat_directory.php"
             style="display:flex; width:100%; background:none; border:1.5px dashed var(--border);
                    border-radius:10px; padding:11px; font-size:13px; color:var(--ink3);
                    cursor:pointer; text-decoration:none; align-items:center; justify-content:center;">
            + Browse more cats
          </a>
        </div>

        <!-- Mini bar chart -->
        <div class="card">
          <h2 class="page-header__title" style="font-size:15px; margin-bottom:4px;">Monthly contributions</h2>
          <p class="page-header__sub" style="font-size:12px; margin-bottom:20px;">
            Payment history this year (RM)
          </p>
          <div style="display:flex; align-items:flex-end; gap:8px; height:100px; margin-bottom:8px;">
            <div style="flex:1; display:flex; flex-direction:column; align-items:center; gap:4px; height:100%; justify-content:flex-end;">
              <div style="background:var(--g100); border-radius:4px 4px 0 0; width:100%; height:33%;"></div>
              <span style="font-size:10px; color:var(--ink3);">Feb</span>
            </div>
            <div style="flex:1; display:flex; flex-direction:column; align-items:center; gap:4px; height:100%; justify-content:flex-end;">
              <div style="background:var(--g100); border-radius:4px 4px 0 0; width:100%; height:33%;"></div>
              <span style="font-size:10px; color:var(--ink3);">Mar</span>
            </div>
            <div style="flex:1; display:flex; flex-direction:column; align-items:center; gap:4px; height:100%; justify-content:flex-end;">
              <div style="background:var(--g100); border-radius:4px 4px 0 0; width:100%; height:33%;"></div>
              <span style="font-size:10px; color:var(--ink3);">Apr</span>
            </div>
            <div style="flex:1; display:flex; flex-direction:column; align-items:center; gap:4px; height:100%; justify-content:flex-end;">
              <div style="background:var(--g100); border-radius:4px 4px 0 0; width:100%; height:33%;"></div>
              <span style="font-size:10px; color:var(--ink3);">May</span>
            </div>
            <div style="flex:1; display:flex; flex-direction:column; align-items:center; gap:4px; height:100%; justify-content:flex-end;">
              <div style="background:var(--g100); border-radius:4px 4px 0 0; width:100%; height:33%;"></div>
              <span style="font-size:10px; color:var(--ink3);">Jun</span>
            </div>
            <div style="flex:1; display:flex; flex-direction:column; align-items:center; gap:4px; height:100%; justify-content:flex-end;">
              <div style="background:var(--g500); border-radius:4px 4px 0 0; width:100%; height:33%;"></div>
              <span style="font-size:10px; color:var(--g700); font-weight:600;">Jul</span>
            </div>
          </div>
          <div style="display:flex; justify-content:space-between; font-size:12px;
               color:var(--ink3); padding-top:12px; border-top:1px solid var(--border);">
            <span>RM30/month</span>
            <span style="color:var(--g700); font-weight:600;">Total: RM150</span>
          </div>
        </div>

      </div><!-- /grid-2 -->

      <!-- Payment history table -->
      <div class="card">
        <div class="flex-between mb-24">
          <div>
            <h2 class="page-header__title" style="font-size:15px;">Payment history</h2>
            <p class="page-header__sub" style="font-size:12px;">All transactions for your account</p>
          </div>
          <button class="btn btn--outline btn--sm">Download PDF</button>
        </div>

        <table class="data-table">
          <thead>
            <tr>
              <th>Date</th>
              <th>Description</th>
              <th>Amount</th>
              <th>Method</th>
              <th>Status</th>
              <th>Ref</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1 Jul 2025</td>
              <td>Cat Supporter · Monthly</td>
              <td><strong>RM30</strong></td>
              <td>Visa ····3421</td>
              <td><span class="badge badge--green">Paid</span></td>
              <td style="font-size:11px; color:var(--ink3);">TXN-00421</td>
            </tr>
            <tr>
              <td>1 Jun 2025</td>
              <td>Cat Supporter · Monthly</td>
              <td><strong>RM30</strong></td>
              <td>Visa ····3421</td>
              <td><span class="badge badge--green">Paid</span></td>
              <td style="font-size:11px; color:var(--ink3);">TXN-00398</td>
            </tr>
            <tr>
              <td>1 May 2025</td>
              <td>Cat Supporter · Monthly</td>
              <td><strong>RM30</strong></td>
              <td>Visa ····3421</td>
              <td><span class="badge badge--green">Paid</span></td>
              <td style="font-size:11px; color:var(--ink3);">TXN-00361</td>
            </tr>
          </tbody>
        </table>
      </div>

    </main>
  </div>

  <script src="../js/main.js"></script>
</body>
</html>
