<?php
/**
 * Template Name: About Us
 * Description: Custom page template for the About Us page layout.
 */

get_header(); 
?>

<!-- HERO SECTION -->
<section class="page-hero">
  <div class="page-hero-bg">
    <img src="https://images.unsplash.com/photo-1621905251189-08b45d6a269e?w=1400&q=80" alt="Air Secure HVAC team at work" />
    <div class="page-hero-overlay"></div>
  </div>
  <div class="container">
    <nav class="breadcrumb">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumb-sep">›</span><span>About Us</span>
    </nav>
    <h1>North Carolina's Most <span style="color:#f87171;">Trusted</span> HVAC Experts</h1>
    <p class="page-hero-sub">Air Secure Co., LLC was built on a simple promise: deliver honest, expert HVAC service that genuinely improves your comfort and protects your investment.</p>
    <div class="page-hero-actions">
      <a href="tel:9195358442" class="btn-red btn-large">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        Call (919) 535-8442
      </a>
      <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'contact-us' ) ) ?: home_url( '/contact-us/' ) ); ?>" class="btn-glass">Get a Free Quote</a>
    </div>
    <div class="page-hero-trust">
      <span class="page-hero-trust-item"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>BBB A+ Accredited</span>
      <span class="page-hero-trust-item"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>15+ Years Experience</span>
      <span class="page-hero-trust-item"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>4.9★ Rating · 327+ Reviews</span>
    </div>
  </div>
</section>

<!-- STORY -->
<section class="section about-story">
  <div class="container">
    <div class="about-grid">
      <div class="about-img-stack fade-up">
        <div class="about-img-main">
          <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=800&q=80" alt="Air Secure HVAC technician working" loading="lazy" />
        </div>
        <div class="about-badge">
          <div style="font-size:2.5rem;font-weight:800;font-family:var(--font-heading);color:var(--navy);">15+</div>
          <div style="font-size:14px;color:var(--slate-600);font-family:var(--font-heading);">Years of Excellence</div>
        </div>
      </div>
      <div class="fade-up delay-200">
        <span class="eyebrow eyebrow-blue">Our Story</span>
        <h2 class="section-title">Built on Integrity, <span class="text-gradient">Driven by Comfort</span></h2>
        <p class="body-text">Air Secure Co., LLC was founded right here in Cary, NC with one mission: deliver HVAC services that Wake County homeowners and businesses can genuinely rely on. What started as a small, local operation has grown into a trusted name throughout the Triangle. Every call we take, every system we service, and every home we enter is treated with the same care and professionalism.</p>
        <ul class="feature-list" style="margin-top:28px;">
          <li><span class="feature-dot"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></span>Fully licensed & insured HVAC contractor in NC</li>
          <li><span class="feature-dot"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></span>BBB A+ accredited with hundreds of 5-star reviews</li>
          <li><span class="feature-dot"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></span>Serving Cary, Raleigh, Apex, and all surrounding areas</li>
          <li><span class="feature-dot"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></span>24/7 emergency response 365 days a year</li>
          <li><span class="feature-dot"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></span>Transparent pricing with zero hidden fees</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- STATS -->
<section class="section stats">
  <div class="stats-bg"><img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1400&q=80" alt="" loading="lazy" /><div class="stats-bg-overlay"></div></div>
  <div class="container">
    <div class="section-head-center fade-up" style="color:#fff;">
      <span class="eyebrow eyebrow-glass">By the Numbers</span>
      <h2 class="section-title text-white">Air Secure at a Glance</h2>
    </div>
    <div class="stats-grid">
      <div class="stat-card fade-up"><p class="stat-value" data-target="4900" data-suffix="+">98%</p><p class="stat-label">Satisfied Clients</p></div>
      <div class="stat-card fade-up delay-100"><p class="stat-value" data-target="15" data-suffix="+">92%</p><p class="stat-label">Systems Serviced</p></div>
      <div class="stat-card fade-up delay-200"><p class="stat-value" data-target="98" data-suffix="%">99%</p><p class="stat-label">Success Rate</p></div>
      <div class="stat-card fade-up delay-300"><p class="stat-value" data-target="327" data-suffix="+">95%</p><p class="stat-label">Repeat Customers</p></div>
    </div>
  </div>
</section>

<!-- VALUES -->
<section class="content-section alt">
    <div class="container" bis_skin_checked="1">
        <div class="section-head-center" bis_skin_checked="1">
            <span class="eyebrow eyebrow-red">Our Values</span>
            <h2 class="section-title">What Drives <span class="text-gradient">Everything We Do</span></h2>
        </div>
        <div class="why-features" style="margin-top: 0;" bis_skin_checked="1">
                            <div class="why-feature" bis_skin_checked="1">
                    <div class="why-feature-top" bis_skin_checked="1">
                        <div class="why-feature-icon" bis_skin_checked="1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"></path><path d="m9 12 2 2 4-4"></path></svg>                        </div>
                        <div bis_skin_checked="1">
                            <h3 class="why-feature-title">Honesty First</h3>
                            <p class="why-feature-desc">We tell you what your system needs not what makes us the most money. Transparent pricing, honest assessments, and straightforward communication on every visit.</p>
                        </div>
                    </div>
                </div>
                            <div class="why-feature" bis_skin_checked="1">
                    <div class="why-feature-top" bis_skin_checked="1">
                        <div class="why-feature-icon" bis_skin_checked="1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>                        </div>
                        <div bis_skin_checked="1">
                            <h3 class="why-feature-title">Quality Workmanship</h3>
                            <p class="why-feature-desc">Every repair, installation, and tune-up is performed to manufacturer specifications and industry best practices. We never cut corners or use substandard parts.</p>
                        </div>
                    </div>
                </div>
                            <div class="why-feature" bis_skin_checked="1">
                    <div class="why-feature-top" bis_skin_checked="1">
                        <div class="why-feature-icon" bis_skin_checked="1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path></svg>                        </div>
                        <div bis_skin_checked="1">
                            <h3 class="why-feature-title">Customer Care</h3>
                            <p class="why-feature-desc">Your comfort and safety are our priority. We treat your home with respect, clean up after ourselves, and stand behind our work with a satisfaction guarantee.</p>
                        </div>
                    </div>
                </div>
                            <div class="why-feature" bis_skin_checked="1">
                    <div class="why-feature-top" bis_skin_checked="1">
                        <div class="why-feature-icon" bis_skin_checked="1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path><circle cx="12" cy="10" r="3"></circle></svg>                        </div>
                        <div bis_skin_checked="1">
                            <h3 class="why-feature-title">Community Commitment</h3>
                            <p class="why-feature-desc">We live and work in the Triangle. Our customers are our neighbors, and we are committed to making our community a more comfortable place to live.</p>
                        </div>
                    </div>
                </div>
                    </div>
    </div>
</section>

<!-- REVIEWS -->
<section class="section testimonials">
  <div class="testimonials-glow testimonials-glow-blue"></div>
  <div class="testimonials-glow testimonials-glow-red"></div>
  <div class="container">
    <div class="section-head-center fade-up">
      <span class="eyebrow eyebrow-blue">Customer Reviews</span>
      <h2 class="section-title">What Our Clients <span class="text-gradient">Say</span></h2>
    </div>
    <div class="testimonials-grid">
      <div class="testimonial-card fade-up">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="testimonial-quote"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/></svg>
        <div class="testimonial-stars"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#facc15" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#facc15" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#facc15" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#facc15" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#facc15" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></div>
        <p>"Air Secure is genuinely the best HVAC company I've ever used. Honest, fast, and incredibly professional. Won't call anyone else."</p>
        <div class="testimonial-author">
          <div class="testimonial-avatar">J</div>
          <div><p class="testimonial-name">Jennifer M.</p><p class="testimonial-city">Cary, NC</p></div>
        </div>
      </div>
      <div class="testimonial-card fade-up">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="testimonial-quote"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/></svg>
        <div class="testimonial-stars"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#facc15" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#facc15" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#facc15" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#facc15" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#facc15" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></div>
        <p>"Called at midnight with a furnace failure and they had someone at my door within the hour. Remarkable service and fair pricing."</p>
        <div class="testimonial-author">
          <div class="testimonial-avatar">D</div>
          <div><p class="testimonial-name">David R.</p><p class="testimonial-city">Raleigh, NC</p></div>
        </div>
      </div>
      <div class="testimonial-card fade-up">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="testimonial-quote"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/></svg>
        <div class="testimonial-stars"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#facc15" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#facc15" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#facc15" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#facc15" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#facc15" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></div>
        <p>"They installed our entire IAQ system and the difference in air quality is night and day. My family breathes so much better now."</p>
        <div class="testimonial-author">
          <div class="testimonial-avatar">P</div>
          <div><p class="testimonial-name">Priya S.</p><p class="testimonial-city">Apex, NC</p></div>
        </div>
      </div>
      <div class="testimonial-card fade-up">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="testimonial-quote"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/></svg>
        <div class="testimonial-stars"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#facc15" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#facc15" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#facc15" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#facc15" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#facc15" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></div>
        <p>"Used Air Secure for our commercial space. Zero downtime, expert work, and a team that actually cares about getting it right."</p>
        <div class="testimonial-author">
          <div class="testimonial-avatar">M</div>
          <div><p class="testimonial-name">Marcus T.</p><p class="testimonial-city">Morrisville, NC</p></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT CTA -->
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
          <a href="https://www.mysynchrony.com/mmc/M9209687400" target="_blank" rel="noopener" class="btn-glass">Financing Options</a>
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