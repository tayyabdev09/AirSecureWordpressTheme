<?php
/**
 * The template for displaying 404 pages (Not Found)
 */

get_header(); 
?>

<section class="section error-404 not-found" style="text-align: center; padding: 120px 20px;">
  <div class="container" style="max-width: 600px; margin: 0 auto;">
    <span class="eyebrow eyebrow-red" style="font-size: 1.25rem; margin-bottom: 1rem; display: inline-block;">Error 404</span>
    
    <h1 class="section-title" style="margin-bottom: 1.5rem;">
      Page <span class="text-gradient">Not Found</span>
    </h1>
    
    <p class="body-text" style="margin-bottom: 2.5rem; font-size: 1.15rem;">
      The page you are looking for might have been removed, had its name changed, or is temporarily unavailable. Let's get your comfort back on track.
    </p>

    <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-primary">
        Return Home
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
      </a>
      
      <a href="tel:9195358442" class="btn-quote" style="background-color: var(--color-blue); color: #fff;">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        Call Support
      </a>
    </div>
  </div>
</section>

<?php 
get_footer(); 
?>