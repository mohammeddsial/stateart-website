<?php
defined( 'ABSPATH' ) || exit;
get_header();
$ur = stateart_is_urdu();
$id = get_queried_object_id();
$google = stateart_google_review_url( get_post_meta( $id, '_sa_reviews_google', true ) );
$trust = '1' === get_post_meta( $id, '_sa_reviews_trustpilot', true );
?>
<main id="main">
<?php
stateart_page_hero(
	$ur ? 'اپنے تجربے' : 'Review your',
	$ur ? 'کے بارے میں بتائیں' : 'Stateart project',
	$ur ? 'کیا اچھا رہا اور ہم کہاں بہتری لا سکتے ہیں؟ آپ کی رائے اختیاری ہے۔ کسی ایک پلیٹ فارم پر اپنا تجربہ بیان کریں۔' : 'What went well? What could we improve? Sharing feedback is optional. Choose one platform and tell us about your experience.'
);
stateart_page_body();
$links = array();
if ( $google ) $links['Google'] = array( $google, $ur ? 'لاہور میں گلبرگ ٹو کے دفتر سے ملنے والی سروس کے بارے میں بتائیں۔' : 'Review your experience with our Gulberg-II office in Lahore.' );
$links['Clutch'] = array( 'https://review.clutch.co/review/?provider_id=2799614', $ur ? 'اگر کمپنی کا نام پوچھا جائے تو stateart.pk تلاش کر کے Stateart منتخب کریں۔ اس میں تقریباً ۱۰ سے ۱۵ منٹ لگتے ہیں۔' : 'Allow 10–15 minutes for a detailed project review. If asked for the company, search for stateart.pk and select Stateart.' );
if ( $trust ) $links['Trustpilot'] = array( 'https://www.trustpilot.com/review/stateart.pk', $ur ? 'اسٹیٹ آرٹ کے ساتھ اپنے تجربے کے بارے میں لکھیں۔' : 'Share your experience with Stateart on our public profile.' );
?>
<section class="pad sa-review-list" aria-label="<?php echo $ur ? 'رائے دینے کے لیے پلیٹ فارم' : 'Review platforms'; ?>">
<?php foreach ( $links as $platform => list( $href, $description ) ) : ?>
	<article>
		<h2 dir="ltr"><?php echo esc_html( $platform ); ?></h2>
		<p><?php echo esc_html( $description ); ?></p>
		<div><a class="u" href="<?php echo esc_url( $href ); ?>" target="_blank" rel="noopener noreferrer" data-review-platform="<?php echo esc_attr( $platform ); ?>"><?php echo esc_html( $ur ? 'رائے دیں' : 'Review on ' . $platform ); ?> ↗</a>
		<?php if ( 'Clutch' === $platform ) : ?><a class="u" href="https://clutch.co/profile/stateart" target="_blank" rel="noopener noreferrer"><?php echo $ur ? 'پروفائل دیکھیں' : 'View Clutch profile'; ?> ↗</a><?php endif; ?></div>
	</article>
<?php endforeach; ?>
<p><?php echo $ur ? 'ریویو عوامی ہو سکتا ہے۔ فون نمبر، نجی لنک اور پروجیکٹ کی خفیہ معلومات شامل نہ کریں۔' : 'Reviews may be public. Please leave out phone numbers, private links and confidential project details.'; ?></p>
</section>
</main>
<style>
.sa-review-list{margin-block:clamp(2rem,6vw,6rem)}
.sa-review-list article{border-top:1px solid currentColor;display:grid;grid-template-columns:1fr 1.6fr 1fr;gap:clamp(1rem,4vw,4rem);align-items:start;padding-block:clamp(1.6rem,4vw,4rem)}
.sa-review-list h2{font:inherit;font-weight:600;font-size:clamp(2rem,4vw,4rem);letter-spacing:-.04em;line-height:1.1;margin:0}
.sa-review-list p{font-size:clamp(1rem,1.5vw,1.35rem);line-height:1.6;margin:0}
.sa-review-list article div{display:grid;justify-items:start;gap:.85rem}
.sa-review-list a{display:inline-flex;align-items:center;min-height:44px;font-size:1.1rem}
.sa-review-list>p{border-top:1px solid currentColor;padding-top:1.5rem;font-size:1rem}
[dir=rtl] .sa-review-list p{line-height:2.3}
[dir=rtl] .sa-review-list h2{text-align:right}
@media(max-width:800px){.sa-review-list article{grid-template-columns:1fr}.sa-review-list article div{gap:.45rem}}
</style>
<?php get_footer();
