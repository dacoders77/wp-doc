<?php
/**
 * Keep WordPress's address and site title in step with site.json.
 * Run with: wp --path=/var/www/wordpress eval-file site-settings.php <site.json>
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

$file = isset( $args[0] ) ? $args[0] : '';
$cfg  = $file && is_readable( $file ) ? json_decode( file_get_contents( $file ), true ) : null;
if ( ! is_array( $cfg ) || empty( $cfg['url'] ) || ! preg_match( '#^https?://[a-z0-9.-]+$#i', $cfg['url'] ) ) {
	WP_CLI::error( 'site.json needs a "url" like https://example.com' );
}

$url     = untrailingslashit( $cfg['url'] );
$changed = array();
foreach ( array( 'home', 'siteurl' ) as $opt ) {
	if ( untrailingslashit( get_option( $opt ) ) !== $url ) {
		update_option( $opt, $url );
		$changed[] = "$opt=$url";
	}
}
if ( ! empty( $cfg['title'] ) && get_option( 'blogname' ) !== $cfg['title'] ) {
	update_option( 'blogname', $cfg['title'] );
	$changed[] = 'blogname=' . $cfg['title'];
}
if ( $changed ) {
	flush_rewrite_rules( false );
}
WP_CLI::success( $changed ? 'Updated: ' . implode( ', ', $changed ) : 'Site settings already up to date.' );
