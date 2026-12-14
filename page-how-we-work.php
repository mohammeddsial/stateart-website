<?php
/**
 * Template Name: How we work
 *
 * How we work: the process from the Customizer (9. Dark section), the page's own text,
 * and links to every service page.
 *
 * @package Stateart
 */

get_header();
?>
<main id="main">
<?php stateart_page_hero( get_the_title( get_queried_object_id() ), sprintf( /* translators: %s: site name */ __( 'at %s', 'stateart' ), get_bloginfo( 'name' ) ), stateart_mod( 'seo_description' ) ); ?>
<?php stateart_page_body(); ?>
<?php stateart_proof_section( array( 1, 2 ), false ); ?>
<section class="cs-row pad">
  <h3 class="rv"><?php esc_html_e( 'Our services', 'stateart' ); ?></h3>
  <div class="cs-body rv"><?php echo stateart_service_links(); // phpcs:ignore WordPress.Security.EscapeOutput ?><p class="sv-more"><a class="u" href="<?php echo esc_url( stateart_cases_url() ); ?>"><?php esc_html_e( 'See our projects', 'stateart' ); ?></a></p></div>
</section>
<?php stateart_cta_section(); ?>
</main>
<?php
get_footer();
