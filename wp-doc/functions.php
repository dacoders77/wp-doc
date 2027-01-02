<?php
/**
 * SiteFix305 theme.
 */
defined( 'ABSPATH' ) || exit;

// Behind Cloudflare (Flexible SSL) the server sees plain HTTP; trust the proxy's header
// so WordPress knows the visitor is on HTTPS and doesn't loop redirects.
if ( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && 'https' === strtolower( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) ) {
	$_SERVER['HTTPS'] = 'on';
}

define( 'WPDOC_VERSION', '1.5.1' );
define( 'WPDOC_PHONE', '(305) 789-6565' );
define( 'WPDOC_TEL', 'tel:3057896565' );

require get_template_directory() . '/inc/problems.php';
require get_template_directory() . '/inc/leads.php';
require get_template_directory() . '/inc/docs.php';
require get_template_directory() . '/inc/landing.php';
require get_template_directory() . '/inc/zoho.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'wpdoc-fonts', 'https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'wpdoc', get_stylesheet_uri(), array( 'wpdoc-fonts' ), WPDOC_VERSION );
	wp_enqueue_script( 'wpdoc', get_template_directory_uri() . '/assets/main.js', array(), WPDOC_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	// No block library CSS on the front end except where posts use blocks.
	if ( ! is_singular( 'post' ) && ! is_home() && ! is_archive() ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	}
}, 20 );

// Lighter <head>.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );

/** URL of a theme page by slug. */
function wpdoc_url( $slug = '' ) {
	return esc_url( home_url( $slug ? '/' . $slug . '/' : '/' ) );
}

/**
 * Pages the theme needs. Created on activation; existing pages are left alone.
 */
function wpdoc_required_pages() {
	$pages = array(
		'home'               => 'Home',
		'blog'               => 'Blog',
		'emergency-recovery' => 'Emergency recovery',
		'sitefix-care'       => 'SiteFix Care',
		'who-we-help'        => 'Who we help',
		'get-help'           => 'Get help',
	);
	foreach ( wpdoc_problems() as $slug => $p ) {
		$pages[ $slug ] = $p['label'];
	}
	return $pages;
}

add_action( 'after_switch_theme', function () {
	$ids = array();
	foreach ( wpdoc_required_pages() as $slug => $title ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			$ids[ $slug ] = $page->ID;
			continue;
		}
		$ids[ $slug ] = wp_insert_post( array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_title'  => $title,
			'post_name'   => $slug,
		) );
	}
	if ( ! empty( $ids['home'] ) && ! empty( $ids['blog'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $ids['home'] );
		update_option( 'page_for_posts', (int) $ids['blog'] );
	}
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules();
} );

/** Pick the right template for theme pages by slug. */
add_filter( 'template_include', function ( $template ) {
	if ( ! is_page() ) {
		return $template;
	}
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	$map  = array(
		'emergency-recovery' => 'templates/emergency.php',
		'sitefix-care'       => 'templates/care.php',
		'wp-doc-care'        => 'templates/care.php',
		'who-we-help'        => 'templates/who-we-help.php',
		'get-help'           => 'templates/get-help.php',
	);
	if ( isset( $map[ $slug ] ) ) {
		return get_template_directory() . '/' . $map[ $slug ];
	}
	if ( isset( wpdoc_problems()[ $slug ] ) ) {
		return get_template_directory() . '/templates/problem.php';
	}
	return $template;
} );

/** Shared yellow call-to-action band. */
function wpdoc_cta_band( $title, $text, $label = null, $href = null ) {
	$label = $label ? $label : 'Call ' . WPDOC_PHONE;
	$href  = $href ? $href : WPDOC_TEL;
	?>
	<section class="band band--amber">
		<div class="wrap wrap--narrow center stack">
			<h2 class="h2 h2--xl"><?php echo esc_html( $title ); ?></h2>
			<p class="lead lead--dark"><?php echo esc_html( $text ); ?></p>
			<a class="btn btn--ink btn--lg" href="<?php echo esc_url( $href ); ?>"><?php echo esc_html( $label ); ?></a>
		</div>
	</section>
	<?php
}
