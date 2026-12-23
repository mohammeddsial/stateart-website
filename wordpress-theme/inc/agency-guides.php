<?php
/** Extra buying guidance for the original service pages. */
defined( 'ABSPATH' ) || exit;

function stateart_agency_guides( $slug ) {
	static $guides = null;
	if ( null === $guides ) {
		$guides = json_decode( file_get_contents( __DIR__ . '/../assets/data/agency-guides.json' ), true ) ?: array();
	}
	$lang = function_exists( 'stateart_is_urdu' ) && stateart_is_urdu() ? 'ur' : 'en';
	foreach ( $guides[ $slug ] ?? array() as $anchor => $guide ) :
		$title_id = $anchor . '-title';
		$rows     = $guide[ $lang ]['items'];
		?>
		<section class="cs-row pad service-guide" id="<?php echo esc_attr( $anchor ); ?>" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
			<h2 id="<?php echo esc_attr( $title_id ); ?>"><?php echo esc_html( $guide[ $lang ]['heading'] ); ?></h2>
			<div class="cs-body">
				<?php if ( count( $rows ) > 4 ) : ?>
					<?php echo stateart_faq_html( $rows ); // Escaped by the existing disclosure renderer. ?>
				<?php else : ?>
					<ul class="sv-list">
					<?php foreach ( $rows as $row ) : ?>
						<li><strong><?php echo esc_html( $row[0] ); ?></strong><br><?php echo esc_html( $row[1] ); ?></li>
					<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</section>
		<?php
	endforeach;
}

