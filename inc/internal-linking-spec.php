<?php
/**
 * GREEN §3.1 internal-link spec for teznevise.ir money keywords.
 *
 * Injects visible contextual links for the 21 source→target rows in
 * thesis-6sites-seo-spec.md Section 3.1. Does not touch robots.txt,
 * sitemaps, redirects, or sister-site URLs.
 *
 * @package Teznevise
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Restricted public-copy terms that must never appear in injected markup.
 *
 * @return string[]
 */
function teznevise_ils_restricted_terms() {
	return array( 'تضمینی', 'قیمت مناسب', 'موسسه', '98%', 'guarantee', 'refund' );
}

/**
 * Hosts that must never be linked from this module.
 *
 * @return string[]
 */
function teznevise_ils_blocked_hosts() {
	return array(
		'teznevisan.ir',
		'bluethesis.ir',
		'kanoon-research.ir',
		'fasthesis.ir',
		'tezagah.ir',
		'teznevisan-official.ir',
	);
}

/**
 * The 21 §3.1 source→target rows. Multi-source rows stay one spec row
 * and expand to one mapping per listed path.
 *
 * @return array<int,array<string,mixed>>
 */
function teznevise_ils_spec_rows() {
	return array(
		array(
			'id'      => 1,
			'sources' => array( '/' ),
			'target'  => '/thesis/',
			'anchor'  => 'مشاوره و راهنمای پایان‌نامه ارشد و دکتری',
			'kind'    => 'link',
		),
		array(
			'id'      => 2,
			'sources' => array( '/' ),
			'target'  => '/proposal/',
			'anchor'  => 'مشاوره پروپوزال',
			'kind'    => 'link',
		),
		array(
			'id'      => 3,
			'sources' => array( '/masters-thesis-process/' ),
			'target'  => '/thesis/',
			'anchor'  => 'راهنمایی پایان‌نامه کارشناسی ارشد',
			'kind'    => 'link',
		),
		array(
			'id'      => 4,
			'sources' => array( '/how-to-write-thesis-full-roadmap/' ),
			'target'  => '/thesis/',
			'anchor'  => 'مشاوره پژوهشی پایان‌نامه',
			'kind'    => 'link',
		),
		array(
			'id'      => 5,
			'sources' => array( '/thesis-order-preparation-checklist/' ),
			'target'  => '/thesis/',
			'anchor'  => 'مشاوره پایان‌نامه پیش از شروع',
			'kind'    => 'link',
		),
		array(
			'id'      => 6,
			'sources' => array( '/online-calculation-tools/chi-square-calculator/' ),
			'target'  => '/thesis/',
			'anchor'  => 'راهنمای مسیر پژوهش کارشناسی ارشد',
			'kind'    => 'link',
		),
		array(
			'id'      => 7,
			'sources' => array( '/online-calculation-tools/regression-calculator/' ),
			'target'  => '/thesis/',
			'anchor'  => 'راهنمایی تحلیل داده‌های پایان‌نامه',
			'kind'    => 'link',
		),
		array(
			'id'      => 8,
			'sources' => array(
				'/thesis/humanities/management/',
				'/thesis/engineering/',
				'/thesis/art-architecture-media/',
			),
			'target'  => '/thesis/',
			'anchor'  => 'مشاوره پایان‌نامه ارشد و دکتری',
			'kind'    => 'link',
		),
		array(
			'id'      => 9,
			'sources' => array( '/thesis/' ),
			'target'  => '/thesis/',
			'anchor'  => '',
			'kind'    => 'masters_h2',
		),
		array(
			'id'      => 10,
			'sources' => array( '/thesis/' ),
			'target'  => '/thesis/phd/',
			'anchor'  => 'مشاوره رساله دکتری',
			'kind'    => 'link',
		),
		array(
			'id'      => 11,
			'sources' => array( '/proposal/phd/' ),
			'target'  => '/thesis/phd/',
			'anchor'  => 'از پروپوزال دکتری تا رساله',
			'kind'    => 'link',
		),
		array(
			'id'      => 12,
			'sources' => array( '/tavavot-proposol-arshad-va-doctori/' ),
			'target'  => '/thesis/phd/',
			'anchor'  => 'برنامه‌ریزی رساله دکتری',
			'kind'    => 'link',
		),
		array(
			'id'      => 13,
			'sources' => array( '/download/ferdowsi-engineering-graduate-forms/' ),
			'target'  => '/thesis/',
			'anchor'  => 'راهنمایی پایان‌نامه کارشناسی ارشد',
			'kind'    => 'link',
		),
		array(
			'id'      => 14,
			'sources' => array( '/online-calculation-tools/sample-size-calculator/' ),
			'target'  => '/proposal/',
			'anchor'  => 'طراحی روش نمونه‌گیری در پروپوزال',
			'kind'    => 'link',
		),
		array(
			'id'      => 15,
			'sources' => array( '/research-abc/' ),
			'target'  => '/proposal/',
			'anchor'  => 'مشاوره نگارش پروپوزال',
			'kind'    => 'link',
		),
		array(
			'id'      => 16,
			'sources' => array( '/how-to-write-first-chapter-thesis/' ),
			'target'  => '/proposal/',
			'anchor'  => 'تبدیل پروپوزال مصوب به فصل اول',
			'kind'    => 'link',
		),
		array(
			'id'      => 17,
			'sources' => array( '/prove-thesis-innovation/' ),
			'target'  => '/proposal/',
			'anchor'  => 'نوشتن بخش نوآوری در پروپوزال',
			'kind'    => 'link',
		),
		array(
			'id'           => 18,
			'sources'      => array(
				'/download/shahid-beheshti-abbaspour-forms/',
				'/download/university-proposal-forms-iran/',
				'/download/proposal-arshad-azad-olum-tahghighat/',
			),
			'target'       => '/proposal/',
			'anchor'       => 'نکات نگارش پروپوزال',
			'anchor_by_source' => array(
				'/download/shahid-beheshti-abbaspour-forms/'     => 'نکات نگارش پروپوزال',
				'/download/university-proposal-forms-iran/'      => 'ساختار پروپوزال',
				'/download/proposal-arshad-azad-olum-tahghighat/' => 'مشاوره پروپوزال ارشد و دکتری',
			),
			'kind'         => 'link',
		),
		array(
			'id'      => 19,
			'sources' => array( '/proposal/' ),
			'target'  => '/proposal/phd/',
			'anchor'  => 'مشاوره پروپوزال دکتری',
			'kind'    => 'proposal_child',
		),
		array(
			'id'      => 20,
			'sources' => array( '/thesis/phd/' ),
			'target'  => '/proposal/phd/',
			'anchor'  => 'طراحی پروپوزال دکتری',
			'kind'    => 'link',
		),
		array(
			'id'      => 21,
			'sources' => array( '/rahnamay-tadvin-propozal-arshad-doktori/' ),
			'target'  => '/proposal/phd/',
			'anchor'  => 'تفاوت‌ها و الزامات پروپوزال دکتری',
			'kind'    => 'link',
		),
	);
}

/**
 * Flatten spec rows into source-path mappings.
 *
 * @return array<int,array<string,string>>
 */
function teznevise_ils_mappings() {
	$out = array();
	foreach ( teznevise_ils_spec_rows() as $row ) {
		foreach ( $row['sources'] as $source ) {
			$anchor = $row['anchor'];
			if ( ! empty( $row['anchor_by_source'][ $source ] ) ) {
				$anchor = $row['anchor_by_source'][ $source ];
			}
			$out[] = array(
				'id'     => (string) $row['id'],
				'source' => $source,
				'target' => $row['target'],
				'anchor' => $anchor,
				'kind'   => $row['kind'],
			);
		}
	}
	return $out;
}

/**
 * Normalize a path to a leading-slash, trailing-slash form. Homepage stays `/`.
 *
 * @param string $path Path or URL.
 * @return string
 */
function teznevise_ils_normalize_path( $path ) {
	$path = (string) $path;
	if ( function_exists( 'wp_parse_url' ) ) {
		$parsed = wp_parse_url( $path, PHP_URL_PATH );
		if ( is_string( $parsed ) && '' !== $parsed ) {
			$path = $parsed;
		}
	} else {
		$parsed = parse_url( $path, PHP_URL_PATH );
		if ( is_string( $parsed ) && '' !== $parsed ) {
			$path = $parsed;
		}
	}
	$path = '/' . trim( $path, '/' );
	if ( '/' === $path || '' === trim( $path, '/' ) ) {
		return '/';
	}
	return trailingslashit( $path );
}

/**
 * Current request path.
 *
 * @return string
 */
function teznevise_ils_current_path() {
	if ( isset( $GLOBALS['teznevise_ils_test_path'] ) ) {
		return teznevise_ils_normalize_path( (string) $GLOBALS['teznevise_ils_test_path'] );
	}
	if ( function_exists( 'is_front_page' ) && is_front_page() ) {
		return '/';
	}
	if ( empty( $_SERVER['REQUEST_URI'] ) ) {
		return '';
	}
	$raw  = function_exists( 'wp_unslash' ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : $_SERVER['REQUEST_URI'];
	$path = function_exists( 'wp_parse_url' ) ? wp_parse_url( (string) $raw, PHP_URL_PATH ) : parse_url( (string) $raw, PHP_URL_PATH );
	return teznevise_ils_normalize_path( is_string( $path ) ? $path : '' );
}

/**
 * Absolute URL for a site path.
 *
 * @param string $path Path.
 * @return string
 */
function teznevise_ils_url( $path ) {
	$path = teznevise_ils_normalize_path( $path );
	if ( function_exists( 'home_url' ) ) {
		return home_url( $path );
	}
	return 'https://teznevise.ir' . $path;
}

/**
 * Whether HTML already contains a link to the target path.
 *
 * @param string $html   HTML.
 * @param string $target Target path.
 * @return bool
 */
function teznevise_ils_html_has_target( $html, $target ) {
	$html   = (string) $html;
	$target = teznevise_ils_normalize_path( $target );
	if ( '' === $html ) {
		return false;
	}
	$needles = array(
		'href="' . $target . '"',
		"href='" . $target . "'",
		'href="' . untrailingslashit( $target ) . '"',
		"href='" . untrailingslashit( $target ) . "'",
		'href="' . teznevise_ils_url( $target ) . '"',
		"href='" . teznevise_ils_url( $target ) . "'",
		'href="https://teznevise.ir' . $target . '"',
		'href="https://teznevise.ir' . untrailingslashit( $target ) . '"',
		'href="https://www.teznevise.ir' . $target . '"',
	);
	foreach ( $needles as $needle ) {
		if ( false !== strpos( $html, $needle ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Escape helpers that work with or without WordPress.
 *
 * @param string $text Text.
 * @return string
 */
function teznevise_ils_esc_html( $text ) {
	return function_exists( 'esc_html' ) ? esc_html( $text ) : htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}

/**
 * @param string $text Text.
 * @return string
 */
function teznevise_ils_esc_attr( $text ) {
	return function_exists( 'esc_attr' ) ? esc_attr( $text ) : htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}

/**
 * @param string $url URL.
 * @return string
 */
function teznevise_ils_esc_url( $url ) {
	return function_exists( 'esc_url' ) ? esc_url( $url ) : htmlspecialchars( (string) $url, ENT_QUOTES, 'UTF-8' );
}

/**
 * Mappings that apply to a source path.
 *
 * @param string $path Source path.
 * @return array<int,array<string,string>>
 */
function teznevise_ils_mappings_for_path( $path ) {
	$path = teznevise_ils_normalize_path( $path );
	$out  = array();
	foreach ( teznevise_ils_mappings() as $mapping ) {
		if ( teznevise_ils_normalize_path( $mapping['source'] ) === $path ) {
			$out[] = $mapping;
		}
	}
	return $out;
}

/**
 * Build the visible contextual block for a source path.
 *
 * Links whose target is already present in $existing_html are omitted.
 *
 * @param string $path          Source path.
 * @param string $existing_html Already rendered content.
 * @return string
 */
function teznevise_ils_build_block( $path, $existing_html = '' ) {
	$path     = teznevise_ils_normalize_path( $path );
	$mappings = teznevise_ils_mappings_for_path( $path );
	if ( ! $mappings ) {
		return '';
	}
	if ( false !== strpos( (string) $existing_html, 'tz-ils-block' ) ) {
		return '';
	}

	$items      = array();
	$need_h2    = false;
	$need_child = false;
	foreach ( $mappings as $mapping ) {
		if ( 'masters_h2' === $mapping['kind'] ) {
			$need_h2 = true;
			continue;
		}
		if ( 'proposal_child' === $mapping['kind'] ) {
			$need_child = true;
		}
		$force_visible = ( '/thesis/' === $path && '/thesis/phd/' === teznevise_ils_normalize_path( $mapping['target'] ) );
		if ( ! $force_visible && teznevise_ils_html_has_target( $existing_html, $mapping['target'] ) ) {
			continue;
		}
		$items[] = $mapping;
	}

	if ( ! $need_h2 && ! $need_child && ! $items ) {
		return '';
	}

	$heading_id = $need_h2 ? 'payan-name-karshenasi-arshad' : 'tz-ils-heading';
	ob_start();
	echo '<section class="tz-ils-block" dir="rtl" aria-labelledby="' . teznevise_ils_esc_attr( $heading_id ) . '">';
	if ( $need_h2 ) {
		echo '<h2 id="payan-name-karshenasi-arshad">پایان‌نامه کارشناسی ارشد</h2>';
		echo '<p>مسیر <a href="' . teznevise_ils_esc_url( teznevise_ils_url( '/thesis/' ) ) . '">انجام پایان نامه کارشناسی ارشد</a>';
		echo ' و <a href="' . teznevise_ils_esc_url( teznevise_ils_url( '/thesis/' ) ) . '">انجام پایان نامه ارشد</a>';
		echo ' روی همین صفحه جمع شده است. برای شروع می‌توانید <a href="' . teznevise_ils_esc_url( teznevise_ils_url( '/inquiry/' ) ) . '">درخواست بررسی مسیر ارشد</a> ثبت کنید.</p>';
	} elseif ( $need_child ) {
		echo '<h2 id="' . teznevise_ils_esc_attr( $heading_id ) . '">بر اساس مقطع</h2>';
	} else {
		echo '<h2 id="' . teznevise_ils_esc_attr( $heading_id ) . '">ادامه مسیر</h2>';
	}

	if ( '/masters-thesis-process/' === $path ) {
		$h2_url = teznevise_ils_url( '/thesis/' ) . '#payan-name-karshenasi-arshad';
		echo '<p>پس از مرور مراحل، بخش <a href="' . teznevise_ils_esc_url( $h2_url ) . '">مراحل پایان‌نامه کارشناسی ارشد</a> را در صفحه راهنما ببینید.</p>';
	}

	if ( $items ) {
		echo '<ul class="tz-ils-list">';
		foreach ( $items as $mapping ) {
			$url    = teznevise_ils_url( $mapping['target'] );
			$anchor = $mapping['anchor'];
			if ( $need_child && '/proposal/phd/' === teznevise_ils_normalize_path( $mapping['target'] ) ) {
				echo '<li class="tz-ils-card"><a href="' . teznevise_ils_esc_url( $url ) . '">' . teznevise_ils_esc_html( $anchor ) . '</a></li>';
			} else {
				echo '<li><a href="' . teznevise_ils_esc_url( $url ) . '">' . teznevise_ils_esc_html( $anchor ) . '</a></li>';
			}
		}
		echo '</ul>';
	}
	echo '</section>';
	$html = (string) ob_get_clean();

	foreach ( teznevise_ils_restricted_terms() as $term ) {
		if ( false !== stripos( $html, $term ) ) {
			return '';
		}
	}
	foreach ( teznevise_ils_blocked_hosts() as $host ) {
		if ( false !== stripos( $html, $host ) ) {
			return '';
		}
	}
	return $html;
}

/**
 * Append the spec block to rendered content when the current view is a source.
 *
 * @param string $content Content HTML.
 * @return string
 */
function teznevise_ils_filter_content( $content ) {
	if ( function_exists( 'is_admin' ) && is_admin() ) {
		return $content;
	}
	if ( ! empty( $GLOBALS['teznevise_ils_skip_content_filter'] ) ) {
		return $content;
	}
	if ( teznevise_ils_is_tool_view() ) {
		return $content;
	}
	if ( function_exists( 'is_page' ) && is_page() ) {
		return $content;
	}
	$path  = teznevise_ils_current_path();
	$block = teznevise_ils_build_block( $path, (string) $content );
	if ( '' === $block ) {
		return $content;
	}
	$GLOBALS['teznevise_ils_printed'] = true;
	return (string) $content . $block;
}
add_filter( 'the_content', 'teznevise_ils_filter_content', 60 );

/**
 * Whether the current view is a calculator tool page.
 *
 * @return bool
 */
function teznevise_ils_is_tool_view() {
	if ( function_exists( 'is_page_template' ) && is_page_template( 'page-tool.php' ) ) {
		return true;
	}
	$path = teznevise_ils_current_path();
	return ( false !== strpos( $path, '/online-calculation-tools/' ) );
}

/**
 * Print a visible block on the homepage, builder pages, and calculator tools.
 *
 * Page leftover copy is collapsed, tool templates often skip the_content, and
 * the homepage never prints the_content, so these views use the footer hook.
 */
function teznevise_ils_print_visible() {
	if ( ! empty( $GLOBALS['teznevise_ils_printed'] ) ) {
		return;
	}
	if ( function_exists( 'is_admin' ) && is_admin() ) {
		return;
	}
	$is_front = function_exists( 'is_front_page' ) && is_front_page();
	$is_page  = function_exists( 'is_page' ) && is_page();
	$is_tool  = teznevise_ils_is_tool_view();
	if ( ! $is_front && ! $is_page && ! $is_tool ) {
		return;
	}
	$path     = teznevise_ils_current_path();
	$existing = '';
	if ( function_exists( 'get_the_ID' ) && function_exists( 'get_post_field' ) ) {
		$existing = (string) get_post_field( 'post_content', get_the_ID() );
	}
	$block = teznevise_ils_build_block( $path, $existing );
	if ( '' === $block ) {
		return;
	}
	$GLOBALS['teznevise_ils_printed'] = true;
	echo $block; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Minimal RTL styles for the injected block. Printed only on spec sources.
 */
function teznevise_ils_print_styles() {
	$path = teznevise_ils_current_path();
	if ( ! teznevise_ils_mappings_for_path( $path ) ) {
		return;
	}
	echo '<style id="tz-ils-css">
.tz-ils-block{margin:24px 0;padding:18px 20px;border:1px solid #d5e0db;border-radius:14px;background:#f7fbf9;color:#1f2d28;direction:rtl;text-align:right}
.tz-ils-block h2{margin:0 0 10px;font-size:1.25rem;line-height:1.5}
.tz-ils-block p{margin:0 0 12px;line-height:1.8}
.tz-ils-list{margin:0;padding:0;list-style:none;display:grid;gap:10px}
.tz-ils-list a,.tz-ils-card a{display:inline-flex;align-items:center;min-height:44px;color:#0f5c45;text-decoration:underline}
.tz-ils-card{padding:12px 14px;border:1px solid #d5e0db;border-radius:12px;background:#fff}
.tz-ils-kicker{font-size:.95rem;color:#3d4f48}
</style>';
}
add_action( 'wp_head', 'teznevise_ils_print_styles', 40 );
