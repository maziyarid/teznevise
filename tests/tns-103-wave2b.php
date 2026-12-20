<?php
/**
 * Wave 2B contract checks that do not need a full WordPress boot.
 *
 * @package Teznevise
 */

$root = dirname( __DIR__ );
$fail = 0;

function tns103_assert( $ok, $label ) {
	global $fail;
	echo ( $ok ? 'PASS  ' : 'FAIL  ' ) . $label . "\n";
	if ( ! $ok ) {
		$fail++;
	}
}

$sprint = file_get_contents( $root . '/inc/sprint-wave2b.php' );
$perf   = file_get_contents( $root . '/inc/perf.php' );
$css    = file_get_contents( $root . '/assets/css/hotfix-212.css' );
$footer = file_get_contents( $root . '/footer.php' );
$seo    = file_get_contents( $root . '/inc/seo.php' );
$compat = file_get_contents( $root . '/inc/frontend-compat.php' );

tns103_assert( false !== strpos( $sprint, "'/sitemap.xml'" ) && false !== strpos( $sprint, "'/sitemap_index.xml'" ), 'sitemap.xml 301 target is declared' );
foreach ( array(
	'/tavavot-proposol-arshad-va-doctori',
	'/rahnamay-negahsh-mohdit-pezhvsh-dar-payan-namah',
	'/research-gap',
	'/shakaf-ha-ye-nozri-o-amali',
	'/research-hypothesis-and-objectives-guide',
) as $from ) {
	tns103_assert( false !== strpos( $sprint, $from ), 'redirect source ' . $from );
}
tns103_assert( false !== strpos( $sprint, 'bluethesis\\.ir/statistical-analysis' ), 'bluethesis rewrite is present' );
tns103_assert( false !== strpos( $sprint, 'مشاوره تحلیل آماری تزنویسه' ), 'replacement anchor is present' );
tns103_assert( false !== strpos( $sprint, '/thesis/chapter-four/' ), 'tool chapter-four rewrite is present' );
tns103_assert( false !== strpos( $sprint, 'تحلیل آماری پایان‌نامه' ), 'nav label is present' );
tns103_assert( false !== strpos( $sprint, 'tz-hub-band' ) && false !== strpos( $sprint, 'stats-tools-hub' ), 'hub markup is present' );
tns103_assert( false !== strpos( $sprint, 'FAQPage' ) || false !== strpos( $sprint, 'teznevise_faq_collect' ), 'FAQ schema collection is wired' );
tns103_assert( false === strpos( $sprint, 'AggregateRating' ), 'sprint PHP does not emit AggregateRating' );
tns103_assert( false !== strpos( $sprint, 'info947' ) && false !== strpos( $sprint, '1200' ) && false !== strpos( $sprint, '938' ), 'info947 dimensions are declared' );
tns103_assert( false !== strpos( $perf, 'v2-foundation.css' ) && false !== strpos( $perf, 'hotfix-212.css' ), 'perf.php wires v2 and hotfix-212' );
tns103_assert( false !== strpos( $perf, 'hotfix-211.css' ) && strpos( $perf, 'hotfix-211.css' ) < strpos( $perf, 'hotfix-212.css' ), 'hotfix-211 stays before hotfix-212' );
tns103_assert( false === strpos( $sprint, 'teznevise_wave2b_enqueue_css' ), 'hotfix-212 is not enqueued a second time' );
tns103_assert( false === strpos( $css, 'aspect-ratio: attr(' ), 'invalid attr aspect-ratio rule is gone' );
tns103_assert( false !== strpos( $perf, 'hotfix-210.css' ), 'legacy runtime list still ends through hotfix-210 before 212' );
tns103_assert( false !== strpos( $css, '--tz-color-muted: #4b5c56' ), 'muted token is #4b5c56' );
tns103_assert( false !== strpos( $css, '--tz-color-quiet: #5a6a64' ), 'quiet token is #5a6a64' );
tns103_assert( false !== strpos( $css, 'min-height: 44px' ) && false !== strpos( $css, 'min-width: 44px' ), '44px tap targets are declared' );
tns103_assert( false !== strpos( $css, 'padding-block-end: 154px' ) && false !== strpos( $css, 'scroll-padding-bottom: 128px' ), 'floating-bar clearance is preserved' );
tns103_assert( false !== strpos( $css, '.tz-hero-orbit' ) && false !== strpos( $css, 'display: none' ), 'mobile hero orbit is hidden' );
tns103_assert( false !== strpos( $css, 'clamp(1.625rem, 4.6vw, 2.75rem)' ), 'mobile H1 clamp is declared' );
tns103_assert( false !== strpos( $footer, 'teznevise_wave2b_print_hubs' ), 'footer prints hub bands before leftover disclosure' );
tns103_assert( false !== strpos( $sprint, "'/research-rules'" ) && false !== strpos( $sprint, "'/fair-use-policy/'" ), 'research-rules redirects to fair-use-policy' );
if ( preg_match( '/function teznevise_should_noindex\(\) \{[\s\S]*?\$noindex_slugs = array\(([\s\S]*?)\);/', $seo, $noindex_match ) ) {
	tns103_assert( false === strpos( $noindex_match[1], "'fair-use-policy'" ), 'fair-use-policy is not a noindex slug' );
	tns103_assert( false !== strpos( $noindex_match[1], "'revision-policy'" ), 'other legal noindex slugs stay listed' );
} else {
	tns103_assert( false, 'noindex slug list is readable' );
}
tns103_assert( false !== strpos( $compat, "\$_POST['email']" ), 'lead handler reads the submitted email' );
tns103_assert( false !== strpos( $compat, 'Reply-To:' ), 'lead handler can set Reply-To' );
tns103_assert( false === strpos( $compat, "wp_die( esc_html__( 'درخواست نامعتبر است. لطفاً دوباره تلاش کنید.'" ), 'expired lead nonce does not hard-die' );
tns103_assert( false !== strpos( $compat, "'expired'" ) && false !== strpos( $compat, 'دوباره تلاش کنید' ), 'expired nonce returns a Persian retry message' );
tns103_assert( false !== strpos( $compat, 'name="email"' ), 'native lead form collects an optional email' );

if ( $fail ) {
	fwrite( STDERR, $fail . " wave2b checks failed\n" );
	exit( 1 );
}
echo "wave2b checks passed\n";
