<?php
/**
 * P0 contract: inquiry/hero phone pattern stays put; server normalizer untouched.
 *
 * @package Teznevise
 */

$root     = dirname( __DIR__ );
$compat   = file_get_contents( $root . '/inc/frontend-compat.php' );
$helpers  = file_get_contents( $root . '/inc/helpers.php' );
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

tz_assert( is_string( $compat ) && '' !== $compat, 'frontend-compat.php is readable' );
tz_assert( 2 === substr_count( $compat, 'pattern="^(?:\\+98|0)?9\\d{9}$"' ), 'lead and hero phone inputs keep the HTML pattern' );
tz_assert( false !== strpos( $compat, 'function teznevise_handle_lead' ), 'teznevise_handle_lead remains in frontend-compat.php' );
tz_assert( false !== strpos( $compat, "teznevise_iran_mobile( wp_unslash( \$_POST['phone'] ) )" ), 'handle_lead still normalizes phone server-side' );
tz_assert( false !== strpos( $helpers, 'function teznevise_iran_mobile' ), 'teznevise_iran_mobile remains in helpers.php' );
tz_assert( false !== strpos( $compat, "addEventListener('input'" ), 'phone script listens for input' );
tz_assert( false !== strpos( $compat, "addEventListener('paste'" ), 'phone script listens for paste' );
tz_assert( false !== strpos( $compat, "addEventListener('blur'" ), 'phone script listens for blur' );
tz_assert( false !== strpos( $compat, "addEventListener('submit'" ), 'phone script listens for submit' );
tz_assert( false !== strpos( $compat, "addEventListener('pageshow'" ), 'phone script listens for pageshow' );
tz_assert( false !== strpos( $compat, "addEventListener('invalid'" ), 'phone script listens for invalid' );
tz_assert( false !== strpos( $compat, "addEventListener('pointerdown'" ), 'phone script listens for submit pointerdown' );
tz_assert( 2 === substr_count( $compat, 'tzNormalizeIranMobile' ) || substr_count( $compat, 'function tzNormalizeIranMobile' ) === 2, 'both forms include the normalize helper' );
tz_assert( false === strpos( $compat, "phone.value.replace(/[۰-۹٠-٩]/g" ), 'legacy digit-only input mapper is gone' );

if ( $failures ) {
	fwrite( STDERR, "{$failures} failure(s)\n" );
	exit( 1 );
}
echo "phone contract checks passed\n";
