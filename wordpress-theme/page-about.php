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
  <h2 id="about-teams-title" class="rv"><?php esc_html_e( 'Who does what', 'stateart' ); ?></h2>
  <div class="cs-body rv"><p><?php esc_html_e( 'Your Stateart contact coordinates the work with our Lahore team and brings in specialist partners when your campaign needs them.', 'stateart' ); ?></p><ul class="sv-list">
<?php foreach ( array(
	array( __( 'Campaign strategy', 'stateart' ), __( 'We define the audience, message and budget with you, whether you’re opening a branch or launching a product.', 'stateart' ) ),
	array( __( 'Media planning and booking', 'stateart' ), __( 'We compare locations, dates and costs, then book billboard space, digital screen slots and newspaper ads.', 'stateart' ) ),
	array( __( 'Design, film and photography', 'stateart' ), __( 'Our studio creates brand identities and campaign artwork. We photograph products and produce commercials for TV and digital platforms.', 'stateart' ) ),
	array( __( 'Printing and fabrication', 'stateart' ), __( 'At our own Lahore facility, we print packaging and graphics and build signs, retail displays and exhibition stands.', 'stateart' ) ),
	array( __( 'Installation and events', 'stateart' ), __( 'Our crews survey sites, fit displays and test illuminated signs. We also organise roadshows and product sampling.', 'stateart' ) ),
	array( __( 'Digital campaigns and research', 'stateart' ), __( 'We work with specialist partners on paid social and Google Ads, social media management, market research, SEO and animation.', 'stateart' ) ),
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
