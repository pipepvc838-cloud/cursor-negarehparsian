<?php
/**
 * SEO enhancements for Rank Math + WPML (homepage metadata fallbacks, schema, sitemap hreflang).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shared postal address for Organization / Place schema nodes.
 *
 * @return array<string, string>
 */
function negareh_schema_postal_address() {
	return array(
		'@type'          => 'PostalAddress',
		'addressCountry' => 'IR',
	);
}

/**
 * Replace empty PostalAddress nodes inside Rank Math JSON-LD output.
 *
 * @param mixed $node Schema node or graph container.
 * @return mixed
 */
function negareh_patch_schema_node( $node ) {
	if ( ! is_array( $node ) ) {
		return $node;
	}

	if ( isset( $node['@graph'] ) && is_array( $node['@graph'] ) ) {
		foreach ( $node['@graph'] as $index => $graph_node ) {
			$node['@graph'][ $index ] = negareh_patch_schema_node( $graph_node );
		}
		return $node;
	}

	$types = isset( $node['@type'] ) ? (array) $node['@type'] : array();

	if ( in_array( 'Place', $types, true ) ) {
		$node['name']    = $node['name'] ?? 'Negareh Parsian Academy';
		$node['address'] = negareh_schema_postal_address();
	}

	if ( array_intersect( array( 'Organization', 'EducationalOrganization' ), $types ) ) {
		$node['address'] = negareh_schema_postal_address();
	}

	if ( isset( $node['address'] ) && is_array( $node['address'] ) ) {
		$address = $node['address'];
		if ( empty( $address['addressCountry'] ) && empty( $address['streetAddress'] ) ) {
			$node['address'] = negareh_schema_postal_address();
		}
	}

	foreach ( $node as $key => $value ) {
		if ( is_array( $value ) ) {
			$node[ $key ] = negareh_patch_schema_node( $value );
		}
	}

	return $node;
}

/**
 * @param mixed $data   JSON-LD graph.
 * @param mixed $jsonld Rank Math JsonLD instance.
 * @return mixed
 */
function negareh_enrich_rank_math_schema( $data, $jsonld ) {
	unset( $jsonld );
	return negareh_patch_schema_node( $data );
}
add_filter( 'rank_math/json_ld', 'negareh_enrich_rank_math_schema', 9999, 2 );

/**
 * Homepage meta descriptions (fallback if Rank Math meta is empty).
 *
 * @param string $description Current description.
 * @return string
 */
function negareh_homepage_meta_description( $description ) {
	if ( $description || ! is_front_page() ) {
		return $description;
	}

	$language = defined( 'ICL_LANGUAGE_CODE' ) ? ICL_LANGUAGE_CODE : 'en';

	$copy = array(
		'en' => 'Negareh Parsian Academy teaches Persian miniature painting, illumination (Tazhib), and carpet design with master artists in Iran. Explore works, events, and courses.',
		'fa' => 'آکادمی نگاره پارسیان؛ آموزش نگارگری، تذهیب و طراحی فرش ایرانی نزد استادان برجسته. مشاهده آثار، رویدادها و دوره‌های هنری.',
		'de' => 'Negareh Parsian Academy: Miniaturmalerei, Illumination und Teppichgestaltung im Iran. Entdecken Sie Werke, Ausstellungen und Kurse der Meister.',
	);

	return isset( $copy[ $language ] ) ? $copy[ $language ] : $copy['en'];
}
add_filter( 'rank_math/frontend/description', 'negareh_homepage_meta_description', 20 );

/**
 * Normalize homepage SEO titles.
 *
 * @param string $title Current title.
 * @return string
 */
function negareh_homepage_seo_title( $title ) {
	if ( ! is_front_page() || $title ) {
		return $title;
	}

	$language = defined( 'ICL_LANGUAGE_CODE' ) ? ICL_LANGUAGE_CODE : 'en';

	$titles = array(
		'en' => 'Negareh Parsian | Negareh Parsian Academy',
		'fa' => 'نگاره پارسیان | آکادمی نگاره پارسیان',
		'de' => 'Negareh Parsian | Akademie für persische Kunst',
	);

	return isset( $titles[ $language ] ) ? $titles[ $language ] : $titles['en'];
}
add_filter( 'rank_math/frontend/title', 'negareh_homepage_seo_title', 20 );

/**
 * Patch homepage hreflang targets in Rank Math sitemap XML output.
 *
 * @param string $content Sitemap XML.
 * @return string
 */
function negareh_fix_homepage_sitemap_xml( $content ) {
	if ( ! is_string( $content ) || false === strpos( $content, 'sitemap' ) ) {
		return $content;
	}

	$replacements = array(
		'href="https://negarehparsian.com/fa/academy-of-iranian-arts/"' => 'href="https://negarehparsian.com/fa/"',
		'href="https://negarehparsian.com/de/akademie-iranischer-kuenste/"' => 'href="https://negarehparsian.com/de/"',
	);

	return str_replace( array_keys( $replacements ), array_values( $replacements ), $content );
}
add_filter( 'rank_math/sitemap/page-sitemap_content', 'negareh_fix_homepage_sitemap_xml', 20 );
add_filter( 'rank_math/sitemap/page/content', 'negareh_fix_homepage_sitemap_xml', 20 );

/**
 * Rank Math sitemap XML is often cached; patch hreflang on output for homepage URLs.
 */
function negareh_maybe_buffer_sitemap_output() {
	if ( is_admin() ) {
		return;
	}

	$uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';

	if ( false === strpos( $uri, 'sitemap' ) ) {
		return;
	}

	ob_start( 'negareh_fix_homepage_sitemap_xml' );
}
add_action( 'init', 'negareh_maybe_buffer_sitemap_output', 0 );
