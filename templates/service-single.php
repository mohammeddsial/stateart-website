<?php
/**
 * One service: /services/<slug>/
 *
 * @package Stateart
 */

$s = stateart_current_service();
$is_exhibition = 'exhibition-stands' === $s['slug'];
if ( 'outdoor-advertising' === $s['slug'] ) {
    require __DIR__ . '/outdoor-advertising.php';
}
if ( $is_exhibition ) {
    // The quote drawer must handle the first click, before delayed scripts run.
    add_filter(
        'wp_script_attributes',
        static function ( $attributes ) {
            if ( in_array( $attributes['id'] ?? '', array( 'stateart-glass-js', 'stateart-inner-js' ), true ) ) {
                $attributes['data-no-optimize'] = '1';
                $attributes['data-no-defer']    = '1';
            }
            return $attributes;
        }
    );
}
get_header();
?>
<main id="main">
<section class="cs-hero svc-hero pad">
  <h1 class="cs-title"><span class="k"><?php echo esc_html( $s['title_k'] ); ?></span> <?php echo esc_html( $s['title'] ); ?></h1>
  <?php if ( $is_exhibition ) : ?>
    <p class="cs-lead" style="margin-top:0;max-width:50ch"><?php echo esc_html( $s['lead'] ); ?></p>
    <div class="contact-btns">
      <a class="btn" href="#quote" data-brief data-service="<?php echo esc_attr( $s['name'] ); ?>" aria-haspopup="dialog"><?php esc_html_e( 'Get a stand quote', 'stateart' ); ?></a>
      <a class="u" href="<?php echo esc_url( stateart_case_url( 'gsk' ) ); ?>"><?php esc_html_e( 'View the GSK stand case study', 'stateart' ); ?> <span aria-hidden="true">↗</span></a>
    </div>
  <?php endif; ?>
  <ul class="cs-tags" aria-label="<?php esc_attr_e( 'Includes', 'stateart' ); ?>"><?php stateart_estimator_link( $s['slug'] ); ?><?php foreach ( $s['tags'] as $t ) : ?><li><?php echo esc_html( $t ); ?></li><?php endforeach; ?></ul>
</section>
<?php if ( is_singular() && has_post_thumbnail() ) : ?><figure class="cs-cover svc-cover"><?php the_post_thumbnail( 'full', array( 'loading' => 'eager' ) ); ?></figure><?php endif; ?>
<?php if ( ! $is_exhibition ) : ?>
<section class="cs-statement pad"><h2 class="fill"><?php echo esc_html( $s['statement'] ); ?></h2><p class="cs-lead rv"><?php echo esc_html( $s['lead'] ); ?></p></section>
<?php endif; ?>
<?php echo stateart_service_guide_html( $s ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<?php echo stateart_service_gallery( $s ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<section class="cs-row pad"><h3 class="rv"><?php esc_html_e( 'What we do', 'stateart' ); ?></h3><div class="cs-body"><ul class="sv-list rv"><?php foreach ( $s['items'] as $it ) : ?><li><?php echo esc_html( $it ); ?></li><?php endforeach; ?></ul></div></section>
<section class="cs-row pad"<?php if ( ! empty( $s['process_title'] ) ) : ?> id="process"<?php endif; ?>><h3 class="rv"><?php echo esc_html( $s['process_title'] ?? __( 'How it works', 'stateart' ) ); ?></h3><div class="cs-body"><ol class="sv-steps rv"><?php foreach ( $s['process'] as $it ) : ?><li><?php echo esc_html( $it ); ?></li><?php endforeach; ?></ol></div></section>
<section class="cs-row pad"><h3 class="rv"><?php echo esc_html( sprintf( __( 'Why %s', 'stateart' ), get_bloginfo( 'name' ) ) ); ?></h3><div class="cs-body"><p class="rv"><?php echo esc_html( $s['why'] ); ?></p></div></section>
<?php stateart_page_body(); ?>
<section class="cs-row pad faq" id="faq"><h2 class="faq-h rv"><?php echo esc_html( $s['faq_title'] ?? __( 'Questions', 'stateart' ) ); ?></h2><div class="cs-body"><?php echo stateart_faq_html( $s['faq'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div></section>
<?php echo stateart_journal_links( $s['slug'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<section class="cs-row pad"><h3 class="rv"><?php esc_html_e( 'Other services', 'stateart' ); ?></h3><div class="cs-body rv"><?php echo stateart_service_links( $s['slug'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?><p class="sv-more"><?php if ( 'outdoor-advertising' === $s['slug'] ) : ?><a class="u" href="<?php echo esc_url( stateart_services_url() ); ?>">All services</a> &nbsp; <?php endif; ?><a class="u" href="<?php echo esc_url( stateart_cases_url() ); ?>"><?php esc_html_e( 'See our case studies', 'stateart' ); ?></a></p></div></section>
<?php
$quote_button = $s['guide']['quote_button'] ?? null;
stateart_cta_section( $quote_button, $quote_button ? $s['name'] : '' );
?>
</main>
<?php
get_footer();
