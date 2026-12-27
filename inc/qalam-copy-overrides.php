<?php
/**
 * Project: Teznevise WordPress Theme
 * Author: MAZ//ID (Maziyar)
 * Brand: MΛZ — https://github.com/maziyarid/M-Z
 *
 * Qalam-approved teznevise.ir title, meta, H1, and /thesis/ ارشد expansion.
 * Copy is stored verbatim from qalam-copy-final-6sites.md. This module does
 * not create service pages, rewrite chapter guides, or touch robots/sitemaps.
 *
 * @package Teznevise
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Restricted public-copy terms that must never appear in added copy.
 *
 * @return string[]
 */
function teznevise_qalam_restricted_terms() {
	return array( 'تضمینی', 'قیمت مناسب', 'موسسه', '98%', 'guarantee', 'refund' );
}

/**
 * Marker class used to keep the /thesis/ ارشد expansion idempotent.
 *
 * @return string
 */
function teznevise_qalam_arshad_marker_class() {
	return 'tz-qalam-arshad-expand';
}

/**
 * Normalize a request path to a leading slash and trailing slash.
 *
 * Homepage stays `/`. Query strings and hosts are stripped.
 *
 * @param string $path Path or URL.
 * @return string
 */
function teznevise_qalam_normalize_path( $path ) {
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
	if ( function_exists( 'trailingslashit' ) ) {
		return trailingslashit( $path );
	}
	return rtrim( $path, '/' ) . '/';
}

/**
 * Current request path for override matching.
 *
 * @return string
 */
function teznevise_qalam_current_path() {
	if ( isset( $GLOBALS['teznevise_qalam_test_path'] ) ) {
		return teznevise_qalam_normalize_path( (string) $GLOBALS['teznevise_qalam_test_path'] );
	}
	if ( function_exists( 'is_front_page' ) && is_front_page() ) {
		return '/';
	}
	if ( function_exists( 'is_singular' ) && is_singular() && function_exists( 'get_permalink' ) ) {
		$permalink = get_permalink();
		if ( is_string( $permalink ) && '' !== $permalink ) {
			return teznevise_qalam_normalize_path( $permalink );
		}
	}
	if ( empty( $_SERVER['REQUEST_URI'] ) ) {
		return '';
	}
	$raw  = function_exists( 'wp_unslash' ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : $_SERVER['REQUEST_URI'];
	$path = function_exists( 'wp_parse_url' ) ? wp_parse_url( (string) $raw, PHP_URL_PATH ) : parse_url( (string) $raw, PHP_URL_PATH );
	return teznevise_qalam_normalize_path( is_string( $path ) ? $path : '' );
}

/**
 * Qalam title, meta, and H1 map keyed by normalized path.
 *
 * Empty meta or H1 means that field is not overridden.
 *
 * @return array<string,array{title:string,meta:string,h1:string}>
 */
function teznevise_qalam_copy_map() {
	return array(
		'/' => array(
			'title' => 'تزنویسه | مشاوره پایان نامه، پروپوزال و ابزار آماری آنلاین',
			'meta'  => 'مشاوره و راهنمای پایان نامه و پروپوزال ارشد و دکتری، تحلیل آماری و ابزار آنلاین مثل آلفای کرونباخ و جدول مورگان.',
			'h1'    => '',
		),
		'/en/blog/how-long-should-a-thesis-be/' => array(
			'title' => 'How Long Should a Thesis Be? Word Counts by Degree',
			'meta'  => 'A master\'s thesis usually runs 20,000 to 60,000 words and a PhD thesis 60,000 to 100,000, depending on university and field. See counts by chapter.',
			'h1'    => '',
		),
		'/en/blog/how-to-write-thesis-step-by-step/' => array(
			'title' => 'How to Write a Thesis Step by Step: From Topic to Defense',
			'meta'  => 'Eight steps: define your topic, plan the proposal, review the literature, choose a method, analyse data, revise, format, and prepare your defense.',
			'h1'    => '',
		),
		'/en/blog/how-many-chapters-in-a-thesis/' => array(
			'title' => 'How Many Chapters Are in a Thesis? 5-Chapter Structure',
			'meta'  => 'There is no universal count, but the common five-chapter structure is introduction, literature review, methodology, results and analysis, and conclusion.',
			'h1'    => '',
		),
		'/en/blog/how-to-write-research-proposal/' => array(
			'title' => 'How to Write a Research Proposal: Structure and Checklist',
			'meta'  => 'Follow the proposal structure section by section, from title and problem statement to methodology and timeline, and check your draft against the checklist.',
			'h1'    => '',
		),
		'/online-calculation-tools/sample-size-calculator/' => array(
			'title' => 'محاسبه حجم نمونه آنلاین با جدول مورگان و فرمول کوکران',
			'meta'  => 'حجم نمونه را با جدول کرجسی و مورگان و فرمول کوکران محاسبه کنید. حجم جامعه را وارد کنید تا حجم نمونه پیشنهادی و توضیح روش را ببینید.',
			'h1'    => '',
		),
		'/download/payame-noor-mashhad-graduate-forms/' => array(
			'title' => 'فرم های تحصیلات تکمیلی دانشگاه پیام نور مشهد: Word و PDF',
			'meta'  => 'راهنمای فرم های تحصیلات تکمیلی دانشگاه پیام نور مرکز مشهد، از فرم پروپوزال تا فرم های پیشرفت و دفاع، با پیوند به صفحه رسمی دانشگاه.',
			'h1'    => '',
		),
		'/thesis/' => array(
			'title' => 'مشاوره و راهنمای انجام پایان نامه ارشد و دکتری | تزنویسه',
			'meta'  => 'مشاوره و راهنمایی پایان نامه ارشد و دکتری: انتخاب موضوع، پروپوزال، روش تحقیق، تحلیل و آمادگی دفاع.',
			'h1'    => '',
		),
		'/proposal/' => array(
			'title' => 'مشاوره و بازبینی پروپوزال ارشد و دکتری | تزنویسه',
			'meta'  => 'مشاوره و بازبینی پروپوزال ارشد و دکتری: انتخاب موضوع، بیان مسئله، فرضیه ها و روش تحقیق، مطابق فرم دانشگاه شما.',
			'h1'    => '',
		),
		'/thesis/phd/' => array(
			'title' => 'مشاوره رساله دکتری | طراحی پژوهش، سهم علمی و دفاع',
			'meta'  => 'مشاوره رساله دکتری: شناسایی شکاف علمی، طراحی مدل و روش شناسی، تحلیل داده ها و آمادگی دفاع.',
			'h1'    => '',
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
			'meta'  => '',
			'h1'    => 'نگارش فصل اول پایان نامه: راهنمای گام به گام',
		),
		'/second-chapter-thesis-guide/' => array(
			'title' => 'نگارش فصل دوم پایان نامه: راهنمای گام به گام | تزنویسه',
			'meta'  => '',
			'h1'    => 'نگارش فصل دوم پایان نامه: راهنمای گام به گام',
		),
		'/thesis-third-chapter-guide/' => array(
			'title' => 'نگارش فصل سوم پایان نامه: راهنمای گام به گام | تزنویسه',
			'meta'  => '',
			'h1'    => 'نگارش فصل سوم پایان نامه: راهنمای گام به گام',
		),
		'/ngarsh-fasl-panjom-payan-namah/' => array(
			'title' => 'نگارش فصل پنجم پایان نامه: راهنمای گام به گام | تزنویسه',
			'meta'  => '',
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
}

/**
 * Lookup one override row for a path.
 *
 * @param string $path Path.
 * @return array{title:string,meta:string,h1:string}|null
 */
function teznevise_qalam_row_for_path( $path ) {
	$map  = teznevise_qalam_copy_map();
	$path = teznevise_qalam_normalize_path( $path );
	return isset( $map[ $path ] ) ? $map[ $path ] : null;
}

/**
 * Exact Qalam title for a path, or empty string.
 *
 * @param string $path Path.
 * @return string
 */
function teznevise_qalam_title_for_path( $path ) {
	$row = teznevise_qalam_row_for_path( $path );
	return ( $row && '' !== $row['title'] ) ? $row['title'] : '';
}

/**
 * Exact Qalam meta for a path, or empty string.
 *
 * @param string $path Path.
 * @return string
 */
function teznevise_qalam_meta_for_path( $path ) {
	$row = teznevise_qalam_row_for_path( $path );
	return ( $row && '' !== $row['meta'] ) ? $row['meta'] : '';
}

/**
 * Exact Qalam H1 for a path, or empty string.
 *
 * @param string $path Path.
 * @return string
 */
function teznevise_qalam_h1_for_path( $path ) {
	$row = teznevise_qalam_row_for_path( $path );
	return ( $row && '' !== $row['h1'] ) ? $row['h1'] : '';
}

/**
 * Escape helpers that work with or without WordPress.
 *
 * @param string $text Text.
 * @return string
 */
function teznevise_qalam_esc_html( $text ) {
	return function_exists( 'esc_html' ) ? esc_html( $text ) : htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}

/**
 * @param string $text Text.
 * @return string
 */
function teznevise_qalam_esc_attr( $text ) {
	return function_exists( 'esc_attr' ) ? esc_attr( $text ) : htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}

/**
 * @param string $url URL.
 * @return string
 */
function teznevise_qalam_esc_url( $url ) {
	return function_exists( 'esc_url' ) ? esc_url( $url ) : htmlspecialchars( (string) $url, ENT_QUOTES, 'UTF-8' );
}

/**
 * Absolute or root-relative URL for an on-site path.
 *
 * @param string $path Path.
 * @return string
 */
function teznevise_qalam_url( $path ) {
	$path = teznevise_qalam_normalize_path( $path );
	if ( function_exists( 'home_url' ) ) {
		return home_url( $path );
	}
	return $path;
}

/**
 * Whether HTML already contains the ارشد expansion marker.
 *
 * @param string $html HTML.
 * @return bool
 */
function teznevise_qalam_html_has_arshad_block( $html ) {
	return false !== strpos( (string) $html, teznevise_qalam_arshad_marker_class() );
}

/**
 * Build the Qalam A1 /thesis/ expansion block.
 *
 * When $existing_arshad_h2 is true, the drafted heading is emitted as H3 so
 * the page does not gain a second ارشد H2.
 *
 * @param bool $existing_arshad_h2 Whether the live ارشد H2 is already present.
 * @return string
 */
function teznevise_qalam_arshad_block_html( $existing_arshad_h2 = false ) {
	$price_url   = teznevise_qalam_url( '/price-calculator/' );
	$contact_url = teznevise_qalam_url( '/contact-us/' );
	$heading_tag = $existing_arshad_h2 ? 'h3' : 'h2';
	$marker      = teznevise_qalam_arshad_marker_class();

	ob_start();
	echo '<section class="' . teznevise_qalam_esc_attr( $marker ) . '" dir="rtl" aria-labelledby="qalam-payan-name-karshenasi-arshad">';
	echo '<' . $heading_tag . ' id="qalam-payan-name-karshenasi-arshad">پایان نامه کارشناسی ارشد</' . $heading_tag . '>';
	echo '<p>در مقطع کارشناسی ارشد، پایان نامه معمولاً اولین پژوهش مستقل شماست. خیلی از دانشجوها در همین مرحله بین نظر استاد راهنما، شیوه نامه دانشگاه و زمان باقی مانده تا دفاع سردرگم می شوند. در این بخش مسیر پایان نامه ارشد، جاهایی که بیشتر گیر می کنید و نوع کمکی که در مشاوره می گیرید را مرور می کنیم.</p>';

	echo '<h3>مراحل پایان نامه کارشناسی ارشد</h3>';
	echo '<table class="tz-qalam-arshad-stages">';
	echo '<thead><tr><th>مرحله</th><th>کاری که انجام می دهید</th><th>خروجی این مرحله</th></tr></thead>';
	echo '<tbody>';
	echo '<tr><td>انتخاب موضوع</td><td>علاقه، دسترسی به داده و نظر استاد راهنما را کنار هم می گذارید</td><td>موضوع مشخص و شدنی</td></tr>';
	echo '<tr><td>پروپوزال</td><td>مسئله، سوال ها، اهداف و روش را می نویسید</td><td>پروپوزال آماده بررسی</td></tr>';
	echo '<tr><td>فصل اول و دوم</td><td>بیان مسئله و مبانی نظری و پیشینه را می نویسید</td><td>فصل های اول و دوم</td></tr>';
	echo '<tr><td>فصل سوم</td><td>روش، جامعه، نمونه و ابزار را مشخص می کنید</td><td>فصل روش تحقیق</td></tr>';
	echo '<tr><td>گردآوری و تحلیل داده</td><td>داده را جمع می کنید و تحلیل را اجرا می کنید</td><td>خروجی تحلیل</td></tr>';
	echo '<tr><td>فصل چهارم و پنجم</td><td>یافته ها را گزارش و تفسیر می کنید</td><td>فصل های یافته ها و بحث</td></tr>';
	echo '<tr><td>آماده سازی دفاع</td><td>ارائه و پاسخ به سوال های احتمالی را تمرین می کنید</td><td>آمادگی دفاع</td></tr>';
	echo '</tbody></table>';
	echo '<p>ترتیب و زمان هر مرحله به رشته، دانشگاه و نظر استاد راهنما بستگی دارد. برنامه زمانی خود را با تقویم گروه آموزشی تنظیم کنید.</p>';

	echo '<h3>کجا بیشتر گیر می کنید؟</h3>';
	echo '<ul>';
	echo '<li><strong>موضوع:</strong> موضوع یا خیلی کلی است یا داده لازم برای آن در دسترس نیست.</li>';
	echo '<li><strong>فصل روش:</strong> معلوم نیست کدام روش یا ابزار با سوال پژوهش شما جور است.</li>';
	echo '<li><strong>تحلیل:</strong> خروجی نرم افزار را دارید، اما نمی دانید آن را چطور تفسیر و گزارش کنید.</li>';
	echo '</ul>';

	echo '<h3>چه کمکی در مشاوره دریافت می کنید</h3>';
	echo '<ul>';
	echo '<li>بررسی موضوع و کمک به محدود کردن آن</li>';
	echo '<li>بازبینی پروپوزال و فصل ها از نظر ساختار، روش و انسجام</li>';
	echo '<li>راهنمایی در انتخاب و اجرای تحلیل و تفسیر خروجی</li>';
	echo '<li>کمک به پاسخ دادن به اصلاحات استاد راهنما</li>';
	echo '<li>آماده سازی برای جلسه دفاع</li>';
	echo '</ul>';
	echo '<p>مسئولیت علمی پژوهش و نوشتن متن با خود شما می ماند.</p>';

	echo '<h3>هزینه پایان نامه ارشد چگونه تعیین می شود؟</h3>';
	echo '<p>هزینه به مقطع و رشته، مرحله ای که در آن هستید، نوع داده و روش تحلیل، حجم بازبینی و مهلت شما بستگی دارد. برای برآورد اولیه می توانید از <a href="' . teznevise_qalam_esc_url( $price_url ) . '">محاسبه گر هزینه</a> استفاده کنید یا موضوع و مرحله فعلی خود را برای بررسی بفرستید.</p>';

	echo '<h3>سوالات متداول پایان نامه کارشناسی ارشد</h3>';
	echo '<p><strong>پایان نامه ارشد معمولاً چقدر زمان می برد؟</strong><br>زمان ثابتی برای همه وجود ندارد. رشته، روش، دسترسی به داده و سرعت بازخورد استاد راهنما روی زمان اثر می گذارند.</p>';
	echo '<p><strong>مشاوره آنلاین هم انجام می شود؟</strong><br>بله. بررسی فایل، مشاوره و بازخورد می تواند آنلاین انجام شود؛ کانال ارتباطی در شروع مشخص می شود.</p>';
	echo '<p><strong>اطلاعات و فایل های من محرمانه می ماند؟</strong><br>فایل ها و اطلاعات پروژه فقط برای بررسی و ارائه مشاوره استفاده می شود.</p>';
	echo '<p><strong>می توانم فقط برای یک فصل مشاوره بگیرم؟</strong><br>بله. مشاوره می تواند فقط برای فصل روش، تحلیل داده یا یک فصل مشخص باشد.</p>';
	echo '<p><a class="tz-qalam-arshad-cta" href="' . teznevise_qalam_esc_url( $contact_url ) . '">برای بررسی مسیر پایان نامه ارشد خود مشاوره بگیرید</a></p>';
	echo '</section>';

	$html = (string) ob_get_clean();
	foreach ( teznevise_qalam_restricted_terms() as $term ) {
		if ( false !== stripos( $html, $term ) ) {
			return '';
		}
	}
	if ( false !== stripos( $html, 'teznevisan.ir' ) ) {
		return '';
	}
	if ( false !== strpos( $html, "\u{200C}" ) ) {
		return '';
	}
	return $html;
}

/**
 * Existing live H2 that A1 is meant to expand.
 *
 * @param string $html HTML.
 * @return bool
 */
function teznevise_qalam_html_has_existing_arshad_h2( $html ) {
	$html = (string) $html;
	if ( preg_match( '/<h2\b[^>]*>[^<]*کارشناسی ارشد[^<]*چه کمکی می توان از مشاور گرفت[^<]*<\/h2>/u', $html ) ) {
		return true;
	}
	return (bool) preg_match( '/<h2\b[^>]*>[^<]*انجام پایان نامه کارشناسی ارشد[^<]*<\/h2>/u', $html );
}

/**
 * Offset of the collapsed classic-disclosure wrapper, if present.
 *
 * The live /thesis/ ارشد H2 sits inside `.tz-classic-disclosure__rest`,
 * which is `display:none` while the disclosure is collapsed. The A1 block
 * must be printed before that wrapper so it stays visible.
 *
 * @param string $html HTML.
 * @return int|false Byte offset of the wrapper opening tag, or false.
 */
function teznevise_qalam_disclosure_wrapper_offset( $html ) {
	$html = (string) $html;
	if ( preg_match( '/<(div|section)\b[^>]*\bclass=(["\'])[^"\']*\btz-classic-disclosure\b(?!__)[^"\']*\2[^>]*>/i', $html, $match, PREG_OFFSET_CAPTURE ) ) {
		return (int) $match[0][1];
	}
	return false;
}

/**
 * Insert the A1 expansion into HTML idempotently.
 *
 * When a collapsed disclosure wrapper is present, the block is inserted
 * immediately before that wrapper so it stays outside `__rest`. Otherwise
 * the existing ارشد H2 is expanded in place, then `</main>`, then append.
 *
 * @param string $html Page or content HTML.
 * @return string
 */
function teznevise_qalam_inject_arshad_html( $html ) {
	$html = (string) $html;
	if ( teznevise_qalam_html_has_arshad_block( $html ) ) {
		return $html;
	}

	$existing_h2 = teznevise_qalam_html_has_existing_arshad_h2( $html );
	$block       = teznevise_qalam_arshad_block_html( $existing_h2 );
	if ( '' === $block ) {
		return $html;
	}

	$disclosure_at = teznevise_qalam_disclosure_wrapper_offset( $html );
	if ( false !== $disclosure_at ) {
		return substr( $html, 0, $disclosure_at ) . $block . substr( $html, $disclosure_at );
	}

	if ( $existing_h2 && preg_match( '/<h2\b[^>]*>[^<]*کارشناسی ارشد[^<]*<\/h2>/u', $html, $match, PREG_OFFSET_CAPTURE ) ) {
		$insert_at = $match[0][1] + strlen( $match[0][0] );
		return substr( $html, 0, $insert_at ) . $block . substr( $html, $insert_at );
	}

	if ( false !== stripos( $html, '</main>' ) ) {
		return preg_replace( '/<\/main>/i', $block . '</main>', $html, 1 );
	}

	return $html . $block;
}

/**
 * Replace the first H1 inner HTML with the Qalam H1 for this path.
 *
 * @param string $html HTML.
 * @param string $path Path.
 * @return string
 */
function teznevise_qalam_replace_h1( $html, $path ) {
	$h1 = teznevise_qalam_h1_for_path( $path );
	if ( '' === $h1 ) {
		return $html;
	}
	$replaced = preg_replace(
		'/<h1\b([^>]*)>.*?<\/h1>/is',
		'<h1$1>' . teznevise_qalam_esc_html( $h1 ) . '</h1>',
		(string) $html,
		1
	);
	return is_string( $replaced ) ? $replaced : $html;
}

/**
 * Filter document titles to the Qalam string for the current path.
 *
 * @param string $title Incoming title.
 * @return string
 */
function teznevise_qalam_filter_title( $title ) {
	$override = teznevise_qalam_title_for_path( teznevise_qalam_current_path() );
	return '' !== $override ? $override : $title;
}

/**
 * Filter meta descriptions to the Qalam string for the current path.
 *
 * @param string $desc Incoming description.
 * @return string
 */
function teznevise_qalam_filter_meta( $desc ) {
	$override = teznevise_qalam_meta_for_path( teznevise_qalam_current_path() );
	return '' !== $override ? $override : $desc;
}

/**
 * Override the queried object H1 via the_title on singular views.
 *
 * @param string $title   Title.
 * @param int    $post_id Post ID.
 * @return string
 */
function teznevise_qalam_filter_the_title( $title, $post_id = 0 ) {
	if ( function_exists( 'is_admin' ) && is_admin() ) {
		return $title;
	}
	if ( ! function_exists( 'is_singular' ) || ! is_singular() ) {
		return $title;
	}
	if ( function_exists( 'get_queried_object_id' ) && (int) $post_id !== (int) get_queried_object_id() ) {
		return $title;
	}
	$h1 = teznevise_qalam_h1_for_path( teznevise_qalam_current_path() );
	return '' !== $h1 ? $h1 : $title;
}

/**
 * Append the A1 block to /thesis/ content when leftover copy is visible.
 *
 * @param string $content Content HTML.
 * @return string
 */
function teznevise_qalam_filter_content( $content ) {
	if ( function_exists( 'is_admin' ) && is_admin() ) {
		return $content;
	}
	if ( '/thesis/' !== teznevise_qalam_current_path() ) {
		return $content;
	}
	if ( false !== strpos( (string) $content, 'tz-classic-disclosure' ) ) {
		return $content;
	}
	return teznevise_qalam_inject_arshad_html( (string) $content );
}

/**
 * Start an output buffer on pages that need H1 or /thesis/ expansion.
 */
function teznevise_qalam_start_buffer() {
	if ( function_exists( 'is_admin' ) && is_admin() ) {
		return;
	}
	$path = teznevise_qalam_current_path();
	$need = ( '/thesis/' === $path ) || ( '' !== teznevise_qalam_h1_for_path( $path ) );
	if ( ! $need ) {
		return;
	}
	ob_start( 'teznevise_qalam_buffer_callback' );
}

/**
 * Apply H1 and /thesis/ expansion to the full rendered page.
 *
 * @param string $html Full HTML.
 * @return string
 */
function teznevise_qalam_buffer_callback( $html ) {
	$path = teznevise_qalam_current_path();
	$html = teznevise_qalam_replace_h1( $html, $path );
	if ( '/thesis/' === $path ) {
		$html = teznevise_qalam_inject_arshad_html( $html );
	}
	return $html;
}

/**
 * Minimal styles for the injected ارشد block.
 */
function teznevise_qalam_print_styles() {
	if ( '/thesis/' !== teznevise_qalam_current_path() ) {
		return;
	}
	echo '<style id="tz-qalam-arshad-css">
.tz-qalam-arshad-expand{margin:24px 0;padding:18px 20px;border:1px solid #d5e0db;border-radius:14px;background:#f7fbf9;color:#1f2d28;direction:rtl;text-align:right}
.tz-qalam-arshad-expand h2,.tz-qalam-arshad-expand h3{margin:16px 0 10px;line-height:1.5}
.tz-qalam-arshad-expand p,.tz-qalam-arshad-expand li{line-height:1.8}
.tz-qalam-arshad-stages{width:100%;border-collapse:collapse;margin:12px 0}
.tz-qalam-arshad-stages th,.tz-qalam-arshad-stages td{border:1px solid #d5e0db;padding:8px 10px;text-align:right;vertical-align:top}
.tz-qalam-arshad-cta{display:inline-flex;align-items:center;min-height:44px;color:#0f5c45;text-decoration:underline}
</style>';
}

if ( function_exists( 'add_filter' ) ) {
	add_filter( 'pre_get_document_title', 'teznevise_qalam_filter_title', 99 );
	add_filter( 'rank_math/frontend/title', 'teznevise_qalam_filter_title', 99 );
	add_filter( 'rank_math/frontend/description', 'teznevise_qalam_filter_meta', 99 );
	add_filter( 'wpseo_title', 'teznevise_qalam_filter_title', 99 );
	add_filter( 'wpseo_metadesc', 'teznevise_qalam_filter_meta', 99 );
	add_filter( 'the_title', 'teznevise_qalam_filter_the_title', 99, 2 );
	add_filter( 'the_content', 'teznevise_qalam_filter_content', 80 );
}
if ( function_exists( 'add_action' ) ) {
	add_action( 'template_redirect', 'teznevise_qalam_start_buffer', 0 );
	add_action( 'wp_head', 'teznevise_qalam_print_styles', 40 );
}
