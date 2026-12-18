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
	return $links;
}

function stateart_case_service_links_html( $project ) {
	$services = stateart_case_service_links( $project );
	if ( ! $services ) {
		return '';
	}
	ob_start();
	$related_work = array(
		'alfa-oz-sports' => array( 'oz-champions-trophy-2025', 'OZ Champions Trophy 2025' ),
		'oz-champions-trophy-2025' => array( 'alfa-oz-sports', 'Alfa OZ Sports' ),
	);
	if ( isset( $related_work[ $project['slug'] ] ) ) {
		list( $slug, $title ) = $related_work[ $project['slug'] ];
		?>
<section class="cs-row pad case-related-project">
  <h2><?php esc_html_e( 'Related project', 'stateart' ); ?></h2>
  <div class="cs-body"><a class="u" href="<?php echo esc_url( stateart_case_url( $slug ) ); ?>"><?php echo esc_html( $title ); ?> ↗</a></div>
</section>
		<?php
	}
	?>
<section class="cs-row pad case-service-links" aria-labelledby="case-services-title">
  <h2 id="case-services-title"><?php esc_html_e( 'Related services', 'stateart' ); ?></h2>
  <div class="cs-body"><ul class="sv-list"><?php foreach ( $services as $service ) : ?><li><a class="u" href="<?php echo esc_url( $service['url'] ); ?>"><?php echo esc_html( $service['name'] ); ?> ↗</a></li><?php endforeach; ?></ul></div>
</section>
	<?php
	return ob_get_clean();
}
