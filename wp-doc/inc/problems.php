<?php
/**
 * The six "something broke" pages. Keyed by page slug.
 */
defined( 'ABSPATH' ) || exit;

function wpdoc_problems() {
	return array(
		'site-down' => array(
			'key'   => 'down',
			'label' => 'Site is down',
			'icon'  => 'M12 3v9M6.3 6.3a8 8 0 1 0 11.4 0',
			'title' => 'Your WordPress site is down.',
			'intro' => 'Customers see an error instead of your business. Every hour it stays down costs you calls and trust. We find out why and put it back the same day.',
			'see'   => array( 'A blank white page', '"There has been a critical error on this website"', '"Error establishing a database connection"', 'A 500 or 503 error page' ),
			'why'   => 'Most often a plugin or theme update breaks something, the hosting account runs out of resources, or an attack damages files. Sometimes it is as simple as an expired domain or hosting plan.',
			'do'    => array( 'Write down when it started and what changed last', 'Check that your domain and hosting are paid up', 'Call us before touching anything else' ),
			'dont'  => array( 'Reinstall WordPress or delete files', 'Click "update all" hoping it fixes itself', 'Restore an old backup without checking it first' ),
			'fix'   => array(
				array( 'Find the cause', 'We check the error logs, the files and the database.' ),
				array( 'Fix or restore', 'We repair what broke, or restore a clean copy.' ),
				array( 'Back online', 'Your site is up the same day, and we tell you what happened.' ),
			),
		),
		'hacked' => array(
			'key'   => 'hacked',
			'label' => 'Site was hacked',
			'icon'  => 'M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3zM9 12h6',
			'title' => 'Your WordPress site was hacked.',
			'intro' => "Someone got in and changed your site. It's not your fault, and it happens to sites of every size. We clean it or rebuild it, and close the door they used.",
			'see'   => array( "Pages or links you didn't create", "Admin users you've never seen", 'Pop-ups or strange code on your pages', 'Customers reporting odd emails or charges' ),
			'why'   => 'Attackers get in through outdated plugins and themes, weak passwords, or pirated themes with hidden code. Malware often sits in the site for weeks before anyone notices, so recent backups can be infected too.',
			'do'    => array( 'Change your hosting and WordPress passwords from a clean computer', 'Tell us when you first noticed something wrong', 'Keep the site as it is so we can trace how they got in' ),
			'dont'  => array( 'Delete the site or start over on your own', 'Restore an old backup blindly: it may be infected too', 'Install random "security" plugins in a panic' ),
			'fix'   => array(
				array( 'Assess', 'We check the WordPress core, files, uploads and database, and find how they got in.' ),
				array( 'Clean', 'We scan for and remove all malware and backdoors.' ),
				array( 'Update or rebuild', 'We update everything, or move your content to a fresh, clean install.' ),
			),
		),
		'google-warning' => array(
			'key'   => 'warning',
			'label' => 'Google red warning',
			'icon'  => 'M12 3l10 18H2L12 3zM12 10v5M12 18v.01',
			'title' => 'Google shows a red warning on your site.',
			'intro' => 'Visitors hit a red screen before they ever see your business, and most turn around. The warning means Google found something harmful. We clean it and get the warning removed.',
			'see'   => array( '"Deceptive site ahead" in Chrome', '"This site may be hacked" under your Google listing', 'Your Google ads stopped or got disapproved', 'Customers saying their browser blocked your site' ),
			'why'   => 'Google flags a site when it finds malware, phishing pages or spam injected by an attacker. The warning stays until the site is clean and Google reviews it again.',
			'do'    => array( 'Treat it as a hack: something is on your site', 'Note the exact wording of the warning', 'Call us so cleanup starts today' ),
			'dont'  => array( 'Ask Google for a review before the site is clean: it gets rejected', 'Ignore it and hope it goes away', 'Pay for ads while the warning is up' ),
			'fix'   => array(
				array( 'Find what Google found', 'We locate the malware or spam pages behind the warning.' ),
				array( 'Clean the site', 'We remove every threat and close the hole they used.' ),
				array( 'Request the review', 'We ask Google to re-check the site so the warning comes off.' ),
			),
		),
		'redirects-to-spam' => array(
			'key'   => 'spam',
			'label' => 'Redirects to spam',
			'icon'  => 'M4 12h13M13 6l6 6-6 6',
			'title' => 'Your site sends visitors to spam.',
			'intro' => "People click your link and land on casino, pill or scam pages. Often you can't see it yourself, which is why it goes on for weeks. We find the hidden code and take it out.",
			'see'   => array( 'Visitors land on casino, pill or adult pages', 'It happens on phones but not on your computer', 'It happens only when people come from Google', 'Strange pages with your name show up in search' ),
			'why'   => 'Attackers hide redirect code in your files or database and make it skip logged-in owners and repeat visitors, so the owner rarely sees it. Customers do.',
			'do'    => array( 'Test your site on a phone using mobile data, not Wi-Fi', 'Search Google for your site and click through', 'Call us with what you saw' ),
			'dont'  => array( 'Assume it is fixed because it looks fine on your computer', 'Just delete the plugin you suspect', 'Wait: Google may add a red warning next' ),
			'fix'   => array(
				array( 'Trace the redirect', 'We find the injected code in your files and database.' ),
				array( 'Remove it', 'We clean every copy, including the hidden ones.' ),
				array( 'Close the hole', 'We update or replace what let them in.' ),
			),
		),
		'cant-log-in' => array(
			'key'   => 'login',
			'label' => "Can't log in",
			'icon'  => 'M6 11h12v10H6zM8 11V7a4 4 0 0 1 8 0v4',
			'title' => "You can't log in to your site.",
			'intro' => "Your password doesn't work, the reset email never comes, or the admin page won't load. Someone may have locked you out of your own site. We get you back in and check who else is there.",
			'see'   => array( 'Your password suddenly stopped working', 'The password reset email never arrives', "Admin users you didn't create", '"Sorry, you are not allowed to access this page"' ),
			'why'   => "Sometimes it's a broken plugin or a security setting. Often it's an attacker who changed your password or your role so they keep control of the site.",
			'do'    => array( 'Check that you can still get into your hosting account', 'Find any emails about password changes', 'Call us before you lose access to hosting too' ),
			'dont'  => array( 'Give your login to someone you found in a random forum', 'Keep requesting resets over and over', 'Assume it is just a glitch' ),
			'fix'   => array(
				array( 'Get you back in', 'We restore your admin access through the server and database.' ),
				array( 'Remove intruders', 'We delete unknown admin users and reset every password.' ),
				array( 'Check for damage', 'We scan the site for anything they left behind.' ),
			),
		),
		'host-shut-it-down' => array(
			'key'   => 'host',
			'label' => 'Host shut it down',
			'icon'  => 'M3 5h18v6H3zM3 13h18v6H3zM7 8h.01M7 16h.01',
			'title' => 'Your hosting company shut your site down.',
			'intro' => 'Your host suspended the account, and now nothing works. Hosts do this when a site is infected or overloaded. We clean it and work with your host to get you reinstated.',
			'see'   => array( 'An "Account suspended" page instead of your site', 'An email from your host about malware or abuse', 'Your hosting dashboard is locked', 'Your business email stopped working too' ),
			'why'   => 'Hosts suspend sites that spread malware, send spam or use too many server resources, usually because of a hack. They reinstate the account once the site is clean.',
			'do'    => array( "Read the host's email: it usually says why", 'Forward it to us', 'Ask the host what they need to reinstate you' ),
			'dont'  => array( 'Move to a new host with the infected files: the problem moves too', "Pay the host for a cleanup you can't check", 'Argue before the site is clean' ),
			'fix'   => array(
				array( 'Read the report', 'We work from the reason your host gave.' ),
				array( 'Clean the site', 'We remove the malware or the cause of the overload.' ),
				array( 'Get reinstated', 'We tell your host it is fixed and get you back online.' ),
			),
		),
	);
}

/** Problem slug for a short key ("hacked" => "hacked", "down" => "site-down"). */
function wpdoc_problem_slug_by_key( $key ) {
	foreach ( wpdoc_problems() as $slug => $p ) {
		if ( $p['key'] === $key ) {
			return $slug;
		}
	}
	return '';
}

/** Inline stroke icon. */
function wpdoc_icon( $path, $size = 32, $color = 'currentColor', $width = 1.9 ) {
	printf(
		'<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="%2$s" stroke-width="%3$s" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="%4$s"/></svg>',
		(int) $size,
		esc_attr( $color ),
		esc_attr( $width ),
		esc_attr( $path )
	);
}
