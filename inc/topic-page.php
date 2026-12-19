<?php
defined( 'ABSPATH' ) || exit;
$topic = stateart_topic();
get_header();
$parent = $topic['parent'];
$heading = explode( ' in Lahore', $topic['title'] )[0];
?>
<main id="main">
<div class="service-intro" style="--scene:url('<?php echo esc_url( stateart_asset( 'img/studies/' . $topic['cover'] . '.webp' ) ); ?>')">
<section class="cs-hero svc-hero pad">
<h1 class="cs-title"><span class="k"><?php echo esc_html( $heading ); ?></span> in Lahore</h1>
<ul class="cs-tags">
<?php if ( is_page( 'flex-printing' ) ) : ?>
<li><a href="<?php echo esc_url( home_url( '/calculator/?tab=flex' ) ); ?>">Flex calculator →</a></li>
<?php elseif ( is_page( 'smd-screens' ) ) : ?>
<li><a href="<?php echo esc_url( home_url( '/calculator/?tab=smd' ) ); ?>">SMD calculator →</a></li>
<?php endif; ?>
<li><a href="#estimate">Calculate quantities ↓</a></li><li><a href="#contact">Get a quote ↓</a></li></ul>
</section>
<section class="cs-statement pad"><h2 class="fill"><?php echo esc_html( $topic['heading'] ); ?></h2>
<p class="cs-lead"><?php echo esc_html( $topic['lead'] ); ?></p></section></div>
<?php if ( ! empty( $topic['project'] ) ) : ?>
<section class="cs-row pad service-guide">
<h2>Project reference</h2>
<div class="cs-body"><a class="u" href="<?php echo esc_url( home_url( '/case-studies/' . $topic['project'][0] . '/' ) ); ?>"><?php echo esc_html( $topic['project'][1] ); ?> ↗</a>
<p><?php echo esc_html( $topic['project'][2] ); ?></p></div>
</section>
<?php endif; ?>
<section class="cs-row pad service-guide" id="estimate"><h2>Quantity calculator</h2>
<div class="cs-body">
<form id="quantity" style="display:grid;gap:1rem;margin-bottom:2rem">
<?php foreach ( $topic['labels'] as $i => $label ) : ?>
<label style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.6rem"><?php echo esc_html( $label ); ?>
<input type="number" required min="<?php echo 2 === $i || 'branding' === $parent ? '1' : '0.01'; ?>" step="<?php echo 2 === $i || 'branding' === $parent ? '1' : '0.01'; ?>" value="<?php echo esc_attr( $topic['values'][$i] ); ?>" style="border:1px solid currentColor;background:transparent;color:inherit;font:inherit;padding:.5rem;width:7em;border-radius:.4rem"></label>
<?php endforeach; ?>
<output aria-live="polite" style="font-size:1.4em;font-weight:600"></output>
</form>
<p><?php echo esc_html( $topic['example'] ); ?></p>
</div></section>
<script>
(function(){
 const form=document.getElementById('quantity'), inputs=Array.from(form.querySelectorAll('input'));
 function update(){
   const total=inputs.reduce((n,x)=>n*x.valueAsNumber,1);
   form.querySelector('output').textContent=inputs.every(x=>x.validity.valid)&&Number.isFinite(total)?total.toLocaleString('en-PK',{maximumFractionDigits:4})+' '+<?php echo wp_json_encode( $topic['units'] ); ?>:'Enter a valid positive quantity in each field.';
 }
 form.addEventListener('input',update);
 form.addEventListener('submit',function(e){e.preventDefault();update()});
 update();
})();
</script>
<?php if ( ! empty( $topic['buying'] ) ) : ?>
<section class="cs-row pad service-guide" id="pricing">
<h2><?php echo esc_html( $topic['buying'][0] ); ?></h2>
<div class="cs-body"><ul class="sv-list">
<?php foreach ( $topic['buying'][1] as $detail ) : ?>
<li><strong><?php echo esc_html( $detail[0] ); ?></strong><br><?php echo esc_html( $detail[1] ); ?></li>
<?php endforeach; ?>
</ul></div>
</section>
<?php endif; ?>
<section class="cs-row pad service-guide"><h2>Before you order</h2><div class="cs-body"><ul class="sv-list">
<?php foreach ( $topic['steps'] as $step ) : ?>
<li><strong><?php echo esc_html( $step[0] ); ?></strong><br><?php echo esc_html( $step[1] ); ?></li>
<?php endforeach; ?>
<li><a class="u" href="<?php echo esc_url( home_url( '/services/' . $parent . '/' ) ); ?>">Explore <?php echo esc_html( str_replace( '-', ' ', $parent ) ); ?> services ↗</a></li>
<?php if ( ! empty( $topic['related'] ) ) : ?>
<li><a class="u" href="<?php echo esc_url( home_url( '/services/' . $topic['related'][0] . '/' ) ); ?>"><?php echo esc_html( $topic['related'][1] ); ?> ↗</a></li>
<?php endif; ?>
<?php if ( 'signage' === $parent ) : ?>
<li><a class="u" href="<?php echo esc_url( home_url( '/3d-sign-board-price-lahore/' ) ); ?>">3D sign board pricing guide ↗</a></li>
<?php endif; ?>
</ul></div></section>
<section class="cta pad" id="contact"><h2 class="fill">Request a quote</h2>
<p>Share your measurements, quantity, location and deadline.</p>
<a class="cta-btn" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact Stateart ↗</a>
<a class="u" href="tel:+923286132802">0328 6132802</a></section>
</main>
<?php get_footer(); ?>
