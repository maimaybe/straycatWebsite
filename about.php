<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PawsCare Portal — About Us</title>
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
  <div style="background:var(--g900);padding:72px 56px 56px;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-80px;right:-60px;width:360px;height:360px;
         background:rgba(45,145,98,.15);border-radius:50%;filter:blur(70px);pointer-events:none;"></div>
    <div class="reveal" style="position:relative;z-index:2;max-width:620px;">
      <span class="eyebrow eyebrow--light">About PawsCare</span>
      <h1 style="font-family:'Sora',sans-serif;font-size:44px;font-weight:800;
          color:#fff;letter-spacing:-.02em;line-height:1.1;margin-bottom:14px;">
        Our mission to protect<br>Malaysia's stray cats
      </h1>
      <p style="font-size:15px;color:rgba(255,255,255,.6);line-height:1.75;">
        PawsCare was founded by a group of Selangor-based cat lovers who believed that
        every stray cat deserved a fighting chance — through food, healthcare, and community.
      </p>
    </div>
  </div>

  <!-- ── Mission & Values ──────────────────────────────────── -->
  <section class="section">
    <div class="grid-2" style="align-items:center; gap:64px;">
      <div class="reveal-left">
        <span class="eyebrow">Our mission</span>
        <h2 class="section__title">Why PawsCare exists</h2>
        <p class="section__sub" style="margin-bottom:20px;">
          Malaysia has an estimated 3 million stray cats. PawsCare connects willing supporters
          with on-the-ground rescuers through a transparent membership system, ensuring every
          ringgit goes directly to cats in need.
        </p>
        <p class="section__sub">
          Our TNRM (Trap, Neuter, Return, Manage) approach is science-backed and humane —
          reducing the stray population while improving the quality of life for every cat
          in our network.
        </p>
      </div>
      <div class="reveal-right">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
          <div class="card card--hover" style="text-align:center;padding:28px;">
            <div style="font-size:32px;margin-bottom:10px;">🐱</div>
            <div style="font-family:'Sora',sans-serif;font-size:28px;font-weight:800;color:var(--g700);">312</div>
            <div style="font-size:12px;color:var(--ink3);margin-top:4px;">Cats rescued</div>
          </div>
          <div class="card card--hover" style="text-align:center;padding:28px;">
            <div style="font-size:32px;margin-bottom:10px;">💉</div>
            <div style="font-family:'Sora',sans-serif;font-size:28px;font-weight:800;color:var(--g700);">204</div>
            <div style="font-size:12px;color:var(--ink3);margin-top:4px;">Cats neutered</div>
          </div>
          <div class="card card--hover" style="text-align:center;padding:28px;">
            <div style="font-size:32px;margin-bottom:10px;">🤝</div>
            <div style="font-family:'Sora',sans-serif;font-size:28px;font-weight:800;color:var(--g700);">87</div>
            <div style="font-size:12px;color:var(--ink3);margin-top:4px;">Active members</div>
          </div>
          <div class="card card--hover" style="text-align:center;padding:28px;">
            <div style="font-size:32px;margin-bottom:10px;">📍</div>
            <div style="font-family:'Sora',sans-serif;font-size:28px;font-weight:800;color:var(--g700);">5</div>
            <div style="font-size:12px;color:var(--ink3);margin-top:4px;">Districts covered</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ── Team / Staff Directory ────────────────────────────── -->
  <section class="section--surface">
    <div class="section__header--center reveal">
      <span class="eyebrow">Our team</span>
      <h2 class="section__title">Staff &amp; volunteer directory</h2>
      <p class="section__sub">
        Meet the people behind PawsCare — our coordinators, rescuers, and partner vets.
      </p>
    </div>

    <div class="steps-grid">
      <div class="card card--hover reveal reveal-delay-1" style="text-align:center;padding:32px;">
        <div style="width:64px;height:64px;border-radius:50%;background:var(--g700);
             display:flex;align-items:center;justify-content:center;
             font-size:22px;font-weight:800;color:#fff;margin:0 auto 16px;">SR</div>
        <h3 style="font-size:16px;font-weight:700;margin-bottom:4px;">Siti Rahimah</h3>
        <p style="font-size:12px;color:var(--g700);font-weight:600;margin-bottom:12px;">Founder &amp; Coordinator</p>
        <p style="font-size:13px;color:var(--ink3);line-height:1.7;">
          Coordinates all rescue operations across Subang Jaya and Shah Alam.
          Has been rescuing cats since 2018.
        </p>
      </div>

      <div class="card card--hover reveal reveal-delay-2" style="text-align:center;padding:32px;">
        <div style="width:64px;height:64px;border-radius:50%;background:var(--o500);
             display:flex;align-items:center;justify-content:center;
             font-size:22px;font-weight:800;color:#fff;margin:0 auto 16px;">DK</div>
        <h3 style="font-size:16px;font-weight:700;margin-bottom:4px;">Dr. Kavitha</h3>
        <p style="font-size:12px;color:var(--g700);font-weight:600;margin-bottom:12px;">Partner Veterinarian</p>
        <p style="font-size:13px;color:var(--ink3);line-height:1.7;">
          Provides discounted vet services including neutering, vaccinations,
          and post-surgery recovery care for all PawsCare cats.
        </p>
      </div>

      <div class="card card--hover reveal reveal-delay-3" style="text-align:center;padding:32px;">
        <div style="width:64px;height:64px;border-radius:50%;background:#534AB7;
             display:flex;align-items:center;justify-content:center;
             font-size:22px;font-weight:800;color:#fff;margin:0 auto 16px;">HA</div>
        <h3 style="font-size:16px;font-weight:700;margin-bottom:4px;">Hafiz Azman</h3>
        <p style="font-size:12px;color:var(--g700);font-weight:600;margin-bottom:12px;">Volunteer Lead — Klang</p>
        <p style="font-size:13px;color:var(--ink3);line-height:1.7;">
          Manages 12 volunteer feeders across Klang district. Coordinates
          trapping schedules and colony management records.
        </p>
      </div>
    </div>
  </section>

  <!-- ── Approach ───────────────────────────────────────────── -->
  <section class="section--dark">
    <div class="section__header--center reveal">
      <span class="eyebrow eyebrow--light">Our approach</span>
      <h2 class="section__title section__title--light">How TNRM works</h2>
      <p class="section__sub section__sub--light">
        Trap · Neuter · Return · Manage is the globally accepted humane method
        for controlling stray cat populations.
      </p>
    </div>

    <div class="steps-grid">
      <div class="card card--hover reveal reveal-delay-1"
           style="background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.1);">
        <div class="step-card__icon" style="background:rgba(60,232,140,.12);">🪤</div>
        <h3 class="step-card__title" style="color:#fff;">Trap</h3>
        <p class="step-card__desc" style="color:rgba(255,255,255,.55);">
          Trained volunteers humanely trap stray cats using safe cage traps.
          Cats are kept comfortable and stress-free throughout the process.
        </p>
      </div>
      <div class="card card--hover reveal reveal-delay-2"
           style="background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.1);">
        <div class="step-card__icon" style="background:rgba(60,232,140,.12);">💉</div>
        <h3 class="step-card__title" style="color:#fff;">Neuter</h3>
        <p class="step-card__desc" style="color:rgba(255,255,255,.55);">
          Partner vets perform neutering surgery. Cats also receive vaccinations
          and microchipping so we can track them in our directory.
        </p>
      </div>
      <div class="card card--hover reveal reveal-delay-3"
           style="background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.1);">
        <div class="step-card__icon" style="background:rgba(60,232,140,.12);">🏠</div>
        <h3 class="step-card__title" style="color:#fff;">Return &amp; Manage</h3>
        <p class="step-card__desc" style="color:rgba(255,255,255,.55);">
          Cats are returned to their territory and managed by local feeders.
          Members fund the ongoing food, care, and monitoring of each colony.
        </p>
      </div>
    </div>
  </section>

  <!-- ── CTA ───────────────────────────────────────────────── -->
  <section class="section section--center" style="padding:72px 56px;">
    <div class="reveal">
      <h2 class="section__title" style="margin-bottom:12px;">Be part of the solution</h2>
      <p class="section__sub" style="max-width:400px;margin:0 auto 28px;">
        Join PawsCare today and directly support cats in your area.
      </p>
      <a href="auth.php" class="btn btn--hero-primary">Become a member →</a>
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
</body>
</html>