<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Parent landing pages that present their direct child pages.
 */
function negareh_section_hub_slugs() {
	return array(
		'works', 'asar-ostadan', 'werke-der-meister',
		'art-awards', 'javayez-honari', 'kunstpreise',
		'events', 'roydadha', 'veranstaltungen',
		'community', 'anjoman', 'gemeinschaft',
		'press-coverage', 'pooshesh-rasanei', 'presseberichte',
	);
}

function negareh_section_hub_page_id() {
	$page_id = (int) get_queried_object_id();

	if ( is_home() ) {
		$page_id = (int) get_option( 'page_for_posts' );
	}

	if ( ! $page_id || 'page' !== get_post_type( $page_id ) ) {
		return 0;
	}

	return in_array( get_post_field( 'post_name', $page_id ), negareh_section_hub_slugs(), true ) ? $page_id : 0;
}

function negareh_section_hub_language() {
	$language = defined( 'ICL_LANGUAGE_CODE' ) ? ICL_LANGUAGE_CODE : 'en';
	return in_array( $language, array( 'en', 'de', 'fa' ), true ) ? $language : 'en';
}

function negareh_section_hub_group( $page_id ) {
	$slug = get_post_field( 'post_name', $page_id );
	$map  = array(
		'works'          => array( 'works', 'asar-ostadan', 'werke-der-meister' ),
		'awards'         => array( 'art-awards', 'javayez-honari', 'kunstpreise' ),
		'events'         => array( 'events', 'roydadha', 'veranstaltungen' ),
		'community'      => array( 'community', 'anjoman', 'gemeinschaft' ),
		'press'          => array( 'press-coverage', 'pooshesh-rasanei', 'presseberichte' ),
	);

	foreach ( $map as $group => $slugs ) {
		if ( in_array( $slug, $slugs, true ) ) {
			return $group;
		}
	}

	return '';
}

function negareh_section_hub_copy( $group, $language ) {
	$copy = array(
		'en' => array(
			'works'     => array( 'title' => 'Works of Masters', 'label' => 'Masters & artworks', 'intro' => 'Explore selected works by Negareh Parsian masters across Persian miniature painting, illumination and carpet design.', 'card' => 'View a curated selection of works, techniques and artistic themes.', 'action' => 'Explore works' ),
			'awards'    => array( 'title' => 'Art Awards', 'label' => 'Recognition', 'intro' => 'Discover awards, distinctions and certificates received by the academy’s masters.', 'card' => 'Review selected awards, distinctions and certificates of appreciation.', 'action' => 'View awards' ),
			'events'    => array( 'title' => 'Events', 'label' => 'Exhibitions & activities', 'intro' => 'Follow exhibitions, workshops and international activities connected with Negareh Parsian.', 'card' => 'Explore exhibitions, workshops and cultural activities in Iran and abroad.', 'action' => 'View events' ),
			'community' => array( 'title' => 'Community', 'label' => 'The academy community', 'intro' => 'A growing community of students learning, practising and sharing Iranian art together.' ),
			'press'     => array( 'title' => 'Press Coverage', 'label' => 'Press & media', 'intro' => 'Read selected interviews, reports and magazine coverage of Negareh Parsian masters.', 'card' => 'Browse selected interviews, reports and features published in the media.', 'action' => 'Read coverage' ),
		),
		'de' => array(
			'works'     => array( 'title' => 'Werke der Meister', 'label' => 'Meister und Werke', 'intro' => 'Entdecken Sie ausgewählte Werke der Meister von Negareh Parsian aus persischer Miniaturmalerei, Buchmalerei und Teppichdesign.', 'card' => 'Eine kuratierte Auswahl von Werken, Techniken und künstlerischen Themen.', 'action' => 'Werke entdecken' ),
			'awards'    => array( 'title' => 'Kunstpreise', 'label' => 'Anerkennung', 'intro' => 'Entdecken Sie Preise, Auszeichnungen und Urkunden der Meister unserer Akademie.', 'card' => 'Ausgewählte Preise, Ehrungen und Anerkennungsurkunden im Überblick.', 'action' => 'Auszeichnungen ansehen' ),
			'events'    => array( 'title' => 'Veranstaltungen', 'label' => 'Ausstellungen und Aktivitäten', 'intro' => 'Erfahren Sie mehr über Ausstellungen, Workshops und internationale Aktivitäten von Negareh Parsian.', 'card' => 'Ausstellungen, Workshops und kulturelle Aktivitäten im In- und Ausland.', 'action' => 'Veranstaltungen ansehen' ),
			'community' => array( 'title' => 'Gemeinschaft', 'label' => 'Gemeinschaft der Akademie', 'intro' => 'Eine wachsende Gemeinschaft von Lernenden, die iranische Kunst gemeinsam studieren, praktizieren und weitergeben.' ),
			'press'     => array( 'title' => 'Presseberichte', 'label' => 'Presse und Medien', 'intro' => 'Lesen Sie ausgewählte Interviews, Berichte und Magazinbeiträge über die Meister von Negareh Parsian.', 'card' => 'Ausgewählte Interviews, Berichte und Beiträge aus Presse und Medien.', 'action' => 'Presseberichte lesen' ),
		),
		'fa' => array(
			'works'     => array( 'title' => 'آثار استادان', 'label' => 'استادان و آثار', 'intro' => 'گزیده‌ای از آثار استادان نگاره پارسیان در نگارگری ایرانی، تذهیب و طراحی فرش را ببینید.', 'card' => 'منتخبی از آثار، شیوه‌ها و مضامین هنری این استاد را مشاهده کنید.', 'action' => 'مشاهده آثار' ),
			'awards'    => array( 'title' => 'جوایز هنری', 'label' => 'افتخارات هنری', 'intro' => 'با جوایز، افتخارات و لوح‌های تقدیر استادان آکادمی آشنا شوید.', 'card' => 'مجموعه‌ای از جوایز، افتخارات و لوح‌های تقدیر این استاد را مرور کنید.', 'action' => 'مشاهده جوایز' ),
			'events'    => array( 'title' => 'رویدادها', 'label' => 'نمایشگاه‌ها و فعالیت‌ها', 'intro' => 'نمایشگاه‌ها، کارگاه‌ها و فعالیت‌های بین‌المللی نگاره پارسیان را دنبال کنید.', 'card' => 'نمایشگاه‌ها، کارگاه‌ها و فعالیت‌های فرهنگی در ایران و جهان را ببینید.', 'action' => 'مشاهده رویدادها' ),
			'community' => array( 'title' => 'انجمن', 'label' => 'جامعه آکادمی', 'intro' => 'جامعه‌ای پویا از هنرجویانی که هنر ایرانی را در کنار یکدیگر می‌آموزند، تمرین می‌کنند و به اشتراک می‌گذارند.' ),
			'press'     => array( 'title' => 'پوشش رسانه‌ای', 'label' => 'رسانه و مطبوعات', 'intro' => 'گزیده‌ای از گفت‌وگوها، گزارش‌ها و مطالب منتشرشده درباره استادان نگاره پارسیان را بخوانید.', 'card' => 'گزیده‌ای از گفت‌وگوها، گزارش‌ها و مطالب منتشرشده در رسانه‌ها را بخوانید.', 'action' => 'مطالعه پوشش رسانه‌ای' ),
		),
	);

	return isset( $copy[ $language ][ $group ] ) ? $copy[ $language ][ $group ] : $copy['en'][ $group ];
}

function negareh_section_hub_children( $page_id ) {
	return get_posts(
		array(
			'post_type'        => 'page',
			'post_status'      => 'publish',
			'post_parent'      => $page_id,
			'posts_per_page'   => 50,
			'orderby'          => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
			'suppress_filters' => false,
		)
	);
}

function negareh_section_hub_template( $template ) {
	if ( negareh_section_hub_page_id() ) {
		$candidate = get_stylesheet_directory() . '/template-parts/section-hub.php';
		if ( file_exists( $candidate ) ) {
			return $candidate;
		}
	}

	return $template;
}
add_filter( 'template_include', 'negareh_section_hub_template', PHP_INT_MAX );

function negareh_enqueue_section_hub_assets() {
	if ( ! negareh_section_hub_page_id() ) {
		return;
	}

	$path = get_stylesheet_directory() . '/assets/css/negareh-section-hubs.css';
	wp_enqueue_style(
		'negareh-section-hubs',
		get_stylesheet_directory_uri() . '/assets/css/negareh-section-hubs.css',
		array( 'avia-style' ),
		file_exists( $path ) ? filemtime( $path ) : null
	);
}
add_action( 'wp_enqueue_scripts', 'negareh_enqueue_section_hub_assets', 30 );

