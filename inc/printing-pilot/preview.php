<?php
/** Draft preview uses the actual header, motion, gallery, CSS and footer. */
defined( 'ABSPATH' ) || exit;
the_post();
get_header();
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
