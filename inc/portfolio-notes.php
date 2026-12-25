<?php
/** Case directory metadata and evidence-based project notes. */
defined( 'ABSPATH' ) || exit;

function stateart_portfolio_notes() {
    static $data;
    if ( ! isset( $data ) ) {
        $data = json_decode( file_get_contents( __DIR__ . '/../assets/data/portfolio-notes.json' ), true ) ?: array();
    }
    return $data;
}

function stateart_portfolio_groups( &$cards, &$filters ) {
    $index = stateart_portfolio_notes();
    $ur = stateart_is_urdu() ? 1 : 0;
    $filters['all'] = $ur ? 'تمام خدمات' : 'All services';
    $industries = array( 'all' => $ur ? 'تمام شعبے' : 'All industries' );
    $sectors = $services = array();
    foreach ( $index['industries'] as $id => $row ) {
        $industries[ $id ] = $row[ $ur ];
        foreach ( explode( ' ', $row[2] ) as $slug ) {
            $sectors[ $slug ][] = $id;
        }
    }
    foreach ( $index['services'] as $id => $row ) {
        if ( $row[0] ) {
            $filters[ $id ] = $row[ $ur ];
        }
        foreach ( explode( ' ', $row[2] ) as $slug ) {
            $services[ $slug ][] = $id;
        }
    }
    $filters['stories'] = $ur ? 'مہم کی کہانیاں' : 'Campaign stories';
    foreach ( $cards as &$card ) {
        $slug = $card['slug'];
        $card['industry'] = implode( ' ', $sectors[ $slug ] ?? array( 'other' ) );
        $keys = $services[ $slug ] ?? array();
        if ( isset( $index['stories'][ $slug ] ) ) {
            $keys[] = 'stories';
        }
        $card['keys'] = trim( implode( ' ', array_unique( array_merge( explode( ' ', $card['keys'] ), $keys ) ) ) );
    }
    unset( $card );
    return $industries;
}

function stateart_portfolio_story( $slug ) {
    $notes = stateart_portfolio_notes()['stories'][ $slug ] ?? null;
    if ( ! $notes ) return;
    $urdu = stateart_is_urdu();
    $headings = array(
        array( 'The brief', 'منصوبے کا مقصد' ),
        array( 'Design and production', 'ڈیزائن اور تیاری' ),
        array( 'What the project shows', 'منصوبے کی جھلک' ),
    );
    $render = static function ( $lang ) use ( $notes, $headings ) {
        foreach ( $headings as $i => $heading ) {
            echo '<p><strong>' . esc_html( $heading[ $lang ] ) . '</strong><br>' . esc_html( $notes[ $i + 1 ][ $lang ] ) . '</p>';
        }
    };
    ?>
    <section class="cs-row pad cs-campaign-note">
        <h2 class="cs-h rv"><?php echo esc_html( $notes[0][ (int) $urdu ] ); ?></h2>
        <div class="cs-body">
            <?php $render( (int) $urdu ); ?>
            <?php if ( ! $urdu ) : ?>
            <details lang="ur" dir="rtl"><summary class="u">اردو میں پڑھیں</summary>
                <?php $render( 1 ); ?>
            </details>
            <?php endif; ?>
        </div>
    </section>
    <?php
}
