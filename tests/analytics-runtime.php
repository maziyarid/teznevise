<?php
/**
 * Smoke tests for GA4 consent defaults and the GTM noscript fallback.
 *
 * Runs without WordPress by stubbing a small subset of core helpers.
 *
 * Project: Teznevise WordPress Theme
 * Author: MAZ//ID (Maziyar)
 * Brand: MΛZ — https://github.com/maziyarid/M-Z
 *
 * @package Teznevise
 */

define( 'ABSPATH', __DIR__ . '/' );

$tz_analytics_actions = array();

function add_filter( $hook, $callback, $priority = 10, $accepted_args = 1 ) {}
function remove_filter( $hook, $callback, $priority = 10 ) {}
function add_action( $hook, $callback, $priority = 10, $accepted_args = 1 ) {
	global $tz_analytics_actions;
	$tz_analytics_actions[] = array( $hook, $callback, $priority );
}
function is_admin() {
	return ! empty( $GLOBALS['tz_analytics_is_admin'] );
}
function esc_url( $url ) {
	return htmlspecialchars( (string) $url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
}

require dirname( __DIR__ ) . '/inc/analytics-runtime.php';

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

function tz_capture( $callback ) {
	ob_start();
	$callback();
	return (string) ob_get_clean();
}

$ga4 = tz_capture( 'teznevise_output_ga4_tag' );
$consent_pos = strpos( $ga4, "gtag('consent', 'default'" );
$config_pos  = strpos( $ga4, "gtag('config', 'G-ZTB0ERWJYN'" );
$gtag_fn_pos = strpos( $ga4, 'function gtag()' );
$datalayer_pos = strpos( $ga4, 'window.dataLayer' );

tz_assert( false !== $datalayer_pos && false !== $gtag_fn_pos, 'GA4 snippet initializes dataLayer and gtag()' );
tz_assert( false !== $consent_pos, 'GA4 snippet emits gtag consent default' );
tz_assert( false !== $config_pos, 'GA4 snippet emits gtag config for G-ZTB0ERWJYN' );
tz_assert( false !== $consent_pos && false !== $config_pos && $consent_pos < $config_pos, 'consent default is emitted before gtag config' );
tz_assert( false !== $gtag_fn_pos && false !== $consent_pos && $gtag_fn_pos < $consent_pos, 'consent default is emitted after gtag() initialization' );

foreach ( array( 'analytics_storage', 'ad_storage', 'ad_user_data', 'ad_personalization' ) as $consent_key ) {
	tz_assert(
		false !== strpos( $ga4, "'" . $consent_key . "': 'granted'" ),
		$consent_key . " is granted in the consent default"
	);
}

$noscript_hooked = false;
foreach ( $tz_analytics_actions as $action ) {
	if ( 'wp_body_open' === $action[0] && 'teznevise_output_gtm_noscript' === $action[1] ) {
		$noscript_hooked = true;
		break;
	}
}
tz_assert( $noscript_hooked, 'GTM noscript fallback is hooked to wp_body_open' );

$header = (string) file_get_contents( dirname( __DIR__ ) . '/header.php' );
tz_assert( false !== strpos( $header, 'wp_body_open()' ), 'header.php calls wp_body_open()' );
tz_assert( false === strpos( $header, 'googletagmanager.com/ns.html' ), 'header.php does not hard-code a second GTM noscript iframe' );
tz_assert( false === strpos( $header, 'GTM-T32XKX5Z' ), 'header.php does not duplicate the GTM container snippet' );

$GLOBALS['tz_analytics_is_admin'] = true;
tz_assert( '' === tz_capture( 'teznevise_output_gtm_noscript' ), 'noscript fallback is skipped in admin' );
$GLOBALS['tz_analytics_is_admin'] = false;

$noscript_once  = tz_capture( 'teznevise_output_gtm_noscript' );
$noscript_twice = tz_capture( 'teznevise_output_gtm_noscript' );
$combined       = $noscript_once . $noscript_twice;

tz_assert( false !== strpos( $noscript_once, '<noscript>' ), 'noscript fallback renders a noscript element' );
tz_assert( false !== strpos( $noscript_once, 'GTM-T32XKX5Z' ), 'noscript fallback includes GTM-T32XKX5Z' );
tz_assert( false !== strpos( $noscript_once, 'ns.html?id=GTM-T32XKX5Z' ), 'noscript fallback uses the GTM ns.html iframe' );
tz_assert( 1 === substr_count( $combined, '<noscript>' ), 'noscript fallback renders once without duplicate output' );
tz_assert( 1 === substr_count( $combined, 'ns.html?id=GTM-T32XKX5Z' ), 'noscript iframe src is printed once' );
tz_assert( '' === $noscript_twice, 'second noscript render is a no-op' );

$gtm = tz_capture( 'teznevise_output_gtm_tag' );
tz_assert( false === strpos( $gtm, '<noscript>' ), 'head GTM snippet does not also print the noscript iframe' );
tz_assert( false !== strpos( $gtm, "/_tzgtm/?id=GTM-T32XKX5Z" ), 'head GTM snippet still uses the first-party gateway path' );

$GLOBALS['tz_analytics_is_admin'] = true;
tz_assert( '' === tz_capture( 'teznevise_output_ga4_tag' ), 'GA4 snippet is skipped in admin' );

if ( $failures ) {
	fwrite( STDERR, $failures . " analytics-runtime smoke test(s) failed\n" );
	exit( 1 );
}
echo "analytics-runtime smoke tests passed\n";
