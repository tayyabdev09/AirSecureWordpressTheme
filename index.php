<?php
/**
 * The main template file
 * Used as a fallback if no specific template matches.
 */

get_header(); 
?>

<main class="section default-page-layout">
  <div class="container">
    <?php if ( have_posts() ) : ?>
      <?php while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
          <header class="entry-header">
            <h1 class="section-title entry-title"><span class="text-gradient"><?php the_title(); ?></span></h1>
          </header>

          <div class="entry-content body-text" style="margin-top: 2rem; line-height: 1.8;">
            <?php the_content(); ?>
          </div>
        </article>
      <?php endwhile; ?>
    <?php else : ?>
      <p class="body-text">No content found matching your request.</p>
    <?php endif; ?>
  </div>
</main>

<?php 
get_footer(); 
?>