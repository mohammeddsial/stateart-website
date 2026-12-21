<?php
/** Draft preview uses the actual header, motion, gallery, CSS and footer. */
defined( 'ABSPATH' ) || exit;
the_post();
get_header();
echo '<main id="main">' . do_blocks( get_the_content() ) . '</main>';
get_footer();
