<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PawsCare Portal — Home</title>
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

  <!-- ── Hero ─────────────────────────────────────────────── -->
  <section class="hero">
    <div class="hero__orb hero__orb--1"></div>
    <div class="hero__orb hero__orb--2"></div>

    <div class="hero__content">

      <!-- Left: copy -->
      <div>
        <div class="hero__tag">
          <span class="hero__tag-dot"></span>
          Malaysia's stray cat welfare network
        </div>

        <h1 class="hero__headline">
          Every stray cat deserves a <em>safe tomorrow</em>
        </h1>

        <p class="hero__sub">
          Join PawsCare to sponsor, track, and support rescued street cats
          across Selangor — one membership at a time.
        </p>

        <div class="hero__btns">
          <a href="auth.php" class="btn btn--hero-primary">Become a member →</a>
          <a href="cat_directory.php" class="btn btn--hero-secondary">Meet our cats</a>
        </div>

        <div class="hero__stats">
          <div>
            <div class="hero__stat-value" id="count-rescued">0</div>
            <div class="hero__stat-label">Cats rescued</div>
          </div>
          <div>
            <div class="hero__stat-value" id="count-members">0</div>
            <div class="hero__stat-label">Active members</div>
          </div>
          <div>
            <div class="hero__stat-value" id="count-neutered">0</div>
            <div class="hero__stat-label">Cats neutered</div>
          </div>
        </div>
      </div>

      <!-- Right: floating cat cards -->
      <div class="hero__cards">
        <div class="hero-cat-card">
          <span class="hero-cat-card__emoji">🐱</span>
          <div class="hero-cat-card__name">Mochi</div>
          <div class="hero-cat-card__status">8 months · Subang Jaya</div>
          <div class="hero-cat-card__bar">
            <div class="hero-cat-card__fill" style="width:30%"></div>
          </div>
          <div class="hero-cat-card__goal">Sponsor goal 30%</div>
        </div>

        <div class="hero-cat-card">
          <span class="hero-cat-card__emoji">🐈</span>
          <div class="hero-cat-card__name">Teh Tarik</div>
          <div class="hero-cat-card__status">2 years · Shah Alam</div>
          <div class="hero-cat-card__bar">
            <div class="hero-cat-card__fill" style="width:100%"></div>
          </div>
          <div class="hero-cat-card__goal hero-cat-card__goal--full">Fully sponsored ✓</div>
        </div>

        <div class="hero-cat-card">
          <span class="hero-cat-card__emoji">🐱</span>
          <div class="hero-cat-card__name">Ginger</div>
          <div class="hero-cat-card__status">1 year · Klang</div>
          <div class="hero-cat-card__bar">
            <div class="hero-cat-card__fill" style="width:65%"></div>
          </div>
          <div class="hero-cat-card__goal">Sponsor goal 65%</div>
        </div>

        <div class="hero-cat-card">
          <span class="hero-cat-card__emoji">🐈‍⬛</span>
          <div class="hero-cat-card__name">Hitam</div>
          <div class="hero-cat-card__status">3 years · PJ</div>
          <div class="hero-cat-card__bar">
            <div class="hero-cat-card__fill" style="width:10%"></div>
          </div>
          <div class="hero-cat-card__goal">Needs your help!</div>
        </div>
      </div><!-- /hero__cards -->

    </div><!-- /hero__content -->
  </section><!-- /hero -->

  <!-- ── Marquee Strip ─────────────────────────────────────── -->
  <div class="marquee-strip" aria-hidden="true">
    <div class="marquee__inner">
      <span>312 cats rescued</span><span class="marquee__dot">✦</span>
      <span>87 active members</span><span class="marquee__dot">✦</span>
      <span>204 cats neutered</span><span class="marquee__dot">✦</span>
      <span>Selangor · KL · Negeri Sembilan</span><span class="marquee__dot">✦</span>
      <span>Trap · Neuter · Return · Manage</span><span class="marquee__dot">✦</span>
      <!-- duplicate for seamless loop -->
      <span>312 cats rescued</span><span class="marquee__dot">✦</span>
      <span>87 active members</span><span class="marquee__dot">✦</span>
      <span>204 cats neutered</span><span class="marquee__dot">✦</span>
      <span>Selangor · KL · Negeri Sembilan</span><span class="marquee__dot">✦</span>
      <span>Trap · Neuter · Return · Manage</span><span class="marquee__dot">✦</span>
    </div>
  </div>

  <!-- ── How It Works ──────────────────────────────────────── -->
  <section class="section">
    <div class="section__header--center reveal">
      <span class="eyebrow">How it works</span>
      <h2 class="section__title">Three steps to make a difference</h2>
      <p class="section__sub">
        No complicated process. Register, choose a plan, and start
        helping cats who need it most.
      </p>
    </div>

    <div class="steps-grid">
      <div class="step-card reveal reveal-delay-1">
        <div class="step-card__num">01</div>
        <div class="step-card__icon">🔐</div>
        <h3 class="step-card__title">Register &amp; pick a plan</h3>
        <p class="step-card__desc">
          Sign up as Individual, Volunteer, or Corporate member.
          Each type has its own form and set of privileges.
        </p>
      </div>

      <div class="step-card reveal reveal-delay-2">
        <div class="step-card__num">02</div>
        <div class="step-card__icon">🐱</div>
        <h3 class="step-card__title">Sponsor a cat</h3>
        <p class="step-card__desc">
          Browse our directory and choose a cat to support.
          Your membership covers food, vet visits, and neutering.
        </p>
      </div>

      <div class="step-card reveal reveal-delay-3">
        <div class="step-card__num">03</div>
        <div class="step-card__icon">📊</div>
        <h3 class="step-card__title">Track their progress</h3>
        <p class="step-card__desc">
          Log in anytime to see updates on your cats, renewal dates,
          and a full history of your contributions.
        </p>
      </div>
    </div>
  </section>

  <!-- ── Cat Directory Preview ─────────────────────────────── -->
  <section class="section--surface">
    <div class="section-top-row reveal">
      <div>
        <span class="eyebrow">Cat directory</span>
        <h2 class="section__title">Cats looking for sponsors</h2>
      </div>
      <a href="cat_directory.php" class="btn btn--outline btn--sm">View all 312 cats →</a>
    </div>

    <div class="cat-grid">
      <div class="cat-card reveal reveal-delay-1">
        <div class="cat-card__img" style="background:#EAF7F0;">
          <span class="cat-card__emoji">🐱</span>
        </div>
        <div class="cat-card__body">
          <div class="cat-card__name">Mochi</div>
          <div class="cat-card__meta">Tabby · 8 months · Subang Jaya</div>
          <span class="badge badge--orange">Needs sponsor</span>
          <div class="progress-wrap" style="margin-top:10px;">
            <div class="progress-labels">
              <span>Sponsor goal</span><span>30%</span>
            </div>
            <div class="progress-bar">
              <div class="progress-fill" style="width:30%"></div>
            </div>
          </div>
        </div>
      </div>

      <div class="cat-card reveal reveal-delay-2">
        <div class="cat-card__img" style="background:#FDE8D8;">
          <span class="cat-card__emoji">🐈</span>
        </div>
        <div class="cat-card__body">
          <div class="cat-card__name">Teh Tarik</div>
          <div class="cat-card__meta">Orange · 2 years · Shah Alam</div>
          <span class="badge badge--green">Fully sponsored</span>
          <div class="progress-wrap" style="margin-top:10px;">
            <div class="progress-labels">
              <span>Sponsor goal</span><span>100%</span>
            </div>
            <div class="progress-bar">
              <div class="progress-fill" style="width:100%"></div>
            </div>
          </div>
        </div>
      </div>

      <div class="cat-card reveal reveal-delay-3">
        <div class="cat-card__img" style="background:#F0F0EC;">
          <span class="cat-card__emoji">🐱</span>
        </div>
        <div class="cat-card__body">
          <div class="cat-card__name">Kopi</div>
          <div class="cat-card__meta">Mixed · 1 year · Klang</div>
          <span class="badge badge--orange">Needs sponsor</span>
          <div class="progress-wrap" style="margin-top:10px;">
            <div class="progress-labels">
              <span>Sponsor goal</span><span>65%</span>
            </div>
            <div class="progress-bar">
              <div class="progress-fill" style="width:65%"></div>
            </div>
          </div>
        </div>
      </div>

      <div class="cat-card reveal reveal-delay-4">
        <div class="cat-card__img" style="background:#EAF7F0;">
          <span class="cat-card__emoji">🐈‍⬛</span>
        </div>
        <div class="cat-card__body">
          <div class="cat-card__name">Hitam</div>
          <div class="cat-card__meta">Black · 3 years · PJ</div>
          <span class="badge badge--gray">Recovering</span>
          <div class="progress-wrap" style="margin-top:10px;">
            <div class="progress-labels">
              <span>Sponsor goal</span><span>10%</span>
            </div>
            <div class="progress-bar">
              <div class="progress-fill" style="width:10%"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ── Testimonials ──────────────────────────────────────── -->
  <section class="section--dark">
    <div class="section__header--center reveal">
      <span class="eyebrow eyebrow--light">Member stories</span>
      <h2 class="section__title section__title--light">Why people join PawsCare</h2>
    </div>

    <div class="testimonial-grid">
      <div class="testimonial-card reveal reveal-delay-1">
        <p class="testimonial-card__quote">
          "I've always wanted to help stray cats but didn't know how.
          PawsCare makes it so easy — I sponsor Mochi and get monthly
          updates. It feels personal."
        </p>
        <div class="testimonial-card__author">
          <div class="testimonial-card__avatar">😊</div>
          <div>
            <div class="testimonial-card__name">Siti Nabilah</div>
            <div class="testimonial-card__role">Cat Supporter · Volunteer member</div>
          </div>
        </div>
      </div>

      <div class="testimonial-card reveal reveal-delay-2">
        <p class="testimonial-card__quote">
          "Our company sponsors 5 cats under the Guardian plan.
          The admin dashboard makes it easy to track payments and
          share reports with our CSR team."
        </p>
        <div class="testimonial-card__author">
          <div class="testimonial-card__avatar">🧑‍💼</div>
          <div>
            <div class="testimonial-card__name">Raj Kumar</div>
            <div class="testimonial-card__role">Corporate member · ABC Sdn Bhd</div>
          </div>
        </div>
      </div>

      <div class="testimonial-card reveal reveal-delay-3">
        <p class="testimonial-card__quote">
          "As a weekend feeder in Subang, PawsCare gives me a proper
          record of every cat I manage. The directory is incredibly
          useful for coordination."
        </p>
        <div class="testimonial-card__author">
          <div class="testimonial-card__avatar">🙋‍♀️</div>
          <div>
            <div class="testimonial-card__name">Mei Ling</div>
            <div class="testimonial-card__role">Volunteer · Cat Guardian plan</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ── CTA Section ────────────────────────────────────────── -->
  <section class="section section--center">
    <div class="reveal">
      <div class="cta-cat-bounce">🐱</div>
      <h2 class="section__title" style="font-size:42px; margin-bottom:16px;">A cat is waiting for you</h2>
      <p class="section__sub" style="max-width:420px; margin:0 auto 36px;">
        Join 87 members already making a difference. Plans from just RM10/month.
      </p>
      <div class="flex flex-center gap-12">
        <a href="auth.php" class="btn btn--hero-primary">Start your membership</a>
        <a href="subscription.php" class="btn btn--outline btn--lg">View plans</a>
      </div>
    </div>
  </section>

  <!-- ── Footer ─────────────────────────────────────────────── -->
  <footer>
    <div class="footer">
      <div>
        <div class="footer__logo">Paws<span>Care</span></div>
        <p class="footer__desc">
          Malaysia's stray cat welfare membership portal. Connecting
          cat lovers with the cats who need them most, across Selangor
          and beyond.
        </p>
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
        <a href="member_dashboard.php" class="footer__link">Payment history</a>
      </div>
      <div>
        <div class="footer__col-title">Contact</div>
        <a href="mailto:pawscare@gmail.com" class="footer__link">pawscare@gmail.com</a>
        <a href="#" class="footer__link">WhatsApp us</a>
        <a href="#" class="footer__link">Instagram</a>
        <a href="#" class="footer__link">Facebook</a>
      </div>
    </div>

    <div class="footer__bottom">
      <p>© 2025 PawsCare Portal · ICT600 Group Project · UiTM</p>
      <p>Built with CodeIgniter · MySQL · Selangor, Malaysia</p>
    </div>
  </footer>

  <!-- ── Scripts ────────────────────────────────────────────── -->
  <script src="../js/main.js"></script>
  <script src="../js/index.js"></script>

</body>
</html>
