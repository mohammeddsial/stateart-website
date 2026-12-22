<?php
/** Royal Park printing press location and production enquiries. */
defined( 'ABSPATH' ) || exit;
$press = stateart_press_details();
$examples = array(
	array( 'metco', 'metco-1', 'Metco cable catalogue' ),
	array( 'oneair', 'oneair-1', 'OneAir desk calendar' ),
	array( 'team-99', 'team-99-2', 'Team 99 business card with a red edge' ),
);
get_header();
?>
<main id="main">
<section class="cs-hero svc-hero pad">
  <h1 class="cs-title"><span class="k">State Art</span> Printing Press</h1>
  <ul class="cs-tags" aria-label="Press location and contact"><?php stateart_calculator_link( 'printing' ); ?>
    <li>Royal Park, Lahore</li><li>City Tower · F14</li><li>Open 24/7</li>
    <li><a href="tel:<?php echo esc_attr( $press['phone'] ); ?>">Call <?php echo esc_html( $press['display'] ); ?> ↗</a></li>
  </ul>
</section>
<section class="cs-statement pad">
  <h2 class="fill">From a single visiting card design to a full product catalogue.</h2>
  <p class="cs-lead rv">State Art Printing Press is at <?php echo esc_html( $press['address'] ); ?>, Lahore. We are open 24 hours a day, seven days a week. Call the press about paper, artwork, proofs and collection. For a repeat order, bring a printed sample so we can check the stock and finish with you.</p>
</section>
<section class="cs-row pad" id="contact-press">
  <h2 class="rv">Contact the press</h2>
  <div class="cs-body"><ul class="sv-list rv">
    <li><a class="u" href="tel:<?php echo esc_attr( $press['phone'] ); ?>">Call <?php echo esc_html( $press['display'] ); ?> ↗</a><br><a class="u" href="<?php echo esc_url( $press['map'] ); ?>">Office F14, 1st Floor, City Tower<br>Royal Park, Lahore 54000, Pakistan</a></li>
    <li>For a price, tell us what you are printing, the size after trimming, the number of copies and when you need them. A folded leaflet needs both its flat and folded dimensions.</li>
    <li><a class="u" href="<?php echo esc_url( home_url( '/services/printing/' ) ); ?>">Compare digital, offset and large-format printing ↗</a></li>
  </ul></div>
</section>
<section class="svc-work pad" id="print-examples">
  <div class="svc-work-head"><h2 class="rv">Print examples</h2><p class="rv">Stateart project visuals · AI mockups</p></div>
  <ul class="svc-grid">
    <?php foreach ( $examples as $example ) : ?>
    <li class="svc-shot">
      <a href="<?php echo esc_url( stateart_case_url( $example[0] ) ); ?>"><img src="<?php echo esc_url( stateart_asset( 'img/studies/' . $example[1] . '.webp' ) ); ?>" alt="<?php echo esc_attr( $example[2] . ' (AI mockup)' ); ?>" width="1536" height="1024" loading="lazy" decoding="async"></a>
      <a class="portfolio-link" href="<?php echo esc_url( stateart_case_url( $example[0] ) ); ?>"><?php echo esc_html( $example[2] ); ?> ↗</a>
    </li>
    <?php endforeach; ?>
  </ul>
</section>
<section class="cs-row pad" id="process"><h2 class="rv">Before the print run</h2>
  <div class="cs-body"><ol class="sv-steps rv">
    <li>Confirm the paper and finish. For a catalogue, specify the cover and inside pages separately.</li>
    <li>Review the proof at its final size. Check phone numbers, prices, page order and the position of every fold.</li>
    <li>Approve one dated file and confirm the copy count. For multiple branches, list how many copies go in each bundle.</li>
  </ol></div>
</section>
<section class="cs-row pad faq" id="faq"><h2 class="faq-h rv">Visiting the press</h2><div class="cs-body"><?php echo stateart_faq_html( $press['faq'] ); ?></div></section>
</main>
<?php get_footer(); ?>
