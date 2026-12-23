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
<?php stateart_page_hero( get_the_title( get_queried_object_id() ), sprintf( /* translators: %s: site name */ __( 'at %s', 'stateart' ), get_bloginfo( 'name' ) ), stateart_page_summary( 'how-we-work' ) ); ?>
<?php stateart_page_body(); ?>
<section class="cs-row pad how-steps" aria-labelledby="how-steps-title">
  <h2 id="how-steps-title" class="rv"><?php esc_html_e( 'From brief to launch', 'stateart' ); ?></h2>
  <div class="cs-body rv"><ol class="sv-list">
<?php foreach ( array(
	array( __( 'Define the brief', 'stateart' ), __( 'Tell us what you’re promoting, who you want to reach, the cities, budget and launch date. Together we decide what a good result would look like.', 'stateart' ) ),
	array( __( 'Choose the media', 'stateart' ), __( 'We compare formats, locations and dates. For physical displays, we measure the site and check access and power. Your estimate separates media costs from production.', 'stateart' ) ),
	array( __( 'Review the creative work', 'stateart' ), __( 'You see how the idea works in each format, from a short video to a billboard. We agree on the wording, artwork, materials and price before production.', 'stateart' ) ),
	array( __( 'Produce and check the ads', 'stateart' ), __( 'We prepare files for each screen or publication. Our Lahore workshop prints and builds the displays, then checks colours, dimensions and finishes.', 'stateart' ) ),
	array( __( 'Launch and verify', 'stateart' ), __( 'We check that ads appear as booked. Our crews install and test the displays, then share site photos so you can see the finished work at each location.', 'stateart' ) ),
) as $stateart_step ) : ?>
    <li><strong><?php echo esc_html( $stateart_step[0] ); ?></strong><br><?php echo esc_html( $stateart_step[1] ); ?></li>
<?php endforeach; ?>
    <li><?php esc_html_e( 'You have one Stateart contact for approvals, questions and changes throughout the campaign.', 'stateart' ); ?></li>
  </ol>
  <p><button class="cta-btn small" data-brief><span class="cta-dot" aria-hidden="true">✎</span><?php echo esc_html( stateart_mod( 'cta_button' ) ); ?></button></p></div>
</section>
<?php stateart_proof_section( array( 1, 2 ), false ); ?>

<?php stateart_cta_section(); ?>
</main>
<?php
get_footer();
