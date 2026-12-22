<?php
/**
 * Build server fallbacks without WordPress or PHP at request time.
 * php tools/build-errors.php OUTPUT_DIRECTORY
 * Install the HTML files in the theme's errors/ directory. Put the generated
 * directives outside the WordPress-managed block in the site's .htaccess.
 */
if ( 'cli' !== PHP_SAPI || empty( $argv[1] ) ) {
	exit( 1 );
}
require_once dirname( __DIR__ ) . '/inc/error-page.php';
$out = $argv[1];
if ( ! is_dir( $out ) && ! mkdir( $out, 0755, true ) ) {
	exit( 1 );
}
$base = '/wp-content/themes/stateart';
$css = file_get_contents( dirname( __DIR__ ) . '/assets/css/error.css' );
$rules = "# BEGIN Stateart error pages\n";
foreach ( stateart_error_messages() as $code => $copy ) {
	$rules .= "ErrorDocument $code $base/errors/$code.html\n";
	ob_start();
	?>
<!doctype html>
<html lang="ur" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,follow">
<title><?php echo $code . ' ' . $copy[2]; ?> | اسٹیٹ آرٹ</title>
<style>
:root{--paper:#fff;--navy:#1a2a5e;--ink:#0f1a36;--ink-3:#26335e;--cyan:#00aeef;--pad:clamp(20px,4vw,70px)}
*{box-sizing:border-box;min-width:0}
body{margin:0;font:16px/1.25 'Inter Tight',Arial,sans-serif;color:var(--ink)}
a{color:inherit;text-decoration:none}
.pad{padding-inline:var(--pad)}
header{display:flex;align-items:center;justify-content:space-between;position:absolute;top:24px;left:0;right:0;max-width:1920px;margin:auto}
header button{font:inherit;background:none;color:inherit;border:0;cursor:pointer;min-height:44px;text-decoration:underline;text-underline-offset:5px}
header button:lang(en){font-family:Arial,sans-serif}
header button:lang(ur){font-family:Nastaliq,Tahoma,serif;line-height:2.3}
header img{width:clamp(90px,17vw,132px)}
.btn{background:var(--navy);color:#fff;padding:12px 24px;border-radius:2px}
.u{border-bottom:1px solid;padding-bottom:2px}
@font-face{font-family:Nastaliq;src:url('<?php echo $base; ?>/assets/fonts/noto-nastaliq-urdu-v1.woff2') format('woff2');font-display:swap;unicode-range:U+0600-06FF}
html:lang(ur) body{font-family:Nastaliq,Tahoma,serif}
<?php echo $css; ?>
</style>
</head>
<body>
<header class="pad">
	<a href="/urdu/"><img src="<?php echo $base; ?>/assets/img/logo/stateart-logo.svg" alt="اسٹیٹ آرٹ"></a>
	<button hidden type="button" lang="en" dir="ltr">English</button>
</header>
<?php stateart_error_panel( $code, true, '/urdu/', '/urdu/services/' ); ?>
<template><?php stateart_error_panel( $code, false, '/', '/services/' ); ?></template>
<script>
const switcher = document.querySelector('header button');
const alternate = document.querySelector('template').content;
switcher.hidden = false;
switcher.addEventListener('click', () => {
  const urdu = switcher.lang === 'ur';
  const root = document.documentElement;
  root.lang = switcher.lang;
  root.dir = switcher.dir;
  const current = document.querySelector('main');
  current.replaceWith(alternate.querySelector('main'));
  alternate.append(current);
  const brand = urdu ? 'اسٹیٹ آرٹ' : 'Stateart';
  document.title = document.querySelector('h1').textContent + ' | ' + brand;
  document.querySelector('header a').href = urdu ? '/urdu/' : '/';
  document.querySelector('header img').alt = brand;
  switcher.lang = urdu ? 'en' : 'ur';
  switcher.dir = urdu ? 'ltr' : 'rtl';
  switcher.textContent = urdu ? 'English' : 'اردو';
});
</script>
</body>
</html>
	<?php
	if ( false === file_put_contents( "$out/$code.html", ob_get_clean() ) ) {
		exit( 1 );
	}
}
echo $rules . "# END Stateart error pages\n";
