<?php
/**
 * Project: Teznevise WordPress Theme
 * Author: MAZ//ID (Maziyar)
 * Brand: MΛZ — https://github.com/maziyarid/M-Z
 *
 * TNS-105: theme fallback for the retired /sabt-sefaresh/ order URL.
 * Live Rank Math may already 301 this path; the theme still owns a
 * deterministic fallback and rewrites leftover content hrefs.
 *
 * @package Teznevise
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether a request path is the retired order URL.
 *
 * @param string $path Request path.
 * @return bool
 */
function teznevise_is_sabt_sefaresh_path( $path ) {
	$path = (string) $path;
	return '/sabt-sefaresh' === $path || '/sabt-sefaresh/' === $path;
}

/**
 * 301 /sabt-sefaresh and /sabt-sefaresh/ to /inquiry/.
 */
function teznevise_redirect_sabt_sefaresh() {
	if ( function_exists( 'is_admin' ) && is_admin() ) {
		return;
	}
	if ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) {
		return;
	}
	if ( empty( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}
	$request_uri = wp_unslash( $_SERVER['REQUEST_URI'] );
	$path        = (string) wp_parse_url( $request_uri, PHP_URL_PATH );
	if ( ! teznevise_is_sabt_sefaresh_path( $path ) ) {
		return;
	}
	$target = home_url( '/inquiry/' );
	$query  = wp_parse_url( $request_uri, PHP_URL_QUERY );
	if ( is_string( $query ) && '' !== $query ) {
		$target .= ( false === strpos( $target, '?' ) ? '?' : '&' ) . $query;
	}
	wp_safe_redirect( $target, 301 );
	if ( ! defined( 'TEZNEVISE_TESTING' ) ) {
		exit;
	}
}
add_action( 'template_redirect', 'teznevise_redirect_sabt_sefaresh', 0 );

/**
 * Rewrite leftover internal /sabt-sefaresh hrefs in rendered content.
 *
 * @param string $content Post content HTML.
 * @return string
 */
function teznevise_rewrite_sabt_sefaresh_hrefs( $content ) {
	if ( ! is_string( $content ) || '' === $content ) {
		return $content;
	}
	$target    = home_url( '/inquiry/' );
	$rewritten = preg_replace_callback(
		'~href=(["\'])(?:(?:https?:)?//(?:www\.)?teznevise\.ir)?/sabt-sefaresh/?(?:([?#])([^"\']*))?\1~i',
		static function ( $matches ) use ( $target ) {
			$suffix = '';
			if ( ! empty( $matches[2] ) ) {
				$suffix = $matches[2] . ( isset( $matches[3] ) ? $matches[3] : '' );
			}
			return 'href=' . $matches[1] . $target . $suffix . $matches[1];
		},
		$content
	);
	return is_string( $rewritten ) ? $rewritten : $content;
}
add_filter( 'the_content', 'teznevise_rewrite_sabt_sefaresh_hrefs', 12 );
