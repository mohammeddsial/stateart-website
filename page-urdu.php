<?php
/**
 * Template Name: Urdu
 *
 * The Urdu introduction to Stateart's signage and printing in Lahore: /urdu/
 *
 * @package Stateart
 */

require_once __DIR__ . '/inc/urdu.php';
get_header();
$sa_services = array(
	'signage'             => array( 'سائن بورڈ', 'دکان کے بورڈ، لائٹ باکس، ایل ای ڈی اور بیک لِٹ سائن، دفتر کے استقبالیہ لوگو اور راستہ بتانے والے سائن۔' ),
	'3d-sign-boards'      => array( 'تھری ڈی سائن بورڈ', 'ایکریلک اور دھات کے ابھرے ہوئے حروف، روشنی کے ساتھ یا بغیر، ڈیزائن سے تنصیب تک۔' ),
	'printing'            => array( 'پرنٹنگ', 'وزیٹنگ کارڈ، بروشر، فلائر، مینو، کیٹلاگ اور دفتر کی اسٹیشنری۔' ),
	'outdoor-advertising' => array( 'آؤٹ ڈور اشتہارات', 'بل بورڈ، سڑک کے لائٹ باکس، پول بینر اور مہم کے بورڈ۔' ),
	'packaging'           => array( 'پیکنگ اور ڈبے', 'مصنوعات کے کارٹن، گفٹ باکس اور ان کا ڈیزائن۔' ),
	'exhibition-stands'   => array( 'نمائش کے اسٹال', 'اسٹال کا ڈیزائن، پرنٹ شدہ دیواریں، کاؤنٹر اور تنصیب۔' ),
	'events-stages'       => array( 'تقریبات اور اسٹیج', 'اسٹیج، بیک ڈراپ اور تقریب کی برانڈنگ۔' ),
);
$sa_work     = array(
	array( 'forks-n-knives', 'forks-n-knives-1.webp', 'فورکس اینڈ نائیوز', 'بحریہ ٹاؤن کی مین بلیوارڈ پر ایک پیشکش کے دو روشن بورڈ۔' ),
	array( 'khans-shack', 'khans-shack-1.webp', 'خانز شیک', 'دھاری دار دکان کے اوپر سرخ روشن تحریر۔' ),
	array( 'punjab-government', 'punjab-government-1.webp', 'حکومت پنجاب', 'گلبرگ کی سڑک پر پچاس سالہ تقریبات کا نشان۔' ),
);
$sa_steps    = array(
	'ہمیں دکان کے سامنے کی تصویر، اندازاً چوڑائی اور اونچائی، علاقہ اور تاریخ بھیجیں۔',
	'ہم آپ سے بات کر کے میٹریل اور روشنی کے انتخاب بتاتے ہیں اور اندازاً قیمت دیتے ہیں۔',
	'سائٹ پر ناپ لے کر آپ کی دکان کی تصویر پر ڈیزائن دکھاتے ہیں۔',
	'آپ کی منظوری کے بعد بورڈ تیار ہوتا ہے، پھر ہماری ٹیم اسے لگا کر روشنی چیک کرتی ہے۔',
);
$sa_faq      = array(
	array( 'لاہور میں 3D سائن بورڈ کی قیمت کیا ہے؟', 'کوئی ایک مقررہ قیمت نہیں۔ حروف کی اونچائی اور تعداد، میٹریل، روشنی، دیوار کی حالت اور اونچائی سے قیمت طے ہوتی ہے۔ ہم ہر چیز کی قیمت الگ لکھ کر دیتے ہیں۔' ),
	array( 'آپ کا دفتر کہاں ہے؟', 'پلاٹ نمبر 90، سویٹ بی 7، پہلی منزل، مین کینال روڈ، گلبرگ ٹو، لاہور۔' ),
	array( 'کیا آپ بورڈ لگاتے بھی ہیں؟', 'جی ہاں۔ ڈیزائن، تیاری اور تنصیب تینوں کام ہم کرتے ہیں۔ پرانا بورڈ اتارنا ہو تو پہلے بتا دیں تاکہ وہ قیمت میں الگ لکھا جائے۔' ),
	array( 'کیا سائن بورڈ لگانے کے لیے اجازت چاہیے؟', 'یہ علاقے اور عمارت پر منحصر ہے۔ پہلے پلازے کے مالک سے پوچھیں، پھر متعلقہ ادارے سے موجودہ اصول اور فیس کی تصدیق کریں۔' ),
	array( 'کیا اردو میں سائن بورڈ بن سکتا ہے؟', 'جی ہاں، اردو، انگریزی یا دونوں میں۔ نستعلیق میں نقطے اور باریک حصے زیادہ ہوتے ہیں، اس لیے حروف کا سائز اسی حساب سے رکھا جاتا ہے۔' ),
);
$sa_seeds    = array(
	'3d-sign-board-price-lahore'    => 'لاہور میں 3D سائن بورڈ کی قیمت کیسے طے ہوتی ہے',
	'how-to-choose-shop-sign-board' => 'دکان کا سائن بورڈ کیسے چنیں',
	'flex-banner-design-checklist-lahore' => 'فلیکس بینر کا ڈیزائن چھپائی کے لیے کیسے تیار کریں',
	'logo-file-for-printing-lahore' => 'پرنٹر کو لوگو کی کون سی فائل بھیجیں؟',
	'shop-sign-safety-approval-lahore' => 'لاہور میں دکان کا سائن بورڈ: حفاظت اور اجازت',
	'questions-before-paying-advance-lahore' => 'ایڈوانس دینے سے پہلے 7 سوال',
	'billboard-proof-photos-lahore' => 'بل بورڈ واقعی لگا یا نہیں، کیسے پتہ چلے؟',
	'event-day-checklist-lahore' => 'لاہور میں تقریب سے پہلے کی چیک لسٹ',
	'smd-screen-rental-lahore-checklist' => 'ایس ایم ڈی اسکرین کرائے پر لینے سے پہلے کیا دیکھیں',
	'exhibition-stall-planning-lahore' => 'نمائش کے اسٹال کی منصوبہ بندی کیسے کریں',
	'ramadan-decor-lighting-lahore' => 'لاہور میں رمضان کی سجاوٹ: کیا اور کب آرڈر کریں؟',
	'exhibition-stall-cost-lahore' => 'لاہور میں نمائش کے اسٹال کا خرچ: بجٹ کی گائیڈ',
	'billboard-advertising-rates-lahore' => 'لاہور میں بل بورڈ کے ریٹ: 2027 کی گائیڈ',
	'architectural-scale-models-lahore' => 'لاہور میں عمارت کا ماڈل: صحیح اسکیل کیسے چنیں؟',
	'shopfront-makeover-gulberg-mm-alam-road' => 'گلبرگ اور ایم ایم عالم روڈ پر دکان کا نیا انداز',
	'corporate-event-staging-dha-cantt' => 'ڈی ایچ اے اور کینٹ لاہور میں کارپوریٹ تقریب کا اسٹیج',
	'printing-packaging-mcleod-road-royal-park' => 'میکلوڈ روڈ اور رائل پارک کے قریب پرنٹنگ کی گائیڈ',
);
$sa_phone    = trim( (string) stateart_mod( 'seo_phone' ) );
?>
<main id="main" class="journal ur-page" dir="rtl">
<header class="ur-head pad">
  <h1>لاہور میں سائن بورڈ، 3D حروف اور پرنٹنگ</h1>
  <p>اسٹیٹ آرٹ گلبرگ، لاہور میں قائم پرنٹنگ، سائن بورڈ اور اشتہارات کی کمپنی ہے۔ ہم ڈیزائن سے تنصیب تک پورا کام خود کرتے ہیں۔</p>
  <button class="cta-btn small" data-brief><span class="cta-dot" aria-hidden="true">✎</span>قیمت معلوم کریں</button>
</header>
<section class="cs-row pad"><h2 class="jr-h">ہم کیا بناتے ہیں</h2><div class="cs-body"><dl class="ar-needs">
<?php foreach ( $sa_services as $sa_slug => $sa_s ) : ?>
  <div><dt><a class="u" href="<?php echo esc_url( stateart_service_url( $sa_slug ) ); ?>"><?php echo esc_html( $sa_s[0] ); ?></a></dt><dd><?php echo esc_html( $sa_s[1] ); ?></dd></div>
<?php endforeach; ?>
</dl></div></section>
<section class="cs-row pad"><h2 class="jr-h">ہمارا کام</h2><div class="cs-body"><ul class="ar-work">
<?php foreach ( $sa_work as $sa_w ) : ?>
  <li><a href="<?php echo esc_url( stateart_case_url( $sa_w[0] ) ); ?>"><img src="<?php echo esc_url( stateart_asset( 'img/studies/' . $sa_w[1] ) ); ?>" width="1536" height="1024" loading="lazy" decoding="async" alt="<?php echo esc_attr( $sa_w[2] . ' (اے آئی موک اپ)' ); ?>"><b><?php echo esc_html( $sa_w[2] ); ?></b><span><?php echo esc_html( $sa_w[3] ); ?></span></a></li>
<?php endforeach; ?>
</ul><p class="ar-note">تصاویر ہمارے کام کی بنیاد پر بنائے گئے اے آئی موک اپ ہیں۔</p></div></section>
<section class="cs-row pad"><h2 class="jr-h">کام کیسے ہوتا ہے</h2><div class="cs-body"><ol class="sv-steps"><?php foreach ( $sa_steps as $sa_s ) : ?><li><?php echo esc_html( $sa_s ); ?></li><?php endforeach; ?></ol></div></section>
<section class="cs-row pad"><h2 class="jr-h">لاہور کے علاقے</h2><div class="cs-body"><ul class="sv-list">
<?php foreach ( stateart_areas() as $sa_slug => $sa_a ) : $sa_url = stateart_page_url( 'areas/' . $sa_slug, '' ); if ( ! $sa_url ) { continue; } ?>
  <li><a class="u" href="<?php echo esc_url( $sa_url ); ?>"><?php echo esc_html( $sa_a['ur'][0] ); ?></a></li>
<?php endforeach; ?>
</ul></div></section>
<section class="cs-row pad"><h2 class="jr-h">رہنمائی</h2><div class="cs-body"><ul class="sv-list">
<?php foreach ( $sa_seeds as $sa_slug => $sa_t ) : $sa_p = get_page_by_path( $sa_slug, OBJECT, 'post' ); if ( ! $sa_p || 'publish' !== $sa_p->post_status ) { continue; } ?>
  <li><a class="u" href="<?php echo esc_url( get_permalink( $sa_p ) ); ?>"><?php echo esc_html( $sa_t ); ?></a></li>
<?php endforeach; ?>
</ul></div></section>
<?php stateart_page_body(); ?>
<section class="cs-row pad faq"><h2 class="jr-h">عام سوالات</h2><div class="cs-body"><?php echo stateart_faq_html( $sa_faq ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div></section>
<section class="ur-end pad" id="contact" data-nav="dark">
  <h2>اپنی دکان کی تصویر بھیجیں</h2>
  <p>ساتھ ناپ، علاقہ اور تاریخ لکھ دیں۔ ای میل: <a class="u" dir="ltr" href="mailto:<?php echo esc_attr( stateart_mod( 'email' ) ); ?>"><?php echo esc_html( stateart_mod( 'email' ) ); ?></a><?php if ( $sa_phone ) : ?>، فون: <a class="u" dir="ltr" href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', $sa_phone ) ); ?>"><?php echo esc_html( $sa_phone ); ?></a><?php endif; ?></p>
  <button class="cta-btn small" data-brief><span class="cta-dot" aria-hidden="true">✎</span>قیمت معلوم کریں</button>
</section>
</main>
<?php
get_footer();
