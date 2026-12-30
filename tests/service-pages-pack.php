<?php
/**
 * CLI checks for the editing / formatting / translation service page pack.
 *
 * @package Teznevise
 */

$root = dirname( __DIR__ );

$touched = array(
	$root . '/functions.php',
	$root . '/inc/service-pages-pack.php',
	$root . '/tests/service-pages-pack.php',
);

$failures = 0;

/**
 * @param bool   $condition Condition.
 * @param string $message   Message.
 */
function tz_pack_assert( $condition, $message ) {
	global $failures;
	if ( $condition ) {
		echo "PASS  {$message}\n";
		return;
	}
	++$failures;
	echo "FAIL  {$message}\n";
}

foreach ( $touched as $file ) {
	$out  = array();
	$code = 0;
	exec( 'php -l ' . escapeshellarg( $file ) . ' 2>&1', $out, $code );
	tz_pack_assert( 0 === $code, 'php -l ' . basename( $file ) . ( $out ? ' :: ' . implode( ' ', $out ) : '' ) );
}

define( 'ABSPATH', $root . '/' );

function add_filter( $hook, $callback, $priority = 10, $accepted_args = 1 ) {}
function add_action( $hook, $callback, $priority = 10, $accepted_args = 1 ) {}
function home_url( $path = '' ) {
	return 'https://teznevise.ir' . $path;
}
function esc_html( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
}
function esc_attr( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
}
function esc_url( $url ) {
	return htmlspecialchars( (string) $url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
}
function wp_kses_post( $content ) {
	return (string) $content;
}
function wp_json_encode( $data, $options = 0, $depth = 512 ) {
	return json_encode( $data, $options, $depth );
}
function wp_strip_all_tags( $text ) {
	return trim( preg_replace( '/\s+/u', ' ', strip_tags( (string) $text ) ) );
}
function get_page_by_path( $slug ) {
	if ( ! empty( $GLOBALS['tz_pack_published'][ $slug ] ) ) {
		return (object) array(
			'post_status' => 'publish',
			'post_name'   => $slug,
		);
	}
	return null;
}

function current_filter() {
	return isset( $GLOBALS['tz_pack_current_filter'] ) ? (string) $GLOBALS['tz_pack_current_filter'] : '';
}

require $root . '/inc/service-pages-pack.php';

$expected = array(
	'service-editing'     => array(
		'title' => 'ویرایش علمی و نگارشی پایان نامه و مقاله | تزنویسه',
		'meta'  => 'ویرایش علمی و نگارشی پایان نامه و مقاله: انسجام فصل ها، منطق استدلال، ارجاع دهی و روان شدن متن، با حفظ سبک نویسنده و بازخورد روشن برای هر اصلاح.',
		'h1'    => 'ویرایش علمی و نگارشی پایان نامه و مقاله',
		'faqs'  => array(
			'ویرایش پایان نامه باعث تغییر معنای متن من می شود؟',
			'استاد راهنما اصلاحات زیادی داده است؛ ویرایش کمک می کند؟',
			'می توانم فقط چکیده یا یک فصل را برای ویرایش بفرستم؟',
			'فایل من محرمانه می ماند؟',
		),
		'links' => array( '/thesis/', '/thesis/phd/', '/proposal/', '/proposal/phd/', '/service-translation/', '/thesis/chapter-one/', '/price-calculator/' ),
	),
	'service-formatting'  => array(
		'title' => 'صفحه آرایی و فرمت بندی پایان نامه طبق آیین نامه | تزنویسه',
		'meta'  => 'صفحه آرایی و فرمت بندی پایان نامه مطابق آیین نامه دانشگاه: فونت، حاشیه، فهرست ها، شماره گذاری، جدول ها و منابع، برای تحویل نسخه نهایی بدون برگشت.',
		'h1'    => 'صفحه آرایی و فرمت بندی پایان نامه مطابق آیین نامه دانشگاه',
		'faqs'  => array(
			'اگر شیوه نامه دانشگاه من با قواعد رایج فرق داشته باشد چه؟',
			'بعد از فرمت بندی می توانم خودم فایل را ویرایش کنم؟',
			'منابع من با چند سبک نوشته شده اند؛ درست می شود؟',
			'فایل PDF هم تحویل داده می شود؟',
		),
		'links' => array(
			'/thesis/',
			'/thesis/phd/',
			'/proposal/',
			'/proposal/phd/',
			'/service-editing/',
			'/download/payame-noor-mashhad-graduate-forms/',
			'/download/ferdowsi-engineering-graduate-forms/',
		),
	),
	'service-translation' => array(
		'title' => 'ترجمه تخصصی پایان نامه، چکیده و مقاله دانشگاهی | تزنویسه',
		'meta'  => 'ترجمه تخصصی پایان نامه، چکیده و مقاله از فارسی به انگلیسی و برعکس: حفظ اصطلاحات رشته، ساختار علمی و لحن دانشگاهی، با بازبینی یکدستی اصطلاح ها.',
		'h1'    => 'ترجمه تخصصی پایان نامه، چکیده و مقاله دانشگاهی',
		'faqs'  => array(
			'اصطلاح های تخصصی چطور معادل یابی می شوند؟',
			'ترجمه چکیده باید دقیقاً برابر چکیده فارسی باشد؟',
			'می توانم فقط بخشی از پایان نامه را برای ترجمه بفرستم؟',
			'ترجمه منابع انگلیسی بدون ارجاع مشکل ساز است؟',
		),
		'links' => array( '/thesis/', '/thesis/phd/', '/proposal/', '/proposal/phd/', '/service-article/', '/thesis/international/', '/service-editing/' ),
	),
);

$restricted = array( 'تضمینی', 'قیمت مناسب', 'موسسه', '98%', '96%', 'guarantee', 'refund' );

foreach ( $expected as $slug => $want ) {
	$path = '/' . $slug . '/';
	$_SERVER['REQUEST_URI'] = $path;

	$page = teznevise_service_pages_pack_resolve( $path );
	tz_pack_assert( is_array( $page ), "{$path} resolves" );
	tz_pack_assert( teznevise_service_pages_pack_resolve( '/' . $slug )['slug'] === $slug, "{$path} resolves without trailing slash" );
	tz_pack_assert( null === teznevise_service_pages_pack_resolve( '/service-statistics/' ), 'unrelated service path is ignored' );

	$html = teznevise_service_pages_pack_render_document( $path );
	tz_pack_assert( '' !== $html, "{$path} renders a document" );
	tz_pack_assert( false !== strpos( $html, '<title>' . esc_html( $want['title'] ) . '</title>' ), "{$path} title" );
	tz_pack_assert( false !== strpos( $html, 'content="' . esc_attr( $want['meta'] ) . '"' ), "{$path} meta description" );
	tz_pack_assert( false !== strpos( $html, '<h1>' . esc_html( $want['h1'] ) . '</h1>' ), "{$path} H1" );

	foreach ( $want['faqs'] as $faq ) {
		tz_pack_assert( false !== strpos( $html, esc_html( $faq ) ), "{$path} FAQ: {$faq}" );
	}
	foreach ( $want['links'] as $link ) {
		$href = 'href="' . esc_url( home_url( $link ) ) . '"';
		tz_pack_assert( false !== strpos( $html, $href ), "{$path} links to {$link}" );
	}

	preg_match( '#<script type="application/ld\+json">(.*?)</script>#s', $html, $m );
	tz_pack_assert( ! empty( $m[1] ), "{$path} has JSON-LD" );
	$schema = json_decode( isset( $m[1] ) ? $m[1] : '', true );
	tz_pack_assert( is_array( $schema ), "{$path} JSON-LD parses" );
	$types = array();
	$faq_n = 0;
	if ( isset( $schema['@graph'] ) && is_array( $schema['@graph'] ) ) {
		foreach ( $schema['@graph'] as $node ) {
			if ( isset( $node['@type'] ) ) {
				$types[] = $node['@type'];
			}
			if ( isset( $node['@type'] ) && 'FAQPage' === $node['@type'] && isset( $node['mainEntity'] ) && is_array( $node['mainEntity'] ) ) {
				$faq_n = count( $node['mainEntity'] );
			}
		}
	}
	tz_pack_assert( in_array( 'Service', $types, true ), "{$path} JSON-LD has Service" );
	tz_pack_assert( in_array( 'FAQPage', $types, true ), "{$path} JSON-LD has FAQPage" );
	tz_pack_assert( 4 === $faq_n, "{$path} FAQPage count is 4" );

	tz_pack_assert( false === strpos( $html, "\u{200C}" ), "{$path} has zero U+200C" );
	tz_pack_assert( false === strpos( $html, 'ي' ) && false === strpos( $html, 'ك' ), "{$path} has zero Arabic yeh/kaf" );
	foreach ( $restricted as $term ) {
		tz_pack_assert( false === stripos( $html, $term ), "{$path} omits restricted term {$term}" );
	}
	tz_pack_assert( false === strpos( $html, 'teznevisan.ir' ), "{$path} has zero teznevisan.ir references" );

	tz_pack_assert( $want['title'] === teznevise_service_pages_pack_filter_title( 'Page not found' ), "{$path} title filter replaces 404 placeholder" );
	tz_pack_assert( $want['meta'] === teznevise_service_pages_pack_filter_metadesc( '' ), "{$path} meta filter fills empty description" );

	$_SERVER['REQUEST_URI'] = '/' . $slug . '?utm_source=x&gclid=y';
	$_SERVER['QUERY_STRING'] = 'utm_source=x&gclid=y';
	tz_pack_assert( '/' . $slug . '/' === teznevise_service_pages_pack_slash_redirect_target(), "{$path} slashless request 301s to the slashed URL" );
	tz_pack_assert( 'https://teznevise.ir/' . $slug . '/?utm_source=x&gclid=y' === teznevise_service_pages_pack_slash_redirect_location(), "{$path} slashless redirect keeps the query string" );
	$_SERVER['REQUEST_URI'] = $path;
	$_SERVER['QUERY_STRING'] = '';
	tz_pack_assert( '' === teznevise_service_pages_pack_slash_redirect_target(), "{$path} slashed request does not redirect" );
	tz_pack_assert( '' === teznevise_service_pages_pack_slash_redirect_location(), "{$path} slashed request has no redirect location" );

	$robots = teznevise_service_pages_pack_filter_robots(
		array(
			'noindex'  => true,
			'nofollow' => true,
		)
	);
	tz_pack_assert( true === $robots['index'] && true === $robots['follow'] && empty( $robots['noindex'] ), "{$path} core robots stay boolean index and follow" );

	$GLOBALS['tz_pack_current_filter'] = 'rank_math/frontend/robots';
	$rank_robots                       = teznevise_service_pages_pack_filter_robots(
		array(
			'index'  => true,
			'follow' => true,
		)
	);
	$rank_joined = implode( ', ', array_map( 'strval', array_values( $rank_robots ) ) );
	tz_pack_assert( 'index, follow' === $rank_joined, "{$path} Rank Math robots are index, follow not 1, 1 ({$rank_joined})" );
	unset( $GLOBALS['tz_pack_current_filter'] );

	$query = (object) array(
		'is_404'      => true,
		'is_page'     => false,
		'is_singular' => false,
		'is_home'     => false,
	);
	tz_pack_assert( true === teznevise_service_pages_pack_pre_handle_404( false, $query ), "{$path} pre_handle_404 clears the 404" );
	tz_pack_assert( false === $query->is_404, "{$path} query is no longer a 404" );

	ob_start();
	teznevise_service_pages_pack_wp_head();
	$head = (string) ob_get_clean();
	tz_pack_assert( 1 === substr_count( $head, 'rel="canonical"' ), "{$path} prints one canonical" );
	tz_pack_assert( false !== strpos( $head, 'https://teznevise.ir' . $path ), "{$path} canonical is self-referencing" );

	$GLOBALS['tz_pack_published'][ $slug ] = true;
	tz_pack_assert( null === teznevise_service_pages_pack_active(), "{$path} yields to a published WordPress page" );
	tz_pack_assert( 'Keep this title' === teznevise_service_pages_pack_filter_title( 'Keep this title' ), "{$path} leaves a published page title unchanged" );
	$_SERVER['REQUEST_URI'] = '/' . $slug;
	tz_pack_assert( '' === teznevise_service_pages_pack_slash_redirect_location(), "{$path} does not 301 when a published page owns the slug" );
	$_SERVER['REQUEST_URI'] = $path;
	unset( $GLOBALS['tz_pack_published'][ $slug ] );
}

$source = file_get_contents( $root . '/inc/service-pages-pack.php' );
tz_pack_assert( false === strpos( $source, "\u{200C}" ), 'pack source has zero U+200C' );
tz_pack_assert( false === strpos( $source, 'ي' ) && false === strpos( $source, 'ك' ), 'pack source has zero Arabic yeh/kaf' );
foreach ( $restricted as $term ) {
	tz_pack_assert( false === stripos( $source, $term ), "pack source omits restricted term {$term}" );
}
tz_pack_assert( false === strpos( $source, 'teznevisan.ir' ), 'pack source has zero teznevisan.ir references' );

$functions = file_get_contents( $root . '/functions.php' );
tz_pack_assert( false !== strpos( $functions, "require_once TEZNEVISE_DIR . '/inc/service-pages-pack.php';" ), 'functions.php loads the pack once' );

if ( $failures ) {
	fwrite( STDERR, "service-pages-pack checks failed: {$failures}\n" );
	exit( 1 );
}

echo "service-pages-pack checks passed\n";
exit( 0 );
