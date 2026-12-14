<?php
/**
 * Services list: /services/
 *
 * @package Stateart
 */

get_header();
?>
<main id="main">
<section class="cs-hero list svc-hero pad">
  <h1 class="cs-title"><span class="k"><?php esc_html_e( 'Print, signage & advertising', 'stateart' ); ?></span> <?php esc_html_e( 'services in Lahore', 'stateart' ); ?></h1>
  <p class="cs-lead rv"><?php echo esc_html( stateart_page_summary( 'services' ) ); ?></p>
</section>
<section class="cs-next pad" data-nav="dark" aria-label="<?php esc_attr_e( 'Services', 'stateart' ); ?>">
<ul class="cs-next-list"><?php foreach ( stateart_services() as $s ) : ?><li><a href="<?php echo esc_url( $s['url'] ); ?>"><?php echo esc_html( $s['name'] ); ?></a></li><?php endforeach; ?></ul>
</section>
<?php stateart_page_body(); ?>
<?php stateart_cta_section(); ?>
</main>
<?php
get_footer();
