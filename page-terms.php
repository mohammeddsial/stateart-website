<?php
/**
 * Template Name: Terms of use
 *
 * Website terms from inc/terms.php. Text written in the page editor replaces them.
 *
 * @package Stateart
 */

get_header();
$stateart_email    = stateart_mod( 'email' );
$stateart_own_text = '' !== trim( (string) get_post_field( 'post_content', get_queried_object_id() ) );
$stateart_order_terms = is_page( 'quotation-terms' );
$stateart_lead = $stateart_order_terms
	? 'What to check before you approve your order and pay the advance.'
	: sprintf( /* translators: %s: date */ __( 'Last updated %s', 'stateart' ), get_the_modified_date( 'j F Y', get_queried_object_id() ) );
?>
<main id="main">
<?php stateart_page_hero( get_the_title( get_queried_object_id() ), '', $stateart_lead ); ?>
<?php if ( $stateart_own_text ) : ?>
	<?php stateart_page_body(); ?>
<?php else : ?>
	<?php foreach ( $stateart_order_terms ? stateart_quotation_terms_sections() : stateart_terms_sections() as $stateart_heading => $stateart_paragraphs ) : ?>
<section class="cs-row pad terms-row">
  <h2><?php echo esc_html( $stateart_heading ); ?></h2>
  <div class="page-content">
		<?php foreach ( $stateart_paragraphs as $stateart_paragraph ) : ?>
    <p><?php echo esc_html( $stateart_paragraph ); ?></p>
		<?php endforeach; ?>
  </div>
</section>
	<?php endforeach; ?>
<section class="cs-row pad terms-row">
  <h2><?php esc_html_e( 'Questions', 'stateart' ); ?></h2>
  <div class="page-content">
    <p><?php esc_html_e( 'Write to', 'stateart' ); ?> <a class="u" href="mailto:<?php echo esc_attr( $stateart_email ); ?>"><?php echo esc_html( $stateart_email ); ?></a>.</p>
  </div>
</section>
<?php endif; ?>
</main>
<?php
get_footer();
