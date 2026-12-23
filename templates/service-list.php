<?php
/**
 * Services list: /services/
 *
 * @package Stateart
 */

$directory = stateart_services();
$topics = stateart_topics();
$children = get_pages( array(
    'parent'      => get_queried_object_id(),
    'post_status' => 'publish',
) );
foreach ( $children as $page ) {
    $slug = $page->post_name;
    if ( $page->post_password || isset( $directory[ $slug ] ) || ! isset( $topics[ $slug ] ) ) {
        continue;
    }
    $directory[ $slug ] = array(
        'name' => $topics[ $slug ]['title'],
        'lead' => $topics[ $slug ]['lead'],
        'url'  => get_permalink( $page ),
        'tags' => array(),
    );
}
get_header();
?>
<main id="main">
<section class="cs-hero list svc-hero pad">
  <h1 class="cs-title"><span class="k"><?php esc_html_e( 'Advertising, media & production', 'stateart' ); ?></span> <?php esc_html_e( 'services in Lahore', 'stateart' ); ?></h1>
  <p class="cs-lead rv"><?php echo esc_html( stateart_page_summary( 'services' ) ); ?></p>
  <ul class="cs-tags">
    <?php if ( isset( $directory['media-planning'] ) ) : ?><li><a href="<?php echo esc_url( $directory['media-planning']['url'] ); ?>">Plan a campaign ↗</a></li><?php endif; ?>
    <li><a href="<?php echo esc_url( stateart_cases_url() ); ?>">Explore creative work ↗</a></li>
    <?php stateart_calculator_link(); ?>
  </ul>
</section>
<section class="service-directory pad" aria-labelledby="service-directory-title">
  <div class="service-directory-head"><div><p class="service-directory-kicker"><?php echo count( $directory ); ?> services. One team.</p><h2 id="service-directory-title">Our services<span>.</span></h2></div><p>Explore what we can design, produce and install for your brand. Choose a service to see the details and project photos.</p></div>
  <ul class="service-directory-grid">
  <?php $service_number = 0; foreach ( $directory as $service ) : $service_number++; ?>
    <li><article class="service-directory-card">
      <span class="service-directory-number" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $service_number ) ); ?></span>
      <h3><a href="<?php echo esc_url( $service['url'] ); ?>"><?php echo esc_html( $service['name'] ); ?></a></h3>
      <p><?php echo esc_html( $service['lead'] ); ?></p>
      <?php if ( ! empty( $service['tags'] ) ) : ?><ul class="service-directory-offerings"><?php foreach ( array_slice( $service['tags'], 0, 4 ) as $offering ) : ?><li><?php echo esc_html( $offering ); ?></li><?php endforeach; ?></ul><?php endif; ?>
      <a class="service-directory-link" href="<?php echo esc_url( $service['url'] ); ?>" aria-label="<?php echo esc_attr( 'View ' . $service['name'] . ' service' ); ?>">View service <span aria-hidden="true">↗</span></a>
    </article></li>
  <?php endforeach; ?>
  </ul>
  <div class="service-directory-foot"><p>See how these services come together in real projects.</p><a class="view-all" href="<?php echo esc_url( stateart_cases_url() ); ?>">See our projects <span aria-hidden="true">→</span></a></div>
</section>
<?php stateart_page_body(); ?>
<?php stateart_cta_section(); ?>
</main>
<?php
get_footer();
