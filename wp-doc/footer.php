<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<footer class="site-footer">
	<div class="wrap site-footer__inner">
		<div class="site-footer__cols">
			<div class="stack-sm">
				<span class="logo__text">WP Doc</span>
				<span class="muted">WordPress recovery and daily backups, done for you.</span>
			</div>
			<div class="stack-sm">
				<span class="eyebrow eyebrow--muted">Services</span>
				<a href="<?php echo wpdoc_url( 'emergency-recovery' ); ?>">Emergency recovery</a>
				<a href="<?php echo wpdoc_url( 'wp-doc-care' ); ?>">WP Doc Care</a>
			</div>
			<div class="stack-sm">
				<span class="eyebrow eyebrow--muted">Company</span>
				<a href="<?php echo wpdoc_url( 'who-we-help' ); ?>">Who we help</a>
				<a href="<?php echo wpdoc_url( 'blog' ); ?>">Blog</a>
				<a href="<?php echo wpdoc_url( 'get-help' ); ?>">Get help</a>
			</div>
			<div class="stack-sm">
				<span class="eyebrow eyebrow--muted">Contact</span>
				<a href="<?php echo esc_url( WPDOC_TEL ); ?>"><?php echo esc_html( WPDOC_PHONE ); ?></a>
				<span>Serving the US and Canada</span>
			</div>
		</div>
		<div class="site-footer__legal">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> WP Doc · Florida, USA</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
