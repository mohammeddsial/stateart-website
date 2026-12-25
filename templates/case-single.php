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
	echo '<section class="' . esc_attr( $cls ) . '"><h2 class="cs-h rv">' . esc_html( $h ) . '</h2><div class="cs-body">' . $html . '</div></section>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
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
<?php $stateart_k = trim( (string) $c['title_k'], " ,\t" ); $stateart_dup = '' !== $stateart_k && false !== stripos( (string) $c['title'], $stateart_k ); ?>
  <h1 class="cs-title"><?php if ( ! $stateart_dup ) : ?><span class="k"><?php echo esc_html( $c['title_k'] ); ?></span> <?php endif; ?><?php echo esc_html( $stateart_dup ? ucfirst( (string) $c['title'] ) : $c['title'] ); ?></h1>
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
$intro = $p( $c['intro'] ) . $dl( 'cs-facts', $c['facts'] );
$sources = array();
if ( 'oz-developers' === $c['slug'] ) {
	$sources = array(
		1 => array( 'https://ozdevelopers.com/shahid-afridi-as-ambassador-oz-developers', 'OZ Developers on the Shahid Afridi signing' ),
		3 => array( 'https://www.linkedin.com/posts/oz-developers-pvt-ltd_ozdevelopers-tradeopportunities-chinatownpakistan-activity-7469010215506468864-VAFi', 'OZ Developers on the Huashu agreement' ),
	);
	if ( ! stateart_is_urdu() ) {
		$translation = '';
		foreach ( array_merge( array( array( '', $c['intro'] ) ), $s, array( array( 'Outcome', $c['outcome'] ) ) ) as $part ) {
			$copy = stateart_ur_text( $part[1] );
			if ( $copy !== $part[1] ) {
				$heading = $part[0] ? '<strong>' . esc_html( stateart_ur_text( $part[0] ) ) . '</strong><br>' : '';
				$translation .= '<p>' . $heading . esc_html( $copy ) . '</p>';
			}
		}
		if ( $translation ) {
			$intro .= '<details lang="ur" dir="rtl"><summary>مہم کی تفصیل اردو میں پڑھیں</summary>' . $translation . '</details>';
		}
	}
}
$section_body = static function ( $index ) use ( $p, $s, $sources ) {
	$html = $p( $s[ $index ][1] );
	if ( $html && isset( $sources[ $index ] ) ) {
		list( $url, $label ) = $sources[ $index ];
		$html .= '<p><a class="u" href="' . esc_url( $url ) . '">' . esc_html( $label ) . ' ↗</a></p>';
	}
	return $html;
};
$row( __( 'Introduction', 'stateart' ), $intro );
require_once get_template_directory() . '/inc/portfolio-notes.php';
stateart_portfolio_story( $c['slug'] );
if (isset($c['study'])) {
    require __DIR__.'/study-gallery.php';
} elseif ( ! empty( $c['gallery'] ) ) {
	echo stateart_service_gallery( array( 'name' => $c['name'], 'gallery' => $c['gallery'] ) ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}
$row( $s[0][0], $section_body( 0 ) );
if ( $img[0] ) {
	echo '<div class="pad">' . $fig( $img[0] ) . '</div>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}
$row( $s[1][0], $section_body( 1 ) );
if ( $img[1] || $img[2] ) {
	echo '<div class="cs-pair pad">' . $fig( $img[1] ) . $fig( $img[2] ) . '</div>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}
$row( $s[2][0], $section_body( 2 ) );
echo $fig( $img[3], ' full' ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
$row( $s[3][0], $section_body( 3 ) );
$stats = '';
if ( $c['stats'] ) {
	$stats = '<ul class="cs-stats rv">';
	foreach ( $c['stats'] as $st ) {
		$stats .= '<li><b data-count="' . esc_attr( $st[0] ) . '" data-suffix="' . esc_attr( $st[1] ) . '">' . esc_html( $st[0] . $st[1] ) . '</b><span>' . esc_html( $st[2] ) . '</span></li>';
	}
	$stats .= '</ul>';
}
$row( __( 'Outcome', 'stateart' ), $p( $c['outcome'] ) . $stats . $dl( 'cs-credits', $c['credits'] ), 'cs-row cs-outcome' );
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
