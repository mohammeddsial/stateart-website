<?php
defined( 'ABSPATH' ) || exit;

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
