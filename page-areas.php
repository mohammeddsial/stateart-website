<?php
/**
 * Template Name: Areas
 *
 * /areas/ lists the areas; /areas/<slug>/ shows one, from assets/data/areas.json.
 *
 * @package Stateart
 */

get_header();
$sa_area = stateart_current_area();
?>
<main id="main" class="journal">
<?php if ( ! $sa_area ) : ?>
	<?php stateart_page_hero( 'Areas', 'we serve in Lahore', 'Pick your area to see local work, what to check before you order a sign, and answers to common questions.' ); ?>
<section class="ar-index pad">
	<?php foreach ( stateart_areas() as $sa_slug => $sa_a ) : $sa_url = stateart_page_url( 'areas/' . $sa_slug, '' ); if ( ! $sa_url ) { continue; } ?>
  <article><h2><a href="<?php echo esc_url( $sa_url ); ?>"><?php echo esc_html( $sa_a['name'] ); ?></a></h2><p><?php echo esc_html( $sa_a['statement'] ); ?></p></article>
	<?php endforeach; ?>
</section>
<?php else : ?>
	<?php stateart_page_hero( $sa_area['name'], 'sign boards and printing', $sa_area['lead'] ); ?>
<section class="ar-say pad"><p><?php echo esc_html( $sa_area['statement'] ); ?></p></section>
<section class="cs-row pad"><h2 class="jr-h"><?php echo esc_html( $sa_area['work_title'] ); ?></h2>
  <div class="cs-body">
	<?php if ( ! empty( $sa_area['work_note'] ) ) : ?><p class="ar-note"><?php echo esc_html( $sa_area['work_note'] ); ?></p><?php endif; ?>
    <ul class="ar-work">
	<?php foreach ( $sa_area['work'] as $sa_w ) : ?>
      <li><a href="<?php echo esc_url( stateart_case_url( $sa_w[0] ) ); ?>"><img src="<?php echo esc_url( stateart_asset( 'img/studies/' . $sa_w[1] ) ); ?>" width="1536" height="1024" loading="lazy" decoding="async" alt="<?php echo esc_attr( $sa_w[2] . ' (AI mockup)' ); ?>"><b><?php echo esc_html( $sa_w[2] ); ?></b><span><?php echo esc_html( $sa_w[3] ); ?></span></a></li>
	<?php endforeach; ?>
    </ul>
    <p class="ar-note">Images are AI mockups based on our projects.</p>
  </div>
</section>
<section class="cs-row pad"><h2 class="jr-h"><?php echo esc_html( $sa_area['needs_title'] ); ?></h2><div class="cs-body"><dl class="ar-needs">
	<?php foreach ( $sa_area['needs'] as $sa_n ) : ?>
  <div><dt><a class="u" href="<?php echo esc_url( stateart_service_url( $sa_n[2] ) ); ?>"><?php echo esc_html( $sa_n[0] ); ?></a></dt><dd><?php echo esc_html( $sa_n[1] ); ?></dd></div>
	<?php endforeach; ?>
</dl></div></section>
<section class="cs-row pad"><h2 class="jr-h"><?php echo esc_html( $sa_area['site_title'] ); ?></h2><div class="cs-body"><ol class="sv-steps"><?php foreach ( $sa_area['site'] as $sa_s ) : ?><li><?php echo esc_html( $sa_s ); ?></li><?php endforeach; ?></ol></div></section>
	<?php stateart_page_body(); ?>
<section class="cs-row pad faq"><h2 class="jr-h">Questions</h2><div class="cs-body"><?php echo stateart_faq_html( $sa_area['faq'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
  <details class="jr-urdu" lang="ur" dir="rtl"><summary>اردو میں پڑھیں</summary><h3><?php echo esc_html( $sa_area['ur'][0] ); ?></h3><p><?php echo esc_html( $sa_area['ur'][1] ); ?></p><p><?php echo esc_html( $sa_area['ur'][2] ); ?></p></details>
</div></section>
<section class="cs-row pad"><h2 class="jr-h">Other areas</h2><div class="cs-body"><ul class="svc-links"><?php foreach ( stateart_area_links( $sa_area['slug'] ) as $sa_l ) : ?><li><a class="u" href="<?php echo esc_url( $sa_l[1] ); ?>"><?php echo esc_html( $sa_l[0] ); ?></a></li><?php endforeach; ?></ul></div></section>
<?php endif; ?>
<?php stateart_cta_section(); ?>
</main>
<?php
get_footer();
