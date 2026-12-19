<?php
/**
 * Wave 2B SEO + UX sprint helpers for teznevise.ir.
 *
 * Theme-level redirects, link rewrites, visible hub bands, nav injection,
 * title/meta overrides, and FAQ markup. WordPress DB / Rank Math leftovers
 * stay on the operator checklist.
 *
 * Project: Teznevise WordPress Theme
 * Author: MAZ//ID (Maziyar)
 * Brand: MΛZ — https://github.com/maziyarid/M-Z
 *
 * @package Teznevise
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Thin-duplicate and sitemap 301 map (untrailingslashed path => canonical path).
 *
 * @return array<string,string>
 */
function teznevise_wave2b_redirect_map() {
	return array(
		'/sitemap.xml'                                         => '/sitemap_index.xml',
		'/tavavot-proposol-arshad-va-doctori'                   => '/rahnamay-tadvin-propozal-arshad-doktori/',
		'/rahnamay-negahsh-mohdit-pezhvsh-dar-payan-namah'      => '/ngarsh-fasl-panjom-payan-namah/',
		'/research-gap'                                        => '/how-to-find-research-gap/',
		'/shakaf-ha-ye-nozri-o-amali'                           => '/research-gap-types/',
		'/research-hypothesis-and-objectives-guide'             => '/how-to-write-research-objectives/',
		'/research-rules'                                      => '/fair-use-policy/',
	);
}

/**
 * Front-end 301s that belong to the Wave 2B sprint.
 */
function teznevise_wave2b_redirects() {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || wp_doing_cron() ) {
		return;
	}
	if ( empty( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}
	$path = (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	$path = untrailingslashit( $path );
	$map  = teznevise_wave2b_redirect_map();
	if ( ! isset( $map[ $path ] ) ) {
		return;
	}
	$target = home_url( $map[ $path ] );
	$dest   = untrailingslashit( (string) wp_parse_url( $target, PHP_URL_PATH ) );
	if ( $dest && $dest !== $path ) {
		wp_safe_redirect( $target, 301 );
		exit;
	}
}
add_action( 'template_redirect', 'teznevise_wave2b_redirects', 0 );

/**
 * Ask crawlers not to index raw PDF/DOCX upload responses that WordPress still handles.
 * Static files served by the web server stay on the operator checklist.
 */
function teznevise_wave2b_upload_robots_header() {
	if ( headers_sent() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}
	$path = (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	if ( preg_match( '#/wp-content/uploads/.+\.(pdf|docx)$#i', $path ) ) {
		header( 'X-Robots-Tag: noindex, nofollow', true );
	}
}
add_action( 'send_headers', 'teznevise_wave2b_upload_robots_header' );

/**
 * Current request path without trailing slash.
 *
 * @return string
 */
function teznevise_wave2b_request_path() {
	if ( empty( $_SERVER['REQUEST_URI'] ) ) {
		return '';
	}
	$path = (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	return untrailingslashit( $path );
}

/**
 * Whether the current view is a calculation-tool URL.
 *
 * @return bool
 */
function teznevise_wave2b_is_tool_view() {
	$path = teznevise_wave2b_request_path();
	return ( false !== strpos( $path, '/online-calculation-tools/' ) ) || is_page_template( 'page-tool.php' );
}

/**
 * Rewrite sister-site and tool-template equity leaks in HTML.
 *
 * @param string $html HTML.
 * @return string
 */
function teznevise_wave2b_rewrite_html( $html ) {
	$html = (string) $html;
	if ( '' === $html ) {
		return $html;
	}

	$stats = esc_url( home_url( '/service-statistics/' ) );
	$html  = preg_replace_callback(
		'#<a\b([^>]*?)href=(["\'])https?://(?:www\.)?bluethesis\.ir/statistical-analysis/?\2([^>]*)>(.*?)</a>#is',
		static function ( $m ) use ( $stats ) {
			$attrs = $m[1] . $m[3];
			$attrs = preg_replace( '/\srel=(["\']).*?\1/i', '', $attrs );
			return '<a' . $attrs . ' href="' . $stats . '">مشاوره تحلیل آماری تزنویسه</a>';
		},
		$html
	);
	$html = is_string( $html ) ? $html : '';

	if ( teznevise_wave2b_is_tool_view() && false !== strpos( $html, '<main' ) ) {
		$html = preg_replace_callback(
			'#(<main\b[^>]*>)(.*?)(</main>)#is',
			static function ( $m ) use ( $stats ) {
				$inner = $m[2];
				$inner = preg_replace(
					'#href=(["\'])(?:https?://(?:www\.)?teznevise\.ir)?/thesis/chapter-four/?\1#i',
					'href="' . $stats . '"',
					$inner
				);
				$inner = is_string( $inner ) ? $inner : $m[2];
				$inner = preg_replace(
					'#(<a\b[^>]*href=["\']' . preg_quote( $stats, '#' ) . '["\'][^>]*>)\s*انجام فصل چهارم[^<]*#u',
					'$1مشاوره تفسیر نتایج آماری',
					$inner
				);
				return $m[1] . ( is_string( $inner ) ? $inner : $m[2] ) . $m[3];
			},
			$html
		);
		$html = is_string( $html ) ? $html : '';
	}

	$html = teznevise_wave2b_fix_info_image( $html );
	$html = teznevise_wave2b_inject_secondary_cta( $html );
	$html = teznevise_wave2b_inject_hubs_if_missing( $html );
	$html = teznevise_wave2b_inject_context_links( $html );
	$html = teznevise_wave2b_inject_morgan_table( $html );
	return $html;
}

/**
 * Give the thesis infographic explicit dimensions.
 *
 * @param string $html HTML.
 * @return string
 */
function teznevise_wave2b_fix_info_image( $html ) {
	return (string) preg_replace_callback(
		'#<img\b([^>]*info947\.png[^>]*)>#i',
		static function ( $m ) {
			$tag = $m[0];
			if ( ! preg_match( '/\bwidth=/i', $tag ) ) {
				$tag = preg_replace( '/<img\b/i', '<img width="1200"', $tag, 1 );
			}
			if ( ! preg_match( '/\bheight=/i', $tag ) ) {
				$tag = preg_replace( '/<img\b/i', '<img height="938"', $tag, 1 );
			}
			if ( ! preg_match( '/\bdecoding=/i', $tag ) ) {
				$tag = preg_replace( '/<img\b/i', '<img decoding="async"', $tag, 1 );
			}
			return $tag;
		},
		$html
	);
}

/**
 * Add the missing secondary hero CTA on the two sprint landings.
 *
 * @param string $html HTML.
 * @return string
 */
function teznevise_wave2b_inject_secondary_cta( $html ) {
	$path = teznevise_wave2b_request_path();
	if ( '/thesis' !== $path && '/service-statistics' !== $path ) {
		return $html;
	}
	if ( false !== strpos( $html, 'tz-hero-secondary-cta' ) ) {
		return $html;
	}
	if ( '/thesis' === $path ) {
		$btn = '<a class="btn-tz btn-outline-tz btn-lg-tz tz-hero-secondary-cta" href="' . esc_url( home_url( '/price-calculator/' ) ) . '">برآورد هزینه</a>';
	} else {
		$btn = '<a class="btn-tz btn-outline-tz btn-lg-tz tz-hero-secondary-cta" href="#stats-tools-hub">ابزارهای رایگان آمار</a>';
	}
	$replaced = preg_replace(
		'#(<div class="hero-actions[^"]*">)(.*?)(</div>)#is',
		'$1$2' . $btn . '$3',
		$html,
		1
	);
	return is_string( $replaced ) ? $replaced : $html;
}

/**
 * Print visible hub / stats / FAQ bands. Safe to call from the footer.
 */
function teznevise_wave2b_print_hubs() {
	if ( ! is_page() ) {
		return;
	}
	$path = teznevise_wave2b_request_path();
	if ( '/thesis' === $path ) {
		echo teznevise_wave2b_thesis_hubs_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} elseif ( '/service-statistics' === $path ) {
		echo teznevise_wave2b_stats_hubs_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Inject hub markup when the footer hook did not already print it.
 *
 * @param string $html HTML.
 * @return string
 */
function teznevise_wave2b_inject_hubs_if_missing( $html ) {
	$path = teznevise_wave2b_request_path();
	if ( '/thesis' === $path && false === strpos( $html, 'tz-hub-band' ) ) {
		$block = teznevise_wave2b_thesis_hubs_markup();
		$html  = teznevise_wave2b_insert_before_disclosure( $html, $block );
	}
	if ( '/service-statistics' === $path && false === strpos( $html, 'stats-tools-hub' ) ) {
		$block = teznevise_wave2b_stats_hubs_markup();
		$html  = teznevise_wave2b_insert_before_disclosure( $html, $block );
	}
	return $html;
}

/**
 * Insert a block immediately before leftover disclosure or before </main>.
 *
 * @param string $html  HTML.
 * @param string $block Markup.
 * @return string
 */
function teznevise_wave2b_insert_before_disclosure( $html, $block ) {
	$markers = array( 'tz-classic-more-wrap', 'tz-classic-disclosure', '</main>' );
	foreach ( $markers as $marker ) {
		$pos = strpos( $html, $marker );
		if ( false !== $pos ) {
			if ( '</main>' === $marker ) {
				return substr( $html, 0, $pos ) . $block . substr( $html, $pos );
			}
			$start = strrpos( substr( $html, 0, $pos ), '<' );
			if ( false === $start ) {
				$start = $pos;
			}
			return substr( $html, 0, $start ) . $block . substr( $html, $start );
		}
	}
	return $html . $block;
}

/**
 * Visible /thesis/ hub, trust, and FAQ markup.
 *
 * @return string
 */
function teznevise_wave2b_thesis_hubs_markup() {
	$cards = array(
		array( '/thesis/engineering/', 'فنی و مهندسی' ),
		array( '/thesis/humanities/', 'علوم انسانی' ),
		array( '/thesis/medical-health/', 'علوم پزشکی' ),
		array( '/thesis/pure-science/', 'علوم پایه' ),
		array( '/thesis/art-architecture-media/', 'هنر و معماری' ),
		array( '/thesis/agriculture-natural-resources/', 'کشاورزی' ),
		array( '/thesis/animal-science-veterinary/', 'دامپزشکی' ),
		array( '/thesis/interdisciplinary/', 'بین‌رشته‌ای' ),
		array( '/thesis/humanities/management/', 'مدیریت' ),
		array( '/thesis/phd/', 'مشاوره رساله دکتری' ),
		array( '/thesis/international/', 'مسیر بین‌المللی' ),
		array( '/proposal/', 'مشاوره پروپوزال' ),
		array( '/service-statistics/', 'تحلیل آماری پایان‌نامه' ),
		array( '/price-calculator/', 'برآورد هزینه' ),
	);
	ob_start();
	?>
<section class="section tz-hub-band" aria-labelledby="tz-thesis-roadmap-title">
	<div class="container">
		<h2 id="tz-thesis-roadmap-title">پایان‌نامه کارشناسی ارشد: مسیر شش‌ماهه از تصویب تا دفاع</h2>
		<div class="tz-table-scroll">
			<table class="tz-data-table">
				<thead><tr><th>مرحله</th><th>خروجی</th><th>ادامه مسیر</th></tr></thead>
				<tbody>
					<tr><td>موضوع و پروپوزال</td><td>سؤال و طرح قابل بررسی</td><td><a href="<?php echo esc_url( home_url( '/proposal/' ) ); ?>">مشاوره پروپوزال</a></td></tr>
					<tr><td>فصل‌های ۱ تا ۳</td><td>کلیات، ادبیات و روش</td><td><a href="<?php echo esc_url( home_url( '/thesis/chapter-three/' ) ); ?>">بازبینی فصل روش</a></td></tr>
					<tr><td>تحلیل و فصل ۴</td><td>یافته قابل توضیح</td><td><a href="<?php echo esc_url( home_url( '/service-statistics/' ) ); ?>">تحلیل آماری پایان‌نامه</a></td></tr>
					<tr><td>فصل ۵ و دفاع</td><td>بحث و آمادگی جلسه</td><td><a href="<?php echo esc_url( home_url( '/thesis/chapter-five/' ) ); ?>">بازبینی فصل پنجم</a></td></tr>
				</tbody>
			</table>
		</div>
	</div>
</section>
<section class="section tz-hub-band" aria-labelledby="tz-thesis-fields-title">
	<div class="container">
		<h2 id="tz-thesis-fields-title">مشاوره پایان‌نامه در چه رشته‌هایی؟</h2>
		<div class="tz-hub-grid">
			<?php foreach ( $cards as $card ) : ?>
				<a class="tz-hub-card" href="<?php echo esc_url( home_url( $card[0] ) ); ?>"><span><?php echo esc_html( $card[1] ); ?></span><span aria-hidden="true">←</span></a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<section class="section tz-hub-band" aria-labelledby="tz-thesis-price-title">
	<div class="container">
		<h2 id="tz-thesis-price-title">هزینه مشاوره انجام پایان‌نامه چگونه تعیین می‌شود؟</h2>
		<div class="tz-table-scroll">
			<table class="tz-data-table">
				<thead><tr><th>عامل</th><th>اثر بر برآورد</th></tr></thead>
				<tbody>
					<tr><td>مقطع و رشته</td><td>عمق روش و حجم بازبینی فرق می‌کند</td></tr>
					<tr><td>مرحله فعلی</td><td>شروع از صفر یا ادامه کار موجود</td></tr>
					<tr><td>پیچیدگی آماری</td><td>نوع داده و مدل تحلیل</td></tr>
				</tbody>
			</table>
		</div>
		<p><a class="tz-hub-card" href="<?php echo esc_url( home_url( '/price-calculator/' ) ); ?>"><span>برآورد هزینه</span><span aria-hidden="true">←</span></a></p>
		<p><a class="tz-hub-card" href="<?php echo esc_url( home_url( '/service-statistics/' ) ); ?>"><span>خدمت مجاز مکمل: تحلیل آماری</span><span aria-hidden="true">←</span></a></p>
	</div>
</section>
<section class="section tz-trust-band">
	<div class="container">
		<div class="tz-callout-boundary">
			<strong>مرز خدمات تزنویسه</strong>
			<p>تزنویسه مشاوره، روش‌شناسی، تحلیل و بازبینی می‌دهد. تولید اثر دانشگاهی، تضمین نمره یا تصویب، و داده ساختگی در این چارچوب نیست. مسئولیت ارائه با پژوهشگر است.</p>
		</div>
		<p><a class="tz-case-card" href="<?php echo esc_url( home_url( '/case-studies/' ) ); ?>">نمونه‌مسیرهای منتشرشده در مطالعات موردی</a></p>
	</div>
</section>
	<?php
	echo teznevise_wave2b_faq_markup( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		'tz-thesis-faq-title',
		'پرسش‌های متداول مشاوره پایان‌نامه',
		teznevise_wave2b_thesis_faqs()
	);
	return (string) ob_get_clean();
}

/**
 * Visible /service-statistics/ decision, deliverable, tool, and FAQ markup.
 *
 * @return string
 */
function teznevise_wave2b_stats_hubs_markup() {
	$tools = array(
		array( '/online-calculation-tools/cronbachs-alpha-calculator/', 'آلفای کرونباخ' ),
		array( '/online-calculation-tools/sample-size-calculator/', 'حجم نمونه و جدول مورگان' ),
		array( '/online-calculation-tools/regression-calculator/', 'رگرسیون' ),
		array( '/online-calculation-tools/t-test-calculator/', 'آزمون t' ),
		array( '/online-calculation-tools/anova-calculator/', 'ANOVA' ),
		array( '/online-calculation-tools/pearson-correlation-calculator/', 'همبستگی پیرسون' ),
		array( '/online-calculation-tools/mann-whitney-calculator/', 'مان-ویتنی' ),
	);
	$deliverables = array(
		'گزارش پاک‌سازی داده و کدبوک',
		'بررسی مفروضات همان روش (نرمال بودن در صورت نیاز، همگنی واریانس)',
		'خروجی خام به‌همراه syntax یا فایل قابل بازتولید',
		'جدول‌های آماده گزارش به سبک APA',
		'یادداشت تفسیر برای جلسه دفاع',
	);
	ob_start();
	?>
<section class="section tz-hub-band" aria-labelledby="tz-stats-decision-title">
	<div class="container">
		<h2 id="tz-stats-decision-title">کدام آزمون و نرم‌افزار برای داده‌های شما مناسب است؟</h2>
		<div class="tz-table-scroll">
			<table class="tz-data-table">
				<thead><tr><th>نوع فرضیه</th><th>مسیر رایج</th><th>نرم‌افزار</th></tr></thead>
				<tbody>
					<tr><td>مقایسه گروه</td><td>t، ANOVA، یا معادل ناپارامتری</td><td>SPSS / R</td></tr>
					<tr><td>همبستگی و پیش‌بینی</td><td>پیرسون، اسپیرمن، رگرسیون</td><td>SPSS / R / Python</td></tr>
					<tr><td>مدل معادلات و میانجی</td><td>SEM یا PLS-SEM</td><td>AMOS / SmartPLS</td></tr>
					<tr><td>داده رتبه‌ای یا غیرنرمال</td><td>مان-ویتنی، ویلکاکسون، کروسکال</td><td>SPSS / R</td></tr>
				</tbody>
			</table>
		</div>
	</div>
</section>
<section class="section tz-hub-band" aria-labelledby="tz-stats-deliver-title">
	<div class="container">
		<h2 id="tz-stats-deliver-title">تحویل‌دادنی‌های تحلیل آماری تزنویسه</h2>
		<ul class="tz-deliverables-grid">
			<?php foreach ( $deliverables as $item ) : ?>
				<li><?php echo esc_html( $item ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<section class="section tz-hub-band" id="stats-tools-hub" aria-labelledby="tz-stats-tools-title">
	<div class="container">
		<h2 id="tz-stats-tools-title">ابزارهای رایگان آمار آنلاین تزنویسه</h2>
		<div class="tz-hub-grid">
			<?php foreach ( $tools as $tool ) : ?>
				<a class="tz-hub-card" href="<?php echo esc_url( home_url( $tool[0] ) ); ?>"><span><?php echo esc_html( $tool[1] ); ?></span><span aria-hidden="true">←</span></a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<section class="section tz-trust-band">
	<div class="container">
		<div class="tz-callout-boundary">
			<strong>خروجی قابل بازتولید</strong>
			<p>تحلیل آماری زیر تبصره ۵ خدمات مجاز است. تمرکز روی فایل داده، syntax و تفسیر قابل دفاع است. نتیجه آماری تضمین نمی‌شود و داده ساختگی تولید نمی‌شود.</p>
		</div>
		<p><a class="tz-case-card" href="<?php echo esc_url( home_url( '/case-studies/' ) ); ?>">مطالعات موردی</a>
		<a class="tz-case-card" href="<?php echo esc_url( home_url( '/price-calculator/' ) ); ?>">برآورد هزینه</a></p>
	</div>
</section>
	<?php
	echo teznevise_wave2b_faq_markup( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		'tz-stats-faq-title',
		'پرسش‌های متداول تحلیل آماری',
		teznevise_wave2b_stats_faqs()
	);
	return (string) ob_get_clean();
}

/**
 * FAQ accordion markup and schema collection.
 *
 * @param string $heading_id Heading id.
 * @param string $title      Heading text.
 * @param array  $pairs      FAQ pairs.
 * @return string
 */
function teznevise_wave2b_faq_markup( $heading_id, $title, $pairs ) {
	ob_start();
	echo '<section class="section tz-faq-band" aria-labelledby="' . esc_attr( $heading_id ) . '"><div class="container">';
	echo '<h2 id="' . esc_attr( $heading_id ) . '">' . esc_html( $title ) . '</h2>';
	echo '<ul class="faq-list">';
	$i = 0;
	foreach ( $pairs as $pair ) {
		++$i;
		if ( function_exists( 'teznevise_faq_collect' ) ) {
			teznevise_faq_collect( $pair['q'], $pair['a'] );
		}
		echo '<li class="faq-card faq-item">';
		echo '<button type="button" class="faq-q" aria-expanded="false"><span class="faq-q__text">' . esc_html( $pair['q'] ) . '</span></button>';
		echo '<div class="faq-a"><p>' . esc_html( $pair['a'] ) . '</p></div>';
		echo '</li>';
	}
	echo '</ul></div></section>';
	return (string) ob_get_clean();
}

/**
 * Thesis FAQ pairs. Consulting-only; no invented ratings.
 *
 * @return array<int,array{q:string,a:string}>
 */
function teznevise_wave2b_thesis_faqs() {
	return array(
		array( 'q' => 'هزینه مشاوره پایان‌نامه چگونه برآورد می‌شود؟', 'a' => 'برآورد به مقطع، رشته، مرحله فعلی، نوع داده و حجم بازبینی بستگی دارد. عدد ثابت قبل از دیدن وضعیت پروژه اعلام نمی‌شود.' ),
		array( 'q' => 'مدت‌زمان مشاوره چقدر است؟', 'a' => 'زمان واحدی برای همه پروژه‌ها نیست. مرحله کار، دسترسی به داده و سرعت بازخورد استاد روی برنامه اثر دارد.' ),
		array( 'q' => 'آیا اطلاعات پژوهش محرمانه می‌ماند؟', 'a' => 'بله. فایل و هویت متقاضی فقط برای همان درخواست استفاده می‌شود.' ),
		array( 'q' => 'آیا مشاوره آنلاین انجام می‌شود؟', 'a' => 'بله. بررسی فایل، جلسه و بازخورد می‌تواند آنلاین باشد.' ),
		array( 'q' => 'چه رشته‌هایی پوشش داده می‌شود؟', 'a' => 'مسیر مشاوره برای رشته‌های فنی، انسانی، پزشکی، پایه، هنر، کشاورزی، دامپزشکی و میان‌رشته‌ای تعریف شده است.' ),
		array( 'q' => 'آیا می‌توان فقط برای یک فصل کمک گرفت؟', 'a' => 'بله. دامنه همکاری می‌تواند به همان مرحله‌ای محدود شود که الان مسئله دارد.' ),
		array( 'q' => 'همانندجویی چگونه بررسی می‌شود؟', 'a' => 'بازبینی روی منبع قابل ردیابی و گزارش شباهت است. کاهش قطعی درصد همانندی تضمین نمی‌شود.' ),
		array( 'q' => 'آیا پایان‌نامه را برایم می‌نویسید؟', 'a' => 'خیر. تزنویسه مشاوره و بازبینی می‌دهد. نوشتن و دفاع اثر با خود پژوهشگر است.' ),
	);
}

/**
 * Statistics FAQ pairs.
 *
 * @return array<int,array{q:string,a:string}>
 */
function teznevise_wave2b_stats_faqs() {
	return array(
		array( 'q' => 'آیا قبل از تحلیل باید همه متغیرها نرمال باشند؟', 'a' => 'خیر. مفروضات به همان روش انتخاب‌شده بستگی دارد.' ),
		array( 'q' => 'خروجی قابل بازتولید شامل چیست؟', 'a' => 'نسخه داده، منطق آزمون، بررسی مفروضات، جدول لازم، و syntax یا کد در تحلیل‌های قابل ثبت.' ),
		array( 'q' => 'محرمانگی فایل داده چگونه است؟', 'a' => 'فایل داده فقط برای همان تحلیل استفاده می‌شود و اطلاعات هویتی غیرضروری لازم نیست.' ),
		array( 'q' => 'آیا برای دفاع سؤال‌های آماری آماده می‌شوم؟', 'a' => 'تفسیر خروجی و محدودیت روش توضیح داده می‌شود تا پژوهشگر بتواند تصمیم‌ها را دفاع کند.' ),
		array( 'q' => 'زمان انجام تحلیل چقدر است؟', 'a' => 'به کیفیت داده، تعداد فرضیه‌ها و نوع مدل بستگی دارد و پس از بررسی فایل اعلام می‌شود.' ),
		array( 'q' => 'کدام نرم‌افزار برای پایان‌نامه بهتر است؟', 'a' => 'نرم‌افزار بعد از سؤال پژوهش و نوع داده انتخاب می‌شود؛ SPSS، R، SmartPLS یا AMOS هر کدام جای خود را دارند.' ),
	);
}

/**
 * Contextual links on priority tool and blog URLs.
 *
 * @param string $html HTML.
 * @return string
 */
function teznevise_wave2b_inject_context_links( $html ) {
	if ( false !== strpos( $html, 'tz-wave2b-context' ) ) {
		return $html;
	}
	$path = teznevise_wave2b_request_path();
	$map  = array(
		'/online-calculation-tools/cronbachs-alpha-calculator' => array( '/thesis/', 'مشاوره روش‌شناسی پایان‌نامه' ),
		'/online-calculation-tools/sample-size-calculator'     => array( '/proposal/', 'طراحی روش نمونه‌گیری در پروپوزال' ),
		'/online-calculation-tools/regression-calculator'      => array( '/thesis/', 'راهنمایی تحلیل داده‌های پایان‌نامه' ),
		'/online-calculation-tools/t-test-calculator'          => array( '/thesis/', 'همراهی علمی در پایان‌نامه‌های کمّی' ),
		'/online-calculation-tools/anova-calculator'           => array( '/thesis/', 'مشاوره تحلیل و گزارش یافته‌های پایان‌نامه' ),
		'/online-calculation-tools/chi-square-calculator'      => array( '/thesis/', 'راهنمای مسیر پژوهش کارشناسی ارشد' ),
		'/online-calculation-tools/descriptive-statistics-calculator' => array( '/thesis/', 'آموزش گزارش آمار توصیفی در پایان‌نامه' ),
		'/online-calculation-tools/mann-whitney-calculator'    => array( '/thesis/', 'مشاوره پژوهش‌های ناپارامتریک' ),
		'/online-calculation-tools/wilcoxon-calculator'        => array( '/thesis/', 'مشاوره طراحی پژوهش پیش‌آزمون و پس‌آزمون' ),
		'/online-calculation-tools/content-validity-calculator' => array( '/proposal/quantitative/', 'مشاوره پروپوزال کمّی و طراحی ابزار' ),
		'/thesis-order-preparation-checklist'                  => array( '/service-statistics/', 'مشاوره تحلیل آماری پایان‌نامه' ),
		'/how-to-write-thesis-full-roadmap'                    => array( '/service-statistics/', 'راهنمایی در تحلیل و گزارش یافته‌ها' ),
		'/research-abc'                                        => array( '/proposal/', 'مشاوره نگارش پروپوزال' ),
		'/how-to-write-first-chapter-thesis'                   => array( '/proposal/', 'تبدیل پروپوزال مصوب به فصل اول' ),
		'/prove-thesis-innovation'                             => array( '/proposal/', 'نوشتن بخش نوآوری در پروپوزال' ),
		'/rahnamay-tadvin-propozal-arshad-doktori'             => array( '/online-calculation-tools/sample-size-calculator/', 'تعیین حجم نمونه' ),
		'/research-gap-types'                                  => array( '/proposal/', 'آموزش تدوین پروپوزال' ),
		'/how-to-write-introduction'                           => array( '/proposal/', 'ساختار پروپوزال ارشد و دکتری' ),
		'/ai-topic-brainstorming'                              => array( '/proposal/', 'از ایده تا پروپوزال' ),
	);
	if ( ! isset( $map[ $path ] ) ) {
		return $html;
	}
	$target = $map[ $path ];
	$block  = '<p class="tz-wave2b-context"><a href="' . esc_url( home_url( $target[0] ) ) . '">' . esc_html( $target[1] ) . '</a></p>';
	return teznevise_wave2b_insert_before_disclosure( $html, $block );
}

/**
 * Put a compact Morgan table on the sample-size calculator when missing.
 *
 * @param string $html HTML.
 * @return string
 */
function teznevise_wave2b_inject_morgan_table( $html ) {
	if ( '/online-calculation-tools/sample-size-calculator' !== teznevise_wave2b_request_path() ) {
		return $html;
	}
	if ( false !== strpos( $html, 'tz-morgan-table' ) ) {
		return $html;
	}
	$rows = array(
		array( '۵۰', '۴۴' ),
		array( '۱۰۰', '۸۰' ),
		array( '۲۰۰', '۱۳۲' ),
		array( '۳۰۰', '۱۶۹' ),
		array( '۵۰۰', '۲۱۷' ),
		array( '۱۰۰۰', '۲۷۸' ),
	);
	$out  = '<section class="section tz-hub-band tz-morgan-table"><div class="container"><h2>جدول مورگان برای محاسبه حجم نمونه</h2><div class="tz-table-scroll"><table class="tz-data-table"><thead><tr><th>حجم جامعه</th><th>نمونه پیشنهادی</th></tr></thead><tbody>';
	foreach ( $rows as $row ) {
		$out .= '<tr><td>' . esc_html( $row[0] ) . '</td><td>' . esc_html( $row[1] ) . '</td></tr>';
	}
	$out .= '</tbody></table></div><p>برای دانلود جدول کامل و محاسبه کوکران از همین ابزار استفاده کنید.</p></div></section>';
	$pos  = strpos( $html, '<main' );
	if ( false === $pos ) {
		return $html . $out;
	}
	$end = strpos( $html, '>', $pos );
	if ( false === $end ) {
		return $html;
	}
	return substr( $html, 0, $end + 1 ) . $out . substr( $html, $end + 1 );
}

/**
 * Start a full-page buffer so DB-rendered links can be rewritten.
 */
function teznevise_wave2b_buffer_start() {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	ob_start( 'teznevise_wave2b_rewrite_html' );
}
add_action( 'template_redirect', 'teznevise_wave2b_buffer_start', 1 );

/**
 * Add /service-statistics/ to Persian desktop and mobile menus when absent.
 *
 * @param string   $items Menu HTML.
 * @param stdClass $args  Menu args.
 * @return string
 */
function teznevise_wave2b_nav_items( $items, $args ) {
	$location = isset( $args->theme_location ) ? (string) $args->theme_location : '';
	if ( ! in_array( $location, array( 'primary', 'mobile' ), true ) ) {
		return $items;
	}
	if ( false !== strpos( $items, '/service-statistics/' ) ) {
		return $items;
	}
	$items .= '<li class="menu-item menu-item-type-custom tz-nav-statistics"><a class="nav-link" href="' . esc_url( home_url( '/service-statistics/' ) ) . '">تحلیل آماری پایان‌نامه</a></li>';
	return $items;
}
add_filter( 'wp_nav_menu_items', 'teznevise_wave2b_nav_items', 20, 2 );

/**
 * Sprint title overrides. Rank Math / Yoast still print the tag; these filters replace the string.
 *
 * @return array<string,array{title:string,desc:string}>
 */
function teznevise_wave2b_seo_map() {
	return array(
		'/'                                                      => array(
			'title' => 'تزنویسه | مشاوره پایان‌نامه، پروپوزال و ابزار آماری آنلاین',
			'desc'  => 'مشاوره و راهنمای پایان‌نامه و پروپوزال ارشد و دکتری، تحلیل آماری و ده‌ها ابزار رایگان مثل آلفای کرونباخ و جدول مورگان؛ از ایده تا دفاع.',
		),
		'/thesis'                                                => array(
			'title' => 'مشاوره و راهنمای انجام پایان‌نامه ارشد و دکتری | تزنویسه',
			'desc'  => 'مشاوره انجام پایان‌نامه ارشد و دکتری: انتخاب موضوع، پروپوزال، روش تحقیق، تحلیل آماری و آمادگی دفاع. هزینه را بر اساس مرحله‌ی کارت ببین و شروع کن.',
		),
		'/proposal'                                              => array(
			'title' => 'مشاوره پروپوزال ارشد و دکتری | بیان مسئله تا روش تحقیق',
			'desc'  => 'مشاوره و بازبینی پروپوزال ارشد و دکتری: انتخاب موضوع، بیان مسئله، فرضیه‌ها و روش تحقیق، مطابق فرم دانشگاهت. قبل از ارسال به استاد راهنما چک کن.',
		),
		'/service-statistics'                                    => array(
			'title' => 'تحلیل آماری پایان‌نامه با SPSS و SmartPLS | تزنویسه',
			'desc'  => 'انجام تحلیل آماری پایان‌نامه ارشد و دکتری با SPSS، SmartPLS، R و AMOS: آزمون فرضیه‌ها، تفسیر خروجی‌ها و فایل قابل بازتولید برای دفاع، همراه برآورد هزینه.',
		),
		'/thesis/phd'                                            => array(
			'title' => 'مشاوره رساله دکتری | طراحی پژوهش، سهم علمی و دفاع',
			'desc'  => 'مشاوره رساله دکتری در تمام رشته‌ها: شناسایی شکاف علمی، طراحی مدل و روش‌شناسی پیشرفته، تحلیل داده‌ها و آمادگی دفاع و استخراج مقاله، با مشاور هم‌رشته.',
		),
		'/service-article'                                       => array(
			'title' => 'مشاوره نگارش و چاپ مقاله علمی و ISI | تزنویسه',
			'desc'  => 'مشاوره نگارش، بازبینی و ارسال مقاله علمی و ISI. نویسنده اثر خود پژوهشگر است.',
		),
		'/thesis/chapter-one'                                    => array(
			'title' => 'راهنما و بازبینی فصل اول پایان‌نامه | تزنویسه',
			'desc'  => 'مشاوره و بازبینی فصل اول پایان‌نامه: بیان مسئله، اهداف و سؤال‌ها.',
		),
		'/thesis/chapter-two'                                    => array(
			'title' => 'راهنما و بازبینی فصل دوم پایان‌نامه | تزنویسه',
			'desc'  => 'مشاوره و بازبینی فصل دوم پایان‌نامه: ادبیات و شکاف پژوهش.',
		),
		'/thesis/chapter-three'                                  => array(
			'title' => 'راهنما و بازبینی فصل سوم پایان‌نامه | تزنویسه',
			'desc'  => 'مشاوره و بازبینی فصل سوم پایان‌نامه: روش، نمونه و ابزار.',
		),
		'/thesis/chapter-four'                                   => array(
			'title' => 'راهنما و بازبینی فصل چهارم پایان‌نامه | تزنویسه',
			'desc'  => 'مشاوره و بازبینی فصل چهارم پایان‌نامه: گزارش یافته و جای جدول‌ها.',
		),
		'/thesis/chapter-five'                                   => array(
			'title' => 'راهنما و بازبینی فصل پنجم پایان‌نامه | تزنویسه',
			'desc'  => 'مشاوره و بازبینی فصل پنجم پایان‌نامه: بحث، محدودیت و پیشنهاد.',
		),
		'/en/blog/how-long-should-a-thesis-be'                   => array(
			'title' => 'Thesis Length: Master’s 15–25k Words, PhD 50–80k',
			'desc'  => 'Most master’s theses are 15,000–25,000 words and many PhD theses are 50,000–80,000. Check your university rule before you write.',
		),
		'/en/blog/how-to-write-thesis-step-by-step'              => array(
			'title' => 'Write a Thesis in 7 Steps: Topic to Defence',
			'desc'  => 'A 7-step thesis path: topic, proposal, literature, method, analysis, revision, and defence, with the decision each step must lock.',
		),
		'/en/blog/how-many-chapters-in-a-thesis'                 => array(
			'title' => 'How Many Chapters in a Thesis? Usually Five',
			'desc'  => 'Most Iranian master’s theses use five chapters. See what each chapter must contain and when a university asks for a different structure.',
		),
		'/en/blog/how-to-write-research-proposal'                => array(
			'title' => 'Research Proposal: Problem, Method, Timeline',
			'desc'  => 'Write a thesis proposal with a clear problem, questions, method, feasibility, ethics, and timeline before faculty review.',
		),
		'/online-calculation-tools/sample-size-calculator'       => array(
			'title' => 'جدول مورگان آنلاین | محاسبه حجم نمونه کوکران',
			'desc'  => 'جدول مورگان و محاسبه حجم نمونه با کوکران برای پایان‌نامه. عدد جامعه را وارد کنید و نمونه پیشنهادی را ببینید.',
		),
		'/download/payame-noor-mashhad-graduate-forms'           => array(
			'title' => 'دانلود رایگان فرم پیام نور مشهد | Word و PDF',
			'desc'  => 'دانلود رایگان فرم‌های تحصیلات تکمیلی دانشگاه پیام نور مشهد به‌صورت Word و PDF، با لینک فایل در بالای صفحه.',
		),
	);
}

/**
 * Lookup SEO override for the current path.
 *
 * @return array{title:string,desc:string}|null
 */
function teznevise_wave2b_current_seo() {
	$path = teznevise_wave2b_request_path();
	if ( '' === $path ) {
		$path = '/';
	}
	$map = teznevise_wave2b_seo_map();
	return isset( $map[ $path ] ) ? $map[ $path ] : null;
}

/**
 * Filter document title.
 *
 * @param string $title Title.
 * @return string
 */
function teznevise_wave2b_filter_title( $title ) {
	$row = teznevise_wave2b_current_seo();
	return $row ? $row['title'] : $title;
}
add_filter( 'pre_get_document_title', 'teznevise_wave2b_filter_title', 30 );
add_filter( 'wpseo_title', 'teznevise_wave2b_filter_title', 30 );
add_filter( 'rank_math/frontend/title', 'teznevise_wave2b_filter_title', 30 );

/**
 * Filter meta description.
 *
 * @param string $desc Description.
 * @return string
 */
function teznevise_wave2b_filter_desc( $desc ) {
	$row = teznevise_wave2b_current_seo();
	return $row ? $row['desc'] : $desc;
}
add_filter( 'wpseo_metadesc', 'teznevise_wave2b_filter_desc', 30 );
add_filter( 'rank_math/frontend/description', 'teznevise_wave2b_filter_desc', 30 );

/**
 * Strip done-for-you chapter claims from public copy.
 *
 * @param string $text Text.
 * @return string
 */
function teznevise_wave2b_legal_phrases( $text ) {
	if ( ! is_string( $text ) || '' === $text ) {
		return $text;
	}
	$pairs = array(
		'تیم تزنویسه تدوین می‌کند' => 'با بازخورد مشاور، فصل را خودت دقیق و قابل دفاع می‌نویسی',
		'تیم تزنویسه تدوین می کند' => 'با بازخورد مشاور، فصل را خودت دقیق و قابل دفاع می‌نویسی',
		'خدمات انجام فصل'          => 'مشاوره و بازبینی فصل',
		'انجام رساله دکتری'        => 'مشاوره رساله دکتری',
	);
	return str_replace( array_keys( $pairs ), array_values( $pairs ), $text );
}
add_filter( 'the_content', 'teznevise_wave2b_legal_phrases', 12 );
add_filter( 'the_title', 'teznevise_wave2b_legal_phrases', 12 );

/**
 * Enqueue the sprint stylesheet after the runtime bundle so v2 and legacy both receive it.
 */
function teznevise_wave2b_enqueue_css() {
	if ( is_admin() ) {
		return;
	}
	$rel = '/assets/css/hotfix-212.css';
	if ( ! is_readable( TEZNEVISE_DIR . $rel ) ) {
		return;
	}
	wp_enqueue_style(
		'teznevise-wave2b',
		TEZNEVISE_URI . $rel,
		array(),
		TEZNEVISE_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'teznevise_wave2b_enqueue_css', 140 );
