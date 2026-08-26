<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$copy     = negareh_home_copy();
$language = defined( 'ICL_LANGUAGE_CODE' ) ? ICL_LANGUAGE_CODE : 'en';
$is_rtl   = 'fa' === $language;

$localized_url = static function ( $path ) use ( $language ) {
	$url = home_url( $path );
	return apply_filters( 'wpml_permalink', $url, $language );
};

$ticker_paths = array( '/events/', '/community/', '/events/', '/works/the-artworks-of-master-mostafa-aghamiri/', '/works/the-artworks-of-master-sara-mirnezami/', '/art-awards/', '/press-coverage/' );
$artworks     = array( 'A-2.webp', 'E-1.webp', 'D.webp', 'C-1.webp', 'G.webp', 'artwork-04.webp', 'artwork-06.webp', 'artwork-07.webp' );
$masters     = array(
	array(
		'id'         => 'ne-master-profile-title',
		'class'      => '',
		'image'      => '/wp-content/uploads/2026/08/master-profile-main.webp',
		'image_size' => array( 1200, 1500 ),
		'loading'    => 'lazy',
		'name'       => $copy['mostafa_name'],
		'role'       => $copy['mostafa_role'],
		'caption'    => $copy['mostafa_caption'],
		'bio'        => array( $copy['mostafa_bio_1'], $copy['mostafa_bio_2'] ),
		'highlights' => $copy['mostafa_highlights'],
		'works_path' => '/works/works-of-mostafa-aghamiri/',
	),
	array(
		'id'         => 'ne-sara-profile-title',
		'class'      => ' ne-master-profile--sara',
		'image'      => '/wp-content/uploads/2026/08/ostad-portrait-500h.webp',
		'image_size' => array( 800, 1000 ),
		'loading'    => 'lazy',
		'name'       => $copy['sara_name'],
		'role'       => $copy['sara_role'],
		'caption'    => $copy['sara_caption'],
		'bio'        => array( $copy['sara_bio_1'], $copy['sara_bio_2'] ),
		'highlights' => $copy['sara_highlights'],
		'works_path' => '/works/',
	),
);
?>
<section class="np-hero">
	<picture class="np-hero-picture" aria-hidden="true">
		<source media="(max-width: 767px)" srcset="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/hero-mobile.avif' ); ?>" type="image/avif">
		<source media="(max-width: 767px)" srcset="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/hero-mobile.webp' ); ?>" type="image/webp">
		<source srcset="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/hero-desktop.avif' ); ?>" type="image/avif">
		<img class="np-hero-bg" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/hero-desktop.webp' ); ?>" alt="" width="1920" height="1080" loading="eager" fetchpriority="high" decoding="async">
	</picture>
	<canvas class="np-dust" aria-hidden="true"></canvas>
	<div class="np-hero-stage">
		<div class="np-hero-copy"><h1><?php echo esc_html( $copy['brand'] ); ?><?php if ( '' !== $copy['hero_subtitle'] ) : ?><span class="np-hero-subtitle"><?php echo esc_html( $copy['hero_subtitle'] ); ?></span><?php endif; ?></h1><p class="np-hero-desc"><?php echo esc_html( $copy['hero_description'] ); ?></p></div>
	</div>
	<div class="np-ticker" aria-label="<?php echo esc_attr( $copy['highlights_label'] ); ?>"><div class="np-ticker-track">
		<?php for ( $copy_index = 0; $copy_index < 2; $copy_index++ ) : ?>
			<?php foreach ( $copy['ticker'] as $index => $label ) : ?>
				<a class="np-ticker-item" href="<?php echo esc_url( $localized_url( $ticker_paths[ $index ] ) ); ?>"<?php echo 1 === $copy_index ? ' aria-hidden="true" tabindex="-1"' : ''; ?>><span><?php echo esc_html( $label ); ?></span></a>
			<?php endforeach; ?>
		<?php endfor; ?>
	</div></div>
</section>

<section class="np-academy" aria-labelledby="np-academy-title">
	<div class="np-academy-orbit np-academy-orbit--left"><img src="/wp-content/uploads/2026/08/aghamiri-se-4-1-mobile.webp" alt="" width="420" height="560" loading="lazy" decoding="async"></div>
	<div class="np-academy-core"><p class="np-eyebrow"><?php echo esc_html( $copy['academy_eyebrow'] ); ?></p><h2 id="np-academy-title"><?php echo wp_kses_post( $copy['academy_title'] ); ?></h2><p><?php echo esc_html( $copy['academy_intro'] ); ?></p><a class="np-academy-link" href="<?php echo esc_url( $localized_url( '/works/' ) ); ?>"><?php echo esc_html( $copy['academy_link'] ); ?> <span aria-hidden="true">↗</span></a></div>
	<div class="np-academy-orbit np-academy-orbit--right"><img src="/wp-content/uploads/2026/08/ag-ne-01-mobile.webp" alt="" width="420" height="560" loading="lazy" decoding="async"></div>
</section>

<section class="np-masters np-carpet" aria-labelledby="np-carpet-title">
	<div class="np-masters-intro"><p class="np-eyebrow"><?php echo esc_html( $copy['works_eyebrow'] ); ?></p><h2 id="np-carpet-title"><?php echo wp_kses_post( $copy['carpet_title'] ); ?></h2><p class="np-masters-note"><?php echo esc_html( $copy['carpet_note'] ); ?></p></div>
	<div class="np-carpet-scroller" tabindex="0" aria-label="<?php echo esc_attr( $copy['carpet_label'] ); ?>"><div class="np-carpet-track">
		<?php foreach ( $artworks as $index => $image ) : ?>
			<a class="np-carpet-card" href="<?php echo esc_url( $localized_url( '/works/' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( $copy['artwork_label'], $index + 1 ) ); ?>"><img src="<?php echo esc_url( '/wp-content/uploads/2026/08/' . $image ); ?>" alt="<?php echo esc_attr( sprintf( $copy['artwork_label'], $index + 1 ) ); ?>" width="900" height="900" sizes="(max-width: 767px) 360px, (max-width: 1199px) 432px, 27rem" loading="lazy" decoding="async"><span aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span></a>
		<?php endforeach; ?>
	</div></div>
	<p class="np-carpet-hint"><?php echo esc_html( $copy['explore'] ); ?> <span aria-hidden="true">↔</span></p>
</section>

<?php foreach ( $masters as $master ) : ?>
	<section class="ne-master-profile<?php echo esc_attr( $master['class'] ); ?>" aria-labelledby="<?php echo esc_attr( $master['id'] ); ?>">
		<div class="ne-master-profile__shell">
			<figure class="ne-master-profile__portrait"><div class="ne-master-profile__portrait-frame"><img src="<?php echo esc_url( $master['image'] ); ?>" alt="<?php echo esc_attr( $master['name'] ); ?>" width="<?php echo esc_attr( $master['image_size'][0] ); ?>" height="<?php echo esc_attr( $master['image_size'][1] ); ?>" loading="<?php echo esc_attr( $master['loading'] ); ?>" decoding="async"></div><figcaption><?php echo esc_html( $master['caption'] ); ?></figcaption></figure>
			<div class="ne-master-profile__content">
				<p class="ne-master-profile__eyebrow"><?php echo esc_html( $copy['meet_master'] ); ?></p><h2 id="<?php echo esc_attr( $master['id'] ); ?>"><?php echo esc_html( $master['name'] ); ?></h2><p class="ne-master-profile__role"><?php echo esc_html( $master['role'] ); ?></p><span class="ne-master-profile__rule" aria-hidden="true"></span>
				<div class="ne-master-profile__copy"><?php foreach ( $master['bio'] as $paragraph ) : ?><p><?php echo wp_kses_post( $paragraph ); ?></p><?php endforeach; ?></div>
				<ul class="ne-master-profile__highlights"><?php foreach ( $master['highlights'] as $highlight ) : ?><li><?php echo esc_html( $highlight ); ?></li><?php endforeach; ?></ul>
				<div class="ne-master-profile__actions"><a class="ne-master-profile__primary-action" href="<?php echo esc_url( $localized_url( $master['works_path'] ) ); ?>"><?php echo esc_html( $copy['view_works'] ); ?> <span aria-hidden="true"><?php echo $is_rtl ? '←' : '→'; ?></span></a><a class="ne-master-profile__secondary-action" href="<?php echo esc_url( $localized_url( '/events/' ) ); ?>"><?php echo esc_html( $copy['view_exhibitions'] ); ?> <span aria-hidden="true">↗</span></a></div>
			</div>
		</div>
	</section>
<?php endforeach; ?>

<div class="np-quote"><div><blockquote><?php echo esc_html( $copy['quote'] ); ?></blockquote><p><?php echo esc_html( $copy['brand'] ); ?></p></div></div>
<div class="np-marquee" aria-label="<?php echo esc_attr( $copy['highlights_label'] ); ?>"><div class="np-marquee-track">
	<?php for ( $copy_index = 0; $copy_index < 2; $copy_index++ ) : ?><div class="np-marquee-item"<?php echo 1 === $copy_index ? ' aria-hidden="true"' : ''; ?>><img src="/wp-content/uploads/2026/08/E-1.webp" alt="" width="900" height="900" loading="lazy" decoding="async"><?php echo esc_html( $copy['marquee_1'] ); ?></div><div class="np-marquee-item"<?php echo 1 === $copy_index ? ' aria-hidden="true"' : ''; ?>><img src="/wp-content/uploads/2026/08/A-2.webp" alt="" width="900" height="900" loading="lazy" decoding="async"><?php echo esc_html( $copy['marquee_2'] ); ?></div><?php endfor; ?>
</div></div>

