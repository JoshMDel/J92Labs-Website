<?php
/**
 * J92 Labs theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'J92_VERSION', '1.0.0' );

require get_template_directory() . '/inc/pages.php';
require get_template_directory() . '/inc/seo.php';
if ( is_admin() ) {
	require get_template_directory() . '/inc/setup-screen.php';
	require get_template_directory() . '/inc/seo-fields.php';
}

add_action( 'after_setup_theme', 'j92_theme_support' );
function j92_theme_support() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus(
		array(
			'primary' => 'Header menu',
			'footer'  => 'Footer menu',
		)
	);
}

/** The menu shown until one is assigned under Appearance > Menus. */
function j92_default_menu( $args ) {
	$items = array(
		'/'            => 'Home',
		'/about-us/'   => 'About Us',
		'/services/'   => 'Services',
		'/blogs/'      => 'Blogs',
		'/contact_us/' => 'Contact Us',
	);
	if ( 'footer' === $args['theme_location'] ) {
		unset( $items['/'] );
	}
	$path = trailingslashit( (string) wp_parse_url( home_url( add_query_arg( array() ) ), PHP_URL_PATH ) );
	echo '<ul>';
	foreach ( $items as $href => $label ) {
		$url     = home_url( $href );
		$current = 'primary' === $args['theme_location'] && wp_parse_url( $url, PHP_URL_PATH ) === $path;
		printf( '<li><a href="%s"%s>%s</a></li>', esc_url( $url ), $current ? ' aria-current="page"' : '', esc_html( $label ) );
	}
	echo '</ul>';
}

function j92_menu( $location ) {
	wp_nav_menu(
		array(
			'theme_location' => $location,
			'container'      => false,
			'items_wrap'     => '<ul>%3$s</ul>',
			'depth'          => 1,
			'fallback_cb'    => 'j92_default_menu',
		)
	);
}

/** True for pages made of the site's own full-width sections. */
function j92_is_section_page() {
	return is_page_template( 'template-sections.php' ) || is_home();
}

add_action( 'wp_enqueue_scripts', 'j92_assets' );
function j92_assets() {
	$uri = get_template_directory_uri() . '/assets';

	wp_enqueue_style( 'j92-fonts', "$uri/css/fonts.css", array(), J92_VERSION );
	wp_enqueue_style( 'j92-style', "$uri/css/style.css", array( 'j92-fonts' ), J92_VERSION );
	wp_enqueue_style( 'j92-animations', "$uri/css/animations.css", array( 'j92-style' ), J92_VERSION );
	wp_enqueue_style( 'j92-wordpress', "$uri/css/wordpress.css", array( 'j92-animations' ), J92_VERSION );

	$defer = array(
		'strategy'  => 'defer',
		'in_footer' => true,
	);
	wp_enqueue_script( 'j92-main', "$uri/js/main.js", array(), J92_VERSION, $defer );
	wp_enqueue_script( 'j92-cookies', "$uri/js/cookie-consent.js", array(), J92_VERSION, $defer );
	wp_enqueue_script( 'j92-gsap', "$uri/js/vendor/gsap.min.js", array(), '3.12.5', $defer );
	wp_enqueue_script( 'j92-scrolltrigger', "$uri/js/vendor/ScrollTrigger.min.js", array( 'j92-gsap' ), '3.12.5', $defer );
	wp_enqueue_script( 'j92-animations', "$uri/js/animations.js", array( 'j92-scrolltrigger' ), J92_VERSION, $defer );

	$content = is_singular() ? (string) get_post_field( 'post_content', get_queried_object_id() ) : '';
	if ( false !== strpos( $content, 'hero-blob-canvas' ) ) {
		wp_enqueue_script( 'j92-load-blob', "$uri/js/load-hero-blob.js", array(), J92_VERSION, $defer );
		$files = array( "$uri/js/vendor/three.min.js?ver=r128", "$uri/js/hero-blob.js?ver=" . J92_VERSION );
		wp_add_inline_script( 'j92-load-blob', 'window.j92HeroBlob = ' . wp_json_encode( $files ) . ';', 'before' );
	}
	if ( false !== strpos( $content, 'id="contact-form"' ) ) {
		wp_enqueue_script( 'j92-contact', "$uri/js/contact-form.js", array(), J92_VERSION, $defer );
	}
}

// The section pages use none of WordPress's own block styles.
add_action( 'wp_enqueue_scripts', 'j92_drop_block_styles', 100 );
function j92_drop_block_styles() {
	if ( j92_is_section_page() ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'classic-theme-styles' );
		wp_dequeue_style( 'global-styles' );
		remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
	}
}

add_action( 'wp_head', 'j92_head_links', 2 );
function j92_head_links() {
	$uri = get_template_directory_uri() . '/assets';
	foreach ( array( 'poppins-latin-700-normal', 'inter-latin-400-normal' ) as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( "$uri/fonts/$font.woff2" ) );
	}
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" type="image/png" href="%s">' . "\n", esc_url( "$uri/images/logo.png" ) );
	}
}

add_filter( 'language_attributes', 'j92_language' );
function j92_language( $attributes ) {
	return is_admin() ? $attributes : preg_replace( '/lang="[^"]*"/', 'lang="en-ZA"', $attributes );
}

// WordPress's emoji script calls s.w.org, which the privacy policy does not list.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
add_filter( 'emoji_svg_url', '__return_false' );
remove_action( 'wp_head', 'wp_generator' );

// Show the copy exactly as it was written.
add_filter( 'run_wptexturize', '__return_false' );

// The site has no comment form, so comments stay closed.
add_filter( 'comments_open', '__return_false' );
add_filter( 'pings_open', '__return_false' );
add_filter( 'feed_links_show_comments_feed', '__return_false' );

/** The animated background behind a hero section. */
add_shortcode( 'j92_scene', 'j92_scene' );
function j92_scene( $atts ) {
	$atts = shortcode_atts( array( 'variant' => 'compact' ), $atts );
	$full = 'full' === $atts['variant'];
	return sprintf(
		'<div class="hero-scene%s" data-parallax-scene data-particle-count="%d" aria-hidden="true">'
		. '<div class="scene-floor" data-depth="0.18"></div>'
		. '<div class="scene-grid" data-depth="0.28"></div>'
		. '<canvas class="scene-particles"></canvas>'
		. '<div class="scene-glow scene-glow--blue" data-depth="0.5"></div>'
		. '<div class="scene-glow scene-glow--purple" data-depth="0.36"></div>'
		. '</div>',
		$full ? '' : ' hero-scene--compact',
		$full ? 46 : 20
	);
}

/** Heading section for posts and for ordinary pages. */
function j92_page_hero( $title, $label = '', $parent = array() ) {
	?>
<section class="page-hero">
	<?php echo j92_scene( array() ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
  <div class="container">
    <p class="breadcrumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> /
		<?php if ( $parent ) : ?>
      <a href="<?php echo esc_url( $parent[1] ); ?>"><?php echo esc_html( $parent[0] ); ?></a> /
		<?php endif; ?>
		<?php echo esc_html( wp_strip_all_tags( $title ) ); ?></p>
		<?php if ( $label ) : ?>
    <div class="eyebrow"><span class="line"></span><?php echo esc_html( $label ); ?></div>
		<?php endif; ?>
    <h1><?php echo wp_kses_post( $title ); ?></h1>
  </div>
</section>
	<?php
}
