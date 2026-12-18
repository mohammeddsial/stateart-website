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
    return $topic ? $topic['title'] . ' | Stateart' : $title;
}, 31 );
