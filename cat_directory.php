<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PawsCare Portal — Cat Directory</title>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/landing.css">
</head>
<body>

  <!-- ── Site Navigation ──────────────────────────────────── -->
  <nav class="site-nav">
    <a href="index.php" class="site-nav__logo">Paws<span>Care</span></a>
    <ul class="site-nav__links">
      <li><a href="index.php">Home</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="cat_directory.php">Our Cats</a></li>
      <li><a href="policy.php">Policy</a></li>
    </ul>
    <div class="site-nav__right">
      <a href="auth.php" class="btn btn--ghost btn--sm">Login</a>
      <a href="auth.php" class="btn btn--primary btn--sm">Join us</a>
    </div>
  </nav>

  <!-- ── Page Header ───────────────────────────────────────── -->
  <div style="background:var(--g900); padding:72px 56px 56px; position:relative; overflow:hidden;">
    <div style="position:absolute;top:-80px;right:-60px;width:360px;height:360px;
         background:rgba(45,145,98,.15);border-radius:50%;filter:blur(70px);pointer-events:none;"></div>
    <div class="reveal" style="position:relative;z-index:2;max-width:600px;">
      <span class="eyebrow eyebrow--light">Cat directory</span>
      <h1 style="font-family:'Sora',sans-serif;font-size:44px;font-weight:800;
          color:#fff;letter-spacing:-.02em;line-height:1.1;margin-bottom:14px;">
        Meet our rescued cats
      </h1>
      <p style="font-size:15px;color:rgba(255,255,255,.6);line-height:1.75;margin-bottom:28px;">
        Every cat here has a story. Browse, learn, and choose one to sponsor —
        your membership directly funds their food, vet care, and neutering.
      </p>
      <div style="display:flex;gap:24px;">
        <div><div style="font-family:'Sora',sans-serif;font-size:26px;font-weight:800;color:#fff;">312</div>
          <div style="font-size:11px;color:rgba(255,255,255,.45);">Cats rescued</div></div>
        <div><div style="font-family:'Sora',sans-serif;font-size:26px;font-weight:800;color:#fff;">204</div>
          <div style="font-size:11px;color:rgba(255,255,255,.45);">Cats neutered</div></div>
        <div><div style="font-family:'Sora',sans-serif;font-size:26px;font-weight:800;color:#fff;">48</div>
          <div style="font-size:11px;color:rgba(255,255,255,.45);">Awaiting sponsors</div></div>
      </div>
    </div>
  </div>

  <!-- ── Filter Bar ────────────────────────────────────────── -->
  <div style="background:var(--white);border-bottom:1px solid var(--border);padding:16px 56px;">
    <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
      <div style="display:flex;align-items:center;gap:8px;flex:1;min-width:200px;
           border:1.5px solid var(--border);border-radius:10px;padding:10px 16px;">
        <svg width="16" height="16" fill="none" stroke="currentColor"
             viewBox="0 0 24 24" style="color:var(--ink3);flex-shrink:0;">
          <circle cx="11" cy="11" r="8"/>
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35"/>
        </svg>
        <input type="text" id="cat-search" placeholder="Search by name or location…"
               style="border:none;outline:none;font-size:14px;color:var(--ink);
                      font-family:'Inter',sans-serif;background:none;width:100%;"
               oninput="filterCats()">
      </div>

      <select class="form-select" id="status-filter" style="width:auto;"
              onchange="filterCats()">
        <option value="">All status</option>
        <option value="needs">Needs sponsor</option>
        <option value="sponsored">Fully sponsored</option>
        <option value="recovering">Recovering</option>
        <option value="adoption">Up for adoption</option>
      </select>

      <select class="form-select" id="location-filter" style="width:auto;"
              onchange="filterCats()">
        <option value="">All locations</option>
        <option>Subang Jaya</option>
        <option>Shah Alam</option>
        <option>Klang</option>
        <option>Petaling Jaya</option>
        <option>Kuala Lumpur</option>
      </select>
    </div>
  </div>

  <!-- ── Cat Grid ──────────────────────────────────────────── -->
  <section class="section--surface">
    <div id="cat-results-label" style="font-size:13px;color:var(--ink3);margin-bottom:20px;">
      Showing 8 cats
    </div>

    <div class="cat-grid" id="cat-grid">
      <!-- Cards injected by JS below -->
    </div>

    <!-- Empty state -->
    <div id="cat-empty" style="display:none;text-align:center;padding:60px 0;">
      <div style="font-size:48px;margin-bottom:16px;">🔍</div>
      <h3 style="font-size:18px;font-weight:600;margin-bottom:8px;">No cats found</h3>
      <p style="color:var(--ink3);font-size:14px;">Try adjusting your filters or search term.</p>
    </div>
  </section>

  <!-- ── CTA ───────────────────────────────────────────────── -->
  <section class="section section--center" style="padding:72px 56px;">
    <div class="reveal">
      <h2 class="section__title" style="margin-bottom:12px;">Want to sponsor a cat?</h2>
      <p class="section__sub" style="max-width:400px;margin:0 auto 28px;">
        Log in or create a free account to sponsor a cat and track their progress.
      </p>
      <div class="flex flex-center gap-12">
        <a href="auth.php" class="btn btn--primary btn--lg">Join PawsCare</a>
        <a href="auth.php" class="btn btn--outline btn--lg">Login</a>
      </div>
    </div>
  </section>

  <!-- ── Footer ─────────────────────────────────────────────── -->
  <footer>
    <div class="footer">
      <div>
        <div class="footer__logo">Paws<span>Care</span></div>
        <p class="footer__desc">Malaysia's stray cat welfare membership portal.</p>
      </div>
      <div>
        <div class="footer__col-title">Quick links</div>
        <a href="about.php"         class="footer__link">About us</a>
        <a href="cat_directory.php" class="footer__link">Cat directory</a>
        <a href="subscription.php"  class="footer__link">Subscription plans</a>
        <a href="policy.php"        class="footer__link">Website policy</a>
      </div>
      <div>
        <div class="footer__col-title">Members</div>
        <a href="auth.php"             class="footer__link">Login</a>
        <a href="auth.php"             class="footer__link">Register</a>
        <a href="member_dashboard.php" class="footer__link">My dashboard</a>
      </div>
      <div>
        <div class="footer__col-title">Contact</div>
        <a href="mailto:pawscare@gmail.com" class="footer__link">pawscare@gmail.com</a>
        <a href="#" class="footer__link">WhatsApp us</a>
      </div>
    </div>
    <div class="footer__bottom">
      <p>© 2025 PawsCare Portal · ICT600 Group Project · UiTM</p>
    </div>
  </footer>

  <script src="../js/main.js"></script>
  <script src="../js/cat_directory.js"></script>

</body>
</html>
