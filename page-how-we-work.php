<?php
/**
 * Template Name: How we work
 *
 * How we work: the process from the Customizer (9. Dark section), the page's own text,
 * and links to every service page.
 *
 * @package Stateart
 */

get_header();
?>
<main id="main">
<?php stateart_page_hero( get_the_title( get_queried_object_id() ), sprintf( /* translators: %s: site name */ __( 'at %s', 'stateart' ), get_bloginfo( 'name' ) ), stateart_page_summary( 'how-we-work' ) ); ?>
<?php stateart_page_body(); ?>
<?php stateart_proof_section( array( 1, 2 ), false ); ?>
<section class="service-directory pad" aria-labelledby="service-directory-title">
  <div class="service-directory-head"><div><p class="service-directory-kicker">13 services. One team.</p><h2 id="service-directory-title">Our services<span>.</span></h2></div><p>Explore what we can design, produce and install for your brand. Choose a service to see the details and project photos.</p></div>
  <ul class="service-directory-grid">
  <?php $service_number = 0; foreach ( stateart_services() as $service ) : $service_number++; ?>
    <li><article class="service-directory-card">
      <span class="service-directory-number" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $service_number ) ); ?></span>
      <h3><a href="<?php echo esc_url( $service['url'] ); ?>"><?php echo esc_html( $service['name'] ); ?></a></h3>
      <p><?php echo esc_html( $service['lead'] ); ?></p>
      <ul class="service-directory-offerings"><?php foreach ( array_slice( $service['tags'], 0, 4 ) as $offering ) : ?><li><?php echo esc_html( $offering ); ?></li><?php endforeach; ?></ul>
      <a class="service-directory-link" href="<?php echo esc_url( $service['url'] ); ?>" aria-label="<?php echo esc_attr( 'View ' . $service['name'] . ' service' ); ?>">View service <span aria-hidden="true">↗</span></a>
    </article></li>
  <?php endforeach; ?>
  </ul>
  <div class="service-directory-foot"><p>See how these services come together in real projects.</p><a class="view-all" href="<?php echo esc_url( stateart_cases_url() ); ?>">See our projects <span aria-hidden="true">→</span></a></div>
</section>
<?php stateart_cta_section(); ?>
</main>
<?php
get_footer();
