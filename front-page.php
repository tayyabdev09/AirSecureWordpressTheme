<?php 
get_header(); 
?>

<style>
/* Visually hidden h1 for SEO — JS replaces #heroText innerHTML on load */
.seo-h1 {
  position: absolute;
  width: 1px;
  height: 1px;
  padding: 0;
  margin: -1px;
  overflow: hidden;
  clip: rect(0, 0, 0, 0);
  white-space: nowrap;
  border: 0;
}
</style>

<section class="hero" id="home">
  <div class="hero-slides" id="heroSlides">
    <div class="hero-slide active" style="background-image:url('https://media.base44.com/images/public/6a57b412d0e8c746582ec321/a430a1bef_generated_b4abacdf.png')"></div>
    <div class="hero-slide" style="background-image:url('https://media.base44.com/images/public/6a57b412d0e8c746582ec321/4c2478c35_generated_25811425.png')"></div>
    <div class="hero-slide" style="background-image:url('https://media.base44.com/images/public/6a57b412d0e8c746582ec321/7238b7642_generated_c70ffbde.png')"></div>
  </div>
  <div class="hero-overlay-left"></div>
  <div class="hero-overlay-bottom"></div>

  <div class="container hero-content">
    <div class="hero-text" id="heroText">
      <!-- SEO: static h1 for crawlers; JS replaces this container content on load -->
      <h1 class="seo-h1">Reliable Heating &amp; Cooling Experts Nearby</h1>
    </div>
  </div>

  <button class="hero-arrow hero-arrow-left" id="heroPrev" aria-label="Previous slide">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
  </button>
  <button class="hero-arrow hero-arrow-right" id="heroNext" aria-label="Next slide">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
  </button>

  <div class="hero-dots" id="heroDots"></div>
</section>

<section class="trust-bar">
  <div class="container">
    <div class="trust-heading">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="trust-heading-icon"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
      <span>Trusted Brands & Accreditations</span>
    </div>
    <div class="trust-marquee-wrap">
      <div class="trust-marquee" id="trustMarquee"></div>
      <div class="trust-fade-left"></div>
      <div class="trust-fade-right"></div>
    </div>
  </div>
</section>

<section class="section about" id="about">
  <div class="container about-grid">
    <div class="about-image-wrap">
      <div class="about-image-box">
        <img src="https://airsecureinc.net/wp-content/uploads/2026/07/air-secure-team-1.jpg" alt="Air Secure Co. HVAC technician team in Cary NC" loading="lazy" />
        <div class="about-image-overlay"></div>
      </div>
      <div class="about-badge">
        <div class="about-badge-icon">15+</div>
        <div><p class="about-badge-title">Years of</p><p class="about-badge-sub">Trusted Service</p></div>
      </div>
      <div class="about-decor-circle"></div>
      <div class="about-decor-dot"></div>
    </div>

    <div class="about-content">
      <span class="eyebrow eyebrow-blue">Your Comfort, Our Priority</span>
      <h2 class="section-title">Complete HVAC Solutions Built on <span class="text-gradient">Reliability & Trust</span></h2>
      <p class="body-text"><strong>Air Secure</strong> provides complete HVAC solutions built around reliability, safety, and long-term performance. Whether your AC isn't cooling, your furnace stops working, or indoor air feels unhealthy, our trained technicians diagnose issues quickly and deliver trustworthy fixes.</p>
      <p class="body-text">From tune-ups to full replacements, we ensure comfortable living all year serving homes and businesses across Wake County with honesty and precision.</p>
      <ul class="about-points">
        <li><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.801 10A10 10 0 1 1 17 3.335"/><path d="m9 11 3 3L22 4"/></svg> Fast response for every call</li>
        <li><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.801 10A10 10 0 1 1 17 3.335"/><path d="m9 11 3 3L22 4"/></svg> Quality work at fair pricing</li>
        <li><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.801 10A10 10 0 1 1 17 3.335"/><path d="m9 11 3 3L22 4"/></svg> Licensed & insured technicians</li>
        <li><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.801 10A10 10 0 1 1 17 3.335"/><path d="m9 11 3 3L22 4"/></svg> Year-round seasonal expertise</li>
      </ul>
      <a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="btn-primary">
        About Air Secure
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
    </div>
  </div>
</section>

<section class="section services" id="services">
  <div class="services-pattern"></div>
  <div class="container">
    <div class="section-head-center">
      <span class="eyebrow eyebrow-red">Our Services</span>
      <h2 class="section-title">Full HVAC Solutions <span class="text-gradient">Delivered</span></h2>
      <p class="section-subtitle">From precision repairs to energy-efficient installations, our certified team keeps your home and business comfortable in every season.</p>
    </div>
    <div class="services-grid" id="servicesGrid"></div>
  </div>
</section>

<section class="section why" id="why">
  <div class="container why-grid">
    <div class="why-left">
      <span class="eyebrow eyebrow-blue">Why Air Secure</span>
      <h2 class="section-title">The Comfort Standard for the <span class="text-gradient">Triangle</span></h2>
      <p class="body-text">We don't just fix systems we build trust. Every service is backed by certifications, fair pricing, and a commitment to your comfort.</p>
      <div class="why-promise">
        <p class="why-promise-title">The Air Secure Promise</p>
        <p class="why-promise-text">Honest work, transparent pricing, and dependable support every job, every season.</p>
      </div>
    </div>
    <div class="why-features" id="whyFeatures"></div>
  </div>
</section>

<section class="section process" id="process">
  <div class="container">
    <div class="section-head-center">
      <span class="eyebrow eyebrow-blue">How We Work</span>
      <h2 class="section-title">Comfort Restored in <span class="text-gradient">Four Simple Steps</span></h2>
    </div>
    <div class="process-grid" id="processGrid"></div>
  </div>
</section>

<section class="section stats" id="stats">
  <div class="stats-bg">
    <img src="https://media.base44.com/images/public/6a57b412d0e8c746582ec321/b2f288555_generated_57639bf3.png" alt="HVAC condenser coils" loading="lazy" />
    <div class="stats-bg-overlay"></div>
  </div>
  <div class="container">
    <div class="section-head-center">
      <span class="eyebrow eyebrow-glass">Proven Performance</span>
      <h2 class="section-title text-white">Results You Can Trust</h2>
    </div>
    <div class="stats-grid" id="statsGrid"></div>
  </div>
</section>


<section class="section iaq" id="iaq">
  <div class="container iaq-grid">
    <div class="iaq-content">
      <span class="eyebrow eyebrow-green">Airflow · Indoor Air Quality</span>
      <h2 class="section-title">Breathe Cleaner, <span class="text-gradient">Safer Indoor Air</span></h2>
      <p class="body-text">Indoor air quality affects health, energy efficiency, and overall comfort. Dust, pollen, odors, and contaminants accumulate inside homes and businesses especially during heavy HVAC use. Our IAQ solutions include air purifiers, filters, UV lights, humidity control, and ventilation improvements to maintain a cleaner, safer environment.</p>
      <ul class="iaq-points">
        <li><span class="check-circle"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span> Cleaner air with advanced purification</li>
        <li><span class="check-circle"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span> Reduce allergens for healthier breathing</li>
        <li><span class="check-circle"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span> Improve airflow throughout your home</li>
      </ul>
      <a href="<?php echo esc_url( home_url( '/services/indoor-air-quality-iaq-solutions/' ) ); ?>" class="btn-primary">
        Explore IAQ Solutions
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
    </div>
    <div class="iaq-image-wrap">
      <div class="iaq-glow"></div>
      <div class="iaq-image-box">
        <img src="https://media.base44.com/images/public/6a57b412d0e8c746582ec321/f4199b506_generated_93237d6d.png" alt="Indoor air quality system with UV light purification" loading="lazy" />
        <div class="iaq-badge">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.7 7.7a2.5 2.5 0 1 1 1.8 4.3H2M9.6 4.6A2 2 0 1 1 11 8H2M12.6 19.4A2 2 0 1 0 14 16H2"/></svg>
          <div><p class="iaq-badge-title">99% Cleaner Air</p><p class="iaq-badge-sub">UV + Filtration</p></div>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="section areas" id="areas">
  <div class="areas-bg">
    <img src="https://airsecureinc.net/wp-content/uploads/2026/07/air-secure-team-1.jpg" alt="North Carolina Triangle area landscape" loading="lazy" />
    <div class="areas-bg-overlay"></div>
  </div>
  <div class="container areas-grid">
    <div class="areas-content">
      <span class="eyebrow eyebrow-glass">Areas We Serve</span>
      <h2 class="section-title text-white">Proudly Serving the <span class="text-red-accent">Triangle, NC</span></h2>
      <p class="body-text text-white-80">From Cary to Raleigh, Apex to Wake Forest Air Secure brings fast, reliable HVAC service to homes and businesses across 19 North Carolina communities.</p>
      <a href="<?php echo esc_url( home_url( '/areas-we-serve/' ) ); ?>" class="btn-white">
        View All Areas
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
    </div>
    <div class="areas-chips" id="areasChips"></div>
  </div>
</section>



<section class="section testimonials" id="testimonials">
  <div class="testimonials-glow testimonials-glow-blue"></div>
  <div class="testimonials-glow testimonials-glow-red"></div>
  <div class="container">
    <div class="section-head-center">
      <span class="eyebrow eyebrow-red">Testimonials</span>
      <h2 class="section-title">What Our Neighbors <span class="text-gradient">Say</span></h2>
      <div class="testimonials-rating">
        <span class="stars" id="testStars"></span>
        <span class="testimonials-rating-text">4.9 average from 327+ happy customers</span>
      </div>
    </div>
    <div class="testimonials-grid" id="testimonialsGrid"></div>
  </div>
</section>

<section class="section emergency" id="emergency">
  <div class="emergency-bg">
    <img src="https://media.base44.com/images/public/6a57b412d0e8c746582ec321/7238b7642_generated_c70ffbde.png" alt="Air Secure service van at dusk" loading="lazy" />
    <div class="emergency-bg-overlay"></div>
  </div>
  <div class="container">
    <div class="emergency-content">
      <div class="emergency-badge">
        <span class="pulse-dot"></span>
        24/7 Emergency Service
      </div>
      <h2 class="section-title text-white">HVAC Problems Don't Wait.<br>Neither Do We.</h2>
      <p class="body-text text-white-80">Weak cooling, poor heating, rising bills, or noisy systems only get worse. Our experts quickly diagnose the problem and restore your comfort with reliable fixes take action now.</p>
      <div class="emergency-actions">
        <a href="tel:9195358442" class="btn-white btn-large">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-red"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          (919) 535-8442
        </a>
        <a href="<?php echo home_url('/contact-us/')?>" class="btn-glass">Contact Us</a>
      </div>
      <div class="emergency-trust">
        <span class="emergency-trust-item"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-red-light"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg> 24/7 Availability</span>
        <span class="emergency-trust-item"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-red-light"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg> Licensed & Insured</span>
        <span class="emergency-trust-item"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-red-light"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg> Fast Response</span>
      </div>
    </div>
  </div>
</section>

<section class="section contact-cta" id="contact">
  <div class="container">
    <div class="contact-card">
      <div class="contact-card-pattern"></div>
      <div class="contact-card-content">
        <span class="eyebrow eyebrow-glass">Book Trusted Service</span>
        <h2 class="section-title text-white">Schedule Your Service Today</h2>
        <p class="body-text text-white-80 contact-subtitle">Enjoy a safer, more comfortable home with Air Secure. Our team is ready to help reach out and experience the difference trusted HVAC care makes.</p>
        <div class="contact-tiles">
          <a href="tel:9195358442" class="contact-tile">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-red-light"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <p class="contact-tile-label">Call Us</p>
            <p class="contact-tile-value">(919) 535-8442</p>
          </a>
          <a href="mailto:ritchie.smith@yahoo.com" class="contact-tile">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-red-light"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            <p class="contact-tile-label">Email Us</p>
            <p class="contact-tile-value">Send a Message</p>
          </a>
          <div class="contact-tile">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-red-light"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            <p class="contact-tile-label">Visit Us</p>
            <p class="contact-tile-value">Cary, NC</p>
          </div>
        </div>
        <div class="contact-actions">
          <a href="tel:9195358442" class="btn-red btn-large">
            Get a Free Quote
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
          <a href="https://www.mysynchrony.com/mmc/M9209687400" target="_blank" rel="noopener noreferrer" class="btn-glass">Financing Options</a>
        </div>
        <div class="contact-hours">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          Open 24/7 · 365 Days a Year
        </div>
      </div>
    </div>
  </div>
</section>

<?php 
get_footer(); 
?>