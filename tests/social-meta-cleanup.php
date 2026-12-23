<?php
/**
 * Contract tests for Rank Math Twitter Card author-leak cleanup.
 *
 * Runs without WordPress by stubbing a small subset of core helpers.
 *
 * @package Teznevise
 */

$root = dirname( __DIR__ );

$failures = 0;
function tz_assert( $condition, $message ) {
	global $failures;
	if ( $condition ) {
		echo "PASS  {$message}\n";
		return;
	}
	++$failures;
	echo "FAIL  {$message}\n";
}

function tz_php_lint( $file ) {
	$cmd = 'php -l ' . escapeshellarg( $file ) . ' 2>&1';
	exec( $cmd, $output, $code );
	return array( 0 === $code, implode( "\n", $output ) );
}

list( $ok_cleanup, $lint_cleanup ) = tz_php_lint( $root . '/inc/social-meta-cleanup.php' );
tz_assert( $ok_cleanup, 'php -l inc/social-meta-cleanup.php: ' . $lint_cleanup );

list( $ok_functions, $lint_functions ) = tz_php_lint( $root . '/functions.php' );
tz_assert( $ok_functions, 'php -l functions.php: ' . $lint_functions );

$functions_src = (string) file_get_contents( $root . '/functions.php' );
$require_count = preg_match_all(
	"/require_once TEZNEVISE_DIR \\. '\\/inc\\/social-meta-cleanup\\.php';/",
	$functions_src
);
tz_assert( 1 === $require_count, 'functions.php wires social-meta-cleanup.php with exactly one require_once' );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', $root . '/' );
}

$GLOBALS['tz_filters'] = array();

function add_filter( $hook, $callback, $priority = 10, $accepted_args = 1 ) {
	$GLOBALS['tz_filters'][ $hook ][] = $callback;
	return true;
}
function add_action( $hook, $callback, $priority = 10, $accepted_args = 1 ) {
	return true;
}
function apply_filters( $hook, $value ) {
	if ( empty( $GLOBALS['tz_filters'][ $hook ] ) ) {
		return $value;
	}
	foreach ( $GLOBALS['tz_filters'][ $hook ] as $callback ) {
		$value = call_user_func( $callback, $value );
	}
	return $value;
}
function __( $text, $domain = 'default' ) {
	unset( $domain );
	return $text;
}

$rank_math_was_defined = defined( 'RANK_MATH_VERSION' );
tz_assert( ! $rank_math_was_defined, 'fixture starts with Rank Math absent' );

$load_error = '';
try {
	require $root . '/inc/social-meta-cleanup.php';
} catch ( Throwable $e ) {
	$load_error = $e->getMessage();
}
tz_assert( '' === $load_error, 'loading inc/social-meta-cleanup.php with Rank Math absent causes no fatal' );
tz_assert( function_exists( 'teznevise_filter_twitter_label1' ), 'label1 filter callback is defined without Rank Math' );
tz_assert( function_exists( 'teznevise_filter_twitter_data1' ), 'data1 filter callback is defined without Rank Math' );

$registered = isset( $GLOBALS['tz_filters']['rank_math/opengraph/twitter_twitter:label1'] )
	&& isset( $GLOBALS['tz_filters']['rank_math/opengraph/twitter_twitter:data1'] );
tz_assert( $registered, 'registers rank_math/opengraph/twitter_twitter:label1 and twitter:data1' );

$slack_registered = isset( $GLOBALS['tz_filters']['rank_math/opengraph/slack/twitter_label1'] )
	&& isset( $GLOBALS['tz_filters']['rank_math/opengraph/slack/twitter_data1'] )
	&& isset( $GLOBALS['tz_filters']['rank_math/opengraph/slack_enhanced_data'] );
tz_assert( $slack_registered, 'registers current Rank Math Slack twitter_label1/data1 and slack_enhanced_data hooks' );

/**
 * Simulate Rank Math tag() sequencing for label1 then data1.
 *
 * @param string $label_hook Label filter hook.
 * @param string $data_hook  Data filter hook.
 * @param mixed  $label      Label value.
 * @param mixed  $data       Data value.
 * @return array{0:mixed,1:mixed}
 */
function tz_rank_math_slot1( $label_hook, $data_hook, $label, $data ) {
	$filtered_label = apply_filters( $label_hook, $label );
	$filtered_data  = apply_filters( $data_hook, $data );
	return array( $filtered_label, $filtered_data );
}

$author_labels = array( 'Written by', 'نویسنده', 'Author', '  نویسنده  ' );
foreach ( $author_labels as $author_label ) {
	list( $label_out, $data_out ) = tz_rank_math_slot1(
		'rank_math/opengraph/twitter_twitter:label1',
		'rank_math/opengraph/twitter_twitter:data1',
		$author_label,
		'maziyarid'
	);
	tz_assert( false === $label_out, 'author label "' . $author_label . '" suppresses twitter:label1' );
	tz_assert( false === $data_out, 'author label "' . $author_label . '" suppresses twitter:data1' );
}

list( $home_label, $home_data ) = tz_rank_math_slot1(
	'rank_math/opengraph/slack/twitter_label1',
	'rank_math/opengraph/slack/twitter_data1',
	'نویسنده',
	'maziyarid'
);
tz_assert( false === $home_label && false === $home_data, 'homepage/post fixture: Persian author pair on Slack hooks returns false' );

$reading_labels = array( 'Time to read', 'زمان خواندن' );
foreach ( $reading_labels as $reading_label ) {
	$reading_data = ( 'زمان خواندن' === $reading_label ) ? '11 دقیقه' : '11 minutes';
	list( $label_out, $data_out ) = tz_rank_math_slot1(
		'rank_math/opengraph/twitter_twitter:label1',
		'rank_math/opengraph/twitter_twitter:data1',
		$reading_label,
		$reading_data
	);
	tz_assert( $reading_label === $label_out, 'reading-time label "' . $reading_label . '" is preserved on twitter:label1' );
	tz_assert( $reading_data === $data_out, 'reading-time data for "' . $reading_label . '" is preserved on twitter:data1' );
}

$label2 = apply_filters( 'rank_math/opengraph/slack/twitter_label2', 'زمان خواندن' );
$data2  = apply_filters( 'rank_math/opengraph/slack/twitter_data2', '1 دقیقه' );
tz_assert( 'زمان خواندن' === $label2, 'twitter:label2 reading-time is not hooked and stays intact' );
tz_assert( '1 دقیقه' === $data2, 'twitter:data2 reading-time is not hooked and stays intact' );

$post_slack = apply_filters(
	'rank_math/opengraph/slack_enhanced_data',
	array(
		'نویسنده'     => 'maziyarid',
		'زمان خواندن' => '6 دقیقه',
	)
);
tz_assert( is_array( $post_slack ) && ! isset( $post_slack['نویسنده'] ), 'slack_enhanced_data drops the Persian author key' );
tz_assert( isset( $post_slack['زمان خواندن'] ) && '6 دقیقه' === $post_slack['زمان خواندن'], 'slack_enhanced_data keeps reading time' );

$page_slack = apply_filters(
	'rank_math/opengraph/slack_enhanced_data',
	array(
		'زمان خواندن' => '11 دقیقه',
	)
);
tz_assert( isset( $page_slack['زمان خواندن'] ) && '11 دقیقه' === $page_slack['زمان خواندن'], 'page slack_enhanced_data reading-time pair is preserved' );

$english_slack = apply_filters(
	'rank_math/opengraph/twitter/slack_enhanced_data',
	array(
		'Written by'   => 'Jane Doe',
		'Time to read' => '4 minutes',
	)
);
tz_assert( ! isset( $english_slack['Written by'] ), 'English Written by key is removed from slack_enhanced_data' );
tz_assert( isset( $english_slack['Time to read'] ) && '4 minutes' === $english_slack['Time to read'], 'English Time to read survives slack_enhanced_data' );

$absent_script = <<<'PHP'
<?php
define( 'ABSPATH', sys_get_temp_dir() . '/' );
function add_filter( $hook, $callback, $priority = 10, $accepted_args = 1 ) { return true; }
function add_action( $hook, $callback, $priority = 10, $accepted_args = 1 ) { return true; }
require $argv[1];
if ( defined( 'RANK_MATH_VERSION' ) ) {
	fwrite( STDERR, "Rank Math unexpectedly defined\n" );
	exit( 2 );
}
echo "rank-math-absent-ok\n";
PHP;
$tmp = tempnam( sys_get_temp_dir(), 'tz-social-meta-' );
file_put_contents( $tmp, $absent_script );
$absent_cmd = 'php ' . escapeshellarg( $tmp ) . ' ' . escapeshellarg( $root . '/inc/social-meta-cleanup.php' ) . ' 2>&1';
exec( $absent_cmd, $absent_out, $absent_code );
@unlink( $tmp );
$absent_text = implode( "\n", $absent_out );
tz_assert( 0 === $absent_code && false !== strpos( $absent_text, 'rank-math-absent-ok' ), 'subprocess load without Rank Math: ' . $absent_text );
tz_assert( false === stripos( $absent_text, 'warning' ) && false === stripos( $absent_text, 'fatal' ), 'Rank Math absent load emits no warning/fatal' );

if ( $failures ) {
	fwrite( STDERR, $failures . " social-meta-cleanup test(s) failed\n" );
	exit( 1 );
}
echo "social-meta-cleanup tests passed\n";
