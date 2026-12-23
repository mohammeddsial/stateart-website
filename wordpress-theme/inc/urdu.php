<?php
/**
 * Labels for the Urdu template. Keep posted values and WordPress menu URLs unchanged.
 */
defined( 'ABSPATH' ) || exit;

function stateart_urdu_label( $text ) {
	static $labels = array(
		'All services' => 'تمام خدمات',
		'Creative & Branding' => 'تخلیقی ڈیزائن اور برانڈنگ',
		'Outdoor & Signage' => 'بیرونی اشتہارات اور سائن بورڈ',
		'Events & Activations' => 'تقریبات اور برانڈ سرگرمیاں',
		'Printing & Fabrication' => 'پرنٹنگ اور فیبریکیشن',
		'Advertising & Strategy' => 'اشتہارات اور حکمت عملی',
		'Media Planning & Buying' => 'میڈیا پلاننگ اور خریداری',
		'Digital Marketing' => 'ڈیجیٹل مارکیٹنگ',
		'Production & Films' => 'پروڈکشن اور فلمیں',
		'Other services' => 'دیگر خدمات',
		"Plot No. 90, Suite B-7, 1st Floor\nMain Canal Road, Gulberg-II, Lahore" => "پلاٹ نمبر ۹۰، سویٹ بی ۷، پہلی منزل\nمین کینال روڈ، گلبرگ ۲، لاہور",
		"Production: Royal Park, near Jin Plaza\nLakshami Chowk, McLeod Road, Lahore" => "ورکشاپ، رائل پارک، نزد جن پلازہ\nلکشمی چوک، میکلوڈ روڈ، لاہور",
		'Skip to content' => 'اصل مواد پر جائیں',
		'Stateart home' => 'اسٹیٹ آرٹ کا مرکزی صفحہ',
		'Main navigation' => 'مرکزی مینیو',
		'Menu' => 'مینیو',
		'Close menu' => 'مینیو بند کریں',
		'Close' => 'بند کریں',
		'Menu links' => 'مینیو کے روابط',
		'Services' => 'خدمات',
		'Show %s' => '%s دکھائیں',
		'Printing' => 'پرنٹنگ',
		'Signage' => 'سائن بورڈ',
		'Outdoor advertising' => 'بیرونی اشتہارات',
		'Branding' => 'برانڈنگ',
		'Project execution' => 'منصوبے کی تکمیل',
		'Events & stages' => 'تقریبات اور اسٹیج',
		'Exhibition stands' => 'نمائشی اسٹال',
		'Interiors & fit-outs' => 'انٹیریئر ڈیزائن اور تزئین',
		'Architectural models' => 'عمارتوں کے ماڈل',
		'Sculptures & monuments' => 'مجسمے اور یادگاریں',
		'Festive & Ramadan decor' => 'تہواروں اور رمضان کی سجاوٹ',
		'Corporate gifts & awards' => 'کارپوریٹ تحائف اور اعزازات',
		'Packaging design' => 'پیکیجنگ ڈیزائن',
		'Custom Calligraphy' => 'خصوصی خطاطی',
		'Medals' => 'تمغے',
		'Albums' => 'البم',
		'Trophies' => 'ٹرافیاں',
		'Lights' => 'لائٹس',
		'Flags' => 'پرچم',
		'3D sign boards' => 'تھری ڈی سائن بورڈ',
		'Billboard advertising' => 'بل بورڈ پر اشتہارات',
		'Exhibition stall fabrication' => 'نمائشی اسٹال کی تیاری',
		'Flex & panaflex printing' => 'فلیکس اور پینافلیکس پرنٹنگ',
		'Retail branding' => 'دکانوں کی برانڈنگ',
		'SMD screen rental, sales & installation' => 'ایس ایم ڈی اسکرین کا کرایہ، فروخت اور تنصیب',
		'Vehicle branding' => 'گاڑیوں کی برانڈنگ',
		'Company' => 'کمپنی',
		'About' => 'ہمارا تعارف',
		'How we work' => 'طریقۂ کار',
		'Projects' => 'ہمارے منصوبے',
		'FAQs' => 'عام سوالات',
		'Contact' => 'رابطہ',
		'Blog' => 'مضامین',
		'Terms' => 'شرائطِ استعمال',
		'Privacy policy' => 'رازداری کی پالیسی',
		'Areas in Lahore' => 'لاہور کے علاقے',
		'Lahore Cantt' => 'لاہور کینٹ',
		'Model Town' => 'ماڈل ٹاؤن',
		'Allama Iqbal Town' => 'علامہ اقبال ٹاؤن',
		'Gulberg' => 'گلبرگ',
		'DHA' => 'ڈی ایچ اے',
		'Bahria Town' => 'بحریہ ٹاؤن',
		'Johar Town' => 'جوہر ٹاؤن',
		'Back to top' => 'اوپر جائیں',
		'Get a quote' => 'قیمت معلوم کریں',
		'Request a quote' => 'قیمت معلوم کریں',
		'Close brief form' => 'فارم بند کریں',
		'E-mail' => 'name@example.com',
		'Email address (required)' => 'ای میل (ضروری)',
		'Full name (required)' => 'پورا نام (ضروری)',
		'Full name' => 'پورا نام',
		'Phone or WhatsApp (required)' => 'فون یا واٹس ایپ نمبر (ضروری)',
		'Phone / WhatsApp' => '0300 1234567',
		'Project city (optional)' => 'کام کا شہر (اختیاری)',
		'Project city, e.g. Lahore' => 'مثلاً لاہور',
		'Your goal, budget and timeline (required)' => 'کام کی تفصیل، بجٹ اور آخری تاریخ (ضروری)',
		'What’s your goal, budget and timeline?' => 'آپ کیا بنوانا چاہتے ہیں، کتنے بجٹ میں اور کب تک؟',
		'At least 15 characters. Include your quantity or size, city and deadline if known.' => 'کم از کم ۱۵ حروف لکھیں۔ مقدار یا سائز، شہر اور مطلوبہ تاریخ بھی بتا دیں۔',
		'How can we help? (required)' => 'آپ کو کون سی خدمات درکار ہیں؟ (ضروری)',
		'Choose at least one service.' => 'کم از کم ایک خدمت منتخب کریں۔',
		'We use your details to prepare your quote and reply.' => 'ہم آپ کی معلومات قیمت کا تخمینہ تیار کرنے اور جواب دینے کے لیے استعمال کرتے ہیں۔',
		'Send request' => 'درخواست بھیجیں',
		'Prefer email?' => 'ای میل پر رابطہ کریں',
		'Talk to our team:' => 'ہماری ٹیم سے بات کریں',
		'Call %s' => '%s کو فون کریں',
		'Email %s' => '%s کو ای میل کریں',
		'WhatsApp Stateart' => 'اسٹیٹ آرٹ سے واٹس ایپ پر بات کریں',
		'WhatsApp %s' => '%s سے واٹس ایپ پر بات کریں',
		'Stateart Client Servicing' => 'اسٹیٹ آرٹ کی رابطہ ٹیم',
		'Project desk, Gulberg Lahore' => 'پروجیکٹ ڈیسک، گلبرگ لاہور',
		'One team with you from brief to installation.' => 'ابتدائی مشاورت سے تنصیب تک ایک ہی ٹیم آپ کے ساتھ۔',
		'Our Client Servicing team will call you back within 120 minutes with an estimated quote based on your brief.' => 'ہماری ٹیم آپ کی تفصیلات کے مطابق دو گھنٹے کے اندر فون پر تخمینہ بتائے گی۔',
		'From concept to concrete.' => 'خیال سے تکمیل تک۔',
		'print' => 'پرنٹنگ',
		'signage' => 'سائن بورڈ',
		'execution' => 'تنصیب',
		'Printing, packaging and corporate gifts, made in-house.' => 'پرنٹنگ، پیکیجنگ اور کاروباری تحائف ہماری اپنی ورکشاپ میں تیار ہوتے ہیں۔',
		'Shop fronts, signs, billboards and outdoor ads.' => 'دکانوں کے بورڈ، بل بورڈ اور بیرونی اشتہارات۔',
		'Events, exhibitions, models and installation.' => 'تقریبات، نمائشیں، ماڈل اور تنصیب۔',
	);
	return $labels[ html_entity_decode( $text, ENT_QUOTES, 'UTF-8' ) ] ?? $text;
}

add_filter( 'gettext_stateart', static function ( $translation, $text ) {
	$label = stateart_urdu_label( $text );
	return $label === $text ? $translation : $label;
}, 10, 2 );

foreach ( array( 'office', 'production', 'unit_1_name', 'unit_2_name', 'unit_3_name', 'unit_1_text', 'unit_2_text', 'unit_3_text', 'footer_copy', 'person_name', 'person_role', 'person_line', 'brief_thanks' ) as $key ) {
	add_filter( 'theme_mod_sa_' . $key, 'stateart_urdu_label' );
}

// Load locale dependencies in order and bind the menu and quote drawer before the first tap.
add_filter( 'script_loader_tag', static function ( $tag, $handle ) {
	if ( ! is_front_page() && in_array( $handle, array( 'wp-hooks', 'wp-i18n', 'stateart-glass', 'stateart-inner' ), true ) && false === strpos( $tag, 'data-no-defer' ) ) {
		return str_replace( '<script ', '<script data-no-defer="1" data-no-optimize="1" ', $tag );
	}
	return $tag;
}, 10, 2 );
