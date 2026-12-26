<?php
/**
 * Front page: every section reads its text and images from
 * Appearance > Customize > Stateart homepage, and from the
 * Projects, Clients and Packages menus.
 *
 * @package Stateart
 */
// The opening animation and video controls must run before the first interaction.
add_filter(
    'script_loader_tag',
    static function ( $tag, $handle ) {
        if ( 'stateart' === $handle || 0 === strpos( $handle, 'stateart-' ) ) {
            return str_replace( '<script ', '<script data-no-defer="1" data-no-optimize="1" ', $tag );
        }
        return $tag;
    },
    20, 2
);
get_header();
?>
<main id="main">
<!-- 2. Full-screen hero -->
<section class="hero" id="home">
  <div class="hero-media" id="hero-media" aria-hidden="true">
<?php $hero_video = stateart_mod( 'hero_video' ); if ( $hero_video ) : ?>
    <video class="hero-video" src="<?php echo esc_url( $hero_video ); ?>" poster="<?php echo esc_url( stateart_mod( 'hero_img_1' ) ); ?>" muted loop playsinline preload="metadata"></video>
<?php elseif ( is_file( get_template_directory() . '/assets/video/Stateart-Hero21-r5-desktop.mp4' ) ) : ?>
    <video class="hero-video" data-stateart-reel="21-r5" style="object-fit:contain;transform:none" poster="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/video/Stateart-Hero21-r5-desktop.webp" data-mobile-poster="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/video/Stateart-Hero21-r5-mobile.webp" muted loop playsinline preload="none">
      <source media="(orientation: portrait)" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/video/Stateart-Hero21-r5-mobile-540.mp4" type="video/mp4">
      <source src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/video/Stateart-Hero21-r5-desktop.mp4" type="video/mp4">
    </video>
    <script data-no-defer="1" data-no-optimize="1">(v=>{v.dataset.poster=v.poster;if(matchMedia('(orientation: portrait)').matches)v.poster=v.dataset.mobilePoster})(document.currentScript.previousElementSibling)</script>
    <script data-no-defer="1" data-no-optimize="1" defer src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/js/hero-reel-r5.js"></script>
<?php else : for ( $i = 1; $i <= 8; $i++ ) : $src = stateart_mod( "hero_img_$i" ); if ( $src ) : ?>
    <img src="<?php echo esc_url( $src ); ?>" alt="">
<?php endif; endfor; endif; ?>
  </div>
  <div class="hero-shade"></div>
  <a class="hero-word" href="#home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"><svg class="logo-svg" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="96.6 0 806.9 154.0"><g class="lg-bar"><rect x="332.23" y="0" width="112.35" height="9" fill="#00aeef"/><rect x="444.08" y="0" width="112.35" height="9" fill="#ec008c"/><rect x="555.92" y="0" width="111.85" height="9" fill="#ffe600"/></g><path fill="currentColor" d="M113.9 117.7 107.15 121.9Q109.70000000000002 129.25 114.35000000000002 135.55Q119.00000000000001 141.85 125.9 145.6Q132.8 149.35 141.95000000000002 149.35Q148.4 149.35 153.95 147.325Q159.5 145.3 163.625 141.47500000000002Q167.75 137.65 170.075 132.4Q172.4 127.15 172.4 120.7Q172.4 113.80000000000001 170.0 108.775Q167.60000000000002 103.75 163.77500000000003 100.15Q159.95000000000002 96.55000000000001 155.3 94.15Q150.65 91.75 146.3 90.1Q137.9 87.1 132.20000000000002 83.725Q126.50000000000001 80.35000000000001 123.65 76.15Q120.80000000000001 71.95 120.80000000000001 66.10000000000001Q120.80000000000001 59.05 125.75000000000001 54.325Q130.70000000000002 49.60000000000001 139.85000000000002 49.60000000000001Q146.75 49.60000000000001 151.4 52.22500000000001Q156.05 54.85000000000001 159.125 58.75000000000001Q162.20000000000002 62.650000000000006 163.85000000000002 66.7L171.05 62.650000000000006Q168.95 57.55 164.9 52.75Q160.85000000000002 47.95 154.77500000000003 44.800000000000004Q148.70000000000002 41.650000000000006 140.3 41.650000000000006Q132.20000000000002 41.650000000000006 125.75000000000001 44.87500000000001Q119.30000000000001 48.10000000000001 115.70000000000002 53.87500000000001Q112.10000000000001 59.650000000000006 112.10000000000001 67.15Q112.10000000000001 73.9 114.72500000000001 78.7Q117.35000000000001 83.5 121.55000000000001 86.875Q125.75000000000001 90.25 130.625 92.575Q135.5 94.9 140.0 96.55000000000001Q146.0 98.80000000000001 151.47500000000002 101.72500000000001Q156.95000000000002 104.65 160.40000000000003 109.30000000000001Q163.85000000000002 113.95 163.85000000000002 121.6Q163.85000000000002 130.3 158.07500000000002 135.925Q152.3 141.55 142.10000000000002 141.55Q134.60000000000002 141.55 129.20000000000002 138.325Q123.80000000000001 135.1 120.12500000000001 129.7Q116.45000000000002 124.3 113.9 117.7ZM205.25 50.8H232.85V148.0H241.1V50.8H268.7V43.0H205.25ZM416.3 50.8H443.9V148.0H452.15V50.8H479.75V43.0H416.3ZM522.8 148.0H574.8499999999999V140.2H522.8ZM522.8 50.8H574.8499999999999V43.0H522.8ZM522.8 94.30000000000001H571.8499999999999V86.5H522.8ZM518.4499999999999 43.0V148.0H526.6999999999999V43.0ZM759.8 97.9 794.5999999999999 148.0H804.8L768.9499999999999 97.9ZM741.9499999999999 43.0V148.0H750.1999999999999V43.0ZM746.3 50.35000000000001H765.9499999999999Q773.8999999999999 50.35000000000001 780.05 53.050000000000004Q786.1999999999999 55.75 789.7249999999999 60.85Q793.2499999999999 65.95 793.2499999999999 73.45Q793.2499999999999 80.95 789.8 86.125Q786.3499999999999 91.30000000000001 780.1249999999999 93.92500000000001Q773.8999999999999 96.55000000000001 765.9499999999999 96.55000000000001H746.3V103.9H765.9499999999999Q776.1499999999999 103.9 784.175 100.375Q792.1999999999999 96.85 796.8499999999999 89.94999999999999Q801.4999999999999 83.05 801.4999999999999 73.45Q801.4999999999999 63.7 796.8499999999999 56.95Q792.1999999999999 50.2 784.175 46.6Q776.1499999999999 43.0 765.9499999999999 43.0H746.3ZM833.9 50.8H861.5V148.0H869.75V50.8H897.3499999999999V43.0H833.9Z M296.15,148.00 L305.64,148.00 L342.50,56.28 L379.36,148.00 L388.85,148.00 L347.62,38.95 L337.38,38.95 Z M611.30,148.00 L620.79,148.00 L657.65,56.28 L694.51,148.00 L704.00,148.00 L662.76,38.95 L652.53,38.95 Z"/></svg><?php if ( stateart_mod( 'hero_tagline' ) ) : ?><span class="hero-tag"><?php echo esc_html( stateart_mod( 'hero_tagline' ) ); ?></span><?php endif; ?></a>
  <div class="hero-foot">
    <h1 class="lines"><?php echo stateart_br( stateart_mod( 'hero_title' ) ); ?></h1>
    <a class="u" href="#intro"><?php echo esc_html( stateart_mod( 'hero_link' ) ); ?></a>
  </div>
  <button class="hero-pause" id="hero-pause" aria-pressed="false" aria-label="<?php esc_attr_e( 'Pause slideshow', 'stateart' ); ?>">Ⅱ</button>
</section>

<div class="over">
<?php $sa_tk = count( stateart_ticker_items() ); ?>
<div class="ticker"><div class="ticker-track" style="animation-duration:<?php echo (int) max( 30, $sa_tk * 7 ); ?>s">
<?php for ( $r = 0; $r < 4; $r++ ) : ?><div class="tk-pass"<?php echo $r ? ' aria-hidden="true"' : ''; ?>><?php stateart_ticker_render( $r ); ?></div><?php endfor; ?>
</div></div>

<!-- 4. Introduction / About us -->
<div class="reveal-wrap">
<section class="intro pad" id="intro">
  <span id="about" class="anchor" aria-hidden="true"></span><?php if ( stateart_mod( 'intro_kicker' ) ) : ?><p class="intro-kicker"><?php echo esc_html( stateart_mod( 'intro_kicker' ) ); ?></p><?php endif; ?>
  <h2 class="fill"><?php echo stateart_br( stateart_mod( 'intro_title' ) ); ?></h2>
  <div class="intro-foot">
    <p class="lines"><?php echo stateart_br( stateart_mod( 'intro_text' ) ); ?></p>
    <?php $campaign_page = stateart_page( 'services/media-planning' ); ?>
    <?php if ( $campaign_page && ! $campaign_page->post_password ) : ?>
    <a class="u" href="<?php echo esc_url( get_permalink( $campaign_page ) ); ?>">Plan a campaign ↗</a>
    <?php endif; ?>
  </div>
  <img class="intro-storefront" width="1280" height="853" src="<?php echo esc_url( get_template_directory_uri() . '/assets/css/stateart-storefront.jpeg' ); ?>" alt="Stateart shopfront with colourful window graphics and a pavement sign">
</section>

<!-- 5. Services with hover image stacks -->
<section class="services stage pad" id="services" data-nav="dark" aria-label="<?php esc_attr_e( 'Services', 'stateart' ); ?>">
  <img class="svc-back" src="<?php echo esc_url( stateart_mod( 'svc_1_img_1' ) ); ?>" alt="" loading="lazy">
  <p class="svc-side"><?php esc_html_e( 'Everything your brand needs', 'stateart' ); ?></p>
  <div class="svc-cloud">
  <span class="svc-bracket open" aria-hidden="true">(</span>
  <ul class="svc">
<?php for ( $i = 1; $i <= 6; $i++ ) : $t = stateart_mod( "svc_{$i}_title" ); if ( ! $t ) { continue; }
	$imgs = array();
	for ( $j = 1; $j <= 6; $j++ ) {
		$imgs[] = stateart_mod( "svc_{$i}_img_$j" );
	}
	$imgs = array_filter( $imgs );
	$c    = stateart_mod( "svc_{$i}_count" );
	$brf  = implode( '|', array_filter( array_map( 'trim', explode( ',', (string) stateart_mod( "svc_{$i}_brief" ) ) ), 'strlen' ) );
	$surl = '';
	foreach ( stateart_services() as $sv ) {
		if ( 0 === strcasecmp( trim( $sv['name'] ), trim( $t ) ) ) {
			$surl = $sv['url'];
			break;
		}
	} ?>
    <li><?php if ( $surl ) : ?><a href="<?php echo esc_url( $surl ); ?>" data-cursor="<?php esc_attr_e( 'View', 'stateart' ); ?>" <?php else : ?><a href="#contact" data-brief data-service="<?php echo esc_attr( $brf ); ?>" data-cursor="<?php esc_attr_e( 'Brief us', 'stateart' ); ?>" <?php endif; ?>data-imgs="<?php echo esc_attr( implode( ',', array_map( 'esc_url', $imgs ) ) ); ?>"><?php echo esc_html( $t ); ?><?php if ( $c ) : ?><sup>(<?php echo esc_html( $c ); ?>)</sup><?php endif; ?></a></li>
<?php endfor; ?>
<?php foreach ( array( 'custom-calligraphy', 'medals', 'albums', 'trophies', 'sculptures-monuments', 'lights', 'interiors-fit-outs', 'flags' ) as $service_slug ) :
    $service = stateart_services()[ $service_slug ];
    $images  = array();
    foreach ( $service['gallery'] as $shot ) {
        if ( ! empty( $shot['artwork'] ) ) {
            $images[] = stateart_asset( 'img/studies/' . $shot['artwork'] . '.webp' );
        }
    }
?>
    <li><a href="<?php echo esc_url( $service['url'] ); ?>" data-cursor="<?php esc_attr_e( 'View', 'stateart' ); ?>" data-imgs="<?php echo esc_attr( implode( ',', $images ) ); ?>"><?php echo esc_html( $service['name'] ); ?></a></li>
<?php endforeach; ?>
  </ul>
  <span class="svc-bracket close" aria-hidden="true">)</span>
  </div>
  <p class="svc-side end"><?php esc_html_e( 'from one team in Lahore', 'stateart' ); ?></p>
  <div class="svc-stack" aria-hidden="true"></div>
  <div class="work-more"><a class="view-all" href="<?php echo esc_url( stateart_services_url() ); ?>">View all services <span aria-hidden="true">→</span></a></div>
</section>

</div>

<!-- One full screen for each main service, then the case studies. -->
<section class="svc-full" data-nav="dark" aria-label="<?php esc_attr_e( 'Our main services', 'stateart' ); ?>">
<?php
$short = array(
	'signage'              => 'Shop signboards, 3D letters, LED signs and wayfinding, made and installed.',
	'outdoor-advertising'  => 'Billboards, streamers and mall branding, planned, printed and put up.',
	'events-stages'        => 'Stages, backdrops, screens and lighting for launches and ceremonies.',
	'architectural-models' => 'Scale models for housing schemes, towers, malls and sales offices.',
	'festive-decor'        => 'Seasonal decor for malls, hotels and housing societies.',
	'project-execution'    => 'Site survey, design, production and installation with one team.',
);
/* our own project footage and photos; "tall" marks upright video */
$media  = array(
	'signage'              => array( 'video/services/signage.mp4', true ),
	'outdoor-advertising'  => array( 'img/services/outdoor.webp', false ),
	'events-stages'        => array( 'video/services/events.mp4', false ),
	'architectural-models' => array( 'video/services/models.mp4', false ),
	'festive-decor'        => array( 'img/services/festive.webp', false ),
	'project-execution'    => array( 'video/services/execution.mp4', true ),
);
$slides = array();
for ( $i = 1; $i <= 6; $i++ ) {
	$title = trim( (string) stateart_mod( "svc_{$i}_title" ) );
	$photo = stateart_mod( "svc_{$i}_img_1" );
	if ( ! $title || ! $photo ) {
		continue;
	}
	foreach ( stateart_services() as $sv ) {
		if ( 0 === strcasecmp( trim( $sv['name'] ), $title ) ) {
			$slides[] = array( $title, $photo, $sv['url'], isset( $short[ $sv['slug'] ] ) ? $short[ $sv['slug'] ] : $sv['desc'], isset( $media[ $sv['slug'] ] ) ? $media[ $sv['slug'] ] : null );
			break;
		}
	}
}
foreach ( $slides as $n => $slide ) :
	$src   = $slide[4] ? stateart_asset( $slide[4][0] ) : $slide[1];
	$video = '.mp4' === substr( $src, -4 ); ?>
  <article class="svc-slide<?php echo $slide[4] && $slide[4][1] ? ' tall' : ''; ?>">
<?php if ( $video ) : ?>
    <video src="<?php echo esc_url( $src ); ?>#t=0.1" data-poster="<?php echo esc_url( substr( $src, 0, -4 ) . '.webp' ); ?>" data-lite="<?php echo esc_url( substr( $src, 0, -4 ) . '-lite.mp4' ); ?>#t=0.1" muted loop playsinline preload="none" aria-hidden="true"></video>
<?php else : ?>
    <img src="<?php echo esc_url( $src ); ?>" alt="" loading="lazy" data-no-lazy="1">
<?php endif; ?>
    <div class="svc-slide-copy pad">
      <p class="svc-slide-count"><?php echo esc_html( sprintf( '%02d / %02d', $n + 1, count( $slides ) ) ); ?></p>
      <h2><?php echo esc_html( $slide[0] ); ?></h2>
      <p class="svc-slide-text"><?php echo esc_html( $slide[3] ); ?></p>
      <a href="<?php echo esc_url( $slide[2] ); ?>"><?php esc_html_e( 'View service', 'stateart' ); ?> <span aria-hidden="true">→</span></a>
    </div>
  </article>
<?php endforeach; ?>
</section>

<!-- 6–7. Portfolio cards -->
<section class="work" id="work" aria-label="<?php esc_attr_e( 'Case studies', 'stateart' ); ?>">
  <div class="grid">
<?php foreach ( stateart_case_grid( true ) as $c ) { stateart_case_card( $c ); } ?>
  </div>
  <div class="work-more"><a class="view-all" href="<?php echo esc_url( stateart_cases_url() ); ?>">Explore Our Work <span aria-hidden="true">→</span></a></div>
</section>

<!-- 9. How we work (dark) -->
<!-- Estimator with a guided tour -->
<section class="flow pad" aria-labelledby="flow-title">
  <div class="flow-head">
    <p><?php esc_html_e( 'Stateart Smart Estimator', 'stateart' ); ?></p>
    <h2 id="flow-title"><?php esc_html_e( 'Price it in a few steps.', 'stateart' ); ?></h2>
  </div>
  <div class="tour">
    <div class="tour-bar">
      <h3><?php esc_html_e( 'Take a quick tour', 'stateart' ); ?></h3>
      <a href="<?php echo esc_url( home_url( '/estimator/' ) ); ?>"><?php esc_html_e( 'Open the estimator', 'stateart' ); ?></a>
    </div>
    <div class="tour-stage">
      <div class="tour-pan"><img src="<?php echo esc_url( stateart_asset( 'img/home/estimator.webp' ) ); ?>" alt="<?php esc_attr_e( 'Stateart Smart Estimator service picker', 'stateart' ); ?>" width="1280" height="1420" loading="lazy"><i class="tour-spot" aria-hidden="true"></i></div>
      <div class="tour-tip" aria-live="polite">
        <b></b>
        <p></p>
      <div class="tour-nav">
        <span class="tour-count" dir="ltr"></span>
        <button type="button" class="tour-back"><?php esc_html_e( 'Back', 'stateart' ); ?></button>
        <button type="button" class="tour-next" data-again="<?php esc_attr_e( 'Start again', 'stateart' ); ?>"><?php esc_html_e( 'Next', 'stateart' ); ?></button>
      </div>
      </div>
    </div>
    <ol class="tour-steps">
      <li data-rect="30,10,1220,230"><button type="button"><b><?php esc_html_e( 'Choose a service', 'stateart' ); ?></b><span><?php esc_html_e( 'Pick from 38 services. The form changes to match your choice.', 'stateart' ); ?></span></button></li>
      <li data-rect="30,330,780,510"><button type="button"><b><?php esc_html_e( 'Set the details', 'stateart' ); ?></b><span><?php esc_html_e( 'Choose the product, size, paper, colours and finishing for your job.', 'stateart' ); ?></span></button></li>
      <li data-rect="30,845,780,190"><button type="button"><b><?php esc_html_e( 'Enter the quantity', 'stateart' ); ?></b><span><?php esc_html_e( 'Add how many designs and copies you need, and any extras such as design service.', 'stateart' ); ?></span></button></li>
      <li data-rect="830,280,420,555"><button type="button"><b><?php esc_html_e( 'See a sample estimate', 'stateart' ); ?></b><span><?php esc_html_e( 'Compare prices for different quantities. These use example rates and Stateart confirms the final price.', 'stateart' ); ?></span></button></li>
      <li data-rect="30,1235,690,140"><button type="button"><b><?php esc_html_e( 'Send your request', 'stateart' ); ?></b><span><?php esc_html_e( 'Add your email and send it. We review your specifications and reply with a quotation.', 'stateart' ); ?></span></button></li>
    </ol>
  </div>
</section>

<section class="dark pad" id="proof" data-nav="dark">
  <h2 class="fill on-dark"><?php echo stateart_br( stateart_mod( 'proof_title' ) ); ?></h2>
  <div class="proof-rows">
<?php for ( $i = 1; $i <= 3; $i++ ) : $items = stateart_pairs( stateart_mod( "proof_{$i}_items" ) ); if ( ! $items ) { continue; } $img = stateart_mod( "proof_{$i}_img" ); ?>
    <?php if ( in_array( (int) $i, array( 1, 2, 3 ), true ) ) { stateart_proof_feature( $i, $items, $img ); continue; } ?>
    <article class="row">
      <div class="row-img"><?php if ( $img ) : ?><img src="<?php echo esc_url( $img ); ?>" alt="" loading="lazy"><?php endif; ?></div>
      <h3><?php echo esc_html( stateart_mod( "proof_{$i}_title" ) ); ?></h3>
      <ul>
<?php foreach ( $items as $it ) : ?>
        <li><?php echo esc_html( $it[0] ); ?><b<?php echo stateart_count_attr( $it[1] ); ?>><?php echo esc_html( $it[1] ); ?></b></li>
<?php endforeach; ?>
      </ul>
    </article>
<?php endfor; ?>
  </div>
  <p class="dark-kicker"><?php echo esc_html( stateart_mod( 'industries_title' ) ); ?></p>
  <ul class="tiles" id="industries"></ul>
</section>

<!-- 10–11. Logos, slider and score -->
<section class="clients" aria-label="<?php esc_attr_e( 'Clients', 'stateart' ); ?>">
  <p class="clients-kicker"><?php echo esc_html( stateart_mod( 'clients_title' ) ); ?></p>
  <div class="logo-rows" id="logo-rows"></div>
  <div class="quotes pad">
    <div class="score"><b<?php echo stateart_count_attr( stateart_mod( 'score' ) ); ?>><?php echo esc_html( stateart_mod( 'score' ) ); ?></b><span><?php echo esc_html( stateart_mod( 'score_label' ) ); ?></span></div>
    <div class="slider" id="slider">
      <div class="slides">
<?php for ( $i = 1; $i <= 6; $i++ ) : $q = stateart_mod( "st_{$i}_quote" ); if ( ! $q ) { continue; } ?>
        <figure class="slide"><blockquote>“<?php echo esc_html( trim( $q, "“”\" " ) ); ?>”</blockquote><figcaption><b><?php echo esc_html( stateart_mod( "st_{$i}_title" ) ); ?></b><span><?php echo esc_html( stateart_mod( "st_{$i}_sub" ) ); ?></span></figcaption></figure>
<?php endfor; ?>
      </div>
      <div class="slider-ui"><div class="dots" id="dots"></div><div class="slider-btns"><button class="circle-btn" id="prev" aria-label="<?php esc_attr_e( 'Previous', 'stateart' ); ?>">←</button><button class="circle-btn" id="next" aria-label="<?php esc_attr_e( 'Next', 'stateart' ); ?>">→</button></div></div>
    </div>
  </div>
</section>

<!-- 12. Tabbed solutions -->
<section class="plans pad" id="solutions">
  <h2 class="fill"><?php echo stateart_br( stateart_mod( 'solutions_title' ) ); ?></h2>
  <div class="plans-body">
    <div class="tabs" role="tablist" aria-label="<?php esc_attr_e( 'Solution groups', 'stateart' ); ?>">
<?php $stateart_packs = stateart_packages(); $first = true;
foreach ( array_keys( stateart_defaults()['solutions']['tabs'] ) as $g ) : if ( empty( $stateart_packs[ $g ] ) ) { continue; } ?>
      <button role="tab" aria-selected="<?php echo $first ? 'true' : 'false'; ?>" data-tab="<?php echo esc_attr( $g ); ?>"><?php echo esc_html( stateart_mod( "tab_$g" ) ); ?></button>
<?php $first = false; endforeach; ?>
    </div>
    <div class="packs" id="packs"></div>
  </div>
</section>

<?php stateart_events_section(); ?>

<!-- FAQ and service pages (SEO and AI answers) -->
<?php $stateart_faq = stateart_home_faq(); if ( $stateart_faq ) : ?>
<section class="cs-row pad faq home-faq" id="faq">
  <div><h2 class="faq-h rv"><?php esc_html_e( 'Questions people ask', 'stateart' ); ?></h2></div>
  <div class="cs-body"><?php echo stateart_faq_html( $stateart_faq ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
    <?php if ( stateart_faq_url() ) : ?><a class="view-all faq-more" href="<?php echo esc_url( stateart_faq_url() ); ?>">View all FAQs <span aria-hidden="true">→</span></a><?php endif; ?>
  </div>
</section>
<?php endif; ?>

<!-- 13. Contact call to action -->
<section class="cta pad" id="contact">
  <h2 class="fill"><?php echo stateart_br( stateart_mod( 'cta_title' ) ); ?></h2>
  <?php $home_cta = stateart_mod( 'cta_button' ); if ( 'Get a quote' === $home_cta ) { $home_cta = 'Start a Campaign'; } ?>
  <button class="cta-btn" data-brief data-cursor="<?php echo esc_attr( $home_cta ); ?>"><span class="cta-dot" aria-hidden="true">✎</span><?php echo esc_html( $home_cta ); ?></button>
  <?php if ( stateart_booking_url() ) : ?><p class="cta-call"><?php esc_html_e( 'Prefer to talk first?', 'stateart' ); ?> <?php stateart_booking_link( 'u' ); ?> ↓</p><?php endif; ?>
</section>

<?php $stateart_book = stateart_booking_url(); if ( $stateart_book ) : $stateart_cal = preg_match( '#^https://(app\.)?cal\.com/(.+)$#i', $stateart_book, $stateart_m ) ? trim( strtok( $stateart_m[2], '?' ), '/' ) : ''; ?>
<!-- 14. Book a call (inline calendar) -->
<section class="book pad" id="book" data-nav="dark">
  <p class="book-kicker"><?php echo esc_html( stateart_mod( 'booking_label' ) ); ?></p>
  <h2 class="fill on-dark"><?php echo stateart_br( stateart_mod( 'booking_title' ) ); ?></h2>
  <p class="book-text"><?php echo esc_html( stateart_mod( 'booking_text' ) ); ?></p>
  <?php if ( $stateart_cal ) : ?>
  <div class="book-cal" id="book-cal" data-cal="<?php echo esc_attr( $stateart_cal ); ?>"></div>
  <?php else : ?>
  <iframe class="book-cal book-frame" src="<?php echo esc_url( $stateart_book ); ?>" title="<?php echo esc_attr( stateart_mod( 'booking_label' ) ); ?>" loading="lazy"></iframe>
  <?php endif; ?>
  <p class="book-alt"><a class="u" href="<?php echo esc_url( $stateart_book ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Calendar not loading? Open it in a new tab', 'stateart' ); ?></a></p>
</section>
<?php if ( $stateart_cal ) : ?>
<script>
(function(){var el=document.getElementById('book-cal');if(!el)return;var go=function(){
(function(C,A,L){var p=function(a,ar){a.q.push(ar)};var d=C.document;C.Cal=C.Cal||function(){var cal=C.Cal;var ar=arguments;if(!cal.loaded){cal.ns={};cal.q=cal.q||[];d.head.appendChild(d.createElement("script")).src=A;cal.loaded=true}if(ar[0]===L){var api=function(){p(api,arguments)};var ns=ar[1];api.q=api.q||[];if(typeof ns==="string"){cal.ns[ns]=cal.ns[ns]||api;p(cal.ns[ns],ar);p(cal,["initNamespace",ns])}else p(cal,ar);return}p(cal,ar)}})(window,"https://app.cal.com/embed/embed.js","init");
Cal("init",{origin:"https://cal.com"});
Cal("inline",{elementOrSelector:"#book-cal",calLink:el.getAttribute('data-cal'),layout:"month_view"});
Cal("ui",{theme:"dark",cssVarsPerTheme:{dark:{"cal-brand":"#FFE600"}},hideEventTypeDetails:false,layout:"month_view"});
};
if('IntersectionObserver' in window){var io=new IntersectionObserver(function(e){if(e[0].isIntersecting){io.disconnect();go()}},{rootMargin:'600px'});io.observe(el)}else go();})();
</script>
<?php endif; endif; ?>
</div>
</main>
<?php
get_footer();
