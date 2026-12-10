<?php
defined( 'ABSPATH' ) || exit;
get_header();

// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only display flags.
$picked = isset( $_GET['problem'] ) ? sanitize_key( wp_unslash( $_GET['problem'] ) ) : 'down';
$sent   = isset( $_GET['sent'] );
$error  = isset( $_GET['error'] ) ? sanitize_key( wp_unslash( $_GET['error'] ) ) : '';
// phpcs:enable
?>
<section class="wrap page-hero page-hero--center stack">
	<h1 class="h1 h1--sm">Get help now</h1>
	<p class="lead">Pick what you see, tell us about your site, and we'll look at it today. Or call <a class="link" href="<?php echo esc_url( WPDOC_TEL ); ?>"><?php echo esc_html( WPDOC_PHONE ); ?></a>.</p>
</section>

<section class="wrap help" id="help-form">
	<?php if ( $sent ) : ?>
		<div class="form-card center stack">
			<span class="ok-badge"><?php wpdoc_icon( 'M5 12l5 5L20 7', 32, '#5BE08F', 2.4 ); ?></span>
			<h2 class="h2 h2--md">Request received.</h2>
			<p class="muted">We'll look at your site today and call you. Need us faster? Call <?php echo esc_html( WPDOC_PHONE ); ?>.</p>
			<a class="link" href="<?php echo wpdoc_url(); ?>">Back to home</a>
		</div>
	<?php else : ?>
		<form class="stack-lg" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="wpdoc_lead">
			<?php wp_nonce_field( 'wpdoc_lead', 'wpdoc_nonce' ); ?>
			<fieldset class="tiles tiles--pick">
				<legend class="sr-only">What's happening to your site?</legend>
				<?php foreach ( wpdoc_problems() as $slug => $p ) : ?>
					<label class="tile tile--radio">
						<input type="radio" name="problem" value="<?php echo esc_attr( $p['key'] ); ?>" <?php checked( $picked, $p['key'] ); ?>>
						<?php wpdoc_icon( $p['icon'], 32, '#FFB020', 1.8 ); ?>
						<span><?php echo esc_html( $p['label'] ); ?></span>
					</label>
				<?php endforeach; ?>
			</fieldset>

			<div class="form-card stack">
				<div class="form-card__head">
					<h2 class="h3 h3--lg">Tell us what happened</h2>
					<span class="small muted">Takes two minutes</span>
				</div>
				<?php if ( 'phone' === $error ) : ?>
					<p class="form-error" role="alert">Please add a phone number so we can call you.</p>
				<?php elseif ( $error ) : ?>
					<p class="form-error" role="alert">Something went wrong. Please try again, or call <?php echo esc_html( WPDOC_PHONE ); ?>.</p>
				<?php endif; ?>
				<label class="field">Business name<input type="text" name="business" autocomplete="organization"></label>
				<label class="field">Website address<input type="text" name="website" placeholder="yoursite.com" inputmode="url"></label>
				<label class="field">Phone<input type="tel" name="phone" autocomplete="tel" required></label>
				<label class="field">What happened?<textarea name="details" rows="3"></textarea></label>
				<label class="hp" aria-hidden="true">Leave empty<input type="text" name="company_url" tabindex="-1" autocomplete="off"></label>
				<button class="btn btn--amber btn--lg btn--block" type="submit">Get Help Now</button>
				<span class="small muted center">Emergency recovery starts from $950 · WordPress sites only</span>
			</div>
		</form>
	<?php endif; ?>
</section>

<?php get_footer(); ?>
