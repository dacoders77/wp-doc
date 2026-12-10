<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="wrap page-hero page-hero--center stack">
	<span class="eyebrow">404</span>
	<h1 class="h1 h1--sm">This page doesn't exist.</h1>
	<p class="lead">But if your own site is broken, we can help.</p>
	<div class="btn-row btn-row--center">
		<a class="btn btn--amber btn--lg" href="<?php echo wpdoc_url( 'get-help' ); ?>">Get Help Now</a>
		<a class="btn btn--ghost btn--lg" href="<?php echo wpdoc_url(); ?>">Home</a>
	</div>
</section>
<?php get_footer(); ?>
