<?php
/** Buyer guidance shared by the service page and its FAQ structured data. */
defined( 'ABSPATH' ) || exit;
require_once __DIR__ . '/topics.php';
require_once __DIR__ . '/service-types.php';
require_once __DIR__ . '/agency-guides.php';

function stateart_service_enrich( $service ) {
	if ( 'trophies' === $service['slug'] ) {
		require_once __DIR__ . '/trophies.php';
		return stateart_trophy_service( $service );
	}
	if ( 'outdoor-advertising' === $service['slug'] ) {
		require_once __DIR__ . '/outdoor-advertising.php';
		return stateart_outdoor_service( $service );
	}
	static $guides = null;
	if ( null === $guides ) {
		$guides = json_decode( file_get_contents( get_template_directory() . '/assets/data/service-guides.json' ), true );
	}
	$guide = $guides[ $service['slug'] ] ?? null;
	if ( ! is_array( $guide ) ) {
		return $service;
	}
	foreach ( array( 'seo_title', 'desc', 'lead', 'process_title' ) as $field ) {
		if ( ! empty( $guide[ $field ] ) ) {
			$service[ $field ] = $guide[ $field ];
		}
	}
	if ( ! empty( $guide['cover'] ) ) {
		$service['cover'] = stateart_asset( 'img/studies/' . $guide['cover'] . '.webp' );
	}
	$service['phone'] = '+923286132802';
	$guide['office']  = array(
		'phone'   => '0328 6132802',
		'address' => 'Plot No. 90, Suite B-7, 1st Floor, Main Canal Road, Gulberg-II, Lahore',
		'hours'   => 'Monday to Friday, 10 am to 7 pm. We take an hour for lunch and pause for Friday prayers.',
	);
	$service['guide'] = $guide;
	$faq = array();
	foreach ( array_merge( $service['faq'] ?? array(), $guide['faq'] ?? array() ) as $pair ) {
		$faq[ $pair[0] ] = $pair;
	}
	$service['faq'] = array_values( $faq );
	return $service;
}

/** Address of a published guide, or '' while it is missing, scheduled or private. */
function stateart_problem_guide_url( $slug ) {
	$post = $slug ? get_page_by_path( $slug, OBJECT, 'post' ) : null;
	return $post && 'publish' === $post->post_status && ! $post->post_password ? get_permalink( $post ) : '';
}

/** Render text guidance using the theme's existing responsive service rows. */
function stateart_service_guide_html( $service ) {
	$guide = $service['guide'] ?? null;
	if ( ! $guide ) {
		return '';
	}
	ob_start();
	?>
<section class="cs-row pad service-guide" aria-labelledby="service-options-title"<?php if ( ! empty( $guide['anchors'] ) ) : ?> id="formats"<?php endif; ?>>
  <h2 id="service-options-title"><?php echo esc_html( $guide['comparison_title'] ); ?></h2>
  <div class="cs-body"><ul class="sv-list"><?php foreach ( $guide['options'] as $option ) : ?><li><strong><?php echo esc_html( $option[0] ); ?></strong><br><?php echo esc_html( $option[1] ); ?><?php if ( ! empty( $option[2] ) ) : ?><br><a class="u" href="<?php echo esc_url( stateart_service_url( $option[2] ) ); ?>"><?php echo esc_html( stateart_topics()[ $option[2] ]['title'] ); ?> ↗</a><?php endif; ?></li><?php endforeach; ?></ul></div>
</section>
<?php if ( ! empty( $guide['problems'] ) ) : ?>
<section class="cs-row pad service-guide" id="problems" aria-labelledby="service-problems-title">
  <h2 id="service-problems-title"><?php echo esc_html( $guide['problems_title'] ); ?></h2>
  <div class="cs-body"><ul class="sv-list"><?php foreach ( $guide['problems'] as $problem ) : ?><li><strong><?php echo esc_html( $problem[0] ); ?></strong><br><?php echo esc_html( $problem[1] ); ?><?php $guide_url = stateart_problem_guide_url( $problem[2] ?? '' ); if ( $guide_url ) : ?><br><a class="u" href="<?php echo esc_url( $guide_url ); ?>"><?php esc_html_e( 'Read the full guide', 'stateart' ); ?> ↗</a><?php endif; ?></li><?php endforeach; ?></ul></div>
</section>
<?php endif; ?>
<?php stateart_agency_guides( $service['slug'] ); ?>
<?php stateart_service_type_sections( $service['slug'] ); ?>
<section class="cs-row pad service-guide" aria-labelledby="service-cost-title"<?php if ( ! empty( $guide['anchors'] ) ) : ?> id="pricing"<?php endif; ?>>
  <h2 id="service-cost-title"><?php echo esc_html( $guide['price_title'] ?? __( 'What affects the price?', 'stateart' ) ); ?></h2>
  <div class="cs-body"><ul class="sv-list"><?php foreach ( $guide['price_factors'] as $factor ) : ?><li><?php echo esc_html( $factor ); ?></li><?php endforeach; ?></ul></div>
</section>
<section class="cs-row pad service-guide" aria-labelledby="service-quote-title"<?php if ( ! empty( $guide['anchors'] ) ) : ?> id="quote"<?php endif; ?>>
  <h2 id="service-quote-title"><?php echo esc_html( $guide['quote_title'] ?? __( 'What to send for a quote', 'stateart' ) ); ?></h2>
  <div class="cs-body"><ul class="sv-list"><?php foreach ( $guide['quote_checklist'] as $item ) : ?><li><?php echo esc_html( $item ); ?></li><?php endforeach; ?><li><?php echo esc_html( $guide['quote_note'] ); ?></li><li><button class="u" type="button" data-brief data-service="<?php echo esc_attr( $service['name'] ); ?>"><?php echo esc_html( $guide['quote_button'] ?? __( 'Send your project brief', 'stateart' ) ); ?> ↗</button></li>
    <?php if ( 'printing' === $service['slug'] ) : ?>
    <li><?php echo stateart_press_link(); ?><br>For print proofs and collection, contact Office F14 in City Tower.</li>
    <?php endif; ?>
    <?php if ( ! empty( $guide['office'] ) ) : ?>
    <li><a class="u" href="tel:<?php echo esc_attr( $service['phone'] ); ?>"><?php echo esc_html( $guide['office']['phone'] ); ?></a> · <a class="u" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact our Gulberg office ↗</a><br>
      <?php echo esc_html( $guide['office']['address'] ); ?><br><?php echo esc_html( $guide['office']['hours'] ); ?></li>
    <?php endif; ?>
  <?php stateart_topic_links( $service['slug'] ); ?></ul></div>
</section>
<section class="cs-row pad service-guide" aria-labelledby="service-projects-title"<?php if ( ! empty( $guide['anchors'] ) ) : ?> id="projects"<?php endif; ?>>
  <h2 id="service-projects-title"><?php echo esc_html( $guide['projects_title'] ?? __( 'Related case studies', 'stateart' ) ); ?></h2>
  <div class="cs-body"><ul class="sv-list">
    <?php if ( ! empty( $guide['example'] ) ) : ?>
      <li><?php echo esc_html( $guide['example'] ); ?></li>
    <?php endif; ?>
    <?php foreach ( $guide['projects'] as $project ) : ?>
      <?php if ( ! stateart_case( $project[0] ) ) { continue; } ?>
      <li><a class="u" href="<?php echo esc_url( stateart_case_url( $project[0] ) ); ?>"><?php echo esc_html( $project[1] ); ?> ↗</a><br><?php echo esc_html( $project[2] ); ?></li>
    <?php endforeach; ?>
    <?php if ( empty( $guide['example'] ) ) : ?>
      <li><?php esc_html_e( 'Pictures marked AI mockup are visualisations made from our project photos.', 'stateart' ); ?></li>
    <?php endif; ?>
  </ul></div>
</section>
	<?php
	return ob_get_clean();
}

/** Connect the service, provider and visible answers on each guide. */
function stateart_guide_graph( $graph, $p ) {
	$sv = $p['service'];
	foreach ( $graph as &$node ) {
		$types = (array) $node['@type'];
		if ( in_array( 'Organization', $types, true ) ) {
			$node['telephone']    = $sv['phone'];
			$node['openingHours'] = 'Mo-Fr 10:00-19:00';
			$node['sameAs']       = array( 'https://www.facebook.com/stateartpk/', 'https://www.linkedin.com/company/stateartpk/', 'https://www.tiktok.com/@stateartpakistan', 'https://x.com/stateartpk' );
		} elseif ( in_array( 'WebPage', $types, true ) ) {
			$node['mainEntity'] = array( '@id' => $p['url'] . '#service' );
			$node['hasPart']    = array( '@id' => $p['url'] . '#faq' );
			$node['breadcrumb'] = array( '@id' => $p['url'] . '#breadcrumb' );
		} elseif ( in_array( 'Service', $types, true ) ) {
			$node['name']             = trim( $sv['title_k'] . ' ' . $sv['title'] );
			$node['serviceType']      = $sv['name'];
			$node['description']      = $sv['lead'];
			$node['image']            = $sv['cover'];
			$node['mainEntityOfPage'] = array( '@id' => $p['url'] . '#webpage' );
			$node['areaServed']       = array( '@type' => 'City', 'name' => 'Lahore', 'containedInPlace' => array( '@type' => 'Country', 'name' => 'Pakistan' ) );
		}
	}
	unset( $node );
	return $graph;
}
