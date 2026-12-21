<?php
/**
 * Ticker: your own lines plus live events read from feeds you choose.
 * Feeds (Customize > Stateart homepage > 4. Ticker) can be iCal (.ics), RSS/Atom,
 * or a Google Sheet shared as "Anyone with the link" with columns Title, Date, Link.
 * Feeds are read once an hour in the background.
 *
 * @package Stateart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Feed URLs from the Customizer, one per line. */
function stateart_ticker_feeds() {
	$raw = (string) stateart_mod( 'ticker_feeds' );
	$out = array();
	foreach ( preg_split( '/\s+/', $raw ) as $u ) {
		$u = esc_url_raw( trim( $u ) );
		if ( $u ) {
			// A normal Google Sheet link becomes its CSV export.
			if ( preg_match( '#docs\.google\.com/spreadsheets/d/([\w-]+)#', $u, $m ) && false === strpos( $u, 'output=csv' ) && false === strpos( $u, 'format=csv' ) ) {
				$gid = preg_match( '/[#&?]gid=(\d+)/', $u, $g ) ? '&gid=' . $g[1] : '';
				$u   = 'https://docs.google.com/spreadsheets/d/' . $m[1] . '/export?format=csv' . $gid;
			}
			$out[] = $u;
		}
	}
	return array_slice( $out, 0, 6 );
}

/** Parse a date string in the site's time zone. */
function stateart_ticker_time( $s ) {
	$s = trim( (string) $s );
	if ( '' === $s ) {
		return 0;
	}
	try {
		$d = new DateTime( $s, wp_timezone() );
		return $d->getTimestamp();
	} catch ( Exception $e ) {
		return 0;
	}
}

/** iCal text to events. */
function stateart_ticker_ics( $txt ) {
	$txt    = preg_replace( "/\r?\n[ \t]/", '', $txt ); // Unfold lines.
	$events = array();
	if ( ! preg_match_all( '/BEGIN:VEVENT(.*?)END:VEVENT/s', $txt, $blocks ) ) {
		return $events;
	}
	foreach ( $blocks[1] as $b ) {
		$e = array( 'title' => '', 'time' => 0, 'url' => '', 'place' => '' );
		foreach ( preg_split( "/\r?\n/", $b ) as $line ) {
			if ( ! preg_match( '/^([A-Z-]+)((?:;[^:]*)?):(.*)$/', $line, $m ) ) {
				continue;
			}
			$val = str_replace( array( '\\,', '\\;', '\\n', '\\N' ), array( ',', ';', ' ', ' ' ), $m[3] );
			if ( 'SUMMARY' === $m[1] ) {
				$e['title'] = $val;
			} elseif ( 'URL' === $m[1] ) {
				$e['url'] = $val;
			} elseif ( 'LOCATION' === $m[1] ) {
				$e['place'] = $val;
			} elseif ( 'DTSTART' === $m[1] ) {
				$v = trim( $m[3] );
				if ( preg_match( '/TZID=([^;:]+)/', $m[2], $tz ) ) {
					try {
						$e['time'] = ( new DateTime( $v, new DateTimeZone( $tz[1] ) ) )->getTimestamp();
					} catch ( Exception $x ) {
						$e['time'] = stateart_ticker_time( $v );
					}
				} elseif ( 'Z' === substr( $v, -1 ) ) {
					$e['time'] = strtotime( $v );
				} else {
					$e['time'] = stateart_ticker_time( $v );
				}
			}
		}
		$events[] = $e;
	}
	return $events;
}

/** RSS or Atom text to events (item date = publish date). */
function stateart_ticker_xml( $txt ) {
	$events = array();
	$prev   = libxml_use_internal_errors( true );
	$x      = simplexml_load_string( $txt );
	libxml_use_internal_errors( $prev );
	if ( ! $x ) {
		return $events;
	}
	$items = isset( $x->channel->item ) ? $x->channel->item : ( isset( $x->entry ) ? $x->entry : array() );
	foreach ( $items as $it ) {
		$link = (string) $it->link;
		if ( '' === $link && isset( $it->link['href'] ) ) {
			$link = (string) $it->link['href'];
		}
		$date     = (string) ( $it->pubDate ? $it->pubDate : ( $it->updated ? $it->updated : $it->published ) );
		$events[] = array(
			'title' => wp_strip_all_tags( (string) $it->title ),
			'time'  => $date ? (int) strtotime( $date ) : 0,
			'url'   => $link,
			'place' => '',
			'feed'  => true,
		);
	}
	return $events;
}

/** CSV text (Google Sheet) to events. */
function stateart_ticker_csv( $txt ) {
	$rows = array_map( 'str_getcsv', preg_split( "/\r?\n/", trim( $txt ) ) );
	if ( count( $rows ) < 2 ) {
		return array();
	}
	$head = array_map( 'strtolower', array_map( 'trim', $rows[0] ) );
	$col  = function ( $names ) use ( $head ) {
		foreach ( $names as $n ) {
			$i = array_search( $n, $head, true );
			if ( false !== $i ) {
				return $i;
			}
		}
		return -1;
	};
	$ti = $col( array( 'title', 'event', 'name' ) );
	$di = $col( array( 'date', 'start', 'when' ) );
	$li = $col( array( 'link', 'url' ) );
	$pi = $col( array( 'place', 'venue', 'location', 'city' ) );
	if ( $ti < 0 ) {
		$ti = 0;
		$di = 1;
		$li = 2;
	}
	$events = array();
	foreach ( array_slice( $rows, 1 ) as $r ) {
		$t = isset( $r[ $ti ] ) ? trim( $r[ $ti ] ) : '';
		if ( '' === $t ) {
			continue;
		}
		$events[] = array(
			'title' => $t,
			'time'  => $di >= 0 && isset( $r[ $di ] ) ? stateart_ticker_time( $r[ $di ] ) : 0,
			'url'   => $li >= 0 && isset( $r[ $li ] ) ? trim( $r[ $li ] ) : '',
			'place' => $pi >= 0 && isset( $r[ $pi ] ) ? trim( $r[ $pi ] ) : '',
		);
	}
	return $events;
}

/** Read all feeds now and keep the upcoming events. */
function stateart_ticker_refresh() {
	$all = array();
	foreach ( stateart_ticker_feeds() as $u ) {
		$res = wp_remote_get( $u, array( 'timeout' => 8, 'user-agent' => 'Stateart ticker (WordPress)' ) );
		if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
			continue;
		}
		$txt = (string) wp_remote_retrieve_body( $res );
		$t   = ltrim( $txt, "\xEF\xBB\xBF \t\r\n" );
		if ( 0 === stripos( $t, 'BEGIN:VCALENDAR' ) ) {
			$all = array_merge( $all, stateart_ticker_ics( $t ) );
		} elseif ( 0 === strpos( $t, '<' ) ) {
			$all = array_merge( $all, stateart_ticker_xml( $t ) );
		} else {
			$all = array_merge( $all, stateart_ticker_csv( $t ) );
		}
	}
	$today = strtotime( 'today', current_time( 'timestamp', true ) ) - 86400;
	$limit = time() + 60 * DAY_IN_SECONDS;
	$keep  = array();
	foreach ( $all as $e ) {
		$e['title'] = trim( wp_strip_all_tags( $e['title'] ) );
		if ( '' === $e['title'] ) {
			continue;
		}
		if ( empty( $e['feed'] ) && ( ! $e['time'] || $e['time'] < $today || $e['time'] > $limit ) ) {
			continue; // Events: only from today to 60 days ahead.
		}
		$e['url'] = ( $e['url'] && wp_http_validate_url( $e['url'] ) ) ? $e['url'] : '';
		$keep[]   = $e;
	}
	usort(
		$keep,
		function ( $a, $b ) {
			return $a['time'] <=> $b['time'];
		}
	);
	$max = max( 1, min( 20, (int) stateart_mod( 'ticker_max' ) ) );
	update_option( 'stateart_ticker_cache', array( 'at' => time(), 'items' => array_slice( $keep, 0, $max ) ), false );
}
add_action( 'stateart_ticker_refresh', 'stateart_ticker_refresh' );

add_action(
	'init',
	function () {
		if ( ! wp_next_scheduled( 'stateart_ticker_refresh' ) ) {
			wp_schedule_event( time() + 60, 'hourly', 'stateart_ticker_refresh' );
		}
	}
);
add_action( 'customize_save_after', 'stateart_ticker_refresh' );

/** Items for the ticker: your lines and live events, mixed. */
function stateart_ticker_items() {
	$own = array();
	foreach ( array( 'ticker_1', 'ticker_2' ) as $k ) {
		$v = trim( (string) stateart_mod( $k ) );
		if ( '' !== $v ) {
			$own[] = array( 'title' => $v );
		}
	}
	$events = array();
	if ( stateart_ticker_feeds() ) {
		$c = get_option( 'stateart_ticker_cache' );
		if ( ! is_array( $c ) || empty( $c['at'] ) || $c['at'] < time() - 2 * HOUR_IN_SECONDS ) {
			if ( ! wp_next_scheduled( 'stateart_ticker_refresh_once' ) ) {
				wp_schedule_single_event( time(), 'stateart_ticker_refresh_once' );
			}
		}
		$events = is_array( $c ) && ! empty( $c['items'] ) ? $c['items'] : array();
	}
	if ( ! $events ) {
		return $own ? $own : array( array( 'title' => get_bloginfo( 'name' ) ) );
	}
	$label = trim( (string) stateart_mod( 'ticker_label' ) );
	$out   = array();
	if ( $label ) {
		$out[] = array( 'title' => $label, 'label' => true );
	}
	foreach ( $events as $i => $e ) {
		$out[] = $e;
		if ( $own && 2 === $i % 3 ) {
			$out[] = $own[ ( $i / 3 ) % count( $own ) ];
		}
	}
	if ( $own && count( $events ) < 3 ) {
		$out = array_merge( $out, $own );
	}
	return $out;
}
add_action( 'stateart_ticker_refresh_once', 'stateart_ticker_refresh' );

/** One pass of the ticker; $copy > 0 is a hidden duplicate for the loop. */
function stateart_ticker_render( $copy ) {
	$fmt = (string) stateart_mod( 'ticker_date_format' );
	$fmt = $fmt ? $fmt : 'j M';
	foreach ( stateart_ticker_items() as $it ) {
		$cls = ! empty( $it['label'] ) ? 'tk-label' : ( isset( $it['url'] ) || isset( $it['time'] ) ? 'tk-event' : 'tk-own' );
		echo '<span class="' . esc_attr( $cls ) . '">';
		if ( ! empty( $it['time'] ) && empty( $it['feed'] ) ) {
			echo '<b class="tk-date">' . esc_html( wp_date( $fmt, $it['time'] ) ) . '</b> ';
		}
		if ( ! empty( $it['url'] ) ) {
			echo '<a href="' . esc_url( $it['url'] ) . '" target="_blank" rel="noopener"' . ( $copy ? ' tabindex="-1"' : '' ) . '>' . esc_html( $it['title'] ) . '</a>';
		} else {
			echo esc_html( $it['title'] );
		}
		if ( ! empty( $it['place'] ) ) {
			echo ' <small class="tk-place">' . esc_html( $it['place'] ) . '</small>';
		}
		echo '</span>';
	}
}
