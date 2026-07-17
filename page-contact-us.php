<?php
/**
 * Template Name: Contact Us
 * Description: Page template for the Contact Us page.
 */

get_header(); 

?>

<section class="page-hero">
  <div class="page-hero-bg">
    <img src="https://images.unsplash.com/photo-1423666639041-f56000c27a9a?w=1400&q=80" alt="Contact Air Secure HVAC" />
    <div class="page-hero-overlay"></div>
  </div>
  <div class="container">
    <nav class="breadcrumb">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumb-sep">›</span><span>Contact Us</span>
    </nav>
    <h1>Let's Get Your <span style="color:#f87171;">Comfort</span> Restored</h1>
    <p class="page-hero-sub">Reach out by phone, email, or form. Our team responds fast day or night, 365 days a year. Expert HVAC help is just one call away.</p>
    <div class="page-hero-trust">
      <span class="page-hero-trust-item"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>24/7 Emergency Response</span>
      <span class="page-hero-trust-item"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>Free Quotes Available</span>
      <span class="page-hero-trust-item"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg>Fast Response Times</span>
    </div>
  </div>
</section>

<section class="section contact-form-section">
  <div class="container">
    <div class="contact-page-grid">
      <div class="contact-form-card fade-up">
        <span class="eyebrow eyebrow-blue">Send Us a Message</span>
        <h2 class="section-title" style="font-size:1.75rem;margin-bottom:28px;">Request a Free Quote</h2>
      <?php echo do_shortcode('[wpforms id="378"]'); ?>
      </div>

      <div class="fade-up delay-200">
        <div class="contact-info-card">
          <span class="eyebrow eyebrow-glass">Contact Information</span>
          <h3 style="font-size:1.5rem;font-weight:700;color:#fff;margin-bottom:32px;">We're Here When You Need Us</h3>
          <div class="contact-info-item">
            <div class="contact-info-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#f87171" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg></div>
            <div><p class="contact-info-label">Phone (24/7 Emergency Line)</p><p class="contact-info-value"><a href="tel:9195358442" style="color:#fff;">(919) 535-8442</a></p></div>
          </div>
          <div class="contact-info-item">
            <div class="contact-info-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#f87171" stroke-width="2"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg></div>
            <div><p class="contact-info-label">Email</p><p class="contact-info-value"><a href="mailto:ritchie.smith@yahoo.com" style="color:#fff;">ritchie.smith@yahoo.com</a></p></div>
          </div>
          <div class="contact-info-item">
            <div class="contact-info-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#f87171" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
            <div><p class="contact-info-label">Office Address</p><p class="contact-info-value">101 Woodwinds Industrial Ct, Suite G<br>Cary, NC 27511</p></div>
          </div>
          <div class="contact-info-item">
            <div class="contact-info-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#f87171" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
            <div><p class="contact-info-label">Hours</p><p class="contact-info-value">Open 24/7 365 Days a Year</p></div>
          </div>
          <div style="margin-top:32px;padding-top:28px;border-top:1px solid rgba(255,255,255,0.15);">
            <p style="font-size:13px;color:rgba(255,255,255,0.6);margin-bottom:12px;font-family:var(--font-heading);text-transform:uppercase;letter-spacing:0.05em;">Financing Available</p>
            <a href="https://www.mysynchrony.com/mmc/M9209687400" target="_blank" style="display:inline-flex;align-items:center;gap:10px;padding:12px 20px;border-radius:12px;background:rgba(255,255,255,0.1);border:1px solid rgba(255,203,0,0.4);">
              <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/synchrony.svg' ) ); ?>" alt="Synchrony" style="height:24px;" />
              <span style="color:#FBC600;font-family:var(--font-heading);font-weight:600;font-size:13px;">Apply for Financing →</span>
            </a>
          </div>
        </div>

        <div style="margin-top:28px;border-radius:20px;overflow:hidden;box-shadow:var(--shadow-luxe);">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3231.9!2d-78.7811!3d35.7915!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzXCsDQ3JzI5LjQiTiA3OMKwNDYnNTIuMCJX!5e0!3m2!1sen!2sus!4v1600000000000" width="100%" height="240" style="border:0;display:block;" allowfullscreen loading="lazy"></iframe>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section faq" style="background:#f8fafc;">
  <div class="container">
    <div class="section-head-center fade-up">
      <span class="eyebrow eyebrow-blue">Common Questions</span>
      <h2 class="section-title">Frequently Asked <span class="text-gradient">Questions</span></h2>
    </div>
    <div class="faq-list"><div class="faq-item fade-up">
      <div class="faq-q">What areas does Air Secure serve?<span class="faq-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></span></div>
      <div class="faq-a">Air Secure Co., LLC serves all of Wake County and surrounding areas including Cary, Raleigh, Apex, Chapel Hill, Morrisville, Garner, Clayton, Fuquay-Varina, Holly Springs, Knightdale, Wake Forest, Wendell, Zebulon, and many more communities throughout the Triangle.</div>
    </div>
<div class="faq-item fade-up">
      <div class="faq-q">How quickly can Air Secure respond to an emergency?<span class="faq-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></span></div>
      <div class="faq-a">We offer 24/7 emergency HVAC service and strive to respond to urgent calls as quickly as possible often within the same day. Our dispatch team is available around the clock, 365 days a year.</div>
    </div>
<div class="faq-item fade-up">
      <div class="faq-q">Does Air Secure offer free estimates?<span class="faq-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></span></div>
      <div class="faq-a">Yes! We provide free estimates on HVAC installations and replacements. For diagnostic or repair services, a trip charge may apply, which is credited toward the repair if you choose to proceed with us.</div>
    </div>
<div class="faq-item fade-up">
      <div class="faq-q">Does Air Secure offer financing?<span class="faq-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></span></div>
      <div class="faq-a">Absolutely. We partner with Synchrony Financial to offer flexible financing options that make HVAC upgrades and installations affordable. Visit mysynchrony.com or ask our team about current promotions.</div>
    </div>
<div class="faq-item fade-up">
      <div class="faq-q">Is Air Secure licensed and insured?<span class="faq-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></span></div>
      <div class="faq-a">Yes. Air Secure Co., LLC is fully licensed, bonded, and insured in North Carolina. We are also BBB A+ accredited, reflecting our commitment to quality and customer satisfaction.</div>
    </div>
</div>
  </div>
</section>



<?php 
get_footer(); 
?>