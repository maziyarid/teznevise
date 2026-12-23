<?php
/**
 * Suppress Rank Math Twitter Card author leaks.
 *
 * Rank Math Slack enhanced sharing prints twitter:labelN / twitter:dataN.
 * On posts and the front page, slot 1 is the author ("Written by" / "نویسنده")
 * and slot 2 is reading time. Pages put reading time in slot 1. This module
 * drops only the author pair and leaves reading-time (and other non-author)
 * cards intact.
 *
 * Safe when Rank Math is not installed: filters are registered only if
 * WordPress hook APIs exist, and Rank Math symbols are never required.
 *
 * @package Teznevise
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether a Twitter/Slack label is an author credit rather than reading time.
 *
 * @param mixed $label Label text from Rank Math.
 * @return bool
 */
function teznevise_twitter_card_label_is_author( $label ) {
	if ( ! is_scalar( $label ) ) {
		return false;
	}

	$text = trim( preg_replace( '/\s+/u', ' ', strip_tags( (string) $label ) ) );
	if ( '' === $text ) {
		return false;
	}

	$normalized = function_exists( 'mb_strtolower' ) ? mb_strtolower( $text, 'UTF-8' ) : strtolower( $text );

	$needles = array(
		'written by',
		'author',
		'نویسنده',
		'نويسنده',
	);

	if ( function_exists( '__' ) ) {
		$translated = __( 'Written by', 'seo-by-rank-math' );
		if ( is_string( $translated ) && '' !== trim( $translated ) ) {
			$translated_norm = function_exists( 'mb_strtolower' ) ? mb_strtolower( trim( $translated ), 'UTF-8' ) : strtolower( trim( $translated ) );
			$needles[]       = $translated_norm;
		}
	}

	return in_array( $normalized, array_unique( $needles ), true );
}

/**
 * Request-local flag: slot 1 was an author label and its data must also drop.
 *
 * Rank Math prints label then data, so the data1 filter can read this flag.
 *
 * @param bool|null $set Optional setter. Null reads the current value.
 * @return bool
 */
function teznevise_twitter_author_slot_flag( $set = null ) {
	static $flag = false;
	if ( null !== $set ) {
		$flag = (bool) $set;
	}
	return $flag;
}

/**
 * Drop twitter:label1 when Rank Math used it for the author.
 *
 * Returning false makes Rank Math skip the tag (`empty()` / non-scalar check).
 * Reading-time labels pass through unchanged.
 *
 * @param mixed $content Label content.
 * @return mixed False to suppress, otherwise the original content.
 */
function teznevise_filter_twitter_label1( $content ) {
	if ( teznevise_twitter_card_label_is_author( $content ) ) {
		teznevise_twitter_author_slot_flag( true );
		return false;
	}

	teznevise_twitter_author_slot_flag( false );
	return $content;
}

/**
 * Drop twitter:data1 when it belongs to a suppressed author label.
 *
 * @param mixed $content Data content (author name or reading time).
 * @return mixed False to suppress, otherwise the original content.
 */
function teznevise_filter_twitter_data1( $content ) {
	if ( teznevise_twitter_author_slot_flag() ) {
		teznevise_twitter_author_slot_flag( false );
		return false;
	}

	return $content;
}

/**
 * Remove author keys from Rank Math Slack enhanced data before tags are numbered.
 *
 * After this, reading time becomes slot 1 on posts instead of leaving a hole
 * at label1/data1. The label1/data1 filters remain as a second line of defense
 * if a Rank Math version skips this hook.
 *
 * @param mixed $data Associative label => value map.
 * @return mixed
 */
function teznevise_filter_slack_enhanced_data( $data ) {
	if ( ! is_array( $data ) ) {
		return $data;
	}

	foreach ( array_keys( $data ) as $key ) {
		if ( teznevise_twitter_card_label_is_author( $key ) ) {
			unset( $data[ $key ] );
		}
	}

	return $data;
}

/**
 * Register Rank Math filters. No-ops when hook APIs are unavailable.
 *
 * Current Rank Math (Slack class, network "slack") emits:
 * - rank_math/opengraph/slack/twitter_label1
 * - rank_math/opengraph/slack/twitter_data1
 * - rank_math/opengraph/slack_enhanced_data
 *
 * Spec / older aliases kept so a Rank Math rename cannot re-open the leak:
 * - rank_math/opengraph/twitter_twitter:label1
 * - rank_math/opengraph/twitter_twitter:data1
 * - rank_math/opengraph/twitter/twitter_label1
 * - rank_math/opengraph/twitter/twitter_data1
 * - rank_math/opengraph/twitter/slack_enhanced_data
 */
function teznevise_register_social_meta_cleanup() {
	if ( ! function_exists( 'add_filter' ) ) {
		return;
	}

	$label_hooks = array(
		'rank_math/opengraph/twitter_twitter:label1',
		'rank_math/opengraph/slack/twitter_label1',
		'rank_math/opengraph/twitter/twitter_label1',
		'rank_math/opengraph/twitter/twitter:label1',
	);
	$data_hooks  = array(
		'rank_math/opengraph/twitter_twitter:data1',
		'rank_math/opengraph/slack/twitter_data1',
		'rank_math/opengraph/twitter/twitter_data1',
		'rank_math/opengraph/twitter/twitter:data1',
	);
	$slack_hooks = array(
		'rank_math/opengraph/slack_enhanced_data',
		'rank_math/opengraph/twitter/slack_enhanced_data',
	);

	foreach ( $label_hooks as $hook ) {
		add_filter( $hook, 'teznevise_filter_twitter_label1', 20 );
	}
	foreach ( $data_hooks as $hook ) {
		add_filter( $hook, 'teznevise_filter_twitter_data1', 20 );
	}
	foreach ( $slack_hooks as $hook ) {
		add_filter( $hook, 'teznevise_filter_slack_enhanced_data', 20 );
	}
}
teznevise_register_social_meta_cleanup();
