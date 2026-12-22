<?php
/**
 * TNS-105: /sabt-sefaresh/ theme fallback — 301 helper and content href rewrite.
 *
 * Runs without WordPress by stubbing a small subset of core helpers.
 *
 * @package Teznevise
 */

define( 'ABSPATH', __DIR__ . '/' );
define( 'TEZNEVISE_TESTING', true );

$tz_actions  = array();
$tz_filters  = array();
$tz_redirect = null;

function add_filter( $hook, $callback, $priority = 10, $accepted_args = 1 ) {
	global $tz_filters;
	$tz_filters[] = array( $hook, $callback, $priority );
}
function add_action( $hook, $callback, $priority = 10, $accepted_args = 1 ) {
	global $tz_actions;
	$tz_actions[] = array( $hook, $callback, $priority );
}
function home_url( $path = '/' ) {
	return 'https://teznevise.ir' . $path;
}
function wp_parse_url( $url, $component = -1 ) {
	return parse_url( $url, $component );
}
function wp_unslash( $value ) {
	return $value;
}
function wp_safe_redirect( $location, $status = 302 ) {
	global $tz_redirect;
	$tz_redirect = array(
		'location' => $location,
		'status'   => $status,
	);
	return true;
}
function is_admin() {
	return false;
}
function wp_doing_ajax() {
	return false;
}

$helper = dirname( __DIR__ ) . '/inc/sabt-sefaresh.php';
if ( ! is_readable( $helper ) ) {
	fwrite( STDERR, "FAIL  missing helper inc/sabt-sefaresh.php\n" );
	exit( 1 );
}
require $helper;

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

$functions = file_get_contents( dirname( __DIR__ ) . '/functions.php' );
tz_assert( false !== strpos( $functions, "inc/sabt-sefaresh.php" ), 'functions.php loads inc/sabt-sefaresh.php' );
tz_assert( false !== strpos( $functions, 'assets/js/floating-order-guard.js' ), 'functions.php enqueues floating-order-guard.js' );

$hooked_redirect = false;
$hooked_content  = false;
foreach ( $tz_actions as $row ) {
	if ( 'template_redirect' === $row[0] ) {
		$hooked_redirect = true;
	}
}
foreach ( $tz_filters as $row ) {
	if ( 'the_content' === $row[0] ) {
		$hooked_content = true;
	}
}
tz_assert( $hooked_redirect, 'redirect helper is hooked on template_redirect' );
tz_assert( $hooked_content, 'link rewrite is hooked on the_content' );

tz_assert( true === teznevise_is_sabt_sefaresh_path( '/sabt-sefaresh' ), 'path /sabt-sefaresh matches' );
tz_assert( true === teznevise_is_sabt_sefaresh_path( '/sabt-sefaresh/' ), 'path /sabt-sefaresh/ matches' );
tz_assert( false === teznevise_is_sabt_sefaresh_path( '/inquiry/' ), 'path /inquiry/ does not match' );
tz_assert( false === teznevise_is_sabt_sefaresh_path( '/sabt-sefaresh-old/' ), 'longer slug does not match' );

$html = '<p><a href="/sabt-sefaresh/">ثبت</a> <a href="/sabt-sefaresh">ثبت ۲</a> <a href="https://teznevise.ir/sabt-sefaresh/">ثبت ۳</a> <a href="/inquiry/">سفارش</a></p>';
$rewritten = teznevise_rewrite_sabt_sefaresh_hrefs( $html );
tz_assert( false === strpos( $rewritten, '/sabt-sefaresh' ), 'rewritten HTML no longer points at /sabt-sefaresh' );
tz_assert( 3 === substr_count( $rewritten, 'https://teznevise.ir/inquiry/' ), 'three sabt-sefaresh hrefs rewrite to inquiry' );
tz_assert( false !== strpos( $rewritten, 'href="/inquiry/"' ), 'unrelated inquiry href is preserved' );

$query_html = '<a href="/sabt-sefaresh/?utm_source=x">کمپین</a> <a href="//teznevise.ir/sabt-sefaresh/#form">پروتکل</a>';
$query_rewritten = teznevise_rewrite_sabt_sefaresh_hrefs( $query_html );
tz_assert( false !== strpos( $query_rewritten, 'href="https://teznevise.ir/inquiry/?utm_source=x"' ), 'query href rewrites and keeps utm_source' );
tz_assert( false !== strpos( $query_rewritten, 'href="https://teznevise.ir/inquiry/#form"' ), 'protocol-relative href rewrites and keeps fragment' );

$_SERVER['REQUEST_URI'] = '/sabt-sefaresh/';
$tz_redirect            = null;
teznevise_redirect_sabt_sefaresh();
tz_assert( is_array( $tz_redirect ), 'slash path triggers a redirect' );
tz_assert( isset( $tz_redirect['status'] ) && 301 === (int) $tz_redirect['status'], 'redirect status is 301' );
tz_assert( isset( $tz_redirect['location'] ) && 'https://teznevise.ir/inquiry/' === $tz_redirect['location'], 'redirect target is home_url(/inquiry/)' );

$_SERVER['REQUEST_URI'] = '/sabt-sefaresh';
$tz_redirect            = null;
teznevise_redirect_sabt_sefaresh();
tz_assert( is_array( $tz_redirect ) && 301 === (int) $tz_redirect['status'], 'unslash path also 301s' );

$_SERVER['REQUEST_URI'] = '/sabt-sefaresh/?utm_source=x&gclid=1';
$tz_redirect            = null;
teznevise_redirect_sabt_sefaresh();
tz_assert( isset( $tz_redirect['location'] ) && 'https://teznevise.ir/inquiry/?utm_source=x&gclid=1' === $tz_redirect['location'], 'redirect keeps the original query string' );

$_SERVER['REQUEST_URI'] = '/inquiry/';
$tz_redirect            = null;
teznevise_redirect_sabt_sefaresh();
tz_assert( null === $tz_redirect, 'inquiry path is not redirected' );

if ( $failures ) {
	fwrite( STDERR, "{$failures} failure(s)\n" );
	exit( 1 );
}
echo "sabt-sefaresh checks passed\n";
