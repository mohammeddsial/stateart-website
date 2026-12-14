<?php
defined( 'ABSPATH' ) || exit;
get_header();
$groups = array();
$general = stateart_home_faq();
if ( $general ) {
	$groups['general'] = array( 'name' => 'General', 'faq' => $general );
}
foreach ( stateart_services() as $service ) {
	if ( ! empty( $service['faq'] ) ) {
		$groups[ $service['slug'] ] = $service;
	}
}
?>
<main id="main" class="faq-directory">
  <?php stateart_page_hero( 'Frequently asked', 'questions' ); ?>
  <div class="faq-layout pad">
    <nav aria-label="FAQ categories" class="faq-categories">
      <p>Browse by service</p>
      <?php foreach ( $groups as $slug => $group ) : ?>
        <a href="#faq-<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $group['name'] ); ?><span><?php echo count( $group['faq'] ); ?></span></a>
      <?php endforeach; ?>
    </nav>
    <div class="faq-groups">
      <?php foreach ( $groups as $slug => $group ) : ?>
        <section id="faq-<?php echo esc_attr( $slug ); ?>" class="faq">
          <h2 class="faq-h"><?php echo esc_html( $group['name'] ); ?></h2>
          <?php echo stateart_faq_html( $group['faq'] ); ?>
          <?php if ( ! empty( $group['url'] ) ) : ?>
            <a class="u faq-more" href="<?php echo esc_url( $group['url'] ); ?>">Explore <?php echo esc_html( $group['name'] ); ?> →</a>
          <?php endif; ?>
        </section>
      <?php endforeach; ?>
    </div>
  </div>
  <?php stateart_cta_section(); ?>
</main>
<?php get_footer(); ?>
