<?php
defined( 'ABSPATH' ) || exit;
get_header();

$items = array(
	array( 'Security assessment', 'We check the WordPress core, the file structure, uploaded files and the database.' ),
	array( 'Vulnerability assessment', 'We find how the attacker got in.' ),
	array( 'Malware scan', 'We scan the whole site for malicious code.' ),
	array( 'Removal of all threats', 'Every piece of malware and every backdoor we find comes out.' ),
	array( 'Updates', "We update the WordPress core, themes and plugins where possible. Where that isn't possible, we extract your content and prepare it for migration to a new, clean installation." ),
);
?>
<section class="wrap page-hero stack">
	<span class="eyebrow">For sites hacked or down right now</span>
	<h1 class="h1">Emergency recovery</h1>
	<p class="lead">We clean or rebuild your site and get it back online. Available for websites running on WordPress.</p>
	<div class="bigprice"><span class="muted">Starts from</span><strong>$950</strong><span class="muted">per website, one time</span></div>
	<div class="btn-row">
		<a class="btn btn--amber btn--lg" href="<?php echo wpdoc_url( 'get-help' ); ?>">Get Help Now</a>
		<a class="btn btn--ghost btn--lg" href="<?php echo esc_url( WPDOC_TEL ); ?>">Call <?php echo esc_html( WPDOC_PHONE ); ?></a>
	</div>
</section>

<section class="band band--alt">
	<div class="wrap stack-lg">
		<h2 class="h2">What's included</h2>
		<div class="cards cards--320">
			<?php foreach ( $items as $i => $it ) : ?>
				<div class="card card--row">
					<span class="num"><?php echo (int) $i + 1; ?></span>
					<div class="stack-sm">
						<h3 class="h3"><?php echo esc_html( $it[0] ); ?></h3>
						<p class="muted"><?php echo esc_html( $it[1] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="band">
	<div class="wrap cards cards--420">
		<div class="card card--big stack">
			<h2 class="h3 h3--lg">No backup? We still help.</h2>
			<p class="muted">If you were hacked before you found us, we rebuild from whatever survived: the old database, cached pages and your own files.</p>
		</div>
		<div class="card card--big stack">
			<h2 class="h3 h3--lg">Then keep it safe</h2>
			<p class="muted">After recovery, SiteFix Care runs daily backups for $70 a month. If it ever happens again, we put it back the same day.</p>
			<a class="link" href="<?php echo wpdoc_url( 'sitefix-care' ); ?>">See SiteFix Care →</a>
		</div>
	</div>
</section>

<?php
wpdoc_cta_band( "Site down right now? Don't wait.", "Call us and we'll start today." );
get_footer();
