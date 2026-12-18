<?php
/** Outdoor campaign guide. Use finished project artwork only. */
defined( 'ABSPATH' ) || exit;
wp_enqueue_style( 'stateart-outdoor', stateart_asset( 'css/outdoor-advertising.css' ), array(), '1.0.0' );
$work = array(
	array( 'oz-developers', 'oz-developers-2', 'Lahore Sky', 'Outdoor campaign panels for OZ Developers', 'A property launch uses the same project name on roadside panels and a mobile model display. The panels lead with the name. The truck shows the building in three dimensions.' ),
	array( 'punjab-government', 'punjab-government-1', 'Gulberg, Lahore', 'Punjab Government anniversary panel above traffic at sunset', 'For the Punjab Government, the anniversary panel sits high above traffic. A bold silhouette lets approaching drivers recognise the subject before they can read the lettering.' ),
	array( 'forks-n-knives', 'forks-n-knives-1', 'Bahria Town', 'Two illuminated Forks n Knives lunch offer panels on Main Boulevard', 'On Main Boulevard, two roadside lightboxes advertise a lunch deal. The layout gives the price and offer the most space so passing customers can read them at night.' ),
	array( 'miraas', 'miraas-5', 'Miraas', 'Seafood campaign on a Bahria Town roadside lightbox' ),
	array( 'coca-cola', 'coca-cola-1', 'Coca-Cola', 'Branded festive gateway spanning the road' ),
	array( 'punjab-government', 'punjab-government-2', 'Punjab Government', 'Illuminated roadside cutout after dark' ),
	array( 'oz-developers', 'oz-developers-6', 'Lahore Sky', 'Welcome banner for the Lahore Sky campaign' ),
	array( 'oz-developers', 'oz-developers-5', 'OZ Developers', 'Shahid Afridi campaign posters for Lahore Sky' ),
	array( 'islamabad-golf-city', 'islamabad-golf-city-4', 'Islamabad Golf City', 'Four sponsor pennants' ),
	array( 'islamabad-golf-city', 'islamabad-golf-city-3', 'Islamabad Golf City', 'Backlit promotional panel' ),
	array( 'islamabad-golf-city', 'islamabad-golf-city-2', 'Islamabad Golf City', 'Side profile of the display in daylight' ),
	array( 'fwo', 'fwo-4', 'FWO', '55th Raising Day display' ),
	array( 'ninety-flags', 'ninety-flags-1', 'Ninety Homes', 'Navy residential campaign flag' ),
	array( 'ninety-flags', 'ninety-flags-2', 'Ninety Housing', 'Brick red housing campaign flag' ),
	array( 'ninety-flags', 'ninety-flags-3', 'Ninety Farms', 'Green outdoor flag for the farms campaign' ),
	array( 'ninety-flags', 'ninety-flags-4', 'Ninety Tower', 'Blue flag for the tower campaign' ),
	array( 'kips-school', 'kips-school-1', 'KIPS School', 'Roadside sign near Clock Tower' ),
	array( 'toppy', 'toppy-7', 'Toppy', 'Stop the Slice campaign artwork' ),
);
get_header();
?>
<main id="main" class="oa">
  <section class="oa-hero pad" aria-labelledby="oa-title">
    <img class="oa-scene" width="1536" height="1024" fetchpriority="high" loading="eager" data-no-lazy="1" src="<?php echo esc_url( $s['cover'] ); ?>" alt="Lahore Sky truck carrying an illuminated scale model, AI mockup for OZ Developers">
    <div class="oa-copy">
      <a class="oa-kicker" href="<?php echo esc_url( stateart_services_url() ); ?>">Services / Out-of-home media</a>
      <h1 id="oa-title">Outdoor advertising <span>in Lahore</span></h1>
      <p><?php echo esc_html( $s['lead'] ); ?></p>
      <div class="oa-actions"><a class="oa-button" href="#quote">Get a quote <span aria-hidden="true">↓</span></a>
        <a href="#projects">See local projects <span aria-hidden="true">↓</span></a></div>
    </div>
    <a class="oa-caption" href="<?php echo esc_url( stateart_case_url( 'oz-developers' ) ); ?>">Lahore Sky · AI mockup ↗</a>
  </section>
  <nav class="oa-nav pad" aria-label="Outdoor advertising guide">
    <a href="#formats">Formats</a><a href="#pricing">Pricing</a><a href="#projects">Projects</a><a href="#process">Installation</a><a href="#faq">FAQs</a>
  </nav>
  <section class="oa-row pad" id="formats">
    <h2>Which format fits your campaign?</h2>
    <div class="oa-lines">
      <div><h3>Billboards and hoardings</h3><p>Choose a large, fixed display for a product launch or a property campaign. For a site on Main Boulevard in Gulberg, check the view from the approaching lane before deciding how large the headline needs to be.</p></div>
      <div><h3>Pole signs and streamers</h3><p>Use repeated displays to guide visitors along a route. For an event, put the name on each panel and reserve the direction arrow for the approach to the turn.</p></div>
      <div><h3>Vehicle and fleet branding</h3><p>Choose vehicle graphics when the route matters more than a single location. Send side and rear photos of each vehicle type so we can fit the design around doors and windows.</p></div>
      <div><h3>Retail and event displays</h3><p>For a restaurant offer or a mall activation, use a lightbox or freestanding panel close to the point of sale. Check how the message reads in daylight and after dark.</p></div>
    </div>
  </section>
  <section class="oa-price pad" id="pricing">
    <h2>What does outdoor advertising cost in Lahore?</h2>
    <p>Two billboards of the same size can have different prices. The location and booking period affect the rent. The artwork, materials and site access determine the cost of producing and fitting the display.</p>
    <dl>
      <div><dt>Media space</dt><dd>Compare the exact site, direction of view, lighting and start and end dates. If you have booked the space, send the booking specifications.</dd></div>
      <div><dt>Design and production</dt><dd>List the sizes, quantities, print materials and number of artwork versions. A second layout for a vehicle changes the design work.</dd></div>
      <div><dt>Installation and removal</dt><dd>Include transport, height, access hours and any lifting equipment. Agree on maintenance visits and a removal date before signing off.</dd></div>
    </dl>
    <a href="#quote">Request an itemised quote ↓</a>
  </section>
  <section class="oa-projects pad" id="projects">
    <h2>Outdoor campaigns in Lahore</h2>
    <p>Explore the design decisions behind each project. The AI mockups below illustrate our work using project photos.</p>
    <?php foreach ( $work as $i => $job ) : ?>
      <?php if ( 0 === $i ) : ?><div class="oa-grid"><?php elseif ( 3 === $i ) : ?></div><details><summary>More outdoor projects and displays (<?php echo count( $work ) - 3; ?>)</summary><div class="oa-grid"><?php endif; ?>
      <article class="svc-shot">
        <a href="<?php echo esc_url( stateart_case_url( $job[0] ) ); ?>"><img loading="lazy" decoding="async" width="1536" height="1024" src="<?php echo esc_url( stateart_asset( 'img/studies/' . $job[1] . '.webp' ) ); ?>" alt="<?php echo esc_attr( $job[3] . ' (AI mockup)' ); ?>"><h3><?php echo esc_html( $job[2] ); ?> ↗</h3></a>
        <?php if ( isset( $job[4] ) ) : ?><p><?php echo esc_html( $job[4] ); ?></p><?php endif; ?>
      </article>
    <?php endforeach; ?>
    </div></details>
  </section>
  <section class="oa-row pad" id="process"><h2>From site check to installation</h2>
    <ol class="sv-steps">
      <li>Send the target area, campaign dates and budget. We compare sites and formats and confirm who handles permissions.</li>
      <li>We check dimensions, sightlines, lighting and access, then send a layout for each format for approval.</li>
      <li>Our team prints and fabricates the displays, installs them on the agreed dates and sends site photos.</li>
      <li>We arrange any agreed maintenance and removal at the end of the campaign.</li>
    </ol>
  </section>
  <section id="quote" class="oa-row oa-quote pad"><h2>Get an outdoor advertising quote</h2>
    <div><p>Send the location or route, dates, size and quantity. Include a site photo and tell us whether you already have artwork and media space.</p>
      <div class="oa-actions"><button class="oa-button" type="button" data-brief data-service="<?php echo esc_attr( $s['name'] ); ?>">Send a brief ↗</button><a href="tel:<?php echo esc_attr( $s['phone'] ); ?>">0328 6132802</a></div>
      <p><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact our Gulberg office ↗</a><br>Plot No. 90, Suite B-7, 1st Floor, Main Kanal Road, Gulberg-II, Lahore<br>Monday to Friday, 10 am to 7 pm. We take an hour for lunch and pause for Friday prayers.</p>
    </div>
  </section>
  <?php stateart_page_body(); ?>
  <section class="oa-row pad" id="faq"><h2>Outdoor advertising FAQs</h2><div><?php foreach ( $s['faq'] as $qa ) : ?><details><summary><?php echo esc_html( $qa[0] ); ?></summary><p><?php echo esc_html( $qa[1] ); ?></p></details><?php endforeach; ?></div></section>
  <nav class="oa-nav pad" aria-label="Related services"><a href="<?php echo esc_url( stateart_service_url( 'signage' ) ); ?>">Shop signs ↗</a><a href="<?php echo esc_url( stateart_service_url( 'printing' ) ); ?>">Large format printing ↗</a><a href="<?php echo esc_url( stateart_service_url( 'flags' ) ); ?>">Flags ↗</a><a href="<?php echo esc_url( stateart_services_url() ); ?>">All services ↗</a></nav>
  <?php
  if ( function_exists( 'stateart_journal_links' ) ) {
      echo stateart_journal_links( $s['slug'] ); // phpcs:ignore WordPress.Security.EscapeOutput
  }
  stateart_cta_section();
  ?>
</main>
<?php get_footer(); ?>
