<?php
/** Product-level sections on existing service pages. */
defined( 'ABSPATH' ) || exit;

function stateart_service_types( $slug ) {
	static $groups;
	if ( null === $groups ) {
		$groups = json_decode( file_get_contents( __DIR__ . '/../assets/data/service-types.json' ), true ) ?: array();
	}
	return $groups[ $slug ] ?? array();
}

/** Only enrich an existing, public service URL, never an unrelated page with the same slug. */
function stateart_page_types( $page ) {
	if ( ! in_array( $page['type'], array( 'service', 'page' ), true ) || empty( $page['url'] ) ) {
		return array();
	}
	$slug = basename( $page['url'] );
	if ( home_url( '/services/' . $slug . '/' ) !== $page['url'] || post_password_required() ) {
		return array();
	}
	return stateart_service_types( $slug );
}

/** A real project photo already published in the theme, with its small copy for phones. */
function stateart_service_type_photo( $photo ) {
	if ( ! $photo ) {
		return;
	}
	$base = get_template_directory_uri() . '/assets/img/work/' . $photo['file'];
	printf(
		'<img class="sv-photo" src="%1$s.webp" srcset="%1$s-s.webp %2$dw, %1$s.webp %3$dw" sizes="(max-width:800px) 90vw, 760px" width="%3$d" height="%4$d" alt="%5$s" loading="lazy" decoding="async">',
		esc_url( $base ),
		(int) $photo['small'],
		(int) $photo['width'],
		(int) $photo['height'],
		esc_attr( $photo['alt'] )
	);
}

function stateart_service_type_sections( $slug ) {
	$group = stateart_service_types( $slug );
	foreach ( $group['items'] ?? array() as $id => $item ) :
		?>
		<section class="cs-row pad service-guide" id="<?php echo esc_attr( $id ); ?>" aria-labelledby="<?php echo esc_attr( $id . '-title' ); ?>">
			<h2 id="<?php echo esc_attr( $id . '-title' ); ?>"><?php echo esc_html( $item['name'] ); ?></h2>
			<div class="cs-body">
				<?php stateart_service_type_photo( $item['photo'] ?? array() ); ?>
				<ul class="sv-list">
					<li><?php echo esc_html( $item['description'] ); ?></li>
					<li><?php echo esc_html( $item['brief'] ); ?></li>
					<?php
					if ( ! empty( $item['related'] ) ) :
						list( $parent, $anchor ) = $item['related'];
						$related = stateart_service_types( $parent )['items'][ $anchor ] ?? null;
						$page    = stateart_page( 'services/' . $parent );
						if ( $related && $page && ! $page->post_password ) :
							?>
							<li><a class="u" href="<?php echo esc_url( get_permalink( $page ) . '#' . $anchor ); ?>"><?php echo esc_html( $related['name'] ); ?> ↗</a></li>
							<?php
						endif;
					endif;
					?>
				</ul>
			</div>
		</section>
		<?php
	endforeach;
}

/** Extend the existing Service node without duplicating the provider or assigning prices. */
function stateart_service_type_graph( $graph, $page ) {
	$group = $page['service_types'] ?? array();
	if ( empty( $group['items'] ) ) {
		return $graph;
	}
	foreach ( $graph as $index => $node ) {
		if ( ( $node['@id'] ?? '' ) !== $page['url'] . '#service' ) {
			continue;
		}
		$catalog = $node['hasOfferCatalog'] ?? array(
			'@type'           => 'OfferCatalog',
			'name'            => $node['name'],
			'itemListElement' => array(),
		);
		foreach ( $group['items'] as $id => $item ) {
			$catalog['itemListElement'][] = array(
				'@type'       => 'Offer',
				'itemOffered' => array(
					'@type'       => 'Service',
					'name'        => $item['name'],
					'description' => $item['description'],
					'url'         => $page['url'] . '#' . $id,
				),
			);
		}
		$graph[ $index ]['hasOfferCatalog'] = $catalog;
		break;
	}
	return $graph;
}
