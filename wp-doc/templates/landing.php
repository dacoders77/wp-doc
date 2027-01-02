<?php
defined( 'ABSPATH' ) || exit;
get_header();

// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only display flags.
$sent  = isset( $_GET['sent'] );
$error = isset( $_GET['error'] ) ? sanitize_key( wp_unslash( $_GET['error'] ) ) : '';
// phpcs:enable
$call = 'Call ' . WPDOC_PHONE;
?>
<section class="wrap lp-hero stack">
	<span class="eyebrow">Site down or hacked?</span>
	<h1 class="h1 h1--sm">We get your WordPress site back online. Today.</h1>
	<p class="lead">Call now. A real person answers, looks at your site while you're on the phone, and tells you what it takes to fix it.</p>
	<a class="btn btn--amber btn--lg btn--block lp-call" href="<?php echo esc_url( WPDOC_TEL ); ?>">
		<?php wpdoc_icon( 'M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z', 22, '#0B1526', 2 ); ?>
		<?php echo esc_html( $call ); ?>
	</a>
	<ul class="lp-points">
		<li>Site down, white screen or error 500</li>
		<li>Hacked, redirects to spam or Google warning</li>
		<li>Cleaned, restored, then backed up daily</li>
	</ul>
</section>

<section class="wrap lp-form" id="help-form">
	<?php if ( $sent ) : ?>
		<div class="form-card center stack">
			<span class="ok-badge"><?php wpdoc_icon( 'M5 12l5 5L20 7', 32, '#5BE08F', 2.4 ); ?></span>
			<h2 class="h2 h2--md">Got it.</h2>
			<p class="muted">We'll look at your site and call you back shortly. Faster: <a class="link" href="<?php echo esc_url( WPDOC_TEL ); ?>"><?php echo esc_html( WPDOC_PHONE ); ?></a>.</p>
		</div>
	<?php else : ?>
		<form class="form-card stack" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="wpdoc_lead">
			<?php wp_nonce_field( 'wpdoc_lead', 'wpdoc_nonce' ); ?>
			<div class="form-card__head">
				<h2 class="h3 h3--lg">Can't call? We'll call you.</h2>
			</div>
			<?php if ( 'phone' === $error ) : ?>
				<p class="form-error" role="alert">Please add a phone number so we can call you.</p>
			<?php elseif ( $error ) : ?>
				<p class="form-error" role="alert">Something went wrong. Please call <?php echo esc_html( WPDOC_PHONE ); ?>.</p>
			<?php endif; ?>
			<fieldset class="lp-pick">
				<legend class="sr-only">What's happening?</legend>
				<label><input type="radio" name="problem" value="down" checked> Site is down</label>
				<label><input type="radio" name="problem" value="hacked"> Site is hacked</label>
			</fieldset>
			<label class="field">Website<input type="text" name="website" placeholder="yoursite.com" inputmode="url" autocomplete="url"></label>
			<label class="field">Phone<input type="tel" name="phone" autocomplete="tel" required></label>
			<label class="field">Name<input type="text" name="business" autocomplete="name"></label>
			<label class="hp" aria-hidden="true">Leave empty<input type="text" name="company_url" tabindex="-1" autocomplete="off"></label>
			<button class="btn btn--lg btn--block lp-submit" type="submit">Call me back</button>
			<span class="small muted center">Emergency recovery starts from $950 · WordPress sites only</span>
		</form>
	<?php endif; ?>
</section>

<?php get_footer(); ?>
