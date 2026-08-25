<?php
defined( 'ABSPATH' ) || exit;

$s       = pc_home_strings();
$ticker  = $s['ticker'];
$marquee = $s['marquee'];
$slides  = $s['slides'];
$gallery = pc_home_gallery_images();
$featured_artworks = pc_home_featured_artworks();
?>
<div class="pc-home-page" id="pc-home-page">
	<section class="home_hero" aria-label="<?php echo esc_attr__( 'Homepage hero', 'enfold-child' ); ?>">
		<picture class="np-hero-bg-picture">
			<source media="(max-width: 767px)" srcset="<?php echo pc_home_img_url( 'hero-bg-mobile.webp' ); ?>" type="image/webp" />
			<img class="np-hero-bg-img" src="<?php echo pc_home_img_url( 'hero-bg-desktop.webp' ); ?>" alt="" width="1600" height="900" decoding="async" fetchpriority="high" loading="eager" />
		</picture>
		<div class="np-ppt-hero-stage">
			<div class="np-ppt-hero-artwrap">
				<img class="np-ppt-hero-art" src="<?php echo pc_home_img_url( 'ppt-hero-art.webp' ); ?>" alt="<?php esc_attr_e( 'Negareh Parsian carpet artwork', 'enfold-child' ); ?>" width="900" height="900" decoding="async" fetchpriority="high" loading="eager" />
			</div>
			<div class="np-ppt-hero-copy">
				<h1 class="np-ppt-hero-title"><?php echo esc_html( $s['hero_title'] ); ?></h1>
				<p class="np-ppt-hero-desc"><?php echo esc_html( $s['hero_desc'] ); ?></p>
			</div>
		</div>
		<section class="metrics-ticker" aria-label="<?php echo esc_attr__( 'Academy highlights', 'enfold-child' ); ?>">
			<div class="metrics-ticker__viewport">
				<div class="metrics-ticker__track">
					<?php foreach ( array_merge( $ticker, $ticker ) as $index => $item ) : ?>
						<?php
						$is_clone = $index >= count( $ticker );
						$href     = pc_home_link( $item['href'] );
						?>
						<a class="metrics-ticker__item" href="<?php echo esc_url( $href ); ?>"<?php echo $is_clone ? ' aria-hidden="true" tabindex="-1"' : ''; ?>>
							<?php if ( ! empty( $item['suffix'] ) ) : ?>
								<strong><?php echo esc_html( $item['label'] ); ?></strong>
								<span><?php echo esc_html( $item['suffix'] ); ?></span>
							<?php else : ?>
								<span><?php echo esc_html( $item['label'] ); ?></span>
							<?php endif; ?>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	</section>

	<section class="home_featured" aria-labelledby="pc-featured-heading">
		<div class="home_featured_container">
			<header class="home_featured_header">
				<p class="home_featured_eyebrow"><?php echo esc_html( $s['gallery_eyebrow'] ); ?></p>
				<h2 id="pc-featured-heading"><?php echo esc_html( $s['gallery_heading'] ); ?></h2>
				<a class="home_featured_link" href="<?php echo esc_url( pc_home_link( '/works/' ) ); ?>">
					<span><?php echo esc_html( $s['intro_cta'] ); ?></span>
					<span aria-hidden="true">↗</span>
				</a>
			</header>
			<div class="home_featured_grid">
				<?php foreach ( $featured_artworks as $artwork ) : ?>
					<article class="artwork-card">
						<a class="artwork-card__link" href="<?php echo esc_url( pc_home_link( $artwork['href'] ) ); ?>">
							<figure class="artwork-card__media">
								<img src="<?php echo pc_home_img_url( $artwork['img'] ); ?>" alt="<?php echo esc_attr( $artwork['title'] . ' — ' . $artwork['artist'] ); ?>" width="640" height="800" loading="lazy" decoding="async" />
							</figure>
							<div class="artwork-card__body">
								<p class="artwork-card__category"><?php echo esc_html( $artwork['category'] ); ?></p>
								<h3><?php echo esc_html( $artwork['title'] ); ?></h3>
								<p class="artwork-card__artist"><?php echo esc_html( $artwork['artist'] ); ?></p>
								<span class="artwork-card__cta"><?php echo esc_html( $s['slider_cta'] ); ?> <span aria-hidden="true">↗</span></span>
							</div>
						</a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="home_intro">
		<div class="home_intro_container">
			<div class="home_intro_layout">
				<div class="home_intro_heading_wrap">
					<h2><?php echo wp_kses_post( $s['intro_heading'] ); ?></h2>
				</div>
				<div class="home_intro_image_1_wrap">
					<img class="home_intro_img" src="<?php echo pc_home_img_url( 'C-1.webp' ); ?>" alt="<?php esc_attr_e( 'Persian carpet design', 'enfold-child' ); ?>" width="304" height="304" loading="lazy" decoding="async" />
				</div>
				<div class="home_intro_text_wrap">
					<p class="home_intro_text"><?php echo esc_html( $s['intro_text'] ); ?></p>
					<a class="home_intro_link" href="<?php echo esc_url( pc_home_link( '/works/' ) ); ?>">
						<span class="home_intro_link-icon" aria-hidden="true">↗</span>
						<span><?php echo esc_html( $s['intro_cta'] ); ?></span>
					</a>
				</div>
				<div class="home_intro_image_2_wrap">
					<img class="home_intro_img" src="<?php echo pc_home_img_url( 'D.webp' ); ?>" alt="<?php esc_attr_e( 'Persian carpet design', 'enfold-child' ); ?>" width="304" height="304" loading="lazy" decoding="async" />
				</div>
				<div class="home_intro_image_3_wrap">
					<img class="home_intro_img is-wide" src="<?php echo pc_home_img_url( 'E-1.webp' ); ?>" alt="<?php esc_attr_e( 'Persian carpet design', 'enfold-child' ); ?>" width="528" height="262" loading="lazy" decoding="async" />
				</div>
				<div class="home_intro_image_tablet home_intro_image_tablet--a">
					<img class="home_intro_img" src="<?php echo pc_home_img_url( 'Ne-0009.webp' ); ?>" alt="<?php esc_attr_e( 'Persian miniature art', 'enfold-child' ); ?>" width="304" height="304" loading="lazy" decoding="async" />
				</div>
				<div class="home_intro_image_tablet home_intro_image_tablet--b">
					<img class="home_intro_img" src="<?php echo pc_home_img_url( 'Ne-0014.webp' ); ?>" alt="<?php esc_attr_e( 'Persian miniature painting', 'enfold-child' ); ?>" width="304" height="304" loading="lazy" decoding="async" />
				</div>
			</div>
		</div>
	</section>

	<section class="home_gallery" aria-labelledby="pc-gallery-heading">
		<div class="home_gallery_container">
			<div class="home_gallery_grid">
				<?php foreach ( $gallery as $img ) : ?>
					<img class="home_gallery_img" src="<?php echo pc_home_img_url( $img ); ?>" alt="<?php esc_attr_e( 'Master artwork', 'enfold-child' ); ?>" width="304" height="304" loading="lazy" decoding="async" />
				<?php endforeach; ?>
			</div>
		</div>
		<div class="home_gallery_absolute">
			<div class="home_gallery_eyebrow"><?php echo esc_html( $s['gallery_eyebrow'] ); ?></div>
			<h2 class="home_gallery_heading" id="pc-gallery-heading"><?php echo esc_html( $s['gallery_heading'] ); ?></h2>
		</div>
	</section>

	<section class="home_masterpiece">
		<div class="home_masterpiece_layout">
			<div class="home_masterpiece_title_wrap">
				<div class="home_hue_text"><?php echo esc_html( $s['master_name_1'] ); ?></div>
				<div class="home_hue_text"><?php echo esc_html( $s['master_name_2'] ); ?></div>
			</div>
			<div class="home_masterpiece_text_wrap">
				<p class="home_masterpiece_text"><?php echo esc_html( $s['master_bio'] ); ?></p>
			</div>
			<div class="home_masterpiece_scroll_wrap">
				<div class="home_masterpiece_label"><?php echo esc_html( $s['master_cta'] ); ?></div>
			</div>
		</div>
		<img class="home_masterpiece_img" src="<?php echo pc_home_img_url( 'master-profile-main.webp' ); ?>" alt="<?php esc_attr_e( 'Portrait of Master Mostafa Aghamiri', 'enfold-child' ); ?>" width="1440" height="508" loading="lazy" decoding="async" />
	</section>

	<section class="home_slider" aria-label="<?php echo esc_attr__( 'Featured artworks', 'enfold-child' ); ?>">
		<div class="home_slider_track" tabindex="0">
			<?php foreach ( $slides as $slide ) : ?>
				<article class="home_slider_slide">
					<img class="home_slider_img" src="<?php echo pc_home_img_url( $slide['img'] ); ?>" alt="<?php echo esc_attr( $slide['title'] ); ?>" width="2048" height="1536" loading="lazy" decoding="async" />
					<div class="home_slider_info">
						<h2 class="home_slider_title"><?php echo esc_html( $slide['title'] ); ?></h2>
						<a class="home_slider_link" href="<?php echo esc_url( pc_home_link( '/works/' ) ); ?>"><?php echo esc_html( $s['slider_cta'] ); ?></a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<div class="home_slider_controls">
			<a class="home_slider_nav" href="<?php echo esc_url( pc_home_link( '/works/' ) ); ?>"><?php echo esc_html( $s['slider_nav'] ); ?></a>
		</div>
	</section>

	<section class="home_about">
		<div class="home_about_inner">
			<div class="home_about_bg_wrapper" aria-hidden="true">
				<div class="home_about_bg_text">NEGAREH</div>
				<div class="home_about_bg_text">PARSIAN</div>
			</div>
			<div class="home_about_meta">
				<p class="home_about_since"><?php echo esc_html( $s['about_since'] ); ?></p>
				<div class="home_about_year">©<?php echo esc_html( $s['about_year'] ); ?></div>
			</div>
			<h2 class="home_about_text"><?php echo esc_html( $s['about_text'] ); ?></h2>
			<img class="home_about_img" src="<?php echo pc_home_img_url( 'ostad-portrait-500h.webp' ); ?>" alt="<?php esc_attr_e( 'Portrait of Master Sara Mirnezami', 'enfold-child' ); ?>" width="1440" height="900" loading="lazy" decoding="async" />
		</div>
	</section>

	<section class="marquee_section" aria-labelledby="pc-marquee-heading">
		<div class="marquee_header_container">
			<h2 class="marquee_title" id="pc-marquee-heading">
				<span><?php echo esc_html( $s['marquee_a'] ); ?></span>
				<span class="marquee_title_sep" aria-hidden="true"></span>
				<span><?php echo esc_html( $s['marquee_b'] ); ?></span>
			</h2>
		</div>
		<div class="marquee_bg_wrap">
			<div class="marquee-wrap-overlay" aria-hidden="true"></div>
			<div class="marquee_height">
				<div class="marquee_flex">
					<div class="marquee_track">
						<?php foreach ( array_merge( $marquee, $marquee ) as $index => $panel ) : ?>
							<?php $is_clone = $index >= count( $marquee ); ?>
							<a class="marquee_panel" href="<?php echo esc_url( pc_home_link( $panel['href'] ) ); ?>"<?php echo $is_clone ? ' aria-hidden="true" tabindex="-1"' : ''; ?>>
								<div class="marquee_panel_item">
									<div class="marquee_info">
										<div class="art_title"><?php echo esc_html( $panel['title'] ); ?></div>
										<p><?php echo esc_html( $panel['line1'] ); ?></p>
										<p><?php echo esc_html( $panel['line2'] ); ?></p>
									</div>
									<img class="marquee_image" src="<?php echo pc_home_img_url( $panel['img'] ); ?>" alt="" width="120" height="120" loading="lazy" decoding="async" />
								</div>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>
