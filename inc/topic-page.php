<?php
defined( 'ABSPATH' ) || exit;
$topic = stateart_topic();
$calc_tab = is_page( 'flex-printing' ) ? 'flex' : ( is_page( 'smd-screens' ) ? 'smd' : '' );
$calc_label = 'smd' === $calc_tab ? 'SMD' : 'Flex';
get_header();
$parent = $topic['parent'];
$heading = explode( ' in Lahore', $topic['title'] )[0];
?>
<main id="main">
<div class="service-intro" style="--scene:url('<?php echo esc_url( stateart_asset( 'img/studies/' . $topic['cover'] . '.webp' ) ); ?>')">
<?php if ( $calc_tab ) : ?><a class="calc-jump" href="#estimate"><svg aria-hidden="true" width="20" height="22" viewBox="0 0 20 22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="2" y="1" width="16" height="20" rx="3"/><path d="M6 6h8M6 11h.1m4 0h.1m4 0h.1M6 16h.1m4 0h.1m4 0h.1"/></svg><?php echo esc_html( $calc_label ); ?> Estimator <span aria-hidden="true">↓</span></a><?php endif; ?>
<section class="cs-hero svc-hero pad">
<h1 class="cs-title"><span class="k"><?php echo esc_html( $heading ); ?></span> in Lahore</h1>
<ul class="cs-tags">
<?php if ( ! empty( $topic['brief'] ) && empty( $topic['labels'] ) ) : ?>
<?php stateart_estimator_link( get_queried_object()->post_name ); ?>
<li><a href="#pricing"><?php echo esc_html( $topic['jump_label'] ?? 'Media services' ); ?> ↓</a></li>
<?php else : ?>
<?php stateart_estimator_link( $calc_tab ?: get_queried_object()->post_name ); ?><?php if ( ! $calc_tab ) : ?><li><a href="#estimate">Project details ↓</a></li><?php endif; ?>
<?php if ( ! empty( $topic['buying'] ) && ! empty( $topic['jump_label'] ) ) : ?>
<li><a href="#pricing"><?php echo esc_html( $topic['jump_label'] ); ?> ↓</a></li>
<?php endif; ?>
<?php endif; ?>
<li><a href="#contact">Get a quote ↓</a></li></ul>
</section>
<section class="cs-statement pad"><h2 class="fill"><?php echo esc_html( $topic['heading'] ); ?></h2>
<p class="cs-lead"><?php echo esc_html( $topic['lead'] ); ?></p></section></div>
<?php if ( $calc_tab ) : ?>
<style>

.service-intro .calc-jump{position:absolute;z-index:3;inset-inline-end:var(--pad);top:52%;display:inline-flex;align-items:center;gap:10px;min-height:54px;padding:14px 20px;background:#FFE600;color:var(--navy,#451638);border:2px solid var(--paper,#FFF8EF);border-radius:40px;box-shadow:0 6px 24px #4516383d;font:600 17px/1.15 'Inter Tight','Inter Tight Fallback',Arial,sans-serif;letter-spacing:0;white-space:nowrap}
.calc-jump::before{content:"";position:absolute;inset:-2px;border:3px solid #FFE600;border-radius:inherit;opacity:0;pointer-events:none}
.calc-jump:hover{background:#FFF08A}
.calc-jump:focus-visible{outline:3px solid var(--navy,#451638);outline-offset:4px}
@keyframes calc-pulse{0%{opacity:.9;transform:scale(1)}100%{opacity:0;transform:scale(1.14,1.6)}}
@media(prefers-reduced-motion:no-preference){.ready .calc-jump::before{animation:calc-pulse 1.65s ease-out .5s 2}}
@media(max-width:960px){.service-intro .calc-jump{font-size:15px;gap:7px;min-height:48px;padding:11px 14px}}
@media(max-width:720px){.service-intro .calc-jump{top:calc(53vw + 48px)}}
.calc-panel{scroll-margin-top:100px;min-width:0}
.calc-panel iframe{display:block;width:100%;height:1120px;border:0;border-radius:18px;background:var(--soft,#F6EDE6);box-shadow:0 8px 36px #45163812}
.calc-full{display:inline-block;margin-top:16px;font-size:16px;color:var(--navy,#451638);text-decoration:underline;text-underline-offset:4px}
.calc-layout{display:grid;gap:32px;padding-block:clamp(36px,5vw,84px)}
.calc-layout .cs-row.service-guide{display:block;padding:28px 0;margin:0}
.calc-layout .cs-row.service-guide:first-child{padding-top:0}
.calc-layout .service-guide h2{margin-bottom:20px}
.calc-layout .cs-body{max-width:100%;overflow-wrap:anywhere}
.calc-layout .service-guide .cs-body,.calc-layout .service-guide .sv-list li{font-size:clamp(17px,1.4vw,23px);line-height:1.45}
@media(min-width:961px){
 .calc-layout{grid-template-columns:minmax(0,1fr) minmax(420px,46%);gap:clamp(32px,5vw,100px)}
 .calc-panel{grid-column:2;grid-row:1}
 .calc-details{grid-column:1;grid-row:1}
}
</style>
<div class="calc-layout pad">
<aside class="calc-panel" id="estimate" aria-label="<?php echo esc_html( $calc_label ); ?> Estimator">
<iframe title="<?php echo esc_html( $calc_label ); ?> Estimator" src="/estimator/?tab=<?php echo esc_attr( $calc_tab ); ?>&amp;embed=1"></iframe>
<a class="calc-full" href="/estimator/?tab=<?php echo esc_attr( $calc_tab ); ?>">Open <?php echo esc_html( $calc_label ); ?> Estimator separately ↗</a>
</aside>
<div class="calc-details">
<?php endif; ?>
<?php if ( ! empty( $topic['gallery'] ) ) : ?>
<?php
echo stateart_service_gallery( // phpcs:ignore WordPress.Security.EscapeOutput
	array(
		'slug'          => get_queried_object()->post_name,
		'name'          => $topic['breadcrumb_label'] ?? $topic['title'],
		'gallery'       => $topic['gallery'],
		'gallery_title' => $topic['gallery_title'],
	)
);
?>
<?php endif; ?>
<?php if ( ! empty( $topic['maker'] ) ) : ?>
<section class="cs-row pad service-guide" id="makers">
<h2><?php echo esc_html( $topic['maker'][0] ); ?></h2>
<div class="cs-body"><ul class="sv-list">
<?php foreach ( $topic['maker'][1] as $detail ) : ?>
<li><strong><?php echo esc_html( $detail[0] ); ?></strong><br><?php echo esc_html( $detail[1] ); ?></li>
<?php endforeach; ?>
</ul></div>
</section>
<?php endif; ?>
<?php if ( ! empty( $topic['project'] ) ) : ?>
<section class="cs-row pad service-guide">
<h2>Project reference</h2>
<div class="cs-body"><a class="u" href="<?php echo esc_url( home_url( '/case-studies/' . $topic['project'][0] . '/' ) ); ?>"><?php echo esc_html( $topic['project'][1] ); ?> ↗</a>
<p><?php echo esc_html( $topic['project'][2] ); ?></p></div>
</section>
<?php endif; ?>
<?php if ( ! $calc_tab && ! empty( $topic['labels'] ) ) : ?>
<section class="cs-row pad service-guide" id="estimate"><h2>Project details</h2>
<div class="cs-body">
<p><?php echo esc_html( $topic['example'] ); ?></p>
<a class="u" href="<?php echo esc_url( add_query_arg( 'tab', get_queried_object()->post_name, home_url( '/estimator/' ) ) ); ?>">Open Smart Estimator ↗</a>
</div></section>
<?php endif; ?>
<?php stateart_agency_guides( get_queried_object()->post_name ); ?>
<?php stateart_service_type_sections( get_queried_object()->post_name ); ?>
<?php if ( ! empty( $topic['buying'] ) ) : ?>
<section class="cs-row pad service-guide" id="pricing">
<h2><?php echo esc_html( $topic['buying'][0] ); ?></h2>
<div class="cs-body"><ul class="sv-list">
<?php foreach ( $topic['buying'][1] as $detail ) : ?>
<li><strong><?php echo esc_html( $detail[0] ); ?></strong><br><?php echo esc_html( $detail[1] ); ?>
<?php if ( ! empty( $detail[2] ) ) : ?>
    <?php $service_page = stateart_page( 'services/' . $detail[2] ); ?>
    <?php if ( $service_page && ! $service_page->post_password ) : ?>
    <br><a class="u" href="<?php echo esc_url( get_permalink( $service_page ) ); ?>"><?php echo esc_html( stateart_topics()[ $detail[2] ]['title'] ); ?> ↗</a>
    <?php endif; ?>
<?php endif; ?>
</li>
<?php endforeach; ?>
</ul></div>
</section>
<?php endif; ?>
<section class="cs-row pad service-guide"><h2><?php echo esc_html( $topic['steps_title'] ?? 'Before you order' ); ?></h2><div class="cs-body"><ul class="sv-list">
<?php foreach ( $topic['steps'] as $step ) : ?>
<li><strong><?php echo esc_html( $step[0] ); ?></strong><br><?php echo esc_html( $step[1] ); ?></li>
<?php endforeach; ?>
<li><a class="u" href="<?php echo esc_url( home_url( '/services/' . $parent . '/' ) ); ?>">Explore <?php echo esc_html( str_replace( '-', ' ', $parent ) ); ?> services ↗</a></li>
<?php if ( ! empty( $topic['related'] ) ) : ?>
<li><a class="u" href="<?php echo esc_url( home_url( '/services/' . $topic['related'][0] . '/' ) ); ?>"><?php echo esc_html( $topic['related'][1] ); ?> ↗</a></li>
<?php endif; ?>
<?php stateart_campaign_links( get_queried_object()->post_name ); ?>
<?php stateart_topic_guides( get_queried_object()->post_name ); ?>
<?php if ( 'signage' === $parent ) : ?>
<li><a class="u" href="<?php echo esc_url( home_url( '/3d-sign-board-price-lahore/' ) ); ?>">3D sign board pricing guide ↗</a></li>
<?php endif; ?>
</ul></div></section>
<?php if ( $calc_tab ) : ?></div></div><?php endif; ?>
<?php if ( ! empty( $topic['faq'] ) ) : ?>
<section class="cs-row pad faq" id="faq">
<h2 class="faq-h rv"><?php echo esc_html( $topic['faq_title'] ); ?></h2>
<div class="cs-body"><?php echo stateart_faq_html( $topic['faq'] ); ?></div>
</section>
<?php endif; ?>
<section class="cta pad" id="contact"><h2 class="fill">Request a quote</h2>
<p><?php echo esc_html( $topic['brief'] ?? 'Share your measurements, quantity, location and deadline.' ); ?></p>
<a class="cta-btn" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact Stateart ↗</a>
<a class="u" href="tel:+923286132802">0328 6132802</a></section>
</main>
<?php get_footer(); ?>
