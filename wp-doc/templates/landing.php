<?php
defined( 'ABSPATH' ) || exit;
get_header();

// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only display flags.
$sent  = isset( $_GET['sent'] );
$error = isset( $_GET['error'] ) ? sanitize_key( wp_unslash( $_GET['error'] ) ) : '';
// phpcs:enable
?>
<section class="wrap lp-hero stack">
	<span class="eyebrow">WordPress emergency help</span>
	<h1 class="h1 h1--sm">Your website is not working? We'll fix it today.</h1>
	<p class="lead">Leave your number. We look at your site right away, find out why it's broken and call you with the fix.</p>
	<ul class="lp-points">
		<li>Not loading, white screen or errors</li>
		<li>Hacked, spam redirects or Google warning</li>
		<li>Hosting expired or the host shut it down</li>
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
				<h2 class="h3 h3--lg">We'll call you back</h2>
			</div>
			<?php if ( 'phone' === $error ) : ?>
				<p class="form-error" role="alert">Please add a phone number so we can call you.</p>
			<?php elseif ( $error ) : ?>
				<p class="form-error" role="alert">Something went wrong. Please call <?php echo esc_html( WPDOC_PHONE ); ?>.</p>
			<?php endif; ?>
			<input type="hidden" name="problem" value="notworking">
			<label class="field">Website<input type="text" name="website" placeholder="yoursite.com" inputmode="url" autocomplete="url"></label>
			<label class="field">Phone<input type="tel" name="phone" autocomplete="tel" required></label>
			<label class="field">Name<input type="text" name="business" autocomplete="name"></label>
			<label class="hp" aria-hidden="true">Leave empty<input type="text" name="company_url" tabindex="-1" autocomplete="off"></label>
			<button class="btn btn--amber btn--lg btn--block" type="submit">Call me back</button>
			<span class="small muted center">Or call <a class="link" href="<?php echo esc_url( WPDOC_TEL ); ?>"><?php echo esc_html( WPDOC_PHONE ); ?></a> · WordPress sites only</span>
		</form>
	<?php endif; ?>
</section>

<?php get_footer(); ?>
