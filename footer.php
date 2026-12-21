<?php
/**
 * Footer: contact panel, brief form and scripts.
 *
 * @package Stateart
 */
?>
<!-- 14. Footer and contact panel -->
<footer class="foot" data-nav="dark">
  <div class="brand-bar full" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="foot-top">
    <div class="foot-addr">
      <address><?php echo stateart_br( stateart_mod( 'office' ) ); ?></address>
      <address><?php echo stateart_br( stateart_mod( 'production' ) ); ?></address>
      <a class="u" href="https://wa.me/923117778601"><?php echo is_page_template( 'page-urdu.php' ) ? 'واٹس ایپ بزنس' : 'WhatsApp Business'; ?>: <bdi dir="ltr">0311 7778601</bdi></a><br>
      <a class="u" dir="ltr" href="mailto:<?php echo esc_attr( stateart_mod( 'email' ) ); ?>"><?php echo esc_html( stateart_mod( 'email' ) ); ?></a>
    </div>
    <ul class="foot-units">
<?php for ( $i = 1; $i <= 3; $i++ ) : $n = stateart_mod( "unit_{$i}_name" ); if ( ! $n ) { continue; } ?>
      <li><b><i></i><?php echo esc_html( $n ); ?></b><span><?php echo esc_html( stateart_mod( "unit_{$i}_text" ) ); ?></span></li>
<?php endfor; ?>
    </ul>
    <div class="foot-cols">
      <?php stateart_footer_column( 'footer_services', __( 'Services', 'stateart' ) ); ?>
      <?php stateart_footer_column( 'footer_company', __( 'Company', 'stateart' ) ); ?>
      <?php stateart_areas_footer(); ?>
    </div>
  </div>
  <div class="foot-bar">
    <a class="u foot-top-link" href="#main"><?php esc_html_e( 'Back to top', 'stateart' ); ?> ↑</a>
    <?php echo stateart_social_links( 'social foot-social' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
    <?php stateart_brief_button(); ?>
  </div>
  <div class="foot-word" aria-hidden="true"><svg class="logo-svg" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="96.6 0 806.9 154.0"><g class="lg-bar"><rect x="332.23" y="0" width="112.35" height="9" fill="#00aeef"/><rect x="444.08" y="0" width="112.35" height="9" fill="#ec008c"/><rect x="555.92" y="0" width="111.85" height="9" fill="#ffe600"/></g><path fill="currentColor" d="M113.9 117.7 107.15 121.9Q109.70000000000002 129.25 114.35000000000002 135.55Q119.00000000000001 141.85 125.9 145.6Q132.8 149.35 141.95000000000002 149.35Q148.4 149.35 153.95 147.325Q159.5 145.3 163.625 141.47500000000002Q167.75 137.65 170.075 132.4Q172.4 127.15 172.4 120.7Q172.4 113.80000000000001 170.0 108.775Q167.60000000000002 103.75 163.77500000000003 100.15Q159.95000000000002 96.55000000000001 155.3 94.15Q150.65 91.75 146.3 90.1Q137.9 87.1 132.20000000000002 83.725Q126.50000000000001 80.35000000000001 123.65 76.15Q120.80000000000001 71.95 120.80000000000001 66.10000000000001Q120.80000000000001 59.05 125.75000000000001 54.325Q130.70000000000002 49.60000000000001 139.85000000000002 49.60000000000001Q146.75 49.60000000000001 151.4 52.22500000000001Q156.05 54.85000000000001 159.125 58.75000000000001Q162.20000000000002 62.650000000000006 163.85000000000002 66.7L171.05 62.650000000000006Q168.95 57.55 164.9 52.75Q160.85000000000002 47.95 154.77500000000003 44.800000000000004Q148.70000000000002 41.650000000000006 140.3 41.650000000000006Q132.20000000000002 41.650000000000006 125.75000000000001 44.87500000000001Q119.30000000000001 48.10000000000001 115.70000000000002 53.87500000000001Q112.10000000000001 59.650000000000006 112.10000000000001 67.15Q112.10000000000001 73.9 114.72500000000001 78.7Q117.35000000000001 83.5 121.55000000000001 86.875Q125.75000000000001 90.25 130.625 92.575Q135.5 94.9 140.0 96.55000000000001Q146.0 98.80000000000001 151.47500000000002 101.72500000000001Q156.95000000000002 104.65 160.40000000000003 109.30000000000001Q163.85000000000002 113.95 163.85000000000002 121.6Q163.85000000000002 130.3 158.07500000000002 135.925Q152.3 141.55 142.10000000000002 141.55Q134.60000000000002 141.55 129.20000000000002 138.325Q123.80000000000001 135.1 120.12500000000001 129.7Q116.45000000000002 124.3 113.9 117.7ZM205.25 50.8H232.85V148.0H241.1V50.8H268.7V43.0H205.25ZM416.3 50.8H443.9V148.0H452.15V50.8H479.75V43.0H416.3ZM522.8 148.0H574.8499999999999V140.2H522.8ZM522.8 50.8H574.8499999999999V43.0H522.8ZM522.8 94.30000000000001H571.8499999999999V86.5H522.8ZM518.4499999999999 43.0V148.0H526.6999999999999V43.0ZM759.8 97.9 794.5999999999999 148.0H804.8L768.9499999999999 97.9ZM741.9499999999999 43.0V148.0H750.1999999999999V43.0ZM746.3 50.35000000000001H765.9499999999999Q773.8999999999999 50.35000000000001 780.05 53.050000000000004Q786.1999999999999 55.75 789.7249999999999 60.85Q793.2499999999999 65.95 793.2499999999999 73.45Q793.2499999999999 80.95 789.8 86.125Q786.3499999999999 91.30000000000001 780.1249999999999 93.92500000000001Q773.8999999999999 96.55000000000001 765.9499999999999 96.55000000000001H746.3V103.9H765.9499999999999Q776.1499999999999 103.9 784.175 100.375Q792.1999999999999 96.85 796.8499999999999 89.94999999999999Q801.4999999999999 83.05 801.4999999999999 73.45Q801.4999999999999 63.7 796.8499999999999 56.95Q792.1999999999999 50.2 784.175 46.6Q776.1499999999999 43.0 765.9499999999999 43.0H746.3ZM833.9 50.8H861.5V148.0H869.75V50.8H897.3499999999999V43.0H833.9Z M296.15,148.00 L305.64,148.00 L342.50,56.28 L379.36,148.00 L388.85,148.00 L347.62,38.95 L337.38,38.95 Z M611.30,148.00 L620.79,148.00 L657.65,56.28 L694.51,148.00 L704.00,148.00 L662.76,38.95 L652.53,38.95 Z"/></svg></div>
  <p class="foot-copy">© <span id="year"><?php echo esc_html( gmdate( 'Y' ) ); ?></span> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php echo esc_html( stateart_mod( 'footer_copy' ) ); ?></p>
</footer>

<?php
$stateart_chips = array_column( stateart_services(), 'name' );
$stateart_brief_service = stateart_current_service();
$stateart_phone = preg_replace( '/[^\d+]/', '', (string) stateart_mod( 'person_phone' ) );
$stateart_wa    = preg_replace( '/\D/', '', (string) stateart_mod( 'person_whatsapp' ) );
$stateart_photo = stateart_mod( 'person_photo' );
$stateart_pname = stateart_mod( 'person_name' );
$stateart_init  = strtoupper( implode( '', array_map( function ( $w ) { return function_exists( 'mb_substr' ) ? mb_substr( $w, 0, 1 ) : substr( $w, 0, 1 ); }, array_slice( preg_split( '/\s+/', trim( (string) $stateart_pname ) ), 0, 2 ) ) ) );
?>
<dialog id="brief-dialog" class="drawer" aria-labelledby="brief-title"><button class="close-dialog" aria-label="<?php esc_attr_e( 'Close brief form', 'stateart' ); ?>">×</button><h2 id="brief-title"><?php esc_html_e( 'Request a quote', 'stateart' ); ?></h2>
<form id="brief-form" action="<?php echo esc_url( stateart_form_action() ); ?>" data-fallback="<?php echo esc_attr( stateart_mod( 'email' ) ); ?>" data-thanks="<?php echo esc_attr( stateart_mod( 'brief_thanks' ) ); ?>"<?php if ( trim( (string) stateart_mod( 'turnstile_site' ) ) ) : ?> data-turnstile="<?php echo esc_attr( trim( (string) stateart_mod( 'turnstile_site' ) ) ); ?>"<?php endif; ?> method="POST"><input type="hidden" name="_subject" value="New Stateart project brief"><div class="hp" aria-hidden="true"><label for="company-website">Leave this empty</label><input id="company-website" name="_gotcha" tabindex="-1" autocomplete="off"></div>
<div class="f-row"><label><span class="field-label"><?php esc_html_e( 'Email address (required)', 'stateart' ); ?></span><input id="email" dir="ltr" type="email" name="email" placeholder="<?php esc_attr_e( 'E-mail', 'stateart' ); ?>" autocomplete="email" required></label><label><span class="field-label"><?php esc_html_e( 'Full name (required)', 'stateart' ); ?></span><input id="name" dir="auto" name="name" placeholder="<?php esc_attr_e( 'Full name', 'stateart' ); ?>" autocomplete="name" required></label></div>
<div class="f-row"><label><span class="field-label"><?php esc_html_e( 'Phone or WhatsApp (required)', 'stateart' ); ?></span><input id="phone" dir="ltr" type="tel" name="phone" placeholder="<?php esc_attr_e( 'Phone / WhatsApp', 'stateart' ); ?>" autocomplete="tel" inputmode="tel" required></label><label><span class="field-label"><?php esc_html_e( 'Project city (optional)', 'stateart' ); ?></span><input id="city" dir="auto" name="city" placeholder="<?php esc_attr_e( 'Project city, e.g. Lahore', 'stateart' ); ?>" autocomplete="address-level2"></label></div>
<label><span class="field-label"><?php esc_html_e( 'Your goal, budget and timeline (required)', 'stateart' ); ?></span><textarea id="message" dir="auto" name="message" rows="3" minlength="15" aria-describedby="brief-message-hint" placeholder="<?php esc_attr_e( 'What’s your goal, budget and timeline?', 'stateart' ); ?>" required></textarea><small id="brief-message-hint" class="field-hint"><?php esc_html_e( 'At least 15 characters. Include your quantity or size, city and deadline if known.', 'stateart' ); ?></small></label>
<fieldset><legend><?php esc_html_e( 'How can we help? (required)', 'stateart' ); ?></legend><p class="field-hint"><?php esc_html_e( 'Choose at least one service.', 'stateart' ); ?></p><div class="chips"><?php foreach ( $stateart_chips as $stateart_chip ) : ?><label><input type="checkbox" name="service" value="<?php echo esc_attr( $stateart_chip ); ?>" <?php checked( $stateart_brief_service && $stateart_brief_service['name'] === $stateart_chip ); ?>><span><?php echo esc_html( stateart_ui_label( $stateart_chip ) ); ?></span></label><?php endforeach; ?></div></fieldset>
<?php if ( get_privacy_policy_url() ) : ?>
<p class="field-hint"><?php esc_html_e( 'We use your details to prepare your quote and reply.', 'stateart' ); ?> <a class="u" href="<?php echo esc_url( get_privacy_policy_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Privacy policy', 'stateart' ); ?></a></p>
<?php endif; ?>
<button type="submit" class="submit"><?php esc_html_e( 'Send request', 'stateart' ); ?></button><p id="form-status" role="status"></p></form>
<p class="prefer"><?php esc_html_e( 'Prefer email?', 'stateart' ); ?> <a class="u" dir="ltr" href="mailto:<?php echo esc_attr( stateart_mod( 'email' ) ); ?>"><?php echo esc_html( stateart_mod( 'email' ) ); ?></a></p>
<?php if ( $stateart_pname ) : ?>
<div class="contact-person"><p class="cp-kicker"><?php esc_html_e( 'Talk to our team:', 'stateart' ); ?></p><div class="cp-card"><span class="cp-photo" aria-hidden="true"><?php if ( $stateart_photo ) : ?><img src="<?php echo esc_url( $stateart_photo ); ?>" alt=""><?php else : ?><svg class="cp-mark" viewBox="272 24 141 141" aria-hidden="true" focusable="false"><path fill="#fff" d="M296.15,148 L305.64,148 L342.5,56.28 L379.36,148 L388.85,148 L347.62,38.95 L337.38,38.95 Z"/></svg><?php endif; ?></span><div><b><?php echo esc_html( $stateart_pname ); ?></b><small><?php echo esc_html( stateart_mod( 'person_role' ) ); ?></small><?php if ( stateart_mod( 'person_line' ) ) : ?><small class="cp-line"><?php echo esc_html( stateart_mod( 'person_line' ) ); ?></small><?php endif; ?></div>
<div class="cp-btns"><?php stateart_booking_link( 'cp-btn cp-cal', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3.5" y="5" width="17" height="15" rx="1.5"/><path d="M3.5 10h17M8 3v4M16 3v4"/></svg><span class="vh">' . esc_html( stateart_mod( 'booking_label' ) ) . '</span>' ); ?><?php if ( $stateart_wa ) : ?><a class="cp-btn cp-wa" href="<?php echo esc_url( 'https://wa.me/' . $stateart_wa . '?text=' . rawurlencode( (string) stateart_mod( 'person_whatsapp_text' ) ) ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: person name */ __( 'WhatsApp %s', 'stateart' ), $stateart_pname ) ); ?>"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38a9.9 9.9 0 0 0 4.74 1.21h.01c5.46 0 9.91-4.45 9.91-9.91A9.85 9.85 0 0 0 12.04 2zm0 18.15h-.01a8.2 8.2 0 0 1-4.19-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.23 8.23 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.25-8.24a8.24 8.24 0 0 1 8.24 8.25c0 4.54-3.7 8.23-8.24 8.23zm4.52-6.16c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.12-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.14.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.23.25-.87.85-.87 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.14-1.18-.06-.1-.22-.16-.47-.28z"/></svg></a><?php endif; ?><?php if ( $stateart_phone ) : ?><a class="cp-btn" href="tel:<?php echo esc_attr( $stateart_phone ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: person name */ __( 'Call %s', 'stateart' ), $stateart_pname ) ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M5 3.5h3.2l1.6 4.3-2.2 1.4a11 11 0 0 0 7.2 7.2l1.4-2.2 4.3 1.6V19a1.6 1.6 0 0 1-1.7 1.6A16.6 16.6 0 0 1 3.4 5.2 1.6 1.6 0 0 1 5 3.5z"/></svg></a><?php endif; ?><a class="cp-btn" href="mailto:<?php echo esc_attr( stateart_mod( 'email' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: person name */ __( 'Email %s', 'stateart' ), $stateart_pname ) ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="1.5"/><path d="m3.5 6 8.5 7 8.5-7"/></svg></a></div></div></div>
<?php endif; ?>
</dialog>

<?php if ( is_front_page() ) : ?>

<dialog id="project-dialog"><button class="close-dialog" aria-label="Close">×</button><p class="dlg-kicker" id="project-kind"></p><h2 id="project-title"></h2><p id="project-description"></p><button class="submit" id="project-brief">Start a similar project</button></dialog>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
