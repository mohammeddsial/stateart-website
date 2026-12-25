<?php
/** Run from this theme's root with php tests/events.test.php. */
define( 'ABSPATH', __DIR__ );
function add_action( ...$args ) {}
require dirname( __DIR__ ) . '/inc/events.php';

function check( $ok, $what ) {
	if ( ! $ok ) {
		throw new RuntimeException( $what );
	}
}

$csv = "title,start_date,end_date,city,venue,source,source_url\n"
	. "Later Show,2027-03-01,2027-03-02,Lahore,Expo Centre Lahore,PakExcel,https://pakexcel.com/node/2\n"
	. "Ends Today,2026-12-20,2026-12-26,Lahore,,Ticketwala,https://ticketwala.pk/event/a\n"
	. "Past,2026-12-01,2026-12-25,Lahore,,Ticketwala,https://ticketwala.pk/event/b\n"
	. "\"Comma, Show\",2027-01-07,,Lahore,,PakExcel,javascript:alert(1)\n"
	. "Bad Date,soon,soon,Lahore,,PakExcel,https://pakexcel.com/node/3\n"
	. ",2027-01-01,2027-01-01,Lahore,,PakExcel,https://pakexcel.com/node/4\n"
	. "Other City,2027-01-01,2027-01-01,Karachi,,PakExcel,https://pakexcel.com/node/5\n";

$got = stateart_events_parse( $csv, '2026-12-26' );
check( array_column( $got, 'title' ) === array( 'Ends Today', 'Comma, Show', 'Later Show' ), 'Upcoming Lahore events, soonest first' );
check( '2027-01-07' === $got[1]['end_date'], 'Missing end date falls back to start date' );
check( '' === $got[1]['source_url'], 'Non-web link dropped' );
check( array() === stateart_events_parse( '', '2026-12-26' ), 'Empty text' );
check( '7–9 Jan 2027' === stateart_events_dates( '2027-01-07', '2027-01-09' ), 'Same month range' );
check( '30 Dec 2026' === stateart_events_dates( '2026-12-30', '2026-12-30' ), 'Single day' );
check( '24 Dec 2026 – 10 Jan 2027' === stateart_events_dates( '2026-12-24', '2027-01-10' ), 'Range across years' );
$shipped = stateart_events_parse( file_get_contents( dirname( __DIR__ ) . '/assets/data/events.csv' ), '2026-12-26' );
check( 40 === count( $shipped ), 'Shipped file rows' );
$week = stateart_events_week( $got, '2026-12-26' );
check( array_column( $week, 'title' ) === array( 'Ends Today' ), 'Only events within seven days' );
check( array_column( stateart_events_week( $got, '2026-12-31' ), 'title' ) === array( 'Comma, Show' ), 'Start on day seven counts' );
check( 11 === count( stateart_events_week( $shipped, '2026-12-26' ) ), 'Shipped file, this week' );
echo "PASS events.\n";
