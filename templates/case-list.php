<?php
/**
 * Case studies list: /case-studies/
 *
 * @package Stateart
 */

get_header();
require_once get_template_directory() . '/inc/portfolio-notes.php';
$stateart_cards   = stateart_case_grid();
$stateart_per     = 12;
$stateart_filters = array( 'all' => __( 'All', 'stateart' ) );
foreach ( $stateart_cards as $i => $c ) {
	if ( 'oz-developers' === $c['slug'] ) {
		$c['name']  = 'OZ Developers';
		$c['label'] = 'Lahore Sky, Bahria Sky, Huashu Chinatown and Shahid Afridi';
		$c['keys']  = 'events signage models';
	} else {
		$c['keys'] = stateart_case_filter_keys( $c );
	}
	$stateart_cards[ $i ] = $c;
}
foreach ( stateart_case_filter_defs() as $k => $def ) {
	$n = count( array_filter( $stateart_cards, function ( $c ) use ( $k ) { return in_array( $k, explode( ' ', $c['keys'] ), true ); } ) );
	if ( $n >= 2 ) {
		$stateart_filters[ $k ] = $def[0];
	}
}
$stateart_industries = stateart_portfolio_groups( $stateart_cards, $stateart_filters );
?>
<main id="main">
<section class="cs-hero list pad">
  <h1 class="cs-title"><span class="k"><?php echo esc_html( stateart_mod( 'cases_title_k' ) ); ?></span> <?php echo esc_html( stateart_mod( 'cases_title' ) ); ?></h1>
  <p class="cs-lead rv">Choose a client to explore their projects, from the first design idea to the finished work.</p>
  <div class="cs-filter" role="group" aria-label="<?php echo esc_attr( stateart_is_urdu() ? 'خدمت منتخب کریں' : 'Filter by service' ); ?>">
<?php foreach ( $stateart_filters as $k => $label ) : ?>
    <button type="button" data-filter="<?php echo esc_attr( $k ); ?>" aria-pressed="<?php echo 'all' === $k ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
<?php endforeach; ?>
  </div>
  <div class="cs-filter" data-industry-filter role="group" aria-label="<?php echo esc_attr( stateart_is_urdu() ? 'شعبہ منتخب کریں' : 'Filter by industry' ); ?>">
<?php foreach ( $stateart_industries as $k => $label ) : ?>
    <button type="button" data-filter="<?php echo esc_attr( $k ); ?>" aria-pressed="<?php echo 'all' === $k ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
<?php endforeach; ?>
  </div>
</section>
<section class="work list-work" id="work" aria-label="<?php esc_attr_e( 'Case studies', 'stateart' ); ?>">
  <h2 class="vh"><?php esc_html_e( 'Projects', 'stateart' ); ?></h2>
  <div class="grid">
<?php foreach ( $stateart_cards as $i => $c ) : ?>
    <a class="card <?= esc_attr( $c['size'] ) ?>" href="<?= esc_url( $c['url'] ) ?>" data-project="<?= esc_attr( $c['slug'] ) ?>" data-industry="<?= esc_attr( $c['industry'] ) ?>" data-group="<?= esc_attr( $c['keys'] ) ?>"<?= $i >= $stateart_per ? ' hidden' : '' ?>>
      <div class="media">
        <?php if ( $c['image'] ) : echo stateart_card_img( $c['image'], trim( $c['name'] . ( $c['label'] ? ': ' . $c['label'] : '' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
        else : ?><strong><?= esc_html( $c['name'] ) ?></strong><?php endif; ?>
      </div>
      <div class="cap"><h3 class="lines"><?= esc_html( $c['name'] ) ?></h3><p><?= esc_html( $c['label'] ) ?><span class="go"> · <span class="u">View work</span></span></p></div>
    </a>
<?php endforeach; ?>
  </div>
<?php if ( count( $stateart_cards ) > $stateart_per ) : ?>
  <div class="cs-more pad">
    <p class="cs-more-count" aria-live="polite"><?php printf( esc_html__( 'Showing %1$s of %2$s projects', 'stateart' ), '<span data-shown>' . (int) $stateart_per . '</span>', '<span data-total>' . count( $stateart_cards ) . '</span>' ); ?></p>
    <button type="button" class="cs-more-btn" data-per="<?= (int) $stateart_per ?>"><?php esc_html_e( 'Load more', 'stateart' ); ?></button>
  </div>
  <noscript><style>.list-work .card[hidden]{display:block!important}.cs-more{display:none}</style></noscript>
<?php endif; ?>
</section>
<?php stateart_cta_section(); ?>
</main>
<?php
get_footer();
