<?php
defined( 'ABSPATH' ) || exit;
$project = stateart_current_case();
get_header();
?>
<main id="main" class="portfolio-story">
    <?php if ( ! empty( $project['parent_client'] ) ) : ?>
    <nav class="pad" style="padding-top:7rem" aria-label="Client projects">
        <a class="u" href="<?= esc_url( stateart_case_url( $project['parent_client'] ) ) ?>">← OZ Developers projects</a>
    </nav>
    <?php endif; ?>
	<?php stateart_page_hero( $project['name'], $project['headline'], $project['lead'] ); ?>
	<?php if(isset($project["study"])) require __DIR__."/study-gallery.php"; else echo stateart_service_gallery( array( 'name' => $project['name'], 'gallery' => $project['gallery'] ) ); ?>
	<nav class="pad portfolio-nav" aria-label="Related work">
		<?php foreach ( $project['related_services'] as $key ) : $service = stateart_services()[ $key ]; ?>
			<a class="u" href="<?php echo esc_url( $service['url'] ); ?>"><?php echo esc_html( $service['name'] ); ?> ↗</a>
		<?php endforeach; ?>
		<a class="u" href="<?php echo esc_url( stateart_cases_url() ); ?>">All case studies ↗</a>
	</nav>
	<?php stateart_cta_section(); ?>
</main>
<?php get_footer(); ?>
