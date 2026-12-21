<?php
/**
 * One blog post.
 *
 * @package Stateart
 */

get_header();
the_post();
$sa_more = get_posts( array( 'numberposts' => 3, 'post__not_in' => array( get_the_ID() ) ) );
?>
<main id="main" class="journal">
<article>
  <header class="jr-head pad">
    <?php if ( stateart_blog_url() ) : ?><p><a class="u" href="<?php echo esc_url( stateart_blog_url() ); ?>">← All guides</a></p><?php endif; ?>
    <h1><?php the_title(); ?></h1>
    <p class="jr-by">By the Stateart team, <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time></p>
  </header>
  <div class="jr-body pad"><?php the_content(); ?></div>
</article>
<?php if ( $sa_more ) : ?>
<section class="cs-row pad"><h2 class="jr-h">More guides</h2><div class="cs-body"><ul class="sv-list"><?php foreach ( $sa_more as $sa_p ) : ?><li><a class="u" href="<?php echo esc_url( get_permalink( $sa_p ) ); ?>"><?php echo esc_html( $sa_p->post_title ); ?></a></li><?php endforeach; ?></ul></div></section>
<?php endif; ?>
<?php stateart_cta_section(); ?>
</main>
<?php
get_footer();
