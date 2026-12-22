<?php
/** Shared by the WordPress template and the static server error page builder. */
if ( ! defined( 'ABSPATH' ) && 'cli' !== PHP_SAPI ) {
	exit;
}

function stateart_error_messages() {
	return array(
		400 => array( 'Invalid request', 'Check the address and try opening the page again.', 'درخواست درست نہیں', 'پتہ چیک کر کے صفحہ دوبارہ کھولیں۔' ),
		401 => array( 'Sign in required', 'Please sign in with an authorized account to view this page.', 'سائن اِن کریں', 'یہ صفحہ دیکھنے کے لیے مجاز اکاؤنٹ سے سائن اِن کریں۔' ),
		403 => array( 'Access denied', 'You don’t have permission to view this page.', 'رسائی کی اجازت نہیں', 'آپ کو یہ صفحہ دیکھنے کی اجازت نہیں ہے۔' ),
		404 => array( 'Page not found', 'This page may have moved, or the link may be incorrect.', 'صفحہ نہیں ملا', 'ممکن ہے صفحے کا پتہ بدل گیا ہو یا لنک درست نہ ہو۔' ),
		405 => array( 'Action unavailable', 'This page doesn’t support that action. Open it from the homepage and try again.', 'یہ عمل ممکن نہیں', 'مرکزی صفحے سے مطلوبہ صفحہ کھول کر دوبارہ کوشش کریں۔' ),
		408 => array( 'Request timed out', 'The connection took too long. Check your connection and try again.', 'وقت ختم ہو گیا', 'اپنا انٹرنیٹ کنکشن چیک کر کے دوبارہ کوشش کریں۔' ),
		410 => array( 'Page removed', 'This page is no longer available. Browse our current services instead.', 'صفحہ ہٹا دیا گیا ہے', 'یہ صفحہ اب دستیاب نہیں ہے۔ آپ ہماری موجودہ خدمات دیکھ سکتے ہیں۔' ),
		413 => array( 'Upload too large', 'Choose a smaller file or reduce the size of your upload and try again.', 'فائل بہت بڑی ہے', 'چھوٹی فائل منتخب کریں یا فائل کا سائز کم کر کے دوبارہ کوشش کریں۔' ),
		414 => array( 'Address too long', 'The link is too long to open. Start from the homepage to find the page you need.', 'پتہ بہت طویل ہے', 'یہ لنک بہت طویل ہے۔ مرکزی صفحے سے اپنا مطلوبہ صفحہ تلاش کریں۔' ),
		429 => array( 'Too many requests', 'Please wait a moment before opening another page.', 'بہت زیادہ درخواستیں', 'دوسرا صفحہ کھولنے سے پہلے کچھ دیر انتظار کریں۔' ),
		500 => array( 'Server error', 'Something went wrong on our side. Please try again in a few minutes.', 'سرور میں خرابی', 'ہماری طرف سے مسئلہ پیش آیا ہے۔ چند منٹ بعد دوبارہ کوشش کریں۔' ),
		502 => array( 'Connection error', 'Our servers couldn’t complete your request. Please try again shortly.', 'رابطے میں خرابی', 'ہمارے سرور آپ کی درخواست مکمل نہیں کر سکے۔ کچھ دیر بعد دوبارہ کوشش کریں۔' ),
		503 => array( 'Site unavailable', 'Stateart is temporarily unavailable. Please try again in a few minutes.', 'سائٹ دستیاب نہیں', 'اسٹیٹ آرٹ کی ویب سائٹ عارضی طور پر دستیاب نہیں ہے۔ چند منٹ بعد دوبارہ کوشش کریں۔' ),
		504 => array( 'Server timed out', 'Our server took too long to respond. Please try again in a few minutes.', 'جواب میں تاخیر', 'سرور سے وقت پر جواب نہیں ملا۔ چند منٹ بعد دوبارہ کوشش کریں۔' ),
	);
}

function stateart_error_panel( $code, $urdu, $home, $services, $language_link = '' ) {
	$copy = stateart_error_messages()[ $code ];
	$title = $copy[ $urdu ? 2 : 0 ];
	$lead = $copy[ $urdu ? 3 : 1 ];
	$escape = static function ( $text ) {
		return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
	};
	?>
	<main id="main" class="sa-error pad">
		<div class="sa-error-copy">
			<h1><span class="sa-error-sr"><?php echo (int) $code; ?> </span><?php echo $escape( $title ); ?></h1>
			<p><?php echo $escape( $lead ); ?></p>
			<div class="sa-error-actions">
				<a class="btn" href="<?php echo $escape( $home ); ?>">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M21 12H3m8-8-8 8 8 8"/></svg>
					<?php echo $urdu ? 'مرکزی صفحہ' : 'Back to home'; ?>
				</a>
				<?php if ( $code >= 500 || 429 === $code ) : ?>
					<a class="u" href="mailto:info@stateart.pk"><?php echo $urdu ? 'ای میل کریں' : 'Email Stateart'; ?></a>
				<?php else : ?>
					<a class="u" href="<?php echo $escape( $services ); ?>"><?php echo $urdu ? 'خدمات دیکھیں' : 'Explore services'; ?></a>
				<?php endif; ?>
				<?php if ( $language_link ) : ?>
					<?php if ( $urdu ) : ?>
						<a class="u" href="<?php echo $escape( $language_link ); ?>" lang="en" dir="ltr" hreflang="en">English</a>
					<?php else : ?>
						<a class="u" href="<?php echo $escape( $language_link ); ?>" lang="ur" dir="rtl" hreflang="ur">اردو</a>
					<?php endif; ?>
				<?php endif; ?>
			</div>
		</div>
		<!-- Offset ink plates, crop marks and registration targets on a print proof. -->
		<svg class="sa-error-proof" aria-hidden="true" focusable="false" viewBox="0 0 620 360" direction="ltr">
			<defs>
				<text id="sa-error-type" x="310" y="268" text-anchor="middle" textLength="510" lengthAdjust="spacingAndGlyphs" font-family="Arial, sans-serif" font-size="254" font-weight="700" letter-spacing="-10"><?php echo (int) $code; ?></text>
				<g id="sa-error-target" fill="none" stroke="currentColor"><circle r="8"/><path d="M-13 0H13M0-13V13"/></g>
			</defs>
			<g color="#26335e">
				<path stroke="currentColor" d="M0 38h29M38 0v29M591 38h29M582 0v29M0 322h29M38 331v29M591 322h29M582 331v29"/>
				<use href="#sa-error-target" x="18" y="180"/><use href="#sa-error-target" x="602" y="180"/>
			</g>
			<use href="#sa-error-type" fill="#00aeef" x="-10" y="-6"/>
			<use href="#sa-error-type" fill="#ffe600" x="2" y="11"/>
			<use href="#sa-error-type" fill="#ec008c" x="9" y="-3"/>
			<use href="#sa-error-type" fill="#1a2a5e"/>
			<path fill="#00aeef" d="M274 334h18v12h-18z"/><path fill="#ec008c" d="M292 334h18v12h-18z"/>
			<path fill="#ffe600" d="M310 334h18v12h-18z"/><path fill="#0f1a36" d="M328 334h18v12h-18z"/>
		</svg>
	</main>
	<?php
}
