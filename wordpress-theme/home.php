<?php
/**
 * Blog list: /blog/
 *
 * @package Stateart
 */

get_header();
?>
<main id="main" class="journal">
<?php stateart_page_hero( 'Guides', 'for signs and print', 'Straight answers about sign boards, printing and outdoor advertising in Lahore. Each guide has an Urdu version.' ); ?>
<section class="jr-list pad" aria-label="Guides">
<?php if ( have_posts() ) : ?>
	<?php
	while ( have_posts() ) :
		the_post();
		$sa_img = stateart_post_image( get_post() );
		?>
  <article class="jr-item">
    <?php if ( $sa_img ) : ?><div class="jr-pic"><?php echo stateart_card_img( $sa_img ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div><?php endif; ?>
    <div class="jr-text">
      <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time>
      <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
      <p><?php echo esc_html( get_the_excerpt() ); ?></p>
    </div>
  </article>
	<?php endwhile; ?>
	<?php the_posts_pagination( array( 'prev_text' => 'Newer', 'next_text' => 'Older' ) ); ?>
<?php else : ?>
  <p>No guides yet.</p>
<?php endif; ?>
</section>
<?php stateart_cta_section(); ?>
</main>
<?php
get_footer();
