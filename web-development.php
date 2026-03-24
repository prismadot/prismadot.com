<?php
// web-development.php - Web Development Services Page
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Web Development Company In Pune | Custom Web Solutions | PRISMADOT</title>

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="images/PrismaDot Logo.png" />

  <!-- SEO Meta -->
  <meta name="description" content="PRISMADOT - Leading web development company in Pune offering custom web applications, responsive design, and enterprise solutions. Expert web developers for scalable web solutions." />
  <meta name="keywords" content="web development company, web development services, custom web development, web application development, responsive web design, enterprise web solutions, web development pune" />
  <meta name="author" content="PRISMADOT Technologies Pvt. Ltd.">
  <meta name="robots" content="index, follow">

  <!-- Open Graph -->
  <meta property="og:title" content="Web Development Company - PRISMADOT Technologies" />
  <meta property="og:description" content="Hire expert web developers for custom web applications and responsive websites." />
  <meta property="og:image" content="images/PrismaDot Logo.png" />
  <meta property="og:url" content="https://prismadot.com/web-development.php" />
  <meta property="og:type" content="website" />

  <!-- Google Search Console Verification -->
  <meta name="google-site-verification" content="yC-dUif-40P_XNXApp--135R-foRY1tkkcT6L-g89H4" />

  <!-- Bing Webmaster Verification -->
  <meta name="msvalidate.01" content="4AF3F3FEAE535485DC291D497B480EE2" />

  <!-- Canonical Tag -->
  <link rel="canonical" href="https://prismadot.com/web-development.php" />

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="index.css">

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
        gtag('event', 'conversion', {
          'value': 1.0,
          'currency': 'USD',
          'conversion_type': 'form_submission'
        });
      }
    });
  </script>
  <!-- End Google Analytics 4 -->

  <!-- JSON-LD Structured Data for Service Page -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "LocalBusiness",
    "name": "PRISMADOT - Web Development Company",
    "url": "https://prismadot.com/web-development.php",
    "image": "https://prismadot.com/images/PrismaDot Logo.png",
    "description": "Expert web development company offering custom web applications, responsive design, and enterprise solutions.",
    "areaServed": "Pune",
    "service": {
      "@type": "Service",
      "name": "Web Development Services",
      "description": "Custom web application development, responsive web design, enterprise web solutions"
    },
    "priceRange": "$$$$",
    "contactPoint": {
      "@type": "ContactPoint",
      "contactType": "Customer Service",
      "telephone": "+91-9623048308"
    }
  }
  </script>
  <!-- End JSON-LD -->

  <!-- Breadcrumb Schema -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
      {
        "@type": "ListItem",
        "position": 1,
        "name": "Home",
        "item": "https://prismadot.com/"
      },
      {
        "@type": "ListItem",
        "position": 2,
        "name": "Web Development Services",
        "item": "https://prismadot.com/web-development.php"
      }
    ]
  }
  </script>
  <!-- End Breadcrumb Schema -->

  <!-- FAQ Schema -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
      {
        "@type": "Question",
        "name": "What web development services does PRISMADOT offer?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "We offer comprehensive web development services including custom web applications, responsive design, e-commerce solutions, CMS integration, and enterprise web platforms using modern frameworks like React, Angular, Vue.js, and PHP."
        }
      },
      {
        "@type": "Question",
        "name": "How much does custom web development cost?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Web development costs vary based on project complexity, features, timeline, and team requirements. We provide customized quotes after discussing your specific needs. Contact us for a free consultation."
        }
      },
      {
        "@type": "Question",
        "name": "How long does a web development project take?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Project timeline depends on scope and complexity. Simple websites take 4-6 weeks, while complex applications may take 3-6 months. We provide detailed timelines during the planning phase."
        }
      },
      {
        "@type": "Question",
        "name": "Does PRISMADOT provide ongoing web maintenance and support?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, we offer comprehensive web maintenance and support services including updates, security patches, performance optimization, and technical support to keep your web applications running smoothly."
        }
      }
    ]
  }
  </script>
  <!-- End FAQ Schema -->

</head>
<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MNFWQXVD"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

  <!-- ===== Navbar ===== -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="index.php">
        <img src="images/PrismaDot Logo.png" alt="PRISMADOT Logo" height="40" class="me-2">
      </a>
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
          <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php#contact">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Skip Navigation Link -->
  <a href="#main-content" class="skip-link">Skip to main content</a>

  <!-- ===== Service Hero Section ===== -->
  <section class="py-5 mt-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
    <div class="container text-center">
      <h1 class="display-4 fw-bold mb-4">
        Expert Web Development Company<br>
        <span style="font-size: 0.8em;">Custom Web Solutions for Your Business</span>
      </h1>
      <p class="lead mb-4">
        PRISMADOT delivers responsive, scalable, and high-performance web applications 
        tailored to your business needs. From startups to enterprises, we build web solutions 
        that drive growth and engagement.
      </p>
      <a href="#contact" class="btn btn-light btn-lg">Get Your Free Web Development Consultation</a>
    </div>
  </section>

  <!-- ===== Main Content ===== -->
  <main id="main-content" class="container py-5">

    <!-- ===== Web Development Services ===== -->
    <section class="py-5">
      <h2 class="mb-4 text-center">Our Web Development Services</h2>
      <div class="row g-4">

        <!-- Custom Web Applications -->
        <div class="col-md-6">
          <div class="card h-100 shadow-sm border-0">
            <div class="card-body">
              <h3 class="card-title text-primary mb-3">Custom Web Applications</h3>
              <p>
                Build powerful, scalable web applications tailored to your unique business requirements. 
                Our expert web developers use modern frameworks and technologies to create applications 
                that deliver value and drive business results.
              </p>
              <ul>
                <li>Full-stack web application development</li>
                <li>Progressive Web App (PWA) solutions</li>
                <li>Cloud-based web platforms</li>
                <li>API development & integration</li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Responsive Web Design -->
        <div class="col-md-6">
          <div class="card h-100 shadow-sm border-0">
            <div class="card-body">
              <h3 class="card-title text-primary mb-3">Responsive Web Design</h3>
              <p>
                Create engaging, user-friendly websites that work flawlessly across all devices. 
                Our responsive web design ensures your site provides an excellent experience 
                whether accessed on desktop, tablet, or mobile devices.
              </p>
              <ul>
                <li>Mobile-first responsive design</li>
                <li>UI/UX design excellence</li>
                <li>Performance optimization</li>
                <li>Accessibility compliance (WCAG)</li>
              </ul>
            </div>
          </div>
        </div>

        <!-- E-Commerce Web Solutions -->
        <div class="col-md-6">
          <div class="card h-100 shadow-sm border-0">
            <div class="card-body">
              <h3 class="card-title text-primary mb-3">E-Commerce Web Solutions</h3>
              <p>
                Launch or upgrade your online store with custom e-commerce web development. 
                We build secure, conversion-optimized e-commerce platforms that drive sales 
                and create seamless shopping experiences.
              </p>
              <ul>
                <li>Custom e-commerce platform development</li>
                <li>Shopping cart & payment integration</li>
                <li>Inventory management systems</li>
                <li>Multi-channel selling solutions</li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Web Maintenance & Support -->
        <div class="col-md-6">
          <div class="card h-100 shadow-sm border-0">
            <div class="card-body">
              <h3 class="card-title text-primary mb-3">Web Maintenance & Support</h3>
              <p>
                Keep your web applications running smoothly with our comprehensive maintenance 
                and support services. From security updates to performance optimization, 
                we ensure your web solution remains secure and efficient.
              </p>
              <ul>
                <li>Ongoing maintenance & updates</li>
                <li>Security monitoring & patches</li>
                <li>Performance optimization</li>
                <li>24/7 technical support</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== Web Development Process ===== -->
    <section class="py-5 bg-light">
      <div class="container">
        <h2 class="mb-4 text-center">Our Web Development Process</h2>
        <div class="row text-center">
          <div class="col-md-4 mb-4">
            <div class="mb-3"><i class="fas fa-lightbulb fa-3x text-primary"></i></div>
            <h4>1. Discovery & Planning</h4>
            <p>We understand your requirements, target audience, and business goals to plan the perfect web solution.</p>
          </div>
          <div class="col-md-4 mb-4">
            <div class="mb-3"><i class="fas fa-code fa-3x text-primary"></i></div>
            <h4>2. Design & Development</h4>
            <p>Our web developers build responsive, scalable web applications using best practices and modern technologies.</p>
          </div>
          <div class="col-md-4 mb-4">
            <div class="mb-3"><i class="fas fa-check-circle fa-3x text-primary"></i></div>
            <h4>3. Testing & Deployment</h4>
            <p>Rigorous testing ensures quality and reliability. We deploy your web solution and provide ongoing support.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== Why Choose PRISMADOT ===== -->
    <section class="py-5">
      <div class="container">
        <h2 class="mb-4 text-center">Why Choose PRISMADOT for Web Development?</h2>
        <div class="row">
          <div class="col-md-6">
            <ul class="list-unstyled">
              <li class="mb-3"><i class="fas fa-check text-success me-2"></i> <strong>Expert Web Developers</strong> - Team of experienced developers with proven track record</li>
              <li class="mb-3"><i class="fas fa-check text-success me-2"></i> <strong>Custom Solutions</strong> - Tailored web applications built specifically for your business</li>
              <li class="mb-3"><i class="fas fa-check text-success me-2"></i> <strong>Latest Technologies</strong> - React, Vue, Angular, Node.js, Python, and more</li>
              <li class="mb-3"><i class="fas fa-check text-success me-2"></i> <strong>Scalable Architecture</strong> - Build web solutions that grow with your business</li>
            </ul>
          </div>
          <div class="col-md-6">
            <ul class="list-unstyled">
              <li class="mb-3"><i class="fas fa-check text-success me-2"></i> <strong>Performance Focused</strong> - Fast-loading, optimized web applications</li>
              <li class="mb-3"><i class="fas fa-check text-success me-2"></i> <strong>Security First</strong> - Enterprise-grade security and data protection</li>
              <li class="mb-3"><i class="fas fa-check text-success me-2"></i> <strong>Transparent Process</strong> - Regular updates and clear communication</li>
              <li class="mb-3"><i class="fas fa-check text-success me-2"></i> <strong>Ongoing Support</strong> - Maintenance, updates, and 24/7 technical support</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== CTA Section ===== -->
    <section class="py-5 bg-primary text-white text-center">
      <h2 class="mb-4">Ready to Transform Your Web Presence?</h2>
      <p class="lead mb-4">Let's discuss your web development project and how PRISMADOT can help you build a powerful web solution.</p>
      <a href="index.php#contact" class="btn btn-light btn-lg">Schedule Free Consultation</a>
    </section>

  </main>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
