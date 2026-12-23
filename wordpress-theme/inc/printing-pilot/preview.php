<?php
/** Draft preview uses the actual header, motion, gallery, CSS and footer. */
defined( 'ABSPATH' ) || exit;
the_post();
// Use the existing service's language switcher only while rendering this header.
$printing_language = static function () { return '/services/printing/'; };
add_filter( 'stateart_preview_language_path', $printing_language );
get_header();
remove_filter( 'stateart_preview_language_path', $printing_language );
// Use the immutable section order, excluding block separators and freeform HTML.
$sections = array();
foreach ( parse_blocks( get_the_content() ) as $block ) {
	if ( 'stateart/printing-section' === $block['blockName'] && isset( $block['attrs']['part'] ) && is_int( $block['attrs']['part'] ) ) {
		$sections[ $block['attrs']['part'] ] = $block;
	}
}
echo '<main id="main">';
foreach ( sa_printing_snapshot() as $part => $original ) {
	echo isset( $sections[$part] ) ? render_block( $sections[$part] ) : $original;
}
echo '</main>';
get_footer();
