<?php
/**
 * Template Name: How we work
 *
 * How we work: the process from the Customizer (9. Dark section), the page's own text,
 * and links to every service page.
 *
 * @package Stateart
 */

get_header();
?>
<main id="main">
<?php stateart_page_hero( get_the_title( get_queried_object_id() ), sprintf( /* translators: %s: site name */ __( 'at %s', 'stateart' ), get_bloginfo( 'name' ) ), stateart_page_summary( 'how-we-work' ) ); ?>
<?php stateart_page_body(); ?>
<?php stateart_proof_section( array( 1, 2 ), false ); ?>

<?php stateart_cta_section(); ?>
</main>
<?php
get_footer();
