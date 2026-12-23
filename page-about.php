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
<section class="cs-row pad about-teams" aria-labelledby="about-teams-title">
  <h2 id="about-teams-title" class="rv"><?php esc_html_e( 'Our teams', 'stateart' ); ?></h2>
  <div class="cs-body rv"><p><?php esc_html_e( 'Our Lahore team handles design, printing, fabrication and installation. We work with a specialist partner on paid ads, social media management, market research, SEO and animation.', 'stateart' ); ?></p><ul class="sv-list">
<?php foreach ( array(
	array( __( 'In-house design team', 'stateart' ), __( 'Branding, artwork, 3D visuals and production drawings, made in our Lahore studio.', 'stateart' ) ),
	array( __( 'Our own print facility', 'stateart' ), __( 'Stateart owns its print facility. We do not send your job to a third-party press, so quality and timelines stay in our hands.', 'stateart' ) ),
	array( __( 'On-site fabrication team', 'stateart' ), __( 'Our crew builds, installs, wires and tests signs, stages and fit-outs on site, in Lahore and other cities.', 'stateart' ) ),
	array( __( 'Sales and marketing team', 'stateart' ), __( 'Your first point of contact for briefs, quotes and campaign planning.', 'stateart' ) ),
	array( __( 'IT development team', 'stateart' ), __( 'We build websites and apps and prepare content for digital displays.', 'stateart' ) ),
	array( __( 'Construction and real estate team', 'stateart' ), __( 'Civil work, structures and project support for developers, from sales centres to site branding.', 'stateart' ) ),
) as $stateart_team ) : ?>
    <li><strong><?php echo esc_html( $stateart_team[0] ); ?></strong><br><?php echo esc_html( $stateart_team[1] ); ?></li>
<?php endforeach; ?>
    <?php stateart_campaign_links( 'about' ); ?>
  </ul></div>
</section>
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
