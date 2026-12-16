<?php
/**
 * Theme functions.
 *
 * @package Sheikh_Sadman
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'SHEIKH_SADMAN_VERSION' ) ) {
	define( 'SHEIKH_SADMAN_VERSION', '1.0.0' );
}

/** Load project and testimonial functionality. */
require get_template_directory() . '/inc/content-setup.php';

/** Load Customizer settings. */
require get_template_directory() . '/inc/customizer.php';

/**
 * Core theme setup — supports the hooks most plugins rely on.
 */
function sheikh_sadman_setup() {

	add_theme_support( 'title-tag' );

	add_theme_support( 'post-thumbnails' );

	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'sheikh-sadman' ),
			'footer'  => __( 'Footer Menu', 'sheikh-sadman' ),
		)
	);

	load_theme_textdomain( 'sheikh-sadman', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'sheikh_sadman_setup' );

/**
 * Content width (helps oEmbeds / plugins size media correctly).
 */
function sheikh_sadman_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'sheikh_sadman_content_width', 1180 );
}
add_action( 'after_setup_theme', 'sheikh_sadman_content_width', 0 );

/**
 * Enqueue styles and scripts.
 */
function sheikh_sadman_assets() {

	wp_enqueue_style(
		'sheikh-sadman-fonts',
		'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@300;400;500;600&family=Fira+Code:wght@400;500&family=Poppins:wght@400;500;600&family=Orbitron:wght@400;700;900&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'font-awesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
		array(),
		'6.5.2'
	);

	$style_path  = get_stylesheet_directory() . '/style.css';
	$script_path = get_template_directory() . '/assets/js/main.js';
	$style_ver   = file_exists( $style_path ) ? filemtime( $style_path ) : SHEIKH_SADMAN_VERSION;
	$script_ver  = file_exists( $script_path ) ? filemtime( $script_path ) : SHEIKH_SADMAN_VERSION;

	wp_enqueue_style(
		'sheikh-sadman-style',
		get_stylesheet_uri(),
		array( 'sheikh-sadman-fonts', 'font-awesome' ),
		$style_ver
	);

	wp_enqueue_script(
		'sheikh-sadman-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		$script_ver,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'sheikh_sadman_assets' );

/**
 * Print the portfolio owner and business schema on the home page.
 */
function sheikh_sadman_schema_jsonld() {

	if ( ! is_front_page() && ! is_home() ) {
		return;
	}

	$home = home_url( '/' );
	$name = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Sheikh Sadman';
	$desc = 'WordPress & Frontend Developer based in Dhaka, Bangladesh, building fast, custom-coded websites, WooCommerce stores, and landing pages for clients worldwide.';
	$logo = get_template_directory_uri() . '/assets/img/ss-logo-stacked.svg';

	$profiles = array(
		'fiverr'   => 'https://www.fiverr.com/sheikhsadman451/',
		'upwork'   => '',
		'linkedin' => '',
		'github'   => '',
	);
	$same_as = array_values( array_filter( $profiles ) );

	$person_id  = $home . '#person';
	$business_id = $home . '#localbusiness';

	$person = array(
		'@type'       => 'Person',
		'@id'         => $person_id,
		'name'        => $name,
		'url'         => $home,
		'image'       => $logo,
		'jobTitle'    => 'WordPress & Frontend Developer',
		'description' => $desc,
		'knowsAbout'  => array( 'WordPress', 'Elementor', 'WooCommerce', 'HTML', 'CSS', 'JavaScript', 'PHP', 'Frontend Development', 'SEO', 'Web Performance' ),
		'address'     => array(
			'@type'           => 'PostalAddress',
			'addressLocality' => 'Dhaka',
			'addressCountry'  => 'BD',
		),
		'worksFor'    => array( '@id' => $business_id ),
	);
	if ( $same_as ) {
		$person['sameAs'] = $same_as;
	}

	$business = array(
		'@type'         => array( 'LocalBusiness', 'ProfessionalService' ),
		'@id'           => $business_id,
		'name'          => $name . ' — WordPress & Frontend Development',
		'url'           => $home,
		'image'         => $logo,
		'logo'          => $logo,
		'description'   => $desc,
		'priceRange'    => '$$',
		'founder'       => array( '@id' => $person_id ),
		'areaServed'    => 'Worldwide',
		'address'       => array(
			'@type'           => 'PostalAddress',
			'addressLocality' => 'Dhaka',
			'addressRegion'   => 'Dhaka',
			'addressCountry'  => 'BD',
		),
	);
	if ( $same_as ) {
		$business['sameAs'] = $same_as;
	}

	$graph = array(
		'@context' => 'https://schema.org',
		'@graph'   => array( $person, $business ),
	);

	echo "\n" . '<script type="application/ld+json">'
		. wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
		. '</script>' . "\n";
}
add_action( 'wp_head', 'sheikh_sadman_schema_jsonld' );

/**
 * Register widget / sidebar areas so plugins with widgets have a home.
 */

function sheikh_sadman_widgets_init() {

	register_sidebar(
		array(
			'name'          => __( 'Main Sidebar', 'sheikh-sadman' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Appears on pages and posts.', 'sheikh-sadman' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer Widgets', 'sheikh-sadman' ),
			'id'            => 'footer-1',
			'description'   => __( 'Appears in the site footer.', 'sheikh-sadman' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h5 class="widget-title">',
			'after_title'   => '</h5>',
		)
	);
}
add_action( 'widgets_init', 'sheikh_sadman_widgets_init' );

/** Render the primary navigation fallback. */
function sheikh_sadman_default_menu() {
	echo '<ul class="nav-links">';
	echo '<li class="current-menu-item"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'sheikh-sadman' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/about/' ) ) . '">' . esc_html__( 'About', 'sheikh-sadman' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/projects/' ) ) . '">' . esc_html__( 'Projects', 'sheikh-sadman' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/contact/' ) ) . '">' . esc_html__( 'Contact', 'sheikh-sadman' ) . '</a></li>';
	echo '</ul>';
}

/**
 * Add helpful body classes.
 */
function sheikh_sadman_body_classes( $classes ) {
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}
	return $classes;
}
add_filter( 'body_class', 'sheikh_sadman_body_classes' );

/**
 * WooCommerce: wrap shop/product output in the theme's content container
 * so store pages (and hotel-booking plugins built on Woo) inherit the layout.
 */
function sheikh_sadman_woocommerce_wrapper_start() {
	echo '<div class="section"><div class="wrap entry-content">';
}
function sheikh_sadman_woocommerce_wrapper_end() {
	echo '</div></div>';
}
if ( class_exists( 'WooCommerce' ) ) {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	add_action( 'woocommerce_before_main_content', 'sheikh_sadman_woocommerce_wrapper_start', 10 );
	add_action( 'woocommerce_after_main_content', 'sheikh_sadman_woocommerce_wrapper_end', 10 );
}

/**
 * Defense-in-depth hardening.
 *
 * These measures complement (not replace) a dedicated security plugin. They
 * reduce the site's public fingerprint, close common information-disclosure
 * and abuse vectors, and add conservative security response headers. Nothing
 * here alters normal front-end rendering or admin functionality.
 */

/** Remove the WordPress version fingerprint from the head and feeds. */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/**
 * Strip the version query string from theme/plugin styles and scripts so the
 * exact component versions are not advertised to visitors. Local assets keep
 * their filemtime-based cache-busting handled in sheikh_sadman_assets().
 */
function sheikh_sadman_remove_asset_versions( $src ) {
	if ( $src && is_string( $src ) && false !== strpos( $src, 'ver=' ) && ! is_admin() ) {
		$src = remove_query_arg( 'ver', $src );
	}
	return $src;
}
add_filter( 'style_loader_src', 'sheikh_sadman_remove_asset_versions', 9999 );
add_filter( 'script_loader_src', 'sheikh_sadman_remove_asset_versions', 9999 );

/** Trim unnecessary, fingerprint-y tags from wp_head. */
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'feed_links_extra', 3 );

/** Disable XML-RPC entirely to close a common brute-force / pingback vector. */
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', '__return_empty_array' );
add_filter( 'wp_headers', 'sheikh_sadman_remove_xpingback' );
function sheikh_sadman_remove_xpingback( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
}

/** Remove pingback support from the RSD/XML-RPC method list. */
add_filter( 'bloginfo_url', 'sheikh_sadman_remove_pingback_url', 10, 2 );
function sheikh_sadman_remove_pingback_url( $output, $show ) {
	return ( 'pingback_url' === $show ) ? '' : $output;
}

/**
 * Block author enumeration via ?author=N on the front end, a common way to
 * harvest valid usernames for brute-force attacks.
 */
function sheikh_sadman_block_author_enumeration() {
	if ( is_admin() ) {
		return;
	}
	if ( isset( $_GET['author'] ) && ! empty( $_GET['author'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only public request guard.
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'sheikh_sadman_block_author_enumeration' );

/** Restrict the REST API users endpoint to authenticated users only. */
function sheikh_sadman_restrict_rest_users( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		if ( isset( $endpoints['/wp/v2/users'] ) ) {
			unset( $endpoints['/wp/v2/users'] );
		}
		if ( isset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] ) ) {
			unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
	}
	return $endpoints;
}
add_filter( 'rest_endpoints', 'sheikh_sadman_restrict_rest_users' );

/** Send conservative security response headers on the front end. */
function sheikh_sadman_security_headers( $headers ) {
	$headers['X-Content-Type-Options'] = 'nosniff';
	$headers['X-Frame-Options']        = 'SAMEORIGIN';
	$headers['Referrer-Policy']        = 'strict-origin-when-cross-origin';
	$headers['X-XSS-Protection']       = '1; mode=block';
	return $headers;
}
add_filter( 'wp_headers', 'sheikh_sadman_security_headers' );

/**
 * Disable the theme/plugin file editor in the admin so a compromised admin
 * account cannot inject PHP directly through the dashboard.
 */
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}


