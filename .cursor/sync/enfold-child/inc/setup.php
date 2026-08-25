<?php
defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_child_theme_textdomain( 'enfold-child', get_stylesheet_directory() . '/languages' );
		add_theme_support( 'avia_template_builder_custom_css' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'editor-styles' );
	}
);

/**
 * Remove Enfold's documented Kriesi socket credit. Copyright text stays.
 */
add_filter( 'kriesi_backlink', '__return_empty_string' );

function pc_home_img_url( $filename ) {
	$filename = ltrim( (string) $filename, '/' );

	return esc_url( home_url( '/h/assets/images/' . sanitize_file_name( $filename ) ) );
}

function pc_home_link( $path ) {
	$path = '/' . ltrim( (string) $path, '/' );

	return esc_url( home_url( $path ) );
}

function pc_home_strings() {
	static $strings = null;

	if ( null !== $strings ) {
		return $strings;
	}

	$catalog = array(
		'en' => array(
			'hero_title'      => 'N G A R E H  P A R S I A N',
			'hero_desc'       => 'Negareh parsian Academy; Specialized team for miniature, illumination and carpet design in Iran',
			'intro_heading'   => 'Iranian Art <em>Academy</em>',
			'intro_text'      => 'Iranian art education with clear paths, experienced teachers, and purposeful practice. Explore miniature painting, illumination, carpet design, and drawing foundations with experienced masters.',
			'intro_cta'       => 'Works of masters',
			'gallery_eyebrow' => 'NEGAREH PARSIAN',
			'gallery_heading' => 'Masters’ Works',
			'master_name_1'   => 'Master',
			'master_name_2'   => 'Aghamiri',
			'master_bio'      => 'Master Mostafa (Hamid) Aghamiri was born into a family of artists and athletes in 1967. His practice spans Persian miniature, illumination, carpet design, illustrated manuscripts, and traditional Iranian design.',
			'master_cta'      => 'Meet the Master',
			'slider_cta'      => 'View Artwork',
			'slider_nav'      => 'Works of masters',
			'about_since'     => 'Iranian Art Academy · since',
			'about_year'      => '2010',
			'about_text'      => 'Sara Mirnezami is a carpet designer, researcher and university professor. Her artistic and academic career includes more than 50 national and international exhibitions, teaching, writing, editing, and exhibition juries.',
			'marquee_a'       => 'Academy',
			'marquee_b'       => 'Highlights',
			'slides'          => array(
				array( 'title' => 'Carpet Design', 'img' => 'A-2.webp' ),
				array( 'title' => 'Persian Miniature Art', 'img' => 'Ne-0009.webp' ),
				array( 'title' => 'Miniature Painting', 'img' => 'Ne-0014.webp' ),
				array( 'title' => 'Carpet Design', 'img' => 'C-1.webp' ),
				array( 'title' => 'Carpet Design', 'img' => 'D.webp' ),
			),
			'ticker'          => array(
				array( 'label' => 'Events', 'href' => '/events/' ),
				array( 'label' => '+950', 'suffix' => 'Active Students', 'href' => '/community/' ),
				array( 'label' => 'Exhibition in Germany', 'href' => '/events/' ),
				array( 'label' => 'Works by Master Aghamiri', 'href' => '/works/the-artworks-of-master-mostafa-aghamiri/' ),
				array( 'label' => 'Works by Master Mirnezami', 'href' => '/works/the-artworks-of-master-sara-mirnezami/' ),
				array( 'label' => '+20', 'suffix' => 'Art Awards', 'href' => '/art-awards/' ),
				array( 'label' => 'Press Coverage', 'href' => '/press-coverage/' ),
			),
			'marquee'         => array(
				array( 'title' => 'Events', 'line1' => 'Cultural & Art Events', 'line2' => 'Negareh Parsian', 'img' => 'A-2.webp', 'href' => '/events/' ),
				array( 'title' => '+950 Active Students', 'line1' => 'Academy Community', 'line2' => 'Negareh Parsian', 'img' => 'Ne-0009.webp', 'href' => '/community/' ),
				array( 'title' => 'Exhibition in Germany', 'line1' => 'International Events', 'line2' => 'Negareh Parsian', 'img' => 'Ne-0014.webp', 'href' => '/events/' ),
				array( 'title' => 'Works by Master Aghamiri', 'line1' => 'Miniature · Illumination · Carpet Design', 'line2' => 'Negareh Parsian', 'img' => 'C-1.webp', 'href' => '/works/the-artworks-of-master-mostafa-aghamiri/' ),
				array( 'title' => 'Works by Master Mirnezami', 'line1' => 'Carpet Design · Research · Education', 'line2' => 'Negareh Parsian', 'img' => 'D.webp', 'href' => '/works/the-artworks-of-master-sara-mirnezami/' ),
				array( 'title' => '+20 Art Awards', 'line1' => 'Awards & Recognition', 'line2' => 'Negareh Parsian', 'img' => 'E-1.webp', 'href' => '/art-awards/' ),
				array( 'title' => 'Press Coverage', 'line1' => 'Academy News', 'line2' => 'Negareh Parsian', 'img' => 'Ne-0015.webp', 'href' => '/press-coverage/' ),
			),
		),
		'de' => array(
			'hero_title'      => 'N E G A R E H  P A R S I A N',
			'hero_desc'       => 'Negareh Parsian Akademie; Spezialisiertes Team für Miniatur, Illumination und Teppichdesign im Iran',
			'intro_heading'   => 'Iranische Kunst <em>Akademie</em>',
			'intro_text'      => 'Iranische Kunstausbildung mit klaren Wegen, erfahrenen Lehrern und zielgerichtetem Üben.',
			'intro_cta'       => 'Werke der Meister',
			'gallery_eyebrow' => 'NEGAREH PARSIAN',
			'gallery_heading' => 'Meisterwerke',
			'master_name_1'   => 'Meister',
			'master_name_2'   => 'Aghamiri',
			'master_bio'      => 'Meister Mostafa (Hamid) Aghamiri wurde 1967 in eine Familie von Künstlern und Sportlern geboren.',
			'master_cta'      => 'Meister kennenlernen',
			'slider_cta'      => 'Werk ansehen',
			'slider_nav'      => 'Werke der Meister',
			'about_since'     => 'Iranische Kunstakademie · seit',
			'about_year'      => '2010',
			'about_text'      => 'Sara Mirnezami ist Teppichdesignerin, Forscherin und Universitätsprofessorin.',
			'marquee_a'       => 'Akademie',
			'marquee_b'       => 'Highlights',
			'slides'          => array(
				array( 'title' => 'Teppichdesign', 'img' => 'A-2.webp' ),
				array( 'title' => 'Persische Miniaturkunst', 'img' => 'Ne-0009.webp' ),
				array( 'title' => 'Miniaturmalerei', 'img' => 'Ne-0014.webp' ),
				array( 'title' => 'Teppichdesign', 'img' => 'C-1.webp' ),
				array( 'title' => 'Teppichdesign', 'img' => 'D.webp' ),
			),
			'ticker'          => array(
				array( 'label' => 'Veranstaltungen', 'href' => '/de/events/' ),
				array( 'label' => '+950', 'suffix' => 'Aktive Studierende', 'href' => '/de/community/' ),
				array( 'label' => 'Ausstellung in Deutschland', 'href' => '/de/events/' ),
				array( 'label' => 'Werke von Meister Aghamiri', 'href' => '/de/works/the-artworks-of-master-mostafa-aghamiri/' ),
				array( 'label' => 'Werke von Meister Mirnezami', 'href' => '/de/works/the-artworks-of-master-sara-mirnezami/' ),
				array( 'label' => '+20', 'suffix' => 'Kunstpreise', 'href' => '/de/art-awards/' ),
				array( 'label' => 'Presse', 'href' => '/de/press-coverage/' ),
			),
			'marquee'         => array(
				array( 'title' => 'Veranstaltungen', 'line1' => 'Kulturelle & künstlerische Events', 'line2' => 'Negareh Parsian', 'img' => 'A-2.webp', 'href' => '/de/events/' ),
				array( 'title' => '+950 Aktive Studierende', 'line1' => 'Akademie-Community', 'line2' => 'Negareh Parsian', 'img' => 'Ne-0009.webp', 'href' => '/de/community/' ),
				array( 'title' => 'Ausstellung in Deutschland', 'line1' => 'Internationale Events', 'line2' => 'Negareh Parsian', 'img' => 'Ne-0014.webp', 'href' => '/de/events/' ),
				array( 'title' => 'Werke von Meister Aghamiri', 'line1' => 'Miniatur · Illumination · Teppichdesign', 'line2' => 'Negareh Parsian', 'img' => 'C-1.webp', 'href' => '/de/works/the-artworks-of-master-mostafa-aghamiri/' ),
				array( 'title' => 'Werke von Meister Mirnezami', 'line1' => 'Teppichdesign · Forschung · Lehre', 'line2' => 'Negareh Parsian', 'img' => 'D.webp', 'href' => '/de/works/the-artworks-of-master-sara-mirnezami/' ),
				array( 'title' => '+20 Kunstpreise', 'line1' => 'Auszeichnungen', 'line2' => 'Negareh Parsian', 'img' => 'E-1.webp', 'href' => '/de/art-awards/' ),
				array( 'title' => 'Presse', 'line1' => 'Akademie-News', 'line2' => 'Negareh Parsian', 'img' => 'Ne-0015.webp', 'href' => '/de/press-coverage/' ),
			),
		),
		'fa' => array(
			'hero_title'      => 'N G A R E H  P A R S I A N',
			'hero_desc'       => 'آکادمی نگاره پارسیان؛ تیم تخصصی مینیاتور، تذهیب و طراحی فرش در ایران',
			'intro_heading'   => 'آکادمی هنر <em>ایرانی</em>',
			'intro_text'      => 'آموزش هنر ایرانی با مسیرهای روشن، اساتید باتجربه و تمرین هدفمند.',
			'intro_cta'       => 'آثار اساتید',
			'gallery_eyebrow' => 'NEGAREH PARSIAN',
			'gallery_heading' => 'آثار اساتید',
			'master_name_1'   => 'استاد',
			'master_name_2'   => 'اغیری',
			'master_bio'      => 'استاد مصطفی (حمید) اغیری در سال ۱۳۴۶ در خانواده‌ای هنرمند و ورزشکار متولد شد.',
			'master_cta'      => 'آشنایی با استاد',
			'slider_cta'      => 'مشاهده اثر',
			'slider_nav'      => 'آثار اساتید',
			'about_since'     => 'آکادمی هنر ایرانی · از',
			'about_year'      => '۱۳۸۹',
			'about_text'      => 'سارا میرنعظمی طراح فرش، پژوهشگر و استاد دانشگاه است.',
			'marquee_a'       => 'آکادمی',
			'marquee_b'       => 'برجسته‌ها',
			'slides'          => array(
				array( 'title' => 'طراحی فرش', 'img' => 'A-2.webp' ),
				array( 'title' => 'هنر مینیاتور ایرانی', 'img' => 'Ne-0009.webp' ),
				array( 'title' => 'نگارگری مینیاتور', 'img' => 'Ne-0014.webp' ),
				array( 'title' => 'طراحی فرش', 'img' => 'C-1.webp' ),
				array( 'title' => 'طراحی فرش', 'img' => 'D.webp' ),
			),
			'ticker'          => array(
				array( 'label' => 'رویدادها', 'href' => '/fa/events/' ),
				array( 'label' => '+950', 'suffix' => 'هنرجو فعال', 'href' => '/fa/community/' ),
				array( 'label' => 'نمایشگاه در آلمان', 'href' => '/fa/events/' ),
				array( 'label' => 'آثار استاد اغیری', 'href' => '/fa/works/the-artworks-of-master-mostafa-aghamiri/' ),
				array( 'label' => 'آثار استاد میرنعظمی', 'href' => '/fa/works/the-artworks-of-master-sara-mirnezami/' ),
				array( 'label' => '+20', 'suffix' => 'جایزه هنری', 'href' => '/fa/art-awards/' ),
				array( 'label' => 'بازتاب رسانه‌ای', 'href' => '/fa/press-coverage/' ),
			),
			'marquee'         => array(
				array( 'title' => 'رویدادها', 'line1' => 'رویدادهای فرهنگی و هنری', 'line2' => 'Negareh Parsian', 'img' => 'A-2.webp', 'href' => '/fa/events/' ),
				array( 'title' => '+950 هنرجو فعال', 'line1' => 'جامعه آکادمی', 'line2' => 'Negareh Parsian', 'img' => 'Ne-0009.webp', 'href' => '/fa/community/' ),
				array( 'title' => 'نمایشگاه در آلمان', 'line1' => 'رویدادهای بین‌المللی', 'line2' => 'Negareh Parsian', 'img' => 'Ne-0014.webp', 'href' => '/fa/events/' ),
				array( 'title' => 'آثار استاد اغیری', 'line1' => 'مینیاتور · تذهیب · طراحی فرش', 'line2' => 'Negareh Parsian', 'img' => 'C-1.webp', 'href' => '/fa/works/the-artworks-of-master-mostafa-aghamiri/' ),
				array( 'title' => 'آثار استاد میرنعظمی', 'line1' => 'طراحی فرش · پژوهش · آموزش', 'line2' => 'Negareh Parsian', 'img' => 'D.webp', 'href' => '/fa/works/the-artworks-of-master-sara-mirnezami/' ),
				array( 'title' => '+20 جایزه هنری', 'line1' => 'افتخارات و جوایز', 'line2' => 'Negareh Parsian', 'img' => 'E-1.webp', 'href' => '/fa/art-awards/' ),
				array( 'title' => 'بازتاب رسانه‌ای', 'line1' => 'اخبار آکادمی', 'line2' => 'Negareh Parsian', 'img' => 'Ne-0015.webp', 'href' => '/fa/press-coverage/' ),
			),
		),
	);

	$lang    = pc_get_current_language();
	$strings = $catalog[ $lang ] ?? $catalog['en'];

	return apply_filters( 'pc_home_strings', $strings, $lang );
}

function pc_home_gallery_images() {
	return array( 'A-2.webp', 'Ne-0009.webp', 'Ne-0014.webp', 'C-1.webp', 'D.webp', 'E-1.webp', 'Ne-0015.webp' );
}
