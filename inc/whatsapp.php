<?php
/** Stateart Smart Estimator and WhatsApp service menus. */
defined( 'ABSPATH' ) || exit;

// Only public channel names and a fixed destination. Never put a client identifier in a link.
function stateart_wa_sources() {
	return array( 'facebook', 'instagram', 'youtube', 'x', 'linkedin', 'tiktok', 'pinterest', 'threads', 'behance', 'google', 'bing', 'website', 'google_ads', 'bing_ads', 'facebook_ads', 'instagram_ads', 'meta_ads', 'google_business' );
}

add_action( 'parse_request', static function() {
	$path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
	if ( ! preg_match( '~^/wa/([a-z_]+)/?$~D', (string) $path, $match )
		|| ! in_array( $match[1], stateart_wa_sources(), true )
		|| ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true ) ) return;
	$url = 'https://wa.me/' . stateart_wa_number() . '?text=' . rawurlencode( 'Hi [SA:' . $match[1] . ']' );
	$script = '/assets/js/lead-tracking.js';
	status_header( 200 );
	nocache_headers();
	header( 'X-Robots-Tag: noindex, nofollow' );
	header( 'Referrer-Policy: no-referrer' );
	header( 'Content-Type: text/html; charset=UTF-8' );
	if ( 'HEAD' === $_SERVER['REQUEST_METHOD'] ) exit;
	?>
	<!doctype html><html lang="en"><head>
	<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
	<title>WhatsApp Stateart Pakistan</title>
	<style>body{font:1rem/1.6 system-ui;color:#17294f;display:grid;place-items:center;min-height:90vh;text-align:center}a{display:inline-block;padding:.8rem 1.3rem;background:#17294f;color:white;border-radius:.5rem}</style>
	</head><body><main><strong>Stateart Pakistan</strong><p>Opening WhatsApp…</p>
	<a id="sa-chat" rel="nofollow noreferrer" href="<?php echo esc_url( $url ); ?>">Continue to WhatsApp</a></main>
	<script data-no-defer="1" data-no-optimize="1" src="<?php echo esc_url( get_template_directory_uri() . $script . '?v=' . filemtime( get_template_directory() . $script ) ); ?>"></script>
	</body></html>
	<?php
	exit;
}, -110 );

function stateart_wa_catalog() {
	$groups = array(
		'print' => array( 'Print & packaging', 'پرنٹنگ اور پیکیجنگ', array(
			'printing' => 'Printing|پرنٹنگ', 'flex' => 'Flex printing|فلیکس پرنٹنگ',
			'packaging' => 'Packaging design|پیکیجنگ ڈیزائن', 'albums' => 'Albums|البمز',
		) ),
		'signs' => array( 'Signs & screens', 'سائن بورڈ اور سکرین', array(
			'signage' => 'Signage|سائن ایج', '3d-sign-boards' => '3D sign boards|3D سائن بورڈ',
			'smd' => 'SMD screens|ایس ایم ڈی سکرین', 'lights' => 'Lights|لائٹس',
		) ),
		'events' => array( 'Exhibitions & events', 'نمائشیں اور تقریبات', array(
			'exhibition-stands' => 'Exhibition stands|نمائشی سٹینڈز', 'exhibition-stall-fabrication' => 'Stall fabrication|سٹال کی تیاری',
			'events-stages' => 'Events & stages|تقریبات اور سٹیج', 'festive-decor' => 'Festive & Ramadan decor|تہوار اور رمضان کی سجاوٹ',
		) ),
		'brand' => array( 'Branding & advertising', 'برانڈنگ اور اشتہار', array(
			'branding' => 'Branding|برانڈنگ', 'retail-branding' => 'Retail branding|ریٹیل برانڈنگ',
			'vehicle-branding' => 'Vehicle branding|گاڑیوں کی برانڈنگ', 'outdoor-advertising' => 'Outdoor advertising|آؤٹ ڈور اشتہار',
			'billboard-advertising' => 'Billboards|بل بورڈز', 'flags' => 'Flags|جھنڈے',
		) ),
		'build' => array( 'Interiors & production', 'انٹیریئر اور پروڈکشن', array(
			'interiors-fit-outs' => 'Interiors & fit-outs|انٹیریئر اور فٹ آؤٹ', 'architectural-models' => 'Architectural models|آرکیٹیکچرل ماڈلز',
			'sculptures-monuments' => 'Sculptures & monuments|مجسمے اور یادگاریں', 'custom-calligraphy' => 'Custom calligraphy|خطاطی',
			'project-execution' => 'Project execution|پراجیکٹ کی تکمیل',
		) ),
		'gifts' => array( 'Gifts & awards', 'تحائف اور ایوارڈز', array(
			'corporate-gifts' => 'Corporate gifts & awards|کارپوریٹ تحائف', 'medals' => 'Medals|میڈلز', 'trophies' => 'Trophies|ٹرافیاں',
		) ),
	);
	// Keep the familiar short titles and aliases, then add published estimator pages.
	$known = array();
	foreach ( $groups as $group ) {
		$known += $group[2];
	}
	foreach ( stateart_estimator_directory() as $page ) {
		$id = $page['id'];
		if ( isset( $known[ $id ] ) || in_array( $id, array( 'cards', '.', '..' ), true ) || preg_match( '~[/\\\\\x00-\x1F]~', $id ) ) continue;
		$key = $page['media'] ? 'media' : 'other';
		if ( ! isset( $groups[ $key ] ) ) {
			$groups[ $key ] = $page['media']
				? array( 'Media & campaigns', 'میڈیا اور مہمات', array() )
				: array( 'Other services', 'دیگر خدمات', array() );
		}
		$labels = str_replace( '|', '–', array( $page['name'], $page['ur'] ) );
		$groups[ $key ][2][ $id ] = implode( '|', $labels );
	}
	return $groups;
}

// Keep action IDs within WhatsApp's limit even for long WordPress permalinks.
function stateart_wa_service_key( $slug ) {
	return ! preg_match( '/^[a-zA-Z0-9_-]{1,180}$/D', (string) $slug ) ? '~' . hash( 'sha256', $slug ) : $slug;
}

function stateart_wa_short_label( $text, $length ) {
	if ( preg_match( '/^(.{' . ( $length - 1 ) . '})../us', $text, $match ) ) {
		return rtrim( $match[1] ) . '…';
	}
	return $text;
}

function stateart_wa_text( $body ) {
	return array( 'type' => 'text', 'text' => array( 'preview_url' => false, 'body' => $body ) );
}

function stateart_wa_list( $body, $options, $ur ) {
	$rows = array();
	foreach ( $options as $id => $label ) {
		$row = array( 'id' => $id, 'title' => stateart_wa_short_label( $label, 24 ) );
		if ( $label !== $row['title'] ) $row['description'] = stateart_wa_short_label( $label, 72 );
		$rows[] = $row;
	}
	return array(
		'type' => 'interactive',
		'interactive' => array(
			'type' => 'list', 'body' => array( 'text' => stateart_wa_short_label( $body, 1024 ) ),
			'action' => array(
				'button' => $ur ? 'انتخاب کریں' : 'Choose an option',
				'sections' => array( array( 'rows' => $rows ) ),
			),
		),
	);
}

// Keep the English menu in sync with the WhatsApp Business /welcome quick reply.
function stateart_wa_welcome() {
	return "Assalam o Alaikum! 👋\n\n"
		. "Welcome to Stateart Pakistan. Thank you for contacting us.\n\n"
		. "To prepare your quotation, please share the following details.\n\n"
		. "• Your name and company\n"
		. "• Required service\n"
		. "• Size and quantity\n"
		. "• Reference pictures, artwork or PDF\n"
		. "• Delivery or installation location\n"
		. "• Required completion date\n"
		. "• Email address\n\n"
		. "Our estimation team will review your requirements and prepare a quotation.\n\n"
		. "Explore our services\n" . home_url( '/services/' ) . "\n\nStateart Pakistan";
}

// The main menu and service shortcuts use the same private, expiring chat reference.
function stateart_wa_estimator( $from, $key, $message, $ur, $slug = '', $name = '' ) {
	$expires = (int) ( $message['timestamp'] ?? 0 ) + 23 * HOUR_IN_SECONDS;
	$lifetime = $expires - time();
	if ( $lifetime <= 0 ) return null;
	$ref = bin2hex( random_bytes( 16 ) );
	if ( false === set_transient( 'sa_wa_ref_' . $ref, array( $from, $key, $expires, stateart_ycloud_ready() ), $lifetime ) ) return null;
	$url = home_url( $ur ? '/urdu/estimator/' : '/estimator/' );
	if ( '' !== $slug ) $url .= '?tab=' . rawurlencode( $slug );
	$prompt = $ur
		? 'تفصیلات درج کریں، آرڈر کی درخواست دبائیں اور فارم بھیجیں۔ اسی چیٹ میں رسید کے لیے واٹس ایپ رسید کا انتخاب کریں۔ یہ ذاتی لنک ۲۳ گھنٹے تک کارآمد ہے۔'
		: 'Enter your details, tap Request order and submit the form. Select the WhatsApp receipt option to get a receipt in this chat. This private link expires in 23 hours.';
	$title = 'Stateart Smart Estimator' . ( $name ? ' · ' . $name : '' );
	return stateart_wa_text( $title . "\n" . $prompt . "\n" . $url . '#wa=' . $ref );
}

// Match a complete service name or slug only. Ordinary correspondence goes to the team.
function stateart_wa_service_command( $text ) {
	$normalise = static function ( $label ) {
		$label = str_replace( array( '-', '&', '+' ), array( ' ', ' and ', ' plus ' ), strtolower( $label ) );
		return trim( preg_replace( '/\s+/u', ' ', $label ) );
	};
	$query = $normalise( $text );
	if ( '' === $query || strlen( $query ) > 300 ) return '';
	foreach ( stateart_estimator_directory() as $service ) {
		foreach ( array( $service['id'], $service['name'], $service['ur'] ) as $label ) {
			if ( $query === $normalise( $label ) ) return 'service:' . stateart_wa_service_key( $service['id'] );
		}
	}
	return '';
}

function stateart_wa_reply( $from, $message ) {
	$key = 'sa_wa_' . hash_hmac( 'sha256', $from, wp_salt() );
	$choice = $message['interactive']['list_reply']['id'] ?? '';
	$text = strtolower( trim( $message['text']['body'] ?? '' ) );
	// Let tagged greetings open the menu without auto-replying to free text.
	if ( preg_match( '/^(.*?)\s*\[sa:([a-z_]+)\]$/D', $text, $tag ) && in_array( $tag[2], stateart_wa_sources(), true ) ) {
		$text = trim( $tag[1] );
		if ( 'hi stateart, i would like to discuss a project.' === $text ) $text = 'hi';
	}
	if ( ! is_string( $choice ) ) return null;
	if ( ! $choice ) {
		$commands = array(
			'hi' => 'menu', 'hello' => 'menu', 'hey' => 'menu', 'menu' => 'menu', 'start' => 'menu',
			'سلام' => 'ur', 'السلام علیکم' => 'ur', 'اردو' => 'ur', 'english' => 'en',
			'estimator' => 'calculator', 'smart estimator' => 'calculator', 'estimate' => 'calculator',
			'stateart smart estimator' => 'calculator', 'تخمینہ' => 'calculator',
			'services' => 'services', 'calculator' => 'calculator', 'quote' => 'quote', 'quotation' => 'quote',
			'explore services' => 'services', 'get a quotation' => 'quote', 'choose an option' => 'menu',
			'media planning' => 'service:media-planning', 'میڈیا پلاننگ' => 'service:media-planning',
			'team' => 'team', 'status' => 'status', 'portfolio' => 'portfolio',
		);
		$text = rtrim( $text, '!.?' );
		$choice = $commands[ $text ] ?? stateart_wa_service_command( $text );
		// Leave customer correspondence, files and conversations with staff alone.
		if ( ! $choice ) return null;
	}
	if ( in_array( $choice, array( 'ur', 'en' ), true ) ) {
		set_transient( $key . '_lang', $choice, DAY_IN_SECONDS );
		$choice = 'menu';
	}
	$ur = 'ur' === get_transient( $key . '_lang' );
	$back = array( 'menu' => $ur ? 'مرکزی مینیو' : 'Main menu' );
	$team = array( 'team' => $ur ? 'ٹیم سے بات کریں' : 'Talk to our team' );
	if ( 'team' === $choice ) {
		return stateart_wa_text( $ur ? 'اپنا سوال اسی چیٹ میں لکھیں یا 0328 6132802 پر کال کریں۔' : 'Leave your question in this chat for our team or call 0328 6132802. Type MENU to return.' );
	}
	if ( 'portfolio' === $choice ) {
		return stateart_wa_text( ( $ur ? 'ہمارے پراجیکٹس' : 'Explore our work' ) . "\n" . home_url( '/case-studies/' ) . "\nMENU" );
	}
	if ( 'status' === $choice ) {
		$last = get_transient( $key . '_last' );
		$body = $last ? ( $ur ? 'آخری موصولہ درخواست ' : 'Last request received ' ) . $last
			: ( $ur ? 'اس چیٹ میں حالیہ رسید نہیں ملی۔' : 'No recent receipt linked to this chat.' );
		return stateart_wa_list( $body, $team + $back, $ur );
	}
	if ( 'calculator' === $choice ) {
		return stateart_wa_estimator( $from, $key, $message, $ur );
	}
	list( $step, $slug ) = array_pad( explode( ':', $choice, 2 ), 2, '' );
	if ( in_array( $step, array( 'services', 'quote', 'group', 'service', 'calculate', 'details' ), true ) ) {
		$groups = stateart_wa_catalog();
		$categories = $services = array();
		foreach ( $groups as $category => $group ) {
			$categories[ 'group:' . $category ] = $group[ $ur ? 1 : 0 ];
			foreach ( $group[2] as $id => $title ) {
				$services[ stateart_wa_service_key( $id ) ] = array( (string) $id, $title );
			}
		}
		if ( in_array( $step, array( 'services', 'quote' ), true ) ) {
			return stateart_wa_list( $ur ? 'آپ کو کون سی سروس چاہیے؟' : 'Which category do you need?', $categories + $back, $ur );
		}
	}
	if ( 'group' === $step ) {
		list( $slug, $page ) = array_pad( explode( ':', $slug, 2 ), 2, '0' );
	}
	if ( 'group' === $step && isset( $groups[ $slug ] ) ) {
		// Seven services leave room for previous, next and main menu (ten rows total).
		$pages = array_chunk( $groups[ $slug ][2], 7, true );
		$page = isset( $pages[ $page ] ) ? (int) $page : 0;
		$rows = array();
		foreach ( $pages[ $page ] as $id => $title ) {
			$rows[ 'service:' . stateart_wa_service_key( $id ) ] = explode( '|', $title )[ $ur ? 1 : 0 ];
		}
		if ( isset( $pages[ $page + 1 ] ) ) $rows[ 'group:' . $slug . ':' . ( $page + 1 ) ] = $ur ? 'مزید سروسز' : 'More services';
		if ( $page ) $rows[ 'group:' . $slug . ':' . ( $page - 1 ) ] = $ur ? 'پچھلی سروسز' : 'Previous services';
		return stateart_wa_list( $groups[ $slug ][ $ur ? 1 : 0 ], $rows + $back, $ur );
	}
	if ( isset( $services[ $slug ] ) ) {
		list( $service_id, $title ) = $services[ $slug ];
		$name = explode( '|', $title )[ $ur ? 1 : 0 ];
		if ( 'service' === $step ) {
			return stateart_wa_list( $name, array(
				'calculate:' . $slug => $ur ? 'اسمارٹ ایسٹیمیٹر' : 'Smart Estimator',
				'details:' . $slug => $ur ? 'سروس کی تفصیل' : 'Service details',
				'portfolio' => $ur ? 'پراجیکٹس دیکھیں' : 'View portfolio',
			) + $team + $back, $ur );
		}
		if ( 'details' === $step ) {
			$page = array( 'flex' => 'flex-printing', 'smd' => 'smd-screens' )[ $service_id ] ?? $service_id;
			return stateart_wa_text( $name . "\n" . home_url( ( $ur ? '/urdu' : '' ) . '/services/' . rawurlencode( $page ) . '/' ) . "\nMENU" );
		}
		if ( 'calculate' === $step ) {
			return stateart_wa_estimator( $from, $key, $message, $ur, $service_id, $name );
		}
	}
	return stateart_wa_list(
		$ur ? 'اسٹیٹ آرٹ میں خوش آمدید۔ ہم آپ کی کیا مدد کر سکتے ہیں؟' : stateart_wa_welcome(),
		array(
			'services' => $ur ? 'ہماری سروسز' : 'Explore services',
			'service:architectural-models' => $ur ? 'آرکیٹیکچرل ماڈلز' : 'Architectural Models',
			'quote' => $ur ? 'کوٹیشن لیں' : 'Get a quotation',
			'calculator' => $ur ? 'اسمارٹ ایسٹیمیٹر' : 'Smart Estimator',
			'portfolio' => $ur ? 'پورٹ فولیو' : 'View portfolio',
			'status' => $ur ? 'آخری رسید' : 'Last receipt',
		) + $team + ( $ur ? array( 'en' => 'English' ) : array( 'ur' => 'اردو' ) ), $ur
	);
}

function stateart_wa_ready() {
	if ( stateart_ycloud_ready() ) return true;
	return defined( 'STATEART_WA_PHONE_ID' ) && ctype_digit( (string) STATEART_WA_PHONE_ID )
		&& defined( 'STATEART_WA_TOKEN' ) && STATEART_WA_TOKEN
		&& defined( 'STATEART_WA_APP_SECRET' ) && STATEART_WA_APP_SECRET;
}

function stateart_ycloud_ready() {
	// A configured direct sender must never fall back to the legacy account.
	if ( defined( 'STATEART_WA_PHONE_ID' ) ) return false;
	return defined( 'STATEART_YCLOUD_API_KEY' ) && STATEART_YCLOUD_API_KEY
		&& defined( 'STATEART_YCLOUD_SIGNING_SECRET' ) && STATEART_YCLOUD_SIGNING_SECRET
		&& defined( 'STATEART_YCLOUD_WABA_ID' ) && ctype_digit( (string) STATEART_YCLOUD_WABA_ID );
}

function stateart_wa_meta_number() {
	return stateart_wa_is_test_phone() ? '15556319448' : '923286132802';
}

// Check the phone ID against Meta before sending, including manual test menus.
function stateart_wa_meta_sender_verified() {
	if ( stateart_ycloud_ready() || ! stateart_wa_ready() ) return false;
	if ( stateart_wa_is_test_phone() ) return true;
	$key = 'sa_wa_verified_' . STATEART_WA_PHONE_ID;
	if ( stateart_wa_meta_number() === get_transient( $key ) ) return true;
	$response = wp_remote_get( 'https://graph.facebook.com/v27.0/' . STATEART_WA_PHONE_ID . '?fields=display_phone_number', array(
		'timeout' => 5, 'redirection' => 0,
		'headers' => array( 'Authorization' => 'Bearer ' . STATEART_WA_TOKEN ),
	) );
	if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) return false;
	$phone = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( (string) STATEART_WA_PHONE_ID !== (string) ( $phone['id'] ?? '' )
		|| stateart_wa_meta_number() !== preg_replace( '/\D/', '', $phone['display_phone_number'] ?? '' ) ) return false;
	set_transient( $key, stateart_wa_meta_number(), HOUR_IN_SECONDS );
	return true;
}

// Only Meta's assigned test phone ID may exchange messages with our own business phone.
function stateart_wa_is_test_phone() {
	return ! stateart_ycloud_ready() && defined( 'STATEART_WA_PHONE_ID' ) && '1451078421430399' === (string) STATEART_WA_PHONE_ID;
}

function stateart_wa_allowed_contact( $number ) {
	if ( ! is_string( $number ) || ! preg_match( '/^[1-9][0-9]{6,14}$/D', $number ) ) return false;
	if ( ! stateart_wa_is_test_phone() ) return ( stateart_ycloud_ready() ? '923117778601' : stateart_wa_meta_number() ) !== $number;
	if ( '15556319448' === $number ) return false;
	// Keep the optional second tester's number out of the site and source control.
	return '923117778601' === $number
		|| ( defined( 'STATEART_WA_SECOND_TESTER' ) && STATEART_WA_SECOND_TESTER === $number );
}

function stateart_wa_send( $recipient, $payload ) {
	if ( ! stateart_wa_ready() || ! stateart_wa_allowed_contact( $recipient ) ) return false;
	if ( stateart_ycloud_ready() ) {
		$response = wp_remote_post( 'https://api.ycloud.com/v2/whatsapp/messages/sendDirectly', array(
			'timeout' => 5, 'redirection' => 0,
			'headers' => array( 'X-API-Key' => STATEART_YCLOUD_API_KEY, 'Content-Type' => 'application/json' ),
			'body' => wp_json_encode( array( 'from' => '+923117778601', 'to' => '+' . $recipient ) + $payload ),
		) );
		if ( is_wp_error( $response ) ) return false;
		$body = json_decode( wp_remote_retrieve_body( $response ), true );
		return in_array( wp_remote_retrieve_response_code( $response ), array( 200, 201, 202 ), true )
			&& ! empty( $body['id'] ) && ! isset( $body['error'] ) && 'failed' !== ( $body['status'] ?? '' );
	}
	if ( ! stateart_wa_meta_sender_verified() ) return false;
	$response = wp_remote_post( 'https://graph.facebook.com/v27.0/' . STATEART_WA_PHONE_ID . '/messages', array(
		'timeout' => 6, 'redirection' => 0,
		'headers' => array( 'Authorization' => 'Bearer ' . STATEART_WA_TOKEN, 'Content-Type' => 'application/json' ),
		'body' => wp_json_encode( array( 'messaging_product' => 'whatsapp', 'to' => $recipient ) + $payload ),
	) );
	if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) return false;
	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	return ! empty( $body['messages'][0]['id'] );
}

/** Only a valid signed event from this business can establish a reply destination. */
function stateart_wa_webhook( $request ) {
	if ( 'GET' === $request->get_method() ) {
		$q = $request->get_query_params();
		$challenge = $q['hub_challenge'] ?? '';
		$expected = defined( 'STATEART_WA_VERIFY_TOKEN' ) && STATEART_WA_VERIFY_TOKEN
			? hash( 'sha256', STATEART_WA_VERIFY_TOKEN )
			: get_option( 'stateart_wa_verify_hash', '' );
		if ( ! is_string( $expected ) || ! $expected
			|| 'subscribe' !== ( $q['hub_mode'] ?? '' ) || ! is_string( $q['hub_verify_token'] ?? null )
			|| ! hash_equals( $expected, hash( 'sha256', $q['hub_verify_token'] ) )
			|| ! is_string( $challenge ) || ! ctype_digit( $challenge ) ) {
			return new WP_REST_Response( null, 403 );
		}
		return new WP_REST_Response( $challenge, 200 );
	}
	if ( stateart_ycloud_ready() ) return new WP_REST_Response( null, 204 );
	if ( ! stateart_wa_ready() ) return new WP_REST_Response( null, 503 );
	$raw = $request->get_body();
	$signature = 'sha256=' . hash_hmac( 'sha256', $raw, STATEART_WA_APP_SECRET );
	if ( ! hash_equals( $signature, (string) $request->get_header( 'x-hub-signature-256' ) ) ) {
		return new WP_REST_Response( null, 403 );
	}
	$event = json_decode( $raw, true );
	if ( 'whatsapp_business_account' !== ( $event['object'] ?? '' ) ) return new WP_REST_Response( null, 400 );
	$display_phone = stateart_wa_meta_number();
	foreach ( $event['entry'] ?? array() as $entry ) {
		foreach ( $entry['changes'] ?? array() as $change ) {
			$value = $change['value'] ?? array();
			if ( 'messages' !== ( $change['field'] ?? '' )
				|| (string) STATEART_WA_PHONE_ID !== (string) ( $value['metadata']['phone_number_id'] ?? '' )
				|| $display_phone !== preg_replace( '/\D/', '', $value['metadata']['display_phone_number'] ?? '' ) ) continue;
			foreach ( $value['messages'] ?? array() as $message ) {
				if ( ! stateart_wa_handle_message( $message ) ) return new WP_REST_Response( null, 503 );
			}
		}
	}
	return new WP_REST_Response( array( 'ok' => true ), 200 );
}

function stateart_wa_handle_message( $message ) {
	$from = $message['from'] ?? '';
	$age = time() - (int) ( $message['timestamp'] ?? 0 );
	if ( empty( $message['id'] ) || ! is_string( $message['id'] ) || $age < -60 || $age > HOUR_IN_SECONDS
		|| ! stateart_wa_allowed_contact( $from ) ) return true;
	// An atomic claim prevents duplicate responses on concurrent webhook retries.
	$claim = 'sa_wa_event_' . hash( 'sha256', $message['id'] );
	if ( ! add_option( $claim, 1, '', false ) ) return true;
	// A verified opt-out should not open a sales enquiry or trigger the greeting.
	if ( function_exists( 'apply_filters' ) && apply_filters( 'stateart_review_opt_out', false, $message ) ) {
		wp_schedule_single_event( time() + 2 * HOUR_IN_SECONDS, 'stateart_wa_cleanup', array( $claim ) );
		return true;
	}
	// Only verified inbound events reach the private desk. Never pass credentials or media URLs.
	if ( function_exists( 'apply_filters' ) && ! apply_filters( 'stateart_desk_receive_wa', true, $message ) ) {
		delete_option( $claim );
		return false;
	}
	$reply = stateart_wa_reply( $from, $message );
	if ( $reply && ! stateart_wa_send( $from, $reply ) ) {
		delete_option( $claim );
		return false;
	}
	wp_schedule_single_event( time() + 2 * HOUR_IN_SECONDS, 'stateart_wa_cleanup', array( $claim ) );
	return true;
}

function stateart_ycloud_signature_ok( $raw, $header ) {
	$timestamp = null;
	$signatures = array();
	foreach ( explode( ',', $header ) as $part ) {
		list( $key, $value ) = array_pad( explode( '=', trim( $part ), 2 ), 2, '' );
		if ( 't' === $key ) {
			if ( null !== $timestamp || ! ctype_digit( $value ) ) return false;
			$timestamp = $value;
		} elseif ( 's' === $key ) {
			$signatures[] = strtolower( $value );
		}
	}
	if ( null === $timestamp || abs( time() - (int) $timestamp ) > 300 ) return false;
	$expected = hash_hmac( 'sha256', $timestamp . '.' . $raw, STATEART_YCLOUD_SIGNING_SECRET );
	foreach ( $signatures as $signature ) {
		if ( hash_equals( $expected, $signature ) ) return true;
	}
	return false;
}

function stateart_ycloud_webhook( $request ) {
	if ( ! stateart_ycloud_ready() ) return new WP_REST_Response( null, 503 );
	$raw = $request->get_body();
	if ( ! stateart_ycloud_signature_ok( $raw, (string) $request->get_header( 'ycloud-signature' ) ) ) {
		return new WP_REST_Response( null, 403 );
	}
	$event = json_decode( $raw, true );
	$ok = new WP_REST_Response( array( 'ok' => true ), 200 );
	// Status callbacks never enter the chat handler or generate outbound messages.
	if ( 'whatsapp.message.updated' === ( $event['type'] ?? '' ) ) {
		return stateart_wa_delivery_event( $event['whatsappMessage'] ?? null )
			? $ok : new WP_REST_Response( null, 503 );
	}
	// Never import conversation history, contacts or app echoes.
	if ( 'whatsapp.inbound_message.received' !== ( $event['type'] ?? '' ) ) return $ok;
	$msg = $event['whatsappInboundMessage'] ?? array();
	if ( (string) STATEART_YCLOUD_WABA_ID !== ( $msg['wabaId'] ?? '' )
		|| '+923117778601' !== ( $msg['to'] ?? '' ) || ! is_string( $msg['from'] ?? null )
		|| ! preg_match( '/^\+[1-9][0-9]{6,14}$/D', $msg['from'] )
		|| ! is_string( $msg['sendTime'] ?? null ) || ! in_array( $msg['type'] ?? '', array( 'text', 'interactive', 'image', 'document', 'audio', 'video', 'button', 'location' ), true ) ) return $ok;
	$message = array(
		'id' => $msg['wamid'] ?? $msg['id'] ?? '',
		'from' => substr( $msg['from'], 1 ),
		'timestamp' => strtotime( $msg['sendTime'] ),
	);
	// Normalize the signed provider's ad/post metadata. Discard click IDs and URL paths.
	if ( is_array( $msg['referral'] ?? null ) ) {
		$ref = $msg['referral'];
		$ref_url = $ref['source_url'] ?? $ref['sourceUrl'] ?? '';
		$message['referral'] = array(
			'source_type' => $ref['source_type'] ?? $ref['sourceType'] ?? '',
			'source_url'  => is_string( $ref_url ) ? 'https://' . wp_parse_url( $ref_url, PHP_URL_HOST ) : '',
		);
	}
	if ( 'text' === $msg['type'] && is_string( $msg['text']['body'] ?? null ) ) {
		$message['text'] = array( 'body' => $msg['text']['body'] );
	} elseif ( 'interactive' === $msg['type'] && is_string( $msg['interactive']['list_reply']['id'] ?? null ) ) {
		$message['interactive'] = $msg['interactive'];
	} elseif ( in_array( $msg['type'], array( 'image', 'document', 'audio', 'video', 'button', 'location' ), true ) ) {
		$message['type'] = $msg['type'];
		$message['caption'] = $msg[ $msg['type'] ]['caption'] ?? $msg['button']['text'] ?? '';
	} else {
		return $ok;
	}
	return stateart_wa_handle_message( $message ) ? $ok : new WP_REST_Response( null, 503 );
}

add_action( 'stateart_wa_cleanup', static function ( $claim ) {
	if ( preg_match( '/^sa_wa_event_[a-f0-9]{64}$/D', $claim ) ) delete_option( $claim );
} );

add_action( 'rest_api_init', static function () {
	register_rest_route( 'stateart/v1', '/ycloud', array(
		'methods' => 'POST',
		'permission_callback' => '__return_true', // Verify the signature over the raw request body.
		'callback' => 'stateart_ycloud_webhook',
	) );
	register_rest_route( 'stateart/v1', '/quote-chat', array(
		'methods' => 'POST',
		'permission_callback' => '__return_true',
		'callback' => static function ( $request ) {
			$data = $request->get_json_params();
			$phone = stateart_wa_quote_phone( $data['ref'] ?? '' );
			$response = new WP_REST_Response( $phone ? array( 'last4' => substr( $phone, -4 ) ) : array(), $phone ? 200 : 404 );
			$response->header( 'Cache-Control', 'private, no-store' );
			return $response;
		},
	) );
	register_rest_route( 'stateart/v1', '/whatsapp', array(
		'methods' => 'GET,POST',
		'permission_callback' => '__return_true', // The callback verifies the challenge or the raw-body signature.
		'callback' => 'stateart_wa_webhook',
	) );
} );

// A private link can select the original contact. Never send the full number to the browser.
function stateart_wa_quote_phone( $ref ) {
	if ( ! is_string( $ref ) || ! preg_match( '/^[a-f0-9]{32}$/D', $ref ) ) return '';
	$session = get_transient( 'sa_wa_ref_' . $ref );
	if ( ! is_array( $session ) || time() >= ( $session[2] ?? 0 ) ) return '';
	$phone = $session[0] ?? '';
	return is_string( $phone ) && preg_match( '/^[1-9][0-9]{6,14}$/D', $phone ) ? '+' . $phone : '';
}

// Resolve the masked selection before either WordPress form validates or emails it.
add_filter( 'rest_request_before_callbacks', static function ( $response, $handler, $request ) {
	if ( null !== $response || 'POST' !== $request->get_method() ) return $response;
	$params = $request->get_body_params();
	if ( ! isset( $params['sa_wa_phone_ref'] ) ) return $response;
	$route = $request->get_route();
	$cf7 = '/contact-form-7/v1/contact-forms/' . stateart_cf7_id() . '/feedback' === $route;
	if ( ! $cf7 && '/stateart/v1/brief' !== $route ) return $response;
	$field = $cf7 ? 'your-phone' : 'phone';
	$ref = $params['sa_wa_phone_ref'];
	$phone = stateart_wa_quote_phone( $ref );
	if ( ! $phone || ( $params[$field] ?? '' ) !== 'WhatsApp •••• ' . substr( $phone, -4 )
		|| ( $params['sa_wa_ref'] ?? $ref ) !== $ref ) {
		return new WP_Error( 'quote_chat_expired', 'Enter a phone number or request a new WhatsApp link.', array( 'status' => 410 ) );
	}
	$request->set_param( $field, $phone );
	if ( $cf7 ) $_POST[ $field ] = $phone; // Contact Form 7 validates the raw form fields.
	return $response;
}, 10, 3 );

function stateart_wa_finish_quote( $id, $receipt, $contact ) {
	if ( $id && ! is_wp_error( $id ) && function_exists( 'do_action' ) ) {
		do_action( 'stateart_desk_brief', $id, stateart_wa_quote_phone( $receipt ?: $contact ) );
	}
	if ( $receipt ) {
		stateart_wa_receipt( $id, $receipt );
	} elseif ( $id && stateart_wa_quote_phone( $contact ) ) {
		delete_transient( 'sa_wa_ref_' . $contact );
	}
}

// Meta requires a literal numeric challenge, without REST's JSON string quotes.
add_filter( 'rest_pre_serve_request', static function ( $served, $result, $request ) {
	if ( ! $served && '/stateart/v1/whatsapp' === $request->get_route() && 'GET' === $request->get_method()
		&& 200 === $result->get_status() && is_string( $result->get_data() ) && ctype_digit( $result->get_data() ) ) {
		nocache_headers();
		header( 'Content-Type: text/plain; charset=UTF-8' );
		echo esc_html( $result->get_data() );
		return true;
	}
	return $served;
}, 10, 3 );

/** A reference is single use. Do not message arbitrary phone numbers from the form. */
function stateart_wa_receipt( $id, $ref ) {
	if ( ! $id || ! stateart_wa_ready() || ! is_string( $ref ) || ! preg_match( '/^[a-f0-9]{32}$/D', $ref ) ) return;
	$key = 'sa_wa_ref_' . $ref;
	$session = get_transient( $key );
	if ( ! $session || ( $session[3] ?? false ) !== stateart_ycloud_ready()
		|| time() >= $session[2] || ! delete_transient( $key ) ) return;
	list( $recipient, $chat ) = $session;
	$number = 'SA-' . (int) $id;
	$ur = 'ur' === get_transient( $chat . '_lang' );
	$body = $ur ? "آپ کی کوٹیشن کی درخواست موصول ہو گئی ہے۔ حوالہ $number\nبراہ کرم تصدیق کے لیے اپنی ای میل چیک کریں۔\nہماری ٹیم تفصیلات کا جائزہ لے گی۔ مینیو پر واپس جانے کے لیے MENU لکھیں۔"
		: "Stateart has received your quotation request.\nReference $number\nPlease check your email for confirmation.\nOur team will review your details. Type MENU to return.";
	set_transient( $chat . '_last', $number, 7 * DAY_IN_SECONDS );
	$payload = stateart_wa_text( $body );
	if ( stateart_ycloud_ready() ) {
		// Correlate even if the callback arrives before the send response.
		// This identifier is independent of the private, single-use chat reference.
		$tracking = 'sa-receipt-' . (int) $id . '-' . bin2hex( random_bytes( 12 ) );
		update_post_meta( $id, '_sa_wa_tracking', $tracking );
		$payload['externalId'] = $tracking;
	}
	$sent = stateart_wa_send( $recipient, $payload );
	update_post_meta( $id, 'sa_wa_receipt', $sent ? 'accepted' : 'failed' );
}

/** Handle only callbacks for our own quotation receipts after signature validation. */
function stateart_wa_delivery_event( $msg ) {
	if ( ! is_array( $msg ) || (string) STATEART_YCLOUD_WABA_ID !== ( $msg['wabaId'] ?? '' )
		|| '+923117778601' !== ( $msg['from'] ?? '' ) ) return true;
	$tracking = $msg['externalId'] ?? '';
	$status   = $msg['status'] ?? '';
	if ( ! is_string( $tracking ) || ! preg_match( '/^sa-receipt-([1-9][0-9]{0,17})-[0-9a-f]{24}$/D', $tracking, $match )
		|| ! in_array( $status, array( 'sent', 'delivered', 'read', 'failed' ), true ) ) return true;
	$id = (int) $match[1];
	if ( 'sa_brief' !== get_post_type( $id ) || get_post_meta( $id, '_sa_wa_tracking', true ) !== $tracking ) return true;
	// Separate milestones tolerate duplicate, delayed and concurrent callbacks.
	// Keep only the time first observed. Never store the event, phone or message text.
	$key = '_sa_wa_' . $status;
	if ( get_post_meta( $id, $key, true ) ) return true;
	return add_post_meta( $id, $key, time(), true ) || (bool) get_post_meta( $id, $key, true );
}

function stateart_wa_receipt_status( $id ) {
	foreach ( array( 'read', 'delivered', 'failed', 'sent' ) as $status ) {
		if ( get_post_meta( $id, '_sa_wa_' . $status, true ) ) return $status;
	}
	$initial = get_post_meta( $id, 'sa_wa_receipt', true );
	return in_array( $initial, array( 'accepted', 'failed' ), true ) ? $initial : '';
}

add_filter( 'manage_sa_brief_posts_columns', static function ( $columns ) {
	$columns['sa_wa_delivery'] = 'WhatsApp receipt';
	return $columns;
}, 20 );
add_action( 'manage_sa_brief_posts_custom_column', static function ( $column, $id ) {
	if ( 'sa_wa_delivery' !== $column ) return;
	$status = stateart_wa_receipt_status( $id );
	echo $status ? esc_html( ucfirst( $status ) ) : '—';
}, 20, 2 );
