<?php
defined('ABSPATH') || exit;
$study = stateart_current_case()['study'];
?>
<style>
.sa-study{padding-block:4vw;color:#182236;background:#f6f6f4}
.sa-study article{display:grid;grid-template-columns:1.32fr 1fr;gap:4vw;align-items:center;padding:3rem 0;border-top:1px solid #ccd0d6}
.sa-study img{width:100%;height:auto;max-height:85vh;object-fit:contain}
.sa-study h2{font-size:clamp(25px,3vw,48px);line-height:1.12;margin:14px 0}
.sa-study p,.sa-study summary{font:normal 17px/1.55 Arial,sans-serif;margin:12px 0}
.sa-study small,.sa-study b{display:block;font:600 13px/1.6 Arial,sans-serif;letter-spacing:.04em;text-transform:uppercase}
.sa-study summary{cursor:pointer;text-decoration:underline}
.sa-study .sa-img-note{font-size:14px;line-height:1.5;color:#5a6272;border-left:2px solid #ccd0d6;padding-left:12px}
.sa-study [lang=ur] *{font:normal 20px/2 "Noto Naskh Arabic",Tahoma,serif;letter-spacing:0}
.sa-study [lang=ur] b{font-weight:bold}
.sa-study aside{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(280px,100%),1fr));gap:20px}
@media(max-width:760px){.sa-study article{grid-template-columns:1fr;padding:2rem 0}}
</style>
<section class="sa-study pad" aria-label="Project story">
<?php
$items = $study['items'];
if ( 'oz-developers' === stateart_current_case()['slug'] ) {
    $items = array_merge( array_slice( $items, 4 ), array_slice( $items, 0, 4 ) );
}
if ( 'huashu-chinatown' === stateart_current_case()['slug'] ) : ?>
<nav aria-label="Ceremonies" style="display:flex;flex-wrap:wrap;gap:1rem 2rem;margin-bottom:3rem">
    <a class="u" href="#groundbreaking">01 · Showroom groundbreaking ↓</a>
    <a class="u" href="#signing">02 · Agreement signing ↓</a>
</nav>
<?php endif;
$sections = [];
if ( 'punjab-government' === stateart_current_case()['slug'] ) :
    $sections = [
        'punjab-government-1.webp'=>['roadside','Roadside displays'],
        'punjab-government-3.webp'=>['ramadan','Ramadan gateways and decor'],
        'punjab-government-8.webp'=>['lighting','Decorative lighting'],
        'punjab-government-12.webp'=>['emblem','Emblem study'],
        'punjab-government-13.webp'=>['ramadan-installations','Ramadan light installations'],
    ]; ?>
<nav aria-label="Punjab Government projects" style="display:flex;flex-wrap:wrap;gap:1rem 2rem;margin-bottom:3rem">
    <?php foreach ($sections as [$id,$heading]) : ?>
        <a class="u" href="#<?php echo esc_attr($id); ?>"><?php echo esc_html($heading); ?> ↓</a>
    <?php endforeach; ?>
</nav>
<?php endif;
foreach ( $items as $item ):
    if (isset($sections[$item[0]])) {
        [$id,$heading] = $sections[$item[0]];
        printf('<h2 id="%s" style="scroll-margin-top:110px">%s</h2>',esc_attr($id),esc_html($heading));
    }
    if ( 'huashu-chinatown-1.webp' === $item[0] ) {
        echo '<h2 id="groundbreaking" style="scroll-margin-top:110px">01 · Showroom groundbreaking</h2>';
    } elseif ( 'huashu-chinatown-3.webp' === $item[0] ) {
        echo '<h2 id="signing" style="scroll-margin-top:110px">02 · Agreement signing</h2>';
    }
    if ( 'oz-developers-5.webp' === $item[0] ) {
        echo '<h2 id="shahid-afridi" style="scroll-margin-top:110px">Shahid Afridi campaign</h2>';
    } elseif ( 'oz-developers-1.webp' === $item[0] ) {
        echo '<h2 id="lahore-sky" style="scroll-margin-top:110px">Lahore Sky model and displays</h2>';
    }
$url=stateart_asset('img/studies/'.$item[0]);
?>
<article>
<a href="<?= esc_url($url) ?>"><img loading="lazy" src="<?= esc_url($url) ?>" alt="<?= esc_attr($study['name'].': '.$item[2].( false !== stripos( $item[1], 'mockup' ) ? ' (AI mockup)' : ( false !== stripos( $item[1], 'concept' ) ? ' (concept study)' : '' ) )) ?>"></a>
<div><small><?= esc_html($item[1]) ?></small><h2><?= esc_html($item[2]) ?></h2>
<?php $sa_lead = (string) ( stateart_current_case()['lead'] ?? '' ); ?>
<?php if ( trim( $item[3] ) !== trim( $sa_lead ) ) : ?><p><b><?= esc_html__( 'Design idea', 'stateart' ) ?></b><?= esc_html($item[3]) ?></p><?php endif; ?>
<p><b><?= esc_html__( 'Outcome', 'stateart' ) ?></b><?= esc_html($item[5]) ?></p>
<p class="sa-img-note"><?= esc_html__( 'About this image:', 'stateart' ) ?> <?= esc_html($item[4]) ?></p>
<details lang="ur" dir="rtl"><summary>اردو میں پڑھیں</summary><h3><?= esc_html($item[6]) ?></h3>
<?php foreach([0=>'ڈیزائن کا خیال',2=>'نتیجہ',1=>'تیاری کے مراحل'] as $j=>$title): ?>
<p<?= 1===$j ? ' class="sa-img-note"' : '' ?>><b><?= esc_html($title) ?></b><?= esc_html($item[7+$j]) ?></p>
<?php endforeach; ?></details></div></article>
<?php endforeach; ?>
</section>
