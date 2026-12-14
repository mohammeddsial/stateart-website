<?php
/**
 * Case studies list: /case-studies/
 *
 * @package Stateart
 */

get_header();
$stateart_filters = array(
	'all'       => __( 'All', 'stateart' ),
	'signage'   => __( 'Signage & outdoor', 'stateart' ),
	'events'    => __( 'Events & displays', 'stateart' ),
	'build'     => __( 'Build & brand', 'stateart' ),
);
?>
<main id="main">
<section class="cs-hero list pad">
  <h1 class="cs-title"><span class="k"><?php echo esc_html( stateart_mod( 'cases_title_k' ) ); ?></span> <?php echo esc_html( stateart_mod( 'cases_title' ) ); ?></h1>
  <p class="cs-lead rv"><?php echo esc_html( stateart_page_summary( 'case-studies' ) ); ?></p>
  <div class="cs-filter" role="group" aria-label="<?php esc_attr_e( 'Filter case studies', 'stateart' ); ?>">
<?php foreach ( $stateart_filters as $k => $label ) : ?>
    <button type="button" data-filter="<?php echo esc_attr( $k ); ?>" aria-pressed="<?php echo 'all' === $k ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
<?php endforeach; ?>
  </div>
</section>
<section class="work list-work" id="work" aria-label="<?php esc_attr_e( 'Case studies', 'stateart' ); ?>">
  <div class="grid">
<?php foreach ( stateart_cases() as $c ) { stateart_case_card( $c ); } ?>
  </div>
</section>
<?php stateart_cta_section(); ?>
</main>
<?php
get_footer();
