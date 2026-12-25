<?php
defined( 'ABSPATH' ) || exit;
get_header();
$groups = stateart_faq_groups();
?>
<main id="main" class="faq-directory">
  <?php stateart_page_hero( 'Frequently asked', 'questions', 'Planning a project in Lahore or elsewhere in Pakistan? Find out what affects printing, signage and outdoor advertising costs, and what to send for a quote.' ); ?>
  <div class="faq-search pad" role="search" aria-label="FAQs">
    <div class="faq-field">
      <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
      <input id="faq-query" type="search" aria-label="Search questions and answers" placeholder="Search questions and answers" autocomplete="off" aria-controls="faq-results">
      <button type="button" hidden>Clear</button>
    </div>
    <p role="status" aria-live="polite"></p>
  </div>
  <noscript><style>.faq-search{display:none}</style></noscript>
  <div class="faq-layout pad">
    <nav aria-label="FAQ categories" class="faq-categories">
      <p>Browse by service</p>
      <?php foreach ( $groups as $slug => $group ) : ?>
        <a href="#faq-<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $group['name'] ); ?><span><?php echo count( $group['faq'] ); ?></span></a>
      <?php endforeach; ?>
    </nav>
    <div class="faq-groups" id="faq-results">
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
