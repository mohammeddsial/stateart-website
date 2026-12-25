<?php
/**
 * Template Name: Contact
 *
 * Contact page: addresses and email from the Customizer (14. Footer), the brief form button,
 * an optional Book a call link and the page's own text.
 *
 * @package Stateart
 */

get_header();
$stateart_phone = trim( (string) stateart_mod( 'seo_phone' ) );
?>
<main id="main">
<?php stateart_page_hero( get_the_title( get_queried_object_id() ), __( 'us about your project', 'stateart' ), stateart_mod( 'brief_thanks' ) ); ?>
<section class="cs-row pad contact-info">
  <h2 class="cs-h rv"><?php esc_html_e( 'Start a project', 'stateart' ); ?></h2>
  <div class="cs-body rv">
    <p><?php esc_html_e( 'Tell us what you need, the quantity or size, the city and your deadline.', 'stateart' ); ?></p>
    <p class="contact-btns"><button class="cta-btn small" data-brief><span class="cta-dot" aria-hidden="true">✎</span><?php echo esc_html( stateart_mod( 'cta_button' ) ); ?></button> <?php stateart_booking_link( 'u' ); ?></p>
  </div>
</section>
<section class="cs-row pad contact-info">
  <h2 class="cs-h rv"><?php esc_html_e( 'Visit or write', 'stateart' ); ?></h2>
  <div class="cs-body rv contact-grid">
    <div><p class="foot-h"><?php esc_html_e( 'Office', 'stateart' ); ?></p><address><?php echo stateart_br( stateart_mod( 'office' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></address></div>
    <div><p class="foot-h"><?php esc_html_e( 'Production', 'stateart' ); ?></p><address><?php echo stateart_br( preg_replace( '/^\s*Production:\s*/i', '', (string) stateart_mod( 'production' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></address></div>
    <div><p class="foot-h"><?php esc_html_e( 'Email', 'stateart' ); ?></p><a class="u" href="mailto:<?php echo esc_attr( stateart_mod( 'email' ) ); ?>"><?php echo esc_html( stateart_mod( 'email' ) ); ?></a>
    <?php if ( $stateart_phone ) : ?><p class="foot-h"><?php esc_html_e( 'Phone', 'stateart' ); ?></p><a class="u" href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', $stateart_phone ) ); ?>"><?php echo esc_html( $stateart_phone ); ?></a><?php endif; ?>
    <?php $stateart_hours = trim( (string) stateart_mod( 'seo_hours' ) ); if ( $stateart_hours ) : ?>
    <p class="foot-h"><?php esc_html_e( 'Office hours', 'stateart' ); ?></p>
    <p><?php echo esc_html( 'Mo-Fr 10:00-19:00' === $stateart_hours ? __( 'Monday to Friday, 10 am to 7 pm (Lahore time). We take a one-hour lunch break and pause for Friday prayers.', 'stateart' ) : $stateart_hours ); ?></p>
    <?php endif; ?></div>
    <?php $stateart_social = stateart_social_links( 'social' ); if ( $stateart_social ) : ?><div><p class="foot-h"><?php esc_html_e( 'Follow us', 'stateart' ); ?></p><?php echo $stateart_social; // phpcs:ignore WordPress.Security.EscapeOutput ?></div><?php endif; ?>
  </div>
</section>
<?php stateart_page_body(); ?>
<section class="cs-row pad" id="royal-park-press">
  <h2 class="rv">Printing press</h2>
  <div class="cs-body"><p class="rv"><?php echo stateart_press_link(); ?><br>Office F14, 1st Floor, City Tower<br>Open 24 hours a day, seven days a week<br><a href="tel:+923314214942">0331 4214942</a></p></div>
</section>
</main>
<?php
get_footer();
