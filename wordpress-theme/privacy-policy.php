<?php
/** Render the privacy page assigned in WordPress Settings > Privacy. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main">
<?php while ( have_posts() ) : the_post(); ?>
	<?php stateart_page_hero( get_the_title(), '', sprintf( __( 'Last updated %s', 'stateart' ), get_the_modified_date( 'j F Y' ) ) ); ?>
	<div class="pad"><a class="u" href="#data-deletion">Request data deletion ↓</a></div>
	<?php the_content(); ?>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
