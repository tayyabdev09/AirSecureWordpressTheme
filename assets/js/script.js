/* ==================== DATA ==================== */
const HERO_SLIDES = [
  {
    eyebrow: "Trusted HVAC Experts Since Day One",
    title: "Reliable Heating & Cooling Experts Nearby",
    subtitle: "Expert HVAC services delivering reliable heating, cooling, and indoor air comfort for Cary homes and surrounding North Carolina communities.",
    cta: { label: "Explore Services", href: "https://airsecureinc.net/services/" },
  },
  {
    eyebrow: "Fast Response When It Matters",
    title: "Fast Repairs When Comfort Problems Start",
    subtitle: "Air Secure responds quickly when your AC stops cooling or your heater fails, restoring reliable indoor comfort without delays or unnecessary stress.",
    cta: { label: "Get a Quote", href: "https://airsecureinc.net/contact-us/" },
  },
  {
    eyebrow: "Efficiency That Lasts",
    title: "Quality Installations For Long-Term Comfort",
    subtitle: "Upgrade your HVAC system with energy-efficient options designed to reduce costs, improve airflow, and maintain stable comfort through extreme temperatures.",
    cta: { label: "Contact Air Secure", href: "https://airsecureinc.net/contact-us/" },
  },
];


const SERVICES = [
  { title: "Air Conditioning Services", desc: "Complete AC repairs, installations, and tune-ups for stronger cooling performance year-round.", href: "https://airsecureinc.net/services/air-conditioning-service/", image: "https://media.base44.com/images/public/6a57b412d0e8c746582ec321/a430a1bef_generated_b4abacdf.png", icon: '<path d="M2 12h20M2 6h20M2 18h20"/>' },
  { title: "HVAC Maintenance & Tune-Up", desc: "Scheduled inspections and adjustments improving system durability and overall efficiency.", href: "https://airsecureinc.net/services/hvac-maintenance-tune-up-service/", image: "https://media.base44.com/images/public/6a57b412d0e8c746582ec321/4c2478c35_generated_25811425.png", icon: '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>' },
  { title: "Heating Services", desc: "Reliable furnace and heat pump solutions keeping homes warm and energy-efficient.", href: "https://airsecureinc.net/services/24-hour-emergency-heating-service/", image: "https://media.base44.com/images/public/6a57b412d0e8c746582ec321/7238b7642_generated_c70ffbde.png", icon: '<path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>' },
  { title: "Indoor Air Quality (IAQ) Solutions", desc: "Air purifiers, UV lights, and humidity control for cleaner, healthier indoor breathing.", href: "https://airsecureinc.net/services/indoor-air-quality-iaq-solutions/", image: "https://media.base44.com/images/public/6a57b412d0e8c746582ec321/f4199b506_generated_93237d6d.png", icon: '<path d="M17.7 7.7a2.5 2.5 0 1 1 1.8 4.3H2M9.6 4.6A2 2 0 1 1 11 8H2M12.6 19.4A2 2 0 1 0 14 16H2"/>' },
  { title: "Commercial HVAC Repair", desc: "Dependable commercial system repair and service for uninterrupted business operations.", href: "https://airsecureinc.net/services/commercial-hvac-repair/", image: "https://media.base44.com/images/public/6a57b412d0e8c746582ec321/b2f288555_generated_57639bf3.png", icon: '<path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2M10 6h4M10 10h4M10 14h4M10 18h4"/>' },
  { title: "Furnace Repair Services", desc: "Expert furnace diagnostics and repairs restoring safe, efficient heating fast.", href: "https://airsecureinc.net/services/furnace-repair-service/", image: "https://media.base44.com/images/public/6a57b412d0e8c746582ec321/7238b7642_generated_c70ffbde.png", icon: '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>' },
];

// const AREAS = ["Angier","Apex","Cary","Chapel Hill","Clayton","Fuquay-Varina","Garner","Hillsborough","Holly Springs","Knightdale","Lillington","Morrisville","New Hill","Pittsboro","Raleigh","Wake Forest","Wendell","Willow Springs","Zebulon"];

const STATS = [
  { value: 4900, suffix: "+", label: "Homes Served" },
  { value: 15, suffix: "+", label: "Years Experience" },
  { value: 98, suffix: "%", label: "Satisfaction Rate" },
  { value: 24, suffix: "/7", label: "Emergency Support" },
];

const PROCESS = [
  { step: "01", title: "Reach Out", desc: "Call or request a quote online we respond fast and listen to your needs.", icon: '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>' },
  { step: "02", title: "Diagnose", desc: "Our certified technicians inspect and pinpoint the exact issue with precision.", icon: '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>' },
  { step: "03", title: "Solve", desc: "We deliver trustworthy repairs or installations using quality parts and care.", icon: '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>' },
  { step: "04", title: "Enjoy Comfort", desc: "Reliable, efficient comfort restored backed by our Air Secure promise.", icon: '<path d="M7 10v12M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2h0a3.13 3.13 0 0 1 3 3.88Z"/>' },
];

const TESTIMONIALS = [
  { name: "Jennifer M.", city: "Cary, NC", rating: 5, text: "Air Secure fixed our AC on the hottest day of the year within hours. Professional, friendly, and fair pricing. We won't call anyone else." },
  { name: "David R.", city: "Raleigh, NC", rating: 5, text: "Our furnace went out on a freezing night and they had a technician at our door fast. Honest diagnosis, no upselling. Outstanding service." },
  { name: "Priya S.", city: "Apex, NC", rating: 5, text: "The IAQ system they installed transformed our home's air. My allergies have improved dramatically. Knowledgeable team from start to finish." },
  { name: "Marcus T.", city: "Morrisville, NC", rating: 5, text: "Commercial HVAC repair done right with zero downtime for our business. Reliable, punctual, and truly expert work. Highly recommend." },
];

const PARTNERS = ["Synchrony","BBB A+","Rheem","Carrier","Lennox","Trane","Goodman","Daikin"];

const FEATURE_DATA = [
  { title: "Fast Response", desc: "Rapid dispatch across the Triangle for comfort emergencies.", icon: '<path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/>' },
  { title: "Licensed & Insured", desc: "Certified technicians you can trust in your home.", icon: '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>' },
  { title: "Fair, Honest Pricing", desc: "Transparent quotes with no surprise fees, ever.", icon: '<path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>' },
  { title: "BBB A+ Accredited", desc: "A Better Business Bureau rating backing our work.", icon: '<path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/><circle cx="12" cy="8" r="6"/>' },
  { title: "24/7 Availability", desc: "Year-round support when you need comfort most.", icon: '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>' },
  { title: "Energy Efficient", desc: "Solutions engineered to lower bills and lift comfort.", icon: '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10z"/><path d="M2 21c0-3 1.85-5.36 5.08-6"/>' },
];

const STAR_SVG = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="star"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>';
const ARROW_SVG = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>';
const QUOTE_SVG = '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="testimonial-quote"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/></svg>';

/* ==================== HERO SLIDER ==================== */
let currentSlide = 0;
const slides = document.querySelectorAll('.hero-slide');
const heroText = document.getElementById('heroText');
const heroDots = document.getElementById('heroDots');
const heroNext = document.getElementById('heroNext');
const heroPrev = document.getElementById('heroPrev');

function renderHeroSlide(index) {
  if (!heroText) return;
  const s = HERO_SLIDES[index];
  heroText.innerHTML = `
    <div class="hero-eyebrow"><span></span><p>${s.eyebrow}</p></div>
    <h1>${s.title}</h1>
    <p>${s.subtitle}</p>
    <div class="hero-actions">
      <a href="${s.cta.href}" class="btn-primary">${s.cta.label} ${ARROW_SVG}</a>
      <a href="tel:9195358442" class="hero-glass-btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        (919) 535-8442
      </a>
    </div>
    <div class="hero-trust">
      <div style="display:flex;align-items:center;gap:8px;">
        <span class="stars">${STAR_SVG.repeat(5)}</span>
        <span style="font-size:14px;">4.9 · 327+ Reviews</span>
      </div>
      <span class="hero-trust-divider"></span>
      <span style="font-size:14px;">BBB A+ Accredited</span>
      <span class="hero-trust-divider"></span>
      <span style="font-size:14px;">Licensed & Insured</span>
    </div>
  `;
}

function renderHeroDots() {
  if (!heroDots) return;
  heroDots.innerHTML = HERO_SLIDES.map((_, i) =>
    `<button class="hero-dot ${i === currentSlide ? 'active' : ''}" data-slide="${i}" aria-label="Go to slide ${i+1}"></button>`
  ).join('');
  heroDots.querySelectorAll('.hero-dot').forEach(dot => {
    dot.addEventListener('click', () => goToSlide(parseInt(dot.dataset.slide)));
  });
}

function goToSlide(index) {
  if (!slides || slides.length === 0) return;
  slides[currentSlide].classList.remove('active');
  currentSlide = index;
  slides[currentSlide].classList.add('active');
  renderHeroSlide(currentSlide);
  renderHeroDots();
}

function nextSlide() { goToSlide((currentSlide + 1) % HERO_SLIDES.length); }
function prevSlide() { goToSlide((currentSlide - 1 + HERO_SLIDES.length) % HERO_SLIDES.length); }

if (heroNext && heroPrev) {
  heroNext.addEventListener('click', nextSlide);
  heroPrev.addEventListener('click', prevSlide);
  // Only auto-advance if buttons/elements exist
  let heroTimer = setInterval(nextSlide, 6000);
}

// Init hero elements if they exist on the page
if (slides.length > 0) {
  renderHeroSlide(0);
  renderHeroDots();
}

/* ==================== TRUST MARQUEE ==================== */
const trustMarquee = document.getElementById('trustMarquee');
if (trustMarquee) {
  const trustItems = [...PARTNERS, ...PARTNERS];
  trustMarquee.innerHTML = trustItems.map(p => `<span>${p}</span>`).join('');
}

/* ==================== SERVICES GRID ==================== */
const servicesGrid = document.getElementById('servicesGrid');
if (servicesGrid) {
  servicesGrid.innerHTML = SERVICES.map(s => `
    <a href="${s.href}" class="service-card">
      <div class="service-card-bg" style="background-image:url('${s.image}')"></div>
      <div class="service-card-overlay"></div>
      <div class="service-card-body">
        <div class="service-card-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">${s.icon}</svg>
        </div>
        <h3>${s.title}</h3>
        <p>${s.desc}</p>
        <span class="service-card-link">Read More ${ARROW_SVG}</span>
      </div>
    </a>
  `).join('');
}

/* ==================== WHY CHOOSE US ==================== */
const whyFeatures = document.getElementById('whyFeatures');
if (whyFeatures) {
  whyFeatures.innerHTML = FEATURE_DATA.map(f => `
    <div class="why-feature">
      <div class="why-feature-top">
        <div class="why-feature-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">${f.icon}</svg>
        </div>
        <div>
          <h3>${f.title}</h3>
          <p>${f.desc}</p>
        </div>
      </div>
      <div class="why-feature-bar"></div>
    </div>
  `).join('');
}

/* ==================== PROCESS ==================== */
const processGrid = document.getElementById('processGrid');
if (processGrid) {
  processGrid.innerHTML = PROCESS.map(p => `
    <div class="process-step">
      <div class="process-step-icon-wrap">
        <div class="process-step-icon-bg"></div>
        <div class="process-step-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">${p.icon}</svg>
        </div>
        <span class="process-step-num">${p.step}</span>
      </div>
      <h3>${p.title}</h3>
      <p>${p.desc}</p>
    </div>
  `).join('');
}

/* ==================== STATS COUNTER ==================== */
const statsGrid = document.getElementById('statsGrid');
if (statsGrid) {
  statsGrid.innerHTML = STATS.map(s => `
    <div class="stat-card">
      <p class="stat-value" data-target="${s.value}" data-suffix="${s.suffix}">0${s.suffix}</p>
      <p class="stat-label">${s.label}</p>
    </div>
  `).join('');

  function animateCounter(el) {
    const target = parseInt(el.dataset.target);
    const suffix = el.dataset.suffix;
    const duration = 2000;
    const start = performance.now();

    function tick(now) {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      const current = Math.floor(eased * target);
      el.textContent = current.toLocaleString() + suffix;
      if (progress < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  }

  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounter(entry.target);
        counterObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.4 });

  document.querySelectorAll('.stat-value').forEach(el => counterObserver.observe(el));
}

/* ==================== AREAS CHIPS ==================== */
// Map each city slug to its display name
const AREAS = [
  { slug: "angier-nc", name: "Angier" },
  { slug: "apex-nc", name: "Apex" },
  { slug: "cary-nc", name: "Cary" },
  { slug: "chapel-hill-nc", name: "Chapel Hill" },
  { slug: "clayton-nc", name: "Clayton" },
  { slug: "fuquay-varina-nc", name: "Fuquay-Varina" },
  { slug: "garner-nc", name: "Garner" },
  { slug: "hillsborough-nc", name: "Hillsborough" },
  { slug: "holly-springs-nc", name: "Holly Springs" },
  { slug: "knightdale-nc", name: "Knightdale" },
  { slug: "lillington-nc", name: "Lillington" },
  { slug: "morrisville-nc", name: "Morrisville" },
  { slug: "new-hill-nc", name: "New Hill" },
  { slug: "pittsboro-nc", name: "Pittsboro" },
  { slug: "raleigh-nc", name: "Raleigh" },
  { slug: "wake-forest-nc", name: "Wake Forest" },
  { slug: "wendell-nc", name: "Wendell" },
  { slug: "willow-springs-nc", name: "Willow Springs" },
  { slug: "zebulon-nc", name: "Zebulon" }
];

/* ==================== AREAS CHIPS ==================== */
const areasChips = document.getElementById('areasChips');
const pinSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>';

if (areasChips) {
  areasChips.innerHTML = AREAS.map(a => `
    <a href="https://airsecureinc.net/${a.slug}/" class="areas-chip">${pinSvg}<span>${a.name}</span></a>
  `).join('');
}

/* Mobile areas submenu */
const mobileAreas = document.getElementById('mobileAreas');
if (mobileAreas) {
  mobileAreas.innerHTML = AREAS.map(a =>
    `<a href="https://airsecureinc.net/${a.slug}/">${pinSvg} ${a.name}</a>`
  ).join('');
}

/* ==================== TESTIMONIALS ==================== */
const testStars = document.getElementById('testStars');
if (testStars) {
  testStars.innerHTML = STAR_SVG.repeat(5);
}

const testimonialsGrid = document.getElementById('testimonialsGrid');
if (testimonialsGrid) {
  testimonialsGrid.innerHTML = TESTIMONIALS.map(t => `
    <div class="testimonial-card">
      ${QUOTE_SVG}
      <div class="testimonial-stars">${STAR_SVG.repeat(t.rating)}</div>
      <p>"${t.text}"</p>
      <div class="testimonial-author">
        <div class="testimonial-avatar">${t.name.charAt(0)}</div>
        <div>
          <p class="testimonial-name">${t.name}</p>
          <p class="testimonial-city">${t.city}</p>
        </div>
      </div>
    </div>
  `).join('');
}

/* ==================== FOOTER SERVICES ==================== */
const footerServices = document.getElementById('footerServices');
if (footerServices) {
  footerServices.innerHTML = SERVICES.map(s =>
    `<li><a href="${s.href}">${s.title}</a></li>`
  ).join('');
}

/* ==================== CURRENT YEAR ==================== */
const currentYearEl = document.getElementById('currentYear');
if (currentYearEl) {
  currentYearEl.textContent = new Date().getFullYear();
}

/* ==================== NAVBAR SCROLL ==================== */
const navbar = document.getElementById('navbar');
if (navbar) {
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 30);
  });
}
/* ==================== MOBILE MENU ==================== */
  const mobileToggle = document.getElementById('mobileToggle');
  const mobileMenu = document.getElementById('mobileMenu');

  if (mobileToggle && mobileMenu) {
    // Main Menu Toggle Open/Close
    mobileToggle.addEventListener('click', () => {
      mobileToggle.classList.toggle('open');
      mobileMenu.classList.toggle('open');
    });

    // Close menu when clicking hash-links (same-page links)
    document.querySelectorAll('.mobile-link[href^="#"]').forEach(link => {
      link.addEventListener('click', () => {
        mobileToggle.classList.remove('open');
        mobileMenu.classList.remove('open');
      });
    });

    // Close menu when clicking submenu links
    document.querySelectorAll('.mobile-submenu a').forEach(link => {
      link.addEventListener('click', () => {
        mobileToggle.classList.remove('open');
        mobileMenu.classList.remove('open');
      });
    });

    // Mobile submenu toggle logic (Services & Areas We Serve)
    document.querySelectorAll('.mobile-section-toggle').forEach(btn => {
      btn.addEventListener('click', () => {
        const section = btn.dataset.section;
        // Target #mobileServices or #mobileAreas depending on data-section attribute
        const submenuId = 'mobile' + section.charAt(0).toUpperCase() + section.slice(1);
        const submenu = document.getElementById(submenuId);
        
        if (submenu) {
          btn.classList.toggle('open');
          submenu.classList.toggle('open');
        }
      });
    });
  }

document.addEventListener('click', function (e) {
  // 1. Check if the click was on a question or inside a question
  const question = e.target.closest('.faq-q');
  if (!question) return;

  // 2. Find the parent FAQ item wrapper
  const currentItem = question.closest('.faq-item');
  if (!currentItem) return;

  // 3. Optional: Close all other open FAQ items first
  document.querySelectorAll('.faq-item').forEach(item => {
    if (item !== currentItem) {
      item.classList.remove('active');
      const answer = item.querySelector('.faq-a');
      if (answer) {
        answer.style.maxHeight = null;
      }
    }
  });

  // 4. Toggle active class on clicked item
  currentItem.classList.toggle('active');

  // 5. Toggle max-height dynamically so it fits any text length perfectly
  const answer = currentItem.querySelector('.faq-a');
  if (answer) {
    if (currentItem.classList.contains('active')) {
      answer.style.maxHeight = answer.scrollHeight + "px";
    } else {
      answer.style.maxHeight = null;
    }
  }
});



  
// Blog chip filter (Production Ready Client-Side UI)
document.querySelectorAll('.chip-row .chip').forEach(chip => {
  chip.addEventListener('click', (e) => {
    e.preventDefault(); // Stop default anchor jumping behaviors
    
    // Toggle active state visualization
    document.querySelectorAll('.chip-row .chip').forEach(x => x.classList.remove('active'));
    chip.classList.add('active');
    
    const filterValue = chip.getAttribute('data-category');
    
    // Filter cards match
    document.querySelectorAll('.blog-card').forEach(card => {
      const cardCategories = card.getAttribute('data-category') || '';
      
      if (filterValue === 'all' || cardCategories.split(' ').includes(filterValue)) {
        card.style.display = '';
      } else {
        card.style.display = 'none';
      }
    });
  });
});