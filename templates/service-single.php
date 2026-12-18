<?php
/**
 * One service: /services/<slug>/
 *
 * @package Stateart
 */

$s = stateart_current_service();
if ( 'outdoor-advertising' === $s['slug'] ) {
    require __DIR__ . '/outdoor-advertising.php';
}
$covers = array(
    'albums' => 'albums-2',
    'architectural-models' => 'oz-developers-1',
    'branding' => 'halka-phulka-1',
    'corporate-gifts' => 'descon-1',
    'custom-calligraphy' => 'custom-calligraphy-2',
    'events-stages' => 'changan-the-next-leap-1',
    'exhibition-stands' => 'gsk-1',
    'festive-decor' => 'miraas-1',
    'flags' => 'flags-original-1',
    'interiors-fit-outs' => 'toppy-dining',
    'lights' => 'punjab-government-9',
    'medals' => 'medals-1',
    'outdoor-advertising' => 'oz-developers-4',
    'packaging' => 'johnny-and-jugnu-1',
    'printing' => 'metco-1',
    'project-execution' => 'kfc-4',
    'sculptures-monuments' => 'sculptures-1',
    'signage' => 'toppy-2',
    'trophies' => 'oz-champions-trophy-2025-1',
);
$image = isset( $covers[ $s['slug'] ] ) ? stateart_asset( 'img/studies/' . $covers[ $s['slug'] ] . '.webp' ) : get_the_post_thumbnail_url( null, 'full' );
if ( $image ) {
    wp_enqueue_style( 'stateart-service-background', stateart_asset( 'css/service-background.css' ), array(), '1.0.0' );
}
get_header();
?>
<main id="main">
<?php if ( $image ) : ?>
<div class="service-intro" style="--scene:url('<?php echo esc_url( $image ); ?>')">
<?php endif; ?>
<section class="cs-hero svc-hero pad">
  <h1 class="cs-title"><span class="k"><?php echo esc_html( $s['title_k'] ); ?></span> <?php echo esc_html( $s['title'] ); ?></h1>
  <ul class="cs-tags" aria-label="<?php esc_attr_e( 'Includes', 'stateart' ); ?>"><?php foreach ( $s['tags'] as $t ) : ?><li><?php echo esc_html( $t ); ?></li><?php endforeach; ?></ul>
</section>
<section class="cs-statement pad"><h2 class="fill"><?php echo esc_html( $s['statement'] ); ?></h2><p class="cs-lead rv"><?php echo esc_html( $s['lead'] ); ?></p></section>
<?php if ( $image ) : ?></div><?php endif; ?>
<?php echo stateart_service_guide_html( $s ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<?php echo stateart_service_gallery( $s ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<section class="cs-row pad"><h3 class="rv"><?php esc_html_e( 'What we do', 'stateart' ); ?></h3><div class="cs-body"><ul class="sv-list rv"><?php foreach ( $s['items'] as $it ) : ?><li><?php echo esc_html( $it ); ?></li><?php endforeach; ?></ul></div></section>
<section class="cs-row pad"<?php if ( ! empty( $s['process_title'] ) ) : ?> id="process"<?php endif; ?>><h3 class="rv"><?php echo esc_html( $s['process_title'] ?? __( 'How it works', 'stateart' ) ); ?></h3><div class="cs-body"><ol class="sv-steps rv"><?php foreach ( $s['process'] as $it ) : ?><li><?php echo esc_html( $it ); ?></li><?php endforeach; ?></ol></div></section>
<section class="cs-row pad"><h3 class="rv"><?php echo esc_html( sprintf( __( 'Why %s', 'stateart' ), get_bloginfo( 'name' ) ) ); ?></h3><div class="cs-body"><p class="rv"><?php echo esc_html( $s['why'] ); ?></p></div></section>
<?php stateart_page_body(); ?>
<section class="cs-row pad faq" id="faq"><h2 class="faq-h rv"><?php echo esc_html( $s['faq_title'] ?? __( 'Questions', 'stateart' ) ); ?></h2><div class="cs-body"><?php echo stateart_faq_html( $s['faq'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div></section>
<?php if ( 'outdoor-advertising' === $s['slug'] && function_exists( 'stateart_journal_links' ) ) : ?>
<?php echo stateart_journal_links( $s['slug'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<?php endif; ?>
<section class="cs-row pad"><h3 class="rv"><?php esc_html_e( 'Other services', 'stateart' ); ?></h3><div class="cs-body rv"><?php echo stateart_service_links( $s['slug'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?><p class="sv-more"><?php if ( 'outdoor-advertising' === $s['slug'] ) : ?><a class="u" href="<?php echo esc_url( stateart_services_url() ); ?>">All services</a> &nbsp; <?php endif; ?><a class="u" href="<?php echo esc_url( stateart_cases_url() ); ?>"><?php esc_html_e( 'See our case studies', 'stateart' ); ?></a></p></div></section>
<?php stateart_cta_section(); ?>
</main>
<?php
get_footer();
