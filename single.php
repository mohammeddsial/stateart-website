<?php
/**
 * One blog post.
 *
 * @package Stateart
 */

get_header();
the_post();
$sa_more = get_posts( array( 'numberposts' => 3, 'post__not_in' => array( get_the_ID() ) ) );
$is_business_card_guide = 'business-card-printing-prices-lahore' === get_post_field( 'post_name' );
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
<?php if ( in_array( get_post_field( 'post_name' ), array( '3d-sign-board-price-lahore', 'how-to-choose-shop-sign-board', 'shop-signage-site-survey-lahore', 'shop-sign-safety-approval-lahore' ), true ) ) : ?>
<section class="cs-row pad"><h2 class="jr-h">Get your sign made</h2><div class="cs-body"><ul class="sv-list">
<li><a class="u" href="<?php echo esc_url( stateart_service_url( '3d-sign-boards' ) ); ?>">3D sign board makers in Lahore</a></li>
<li><a class="u" href="<?php echo esc_url( stateart_service_url( 'signage' ) ); ?>">Shop sign boards in Lahore</a></li>
</ul></div></section>
<?php endif; ?>
<?php $business_card_case = $is_business_card_guide && stateart_case( 'getgroup' ); ?>
<?php if ( $sa_more || $business_card_case ) : ?>
<section class="cs-row pad">
  <h2 class="jr-h"><?php echo esc_html( $business_card_case ? __( 'More guides and print examples', 'stateart' ) : __( 'More guides', 'stateart' ) ); ?></h2>
  <div class="cs-body"><ul class="sv-list">
    <?php if ( $business_card_case ) : ?>
      <li><a class="u" href="<?php echo esc_url( stateart_case_url( 'getgroup' ) ); ?>"><?php esc_html_e( 'See the GetGroup business card concept', 'stateart' ); ?> ↗</a></li>
    <?php endif; ?>
    <?php foreach ( $sa_more as $sa_p ) : ?>
      <li><a class="u" href="<?php echo esc_url( get_permalink( $sa_p ) ); ?>"><?php echo esc_html( $sa_p->post_title ); ?></a></li>
    <?php endforeach; ?>
  </ul></div>
</section>
<?php endif; ?>
<?php stateart_cta_section( $is_business_card_guide ? __( 'Get a Business Card Quote', 'stateart' ) : null, $is_business_card_guide ? 'Printing' : '' ); ?>
</main>
<?php
get_footer();
