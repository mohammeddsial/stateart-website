<?php
/**
 * Stateart dashboard in wp-admin: Desk, marketing, Google Analytics and Search Console on one screen.
 *
 * Desk numbers come from the Stateart Desk plugin. Google numbers use the site's existing Site Kit
 * connection and are kept in one option per period, so opening the page never waits for Google.
 *
 * @package Stateart
 */

defined( 'ABSPATH' ) || exit;

const STATEART_DASH_RANGES = array( 7, 28, 90 );
const STATEART_DASH_EVENTS = array( 'whatsapp_click', 'call_click', 'quotation_start', 'generate_lead' );

add_action( 'admin_menu', static function () {
	add_menu_page( 'Stateart Dashboard', 'Stateart Dashboard', 'manage_options', 'stateart-dashboard', 'stateart_dash_screen', 'dashicons-chart-area', 2 );
	remove_menu_page( 'stateart-dashboard' ); // The page stays; WordPress's own Dashboard link opens it.
	add_submenu_page( 'index.php', 'WordPress Home', 'WordPress Home', 'manage_options', 'index.php?view=wordpress' );
} );

/* wp-admin opens on the Stateart Dashboard. index.php?view=wordpress still shows WordPress's own home. */
add_action( 'load-index.php', static function () {
	if ( ! $_GET && 'GET' === $_SERVER['REQUEST_METHOD'] && current_user_can( 'manage_options' ) ) {
		wp_safe_redirect( admin_url( 'admin.php?page=stateart-dashboard' ) );
		exit;
	}
} );

/* Without its own link, the page needs its title set and the Dashboard link marked as current. */
add_action( 'load-toplevel_page_stateart-dashboard', static function () {
	$GLOBALS['title'] = 'Stateart Dashboard';
	add_filter( 'parent_file', static function () {
		return 'index.php';
	} );
	add_filter( 'submenu_file', static function () {
		return 'index.php';
	} );
} );

add_action( 'admin_enqueue_scripts', static function ( $hook ) {
	if ( 'toplevel_page_stateart-dashboard' !== $hook ) {
		return;
	}
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'stateart-dashboard', $uri . '/assets/css/dashboard.css', array(), filemtime( $dir . '/assets/css/dashboard.css' ) );
	wp_enqueue_script( 'stateart-dashboard', $uri . '/assets/js/dashboard.js', array(), filemtime( $dir . '/assets/js/dashboard.js' ), true );
	wp_add_inline_script(
		'stateart-dashboard',
		'window.STATEART_DASH=' . wp_json_encode(
			array(
				'site'   => esc_url_raw( rest_url( 'stateart/v1/dashboard' ) ),
				'google' => esc_url_raw( rest_url( 'stateart/v1/dashboard/google' ) ),
				'words'  => esc_url_raw( rest_url( 'stateart/v1/dashboard/keywords' ) ),
				'nonce'  => wp_create_nonce( 'wp_rest' ),
			),
			JSON_HEX_TAG | JSON_HEX_AMP
		) . ';',
		'before'
	);
} );

function stateart_dash_screen() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap sa-dash" id="sa-dash">
		<hr class="wp-header-end">
		<header class="sad-head">
			<div>
				<img class="sad-logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo/stateart-wordmark.svg' ); ?>" alt="Stateart" width="132" height="26">
				<h1>Business <span>Overview</span></h1>
			</div>
			<p class="sad-live" role="status"><i aria-hidden="true"></i><span id="sad-status">Loading…</span></p>
		</header>
		<div class="sad-bar">
			<div class="sad-ranges" role="group" aria-label="Period">
				<?php foreach ( STATEART_DASH_RANGES as $days ) : ?>
					<button type="button" data-days="<?php echo (int) $days; ?>" aria-pressed="<?php echo 28 === $days ? 'true' : 'false'; ?>">Last <?php echo (int) $days; ?> days</button>
				<?php endforeach; ?>
			</div>
			<button type="button" class="sad-refresh" id="sad-refresh" title="Desk figures update at once, Google figures at most every 5 minutes, site health at most every 15 minutes.">Update now</button>
		</div>
		<div id="sad-body" aria-busy="true"></div>
		<noscript><p>Turn on JavaScript to see the dashboard.</p></noscript>
	</div>
	<?php
}

add_action( 'rest_api_init', static function () {
	$args = array(
		'days'  => array(
			'default'           => 28,
			'sanitize_callback' => 'absint',
			'validate_callback' => static function ( $value ) {
				return in_array( (int) $value, STATEART_DASH_RANGES, true );
			},
		),
		'force' => array( 'default' => false, 'sanitize_callback' => 'rest_sanitize_boolean' ),
	);
	$allowed = static function () {
		return current_user_can( 'manage_options' );
	};
	register_rest_route( 'stateart/v1', '/dashboard', array(
		'methods'             => 'GET',
		'args'                => $args,
		'permission_callback' => $allowed,
		'callback'            => static function ( $request ) {
			return stateart_dash_response( stateart_dash_site( $request['days'] ) );
		},
	) );
	register_rest_route( 'stateart/v1', '/dashboard/keywords', array(
		'methods'             => 'POST',
		'permission_callback' => $allowed,
		'args'                => array( 'keywords' => array( 'required' => true, 'type' => 'string', 'maxLength' => 4000 ) ),
		'callback'            => static function ( $request ) {
			update_option( 'stateart_dash_keywords', stateart_dash_clean_keywords( $request['keywords'] ), false );
			return stateart_dash_response( array( 'keywords' => stateart_dash_keywords() ) );
		},
	) );
	register_rest_route( 'stateart/v1', '/dashboard/google', array(
		'methods'             => 'GET',
		'args'                => $args,
		'permission_callback' => $allowed,
		'callback'            => static function ( $request ) {
			if ( $request['force'] ) {
				stateart_dash_health_soon();
			}
			return stateart_dash_response( stateart_dash_google( $request['days'], $request['force'] ) );
		},
	) );
} );

/** Private figures: no browser, LiteSpeed or CDN copy. */
function stateart_dash_response( $data ) {
	do_action( 'litespeed_control_set_nocache', 'stateart-dashboard' );
	$response = new WP_REST_Response( $data );
	$response->header( 'Cache-Control', 'no-store, private' );
	return $response;
}

/* ---------- Desk and marketing ---------- */

function stateart_dash_site( $days ) {
	return array(
		'at'        => time(),
		'links'     => array(
			'desk'      => home_url( '/desk/' ),
			'marketing' => home_url( '/desk/marketing' ),
			'briefs'    => admin_url( 'edit.php?post_type=sa_brief' ),
			'clients'   => admin_url( 'edit.php?post_type=sa_brief&page=sa-subscribers' ),
			'rates'     => admin_url( 'admin.php?page=stateart-quotation-rates' ),
			'sitekit'   => admin_url( 'admin.php?page=googlesitekit-dashboard' ),
		),
		'desk'      => stateart_dash_desk( $days ),
		'marketing' => stateart_dash_campaigns(),
	);
}

function stateart_dash_has_table( $table ) {
	global $wpdb;
	return $table === $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) );
}

function stateart_dash_desk( $days ) {
	global $wpdb;
	if ( ! function_exists( '\Stateart\Desk\inbox_table' ) || ! defined( '\Stateart\Desk\QUEUES' ) ) {
		return null;
	}
	$inbox    = \Stateart\Desk\inbox_table();
	$projects = \Stateart\Desk\table();
	if ( ! stateart_dash_has_table( $inbox ) || ! stateart_dash_has_table( $projects ) ) {
		return null;
	}
	// The Desk home screen does the same, so both screens always show the same count.
	if ( function_exists( '\Stateart\Desk\sync_briefs' ) ) {
		\Stateart\Desk\sync_briefs();
	}
	$since  = time() - $days * DAY_IN_SECONDS;
	$desk   = home_url( '/desk/' );
	$stages = $wpdb->get_results( "SELECT JSON_UNQUOTE(JSON_EXTRACT(payload,'$.stage')) AS step, COUNT(*) AS total FROM $projects GROUP BY step", OBJECT_K );
	$queues = array(
		array(
			'label' => 'Incoming enquiries',
			'value' => (int) $wpdb->get_var( "SELECT COUNT(*) FROM $inbox WHERE state='open'" ),
			'url'   => add_query_arg( 'view', 'inbox', $desk ),
		),
	);
	foreach ( \Stateart\Desk\QUEUES as $key => $steps ) {
		$count = 0;
		foreach ( $steps as $step ) {
			$count += (int) ( $stages[ $step ]->total ?? 0 );
		}
		$queues[] = array(
			'label' => \Stateart\Desk\QUEUE_LABELS[ $key ] ?? $key,
			'value' => $count,
			'url'   => add_query_arg( array( 'view' => 'projects', 'queue' => $key ), $desk ),
		);
	}
	// An order counts once Sales confirms the advance. Its value is the approved quote.
	$orders = $wpdb->get_row( $wpdb->prepare(
		"SELECT COUNT(*) AS total, COALESCE(SUM(CAST(JSON_UNQUOTE(JSON_EXTRACT(payload,
			CONCAT('$.quotes[',CAST(JSON_UNQUOTE(JSON_EXTRACT(payload,'$.approved_version')) AS SIGNED)-1,'].price'))) AS UNSIGNED)),0) AS value
		FROM $projects WHERE JSON_EXTRACT(payload,'$.advance')>0 AND JSON_EXTRACT(payload,'$.approved_at')>=%d",
		$since
	) );
	$sources = $wpdb->get_results( $wpdb->prepare(
		"SELECT source AS label, COUNT(*) AS value FROM $inbox WHERE updated>=%s GROUP BY source ORDER BY value DESC, source LIMIT 8",
		gmdate( 'Y-m-d H:i:s', $since )
	) );
	$recent = $wpdb->get_results( "SELECT id,source,client,phone,email,title,state,updated FROM $inbox ORDER BY updated DESC, id DESC LIMIT 6" );
	return array(
		'queues'  => $queues,
		'orders'  => (int) ( $orders->total ?? 0 ),
		'value'   => (int) ( $orders->value ?? 0 ),
		'sources' => array_map( static function ( $row ) {
			return array( 'label' => $row->label, 'value' => (int) $row->value );
		}, $sources ),
		'recent'  => array_map( static function ( $row ) use ( $desk ) {
			return array(
				'title'  => $row->title,
				'client' => $row->client ? $row->client : ( $row->phone ? $row->phone : $row->email ),
				'source' => $row->source,
				'state'  => $row->state,
				'at'     => (int) strtotime( $row->updated . ' UTC' ),
				'url'    => add_query_arg( 'enquiry', (int) $row->id, $desk ),
			);
		}, $recent ),
	);
}

/** Tracked posts, as counted by the Desk's own marketing report. */
function stateart_dash_campaigns() {
	if ( ! function_exists( '\Stateart\Desk\marketing_posts' ) || ! function_exists( '\Stateart\Desk\marketing_stats' ) ) {
		return null;
	}
	$posts  = \Stateart\Desk\marketing_posts();
	$stats  = \Stateart\Desk\marketing_stats();
	$google = get_option( 'sa_marketing_ga', array() );
	$rows   = array();
	$total  = array_fill_keys( array( 'sessions', 'clicks', 'enquiries', 'quotes', 'orders', 'value_pkr' ), 0 );
	foreach ( $posts as $key => $post ) {
		$row  = (array) ( $google['rows'][ $key ] ?? array() ) + (array) ( $stats[ $key ] ?? array() );
		$item = array(
			'name'   => $post['name'],
			'source' => \Stateart\Desk\REFERRALS[ $post['source'] ] ?? ucfirst( $post['source'] ),
		);
		foreach ( $total as $field => $sum ) {
			$item[ $field ]  = (int) ( $row[ $field ] ?? 0 );
			$total[ $field ] = $sum + $item[ $field ];
		}
		if ( $item['sessions'] || $item['clicks'] || $item['enquiries'] ) {
			$rows[] = $item;
		}
	}
	usort( $rows, static function ( $a, $b ) {
		return array( $b['orders'], $b['enquiries'], $b['sessions'] ) <=> array( $a['orders'], $a['enquiries'], $a['sessions'] );
	} );
	return array( 'total' => $total, 'rows' => array_slice( $rows, 0, 8 ), 'posts' => count( $posts ) );
}

/* ---------- Google, through Site Kit ---------- */

/**
 * Saved Google figures, renewed when older than an hour (or five minutes on request).
 * A failed renewal keeps the last good figures and waits ten minutes before trying again.
 */
function stateart_dash_google( $days, $force = false ) {
	$saved = stateart_dash_google_saved( $days );
	$age   = time() - (int) ( $saved['at'] ?? 0 );
	$wait  = 'stateart_dash_wait_' . $days;
	if ( $age > ( $force ? 5 * MINUTE_IN_SECONDS : HOUR_IN_SECONDS ) && ( $force || ! get_transient( $wait ) ) ) {
		// Several open tabs must not all ask Google at once.
		set_transient( $wait, 1, 10 * MINUTE_IN_SECONDS );
		$fresh = $saved;
		foreach ( array( 'analytics' => 'stateart_dash_analytics', 'search' => 'stateart_dash_search' ) as $part => $load ) {
			try {
				$fresh[ $part ]            = $load( $days );
				$fresh['failed'][ $part ] = false;
			} catch ( \Throwable $e ) {
				$fresh['failed'][ $part ] = true;
				if ( class_exists( '\Google\Site_Kit\Plugin' ) ) {
					error_log( 'Stateart dashboard: ' . $part . ' ' . get_class( $e ) . ' ' . (int) $e->getCode() );
				}
			}
		}
		if ( ! array_filter( $fresh['failed'] ) ) {
			delete_transient( $wait );
		}
		if ( in_array( false, $fresh['failed'], true ) ) {
			$fresh['at'] = time();
		}
		update_option( 'stateart_dash_google_' . $days, $fresh, false );
		$saved = $fresh;
	}
	$saved['connected'] = class_exists( '\Google\Site_Kit\Plugin' );
	$saved['now']       = $saved['connected'] ? stateart_dash_realtime() : null;
	$saved['seo']       = array(
		'ranks'  => isset( $saved['search']['ranks'] ) ? stateart_dash_ranks( $saved['search']['ranks'], $saved['search']['earlier'] ) : null,
		'health' => get_option( 'stateart_dash_health', null ),
	);
	unset( $saved['search']['ranks'], $saved['search']['earlier'] ); // Up to 2,000 rows the page does not need.
	return $saved;
}

function stateart_dash_google_saved( $days ) {
	$saved = get_option( 'stateart_dash_google_' . $days, array() );
	return ( is_array( $saved ) ? $saved : array() ) + array( 'at' => 0, 'analytics' => null, 'search' => null, 'failed' => array() );
}

/** Settings and an authorised client for one Site Kit module, as the administrator who connected it. */
function stateart_dash_module( $module, $id ) {
	$settings = get_option( 'googlesitekit_' . $module . '_settings', array() );
	$owner    = (int) ( $settings['ownerID'] ?? 0 );
	if ( ! class_exists( '\Google\Site_Kit\Plugin' ) || empty( $settings[ $id ] ) || ! $owner || ! user_can( $owner, 'manage_options' ) ) {
		throw new \RuntimeException( 'Not connected' );
	}
	$context = \Google\Site_Kit\Plugin::instance()->context();
	$options = new \Google\Site_Kit\Core\Storage\User_Options( $context, $owner );
	$auth    = new \Google\Site_Kit\Core\Authentication\Authentication( $context, null, $options );
	return array( (string) $settings[ $id ], $auth->get_oauth_client()->get_client() );
}

function stateart_dash_names( $names ) {
	return array_map( static function ( $name ) {
		return array( 'name' => $name );
	}, $names );
}

/** GA4 rows as [ dimension values, numeric metric values ]. */
function stateart_dash_ga_rows( $report ) {
	$rows  = array();
	$value = static function ( $item ) {
		return $item->getValue();
	};
	foreach ( $report->getRows() ?? array() as $row ) {
		$rows[] = array(
			array_map( $value, $row->getDimensionValues() ?? array() ),
			array_map( 'floatval', array_map( $value, $row->getMetricValues() ?? array() ) ),
		);
	}
	return $rows;
}

function stateart_dash_analytics( $days ) {
	list( $property, $client ) = stateart_dash_module( 'analytics-4', 'propertyID' );
	$now   = array( 'startDate' => ( $days - 1 ) . 'daysAgo', 'endDate' => 'today', 'name' => 'now' );
	$past  = array( 'startDate' => ( 2 * $days - 1 ) . 'daysAgo', 'endDate' => $days . 'daysAgo', 'name' => 'past' );
	$hosts = array( 'filter' => array( 'fieldName' => 'hostName', 'inListFilter' => array( 'values' => stateart_dash_hosts() ) ) );
	$ask   = static function ( $dimensions, $metrics, $extra = array() ) use ( $now, $hosts ) {
		return $extra + array(
			'dateRanges'      => array( $now ),
			'dimensions'      => stateart_dash_names( $dimensions ),
			'metrics'         => stateart_dash_names( $metrics ),
			'dimensionFilter' => $hosts,
			'limit'           => 8,
		);
	};
	$top      = static function ( $metric ) {
		return array( 'orderBys' => array( array( 'desc' => true, 'metric' => array( 'metricName' => $metric ) ) ) );
	};
	$events   = array( 'filter' => array( 'fieldName' => 'eventName', 'inListFilter' => array( 'values' => STATEART_DASH_EVENTS ) ) );
	$requests = array(
		'totals'   => $ask( array(), array( 'activeUsers', 'sessions', 'screenPageViews', 'engagementRate' ), array( 'dateRanges' => array( $now, $past ) ) ),
		'daily'    => $ask( array( 'date' ), array( 'activeUsers' ), array( 'limit' => 100 ) ),
		'channels' => $ask( array( 'sessionDefaultChannelGroup' ), array( 'sessions' ), $top( 'sessions' ) ),
		'sources'  => $ask( array( 'sessionSource' ), array( 'sessions' ), $top( 'sessions' ) ),
		'pages'    => $ask( array( 'pagePath' ), array( 'screenPageViews' ), $top( 'screenPageViews' ) ),
		'cities'   => $ask( array( 'city' ), array( 'activeUsers' ), $top( 'activeUsers' ) ),
		'events'   => $ask( array( 'eventName' ), array( 'eventCount' ), array( 'dimensionFilter' => array( 'andGroup' => array( 'expressions' => array( $hosts, $events ) ) ) ) ),
	);
	$api      = new \Google\Site_Kit_Dependencies\Google\Service\AnalyticsData( $client );
	$rows     = array();
	foreach ( array_chunk( $requests, 5, true ) as $batch ) { // Google takes five reports at a time.
		$reports = $api->properties->batchRunReports(
			'properties/' . $property,
			new \Google\Site_Kit_Dependencies\Google\Service\AnalyticsData\BatchRunReportsRequest( array( 'requests' => array_values( $batch ) ) )
		)->getReports();
		foreach ( array_keys( $batch ) as $i => $name ) {
			$rows[ $name ] = stateart_dash_ga_rows( $reports[ $i ] );
		}
	}
	return stateart_dash_analytics_shape( $rows, $days );
}

function stateart_dash_hosts() {
	$host = preg_replace( '/^www\./', '', strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) ) );
	return array( $host, 'www.' . $host );
}

function stateart_dash_analytics_shape( $rows, $days ) {
	$totals = array( 'now' => array( 0, 0, 0, 0 ), 'past' => array( 0, 0, 0, 0 ) );
	foreach ( $rows['totals'] as $row ) {
		$totals[ end( $row[0] ) ] = $row[1]; // Google adds the date range name as the last dimension.
	}
	$list = static function ( $items ) {
		return array_map( static function ( $row ) {
			return array( 'label' => (string) $row[0][0], 'value' => (int) $row[1][0] );
		}, $items );
	};
	$found = array();
	foreach ( $rows['daily'] as $row ) {
		$found[ preg_replace( '/^(\d{4})(\d\d)(\d\d)$/', '$1-$2-$3', $row[0][0] ) ] = (int) $row[1][0];
	}
	$daily = array();
	$today = new DateTimeImmutable( 'today', new DateTimeZone( 'Asia/Karachi' ) ); // The property's own time zone.
	for ( $i = $days - 1; $i >= 0; $i-- ) {
		$day     = $today->modify( "-$i days" )->format( 'Y-m-d' );
		$daily[] = array( $day, $found[ $day ] ?? 0 );
	}
	$events = array_fill_keys( STATEART_DASH_EVENTS, 0 );
	foreach ( $rows['events'] as $row ) {
		$events[ $row[0][0] ] = (int) $row[1][0];
	}
	return array(
		'totals'   => $totals,
		'daily'    => $daily,
		'channels' => $list( $rows['channels'] ),
		'sources'  => $list( $rows['sources'] ),
		'pages'    => $list( $rows['pages'] ),
		'cities'   => $list( $rows['cities'] ),
		'events'   => $events,
	);
}

/** People on the site in the last 30 minutes. Null when Google does not answer. */
function stateart_dash_realtime() {
	$saved = get_transient( 'stateart_dash_now' );
	if ( is_array( $saved ) ) {
		return $saved[0];
	}
	try {
		list( $property, $client ) = stateart_dash_module( 'analytics-4', 'propertyID' );
		$api    = new \Google\Site_Kit_Dependencies\Google\Service\AnalyticsData( $client );
		$report = $api->properties->runRealtimeReport(
			'properties/' . $property,
			new \Google\Site_Kit_Dependencies\Google\Service\AnalyticsData\RunRealtimeReportRequest( array( 'metrics' => stateart_dash_names( array( 'activeUsers' ) ) ) )
		);
		$rows  = stateart_dash_ga_rows( $report );
		$count = (int) ( $rows[0][1][0] ?? 0 );
		$keep  = 50;
	} catch ( \Throwable $e ) {
		$count = null;
		$keep  = 10 * MINUTE_IN_SECONDS;
	}
	set_transient( 'stateart_dash_now', array( $count ), $keep );
	return $count;
}

function stateart_dash_search( $days ) {
	list( $property, $client ) = stateart_dash_module( 'search-console', 'propertyID' );
	$api  = new \Google\Site_Kit_Dependencies\Google\Service\SearchConsole( $client );
	$ask  = static function ( $dimension, $start, $end, $limit ) use ( $api, $property ) {
		$request = new \Google\Site_Kit_Dependencies\Google\Service\SearchConsole\SearchAnalyticsQueryRequest();
		$request->setDimensions( array( $dimension ) );
		$request->setStartDate( $start );
		$request->setEndDate( $end );
		$request->setDataState( 'all' );
		$request->setRowLimit( $limit );
		$rows = array();
		foreach ( $api->searchanalytics->query( $property, $request )->getRows() ?? array() as $row ) {
			$rows[] = array( $row->getKeys()[0], (int) $row->getClicks(), (int) $row->getImpressions(), (float) $row->getPosition() );
		}
		return $rows;
	};
	// Google reports a few days late, so the period ends on the last day it has.
	$today = new DateTimeImmutable( 'today', new DateTimeZone( 'America/Los_Angeles' ) );
	$dates = $ask( 'date', $today->modify( '-' . ( 2 * $days + 5 ) . ' days' )->format( 'Y-m-d' ), $today->format( 'Y-m-d' ), 1000 );
	$end   = $dates ? max( array_column( $dates, 0 ) ) : $today->format( 'Y-m-d' );
	$start = ( new DateTimeImmutable( $end ) )->modify( '-' . ( $days - 1 ) . ' days' )->format( 'Y-m-d' );
	$before  = array(
		( new DateTimeImmutable( $start ) )->modify( '-' . $days . ' days' )->format( 'Y-m-d' ),
		( new DateTimeImmutable( $start ) )->modify( '-1 day' )->format( 'Y-m-d' ),
	);
	$queries = $ask( 'query', $start, $end, 2000 );
	$earlier = array_column( $ask( 'query', $before[0], $before[1], 2000 ), 3, 0 );
	$ranks   = array();
	foreach ( $queries as $row ) {
		$ranks[] = array( $row[0], $row[1], $row[2], round( $row[3], 1 ), isset( $earlier[ $row[0] ] ) ? round( $earlier[ $row[0] ], 1 ) : null );
	}
	return stateart_dash_search_shape( $dates, $end, $days ) + array(
		'queries' => array_slice( $queries, 0, 10 ),
		'pages'   => $ask( 'page', $start, $end, 8 ),
		'ranks'   => $ranks,
		'earlier' => count( $earlier ),
	);
}

function stateart_dash_search_shape( $dates, $end, $days ) {
	$found  = array_column( $dates, null, 0 );
	$last   = new DateTimeImmutable( $end );
	$daily  = array();
	$totals = array( 'now' => array( 0, 0, 0.0 ), 'past' => array( 0, 0, 0.0 ) );
	for ( $i = 2 * $days - 1; $i >= 0; $i-- ) {
		$day  = $last->modify( "-$i days" )->format( 'Y-m-d' );
		$row  = $found[ $day ] ?? array( $day, 0, 0, 0.0 );
		$part = $i < $days ? 'now' : 'past';
		$totals[ $part ][0] += $row[1];
		$totals[ $part ][1] += $row[2];
		$totals[ $part ][2] += $row[3] * $row[2]; // Weight the position by impressions, as Search Console does.
		if ( 'now' === $part ) {
			$daily[] = array( $day, $row[1], $row[2] );
		}
	}
	foreach ( $totals as $part => $sum ) {
		$totals[ $part ][2] = $sum[1] ? round( $sum[2] / $sum[1], 1 ) : 0;
	}
	return array( 'end' => $end, 'totals' => $totals, 'daily' => $daily );
}

/* ---------- SEO: rankings and site health ---------- */

/** Searches Stateart wants to be found for. Edited on the dashboard. */
function stateart_dash_keywords() {
	$saved = get_option( 'stateart_dash_keywords' );
	return is_array( $saved ) ? $saved : array(
		'sign board lahore', '3d sign board price in lahore', 'printing press lahore', 'printing lahore', 'flex printing lahore',
		'outdoor advertising lahore', 'advertising agency lahore', 'smd screen lahore', 'exhibition stall lahore', 'trophy shop lahore',
	);
}

function stateart_dash_clean_keywords( $text ) {
	$words = array();
	foreach ( preg_split( '/[\r\n]+/', (string) $text ) as $line ) {
		$line = mb_substr( stateart_dash_plain_query( sanitize_text_field( $line ) ), 0, 100 );
		if ( '' !== $line ) {
			$words[ $line ] = $line;
		}
	}
	return array_slice( array_values( $words ), 0, 30 );
}

function stateart_dash_plain_query( $query ) {
	return trim( preg_replace( '/\s+/u', ' ', mb_strtolower( $query ) ) );
}

/** Rankings from Search Console rows: query, clicks, impressions, position, earlier position. */
function stateart_dash_ranks( $rows, $earlier ) {
	$groups = array( 'Top 3' => 0, 'Positions 4 to 10' => 0, 'Positions 11 to 20' => 0, 'Below 20' => 0 );
	$found  = array();
	$close  = array();
	foreach ( $rows as $row ) {
		$place = $row[3];
		$group = $place <= 3 ? 'Top 3' : ( $place <= 10 ? 'Positions 4 to 10' : ( $place <= 20 ? 'Positions 11 to 20' : 'Below 20' ) );
		$groups[ $group ]++;
		$found[ stateart_dash_plain_query( $row[0] ) ] = $row;
		if ( $place > 3 && $place <= 20 ) {
			$close[] = $row;
		}
	}
	usort( $close, static function ( $a, $b ) {
		return array( $b[2], $a[3] ) <=> array( $a[2], $b[3] );
	} );
	$targets = array();
	foreach ( stateart_dash_keywords() as $word ) {
		$row       = $found[ $word ] ?? null;
		$targets[] = array( $word, $row[1] ?? 0, $row[2] ?? 0, $row[3] ?? null, $row[4] ?? null );
	}
	return array( 'total' => count( $rows ), 'groups' => $groups, 'targets' => $targets, 'close' => array_slice( $close, 0, 10 ), 'earlier' => (int) $earlier );
}

/**
 * Once a day: sitemap, index status of the main pages and Google's own page test.
 * Each part is saved on its own, so a slow or failed one does not lose the others.
 */
function stateart_dash_health() {
	try {
		list( $property, $client ) = stateart_dash_module( 'search-console', 'propertyID' );
	} catch ( \Throwable $e ) {
		return;
	}
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 240 );
	}
	$parts = array(
		'sitemap' => static function () use ( $property, $client ) {
			return stateart_dash_sitemap( $property, $client );
		},
		'index'   => static function () use ( $property, $client ) {
			return stateart_dash_index( $property, $client );
		},
		'speed'   => static function () use ( $client ) {
			return stateart_dash_speed( $client );
		},
	);
	foreach ( $parts as $part => $load ) {
		try {
			$data = $load();
		} catch ( \Throwable $e ) {
			error_log( 'Stateart dashboard: ' . $part . ' ' . get_class( $e ) . ' ' . (int) $e->getCode() );
			continue;
		}
		$saved          = (array) get_option( 'stateart_dash_health', array() );
		$saved[ $part ] = array( 'at' => time(), 'data' => $data );
		update_option( 'stateart_dash_health', $saved, false );
	}
}

function stateart_dash_sitemap( $property, $client ) {
	$api  = new \Google\Site_Kit_Dependencies\Google\Service\SearchConsole( $client );
	$maps = array();
	foreach ( $api->sitemaps->listSitemaps( $property )->getSitemap() ?? array() as $map ) {
		$maps[] = array(
			'path'     => $map->getPath(),
			'read'     => (string) $map->getLastDownloaded(),
			'pending'  => (bool) $map->getIsPending(),
			'errors'   => (int) $map->getErrors(),
			'warnings' => (int) $map->getWarnings(),
		);
	}
	return $maps;
}

function stateart_dash_index( $property, $client ) {
	$api   = new \Google\Site_Kit_Dependencies\Google\Service\SearchConsole( $client );
	$pages = array();
	foreach ( array( '/', '/services/', '/services/printing/', '/services/signage/', '/services/outdoor-advertising/', '/case-studies/', '/printing-press/', '/calculator/', '/about/', '/contact/', '/urdu/' ) as $path ) {
		$request = new \Google\Site_Kit_Dependencies\Google\Service\SearchConsole\InspectUrlIndexRequest();
		$request->setSiteUrl( $property );
		$request->setInspectionUrl( home_url( $path ) );
		$status  = $api->urlInspection_index->inspect( $request )->getInspectionResult()->getIndexStatusResult();
		$pages[] = array(
			'path'    => $path,
			'indexed' => 'PASS' === $status->getVerdict(),
			'state'   => (string) $status->getCoverageState(),
			'crawled' => (string) $status->getLastCrawlTime(),
		);
	}
	return $pages;
}

function stateart_dash_speed( $client ) {
	$api    = new \Google\Site_Kit_Dependencies\Google\Service\PagespeedInsights( $client );
	$result = $api->pagespeedapi->runpagespeed( home_url( '/' ), array( 'strategy' => 'mobile', 'category' => array( 'PERFORMANCE', 'SEO', 'ACCESSIBILITY', 'BEST_PRACTICES' ) ) )->getLighthouseResult();
	$groups = $result->getCategories();
	// Google's library keeps this one under its dashed name, where the getter does not look.
	$dashed    = $groups instanceof \ArrayAccess ? ( $groups['best-practices'] ?? null ) : null;
	$practices = is_array( $dashed ) ? ( $dashed['score'] ?? null ) : ( is_object( $dashed ) ? ( $dashed->score ?? null ) : null );
	$score     = static function ( $group ) {
		return $group && null !== $group->getScore() ? (int) round( 100 * $group->getScore() ) : null;
	};
	return array(
		'speed'         => $score( $groups->getPerformance() ),
		'seo'           => $score( $groups->getSeo() ),
		'accessibility' => $score( $groups->getAccessibility() ),
		'practices'     => $score( $groups->getBestPractices() ) ?? ( is_numeric( $practices ) ? (int) round( 100 * $practices ) : null ),
	);
}

/* "Update now" also renews the site health in the background, at most every 15 minutes. */
function stateart_dash_health_soon() {
	$saved = (array) get_option( 'stateart_dash_health', array() );
	if ( class_exists( '\Google\Site_Kit\Plugin' ) && time() - (int) ( $saved['speed']['at'] ?? 0 ) > 15 * MINUTE_IN_SECONDS && ! get_transient( 'stateart_dash_health_wait' ) ) {
		set_transient( 'stateart_dash_health_wait', 1, 15 * MINUTE_IN_SECONDS );
		wp_schedule_single_event( time(), 'stateart_dash_health' );
	}
}

/* Keep the main period warm even when nobody has the page open. */
add_action( 'init', static function () {
	if ( ! wp_next_scheduled( 'stateart_dash_refresh' ) ) {
		wp_schedule_event( time() + 5 * MINUTE_IN_SECONDS, 'hourly', 'stateart_dash_refresh' );
	}
	if ( ! wp_next_scheduled( 'stateart_dash_health' ) ) {
		wp_schedule_event( time() + MINUTE_IN_SECONDS, 'daily', 'stateart_dash_health' );
	}
} );
add_action( 'stateart_dash_refresh', static function () {
	if ( class_exists( '\Google\Site_Kit\Plugin' ) ) {
		stateart_dash_google( 28, true );
	}
} );
add_action( 'stateart_dash_health', 'stateart_dash_health' );
add_action( 'switch_theme', static function () {
	wp_clear_scheduled_hook( 'stateart_dash_health' );
	wp_clear_scheduled_hook( 'stateart_dash_refresh' );
} );
