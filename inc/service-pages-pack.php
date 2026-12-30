<?php
/**
 * Virtual landings for /service-editing/, /service-formatting/, and /service-translation/.
 *
 * These slugs currently 404 because no WordPress page exists. This pack serves
 * them from the theme without writing to the database.
 *
 * @package Teznevise
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Catalog of the three missing service pages.
 *
 * @return array<string, array<string, mixed>>
 */
function teznevise_service_pages_pack() {
	static $pages = null;
	if ( null !== $pages ) {
		return $pages;
	}
	$org = array(
		'@type' => 'Organization',
		'@id'   => 'https://teznevise.ir/#organization',
		'name'  => 'تزنویسه',
		'url'   => 'https://teznevise.ir/',
	);

	$catalog = array(
		'service-editing'     => array(
			'slug'        => 'service-editing',
			'path'        => '/service-editing/',
			'title'       => 'ویرایش علمی و نگارشی پایان نامه و مقاله | تزنویسه',
			'meta'        => 'ویرایش علمی و نگارشی پایان نامه و مقاله: انسجام فصل ها، منطق استدلال، ارجاع دهی و روان شدن متن، با حفظ سبک نویسنده و بازخورد روشن برای هر اصلاح.',
			'h1'          => 'ویرایش علمی و نگارشی پایان نامه و مقاله',
			'intro'       => 'پایان نامه را نوشته اید، اما استاد راهنما فایل را با حاشیه های پر از علامت برمی گرداند: «این جمله یعنی چه؟»، «ارتباط این پاراگراف با بخش قبل کجاست؟»، «منبع این ادعا کجاست؟». خیلی وقت ها مشکل از خود پژوهش نیست؛ متن، منطق پژوهش را آن طور که باید نشان نمی دهد. ویرایش علمی و نگارشی روی همین فاصله کار می کند.',
			'sections'    => array(
				array(
					'h2'    => 'ویرایش علمی با ویرایش نگارشی چه فرقی دارد؟',
					'paras' => array( 'این دو لایه جدا هستند و بهتر است به همین ترتیب انجام شوند.' ),
					'h3s'   => array(
						array(
							'h3'    => 'ویرایش علمی',
							'paras' => array( 'ویرایش علمی به محتوای پژوهش نگاه می کند:' ),
							'ul'    => array(
								'آیا بیان مسئله به سوال ها و اهداف وصل می شود؟',
								'آیا فصل دوم فقط فهرست مقاله هاست یا پیشینه را مقایسه و جمع بندی می کند؟',
								'آیا روش توضیح داده شده واقعاً همان روشی است که اجرا شده؟',
								'آیا تفسیر یافته ها از داده فراتر نمی رود؟',
								'آیا نتیجه گیری به سوال های فصل اول پاسخ می دهد؟',
							),
						),
						array(
							'h3'    => 'ویرایش نگارشی',
							'paras' => array( 'ویرایش نگارشی به زبان و صورت متن نگاه می کند:' ),
							'ul'    => array(
								'جمله های طولانی و مبهم',
								'تکرار، واژه های محاوره ای و ناهماهنگی زمان فعل',
								'غلط های املایی، نشانه گذاری و فاصله گذاری',
								'ناهماهنگی در نوشتن اصطلاح ها، نام متغیرها و مخفف ها',
							),
						),
					),
					'paras_after' => array( 'اگر ساختار فصلی ایراد داشته باشد، ویرایش نگارشی پیش از آن باید دوباره انجام شود؛ پس بازبینی از لایه علمی شروع می شود.' ),
				),
				array(
					'h2'    => 'چرا داور روی متن حساس می شود؟',
					'paras' => array( 'داور معمولاً زمان محدودی دارد و متن را با چند سوال می خواند: مسئله چیست، چرا مهم است، چطور بررسی شد و چه نتیجه ای به دست آمد. اگر پاسخ این سوال ها در متن پنهان باشد، داور سخت گیرتر می شود. موارد زیر بیشتر به چشم می آیند:' ),
					'ul'    => array(
						'ادعاهایی که منبع ندارند یا منبع آن ها با ادعا همخوان نیست.',
						'پاراگراف هایی که با موضوع تازه شروع می شوند و به بخش قبلی ربط داده نشده اند.',
						'استفاده از چند معادل مختلف برای یک مفهوم تخصصی در فصل های مختلف.',
						'جدول ها و نمودارهایی که در متن توضیح داده نشده اند.',
					),
				),
				array(
					'h2'    => 'چه بخش هایی ویرایش می شوند؟',
					'paras' => array( 'ویرایش می تواند کل پایان نامه یا فقط یک بخش باشد:' ),
					'table' => array(
						'headers' => array( 'بخش', 'تمرکز ویرایش' ),
						'rows'    => array(
							array( 'پروپوزال و [پروپوزال دکتری](/proposal/phd/)', 'روشنی مسئله، هماهنگی اهداف، سوال ها و روش' ),
							array( '[فصل اول](/thesis/chapter-one/)', 'بیان مسئله، اهمیت، اهداف و تعریف متغیرها' ),
							array( '[فصل دوم](/thesis/chapter-two/)', 'پیوند پیشینه با سوال پژوهش و شیوه ارجاع' ),
							array( '[فصل سوم](/thesis/chapter-three/)', 'دقت و کامل بودن شرح روش، جامعه، نمونه و ابزار' ),
							array( '[فصل چهارم](/thesis/chapter-four/)', 'گزارش روشن یافته ها و توضیح جدول ها' ),
							array( '[فصل پنجم](/thesis/chapter-five/)', 'تفسیر، مقایسه با پیشینه و نتیجه گیری' ),
							array( 'چکیده و مقاله', 'فشردگی، ترتیب منطقی و یکدستی اصطلاح ها' ),
						),
					),
					'paras_after' => array( 'اگر هنوز در مرحله طراحی پژوهش هستید، ابتدا [مشاوره و بازبینی پروپوزال](/proposal/) را ببینید؛ اصلاح مسئله و روش پیش از ویرایش متن، از بازنویسی های بعدی جلوگیری می کند.' ),
				),
				array(
					'h2'    => 'هماهنگی اصطلاحات تخصصی',
					'paras' => array( 'یکی از ایرادهای کمتر دیده شده، ناهماهنگی اصطلاح هاست. مثلاً یک مفهوم در فصل اول با یک معادل فارسی، در فصل دوم با معادل دیگر و در فصل چهارم با واژه انگلیسی آمده است. برای خواننده معلوم نیست این ها یک مفهوم هستند یا چند مفهوم. در ویرایش، اصطلاح های کلیدی در کل متن یکدست می شوند و شکل رایج در منابع فارسی رشته به کار می رود.' ),
				),
				array(
					'h2'    => 'روند ویرایش چگونه است؟',
					'ol'    => array(
						'**ارسال فایل:** فایل Word به همراه شیوه نامه دانشگاه (اگر دارید) و اصلاحات استاد راهنما را بفرستید.',
						'**بررسی اولیه:** مشخص می شود فایل بیشتر به ویرایش علمی نیاز دارد یا نگارشی، و دامنه کار تعیین می شود.',
						'**ویرایش:** تغییرات با Track Changes ثبت می شوند تا ببینید چه چیزی و چرا تغییر کرده است.',
						'**توضیح بازخورد:** موارد مهم، مثل ایرادهای ساختاری یا منبع های ناقص، در یادداشت جداگانه توضیح داده می شوند.',
						'**بازبینی نهایی توسط شما:** متن شماست و تصمیم نهایی درباره هر تغییر با خود شماست.',
					),
					'paras_after' => array( 'مسئولیت علمی پژوهش و محتوای نهایی با نویسنده می ماند.' ),
				),
				array(
					'h2'    => 'ویرایش مقاله',
					'paras' => array( 'در ویرایش مقاله، ترتیب بخش ها، پیوند مقدمه با بحث، یکدستی اصطلاح ها و هماهنگی چکیده با متن اصلی بررسی می شود. اگر متن ترجمه شده است، هماهنگی زبانی آن هم اهمیت دارد؛ [ترجمه تخصصی پایان نامه، چکیده و مقاله](/service-translation/) را ببینید.' ),
				),
				array(
					'h2'    => 'هزینه ویرایش چگونه تعیین می شود؟',
					'paras' => array( 'هزینه به حجم متن، زبان (فارسی یا انگلیسی)، میزان نیاز به ویرایش علمی یا فقط نگارشی، رشته و مهلت شما بستگی دارد. برای برآورد اولیه می توانید از [محاسبه گر هزینه](/price-calculator/) استفاده کنید یا فایل خود را برای بررسی بفرستید.' ),
				),
				array(
					'h2'    => 'قدم بعدی در مسیر پژوهش',
					'paras' => array( 'اگر مشکل از ساختار یا روش پژوهش است، کل مسیر را مرور کنید: [مشاوره و راهنمای پایان نامه ارشد و دکتری](/thesis/) نقطه شروع مناسبی است. برای رساله، [مشاوره رساله دکتری](/thesis/phd/) روی سهم علمی و انسجام فصل ها تمرکز دارد.' ),
				),
			),
			'faq_heading' => 'سوالات متداول ویرایش پایان نامه و مقاله',
			'faqs'        => array(
				array(
					'q' => 'ویرایش پایان نامه باعث تغییر معنای متن من می شود؟',
					'a' => 'هدف ویرایش روشن تر کردن منظور شماست، نه تغییر آن. تغییرات با Track Changes ثبت می شوند و اگر تغییری با منظور شما فرق داشته باشد، می توانید آن را برگردانید.',
				),
				array(
					'q' => 'استاد راهنما اصلاحات زیادی داده است؛ ویرایش کمک می کند؟',
					'a' => 'بله، به شرط اینکه نوع اصلاح مشخص شود. اصلاح های مربوط به روش یا داده باید پیش از ویرایش متن حل شوند؛ در بررسی اولیه این موارد جدا می شوند.',
				),
				array(
					'q' => 'می توانم فقط چکیده یا یک فصل را برای ویرایش بفرستم؟',
					'a' => 'بله. ویرایش می تواند فقط برای یک فصل، چکیده یا مقاله باشد.',
				),
				array(
					'q' => 'فایل من محرمانه می ماند؟',
					'a' => 'فایل و اطلاعات پروژه فقط برای بررسی و ارائه خدمات ویرایش استفاده می شود.',
				),
			),
			'cta_text'    => 'فایل خود را برای برآورد ویرایش بفرستید',
			'cta_url'     => '/contact-us/',
			'schema'      => array(
				'@context' => 'https://schema.org',
				'@graph'   => array(
					array(
						'@type'             => 'Service',
						'@id'               => 'https://teznevise.ir/service-editing/#service',
						'name'              => 'ویرایش علمی و نگارشی پایان نامه و مقاله',
						'serviceType'       => 'ویرایش علمی و نگارشی',
						'url'               => 'https://teznevise.ir/service-editing/',
						'description'       => 'ویرایش علمی و نگارشی پایان نامه و مقاله: انسجام فصل ها، منطق استدلال، ارجاع دهی و روان شدن متن، با حفظ سبک نویسنده.',
						'provider'          => $org,
						'areaServed'        => 'IR',
						'availableLanguage' => array( 'fa', 'en' ),
					),
					array(
						'@type'      => 'FAQPage',
						'@id'        => 'https://teznevise.ir/service-editing/#faq',
						'mainEntity' => array(
							array(
								'@type'          => 'Question',
								'name'           => 'ویرایش پایان نامه باعث تغییر معنای متن من می شود؟',
								'acceptedAnswer' => array(
									'@type' => 'Answer',
									'text'  => 'هدف ویرایش روشن تر کردن منظور شماست، نه تغییر آن. تغییرات با Track Changes ثبت می شوند و اگر تغییری با منظور شما فرق داشته باشد، می توانید آن را برگردانید.',
								),
							),
							array(
								'@type'          => 'Question',
								'name'           => 'استاد راهنما اصلاحات زیادی داده است؛ ویرایش کمک می کند؟',
								'acceptedAnswer' => array(
									'@type' => 'Answer',
									'text'  => 'بله، به شرط اینکه نوع اصلاح مشخص شود. اصلاح های مربوط به روش یا داده باید پیش از ویرایش متن حل شوند؛ در بررسی اولیه این موارد جدا می شوند.',
								),
							),
							array(
								'@type'          => 'Question',
								'name'           => 'می توانم فقط چکیده یا یک فصل را برای ویرایش بفرستم؟',
								'acceptedAnswer' => array(
									'@type' => 'Answer',
									'text'  => 'بله. ویرایش می تواند فقط برای یک فصل، چکیده یا مقاله باشد.',
								),
							),
							array(
								'@type'          => 'Question',
								'name'           => 'فایل من محرمانه می ماند؟',
								'acceptedAnswer' => array(
									'@type' => 'Answer',
									'text'  => 'فایل و اطلاعات پروژه فقط برای بررسی و ارائه خدمات ویرایش استفاده می شود.',
								),
							),
						),
					),
				),
			),
		),
		'service-formatting'  => array(
			'slug'        => 'service-formatting',
			'path'        => '/service-formatting/',
			'title'       => 'صفحه آرایی و فرمت بندی پایان نامه طبق آیین نامه | تزنویسه',
			'meta'        => 'صفحه آرایی و فرمت بندی پایان نامه مطابق آیین نامه دانشگاه: فونت، حاشیه، فهرست ها، شماره گذاری، جدول ها و منابع، برای تحویل نسخه نهایی بدون برگشت.',
			'h1'          => 'صفحه آرایی و فرمت بندی پایان نامه مطابق آیین نامه دانشگاه',
			'intro'       => 'دفاع نزدیک است، اما فایل از کتابخانه یا تحصیلات تکمیلی برمی گردد: حاشیه ها درست نیست، فهرست ها دستی ساخته شده اند، شماره صفحه ها از جای اشتباه شروع می شود یا منابع با سبک خواسته شده هماهنگ نیستند. فرمت بندی معمولاً آخرین کار است و وقتی به آن می رسید، زمان کمی مانده است.',
			'sections'    => array(
				array(
					'h2'    => 'شیوه نامه دانشگاه شما',
					'paras' => array( 'هر دانشگاه، و گاهی هر دانشکده، شیوه نامه خودش را برای تنظیم پایان نامه دارد. تفاوت ها معمولاً در این موارد است:' ),
					'ul'    => array(
						'اندازه و نوع فونت متن فارسی و انگلیسی',
						'اندازه حاشیه ها و فاصله خطوط',
						'ترتیب صفحه های آغازین (صفحه عنوان، تاییدیه، تقدیم، چکیده فارسی و انگلیسی)',
						'نحوه شماره گذاری صفحه های آغازین و فصل ها',
						'سبک ارجاع دهی و فهرست منابع',
						'شکل عنوان جدول ها و نمودارها',
					),
					'paras_after' => array( 'پس اولین قدم، خواندن شیوه نامه همان دانشگاه است؛ اگر قالب آماده منتشر شده، از همان استفاده می شود. نمونه قالب های برخی دانشگاه ها در [فرم های تحصیلات تکمیلی دانشگاه پیام نور مشهد](/download/payame-noor-mashhad-graduate-forms/) و [فرم های تحصیلات تکمیلی دانشکده مهندسی فردوسی](/download/ferdowsi-engineering-graduate-forms/) معرفی شده اند.' ),
				),
				array(
					'h2'  => 'صفحه آرایی چه بخش هایی را پوشش می دهد؟',
					'h3s' => array(
						array(
							'h3'    => 'صفحه های آغازین',
							'paras' => array( 'صفحه عنوان، تاییدیه داوران، تقدیم و سپاس، چکیده فارسی و فهرست ها به ترتیب شیوه نامه چیده می شوند و معمولاً با حروف یا عددهای رومی شماره می خورند.' ),
						),
						array(
							'h3' => 'متن فصل ها',
							'ul' => array(
								'عنوان فصل ها و تیترهای سطح اول تا سوم با سبک یکسان',
								'یکدست بودن فونت متن فارسی و عبارت های انگلیسی داخل متن',
							),
						),
						array(
							'h3' => 'فهرست ها، ارجاعات و شماره گذاری',
							'ul' => array(
								'فهرست مطالب خودکار بر اساس سبک تیترها، تا با تغییر متن به هم نریزد',
								'فهرست جدول ها و فهرست نمودارها',
								'شماره گذاری پیوسته یا فصل به فصل جدول ها و شکل ها',
								'ارجاع های درون متنی هماهنگ با فهرست منابع',
								'شماره صفحه در جای تعیین شده',
							),
						),
						array(
							'h3'    => 'جدول ها، شکل ها و فرمول ها',
							'paras' => array( 'جدول های کپی شده از نرم افزار آماری معمولاً فونت و حاشیه متفاوتی دارند؛ در صفحه آرایی با سبک متن هماهنگ می شوند و عنوان هر جدول یا شکل در جای درست قرار می گیرد. فرمول ها هم در صورت نیاز شیوه نامه شماره گذاری می شوند.' ),
						),
					),
				),
				array(
					'h2'    => 'چرا فهرست دستی مشکل ساز می شود؟',
					'paras' => array( 'اگر فهرست مطالب دستی تایپ شده باشد، کافی است یک پاراگراف اضافه شود تا شماره صفحه های فهرست با متن فرق کند. فهرست خودکار در Word بر اساس سبک تیترها ساخته می شود و با یک به روزرسانی درست می شود؛ فهرست جدول ها و شکل ها هم همین طور.' ),
				),
				array(
					'h2'    => 'ارجاع دهی و فهرست منابع',
					'paras' => array( 'سبک ارجاع دهی (مثل APA، ونکوور یا شیکاگو) را دانشگاه یا رشته تعیین می کند. مشکل رایج این است که منابع با سبک های مختلف نوشته شده اند، یا منبعی در متن آمده که در فهرست نیست و برعکس. در فرمت بندی، همه ارجاع ها و فهرست منابع با یک سبک یکدست می شوند و تطابق متن و فهرست بررسی می شود. اگر متن به ویرایش محتوایی هم نیاز دارد، [ویرایش علمی و نگارشی پایان نامه و مقاله](/service-editing/) را ببینید.' ),
				),
				array(
					'h2'    => 'فایل های لازم',
					'paras' => array( 'برای شروع آماده کنید:' ),
					'ol'    => array(
						'فایل Word پایان نامه در آخرین نسخه',
						'شیوه نامه یا قالب دانشگاه، اگر در دسترس است',
						'اصلاحات احتمالی درباره فرمت',
						'فایل تصویر صفحه عنوان و تاییدیه، اگر دانشگاه نمونه خاصی دارد',
					),
					'paras_after' => array( 'اگر شیوه نامه را ندارید، نام دانشگاه و دانشکده را بنویسید؛ در این صورت فرمت بر اساس قواعد رایج همان مقطع تنظیم می شود و این موضوع پیش از شروع به شما گفته می شود.' ),
				),
				array(
					'h2' => 'روند کار',
					'ol' => array(
						'دریافت فایل و شیوه نامه',
						'بررسی اولیه و فهرست موارد ناسازگار با شیوه نامه',
						'تنظیم سبک ها، فهرست ها، شماره گذاری، جدول ها و منابع',
						'کنترل نهایی صفحه به صفحه',
						'تحویل فایل Word و در صورت نیاز PDF',
					),
					'paras_after' => array( 'محتوای علمی و مسئولیت آن با خود دانشجو می ماند.' ),
				),
				array(
					'h2'    => 'فرمت بندی در کدام مرحله از پژوهش؟',
					'paras' => array( 'بهتر است فرمت نهایی بعد از آخرین اصلاحات محتوایی انجام شود، چون هر تغییر متن صفحه بندی را جابه جا می کند. اگر هنوز فصل ها را می نویسید، [مشاوره و راهنمای پایان نامه ارشد و دکتری](/thesis/) کمک می کند ترتیب کارها را درست بچینید؛ اگر ایراد از طرح پژوهش است، [مشاوره و بازبینی پروپوزال](/proposal/) را ببینید. برای رساله دکتری، [برنامه ریزی رساله دکتری](/thesis/phd/) و اگر پروپوزال دکتری هنوز در مرحله تصویب است، [مشاوره پروپوزال دکتری](/proposal/phd/) در دسترس است.' ),
				),
				array(
					'h2'    => 'هزینه صفحه آرایی چگونه تعیین می شود؟',
					'paras' => array( 'هزینه به تعداد صفحه ها، تعداد جدول ها، شکل ها و فرمول ها، وضعیت فعلی فایل، وجود یا نبود قالب دانشگاه و مهلت شما بستگی دارد. برای برآورد، فایل و نام دانشگاه را بفرستید.' ),
				),
			),
			'faq_heading' => 'سوالات متداول صفحه آرایی و فرمت بندی پایان نامه',
			'faqs'        => array(
				array(
					'q' => 'اگر شیوه نامه دانشگاه من با قواعد رایج فرق داشته باشد چه؟',
					'a' => 'شیوه نامه دانشگاه شما ملاک است. اگر نسخه ای از آن دارید همراه فایل بفرستید تا تنظیمات بر همان اساس انجام شود.',
				),
				array(
					'q' => 'بعد از فرمت بندی می توانم خودم فایل را ویرایش کنم؟',
					'a' => 'بله. فایل Word تحویل داده می شود و سبک ها طوری تنظیم می شوند که با تغییر متن، فهرست ها قابل به روزرسانی باشند.',
				),
				array(
					'q' => 'منابع من با چند سبک نوشته شده اند؛ درست می شود؟',
					'a' => 'بله. همه ارجاع های درون متنی و فهرست منابع با سبک خواسته شده دانشگاه یکدست می شوند و تطابق متن و فهرست بررسی می شود.',
				),
				array(
					'q' => 'فایل PDF هم تحویل داده می شود؟',
					'a' => 'در صورت نیاز، نسخه PDF هم آماده می شود تا صفحه بندی هنگام تحویل تغییر نکند.',
				),
			),
			'cta_text'    => 'فایل و شیوه نامه دانشگاه خود را برای بررسی فرمت بفرستید',
			'cta_url'     => '/contact-us/',
			'schema'      => array(
				'@context' => 'https://schema.org',
				'@graph'   => array(
					array(
						'@type'             => 'Service',
						'@id'               => 'https://teznevise.ir/service-formatting/#service',
						'name'              => 'صفحه آرایی و فرمت بندی پایان نامه مطابق آیین نامه دانشگاه',
						'serviceType'       => 'صفحه آرایی و فرمت بندی پایان نامه',
						'url'               => 'https://teznevise.ir/service-formatting/',
						'description'       => 'صفحه آرایی و فرمت بندی پایان نامه مطابق آیین نامه دانشگاه: فونت، حاشیه، فهرست ها، شماره گذاری، جدول ها و منابع.',
						'provider'          => $org,
						'areaServed'        => 'IR',
						'availableLanguage' => array( 'fa', 'en' ),
					),
					array(
						'@type'      => 'FAQPage',
						'@id'        => 'https://teznevise.ir/service-formatting/#faq',
						'mainEntity' => array(
							array(
								'@type'          => 'Question',
								'name'           => 'اگر شیوه نامه دانشگاه من با قواعد رایج فرق داشته باشد چه؟',
								'acceptedAnswer' => array(
									'@type' => 'Answer',
									'text'  => 'شیوه نامه دانشگاه شما ملاک است. اگر نسخه ای از آن دارید همراه فایل بفرستید تا تنظیمات بر همان اساس انجام شود.',
								),
							),
							array(
								'@type'          => 'Question',
								'name'           => 'بعد از فرمت بندی می توانم خودم فایل را ویرایش کنم؟',
								'acceptedAnswer' => array(
									'@type' => 'Answer',
									'text'  => 'بله. فایل Word تحویل داده می شود و سبک ها طوری تنظیم می شوند که با تغییر متن، فهرست ها قابل به روزرسانی باشند.',
								),
							),
							array(
								'@type'          => 'Question',
								'name'           => 'منابع من با چند سبک نوشته شده اند؛ درست می شود؟',
								'acceptedAnswer' => array(
									'@type' => 'Answer',
									'text'  => 'بله. همه ارجاع های درون متنی و فهرست منابع با سبک خواسته شده دانشگاه یکدست می شوند و تطابق متن و فهرست بررسی می شود.',
								),
							),
							array(
								'@type'          => 'Question',
								'name'           => 'فایل PDF هم تحویل داده می شود؟',
								'acceptedAnswer' => array(
									'@type' => 'Answer',
									'text'  => 'در صورت نیاز، نسخه PDF هم آماده می شود تا صفحه بندی هنگام تحویل تغییر نکند.',
								),
							),
						),
					),
				),
			),
		),
		'service-translation' => array(
			'slug'        => 'service-translation',
			'path'        => '/service-translation/',
			'title'       => 'ترجمه تخصصی پایان نامه، چکیده و مقاله دانشگاهی | تزنویسه',
			'meta'        => 'ترجمه تخصصی پایان نامه، چکیده و مقاله از فارسی به انگلیسی و برعکس: حفظ اصطلاحات رشته، ساختار علمی و لحن دانشگاهی، با بازبینی یکدستی اصطلاح ها.',
			'h1'          => 'ترجمه تخصصی پایان نامه، چکیده و مقاله دانشگاهی',
			'intro'       => 'چکیده انگلیسی پایان نامه را آماده کرده اید، اما استاد می گوید بعضی اصطلاح ها «ترجمه تحت اللفظی» شده اند. یا مقاله ای را برای مجله فرستاده اید و داور نوشته است متن «غیرطبیعی» به نظر می رسد. در متن دانشگاهی، ترجمه باید مفهوم، اصطلاح رایج رشته و ساختار جمله علمی را با هم منتقل کند؛ اگر یکی از این سه جا بیفتد، خواننده متخصص متوجه می شود.',
			'sections'    => array(
				array(
					'h2'    => 'ترجمه تخصصی بر اساس رشته',
					'paras' => array( 'هر رشته واژگان و شیوه بیان خودش را دارد. یک واژه در مدیریت، مهندسی و علوم پزشکی می تواند معادل های متفاوتی داشته باشد. مثلاً «روایی» و «پایایی» در پژوهش های کمی معادل های مشخصی دارند و جابه جا کردن آن ها معنای روش را عوض می کند. پس معادل ها از منابع معتبر همان رشته انتخاب می شوند، نه از ترجمه عمومی.' ),
				),
				array(
					'h2'    => 'حفظ اصطلاحات و ساختار',
					'paras' => array( 'در ترجمه متن علمی سه چیز باید حفظ شود:' ),
					'ul'    => array(
						'**اصطلاح ها:** یک اصطلاح در کل متن با یک معادل ترجمه شود. اگر معادل های رایج چندگانه وجود دارد، یکی انتخاب و در کل متن به کار می رود.',
						'**ساختار علمی:** ترتیب بخش ها، رابطه مقدمه و روش، و پیوند نتایج با بحث نباید در ترجمه جابه جا شود.',
						'**لحن دانشگاهی:** متن علمی معمولاً رسمی، دقیق و محتاط است. ترجمه نباید ادعاها را قطعی تر یا مبهم تر از متن اصلی کند.',
					),
					'paras_after' => array( 'برای یکدستی، فهرست اصطلاح های کلیدی تهیه و در پایان با متن مقابله می شود.' ),
				),
				array(
					'h2'    => 'ترجمه چکیده پایان نامه',
					'paras' => array( 'چکیده معمولاً کوتاه است، اما داور و خواننده اول آن را می خوانند. مشکل های رایج در چکیده ترجمه شده:' ),
					'ul'    => array(
						'جمله های طولانی که در فارسی طبیعی هستند اما در انگلیسی سنگین می شوند',
						'ناهماهنگی زمان فعل بین بخش روش و بخش یافته ها',
						'حذف یا اضافه شدن اطلاعات نسبت به چکیده فارسی',
						'ترجمه اصطلاح های کلیدی با معادل غیررایج',
					),
					'paras_after' => array( 'در ترجمه چکیده، تطابق کامل با نسخه فارسی و روانی متن مقصد بررسی می شود. اگر چکیده فارسی هنوز نیاز به ویرایش دارد، ابتدا [ویرایش علمی و نگارشی پایان نامه و مقاله](/service-editing/) را ببینید.' ),
				),
				array(
					'h2'    => 'ترجمه مقاله برای ارسال به مجله',
					'paras' => array( 'ترجمه مقاله باید با راهنمای نگارش مجله (ساختار چکیده، کلیدواژه ها، سبک ارجاع و محدودیت کلمات) هماهنگ باشد. اگر مقاله از پایان نامه استخراج شده، اصطلاح ها و اعداد باید با متن پایان نامه یکی باشند. برای مراحل آماده سازی مقاله، [مشاوره مقاله علمی](/service-article/) را ببینید.' ),
				),
				array(
					'h2'    => 'ترجمه از انگلیسی به فارسی',
					'paras' => array( 'گاهی مقاله یا بخشی از پیشینه انگلیسی برای فصل دوم به فارسی برگردانده می شود. ترجمه باید دقیق باشد و منبع اصلی همیشه ذکر شود؛ ترجمه پیشینه جای تحلیل و جمع بندی خود دانشجو را نمی گیرد.' ),
				),
				array(
					'h2'    => 'هشدار درباره سرقت ادبی در ترجمه',
					'paras' => array( 'ترجمه متن دیگران بدون ذکر منبع، همچنان استفاده از کار دیگران است. اگر بخشی از یک منبع انگلیسی را ترجمه و در پایان نامه استفاده می کنید، باید منبع را در متن و فهرست منابع بیاورید. ترجمه تحت اللفظی چند منبع پشت سر هم هم می تواند در بررسی مشابهت مشکل ساز شود. در استفاده از منابع دیگران، ارجاع درست ضروری است.' ),
				),
				array(
					'h2' => 'فایل های لازم',
					'ol' => array(
						'فایل Word متن اصلی',
						'جهت ترجمه (فارسی به انگلیسی یا انگلیسی به فارسی)',
						'رشته و مقطع',
						'راهنمای مجله یا شیوه نامه دانشگاه، اگر ترجمه برای ارسال یا تحویل رسمی است',
						'فهرست اصطلاح های ترجیحی، اگر استاد راهنما معادل خاصی را خواسته است',
					),
				),
				array(
					'h2' => 'روند کار',
					'ol' => array(
						'دریافت فایل و بررسی رشته، جهت ترجمه و مقصد متن',
						'تهیه فهرست اصطلاح های کلیدی و معادل های انتخاب شده',
						'ترجمه با حفظ ساختار و لحن علمی',
						'بازبینی یکدستی اصطلاح ها و تطابق با متن اصلی',
						'تحویل فایل و توضیح موارد مهم، مثل اصطلاح هایی که چند معادل دارند',
					),
				),
				array(
					'h2'    => 'ارتباط با مسیر پایان نامه',
					'paras' => array( 'هماهنگی اصطلاح ها از ابتدای پژوهش شکل می گیرد. اگر هنوز در مرحله طراحی هستید، [مشاوره و بازبینی پروپوزال](/proposal/) یا [مشاوره پروپوزال دکتری](/proposal/phd/) کمک می کند مفاهیم و متغیرها از ابتدا روشن تعریف شوند. برای مرور کل مسیر، [مشاوره و راهنمای پایان نامه ارشد و دکتری](/thesis/) را ببینید. برای پژوهش هایی با منابع بین المللی، [پایان نامه و پژوهش بین المللی](/thesis/international/) و برای رساله، [مشاوره رساله دکتری](/thesis/phd/) را ببینید.' ),
				),
				array(
					'h2'    => 'هزینه ترجمه چگونه تعیین می شود؟',
					'paras' => array( 'هزینه به حجم متن، جهت ترجمه، تخصصی بودن رشته، نوع متن (چکیده، مقاله یا فصل) و مهلت شما بستگی دارد. برای برآورد، فایل و مقصد متن را بفرستید.' ),
				),
			),
			'faq_heading' => 'سوالات متداول ترجمه پایان نامه، چکیده و مقاله',
			'faqs'        => array(
				array(
					'q' => 'اصطلاح های تخصصی چطور معادل یابی می شوند؟',
					'a' => 'معادل ها بر اساس کاربرد رایج در منابع همان رشته انتخاب می شوند و یک اصطلاح در کل متن با یک معادل می آید. اگر استاد راهنما معادل خاصی خواسته باشد، همان به کار می رود.',
				),
				array(
					'q' => 'ترجمه چکیده باید دقیقاً برابر چکیده فارسی باشد؟',
					'a' => 'بله، از نظر محتوا. اطلاعات چکیده ترجمه شده باید با نسخه فارسی یکی باشد؛ فقط ساختار جمله ها برای روانی در زبان مقصد تنظیم می شود.',
				),
				array(
					'q' => 'می توانم فقط بخشی از پایان نامه را برای ترجمه بفرستم؟',
					'a' => 'بله. ترجمه می تواند فقط برای چکیده، یک فصل یا مقاله باشد.',
				),
				array(
					'q' => 'ترجمه منابع انگلیسی بدون ارجاع مشکل ساز است؟',
					'a' => 'بله. استفاده از متن ترجمه شده دیگران بدون ذکر منبع می تواند مصداق سرقت ادبی باشد؛ منبع باید در متن و فهرست منابع ذکر شود.',
				),
			),
			'cta_text'    => 'فایل خود را برای برآورد ترجمه بفرستید',
			'cta_url'     => '/contact-us/',
			'schema'      => array(
				'@context' => 'https://schema.org',
				'@graph'   => array(
					array(
						'@type'             => 'Service',
						'@id'               => 'https://teznevise.ir/service-translation/#service',
						'name'              => 'ترجمه تخصصی پایان نامه، چکیده و مقاله دانشگاهی',
						'serviceType'       => 'ترجمه تخصصی متون دانشگاهی',
						'url'               => 'https://teznevise.ir/service-translation/',
						'description'       => 'ترجمه تخصصی پایان نامه، چکیده و مقاله از فارسی به انگلیسی و برعکس، با حفظ اصطلاحات رشته، ساختار علمی و لحن دانشگاهی.',
						'provider'          => $org,
						'areaServed'        => 'IR',
						'availableLanguage' => array( 'fa', 'en' ),
					),
					array(
						'@type'      => 'FAQPage',
						'@id'        => 'https://teznevise.ir/service-translation/#faq',
						'mainEntity' => array(
							array(
								'@type'          => 'Question',
								'name'           => 'اصطلاح های تخصصی چطور معادل یابی می شوند؟',
								'acceptedAnswer' => array(
									'@type' => 'Answer',
									'text'  => 'معادل ها بر اساس کاربرد رایج در منابع همان رشته انتخاب می شوند و یک اصطلاح در کل متن با یک معادل می آید. اگر استاد راهنما معادل خاصی خواسته باشد، همان به کار می رود.',
								),
							),
							array(
								'@type'          => 'Question',
								'name'           => 'ترجمه چکیده باید دقیقاً برابر چکیده فارسی باشد؟',
								'acceptedAnswer' => array(
									'@type' => 'Answer',
									'text'  => 'بله، از نظر محتوا. اطلاعات چکیده ترجمه شده باید با نسخه فارسی یکی باشد؛ فقط ساختار جمله ها برای روانی در زبان مقصد تنظیم می شود.',
								),
							),
							array(
								'@type'          => 'Question',
								'name'           => 'می توانم فقط بخشی از پایان نامه را برای ترجمه بفرستم؟',
								'acceptedAnswer' => array(
									'@type' => 'Answer',
									'text'  => 'بله. ترجمه می تواند فقط برای چکیده، یک فصل یا مقاله باشد.',
								),
							),
							array(
								'@type'          => 'Question',
								'name'           => 'ترجمه منابع انگلیسی بدون ارجاع مشکل ساز است؟',
								'acceptedAnswer' => array(
									'@type' => 'Answer',
									'text'  => 'بله. استفاده از متن ترجمه شده دیگران بدون ذکر منبع می تواند مصداق سرقت ادبی باشد؛ منبع باید در متن و فهرست منابع ذکر شود.',
								),
							),
						),
					),
				),
			),
		),
	);
	$pages = $catalog;
	return $pages;
}

/**
 * Normalize a request path to /slug/.
 *
 * @param string $path Raw path.
 * @return string
 */
function teznevise_service_pages_pack_normalize_path( $path ) {
	$path = (string) $path;
	$path = strtok( $path, '?' );
	$path = is_string( $path ) ? $path : '';
	$path = '/' . trim( $path, '/' ) . '/';
	if ( '//' === $path ) {
		return '/';
	}
	return $path;
}

/**
 * Current request path, stripped of the home subdirectory if needed.
 * Trailing slash is preserved so slashless URLs can 301.
 *
 * @return string
 */
function teznevise_service_pages_pack_raw_request_path() {
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
	if ( function_exists( 'wp_unslash' ) ) {
		$uri = (string) wp_unslash( $uri );
	} else {
		$uri = stripslashes( $uri );
	}
	$path = (string) parse_url( $uri, PHP_URL_PATH );
	if ( function_exists( 'home_url' ) ) {
		$home_path = (string) parse_url( home_url( '/' ), PHP_URL_PATH );
		$home_path = '/' . trim( $home_path, '/' );
		if ( '/' !== $home_path && '' !== $home_path && 0 === strpos( $path, $home_path ) ) {
			$path = substr( $path, strlen( $home_path ) );
		}
	}
	$path = (string) $path;
	if ( '' === $path ) {
		return '/';
	}
	return $path;
}

/**
 * Current request path, stripped of the home subdirectory if needed.
 *
 * @return string
 */
function teznevise_service_pages_pack_request_path() {
	return teznevise_service_pages_pack_normalize_path( teznevise_service_pages_pack_raw_request_path() );
}

/**
 * Resolve a path or slug to a pack page.
 *
 * @param string $path_or_slug Path or slug.
 * @return array<string, mixed>|null
 */
function teznevise_service_pages_pack_resolve( $path_or_slug ) {
	$pages = teznevise_service_pages_pack();
	$key   = trim( (string) $path_or_slug, '/' );
	if ( isset( $pages[ $key ] ) ) {
		return $pages[ $key ];
	}
	$normalized = teznevise_service_pages_pack_normalize_path( $path_or_slug );
	foreach ( $pages as $page ) {
		if ( $page['path'] === $normalized ) {
			return $page;
		}
	}
	return null;
}

/**
 * Current pack page for this request, if any.
 *
 * @return array<string, mixed>|null
 */
function teznevise_service_pages_pack_current() {
	return teznevise_service_pages_pack_resolve( teznevise_service_pages_pack_request_path() );
}

/**
 * Pack page that should be served for this request.
 * A published WordPress page with the same slug wins.
 *
 * @return array<string, mixed>|null
 */
function teznevise_service_pages_pack_active() {
	$page = teznevise_service_pages_pack_current();
	if ( ! $page ) {
		return null;
	}
	if ( teznevise_service_pages_pack_has_published_page( $page['slug'] ) ) {
		return null;
	}
	return $page;
}

/**
 * Trailing-slash target when the request matches a pack slug without a slash.
 *
 * @return string Empty string when no redirect is needed.
 */
function teznevise_service_pages_pack_slash_redirect_target() {
	$raw  = teznevise_service_pages_pack_raw_request_path();
	$page = teznevise_service_pages_pack_resolve( $raw );
	if ( ! $page ) {
		return '';
	}
	if ( '/' === substr( $raw, -1 ) ) {
		return '';
	}
	return $page['path'];
}

/**
 * Full slashless redirect URL, including the original query string.
 *
 * @return string Empty string when no redirect is needed.
 */
function teznevise_service_pages_pack_slash_redirect_location() {
	$target = teznevise_service_pages_pack_slash_redirect_target();
	if ( '' === $target || teznevise_service_pages_pack_has_published_page( trim( $target, '/' ) ) ) {
		return '';
	}
	$location = teznevise_service_pages_pack_url( $target );
	$query    = isset( $_SERVER['QUERY_STRING'] ) ? (string) $_SERVER['QUERY_STRING'] : '';
	if ( function_exists( 'wp_unslash' ) ) {
		$query = (string) wp_unslash( $query );
	}
	$query = str_replace( array( "\r", "\n" ), '', $query );
	if ( '' !== $query ) {
		$location .= ( false === strpos( $location, '?' ) ? '?' : '&' ) . $query;
	}
	return $location;
}

/**
 * Whether a published WordPress page already owns this slug.
 *
 * @param string $slug Page slug.
 * @return bool
 */
function teznevise_service_pages_pack_has_published_page( $slug ) {
	if ( ! function_exists( 'get_page_by_path' ) ) {
		return false;
	}
	$page = get_page_by_path( $slug );
	return ( $page && isset( $page->post_status ) && 'publish' === $page->post_status );
}

/**
 * Escape helpers that work in CLI tests without WordPress.
 *
 * @param string $text Text.
 * @return string
 */
function teznevise_service_pages_pack_esc_html( $text ) {
	if ( function_exists( 'esc_html' ) ) {
		return esc_html( $text );
	}
	return htmlspecialchars( (string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
}

/**
 * @param string $text Text.
 * @return string
 */
function teznevise_service_pages_pack_esc_attr( $text ) {
	if ( function_exists( 'esc_attr' ) ) {
		return esc_attr( $text );
	}
	return htmlspecialchars( (string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
}

/**
 * @param string $url URL.
 * @return string
 */
function teznevise_service_pages_pack_esc_url( $url ) {
	if ( function_exists( 'esc_url' ) ) {
		return esc_url( $url );
	}
	return htmlspecialchars( (string) $url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
}

/**
 * Absolute URL for an internal path.
 *
 * @param string $path Path.
 * @return string
 */
function teznevise_service_pages_pack_url( $path ) {
	$path = (string) $path;
	if ( function_exists( 'home_url' ) ) {
		return home_url( $path );
	}
	return 'https://teznevise.ir' . $path;
}

/**
 * Convert inline markdown links and bold markers into escaped HTML.
 *
 * @param string $text Source text.
 * @return string
 */
function teznevise_service_pages_pack_inline_html( $text ) {
	$text  = (string) $text;
	$parts = preg_split( '/(\[[^\]]+\]\([^)]+\)|\*\*[^*]+\*\*)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( ! is_array( $parts ) ) {
		return teznevise_service_pages_pack_esc_html( $text );
	}
	$html = '';
	foreach ( $parts as $part ) {
		if ( preg_match( '/^\[([^\]]+)\]\(([^)]+)\)$/u', $part, $m ) ) {
			$href = $m[2];
			if ( isset( $href[0] ) && '/' === $href[0] ) {
				$href = teznevise_service_pages_pack_url( $href );
			}
			$html .= '<a href="' . teznevise_service_pages_pack_esc_url( $href ) . '">' . teznevise_service_pages_pack_esc_html( $m[1] ) . '</a>';
			continue;
		}
		if ( preg_match( '/^\*\*([^*]+)\*\*$/u', $part, $m ) ) {
			$html .= '<strong>' . teznevise_service_pages_pack_esc_html( $m[1] ) . '</strong>';
			continue;
		}
		$html .= teznevise_service_pages_pack_esc_html( $part );
	}
	return $html;
}

/**
 * Render a list of paragraphs.
 *
 * @param array<int, string> $paras Paragraphs.
 * @return string
 */
function teznevise_service_pages_pack_render_paras( $paras ) {
	$html = '';
	foreach ( (array) $paras as $para ) {
		$html .= '<p>' . teznevise_service_pages_pack_inline_html( $para ) . '</p>';
	}
	return $html;
}

/**
 * Render one content section.
 *
 * @param array<string, mixed> $section Section.
 * @return string
 */
function teznevise_service_pages_pack_render_section( $section ) {
	$html = '';
	if ( ! empty( $section['h2'] ) ) {
		$html .= '<h2>' . teznevise_service_pages_pack_esc_html( $section['h2'] ) . '</h2>';
	}
	if ( ! empty( $section['paras'] ) ) {
		$html .= teznevise_service_pages_pack_render_paras( $section['paras'] );
	}
	if ( ! empty( $section['ul'] ) ) {
		$html .= '<ul>';
		foreach ( $section['ul'] as $item ) {
			$html .= '<li>' . teznevise_service_pages_pack_inline_html( $item ) . '</li>';
		}
		$html .= '</ul>';
	}
	if ( ! empty( $section['ol'] ) ) {
		$html .= '<ol>';
		foreach ( $section['ol'] as $item ) {
			$html .= '<li>' . teznevise_service_pages_pack_inline_html( $item ) . '</li>';
		}
		$html .= '</ol>';
	}
	if ( ! empty( $section['table']['headers'] ) && ! empty( $section['table']['rows'] ) ) {
		$html .= '<table><thead><tr>';
		foreach ( $section['table']['headers'] as $header ) {
			$html .= '<th scope="col">' . teznevise_service_pages_pack_esc_html( $header ) . '</th>';
		}
		$html .= '</tr></thead><tbody>';
		foreach ( $section['table']['rows'] as $row ) {
			$html .= '<tr>';
			foreach ( $row as $cell ) {
				$html .= '<td>' . teznevise_service_pages_pack_inline_html( $cell ) . '</td>';
			}
			$html .= '</tr>';
		}
		$html .= '</tbody></table>';
	}
	if ( ! empty( $section['h3s'] ) ) {
		foreach ( $section['h3s'] as $block ) {
			if ( ! empty( $block['h3'] ) ) {
				$html .= '<h3>' . teznevise_service_pages_pack_esc_html( $block['h3'] ) . '</h3>';
			}
			if ( ! empty( $block['paras'] ) ) {
				$html .= teznevise_service_pages_pack_render_paras( $block['paras'] );
			}
			if ( ! empty( $block['ul'] ) ) {
				$html .= '<ul>';
				foreach ( $block['ul'] as $item ) {
					$html .= '<li>' . teznevise_service_pages_pack_inline_html( $item ) . '</li>';
				}
				$html .= '</ul>';
			}
		}
	}
	if ( ! empty( $section['paras_after'] ) ) {
		$html .= teznevise_service_pages_pack_render_paras( $section['paras_after'] );
	}
	return $html;
}

/**
 * Encode JSON-LD with WordPress if available.
 *
 * @param array<string, mixed> $payload Schema payload.
 * @return string
 */
function teznevise_service_pages_pack_json( $payload ) {
	$flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
	if ( function_exists( 'wp_json_encode' ) ) {
		$json = wp_json_encode( $payload, $flags );
		return is_string( $json ) ? $json : '';
	}
	$json = json_encode( $payload, $flags );
	return is_string( $json ) ? $json : '';
}

/**
 * JSON-LD script tag for a pack page.
 *
 * @param array<string, mixed> $page Page.
 * @return string
 */
function teznevise_service_pages_pack_schema_html( $page ) {
	$json = teznevise_service_pages_pack_json( $page['schema'] );
	if ( '' === $json ) {
		return '';
	}
	return '<script type="application/ld+json">' . $json . '</script>';
}

/**
 * Main page markup: H1, body, FAQs, CTA, JSON-LD.
 *
 * @param array<string, mixed> $page           Page.
 * @param bool                 $include_schema Whether to append JSON-LD.
 * @return string
 */
function teznevise_service_pages_pack_render_main( $page, $include_schema = true ) {
	$html  = '<article class="tz-service-pages-pack" data-service-pack="' . teznevise_service_pages_pack_esc_attr( $page['slug'] ) . '">';
	$html .= '<section class="service-hero service-hero-aligned section">';
	$html .= '<div class="container">';
	$html .= '<div class="section-head">';
	$html .= '<span class="eyebrow">' . teznevise_service_pages_pack_esc_html( 'خدمات پژوهشی' ) . '</span>';
	$html .= '<h1>' . teznevise_service_pages_pack_esc_html( $page['h1'] ) . '</h1>';
	$html .= '<p class="service-lead">' . teznevise_service_pages_pack_inline_html( $page['intro'] ) . '</p>';
	$html .= '</div></div></section>';
	$html .= '<section class="section"><div class="container"><div class="longcopy article-content">';
	foreach ( $page['sections'] as $section ) {
		$html .= teznevise_service_pages_pack_render_section( $section );
	}
	$html .= '<h2>' . teznevise_service_pages_pack_esc_html( $page['faq_heading'] ) . '</h2>';
	$html .= '<div class="tz-service-pack-faq">';
	foreach ( $page['faqs'] as $faq ) {
		$html .= '<div class="tz-service-pack-faq-item">';
		$html .= '<h3>' . teznevise_service_pages_pack_esc_html( $faq['q'] ) . '</h3>';
		$html .= '<p>' . teznevise_service_pages_pack_esc_html( $faq['a'] ) . '</p>';
		$html .= '</div>';
	}
	$html .= '</div>';
	$html .= '<p class="tz-service-pack-cta"><a class="btn-tz btn-primary-tz" href="' . teznevise_service_pages_pack_esc_url( teznevise_service_pages_pack_url( $page['cta_url'] ) ) . '">' . teznevise_service_pages_pack_esc_html( $page['cta_text'] ) . '</a></p>';
	$html .= '</div></div></section>';
	$html .= '</article>';

	if ( function_exists( 'wp_kses_post' ) ) {
		$html = wp_kses_post( $html );
	}
	if ( $include_schema ) {
		$html .= teznevise_service_pages_pack_schema_html( $page );
	}
	return $html;
}

/**
 * Standalone HTML document used by CLI tests.
 *
 * @param string $path_or_slug Path or slug.
 * @return string
 */
function teznevise_service_pages_pack_render_document( $path_or_slug ) {
	$page = teznevise_service_pages_pack_resolve( $path_or_slug );
	if ( ! $page ) {
		return '';
	}
	$canonical = 'https://teznevise.ir' . $page['path'];
	$html      = '<!doctype html><html lang="fa" dir="rtl"><head>';
	$html     .= '<meta charset="utf-8">';
	$html     .= '<title>' . teznevise_service_pages_pack_esc_html( $page['title'] ) . '</title>';
	$html     .= '<meta name="description" content="' . teznevise_service_pages_pack_esc_attr( $page['meta'] ) . '">';
	$html     .= '<link rel="canonical" href="' . teznevise_service_pages_pack_esc_url( $canonical ) . '">';
	$html     .= '<meta name="robots" content="index,follow">';
	$html     .= '</head><body>';
	$html     .= teznevise_service_pages_pack_render_main( $page );
	$html     .= '</body></html>';
	return $html;
}

/**
 * Strip tags without requiring WordPress in CLI.
 *
 * @param string $text Text.
 * @return string
 */
function teznevise_service_pages_pack_strip_tags( $text ) {
	if ( function_exists( 'wp_strip_all_tags' ) ) {
		return wp_strip_all_tags( (string) $text );
	}
	return trim( strip_tags( (string) $text ) );
}

/**
 * Filter document titles for the pack routes.
 *
 * @param string $title Incoming title.
 * @return string
 */
function teznevise_service_pages_pack_filter_title( $title ) {
	$page = teznevise_service_pages_pack_active();
	if ( ! $page ) {
		return $title;
	}
	return $page['title'];
}

/**
 * Filter meta descriptions for the pack routes.
 *
 * @param string $desc Incoming description.
 * @return string
 */
function teznevise_service_pages_pack_filter_metadesc( $desc ) {
	$page = teznevise_service_pages_pack_active();
	if ( ! $page ) {
		return $desc;
	}
	return $page['meta'];
}

/**
 * Keep pack routes indexable.
 *
 * @param array<string, mixed>|string $robots Robots value.
 * @return array<string, mixed>|string
 */
function teznevise_service_pages_pack_filter_robots( $robots ) {
	if ( ! teznevise_service_pages_pack_active() ) {
		return $robots;
	}
	if ( is_array( $robots ) ) {
		unset( $robots['noindex'], $robots['nofollow'] );
		$robots['index']  = true;
		$robots['follow'] = true;
		return $robots;
	}
	return 'index,follow';
}

/**
 * Keep pack routes indexable in Rank Math.
 *
 * Rank Math joins the array values into the meta tag, so they must be the
 * directive words. Boolean true printed content="1, 1" on live pages.
 *
 * @param array<string, string>|mixed $robots Rank Math robots array.
 * @return array<string, string>|mixed
 */
function teznevise_service_pages_pack_filter_robots_rank_math( $robots ) {
	if ( ! teznevise_service_pages_pack_active() || ! is_array( $robots ) ) {
		return $robots;
	}
	unset( $robots['noindex'], $robots['nofollow'] );
	$robots['index']  = 'index';
	$robots['follow'] = 'follow';
	return $robots;
}

/**
 * Prevent WordPress from treating pack routes as 404.
 *
 * @param bool     $preempt  Whether to short-circuit 404 handling.
 * @param WP_Query $wp_query Query. Unused in CLI.
 * @return bool
 */
function teznevise_service_pages_pack_pre_handle_404( $preempt, $wp_query ) {
	if ( ! teznevise_service_pages_pack_active() ) {
		return $preempt;
	}
	if ( is_object( $wp_query ) ) {
		$wp_query->is_404      = false;
		$wp_query->is_page     = true;
		$wp_query->is_singular = true;
		$wp_query->is_home     = false;
	}
	return true;
}

/**
 * Serve the pack page with HTTP 200.
 */
function teznevise_service_pages_pack_template_redirect() {
	if ( function_exists( 'is_admin' ) && is_admin() ) {
		return;
	}

	$location = teznevise_service_pages_pack_slash_redirect_location();
	if ( '' !== $location ) {
		if ( function_exists( 'wp_safe_redirect' ) ) {
			wp_safe_redirect( $location, 301 );
			exit;
		}
		return;
	}

	$page = teznevise_service_pages_pack_active();
	if ( ! $page ) {
		return;
	}

	global $wp_query;
	if ( isset( $wp_query ) && is_object( $wp_query ) ) {
		$wp_query->is_404      = false;
		$wp_query->is_page     = true;
		$wp_query->is_singular = true;
		$wp_query->is_home     = false;
	}

	if ( function_exists( 'status_header' ) ) {
		status_header( 200 );
	}

	if ( function_exists( 'get_header' ) ) {
		get_header();
		echo teznevise_service_pages_pack_render_main( $page, false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( function_exists( 'get_footer' ) ) {
			get_footer();
		}
		exit;
	}
}

/**
 * Print canonical, optional meta description, and JSON-LD.
 */
function teznevise_service_pages_pack_wp_head() {
	$page = teznevise_service_pages_pack_active();
	if ( ! $page ) {
		return;
	}
	$canonical = teznevise_service_pages_pack_url( $page['path'] );
	echo '<link rel="canonical" href="' . teznevise_service_pages_pack_esc_url( $canonical ) . '">' . "\n";

	$filtered_plugin = defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'AIOSEO_VERSION' ) || function_exists( 'seopress_init' );
	if ( ! $filtered_plugin ) {
		if ( function_exists( 'remove_action' ) ) {
			remove_action( 'wp_head', 'teznevise_seo_output_head', 1 );
		}
		$title = $page['title'];
		echo '<meta name="description" content="' . teznevise_service_pages_pack_esc_attr( $page['meta'] ) . '">' . "\n";
		echo '<meta property="og:title" content="' . teznevise_service_pages_pack_esc_attr( $title ) . '">' . "\n";
		echo '<meta property="og:description" content="' . teznevise_service_pages_pack_esc_attr( $page['meta'] ) . '">' . "\n";
		echo '<meta property="og:url" content="' . teznevise_service_pages_pack_esc_url( $canonical ) . '">' . "\n";
		echo '<meta name="twitter:title" content="' . teznevise_service_pages_pack_esc_attr( $title ) . '">' . "\n";
		echo '<meta name="twitter:description" content="' . teznevise_service_pages_pack_esc_attr( $page['meta'] ) . '">' . "\n";
	}

	echo teznevise_service_pages_pack_schema_html( $page ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Body class for pack routes.
 *
 * @param array<int, string> $classes Classes.
 * @return array<int, string>
 */
function teznevise_service_pages_pack_body_class( $classes ) {
	$page = teznevise_service_pages_pack_active();
	if ( $page ) {
		$classes[] = 'page';
		$classes[] = 'page-template-page-service';
		$classes[] = 'tz-service-pages-pack-' . $page['slug'];
	}
	return $classes;
}

if ( function_exists( 'add_filter' ) ) {
	add_filter( 'pre_get_document_title', 'teznevise_service_pages_pack_filter_title', 30 );
	add_filter( 'rank_math/frontend/title', 'teznevise_service_pages_pack_filter_title', 30 );
	add_filter( 'wpseo_title', 'teznevise_service_pages_pack_filter_title', 30 );
	add_filter( 'rank_math/frontend/description', 'teznevise_service_pages_pack_filter_metadesc', 30 );
	add_filter( 'wpseo_metadesc', 'teznevise_service_pages_pack_filter_metadesc', 30 );
	add_filter( 'aioseo_title', 'teznevise_service_pages_pack_filter_title', 30 );
	add_filter( 'aioseo_description', 'teznevise_service_pages_pack_filter_metadesc', 30 );
	add_filter( 'seopress_titles_title', 'teznevise_service_pages_pack_filter_title', 30 );
	add_filter( 'seopress_titles_desc', 'teznevise_service_pages_pack_filter_metadesc', 30 );
	add_filter( 'pre_handle_404', 'teznevise_service_pages_pack_pre_handle_404', 10, 2 );
	add_filter( 'wp_robots', 'teznevise_service_pages_pack_filter_robots', 30 );
	add_filter( 'rank_math/frontend/robots', 'teznevise_service_pages_pack_filter_robots_rank_math', 30 );
	add_filter( 'wpseo_robots', 'teznevise_service_pages_pack_filter_robots', 30 );
	add_filter( 'body_class', 'teznevise_service_pages_pack_body_class' );
}
/**
 * Keep the theme SEO head from printing a generic description on pack routes.
 */
function teznevise_service_pages_pack_suppress_theme_seo_head() {
	if ( ! teznevise_service_pages_pack_active() ) {
		return;
	}
	if ( defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'AIOSEO_VERSION' ) || function_exists( 'seopress_init' ) ) {
		return;
	}
	if ( function_exists( 'remove_action' ) ) {
		remove_action( 'wp_head', 'teznevise_seo_output_head', 1 );
	}
}

if ( function_exists( 'add_action' ) ) {
	add_action( 'template_redirect', 'teznevise_service_pages_pack_template_redirect', 0 );
	add_action( 'wp_head', 'teznevise_service_pages_pack_suppress_theme_seo_head', 0 );
	add_action( 'wp_head', 'teznevise_service_pages_pack_wp_head', 5 );
}
