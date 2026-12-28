<?php
/**
 * Titles, descriptions, canonicals, social tags, schema, robots and sitemap.
 *
 * All of it switches off when a dedicated SEO plugin is active, so nothing is
 * printed twice.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function j92_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' )
		|| defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );
}

add_action( 'wp', 'j92_seo_hooks' );
function j92_seo_hooks() {
	if ( j92_has_seo_plugin() ) {
		return;
	}
	add_filter( 'pre_get_document_title', 'j92_document_title' );
	add_filter( 'document_title_separator', 'j92_title_separator' );
	add_filter( 'document_title_parts', 'j92_title_parts' );
	add_filter( 'wp_robots', 'j92_robots' );
	remove_action( 'wp_head', 'rel_canonical' );
	add_action( 'wp_head', 'j92_meta_tags', 1 );
	add_action( 'wp_head', 'j92_schema', 20 );
}

/** The page or post being shown, including the Blogs page. */
function j92_current_id() {
	if ( is_home() ) {
		return (int) get_option( 'page_for_posts' );
	}
	return is_singular() ? get_queried_object_id() : 0;
}

function j92_document_title( $title ) {
	$id = j92_current_id();
	return $id && ! is_paged() ? (string) get_post_meta( $id, '_j92_title', true ) : $title;
}

function j92_title_separator() {
	return '|';
}

function j92_title_parts( $parts ) {
	unset( $parts['tagline'] );
	if ( isset( $parts['site'] ) ) {
		$parts['site'] = 'J92 Labs';
	}
	return $parts;
}

function j92_description( $id ) {
	$text = (string) get_post_meta( $id, '_j92_description', true );
	if ( '' === $text && is_singular( 'post' ) ) {
		$text = wp_html_excerpt( get_the_excerpt( $id ), 155, '...' );
	}
	return trim( $text );
}

function j92_canonical() {
	if ( is_singular() ) {
		return (string) wp_get_canonical_url();
	}
	if ( is_home() || is_category() ) {
		return get_pagenum_link( max( 1, (int) get_query_var( 'paged' ) ), false );
	}
	return '';
}

/** Thin listing pages stay out of the index. Their links are still followed. */
function j92_robots( $robots ) {
	if ( is_search() || is_author() || is_date() || is_tag() || is_attachment() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}

function j92_meta_tags() {
	$id          = j92_current_id();
	$description = $id ? j92_description( $id ) : '';
	$canonical   = j92_canonical();
	$image       = $id ? (string) get_the_post_thumbnail_url( $id, 'large' ) : '';

	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}
	if ( ! $canonical ) {
		return;
	}
	printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );

	$tags = array(
		'og:locale'      => 'en_ZA',
		'og:type'        => is_singular( 'post' ) ? 'article' : 'website',
		'og:site_name'   => 'J92 Labs',
		'og:title'       => wp_get_document_title(),
		'og:description' => $description,
		'og:url'         => $canonical,
		'og:image'       => $image ? $image : get_template_directory_uri() . '/assets/images/logo.png',
	);
	foreach ( array_filter( $tags ) as $name => $value ) {
		printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $name ), esc_attr( html_entity_decode( $value, ENT_QUOTES, 'UTF-8' ) ) );
	}
	printf( '<meta name="twitter:card" content="%s">' . "\n", $image ? 'summary_large_image' : 'summary' );
}

/** Questions and answers read from the page's own FAQ, so the two always match. */
function j92_faq_schema( $content ) {
	$faq = array();
	if ( preg_match_all( '#<details class="faq-item".*?<summary>(.*?)</summary>(.*?)</details>#s', $content, $found, PREG_SET_ORDER ) ) {
		foreach ( $found as $item ) {
			$question = preg_replace( '#<span class="q-mark">.*?</span>#s', '', $item[1] );
			$faq[]    = array(
				'@type'          => 'Question',
				'name'           => j92_plain( $question ),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => j92_plain( $item[2] ),
				),
			);
		}
	}
	return $faq;
}

function j92_plain( $html ) {
	return trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES, 'UTF-8' ) ) );
}

function j92_schema() {
	$id        = j92_current_id();
	$canonical = j92_canonical();
	if ( ! $id || ! $canonical || is_preview() ) {
		return;
	}

	$home     = home_url( '/' );
	$business = $home . '#business';
	$key      = (string) get_post_meta( $id, '_j92_key', true );
	$content  = (string) get_post_field( 'post_content', $id );
	$name     = j92_plain( get_the_title( $id ) );

	$graph = array(
		array(
			'@type'        => 'ProfessionalService',
			'@id'          => $business,
			'name'         => 'J92 Labs',
			'url'          => $home,
			'logo'         => get_template_directory_uri() . '/assets/images/logo.png',
			'image'        => get_template_directory_uri() . '/assets/images/logo.png',
			'description'  => 'Website development and SEO for small businesses in Oudtshoorn, the Central Karoo and the Garden Route.',
			'telephone'    => '+27847466010',
			'email'        => 'info@j92labs.co.za',
			'foundingDate' => '2025',
			'address'      => array(
				'@type'           => 'PostalAddress',
				'addressLocality' => 'Oudtshoorn',
				'addressRegion'   => 'Western Cape',
				'addressCountry'  => 'ZA',
			),
			'areaServed'   => array( 'Oudtshoorn', 'Central Karoo', 'Garden Route', 'South Africa' ),
			'knowsAbout'   => array( 'Website development', 'Search engine optimisation', 'Website audits', 'Website maintenance' ),
		),
		array(
			'@type'      => 'WebSite',
			'@id'        => $home . '#website',
			'url'        => $home,
			'name'       => 'J92 Labs',
			'inLanguage' => 'en-ZA',
			'publisher'  => array( '@id' => $business ),
		),
	);

	$types = array(
		'about-us'   => 'AboutPage',
		'contact_us' => 'ContactPage',
		'blogs'      => 'CollectionPage',
	);
	$page  = array(
		'@type'       => isset( $types[ $key ] ) ? $types[ $key ] : 'WebPage',
		'@id'         => $canonical . '#webpage',
		'url'         => $canonical,
		'name'        => html_entity_decode( wp_get_document_title(), ENT_QUOTES, 'UTF-8' ),
		'description' => j92_description( $id ),
		'inLanguage'  => 'en-ZA',
		'isPartOf'    => array( '@id' => $home . '#website' ),
		'about'       => array( '@id' => $business ),
	);

	if ( ! is_front_page() ) {
		$trail = array( array( 'Home', $home ) );
		if ( is_singular( 'post' ) ) {
			$trail[] = array( 'Blogs', home_url( '/blogs/' ) );
		}
		$trail[] = array( $name, $canonical );
		$crumbs  = array();
		foreach ( $trail as $i => $step ) {
			$crumbs[] = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => $step[0],
				'item'     => $step[1],
			);
		}
		$page['breadcrumb'] = array( '@id' => $canonical . '#breadcrumb' );
		$graph[]            = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $canonical . '#breadcrumb',
			'itemListElement' => $crumbs,
		);
	}
	$graph[] = array_filter( $page );

	if ( 'services' === $key ) {
		foreach ( array( 'Website Development', 'SEO Services', 'Website Maintenance' ) as $service ) {
			$graph[] = array(
				'@type'      => 'Service',
				'name'       => $service,
				'provider'   => array( '@id' => $business ),
				'areaServed' => array( 'Oudtshoorn', 'Central Karoo', 'Garden Route' ),
				'url'        => $canonical,
			);
		}
	}

	$faq = j92_faq_schema( $content );
	if ( $faq ) {
		$graph[] = array(
			'@type'      => 'FAQPage',
			'@id'        => $canonical . '#faq',
			'mainEntity' => $faq,
		);
	}

	if ( is_singular( 'post' ) ) {
		$graph[] = array_filter(
			array(
				'@type'            => 'BlogPosting',
				'headline'         => $name,
				'description'      => j92_description( $id ),
				'datePublished'    => get_the_date( 'c', $id ),
				'dateModified'     => get_the_modified_date( 'c', $id ),
				'image'            => (string) get_the_post_thumbnail_url( $id, 'large' ),
				'author'           => array( '@id' => $business ),
				'publisher'        => array( '@id' => $business ),
				'mainEntityOfPage' => array( '@id' => $canonical . '#webpage' ),
			)
		);
	}

	$json = wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		),
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
	);
	echo '<script type="application/ld+json">' . $json . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}

// The sitemap lists pages and posts. Author and tag pages are not for search.
add_filter( 'wp_sitemaps_add_provider', 'j92_sitemap_providers', 10, 2 );
function j92_sitemap_providers( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}

add_filter( 'wp_sitemaps_taxonomies', 'j92_sitemap_taxonomies' );
function j92_sitemap_taxonomies( $taxonomies ) {
	unset( $taxonomies['post_tag'], $taxonomies['post_format'] );
	return $taxonomies;
}

// Posts live at /blogs/post-name/, so page 2 of the list needs its own rule.
add_action( 'init', 'j92_blog_paging' );
function j92_blog_paging() {
	add_rewrite_rule( '^blogs/page/([0-9]+)/?$', 'index.php?pagename=blogs&paged=$matches[1]', 'top' );
}
