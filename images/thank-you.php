<?php
// thank-you.php — PRISMADOT Technologies Pvt. Ltd.
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Thank You | PRISMADOT Technologies - IT Consulting & Custom Software Development</title>
  <meta name="description" content="Thank you for contacting PRISMADOT Technologies. We'll follow up on your IT consulting, custom software development, or IT staffing inquiry shortly." />
  <!-- Google Search Console Verification -->
  <meta name="google-site-verification" content="yC-dUif-40P_XNXApp--135R-foRY1tkkcT6L-g89H4" />
  <!-- Bing Webmaster Verification -->
  <meta name="msvalidate.01" content="4AF3F3FEAE535485DC291D497B480EE2" />
  <!-- Canonical Tag -->
  <link rel="canonical" href="https://prismadot.com/images/thank-you.php" />
  <link rel="stylesheet" href="index.css" />
  <style>
    body {
      background-color: #f8f9fa;
      font-family: "Poppins", sans-serif;
      text-align: center;
      padding: 80px 20px;
    }
    .thankyou-box {
      background: #fff;
      max-width: 600px;
      margin: 0 auto;
      padding: 60px 40px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .thankyou-box h1 {
      color: #007bff;
      font-size: 2.2rem;
      margin-bottom: 15px;
    }
    .thankyou-box p {
      color: #333;
      font-size: 1.1rem;
      margin-bottom: 25px;
    }
    .thankyou-box a {
      display: inline-block;
      background: #007bff;
      color: #fff;
      text-decoration: none;
      padding: 12px 28px;
      border-radius: 8px;
      transition: 0.3s;
    }
    .thankyou-box a:hover {
      background: #0056b3;
    }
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

    // Track conversion - form submission success
    gtag('event', 'conversion', {
      'value': 1.0,
      'currency': 'USD',
      'conversion_type': 'form_completion',
      'transaction_id': 'thank_you_page'
    });

    // Track phone calls (tel: links) on thank you page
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

    // Track WhatsApp clicks on thank you page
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

  <!-- JSON-LD Structured Data for Thank You Page -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "Thank You - PRISMADOT Technologies",
    "url": "https://prismadot.com/images/thank-you.php",
    "publisher": {
      "@type": "Organization",
      "name": "PRISMADOT Technologies",
      "url": "https://prismadot.com",
      "logo": {
        "@type": "ImageObject",
        "url": "https://prismadot.com/images/PrismaDot Logo.png"
      }
    },
    "description": "Thank you for contacting PRISMADOT Technologies. We'll follow up on your inquiry shortly."
  }
  </script>
  <!-- End JSON-LD Structured Data -->

</head>
<body>
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MNFWQXVD"
  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->
  <div class="thankyou-box">
    <h1>🎉 Thank You!</h1>
    <p>Your message has been successfully submitted.<br>We’ll get back to you shortly.</p>
    <a href="index.php">Back to Home</a>
  </div>

