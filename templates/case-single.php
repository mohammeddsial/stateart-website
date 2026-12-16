<?php
/**
 * One case study: /case-studies/<slug>/
 *
 * @package Stateart
 */

$c = stateart_current_case();
get_header();

$all  = array_values( stateart_cases() );
$pos  = array_search( $c['slug'], array_column( $all, 'slug' ), true );
$next = array();
for ( $k = 1; $k <= min( 3, count( $all ) - 1 ); $k++ ) {
	$next[] = $all[ ( $pos + $k ) % count( $all ) ];
}
$row = function ( $h, $html, $cls = 'cs-row pad' ) {
	if ( '' === trim( wp_strip_all_tags( $html ) ) ) {
		return;
	}
	echo '<section class="' . esc_attr( $cls ) . '"><h3 class="rv">' . esc_html( $h ) . '</h3><div class="cs-body">' . $html . '</div></section>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
};
$p   = function ( $text ) {
	return $text ? '<p class="rv">' . esc_html( $text ) . '</p>' : '';
};
$dl  = function ( $cls, $pairs ) {
	if ( ! $pairs ) {
		return '';
	}
	$o = '<dl class="' . esc_attr( $cls ) . ' rv">';
	foreach ( $pairs as $pr ) {
		$o .= '<div><dt>' . esc_html( $pr[0] ) . ':</dt><dd>' . esc_html( $pr[1] ) . '</dd></div>';
	}
	return $o . '</dl>';
};
$fig = function ( $src, $extra = '' ) {
	if ( ! $src ) {
		return '';
	}
	return '<figure class="cs-img' . esc_attr( $extra ) . '"><div class="frame"><img src="' . esc_url( $src ) . '" alt="" loading="lazy"></div></figure>';
};
$s   = $c['sections'];
$img = $c['images'];
?>
<main id="main">
<section class="cs-hero pad">
  <h1 class="cs-title"><span class="k"><?php echo esc_html( $c['title_k'] ); ?></span> <?php echo esc_html( $c['title'] ); ?></h1>
<?php if ( $c['tags'] ) : ?>
  <ul class="cs-tags" aria-label="<?php esc_attr_e( 'Tags', 'stateart' ); ?>"><?php foreach ( $c['tags'] as $t ) : ?><li><?php echo esc_html( $t ); ?></li><?php endforeach; ?></ul>
<?php endif; ?>
</section>
<?php if ( 'oz-developers' === $c['slug'] ) : ?>
<style>
.oz-projects{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem;padding-block:2rem}
.oz-projects a{border-top:1px solid currentColor;padding:1rem 0;font-size:clamp(17px,1.5vw,26px);line-height:1.25}
.oz-projects a:hover,.oz-projects a:focus-visible{text-decoration:underline}
.oz-projects img{display:block;width:100%;aspect-ratio:3/2;object-fit:cover;margin-bottom:1rem}
.oz-projects strong{display:block;margin-bottom:.4rem}
@media(max-width:1100px){.oz-projects{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:760px){.oz-projects{grid-template-columns:repeat(2,minmax(0,1fr))}.oz-projects a:first-child{grid-column:1/-1}.oz-projects a:first-child img{aspect-ratio:2/1}}
</style>
<nav class="oz-projects pad" aria-label="OZ Developers projects">
<?php foreach ( array(
    array( stateart_case_url( 'oz-champions-trophy-2025' ), 'OZ Champions Trophy 2025', 'Lahore Sky cricket awards', 'oz-champions-trophy-2025-1' ),
    array( stateart_case_url( 'huashu-chinatown' ), 'Huashu Chinatown', 'Groundbreaking and signing', 'huashu-chinatown-1' ),
    array( '#shahid-afridi', 'Shahid Afridi', 'Ambassador campaign', 'oz-developers-6' ),
    array( '#lahore-sky', 'Lahore Sky', 'Model and displays', 'oz-developers-1' ),
    array( stateart_case_url( 'lahore-sky-exhibition' ), 'Lahore Sky', 'Exhibition stand', 'lahore-sky-exhibition-1' ),
    array( stateart_case_url( 'oz-developers-bahria-sky' ), 'Bahria Sky', 'Roadside signage', 'oz-developers-bahria-sky-1' ),
) as $project ) : ?>
<a href="<?= esc_url( $project[0] ) ?>">
<?php if ( $project[3] ) : ?><img src="<?= esc_url( stateart_asset( 'img/studies/' . $project[3] . '.webp' ) ) ?>" alt=""><?php endif; ?>
<strong><?= esc_html( $project[1] ) ?></strong><?= esc_html( $project[2] ) ?> ↗</a>
<?php endforeach; ?>
</nav>
<?php elseif ( $c['cover'] ) : ?>
<section class="cs-cover" aria-label="<?php esc_attr_e( 'Cover image', 'stateart' ); ?>"><div class="cs-cover-in"><img src="<?php echo esc_url( $c['cover'] ); ?>" alt="<?php echo esc_attr( $c['name'] ); ?>"></div></section>
<?php endif; ?>
<?php if ( $c['statement'] || $c['lead'] ) : ?>
<section class="cs-statement pad"><?php if ( $c['statement'] ) : ?><h2 class="fill"><?php echo esc_html( $c['statement'] ); ?></h2><?php endif; ?><?php if ( $c['lead'] ) : ?><p class="cs-lead rv"><?php echo esc_html( $c['lead'] ); ?></p><?php endif; ?></section>
<?php endif; ?>
<?php
$row( __( 'Introduction', 'stateart' ), $p( $c['intro'] ) . $dl( 'cs-facts', $c['facts'] ) );
if (isset($c['study'])) {
    require __DIR__.'/study-gallery.php';
} elseif ( ! empty( $c['gallery'] ) ) {
	echo stateart_service_gallery( array( 'name' => $c['name'], 'gallery' => $c['gallery'] ) ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}
$row( $s[0][0], $p( $s[0][1] ) );
if ( $img[0] ) {
	echo '<div class="pad">' . $fig( $img[0] ) . '</div>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}
$row( $s[1][0], $p( $s[1][1] ) );
if ( $img[1] || $img[2] ) {
	echo '<div class="cs-pair pad">' . $fig( $img[1] ) . $fig( $img[2] ) . '</div>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}
$row( $s[2][0], $p( $s[2][1] ) );
echo $fig( $img[3], ' full' ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
$row( $s[3][0], $p( $s[3][1] ) );
$stats = '';
if ( $c['stats'] ) {
	$stats = '<ul class="cs-stats rv">';
	foreach ( $c['stats'] as $st ) {
		$stats .= '<li><b data-count="' . esc_attr( $st[0] ) . '" data-suffix="' . esc_attr( $st[1] ) . '">' . esc_html( $st[0] . $st[1] ) . '</b><span>' . esc_html( $st[2] ) . '</span></li>';
	}
	$stats .= '</ul>';
}
$row( __( 'Outcome', 'stateart' ), $p( $c['outcome'] ) . $stats . $dl( 'cs-credits', $c['credits'] ), 'cs-row cs-outcome' );
$logo_studies = array(
    'gear-logo' => 'Gear parts carton',
    'racing-logo' => 'Racing helmet',
    'refresh-logo' => 'Refresh can',
    'gates-logo' => 'Gates wall lettering',
    'route-logo' => 'Route courier envelope',
    'silver-fox-logo' => 'Silver Fox garment tag',
    'cover-up-logo' => 'Cover Up foil card',
    'continental-parts-logo' => 'Continental Parts box',
);
if ( isset( $logo_studies[ $c['slug'] ] ) ) {
    $keys = array_keys( $logo_studies );
    $pos = array_search( $c['slug'], $keys, true );
    $links = '';
    foreach ( array( 1, count( $keys ) - 1 ) as $step ) {
        $key = $keys[ ( $pos + $step ) % count( $keys ) ];
        $links .= '<li><a class="u" href="' . esc_url( stateart_case_url( $key ) ) . '">' . esc_html( $logo_studies[ $key ] ) . ' ↗</a></li>';
    }
    $row( __( 'More logo mockups', 'stateart' ), '<ul class="sv-list">' . $links . '</ul>', 'cs-row pad case-service-links' );
}
echo stateart_case_service_links_html( $c ); // phpcs:ignore WordPress.Security.EscapeOutput
stateart_cta_section();
?>
<?php if ( $next ) : ?>
<section class="cs-next pad" data-nav="dark" aria-label="<?php esc_attr_e( 'More case studies', 'stateart' ); ?>"><div class="cs-next-head rv"><p><?php esc_html_e( 'What’s next', 'stateart' ); ?></p><p><?php esc_html_e( 'Consider to check', 'stateart' ); ?></p></div>
<ul class="cs-next-list"><?php foreach ( $next as $n ) : ?><li><a href="<?php echo esc_url( $n['url'] ); ?>" data-img="<?php echo esc_url( $n['image'] ? $n['image'] : $n['cover'] ); ?>"><?php echo esc_html( $n['short'] ); ?><sup><?php echo esc_html( $n['label'] ); ?></sup></a></li><?php endforeach; ?></ul></section>
<div class="next-peek" aria-hidden="true"><img alt=""></div>
<?php endif; ?>
</main>
<?php
get_footer();
