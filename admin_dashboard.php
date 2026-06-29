<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PawsCare Portal — Admin Dashboard</title>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

  <div class="layout-sidebar">

    <!-- ── Admin Sidebar ────────────────────────────────────── -->
    <aside class="admin-sidebar">
      <div class="admin-sidebar__logo">
        PawsCare
        <span class="admin-badge">ADMIN</span>
      </div>

      <span class="admin-sidebar__label">Overview</span>

      <a href="admin_dashboard.php" class="admin-sidebar__item active">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5z
               M14 5a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5z
               M4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4z
               M14 11a1 1 0 011-1h4a1 1 0 011 1v9a1 1 0 01-1 1h-4a1 1 0 01-1-1v-9z"/>
        </svg>
        Dashboard
      </a>

      <span class="admin-sidebar__label">Members</span>

      <a href="admin_members.php" class="admin-sidebar__item">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857
               M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857
               m0 0a5.002 5.002 0 019.288 0"/>
        </svg>
        All members
      </a>

      <a href="admin_subscriptions.php" class="admin-sidebar__item">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586
               a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        Subscriptions
      </a>

      <span class="admin-sidebar__label">Finance</span>

      <a href="admin_revenue.php" class="admin-sidebar__item">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2z
               m0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2
               m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
        </svg>
        Revenue report
      </a>

      <a href="admin_payments.php" class="admin-sidebar__item">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6
               a3 3 0 00-3 3v8a3 3 0 003 3z"/>
        </svg>
        Payments
      </a>

      <span class="admin-sidebar__label">Content</span>

      <a href="admin_cats.php" class="admin-sidebar__item">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682
               a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
        </svg>
        Manage cats
      </a>

      <div class="admin-sidebar__spacer"></div>

      <a href="auth.php" class="admin-sidebar__item" style="color:#e05;">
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
          <span class="eyebrow">Admin overview</span>
          <h1 class="page-header__title">Dashboard · July 2025</h1>
        </div>
        <button class="btn btn--primary btn--sm" id="btn-export">Export report</button>
      </div>

      <!-- Alert banner -->
      <div class="alert alert--admin mb-24">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3
               L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        3 members have pending payment.
        <a href="admin_members.php">&nbsp;Review now →</a>
      </div>

      <!-- Stat cards -->
      <div class="grid-4 mb-24">
        <div class="stat-card">
          <div class="stat-card__label">Total members</div>
          <div class="stat-card__value" id="admin-count-members">0</div>
          <div class="stat-card__change">+5 this month</div>
        </div>
        <div class="stat-card">
          <div class="stat-card__label">Revenue (Jul)</div>
          <div class="stat-card__value" id="admin-count-revenue">RM0</div>
          <div class="stat-card__change">+12% vs Jun</div>
        </div>
        <div class="stat-card">
          <div class="stat-card__label">Active subscriptions</div>
          <div class="stat-card__value" id="admin-count-active">0</div>
          <div class="stat-card__change">83% active rate</div>
        </div>
        <div class="stat-card">
          <div class="stat-card__label">Cats managed</div>
          <div class="stat-card__value" id="admin-count-cats">0</div>
          <div class="stat-card__change stat-card__change--neg">48 need sponsors</div>
        </div>
      </div>

      <!-- Revenue chart + plan breakdown -->
      <div class="grid-2 mb-24">

        <!-- Bar chart -->
        <div class="card">
          <div class="flex-between mb-24">
            <div>
              <h2 class="admin-card-title">Monthly revenue</h2>
              <p class="admin-card-sub">Total fees collected per month (RM)</p>
            </div>
            <select class="form-select" style="width:auto; font-size:12px; padding:6px 32px 6px 10px;">
              <option>2025</option>
              <option>2024</option>
            </select>
          </div>

          <!-- Chart bars -->
          <div class="rev-chart" id="revenue-chart">
            <!-- Bars rendered by admin.js -->
          </div>

          <!-- Legend -->
          <div class="rev-legend">
            <div class="rev-legend__item">
              <span class="rev-legend__dot" style="background:var(--g700);"></span>Guardian
            </div>
            <div class="rev-legend__item">
              <span class="rev-legend__dot" style="background:var(--g500);"></span>Supporter
            </div>
            <div class="rev-legend__item">
              <span class="rev-legend__dot" style="background:var(--g100);"></span>Basic
            </div>
          </div>
        </div>

        <!-- Plan distribution -->
        <div class="card">
          <h2 class="admin-card-title mb-8">Plan distribution</h2>
          <p class="admin-card-sub mb-24">Members by subscription tier</p>

          <div class="plan-dist-item">
            <div class="flex-between mb-8" style="font-size:12px;">
              <span style="color:var(--ink2);">Cat Guardian</span>
              <strong>22 members</strong>
            </div>
            <div class="progress-bar">
              <div class="progress-fill" style="width:25%; background:var(--g700);"></div>
            </div>
          </div>

          <div class="plan-dist-item" style="margin-top:20px;">
            <div class="flex-between mb-8" style="font-size:12px;">
              <span style="color:var(--ink2);">Cat Supporter</span>
              <strong>41 members</strong>
            </div>
            <div class="progress-bar">
              <div class="progress-fill" style="width:47%;"></div>
            </div>
          </div>

          <div class="plan-dist-item" style="margin-top:20px;">
            <div class="flex-between mb-8" style="font-size:12px;">
              <span style="color:var(--ink2);">Basic Cat Friend</span>
              <strong>24 members</strong>
            </div>
            <div class="progress-bar">
              <div class="progress-fill" style="width:28%; background:var(--g100); border:1px solid var(--g300);"></div>
            </div>
          </div>
        </div>

      </div><!-- /grid-2 -->

      <!-- Members table -->
      <div class="admin-table-card">

        <!-- Table header -->
        <div class="admin-table-header">
          <div>
            <h2 class="admin-card-title">All members</h2>
            <p class="admin-card-sub">87 total · filter and search below</p>
          </div>
          <button class="btn btn--primary btn--sm" id="btn-add-member">+ Add member</button>
        </div>

        <!-- Filter bar -->
        <div class="filter-bar">
          <svg class="filter-bar__icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35"/>
          </svg>
          <input type="text" id="member-search"
                 placeholder="Search by name or email…"
                 oninput="filterMembers()">

          <button class="filter-chip active" id="chip-all"
                  onclick="setFilter('all', this)">All plans</button>
          <button class="filter-chip" id="chip-active"
                  onclick="setFilter('active', this)">Active</button>
          <button class="filter-chip" id="chip-pending"
                  onclick="setFilter('pending', this)">Pending</button>
          <button class="filter-chip" id="chip-expired"
                  onclick="setFilter('expired', this)">Expired</button>
        </div>

        <!-- Table -->
        <table class="data-table members-data-table">
          <thead>
            <tr>
              <th>Member</th>
              <th>Type</th>
              <th>Plan</th>
              <th>Status</th>
              <th>Joined</th>
              <th>Last payment</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="members-tbody">
            <!-- Rows injected by admin.js -->
          </tbody>
        </table>

        <!-- Table footer / pagination -->
        <div class="admin-table-footer">
          <p class="admin-table-count" id="member-count-label">Showing 4 of 87 members</p>
          <div class="pagination" id="pagination">
            <!-- Rendered by admin.js -->
          </div>
        </div>

      </div><!-- /admin-table-card -->

    </main>
  </div><!-- /layout-sidebar -->

  <!-- ── Edit Member Modal ─────────────────────────────────── -->
  <div class="modal-overlay" id="modal-overlay" onclick="closeModal()">
    <div class="modal" onclick="event.stopPropagation()">
      <div class="modal__header">
        <h3 class="modal__title">Edit member</h3>
        <button class="modal__close" onclick="closeModal()">✕</button>
      </div>
      <div class="modal__body">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Full name</label>
            <input class="form-input" type="text" id="modal-name">
          </div>
          <div class="form-group">
            <label class="form-label">Email</label>
            <input class="form-input" type="email" id="modal-email">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Subscription plan</label>
            <select class="form-select" id="modal-plan">
              <option value="basic">Basic Cat Friend</option>
              <option value="supporter">Cat Supporter</option>
              <option value="guardian">Cat Guardian</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Status</label>
            <select class="form-select" id="modal-status">
              <option value="active">Active</option>
              <option value="pending">Pending</option>
              <option value="expired">Expired</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal__footer">
        <button class="btn btn--outline btn--sm" onclick="closeModal()">Cancel</button>
        <button class="btn btn--primary btn--sm" onclick="saveModal()">Save changes</button>
      </div>
    </div>
  </div>

  <script src="../js/main.js"></script>
  <script src="../js/admin.js"></script>

</body>
</html>
