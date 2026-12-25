<?php
/**
 * /docs/ section: pages built from Markdown in the repo (tools/build-docs.py → docs-build/).
 */
defined( 'ABSPATH' ) || exit;

function wpdoc_docs_dir() {
	return get_template_directory() . '/docs-build';
}

add_action( 'init', function () {
	add_rewrite_rule( '^docs/?$', 'index.php?wpdoc_doc=index', 'top' );
	add_rewrite_rule( '^docs/([a-z0-9-]+)/?$', 'index.php?wpdoc_doc=$matches[1]', 'top' );
	// Flush once whenever the theme version changes, so new routes work right after a deploy.
	if ( get_option( 'wpdoc_rewrite_ver' ) !== WPDOC_VERSION ) {
		flush_rewrite_rules( false );
		update_option( 'wpdoc_rewrite_ver', WPDOC_VERSION );
	}
} );

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'wpdoc_doc';
	return $vars;
} );

/** The current doc, or null. Cached per request. */
function wpdoc_current_doc() {
	static $doc = false;
	if ( false !== $doc ) {
		return $doc;
	}
	$doc  = null;
	$slug = get_query_var( 'wpdoc_doc' );
	if ( ! $slug || ! preg_match( '/^[a-z0-9-]+$/', $slug ) ) {
		return $doc;
	}
	$dir  = wpdoc_docs_dir();
	$file = $dir . '/' . $slug . '.html';
	$nav  = file_exists( $dir . '/nav.json' ) ? json_decode( file_get_contents( $dir . '/nav.json' ), true ) : null;
	if ( ! file_exists( $file ) || ! $nav ) {
		return $doc;
	}
	$meta = null;
	foreach ( $nav['sections'] as $section ) {
		foreach ( $section['pages'] as $p ) {
			if ( $p['slug'] === $slug ) {
				$meta = $p;
			}
		}
	}
	$i    = array_search( $slug, $nav['order'], true );
	$find = function ( $s ) use ( $nav ) {
		foreach ( $nav['sections'] as $section ) {
			foreach ( $section['pages'] as $p ) {
				if ( $p['slug'] === $s ) {
					return $p;
				}
			}
		}
		return null;
	};
	$doc = array(
		'slug' => $slug,
		'meta' => $meta,
		'html' => str_replace( '{{DOCS_ASSETS}}', esc_url( get_template_directory_uri() . '/docs-build' ), file_get_contents( $file ) ),
		'toc'  => file_exists( $dir . '/' . $slug . '.toc.json' ) ? json_decode( file_get_contents( $dir . '/' . $slug . '.toc.json' ), true ) : array(),
		'nav'  => $nav,
		'prev' => ( false !== $i && $i > 0 ) ? $find( $nav['order'][ $i - 1 ] ) : null,
		'next' => ( false !== $i && $i < count( $nav['order'] ) - 1 ) ? $find( $nav['order'][ $i + 1 ] ) : null,
	);
	return $doc;
}

function wpdoc_doc_url( $slug ) {
	return 'index' === $slug ? wpdoc_url( 'docs' ) : wpdoc_url( 'docs/' . $slug );
}

add_action( 'template_redirect', function () {
	if ( get_query_var( 'wpdoc_doc' ) && ! wpdoc_current_doc() ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
	}
} );

add_filter( 'template_include', function ( $template ) {
	return wpdoc_current_doc() ? get_template_directory() . '/templates/docs.php' : $template;
}, 20 );

add_filter( 'document_title_parts', function ( $parts ) {
	$doc = wpdoc_current_doc();
	if ( $doc && $doc['meta'] ) {
		$parts['title'] = $doc['meta']['title'] . ' · Docs';
	}
	return $parts;
} );

add_filter( 'body_class', function ( $classes ) {
	if ( wpdoc_current_doc() ) {
		$classes[] = 'is-docs';
	}
	return $classes;
} );
