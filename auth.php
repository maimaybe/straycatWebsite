<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PawsCare Portal — Login / Register</title>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/auth.css">
</head>
<body>

  <!-- ── Site Navigation ──────────────────────────────────── -->
  <nav class="site-nav">
    <a href="index.php" class="site-nav__logo">Paws<span>Care</span></a>
    <ul class="site-nav__links">
      <li><a href="index.php">Home</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="cat_directory.php">Our Cats</a></li>
    </ul>
    <div></div>
  </nav>

  <!-- ── Auth Split Layout ─────────────────────────────────── -->
  <div class="auth-page">

    <!-- Left panel -->
    <div class="auth-left">
      <div class="auth-left__orb auth-left__orb--1"></div>
      <div class="auth-left__orb auth-left__orb--2"></div>

      <div class="auth-left__content">
        <!-- Live tag -->
        <div class="hero__tag" style="margin-bottom:28px;">
          <span class="hero__tag-dot"></span>
          Secure member portal
        </div>

        <h2 class="auth-left__heading">
          Your membership,<br><em>their future.</em>
        </h2>
        <p class="auth-left__sub">
          Track every cat you sponsor, manage your subscription, and stay
          updated — all in your personal dashboard.
        </p>

        <div class="auth-feature">
          <div class="auth-feature__icon">🐱</div>
          <div>
            <div class="auth-feature__title">Sponsor cats directly</div>
            <div class="auth-feature__desc">Choose cats from our directory and fund their care</div>
          </div>
        </div>

        <div class="auth-feature">
          <div class="auth-feature__icon">💳</div>
          <div>
            <div class="auth-feature__title">Manage subscriptions</div>
            <div class="auth-feature__desc">View plans, make payments, and track renewals</div>
          </div>
        </div>

        <div class="auth-feature">
          <div class="auth-feature__icon">📋</div>
          <div>
            <div class="auth-feature__title">Update your profile</div>
            <div class="auth-feature__desc">Edit your details and preferences anytime</div>
          </div>
        </div>
      </div>

      <!-- Floating cat -->
      <div class="auth-cat" aria-hidden="true">🐱</div>
    </div>

    <!-- Right panel — form -->
    <div class="auth-right">
      <div class="auth-form-wrap">

        <!-- Tab bar -->
        <div class="auth-tabs">
          <button class="auth-tab active" id="tab-login"
                  onclick="switchTab('login')">Login</button>
          <button class="auth-tab" id="tab-register"
                  onclick="switchTab('register')">Create account</button>
        </div>

        <!-- ── LOGIN FORM ──────────────────────────────────── -->
        <div id="form-login">
          <div class="form-group">
            <label class="form-label" for="login-email">Email address</label>
            <input class="form-input" type="email" id="login-email"
                   name="email" placeholder="you@email.com" autocomplete="email">
          </div>

          <div class="form-group">
            <label class="form-label" for="login-password">Password</label>
            <input class="form-input" type="password" id="login-password"
                   name="password" placeholder="••••••••" autocomplete="current-password">
            <a href="#" class="form-hint" style="text-align:right; color:var(--g500);">
              Forgot password?
            </a>
          </div>

          <button class="btn btn--primary btn--full" id="btn-login">
            Login to my account
          </button>

          <div class="divider">or</div>

          <!-- Admin shortcut (front-end demo only) -->
          <a href="admin_dashboard.php"
             class="btn btn--orange btn--full"
             style="display:flex; text-decoration:none;">
            Continue as admin
          </a>

          <p class="auth-switch">
            No account?
            <a href="#" onclick="switchTab('register'); return false;">Register here →</a>
          </p>
        </div>

        <!-- ── REGISTER FORM ───────────────────────────────── -->
        <div id="form-register" style="display:none;">

          <!-- Member type pills -->
          <div class="form-group">
            <label class="form-label">I am a…</label>
            <div class="type-pills">
              <div class="type-pill selected"
                   onclick="selectMemberType('individual', this)">
                <div class="type-pill__icon">🧑</div>
                <div class="type-pill__label">Individual</div>
              </div>
              <div class="type-pill"
                   onclick="selectMemberType('volunteer', this)">
                <div class="type-pill__icon">🙋</div>
                <div class="type-pill__label">Volunteer</div>
              </div>
              <div class="type-pill"
                   onclick="selectMemberType('corporate', this)">
                <div class="type-pill__icon">🏢</div>
                <div class="type-pill__label">Corporate</div>
              </div>
            </div>
            <!-- Hidden input to carry member_type value -->
            <input type="hidden" id="member-type-input" name="member_type" value="individual">
          </div>

          <!-- Name + Phone -->
          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="reg-name">Full name</label>
              <input class="form-input" type="text" id="reg-name"
                     name="full_name" placeholder="Ahmad Rizal" autocomplete="name">
            </div>
            <div class="form-group">
              <label class="form-label" for="reg-phone">Phone</label>
              <input class="form-input" type="tel" id="reg-phone"
                     name="phone" placeholder="011-1234567" autocomplete="tel">
            </div>
          </div>

          <!-- Email -->
          <div class="form-group">
            <label class="form-label" for="reg-email">Email address</label>
            <input class="form-input" type="email" id="reg-email"
                   name="email" placeholder="you@email.com" autocomplete="email">
          </div>

          <!-- Dynamic extra fields (Corporate / Volunteer only) -->
          <div class="dynamic-fields" id="dynamic-fields">
            <div class="form-group" id="field-company" style="display:none;">
              <label class="form-label" for="reg-company">Company / Organisation name</label>
              <input class="form-input" type="text" id="reg-company"
                     name="company_name" placeholder="e.g. ABC Sdn Bhd">
            </div>
            <div class="form-group" id="field-area" style="display:none;">
              <label class="form-label" for="reg-area">Volunteer area (district)</label>
              <input class="form-input" type="text" id="reg-area"
                     name="volunteer_area" placeholder="e.g. Subang Jaya">
            </div>
          </div>

          <!-- Password -->
          <div class="form-group">
            <label class="form-label" for="reg-password">Password</label>
            <input class="form-input" type="password" id="reg-password"
                   name="password" placeholder="Min. 8 characters" autocomplete="new-password">
          </div>

          <button class="btn btn--primary btn--full" id="btn-register">
            Create account →
          </button>

          <p class="auth-terms">
            By registering you agree to our
            <a href="policy.php">Terms</a> and
            <a href="policy.php">Privacy Policy</a>.
          </p>
        </div>
        <!-- /form-register -->

      </div>
    </div><!-- /auth-right -->

  </div><!-- /auth-page -->

  <!-- ── Scripts ────────────────────────────────────────────── -->
  <script src="../js/main.js"></script>
  <script src="../js/auth.js"></script>

</body>
</html>
