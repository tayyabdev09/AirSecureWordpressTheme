<?php
/*
Template Name: Services
*/

get_header(); 
?>

<section class="page-hero">
  <div class="page-hero-bg">
    <img src="https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?w=1400&q=80" alt="HVAC Services" />
    <div class="page-hero-overlay"></div>
  </div>
  <div class="container">
    <nav class="breadcrumb">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumb-sep">›</span><span>Services</span>
    </nav>
    <h1>Complete HVAC Services <span style="color:#f87171;">Across the Triangle</span></h1>
    <p class="page-hero-sub">From emergency AC repairs to full system installations and indoor air quality solutions Air Secure delivers expert HVAC care for homes and businesses throughout Wake County, NC.</p>
    <div class="page-hero-actions">
      <a href="tel:9195358442" class="btn-red btn-large">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        Call (919) 535-8442
      </a>
      <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="btn-glass">Get a Free Quote</a>
    </div>
  </div>
</section>

<section class="section services-listing" style="background:#f8fafc;">
  <div class="container">
    <div class="section-head-center fade-up">
      <span class="eyebrow eyebrow-blue">What We Offer</span>
      <h2 class="section-title">Expert HVAC Services <span class="text-gradient">You Can Trust</span></h2>
      <p class="section-subtitle">Licensed technicians, premium equipment, honest pricing. Air Secure handles every aspect of your home or business HVAC system.</p>
    </div>
    <div class="services-detail-grid">
      <div class="service-listing-card fade-up">
        <div class="service-listing-img">
          <img src="https://airsecureinc.net/wp-content/uploads/2025/12/asdsad.jpeg?w=800&q=80?w=600&q=80" alt="Air Conditioning Services" loading="lazy" />
        </div>
        <div class="service-listing-body">
          <h3>Air Conditioning Services</h3>
          <p>Keep your home cool and comfortable through the hottest North Carolina summers. Air Secure provides complete air conditioning repairs, new system installations, and precision tune-ups for all major AC brands.</p>
          <div class="service-listing-tags">
            <span class="service-tag">AC Repair</span>
            <span class="service-tag">Installation</span>
            <span class="service-tag">24/7 Service</span>
          </div>
          <a href="<?php echo esc_url( home_url( '/services/air-conditioning-service/' ) ); ?>" class="btn-primary" style="margin-top:24px;">Learn More <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
        </div>
      </div>

      <div class="service-listing-card fade-up">
        <div class="service-listing-img">
          <img src="https://airsecureinc.net/wp-content/uploads/2025/12/HVAC-Maintenance-Tune-Ups-2.jpg?w=600&q=80" alt="HVAC Maintenance & Tune-Ups" loading="lazy" />
        </div>
        <div class="service-listing-body">
          <h3>HVAC Maintenance & Tune-Ups</h3>
          <p>Regular HVAC maintenance extends equipment life, improves efficiency, and prevents costly breakdowns. Our certified technicians perform thorough inspections, cleanings, and system adjustments designed to keep your equipment running at peak performance year-round.</p>
          <div class="service-listing-tags">
            <span class="service-tag">Preventive Care</span>
            <span class="service-tag">Tune-Up</span>
            <span class="service-tag">24/7 Service</span>
          </div>
          <a href="<?php echo esc_url( home_url( '/services/hvac-maintenance-tune-up-service/' ) ); ?>" class="btn-primary" style="margin-top:24px;">Learn More <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
        </div>
      </div>

      <div class="service-listing-card fade-up">
        <div class="service-listing-img">
          <img src="https://airsecureinc.net/wp-content/uploads/2026/07/Heating-Services.jpg?w=600&q=80" alt="Heating Services" loading="lazy" />
        </div>
        <div class="service-listing-body">
          <h3>Heating Services</h3>
          <p>From furnace repairs to heat pump installations, Air Secure delivers reliable heating solutions that keep your family warm even during the coldest Triangle winters. Our heating experts diagnose and resolve problems fast.</p>
          <div class="service-listing-tags">
            <span class="service-tag">Furnace</span>
            <span class="service-tag">Heat Pump</span>
            <span class="service-tag">24/7 Service</span>
          </div>
          <a href="<?php echo esc_url( home_url( '/services/24-hour-emergency-heating-service/' ) ); ?>" class="btn-primary" style="margin-top:24px;">Learn More <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
        </div>
      </div>

      <div class="service-listing-card fade-up">
        <div class="service-listing-img">
          <img src="https://airsecureinc.net/wp-content/uploads/2026/07/air-purifier.jpg?w=600&q=80" alt="Indoor Air Quality (IAQ) Solutions" loading="lazy" />
        </div>
        <div class="service-listing-body">
          <h3>Indoor Air Quality (IAQ) Solutions</h3>
          <p>Poor indoor air quality affects health, sleep, and comfort. Air Secure installs air purifiers, UV germicidal lights, whole-home dehumidifiers, and advanced filtration systems to create a healthier indoor environment.</p>
          <div class="service-listing-tags">
            <span class="service-tag">Air Purifiers</span>
            <span class="service-tag">UV Lights</span>
            <span class="service-tag">24/7 Service</span>
          </div>
          <a href="<?php echo esc_url( home_url( '/services/indoor-air-quality-iaq-solutions/' ) ); ?>" class="btn-primary" style="margin-top:24px;">Learn More <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
        </div>
      </div>

      <div class="service-listing-card fade-up">
        <div class="service-listing-img">
          <img src="https://airsecureinc.net/wp-content/uploads/2025/12/cca-body-furnace-02.webp?w=600&q=80" alt="Commercial HVAC Services" loading="lazy" />
        </div>
        <div class="service-listing-body">
          <h3>Commercial HVAC Services</h3>
          <p>Commercial HVAC systems demand specialized expertise. Air Secure provides comprehensive commercial HVAC maintenance, emergency repairs, and system replacements designed to minimize downtime and protect your business operations.</p>
          <div class="service-listing-tags">
            <span class="service-tag">Rooftop Units</span>
            <span class="service-tag">Commercial</span>
            <span class="service-tag">24/7 Service</span>
          </div>
          <a href="<?php echo esc_url( home_url( '/services/commercial-hvac-repair/' ) ); ?>" class="btn-primary" style="margin-top:24px;">Learn More <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
        </div>
      </div>

      <div class="service-listing-card fade-up">
        <div class="service-listing-img">
          <img src="https://airsecureinc.net/wp-content/uploads/2025/12/Furnace-Repair-Oakville-Trust-Us-for-Expert-Repairs.jpg?w=600&q=80" alt="Furnace Repair Service" loading="lazy" />
        </div>
        <div class="service-listing-body">
          <h3>Furnace Repair Service</h3>
          <p>A failing furnace is a safety risk and a comfort crisis. Our furnace repair specialists diagnose gas, electric, and heat pump furnaces quickly, delivering reliable fixes that restore safe, efficient heat without unnecessary delays.</p>
          <div class="service-listing-tags">
            <span class="service-tag">Diagnostics</span>
            <span class="service-tag">Emergency</span>
            <span class="service-tag">24/7 Service</span>
          </div>
          <a href="<?php echo esc_url( home_url( '/services/furnace-repair-service/' ) ); ?>" class="btn-primary" style="margin-top:24px;">Learn More <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section contact-cta">
  <div class="container">
    <div class="contact-card">
      <div class="contact-card-pattern"></div>
      <div class="contact-card-content">
        <span class="eyebrow eyebrow-glass">Book Trusted Service</span>
        <h2 class="section-title text-white">Schedule Your Service Today</h2>
        <p class="body-text text-white-80 contact-subtitle">Enjoy a safer, more comfortable home with Air Secure. Our team is ready to help reach out and experience the difference trusted HVAC care makes.</p>
        <div class="contact-tiles">
          <a href="tel:9195358442" class="contact-tile">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-red-light"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <p class="contact-tile-label">Call Us</p>
            <p class="contact-tile-value">(919) 535-8442</p>
          </a>
          <a href="mailto:ritchie.smith@yahoo.com" class="contact-tile">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-red-light"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            <p class="contact-tile-label">Email Us</p>
            <p class="contact-tile-value">Send a Message</p>
          </a>
          <div class="contact-tile">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-red-light"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            <p class="contact-tile-label">Visit Us</p>
            <p class="contact-tile-value">Cary, NC</p>
          </div>
        </div>
        <div class="contact-actions">
          <a href="tel:9195358442" class="btn-red btn-large">Get a Free Quote <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
          <a href="https://www.mysynchrony.com/mmc/M9209687400" target="_blank" class="btn-glass">Financing Options</a>
        </div>
        <div class="contact-hours">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          Open 24/7 · 365 Days a Year
        </div>
      </div>
    </div>
  </div>
</section>

<?php 
get_footer(); 
?>