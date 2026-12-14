<?php
/**
 * Template Name: About
 *
 * About page: intro from the Customizer (4. Ticker and introduction), the page's own text,
 * numbers and values, industries and client logos.
 *
 * @package Stateart
 */

get_header();
$stateart_logos = stateart_clients()['logos'];
?>
<main id="main">
<?php stateart_page_hero( get_the_title( get_queried_object_id() ), get_bloginfo( 'name' ) ); ?>
<section class="intro pad page-intro">
  <?php if ( stateart_mod( 'intro_kicker' ) ) : ?><p class="intro-kicker"><?php echo esc_html( stateart_mod( 'intro_kicker' ) ); ?></p><?php endif; ?>
  <h2 class="fill"><?php echo stateart_br( stateart_mod( 'intro_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
  <div class="intro-foot"><p class="lines"><?php echo stateart_br( stateart_mod( 'intro_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p></div>
  <img class="intro-storefront" width="1280" height="853" src="<?php echo esc_url( get_template_directory_uri() . '/assets/css/stateart-storefront.jpeg' ); ?>" alt="Stateart shopfront with colourful window graphics and a pavement sign">
</section>
<?php stateart_page_body(); ?>
<?php stateart_proof_section( array( 2, 3 ) ); ?>
<?php if ( $stateart_logos ) : ?>
<section class="page-logos pad" aria-label="<?php esc_attr_e( 'Clients', 'stateart' ); ?>">
  <p class="clients-kicker"><?php echo esc_html( stateart_mod( 'clients_title' ) ); ?></p>
  <ul class="logo-grid"><?php foreach ( $stateart_logos as $l ) : ?><li><img src="<?php echo esc_url( $l['src'] ); ?>" alt="<?php echo esc_attr( $l['name'] ); ?>" loading="lazy"></li><?php endforeach; ?></ul>
</section>
<?php endif; ?>
<?php stateart_cta_section(); ?>
</main>
<?php
get_footer();
