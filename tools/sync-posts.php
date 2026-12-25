<?php
/**
 * Create or update blog posts from JSON files made by build-posts.py.
 * Run with: wp --path=/var/www/wordpress eval-file sync-posts.php <json_dir>
 *
 * Posts are matched by the _wpdoc_slug meta field, so editing a post's file
 * updates the same post. Posts removed from the repo are left alone in WordPress.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

$dir = isset( $args[0] ) ? rtrim( $args[0], '/' ) : '';
if ( ! $dir || ! is_dir( $dir ) ) {
	WP_CLI::error( 'Pass the folder with the JSON files.' );
}

$admins = get_users( array( 'role' => 'administrator', 'orderby' => 'ID', 'order' => 'ASC', 'number' => 1, 'fields' => 'ID' ) );
if ( ! $admins ) {
	WP_CLI::error( 'No administrator user found.' );
}
wp_set_current_user( (int) $admins[0] );
kses_remove_filters(); // Trusted content from our own repo; keep the HTML as written.

$files = glob( $dir . '/*.json' );
$count = 0;
foreach ( $files as $file ) {
	$p = json_decode( file_get_contents( $file ), true );
	if ( ! is_array( $p ) || empty( $p['slug'] ) || empty( $p['title'] ) ) {
		WP_CLI::warning( basename( $file ) . ': skipped, not a valid post file.' );
		continue;
	}

	$existing = get_posts( array(
		'post_type'      => 'post',
		'post_status'    => 'any',
		'meta_key'       => '_wpdoc_slug',
		'meta_value'     => $p['slug'],
		'posts_per_page' => 1,
		'fields'         => 'ids',
	) );

	$data = array(
		'post_type'    => 'post',
		'post_title'   => $p['title'],
		'post_name'    => $p['slug'],
		'post_status'  => $p['status'],
		'post_excerpt' => $p['excerpt'],
		'post_content' => $p['content'],
		'post_author'  => (int) $admins[0],
	);
	if ( ! empty( $p['date'] ) && strtotime( $p['date'] ) ) {
		$data['post_date'] = gmdate( 'Y-m-d H:i:s', strtotime( $p['date'] ) );
	}

	if ( $existing ) {
		$data['ID'] = (int) $existing[0];
		$old        = get_post( $data['ID'] );
		$unchanged  = $old->post_title === $data['post_title'] && $old->post_content === $data['post_content']
			&& $old->post_status === $data['post_status'] && $old->post_excerpt === $data['post_excerpt']
			&& $old->post_name === $data['post_name'];
		if ( $unchanged && empty( $data['post_date'] ) ) {
			WP_CLI::log( "unchanged  {$p['slug']}" );
			wpdoc_sync_categories( $data['ID'], $p );
			continue;
		}
		$id     = wp_update_post( $data, true );
		$action = 'updated';
	} else {
		$id     = wp_insert_post( $data, true );
		$action = 'created';
	}

	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( "{$p['slug']}: " . $id->get_error_message() );
		continue;
	}
	update_post_meta( $id, '_wpdoc_slug', $p['slug'] );
	wpdoc_sync_categories( $id, $p );
	WP_CLI::log( sprintf( '%-10s %s (%s) #%d', $action, $p['slug'], $p['status'], $id ) );
	$count++;
}

WP_CLI::success( "$count post(s) created or updated, " . count( $files ) . ' in the repo.' );

function wpdoc_sync_categories( $id, $p ) {
	if ( empty( $p['categories'] ) ) {
		return;
	}
	$ids = array();
	foreach ( $p['categories'] as $name ) {
		$term = term_exists( $name, 'category' );
		if ( ! $term ) {
			$term = wp_insert_term( $name, 'category' );
		}
		if ( ! is_wp_error( $term ) ) {
			$ids[] = (int) $term['term_id'];
		}
	}
	if ( $ids ) {
		wp_set_post_categories( $id, $ids );
	}
}
