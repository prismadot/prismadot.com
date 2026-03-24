6<?php
// index.php — PRISMADOT Technologies Pvt. Ltd.
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PRISMADOT Technologies | IT Consulting & Custom Software Development Pune</title>

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="images/PrismaDot Logo.png" />

  <!-- SEO Meta -->
  <meta name="description" content="PRISMADOT Technologies Pune - Professional IT consulting, custom software development, IT staffing solutions, and technology services. Expert development team for web, mobile, and cloud solutions." />
  <meta name="keywords" content="IT consulting Pune, custom software development, hire IT developers Pune, IT staffing solutions, web development company, cloud services, digital marketing, PRISMADOT technologies" />
  <meta name="author" content="PRISMADOT Technologies Pvt. Ltd.">
  <meta name="robots" content="index, follow">

  <!-- Open Graph -->
  <meta property="og:title" content="PRISMADOT Technologies Pvt. Ltd." />
  <meta property="og:description" content="Empowering businesses with innovative IT and digital solutions." />
  <meta property="og:image" content="images/PrismaDot Logo.png" />
  <meta property="og:url" content="https://prismadot.com/" />
  <meta property="og:type" content="website" />

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="PRISMADOT Technologies Pvt. Ltd." />
  <meta name="twitter:description" content="Innovative digital & IT solutions for business growth." />
  <meta name="twitter:image" content="images/PrismaDot Logo.png" />

  <!-- Google Search Console Verification -->
  <meta name="google-site-verification" content="yC-dUif-40P_XNXApp--135R-foRY1tkkcT6L-g89H4" />

  <!-- Bing Webmaster Verification -->
  <meta name="msvalidate.01" content="4AF3F3FEAE535485DC291D497B480EE2" />

  <!-- Canonical Tag -->
  <link rel="canonical" href="https://prismadot.com/" />

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="index.css">
  <!-- Hero Animation CSS -->
  <style>
  .hero-content h1 span {
    display: inline-block;
    animation: floatText 3s ease-in-out infinite alternate;
  }

  @keyframes floatText {
    0% { transform: translateY(0px); }
    100% { transform: translateY(-10px); }
  }
  </style>
<link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
/>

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

<!-- JSON-LD Structured Data for Organization & Local Business -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": ["Organization", "LocalBusiness", "ProfessionalService"],
  "name": "PRISMADOT Technologies",
  "url": "https://prismadot.com",
  "logo": "https://prismadot.com/images/PrismaDot Logo.png",
  "description": "Professional IT consulting, custom software development, and IT staffing solutions in Pune",
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "Pune",
    "addressRegion": "Maharashtra",
    "addressCountry": "IN"
  },
  "contactPoint": {
    "@type": "ContactPoint",
    "contactType": "Customer Service",
    "telephone": "+91-9623048308"
  },
  "sameAs": [
    "https://www.facebook.com/prismadot",
    "https://www.linkedin.com/company/prismadot",
    "https://twitter.com/prismadot"
  ],
  "areaServed": [{
    "@type": "City",
    "name": "Pune"
  }, {
    "@type": "City",
    "name": "India"
  }],
  "service": [
    {
      "@type": "Service",
      "name": "Custom Software Development",
      "description": "Bespoke software solutions tailored to business needs"
    },
    {
      "@type": "Service",
      "name": "Web Development",
      "description": "High-performance web applications and websites"
    },
    {
      "@type": "Service",
      "name": "Mobile App Development",
      "description": "Native and cross-platform mobile applications"
    },
    {
      "@type": "Service",
      "name": "IT Consulting",
      "description": "Strategic IT guidance and technology consulting"
    },
    {
      "@type": "Service",
      "name": "Cloud Solutions",
      "description": "Scalable cloud computing and infrastructure services"
    },
    {
      "@type": "Service",
      "name": "IT Staffing",
      "description": "Hire skilled IT developers and technical professionals"
    }
  ]
}
</script>
<!-- End JSON-LD Structured Data -->

</head>
<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MNFWQXVD"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

  <!-- ===== Navbar ===== -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="#">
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
          <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="#services">Our Services</a></li>
          <li class="nav-item"><a class="nav-link" href="#careers">Careers</a></li>
          <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact Us</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Add skip navigation for accessibility -->
  <a href="#main-content" class="skip-link">Skip to main content</a>

  <!-- ===== Hero Slider ===== -->
  <section class="hero-slider">
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
      <div class="carousel-inner">

        <!-- Slide 1 -->
      <div class="carousel-item active" style="background-image: url('images/Silder1-final.png');">
          <div class="carousel-overlay d-flex align-items-center">
            <div class="container">
              <div class="hero-content text-white col-md-8">
                <h1 class="fw-bold mb-4">
                  Expert IT Consulting & Custom Software Development in Pune<br>
                  <span class="text-primary-1">Innovative Solutions</span> for Business<br>
                  <span class="text-primary-1">Growth & Digital Transformation</span>
                </h1>
                <p class="lead mb-4">
                  Empowering Digital Growth with Precision & Purpose.
                </p>
                <a href="javascript:void(0)" class="btn btn-primary px-4 py-2" onclick="openProjectForm()">Book a Free Call for Project Requirement</a>
              </div>
            </div>
          </div>
        </div>

          <!-- Slide 2 -->
        <div class="carousel-item" style="background-image: url('images/slider2-final.png');">
          <div class="carousel-overlay d-flex align-items-center">
            <div class="container">
              <div class="hero-content text-white col-md-8">
                <h1 class="fw-bold mb-4">
                  Transforming Ideas into <span class="text-primary-1">Digital Innovations</span>
                </h1>
                <p class="lead mb-4">
                  Our expert team builds web, mobile, and cloud solutions that streamline operations and accelerate business success.
                </p>
                <a href="#services" class="btn btn-light px-4 py-2">Explore Services</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item" style="background-image: url('images/Slider3-final.png');">
          <div class="carousel-overlay d-flex align-items-center">
            <div class="container">
              <div class="hero-content text-white col-md-8">
                <h1 class="fw-bold mb-4">
                  Driving Growth with <span class="text-primary-1">Next-Gen Technology</span>
                </h1>
                <p class="lead mb-4">
                  From concept to deployment, we deliver innovative IT solutions that solve real business challenges.
                </p>
                <a href="#contact" class="btn btn-light px-4 py-2">Get in Touch</a>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Indicators -->
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
      </div>
    </div>
  </section>

  <!-- ===== About Us Section ===== -->
  <section id="about" class="py-5" style="background-color: #f8f9fa;">
    <div class="container text-center">
      <h2 class="mb-4">About PRISMADOT - Premium IT Consulting & Custom Software Development</h2>
      <p class="lead mb-4">
        PRISMADOT Technologies is a trusted IT consulting and custom software development partner in Pune, delivering cutting-edge solutions for web development, mobile applications, cloud computing, IT staffing, and digital transformation services. 
        We specialize in helping businesses modernize their technology infrastructure, hire skilled IT developers, and achieve sustainable growth through innovative solutions and expert guidance.
      </p>
      <a href="#contact" class="btn btn-primary btn-lg">Get in Touch</a>
    </div>
  </section>


<!-- ===== Our Services Section ===== -->
<section id="services" class="py-5" style="background-color: #f3f8ff;">
  <div class="container text-center">
    <h2 class="mb-5">Professional IT Services: Custom Software Development, Consulting & IT Staffing Solutions</h2>
    <div class="row g-4">

      <!-- Web Development -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body text-start">
            <h5 class="card-title text-primary">Custom Web Development & Solutions</h5>
            <p>
              PRISMADOT delivers fully responsive, high-performance custom web applications and websites tailored to your business needs. 
              Our expert development team uses modern frameworks and technologies like HTML5, CSS3, JavaScript, React, Angular, and PHP to create seamless digital experiences with custom software development that scales with your growth.
            </p>
            <ul>
              <li>Custom website & web application development services</li>
              <li>SEO-optimized and fast-loading custom web solutions</li>
              <li>Secure and scalable enterprise web applications</li>
              <li>CMS integration (WordPress, Laravel, custom platforms)</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Mobile Application Development -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body text-start">
            <h5 class="card-title text-primary">Mobile App Development Services</h5>
            <p>
              Our development team builds feature-rich, high-performance mobile applications for both iOS and Android platforms with custom development expertise. 
              From concept to deployment, we ensure your mobile app meets business goals, delivers superior user experience, and supports your growth strategy.
            </p>
            <ul>
              <li>Native iOS and Android app development</li>
              <li>Cross-platform mobile development services</li>
              <li>UI/UX design focused on user engagement and conversion</li>
              <li>App maintenance, updates, and technical support</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Cloud & IT Solutions -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body text-start">
            <h5 class="card-title text-primary">Cloud Computing & IT Consulting Services</h5>
            <p>
              PRISMADOT provides scalable, secure, and reliable cloud computing solutions with expert IT consulting to optimize your business operations. 
              Our IT consulting services include cloud strategy, infrastructure management, enterprise-grade support, and digital transformation guidance to enhance your technology infrastructure.
            </p>
            <ul>
              <li>Cloud strategy, architecture & migration consulting</li>
              <li>Infrastructure management & optimization</li>
              <li>Enterprise IT support & help desk services</li>
              <li>Data backup, disaster recovery & security solutions</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Digital Marketing -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body text-start">
            <h5 class="card-title text-primary">Digital Marketing & Growth Strategy</h5>
            <p>
              PRISMADOT helps businesses grow their online presence through targeted digital marketing strategies and data-driven approaches. 
              From search engine optimization to content marketing, we deliver measurable results that drive organic traffic, increase conversions, and maximize ROI for sustainable business growth.
            </p>
            <ul>
              <li>Search Engine Optimization (SEO) & organic growth</li>
              <li>Social Media Marketing & community management</li>
              <li>PPC advertising & paid search campaigns</li>
              <li>Content Marketing strategy & brand positioning</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- AI & Machine Learning Solutions -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body text-start">
            <h5 class="card-title text-primary">AI & Machine Learning Development</h5>
            <p>
              Leverage the power of AI and machine learning to make smarter business decisions with PRISMADOT's custom development solutions. 
              We provide intelligent software solutions that automate business processes, enable data-driven insights, and unlock competitive advantages through advanced AI integration.
            </p>
            <ul>
              <li>Predictive analytics and intelligent data modeling</li>
              <li>AI-powered business process automation</li>
              <li>Natural Language Processing (NLP) solutions</li>
              <li>Custom AI and machine learning software development</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- E-commerce Development -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body text-start">
            <h5 class="card-title text-primary">E-Commerce Development & Solutions</h5>
            <p>
              PRISMADOT builds scalable, secure, and user-friendly e-commerce platforms with custom development expertise that drive sales and transform customer experience. 
              Our custom e-commerce solutions range from bespoke storefronts to enterprise platform integrations, designed to maximize online revenue and operational efficiency.
            </p>
            <ul>
              <li>Custom e-commerce website & platform development</li>
              <li>Payment gateway integration & secure checkout</li>
              <li>Inventory management & order tracking</li>
              <li>Mobile-optimized online stores</li>
            </ul>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<section id="careers" class="py-5" style="background-color: #2c3e50; color: white;">
  <div class="container text-center">
    <h2 class="mb-4" style="color: white;">Careers</h2>
    <p class="lead mb-4">
      Join our passionate team and work on innovative projects that make a real impact. 
      Explore opportunities to grow your career in a dynamic and collaborative environment.
    </p>
    <a href="javascript:void(0)" class="btn btn-primary btn-lg" onclick="openCareerForm()">Apply Now</a>
  </div>
</section>

<!-- ===== Career Form Modal ===== -->
<div id="careerModal" class="career-modal">
  <div class="career-modal-content">
    <span class="career-close" onclick="closeCareerForm()">&times;</span>
    <h2>Apply for a Position</h2>

    <form id="career-form" enctype="multipart/form-data">
      <div class="form-group">
        <label>Full Name *</label>
        <input type="text" name="name" required>
      </div>

      <div class="form-group">
        <label>Email *</label>
        <input type="email" name="email" required>
      </div>

      <div class="form-group">
        <label>Phone *</label>
        <input type="tel" name="phone" required>
      </div>

      <div class="form-group">
        <label>Position Applying For *</label>
        <input type="text" name="position" required>
      </div>

      <div class="form-group">
        <label>Upload Resume *</label>
        <input type="file" name="resume" accept=".pdf,.doc,.docx" required>
      </div>

      <button type="submit" class="submit-btn">Submit Application</button>
      <div id="career-form-status" class="mt-3" style="display:none;"></div>
    </form>
  </div>
</div>

<!-- partials/student-programs.html -->
<section id="students" class="py-5" aria-labelledby="students-heading">
  <div class="container">
    <!-- Centered heading + subtitle -->
    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-8">
        <h2 id="students-heading" class="fw-bold display-6 mb-2">Student Programs — Learn, Build & Launch</h2>
        <p class="lead text-muted mb-0">
          Immersive 6–8 week bootcamps, and a 3-month internship with placement support.
          Project-led, mentor-driven learning to help you build portfolio work and industry connections.
        </p>
      </div>
    </div>

    <!-- Cards (larger, richer content). Only "Apply Now" buttons are shown -->
    <div id="students-program-cards" class="row g-4 justify-content-center">
      <div class="col-sm-10 col-md-6 col-lg-4">
        <article class="program-card h-100 p-4 rounded-4" data-program="Bootcamp" aria-labelledby="p2-title">
          <div class="d-flex gap-3 align-items-start">
            <div class="icon bg-boot" aria-hidden="true">
              <i class="fa-solid fa-rocket"></i>
            </div>
            <div class="flex-grow-1">
              <h3 id="p2-title" class="h5 mb-1">Bootcamp</h3>
              <div class="meta text-muted mb-2">6–8 weeks • Immersive • Paid-Internship </div>

              <p class="text-muted mb-2">
                An immersive program with weekly projects, mentor reviews and a capstone that demonstrates your skills end-to-end.
              </p>

              <div class="card-details mb-3">
                <strong>What you'll learn</strong>
                <ul>
                  <li>End-to-end project development (planning → deploy)</li>
                  <li>Industry-grade workflows, testing and CI basics</li>
                  <li>Career-ready portfolio & mock interviews</li>
                </ul>

                <strong>Mentorship</strong>
                <p class="small text-muted mb-1">Weekly 1:1 mentor sessions + peer code reviews.</p>

                <strong>Outcome</strong>
                <p class="small text-muted mb-0">Portfolio-ready capstone + recommendation & interview pipeline for top performers.</p>
              </div>

              <div class="d-flex justify-content-center mt-3">
                <button
                  class="btn btn-apply btn-apply-pill"
                  type="button"
                  data-program="Internship"
                  onclick="openCareerForm()"
                  aria-label="Apply for Internship">
                  <i class="fa-solid fa-paper-plane me-2" aria-hidden="true"></i>
                  Apply Now
                </button>
              </div>

            </div>
          </div>
        </article>
      </div>

      <div class="col-sm-10 col-md-6 col-lg-4">
        <article class="program-card h-100 p-4 rounded-4" data-program="Internship" aria-labelledby="p3-title">
          <div class="d-flex gap-3 align-items-start">
            <div class="icon bg-intern" aria-hidden="true">
              <i class="fa-solid fa-briefcase"></i>
            </div>
            <div class="flex-grow-1">
              <h3 id="p3-title" class="h5 mb-1">Internship & Placement Track</h3>
              <div class="meta text-muted mb-2">3 months • Paid-Internship • Placement support</div>

              <p class="text-muted mb-2">
                Real client-like projects, ongoing mentor support, and a structured placement track to get you interview-ready.
              </p>

              <div class="card-details mb-3">
                <strong>Work & learning</strong>
                <ul>
                  <li>Contribute to real projects with code reviews</li>
                  <li>Weekly upskilling sessions and career coaching</li>
                  <li>Demo day & placement introductions</li>
                </ul>

                <strong>Perks</strong>
                <p class="small text-muted mb-1">Stipend (cohort-dependent), certificate, and priority placement outreach.</p>

                <strong>Outcome</strong>
                <p class="small text-muted mb-0">Hands-on experience + direct interview opportunities with partner companies.</p>
              </div>

              <div class="d-flex justify-content-center mt-3">
                <button
                  class="btn btn-apply btn-apply-pill"
                  type="button"
                  data-program="Internship"
                  onclick="openCareerForm()"
                  aria-label="Apply for Internship">
                  <i class="fa-solid fa-paper-plane me-2" aria-hidden="true"></i>
                  Apply Now
                </button>
              </div>

            </div>
          </div>
        </article>
      </div>
    </div>

    <!-- Contact hint -->
    <div class="row mt-4">
      <div class="col-md-8 mx-auto text-center">
        <p class="small text-muted mb-0">Have a question? Email <a href="mailto:info@prismadot.com">info@prismadot.com</a> or click Apply on any program to submit your application.</p>
      </div>
    </div>
  </div>
</section>


 <!-- ===== Trusted by Leading Brands ===== -->
<section class="trusted-brands-section py-5 text-center" style="background-color: #fff !important;">
  <div class="container">
    <h2 class="section-title mb-4 fw-bold">Trusted by Leading Brands</h2>
    <p class="section-subtitle text-muted mb-5">
      We’re proud to partner with forward-thinking brands and businesses who trust us to deliver reliable, high-quality digital solutions. 
      Our work with these clients reflects our commitment to innovation, collaboration, and measurable results.
    </p>

    <div class="row justify-content-center align-items-center g-4 brand-logos">
      <div class="col-6 col-md-4 col-lg-2">
        <div class="brand-card">
          <img src="images/live101logo.png" alt="LIVE101" class="brand-logo img-fluid" loading="lazy">
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-2">
        <div class="brand-card">
          <img src="images/swettLogo.png" alt="SWETT" class="brand-logo img-fluid" loading="lazy">
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-2">
        <div class="brand-card">
          <img src="images/manyavarlogo.png" alt="Mutual Care" class="brand-logo img-fluid" loading="lazy">
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-2">
        <div class="brand-card">
          <img src="images/mutallogo.png" alt="Manyavar" class="brand-logo img-fluid" loading="lazy">
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-2">
        <div class="brand-card">
          <img src="images/divasLogo.png" alt="LIVE101" class="brand-logo img-fluid" loading="lazy">
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-2">
        <div class="brand-card">
          <img src="images/Manvayar1logo.png" alt="SWETT" class="brand-logo img-fluid" loading="lazy">
        </div>
      </div>
    </div>
  </div>
</section>


    <!-- ===== Portfolio Section ===== -->
  <section id="portfolio" class="py-5">
    <div class="container">
        <h2 class="mb-4">Our Portfolio</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="images/manayvarweb.png" alt="Project 1" class="card-img-top" loading="lazy">
                    <div class="card-body">
                        <h5 class="card-title">Manyavar</h5>
                        <p class="card-text">A leading Indian ethnic wear brand known for traditional menswear and wedding collections.</p>
                     
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="images/swettweb.png" alt="Project 2" class="card-img-top" loading="lazy">
                    <div class="card-body">
                        <h5 class="card-title">Swett</h5>
                        <p class="card-text">Inspired by the art of modern minimalism, we craft premium fashion that blends sophistication.</p>
                        
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="images/live101web.png" alt="Project 3" class="card-img-top" loading="lazy">
                    <div class="card-body">
                        <h5 class="card-title">Live 101</h5>
                        <p class="card-text">India’s leading artist booking platform — Live101 helps you discover, connect, and book.</p>
        
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> 

 <!-- ===== Modern Client Testimonials (Grid Style) ===== -->
<section id="testimonials" class="py-5" style="background-color: #f8f9fa;">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold" style="color: #222;">Client Testimonials</h2>
    <div class="row g-4 justify-content-center">

      <!-- Testimonial 1 -->
      <div class="col-md-4">
        <div class="testimonial-box p-4 bg-white rounded-4 shadow-sm h-100">
          <div class="d-flex flex-column align-items-center text-center">
            <img src="images/man1.png" alt="Sarah Williams" class="rounded-circle mb-3 border border-3 border-primary shadow">
            <p class="fst-italic text-muted">“PRISMADOT came highly recommended through a trusted colleague. The team was polite, friendly, and quick to understand our brief. Their communication was clear and the process was efficient and professional.”</p>
            <h6 class="fw-bold text-primary mt-3 mb-0">Sarah Williams</h6>
            <small class="text-muted">Operations Director, BrightPath Consulting</small>
          </div>
        </div>
      </div>

      <!-- Testimonial 2 -->
      <div class="col-md-4">
        <div class="testimonial-box p-4 bg-white rounded-4 shadow-sm h-100">
          <div class="d-flex flex-column align-items-center text-center">
            <img src="images/women.png" alt="David Kim" class="rounded-circle mb-3 border border-3 border-primary shadow">
            <p class="fst-italic text-muted">“The PRISMADOT team was incredibly professional — responsive, detail-oriented, and technically strong. They took time to understand our requirements before development and exceeded expectations in both quality and speed.”</p>
            <h6 class="fw-bold text-primary mt-3 mb-0">Aditi Rao</h6>
            <small class="text-muted">Product Manager, Innovent Solutions</small>
          </div>
        </div>
      </div>

      <!-- Testimonial 3 -->
      <div class="col-md-4">
        <div class="testimonial-box p-4 bg-white rounded-4 shadow-sm h-100">
          <div class="d-flex flex-column align-items-center text-center">
            <img src="images/man2.png" alt="Aditi Rao" class="rounded-circle mb-3 border border-3 border-primary shadow">
            <p class="fst-italic text-muted">“Working with PRISMADOT was an absolute pleasure. Their creative approach, clean design, and technical expertise helped us launch our new platform seamlessly. A reliable partner for digital success!”</p>
            <h6 class="fw-bold text-primary mt-3 mb-0">David Kim </h6>
            <small class="text-muted">Founder, NextWave Studios</small>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

    <!-- ===== Contact Us Section ===== -->
  <section id="contact" class="py-5" style="background-color: #f3f8ff;">
    <div class="container text-center">
      <h2 class="mb-4">Contact Us</h2>
      <p class="lead mb-5">
       Let’s collaborate to bring your next digital idea to life.
       Reach out to our team to discuss your project, request a quote, or explore how we can support your business growth.
      </p>
      <div class="row justify-content-center">
        <div class="col-md-6">
          <div class="contact-card">
            <form id="contact-form"  method="POST">
              <div class="mb-3">
                <input type="text" class="form-control" name="name" placeholder="Your Name" required>
              </div>
              <div class="mb-3">
                <input type="email" class="form-control" name="email" placeholder="Your Email" required>
              </div>
              <div class="mb-3">
                <input type="tel" class="form-control" name="phone" placeholder="Your Phone" required>
              </div>
              <div class="mb-3">
                <textarea class="form-control" rows="5" name="message" placeholder="Your Message" required></textarea>
              </div>
              <button type="submit" class="btn btn-primary btn-lg w-100">Send Message</button>
            </form>
            <div id="form-status" class="form-status mt-3" style="display:none;"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== Footer ===== -->
 <footer class="text-center py-3 bg-light">
  <div class="social-icons mb-2">
    <a href="https://www.instagram.com/prismadot_" target="_blank" class="mx-2">
      <i class="fab fa-instagram"></i>
    </a>
    <a href="www.linkedin.com/in/prismadot-technologies-276590394" target="_blank" class="mx-2">
      <i class="fab fa-linkedin-in"></i>
    </a>
  </div>
  <p class="mb-0">&copy; 2026 PRISMADOT Technologies. All rights reserved.</p>
<!--</footer>-->
<!--  </div>-->
<!--  © <?php echo date('Y'); ?> PRISMADOT Technologies Pvt. Ltd. | All Rights Reserved-->
<!--</footer>-->

<!-- ===== Sticky CTA Button ===== -->
<a href="https://wa.me/+919623048308" class="whatsapp-btn" target="_blank">
    <i class="fab fa-whatsapp"></i> Chat with us
</a>

<!-- Project Requirements Modal -->
<div id="projectModal" class="modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Project Requirements</h5>
                <button type="button" class="btn-close" onclick="closeProjectForm()"></button>
            </div>
            <div class="modal-body">
                <form id="project-form">
                    <div class="mb-3">
                        <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                    </div>
                    <div class="mb-3">
                        <input type="tel" class="form-control" name="phone" placeholder="Phone Number" required>
                    </div>
                    <div class="mb-3">
                        <select class="form-control" name="project_type" required>
                            <option value="">Select Project Type</option>
                            <option value="web">Web Development</option>
                            <option value="mobile">Mobile App</option>
                            <option value="desktop">Desktop Application</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <textarea class="form-control" name="requirements" rows="4" placeholder="Project Requirements" required></textarea>
                    </div>
                    <div id="project-form-status" class="alert" style="display: none;"></div>
                    <button type="submit" class="btn btn-primary w-100">Submit Requirements</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Custom JS -->
<script src="js/project-form.js"></script>
<script src="js/career_form.js"></script>
<script src="main.js"></script>

  <!-- ===== Schema Markup ===== -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "PRISMADOT Technologies Pvt. Ltd.",
  "url": "https://www.prismadot.com/",
  "logo": "https://www.prismadot.com/images/logo.png",
  "sameAs": [
    "https://www.linkedin.com/company/prismadot",
    "https://www.instagram.com/prismadot",
    "https://www.facebook.com/prismadot"
  ],
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+91-9623048308",
    "contactType": "customer service",
    "areaServed": "IN",
    "availableLanguage": "English"
  }
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "PRISMADOT Technologies Pvt. Ltd.",
  "image": "https://www.prismadot.com/images/logo.png",
  "url": "https://www.prismadot.com/",
  "telephone": "+91-9623048308",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Sr No 5/2, Flat No 608,ParandwalChowk,Laxmi Home,Dehu,Pune,Haveli,Maharashtra,India,412109",
    "addressLocality": "Pune",
    "addressRegion": "MH",
    "postalCode": "412109",
    "addressCountry": "IN"
  },
  "priceRange": "$$",
  "openingHours": "Mo-Fr 09:00-18:00"
}
</script>

<!-- Add structured data for services -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "serviceType": "Web Development",
  "provider": {
    "@type": "Organization",
    "name": "PRISMADOT Technologies Pvt. Ltd."
  },
  "areaServed": {
    "@type": "Country",
    "name": "India"
  }
}
</script>

</body>
</html>
