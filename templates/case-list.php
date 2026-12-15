<?php
/**
 * Case studies list: /case-studies/
 *
 * @package Stateart
 */

get_header();
$stateart_filters = array(
	'all'       => __( 'All', 'stateart' ),
	'signage'   => __( 'Signage & outdoor', 'stateart' ),
	'events'    => __( 'Events & displays', 'stateart' ),
	'build'     => __( 'Build & brand', 'stateart' ),
);
?>
<main id="main">
<section class="cs-hero list pad">
  <h1 class="cs-title"><span class="k"><?php echo esc_html( stateart_mod( 'cases_title_k' ) ); ?></span> <?php echo esc_html( stateart_mod( 'cases_title' ) ); ?></h1>
  <p class="cs-lead rv">Choose a client to explore their projects, from the first design idea to the finished work.</p>
  <div class="cs-filter" role="group" aria-label="<?php esc_attr_e( 'Filter case studies', 'stateart' ); ?>">
<?php foreach ( $stateart_filters as $k => $label ) : ?>
    <button type="button" data-filter="<?php echo esc_attr( $k ); ?>" aria-pressed="<?php echo 'all' === $k ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
<?php endforeach; ?>
  </div>
</section>
<section class="work list-work" id="work" aria-label="<?php esc_attr_e( 'Case studies', 'stateart' ); ?>">
  <div class="grid">
<?php foreach ( stateart_cases() as $c ) :
    if ( ! empty( $c['parent_client'] ) || in_array( $c['slug'], array( 'oz-developers-bahria-sky', 'lahore-sky-exhibition' ), true ) ) {
        continue;
    }
    if ( 'oz-developers' === $c['slug'] ) {
        $c['name'] = 'OZ Developers';
        $c['group'] = 'events signage build';
        $c['label'] = 'Lahore Sky, Bahria Sky, Huashu Chinatown and Shahid Afridi';
    }
?>
    <a class="card short" href="<?= esc_url( $c['url'] ) ?>" data-project="<?= esc_attr( $c['slug'] ) ?>" data-group="<?= esc_attr( $c['group'] ) ?>">
      <div class="media">
        <?php if ( $c['image'] ) : ?><img src="<?= esc_url( $c['image'] ) ?>" alt="" loading="lazy"><?php else : ?><strong><?= esc_html( $c['name'] ) ?></strong><?php endif; ?>
      </div>
      <div class="cap"><h3 class="lines"><?= esc_html( $c['name'] ) ?></h3><p><?= esc_html( $c['label'] ) ?> · <span class="u">View work</span></p></div>
    </a>
<?php endforeach; ?>
  </div>
</section>
<?php stateart_cta_section(); ?>
</main>
<?php
get_footer();
