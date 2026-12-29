<?php
/** Run from this theme's root with php -d extension=mbstring tests/buyer-guides.test.php. */
define( 'ABSPATH', __DIR__ );
function add_filter( ...$args ) {}
function add_action( ...$args ) {}
function get_template_directory() { return dirname( __DIR__ ); }
function get_template_directory_uri() { return 'https://example.test/wp-content/themes/stateart'; }
function home_url( $path = '' ) { return 'https://example.test' . $path; }
define( 'OBJECT', 'OBJECT' );
function get_page_by_path( ...$args ) { return null; }
function guide_assert( $condition, $why ) {
	if ( ! $condition ) {
		throw new RuntimeException( $why );
	}
}
require get_template_directory() . '/inc/journal.php';
require get_template_directory() . '/inc/localize.php';
require get_template_directory() . '/inc/page-editor.php';
require get_template_directory() . '/inc/visual-editor/model.php';
$slugs = array( 'smd-screen-size-for-events-lahore', 'flex-printing-square-feet-cost-lahore', 'shop-signage-site-survey-lahore', 'business-card-printing-prices-lahore', 'smd-screen-rental-lahore-checklist', 'exhibition-stall-planning-lahore', 'flex-banner-design-checklist-lahore', 'ramadan-decor-lighting-lahore', 'exhibition-stall-cost-lahore', 'billboard-advertising-rates-lahore', 'architectural-scale-models-lahore', 'shopfront-makeover-gulberg-mm-alam-road', 'corporate-event-staging-dha-cantt', 'printing-packaging-mcleod-road-royal-park', 'logo-file-for-printing-lahore', 'shop-sign-safety-approval-lahore', 'questions-before-paying-advance-lahore', 'billboard-proof-photos-lahore', 'event-day-checklist-lahore' );
// These show photographs of finished work, so they carry no mockup credit.
$photo_guides = array( 'smd-screen-rental-lahore-checklist', 'exhibition-stall-planning-lahore', 'flex-banner-design-checklist-lahore', 'ramadan-decor-lighting-lahore', 'exhibition-stall-cost-lahore', 'billboard-advertising-rates-lahore', 'architectural-scale-models-lahore', 'shop-sign-safety-approval-lahore', 'questions-before-paying-advance-lahore', 'billboard-proof-photos-lahore', 'event-day-checklist-lahore' );
$seeds = stateart_journal_seeds();
foreach ( $slugs as $slug ) {
	list( $title, $excerpt ) = $seeds[ $slug ];
	if ( isset( $seeds[ $slug ][2] ) ) {
		$day = gmdate( 'D H:i', strtotime( $seeds[ $slug ][2] . ' UTC' ) );
		guide_assert( in_array( $day, array( 'Tue 05:00', 'Wed 05:00' ), true ), $slug . ' publishing time' );
	}
	$body = stateart_journal_seed_html( get_template_directory() . '/assets/data/posts/' . $slug . '.html' );
	guide_assert( mb_strlen( $excerpt ) <= 155 && mb_strlen( $title ) <= 55, $slug . ' metadata' );
	guide_assert( ! str_contains( $body, '{{' ) && ! preg_match( '~<script|<style|<h1| style=~i', $body ), $slug . ' HTML' );
	guide_assert( substr_count( $body, '<figure>' ) === 1 && substr_count( $body, '<h2>' ) >= 3, $slug . ' structure' );
	guide_assert( str_contains( $body, 'https://example.test/services/' ) && str_contains( $body, 'https://example.test/contact/' ), $slug . ' links' );
	guide_assert( str_contains( $body, 'https://example.test/case-studies/' ) && str_contains( $body, 'AI mockup' ) !== in_array( $slug, $photo_guides, true ), $slug . ' credit' );
	guide_assert( stateart_ur_text( $title ) !== $title && stateart_ur_text( $excerpt ) !== $excerpt, $slug . ' index translation' );
	$main = '<main><article><h1>' . $title . '</h1><div class="jr-body pad">' . $body . '</div></article></main>';
	$preview = '<meta name="description" content="' . $excerpt . '"><meta property="og:description" content="' . $excerpt . '"><meta name="twitter:description" content="' . $excerpt . '">';
	$preview .= str_replace( '<article>', '<article><p><a href="/blog/">← All guides</a></p>', $main );
	$preview = stateart_render_urdu( $preview, '/' . $slug . '/', home_url(), get_template_directory_uri() . '/assets' );
	guide_assert( 3 === substr_count( $preview, 'content="' . stateart_ur_text( $excerpt ) . '"' ), $slug . ' Urdu search and sharing previews' );
	guide_assert( stateart_ur_text( $title . ' &#8211; Stateart' ) === stateart_ur_text( $title ) . ' | اسٹیٹ آرٹ', $slug . ' Urdu page name' );
	$fields = stateart_editor_fields( $main );
	guide_assert( stateart_editor_replace( $main, $fields, array() ) === $main, $slug . ' markup' );
	$model = sa_visual_model( $main );
	guide_assert( substr_count( $model['markup'], 'data-image=' ) === 1 && substr_count( $model['markup'], 'data-run=' ) > 25, $slug . ' editing' );
	$ur = stateart_render_urdu( $main, '/' . $slug . '/', home_url(), get_template_directory_uri() . '/assets' );
	guide_assert( ! str_contains( $ur, '<details' ) && substr_count( $ur, '<figure>' ) === 1 && str_contains( $ur, '/urdu/contact/' ), $slug . ' Urdu layout' );
	guide_assert( substr_count( $ur, '<h2>' ) >= 3 && str_contains( $ur, '<figcaption>' ), $slug . ' Urdu hierarchy' );
	guide_assert( ! str_contains( $ur, '<h4>' ) && ! str_contains( $ur, '<h3>' ), $slug . ' missing section' );
	guide_assert( str_contains( $ur, stateart_ur_text( $title ) ), $slug . ' Urdu heading' );
}
$untouched = '<div class="jr-body pad"><p>A different article.</p><details lang="ur"><summary>Urdu</summary></details></div>';
guide_assert( $untouched === stateart_ur_guide_body( $untouched ), 'Unrelated post changed.' );
echo 'PASS ' . count( $slugs ) . " bilingual guide seeds, image and text controls, language links, layout and unrelated articles.\n";
