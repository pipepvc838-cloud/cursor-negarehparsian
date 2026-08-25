<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $avia_config;

$page_id  = negareh_section_hub_page_id();
$group    = negareh_section_hub_group( $page_id );
$language = negareh_section_hub_language();
$copy     = negareh_section_hub_copy( $group, $language );
$children = 'community' === $group ? array() : negareh_section_hub_children( $page_id );
$content_page_id = $page_id;

if ( 'community' === $group && false === strpos( (string) get_post_field( 'post_content', $content_page_id ), 'avia-gallery' ) && has_filter( 'wpml_object_id' ) ) {
	$content_page_id = (int) apply_filters( 'wpml_object_id', $page_id, 'page', true, 'en' );
}

get_header();
do_action( 'ava_page_template_after_header' );

if ( 'no' !== get_post_meta( $page_id, 'header', true ) ) {
	echo avia_title( array( 'title' => $copy['title'], 'link' => get_permalink( $page_id ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

do_action( 'ava_after_main_title' );
$main_class = apply_filters( 'avf_custom_main_classes', 'av-main-page', 'section-hub.php' );
?>
<div class="container_wrap container_wrap_first main_color <?php avia_layout_class( 'main' ); ?>">
	<div class="container">
		<main class="template-page content units negareh-hub-main <?php avia_layout_class( 'content' ); ?> <?php echo esc_attr( $main_class ); ?>" <?php avia_markup_helper( array( 'context' => 'content', 'post_type' => 'page' ) ); ?>>
			<article class="negareh-hub negareh-hub--<?php echo esc_attr( $group ); ?>" aria-labelledby="negareh-hub-heading">
				<header class="negareh-hub__intro">
					<p class="negareh-hub__eyebrow"><?php echo esc_html( $copy['label'] ); ?></p>
					<h2 id="negareh-hub-heading"><?php echo esc_html( $copy['title'] ); ?></h2>
					<p class="negareh-hub__lead"><?php echo esc_html( $copy['intro'] ); ?></p>
				</header>

				<?php if ( 'community' === $group ) : ?>
					<div class="negareh-hub__community entry-content-wrapper">
						<?php echo apply_filters( 'the_content', get_post_field( 'post_content', $content_page_id ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				<?php elseif ( $children ) : ?>
					<div class="negareh-hub__grid">
						<?php foreach ( $children as $index => $child ) : ?>
							<article class="negareh-hub-card">
								<p class="negareh-hub-card__index" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></p>
								<h3 class="negareh-hub-card__title"><a href="<?php echo esc_url( get_permalink( $child ) ); ?>"><?php echo esc_html( get_the_title( $child ) ); ?></a></h3>
								<p class="negareh-hub-card__description"><?php echo esc_html( $copy['card'] ); ?></p>
								<a class="negareh-hub-card__link" href="<?php echo esc_url( get_permalink( $child ) ); ?>">
									<span><?php echo esc_html( $copy['action'] ); ?></span><span aria-hidden="true">→</span>
								</a>
							</article>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</article>
		</main>
		<?php
		$avia_config['currently_viewing'] = 'page';
		get_sidebar();
		?>
	</div>
</div>
<?php get_footer(); ?>

