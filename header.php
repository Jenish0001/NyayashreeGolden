<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">

  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- ===== SEO: Primary Meta Tags ===== -->
  <meta name="description"
    content="Nyayashree Legal Services and Research Center – Led by Advocate Pratima Karki (C.No. 17717). Trusted legal representation, corporate law, family law, immigration, and research services in Kathmandu, Nepal." />
  <meta name="keywords"
    content="lawyer Nepal, advocate Kathmandu, corporate law Nepal, family law Nepal, immigration lawyer Nepal, legal services Kathmandu, Pratima Karki advocate, Nyayashree legal, property law Nepal, labour law Nepal" />
  <meta name="author" content="Nyayashree Legal Services and Research Center" />
  <meta name="robots" content="index, follow" />
  <?php
  if (is_front_page()) {
    $page_url = home_url('/');
    } elseif (is_post_type_archive('publication')) {
      $page_url = get_post_type_archive_link('publication');
      } elseif (is_post_type_archive('gallery')) {
        $page_url = get_post_type_archive_link('gallery');
        } elseif (is_singular()) {
          $page_url = get_permalink();
          } else {
            $page_url = home_url('/');
            }
            ?>
  <link rel="canonical" href="<?php echo esc_url($page_url); ?>" />

  <!-- ===== SEO: Open Graph / Facebook ===== -->
  <meta property="og:type" content="website" />
  <meta property="og:url" content="<?php echo esc_url($page_url); ?>" />
  <meta property="og:title" content="Nyayashree Legal Services and Research Center | Kathmandu, Nepal" />
  <meta property="og:description"
    content="Professional legal representation, consultation, research, and advisory services in Kathmandu, Nepal. Led by Advocate Pratima Karki (C.No. 17717)." />
  <meta property="og:image" content="https://www.nyayashree.com.np/og-image.jpg" />
  <meta property="og:locale" content="en_NP" />
  <meta property="og:site_name" content="Nyayashree Legal Services" />

  <!-- ===== SEO: Twitter Card ===== -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="Nyayashree Legal Services and Research Center | Kathmandu, Nepal" />
  <meta name="twitter:description"
    content="Trusted legal services in Kathmandu, Nepal. Corporate law, family law, immigration, property, and more. Advocate Pratima Karki (C.No. 17717)." />
  <meta name="twitter:image" content="https://www.nyayashree.com.np/og-image.jpg" />

  <!-- ===== SEO: Geo Tags for Local SEO ===== -->
  <meta name="geo.region" content="NP-BA" />
  <meta name="geo.placename" content="Kathmandu" />
  <meta name="geo.position" content="27.7172;85.3240" />
  <meta name="ICBM" content="27.7172, 85.3240" />

  <!-- ===== SEO: Structured Data – LocalBusiness ===== -->
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LegalService",
  "name": "Nyayashree Legal Services and Research Center",
  "description": "Professional legal representation, consultation, research, and advisory services in Kathmandu, Nepal.",
  "url": "https://www.nyayashree.com.np",
  "logo": "https://www.nyayashree.com.np/logo.png",
  "image": "https://www.nyayashree.com.np/og-image.jpg",
  "telephone": "+9779851103849",
  "email": "nyayashreelegalservice@gmail.com",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Kamaladi, Kathmandu",
    "addressLocality": "Kathmandu",
    "addressRegion": "Bagmati Province",
    "addressCountry": "NP"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": "27.7172",
    "longitude": "85.3240"
  },
  "openingHoursSpecification": [
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday"],
      "opens": "09:00",
      "closes": "18:00"
    }
  ],
  "founder": {
    "@type": "Person",
    "name": "Pratima Karki",
    "jobTitle": "Advocate",
    "identifier": "C.No. 17717"
  },
  "areaServed": {
    "@type": "Country",
    "name": "Nepal"
  },
  "sameAs": [
    "https://www.facebook.com/nyayashreelegal",
    "https://www.linkedin.com/company/nyayashreelegal"
  ],
  "hasOfferCatalog": {
    "@type": "OfferCatalog",
    "name": "Legal Services",
    "itemListElement": [
      {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Criminal Litigation"}},
      {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Civil Litigation"}},
      {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Commercial Litigation"}},
      {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Legal Research & Consultation"}}
    ]
  }
}
</script>

  <!-- ===== SEO: Structured Data – BreadcrumbList ===== -->
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.nyayashree.com.np/"},
    {"@type": "ListItem", "position": 2, "name": "About", "item": "https://www.nyayashree.com.np/#about"},
    {"@type": "ListItem", "position": 3, "name": "Services", "item": "https://www.nyayashree.com.np/#services"},
    {"@type": "ListItem", "position": 4, "name": "Attorneys", "item": "https://www.nyayashree.com.np/#attorneys"},
    {"@type": "ListItem", "position": 5, "name": "Contact", "item": "https://www.nyayashree.com.np/#contact"}
  ]
}
</script>

  <!-- ===== SEO: FAQ Structured Data ===== -->
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What legal services does Nyayashree Legal offer in Kathmandu?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Nyayashree Legal Services offers corporate law, family law, employment and labour law, legal documentation, immigration and visa services, property and real estate law, intellectual property, and legal research and consultation in Kathmandu, Nepal."
      }
    },
    {
      "@type": "Question",
      "name": "How can I book a legal consultation with Advocate Pratima Karki?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "You can book a consultation by filling out the contact form on our website, calling us at +977 9851103849, or emailing nyayashreelegalservice@gmail.com. Our office hours are Sunday to Friday, 8:00 AM to 7:00 PM."
      }
    },
    {
      "@type": "Question",
      "name": "Does Nyayashree Legal handle foreign investment and immigration matters?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. We provide comprehensive guidance on Nepal's Foreign Investment and Technology Transfer Act, work permits, business visas, residency applications, and immigration compliance for foreign nationals and Nepali citizens abroad."
      }
    }
  ]
}
</script>

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>
  <!-- ============================================================
     NAVIGATION
============================================================ -->
  <nav class="navbar" id="navbar" role="navigation" aria-label="Main Navigation">

    <div class="container">

      <div class="nav-inner">

        <!-- Logo -->
        <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-logo" aria-label="Nyayashree Legal Services Home">

          <span class="nav-logo-name">
            Nyayashree Legal
          </span>

          <span class="nav-logo-sub">
            Services &amp; Research Center
          </span>

        </a>


        <!-- Desktop Navigation -->
        <ul class="nav-links" role="list">

          <li data-nav-item="home">
            <a href="<?php echo esc_url(home_url('/')); ?>#home" class="active">
              Home
            </a>
          </li>

          <li data-nav-item="about">
            <a href="<?php echo esc_url(home_url('/')); ?>#about">
              About Us
            </a>
          </li>

          <li data-nav-item="services">
            <a href="<?php echo esc_url(home_url('/')); ?>#services">
              Services
            </a>
          </li>

          <li data-nav-item="attorneys">
            <a href="<?php echo esc_url(home_url('/')); ?>#attorneys">
              Attorneys
            </a>
          </li>

          <li data-nav-item="publications">
            <a href="<?php echo esc_url(home_url('/')); ?>#publications">
              Publications
            </a>
          </li>

          <li data-nav-item="gallery">
            <a href="<?php echo esc_url(home_url('/')); ?>#gallery">
              Gallery
            </a>
          </li>

        </ul>


        <!-- Right Side -->
        <div class="nav-right">

          <a href="<?php echo esc_url(home_url('/')); ?>#contact" class="btn btn-gold nav-consultation">
            Book Consultation
          </a>

          <div class="hamburger" id="hamburger" role="button" aria-label="Toggle menu" aria-expanded="false">

            <span></span>
            <span></span>
            <span></span>

          </div>

        </div>

      </div>

    </div>

  </nav>


  <!-- ============================================================
     PROGRESSIVE MOBILE NAV
============================================================ -->
  <div class="mobile-nav" id="mobileNav" aria-hidden="true">

    <div class="mobile-nav-links">

      <a href="<?php echo esc_url(home_url('/')); ?>#home" data-mobile-nav="home">
        Home
      </a>

      <a href="<?php echo esc_url(home_url('/')); ?>#about" data-mobile-nav="about">
        About Us
      </a>

      <a href="<?php echo esc_url(home_url('/')); ?>#services" data-mobile-nav="services">
        Services
      </a>

      <a href="<?php echo esc_url(home_url('/')); ?>#attorneys" data-mobile-nav="attorneys">
        Attorneys
      </a>

      <a href="<?php echo esc_url(home_url('/')); ?>#publications" data-mobile-nav="publications">
        Publications
      </a>

      <a href="<?php echo esc_url(home_url('/')); ?>#gallery" data-mobile-nav="gallery">
        Gallery
      </a>

    </div>

  </div>