<?php
/**
 * Behavioural checks for lead intake: email, Reply-To, and expired nonce recovery.
 *
 * @package Teznevise
 */

define( 'ABSPATH', __DIR__ . '/' );
define( 'TEZNEVISE_DIR', dirname( __DIR__ ) );
define( 'MINUTE_IN_SECONDS', 60 );
define( 'DAY_IN_SECONDS', 86400 );

$fail = 0;
function tns103_lead_ok( $cond, $label ) {
	global $fail;
	echo ( $cond ? 'PASS  ' : 'FAIL  ' ) . $label . "\n";
	if ( ! $cond ) {
		$fail++;
	}
}

class Tns103LeadStop extends Exception {}

$GLOBALS['tns103_die']      = null;
$GLOBALS['tns103_redirect'] = null;
$GLOBALS['tns103_mail']     = null;
$GLOBALS['tns103_options']  = array();
$GLOBALS['tns103_nonce_ok'] = true;

function add_action() {}
function add_filter() {}
function add_theme_support() {}
function add_shortcode() {}
function is_admin() { return false; }
function is_front_page() { return false; }
function is_home() { return false; }
function is_singular() { return false; }
function is_page() { return false; }
function is_page_template() { return false; }
function shortcode_exists() { return true; }
function home_url( $path = '' ) { return 'https://teznevise.ir' . $path; }
function admin_url( $path = '' ) { return 'https://teznevise.ir/wp-admin/' . ltrim( (string) $path, '/' ); }
function get_option( $key, $default = false ) {
	return array_key_exists( $key, $GLOBALS['tns103_options'] ) ? $GLOBALS['tns103_options'][ $key ] : $default;
}
function update_option( $key, $value ) {
	$GLOBALS['tns103_options'][ $key ] = $value;
	return true;
}
function delete_option( $key ) {
	unset( $GLOBALS['tns103_options'][ $key ] );
	return true;
}
function get_transient() { return 0; }
function set_transient() { return true; }
function wp_salt() { return 'test-salt'; }
function wp_unslash( $value ) { return $value; }
function sanitize_text_field( $value ) { return trim( (string) $value ); }
function sanitize_textarea_field( $value ) { return trim( (string) $value ); }
function sanitize_email( $value ) { return trim( (string) $value ); }
function sanitize_key( $value ) { return strtolower( preg_replace( '/[^a-z0-9_\-]/', '', (string) $value ) ); }
function esc_url_raw( $url ) { return (string) $url; }
function esc_url( $url ) { return (string) $url; }
function esc_html( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
function esc_html__( $text ) { return $text; }
function esc_attr( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
function esc_attr__( $text ) { return $text; }
function __( $text ) { return $text; }
function wp_parse_url( $url, $component = -1 ) { return parse_url( $url, $component ); }
function add_query_arg( $key, $value, $url ) {
	$sep = false === strpos( $url, '?' ) ? '?' : '&';
	return $url . $sep . rawurlencode( (string) $key ) . '=' . rawurlencode( (string) $value );
}
function is_email( $email ) {
	return (bool) filter_var( $email, FILTER_VALIDATE_EMAIL );
}
function wp_verify_nonce() {
	return ! empty( $GLOBALS['tns103_nonce_ok'] );
}
function wp_die( $message = '', $title = '', $args = array() ) {
	$GLOBALS['tns103_die'] = array(
		'message' => $message,
		'args'    => $args,
	);
	throw new Tns103LeadStop( 'die' );
}
function wp_safe_redirect( $url ) {
	$GLOBALS['tns103_redirect'] = $url;
	throw new Tns103LeadStop( 'redirect' );
}
function wp_mail( $to, $subject, $body, $headers = array() ) {
	$GLOBALS['tns103_mail'] = array(
		'to'      => $to,
		'subject' => $subject,
		'body'    => $body,
		'headers' => $headers,
	);
	return true;
}
function teznevise_get_contact( $type = 'phone' ) {
	return 'email' === $type ? 'info@teznevise.ir' : '';
}
function teznevise_iran_mobile( $raw ) {
	$digits = preg_replace( '/\D+/', '', (string) $raw );
	if ( 0 === strpos( $digits, '0' ) ) {
		$digits = substr( $digits, 1 );
	}
	return preg_match( '/^9\d{9}$/', $digits ) ? '+98' . $digits : '';
}

$source = file_get_contents( dirname( __DIR__ ) . '/inc/frontend-compat.php' );
if ( ! preg_match( '/function teznevise_handle_lead\(\) \{[\s\S]*?\n\}\nadd_action\( \'admin_post_teznevise_lead\'/', $source, $match ) ) {
	fwrite( STDERR, "could not extract teznevise_handle_lead()\n" );
	exit( 1 );
}
$fn = preg_replace( '/\nadd_action\( \'admin_post_teznevise_lead\'$/', '', $match[0] );
eval( $fn ); // phpcs:ignore Squiz.PHP.Eval.Discouraged

function tns103_run_lead( $post, $nonce_ok ) {
	$GLOBALS['tns103_die']      = null;
	$GLOBALS['tns103_redirect'] = null;
	$GLOBALS['tns103_mail']     = null;
	$GLOBALS['tns103_nonce_ok'] = $nonce_ok;
	$_POST                      = $post;
	$_SERVER['REMOTE_ADDR']     = '203.0.113.10';
	try {
		teznevise_handle_lead();
	} catch ( Tns103LeadStop $e ) {
		return $e->getMessage();
	}
	return 'returned';
}

$expired = tns103_run_lead(
	array(
		'teznevise_lead_nonce' => 'stale',
		'name'                 => 'آزمایش',
		'phone'                => '09121234567',
		'email'                => 'visitor@example.com',
		'service'              => 'پایان‌نامه',
		'message'              => 'موضوع',
		'_tz_redirect'         => 'https://teznevise.ir/inquiry/',
	),
	false
);
tns103_lead_ok( 'redirect' === $expired, 'expired nonce redirects instead of dying' );
tns103_lead_ok( null === $GLOBALS['tns103_die'], 'expired nonce does not call wp_die' );
tns103_lead_ok( is_string( $GLOBALS['tns103_redirect'] ) && false !== strpos( $GLOBALS['tns103_redirect'], 'lead=expired' ), 'expired nonce returns lead=expired' );
tns103_lead_ok( is_string( $GLOBALS['tns103_redirect'] ) && false !== strpos( $GLOBALS['tns103_redirect'], 'https://teznevise.ir/inquiry/' ), 'expired nonce returns to the form URL' );

$sent = tns103_run_lead(
	array(
		'teznevise_lead_nonce' => 'fresh',
		'name'                 => 'آزمایش',
		'phone'                => '09121234567',
		'email'                => 'visitor@example.com',
		'service'              => 'پایان‌نامه',
		'message'              => 'موضوع پروژه',
		'_tz_redirect'         => 'https://teznevise.ir/inquiry/',
	),
	true
);
tns103_lead_ok( 'redirect' === $sent, 'valid lead redirects after mail' );
tns103_lead_ok( is_array( $GLOBALS['tns103_mail'] ) && false !== strpos( $GLOBALS['tns103_mail']['body'], 'visitor@example.com' ), 'mail body includes the submitted email' );
$headers = is_array( $GLOBALS['tns103_mail'] ) ? $GLOBALS['tns103_mail']['headers'] : array();
$header_text = is_array( $headers ) ? implode( "\n", $headers ) : (string) $headers;
tns103_lead_ok( false !== strpos( $header_text, 'Reply-To: visitor@example.com' ), 'valid email becomes Reply-To' );

$bad = tns103_run_lead(
	array(
		'teznevise_lead_nonce' => 'fresh',
		'name'                 => 'آزمایش',
		'phone'                => '09121234567',
		'email'                => 'not-an-email',
		'service'              => 'پایان‌نامه',
		'message'              => 'موضوع پروژه',
		'_tz_redirect'         => 'https://teznevise.ir/inquiry/',
	),
	true
);
tns103_lead_ok( 'redirect' === $bad, 'invalid email still accepts the lead' );
$bad_headers = is_array( $GLOBALS['tns103_mail'] ) ? $GLOBALS['tns103_mail']['headers'] : array();
$bad_header_text = is_array( $bad_headers ) ? implode( "\n", $bad_headers ) : (string) $bad_headers;
tns103_lead_ok( false === strpos( $bad_header_text, 'Reply-To:' ), 'invalid email is not used as Reply-To' );

if ( $fail ) {
	fwrite( STDERR, $fail . " lead-form checks failed\n" );
	exit( 1 );
}
echo "lead-form checks passed\n";
