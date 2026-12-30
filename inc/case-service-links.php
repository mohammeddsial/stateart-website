<?php
/** Related service links without changing case-study template selection. */
defined( 'ABSPATH' ) || exit;

function stateart_case_service_links( $project ) {
	static $map = null;
	if ( null === $map ) {
		$file = get_template_directory() . '/assets/data/case-service-links.json';
		$map = (array) json_decode( file_get_contents( $file ), true );
	}
	$keys = array_unique( array_merge( $project['related_services'] ?? array(), $map[ $project['slug'] ] ?? array() ) );
	$services = stateart_services();
	$links = array();
	foreach ( $keys as $key ) {
		if ( isset( $services[ $key ] ) ) {
			$links[ $key ] = $services[ $key ];
		}
	}
	// Topic pages have their own registry. Link back only while the page is public.
	foreach ( stateart_topics() as $slug => $topic ) {
		if ( ( $topic['project'][0] ?? '' ) !== $project['slug'] && ! in_array( $slug, $keys, true ) ) {
			continue;
		}
		$page = stateart_page( 'services/' . $slug );
		if ( $page && empty( $page->post_password ) ) {
			$links[ $slug ] = array( 'name' => $topic['title'], 'url' => get_permalink( $page ) );
		}
	}
	if ( in_array( $project['slug'], array( 'forks-n-knives', 'kips-school', 'oz-developers-bahria-sky' ), true ) ) {
		$area_url = stateart_page_url( 'areas/bahria-town', '' );
		if ( $area_url ) {
			$links['bahria-town-signage'] = array( 'name' => __( 'Signage in Bahria Town Lahore', 'stateart' ), 'url' => $area_url );
		}
	}
	return $links;
}

function stateart_case_service_links_html( $project ) {
	$services = stateart_case_service_links( $project );
	if ( ! $services ) {
		return '';
	}
	ob_start();
	?>
<section class="cs-row pad case-service-links" aria-labelledby="case-services-title">
  <h2 id="case-services-title"><?php esc_html_e( 'Related services', 'stateart' ); ?></h2>
  <div class="cs-body"><ul class="sv-list"><?php foreach ( $services as $service ) : ?><li><a class="u" href="<?php echo esc_url( $service['url'] ); ?>"><?php echo esc_html( $service['name'] ); ?> ↗</a></li><?php endforeach; ?></ul></div>
</section>
	<?php
	return ob_get_clean();
}
