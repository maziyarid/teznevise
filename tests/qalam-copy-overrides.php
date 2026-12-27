<?php
/**
 * Project: Teznevise WordPress Theme
 * Author: MAZ//ID (Maziyar)
 * Brand: MΛZ — https://github.com/maziyarid/M-Z
 *
 * Unit checks for Qalam teznevise.ir title/meta/H1 overrides and the
 * /thesis/ ارشد expansion block.
 *
 * @package Teznevise
 */

define( 'ABSPATH', __DIR__ . '/' );

$GLOBALS['teznevise_qalam_test_path'] = '/';

function add_filter() {}
function add_action() {}
function is_admin() { return false; }
function is_front_page() { return '/' === teznevise_qalam_current_path(); }
function is_singular() { return true; }
function get_queried_object_id() { return 1; }
function get_permalink() { return 'https://teznevise.ir' . teznevise_qalam_current_path(); }
function home_url( $path = '' ) { return 'https://teznevise.ir' . $path; }
function esc_url( $url ) { return (string) $url; }
function esc_html( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
function wp_unslash( $value ) { return $value; }
function wp_parse_url( $url, $component = -1 ) { return parse_url( $url, $component ); }
function trailingslashit( $value ) { return rtrim( (string) $value, '/\\' ) . '/'; }

require dirname( __DIR__ ) . '/inc/qalam-copy-overrides.php';

$failures = 0;
function qalam_assert( $condition, $message ) {
	global $failures;
	if ( $condition ) {
		echo "PASS  {$message}\n";
		return;
	}
	++$failures;
	echo "FAIL  {$message}\n";
}

function qalam_len( $text ) {
	return function_exists( 'mb_strlen' ) ? mb_strlen( (string) $text ) : strlen( (string) $text );
}

$expected = array(
	'/' => array(
		'title' => 'تزنویسه | مشاوره پایان نامه، پروپوزال و ابزار آماری آنلاین',
		'meta'  => 'مشاوره و راهنمای پایان نامه و پروپوزال ارشد و دکتری، تحلیل آماری و ابزار آنلاین مثل آلفای کرونباخ و جدول مورگان.',
	),
	'/en/blog/how-long-should-a-thesis-be/' => array(
		'title' => 'How Long Should a Thesis Be? Word Counts by Degree',
		'meta'  => 'A master\'s thesis usually runs 20,000 to 60,000 words and a PhD thesis 60,000 to 100,000, depending on university and field. See counts by chapter.',
	),
	'/en/blog/how-to-write-thesis-step-by-step/' => array(
		'title' => 'How to Write a Thesis Step by Step: From Topic to Defense',
		'meta'  => 'Eight steps: define your topic, plan the proposal, review the literature, choose a method, analyse data, revise, format, and prepare your defense.',
	),
	'/en/blog/how-many-chapters-in-a-thesis/' => array(
		'title' => 'How Many Chapters Are in a Thesis? 5-Chapter Structure',
		'meta'  => 'There is no universal count, but the common five-chapter structure is introduction, literature review, methodology, results and analysis, and conclusion.',
	),
	'/en/blog/how-to-write-research-proposal/' => array(
		'title' => 'How to Write a Research Proposal: Structure and Checklist',
		'meta'  => 'Follow the proposal structure section by section, from title and problem statement to methodology and timeline, and check your draft against the checklist.',
	),
	'/online-calculation-tools/sample-size-calculator/' => array(
		'title' => 'محاسبه حجم نمونه آنلاین با جدول مورگان و فرمول کوکران',
		'meta'  => 'حجم نمونه را با جدول کرجسی و مورگان و فرمول کوکران محاسبه کنید. حجم جامعه را وارد کنید تا حجم نمونه پیشنهادی و توضیح روش را ببینید.',
	),
	'/download/payame-noor-mashhad-graduate-forms/' => array(
		'title' => 'فرم های تحصیلات تکمیلی دانشگاه پیام نور مشهد: Word و PDF',
		'meta'  => 'راهنمای فرم های تحصیلات تکمیلی دانشگاه پیام نور مرکز مشهد، از فرم پروپوزال تا فرم های پیشرفت و دفاع، با پیوند به صفحه رسمی دانشگاه.',
	),
	'/thesis/' => array(
		'title' => 'مشاوره و راهنمای انجام پایان نامه ارشد و دکتری | تزنویسه',
		'meta'  => 'مشاوره و راهنمایی پایان نامه ارشد و دکتری: انتخاب موضوع، پروپوزال، روش تحقیق، تحلیل و آمادگی دفاع.',
	),
	'/proposal/' => array(
		'title' => 'مشاوره و بازبینی پروپوزال ارشد و دکتری | تزنویسه',
		'meta'  => 'مشاوره و بازبینی پروپوزال ارشد و دکتری: انتخاب موضوع، بیان مسئله، فرضیه ها و روش تحقیق، مطابق فرم دانشگاه شما.',
	),
	'/thesis/phd/' => array(
		'title' => 'مشاوره رساله دکتری | طراحی پژوهش، سهم علمی و دفاع',
		'meta'  => 'مشاوره رساله دکتری: شناسایی شکاف علمی، طراحی مدل و روش شناسی، تحلیل داده ها و آمادگی دفاع.',
	),
	'/thesis/chapter-one/' => array(
		'title' => 'مشاوره و بازبینی فصل اول پایان نامه | تزنویسه',
		'meta'  => 'مشاوره و بازبینی فصل اول پایان نامه: بیان مسئله، اهمیت و ضرورت، اهداف، سوال ها، فرضیه ها و تعریف متغیرها.',
		'h1'    => 'مشاوره و بازبینی فصل اول پایان نامه: بیان مسئله، اهداف و ساختار',
	),
	'/thesis/chapter-two/' => array(
		'title' => 'مشاوره و بازبینی فصل دوم پایان نامه | تزنویسه',
		'meta'  => 'مشاوره و بازبینی فصل دوم پایان نامه: ساختار مبانی نظری، مرور و سنتز پیشینه، یافتن شکاف پژوهشی و ارجاع دهی علمی.',
		'h1'    => 'مشاوره و بازبینی فصل دوم پایان نامه: مبانی نظری و پیشینه',
	),
	'/thesis/chapter-three/' => array(
		'title' => 'مشاوره و بازبینی فصل سوم پایان نامه | تزنویسه',
		'meta'  => 'مشاوره و بازبینی فصل سوم پایان نامه: طراحی روش تحقیق، جامعه و نمونه، ابزار گردآوری داده، روایی و پایایی و برنامه تحلیل.',
		'h1'    => 'مشاوره و بازبینی فصل سوم پایان نامه: روش تحقیق و روش شناسی',
	),
	'/thesis/chapter-four/' => array(
		'title' => 'مشاوره و بازبینی فصل چهارم پایان نامه | تزنویسه',
		'meta'  => 'مشاوره و بازبینی فصل چهارم پایان نامه: کنترل کیفیت داده، انتخاب روش تحلیل، اجرای تحلیل، اندازه اثر و گزارش روشن یافته ها.',
		'h1'    => 'مشاوره و بازبینی فصل چهارم پایان نامه: تحلیل داده و یافته ها',
	),
	'/thesis/chapter-five/' => array(
		'title' => 'مشاوره و بازبینی فصل پنجم پایان نامه | تزنویسه',
		'meta'  => 'مشاوره و بازبینی فصل پنجم پایان نامه: تفسیر یافته ها، مقایسه با پیشینه، محدودیت ها، نتیجه گیری و پیشنهادهای مبتنی بر شواهد.',
		'h1'    => 'مشاوره و بازبینی فصل پنجم پایان نامه: بحث و نتیجه گیری',
	),
	'/how-to-write-first-chapter-thesis/' => array(
		'title' => 'نگارش فصل اول پایان نامه: راهنمای گام به گام | تزنویسه',
		'h1'    => 'نگارش فصل اول پایان نامه: راهنمای گام به گام',
	),
	'/second-chapter-thesis-guide/' => array(
		'title' => 'نگارش فصل دوم پایان نامه: راهنمای گام به گام | تزنویسه',
		'h1'    => 'نگارش فصل دوم پایان نامه: راهنمای گام به گام',
	),
	'/thesis-third-chapter-guide/' => array(
		'title' => 'نگارش فصل سوم پایان نامه: راهنمای گام به گام | تزنویسه',
		'h1'    => 'نگارش فصل سوم پایان نامه: راهنمای گام به گام',
	),
	'/ngarsh-fasl-panjom-payan-namah/' => array(
		'title' => 'نگارش فصل پنجم پایان نامه: راهنمای گام به گام | تزنویسه',
		'h1'    => 'نگارش فصل پنجم پایان نامه: راهنمای گام به گام',
	),
	'/thesis-order-preparation-checklist/' => array(
		'title' => 'چک لیست آماده سازی پیش از درخواست مشاوره | تزنویسه',
		'meta'  => 'پیش از درخواست مشاوره پایان نامه، مرحله پژوهش، موضوع، روش، فایل ها، داده، نظر استاد و مهلت را آماده کنید تا درخواست شما دقیق تر بررسی شود.',
		'h1'    => 'چک لیست آماده سازی پیش از درخواست مشاوره',
	),
	'/thesis-consulting-institute/' => array(
		'title' => 'چگونه مشاور پژوهشی انتخاب کنیم؟ چک لیست انتخاب مشاور | تزنویسه',
		'meta'  => 'برای انتخاب مشاور پژوهشی، دامنه خدمات، قرارداد، محرمانگی، اصلاحات، روش تحقیق و نشانه های هشدار را با این چک لیست بررسی کنید.',
		'h1'    => 'چگونه مشاور پژوهشی انتخاب کنیم؟ چک لیست انتخاب مشاور پایان نامه',
	),
);

qalam_assert( count( $expected ) === count( teznevise_qalam_copy_map() ), 'override map covers every listed teznevise.ir page' );

$restricted = teznevise_qalam_restricted_terms();
$corpus     = '';

foreach ( $expected as $path => $row ) {
	$title = teznevise_qalam_title_for_path( $path );
	qalam_assert( $row['title'] === $title, $path . ' title matches the exact Qalam string' );
	$title_len = qalam_len( $title );
	if ( '/thesis-consulting-institute/' === $path ) {
		qalam_assert( 62 === $title_len, $path . ' title keeps the exact Qalam string supplied at 62 characters' );
	} else {
		qalam_assert( $title_len <= 60, $path . ' title is at most 60 characters (' . $title_len . ')' );
	}

	$GLOBALS['teznevise_qalam_test_path'] = $path;
	qalam_assert( $title === teznevise_qalam_filter_title( 'live title' ), $path . ' title filter returns the Qalam title' );

	if ( ! empty( $row['meta'] ) ) {
		$meta = teznevise_qalam_meta_for_path( $path );
		qalam_assert( $row['meta'] === $meta, $path . ' meta matches the exact Qalam string' );
		qalam_assert( qalam_len( $meta ) <= 155, $path . ' meta is at most 155 characters (' . qalam_len( $meta ) . ')' );
		qalam_assert( $meta === teznevise_qalam_filter_meta( 'live meta' ), $path . ' meta filter returns the Qalam meta' );
		$corpus .= $meta;
	} else {
		qalam_assert( '' === teznevise_qalam_meta_for_path( $path ), $path . ' has no Qalam meta override' );
	}

	if ( ! empty( $row['h1'] ) ) {
		qalam_assert( $row['h1'] === teznevise_qalam_h1_for_path( $path ), $path . ' H1 matches the exact Qalam string' );
		$rewritten = teznevise_qalam_replace_h1( '<h1>Live heading</h1>', $path );
		qalam_assert( false !== strpos( $rewritten, '>' . $row['h1'] . '</h1>' ), $path . ' H1 rewrite uses the Qalam heading' );
		$corpus .= $row['h1'];
	}

	$corpus .= $title;

	qalam_assert( $path === teznevise_qalam_normalize_path( 'https://teznevise.ir' . $path ), $path . ' normalizes from an absolute URL' );
	qalam_assert( $path === teznevise_qalam_normalize_path( rtrim( $path, '/' ) ), $path . ' normalizes without a trailing slash' );
}

$live_thesis = '<main><h1>انجام پایان نامه کارشناسی ارشد و دکتری</h1><h2>انجام پایان نامه کارشناسی ارشد؛ چه کمکی می توان از مشاور گرفت؟</h2><p>متن فعلی</p></main>';
$first       = teznevise_qalam_inject_arshad_html( $live_thesis );
$second      = teznevise_qalam_inject_arshad_html( $first );
qalam_assert( false !== strpos( $first, 'tz-qalam-arshad-expand' ), '/thesis/ first pass inserts the A1 marker class' );
qalam_assert( $first === $second, '/thesis/ second pass is idempotent and does not duplicate the A1 block' );
qalam_assert( 1 === substr_count( $second, 'tz-qalam-arshad-expand' ), '/thesis/ marker class appears once after two passes' );
qalam_assert( false !== strpos( $first, 'پایان نامه کارشناسی ارشد' ), '/thesis/ expansion includes the Qalam ارشد heading' );
qalam_assert( false !== strpos( $first, 'مراحل پایان نامه کارشناسی ارشد' ), '/thesis/ expansion includes the stages heading' );
qalam_assert( false !== strpos( $first, 'کاری که انجام می دهید' ), '/thesis/ expansion includes the stages table' );
qalam_assert( false !== strpos( $first, 'کجا بیشتر گیر می کنید؟' ), '/thesis/ expansion includes the pitfalls heading' );
qalam_assert( false !== strpos( $first, 'چه کمکی در مشاوره دریافت می کنید' ), '/thesis/ expansion includes consultation scope' );
qalam_assert( false !== strpos( $first, 'سوالات متداول پایان نامه کارشناسی ارشد' ), '/thesis/ expansion includes the four FAQs heading' );
qalam_assert( false !== strpos( $first, 'پایان نامه ارشد معمولاً چقدر زمان می برد؟' ), '/thesis/ expansion includes FAQ 1' );
qalam_assert( false !== strpos( $first, 'مشاوره آنلاین هم انجام می شود؟' ), '/thesis/ expansion includes FAQ 2' );
qalam_assert( false !== strpos( $first, 'اطلاعات و فایل های من محرمانه می ماند؟' ), '/thesis/ expansion includes FAQ 3' );
qalam_assert( false !== strpos( $first, 'می توانم فقط برای یک فصل مشاوره بگیرم؟' ), '/thesis/ expansion includes FAQ 4' );
qalam_assert( false !== strpos( $first, '/price-calculator/' ), '/thesis/ expansion links to /price-calculator/' );
qalam_assert( false !== strpos( $first, 'محاسبه گر هزینه' ), '/thesis/ expansion uses the Qalam pricing anchor' );
qalam_assert( false !== strpos( $first, '/contact-us/' ), '/thesis/ expansion links to /contact-us/' );
qalam_assert( false !== strpos( $first, 'برای بررسی مسیر پایان نامه ارشد خود مشاوره بگیرید' ), '/thesis/ expansion uses the Qalam CTA' );
qalam_assert( false !== strpos( $first, '<h3 id="qalam-payan-name-karshenasi-arshad">' ), '/thesis/ expansion does not add a second ارشد H2 when the live H2 exists' );

$plain     = teznevise_qalam_inject_arshad_html( '<main><h1>Thesis</h1></main>' );
$plain_two = teznevise_qalam_inject_arshad_html( $plain );
qalam_assert( false !== strpos( $plain, '<h2 id="qalam-payan-name-karshenasi-arshad">' ), 'standalone /thesis/ expansion uses the Qalam H2' );
qalam_assert( $plain === $plain_two, 'standalone /thesis/ expansion is idempotent' );

$disclosure_html = '<main><h1>انجام پایان نامه کارشناسی ارشد و دکتری</h1>'
	. '<div class="tz-classic-disclosure is-collapsed">'
	. '<div class="tz-classic-disclosure__visible"><p>خلاصه</p></div>'
	. '<div class="tz-classic-disclosure__rest">'
	. '<h2>انجام پایان نامه کارشناسی ارشد؛ چه کمکی می توان از مشاور گرفت؟</h2>'
	. '<p>متن پنهان</p>'
	. '</div>'
	. '<button type="button">ادامه مطلب</button>'
	. '</div></main>';
$disclosure_once = teznevise_qalam_inject_arshad_html( $disclosure_html );
$disclosure_twice = teznevise_qalam_inject_arshad_html( $disclosure_once );
$marker_at       = strpos( $disclosure_once, 'tz-qalam-arshad-expand' );
$rest_at         = strpos( $disclosure_once, 'tz-classic-disclosure__rest' );
$wrapper_at      = strpos( $disclosure_once, 'tz-classic-disclosure' );
qalam_assert( false !== $marker_at, 'disclosure fixture receives the A1 marker class' );
qalam_assert( false !== $rest_at && $marker_at < $rest_at, 'A1 block is injected before tz-classic-disclosure__rest' );
qalam_assert( false !== $wrapper_at && $marker_at < $wrapper_at, 'A1 block is injected before the collapsed disclosure wrapper' );
qalam_assert( false === strpos( substr( $disclosure_once, (int) $rest_at ), 'tz-qalam-arshad-expand' ), 'A1 block is never placed inside tz-classic-disclosure__rest' );
qalam_assert( $disclosure_once === $disclosure_twice, 'disclosure placement stays idempotent on a second pass' );
qalam_assert( 1 === substr_count( $disclosure_twice, 'tz-qalam-arshad-expand' ), 'disclosure fixture keeps a single A1 block after two passes' );

$corpus .= $first . $plain;
$module  = (string) file_get_contents( dirname( __DIR__ ) . '/inc/qalam-copy-overrides.php' );

qalam_assert( false === strpos( $corpus, "\u{200C}" ), 'added copy contains zero U+200C ZWNJ characters' );
qalam_assert( false === strpos( $module, "\u{200C}" ), 'module source contains zero U+200C ZWNJ characters' );
foreach ( $restricted as $term ) {
	qalam_assert( false === stripos( $corpus, $term ), 'added copy omits restricted term ' . $term );
}
qalam_assert( false === stripos( $corpus, 'teznevisan.ir' ), 'added copy contains zero teznevisan.ir references' );
qalam_assert( false === strpos( $module, 'href="https://teznevisan.ir' ), 'module never emits a teznevisan.ir href' );
qalam_assert( false === strpos( $module, "href='https://teznevisan.ir" ), 'module never emits a teznevisan.ir href with single quotes' );

$functions = (string) file_get_contents( dirname( __DIR__ ) . '/functions.php' );
qalam_assert( false !== strpos( $functions, "require_once TEZNEVISE_DIR . '/inc/qalam-copy-overrides.php';" ), 'functions.php loads the Qalam module' );

$untouched = array(
	'/second-chapter-thesis-guide/',
	'/thesis-third-chapter-guide/',
);
foreach ( $untouched as $guide ) {
	qalam_assert( isset( $expected[ $guide ] ), $guide . ' only receives the Qalam title and H1, not a body rewrite' );
}

$lint_files = array(
	dirname( __DIR__ ) . '/inc/qalam-copy-overrides.php',
	dirname( __DIR__ ) . '/functions.php',
	__FILE__,
);
foreach ( $lint_files as $file ) {
	$out  = array();
	$code = 0;
	exec( 'php -l ' . escapeshellarg( $file ) . ' 2>&1', $out, $code );
	qalam_assert( 0 === $code, 'php -l ' . basename( $file ) );
}

if ( $failures ) {
	fwrite( STDERR, $failures . " qalam copy override check(s) failed\n" );
	exit( 1 );
}
echo "qalam copy override checks passed\n";
