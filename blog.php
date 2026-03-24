<?php
// blog.php - Modern blog listing + single post for PRISMADOT
// This file uses the same header and footer markup as your index.php.
// Place blog.php in the same folder as index.php. Ensure blog.css is next to this file
// and index.css + images used by index.php are present.

$posts = [
    [
        'slug' => 'introducing-prismadot-tech-insights',
        'title' => 'Introducing PRISMADOT Tech Insights',
        'date' => '2025-11-10',
        'author' => 'PRISMADOT Team',
        'author_avatar' => 'images/Final-logo.png',
        'excerpt' => 'Welcome to PRISMADOT Tech Insights — our new blog where we share case studies, engineering tips and digital strategy.',
        'image' => 'images/insights.png',
        'content' => '
            <p>Welcome to the PRISMADOT Tech Insights blog. Here we will share our experiences building web and mobile products, cloud architecture tips, AI experiments, and digital marketing case studies.</p>
            <h3>What to expect</h3>
            <ul>
                <li>Technical tutorials and architecture patterns</li>
                <li>Client case studies and project walk-throughs</li>
                <li>Product design & UX thinking</li>
                <li>Business and marketing insights for digital growth</li>
            </ul>
            <p>If you have topics you would like us to cover, get in touch via the contact form on the site.</p>
        ',
    ],
    [
        'slug' => 'how-we-approach-modern-web-apps',
        'title' => 'How We Approach Modern Web Apps',
        'date' => '2025-10-01',
        'author' => 'Lead Engineer',
        'author_avatar' => 'images/Final-logo.png',
        'excerpt' => 'A short overview of the architecture choices we commonly make when building modern web applications.',
        'image' => 'images/web apps.png',
        'content' => '
            <p>Modern web apps demand a balance of performance, accessibility, and maintainability. We often start with a lightweight, SEO-friendly server-rendered landing with progressive hydration for interactive areas.</p>
            <h3>Typical stack</h3>
            <ol>
                <li>Frontend: React / Vue with component-driven design</li>
                <li>Backend: RESTful API or GraphQL</li>
                <li>Hosting: Cloud services with autoscaling & CDN</li>
            </ol>
            <p>We also prioritize automated testing, CI/CD pipelines, and observability for production systems.</p>
        ',
    ],
    [
        'slug' => 'building-scalable-apis',
        'title' => 'Building Scalable APIs: Best Practices',
        'date' => '2025-09-15',
        'author' => 'Backend Team',
        'author_avatar' => 'images/Final-logo.png',
        'excerpt' => 'Practical patterns and operational tips for designing APIs that scale reliably under load.',
        'image' => 'images/API.png',
        'content' => '
            <p>Designing APIs that scale requires thinking about both architecture and operations. In this article we cover the practical patterns we use at PRISMADOT to build resilient, performant APIs.</p>

            <h3>Key Principles</h3>
            <ul>
                <li><strong>Statelessness:</strong> Keep endpoints stateless so requests can be routed and scaled easily.</li>
                <li><strong>Pagination & Filtering:</strong> Avoid returning huge payloads by supporting cursor or offset-based pagination.</li>
                <li><strong>Rate Limiting:</strong> Protect services and provide fair usage across clients.</li>
                <li><strong>Efficient Data Access:</strong> Use selective fields, caching, and optimized DB queries.</li>
            </ul>

            <h3>Operational Tips</h3>
            <ol>
                <li>Use a robust monitoring and tracing setup (e.g., Prometheus + Grafana, OpenTelemetry).</li>
                <li>Automate deployments with CI/CD and use blue-green or canary releases for safe rollouts.</li>
                <li>Introduce a CDN or edge caching for expensive read-heavy endpoints.</li>
            </ol>

            <p>By combining these design choices with good observability and testing, you can build APIs that handle growth while remaining maintainable.</p>
            <p>If you want, we can create a follow-up post showing a sample Node/Go implementation with benchmarks and caching strategies.</p>
        ',
    ],
];

// helpers
function e($s){ return htmlspecialchars($s, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function find_post($posts, $slug) {
    foreach ($posts as $p) if ($p['slug'] === $slug) return $p;
    return null;
}

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
$post = $slug ? find_post($posts, $slug) : null;
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?php echo $post ? e($post['title']).' - Technology Blog | IT Consulting' : 'IT Technology Blog | Custom Software Development Insights'; ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" type="image/png" href="images/PrismaDot Logo.png" />
  <meta name="description" content="<?php echo $post ? 'PRISMADOT Blog: ' . substr(e($post['excerpt']), 0, 120) . '...' : 'Technology insights on custom software development, IT consulting, cloud solutions, and digital transformation for businesses in Pune.'; ?>" />
  <!-- Google Search Console Verification -->
  <meta name="google-site-verification" content="yC-dUif-40P_XNXApp--135R-foRY1tkkcT6L-g89H4" />
  <!-- Bing Webmaster Verification -->
  <meta name="msvalidate.01" content="4AF3F3FEAE535485DC291D497B480EE2" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
  <!-- Canonical Tag -->
  <link rel="canonical" href="https://prismadot.com/blog.php<?php echo isset($_GET['slug']) ? '?slug=' . urlencode($_GET['slug']) : ''; ?>" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="index.css"><!-- reuse your site styles -->
  <link rel="stylesheet" href="blog.css"><!-- blog specific styles -->
  <style>
    /* small inline fallback if index.css missing */
    .skip-link{position:absolute;left:-9999px}
  </style>

  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
  new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
  j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
  'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
  })(window,document,'script','dataLayer','GTM-MNFWQXVD');</script>
  <!-- End Google Tag Manager -->

  <!-- Google Analytics 4 with Enhanced Tracking -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-NGSC96ZQNR"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-NGSC96ZQNR', {
      'send_page_view': true,
      'anonymize_ip': true,
      'allow_google_signals': true,
      'allow_ad_personalization_signals': true
    });

    // Enhanced ecommerce tracking
    gtag('event', 'page_view', {
      'page_title': document.title,
      'page_location': window.location.href,
      'page_path': window.location.pathname
    });

    // Track scroll depth
    let maxScroll = 0;
    window.addEventListener('scroll', function() {
      let currentScroll = (window.scrollY + window.innerHeight) / document.documentElement.scrollHeight;
      if (currentScroll > maxScroll) {
        maxScroll = currentScroll;
        if (maxScroll >= 0.25 && maxScroll < 0.5) {
          gtag('event', 'scroll', {'percent_scrolled': 25});
        } else if (maxScroll >= 0.5 && maxScroll < 0.75) {
          gtag('event', 'scroll', {'percent_scrolled': 50});
        } else if (maxScroll >= 0.75) {
          gtag('event', 'scroll', {'percent_scrolled': 75});
        }
      }
    });

    // Track link clicks
    document.addEventListener('click', function(e) {
      if (e.target.tagName === 'A' && e.target.href) {
        gtag('event', 'link_click', {
          'link_url': e.target.href,
          'link_text': e.target.textContent,
          'event_category': 'engagement'
        });
      }
    });

    // Track form submissions
    document.addEventListener('submit', function(e) {
      if (e.target && e.target.tagName === 'FORM') {
        gtag('event', 'form_submit', {
          'form_name': e.target.name || e.target.id || 'unknown_form',
          'event_category': 'engagement'
        });
        // Track as conversion
        gtag('event', 'conversion', {
          'value': 1.0,
          'currency': 'USD',
          'conversion_type': 'form_submission'
        });
      }
    });

    // Track phone calls (tel: links)
    document.addEventListener('click', function(e) {
      let target = e.target.closest('a');
      if (target && target.href && target.href.startsWith('tel:')) {
        let phoneNumber = target.href.replace('tel:', '');
        gtag('event', 'phone_call', {
          'phone_number': phoneNumber,
          'event_category': 'conversion'
        });
        // Track as conversion
        gtag('event', 'conversion', {
          'value': 1.0,
          'currency': 'USD',
          'conversion_type': 'phone_call'
        });
      }
    });

    // Track WhatsApp clicks
    document.addEventListener('click', function(e) {
      let target = e.target.closest('a');
      if (target && target.href && (target.href.includes('wa.me') || target.href.includes('whatsapp'))) {
        let phoneNumber = target.href.match(/\d+/g)?.join('') || 'unknown';
        gtag('event', 'whatsapp_click', {
          'phone_number': phoneNumber,
          'event_category': 'conversion'
        });
        // Track as conversion
        gtag('event', 'conversion', {
          'value': 1.0,
          'currency': 'USD',
          'conversion_type': 'whatsapp_inquiry'
        });
      }
    });
  </script>
  <!-- End Google Analytics 4 -->

  <!-- JSON-LD Structured Data for Blog Pages -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "<?php echo $post ? e($post['title']).' - PRISMADOT Technology Blog' : 'PRISMADOT Technology Blog'; ?>",
    "url": "<?php echo 'https://prismadot.com/blog.php' . ($post ? '?slug=' . urlencode($post['slug']) : ''); ?>",
    "publisher": {
      "@type": "Organization",
      "name": "PRISMADOT Technologies",
      "logo": {
        "@type": "ImageObject",
        "url": "https://prismadot.com/images/PrismaDot Logo.png"
      }
    },
    "description": "<?php echo $post ? substr(e($post['excerpt']), 0, 160) : 'PRISMADOT Technology Blog - Insights on custom software development, IT consulting, and digital transformation'; ?>"
  }
  </script>
  <!-- End JSON-LD Structured Data -->

  <!-- Breadcrumb Schema -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
      {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://prismadot.com/"},
      {"@type": "ListItem", "position": 2, "name": "Blog", "item": "https://prismadot.com/blog.php"}<?php echo $post ? ",{\"@type\": \"ListItem\", \"position\": 3, \"name\": \"" . e($post['title']) . "\", \"item\": \"https://prismadot.com/blog.php?slug=" . urlencode($post['slug']) . "\"}" : ''; ?>
    ]
  }
  </script>
  <!-- End Breadcrumb Schema -->

</head>
<body>
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MNFWQXVD"
  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->
  <!-- ===== Navbar (copied from your index.php so header matches exactly) ===== -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="index.php">
        <img src="images/PrismaDot Logo.png" alt="PRISMADOT Logo" height="40" class="me-2">
      </a>
      <!-- Add ARIA labels -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
              data-bs-target="#navbarNav" aria-controls="navbarNav"
              aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php#about">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php#services">Services</a></li>
          <li class="nav-item"><a class="nav-link active" href="blog.php">Blog</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php#contact">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Add skip navigation for accessibility -->
  <a href="#main-content" class="skip-link">Skip to main content</a>

  <!-- ===== Blog Content ===== -->
  <?php if (!$post): ?>
    <header class="blog-hero" style="padding-top:120px;">
      <div class="container text-center">
        <h1 class="display-5 fw-bold">PRISMADOT Blog</h1>
        <p class="lead text-muted mb-4">Technical articles, case studies and digital strategy insights.</p>
      </div>
    </header>

    <main id="main-content" class="container my-5">
      <div class="row g-4">
        <?php foreach ($posts as $p): ?>
          <article class="col-md-6 col-lg-4">
            <div class="card blog-card h-100 shadow-sm border-0">
              <div class="card-img-top card-media">
                <?php if (!empty($p['image'])): ?>
                  <a href="blog.php?slug=<?php echo urlencode($p['slug']); ?>" class="media-link">
                    <img src="<?php echo e($p['image']); ?>" alt="<?php echo e($p['title']); ?>" class="img-fluid media-img" loading="lazy">
                  </a>
                <?php else: ?>
                  <div class="media-placeholder"></div>
                <?php endif; ?>
              </div>

              <div class="card-body d-flex flex-column">
                <div class="meta d-flex align-items-center mb-2">
                  <?php if (!empty($p['author_avatar'])): ?>
                    <img src="<?php echo e($p['author_avatar']); ?>" alt="<?php echo e($p['author']); ?>" class="avatar me-2" loading="lazy">
                  <?php else: ?>
                    <div class="avatar avatar-initial me-2"><?php echo strtoupper(substr($p['author'],0,1)); ?></div>
                  <?php endif; ?>
                  <div class="small text-muted">
                    <?php echo e(date('M j, Y', strtotime($p['date']))); ?> • <?php echo e($p['author']); ?>
                  </div>
                </div>

                <h3 class="h5 card-title"><a class="stretched-link" href="blog.php?slug=<?php echo urlencode($p['slug']); ?>"><?php echo e($p['title']); ?></a></h3>
                <p class="card-text text-muted mb-3"><?php echo e($p['excerpt']); ?></p>

                <div class="mt-auto d-flex justify-content-between align-items-center">
                  <a href="blog.php?slug=<?php echo urlencode($p['slug']); ?>" class="btn btn-sm btn-outline-primary">Read more</a>
                  <div class="read-time small text-muted">3 min read</div>
                </div>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </main>
  <?php else: ?>
    <main id="main-content" class="container my-5" style="padding-top:90px;">
      <article class="single-post mx-auto">
        <div class="post-hero">
          <?php if (!empty($post['image'])): ?>
            <img src="<?php echo e($post['image']); ?>" alt="<?php echo e($post['title']); ?>" class="img-fluid rounded" loading="lazy">
          <?php endif; ?>
        </div>

        <header class="mt-4">
          <h1 class="fw-bold"><?php echo e($post['title']); ?></h1>
          <div class="d-flex align-items-center mt-2 mb-4">
            <?php if (!empty($post['author_avatar'])): ?>
              <img src="<?php echo e($post['author_avatar']); ?>" alt="<?php echo e($post['author']); ?>" class="avatar me-2" loading="lazy">
            <?php else: ?>
              <div class="avatar avatar-initial me-2"><?php echo strtoupper(substr($post['author'],0,1)); ?></div>
            <?php endif; ?>
            <div class="small text-muted">
              By <?php echo e($post['author']); ?> • <?php echo e(date('F j, Y', strtotime($post['date']))); ?> • <span class="ms-2">5 min read</span>
            </div>
          </div>
        </header>

        <div class="post-body">
          <?php echo $post['content']; ?>
        </div>

        <div class="mt-5">
          <a href="blog.php" class="btn btn-outline-secondary">&larr; Back to blog</a>
        </div>
      </article>
    </main>
  <?php endif; ?>

  <!-- ===== Footer (copied from your index.php so footer matches exactly) ===== -->
  <footer class="text-center py-3 bg-light">
    <div class="social-icons mb-2">
      <a href="https://www.instagram.com/prismadot_" target="_blank" class="mx-2">
        <i class="fab fa-instagram"></i>
      </a>
      <a href="www.linkedin.com/in/prismadot-technologies-276590394" target="_blank" class="mx-2">
        <i class="fab fa-linkedin-in"></i>
      </a>
    </div>
  </footer>

  <!-- Bootstrap JS and your existing scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/project-form.js"></script>
  <script src="js/career_form.js"></script>
  <script src="main.js"></script>
</body>
</html>