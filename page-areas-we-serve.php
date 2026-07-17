<?php
/**
 * Template Name: Areas We Serve
 * Description: Page template for the Areas We Serve page.
 */

get_header(); 

?>

<section class="page-hero">
  <div class="page-hero-bg">
    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&q=80" alt="Wake County NC HVAC service area" />
    <div class="page-hero-overlay"></div>
  </div>
  <div class="container">
    <nav class="breadcrumb">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumb-sep">›</span><span>Areas We Serve</span>
    </nav>
    <h1>Trusted HVAC Service Across <span style="color:#f87171;">the Triangle, NC</span></h1>
    <p class="page-hero-sub">Air Secure Co., LLC proudly serves homeowners and businesses throughout Wake County and the greater Triangle region. If you're in our service area, expert HVAC help is just one call away 24/7, 365 days a year.</p>
    <div class="page-hero-actions">
      <a href="tel:9195358442" class="btn-red btn-large">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        Call (919) 535-8442
      </a>
      <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="btn-glass">Request a Quote</a>
    </div>
  </div>
</section>

<section class="section areas-map-section">
  <div class="container">
    <div class="section-head-center fade-up">
      <span class="eyebrow eyebrow-blue">Service Area</span>
      <h2 class="section-title">19+ Communities We <span class="text-gradient">Proudly Serve</span></h2>
      <p class="section-subtitle">From Cary and Raleigh to Lillington and Zebulon, Air Secure's certified HVAC technicians cover the entire Triangle region with fast, expert service.</p>
    </div>
    <div class="area-cards-grid">
      <a href="<?php echo esc_url( home_url( '/areas-we-serve/angier-nc/' ) ); ?>" class="area-full-card fade-up" style="background-image: url('https://airsecureinc.net/wp-content/uploads/2025/12/Visit-The-Enchanting-Town-In-North-Carolina-Of-Angier-300x168.jpg');">
        <div class="area-card-pin"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><p class="area-card-name">Angier, NC</p><p class="area-card-label">HVAC Services Available</p></div>
      </a>
      <a href="<?php echo esc_url( home_url( '/areas-we-serve/apex-nc/' ) ); ?>" class="area-full-card fade-up" style="background-image: url('https://airsecureinc.net/wp-content/uploads/2025/12/Apex-NC-300x199.jpg');">
        <div class="area-card-pin"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><p class="area-card-name">Apex, NC</p><p class="area-card-label">HVAC Services Available</p></div>
      </a>
      <a href="<?php echo esc_url( home_url( '/areas-we-serve/cary-nc/' ) ); ?>" class="area-full-card fade-up" style="background-image: url('https://airsecureinc.net/wp-content/uploads/2025/12/Cary-NC-300x200.jpg');">
        <div class="area-card-pin"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><p class="area-card-name">Cary, NC</p><p class="area-card-label">HVAC Services Available</p></div>
      </a>
      <a href="<?php echo esc_url( home_url( '/areas-we-serve/chapel-hill-nc/' ) ); ?>" class="area-full-card fade-up" style="background-image: url('https://airsecureinc.net/wp-content/uploads/2025/12/Chapel-Hill-NC-300x200.jpg');">
        <div class="area-card-pin"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><p class="area-card-name">Chapel Hill, NC</p><p class="area-card-label">HVAC Services Available</p></div>
      </a>
      <a href="<?php echo esc_url( home_url( '/areas-we-serve/clayton-nc/' ) ); ?>" class="area-full-card fade-up" style="background-image: url('https://airsecureinc.net/wp-content/uploads/2025/12/Clayton-NC-300x200.jpg');">
        <div class="area-card-pin"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><p class="area-card-name">Clayton, NC</p><p class="area-card-label">HVAC Services Available</p></div>
      </a>
      <a href="<?php echo esc_url( home_url( '/areas-we-serve/fuquay-varina-nc/' ) ); ?>" class="area-full-card fade-up" style="background-image: url('https://airsecureinc.net/wp-content/uploads/2025/12/Fuquay-Varina-NC-300x167.jpg');">
        <div class="area-card-pin"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><p class="area-card-name">Fuquay-Varina, NC</p><p class="area-card-label">HVAC Services Available</p></div>
      </a>
      <a href="<?php echo esc_url( home_url( '/areas-we-serve/garner-nc/' ) ); ?>" class="area-full-card fade-up" style="background-image: url('https://airsecureinc.net/wp-content/uploads/2025/12/Garner-NC-300x169.jpg');">
        <div class="area-card-pin"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><p class="area-card-name">Garner, NC</p><p class="area-card-label">HVAC Services Available</p></div>
      </a>
      <a href="<?php echo esc_url( home_url( '/areas-we-serve/hillsborough-nc/' ) ); ?>" class="area-full-card fade-up" style="background-image: url('https://airsecureinc.net/wp-content/uploads/2025/12/Hillsborough-NC-300x200.jpg');">
        <div class="area-card-pin"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><p class="area-card-name">Hillsborough, NC</p><p class="area-card-label">HVAC Services Available</p></div>
      </a>
      <a href="<?php echo esc_url( home_url( '/areas-we-serve/holly-springs-nc/' ) ); ?>" class="area-full-card fade-up" style="background-image: url('https://airsecureinc.net/wp-content/uploads/2025/12/Holly-Springs-NC.jpg');">
        <div class="area-card-pin"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><p class="area-card-name">Holly Springs, NC</p><p class="area-card-label">HVAC Services Available</p></div>
      </a>
      <a href="<?php echo esc_url( home_url( '/areas-we-serve/knightdale-nc/' ) ); ?>" class="area-full-card fade-up" style="background-image: url('https://airsecureinc.net/wp-content/uploads/2025/12/Knightdale-NC-300x169.jpg');">
        <div class="area-card-pin"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><p class="area-card-name">Knightdale, NC</p><p class="area-card-label">HVAC Services Available</p></div>
      </a>
      <a href="<?php echo esc_url( home_url( '/areas-we-serve/lillington-nc/' ) ); ?>" class="area-full-card fade-up" style="background-image: url('https://airsecureinc.net/wp-content/uploads/2025/12/Lillington-NC-300x225.jpg');">
        <div class="area-card-pin"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><p class="area-card-name">Lillington, NC</p><p class="area-card-label">HVAC Services Available</p></div>
      </a>
      <a href="<?php echo esc_url( home_url( '/areas-we-serve/morrisville-nc/' ) ); ?>" class="area-full-card fade-up" style="background-image: url('https://airsecureinc.net/wp-content/uploads/2025/12/Mooresville-NC-300x198.jpg');">
        <div class="area-card-pin"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><p class="area-card-name">Morrisville, NC</p><p class="area-card-label">HVAC Services Available</p></div>
      </a>
      <a href="<?php echo esc_url( home_url( '/areas-we-serve/new-hill-nc/' ) ); ?>" class="area-full-card fade-up" style="background-image: url('https://airsecureinc.net/wp-content/uploads/2025/12/New-Hill-NC-300x200.jpg');">
        <div class="area-card-pin"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><p class="area-card-name">New Hill, NC</p><p class="area-card-label">HVAC Services Available</p></div>
      </a>
      <a href="<?php echo esc_url( home_url( '/areas-we-serve/pittsboro-nc/' ) ); ?>" class="area-full-card fade-up" style="background-image: url('https://airsecureinc.net/wp-content/uploads/2025/12/Pittsboro-NC-300x199.jpg');">
        <div class="area-card-pin"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><p class="area-card-name">Pittsboro, NC</p><p class="area-card-label">HVAC Services Available</p></div>
      </a>
      <a href="<?php echo esc_url( home_url( '/areas-we-serve/raleigh-nc/' ) ); ?>" class="area-full-card fade-up" style="background-image: url('https://airsecureinc.net/wp-content/uploads/2025/12/Raleigh-NC-300x169.jpg');">
        <div class="area-card-pin"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><p class="area-card-name">Raleigh, NC</p><p class="area-card-label">HVAC Services Available</p></div>
      </a>
      <a href="<?php echo esc_url( home_url( '/areas-we-serve/wake-forest-nc/' ) ); ?>" class="area-full-card fade-up" style="background-image: url('https://airsecureinc.net/wp-content/uploads/2025/12/Wake-forest-NC-1-300x188.jpg');">
        <div class="area-card-pin"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><p class="area-card-name">Wake Forest, NC</p><p class="area-card-label">HVAC Services Available</p></div>
      </a>
      <a href="<?php echo esc_url( home_url( '/areas-we-serve/wendell-nc/' ) ); ?>" class="area-full-card fade-up" style="background-image: url('https://airsecureinc.net/wp-content/uploads/2025/12/Wendell-NC-300x225.jpg');">
        <div class="area-card-pin"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><p class="area-card-name">Wendell, NC</p><p class="area-card-label">HVAC Services Available</p></div>
      </a>
      <a href="<?php echo esc_url( home_url( '/areas-we-serve/willow-springs-nc/' ) ); ?>" class="area-full-card fade-up" style="background-image: url('https://airsecureinc.net/wp-content/uploads/2025/12/Willow-Springs-NC-1-300x164.jpg');">
        <div class="area-card-pin"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><p class="area-card-name">Willow Springs, NC</p><p class="area-card-label">HVAC Services Available</p></div>
      </a>
      <a href="<?php echo esc_url( home_url( '/areas-we-serve/zebulon-nc/' ) ); ?>" class="area-full-card fade-up" style="background-image: url('https://airsecureinc.net/wp-content/uploads/2025/12/Zebulon-NC-300x244.jpg');">
        <div class="area-card-pin"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><p class="area-card-name">Zebulon, NC</p><p class="area-card-label">HVAC Services Available</p></div>
      </a>
    </div>
  </div>
</section>

<section class="section" style="background:#fff;">
  <div class="container">
    <div class="content-grid">
      <div class="fade-up">
        <span class="eyebrow eyebrow-blue">About Our Service Area</span>
        <h2 class="section-title">Why Wake County Trusts <span class="text-gradient">Air Secure</span></h2>
        <p class="body-text" style="font-size: 16px;">Air Secure Co., LLC is based in Cary, NC right in the heart of the Triangle. Our central location means we can reach virtually any community in Wake, Chatham, Johnston, and Orange counties quickly, ensuring fast response times whether you're in Raleigh, Chapel Hill, or rural areas like New Hill and Lillington.</p>
        <ul class="feature-list" style="margin-top:28px;">
          <li><span class="feature-dot"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></span>Based in Cary, NC central Triangle location</li>
          <li><span class="feature-dot"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></span>Serving 19+ communities across Wake County</li>
          <li><span class="feature-dot"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></span>24/7 emergency service always available</li>
          <li><span class="feature-dot"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></span>Stocked service vehicles for same-day repairs</li>
          <li><span class="feature-dot"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></span>BBB A+ accredited trusted by thousands of families</li>
        </ul>
      </div>
      <div class="content-img-box fade-up delay-200">
        <img src="https://airsecureinc.net/wp-content/uploads/2025/11/Professional-Heat-Pump-Repair-2025_-Signs-Costs-and-What-Pros-Check.jpg" alt="HVAC service across Wake County NC" loading="lazy" />
        <div class="content-badge">
          <p class="content-badge-text">19+ Communities</p>
          <p class="content-badge-sub">Wake County & the Triangle</p>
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