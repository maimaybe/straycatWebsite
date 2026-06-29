<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PawsCare Portal — My Profile</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="layout-sidebar">

  <!-- ── Sidebar ────────────────────────────────────────────── -->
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
    <a href="member_profile.php" class="sidebar__item active">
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
             M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
      </svg>
      Payments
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
          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
      </svg>
      Logout
    </a>
  </aside>

  <!-- ── Main ───────────────────────────────────────────────── -->
  <main class="main-content">

    <div class="page-header">
      <div>
        <h1 class="page-header__title">My profile</h1>
        <p class="page-header__sub">View and update your personal information</p>
      </div>
    </div>

    <!-- Profile card -->
    <div class="grid-2" style="align-items:start;">

      <!-- Avatar + plan summary -->
      <div class="card" style="text-align:center; padding:40px 24px;">
        <div style="width:80px; height:80px; border-radius:50%; background:var(--g700);
             display:flex; align-items:center; justify-content:center;
             font-size:28px; font-weight:800; color:#fff; margin:0 auto 16px;">
          AR
        </div>
        <h2 style="font-size:18px; font-weight:700; margin-bottom:4px;">Ahmad Rizal</h2>
        <p style="font-size:13px; color:var(--ink3); margin-bottom:16px;">Individual member</p>
        <span class="badge badge--green" style="font-size:12px; padding:5px 14px;">Cat Supporter · Active</span>

        <div style="margin-top:28px; padding-top:20px; border-top:1px solid var(--border);">
          <div style="display:flex; justify-content:space-between; font-size:13px;
               color:var(--ink3); margin-bottom:10px;">
            <span>Member since</span><strong style="color:var(--ink);">1 Feb 2025</strong>
          </div>
          <div style="display:flex; justify-content:space-between; font-size:13px;
               color:var(--ink3); margin-bottom:10px;">
            <span>Renewal date</span><strong style="color:var(--ink);">1 Aug 2025</strong>
          </div>
          <div style="display:flex; justify-content:space-between; font-size:13px; color:var(--ink3);">
            <span>Cats sponsored</span><strong style="color:var(--ink);">2</strong>
          </div>
        </div>

        <a href="subscription.php"
           class="btn btn--outline btn--full" style="margin-top:24px; text-decoration:none; display:flex;">
          Manage subscription
        </a>
      </div>

      <!-- Edit form -->
      <div class="card">
        <h3 style="font-size:15px; font-weight:600; margin-bottom:4px;">Personal information</h3>
        <p style="font-size:12px; color:var(--ink3); margin-bottom:24px;">
          Update your details below and click Save.
        </p>

        <form id="profile-form" onsubmit="saveProfile(event)">
          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="prof-name">Full name</label>
              <input class="form-input" type="text" id="prof-name"
                     name="full_name" value="Ahmad Rizal" autocomplete="name">
            </div>
            <div class="form-group">
              <label class="form-label" for="prof-phone">Phone number</label>
              <input class="form-input" type="tel" id="prof-phone"
                     name="phone" value="011-23456789" autocomplete="tel">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="prof-email">Email address</label>
            <input class="form-input" type="email" id="prof-email"
                   name="email" value="ahmad@gmail.com" autocomplete="email">
          </div>

          <div class="form-group">
            <label class="form-label" for="prof-address">Home address</label>
            <textarea class="form-input form-textarea" id="prof-address"
                      name="address" rows="2">No. 12, Jalan PJS 11/28, Bandar Sunway, 47500 Subang Jaya, Selangor</textarea>
          </div>

          <div class="form-group">
            <label class="form-label" for="prof-type">Member type</label>
            <select class="form-select" id="prof-type" name="member_type" disabled>
              <option value="individual" selected>Individual (cat lover / adopter)</option>
              <option value="volunteer">Volunteer (rescuer / feeder)</option>
              <option value="corporate">Corporate (NGO / sponsor)</option>
            </select>
            <p class="form-hint">Contact admin to change your member type.</p>
          </div>

          <div style="border-top:1px solid var(--border); margin:24px 0; padding-top:24px;">
            <h3 style="font-size:15px; font-weight:600; margin-bottom:4px;">Change password</h3>
            <p style="font-size:12px; color:var(--ink3); margin-bottom:20px;">
              Leave blank to keep your current password.
            </p>

            <div class="form-group">
              <label class="form-label" for="prof-current-pw">Current password</label>
              <input class="form-input" type="password" id="prof-current-pw"
                     name="current_password" placeholder="Enter current password">
            </div>
            <div class="form-row">
              <div class="form-group">
                <label class="form-label" for="prof-new-pw">New password</label>
                <input class="form-input" type="password" id="prof-new-pw"
                       name="new_password" placeholder="Min. 8 characters">
              </div>
              <div class="form-group">
                <label class="form-label" for="prof-confirm-pw">Confirm password</label>
                <input class="form-input" type="password" id="prof-confirm-pw"
                       name="confirm_password" placeholder="Repeat new password">
              </div>
            </div>
          </div>

          <div class="flex gap-12" style="justify-content:flex-end;">
            <button type="button" class="btn btn--outline btn--sm" onclick="resetProfile()">
              Cancel
            </button>
            <button type="submit" class="btn btn--primary btn--sm">
              Save changes
            </button>
          </div>
        </form>

        <!-- Success message (hidden by default) -->
        <div id="profile-success" style="display:none; margin-top:16px;"
             class="alert alert--warning" style="background:var(--g50); border-color:var(--g100); color:var(--g700);">
          ✅ Profile updated successfully.
        </div>
      </div>

    </div><!-- /grid-2 -->
  </main>
</div>

<script src="../js/main.js"></script>
<script src="../js/member_profile.js"></script>


</body>
</html>
