<?php
/**
 * "Get help" form: every request is saved as a Lead in wp-admin (and emailed if mail works).
 */
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'wpdoc_lead', array(
		'labels'          => array(
			'name'          => 'Leads',
			'singular_name' => 'Lead',
			'menu_name'     => 'Leads',
			'all_items'     => 'All leads',
			'edit_item'     => 'Lead',
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_position'   => 3,
		'menu_icon'       => 'dashicons-sos',
		'supports'        => array( 'title' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );

function wpdoc_lead_fields() {
	return array(
		'problem'  => 'Problem',
		'business' => 'Business name',
		'website'  => 'Website',
		'phone'    => 'Phone',
		'details'  => 'What happened',
	);
}

function wpdoc_handle_lead() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/get-help/' );
	$back = remove_query_arg( array( 'sent', 'error' ), $back );

	if ( ! isset( $_POST['wpdoc_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wpdoc_nonce'] ) ), 'wpdoc_lead' ) ) {
		wp_safe_redirect( add_query_arg( 'error', '1', $back ) . '#help-form' );
		exit;
	}
	// Honeypot: bots fill hidden fields.
	if ( ! empty( $_POST['company_url'] ) ) {
		wp_safe_redirect( add_query_arg( 'sent', '1', $back ) . '#help-form' );
		exit;
	}

	$problems = wpdoc_problems();
	$key      = isset( $_POST['problem'] ) ? sanitize_key( wp_unslash( $_POST['problem'] ) ) : '';
	$slug     = wpdoc_problem_slug_by_key( $key );
	$data     = array(
		'problem'  => $slug ? $problems[ $slug ]['label'] : ( 'notworking' === $key ? 'Site not working' : 'Not sure' ),
		'business' => isset( $_POST['business'] ) ? sanitize_text_field( wp_unslash( $_POST['business'] ) ) : '',
		'website'  => isset( $_POST['website'] ) ? sanitize_text_field( wp_unslash( $_POST['website'] ) ) : '',
		'phone'    => isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '',
		'details'  => isset( $_POST['details'] ) ? sanitize_textarea_field( wp_unslash( $_POST['details'] ) ) : '',
	);

	if ( '' === $data['phone'] ) {
		wp_safe_redirect( add_query_arg( 'error', 'phone', $back ) . '#help-form' );
		exit;
	}

	$title   = trim( ( $data['business'] ? $data['business'] : $data['website'] ) . ' — ' . $data['problem'], ' —' );
	$lead_id = wp_insert_post( array(
		'post_type'   => 'wpdoc_lead',
		'post_status' => 'private',
		'post_title'  => $title ? $title : 'New lead',
	) );
	if ( $lead_id && ! is_wp_error( $lead_id ) ) {
		foreach ( $data as $k => $v ) {
			update_post_meta( $lead_id, '_wpdoc_' . $k, $v );
		}
		update_post_meta( $lead_id, '_wpdoc_origin', $back );
		if ( function_exists( 'wpdoc_zoho_push_lead' ) ) {
			wpdoc_zoho_push_lead( $lead_id, $data, $back );
		}
	}

	$body = '';
	foreach ( wpdoc_lead_fields() as $k => $label ) {
		$body .= $label . ': ' . $data[ $k ] . "\n";
	}
	$body .= "\n" . admin_url( 'edit.php?post_type=wpdoc_lead' );
	wp_mail( get_option( 'admin_email' ), 'New SiteFix305 lead: ' . $data['problem'], $body );

	wp_safe_redirect( add_query_arg( 'sent', '1', $back ) . '#help-form' );
	exit;
}
add_action( 'admin_post_nopriv_wpdoc_lead', 'wpdoc_handle_lead' );
add_action( 'admin_post_wpdoc_lead', 'wpdoc_handle_lead' );

// Lead details on the edit screen.
add_action( 'add_meta_boxes_wpdoc_lead', function () {
	add_meta_box( 'wpdoc_lead_details', 'Lead details', function ( $post ) {
		echo '<table class="form-table">';
		foreach ( wpdoc_lead_fields() as $k => $label ) {
			$v = get_post_meta( $post->ID, '_wpdoc_' . $k, true );
			if ( 'phone' === $k && $v ) {
				$v = '<a href="' . esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $v ) ) . '">' . esc_html( $v ) . '</a>';
			} else {
				$v = nl2br( esc_html( $v ) );
			}
			echo '<tr><th>' . esc_html( $label ) . '</th><td>' . $v . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		$zid  = get_post_meta( $post->ID, '_wpdoc_zoho_id', true );
		$zerr = get_post_meta( $post->ID, '_wpdoc_zoho_error', true );
		echo '<tr><th>Zoho CRM</th><td>' . esc_html( $zid ? 'Sent (ID ' . $zid . ')' : ( $zerr ? 'Not sent: ' . $zerr : 'Not sent' ) ) . '</td></tr>';
		echo '<tr><th>Received</th><td>' . esc_html( get_the_date( 'M j, Y g:i a', $post ) ) . '</td></tr></table>';
	}, 'wpdoc_lead', 'normal', 'high' );
} );

// List columns.
add_filter( 'manage_wpdoc_lead_posts_columns', function () {
	return array(
		'cb'       => '<input type="checkbox" />',
		'title'    => 'Lead',
		'problem'  => 'Problem',
		'phone'    => 'Phone',
		'website'  => 'Website',
		'date'     => 'Received',
	);
} );
add_action( 'manage_wpdoc_lead_posts_custom_column', function ( $col, $id ) {
	if ( in_array( $col, array( 'problem', 'phone', 'website' ), true ) ) {
		echo esc_html( get_post_meta( $id, '_wpdoc_' . $col, true ) );
	}
}, 10, 2 );
