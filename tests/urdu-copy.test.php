<?php
/** Run with php tests/urdu-copy.test.php. */
define( 'ABSPATH', __DIR__ );
function add_action( ...$args ) {}
function add_filter( ...$args ) {}
$_SERVER['REQUEST_URI'] = '/';
require dirname( __DIR__ ) . '/inc/bilingual.php';

function copy_check( $ok, $why ) {
	if ( ! $ok ) {
		throw new RuntimeException( $why );
	}
}

$faq  = '<details class="q"><summary>Do you deliver?</summary><p>Yes.</p></details>';
$link = '<a class="u" lang="ur" href="/urdu/">اردو</a>';
$html = '<main><p>Hello</p><details lang="ur" dir="rtl"><summary>اردو میں پڑھیں</summary><h3>سلام</h3></details>' . $faq . "<details class='jr-urdu' lang='ur'>\n<p>متن</p>\n</details>" . $link . '</main>';
copy_check( '<main><p>Hello</p>' . $faq . $link . '</main>' === stateart_without_urdu_copy( $html ), 'Urdu copy must go; questions and the language link must stay.' );
copy_check( $faq === stateart_without_urdu_copy( $faq ), 'English questions changed.' );
echo "PASS English pages leave out the Urdu copy.\n";
