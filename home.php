<?php
/**
 * Template Name: Blog Index
 * Description: The core template file used to render the blog posts index / archive loop with seamless client-side filtering.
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

<!-- ===================== POSTS INDEX / ARCHIVE FILTER & GRID ===================== -->
<section class="section">
  <div class="container">
    
    <!-- CATEGORY FILTER CHIPS -->
    <div class="chip-row">
      <a href="#" class="chip active" data-category="all">All</a>
      <?php
      $categories = get_categories( array(
        'orderby'    => 'name',
        'order'      => 'ASC',
        'hide_empty' => 1,
      ) );
      
      if ( ! empty( $categories ) ) :
        foreach ( $categories as $category ) :
          printf(
            '<a href="#" class="chip" data-category="%1$s">%2$s</a>',
            esc_attr( sanitize_title( $category->name ) ),
            esc_html( $category->name )
          );
        endforeach;
      endif;
      ?>
    </div>

    <!-- DYNAMIC POSTS LOOP -->
    <div class="blog-grid">
      <?php 
      if ( have_posts() ) : 
        $count = 0;
        while ( have_posts() ) : the_post(); 
          $count++;
          // Apply 'blog-featured' styling strictly to the very first post on page 1
          $featured_class = ( $count === 1 && ! is_paged() ) ? ' blog-featured' : '';
          
          // Gather categories to apply normalized data-category strings for robust JS filtering
          $post_categories = get_the_category();
          $cat_slugs = array();
          if ( ! empty( $post_categories ) ) {
            foreach ( $post_categories as $cat ) {
              $cat_slugs[] = sanitize_title( $cat->name );
            }
          }
          $data_cat_string = implode( ' ', $cat_slugs );
          ?>
          
          <article id="post-<?php the_ID(); ?>" <?php post_class( 'blog-card reveal' . $featured_class ); ?> data-category="<?php echo esc_attr( $data_cat_string ); ?>">
            <div class="bc-media">
              <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'large', array( 'alt' => esc_attr( get_the_title() ), 'loading' => 'lazy' ) ); ?>
              <?php else : ?>
                <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1200&q=70" alt="Freedom Way Bail Bonds" loading="lazy" />
              <?php endif; ?>
              
              <?php
              if ( ! empty( $post_categories ) ) :
                echo '<span class="bc-tag">' . esc_html( $post_categories[0]->name ) . '</span>';
              endif;
              ?>
            </div>
            
            <div class="bc-body">
              <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
              <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18, '...' ) ); ?></p>
              <a href="<?php the_permalink(); ?>" class="bc-link">
                Read article 
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                </svg>
              </a>
            </div>
          </article>

        <?php 
        endwhile; 
        
        // CUSTOM SCANNABLE ARCHIVE PAGINATION
        echo '<div class="pagination-wrap reveal">';
        the_posts_pagination( array(
          'mid_size'  => 2,
          'prev_text' => __( '← Newer Articles', 'textdomain' ),
          'next_text' => __( 'Older Articles →', 'textdomain' ),
        ) );
        echo '</div>';

      else : 
        ?>
        <div class="no-posts-found reveal" style="grid-column: 1 / -1; text-align: center; padding: 60px 20px;">
          <h3>No articles found</h3>
          <p>We are currently updating our journal case notes. Please check back shortly.</p>
        </div>
      <?php endif; ?>
    </div>

  </div>
</section>

<?php
get_footer();
?>