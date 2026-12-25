<?php
defined( 'ABSPATH' ) || exit;
get_header();

$items = array(
	array( 'Daily automatic backups', 'Your whole site is saved every day: content, files, plugins, themes and the database. Hourly backups available.', 'M4 7h16v13H4zM4 7l2-3h12l2 3M9 12h6' ),
	array( 'Six months of history', 'Malware often hides for weeks. We can go back to a version from before the infection started.', 'M12 7v5l3 2M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18z' ),
	array( 'Backups kept apart', 'Stored separately from your live site, so even if the site is infected, the backups stay clean.', 'M3 5h18v6H3zM3 13h18v6H3zM7 8h.01M7 16h.01' ),
	array( 'Change monitoring', 'Every day we compare your live site with the clean copy. Unauthorized changes get rolled back.', 'M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12zM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z' ),
	array( 'Same-day restore', 'When something goes wrong, we do the restore. You make one phone call.', 'M5 12l5 5L20 7' ),
	array( 'Quarterly manual review', 'Every three months a person checks updates, backup health and that restores actually work.', 'M9 11l3 3 8-8M20 12v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h9' ),
	array( 'Hard copy archive', 'A complete copy of your site and documents on a USB drive, delivered to your office.', 'M7 3h10v7H7zM5 10h14v11H5zM10 6h.01M14 6h.01' ),
	array( 'Simple staff manuals', 'Short guides on updating content, uploading documents and spotting early signs of trouble.', 'M4 4h7a3 3 0 0 1 3 3v13a2 2 0 0 0-2-2H4zM20 4h-6M20 4v14h-6' ),
);
?>
<section class="wrap page-hero stack">
	<span class="eyebrow">Never lose your site again</span>
	<h1 class="h1">SiteFix Care</h1>
	<p class="lead">We run your backups and your recovery, so you never have to think about them. If your site is hacked, broken or deleted, we put the clean version back.</p>
	<div class="bigprice"><strong>$70</strong><span class="muted">per website, per month</span></div>
	<div class="btn-row">
		<a class="btn btn--amber btn--lg" href="<?php echo wpdoc_url( 'get-help' ); ?>">Start protection</a>
		<a class="btn btn--ghost btn--lg" href="<?php echo esc_url( WPDOC_TEL ); ?>">Call <?php echo esc_html( WPDOC_PHONE ); ?></a>
	</div>
</section>

<section class="band band--alt">
	<div class="wrap stack-lg">
		<h2 class="h2">What's included</h2>
		<div class="cards cards--300">
			<?php foreach ( $items as $it ) : ?>
				<div class="card stack-sm">
					<?php wpdoc_icon( $it[2], 30, '#FFB020', 2 ); ?>
					<h3 class="h3"><?php echo esc_html( $it[0] ); ?></h3>
					<p class="muted"><?php echo esc_html( $it[1] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="band">
	<div class="wrap wrap--narrow stack">
		<span class="eyebrow">Why it matters · a real case</span>
		<p class="quote">An association in Miramar, Florida came to us after its website was taken over. Malicious code on the home page attacked visitors' devices. Nobody could log in, and the original developer was gone.</p>
		<p class="lead">The only backup, kept by the hosting company, was infected too: the malware had been in the site for months, so every saved copy had it. With SiteFix Care, we would have gone back to a clean version from before the attack and had the site online the same day.</p>
	</div>
</section>

<?php
wpdoc_cta_band( 'Be ready before it happens.', '$70 a month per website. We set it up, you forget about it.', 'Start protection', home_url( '/get-help/' ) );
get_footer();
