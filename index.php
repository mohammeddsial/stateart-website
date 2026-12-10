<?php
/**
 * Fallback template for posts and pages.
 *
 * @package Stateart
 */
get_header();
?>
<main id="main" class="page-plain pad">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
  <article <?php post_class(); ?>>
    <h1 class="page-title"><?php the_title(); ?></h1>
    <div class="page-content"><?php the_content(); ?></div>
  </article>
<?php endwhile; else : ?>
  <h1 class="page-title"><?php esc_html_e( 'Nothing here yet.', 'stateart' ); ?></h1>
<?php endif; ?>
</main>
<?php get_footer();
