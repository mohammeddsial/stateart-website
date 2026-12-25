<?php
/**
 * Upcoming events in Lahore: a front page list read from CSV lines.
 * Edit in Customize > Stateart homepage > Upcoming events; empty uses assets/data/events.csv.
 * Columns: title,start_date,end_date,city,venue,source,source_url (dates as YYYY-MM-DD).
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const STATEART_EVENTS_DAYS = 7;

/** CSV text to the Lahore events still running on $today (Y-m-d), soonest first. */
function stateart_events_parse( $csv, $today ) {
	$rows = array();
	foreach ( preg_split( '/\r\n|\r|\n/', trim( (string) $csv ) ) as $line ) {
		$rows[] = array_map( 'trim', str_getcsv( $line, ',', '"', '' ) );
	}
	$head = array_map( 'strtolower', array_shift( $rows ) );
	$out  = array();
	$date = '/^\d{4}-\d{2}-\d{2}$/';
	foreach ( $rows as $row ) {
		if ( count( $row ) !== count( $head ) ) {
			continue;
		}
		$e   = array_combine( $head, $row ) + array_fill_keys( array( 'title', 'start_date', 'end_date', 'city', 'venue', 'source', 'source_url' ), '' );
		$end = preg_match( $date, $e['end_date'] ) ? $e['end_date'] : $e['start_date'];
		if ( '' === $e['title'] || ! preg_match( $date, $e['start_date'] ) || 'lahore' !== strtolower( $e['city'] ) || $end < $today ) {
			continue;
		}
		$e['end_date']   = $end;
		$e['source_url'] = preg_match( '#^https?://#i', $e['source_url'] ) ? $e['source_url'] : '';
		$out[]           = $e;
	}
	usort(
		$out,
		function ( $a, $b ) {
			return array( $a['start_date'], $a['title'] ) <=> array( $b['start_date'], $b['title'] );
		}
	);
	return $out;
}

/** The events already running or starting within a week of $today. */
function stateart_events_week( array $events, $today ) {
	$last = ( new DateTimeImmutable( $today ) )->modify( '+' . STATEART_EVENTS_DAYS . ' days' )->format( 'Y-m-d' );
	return array_values(
		array_filter(
			$events,
			function ( $e ) use ( $today, $last ) {
				return $e['start_date'] <= $last && $e['end_date'] >= $today;
			}
		)
	);
}

/** "7–9 Jan 2027", "30 Dec 2026" or "24 Dec 2026 – 10 Jan 2027". */
function stateart_events_dates( $start, $end ) {
	$a = new DateTimeImmutable( $start );
	$b = new DateTimeImmutable( $end );
	if ( $start === $end ) {
		return $a->format( 'j M Y' );
	}
	if ( $a->format( 'Y-m' ) === $b->format( 'Y-m' ) ) {
		return $a->format( 'j' ) . '–' . $b->format( 'j M Y' );
	}
	return $a->format( $a->format( 'Y' ) === $b->format( 'Y' ) ? 'j M' : 'j M Y' ) . ' – ' . $b->format( 'j M Y' );
}

/** One list of event rows, each naming its source. */
function stateart_events_list( array $events ) {
	echo '<ul class="ev-list">';
	foreach ( $events as $e ) {
		$place = $e['venue'] ? $e['venue'] : $e['city'];
		echo '<li class="ev-item" data-start="' . esc_attr( $e['start_date'] ) . '" data-end="' . esc_attr( $e['end_date'] ) . '">';
		echo '<span class="ev-date">' . esc_html( stateart_events_dates( $e['start_date'], $e['end_date'] ) ) . '</span>';
		echo '<div><h3>' . esc_html( $e['title'] ) . '</h3><p>' . esc_html( $place ) . '</p></div>';
		if ( $e['source_url'] ) {
			echo '<a class="ev-source" href="' . esc_url( $e['source_url'] ) . '" target="_blank" rel="noopener nofollow">Source: <span class="u">' . esc_html( $e['source'] ) . '</span> ↗</a>';
		} else {
			echo '<span class="ev-source">Source: ' . esc_html( $e['source'] ) . '</span>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

/** The front page section. Prints nothing when no event is upcoming. */
function stateart_events_section() {
	$csv = trim( (string) get_theme_mod( 'sa_events_csv', '' ) );
	if ( '' === $csv ) {
		$csv = (string) file_get_contents( get_template_directory() . '/assets/data/events.csv' );
	}
	$today  = wp_date( 'Y-m-d' );
	$events = stateart_events_week( stateart_events_parse( $csv, $today ), $today );
	if ( ! $events ) {
		return;
	}
	echo '<section class="events" id="events" aria-labelledby="events-title">';
	echo '<div class="ev-screen">';
	echo '<span class="ev-strips" aria-hidden="true">';
	// left %, width %, length %, delay, shade: fixed so the pattern is the same on every visit.
	foreach ( array( array( 3, 6, 62, 0, 0 ), array( 13, 3, 38, .22, 1 ), array( 21, 7, 84, .08, 2 ), array( 34, 4, 30, .34, 0 ), array( 58, 4, 26, .28, 2 ), array( 68, 7, 76, .04, 1 ), array( 80, 3, 46, .3, 0 ), array( 89, 6, 66, .14, 2 ) ) as $strip ) {
		printf( '<i style="--x:%s;--w:%s;--h:%s;--wait:%s" class="s%d"></i>', ...array_map( 'esc_attr', $strip ) );
	}
	echo '</span>';
	echo '<div class="ev-head"><p class="ev-badge">What’s on</p><h2 id="events-title">Events</h2><p class="ev-desc">This week in Lahore.</p></div>';
	echo '</div>';
	echo '<div class="ev-panel pad">';
	echo '<p class="ev-note">Dates can change. Check the source before you go. Stateart is not the organiser.</p>';
	stateart_events_list( $events );
	echo '</div>';
	$js = '/assets/js/events.js';
	echo '<script data-no-defer="1" data-no-optimize="1" src="' . esc_url( get_template_directory_uri() . $js . '?v=' . filemtime( get_template_directory() . $js ) ) . '"></script>';
	echo '</section>';
}

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_section( 'stateart_events', array( 'title' => 'Upcoming events', 'panel' => 'stateart', 'priority' => 30 ) );
		$wp_customize->add_setting( 'sa_events_csv', array( 'default' => '', 'sanitize_callback' => 'sanitize_textarea_field' ) );
		$wp_customize->add_control(
			'sa_events_csv',
			array(
				'label'       => 'Events (CSV)',
				'description' => 'Paste the whole CSV, header line first: title,start_date,end_date,city,venue,source,source_url. Dates as 2027-01-07. Only Lahore events running or starting in the next 7 days are shown. Empty = the list shipped with the theme.',
				'section'     => 'stateart_events',
				'type'        => 'textarea',
			)
		);
	},
	20
);

// The week moves every day, so the cached home page is cleared daily (LiteSpeed; ignored without it).
add_action(
	'init',
	function () {
		if ( ! wp_next_scheduled( 'stateart_events_daily' ) ) {
			wp_schedule_event( strtotime( 'tomorrow', time() + 18000 ) - 18000 + 300, 'daily', 'stateart_events_daily' );
		}
	}
);
add_action(
	'stateart_events_daily',
	function () {
		do_action( 'litespeed_purge_url', home_url( '/' ) );
		do_action( 'litespeed_purge_url', home_url( '/urdu/' ) );
	}
);
