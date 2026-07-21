<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#0a2a6b" />
  <?php wp_head(); ?>
	<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-PSCR3M7T');</script>
<!-- End Google Tag Manager -->
</head>
<body <?php body_class(); ?>>

<?php 
wp_body_open(); ?> 
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PSCR3M7T"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<?php
// Declare the areas array globally at the top so both menus can access it
$areas = array(
  'angier-nc' => 'Angier', 'apex-nc' => 'Apex', 'cary-nc' => 'Cary', 'chapel-hill-nc' => 'Chapel Hill',
  'clayton-nc' => 'Clayton', 'fuquay-varina-nc' => 'Fuquay-Varina', 'garner-nc' => 'Garner', 'hillsborough-nc' => 'Hillsborough',
  'holly-springs-nc' => 'Holly Springs', 'knightdale-nc' => 'Knightdale', 'lillington-nc' => 'Lillington', 'morrisville-nc' => 'Morrisville',
  'new-hill-nc' => 'New Hill', 'pittsboro-nc' => 'Pittsboro', 'raleigh-nc' => 'Raleigh', 'wake-forest-nc' => 'Wake Forest',
  'wendell-nc' => 'Wendell', 'willow-springs-nc' => 'Willow Springs', 'zebulon-nc' => 'Zebulon'
);
?>

<div class="utility-bar">
  <div class="container utility-inner">
    <div class="utility-left">
      <span class="util-item">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="util-icon-red"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg> 
        (919) 535-8442
      </span>
      <span class="util-item">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="util-icon-red"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg> 
        ritchie.smith@yahoo.com
      </span>
      <span class="util-item">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="util-icon-red"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg> 
        Cary, NC
      </span>
    </div>
    <div class="utility-right">
      <span class="util-item">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" class="util-icon-yellow"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg> 
        BBB A+ Accredited · Licensed & Insured
      </span>
    </div>
  </div>
</div>

<header class="navbar" id="navbar">
  <nav class="container nav-inner">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-link">
      <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/logo.webp' ) ); ?>" alt="Air Secure Co., LLC Heating & Air logo" class="logo" />
    </a>

    <ul class="nav-items" id="navItems">
      <li class="nav-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-link">Home<span class="nav-underline"></span></a></li>
      <li class="nav-item"><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="nav-link">About Us<span class="nav-underline"></span></a></li>
      <li class="nav-item nav-dropdown" data-dropdown="services">
        <button class="nav-link nav-dropdown-toggle"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dropdown-chevron"><path d="m6 9 6 6 6-6"/></svg><span class="nav-underline"></span></button>
        <div class="dropdown-panel dropdown-services">
          <div class="dropdown-grid">
            <a href="<?php echo esc_url( home_url( '/services/air-conditioning-service/' ) ); ?>" class="dropdown-card">
              <div class="dropdown-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12h20M2 6h20M2 18h20"/></svg></div>
              <div><p class="dropdown-title">Air Conditioning Services</p><p class="dropdown-desc">Complete AC repairs, installations, and tune-ups for stronger cooling performance year-round.</p></div>
            </a>
            <a href="<?php echo esc_url( home_url( '/services/hvac-maintenance-tune-up-service/' ) ); ?>" class="dropdown-card">
              <div class="dropdown-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg></div>
              <div><p class="dropdown-title">HVAC Maintenance & Tune-Up</p><p class="dropdown-desc">Scheduled inspections and adjustments improving system durability and overall efficiency.</p></div>
            </a>
            <a href="<?php echo esc_url( home_url( '/services/24-hour-emergency-heating-service/' ) ); ?>" class="dropdown-card">
              <div class="dropdown-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg></div>
              <div><p class="dropdown-title">Heating Services</p><p class="dropdown-desc">Reliable furnace and heat pump solutions keeping homes warm and energy-efficient.</p></div>
            </a>
            <a href="<?php echo esc_url( home_url( '/services/indoor-air-quality-iaq-solutions/' ) ); ?>" class="dropdown-card">
              <div class="dropdown-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.7 7.7a2.5 2.5 0 1 1 1.8 4.3H2M9.6 4.6A2 2 0 1 1 11 8H2M12.6 19.4A2 2 0 1 0 14 16H2"/></svg></div>
              <div><p class="dropdown-title">Indoor Air Quality (IAQ) Solutions</p><p class="dropdown-desc">Air purifiers, UV lights, and humidity control for cleaner, healthier indoor breathing.</p></div>
            </a>
            <a href="<?php echo esc_url( home_url( '/services/commercial-hvac-repair/' ) ); ?>" class="dropdown-card">
              <div class="dropdown-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2M10 6h4M10 10h4M10 14h4M10 18h4"/></svg></div>
              <div><p class="dropdown-title">Commercial HVAC Repair</p><p class="dropdown-desc">Dependable commercial system repair and service for uninterrupted business operations.</p></div>
            </a>
            <a href="<?php echo esc_url( home_url( '/services/furnace-repair-service/' ) ); ?>" class="dropdown-card">
              <div class="dropdown-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg></div>
              <div><p class="dropdown-title">Furnace Repair Services</p><p class="dropdown-desc">Expert furnace diagnostics and repairs restoring safe, efficient heating fast.</p></div>
            </a>
          </div>
        </div>
      </li>
      <li class="nav-item nav-dropdown" data-dropdown="areas">
        <button class="nav-link nav-dropdown-toggle"><a href="<?php echo esc_url( home_url( '/areas-we-serve/' ) ); ?>"> Areas We Serve</a> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dropdown-chevron"><path d="m6 9 6 6 6-6"/></svg><span class="nav-underline"></span></button>
        <div class="dropdown-panel dropdown-areas">
          <div class="areas-grid">
            <?php foreach ( $areas as $slug => $name ) : ?>
              <a href="<?php echo esc_url( home_url( "/areas-we-serve/{$slug}/" ) ); ?>" class="area-chip">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="area-pin"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                <?php echo esc_html( $name ); ?>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      </li>
      <li class="nav-item"><a href="<?php echo esc_url( home_url( '/heating-and-cooling-products/' ) ); ?>" class="nav-link">Products<span class="nav-underline"></span></a></li>
      <li class="nav-item"><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="nav-link">Blog<span class="nav-underline"></span></a></li>
      <li class="nav-item"><a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="nav-link">Contact Us<span class="nav-underline"></span></a></li>
    </ul>

    <div class="nav-cta">
      <a href="https://www.mysynchrony.com/mmc/M9209687400" target="_blank" rel="noopener" class="synchrony-blink-wrap" title="Click here to get financing">
        <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/synchrony.svg' ) ); ?>" alt="Synchrony Financing" style="height:22px;width:auto;" />
        <span class="synchrony-blink-text">Click here to get financing</span>
      </a>
      <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="btn-quote">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        Get a Quote
      </a>
      <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle menu">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-menu"><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-x"><path d="M18 6 6 18M6 6l12 12"/></svg>
      </button>
    </div>
  </nav>

  <!-- ==================== MOBILE MENU CONTAINER ==================== -->
  <div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu-inner">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mobile-link">Home</a>
      <a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="mobile-link">About Us</a>
      
      <!-- Services Section Toggle -->
      <button class="mobile-link mobile-section-toggle" data-section="services">Services <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mobile-chevron"><path d="m6 9 6 6 6-6"/></svg></button>
      <div class="mobile-submenu" id="mobileServices">
        <a href="<?php echo esc_url( home_url( '/services/air-conditioning-service/' ) ); ?>">Air Conditioning Services</a>
        <a href="<?php echo esc_url( home_url( '/services/hvac-maintenance-tune-up-service/' ) ); ?>">HVAC Maintenance & Tune-Up</a>
        <a href="<?php echo esc_url( home_url( '/services/24-hour-emergency-heating-service/' ) ); ?>">Heating Services</a>
        <a href="<?php echo esc_url( home_url( '/services/indoor-air-quality-iaq-solutions/' ) ); ?>">Indoor Air Quality Solutions</a>
        <a href="<?php echo esc_url( home_url( '/services/commercial-hvac-repair/' ) ); ?>">Commercial HVAC Repair</a>
        <a href="<?php echo esc_url( home_url( '/services/furnace-repair-service/' ) ); ?>">Furnace Repair Services</a>
      </div>
      
      <!-- Areas We Serve Section Toggle -->
      <button class="mobile-link mobile-section-toggle" data-section="areas">Areas We Serve <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mobile-chevron"><path d="m6 9 6 6 6-6"/></svg></button>
      <div class="mobile-submenu mobile-areas-submenu" id="mobileAreas">
        <?php foreach ( $areas as $slug => $name ) : ?>
          <a href="<?php echo esc_url( home_url( "/areas-we-serve/{$slug}/" ) ); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            <?php echo esc_html( $name ); ?>
          </a>
        <?php endforeach; ?>
      </div>
      
      <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="mobile-link">Contact Us</a>
      <a href="tel:9195358442" class="mobile-call-btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        (919) 535-8442
      </a>
    </div>
  </div>
</header>