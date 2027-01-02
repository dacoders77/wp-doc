<?php
/**
 * Send website leads to Zoho CRM (Leads module), tagged "SiteFix305".
 * Connect once in wp-admin: Leads > Zoho CRM (Self Client ID, secret and a one-time code).
 * Credentials live in the database, never in the repository.
 */
defined( 'ABSPATH' ) || exit;

const WPDOC_ZOHO_OPT   = 'wpdoc_zoho';
const WPDOC_ZOHO_SCOPE = 'ZohoCRM.modules.leads.CREATE,ZohoCRM.modules.leads.READ';

function wpdoc_zoho_get() {
	$o = get_option( WPDOC_ZOHO_OPT, array() );
	return wp_parse_args( is_array( $o ) ? $o : array(), array(
		'client_id'     => '',
		'client_secret' => '',
		'refresh_token' => '',
		'accounts'      => 'https://accounts.zoho.com',
		'api_domain'    => 'https://www.zohoapis.com',
		'access_token'  => '',
		'expires'       => 0,
		'last_error'    => '',
	) );
}

function wpdoc_zoho_save( $o ) {
	update_option( WPDOC_ZOHO_OPT, $o, false );
}

/** Valid access token, refreshed when needed. WP_Error on failure. */
function wpdoc_zoho_token() {
	$o = wpdoc_zoho_get();
	if ( ! $o['refresh_token'] ) {
		return new WP_Error( 'zoho_not_connected', 'Zoho CRM is not connected.' );
	}
	if ( $o['access_token'] && $o['expires'] > time() + 60 ) {
		return $o['access_token'];
	}
	$res = wp_remote_post( $o['accounts'] . '/oauth/v2/token', array(
		'timeout' => 15,
		'body'    => array(
			'grant_type'    => 'refresh_token',
			'client_id'     => $o['client_id'],
			'client_secret' => $o['client_secret'],
			'refresh_token' => $o['refresh_token'],
		),
	) );
	if ( is_wp_error( $res ) ) {
		return $res;
	}
	$j = json_decode( wp_remote_retrieve_body( $res ), true );
	if ( empty( $j['access_token'] ) ) {
		return new WP_Error( 'zoho_refresh', 'Token refresh failed: ' . wp_remote_retrieve_body( $res ) );
	}
	$o['access_token'] = $j['access_token'];
	$o['expires']      = time() + (int) ( $j['expires_in'] ?? 3600 );
	if ( ! empty( $j['api_domain'] ) ) {
		$o['api_domain'] = $j['api_domain'];
	}
	wpdoc_zoho_save( $o );
	return $o['access_token'];
}

/**
 * Create a Zoho lead from website form data. Returns the Zoho record ID or WP_Error.
 *
 * @param array  $data   problem, business, website, phone, details.
 * @param string $origin Page the form was sent from.
 */
function wpdoc_zoho_create_lead( $data, $origin = '' ) {
	$token = wpdoc_zoho_token();
	if ( is_wp_error( $token ) ) {
		return $token;
	}
	$o    = wpdoc_zoho_get();
	$name = trim( $data['business'] ?? '' );
	$site = trim( $data['website'] ?? '' );
	$from_ads = false !== strpos( $origin, '/fix/' );

	$desc = "Project: SiteFix305\nProblem: " . ( $data['problem'] ?? '' );
	if ( ! empty( $data['details'] ) ) {
		$desc .= "\nWhat happened: " . $data['details'];
	}
	$desc .= "\nForm: " . ( $origin ? $origin : home_url( '/' ) );

	$record = array(
		'Last_Name'   => $name ? $name : ( $site ? $site : 'SiteFix305 lead' ),
		'Company'     => 'SiteFix305 — ' . ( $site ? $site : 'website lead' ),
		'Phone'       => $data['phone'] ?? '',
		'Description' => $desc,
		'Lead_Status' => 'Not Contacted',
		'Tag'         => array( array( 'name' => 'SiteFix305' ) ),
	);
	if ( $site ) {
		$record['Website'] = preg_match( '#^https?://#i', $site ) ? $site : 'https://' . $site;
	}
	if ( $from_ads ) {
		$record['Lead_Source'] = 'Advertisement';
		$record['Tag'][]       = array( 'name' => 'Google Ads' );
	}

	$res = wp_remote_post( $o['api_domain'] . '/crm/v8/Leads', array(
		'timeout' => 15,
		'headers' => array(
			'Authorization' => 'Zoho-oauthtoken ' . $token,
			'Content-Type'  => 'application/json',
		),
		'body'    => wp_json_encode( array( 'data' => array( $record ), 'trigger' => array( 'workflow' ) ) ),
	) );
	if ( is_wp_error( $res ) ) {
		return $res;
	}
	$j  = json_decode( wp_remote_retrieve_body( $res ), true );
	$id = $j['data'][0]['details']['id'] ?? '';
	if ( ! $id ) {
		return new WP_Error( 'zoho_create', 'Zoho rejected the lead: ' . wp_remote_retrieve_body( $res ) );
	}
	return $id;
}

/** Push a stored website lead; remembers the result on the lead. */
function wpdoc_zoho_push_lead( $lead_id, $data, $origin = '' ) {
	$o = wpdoc_zoho_get();
	if ( ! $o['refresh_token'] ) {
		return;
	}
	$r = wpdoc_zoho_create_lead( $data, $origin );
	if ( is_wp_error( $r ) ) {
		update_post_meta( $lead_id, '_wpdoc_zoho_error', $r->get_error_message() );
		$o['last_error'] = gmdate( 'Y-m-d H:i' ) . ' UTC — ' . $r->get_error_message();
		wpdoc_zoho_save( $o );
		return;
	}
	update_post_meta( $lead_id, '_wpdoc_zoho_id', $r );
	delete_post_meta( $lead_id, '_wpdoc_zoho_error' );
}

// Retry failed pushes hourly (e.g. Zoho briefly down).
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'wpdoc_zoho_retry' ) ) {
		wp_schedule_event( time() + 300, 'hourly', 'wpdoc_zoho_retry' );
	}
} );
add_action( 'wpdoc_zoho_retry', function () {
	$ids = get_posts( array(
		'post_type'      => 'wpdoc_lead',
		'post_status'    => 'any',
		'posts_per_page' => 20,
		'fields'         => 'ids',
		'meta_key'       => '_wpdoc_zoho_error', // phpcs:ignore WordPress.DB.SlowDBQuery
		'date_query'     => array( array( 'after' => '7 days ago' ) ),
	) );
	foreach ( $ids as $id ) {
		$data = array();
		foreach ( array_keys( wpdoc_lead_fields() ) as $k ) {
			$data[ $k ] = get_post_meta( $id, '_wpdoc_' . $k, true );
		}
		wpdoc_zoho_push_lead( $id, $data, get_post_meta( $id, '_wpdoc_origin', true ) );
	}
} );

// ---------- Admin: Leads > Zoho CRM ----------
add_action( 'admin_menu', function () {
	add_submenu_page( 'edit.php?post_type=wpdoc_lead', 'Zoho CRM', 'Zoho CRM', 'manage_options', 'wpdoc-zoho', 'wpdoc_zoho_page' );
} );

add_action( 'admin_post_wpdoc_zoho', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'No access.' );
	}
	check_admin_referer( 'wpdoc_zoho' );
	$o    = wpdoc_zoho_get();
	$do   = sanitize_key( $_POST['do'] ?? '' );
	$back = admin_url( 'edit.php?post_type=wpdoc_lead&page=wpdoc-zoho' );
	$msg  = '';

	if ( 'connect' === $do ) {
		$o['client_id']     = sanitize_text_field( wp_unslash( $_POST['client_id'] ?? '' ) );
		$secret             = sanitize_text_field( wp_unslash( $_POST['client_secret'] ?? '' ) );
		$o['client_secret'] = $secret ? $secret : $o['client_secret'];
		$code               = sanitize_text_field( wp_unslash( $_POST['code'] ?? '' ) );
		$res = wp_remote_post( $o['accounts'] . '/oauth/v2/token', array(
			'timeout' => 15,
			'body'    => array(
				'grant_type'    => 'authorization_code',
				'client_id'     => $o['client_id'],
				'client_secret' => $o['client_secret'],
				'code'          => $code,
			),
		) );
		$j = is_wp_error( $res ) ? array() : json_decode( wp_remote_retrieve_body( $res ), true );
		if ( ! empty( $j['refresh_token'] ) ) {
			$o['refresh_token'] = $j['refresh_token'];
			$o['access_token']  = $j['access_token'] ?? '';
			$o['expires']       = time() + (int) ( $j['expires_in'] ?? 3600 );
			$o['api_domain']    = $j['api_domain'] ?? $o['api_domain'];
			$o['last_error']    = '';
			$msg = 'connected';
		} else {
			$o['last_error'] = 'Connect failed: ' . ( is_wp_error( $res ) ? $res->get_error_message() : wp_remote_retrieve_body( $res ) );
			$msg = 'failed';
		}
		wpdoc_zoho_save( $o );
	} elseif ( 'test' === $do ) {
		$r   = wpdoc_zoho_create_lead( array(
			'problem'  => 'Test lead',
			'business' => 'TEST — delete me',
			'website'  => 'sitefix305.com',
			'phone'    => WPDOC_PHONE,
			'details'  => 'Test from Leads > Zoho CRM.',
		), home_url( '/fix/' ) );
		$msg = is_wp_error( $r ) ? 'testfail' : 'testok';
		if ( is_wp_error( $r ) ) {
			$o['last_error'] = $r->get_error_message();
			wpdoc_zoho_save( $o );
		}
	} elseif ( 'disconnect' === $do ) {
		delete_option( WPDOC_ZOHO_OPT );
		$msg = 'disconnected';
	}
	wp_safe_redirect( add_query_arg( 'msg', $msg, $back ) );
	exit;
} );

function wpdoc_zoho_page() {
	$o   = wpdoc_zoho_get();
	$msg = sanitize_key( $_GET['msg'] ?? '' ); // phpcs:ignore WordPress.Security.NonceVerification
	$notes = array(
		'connected'    => array( 'success', 'Connected to Zoho CRM. New leads go there now.' ),
		'failed'       => array( 'error', 'Could not connect. The code works once and for a few minutes — make a new one and try again.' ),
		'testok'       => array( 'success', 'Test lead created in Zoho CRM (tag SiteFix305). Delete it there.' ),
		'testfail'     => array( 'error', 'Test failed. See the last error below.' ),
		'disconnected' => array( 'warning', 'Disconnected.' ),
	);
	echo '<div class="wrap"><h1>Zoho CRM</h1>';
	if ( isset( $notes[ $msg ] ) ) {
		printf( '<div class="notice notice-%s"><p>%s</p></div>', esc_attr( $notes[ $msg ][0] ), esc_html( $notes[ $msg ][1] ) );
	}
	$connected = (bool) $o['refresh_token'];
	echo '<p><strong>Status:</strong> ' . ( $connected ? 'Connected ✓' : 'Not connected' ) . '</p>';
	if ( $o['last_error'] ) {
		echo '<p><strong>Last error:</strong> <code>' . esc_html( $o['last_error'] ) . '</code></p>';
	}
	$action = esc_url( admin_url( 'admin-post.php' ) );
	?>
	<form method="post" action="<?php echo $action; // phpcs:ignore ?>" style="max-width:520px">
		<input type="hidden" name="action" value="wpdoc_zoho"><input type="hidden" name="do" value="connect">
		<?php wp_nonce_field( 'wpdoc_zoho' ); ?>
		<p>In <a href="https://api-console.zoho.com/" target="_blank" rel="noopener">api-console.zoho.com</a>: Add Client → Self Client → Generate Code.<br>
		Scope: <code><?php echo esc_html( WPDOC_ZOHO_SCOPE ); ?></code> · Time: 10 minutes.</p>
		<p><label>Client ID<br><input type="text" name="client_id" class="large-text" value="<?php echo esc_attr( $o['client_id'] ); ?>" autocomplete="off"></label></p>
		<p><label>Client Secret<br><input type="password" name="client_secret" class="large-text" placeholder="<?php echo $o['client_secret'] ? 'saved' : ''; ?>" autocomplete="off"></label></p>
		<p><label>Code<br><input type="text" name="code" class="large-text" autocomplete="off"></label></p>
		<p><button class="button button-primary"><?php echo $connected ? 'Reconnect' : 'Connect'; ?></button></p>
	</form>
	<?php if ( $connected ) : ?>
		<form method="post" action="<?php echo $action; // phpcs:ignore ?>" style="display:inline">
			<input type="hidden" name="action" value="wpdoc_zoho"><input type="hidden" name="do" value="test"><?php wp_nonce_field( 'wpdoc_zoho' ); ?>
			<button class="button">Send test lead</button>
		</form>
		<form method="post" action="<?php echo $action; // phpcs:ignore ?>" style="display:inline">
			<input type="hidden" name="action" value="wpdoc_zoho"><input type="hidden" name="do" value="disconnect"><?php wp_nonce_field( 'wpdoc_zoho' ); ?>
			<button class="button-link-delete" style="margin-left:12px">Disconnect</button>
		</form>
	<?php endif; ?>
	</div>
	<?php
}
