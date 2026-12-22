<?php
/**
 * Unit checks for the §3.1 teznevise internal-linking module.
 *
 * Runs without WordPress by stubbing a small subset of core helpers.
 *
 * @package Teznevise
 */

define( 'ABSPATH', __DIR__ . '/' );

$GLOBALS['teznevise_ils_test_path'] = '/';

function add_filter() {}
function add_action() {}
function is_admin() { return false; }
function is_front_page() { return '/' === teznevise_ils_current_path(); }
function is_page() { return false; }
function is_page_template( $template = '' ) {
	$path = isset( $GLOBALS['teznevise_ils_test_path'] ) ? (string) $GLOBALS['teznevise_ils_test_path'] : '';
	return 'page-tool.php' === $template && false !== strpos( $path, '/online-calculation-tools/' );
}
function get_the_ID() { return 1; }
function get_post_field( $field, $post_id ) { return ''; }
function home_url( $path = '' ) { return 'https://teznevise.ir' . $path; }
function esc_url( $url ) { return (string) $url; }
function esc_html( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
function wp_unslash( $value ) { return $value; }
function wp_parse_url( $url, $component = -1 ) { return parse_url( $url, $component ); }
function untrailingslashit( $value ) { return rtrim( (string) $value, '/\\' ); }
function trailingslashit( $value ) { return untrailingslashit( $value ) . '/'; }

require dirname( __DIR__ ) . '/inc/internal-linking-spec.php';

$failures = 0;
function ils_assert( $condition, $message ) {
	global $failures;
	if ( $condition ) {
		echo "PASS  {$message}\n";
		return;
	}
	++$failures;
	echo "FAIL  {$message}\n";
}

$rows = teznevise_ils_spec_rows();
ils_assert( 21 === count( $rows ), 'spec contains 21 source-to-target rows' );

$restricted = teznevise_ils_restricted_terms();
$blocked    = teznevise_ils_blocked_hosts();

foreach ( teznevise_ils_mappings() as $mapping ) {
	$block = teznevise_ils_build_block( $mapping['source'], '' );
	ils_assert( '' !== $block, 'mapping ' . $mapping['id'] . ' emits a block for ' . $mapping['source'] );

	if ( 'masters_h2' === $mapping['kind'] ) {
		ils_assert( false !== strpos( $block, '<h2 id="payan-name-karshenasi-arshad">پایان‌نامه کارشناسی ارشد</h2>' ), 'thesis hub emits the masters H2' );
		ils_assert( false !== strpos( $block, 'انجام پایان نامه کارشناسی ارشد' ), 'masters H2 uses کارشناسی ارشد keyword' );
		ils_assert( false !== strpos( $block, 'انجام پایان نامه ارشد' ), 'masters H2 uses ارشد keyword' );
		ils_assert( false !== strpos( $block, 'https://teznevise.ir/thesis/' ), 'masters H2 links stay on /thesis/' );
		ils_assert( false !== strpos( $block, 'https://teznevise.ir/inquiry/' ), 'masters H2 includes inquiry path' );
		continue;
	}

	$target_url = 'https://teznevise.ir' . $mapping['target'];
	ils_assert( false !== strpos( $block, 'href="' . $target_url . '"' ), 'mapping ' . $mapping['id'] . ' emits ' . $target_url );
	ils_assert( false !== strpos( $block, '>' . $mapping['anchor'] . '</a>' ), 'mapping ' . $mapping['id'] . ' uses exact anchor ' . $mapping['anchor'] );

	$already = '<p><a href="' . $target_url . '">existing</a></p>';
	$skipped = teznevise_ils_build_block( $mapping['source'], $already );
	if ( '/thesis/' === $mapping['source'] && '/thesis/phd/' === $mapping['target'] ) {
		ils_assert( false !== strpos( $skipped, $mapping['anchor'] ), 'thesis hub still surfaces the visible phd link' );
	} else {
		ils_assert( false === strpos( $skipped, '>' . $mapping['anchor'] . '</a>' ), 'mapping ' . $mapping['id'] . ' does not duplicate an existing target link' );
	}

	foreach ( $restricted as $term ) {
		ils_assert( false === stripos( $block, $term ), 'mapping ' . $mapping['id'] . ' omits restricted term ' . $term );
	}
	foreach ( $blocked as $host ) {
		ils_assert( false === stripos( $block, $host ), 'mapping ' . $mapping['id'] . ' omits blocked host ' . $host );
	}
}

$proposal = teznevise_ils_build_block( '/proposal/', '' );
ils_assert( false !== strpos( $proposal, 'بر اساس مقطع' ), 'proposal page emits the child-card heading' );
ils_assert( false !== strpos( $proposal, 'href="https://teznevise.ir/proposal/phd/"' ), 'proposal page links to /proposal/phd/' );
ils_assert( false !== strpos( $proposal, 'مشاوره پروپوزال دکتری' ), 'proposal child card uses the spec anchor' );

$tool_cases = array(
	array( '/online-calculation-tools/chi-square-calculator/', 'https://teznevise.ir/thesis/', 'راهنمای مسیر پژوهش کارشناسی ارشد' ),
	array( '/online-calculation-tools/regression-calculator/', 'https://teznevise.ir/thesis/', 'راهنمایی تحلیل داده‌های پایان‌نامه' ),
	array( '/online-calculation-tools/sample-size-calculator/', 'https://teznevise.ir/proposal/', 'طراحی روش نمونه‌گیری در پروپوزال' ),
);
foreach ( $tool_cases as $tool_case ) {
	$GLOBALS['teznevise_ils_printed']   = false;
	$GLOBALS['teznevise_ils_test_path'] = $tool_case[0];
	$filtered                           = teznevise_ils_filter_content( '<p>calculator body</p>' );
	ils_assert( '<p>calculator body</p>' === $filtered, $tool_case[0] . ' is not injected through the_content' );
	ils_assert( false === strpos( $filtered, 'tz-ils-block' ), $tool_case[0] . ' the_content output has no spec block' );
	ob_start();
	teznevise_ils_print_visible();
	$printed = (string) ob_get_clean();
	ils_assert( false !== strpos( $printed, 'tz-ils-block' ), $tool_case[0] . ' prints through the visible footer hook' );
	ils_assert( false !== strpos( $printed, 'href="' . $tool_case[1] . '"' ), $tool_case[0] . ' visible block emits ' . $tool_case[1] );
	ils_assert( false !== strpos( $printed, '>' . $tool_case[2] . '</a>' ), $tool_case[0] . ' visible block uses exact anchor ' . $tool_case[2] );
}

$GLOBALS['teznevise_ils_printed']   = false;
$GLOBALS['teznevise_ils_test_path'] = '/research-abc/';
$first = teznevise_ils_build_block( '/research-abc/', '<p>body</p>' );
$again = teznevise_ils_build_block( '/research-abc/', $first );
ils_assert( '' !== $first, 'research-abc block is generated' );
ils_assert( '' === $again, 'second pass is idempotent when the spec block is already present' );

$emitted = '';
foreach ( teznevise_ils_mappings() as $mapping ) {
	$emitted .= teznevise_ils_build_block( $mapping['source'], '' );
}
foreach ( $restricted as $term ) {
	ils_assert( false === stripos( $emitted, $term ), 'emitted markup omits restricted term ' . $term );
}
ils_assert( false === stripos( $emitted, 'teznevisan.ir' ), 'emitted markup omits teznevisan.ir' );

$module = file_get_contents( dirname( __DIR__ ) . '/inc/internal-linking-spec.php' );
ils_assert( false === strpos( $module, 'href="https://teznevisan.ir' ), 'module never emits a teznevisan.ir href' );
ils_assert( false === strpos( $module, "href='https://teznevisan.ir" ), 'module never emits a teznevisan.ir href with single quotes' );

$functions = file_get_contents( dirname( __DIR__ ) . '/functions.php' );
ils_assert( false !== strpos( $functions, "require_once TEZNEVISE_DIR . '/inc/internal-linking-spec.php';" ), 'functions.php loads the module' );

$footer = file_get_contents( dirname( __DIR__ ) . '/footer.php' );
ils_assert( false !== strpos( $footer, 'teznevise_ils_print_visible' ), 'footer prints the visible block before leftover disclosure' );

$lint_files = array(
	dirname( __DIR__ ) . '/inc/internal-linking-spec.php',
	dirname( __DIR__ ) . '/functions.php',
	dirname( __DIR__ ) . '/footer.php',
	__FILE__,
);
foreach ( $lint_files as $file ) {
	$out  = array();
	$code = 0;
	exec( 'php -l ' . escapeshellarg( $file ) . ' 2>&1', $out, $code );
	ils_assert( 0 === $code, 'php -l ' . basename( $file ) );
}

if ( $failures ) {
	fwrite( STDERR, $failures . " internal-linking checks failed\n" );
	exit( 1 );
}
echo "internal-linking spec checks passed\n";
