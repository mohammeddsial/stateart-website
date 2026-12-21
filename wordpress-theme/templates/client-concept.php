<?php
defined( 'ABSPATH' ) || exit;
get_header();
$project = stateart_current_case();
?>
<main id="main">
  <?php stateart_page_hero( $project['name'], $project['headline'], $project['lead'] ); ?>
  <section class="concept-art pad" aria-label="Branding concepts">
    <?php foreach ( $project['concept_art'] as $i => $src ) : ?>
      <img src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( $project['name'] . ' concept ' . ( $i + 1 ) ); ?>" loading="<?php echo $i ? 'lazy' : 'eager'; ?>">
    <?php endforeach; ?>
  </section>
  <?php echo stateart_case_service_links_html( $project ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
  <div class="work-more"><a class="view-all" href="<?php echo esc_url( stateart_cases_url() ); ?>">View all case studies <span aria-hidden="true">→</span></a></div>
  <?php stateart_cta_section(); ?>
</main>
<?php get_footer(); ?>
