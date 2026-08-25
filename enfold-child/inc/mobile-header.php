<?php
/**
 * Mobile header and navigation panel.
 *
 * Enfold builds a different mobile header per language (logo/menu sides follow
 * RTL) and hides its burger overlay behind theme options, which produced a
 * different header on every page. This module renders one markup contract for
 * every language and view, so behaviour is defined only by
 * assets/css/negareh-navigation.css and assets/js/negareh-navigation.js.
 *
 * The breakpoint (below 990px) mirrors Enfold's mobile menu breakpoint and is
 * duplicated in negareh-navigation.css and negareh-navigation.js. Change all
 * three together.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Active front-end language, limited to the languages this site publishes.
 *
 * @return string en|fa|de
 */
function negareh_mobile_header_language() {
	$code = defined( 'ICL_LANGUAGE_CODE' ) ? ICL_LANGUAGE_CODE : substr( (string) get_locale(), 0, 2 );

	return in_array( $code, array( 'fa', 'de' ), true ) ? $code : 'en';
}

/**
 * UI strings for the mobile header.
 *
 * WPML translates content, not theme markup, so the few interface labels the
 * header needs are kept here to avoid a text domain for five strings.
 *
 * @return array<string,string>
 */
function negareh_mobile_header_labels() {
	$strings = array(
		'en' => array(
			'open'        => 'Open menu',
			'close'       => 'Close menu',
			'menu'        => 'Main menu',
			'languages'   => 'Change language',
			'home'        => 'Go to the home page',
			'search'      => 'Search',
			'placeholder' => 'Search the site',
			'expand'      => 'Show submenu of %s',
			'collapse'    => 'Hide submenu of %s',
		),
		'fa' => array(
			'open'        => 'باز کردن منو',
			'close'       => 'بستن منو',
			'menu'        => 'منوی اصلی',
			'languages'   => 'تغییر زبان',
			'home'        => 'رفتن به صفحه اصلی',
			'search'      => 'جستجو',
			'placeholder' => 'جستجو در سایت',
			'expand'      => 'نمایش زیرمنوی %s',
			'collapse'    => 'بستن زیرمنوی %s',
		),
		'de' => array(
			'open'        => 'Menü öffnen',
			'close'       => 'Menü schließen',
			'menu'        => 'Hauptmenü',
			'languages'   => 'Sprache wechseln',
			'home'        => 'Zur Startseite',
			'search'      => 'Suche',
			'placeholder' => 'Website durchsuchen',
			'expand'      => 'Untermenü von %s anzeigen',
			'collapse'    => 'Untermenü von %s ausblenden',
		),
	);

	return $strings[ negareh_mobile_header_language() ];
}

/**
 * Top level menu items with their children, taken from Enfold's main menu.
 *
 * @return array<int,array{item:WP_Post,children:array<int,WP_Post>}>
 */
function negareh_mobile_header_menu() {
	$locations = (array) get_nav_menu_locations();
	$menu_id   = isset( $locations['avia'] ) ? (int) $locations['avia'] : 0;

	if ( ! $menu_id ) {
		foreach ( $locations as $assigned ) {
			if ( $assigned ) {
				$menu_id = (int) $assigned;
				break;
			}
		}
	}

	if ( ! $menu_id ) {
		return array();
	}

	$items = wp_get_nav_menu_items( $menu_id );

	if ( empty( $items ) ) {
		return array();
	}

	$top      = array();
	$children = array();

	foreach ( $items as $item ) {
		// The language switcher lives in the header bar, not in the panel.
		if ( 'wpml_ls_menu_item' === $item->type ) {
			continue;
		}

		if ( in_array( 'noMobile', (array) $item->classes, true ) ) {
			continue;
		}

		$parent = (int) $item->menu_item_parent;

		if ( 0 === $parent ) {
			$top[ (int) $item->ID ] = array(
				'item'     => $item,
				'children' => array(),
			);
			continue;
		}

		$children[ $parent ][] = $item;
	}

	foreach ( $top as $id => $entry ) {
		if ( isset( $children[ $id ] ) ) {
			$top[ $id ]['children'] = $children[ $id ];
		}
	}

	return array_values( $top );
}

/**
 * Languages the visitor can switch to, excluding the active one.
 *
 * @return array<int,array{code:string,name:string,url:string,flag:string}>
 */
function negareh_mobile_header_languages() {
	$languages = apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 0 ) );

	if ( empty( $languages ) || ! is_array( $languages ) ) {
		return array();
	}

	$available = array();

	foreach ( $languages as $language ) {
		if ( ! empty( $language['active'] ) ) {
			continue;
		}

		$available[] = array(
			'code' => isset( $language['language_code'] ) ? $language['language_code'] : '',
			'name' => isset( $language['native_name'] ) ? $language['native_name'] : '',
			'url'  => isset( $language['url'] ) ? $language['url'] : '',
			'flag' => isset( $language['country_flag_url'] ) ? $language['country_flag_url'] : '',
		);
	}

	return $available;
}

/**
 * Header logo URL from Enfold's theme options so both headers stay in sync.
 *
 * @return string
 */
function negareh_mobile_header_logo() {
	$logo = function_exists( 'avia_get_option' ) ? avia_get_option( 'logo' ) : '';

	if ( is_numeric( $logo ) ) {
		$logo = wp_get_attachment_url( (int) $logo );
	}

	return is_string( $logo ) ? $logo : '';
}

/**
 * Render the mobile header. CSS hides it from 990px upwards.
 */
function negareh_render_mobile_header() {
	if ( is_admin() || is_feed() || is_embed() ) {
		return;
	}

	$labels     = negareh_mobile_header_labels();
	$menu       = negareh_mobile_header_menu();
	$languages  = negareh_mobile_header_languages();
	$logo       = negareh_mobile_header_logo();
	$current_id = (int) get_queried_object_id();
	$search_id  = 'np-nav-search';
	?>
	<div class="np-nav" data-np-nav>
		<header class="np-nav__bar">
			<button class="np-nav__burger" type="button" aria-expanded="false" aria-controls="np-nav-panel" data-np-open="<?php echo esc_attr( $labels['open'] ); ?>" data-np-close="<?php echo esc_attr( $labels['close'] ); ?>">
				<span class="np-nav__burger-icon" aria-hidden="true"><span></span><span></span><span></span></span>
				<span class="np-nav__sr" data-np-burger-label><?php echo esc_html( $labels['open'] ); ?></span>
			</button>

			<div class="np-nav__brand">
				<a class="np-nav__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $labels['home'] ); ?>">
					<?php if ( $logo ) : ?>
						<img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="512" height="288" decoding="async" data-no-lazy="1">
					<?php else : ?>
						<span class="np-nav__logo-text"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
					<?php endif; ?>
				</a>

				<?php if ( $languages ) : ?>
					<span class="np-nav__divider" aria-hidden="true"></span>
					<nav class="np-nav__languages" aria-label="<?php echo esc_attr( $labels['languages'] ); ?>">
						<?php foreach ( $languages as $language ) : ?>
							<a class="np-nav__language" href="<?php echo esc_url( $language['url'] ); ?>" hreflang="<?php echo esc_attr( $language['code'] ); ?>" lang="<?php echo esc_attr( $language['code'] ); ?>">
								<?php if ( $language['flag'] ) : ?>
									<img src="<?php echo esc_url( $language['flag'] ); ?>" alt="" width="36" height="24" decoding="async" data-no-lazy="1">
								<?php else : ?>
									<span aria-hidden="true"><?php echo esc_html( strtoupper( $language['code'] ) ); ?></span>
								<?php endif; ?>
								<span class="np-nav__sr"><?php echo esc_html( $language['name'] ); ?></span>
							</a>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>
			</div>
		</header>

		<?php // aria-hidden and inert are set by the script, so the panel stays usable if it never runs. ?>
		<div class="np-nav__panel" id="np-nav-panel"<?php echo $logo ? ' style="--np-nav-logo:url(' . esc_url( $logo ) . ')"' : ''; ?>>
			<div class="np-nav__scroll">
				<?php if ( $menu ) : ?>
					<nav class="np-nav__menu" aria-label="<?php echo esc_attr( $labels['menu'] ); ?>">
						<ul class="np-nav__list">
							<?php
							$index = 0;

							foreach ( $menu as $entry ) :
								$item     = $entry['item'];
								$children = $entry['children'];
								$is_here  = 'post_type' === $item->type && (int) $item->object_id === $current_id;
								$has_here = false;

								foreach ( $children as $child ) {
									if ( 'post_type' === $child->type && (int) $child->object_id === $current_id ) {
										$has_here = true;
										break;
									}
								}

								$classes = array( 'np-nav__item' );

								if ( $children ) {
									$classes[] = 'np-nav__item--parent';
								}

								if ( $has_here ) {
									$classes[] = 'is-open';
								}

								$submenu_id = 'np-nav-sub-' . (int) $item->ID;
								++$index;
								?>
								<li class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" style="--np-i:<?php echo (int) $index; ?>">
									<a class="np-nav__link" href="<?php echo esc_url( $item->url ); ?>"<?php echo $is_here ? ' aria-current="page"' : ''; ?>>
										<?php echo esc_html( $item->title ); ?>
									</a>

									<?php if ( $children ) : ?>
										<button class="np-nav__toggle" type="button" aria-controls="<?php echo esc_attr( $submenu_id ); ?>" aria-expanded="<?php echo $has_here ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( sprintf( $has_here ? $labels['collapse'] : $labels['expand'], $item->title ) ); ?>" data-np-expand="<?php echo esc_attr( sprintf( $labels['expand'], $item->title ) ); ?>" data-np-collapse="<?php echo esc_attr( sprintf( $labels['collapse'], $item->title ) ); ?>">
											<span class="np-nav__chevron" aria-hidden="true"></span>
										</button>

										<div class="np-nav__submenu-wrap">
											<ul class="np-nav__submenu" id="<?php echo esc_attr( $submenu_id ); ?>">
												<?php foreach ( $children as $child ) : ?>
													<li>
														<a class="np-nav__sublink" href="<?php echo esc_url( $child->url ); ?>"<?php echo 'post_type' === $child->type && (int) $child->object_id === $current_id ? ' aria-current="page"' : ''; ?>>
															<?php echo esc_html( $child->title ); ?>
														</a>
													</li>
												<?php endforeach; ?>
											</ul>
										</div>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					</nav>
				<?php endif; ?>

				<form class="np-nav__search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="np-nav__sr" for="<?php echo esc_attr( $search_id ); ?>"><?php echo esc_html( $labels['search'] ); ?></label>
					<input id="<?php echo esc_attr( $search_id ); ?>" type="search" name="s" value="" placeholder="<?php echo esc_attr( $labels['placeholder'] ); ?>" autocomplete="off">
					<button type="submit" aria-label="<?php echo esc_attr( $labels['search'] ); ?>">
						<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10.75" cy="10.75" r="6.25"></circle><path d="M15.5 15.5 20 20" stroke-linecap="round"></path></svg>
					</button>
				</form>
			</div>
		</div>
	</div>
	<noscript>
		<style>.np-nav__panel{position:static;padding-block-start:0;visibility:visible;opacity:1;transform:none}.np-nav__burger{display:none}.np-nav__scroll{height:auto;overflow:visible;-webkit-mask-image:none;mask-image:none}.np-nav__submenu-wrap{grid-template-rows:1fr;visibility:visible}.np-nav__toggle{display:none}.np-nav__bar::before{opacity:1}</style>
	</noscript>
	<?php
}
add_action( 'wp_body_open', 'negareh_render_mobile_header', 5 );
