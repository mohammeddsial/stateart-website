<?php
/** Run with php -d extension=mbstring tests/urdu-service-meta.test.php. No database or network required. */
define( 'ABSPATH', __DIR__ );
function add_action( ...$args ) {}
function add_filter( ...$args ) {}
function stateart_asset( $path ) { return 'https://example.test/' . $path; }
function urdu_meta_check( $ok, $message ) {
	if ( ! $ok ) {
		throw new RuntimeException( $message );
	}
}
$root = dirname( __DIR__ );
require $root . '/inc/localize.php';
require $root . '/inc/topics.php';
require $root . '/inc/trophies.php';
require $root . '/inc/outdoor-advertising.php';
$read     = static fn( $name ) => json_decode( file_get_contents( "$root/assets/data/$name.json" ), true, 512, JSON_THROW_ON_ERROR );
$urdu     = $read( 'urdu' );
$guides   = $read( 'service-guides' );
$types    = $read( 'service-types' );
$special  = array( 'trophies' => stateart_trophy_service( array() ), 'outdoor-advertising' => stateart_outdoor_service( array() ) );
$snippets = array();
foreach ( $read( 'services' ) as $service ) {
	$slug = $service['slug'];
	$copy = $special[ $slug ] ?? ( $guides[ $slug ] ?? array() );
	$snippets[ $slug ] = array( $copy['seo_title'] ?? $service['seo_title'], $types[ $slug ]['meta'] ?? $copy['desc'] ?? $service['desc'] );
}
foreach ( stateart_topics() as $slug => $topic ) {
	$snippets[ $slug ] = array( $topic['seo_title'] . ' | Stateart', $types[ $slug ]['meta'] ?? $topic['seo_description'] );
}
$seen = array();
foreach ( $snippets as $slug => list( $title, $desc ) ) {
	$ur_title = $urdu[ stateart_ur_key( $title ) ] ?? '';
	$ur_desc  = $urdu[ stateart_ur_key( $desc ) ] ?? '';
	urdu_meta_check( str_contains( $ur_title, 'لاہور' ) && str_ends_with( $ur_title, ' | اسٹیٹ آرٹ' ), "$slug needs an Urdu search title" );
	urdu_meta_check( str_contains( $ur_desc, 'لاہور' ), "$slug needs an Urdu search description" );
	urdu_meta_check( mb_strlen( $ur_title ) <= 65 && mb_strlen( $ur_desc ) <= 165, "$slug Urdu snippet is too long" );
	urdu_meta_check( ! isset( $seen[ $ur_title ] ) && ! isset( $seen[ $ur_desc ] ), "$slug repeats another Urdu snippet" );
	$seen[ $ur_title ] = $seen[ $ur_desc ] = true;
}
$page = '<title>لاہور میں ٹرافیاں | اسٹیٹ آرٹ</title><meta name="description" content="تلاش کی تفصیل"><meta property="og:description" content="x"><main><h1>لمبی سرخی</h1><p class="cs-lead">تعارف</p></main>';
$head = stateart_ur_head( $page, '/services/example/' );
urdu_meta_check( str_contains( $head, '<title>لاہور میں ٹرافیاں | اسٹیٹ آرٹ</title>' ) && 2 === substr_count( $head, 'content="تلاش کی تفصیل"' ), 'Dedicated service snippet was not used' );
$plain = stateart_ur_head( str_replace( array( 'لاہور میں ٹرافیاں | اسٹیٹ آرٹ', 'تلاش کی تفصیل' ), 'English', $page ), '/services/example/' );
urdu_meta_check( str_contains( $plain, '<title>لمبی سرخی | اسٹیٹ آرٹ</title>' ) && str_contains( $plain, 'content="تعارف"' ), 'Untranslated service lost its Urdu fallback' );
urdu_meta_check( str_contains( stateart_ur_head( $page, '/services/' ), 'content="تعارف"' ), 'Services directory should keep its lead' );
echo 'PASS: ' . count( $snippets ) . " unique Urdu service titles and descriptions with safe fallbacks\n";
