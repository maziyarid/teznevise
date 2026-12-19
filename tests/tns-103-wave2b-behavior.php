<?php
/**
 * Behavioural checks for Wave 2B helpers, with a tiny WordPress stub.
 *
 * @package Teznevise
 */

define( 'ABSPATH', __DIR__ . '/' );

$GLOBALS['tns103_path'] = '/thesis';

function add_action() {}
function add_filter() {}
function is_admin() { return false; }
function wp_doing_ajax() { return false; }
function wp_doing_cron() { return false; }
function is_page() { return true; }
function is_page_template() { return false; }
function home_url( $path = '' ) { return 'https://teznevise.ir' . $path; }
function esc_url( $url ) { return $url; }
function esc_html( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
function wp_unslash( $value ) { return $value; }
function wp_parse_url( $url, $component = -1 ) { return parse_url( $url, $component ); }
function untrailingslashit( $value ) { return rtrim( (string) $value, '/\\' ); }

$_SERVER['REQUEST_URI'] = '/thesis/';

require dirname( __DIR__ ) . '/inc/sprint-wave2b.php';

$fail = 0;
function tns103_ok( $cond, $label ) {
	global $fail;
	echo ( $cond ? 'PASS  ' : 'FAIL  ' ) . $label . "\n";
	if ( ! $cond ) {
		$fail++;
	}
}

$map = teznevise_wave2b_redirect_map();
tns103_ok( isset( $map['/sitemap.xml'] ) && '/sitemap_index.xml' === $map['/sitemap.xml'], 'sitemap redirect target' );
tns103_ok( isset( $map['/research-rules'] ) && '/fair-use-policy/' === $map['/research-rules'], 'research-rules redirect target' );

$_SERVER['REQUEST_URI'] = '/online-calculation-tools/cronbachs-alpha-calculator/';
$html = '<html><head><style>.hero-actions{display:flex}</style></head><body><main id="main-content"><a href="https://bluethesis.ir/statistical-analysis/">تحلیل</a><a href="/thesis/chapter-four/">انجام فصل چهارم</a></main></body></html>';
$out  = teznevise_wave2b_rewrite_html( $html );
tns103_ok( false !== strpos( $out, 'https://teznevise.ir/service-statistics/' ), 'bluethesis link rewritten' );
tns103_ok( false === strpos( $out, 'bluethesis.ir' ), 'bluethesis host removed' );
tns103_ok( false === strpos( $out, '/thesis/chapter-four/' ), 'tool chapter-four link rewritten' );
tns103_ok( false !== strpos( $out, 'مشاوره تحلیل آماری تزنویسه' ), 'replacement anchor used' );

$_SERVER['REQUEST_URI'] = '/thesis/';
$hero = '<style>.hero-actions{display:flex}</style><section class="page-hero-new tz-hero-split"><div class="hero-actions tez-builder-actions"><a class="btn-tz" href="/inquiry/">ثبت درخواست مشاوره</a></div></section><div class="tz-classic-disclosure"></div>';
$cta  = teznevise_wave2b_inject_secondary_cta( $hero );
tns103_ok( false !== strpos( $cta, 'tz-hero-secondary-cta' ), 'secondary CTA inserted in hero split' );
tns103_ok( substr_count( $cta, 'tz-hero-secondary-cta' ) === 1, 'secondary CTA inserted once' );
tns103_ok( strpos( $cta, 'tz-hero-secondary-cta' ) > strpos( $cta, 'tz-hero-split' ), 'secondary CTA stays inside the hero split' );

$already = '<main><section class="tz-hub-band">already</section><div class="tz-classic-disclosure"></div></main>';
$same    = teznevise_wave2b_inject_hubs_if_missing( $already );
tns103_ok( $same === $already, 'hub injection skipped when hubs already printed' );

$_SERVER['REQUEST_URI'] = '/online-calculation-tools/sample-size-calculator/';
$tool = '<main id="main-content"><section class="service-hero"><h1>حجم نمونه</h1></section><div class="tz-classic-disclosure"></div></main>';
$morgan = teznevise_wave2b_inject_morgan_table( $tool );
tns103_ok( strpos( $morgan, 'tz-morgan-table' ) > strpos( $morgan, '<h1>' ), 'Morgan table stays below the tool H1' );
tns103_ok( strpos( $morgan, 'tz-morgan-table' ) < strpos( $morgan, 'tz-classic-disclosure' ), 'Morgan table stays above the disclosure' );

$_SERVER['REQUEST_URI'] = '/thesis/';
$seo = teznevise_wave2b_current_seo();
tns103_ok( is_array( $seo ) && false !== strpos( $seo['title'], 'مشاوره و راهنمای انجام پایان‌نامه' ), 'thesis title override' );
tns103_ok( 'مشاوره و راهنمای انجام پایان‌نامه ارشد و دکتری | تزنویسه' === teznevise_wave2b_filter_title( 'old' ), 'title filter returns sprint title' );
tns103_ok( false !== strpos( teznevise_wave2b_filter_desc( 'old' ), 'مشاوره انجام پایان‌نامه' ), 'description filter returns sprint description' );

$img = teznevise_wave2b_fix_info_image( '<img src="https://teznevise.ir/wp-content/uploads/2026/11/info947.png" alt="x">' );
tns103_ok( false !== strpos( $img, 'width="1200"' ) && false !== strpos( $img, 'height="938"' ), 'info947 gets width and height' );

if ( $fail ) {
	fwrite( STDERR, $fail . " behavioural checks failed\n" );
	exit( 1 );
}
echo "wave2b behavioural checks passed\n";
