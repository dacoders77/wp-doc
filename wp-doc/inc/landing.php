<?php
/**
 * /fix/ — Google Ads landing page (site down or hacked). No menu, call button first, short form.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	add_rewrite_rule( '^fix/?$', 'index.php?wpdoc_landing=1', 'top' );
}, 5 );

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'wpdoc_landing';
	return $vars;
} );

function wpdoc_is_landing() {
	return (bool) get_query_var( 'wpdoc_landing' );
}

add_filter( 'template_include', function ( $template ) {
	return wpdoc_is_landing() ? get_template_directory() . '/templates/landing.php' : $template;
}, 20 );

add_filter( 'body_class', function ( $classes ) {
	if ( wpdoc_is_landing() ) {
		$classes[] = 'is-landing';
	}
	return $classes;
} );

add_filter( 'document_title_parts', function ( $parts ) {
	if ( wpdoc_is_landing() ) {
		$parts['title'] = 'WordPress site down or hacked? Fixed today';
	}
	return $parts;
} );

// Ad landing page: keep it out of search results (ads only).
add_filter( 'wp_robots', function ( $robots ) {
	if ( wpdoc_is_landing() ) {
		$robots['noindex'] = true;
	}
	return $robots;
} );
