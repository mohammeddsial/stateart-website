<?php
/** Related service links without changing case-study template selection. */
defined( 'ABSPATH' ) || exit;

function stateart_case_service_links( $project ) {
	static $map = null;
	if ( null === $map ) {
		$file = get_template_directory() . '/assets/data/case-service-links.json';
		$map = is_readable( $file ) ? json_decode( file_get_contents( $file ), true ) : array();
	}
	$keys = array_unique( array_merge( $project['related_services'] ?? array(), $map[ $project['slug'] ] ?? array() ) );
	$services = stateart_services();
	$links = array();
	foreach ( $keys as $key ) {
		if ( isset( $services[ $key ] ) ) {
			$links[ $key ] = $services[ $key ];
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
