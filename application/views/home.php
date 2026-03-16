<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <!-- SEO Meta Tags -->
  <title><?= htmlspecialchars($site['title']) ?></title>
  <meta name="description" content="<?= htmlspecialchars($site['description']) ?>">
  <meta name="keywords"    content="<?= htmlspecialchars($site['keywords']) ?>">
  <meta name="robots"      content="index, follow">

  <!-- Open Graph -->
  <meta property="og:title"       content="<?= htmlspecialchars($site['title']) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($site['description']) ?>">
  <meta property="og:type"        content="website">
  <meta property="og:url"         content="https://ironsoftware.com/cpp">

  <!-- Twitter Card -->
  <meta name="twitter:card"        content="summary_large_image">
  <meta name="twitter:title"       content="<?= htmlspecialchars($site['title']) ?>">
  <meta name="twitter:description" content="<?= htmlspecialchars($site['description']) ?>">

  <!-- Canonical -->
  <link rel="canonical" href="https://ironsoftware.com/cpp">

  <!-- Preconnect for performance -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://cdn.jsdelivr.net">

  <!-- Google Fonts: Barlow -->
  <link href="https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,400;0,600;0,700;0,800;0,900;1,400&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous">

  <!-- Bootstrap Icons -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
    rel="stylesheet">

  <!-- Custom CSS -->
  <link href="/assets/css/style.css" rel="stylesheet">
</head>

<body>

  <!-- =====================================================================
       NAVIGATION
  ====================================================================== -->
  <header>
    <nav class="site-nav" aria-label="Main navigation">
      <div class="container">
        <div class="navbar navbar-expand-lg">

          <!-- Brand -->
          <a class="navbar-brand" href="/" aria-label="IronSoftware home">
            <!-- Inline SVG brand icon for performance -->
            <svg class="brand-icon" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
              <rect width="20" height="20" rx="3" fill="#e91e8c"/>
              <text x="3" y="14" font-size="9" font-weight="900" fill="white" font-family="Arial">PDF</text>
            </svg>
            <?= htmlspecialchars($nav['brand']) ?>
          </a>

          <!-- Mobile toggle -->
          <button
            class="navbar-toggler ms-auto"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNav"
            aria-controls="mainNav"
            aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>

          <!-- Nav links -->
          <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
              <?php foreach ($nav['links'] as $link): ?>
              <li class="nav-item<?= $link['has_dropdown'] ? ' dropdown' : '' ?>">
                <?php if ($link['has_dropdown']): ?>
                  <a
                    class="nav-link dropdown-toggle"
                    href="<?= htmlspecialchars($link['url']) ?>"
                    role="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <?= htmlspecialchars($link['label']) ?>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-dark">
                    <li><a class="dropdown-item" href="#">IronPDF</a></li>
                    <li><a class="dropdown-item" href="#">IronOCR</a></li>
                    <li><a class="dropdown-item" href="#">IronWord</a></li>
                  </ul>
                <?php else: ?>
                  <a class="nav-link" href="<?= htmlspecialchars($link['url']) ?>">
                    <?= htmlspecialchars($link['label']) ?>
                  </a>
                <?php endif; ?>
              </li>
              <?php endforeach; ?>
            </ul>
          </div><!-- /.navbar-collapse -->

        </div><!-- /.navbar -->
      </div><!-- /.container -->
    </nav>
  </header>

  <main id="main-content">

    <!-- ==================================================================
         HERO SECTION
    =================================================================== -->
    <section class="hero-section" aria-labelledby="hero-title">

      <!-- Decorative geometric ribbons -->
      <div class="hero-ribbons" aria-hidden="true">
        <div class="ribbon ribbon-teal"></div>
        <div class="ribbon ribbon-gold"></div>
        <div class="ribbon ribbon-pink"></div>
      </div>

      <!-- C++ file badge -->
      <div class="cpp-badge" aria-hidden="true">
        <div class="cpp-badge-inner">
          <!-- C++ Logo SVG -->
          <svg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg" aria-label="C++ logo">
            <circle cx="30" cy="30" r="28" fill="#1565c0"/>
            <text x="50%" y="38" text-anchor="middle" font-size="22" font-weight="900" fill="white" font-family="Arial">C++</text>
          </svg>
          <div class="cpp-ext">.CPP</div>
        </div>
      </div>

      <div class="container pb-5">
        <div class="row">
          <div class="col-lg-7 col-md-8">

            <!-- Logo lockup -->
            <div class="hero-logo" role="img" aria-label="IronPDF for C++">
              <svg width="36" height="36" viewBox="0 0 36 36" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <rect width="36" height="36" rx="6" fill="#e91e8c"/>
                <text x="4" y="24" font-size="13" font-weight="900" fill="white" font-family="Arial">PDF</text>
              </svg>
              <span class="hero-logo-text">
                <strong>IRON</strong><span>PDF</span>
                <span class="hero-for ms-2">for C++</span>
              </span>
            </div>

            <!-- Eyebrow -->
            <p class="hero-eyebrow"><?= htmlspecialchars($hero['eyebrow']) ?></p>

            <!-- Main headings -->
            <h1 id="hero-title" class="hero-title"><?= htmlspecialchars($hero['title_line1']) ?></h1>
            <h2 class="hero-subtitle"><?= htmlspecialchars($hero['title_line2']) ?></h2>

            <p class="hero-coming-soon"><?= htmlspecialchars($hero['coming_soon_label']) ?></p>

          </div>
        </div>
      </div>
    </section>

    <!-- ==================================================================
         SIGNUP STRIP
    =================================================================== -->
    <section class="signup-strip" aria-labelledby="signup-heading">
      <div class="container">
        <div class="row">
          <div class="col-lg-7">

            <h2 id="signup-heading" class="signup-heading">
              <?= htmlspecialchars($signup_section['heading']) ?>
            </h2>
            <p class="signup-subheading">
              <?= htmlspecialchars($signup_section['subheading']) ?>
            </p>

            <!-- Signup Form -->
            <form
              id="heroSignupForm"
              class="signup-form-row"
              novalidate
              aria-label="Email signup form">
              <label for="heroEmailInput" class="visually-hidden">Email address</label>
              <input
                type="email"
                id="heroEmailInput"
                name="email"
                class="email-input"
                placeholder="<?= htmlspecialchars($signup_section['placeholder']) ?>"
                autocomplete="email"
                required
                aria-required="true"
                aria-describedby="heroFeedback">
              <button type="submit" class="btn-signup" aria-label="Sign up for early access">
                <?= htmlspecialchars($signup_section['button_text']) ?>
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
              </button>
            </form>

            <div id="heroFeedback" class="form-feedback" role="alert" aria-live="polite"></div>

            <!-- Coming soon tags -->
            <div class="coming-soon-strip" aria-label="Upcoming language support">
              <span class="badge-coming-soon"><?= htmlspecialchars($signup_section['coming_soon_tag']) ?></span>
              <span class="strip-text">
                <?= htmlspecialchars($signup_section['coming_soon_text']) ?>
                <?php foreach ($signup_section['languages'] as $i => $lang): ?>
                  <strong class="lang-highlight"><?= htmlspecialchars($lang) ?></strong><?= ($i < count($signup_section['languages']) - 1) ? ' | ' : '' ?>
                <?php endforeach; ?>
              </span>
            </div>

          </div>
        </div>
      </div>
    </section>

    <!-- ==================================================================
         FEATURES SECTION
    =================================================================== -->
    <section class="features-section" aria-labelledby="features-title">
      <div class="container">

        <!-- Section heading -->
        <div class="text-center mb-2">
          <div class="features-heading-wrap d-inline-flex align-items-center gap-3">
            <h2 id="features-title" class="features-title">
              <?= htmlspecialchars($features_section['heading']) ?>
            </h2>
            <span class="badge-teal" aria-label="Status: Coming soon">
              <?= htmlspecialchars($features_section['badge']) ?>
            </span>
          </div>
        </div>

        <!-- Feature bullets -->
        <div class="features-bullets" role="list" aria-label="Key features">
          <?php foreach ($features_section['features'] as $feat): ?>
          <div class="feature-bullet" role="listitem">
            <span class="bullet-hash" aria-hidden="true">#</span>
            <span><?= htmlspecialchars($feat['text']) ?></span>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- Description text -->
        <div class="features-description">
          <?php foreach ($features_section['description_paragraphs'] as $para): ?>
          <p><?= $para /* Already contains safe HTML <strong> tags from JSON */ ?></p>
          <?php endforeach; ?>
        </div>

      </div>
    </section>

    <!-- ==================================================================
         WHY SECTION
    =================================================================== -->
    <section class="why-section" aria-labelledby="why-title">
      <div class="container">
        <div class="row align-items-center g-5">

          <!-- Icon illustration -->
          <div class="col-lg-4 col-md-5">
            <div class="why-icon-wrap" aria-hidden="true">
              <div class="why-icons-stack d-flex align-items-center">
                <!-- HTML5 box -->
                <div class="icon-html">
                  <span class="num">5</span>
                  <span class="ext-label">.HTML</span>
                </div>
                <!-- Arrow -->
                <div class="icon-arrow mx-1">
                  <i class="bi bi-arrow-right"></i>
                </div>
                <!-- Gear -->
                <div class="icon-gear mx-1">
                  <i class="bi bi-gear-fill"></i>
                </div>
                <!-- Arrow -->
                <div class="icon-arrow mx-1">
                  <i class="bi bi-arrow-right"></i>
                </div>
                <!-- PDF box -->
                <div class="icon-pdf">
                  <svg width="28" height="28" viewBox="0 0 28 28" xmlns="http://www.w3.org/2000/svg" aria-label="PDF icon">
                    <text x="50%" y="68%" text-anchor="middle" font-size="10" font-weight="900" fill="white" font-family="Arial">PDF</text>
                  </svg>
                  <span class="ext-label">.PDF</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Text content -->
          <div class="col-lg-8 col-md-7">
            <h2 id="why-title" class="why-title">
              <?= htmlspecialchars($why_section['heading_plain']) ?>
              <span class="highlight"><?= htmlspecialchars($why_section['heading_highlight']) ?></span>
            </h2>
            <div class="why-body">
              <?php foreach ($why_section['paragraphs'] as $p): ?>
              <p><?= htmlspecialchars($p) ?></p>
              <?php endforeach; ?>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ==================================================================
         EARLY ACCESS SECTION
    =================================================================== -->
    <section class="early-access-section" aria-labelledby="early-access-title">
      <div class="container">

        <h2 id="early-access-title" class="section-heading">
          <?= htmlspecialchars($early_access_section['heading_plain']) ?>
          <span class="highlight"><?= htmlspecialchars($early_access_section['heading_highlight']) ?></span>
        </h2>

        <p class="early-access-description">
          <?= htmlspecialchars($early_access_section['description']) ?>
        </p>

        <!-- Product cards -->
        <div class="product-cards-row" role="list" aria-label="IronPDF product availability">
          <?php foreach ($early_access_section['products'] as $product): ?>
          <article class="product-card" role="listitem">
            <span class="badge-status <?= htmlspecialchars($product['status_type']) ?>">
              # <?= htmlspecialchars($product['status']) ?>
            </span>
            <div>
              <div class="product-card-name"><?= htmlspecialchars($product['name']) ?></div>
              <div class="product-card-platform"><?= htmlspecialchars($product['platform']) ?></div>
            </div>
          </article>
          <?php endforeach; ?>
        </div>

      </div>
    </section>

    <!-- ==================================================================
         BOTTOM SIGNUP SECTION
    =================================================================== -->
    <section class="bottom-signup-section" aria-labelledby="bottom-signup-title">
      <div class="container">

        <h2 id="bottom-signup-title" class="section-heading">
          <?= htmlspecialchars($bottom_signup['heading_plain']) ?>
          <span class="highlight"><?= htmlspecialchars($bottom_signup['heading_highlight']) ?></span>
        </h2>

        <!-- Bottom Signup Form -->
        <form
          id="bottomSignupForm"
          class="bottom-signup-form"
          novalidate
          aria-label="Beta program signup form">
          <label for="bottomEmailInput" class="visually-hidden">Email address</label>
          <input
            type="email"
            id="bottomEmailInput"
            name="email"
            class="email-input"
            placeholder="<?= htmlspecialchars($bottom_signup['placeholder']) ?>"
            autocomplete="email"
            required
            aria-required="true"
            aria-describedby="bottomFeedback">
          <button type="submit" class="btn-signup" aria-label="Sign up for the beta program">
            <?= htmlspecialchars($bottom_signup['button_text']) ?>
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
          </button>
        </form>

        <div id="bottomFeedback" class="form-feedback" role="alert" aria-live="polite"></div>

      </div>
    </section>

  </main><!-- /#main-content -->

  <!-- =====================================================================
       FOOTER (minimal, matches design — no visible footer in Figma)
  ====================================================================== -->
  <footer class="py-4" style="background:#0f0520; border-top: 1px solid rgba(255,255,255,0.05);">
    <div class="container">
      <p class="text-center mb-0" style="font-size:12px; color: #7b6c96;">
        &copy; <?= date('Y') ?> Iron Software. All rights reserved.
        <span class="ms-3">
          <a href="#" style="color:#7b6c96;" aria-label="Privacy Policy">Privacy Policy</a>
          &nbsp;|&nbsp;
          <a href="#" style="color:#7b6c96;" aria-label="Terms of Service">Terms of Service</a>
        </span>
      </p>
    </div>
  </footer>

  <!-- Bootstrap 5 JS Bundle (includes Popper) — deferred for performance -->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc4s9bIOgUxi8T/jzmO7rdLt6GH3CtOqbkDn/jsXgntq"
    crossorigin="anonymous"
    defer></script>

  <!-- Custom JS — deferred -->
  <script src="/assets/js/main.js" defer></script>

</body>
</html>
