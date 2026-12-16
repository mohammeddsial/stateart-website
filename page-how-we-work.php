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
  <h2 id="how-steps-title" class="rv"><?php esc_html_e( 'Step by step', 'stateart' ); ?></h2>
  <div class="cs-body rv"><ol class="sv-list">
<?php foreach ( array(
	array( __( 'Brief', 'stateart' ), __( 'Tell us what you need, where it goes, the size or quantity, your budget and your deadline. Our Client Servicing team replies with questions or a first estimate.', 'stateart' ) ),
	array( __( 'Site survey and measurement', 'stateart' ), __( 'For signs, fit-outs, stages and installations, our team visits the site to measure, take photos and check power and access, so the design fits first time.', 'stateart' ) ),
	array( __( 'Design and approval', 'stateart' ), __( 'Our studio prepares the design, with a visual on your own site photo where it helps. Nothing goes into production until you approve the design, materials and quote.', 'stateart' ) ),
	array( __( 'Production and printing', 'stateart' ), __( 'We print and fabricate at our own production unit on McLeod Road, Lahore, and check every piece against the approved design before it leaves.', 'stateart' ) ),
	array( __( 'Installation and handover', 'stateart' ), __( 'Our crew installs, wires and tests everything on site, in Lahore or other cities, then hands over with photos of the finished work.', 'stateart' ) ),
) as $stateart_step ) : ?>
    <li><strong><?php echo esc_html( $stateart_step[0] ); ?></strong><br><?php echo esc_html( $stateart_step[1] ); ?></li>
<?php endforeach; ?>
    <li><?php esc_html_e( 'One Client Servicing desk stays with you from the first brief to the handover.', 'stateart' ); ?></li>
  </ol>
  <p><button class="cta-btn small" data-brief><span class="cta-dot" aria-hidden="true">✎</span><?php echo esc_html( stateart_mod( 'cta_button' ) ); ?></button></p></div>
</section>
<?php stateart_proof_section( array( 1, 2 ), false ); ?>

<?php stateart_cta_section(); ?>
</main>
<?php
get_footer();
