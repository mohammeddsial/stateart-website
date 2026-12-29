<?php
defined( 'ABSPATH' ) || exit;

// Preserve existing English and Urdu links to the former airtime page.
add_action( 'template_redirect', static function () {
    if ( ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true ) ) {
        return;
    }
    $path = untrailingslashit( stateart_public_path() );
    if ( ! in_array( $path, array( '/services/tv-advertising', '/urdu/services/tv-advertising' ), true ) ) {
        return;
    }
    $target = home_url( str_replace( '/tv-advertising', '/tvc-production/', $path ) );
    $query = wp_unslash( $_SERVER['QUERY_STRING'] ?? '' );
    wp_safe_redirect( $target . ( '' !== $query ? '?' . $query : '' ), 301 );
    exit;
}, 1 );

function stateart_topics() {
    static $topics;
    if ( ! isset( $topics ) ) {
        $topics = json_decode( file_get_contents( __DIR__ . '/topics.json' ), true ) ?: array();
    }
    return $topics;
}
function stateart_topic() {
    return is_page() ? ( stateart_topics()[get_queried_object()->post_name] ?? null ) : null;
}
function stateart_topic_links( $parent ) {
    foreach ( stateart_topics() as $slug => $item ) {
        if ( $item['parent'] === $parent ) {
            echo '<li><a class="u" href="' . esc_url( home_url( '/services/' . $slug . '/' ) ) . '">' . esc_html( $item['title'] ) . ' ↗</a></li>';
        }
    }
    stateart_campaign_links( $parent );
}

/** Related campaign tasks in the existing service and team lists. */
function stateart_campaign_links( $source ) {
    $links = array(
        'about' => array(
            'advertising-agency' => 'See how our advertising agency works',
            'media-planning' => 'Plan a media campaign',
            'digital-marketing' => 'Explore digital marketing services',
        ),
        'branding' => array(
            'tvc-production' => 'Produce a TV commercial for your brand',
            'digital-marketing' => 'Promote your brand online',
        ),
        'events-stages' => array(
            'brand-activations' => 'Plan a live brand activation',
            'public-relations' => 'Arrange press coverage for a launch',
        ),
        'exhibition-stands' => array(
            'video-production' => 'Create a product video for your stand',
            'brand-activations' => 'Plan a product demonstration',
        ),
        'billboard-advertising' => array(
            'media-planning' => 'Plan billboard and screen bookings',
            'advertising-agency' => 'Plan the full campaign with our agency',
        ),
        'smd-screens' => array(
            'video-production' => 'Produce a video for your screen',
            'media-planning' => 'Book digital screen airtime',
        ),
        'retail-branding' => array(
            'brand-activations' => 'Plan an in-store product trial',
            'public-relations' => 'Plan PR for a store opening',
            'digital-marketing' => 'Bring nearby shoppers in with online ads',
        ),
        'tvc-production' => array(
            'digital-marketing' => 'Run your commercial online',
        ),
        'video-production' => array(
            'digital-marketing' => 'Promote your videos with paid ads',
        ),
        'digital-marketing' => array(
            'tvc-production' => 'Produce a digital commercial',
            'advertising-agency' => 'Plan the full campaign with our agency',
        ),
        'brand-activations' => array(
            'public-relations' => 'Brief influencers for your launch',
            'advertising-agency' => 'Plan the full campaign with our agency',
        ),
        'media-planning' => array(
            'advertising-agency' => 'Plan the full campaign with our agency',
            'digital-marketing' => 'Add search and social ads to your plan',
        ),
        'public-relations' => array(
            'video-production' => 'Film a product launch',
        ),
    );
    foreach ( $links[ $source ] ?? array() as $slug => $label ) {
        $page = stateart_page( 'services/' . $slug );
        if ( ! $page || $page->post_password ) {
            continue;
        }
        echo '<li><a class="u" href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( $label ) . ' ↗</a></li>';
    }
}

/** Published guides that answer the next question on a service page. */
function stateart_topic_guides( $slug ) {
    $guides = array(
        'smd-screens' => array( 'smd-screen-rental-lahore-checklist', 'smd-screen-size-for-events-lahore' ),
        'exhibition-stall-fabrication' => array( 'exhibition-stall-planning-lahore', 'exhibition-stall-cost-lahore' ),
        'billboard-advertising' => array( 'billboard-proof-photos-lahore', 'billboard-advertising-rates-lahore' ),
        'retail-branding' => array( 'shopfront-makeover-gulberg-mm-alam-road' ),
        'brand-activations' => array( 'corporate-event-staging-dha-cantt' ),
        'flex-printing' => array( 'flex-banner-design-checklist-lahore', 'logo-file-for-printing-lahore', 'flex-printing-square-feet-cost-lahore' ),
    );
    foreach ( $guides[ $slug ] ?? array() as $name ) {
        $post = get_page_by_path( $name, OBJECT, 'post' );
        if ( $post && 'publish' === $post->post_status && ! $post->post_password ) {
            echo '<li><a class="u" href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( $post->post_title ) . ' ↗</a></li>';
        }
    }
}
add_filter( 'template_include', function ( $file ) {
    return stateart_topic() ? __DIR__ . '/topic-page.php' : $file;
}, 90 );
add_filter( 'body_class', function ( $classes ) {
    if ( stateart_topic() ) {
        $classes[] = 'inner';
        $classes[] = 'service-page';
    }
    return array_unique( $classes );
} );
add_filter( 'pre_get_document_title', function ( $title ) {
    $topic = stateart_topic();
    return $topic ? ( $topic['seo_title'] ?? $topic['title'] ) . ' | Stateart' : $title;
}, 31 );

/** Use a topic-specific search excerpt where available. The visible lead stays in the template. */
add_filter( 'get_the_excerpt', function ( $excerpt, $post ) {
    if ( ! $post || 'page' !== $post->post_type || ! is_page( $post->ID ) || post_password_required( $post ) ) {
        return $excerpt;
    }
    $item = stateart_topics()[ $post->post_name ] ?? null;
    return $item['seo_description'] ?? ( ! empty( $item['seo_title'] ) ? $item['lead'] : $excerpt );
}, 15, 2 );
