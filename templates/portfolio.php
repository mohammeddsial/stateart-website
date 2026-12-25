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
	<?php
	$stateart_name = trim( (string) $project['name'] );
	$stateart_dup  = '' !== $stateart_name && false !== stripos( (string) $project['headline'], $stateart_name );
	stateart_page_hero( $stateart_dup ? '' : $stateart_name, $stateart_dup ? ucfirst( (string) $project['headline'] ) : $project['headline'], $project['lead'] );
	if ( ! empty( $project['intro'] ) ) :
		?>
	<section class="cs-row pad"><h2 class="cs-h rv"><?php esc_html_e( 'Introduction', 'stateart' ); ?></h2><div class="cs-body"><p class="rv"><?php echo esc_html( $project['intro'] ); ?></p></div></section>
	<?php endif; ?>
	<?php
    require_once get_template_directory() . '/inc/portfolio-notes.php';
    stateart_portfolio_story( $project['slug'] );
    ?>
    <?php if(isset($project["study"])) require __DIR__."/study-gallery.php"; else echo stateart_service_gallery( array( 'name' => $project['name'], 'gallery' => $project['gallery'] ) ); ?>
	<?php echo stateart_case_service_links_html( $project ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<nav class="pad portfolio-nav" aria-label="Related work">
		<a class="u" href="<?php echo esc_url( stateart_cases_url() ); ?>">All case studies ↗</a>
	</nav>
	<?php stateart_cta_section(); ?>
</main>
<?php get_footer(); ?>
